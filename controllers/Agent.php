<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Agent extends CI_Controller {
	public function __construct() {
		parent::__construct();

		if($this->session->userdata('admin_type') != '2'){
			return redirect('login');
		}
		$this->load->model('Agent_Model');
	}

	public function index(){
		$data['title'] = 'Home';
		$this->load->view('common/header', $data);
		$this->load->view('common/navbar');
		$this->load->view('common/sidebar');
		return $this->load->view('agent/index', ['data'=>$data]);
		exit();
	}

	public function married(){
		$data['title'] = 'Client Enrollment';
		$this->load->view('common/header', $data);
		$this->load->view('common/navbar');
		$this->load->view('common/sidebar');
		$data 	=	$this->Agent_Model->enrollment();
		return $this->load->view('agent/married/index', ['data'=>$data]);
		exit();
	}

	public function single(){
		$data['title'] = 'Client Enrollment';
		$this->load->view('common/header', $data);
		$this->load->view('common/navbar');
		$this->load->view('common/sidebar');
		$data 	=	$this->Agent_Model->SingleEnrollment();
		return $this->load->view('agent/single/index', ['data'=>$data]);
		exit();
	}
}

?>