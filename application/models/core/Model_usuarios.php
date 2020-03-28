<?php

/**
 * summary
 */
class Model_usuarios extends CI_Model
{
    /**
     * summary
     */
    function __construct()
    {
        parent::__construct();
    }

    public function getData($usuario = 0)
    {
        if ($usuario > 0) {
            return $this->db
                ->where('usuario', $usuario)
                ->get('seg_usuarios')
                ->row();
        } else {
            return $this->db
                        ->get('seg_usuarios')
                        ->result();
        }
        
    }

    public function create($datos)
    {
        if ($datos) {
            if ($this->db->insert('seg_usuarios', $datos)) {
                return $this->db->insert_id();                
            } else {
                return false;
            }
        }
    }

    public function edit($usuario,$datos)
    {
        if ($datos) {
            $this->db->where('usuario', $usuario);            
            if ($this->db->update('seg_usuarios', $datos)) {
                return true;             
            } else {
                return false;
            }
        } 
    }

}
