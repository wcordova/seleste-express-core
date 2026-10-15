<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\OrdenModel;

/**
 * Transiciones de estado, tracking y consolidado, con una fila de historial
 * en la misma transacción. El tracking no exige consolidado. Quitar deja
 * `consolidado` en NULL. Desconsolidar conserva el id como referencia y marca
 * la guía en neg_consolidado_orden. El tracking, una vez asignado, no vuelve
 * a NULL. Finalizar puede volver un paso a recibida.
 */
class OrdenEstadoService
{
    public function __construct(
        private readonly OrdenModel $ordenes,
    ) {
    }

    public function completar(int $ordenId, int $actor): ServiceResult
    {
        $row = $this->ordenes->ficha($ordenId);
        if ($row === null) {
            return ServiceResult::fail('La guía no existe.', 404);
        }

        if ((int) $row->estado !== OrdenModel::INICIADA) {
            return ServiceResult::fail('La orden solo se completa mientras está iniciada.', 422);
        }

        return $this->aplicar(
            $ordenId,
            OrdenModel::COMPLETADA,
            'COMPLETADO',
            $actor,
            'No se pudo completar la orden.',
        );
    }

    public function cancelar(int $ordenId, int $actor): ServiceResult
    {
        $row = $this->ordenes->ficha($ordenId);
        if ($row === null) {
            return ServiceResult::fail('La guía no existe.', 404);
        }

        $estado = (int) $row->estado;
        if ($estado === OrdenModel::CANCELADA) {
            return ServiceResult::fail('La orden ya está cancelada.', 422);
        }

        if ($estado !== OrdenModel::INICIADA && $estado !== OrdenModel::COMPLETADA) {
            return ServiceResult::fail('La orden no se puede cancelar.', 422);
        }

        if (OrdenModel::trackingDe($row) !== null || OrdenModel::consolidadoDe($row) !== null) {
            return ServiceResult::fail('La orden no se puede cancelar si ya fue enviada o está consolidada.', 422);
        }

        return $this->aplicar(
            $ordenId,
            OrdenModel::CANCELADA,
            'CANCELADO',
            $actor,
            'No se pudo cancelar la orden.',
        );
    }

    /**
     * Avanza o retrocede un paso: NULL → 1 ↔ 2 ↔ 3. No regresa a NULL.
     * Solo con la orden completada.
     */
    public function cambiarTracking(int $ordenId, ?int $destino, int $actor): ServiceResult
    {
        $row = $this->ordenes->ficha($ordenId);
        if ($row === null) {
            return ServiceResult::fail('La guía no existe.', 404);
        }

        if ((int) $row->estado !== OrdenModel::COMPLETADA) {
            return ServiceResult::fail('La orden no se puede actualizar.', 422);
        }

        $actual = OrdenModel::trackingDe($row);
        if (! $this->pasoValido($actual, $destino)) {
            return ServiceResult::fail('La orden no se puede actualizar.', 422);
        }

        $texto = match ($destino) {
            OrdenModel::TRACKING_ENVIADA    => 'ENVIADO',
            OrdenModel::TRACKING_RECIBIDA   => 'RECIBIDO',
            OrdenModel::TRACKING_FINALIZADA => 'FINALIZADO',
            null                            => 'COMPLETADO',
            default                         => '',
        };

        $db = db_connect();
        $db->transStart();
        $ok = $this->ordenes->cambiarTracking($ordenId, $destino);
        if ($ok) {
            $this->ordenes->registrarHistorial($ordenId, $texto, $actor);
        }
        $db->transComplete();

        if (! $ok || $db->transStatus() === false) {
            return ServiceResult::fail('No se pudo actualizar el tracking.', 400);
        }

        return ServiceResult::ok($destino);
    }

    public function vincularConsolidado(int $ordenId, int $consolidadoId, int $actor): ServiceResult
    {
        $row = $this->ordenes->ficha($ordenId);
        if ($row === null) {
            return ServiceResult::fail('La guía no existe.', 404);
        }

        if ((int) $row->estado !== OrdenModel::COMPLETADA) {
            return ServiceResult::fail('Solo se consolida una orden completada.', 422);
        }

        if (OrdenModel::consolidadoDe($row) !== null) {
            return ServiceResult::fail('La orden ya está en un consolidado.', 422);
        }

        if (! $this->ordenes->asignarConsolidado($ordenId, $consolidadoId)) {
            return ServiceResult::fail('No se pudo consolidar la orden.', 400);
        }

        $this->ordenes->registrarHistorial($ordenId, 'CONSOLIDADO', $actor);

        return ServiceResult::ok($consolidadoId);
    }

    /**
     * Desconsolidar deja neg_orden.consolidado como está y solo escribe historial.
     */
    public function registrarDesconsolidado(int $ordenId, int $consolidadoId, int $actor): ServiceResult
    {
        $row = $this->ordenes->ficha($ordenId);
        if ($row === null) {
            return ServiceResult::fail('La guía no existe.', 404);
        }

        $actual = OrdenModel::consolidadoDe($row);
        if ($actual !== null && $actual !== $consolidadoId) {
            return ServiceResult::fail('La orden pertenece a otro consolidado.', 422);
        }

        $this->ordenes->registrarHistorial($ordenId, 'DESCONSOLIDADO', $actor);

        return ServiceResult::ok($consolidadoId);
    }

    /**
     * Quitar la guía del consolidado. Deja consolidado en NULL para que
     * pueda asignarse a otro. Si ya estaba vacío, no escribe historial.
     */
    public function liberarConsolidado(int $ordenId, int $consolidadoId, int $actor): ServiceResult
    {
        $row = $this->ordenes->ficha($ordenId);
        if ($row === null) {
            return ServiceResult::fail('La guía no existe.', 404);
        }

        $actual = OrdenModel::consolidadoDe($row);
        if ($actual === null) {
            return ServiceResult::ok(null);
        }

        if ($actual !== $consolidadoId) {
            return ServiceResult::fail('La orden pertenece a otro consolidado.', 422);
        }

        if (! $this->ordenes->asignarConsolidado($ordenId, null)) {
            return ServiceResult::fail('No se pudo quitar la orden del consolidado.', 400);
        }

        $this->ordenes->registrarHistorial($ordenId, 'DESCONSOLIDADO', $actor);

        return ServiceResult::ok(null);
    }

    private function aplicar(int $ordenId, int $estado, string $texto, int $actor, string $error): ServiceResult
    {
        $db = db_connect();
        $db->transStart();
        $ok = $this->ordenes->cambiarEstado($ordenId, $estado);
        if ($ok) {
            $this->ordenes->registrarHistorial($ordenId, $texto, $actor);
        }
        $db->transComplete();

        if (! $ok || $db->transStatus() === false) {
            return ServiceResult::fail($error, 400);
        }

        return ServiceResult::ok($estado);
    }

    private function pasoValido(?int $actual, ?int $destino): bool
    {
        $permitidos = match ($actual) {
            null                            => [OrdenModel::TRACKING_ENVIADA],
            OrdenModel::TRACKING_ENVIADA    => [OrdenModel::TRACKING_RECIBIDA],
            OrdenModel::TRACKING_RECIBIDA   => [OrdenModel::TRACKING_ENVIADA, OrdenModel::TRACKING_FINALIZADA],
            OrdenModel::TRACKING_FINALIZADA => [OrdenModel::TRACKING_RECIBIDA],
            default                         => [],
        };

        return in_array($destino, $permitidos, true);
    }
}
