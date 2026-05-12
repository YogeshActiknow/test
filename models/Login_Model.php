<?php

class Login_Model extends CI_Model {

  	function __construct() {
        parent::__Construct();

     	$this->load->helper('mail');
    }

 	public function checkLogin($data=""){
 		$email 		=	filter_var(trim($_POST["email"]), 			FILTER_VALIDATE_EMAIL);
 		$password 	=	filter_var(trim($_POST["password"]), 		FILTER_SANITIZE_STRING);
 		$password 	= 	sha1($password);
 		$query 	=	$this->db
 							->select(['id', 'name','email', 'type'])
							->where(['email' => $email, 'password' => $password, 'status' => '1', 'active' => '1'])
							->get('tbl_users');
		if($query->num_rows() > 0){
			$data = $query->row();
			if($data->id != '' && $data->name != '' && $data->type != ''){
				$date_time = date('Y-m-d H:i:s');
				$data1 = array('user_id' => $data->id, 'login_date_time' => $date_time);
				$sql = $this->db->insert('tbl_user_logs', $data1);
				if($sql == TRUE){
					$insert_id = $this->db->insert_id();
					$this->session->set_userdata('track_login_id', $insert_id);
					$this->session->set_userdata('admin_id', 	$data->id);
					$this->session->set_userdata('admin_name', 	$data->name);
					$this->session->set_userdata('admin_email', $data->email);
					$this->session->set_userdata('admin_type', 	$data->type);
					if($data->type == '0'){
						return "login_with_admin";
						exit();
					} else if($data->type == '1'){
						return "login_with_partner";
						exit();
					} else if($data->type == '2'){
						return "login_with_agent";
						exit();
					} else {
						return FALSE;
						exit;
					}
				} else {
					return FALSE;
					exit;
				}
			}
		} else {
			return FALSE;
			exit;
		}
	}

	public function changePassword($data=""){
		$query 	=	$this->db
 							->select('id')
							->where('password', $data['currentPassword'])
							->where('id', $this->session->userdata('admin_id'))
							->get('tbl_users');
		if($query->num_rows() > 0){
			$sql = $this->db
						->where('id', $this->session->userdata('admin_id'))
						->where('password', $data['currentPassword'])
						->update('tbl_users', ['password' => $data['newPassword']]);
			if($sql == TRUE){
				return "password_changed";
				exit();
			} else {
				return FALSE;
				exit();
			}
		} else {
			return "invalid_current_password";
			exit();
		}
	}

	// FORGOT PASSWORD.
	public function mailProcess($email=""){
 		if(!filter_var($email, 	FILTER_VALIDATE_EMAIL)){
			return "invalid_email";
	    	exit();
		}
 		$query 	=	$this->db
 							->select('id')
							->where(['email' => $email, 'status' => '1', 'active' => '1'])
							->get('tbl_users');
		if($query->num_rows() > 0){
			$rand = rand(11111111, 99999999);
			$sql = $this->db
						->where('email', $email)
						->update('tbl_users', ['cnfCode' => $rand]);
			if($sql == TRUE){
				$subject = "Social Security Optimization : Password reset, confirmation code.";
	           	$body = '
	           		<!DOCTYPE html>
					<html>
					<head></head>
					<body>
						<table width="100%" cellspacing="0" cellpadding="0" border="0" style="font-family:calibri;margin:auto;">
							<tr>
								<td style="font-style: italic;font-family: georgia,times,times new roman,serif;font-size: 14px;">
									<p style="word-spacing: 3px;">Dear User, </p>
									<p style="word-spacing: 3px;">Welcome to Social Security Optimization!</p>
									<p style="word-spacing: 3px;">Your confirmation code for password resset is listed below.</p>
									<p style="word-spacing: 3px;">Confirmation code: '.$rand.'</p><br>
									<p style="word-spacing: 3px;">PS - If you have any questions, please feel free to contact your administrator at <b>andy@csscs.org</b></p><br>
									<p style="word-spacing: 3px;">Thank You,</p>
									<p style="word-spacing: 3px;">Social Security Optimization Admin</p>
								</td>
							</tr>
						</table>
					</body>
					</html>';
           		send_mail($email, $subject, $body);
           		$this->session->set_userdata('cnfEmail', $email);
	           	return "success";
	    		exit;
			} else {
				return FALSE;
				exit;
			}
		} else {
			return FALSE;
			exit;
		}
	}

	public function ResendCode($code=""){
		if(!empty($this->session->userdata('cnfEmail')) && $code == 1){
			$rand = rand(11111111, 99999999);
			$sql = $this->db
						->where('email', $this->session->userdata('cnfEmail'))
						->update('tbl_users', ['cnfCode' => $rand]);
			if($sql == TRUE){
				$subject = "Social Security Optimization : Confirmation code.";
	           	$body = '
	           		<!DOCTYPE html>
					<html>
					<head></head>
					<body>
						<table width="100%" cellspacing="0" cellpadding="0" border="0" style="font-family:calibri;margin:auto;">
							<tr>
								<td style="font-style: italic;font-family: georgia,times,times new roman,serif;font-size: 14px;">
									<p style="word-spacing: 3px;">Dear User, </p>
									<p style="word-spacing: 3px;">Welcome to Social Security Optimization!</p>
									<p style="word-spacing: 3px;">Your confirmation code for password resset is listed below.</p>
									<p style="word-spacing: 3px;">Confirmation code: '.$rand.'</p><br>
									<p style="word-spacing: 3px;">PS - If you have any questions, please feel free to contact your administrator at <b>andy@csscs.org</b></p><br>
									<p style="word-spacing: 3px;">Thank You,</p>
									<p style="word-spacing: 3px;">Social Security Optimization Admin</p>
								</td>
							</tr>
						</table>
					</body>
				</html>';
				send_mail($this->session->userdata('cnfEmail'), $subject, $body);
	           	return "success";
	    		exit;
			} else {
				return FALSE;
				exit;
			}
		} else {
			return FALSE;
			exit;
		}
	}

	public function checkCnfCode($code=""){
 		$query 	=	$this->db
 							->select('id')
							->where('cnfCode', $code)
							->where('email', $this->session->userdata('cnfEmail'))
							->get('tbl_users');
		if($query->num_rows() > 0){
			$data = $query->result();
			$this->session->unset_userdata('cnfEmail');
			foreach ($data as $key => $object){
				$this->session->set_userdata('cnfID', 	$object->id);
			}
			return "success";
			exit();
		} else {
			return FALSE;
			exit;
		}
	}

	public function genPasswordProcess($data=""){
		$sql = $this->db
					->where('id', $this->session->userdata('cnfID'))
					->update('tbl_users', ['password' => $data['newPWD']]);
		if($sql == TRUE){
			$this->session->unset_userdata('cnfID');
			$this->session->set_userdata('resetPWDsession', 'Password has been changed!! Now you can login with new password.');
			return "success";
			exit();
		} else {
			return FALSE;
			exit();
		}
	}

	public function insertAWS($key=""){
		if(!empty($key)){
			$created_date = date('Y-m-d H:i:s');
			$query 	=	$this->db
 							->select(['id', 'name'])
							->where(['sec_key' => $key, 'login_type' => '2', 'type' => '2', 'active' => '1', 'status' => '1'])
							->get('tbl_users');
			if($query->num_rows() > 0){
				$data = $query->result();
				$this->session->set_userdata('aws_user_pwd', $key);
				$this->session->set_userdata('admin_id', 	$data[0]->id);
				$this->session->set_userdata('admin_name', 	$data[0]->name);
				$this->session->set_userdata('admin_type', 	'2');
				$data1 = array('user_id' => $data[0]->id, 'login_date_time' => $created_date);
				$sql = $this->db->insert('tbl_user_logs', $data1);
				if($sql == TRUE){
					$insert_id = $this->db->insert_id();
					$this->session->set_userdata('track_login_id', $insert_id);
       				return $data[0]->id;
					exit();
				}
			} else {
				$data = array('sec_key' => $key, 'login_type' => '2', 'type' => '2', 'active' => '1', 'status' => '1', 'created_on' => $created_date);
				$sql = $this->db->insert('tbl_users', $data);
				if($sql == TRUE){
					$insert_id = $this->db->insert_id();
					$this->session->set_userdata('aws_user_pwd', $key);
					$this->session->set_userdata('admin_id', 	$data[0]->id);
					$this->session->set_userdata('admin_name', 	'AGENT');
					$this->session->set_userdata('admin_type', 	'2');
					$data1 = array('user_id' => $insert_id, 'login_date_time' => $created_date);
					$sql1 = $this->db->insert('tbl_user_logs', $data1);
					if($sql1 == TRUE){
						$insert_id1 = $this->db->insert_id();
						$this->session->set_userdata('track_login_id', $insert_id1);
	       				return $insert_id;
						exit();
					}
				} else {
					return FALSE;
					exit();
				}
			}

		}
	}

	public function genCurrentPwd($email=""){
		if(!filter_var($email, 	FILTER_VALIDATE_EMAIL)){
			return "invalid_email";
	    	exit();
		}
		$rand 		= rand(11111111, 99999999);
		$password 	= sha1($rand);
		$sql = $this->db
					->where('id', $this->session->userdata('admin_id'))
					->update('tbl_users', ['password' => $password]);
		if($sql == TRUE){
			$subject = "Social Security Optimization : Password information.";
           	$body = '
           		<!DOCTYPE html>
				<html>
				<head></head>
				<body>
					<table width="100%" cellspacing="0" cellpadding="0" border="0" style="font-family:calibri;margin:auto;">
						<tr>
							<td style="font-style: italic;font-family: georgia,times,times new roman,serif;font-size: 14px;">
								<p style="word-spacing: 3px;">Dear User, </p>
								<p style="word-spacing: 3px;">Welcome to Social Security Optimization!</p>
								<p style="word-spacing: 3px;">Your new password is listed below.</p>
								<p style="word-spacing: 3px;">Password: '.$rand.'</p><br>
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
    		exit;
		} else {
			return FALSE;
			exit;
		}
	}

	public function logout($id){
		if(!empty($id)){
			$date_time = date('Y-m-d H:i:s');
			$sql = $this->db
							->where('id', $id)
							->update('tbl_user_logs', ['logout_date_time' => $date_time]);
			if($sql == TRUE){
				//$query = "UPDATE tbl_user_logs SET logout_date_time = '$date_time' WHERE user_id = $id AND DATE(login_date_time) = '$cur_date' AND logout_date_time IS NULL";
				return 1;
				exit();
			}
		}
	}
	function authSAMLlogin($name, $email) {


        $query = $this->db
                ->select(['id', 'name', 'type'])
                ->where(['email' => $email])
                ->get('tbl_users');
        //$this->session->sess_destroy();
        if ($query->num_rows() > 0) {
            //echo 'abc';exit;
            $data = $query->row();
            if ($data->id != '' && $data->name != '' && $data->type != '') {
                $date_time = date('Y-m-d H:i:s');
                $data1 = array('user_id' => $data->id, 'login_date_time' => $date_time);
                $sql = $this->db->insert('tbl_user_logs', $data1);
                if ($sql == TRUE) {
                    $insert_id = $this->db->insert_id();
                    $this->session->set_userdata('track_login_id', $insert_id);
                    $this->session->set_userdata('admin_id', $data->id);
                    $this->session->set_userdata('admin_name', $data->name);
                    $this->session->set_userdata('admin_type', 2);
                    return 1;
                }
            }
        } else {

            $date_time = date('Y-m-d H:i:s');
            $data1 = array('name' => $name, 'email' => $email,'active'=>1,'status'=>1,'type'=>2);
            $sql = $this->db->insert('tbl_users', $data1);
            if ($sql == TRUE) {
                $insert_id = $this->db->insert_id();
                $this->session->set_userdata('track_login_id', $insert_id);
                $this->session->set_userdata('admin_id', $insert_id);
                $this->session->set_userdata('admin_name', $name);
                $this->session->set_userdata('admin_type', 2);
                return 1;
            }
        }
    }
}

?>