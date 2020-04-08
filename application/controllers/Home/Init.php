<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Init extends CI_Controller {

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
		$model = array('core/Model_usuarios');

		$this->load->library('usuarios');
		$this->load->model($model);
	}
	public function index()
	{

		$this->load->view('login/inicio');
	}

	function login()
	{
		$name = $this->input->post('username');
		$pass = base64_decode($this->input->post('password'), TRUE);

		$data = array(
			'usu.name'     => $name,
			'usu.pass'	 => sha1($pass),
			'usu.inactivo' => 0,
			'usu.fecha_expira >=' => date("Y-m-d")
		);

		$resultados = $this->Model_usuarios->validar($data);

		if($resultados <>""){
			$nombre		= $resultados->nombres.' '.$resultados->apellidos;
			$email 		= $resultados->email;
			$usuario 	= $resultados->usuario;
			//$user 		= $resultados->name;
			$rol 		= $resultados->rol;
			//$tipo 		= $resultados->tipo_persona;

			$this->usuarios->crearSession($nombre, $email, $usuario, $rol);
			redirect(site_url('Home/init/principal'));
		}else{
			$this->session->set_flashdata('ilogin', 'Credenciales Invalidas');
			redirect(site_url('login'));
		}	
		
	}

	function principal()
	{
		$this->data['menu'] = "init";
		$this->data['titulo'] = "Bienvido";
		$this->load->view('layout/content',$this->data);
	}

	function salir()
	{
		$this->usuarios->borrarSession();
		session_destroy();
		redirect(site_url('login'));
	}

	public function construccion()
	{        
		$this->data['vista'] = "en_construccion";

		$this->load->view('layout/content');
	}


}
