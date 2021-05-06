<?php
defined('BASEPATH') or exit('No direct script access allowed');

require "vendor/autoload.php";

use Dompdf\Dompdf;

class Reportes extends CI_Controller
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
			'cla/Model_ciudades',
			'cla/Model_tipo_producto',
			'cla/Model_tarifas'
		);
		$helper = array('fechas_helper');

		$this->load->helper($helper);
		$this->load->model($model);

		$this->generar_pdf = true;
	}

	public function printOrden($orden)
	{
		//$orden = $this->input->post('orden');
		$datosOrden = $this->Model_orden->getData($orden);
		$this->data['orden'] = $orden;

		$this->data['datosOrden'] = $datosOrden;

		$nombre = "Orden #".$orden;
		
		if (true) {
			$html = $this->load->view('neg/orden/print/orden', $this->data, true);

			$dompdf = new DOMPDF(); //if you use namespaces you may use new \DOMPDF()
			$dompdf->set_paper('A4', 'portrait');
			$dompdf->load_html($html, 'UTF-8');
			$dompdf->render();
			$dompdf->stream($nombre, array("Attachment" => 0));
		} else {
			$this->load->view('neg/orden/print/orden', $this->data);
		}
		
	}
}
