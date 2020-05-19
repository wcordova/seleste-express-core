<?php

/**
 * summary
 */
class Model_tipo_cambio extends CI_Model
{
    /**
     * summary
     */
    function __construct()
    {
        parent::__construct();
    }

    public function getData()
    {
        return $this->db
                    ->limit(1)
                    ->order_by('tipo_cambio','desc')
                    ->get('cla_tipo_cambio')
                    ->row();
    }

    public function create($datos)
    {
        if ($datos) {
            if ($this->db->insert('cla_tipo_cambio', $datos)) {
                return true;          
            } else {
                return false;
            }
        }
    }

    public function existeCambioDelDia($fecha)
    {
        return $this->db
                    ->limit(1)
                    ->where('fecha_cambio',$fecha)
                    ->get('cla_tipo_cambio')
                    ->row();
    }

}
