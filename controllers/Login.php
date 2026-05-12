<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
	private $secretKey = 'lOxlAa8DhrEM9UOQ8nJ9mn3GR4UvYwQXZXs4g7TwD1k=';
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Login_Model');
	}

	public function index()
	{
		if ($this->session->userdata('admin_type') == '0') {
			return redirect('admin');
		} else if ($this->session->userdata('admin_type') == '1') {
			return redirect('partner');
		} else if ($this->session->userdata('admin_type') == '2') {
			return redirect('agent');
		}
		$this->load->view('users/login');
	}

	public function loginProcess()
	{
		$data = $this->security->xss_clean($this->input->post('login'));
		echo $this->Login_Model->checkLogin($data);
		exit();
	}

	public function logout()
	{
		if (!empty($this->session->userdata('track_login_id'))) {
			$this->Login_Model->logout($this->session->userdata('track_login_id'));
		}
		$this->session->sess_destroy();
		return redirect('login');
	}

	public function changePassword()
	{
		$currentPassword 	=	$_POST["currentPassword"];
		$newPassword 		=	$_POST["newPassword"];
		$currentPassword 	= 	sha1($currentPassword);
		$newPassword 		= 	sha1($newPassword);
		$data = array('currentPassword' => $currentPassword, 'newPassword' => $newPassword);
		echo $this->Login_Model->changePassword($data);
		exit();
	}

	// FORGOT PASSWORD.
	public function mailProcess()
	{
		$data = $this->security->xss_clean($this->input->post('email'));
		echo $this->Login_Model->mailProcess($data);
		exit();
	}

	public function cnfCode()
	{
		if (empty($this->session->userdata('cnfEmail'))) {
			return redirect('login');
		}
		return $this->load->view('users/cnfCode');
		exit();
	}

	public function ResendCode()
	{
		$data = $this->security->xss_clean($this->input->post('ResendCode'));
		echo $this->Login_Model->ResendCode($data);
		exit();
	}

	public function checkCnfCode()
	{
		$data = $this->security->xss_clean($this->input->post('cnfCode'));
		echo $this->Login_Model->checkCnfCode($data);
		exit();
	}

	public function genPassword()
	{
		if (empty($this->session->userdata('cnfID'))) {
			return redirect('login');
		}
		return $this->load->view('users/genPassword');
		exit();
	}

	public function genPasswordProcess()
	{
		$newPWD 	=	$_POST["newPWD"];
		$newPWD 	= 	sha1($newPWD);
		$data 		= 	array('newPWD' => $newPWD);
		echo $this->Login_Model->genPasswordProcess($data);
		exit();
	}

	public function insertAWS()
	{
		if (!empty($_GET) && !empty($_GET['userid'])) {
			if ($this->Login_Model->insertAWS($_GET['userid'])) {
				redirect(site_url('agent'));
			}
		}
		exit();
	}

	public function genCurrentPwd()
	{
		$email = $this->security->xss_clean($this->input->post('email'));
		echo $this->Login_Model->genCurrentPwd($email);
		exit();
	}
	function sso_login()
	{
		$token = $_GET['token'];
		$name = $_GET['name'];
		$id = $_GET['id'];
		$email = $_GET['email'];
		$parts = explode('.', $token);
        if (count($parts) !== 2) {
            show_error("Invalid token format", 400);
			exit;
        }

        list($base64Payload, $signature) = $parts;

        // 3. Validate signature
        $expectedSignature = hash_hmac('sha256', $base64Payload, $this->secretKey);
        if (!hash_equals($expectedSignature, $signature)) {
            show_error("Invalid token signature", 403);
			exit;
        }

        // 4. Decode and validate payload
        $payloadJson = base64_decode($base64Payload);
        $payload = json_decode($payloadJson, true);

        if (!$payload || !isset($payload['email']) || !isset($payload['timestamp'])) {
            show_error("Malformed token payload", 400);
			exit;
        }

        // 5. Check timestamp (within 60 seconds)
        $now = time();
        if (abs($now - $payload['timestamp']) > 60) {
            show_error("Token expired", 403);
			exit;
        }

        // Optional: verify email in payload matches email in query
        if (strcasecmp($payload['email'], $email) !== 0) {
            show_error("Email mismatch", 403);
			exit;
        }

		$data = $this->Login_Model->authSAMLlogin($name, $email);
		return redirect('agent');
	}
}
