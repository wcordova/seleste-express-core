<?php

/**
 * summary
 */
class Model_consolidado extends CI_Model
{
    /**
     * summary
     */
    function __construct()
    {
        parent::__construct();
    }

    public function crearNuevo($datos)
    {
        if ($this->db->insert('neg_consolidado', $datos)) {
            return $this->db->insert_id();
        } else {
            return false;
        }
    }


}
