<?php

declare(strict_types=1);

namespace App\Controllers\Neg;

use App\Models\ConsolidadoModel;
use App\Models\EmbarqueModel;
use App\Models\OrdenModel;

class Consolidado extends NegController
{
    /** @var array<int, list<int>> */
    private const PASOS = [
        0 => [1],
        1 => [0, 2],
        2 => [9],
    ];

    public function inicializados()
    {
        return $this->lista('Tabla de Consolidados Creados', 'init', [0], 'neg/seguimiento/consolidadoInicializado', 1, null, true);
    }

    public function enviados()
    {
        return $this->lista('Tabla de Consolidados Enviados', 'sen', [1], 'neg/seguimiento/consolidadoEnviado', null, 0, false);
    }

    public function enRuta()
    {
        return $this->lista('Tabla de Consolidados en Ruta', 'desc', [1], 'neg/seguimiento/consolidadoRecibido', 2, null, false);
    }

    public function desconsolidarLista()
    {
        return $this->lista('Tabla de Consolidados Recibidos', 'desf', [2, 9], 'neg/seguimiento/consolidadoDesconsolidar', null, null, false);
    }

    public function crear()
    {
        $id = (int) model(ConsolidadoModel::class)->insert([
            'anio'   => (int) date('Y'),
            'user'   => $this->actor(),
            'estado' => 0,
        ], true);

        if ($id <= 0) {
            return redirect()->to(site_url('neg/seguimiento/consolidadoInicializado'))->with('eerror', 'No se pudo crear el consolidado.');
        }

        return redirect()->to(site_url('neg/seguimiento/consolidado/' . $id));
    }

    public function form($consolidado = 0)
    {
        $row = $this->fila((int) $consolidado);
        if ($row === null) {
            return redirect()->to(site_url('neg/seguimiento/consolidadoInicializado'))->with('eerror', 'El consolidado no existe.');
        }

        return $this->shell('Consolidado #' . $row->consolidado, 'init', 'neg/seguimiento/consolidado_form', [
            'row'        => $row,
            'embarques'  => model(EmbarqueModel::class)->where('estado', 0)->orderBy('embarque', 'ASC')->findAll(),
            'disponibles'=> model(OrdenModel::class)->porEstados([OrdenModel::COMPLETADA], null, true, true),
            'asignadas'  => model(ConsolidadoModel::class)->asignadas((int) $row->consolidado),
        ], 'con');
    }

    public function actualizar($consolidado = 0)
    {
        $id  = (int) $consolidado;
        $row = $this->fila($id);
        if ($row === null) {
            return redirect()->to(site_url('neg/seguimiento/consolidadoInicializado'))->with('eerror', 'El consolidado no existe.');
        }

        $embarque = (int) $this->request->getPost('embarque');
        if ($embarque > 0 && model(EmbarqueModel::class)->find($embarque) === null) {
            return redirect()->back()->with('eerror', 'El embarque no existe.');
        }

        model(ConsolidadoModel::class)->update($id, [
            'observaciones' => (string) $this->request->getPost('observaciones'),
            'embarque'      => $embarque > 0 ? $embarque : null,
        ]);

        return redirect()->to(site_url('neg/seguimiento/consolidado/' . $id))->with('eok', 'Datos actualizados exitosamente.');
    }

    public function asignar($consolidado = 0)
    {
        $id    = (int) $consolidado;
        $orden = (int) $this->request->getPost('orden');
        $guia  = $orden > 0 ? model(OrdenModel::class)->ficha($orden) : null;
        if ($this->fila($id) === null || $guia === null || (int) $guia->estado !== OrdenModel::COMPLETADA || OrdenModel::consolidadoDe($guia) !== null || OrdenModel::trackingDe($guia) !== null) {
            return redirect()->to(site_url('neg/seguimiento/consolidado/' . $id))->with('eerror', 'Error en asignación de guia');
        }

        if (! model(ConsolidadoModel::class)->asignar($id, $orden, $this->actor())) {
            return redirect()->to(site_url('neg/seguimiento/consolidado/' . $id))->with('eerror', 'Error en asignación de guia');
        }

        return redirect()->to(site_url('neg/seguimiento/consolidado/' . $id))->with('eok', 'Guia asignada correcctamente');
    }

    public function quitar($consolidado = 0)
    {
        $id = (int) $consolidado;
        model(ConsolidadoModel::class)->quitar($id, (int) $this->request->getPost('orden'), $this->actor());

        return redirect()->to(site_url('neg/seguimiento/consolidado/' . $id))->with('eok', 'Guia eliminada');
    }

    public function madre($consolidado = 0)
    {
        $id    = (int) $consolidado;
        $orden = (int) $this->request->getPost('orden');
        $guia  = model(OrdenModel::class)->ficha($orden);
        if ($this->fila($id) === null || $guia === null) {
            return redirect()->to(site_url('neg/seguimiento/consolidado/' . $id))->with('eerror', 'Error al asignar guia madre');
        }

        $codigo = $guia->origen . '-' . $guia->anio . '-' . $guia->orden . '-CO-' . $id;
        model(ConsolidadoModel::class)->marcarMadre($id, $orden, $codigo);

        return redirect()->to(site_url('neg/seguimiento/consolidado/' . $id))->with('eok', 'Guia madre asignada');
    }

    public function validar($consolidado = 0)
    {
        $row = $this->fila((int) $consolidado);
        if ($row === null) {
            return redirect()->to(site_url('neg/seguimiento/consolidadoDesconsolidar'))->with('eerror', 'El consolidado no existe.');
        }

        $modelo = model(ConsolidadoModel::class);

        return $this->shell('Consolidado #' . $row->consolidado, 'desf', 'neg/seguimiento/desconsolidar', [
            'row'       => $row,
            'pendientes'=> $modelo->asignadas((int) $row->consolidado, 0),
            'listas'    => $modelo->asignadas((int) $row->consolidado, 1),
        ], 'con');
    }

    public function desconsolidar($consolidado = 0)
    {
        $id = (int) $consolidado;
        $fila = $this->fila($id);
        if ($fila === null || (int) $fila->estado !== 2) {
            return redirect()->to(site_url('neg/seguimiento/consolidado/' . $id . '/validar'))->with('eerror', 'El consolidado debe estar recibido para desconsolidar sus guías.');
        }
        $orden = OrdenModel::idDesdeCodigo((string) $this->request->getPost('orden'));
        $ok = model(ConsolidadoModel::class)->desconsolidar($id, $orden, $this->actor());
        if (! $ok) {
            return redirect()->to(site_url('neg/seguimiento/consolidado/' . $id . '/validar'))->with('eerror', 'No se desconsolido la orden.');
        }

        return redirect()->to(site_url('neg/seguimiento/consolidado/' . $id . '/validar'))->with('eok', 'La orden ha sido valida y desconsolidada.');
    }

    public function cerrar($consolidado = 0)
    {
        $id  = (int) $consolidado;
        $row = $this->fila($id);
        $pendientes = $row === null ? [] : model(ConsolidadoModel::class)->asignadas($id, 0);
        if ($row === null || $pendientes !== [] || (int) $row->estado === 9) {
            return redirect()->to(site_url('neg/seguimiento/consolidado/' . $id . '/validar'))->with('eerror', 'No se cerro el consolidado.');
        }

        model(ConsolidadoModel::class)->update($id, ['estado' => 9]);

        return redirect()->to(site_url('neg/seguimiento/consolidadoDesconsolidar'))->with('eok', 'El consolidado ha sido cerrado.');
    }

    public function estado()
    {
        $lista = (string) $this->request->getPost('lista');
        $destino = $this->listas()[$lista] ?? null;
        if ($destino === null) {
            return redirect()->to(site_url('dashboard'))->with('eerror', 'La lista no existe.');
        }
        if ((int) session()->get('rol') !== 1 && $lista !== 'neg/seguimiento/consolidadoRecibido') {
            return redirect()->to(site_url('dashboard'))->with('eerror', 'No se actualizo la orden.');
        }

        $id = (int) $this->request->getPost('consolidado');
        $nuevo = (int) $this->request->getPost('estado');
        $fila = $this->fila($id);
        if ($fila === null || ! in_array((int) $fila->estado, $destino['estados'], true)) {
            return redirect()->to(site_url($destino['volver']))->with('eerror', 'Consolidado no encontrado');
        }

        $actual = (int) $fila->estado;
        if (! in_array($nuevo, self::PASOS[$actual] ?? [], true)) {
            return redirect()->to(site_url($destino['volver']))->with('eerror', 'No se actualizo la orden.');
        }

        if ($actual === 0 && $nuevo === 1) {
            $result = service('ordenEstado')->enviarConsolidado($id, $this->actor());
        } elseif ($actual === 1 && $nuevo === 0) {
            $result = service('ordenEstado')->regresarEnvioConsolidado($id, $this->actor());
        } else {
            $result = null;
            model(ConsolidadoModel::class)->update($id, ['estado' => $nuevo]);
        }
        if ($result !== null && ! $result->ok) {
            return redirect()->to(site_url($destino['volver']))->with('eerror', $result->error);
        }

        $texto = match ($nuevo) {
            0 => 'Iniciado',
            1 => 'Enviado',
            2 => 'Recibido',
            9 => 'Cerrado',
            default => 'actualizado',
        };
        $mensaje = $this->request->getPost('regresa') === '1'
            ? 'El consolidado ha regresado a estado: ' . $texto
            : 'El consolidado ha sido ' . $texto;

        return redirect()->to(site_url($destino['volver']))->with('eok', $mensaje);
    }

    /**
     * @param list<int> $estados
     */
    private function lista(string $titulo, string $subMenu, array $estados, string $volver, ?int $avanzar, ?int $regresar, bool $crear)
    {
        return $this->shell('Listado de Ordenes', $subMenu, 'neg/seguimiento/consolidados', [
            'titulo'   => $titulo,
            'filas'    => model(ConsolidadoModel::class)->porEstados($estados),
            'lista'    => $volver,
            'avanzar'  => $avanzar,
            'regresar' => $regresar,
            'crear'    => $crear,
            'accion'   => site_url('neg/seguimiento/consolidado/estado'),
        ], 'con');
    }

    private function fila(int $id): ?object
    {
        if ($id <= 0) {
            return null;
        }
        $row = model(ConsolidadoModel::class)->find($id);

        return $row ?: null;
    }

    /**
     * @return array<string, array{estados: list<int>, volver: string}>
     */
    private function listas(): array
    {
        return [
            'neg/seguimiento/consolidadoInicializado' => ['estados' => [0], 'volver' => 'neg/seguimiento/consolidadoInicializado'],
            'neg/seguimiento/consolidadoEnviado'      => ['estados' => [1], 'volver' => 'neg/seguimiento/consolidadoEnviado'],
            'neg/seguimiento/consolidadoRecibido'     => ['estados' => [1], 'volver' => 'neg/seguimiento/consolidadoRecibido'],
        ];
    }
}
