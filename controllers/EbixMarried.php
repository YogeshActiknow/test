<?php
defined('BASEPATH') or exit('No direct script access allowed');

class EbixMarried extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();

		if ($this->session->userdata('admin_type') != '2') {
			return redirect('login');
		}
		$this->load->database();
	}

	public function index()
	{
		$curl = curl_init();
		$clientAge 			= (int)($this->input->post('clientAge'));
		$clientAgeFirst 			= (int)($this->input->post('clientAge1'));
		$clientAgeSecond 			= (int)($this->input->post('clientAge2'));
		$clientState 		= $this->input->post('clientState');
		$clientCurrentAge = (int)($this->input->post('clientCurrentAge'));
		$incomeAgeFirst 			= (int)($this->input->post('incomeStartAge'));
		$incomeAgeSecond 			= (int)($this->input->post('incomeStartAgeSecond'));

		$this->db->select('*');
		$this->db->from('tbl_age');
		$this->db->where('tbl_age.id', $incomeAgeFirst);
		$query = $this->db->get();
		$query = $query->row_array();

		
		$this->db->select('*');
		$this->db->from('tbl_age');
		$this->db->where('tbl_age.id', $incomeAgeSecond);
		$querySecond = $this->db->get();
		$querySecond = $querySecond->row_array();
		$incomeAgeFirst = $query['age'];
		$incomeAgeSecond = $querySecond['age'];

		$spouse = 0;
		if (!empty($this->input->post('spouse'))) {
			$spouse = ($this->input->post('spouse'));
		}
		$age = $clientAgeSecond;
		if ($clientAgeSecond > $clientAgeFirst)
			$age = $clientAgeFirst;
		$clientIncomeNeeded = str_replace(',', '', $this->input->post('clientIncomeNeeded'));

		$incomeStart = $incomeAgeSecond;
		if ($incomeAgeSecond < $incomeAgeFirst)
			$incomeStart = $incomeAgeFirst;
		$type = $this->input->post('type');
		//echo $incomeAgeFirst;exit;
		//echo $type;exit;
		if ($type == 'Single') {

			if ($spouse == 1) {
				$age = $clientAgeFirst;
				//$incomeAgeFirst = $ageArray[$incomeAgeFirst];
			} else if ($spouse == 2) {
				$age = $clientAgeSecond;
				//$incomeAgeFirst = $ageArray[$incomeAgeSecond];
			}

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
"age": ' . $age . ',
"payoutAmount": ' . $clientIncomeNeeded . ',
"state": "' . $clientState . '",
"carrierCode":"RRD2D",
"benefitStartAge" : ' . $incomeAgeFirst . ',
"annuityTypes": [ "FIA"],
}
}',
				CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json',
					'Accept: application/json',
					'Revolut-Api-Version: 2023-09-01',
					'Authorization: Bearer 5AFB02326735A4EC0C222D98557EFC7A'
				),
			));
		} else {
			$benefitStartAge = min($incomeAgeFirst, $incomeAgeSecond);
			// $jointAge = ($incomeAgeFirst + $incomeAgeSecond) / 2;
			$jointAge = ($clientAgeFirst + $clientAgeSecond) / 2;

			// if ($spouse == 1) {
			// 	$benefitStartAge = $incomeAgeFirst;
			// } else {
			// 	$benefitStartAge = $incomeAgeSecond;
			// }
			$quote = [
				"age"           => $age,
				"payoutAmount"  => $clientIncomeNeeded,
				"state"         => $clientState,
				// "jointAge"      => 61,
				"jointAge"      => $jointAge,
				"carrierCode"   => "RRD2D",
				"benefitStartAge" => $benefitStartAge,
				"annuityTypes"  => ["FIA"]
			];
			// echo "<pre>";
			// print_r($quote);exit;
			$postData = json_encode(["quote" => $quote]);

			curl_setopt_array($curl, array(
				CURLOPT_URL => 'https://api.annuityratewatch.com/rest/riders/v3/quote',
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => $postData,
				CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json',
					'Accept: application/json',
					'Revolut-Api-Version: 2023-09-01',
					'Authorization: Bearer 5AFB02326735A4EC0C222D98557EFC7A'
				),
			));
		}
		$response = curl_exec($curl);
		// echo "<pre>";
		// print_r($response);
		// exit;

		curl_close($curl);
		$clean = preg_replace('/^[^{]+/', '', $response);
		$arrayResponse = json_decode($clean);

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
			$arrayList[] = array('quotePremium' => $key->incomeStart->quotePremium, 'companyName' => $companyName, 'annuityName' => $key->annuityName, 'bestRating' => $key->bestRating, 'isPerformanceBased' => $key->isPerformanceBased, 'riderName' => $key->riderName);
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
	public function oldindex()
	{
		set_time_limit(0);
		ini_set('memory_limit', '-1');
?>

		<form action="https://staging.vitalsalessuite.com/llxml/ll.asmx/llXML" method="POST">
			<input class="frmInput" type="hidden" size="50" name="inXML">
		</form>

<?php

		$clientName 		= 'Robert'; //$this->input->post('clientName');
		$clientAge 			= (int)($this->input->post('clientAge'));
		$clientState 		= $this->input->post('clientState');
		$clientIncomeNeeded = $this->input->post('clientIncomeNeeded');

		$postdata = http_build_query(
			array('inXML' => "<LifeLink xmlns='urn:lifelink-schema'><LL><UserName>capitalIndemnity</UserName><UserPassword>CAPital1nd@mnity</UserPassword><InterfaceType>NoGUI</InterfaceType><OutputType>XML</OutputType><Logout>false</Logout><Tool><Name>VitalAnnuity</Name></Tool></LL><Client><Applicant><FirstName>" . $clientName . "</FirstName><MiddleInitial></MiddleInitial><LastName></LastName><Age>" . $clientAge . "</Age><Sex>Male</Sex></Applicant><StateOfIssue>" . $clientState . "</StateOfIssue></Client><VitalAnnuity><InterfaceType>PF</InterfaceType><PremiumFinder><AnnuityType>Fixed</AnnuityType><IncomeNeeded>" . $clientIncomeNeeded . "</IncomeNeeded><WhenNeeded>5</WhenNeeded><AMBest>A</AMBest><AnnPayoutType>S</AnnPayoutType></PremiumFinder><ResultOptions><MaxProducts>50</MaxProducts></ResultOptions></VitalAnnuity></LifeLink>")
		);

		$opts = array(
			'http' =>
			array(
				'method'  => 'POST',
				'header'  => 'Content-Type: application/x-www-form-urlencoded',
				'content' => $postdata
			)
		);

		$context  = stream_context_create($opts);
		// $result   = (array)simplexml_load_string(file_get_contents('https://staging.vitalsalessuite.com/llxml/ll.asmx/llXML', false, $context));
		$this->db->select('*');
		$this->db->from('tbl_products');
		$this->db->join('tbl_product_details', 'tbl_products.product_id = tbl_product_details.product_id', 'inner');
		$this->db->join('tbl_products_availability', 'tbl_products.product_id = tbl_products_availability.product_id', 'inner');
		$this->db->join('tbl_product_ratings', 'tbl_products.product_id = tbl_product_ratings.product_id', 'left');
		$this->db->where('tbl_products_availability.state_cd', $clientState);
		$this->db->group_by('tbl_products.product_name');
		$query = $this->db->get();
		if ($query) {
			$result['products'] = $query->result_array();
		} else {
			$result['products'] = array();
		}
		$html = "";

		if (empty($result['products'])) {
			$html .= "<h6 class='text-center text-primary'>No Records.</h6>";
		} else {
			$html .= "<div class='row'>";
			$i = 1;
			foreach ($result['products'] as $key) {
				if ($key['premium_needed'] != '') {
					// $key['premium_needed']='76543456'.$i;
					if ((string)$key['company_name'] === 'Athene Annuity and Life Assurance Company') {
						$html 	.= '<div class="col-md-4">
						<div class="card bg-success shadow">
						<div class="card-body text-white">
						<div class="form-group text-center">
						<div class="custom-control custom-radio">
							<input type="radio" id="ebixRadioId_' . $i . '" name="ebixRadioSelect" class="custom-control-input ebixPremiumNeeded" getPremiumNeeded="' . $key['premium_needed'] . '" getCompanyName="' . $key['company_name'] . '" getProductName="' . $key['product_name'] . '" getCompanyRating="' . $key['rating'] . '">
							<label class="custom-control-label" for="ebixRadioId_' . $i . '"></label>
						</div>
						</div>
						<h6><b>Company Name:- </b>' . $key['company_name'] . '</h6>
						<h6><b>Product Name:- </b>' . $key['product_name'] . '</h6>
						<h6><b>Minimum Premium:- </b>' . $key['minimum_premium'] . '</h6>
						<h6><b>Surrender Years:- </b>' . $key['surrender_years'] . '</h6>
						<h6><b>Minimum Value:- </b>' . $key['minimum_value'] . '</h6>
						<h6><b>Premium Needed:- </b>' . $key['premium_needed'] . '</h6>
						<h6><b>Rating:- </b>' . $key['rating'] . '</h6>
					</div>
				</div>
			</div>';
						$i++;
					}
				}
			}
			$html .= "</div>";
		}
		echo $html;
		exit();
	}
}

?>