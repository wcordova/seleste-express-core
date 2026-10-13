<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Último tipo de cambio y alta cuando Banguat trae uno nuevo. Sin SQL concatenado.
 */
class TipoCambioModel extends Model
{
    protected $table          = 'cla_tipo_cambio';
    protected $primaryKey     = 'tipo_cambio';
    protected $returnType     = 'object';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'fecha_cambio',
        'cambio',
        'user_add',
        'date_add',
        'comentario',
    ];
    protected $skipValidation = true;

    public function latest(): ?object
    {
        $row = $this->orderBy('tipo_cambio', 'DESC')->first();

        return $row ?: null;
    }

    /**
     * @param array{cambio: string, fecha: string, comentario: string} $dato
     */
    public function registrar(array $dato, int $usuario): bool
    {
        $ultimo = $this->latest();
        if ($ultimo !== null
            && (string) $ultimo->fecha_cambio === $dato['fecha']
            && abs((float) $ultimo->cambio - (float) $dato['cambio']) < 0.00005
        ) {
            return false;
        }

        return $this->insert([
            'cambio'       => $dato['cambio'],
            'fecha_cambio' => $dato['fecha'],
            'user_add'     => $usuario,
            'comentario'   => substr($dato['comentario'], 0, 100),
        ], false) !== false;
    }
}
