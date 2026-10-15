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

        $consolidado = OrdenModel::consolidadoDe($row);
        if ($actual === null && $consolidado !== null) {
            return ServiceResult::fail('La guía #' . $ordenId . ' se envía con el consolidado #' . $consolidado . '.', 409);
        }
        if ($actual === OrdenModel::TRACKING_ENVIADA && $destino === OrdenModel::TRACKING_RECIBIDA && $consolidado !== null) {
            return ServiceResult::fail('La guía #' . $ordenId . ' se recibe al desconsolidar el consolidado #' . $consolidado . '.', 409);
        }
        if ($actual === OrdenModel::TRACKING_RECIBIDA && $destino === OrdenModel::TRACKING_ENVIADA && $consolidado !== null) {
            return ServiceResult::fail('La guía #' . $ordenId . ' se recibió al desconsolidar el consolidado #' . $consolidado . ' y no puede regresar a enviada.', 409);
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

        if (OrdenModel::trackingDe($row) !== null) {
            return ServiceResult::fail('La orden ya fue enviada y no se puede consolidar.', 422);
        }

        if (! $this->ordenes->asignarConsolidado($ordenId, $consolidadoId)) {
            return ServiceResult::fail('No se pudo consolidar la orden.', 400);
        }

        $this->ordenes->registrarHistorial($ordenId, 'CONSOLIDADO', $actor);

        return ServiceResult::ok($consolidadoId);
    }

    /**
     * Desconsolidar deja neg_orden.consolidado como está, escribe historial y
     * marca la guía como recibida: llegó a destino dentro del consolidado.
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

        $tracking = OrdenModel::trackingDe($row);
        if ($tracking === null || $tracking === OrdenModel::TRACKING_ENVIADA) {
            if (! $this->ordenes->cambiarTracking($ordenId, OrdenModel::TRACKING_RECIBIDA)) {
                return ServiceResult::fail('No se pudo recibir la guía.', 400);
            }
            $this->ordenes->registrarHistorial($ordenId, 'RECIBIDO', $actor);
        }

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

    /**
     * Pasa el consolidado de iniciado a enviado y marca como enviadas sus guías
     * sin tracking, todo en una transacción.
     */
    public function enviarConsolidado(int $consolidadoId, int $actor): ServiceResult
    {
        $guias = $this->delConsolidado($consolidadoId);
        if ($guias === []) {
            return ServiceResult::fail('El consolidado no tiene guías para enviar.', 422);
        }

        return $this->moverConsolidado($consolidadoId, 1, $guias, null, OrdenModel::TRACKING_ENVIADA, 'ENVIADO', $actor);
    }

    /**
     * Regresa el consolidado de enviado a iniciado y sus guías enviadas a sin enviar.
     * No procede si alguna guía ya fue recibida.
     */
    public function regresarEnvioConsolidado(int $consolidadoId, int $actor): ServiceResult
    {
        $guias = $this->delConsolidado($consolidadoId);
        foreach ($guias as $guia) {
            $tracking = OrdenModel::trackingDe($guia);
            if ($tracking !== null && $tracking !== OrdenModel::TRACKING_ENVIADA) {
                return ServiceResult::fail('La guía #' . $guia->orden . ' ya fue recibida; el consolidado no puede regresar.', 422);
            }
        }

        return $this->moverConsolidado($consolidadoId, 0, $guias, OrdenModel::TRACKING_ENVIADA, null, 'COMPLETADO', $actor);
    }

    /**
     * @return list<object>
     */
    private function delConsolidado(int $consolidadoId): array
    {
        return $this->ordenes
            ->where('consolidado', $consolidadoId)
            ->where('estado', OrdenModel::COMPLETADA)
            ->findAll();
    }

    /**
     * @param list<object> $guias
     */
    private function moverConsolidado(int $consolidadoId, int $estado, array $guias, ?int $desde, ?int $hacia, string $texto, int $actor): ServiceResult
    {
        $db = db_connect();
        $db->transStart();
        $db->table('neg_consolidado')->where('consolidado', $consolidadoId)->update(['estado' => $estado]);
        foreach ($guias as $guia) {
            if (OrdenModel::trackingDe($guia) !== $desde) {
                continue;
            }
            $this->ordenes->cambiarTracking((int) $guia->orden, $hacia);
            $this->ordenes->registrarHistorial((int) $guia->orden, $texto, $actor);
        }
        $db->transComplete();

        if ($db->transStatus() === false) {
            return ServiceResult::fail('No se pudo actualizar el consolidado.', 400);
        }

        return ServiceResult::ok($estado);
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
