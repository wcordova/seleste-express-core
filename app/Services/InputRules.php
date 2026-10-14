<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Validación de arreglos (formulario o JSON) con el validador de CI4.
 * Los valores escalares se vuelven string: el JSON manda números y las reglas esperan texto.
 */
final class InputRules
{
    /**
     * @param array<string, array<string, mixed>|string> $rules
     * @param array<string, mixed>                       $data
     *
     * @return array<string, string>
     */
    public static function errores(array $rules, array $data): array
    {
        $validation = service('validation');
        $validation->reset();
        $validation->setRules($rules);

        if ($validation->run(self::escalares($data))) {
            return [];
        }

        /** @var array<string, string> $errores */
        $errores = $validation->getErrors();

        return $errores;
    }

    /**
     * @param array<string, string> $errores
     */
    public static function texto(array $errores): string
    {
        return 'Revise el formulario. ' . implode(' ', $errores);
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, string>
     */
    private static function escalares(array $data): array
    {
        $out = [];
        foreach ($data as $campo => $valor) {
            if (is_bool($valor)) {
                $out[$campo] = $valor ? '1' : '0';
            } elseif ($valor === null) {
                $out[$campo] = '';
            } elseif (is_scalar($valor)) {
                $out[$campo] = trim((string) $valor);
            }
        }

        return $out;
    }
}
