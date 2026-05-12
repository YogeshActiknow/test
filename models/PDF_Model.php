<?php

class PDF_Model extends CI_Model {

  	function __construct() {
        parent::__Construct();

    }

    public function generateImage($id = "") {
	    // Query to fetch data from tbl_clients
	    $query = "SELECT ss_C71, ss_D71, ss_C72, ss_D72, ss_C73, ss_D73, opOutput_C5, opOutput_C6, opOutput_C7, plan_C18, plan_D18, plan_E18, plan_C19, plan_D19, plan_E19, plan_C20, plan_D20, plan_E20,current_H11,current_H12,current_H13,current_H14,intake_H33,current_H10,opInput_H13,current_H14
	              FROM tbl_clients WHERE id = ?";
	    $run = $this->db->query($query, array(base64_decode($id)));
	    $clientData = $run->row(); // Fetch single row from tbl_clients

	    // Query to fetch data from tbl_api_data
	    $query1 = "SELECT * FROM tbl_api_data WHERE client_id = ? order by type asc";
	    $run1 = $this->db->query($query1, array($id));
	    $apiData = $run1->result(); // Fetch multiple records from tbl_api_data

	    // Return both results in an associative array
	    return [
	        'clientData' => $clientData,
	        'apiData' => $apiData
	    ];
	}

	public function fetchMarriedRecords($id=""){
		// Hide Client's record after generate reports.
		$sel = 	$this->db
 						->select(['id', 'change_setting'])
						->where(['id' => 1])
						->get('tbl_cron_job');
		if($sel->num_rows() > 0){
			$rslt = $sel->row();
			if($rslt->change_setting == 0){
				$this->db
						->where('id', base64_decode($id))
						->update('tbl_clients', ['active' => '0', 'gen_report' => '1']);
			}
			$query	= "SELECT tc.*, taH18.age as ageH18, taK18.age as ageK18, taH19.age as ageH19, taK19.age as ageK19, taH20.age as ageH20, taK20.age as ageK20, taH21.age as ageH21, taK21.age as ageK21 FROM tbl_clients tc
				LEFT JOIN tbl_age taH18 ON taH18.id = tc.intake_H18
				LEFT JOIN tbl_age taK18 ON taK18.id = tc.intake_K18
				LEFT JOIN tbl_age taH19 ON taH19.id = tc.intake_H19
				LEFT JOIN tbl_age taK19 ON taK19.id = tc.intake_K19
				LEFT JOIN tbl_age taH20 ON taH20.id = tc.intake_H20
				LEFT JOIN tbl_age taK20 ON taK20.id = tc.intake_K20
				LEFT JOIN tbl_age taH21 ON taH21.id = tc.intake_H21
				LEFT JOIN tbl_age taK21 ON taK21.id = tc.intake_K21
				WHERE tc.id = ?";

			$run = $this->db->query($query, array(base64_decode($id)));
			return $run->row();
			exit();
		} else {
			return FALSE;
			exit();
		}
	}

	public function fetchSingleRecords($id=""){
		// Hide Client's record after generate reports.
		$sel = 	$this->db
 						->select(['id', 'change_setting'])
						->where(['id' => 1])
						->get('tbl_cron_job');
		if($sel->num_rows() > 0){
			$rslt = $sel->row();
			if($rslt->change_setting == 0){
				$this->db
						->where('id', base64_decode($id))
						->update('tbl_clients', ['active' => '0', 'gen_report' => '1']);
			}
			$query	= "SELECT tc.*,taH9.age as ageH9, taH18.age as ageH18, taH19.age as ageH19, taH20.age as ageH20, taH21.age as ageH21 FROM tbl_clients tc
				LEFT JOIN tbl_age taH9 ON taH9.id = tc.intake_H9
				LEFT JOIN tbl_age taH18 ON taH18.id = tc.intake_H18
				LEFT JOIN tbl_age taH19 ON taH19.id = tc.intake_H19
				LEFT JOIN tbl_age taH20 ON taH20.id = tc.intake_H20
				LEFT JOIN tbl_age taH21 ON taH21.id = tc.intake_H21
				WHERE tc.id = ?";

			$run = $this->db->query($query, array(base64_decode($id)));
			return $run->row();
			exit();
		} else {
			return FALSE;
			exit();
		}
	}
}

?>