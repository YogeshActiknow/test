<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Partner extends CI_Controller {
	public function __construct() {
		parent::__construct();

		if($this->session->userdata('admin_type') != '1'){
			return redirect('login');
		}
		$this->load->model('Partner_Model');
	}

	public function index(){
		$data['title'] = 'Partner Enrollments';
		$this->load->view('common/header', $data);
		$this->load->view('common/navbar');
		$this->load->view('common/sidebar');
		$data 	=	$this->Partner_Model->enrollment();
		return $this->load->view('partner/enrollment', ['data'=>$data]);
		exit();
	}

	public function addEnrollment($id=""){
		if(!empty($id)){
			$data['title'] 	= 	'Edit Enrollment';
			$data['data']	=	$this->Partner_Model->fetchEditEnrollment($id);
		} else {
			$data['title'] 	= 	'Add Enrollment';
		}
		$this->load->view('common/header', $data);
		$this->load->view('common/navbar');
		$this->load->view('common/sidebar');
		return $this->load->view('partner/addEnrollment');
		exit();
	}

	public function saveEnrollment(){
		$data = $this->security->xss_clean($this->input->post('data')); 
		echo $this->Partner_Model->saveEnrollment($data);
		exit();
	}

	public function changeStatus(){
		$id 		=	filter_var(trim($_POST["changeStatus"]), 	FILTER_VALIDATE_INT);
		$value 		=	trim($_POST["value"]);
		echo $this->Partner_Model->changeStatus($id, $value);
		exit();
	}

	public function deleteEnrollment(){
		$id 	=	filter_var(trim($_POST["delete_id"]), 	FILTER_VALIDATE_INT);
		echo $this->Partner_Model->deleteEnrollment($id);
		exit();
	}


	/* ===================== Trash ==================== */

	public function trash(){
		$data['title'] = 'Trash';
		$this->load->view('common/header', $data);
		$this->load->view('common/navbar');
		$this->load->view('common/sidebar');
		$data 	=	$this->Partner_Model->trash();
		return $this->load->view('partner/trash', ['data'=>$data]);
		exit();
	}

	public function restoreEnrollment(){
		$id 	=	filter_var(trim($_POST["delete_id"]), 	FILTER_VALIDATE_INT);
		echo $this->Partner_Model->restoreEnrollment($id);
		exit();
	}

	public function removeEnrollment(){
		$id 		=	filter_var(trim($_POST["delete_id"]), 	FILTER_VALIDATE_INT);
		$password 	=	trim($_POST["password"]);
		echo $this->Partner_Model->removeEnrollment($id, $password);
		exit();
	}
}

?>