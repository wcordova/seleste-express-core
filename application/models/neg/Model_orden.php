<?php

/**
 * summary
 */
class Model_orden extends CI_Model
{
    /**
     * summary
     */
    function __construct()
    {
        parent::__construct();
    }

    public function getData($orden = "")
    {
        if ($orden != "") {
            return $this->db
                        ->where('orden', $orden)
                        ->get('neg_orden')
                        ->row();
        } else {
            return $this->db
                        ->get('neg_orden')
                        ->result();
        }
        
    }

    public function create($datos)
    {
        if ($datos) {
            if ($this->db->insert('neg_orden', $datos)) {
                return $this->db->insert_id();                      
            } else {
                return false;
            }
        }
    }

    public function edit($orden,$datos)
    {
        if ($datos) {
            $this->db->where('orden', $orden);            
            if ($this->db->update('neg_orden', $datos)) {
                return true;             
            } else {
                return false;
            }
        } 
    }


}
