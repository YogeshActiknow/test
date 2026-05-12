<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {
	public function __construct() {
		parent::__construct();

		$this->load->model('Profile_Model');
	}

	public function fetchEditProfile(){
		$id = $this->security->xss_clean($this->input->post('id')); 
		echo json_encode($this->Profile_Model->fetchEditProfile($id));
		exit();
	}

	public function saveProfile(){
		$data = $this->security->xss_clean($this->input->post('profile')); 
		echo $this->Profile_Model->saveProfile($data);
		exit();
	}
}
	
?>