<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stripe extends CI_Controller {
	public function __construct() {
		parent::__construct();

		if(empty($this->session->userdata('stripeName')) || empty($this->session->userdata('stripeEmail')) || empty($this->session->userdata('stripeContact')) || empty($this->session->userdata('stripePlanId')) || empty($this->session->userdata('stripeAmount'))){
	 		return redirect('purchase');
		}
		$this->load->model('Stripe_Model');
	}

	public function index(){
		return $this->load->view('stripe/stripe');
		exit();
	}

	public function stripeCheckStatus(){
		echo $this->Stripe_Model->stripeCheckStatus($this->input->post('name'), $this->input->post('email'), $this->input->post('phone'), $this->input->post('plan_id'), $this->input->post('stripe_source')); 
		exit();
	}

	public function paySuccess(){
		echo $this->Stripe_Model->paySuccess($this->input->post('email'));
		exit();
	}
}

?>