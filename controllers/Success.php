<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Success extends CI_Controller {
	public function __construct() {
		parent::__construct();
	}

	public function index(){ 
		if(!empty($_SESSION['paymentComplete'])){
			return $this->load->view('stripe/payment-success');
		} else {
			return redirect('purchase/');
		}
		exit();
	}

	public function paymentFailed(){
		$this->session->unset_userdata('stripeName');
   		$this->session->unset_userdata('stripeEmail');
   		$this->session->unset_userdata('stripeContact');
   		$this->session->unset_userdata('stripePlanId');
   		$this->session->unset_userdata('stripeAmount');
		return $this->load->view('stripe/payment-failed');
		exit();
	}
}

?>