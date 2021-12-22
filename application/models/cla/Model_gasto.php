<?php 
/**
 * 
 */
class Model_gasto extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function getTipoGasto($tipoGasto = 0)
	{

		if ($tipoGasto > 0) {
			return $this->db 
						->where('tipo_gasto', $tipoGasto)
						->get('tipo_gasto')
						->row();
		} else {
			return $this->db 
						->get('tipo_gasto')
						->result();
		}
	}

    public function agregarGasto($datos)
    {
    	if ($this->db->insert('gasto', $datos)) {
    		return true;
    	} else {
    		return false;
    	}
    }



    public function getGastos($orden, $gasto = 0)
    {
    	if ($orden > 0) {
    		$this->db->where('a.orden', $orden);
    	}

    	if ($gasto > 0) {
    		$this->db->where('a.gasto', $gasto);
    	}

    	return $this->db
    				->select('*')
    				->from('gasto a')
    				->join('tipo_gasto b', 'b.tipo_gasto = a.tipo_gasto')
    				->get()
    				->result();
    }


    public function eliminarItemDetalle($detalle)
    {
        $this->db->where('detalle', $detalle);
        if ($this->db->delete('neg_detalle_orden')) {
            return true;
        } else {
            return false;
        }
    }


    public function eliminarGasto($gasto)
    {
    	if ($gasto > 0) {
    		$this->db->where('gasto', $gasto);
    		if ($this->db->delete('gasto')) {
    			return true;
    		} else {
    			return false;
    		}
    	}
    }

    public function actualizarGasto($datos, $gasto)
    {
        $this->db->where('gasto', $gasto);
        if ($this->db->update('gasto', $datos)) {
           return true;
        } else {
            return false;
        }
    }
}

?>