<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Purchase extends CI_Controller {
	public function __construct() {
		parent::__construct();

		/*if(!empty($this->session->userdata('stripeName')) || !empty($this->session->userdata('stripeEmail')) || !empty($this->session->userdata('stripeContact')) || !empty($this->session->userdata('stripeAmount'))){
			return redirect('stripe/');
		}*/
		$this->load->model('Purchase_Model');
	}

	public function index(){
		if($_GET['plan'] == 'monthly' || $_GET['plan'] == 'yearly'){
			$data = $this->Purchase_Model->fetchStripeApiData();
			return $this->load->view('purchase/purchase', ['data'=>$data]);
			exit();
		} else {
			return redirect('demo/index.php/purchase-a-plan/');
			exit();
		}
	}

	public function saveEnrollment(){ 
		echo $this->Purchase_Model->saveEnrollment($this->security->xss_clean($this->input->post('data')));
		exit();
	}
}

?>