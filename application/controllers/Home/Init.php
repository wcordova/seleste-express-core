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

		$model = array('core/Model_usuarios','cla/Model_tipo_cambio');
		$this->load->model($model);

		$lib = array('usuarios','Nusoap_library');
		$this->load->library($lib);
	}

	public function index()
	{
		$this->load->view('login/inicio');
	}

	function login()
	{
		$name = $this->input->post('username');
		$posted = (string) $this->input->post('password');
		$plain = base64_decode($posted, TRUE);
		if ($plain === false || $plain === '') {
			$plain = $posted;
		}

		$resultados = $this->Model_usuarios->buscarActivo($name);
		$claveOk = false;
		if ($resultados) {
			$claveOk = $this->Model_usuarios->claveValida($plain, $resultados->pass);
			if (!$claveOk && $posted !== (string) $plain) {
				$claveOk = $this->Model_usuarios->claveValida($posted, $resultados->pass);
			}
		}

		if ($claveOk) {	

			$cambio = 'Q. 0.00';
			
			$nombre		= $resultados->nombres.' '.$resultados->apellidos;
			$email 		= $resultados->email;
			$usuario 	= $resultados->usuario;
			$rol 		= $resultados->rol;
			
			$this->usuarios->crearSession($nombre, $email, $usuario, $rol, $cambio);

			$fechaHoy = date('Y-m-d');
			$cambioDelDia = $this->Model_tipo_cambio->existeCambioDelDia($fechaHoy);
			
			if ($cambioDelDia == null) {
				$resultado = $this->actualizarTipoCambio();
				if ($resultado == "Error") {
					$cambioVigente =  $this->Model_tipo_cambio->getData();
					$noti_titulo = 'Error. En vigencia!';
					$cambio = $cambioVigente->cambio;
					$this->session->set_flashdata('noti_alert', 'color danger');
				} else {
					$noti_titulo = 'Actualización!';
					$cambio = $resultado;
					$this->session->set_flashdata('noti_alert', 'color success');
				}				
				
			}else{
				$noti_titulo = 'Vigente!';
				$cambio = $cambioDelDia->cambio;
				$this->session->set_flashdata('noti_alert', 'color primary');
			}
			

			$this->session->set_userdata('cambio', $cambio);
			$this->session->set_flashdata('noti_titulo', $noti_titulo);
			$this->session->set_flashdata('noti_descrip', 'Cambio al día: Q '.$cambio);
			
			redirect(site_url('home/init/principal'));
		}else{
			$this->session->set_flashdata('ilogin', 'Credenciales Invalidas');
			redirect(site_url('login'));
		}	
		
	}

	function principal()
	{
		hay_usuario();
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
		hay_usuario();
		$this->data['vista'] = "en_construccion";

		$this->load->view('layout/content');
	}

	public function actualizarTipoCambio()
	{
		$wsdlUrl = 'http://www.banguat.gob.gt/variables/ws/TipoCambio.asmx?WSDL';
		$startTime = microtime(true);
		log_message('info', 'Consumiendo WS TipoCambioDia en: '.$wsdlUrl);

		$client = new nusoap_client(
			$wsdlUrl,
			'wsdl'
		);
		$isResult = false;

		$err = $client->getError();
		if ($err) {
			log_message('error', 'Error inicializando cliente SOAP: '.$err);
		}

		$param = array();
		log_message('debug', 'Invocando TipoCambioDia con parámetros: '.json_encode($param));
		$result = $client->call('TipoCambioDia', array('parameters' => $param), '', '', false, true);

		if ($client->fault) {
			log_message('error', 'Fault SOAP en TipoCambioDia: '.json_encode($result));
		} else {
			// Check for errors
			$err = $client->getError();
			if ($err) {
				log_message('error', 'Error SOAP en TipoCambioDia: '.$err);
			} else {
				$elapsedMs = round((microtime(true) - $startTime) * 1000);
				log_message('info', 'TipoCambioDia consumido correctamente en '.$elapsedMs.' ms');
				$isResult = true;
				$resultado = $this->establecerTipoCambio($result);
				log_message('debug', 'Resultado procesado de TipoCambioDia: '.(is_scalar($resultado) ? $resultado : json_encode($resultado)));
			}
		}

		if ($isResult && $resultado != "false") {
			log_message('info', 'WS TipoCambioDia OK. Cambio: '.$resultado);
			return $resultado;
		} else {
			log_message('error', 'Consumo de WS TipoCambioDia falló');
			return "Error";
		}
		

	}

	public function establecerTipoCambio($TipoCambioDiaResult)
	{
		$cambio = 0.00;
		$fecha = "";

		foreach ((array)$TipoCambioDiaResult as $CambioDolar) {
			foreach ((array)$CambioDolar as $VarDolar) {
				$fechaws = $VarDolar['VarDolar']['fecha'];
				$cambio = $VarDolar['VarDolar']['referencia'];
				$comentario = json_encode($VarDolar);
			break;
			}
		}

		if ($cambio != 0.00 && $fechaws != "") {
			$_date = str_replace('/', '-', $fechaws);
			$fecha = date('Y-m-d', strtotime($_date));
			
			$datos = array(
					'cambio' => $cambio, 
					'fecha_cambio' => $fecha,
					'user_add' => $this->session->userdata('usuario'),
					'comentario' => $comentario
				);

			if ($this->Model_tipo_cambio->create($datos)) {
				return $cambio;
			}else{
				return "false";
			}
		}else{
			return "false";
		}



	}


}
