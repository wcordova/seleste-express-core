<?php

declare(strict_types=1);

namespace App\Controllers\Neg;

use App\Models\OrdenModel;

class Seguimiento extends NegController
{
    /** @var array<int, list<int>> */
    private const PASOS = [
        1 => [2],
        2 => [1, 3],
        3 => [2, 4],
    ];

    public function pendientes()
    {
        return $this->lista('Pendientes de Envio', 'seg', 'Enviar', 2, null, [1], 'neg/seguimiento/pendientes');
    }

    public function enviadas()
    {
        return $this->lista('Enviadas - Pendientes de Recibir', 'env', 'Recibir', 3, 1, [2], 'neg/seguimiento/enviadas');
    }

    public function recibidas()
    {
        return $this->lista('Recibidos', 'rec', 'Finalizar', 4, 2, [3], 'neg/seguimiento/recibidas');
    }

    public function estado()
    {
        $lista = (string) $this->request->getPost('lista');
        $destino = $this->listas()[$lista] ?? null;
        if ($destino === null) {
            return redirect()->to(site_url('dashboard'))->with('eerror', 'La lista no existe.');
        }

        $id = OrdenModel::idDesdeCodigo((string) $this->request->getPost('orden'));
        $nuevo = (int) $this->request->getPost('estado');
        $ordenes = model(OrdenModel::class);
        $fila = $id > 0 ? $ordenes->ficha($id) : null;
        $enLista = $fila !== null && in_array((int) $fila->estado, $destino['estados'], true);

        if (! $enLista) {
            return redirect()->to(site_url($destino['volver']))->with('eerror', 'Orden no encontrada');
        }

        $actual = (int) $fila->estado;
        $rol = (int) session()->get('rol');
        $permitido = in_array($nuevo, self::PASOS[$actual] ?? [], true);
        if ($rol !== 1 && $actual === 1) {
            $permitido = false;
        }

        if (! $permitido) {
            return redirect()->to(site_url($destino['volver']))->with('eerror', 'No se actualizo la orden.');
        }

        $ordenes->cambiarEstado($id, $nuevo);
        $texto = $this->etiqueta($nuevo);
        $mensaje = $this->request->getPost('regresa') === '1'
            ? 'La orden ha regresado a estado: ' . $texto
            : 'La orden ha sido ' . $texto;

        return redirect()->to(site_url($destino['volver']))->with('eok', $mensaje);
    }

    /**
     * @param list<int> $estados
     */
    private function lista(string $titulo, string $subMenu, string $placeholder, int $avanzar, ?int $regresar, array $estados, string $volver)
    {
        return $this->shell('Listado de Ordenes', $subMenu, 'neg/seguimiento/lista', [
            'titulo'      => $titulo,
            'placeholder' => $placeholder,
            'filas'       => model(OrdenModel::class)->porEstados($estados),
            'avanzar'     => $avanzar,
            'regresar'    => $regresar,
            'lista'       => $volver,
            'accion'      => site_url('neg/seguimiento/estado'),
        ], 'ord');
    }

    /**
     * @return array<string, array{estados: list<int>, volver: string}>
     */
    private function listas(): array
    {
        return [
            'neg/seguimiento/pendientes' => ['estados' => [1], 'volver' => 'neg/seguimiento/pendientes'],
            'neg/seguimiento/enviadas'   => ['estados' => [2], 'volver' => 'neg/seguimiento/enviadas'],
            'neg/seguimiento/recibidas'  => ['estados' => [3], 'volver' => 'neg/seguimiento/recibidas'],
        ];
    }

    private function etiqueta(int $estado): string
    {
        return match ($estado) {
            1 => 'Completada',
            2 => 'Enviada',
            3 => 'Recibida',
            4 => 'Finalizada',
            default => 'actualizada',
        };
    }
}
