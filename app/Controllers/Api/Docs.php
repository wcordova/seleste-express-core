<?php

declare(strict_types=1);

namespace App\Controllers\Api;

/**
 * Swagger UI lee la especificación OpenAPI servida por esta misma app.
 */
class Docs extends ApiController
{
    public function ui()
    {
        return view('api/docs', [
            'specUrl' => site_url('api/openapi.yaml'),
        ]);
    }

    public function spec()
    {
        $path = APPPATH . 'Api/seleste-v1.yaml';
        if (! is_file($path)) {
            return $this->fail('No está la especificación OpenAPI.', 404);
        }

        return $this->response
            ->setHeader('Content-Type', 'application/yaml; charset=UTF-8')
            ->setBody((string) file_get_contents($path));
    }
}
