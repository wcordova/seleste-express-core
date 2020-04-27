<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tarifas extends CI_Controller {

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
		$model = array('cla/Model_tarifas','cla/Model_tipo_producto','cla/Model_tarifas','cla/Model_paises','cla/Model_ciudades');		

		$this->load->model($model);
	}

	public function index()
	{
		$this->data['titulo'] = "Mantenimiento de tarifas";
		$this->data['view'] = "cla/tarifas/index";
		$this->data['menu'] = "cla";
		$this->data['sub_menu'] = "tarifa";
		$this->data['resultados'] = $this->Model_tarifas->getData();
		
		$this->load->view('layout/content', $this->data);
	}
	

}