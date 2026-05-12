<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ebix extends CI_Controller {
	public function __construct() {
		parent::__construct();

		if($this->session->userdata('admin_type') != '2'){
			return redirect('login');
		}
	}


	public function index()
	{
		$curl = curl_init();

		$clientState 		= $this->input->post('clientState');
		$clientCurrentAge = (int)($this->input->post('clientCurrentAge'));
		$incomeAgeFirst 			= (int)($this->input->post('incomeStartAge'));
		$this->db->select('*');
		$this->db->from('tbl_age');
		$this->db->where('tbl_age.id', $incomeAgeFirst);
		$query = $this->db->get();
		$query = $query->row_array();


		$incomeAgeFirst = $query['age'];


		$spouse = 0;
		if (!empty($this->input->post('spouse'))) {
			$spouse = ($this->input->post('spouse'));
		}
		$age = (int)($this->input->post('clientAge'));

		$clientIncomeNeeded = $this->input->post('clientIncomeNeeded');

		//$currentAge = $ageArray[$age];
		//echo $incomeAgeFirst;exit;




		curl_setopt_array($curl, array(
				CURLOPT_URL => 'https://api.annuityratewatch.com/rest/riders/v3/quote',
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => '{
"quote": {
"age": '.$age.',
"payoutAmount": '.$clientIncomeNeeded.',
"state": "MA",
"carrierCode":"RRD2D",
"benefitStartAge" : '.$incomeAgeFirst.',

"annuityTypes": [ "FIA"]
}
}',
				CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json',
					'Accept: application/json',
					'Revolut-Api-Version: 2023-09-01',
					'Authorization: Bearer 5AFB02326735A4EC0C222D98557EFC7A'
				),
			));

		$response = curl_exec($curl);
		//echo "<pre>";print_r($response);exit;

		curl_close($curl);
		$arrayResponse = json_decode($response);

		$html = '<div class="col-md-6 mt-3"> <h3 style="text-align:center;margin-bottom:9px;color:#222;">Traditional </h3>';
		$htmlOne = '<div class="col-md-6 mt-3"><h3 style="text-align:center;margin-bottom:9px;color:#222;">Performance based</h3>';
		$arrayList = array();
		$arrayValidate = array();
		$arrayValidateAmount = array();
		//echo "<pre>";print_r($arrayResponse->data->RiderQuotes);exit;
		foreach ($arrayResponse->data->RiderQuotes as $key) {
			$companyName = $key->companyName;

			if ($companyName == 'Athene IA') {
				$companyName = 'Athene';
			}
			$arrayList[] = array('quotePremium' => $key->incomeStart->quotePremium, 'companyName' => $companyName, 'annuityName' => $key->annuityName, 'bestRating' => $key->bestRating, 'isPerformanceBased' => $key->isPerformanceBased,'riderName'=>$key->riderName);
		}
		$key_values = array_column($arrayList, 'quotePremium');
		array_multisort($key_values, SORT_ASC, $arrayList);
		$html .= "<div class='row'>";
		$htmlOne .= "<div class='row'>";
		$i = 1;
		$ctr = 0;
		//echo "<pre>";print_r($arrayList);exit;
		foreach ($arrayList as $key) {
			//echo "<pre>";print_r($key);exit;
			//if($key['premium_needed']!=''){
			// $key['premium_needed']='76543456'.$i;
			//if ((string)$key['company_name'] === 'Athene Annuity and Life Assurance Company') {
			if ((!in_array($key['annuityName'], $arrayValidate)) && (!in_array($key['quotePremium'], $arrayValidateAmount))) {
				if ($key['isPerformanceBased'] != 0) {

					$htmlOne 	.= '<div class="col-md-6">
						<div class="card bg-success shadow">
						<div class="card-body text-white">
						<div class="form-group text-center">
						<div class="custom-control custom-radio">
							<input type="radio" id="ebixRadioId_' . $i . '" name="ebixRadioSelect" class="custom-control-input ebixPremiumNeeded" getPremiumNeeded="' . $key['quotePremium'] . '" getCompanyName="' . $key['companyName'] . '" getProductName="' . $key['annuityName'] . '" getCompanyRating="' . $key['bestRating'] . '">
							<label class="custom-control-label" for="ebixRadioId_' . $i . '"></label>
						</div>
						</div>
						<h6><b>Company Name: </b>' . $key['companyName'] . '</h6>
						<h6><b>Product Name: </b>' . $key['annuityName'] . '</h6>
						<h6><b>Rider Name: </b>' . $key['riderName'] . '</h6>
						<h6><b>Premium Required: </b>' . $key['quotePremium'] . '</h6>
						<h6><b>Company Rating: </b>' . $key['bestRating'] . '</h6>
					</div>
				</div>
			</div>';
				} else {
					$html 	.= '<div class="col-md-6">
						<div class="card bg-success shadow">
						<div class="card-body text-white">
						<div class="form-group text-center">
						<div class="custom-control custom-radio">
							<input type="radio" id="ebixRadioId_' . $i . '" name="ebixRadioSelect" class="custom-control-input ebixPremiumNeeded" getPremiumNeeded="' . $key['quotePremium'] . '" getCompanyName="' . $key['companyName'] . '" getProductName="' . $key['annuityName'] . '" getCompanyRating="' . $key['bestRating'] . '">
							<label class="custom-control-label" for="ebixRadioId_' . $i . '"></label>
						</div>
						</div>
						<h6><b>Company Name: </b>' . $key['companyName'] . '</h6>
						<h6><b>Product Name: </b>' . $key['annuityName'] . '</h6>
						<h6><b>Rider Name: </b>' . $key['riderName'] . '</h6>
						<h6><b>Premium Required: </b>' . $key['quotePremium'] . '</h6>
						<h6><b>Company Rating: </b>' . $key['bestRating'] . '</h6>
					</div>
				</div>
			</div>';
					//array_push($arrayValidateList, $key['annuityName']);
				}

				$i++;
				$ctr++;
				//}
				//}

				//array_push($arrayValidate, $key['annuityName']);
				//array_push($arrayValidateAmount, $key['quotePremium']);
			}
		}
		$html .= "</div></div>";
		$html .= $htmlOne;

		echo $html;
		exit();
	}
    function uploadXML()
    {
        $url = base_url();
        $xmldata = simplexml_load_file($url."anty_ds_crr_prds-1.1.xml") or die("Failed to load");
        foreach($xmldata->carrier_products as $product)
            {
            	echo "<pre>";print_r($product);;exit;
            }
    }
	// comp_company_na – company name
 	// prod_name – product name
	// int_minimumcon – minimum premium for this rate for the product.
	// surr_surryr – surrender years
 	// State
	// MAnnValue – minimum value of account at annuitization to get the income.
	// Premneeded – Premium needed to provide income.
	// vs_AMBest – Rating for the company
}

?>