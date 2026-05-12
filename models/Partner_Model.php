<?php

class Partner_Model extends CI_Model {

  	function __construct() {
        parent::__Construct();

    }

 	public function enrollment($data=""){
		$query	=	$this->db
							->select(['id', 'name', 'email', 'contact', 'location', 'status'])
							->from('tbl_users')
							->where('created_by', $this->session->userdata('admin_id'))
							->where('active', '1')
							->get();
		return $query->result();
		exit();
	}

	public function fetchEditEnrollment($id=""){
		$query	=	$this->db
							->select(['id', 'name', 'email', 'contact', 'location', 'company'])
							->where('id', base64_decode($id))
							->get('tbl_users');
		return $query->row();
		exit();
	}

	public function saveEnrollment($data=""){
		if(empty($data['id'])){
			$data['active'] 	= $data['status'] = "1";
			$data['type'] 		= "2";
	    	$data['created_by'] = $this->session->userdata('admin_id');
	    	$data['created_on'] = date('Y-m-d H:i:s');
	    	$password 			= rand(111111111, 999999999);
			$data['password'] 	= sha1($password);
			$data['email']		= strtolower($data['email']);
			if(!filter_var($data['email'], FILTER_VALIDATE_EMAIL)){
				return "invalid_email";
	    		exit();
			}
			$query	=	$this->db
								->select('email')
								->where('email', $data['email'])
								->where('active', '1')
								->get('tbl_users');
			if($query->num_rows() > 0){
				return "exist_email";
	    		exit();
			} else {
			    $this->load->helper('mail');
				$sql = $this->db->insert('tbl_users', $data);
				if($sql == TRUE){
					$this->session->set_userdata('session_partner_error_msg', '<div class="alert alert-dismissible alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Successfully!!</strong> Record inserted.</div>');
					// Send mail function.
					$email = $data['email'];
	           		$subject = "Social Security Optimization : Login credential.";
	           		$body = '
	           		<!DOCTYPE html>
					<html>
					<head></head>
					<body>
						<table width="100%" cellspacing="0" cellpadding="0" border="0" style="font-family:calibri;margin:auto;">
							<tr>
								<td style="font-style: italic;font-family: georgia,times,times new roman,serif;font-size: 14px;">
									<p style="word-spacing: 3px;">Dear '.$data['name'].', </p>
									<p style="word-spacing: 3px;">Welcome to Social Security Optimization!</p>
									<p style="word-spacing: 3px;">Your login information to access the application is listed below. You will need this information to access the application.</p>
									<p style="word-spacing: 3px;">Application URL: https://ssogo.org/login</p>
									<p style="word-spacing: 3px;">User Name: '.$data['email'].'</p>
									<p style="word-spacing: 3px;">Password: '.$password.'</p><br>
									<p style="word-spacing: 3px;">PS - If you have any questions, please feel free to contact your administrator at <b>andy@csscs.org</b></p><br>
									<p style="word-spacing: 3px;">Thank You,</p>
									<p style="word-spacing: 3px;">Social Security Optimization Admin</p>
								</td>
							</tr>
						</table>
					</body>
					</html>';
	           		send_mail($email, $subject, $body);
	           		return "success";
	    			exit();
				} else {
					return FALSE;
	    			exit();
				}
			}
		} else {
	    	$data['modify_on'] = date('Y-m-d H:i:s');
			$sql = $this->db
							->where('id', $data['id'])
							->update('tbl_users', $data);
			if($sql == TRUE){
				$this->session->set_userdata('session_partner_error_msg', '<div class="alert alert-dismissible alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Successfully!!</strong> Record updated.</div>');
				return "success";
				exit();
			} else {
				return FALSE;
				exit();
			}
		}

	}

	public function changeStatus($id="", $value=""){
		$sql = $this->db
						->where('id', $id)
						->update('tbl_users', ['status' => $value]);
		if($sql == TRUE){
			return "changed";
			exit();
		} else {
			return FALSE;
			exit();
		}
	}

	public function deleteEnrollment($id=""){
		$sql = $this->db
						->where('id', $id)
						->update('tbl_users', ['active' => '0', 'status' => '0', 'delete_on' => date('Y-m-d H:i:s')]);
		if($sql == TRUE){
			$this->session->set_userdata('session_partner_error_msg', '<div class="alert alert-dismissible alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Successfully!!</strong> Record deleted.</div>');
			return "success";
			exit();
		} else {
			return FALSE;
			exit();
		}
	}


	/* ===================== Trash ==================== */

	public function trash($data=""){
		$query	=	$this->db
							->select(['id', 'name', 'email', 'contact', 'location', 'status'])
							->from('tbl_users')
							->order_by('id', 'DESC')
							->where('created_by', $this->session->userdata('admin_id'))
							->where('active', '0')
							->get();
		return $query->result();
		exit();
	}

	public function restoreEnrollment($id=""){
		$sql = $this->db
						->where('id', $id)
						->update('tbl_users', ['active' => '1']);
		if($sql == TRUE){
			$this->session->set_userdata('session_partner_trash_msg', '<div class="alert alert-dismissible alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Successfully!!</strong> Record restored.</div>');
			return "success";
			exit();
		} else {
			return FALSE;
			exit();
		}
	}

	public function removeEnrollment($id="", $password=""){
		$admin_id = $this->session->userdata('admin_id');
		$password = sha1($password);
		$query	=	$this->db
							->select('id')
							->where('id', $admin_id)
							->where('password', $password)
							->where('active', '1')
							->where('status', '1')
							->get('tbl_users');
		if($query->num_rows() > 0){
			$del = "DELETE tbl_users, tbl_user_logs FROM tbl_users LEFT JOIN tbl_user_logs ON tbl_users.id = tbl_user_logs.user_id WHERE tbl_users.id = $id";
			$sql = $this->db->query($del);
			if($sql == TRUE){
				$this->session->set_userdata('session_partner_trash_msg', '<div class="alert alert-dismissible alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Successfully!!</strong> Record permanently deleted.</div>');
				return "success";
				exit();
			} else {
				return FALSE;
				exit();
			}
		} else {
			return "invalid_password";
    		exit();
    	}
	}
}

?>