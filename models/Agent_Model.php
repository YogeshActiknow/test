<?php

class Agent_Model extends CI_Model {
    
  	function __construct() {
        parent::__Construct();
     
    }

    public function enrollment($data=""){
    	if($this->uri->segment(3) == base64_encode("colaM1")){
    		$query	=	$this->db
							->select(['id', 'intake_H4', 'intake_K4', 'intake_H5', 'intake_K5', 'created_on', 'modify_on'])
							->from('tbl_clients')
							->where('created_by', $this->session->userdata('admin_id'))
							->where('active', '1')
							->where('spouse', '2')
							->where('type', '10')
							->get();	
    	} else if($this->uri->segment(3) == base64_encode("colaM2")){
    		$query	=	$this->db
							->select(['id', 'intake_H4', 'intake_K4', 'intake_H5', 'intake_K5', 'created_on', 'modify_on'])
							->from('tbl_clients')
							->where('created_by', $this->session->userdata('admin_id'))
							->where('active', '1')
							->where('spouse', '2')
							->where('type', '11')
							->get();	
    	} else if($this->uri->segment(3) == base64_encode("colaM3")){
    		$query	=	$this->db
							->select(['id', 'intake_H4', 'intake_K4', 'intake_H5', 'intake_K5', 'created_on', 'modify_on'])
							->from('tbl_clients')
							->where('created_by', $this->session->userdata('admin_id'))
							->where('active', '1')
							->where('spouse', '2')
							->where('type', '12')
							->get();	
    	} else if($this->uri->segment(3) == base64_encode("colaM4")){
    		$query	=	$this->db
							->select(['id', 'intake_H4', 'intake_K4', 'intake_H5', 'intake_K5', 'created_on', 'modify_on'])
							->from('tbl_clients')
							->where('created_by', $this->session->userdata('admin_id'))
							->where('active', '1')
							->where('spouse', '2')
							->where('type', '13')
							->get();		
    	} else if($this->uri->segment(3) == base64_encode("colaM5")){
    		$query	=	$this->db
							->select(['id', 'intake_H4', 'intake_K4', 'intake_H5', 'intake_K5', 'created_on', 'modify_on'])
							->from('tbl_clients')
							->where('created_by', $this->session->userdata('admin_id'))
							->where('active', '1')
							->where('spouse', '2')
							->where('type', '14')
							->get();		
    	} else {
    		$query	=	$this->db
							->select(['id', 'intake_H4', 'intake_K4', 'intake_H5', 'intake_K5', 'created_on', 'modify_on'])
							->from('tbl_clients')
							->where('created_by', $this->session->userdata('admin_id'))
							->where('active', '1')
							->where('spouse', '2')
							->where('type', '15')
							->get();		
    	}			
		return $query->result();
		exit();
	}

	public function SingleEnrollment($data=""){ 
		if($this->uri->segment(3) == base64_encode("colaS1")){
    		$query	=	$this->db
							->select(['id', 'intake_H4', 'intake_H5', 'created_on', 'modify_on'])
							->from('tbl_clients')
							->where('created_by', $this->session->userdata('admin_id'))
							->where('active', '1')
							->where('spouse', '1')
							->where('type', '1')
							->get();
    	} else if($this->uri->segment(3) == base64_encode("colaS2")){
    		$query	=	$this->db
							->select(['id', 'intake_H4', 'intake_H5', 'created_on', 'modify_on'])
							->from('tbl_clients')
							->where('created_by', $this->session->userdata('admin_id'))
							->where('active', '1')
							->where('spouse', '1')
							->where('type', '2')
							->get();
    	} else {
    		$query	=	$this->db
							->select(['id', 'intake_H4', 'intake_H5', 'created_on', 'modify_on'])
							->from('tbl_clients')
							->where('created_by', $this->session->userdata('admin_id'))
							->where('active', '1')
							->where('spouse', '1')
							->where('type', '3')
							->get();
    	}
		return $query->result();
		exit();
	}
}

?>