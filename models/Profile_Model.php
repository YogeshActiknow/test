<?php

class Profile_Model extends CI_Model {
    
  	function __construct() {
        parent::__Construct();
     
    }

	public function fetchEditProfile($id=""){
		$query	=	$this->db
							->select('*')
							->where('id', $id)
							->get('tbl_users'); 
		return $query->row();
		exit();
	}

	public function saveProfile($data=""){ 
		if(!empty($data['id'])){
	    	$data['modify_on'] = date('Y-m-d H:i:s');
			$sql = $this->db
							->where('id', $data['id'])
							->update('tbl_users', $data);
			if($sql == TRUE){
			    $this->session->set_userdata('admin_name', 	$data['name']);
				return "success";
				exit();
			} else {
				return FALSE;
				exit();
			}
		}
	}
}

?>