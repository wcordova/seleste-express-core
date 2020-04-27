<?php

/**
 * summary
 */
class Model_tarifas extends CI_Model
{
    /**
     * summary
     */
    function __construct()
    {
        parent::__construct();
    }

    public function getData($tarifa = "")
    {
        if ($tarifa != "") {
            return $this->db
                        ->where('tarifa', $tarifa)
                        ->get('cla_tarifas')
                        ->row();
        } else {
            return $this->db
                        ->get('cla_tarifas')
                        ->result();
        }
        
    }

    public function create($datos)
    {
        if ($datos) {
            if ($this->db->insert('cla_tarifas', $datos)) {
                return true;          
            } else {
                return false;
            }
        }
    }

    public function edit($tarifa,$datos)
    {
        if ($datos) {
            $this->db->where('tarifa', $tarifa);            
            if ($this->db->update('cla_tarifas', $datos)) {
                return true;             
            } else {
                return false;
            }
        } 
    }

}
