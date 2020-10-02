<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Clientes extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	

	public function __construct()
	{
		parent::__construct();
		hay_usuario();
		$model = array(
            'neg/Model_cliente'
        );

		$this->load->model($model);
    }

    public function buscarClientesPorNombre() 
    {
        $nombres = $this->input->post('nombres');
        $apellidos = $this->input->post('apellidos');
        
        $result = $this->Model_cliente->buscarClientesPorNombre($nombres, $apellidos);
        if ($result) {
            echo count($result);
        } else {
            echo 0;
        }
        
        
    }
    

}