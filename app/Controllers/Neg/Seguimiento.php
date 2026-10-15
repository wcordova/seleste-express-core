<?php

declare(strict_types=1);

namespace App\Controllers\Neg;

use App\Models\OrdenModel;

class Seguimiento extends NegController
{
    public function pendientes()
    {
        return $this->lista('Pendientes de Envio', 'seg', 'Enviar', OrdenModel::TRACKING_ENVIADA, null, true, null, 'neg/seguimiento/pendientes');
    }

    public function enviadas()
    {
        return $this->lista('Enviadas - Pendientes de Recibir', 'env', 'Recibir', OrdenModel::TRACKING_RECIBIDA, null, false, OrdenModel::TRACKING_ENVIADA, 'neg/seguimiento/enviadas');
    }

    public function recibidas()
    {
        return $this->lista('Recibidos', 'rec', 'Finalizar', OrdenModel::TRACKING_FINALIZADA, OrdenModel::TRACKING_ENVIADA, false, OrdenModel::TRACKING_RECIBIDA, 'neg/seguimiento/recibidas');
    }

    public function estado()
    {
        $lista = (string) $this->request->getPost('lista');
        $destino = $this->listas()[$lista] ?? null;
        if ($destino === null) {
            return redirect()->to(site_url('dashboard'))->with('eerror', 'La lista no existe.');
        }

        $id = OrdenModel::idDesdeCodigo((string) $this->request->getPost('orden'));
        $posted = $this->request->getPost('tracking');
        $ordenes = model(OrdenModel::class);
        $fila = $id > 0 ? $ordenes->ficha($id) : null;
        $enLista = $fila !== null && $this->enLista($fila, $destino);

        if (! $enLista || $posted === null || $posted === '') {
            return redirect()->to(site_url($destino['volver']))->with('eerror', 'Orden no encontrada');
        }

        $nuevo = (int) $posted;
        $tracking = $nuevo === 0 ? null : $nuevo;
        $actual = OrdenModel::trackingDe($fila);
        $rol = (int) session()->get('rol');
        if ($rol !== 1 && $actual === null) {
            return redirect()->to(site_url($destino['volver']))->with('eerror', 'No se actualizo la orden.');
        }

        $result = service('ordenEstado')->cambiarTracking($id, $tracking, $this->actor());
        if (! $result->ok) {
            return redirect()->to(site_url($destino['volver']))->with('eerror', $result->status === 409 ? $result->error : 'No se actualizo la orden.');
        }

        $texto = tracking_texto($tracking);
        $mensaje = $this->request->getPost('regresa') === '1'
            ? 'La orden ha regresado a estado: ' . $texto
            : 'La orden ha sido ' . $texto;

        return redirect()->to(site_url($destino['volver']))->with('eok', $mensaje);
    }

    private function lista(
        string $titulo,
        string $subMenu,
        string $placeholder,
        int $avanzar,
        ?int $regresar,
        bool $sinTracking,
        ?int $tracking,
        string $volver,
    ) {
        return $this->shell('Listado de Ordenes', $subMenu, 'neg/seguimiento/lista', [
            'titulo'      => $titulo,
            'placeholder' => $placeholder,
            'filas'       => model(OrdenModel::class)->porEstados([OrdenModel::COMPLETADA], $tracking, $sinTracking),
            'avanzar'     => $avanzar,
            'regresar'    => $regresar,
            'lista'       => $volver,
            'accion'      => site_url('neg/seguimiento/estado'),
        ], 'ord');
    }

    /**
     * @return array<string, array{volver: string, sinTracking: bool, tracking: ?int}>
     */
    private function listas(): array
    {
        return [
            'neg/seguimiento/pendientes' => ['volver' => 'neg/seguimiento/pendientes', 'sinTracking' => true, 'tracking' => null],
            'neg/seguimiento/enviadas'   => ['volver' => 'neg/seguimiento/enviadas', 'sinTracking' => false, 'tracking' => OrdenModel::TRACKING_ENVIADA],
            'neg/seguimiento/recibidas'  => ['volver' => 'neg/seguimiento/recibidas', 'sinTracking' => false, 'tracking' => OrdenModel::TRACKING_RECIBIDA],
        ];
    }

    /**
     * @param array{volver: string, sinTracking: bool, tracking: ?int} $destino
     */
    private function enLista(object $fila, array $destino): bool
    {
        if ((int) $fila->estado !== OrdenModel::COMPLETADA) {
            return false;
        }

        $tracking = OrdenModel::trackingDe($fila);
        if ($destino['sinTracking']) {
            return $tracking === null;
        }

        return $tracking === $destino['tracking'];
    }
}
