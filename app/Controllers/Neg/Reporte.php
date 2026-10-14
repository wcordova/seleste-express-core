<?php

declare(strict_types=1);

namespace App\Controllers\Neg;

class Reporte extends NegController
{
    public function orden($orden = 0, $tipo = 0)
    {
        $pdf = service('ordenPdf')->render((int) $orden, (int) $tipo);
        if ($pdf === null) {
            return redirect()->to(site_url('neg/orden'))->with('eerror', 'La guía no existe.');
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $pdf['filename'] . '"')
            ->setBody($pdf['body']);
    }
}
