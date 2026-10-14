<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Services\ServiceResult;
use Config\Api;

abstract class ApiController extends BaseController
{
    /**
     * @param array{page: int, per_page: int, total: int}|null $meta
     */
    protected function ok(mixed $data, ?array $meta = null, int $status = 200)
    {
        $body = ['data' => $data];
        if ($meta !== null) {
            $body['meta'] = $meta;
        }

        return $this->response->setStatusCode($status)->setJSON($body);
    }

    /**
     * @param array<string, string> $mensajes
     */
    protected function fail(string $error, int $status = 400, array $mensajes = [])
    {
        return $this->response->setStatusCode($status)->setJSON([
            'error'    => $error,
            'mensajes' => $mensajes === [] ? (object) [] : $mensajes,
        ]);
    }

    protected function desdeResultado(ServiceResult $result)
    {
        if ($result->ok) {
            return null;
        }

        return $this->fail($result->error, $result->status, $result->mensajes);
    }

    /**
     * @return array{0: int, 1: int}
     */
    protected function pagina(): array
    {
        $page = (int) ($this->request->getGet('page') ?? 1);
        if ($page < 1) {
            $page = 1;
        }

        $per = config(Api::class)->perPage;

        return [$page, $per > 0 ? $per : 20];
    }

    /**
     * @return array{page: int, per_page: int, total: int}
     */
    protected function meta(int $page, int $perPage, int $total): array
    {
        return [
            'page'     => $page,
            'per_page' => $perPage,
            'total'    => $total,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function input(): array
    {
        $json = $this->request->getJSON(true);
        if (is_array($json)) {
            return $json;
        }

        $post = $this->request->getPost();

        return is_array($post) ? $post : [];
    }

    protected function actor(): int
    {
        return service('apiContext')->usuarioId;
    }
}
