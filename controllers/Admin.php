<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
	public function __construct() {
		parent::__construct();

		if($this->session->userdata('admin_type') != '0'){
			return redirect('login');
		}
		$this->load->model('Admin_Model');
	}

	public function index(){
		$data['title'] = 'Admin Enrollments';
		$this->load->view('common/header', $data);
		$this->load->view('common/navbar');
		$this->load->view('common/sidebar');
		$data 	=	$this->Admin_Model->enrollment();
		return $this->load->view('admin/enrollment', ['data'=>$data]);
		exit();
	}

	public function addEnrollment($id=""){
		if(!empty($id)){
			$data['title'] 	= 	'Edit Enrollment';
			$data['data']	=	$this->Admin_Model->fetchEditEnrollment($id);
		} else {
			$data['title'] 	= 	'Add Enrollment';
		}
		$this->load->view('common/header', $data);
		$this->load->view('common/navbar');
		$this->load->view('common/sidebar');
		return $this->load->view('admin/addEnrollment');
		exit();
	}

	public function saveEnrollment(){
		$data = $this->security->xss_clean($this->input->post('data')); 
		echo $this->Admin_Model->saveEnrollment($data);
		exit();
	}

	public function changeStatus(){
		$id 		=	filter_var(trim($_POST["changeStatus"]), 	FILTER_VALIDATE_INT);
		$value 		=	trim($_POST["value"]);
		echo $this->Admin_Model->changeStatus($id, $value);
		exit();
	}

	public function deleteEnrollment(){
		$id 	=	filter_var(trim($_POST["delete_id"]), 	FILTER_VALIDATE_INT);
		echo $this->Admin_Model->deleteEnrollment($id);
		exit();
	}


	/* ===================== Trash ==================== */

	public function trash(){
		$data['title'] = 'Trash';
		$this->load->view('common/header', $data);
		$this->load->view('common/navbar');
		$this->load->view('common/sidebar');
		$data 	=	$this->Admin_Model->trash();
		return $this->load->view('admin/trash', ['data'=>$data]);
		exit();
	}

	public function restoreEnrollment(){
		$id 	=	filter_var(trim($_POST["delete_id"]), 	FILTER_VALIDATE_INT);
		echo $this->Admin_Model->restoreEnrollment($id);
		exit();
	}

	public function removeEnrollment(){
		$id 		=	filter_var(trim($_POST["delete_id"]), 	FILTER_VALIDATE_INT);
		$password 	=	trim($_POST["password"]);
		echo $this->Admin_Model->removeEnrollment($id, $password);
		exit();
	}

	/* ===================== Cron Job ==================== */

	public function setting(){
		$data['title'] = 'Setting';
		$this->load->view('common/header', $data);
		$this->load->view('common/navbar');
		$this->load->view('common/sidebar');
		$data 	=	$this->Admin_Model->setting();
		return $this->load->view('admin/setting', ['data'=>$data]);
		exit();
	}

	public function saveSetting(){ 
		$data = $this->security->xss_clean($this->input->post('data')); 
		echo $this->Admin_Model->saveSetting($data);
		exit();
	}

	/* ===================== Track ==================== */

	public function tracking(){
		if(!empty($_GET['id'])){
			$name = base64_decode($_GET['id']);
			if($name == 'Admin'){
				$data['title'] = "Admin's login detail";
				$this->load->view('common/header', $data);
				$this->load->view('common/navbar');
				$this->load->view('common/sidebar');
				$data =	$this->Admin_Model->loginTrack('0');
				return $this->load->view('admin/admin_track', ['data'=>$data]);
			} else if($name == 'Partner'){
				$data['title'] = "Partner's login detail";
				$this->load->view('common/header', $data);
				$this->load->view('common/navbar');
				$this->load->view('common/sidebar');
				$data =	$this->Admin_Model->loginTrack('1');
				return $this->load->view('admin/partner_track', ['data'=>$data]);
			} else if($name == 'Agent'){
				$data['title'] = "Agent's login detail";
				$this->load->view('common/header', $data);
				$this->load->view('common/navbar');
				$this->load->view('common/sidebar');
				$data =	$this->Admin_Model->loginTrack('2');
				return $this->load->view('admin/agent_track', ['data'=>$data]);
			}
			exit();
		}
	}

	public function fetchTrackLogin(){
		$id = $this->security->xss_clean($this->input->post('user_id')); 
		$data = $this->Admin_Model->fetchTrackLogin($id);
		$arrayName = $arrayName1 = array();
		if(count($data) > 0){
			$i = 1;
			foreach($data as $key){
				$datetime1 = new DateTime($key->login_date_time);
				if(!empty($key->logout_date_time) || ($key->logout_date_time != NULL)){
					$logout_date_time = $key->logout_date_time;
					$datetime2 = new DateTime($logout_date_time);
					$interval = $datetime1->diff($datetime2);
					$elapsed = $interval->format('%a Days, %H:%I:%S');
				} else {
					$elapsed = $logout_date_time = '';
				}
				$arrayName['sn'] 				= $i;
				$arrayName['login_date_time'] 	= $key->login_date_time;
				$arrayName['logout_date_time'] 	= $logout_date_time;
				$arrayName['elapsed'] 			= $elapsed;
				array_push($arrayName1, $arrayName);
				$i++;
			}
		}
		echo json_encode($arrayName1);
		exit();
	}

	/* ======================== Purchase Order ======================== */

	public function orders(){
		$data['title'] = 'Purchase Order';
		$this->load->view('common/header', $data);
		$this->load->view('common/navbar');
		$this->load->view('common/sidebar');
		$data 	=	$this->Admin_Model->orders();
		return $this->load->view('admin/orders', ['data'=>$data]);
		exit();
	}

	public function assignAsPartner(){
		$id 	=	filter_var(trim($_POST["assignId"]), 	FILTER_VALIDATE_INT);
		echo $this->Admin_Model->assignAsPartner($id);
		exit();
	}
}

?>