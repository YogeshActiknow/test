<?php

class Admin_Model extends CI_Model {
    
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
			$data['status'] 	= $data['active'] 	= $data['type'] = "1";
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
					$this->session->set_userdata('session_admin_error_msg', '<div class="alert alert-dismissible alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Successfully!!</strong> Record inserted.</div>');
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
				$this->session->set_userdata('session_admin_error_msg', '<div class="alert alert-dismissible alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Successfully!!</strong> Record updated.</div>');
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
			$this->session->set_userdata('session_admin_error_msg', '<div class="alert alert-dismissible alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Successfully!!</strong> Record deleted.</div>');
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
			$this->session->set_userdata('session_admin_trash_msg', '<div class="alert alert-dismissible alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Successfully!!</strong> Record restored.</div>');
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
				$this->session->set_userdata('session_admin_trash_msg', '<div class="alert alert-dismissible alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Successfully!!</strong> Record permanent deleted.</div>');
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

	/* ===================== Setting ==================== */

	public function setting($data=""){
		$query	=	$this->db
							->select(['id', 'cron_days', 'change_setting'])
							->from('tbl_cron_job')
							->where('id', 1)
							->get();					
		return $query->result();
		exit();
	}

	public function saveSetting($data=""){ 
		if(isset($data['change_setting'])){ 
			$change_setting = 1;
		} else {
			$change_setting = 0;
		}

		//echo $change_setting; exit;
		$query = "UPDATE tbl_cron_job SET change_setting = ".$change_setting.", cron_days = ".$data['cron_days']." WHERE id = 1";  
		$sql = $this->db->query($query);
		if($sql == TRUE){
			$this->session->set_userdata('session_cron_error_msg', '<div class="alert alert-dismissible alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Successfully!!</strong> Changes applied.</div>');
			return "success";
			exit();
		} else {
			return FALSE;
			exit();
		}
	}

	/* ===================== Track ==================== */

	public function loginTrack($type=""){
		$query = "SELECT 
				tbl_user_logs.user_id,
				tbl_users.name,
				COUNT(tbl_user_logs.user_id) AS total_login,
				MAX(tbl_user_logs.login_date_time) AS recent_login_date
				FROM tbl_user_logs 
				LEFT JOIN tbl_users ON tbl_user_logs.user_id = tbl_users.id 
				WHERE tbl_users.type = '$type' 
				AND tbl_users.active = '1' 
				AND DATE(tbl_user_logs.login_date_time) > DATE(NOW() - INTERVAL 30 DAY) 
				GROUP BY tbl_user_logs.user_id";
		$track = $this->db->query($query);
		return $track->result();
		exit();
	}

	public function fetchTrackLogin($id=""){
		$query	=	$this->db
							->select(['login_date_time', 'logout_date_time'])
							->from('tbl_user_logs')
							->where('user_id', $id)
							->where('login_date_time BETWEEN DATE_SUB(NOW(), INTERVAL 30 DAY) AND NOW()')
							->get();					
		return $query->result();
		exit();
	}

	/* ===================== Purchase Order ==================== */

	public function orders($data=""){
		$query	=	$this->db->select('*')
							->from('tbl_users_purchase')
							->where('status', '0')
							->get();					
		return $query->result();
		exit();
	}

	public function assignAsPartner($id=""){
		if(!empty($id)){
			set_time_limit(0);
        	ini_set('memory_limit', '-1');

			$query = $this->db->select('*')->where('id', $id)->get('tbl_users_purchase');
			$inArr = array();
			if($query->num_rows() > 0){
				$data = $query->row(); 

				$sel = $this->db->select('id')->where('email', $data->email)->get('tbl_users');
				$inArr['active'] 			= $inArr['status'] = $inArr['type'] = '1';
				$inArr['name'] 				= $data->name;
				$inArr['email'] 			= $data->email;
				$inArr['contact'] 			= $data->contact;
				$inArr['plan_price'] 		= $data->plan_amount;
				$inArr['plan_subscription'] = $data->plan_subscription;
				$inArr['created_by'] 		= 1;
				$password 					= rand(111111111, 999999999);
				$inArr['password'] 			= sha1($password);

				if($sel->num_rows() > 0){
					$inArr['modify_on'] = date('Y-m-d H:i:s');
					$this->db->where('email', $data->email)->update('tbl_users', $inArr);
				} else {
					$this->load->helper('mail');

					$inArr['created_on'] = date('Y-m-d H:i:s');
					
					$this->db->insert('tbl_users', $inArr);
					// Send mail function.
	           		$subject = "Social Security Optimization : Login credential.";
	           		$body = '
	           		<!DOCTYPE html>
					<html>
					<head></head>
					<body>
						<table width="100%" cellspacing="0" cellpadding="0" border="0" style="font-family:calibri;margin:auto;">
							<tr>
								<td style="font-style: italic;font-family: georgia,times,times new roman,serif;font-size: 14px;">
									<p style="word-spacing: 3px;">Dear '.$inArr['name'].', </p>
									<p style="word-spacing: 3px;">Welcome to Social Security Optimization!</p>
									<p style="word-spacing: 3px;">Your login information to access the application is listed below. You will need this information to access the application.</p>
									<p style="word-spacing: 3px;">Application URL: http://52.89.164.142/ssov2/login</p>
									<p style="word-spacing: 3px;">User Name: '.$inArr['email'].'</p>
									<p style="word-spacing: 3px;">Password: '.$password.'</p><br>
									<p style="word-spacing: 3px;">PS - If you have any questions, please feel free to contact your administrator at <b>andy@csscs.org</b></p><br>
									<p style="word-spacing: 3px;">Thank You,</p>
									<p style="word-spacing: 3px;">Social Security Optimization Admin</p>
								</td>
							</tr>
						</table>
					</body>
					</html>';
	           		send_mail($inArr['email'], $subject, $body); 
				}
				$this->db->set('status', '1')->where('id', $id)->update('tbl_users_purchase'); 
				$this->session->set_userdata('session_admin_error_msg', '<div class="alert alert-dismissible alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Successfully,</strong> Record assigned as a partner.</div>');
				return "success";
		    	exit();
			}
		}
	}
}

?>