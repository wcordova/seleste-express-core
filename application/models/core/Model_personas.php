<?php

/**
 * summary
 */
class Model_personas extends CI_Model
{
    /**
     * summary
     */
    function __construct()
    {
        parent::__construct();
    }

    public function create($datos)
    {
        if ($datos) {
            if ($this->db->insert('seg_personas', $datos)) {
                return $this->db->insert_id();                
            } else {
                return false;
            }
        }
    }
}
