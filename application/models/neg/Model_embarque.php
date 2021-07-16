<?php

/**
 * summary
 */
class Model_embarque extends CI_Model
{
    /**
     * summary
     */
    function __construct()
    {
        parent::__construct();
    }

    public function getData($embarque = "")
    {
        if ($embarque != "") {
            return $this->db
                ->where('embarque', $embarque)
                ->get('neg_embarque')
                ->row();
        } else {
            return $this->db
                ->get('neg_embarque')
                ->result();
        }
    }


    public function create($datos)
    {
        if ($this->db->insert('neg_embarque', $datos)) {
            return true;
        } else {
            return false;
        }
    }

    public function edit($embarque, $datos)
    {
        $this->db->where('embarque', $embarque);
        if ($this->db->update('neg_embarque', $datos)) {
            return true;
        } else {
            return false;
        }
    }
}
