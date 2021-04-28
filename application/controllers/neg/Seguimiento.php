<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Seguimiento extends CI_Controller
{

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
			'neg/Model_cliente',
			'neg/Model_orden',
			'neg/Model_consolidado',
			'cla/Model_ciudades',
			'cla/Model_tipo_producto',
			'cla/Model_tarifas'
		);
		$helper = array('fechas_helper');

		$this->load->helper($helper);
		$this->load->model($model);
	}

	public function pendientes()
	{

		$this->data['titulo'] =  "Listado de Ordenes";
		$this->data['view'] = "neg/seguimiento/index/pendientes";
		$this->data['menu'] = "neg";
		$this->data['sub_menu'] = "seg";
		$this->data['pendiente'] = $this->Model_orden->getOrdenesList(array(1));

		$this->load->view('layout/content', $this->data);
	}

	public function consolidados()
	{

		$this->data['titulo'] =  "Listado de Ordenes";
		$this->data['view'] = "neg/seguimiento/index/consolidado";
		$this->data['menu'] = "neg";
		$this->data['sub_menu'] = "con";
		$this->data['consolidado'] = $this->Model_consolidado->getOrdenesList(array(0, 1));

		$this->load->view('layout/content', $this->data);
	}

	public function enviadas()
	{

		$this->data['titulo'] =  "Listado de Ordenes";
		$this->data['view'] = "neg/seguimiento/index/enviados";
		$this->data['menu'] = "neg";
		$this->data['sub_menu'] = "env";
		$this->data['enviado'] = $this->Model_orden->getOrdenesList(array(2));

		$this->load->view('layout/content', $this->data);
	}

	public function recibidas()
	{

		$this->data['titulo'] =  "Listado de Ordenes";
		$this->data['view'] = "neg/seguimiento/index/recibidos";
		$this->data['menu'] = "neg";
		$this->data['sub_menu'] = "rec";
		$this->data['recibido'] = $this->Model_orden->getOrdenesList(array(3));

		$this->load->view('layout/content', $this->data);
	}

	public function createConsolidado()
	{
		$datos = array('anio' => date("Y"), 'user' => $this->session->userdata('usuario'));
		$id = $this->Model_consolidado->crearNuevo($datos);

		redirect("neg/seguimiento/seguimientoConsolidado/" . $id);
	}

	public function seguimientoConsolidado($consolidado)
	{
		$this->data['view'] = "neg/seguimiento/consolidado/seguimiento";
		$this->data['menu'] = "neg";
		$this->data['sub_menu'] = "con";
		$this->data['consolidado'] = $consolidado;
		$this->data['titulo'] =  "Consolidado #" . $consolidado;
		$this->data['resultados'] = $this->Model_consolidado->getConsolidado($consolidado);
		$this->data['action'] = site_url('neg/seguimiento/editConsolidado');

		$this->load->view('layout/content', $this->data);
	}

	public function asignarGuiaConsolidado()
	{
		$consolidado = $this->input->post('consolidado');
		$orden = $this->input->post('orden');

		$datos = array('orden' => $orden, 'consolidado' => $consolidado);

		if ($this->Model_consolidado->asignarGuia($datos)) {
			return true;
		} else {
			return false;
		}
	}

	public function quitarGuiaConsolidado()
	{
		$consolidado = $this->input->post('consolidado');
		$orden = $this->input->post('orden');

		if ($this->Model_consolidado->quitarGuia($consolidado, $orden)) {
			return true;
		} else {
			return false;
		}
	}

	public function asignarGuiaMadre()
	{
		$consolidado = $this->input->post('consolidado');
		$orden = $this->input->post('orden');

		if ($this->Model_consolidado->limpiarGuiaMadre($consolidado, $orden)) {
			if ($this->Model_consolidado->asignarGuiaMadre($consolidado, $orden)) {
				return true;
			} else {
				return false;
			}
		} else {
			return false;
		}
		
		
	}

	public function editConsolidado()
	{
		$consolidado = $this->input->post('consolidado');
		$referencia = $this->input->post('referencia');
		$observaciones = $this->input->post('observaciones');

		$datos = array('no_referencia' => $referencia, 'observaciones' => $observaciones);

		if ($this->Model_consolidado->editarConsolidado($consolidado, $datos)) {
			$this->session->set_flashdata('noti_alert', 'color success');
			$this->session->set_flashdata('noti_titulo', "Exito");
			$this->session->set_flashdata('noti_descrip', 'Datos actualizados exitosamente.');
		} else {
			$this->session->set_flashdata('noti_alert', 'color danger');
			$this->session->set_flashdata('noti_titulo', "Error");
			$this->session->set_flashdata('noti_descrip', 'No se actualizo el registro.');
		}
		redirect("neg/seguimiento/seguimientoConsolidado/" . $consolidado);
	}

	public function cambiarEstadoOrden()
	{
		$orden = $this->input->post('orden');
		$estado = $this->input->post('estado');
		$regresa = $this->input->post('regresa');

		if (strstr($orden, '-')) {
			$orden = explode("-", $orden)[2];
		}

		$descripion =  "actualizada";
		switch ($estado) {
			case '1':
				$descripion = "Completada";
				break;
			case '2':
				$descripion = "Enviada";
				break;
			case '3':
				$descripion = "Recibida";
				break;
			case '4':
				$descripion = "Finalizada";
				break;
		}

		$class = "primary";
		if ($regresa == 1) {
			$class = "warning";
		}

		$datos = array('estado' => $estado);
		if ($this->Model_orden->actualizarOrden($orden, $datos)) {
			$this->session->set_flashdata('noti_alert', 'color ' . $class);
			$this->session->set_flashdata('noti_titulo', "Orden actualizada");
			if ($regresa == 1) {
				$this->session->set_flashdata('noti_descrip', 'La orden ha regreado a estado: ' . $descripion);
			} else {
				$this->session->set_flashdata('noti_descrip', 'La orden ha sido ' . $descripion);
			}

			return true;
		} else {
			$this->session->set_flashdata('noti_alert', 'color danger');
			$this->session->set_flashdata('noti_titulo', "Error");
			$this->session->set_flashdata('noti_descrip', 'No se actualizo la orden.');
			return false;
		}
	}
}
