<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Solo lectura del último tipo de cambio. Sin SOAP (E11) y sin SQL concatenado.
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
}
