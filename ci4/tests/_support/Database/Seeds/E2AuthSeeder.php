<?php

declare(strict_types=1);

namespace Tests\Support\Database\Seeds;

use CodeIgniter\Database\Seeder;

class E2AuthSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->table('seg_personas')->insert([
            'persona'   => 1,
            'nombres'   => 'Ana',
            'apellidos' => 'Prueba',
            'email'     => 'ana@example.com',
        ]);

        $this->db->table('seg_usuarios')->insert([
            'usuario'  => 1,
            'persona'  => 1,
            'name'     => 'ana',
            'pass'     => sha1('secret'),
            'inactivo' => 0,
            'rol'      => 1,
        ]);

        $this->db->table('seg_personas')->insert([
            'persona'   => 2,
            'nombres'   => 'Beto',
            'apellidos' => 'Hash',
            'email'     => 'beto@example.com',
        ]);

        $this->db->table('seg_usuarios')->insert([
            'usuario'  => 2,
            'persona'  => 2,
            'name'     => 'beto',
            'pass'     => password_hash('modern', PASSWORD_DEFAULT),
            'inactivo' => 0,
            'rol'      => 1,
        ]);

        $this->db->table('seg_personas')->insert([
            'persona'   => 3,
            'nombres'   => 'Ina',
            'apellidos' => 'Activa',
            'email'     => 'ina@example.com',
        ]);

        $this->db->table('seg_usuarios')->insert([
            'usuario'  => 3,
            'persona'  => 3,
            'name'     => 'ina',
            'pass'     => sha1('secret'),
            'inactivo' => 1,
            'rol'      => 1,
        ]);

        $this->db->table('cla_tipo_cambio')->insert([
            'tipo_cambio'  => 1,
            'cambio'       => '7.80',
            'fecha_cambio' => '2026-10-13',
        ]);
    }
}
