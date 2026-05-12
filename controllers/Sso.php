<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Sso extends CI_Controller {

    // Generate token & redirect to RAOGO
    public function login_to_raogo()
    {
        if (!$this->session->userdata('admin_id')) {
            redirect('login');
        }

        $admin_name  = $this->session->userdata('admin_name');
        $admin_email = $this->session->userdata('admin_email');

        $key = $this->config->item('jwt_key');
        
        if (empty($key)) {
            die("JWT key missing in config");
        }

        $payload = [
            'iss' => 'ssogo.org',
            'aud' => 'raogo.org',
            'iat' => time(),
            'exp' => time() + 300,
            'data' => [
                'email' => $admin_email,
                'name'  => $admin_name
            ]
        ];

        $token = JWT::encode($payload, $key, 'HS256');

        // Secure POST transfer
        echo '
        <form id="ssoForm" method="POST" action="https://raogo.org/sso/receive">
            <input type="hidden" name="token" value="'.$token.'">
        </form>
        <script>
            document.getElementById("ssoForm").submit();
        </script>';
        exit;
    }

    // Receive token from RAOGO
    public function receive()
    {
        $token = $this->input->post('token');

        if (!$token) {
            show_error('Token missing');
        }

        try {

            $key = $this->config->item('jwt_key');
            $decoded = JWT::decode($token, new Key($key, 'HS256'));
            // print_r($decoded);exit;

            if ($decoded->iss !== 'raogo.org') {
                show_error('Invalid issuer');
            }

            $user = $decoded->data;

            $userRow = $this->db->get_where('tbl_users', [
                'email' => $user->email
            ])->row();

            if (!$userRow) {
                // $this->db->insert('users', [
                //     'email' => $user->email,
                //     'name'  => $user->name
                // ]);
                // $user_id = $this->db->insert_id();
                show_error('user not exists');
            } else {
                $user_id = $userRow->id;
            }

            $date_time = date('Y-m-d H:i:s');

            $this->db->insert('tbl_user_logs', [
                'user_id'         => $user_id,
                'login_date_time' => $date_time
            ]);

            $track_login_id = $this->db->insert_id();

            $this->session->set_userdata([
                'track_login_id' => $track_login_id,
                'admin_id'       => $user_id,
                'admin_name'     => $userRow->name,
                'admin_email'    => $userRow->email,
                'admin_type'     => $userRow->type,
                'logged_in'      => TRUE
            ]);

            redirect('agent');

        } catch (Exception $e) {
            show_error('Invalid or Expired Token');
        }
    }

    public function receive1()
    {
        $token = $this->input->post('token');

        if (!$token) {
            show_error('Token missing');
        }

        try {

            $key = $this->config->item('jwt_key');
            $decoded = JWT::decode($token, $key, ['HS256']);

            if ($decoded->iss !== 'raogo.org') {
                show_error('Invalid issuer');
            }
            // Validate issuer
            if ($decoded->iss !== 'https://raogo.org') {
                show_error('Invalid issuer');
            }

            $user = $decoded->data;

            // Check if user exists
            $userRow = $this->db->get_where('users', [
                'email' => $user->email
            ])->row();

            if (!$userRow) {
                $this->db->insert('users', [
                    'email' => $user->email,
                    'name'  => $user->name
                ]);
                $user_id = $this->db->insert_id();
            } else {
                $user_id = $userRow->id;
            }

            $this->session->set_userdata([
                'user_id' => $user_id,
                'email'   => $user->email,
                'logged_in' => TRUE
            ]);

            redirect('dashboard');

        } catch (Exception $e) {
            show_error('Invalid or Expired Token');
        }
    }
}
