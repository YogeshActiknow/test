<?php

class Single_Model extends CI_Model
{

	function __construct()
	{
		parent::__Construct();
	}

	public function fetchAgeOption($year = "")
	{
		$year = $this->year_between($year);
		$this->db->select('tbl_age.id, tbl_age.age');
		$this->db->from('tbl_age');
		$this->db->join('tbl_year', 'tbl_age.tbl_year_id = tbl_year.id');
		$this->db->where('tbl_year.year', $year);
		$this->db->where('tbl_age.status', 0);
		// $this->db->order_by('tbl_age.age', 'ASC');
		$query = $this->db->get();
		return $query->result();
		exit();
	}

	// Year between 1954 to 1960.
	public function year_between($year = "")
	{
		if ($year <= 1954) {
			return 1954;
		} else if ($year >= 1960) {
			return 1960;
		} else {
			return $year;
		}
	}

	public function getIntake_H31_K31($value = "")
	{
		if ($value <= 20) {
			$value = 20;
		} else if ($value >= 30) {
			$value = 30;
		} else {
			$value = $value;
		}
		$this->db->select('reduction');
		$this->db->from('tbl_yoc');
		$this->db->where('yoc', $value);
		$query = $this->db->get();
		return $query->row();
		exit();
	}

	public function getIntake_H44_H45($intake_H41 = "", $intake_H42 = "", $intake_H43 = "", $annual_fee = "", $BridgeCurrent)
	{
		$intake_H41Array = array('1' => '20/80', '2' => '40/60', '3' => '60/40', '4' => '80/20');
		$intake_H42Array = array('1' => '15', '2' => '20', '3' => '25', '4' => '30', '5' => '35', '6' => '40');
		$intake_H43Array = array('1' => '99', '2' => '95', '3' => '90', '4' => '80', '5' => '50');

		$this->db->select('safe_initial_withdrawal AS intake_H44');
		$this->db->from('tbl_equity_allocation_new');
		$this->db->where('stock_allocation', $intake_H41Array[$intake_H41]);
		$this->db->where('time_frame', $intake_H42Array[$intake_H42]);
		$this->db->where('success_rate', $intake_H43Array[$intake_H43]);
		$this->db->where('annual_portfolio', $annual_fee);
		$query1 = $this->db->get();
		//echo $this->db->last_query();exit;

		if ($intake_H42 <= 1) {
			$intake_H42 = 1;
		} else if ($intake_H42 >= 6) {
			$intake_H42 = (6 - 1);
		} else {
			$intake_H42 = ($intake_H42 - 1);
		}
		if ($BridgeCurrent > 5)
			$intake_H42 = $intake_H42 - 1;
		$this->db->select('safe_initial_withdrawal AS intake_H45');
		$this->db->from('tbl_equity_allocation_new');
		$this->db->where('stock_allocation', $intake_H41Array[$intake_H41]);
		$this->db->where('time_frame', $intake_H42Array[$intake_H42]);
		$this->db->where('success_rate', $intake_H43Array[$intake_H43]);
		$this->db->where('annual_portfolio', $annual_fee);
		$query2 = $this->db->get();

		return array("intake_H44" => $query1->row(), "intake_H45" => $query2->row());
		exit();
	}
	public function getSwrWithoutBridgePeriod($intake_H41 = "", $intake_H42 = "", $intake_H43 = "", $annual_fee = "",$type)
	{
		$intake_H41Array = array('1' => '20/80', '2' => '40/60', '3' => '60/40', '4' => '80/20');
		$intake_H42Array = array('1' => '15', '2' => '20', '3' => '25', '4' => '30', '5' => '35', '6' => '40');
		$intake_H43Array = array('1' => '99', '2' => '95', '3' => '90', '4' => '80', '5' => '50');

		if ($type != 'swr') {
			$timeFrame = $intake_H42Array[$intake_H42];
		}else{
			$timeFrame = $intake_H42;
		}

		$this->db->select('safe_initial_withdrawal AS swrWithoutPeriod');
		$this->db->from('tbl_equity_allocation_new');
		$this->db->where('stock_allocation', $intake_H41Array[$intake_H41]);
		$this->db->where('time_frame', $timeFrame);
		$this->db->where('success_rate', $intake_H43Array[$intake_H43]);
		$this->db->where('annual_portfolio', $annual_fee);
		$query = $this->db->get();

		return array("swrWithoutPeriod" => $query->row());
		exit();
	}

	public function spouseTableDesign($year = "")
	{
		$year = $this->year_between($year);
		$query	=	$this->db
			->select(['tbl_age.id', 'tbl_age.age', 'tbl_age.spouse2'])
			->from('tbl_age')
			->join('tbl_year', 'tbl_age.tbl_year_id = tbl_year.id')
			->where('tbl_year.year', $year)
			->where('tbl_age.status', 0)
			->get();
		return $query->result();
		exit();
	}

	public function saveEnrollment($data = "")
	{
		if (empty($data['id'])) {
			$data['active'] 	= "1";
			$data['spouse'] 	= "1";
			$data['created_by'] = $this->session->userdata('admin_id');
			$data['created_on'] = $data['modify_on'] = date('Y-m-d H:i:s');
			$data['intake_H4'] 	= crypto_string('encrypt', $data['intake_H4']);
			$data['intake_H5'] 	= crypto_string('encrypt', $data['intake_H5']);
			$sql = $this->db->insert('tbl_clients', $data);
			if ($sql == TRUE) {
				$insertedId = $this->db->insert_id();
				$this->session->set_userdata('session_single_error_msg', '<div class="alert alert-dismissible alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Successfully!!</strong> Record inserted.</div>');
				return [
					'status' => 'success',
					'id'     => $insertedId,
				];
				exit();
			} else {
				return ['status' => 'error'];
				// return FALSE;
				exit();
			}
		} else {
			$data['modify_on'] = date('Y-m-d H:i:s');
			$data['intake_H4'] = crypto_string('encrypt', $data['intake_H4']);
			$data['intake_H5'] = crypto_string('encrypt', $data['intake_H5']);
			$sql = $this->db
				->where('id', $data['id'])
				->update('tbl_clients', $data);
			if ($sql == TRUE) {
				$this->session->set_userdata('session_single_error_msg', '<div class="alert alert-dismissible alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Successfully!!</strong> Record updated.</div>');
				return [
					'status' => 'success',
					'id'     => $data['id']
				];
				exit();
			} else {
				return ['status' => 'error'];
				exit();
			}
		}
	}

	public function fetchEditEnrollment($id = "")
	{
		$this->db->select('*');
		$this->db->from("tbl_clients");
		$this->db->where("id", $id);
		$query = $this->db->get();
		return $query->row();
		exit();
	}

	public function deleteEnrollment($id = "", $password = "")
	{
		$admin_id = $this->session->userdata('admin_id');
		$password = sha1($password);
		$query	=	$this->db
			->select('id')
			->where('id', $admin_id)
			->where('password', $password)
			->where('active', '1')
			->where('status', '1')
			->get('tbl_users');
		if ($query->num_rows() > 0) {
			$sql = $this->db
				->where('id', $id)
				->delete('tbl_clients');
			if ($sql == TRUE) {
				if (file_exists(FCPATH . 'docPDF/single/' . $id . '/1.png')) {
					unlink(FCPATH . 'docPDF/single/' . $id . '/1.png');
				}
				if (file_exists(FCPATH . 'docPDF/single/' . $id . '/2.png')) {
					unlink(FCPATH . 'docPDF/single/' . $id . '/2.png');
				}
				if (file_exists(FCPATH . 'docPDF/single/' . $id . '/3.png')) {
					unlink(FCPATH . 'docPDF/single/' . $id . '/3.png');

					rmdir(FCPATH . 'docPDF/single/' . $id);
				}
				$this->session->set_userdata('session_single_error_msg', '<div class="alert alert-dismissible alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Successfully!!</strong> Record Permanently deleted.</div>');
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

	// Add by 040902023
	public function fetchAgeOptionSpecific($year = "")
	{
		$year = $this->year_between($year);
		$this->db->select('tbl_age.id, tbl_age.age');
		$this->db->from('tbl_age');
		$this->db->join('tbl_year', 'tbl_age.tbl_year_id = tbl_year.id');
		$this->db->where('tbl_year.year', $year);
		$query = $this->db->get();
		return $query->result();
		exit();
	}
	// End
}
