<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Married extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if ($this->session->userdata('admin_type') != '2') {
            return redirect('login');
        }
        $this->load->model('Married_Model');
        $this->load->model('PDF_Model');
    }

    public function index($id = "")
    {

        if (!empty($id)) {

            $data['title']     = 'Edit Enrollment';
            $data['clientID']     = base64_decode($id);
            $data['id']     = $id;
            //echo $id;exit;
            $row    = $this->PDF_Model->fetchMarriedRecords($id);
            $data['row'] = $row;
            $ss_C6Planning = $row->ss_C6;
            $ss_C6PlanningFinal = 0;
            $CurrentPlan = $row->plan_C11;
            $currentLoop =  $row->ss_C24 - $row->ss_C23;
            $currentPlanFinal = 0;

            if ($currentLoop > 0) {
                for ($i = 1; $i <= $currentLoop; $i++) {
                    if ($i == 1) {
                        $CurrentPlanSum = (3.5 / 100) * $CurrentPlan;
                        $currentPlanFinal = $CurrentPlanSum + $CurrentPlan;

                        $Currentss = (3.5 / 100) * $ss_C6Planning;
                        $ss_C6PlanningFinal = $Currentss + $ss_C6Planning;
                    } else {
                        $CurrentPlanSum = (3.421 / 100) * $currentPlanFinal;
                        $currentPlanFinal += $CurrentPlanSum;

                        $Currentss = (3.421 / 100) * $ss_C6PlanningFinal;
                        $ss_C6PlanningFinal += $Currentss;
                    }
                }
            }
            if ($ss_C6PlanningFinal == 0)
                $ss_C6PlanningFinal = $row->ss_C6;
            $al_C6Planning = $row->ss_D6;
            $al_C6PlanningFinal = 0;
            $alternativePlan = $row->plan_E11;
            $alternativeLoop =  $row->ss_D24 - $row->ss_D23;
            $alternativePlanFinal = 0;
            if ($alternativeLoop > 0) {
                for ($i = 1; $i <= $alternativeLoop; $i++) {
                    if ($i == 1) {
                        $alternativePlanSum = (3.5 / 100) * $alternativePlan;
                        $alternativePlanFinal = $alternativePlanSum + $alternativePlan;
                        $Currentss = (3.5 / 100) * $al_C6Planning;
                        $al_C6PlanningFinal = $Currentss + $al_C6Planning;
                    } else {
                        $alternativePlanSum = (3.421 / 100) * $alternativePlanFinal;
                        $alternativePlanFinal += $alternativePlanSum;
                        $Currentss = (3.421 / 100) * $al_C6PlanningFinal;
                        $al_C6PlanningFinal += $Currentss;
                    }
                }
            }
            if ($al_C6PlanningFinal == 0)
                $al_C6PlanningFinal = $row->ss_D6;
            $al_C6PlanningFinal = $al_C6PlanningFinal - 1;
            $alternativePlanFinal = $alternativePlanFinal - 2;

            $op_C6Planning = $row->opOutput_C12;
            $op_C6PlanningFinal = 0;
            $optimixedPlan = $row->plan_D11;
            $optimizedLoop =  $row->opOutput_C30 - $row->opOutput_C29;
            $optimizedPlanFinal = 0;
            // echo $optimizedLoop;exit;
            if ($optimizedLoop > 0) {
                for ($i = 1; $i <= $optimizedLoop; $i++) {
                    if ($i == 1) {
                        $alternativePlanSum = (3.5 / 100) * $optimixedPlan;
                        $optimizedPlanFinal = $alternativePlanSum + $optimixedPlan;
                        $Currentss = (3.5 / 100) * $op_C6Planning;
                        $op_C6PlanningFinal = $Currentss + $op_C6Planning;
                    } else {
                        $alternativePlanSum = (3.421 / 100) * $optimizedPlanFinal;
                        $optimizedPlanFinal += $alternativePlanSum;
                        $Currentss = (3.421 / 100) * $op_C6PlanningFinal;
                        $op_C6PlanningFinal += $Currentss;
                    }
                }
            }
            if ($op_C6PlanningFinal > 0)
                $op_C6PlanningFinal = $op_C6PlanningFinal - 1;
            if ($optimizedPlanFinal > 0)
                $optimizedPlanFinal = $optimizedPlanFinal - 2;
            if ($op_C6PlanningFinal == 0)
                $op_C6PlanningFinal = $row->opOutput_C12;

            if ($currentPlanFinal == 0)
                $currentPlanFinal = $row->plan_C11;
            if ($alternativePlanFinal == 0)
                $alternativePlanFinal = $row->plan_E11;
            if ($optimizedPlanFinal == 0)
                $optimizedPlanFinal = $row->plan_D11;

            $data['currentPlanFinal'] = $currentPlanFinal;
            $data['ss_C6PlanningFinal'] = $ss_C6PlanningFinal;

            $data['alternativePlanFinal'] = $alternativePlanFinal;
            $data['al_C6PlanningFinal'] = $al_C6PlanningFinal;
            $data['optimizedPlanFinal'] = $optimizedPlanFinal;
            $data['op_C6PlanningFinal'] = $op_C6PlanningFinal;
        } else {
            $data['title']     = 'Add Enrollment';
        }
        $this->load->view('common/header', $data);
        $this->load->view('common/navbar');
        $this->load->view('common/sidebar-married');
        //echo "<pre>";print_r($data);exit;
        return $this->load->view('agent/married/addEnrollment', ['data' => $data]);
        exit();
    }
    function getBridgeValues()
    {

        $data = array(
            'html_content'     => $this->input->post('clientName1'),
            'client_id'  => $this->input->post('id'),
            'type'   => $this->input->post('index3'),
        );
        $query = $this->db->query('SELECT * FROM tbl_client_bridge_capital WHERE client_id = ? AND type = ?', array($data['client_id'], $data['type']));
        $response = $query->row();

        if ($query->num_rows() > 0) {
            $updateData = [
                'html_content' => $this->input->post('clientName1'),
            ];
            $this->db->where('id', $response->id);

            $this->db->update('tbl_client_bridge_capital', $updateData);
        } else {
            $this->db->insert('tbl_client_bridge_capital', $data);
        }
    }

    public function bucket($id)
    {
        $data['clientID'] = base64_decode($id);
        $this->load->view('common/header');
        $this->load->view('common/navbar');
        $this->load->view('common/sidebar-married-bucket');
        $data = $this->Married_Model->fetchEditEnrollment($data['clientID']);
        //echo "<pre>";print_r($data);exit;
        return $this->load->view('agent/married/bucket', ['data' => $data]);
        exit();
    }


    public function fetchAgeOption()
    {
        $year = $this->input->post('year');
        if ($year != '') {
            $data = $this->Married_Model->fetchAgeOption($year);
            foreach ($data as $key => $val) {
                echo '<option value="' . $val->id . '">' . $val->age . '</option>';
            }
            if ($this->input->post('setZero') == 0) {
                //echo '<option value="0" selected>0</option>';
            }
        }
    }

    public function getIntake_H31_K31()
    {
        $value = $this->input->post('value');
        if ($value != '') {
            echo json_encode($this->Married_Model->getIntake_H31_K31($value));
            exit();
        }
    }

    public function getIntake_H44_H45()
    {
        $intake_H41 = $this->input->post('intake_H41');
        $intake_H42 = $this->input->post('intake_H42');
        $intake_H43 = $this->input->post('intake_H43');
        $intake_annual_fee = $this->input->post('intake_annual_fee');

        //if ($intake_H41 != '' && $intake_H42 != '' && $intake_H43 != '') {
        echo json_encode($this->Married_Model->getIntake_H44_H45($intake_H41, $intake_H42, $intake_H43, $intake_annual_fee));
        exit();
        //}
    }

    public function getSwrValues()
    {
        $this->autoRender = false;
        $h46 = $this->input->post('h46');
        $h48 = $this->input->post('h48');
        $h45 = $this->input->post('h45');
        $startSpouse1 = $this->input->post('startSpouse1');
        $startSpouse2 = $this->input->post('startSpouse2');
        $endSpouse1 = $this->input->post('endSpouse1');
        $endSpouse2 = $this->input->post('endSpouse2');

        $h46Array = array('1' => '20/80', '2' => '40/60', '3' => '60/40', '4' => '80/20');
        $h46Value = $h46Array[$h46];

        $cases = [
            'swrH55' => ['stock_allocation' => $h46Value, 'time_frame' => $startSpouse1, 'success_rate' => $h48, 'annual_portfolio' => $h45],
            'swrK55' => ['stock_allocation' => $h46Value, 'time_frame' => $startSpouse2, 'success_rate' => $h48, 'annual_portfolio' => $h45],
            'swrH56' => ['stock_allocation' => $h46Value, 'time_frame' => $endSpouse1,   'success_rate' => $h48, 'annual_portfolio' => $h45],
            'swrK56' => ['stock_allocation' => $h46Value, 'time_frame' => $endSpouse2,   'success_rate' => $h48, 'annual_portfolio' => $h45]
        ];

        $response = ['success' => false, 'swrH55' => '-', 'swrK55' => '-', 'swrH56' => '-', 'swrK56' => '-'];
        foreach ($cases as $label => $where) {
            $query = $this->db->get_where('tbl_swr_table', $where);
            $row = $query->row();
            
            $response[$label] = $row ? $row->safe_initial_withdrawal : '-';
        }
        $response['success'] = true;
        // print_r($response);exit;
        echo json_encode($response); exit;
    }

    public function getSwrValues_old()
    {
        $h45 = $this->input->post('h45');
        $h46 = $this->input->post('h46');
        $h47 = $this->input->post('h47');
        $h48 = $this->input->post('h48');
        $h51 = $this->input->post('h51');
        $K51 = $this->input->post('K51');

        $h46Array = array('1' => '20/80', '2' => '40/60', '3' => '60/40', '4' => '80/20');
        // Determine offset based on h51
        if ($h51 > 15) {
            echo json_encode([
                'success' => false,
                'value' => '-'
            ]);
            return;
        }

        $offset = ($h51 <= 5) ? 5 : (($h51 <= 10) ? 10 : 15);
        $adjustedH47 = ($h47 == 15) ? 15 : ($h47 - $offset);

        $offset2 = ($K51 <= 5) ? 5 : (($K51 <= 10) ? 10 : 15);
        $adjustedH47_2 = ($h47 == 15) ? 15 : ($h47 - $offset2);

        // Query using individual columns
        $query = $this->db->get_where('tbl_swr_table', [
            'stock_allocation'   => $h46Array[$h46], //60/40
            'time_frame'         => $adjustedH47, //15
            'success_rate'       => $h48, //95
            'annual_portfolio'   => $h45  //0.0075
        ]);
        // echo "<pre>";
        // print_r($array);exit;
        $row = $query->row();

        $value = $row ? $row->safe_initial_withdrawal : '-';

        // Query using individual columns
        $query2 = $this->db->get_where('tbl_swr_table', [
            'stock_allocation'   => $h46Array[$h46],
            'time_frame'         => $adjustedH47_2,
            'success_rate'       => $h48,
            'annual_portfolio'   => $h45
        ]);
        $row2 = $query2->row();
        // $array = [
        //     'stock_allocation'   => $h46Array[$h46],
        //     'time_frame'         => $adjustedH47_2,
        //     'success_rate'       => $h48,
        //     'annual_portfolio'   => $h45
        // ];
        // echo "<pre>";
        // print_r($K51);exit;

        $value2 = $row2 ? $row2->safe_initial_withdrawal : '-';

        echo json_encode([
            'success' => true,
            'value1' => $value,
            'value2' => $value2,
        ]);
    }


    public function spouseTableDesign()
    {
        $year = $this->input->post('year');
        $value = $this->input->post('value');
        $spouse = $this->input->post('spouse');
        if ($year != '' && $spouse != '') {
            $data = $this->Married_Model->spouseTableDesign($year);
            if (count($data) > 0) {
                $output =     "";
                echo    "	<table class='table table-default table-bordered table-striped spouse-table-style'>
                    			<thead>
		                            <tr class=''>
		                                <th>FRA</th>
		                                <th>Monthly</th>
		                                <th>Annual</th>
		                            </tr>
		                        </thead>";
                $output .=    "<tbody>";
                if ($spouse == 'H') {
                    foreach ($data as $key) {
                        $monthly =     $key->spouse1 * $value;
                        $annual  =    12 * $monthly;
                        $output .=    "<tr>";
                        $output .=    "<td>" . $key->age . "</td>";
                        // $output .=    "<td>" . number_format($monthly) . "</td>";
                        $output .= "<td id='monthly_H_" . $key->age . "'>" . number_format($monthly) . "</td>";
                        $output .=    "<td>" . number_format($annual) . "</td>";
                        $output .=    "<td id='indexSpouse1_" . $key->id . "' style='display: none;'>" . $annual . "</td>";
                        $output .=    "</tr>";
                    }
                } else {
                    foreach ($data as $key) {
                        $monthly =     $key->spouse2 * $value;
                        $annual  =    12 * $monthly;
                        $output .=    "<tr>";
                        $output .=    "<td>" . $key->age . "</td>";
                        // $output .=    "<td>" . number_format($monthly) . "</td>";
                        $output .= "<td id='monthly_K_" . $key->age . "'>" . number_format($monthly) . "</td>";
                        $output .=    "<td>" . number_format($annual) . "</td>";
                        $output .=    "<td id='indexSpouse2_" . $key->id . "' style='display: none;'>" . $annual . "</td>";
                        $output .=    "</tr>";
                    }
                }
                $output .=    "<tbody>";
                $output .=    "</table>";
                echo $output;
            }
        }
    }

    public function getFactor()
    {
        $year = $this->input->post('birthYear');
        $value = $this->input->post('retirementAge');

        // print_r("here");exit;
        if (!empty($year) && !empty($value)) {

            $result = $this->Married_Model->getBenefitFactor($year, $value);
            // Return JSON response
            echo json_encode([
                'success' => true,
                'data' => $result
            ]);
        } else {
            // Return error response
            echo json_encode([
                'success' => false,
                'message' => 'Missing birth year or retirement age.'
            ]);
        }

        exit;
    }

    public function getCurelParams($initial_capital, $capital_invested, $desired_income, $timeHorizon, $incomeDelay, $desired_probability_of_success, $stock_allocation, $bond_allocation, $annual_fee,$annuity_scales,$annuity_price,$annuity_income)
    {
        $startTime = microtime(true); // ⏱ START TIME
        error_log(
            "[" . date('Y-m-d H:i:s') . "] CURL START\n",
            3,
            "/var/www/html/demonew/ssov2/error_log"
        );

        // $url = "http://44.237.173.197:5000/api?initial_capital={$initial_capital}&capital_invested={$capital_invested}&desired_income={$desired_income}&number_of_simulations=10000&stock_allocation={$stock_allocation}&bond_allocation={$bond_allocation}&cash_allocation=0&fees={$annual_fee}&time_horizon={$timeHorizon}&income_delay=$incomeDelay&desired_probability_of_success={$desired_probability_of_success}&probability_intervals=[24,49,99,199,299,499,999]";

        $url = "http://44.237.173.197:5000/api?initial_capital={$initial_capital}&capital_invested={$capital_invested}&desired_income={$desired_income}&number_of_simulations=10000&stock_allocation={$stock_allocation}&bond_allocation={$bond_allocation}&cash_allocation=0&fees={$annual_fee}&time_horizon={$timeHorizon}&income_delay=$incomeDelay&desired_probability_of_success={$desired_probability_of_success}&annuity_price=$annuity_price&annuity_income=$annuity_income&annuity_scales_with_inflation=$annuity_scales&probability_intervals=[24,49,99,199,299,499,999]";

        // echo"<pre>";print_r($url);exit;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);


        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $result = json_decode($response);
        $curlError = curl_error($ch);
        curl_close($ch); // Close the connection

        $endTime = microtime(true); // ⏱ END TIME
        $timeTaken = round($endTime - $startTime, 2);
        // 🔍 LOG TIME
        // error_log("API TIME: {$timeTaken}s | capital_invested={$capital_invested}",3,"/var/www/html/demonew/ssov2/error_log");

        if ($response === false) {
            error_log("cURL failed: {$curlError}",3,"/var/www/html/demonew/ssov2/error_log");
            return null;
        }
        // echo"<pre>";print_r($result);exit;
        return $result;
    }

    public function saveEnrollment()
    {
        $data = $this->input->post('data');
        $result = $this->Married_Model->saveEnrollment($data);
        if ($result['status'] == 'success') {
            $encodedId = base64_encode($result['id']);
            $url = "married/index/" . $encodedId . '/Y29sYU0x';
            echo json_encode([
                'status' => 'success',
                'encodedId' => $encodedId,
                'redirectUrl' => site_url($url),
            ]);
        } else {
            echo json_encode([
                'status' => 'error'
            ]);
        }
    }

    // save api data
    public function saveApiDataNew()
    {
        $data = $this->input->post('data');

        /* -------------------------
        COMMON CALCULATIONS
        --------------------------*/

        $timeHorizonMap = [1=>15,2=>20,3=>25,4=>30,5=>35];
        $timeHorizon = $timeHorizonMap[$data['intake_H42']] ?? 40;

        $probMap = [1=>99,2=>95,3=>90,4=>80];
        $desired_probability_of_success = $probMap[$data['intake_H43']] ?? 50;

        $portfolioMap = [1=>'20/80',2=>'40/60',3=>'60/40',4=>'80/20'];
        $portfolio_construct = $portfolioMap[$data['intake_H41']] ?? '0/0';

        list($stock_allocation, $bond_allocation) = explode('/', $portfolio_construct);
        $annual_fee = $data['annual_fee'];

        /* -------------------------
        SCENARIO CALCULATIONS
        --------------------------*/

        // CURRENT
        $initial_capital_C = $data['plan_C18'];
        $capital_invested_C = round($data['plan_C18'] - $data['ss_C21']);
        $desired_income_C = $data['ss_C17'];
        $incomeDelay_C = max(0, $timeHorizon - $data['cost_C9']);

        // ALTERNATIVE
        $initial_capital_A = $data['plan_E18'] - $data['ss_D21'];
        $capital_invested_A = round($data['plan_E18'] - $data['ss_D21']);
        $desired_income_A = $data['opOutput_C23'];
        $incomeDelay_A = max(0, $timeHorizon - $data['cost_E9']);

        // OPTIMIZED
        $initial_capital_O = $data['plan_D20'];
        $capital_invested_O = round($data['plan_D20']);
        $desired_income_O = 0;
        $incomeDelay_O = 0;

        $id = base64_encode($data['id']);

        /* -------------------------
        BATCH PAYLOAD
        --------------------------*/

        $scenarios = [
            [
                'scenario_id' => 'Current',
                'inputs' => [
                    'initial_capital' => $initial_capital_C,
                    'capital_invested' => $capital_invested_C,
                    'desired_income' => $desired_income_C,
                    'number_of_simulations' => 10000,
                    'stock_allocation' => $stock_allocation,
                    'bond_allocation' => $bond_allocation,
                    'cash_allocation' => 0,
                    'fees' => $annual_fee,
                    'time_horizon' => $timeHorizon,
                    'income_delay' => $incomeDelay_C,
                    'desired_probability_of_success' => $desired_probability_of_success,
                    'probability_intervals' => [24,49,99,199,299,499,999]
                ]
            ],
            [
                'scenario_id' => 'Alternative',
                'inputs' => [
                    'initial_capital' => $initial_capital_C,
                    'capital_invested' => $capital_invested_A,
                    'desired_income' => $desired_income_A,
                    'number_of_simulations' => 10000,
                    'stock_allocation' => $stock_allocation,
                    'bond_allocation' => $bond_allocation,
                    'cash_allocation' => 0,
                    'fees' => $annual_fee,
                    'time_horizon' => $timeHorizon,
                    'income_delay' => $incomeDelay_A,
                    'desired_probability_of_success' => $desired_probability_of_success,
                    'probability_intervals' => [24,49,99,199,299,499,999]
                ]
            ],
            [
                'scenario_id' => 'Optimized',
                'inputs' => [
                    'initial_capital' => $initial_capital_C,
                    'capital_invested' => $capital_invested_O,
                    'desired_income' => $desired_income_O,
                    'number_of_simulations' => 10000,
                    'stock_allocation' => $stock_allocation,
                    'bond_allocation' => $bond_allocation,
                    'cash_allocation' => 0,
                    'fees' => $annual_fee,
                    'time_horizon' => $timeHorizon,
                    'income_delay' => $incomeDelay_O,
                    'desired_probability_of_success' => $desired_probability_of_success,
                    'probability_intervals' => [24,49,99,199,299,499,999]
                ]
            ]
        ];

        // echo "<pre>";
        // print_r($scenarios);exit;
        /* -------------------------
        SINGLE CURL CALL
        --------------------------*/

       $response = $this->callBatchApi($scenarios);

        if (empty($response) || empty($response['results'])) {
            log_message('error', 'Batch API failed or returned empty result');
            return;
        }

        $getProb = $getProbTwo = $getProbThree = null;

        if (!empty($response) && isset($response['results'])) {
            foreach ($response['results'] as $res) {
                switch ($res['scenario_id']) {
                    case 'Current':
                        $getProb = $res['result'];
                        break;
                    case 'Alternative':
                        $getProbTwo = $res['result'];
                        break;
                    case 'Optimized':
                        $getProbThree = $res['result'];
                        break;
                }
            }
        }

        /* -------------------------
        SAVE DATA (UNCHANGED)
        --------------------------*/

        $this->saveProbData($getProb, $id, 1);
        $this->saveProbData($getProbTwo, $id, 2);
        $this->saveProbData($getProbThree, $id, 3);

        echo "success";
    }


    private function saveProbData($probData, $id, $type)
    {
        if (empty($probData)) return;

        $probs = array_values((array)$probData->final_value_probabilities);

        $data = [
            'client_id' => $id,
            'actual_probability_of_success' => $probData->actual_probability_of_success,
            'actual_sustainable_income' => $probData->actual_sustainable_income,
            'desired_withdrawal_rate' => $probData->desired_withdrawal_rate,
            'earliest_year_failure' => $probData->earliest_year_failure,
            'income_variance_vs_goal' => $probData->income_variance_vs_goal,
            'sustainable_withdrawal_rate' => $probData->sustainable_withdrawal_rate,
            'prob1' => $probs[0] ?? 0,
            'prob2' => $probs[1] ?? 0,
            'prob3' => $probs[2] ?? 0,
            'prob4' => $probs[3] ?? 0,
            'prob5' => $probs[4] ?? 0,
            'prob6' => $probs[5] ?? 0,
            'prob7' => $probs[6] ?? 0,
            'prob8' => $probs[7] ?? 0,
            'prob9' => $probs[8] ?? 0,
            'type' => $type
        ];

        $exists = $this->db
            ->where('client_id', $id)
            ->where('type', $type)
            ->get('tbl_api_data')
            ->row();

        if ($exists) {
            $this->db->where('client_id', $id)->where('type', $type)->update('tbl_api_data', $data);
        } else {
            $this->db->insert('tbl_api_data', $data);
        }
    }

    public function callBatchApi(array $scenarios)
    {
        $startTime = microtime(true);

        error_log(
            "[" . date('Y-m-d H:i:s') . "] BATCH CURL START\n",
            3,
            "/var/www/html/demonew/ssov2/error_log"
        );

        $payload = [
            'scenarios' => $scenarios
        ];

        $ch = curl_init("http://44.237.173.197:5000/api/batch");

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => 300,   // Python simulation safe time
            CURLOPT_CONNECTTIMEOUT => 30
        ]);

        $response  = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        $timeTaken = round(microtime(true) - $startTime, 2);

        error_log(
            "BATCH API TIME: {$timeTaken}s\n",
            3,
            "/var/www/html/demonew/ssov2/error_log"
        );

        if ($response === false) {
            error_log(
                "BATCH CURL FAILED: {$curlError}\n",
                3,
                "/var/www/html/demonew/ssov2/error_log"
            );
            return null;
        }

        return json_decode($response, true);
    }



    public function saveApiData()
    {
        $data = $this->input->post('data');


        // Global for all three

        if ($data['intake_H42'] == 1) {
            $timeHorizon = "15";
        } else if ($data['intake_H42'] == 2) {
            $timeHorizon = "20";
        } else if ($data['intake_H42'] == 3) {
            $timeHorizon = "25";
        } else if ($data['intake_H42'] == 4) {
            $timeHorizon = "30";
        } else if ($data['intake_H42'] == 5) {
            $timeHorizon = "35";
        } else {
            $timeHorizon = "40";
        }

        if ($data['intake_H43'] == 1) {
            $desired_probability_of_success = "99";
        } else if ($data['intake_H43'] == 2) {
            $desired_probability_of_success = "95";
        } else if ($data['intake_H43'] == 3) {
            $desired_probability_of_success = "90";
        } else if ($data['intake_H43'] == 4) {
            $desired_probability_of_success = "80";
        } else {
            $desired_probability_of_success = "50";
        }

        if ($data['intake_H41'] == 1) {
            $portfolio_construct = "20/80";
        } else if ($data['intake_H41'] == 2) {
            $portfolio_construct = "40/60";
        } else if ($data['intake_H41'] == 3) {
            $portfolio_construct = "60/40";
        } else if ($data['intake_H41'] == 4) {
            $portfolio_construct = "80/20";
        } else {
            $portfolio_construct = "0/0";
        }

        list($value1, $value2) = explode("/", $portfolio_construct);

        $stock_allocation = $value1;
        $bond_allocation = $value2;

        $annual_fee = $data['annual_fee'];

        // for incomeDelay data

        if ($data['intake_H18'] == 22) {
            $desired_retirement_sp1 = "50";
        } else if ($data['intake_H18'] == 23) {
            $desired_retirement_sp1 = "51";
        } else if ($data['intake_H18'] == 24) {
            $desired_retirement_sp1 = "52";
        } else if ($data['intake_H18'] == 25) {
            $desired_retirement_sp1 = "53";
        } else if ($data['intake_H18'] == 26) {
            $desired_retirement_sp1 = "54";
        } else if ($data['intake_H18'] == 27) {
            $desired_retirement_sp1 = "55";
        } else if ($data['intake_H18'] == 28) {
            $desired_retirement_sp1 = "56";
        } else if ($data['intake_H18'] == 29) {
            $desired_retirement_sp1 = "57";
        } else if ($data['intake_H18'] == 30) {
            $desired_retirement_sp1 = "58";
        } else if ($data['intake_H18'] == 31) {
            $desired_retirement_sp1 = "59";
        } else if ($data['intake_H18'] == 32) {
            $desired_retirement_sp1 = "60";
        } else if ($data['intake_H18'] == 33) {
            $desired_retirement_sp1 = "61";
        } else if ($data['intake_H18'] == 34) {
            $desired_retirement_sp1 = "62";
        } else if ($data['intake_H18'] == 35) {
            $desired_retirement_sp1 = "63";
        } else if ($data['intake_H18'] == 36) {
            $desired_retirement_sp1 = "64";
        } else if ($data['intake_H18'] == 37) {
            $desired_retirement_sp1 = "65";
        } else if ($data['intake_H18'] == 38) {
            $desired_retirement_sp1 = "66.2";
        } else if ($data['intake_H18'] == 39) {
            $desired_retirement_sp1 = "67";
        } else if ($data['intake_H18'] == 40) {
            $desired_retirement_sp1 = "68";
        } else if ($data['intake_H18'] == 41) {
            $desired_retirement_sp1 = "69";
        } else if ($data['intake_H18'] == 42) {
            $desired_retirement_sp1 = "70";
        } else {
            $desired_retirement_sp1 = "0";
        }


        if ($data['intake_K18'] == 1) {
            $desired_retirement_sp2 = "50";
        } else if ($data['intake_K18'] == 2) {
            $desired_retirement_sp2 = "51";
        } else if ($data['intake_K18'] == 3) {
            $desired_retirement_sp2 = "52";
        } else if ($data['intake_K18'] == 4) {
            $desired_retirement_sp2 = "53";
        } else if ($data['intake_K18'] == 5) {
            $desired_retirement_sp2 = "54";
        } else if ($data['intake_K18'] == 6) {
            $desired_retirement_sp2 = "55";
        } else if ($data['intake_K18'] == 7) {
            $desired_retirement_sp2 = "56";
        } else if ($data['intake_K18'] == 8) {
            $desired_retirement_sp2 = "57";
        } else if ($data['intake_K18'] == 9) {
            $desired_retirement_sp2 = "58";
        } else if ($data['intake_K18'] == 10) {
            $desired_retirement_sp2 = "59";
        } else if ($data['intake_K18'] == 11) {
            $desired_retirement_sp2 = "60";
        } else if ($data['intake_K18'] == 12) {
            $desired_retirement_sp2 = "61";
        } else if ($data['intake_K18'] == 13) {
            $desired_retirement_sp2 = "62";
        } else if ($data['intake_K18'] == 14) {
            $desired_retirement_sp2 = "63";
        } else if ($data['intake_K18'] == 15) {
            $desired_retirement_sp2 = "64";
        } else if ($data['intake_K18'] == 16) {
            $desired_retirement_sp2 = "65";
        } else if ($data['intake_K18'] == 17) {
            $desired_retirement_sp2 = "66";
        } else if ($data['intake_K18'] == 18) {
            $desired_retirement_sp2 = "67";
        } else if ($data['intake_K18'] == 19) {
            $desired_retirement_sp2 = "68";
        } else if ($data['intake_K18'] == 20) {
            $desired_retirement_sp2 = "69";
        } else if ($data['intake_K18'] == 21) {
            $desired_retirement_sp2 = "70";
        } else {
            $desired_retirement_sp2 = "0";
        }

        // for current
        if ($data['intake_H19'] == 34) {
            $current_age_sp1 = "62";
        } else if ($data['intake_H19'] == 35) {
            $current_age_sp1 = "63";
        } else if ($data['intake_H19'] == 36) {
            $current_age_sp1 = "64";
        } else if ($data['intake_H19'] == 37) {
            $current_age_sp1 = "65";
        } else if ($data['intake_H19'] == 38) {
            $current_age_sp1 = "66.8";
        } else if ($data['intake_H19'] == 39) {
            $current_age_sp1 = "67";
        } else if ($data['intake_H19'] == 40) {
            $current_age_sp1 = "68";
        } else if ($data['intake_H19'] == 41) {
            $current_age_sp1 = "69";
        } else if ($data['intake_H19'] == 42) {
            $current_age_sp1 = "70";
        } else {
            $current_age_sp1 = "0";
        }

        if ($data['intake_K19'] == 13) {
            $current_age_sp2 = "62";
        } else if ($data['intake_K19'] == 14) {
            $current_age_sp2 = "63";
        } else if ($data['intake_K19'] == 15) {
            $current_age_sp2 = "64";
        } else if ($data['intake_K19'] == 16) {
            $current_age_sp2 = "65";
        } else if ($data['intake_K19'] == 17) {
            $current_age_sp2 = "66";
        } else if ($data['intake_K19'] == 18) {
            $current_age_sp2 = "67";
        } else if ($data['intake_K19'] == 19) {
            $current_age_sp2 = "68";
        } else if ($data['intake_K19'] == 20) {
            $current_age_sp2 = "69";
        } else if ($data['intake_K19'] == 21) {
            $current_age_sp2 = "70";
        } else {
            $current_age_sp2 = "0";
        }

        // for ALTERNATIVE

        if ($data['intake_H20'] == 34) {
            $alternative_age_sp1 = "62";
        } else if ($data['intake_H20'] == 35) {
            $alternative_age_sp1 = "63";
        } else if ($data['intake_H20'] == 36) {
            $alternative_age_sp1 = "64";
        } else if ($data['intake_H20'] == 37) {
            $alternative_age_sp1 = "65";
        } else if ($data['intake_H20'] == 38) {
            $alternative_age_sp1 = "66.8";
        } else if ($data['intake_H20'] == 39) {
            $alternative_age_sp1 = "67";
        } else if ($data['intake_H20'] == 40) {
            $alternative_age_sp1 = "68";
        } else if ($data['intake_H20'] == 41) {
            $alternative_age_sp1 = "69";
        } else if ($data['intake_H20'] == 42) {
            $alternative_age_sp1 = "70";
        } else {
            $alternative_age_sp1 = "0";
        }

        if ($data['intake_K20'] == 13) {
            $alternative_age_sp2 = "62";
        } else if ($data['intake_K20'] == 14) {
            $alternative_age_sp2 = "63";
        } else if ($data['intake_K20'] == 15) {
            $alternative_age_sp2 = "64";
        } else if ($data['intake_K20'] == 16) {
            $alternative_age_sp2 = "65";
        } else if ($data['intake_K20'] == 17) {
            $alternative_age_sp2 = "66";
        } else if ($data['intake_K20'] == 18) {
            $alternative_age_sp2 = "67";
        } else if ($data['intake_K20'] == 19) {
            $alternative_age_sp2 = "68";
        } else if ($data['intake_K20'] == 20) {
            $alternative_age_sp2 = "69";
        } else if ($data['intake_K20'] == 21) {
            $alternative_age_sp2 = "70";
        } else {
            $alternative_age_sp2 = "0";
        }

        // for OPTIMIZED

        if ($data['intake_H21'] == 34) {
            $optimize_age_sp1 = "62";
        } else if ($data['intake_H21'] == 35) {
            $optimize_age_sp1 = "63";
        } else if ($data['intake_H21'] == 36) {
            $optimize_age_sp1 = "64";
        } else if ($data['intake_H21'] == 37) {
            $optimize_age_sp1 = "65";
        } else if ($data['intake_H21'] == 38) {
            $optimize_age_sp1 = "66.2";
        } else if ($data['intake_H21'] == 39) {
            $optimize_age_sp1 = "67";
        } else if ($data['intake_H21'] == 40) {
            $optimize_age_sp1 = "68";
        } else if ($data['intake_H21'] == 41) {
            $optimize_age_sp1 = "69";
        } else if ($data['intake_H21'] == 42) {
            $optimize_age_sp1 = "70";
        } else {
            $optimize_age_sp1 = "0";
        }

        if ($data['intake_K21'] == 13) {
            $optimize_age_sp2 = "62";
        } else if ($data['intake_K21'] == 14) {
            $optimize_age_sp2 = "63";
        } else if ($data['intake_K21'] == 15) {
            $optimize_age_sp2 = "64";
        } else if ($data['intake_K21'] == 16) {
            $optimize_age_sp2 = "65";
        } else if ($data['intake_K21'] == 17) {
            $optimize_age_sp2 = "66";
        } else if ($data['intake_K21'] == 18) {
            $optimize_age_sp2 = "67";
        } else if ($data['intake_K21'] == 19) {
            $optimize_age_sp2 = "68";
        } else if ($data['intake_K21'] == 20) {
            $optimize_age_sp2 = "69";
        } else if ($data['intake_K21'] == 21) {
            $optimize_age_sp2 = "70";
        } else {
            $optimize_age_sp2 = "0";
        }



        $incomeRequiredPeriod_C = $data['cost_C9'];

        // CURRENT
        $initial_capital_C = $data['plan_C18'];
        $capital_invested_C = round($data['plan_C18'] - $data['ss_C21']);
        $desired_income_C = $data['ss_C17'];
        // $incomeDelay_C = $current_age_sp1 - $desired_retirement_sp1;
        $incomeDelay_C = $timeHorizon - $incomeRequiredPeriod_C;

        if ($incomeDelay_C < 0) {
            $incomeDelay_C = 0;
        }

        $incomeRequiredPeriod_A = $data['cost_E9'];
        // ALTERNATIVE
        $initial_capital_A = $data['plan_E18'] - $data['ss_D21'];
        $capital_invested_A = round($data['plan_E18'] - $data['ss_D21']);
        $desired_income_A = $data['opOutput_C23'];
        // $incomeDelay_A = round($alternative_age_sp1 - $desired_retirement_sp1);
        $incomeDelay_A = round($timeHorizon - $incomeRequiredPeriod_A);

        if ($incomeDelay_A < 0) {
            $incomeDelay_A = 0;
        }


        // OPTIMIZED
        $initial_capital_O = $data['plan_D20'];
        $capital_invested_O = round($data['plan_D20']);
        $desired_income_O = 0;
        $incomeDelay_O = 0;

        if ($incomeDelay_O < 0) {
            $incomeDelay_O = 0;
        }

        $id = base64_encode($data['id']);
        $intake_H56 = $data['intake_H56'];

        $annuity_scales = $intake_H56 == "No" ? 0 : 1;

        $annuity_price  = (float)$data['intake_H54']; // 267141
        $annuity_income  = (float)$data['intake_H52']; // 22707
        // ================
        $annuity_price_Ac  = 1;
        $annuity_income_Ac  = 0;


        // error_log("Starting first getCurelParams\n", 3, "/var/www/html/demonew/ssov2/error_log");
        $getProb = $this->getCurelParams($initial_capital_C, $capital_invested_C, $desired_income_C, $timeHorizon, $incomeDelay_C, $desired_probability_of_success, $stock_allocation, $bond_allocation, $annual_fee,$annuity_scales,$annuity_price_Ac,$annuity_income_Ac);            

        // error_log("Starting second getCurelParams\n", 3, "/var/www/html/demonew/ssov2/error_log");
        $getProbTwo = $this->getCurelParams($initial_capital_C, $capital_invested_A, $desired_income_A, $timeHorizon, $incomeDelay_A, $desired_probability_of_success, $stock_allocation, $bond_allocation, $annual_fee,$annuity_scales,$annuity_price_Ac,$annuity_income_Ac);


        // error_log("Starting third getCurelParams\n", 3, "/var/www/html/demonew/ssov2/error_log");
        $getProbThree = $this->getCurelParams($initial_capital_C, $capital_invested_O, $desired_income_O, $timeHorizon, $incomeDelay_O, $desired_probability_of_success, $stock_allocation, $bond_allocation, $annual_fee,$annuity_scales,$annuity_price,$annuity_income);
        //echo 'data';exit;

        // echo "<pre>";print_r($getProb);exit;



        // Insert Data for Prob1
        if (!empty($getProb)) {
            $actual_probability_of_success = $getProb->actual_probability_of_success;
            $actual_sustainable_income = $getProb->actual_sustainable_income;
            $desired_withdrawal_rate = $getProb->desired_withdrawal_rate;
            $earliest_year_failure = $getProb->earliest_year_failure;
            $income_variance_vs_goal = $getProb->income_variance_vs_goal;
            $sustainable_withdrawal_rate = $getProb->sustainable_withdrawal_rate;
            foreach ($getProb->final_value_probabilities as $key => $val) {
                $getdata[] = $val;
            }
            //echo "<pre>";print_r($getdata);exit;
            $dataProb = [
                'client_id' => $id,
                'actual_probability_of_success' => $actual_probability_of_success,
                'actual_sustainable_income' => $actual_sustainable_income,
                'desired_withdrawal_rate' => $desired_withdrawal_rate,
                'earliest_year_failure' => $earliest_year_failure,
                'income_variance_vs_goal' => $income_variance_vs_goal,
                'sustainable_withdrawal_rate' => $sustainable_withdrawal_rate,
                'prob1' => $getdata[0],
                'prob2' => $getdata[1],
                'prob3' => $getdata[2],
                'prob4' => $getdata[3],
                'prob5' => $getdata[4],
                'prob6' => $getdata[5],
                'prob7' => $getdata[6],
                'prob8' => $getdata[7],
                'prob9' => $getdata[8],
                'type' => 1,
            ];

            $query1 = $this->db->query('SELECT * FROM tbl_api_data WHERE client_id = ? AND type = ?', array($id, 1));
            $row1 = $query1->row();
            if ($row1) {
                // Record exists, so update it
                $this->db->where('client_id', $id);
                $this->db->where('type', 1);
                $this->db->update('tbl_api_data', $dataProb);
            } else {
                // Record does not exist, so insert it
                $this->db->insert('tbl_api_data', $dataProb);
            }
        }



        // Insert Data for Prob2

        if (!empty($getProbTwo)) {
            $actual_probability_of_success = $getProbTwo->actual_probability_of_success;
            $actual_sustainable_income = $getProbTwo->actual_sustainable_income;
            $desired_withdrawal_rate = $getProbTwo->desired_withdrawal_rate;
            $earliest_year_failure = $getProbTwo->earliest_year_failure;
            $income_variance_vs_goal = $getProbTwo->income_variance_vs_goal;
            $sustainable_withdrawal_rate = $getProbTwo->sustainable_withdrawal_rate;
            foreach ($getProbTwo->final_value_probabilities as $key => $val) {
                $getdata1[] = $val;
            }

            $dataProbTwo = [
                'client_id' => $id,
                'actual_probability_of_success' => $actual_probability_of_success,
                'actual_sustainable_income' => $actual_sustainable_income,
                'desired_withdrawal_rate' => $desired_withdrawal_rate,
                'earliest_year_failure' => $earliest_year_failure,
                'income_variance_vs_goal' => $income_variance_vs_goal,
                'sustainable_withdrawal_rate' => $sustainable_withdrawal_rate,
                'prob1' => $getdata1[0],
                'prob2' => $getdata1[1],
                'prob3' => $getdata1[2],
                'prob4' => $getdata1[3],
                'prob5' => $getdata1[4],
                'prob6' => $getdata1[5],
                'prob7' => $getdata1[6],
                'prob8' => $getdata1[7],
                'prob9' => $getdata1[8],
                'type' => 2,
            ];

            $query2 = $this->db->query('SELECT * FROM tbl_api_data WHERE client_id = ? AND type = ?', array($id, 2));
            $row2 = $query2->row();
            if ($row2) {
                // Record exists, so update it
                $this->db->where('client_id', $id);
                $this->db->where('type', 2);
                $this->db->update('tbl_api_data', $dataProbTwo);
            } else {
                // Record does not exist, so insert it
                $this->db->insert('tbl_api_data', $dataProbTwo);
            }
        }

        // $InsertProbTwo = $this->db->insert('tbl_api_data', $dataProbTwo);

        // Insert Data for Prob3
        if (!empty($getProbThree)) {
            $actual_probability_of_success = $getProbThree->actual_probability_of_success;
            $actual_sustainable_income = $getProbThree->actual_sustainable_income;
            $desired_withdrawal_rate = $getProbThree->desired_withdrawal_rate;
            $earliest_year_failure = $getProbThree->earliest_year_failure;
            $income_variance_vs_goal = $getProbThree->income_variance_vs_goal;
            $sustainable_withdrawal_rate = $getProbThree->sustainable_withdrawal_rate;
            foreach ($getProbThree->final_value_probabilities as $key => $val) {
                $getdata2[] = $val;
            }

            $dataProbThree = [
                'client_id' => $id,
                'actual_probability_of_success' => $actual_probability_of_success,
                'actual_sustainable_income' => $actual_sustainable_income,
                'desired_withdrawal_rate' => $desired_withdrawal_rate,
                'earliest_year_failure' => $earliest_year_failure,
                'income_variance_vs_goal' => $income_variance_vs_goal,
                'sustainable_withdrawal_rate' => $sustainable_withdrawal_rate,
                'prob1' => $getdata2[0],
                'prob2' => $getdata2[1],
                'prob3' => $getdata2[2],
                'prob4' => $getdata2[3],
                'prob5' => $getdata2[4],
                'prob6' => $getdata2[5],
                'prob7' => $getdata2[6],
                'prob8' => $getdata2[7],
                'prob9' => $getdata2[8],
                'type' => 3,
            ];

            $query3 = $this->db->query('SELECT * FROM tbl_api_data WHERE client_id = ? AND type = ?', array($id, 3));
            $row3 = $query3->row();
            if ($row3) {
                // Record exists, so update it
                $this->db->where('client_id', $id);
                $this->db->where('type', 3);
                $this->db->update('tbl_api_data', $dataProbThree);
            } else {
                // Record does not exist, so insert it
                $this->db->insert('tbl_api_data', $dataProbThree);
            }
        }

        // echo 1;
        echo "success";

        // $InsertProbThree = $this->db->insert('tbl_api_data', $dataProbThree);

        // echo "<pre>";
        // print_r($getProb);
        // exit();
    }

    // end save api data

    public function getParamsData($client_id, $type)
    {
        $query = $this->db->query('SELECT * FROM tbl_api_data WHERE client_id = ? AND type = ?', array($client_id, $type));
        $response = $query->row();
        return $response;
    }

    public function fetchEditEnrollment()
    {
        $clientID = $this->input->post('clientID');
        $id = base64_encode($clientID);
        if ($clientID != '') {
            $result = $this->Married_Model->fetchEditEnrollment($clientID);
            $result = (array)$result;
            $result['intake_H4'] = crypto_string('decrypt', $result['intake_H4']);
            $result['intake_K4'] = crypto_string('decrypt', $result['intake_K4']);
            $result['intake_H5'] = crypto_string('decrypt', $result['intake_H5']);
            $result['intake_K5'] = crypto_string('decrypt', $result['intake_K5']);

            $getProb = $this->getParamsData($id, 1);
            $getProbTwo = $this->getParamsData($id, 2);
            $getProbThree = $this->getParamsData($id, 3);
            $result['getProb'] = $getProb;
            $result['getProbTwo'] = $getProbTwo;
            $result['getProbThree'] = $getProbThree;
            echo json_encode($result);
            exit();
        }
    }

    public function deleteEnrollment()
    {
        $id         =    filter_var(trim($_POST["delete_id"]),     FILTER_VALIDATE_INT);
        $password     =    trim($_POST["password"]);
        echo $this->Married_Model->deleteEnrollment($id, $password);
        exit();
    }

    // Add by 04092023
    public function fetchSpecificAgeOption()
    {
        $year = $this->input->post('year');
        if ($year != '') {
            $data = $this->Married_Model->fetchAgeOptionSpecific($year);
            foreach ($data as $key => $val) {
                echo '<option value="' . $val->id . '">' . $val->age . '</option>';
            }
            if ($this->input->post('setZero') == 0) {
                //echo '<option value="0" selected>0</option>';
            }
        }
    }
    // End

    public function downloadPdf() {
        // 1. Setup Environment
        ini_set('memory_limit', '1024M');
        if (ob_get_length()) ob_end_clean();

        // 2. Data Retrieval
        $post = $this->input->post();
        $chart = isset($post['chart_images']) ? $post['chart_images'] : array();

        $logo_url = 'http://52.89.164.142/demonew/ssov2/assets/img/ssov2.png';
        $logo_src = '';

        // Pehle URL se try karein, agar fail ho toh local path dekhein
        $image_data = @file_get_contents($logo_url);
        if ($image_data === false) {
            // Fallback: Agar URL kaam na kare toh local path use karein
            $local_path = FCPATH . 'assets/img/ssov2.png'; // Path adjust karein agar alag ho
            if (file_exists($local_path)) {
                $image_data = file_get_contents($local_path);
            }
        }

        if ($image_data) {
            $logo_src = 'data:image/png;base64,' . base64_encode($image_data);
        }

        // 3. Build the HTML String
        // Note: Inline CSS is used to mimic Bootstrap exactly for TCPDF
        $html = '
        <style>
            body { font-family: helvetica; color: #333; background-color: #f4f7f6; margin: 0; padding: 0; }
            .text-center { text-align: center; }
            .bg-white { background-color: #ffffff; }
            .border-card { border: 1px solid #dee2e6; }
            .mb-0{margin-bottom: 0;}
            
            /* Bootstrap Label Mimic */
            .label-light { font-size: 8pt; color: #666; font-weight: 300;}
            
            /* Bootstrap Input Group Mimic */
            .input-group-table { border-collapse: separate; width: 100%; margin-bottom: 0;}
            .input-addon { background-color: #e9ecef; border: 1px solid #ced4da; color: #495057; font-weight: bold;}
            .input-field { background-color: #ffffff; border: 1px solid #ced4da; padding: 7px; font-weight: bold; font-size: 9pt; }
            
            /* Bucket Styling */
            .bucket-block { background-color: #ffffff; border: 1px solid #dee2e6; padding: 0px; line-height: 1;}
            .bucket-header { font-size: 8pt; font-weight: 500; color: #333; margin-bottom: 5pt;}
            .percentage-result { font-size: 8pt; font-weight: bold; color: #000;}
            .footer-calc { font-size: 8pt; font-weight: bold; }
        </style>

        <table width="100%" cellpadding="10">
            <tr><td class="text-center"><h1 class="mb-0" style="font-size: 10pt;">Current Plan vs. Optimized Plan</h1></td></tr>
        </table>

        <table width="100%" cellspacing="0" class="bg-white border-card mb-0">
            <tr>
                <td align="center">
                    <div class="label-light">Annual Income<br/> Goal</div>
                    <div>
                        <table class="input-group-table mb-0" width="100%">
                            <tr>
                                <td class="input-addon" align="center" width="15%">$</td>
                                <td class="input-field" width="85%">'.number_format($post['aincodeGoal'], 0).'</td>
                            </tr>
                        </table>
                    </div>
                </td>
                <td align="center">
                    <div class="label-light">Retirement Assets<br/> Available</div>
                    <div>
                        <table class="input-group-table mb-0" width="100%">
                            <tr>
                                <td class="input-addon" align="center" width="15%">$</td>
                                <td class="input-field" width="85%">'.number_format($post['bretirementAssets'], 0).'</td>
                            </tr>
                        </table>
                    </div>
                </td>
                <td align="center">
                    <div class="label-light">Current Plan\'s<br/> Capital Requirement</div>
                    <div>
                        <table class="input-group-table mb-0" width="100%">
                            <tr>
                                <td class="input-addon" align="center" width="15%">$</td>
                                <td class="input-field" width="85%">'.number_format($post['ccurrentPlanCapital'], 0).'</td>
                            </tr>
                        </table>
                    </div>
                </td>
                <td align="center">
                    <div class="label-light">+/- Ret Assets-Cap<br/> Req\'s</div>
                    <div>
                        <table class="input-group-table mb-0" width="100%">
                            <tr>
                                <td class="input-addon" align="center" width="15%">$</td>
                                <td class="input-field" width="85%">'.($post['assetsCap'] >= 0 ? '+' : '').number_format($post['assetsCap'], 0).'</td>
                            </tr>
                        </table>
                    </div>
                </td>
                <td align="center">
                    <div class="label-light">Optimized Plan\'s<br/> Capital Requirement</div>
                    <div>
                        <table class="input-group-table mb-0" width="100%">
                            <tr>
                                <td class="input-addon" align="center" width="15%">$</td>
                                <td class="input-field" width="85%">'.number_format($post['doptimizedPlan'], 0).'</td>
                            </tr>
                        </table>
                    </div>
                </td>                
                <td align="center">
                    <div class="label-light">+/- Ret Assets-Cap<br/> Req\'s</div>
                    <div>
                        <table class="input-group-table mb-0" width="100%">
                            <tr>
                                <td class="input-addon" align="center" width="15%">$</td>
                                <td class="input-field" width="85%">'.($post['assetsLi'] >= 0 ? '+' : '').number_format($post['assetsLi'], 0).'</td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>
        
        <div style="height: 10px"></div>

        <table width="100%" class="mb-0">
            <tr><td class="text-center"><h2 class="mb-0" style="font-size: 10pt;">Current Tactical Retirement Income Plan</h2></td></tr>
        </table>

        <table width="100%" cellpadding="5" cellspacing="0" class="mb-0">
            <tr>
                <td width="33.33%">
                    <div class="bucket-block text-center">
                        <div class="bucket-header">Income Bucket</div>
                        <span class="label-light">Assets: <b>'.number_format($post['asstesAllocated'], 0).'%</b> | Invested: <b>$'.number_format($post['amouuntInvested'], 0).'</b></span>
                        <br/><img src="'.$chart['chart'].'" width="70" />
                        <br/><span style="font-size: 7pt;">Income Plan Capital Requirement Achieved:</span>
                        <br/><span class="percentage-result">'.number_format($post['L'], 0).'%</span><br/>
                    </div>
                </td>
                <td width="33.33%">
                    <div class="bucket-block text-center">
                        <div class="bucket-header">Discretionary Bucket</div>
                        <span class="label-light">Assets: <b>'.$post['asstesAllocated1'].'%</b> | Invested: <b>$'.number_format($post['amouuntInvested1'], 0).'</b></span>
                        <br/><img src="'.$chart['chart1'].'" width="70" />
                        <br/><span style="font-size: 7pt;">Capital Available For Discretionary Needs:</span>
                        <br/><span class="percentage-result">$'.number_format($post['amouuntInvested1'], 0).'</span><br/>
                    </div>
                </td>
                <td width="33.33%">
                    <div class="bucket-block text-center">
                        <div class="bucket-header" >Legacy Bucket</div>
                        <span class="label-light">Assets: <b>'.$post['asstesAllocated2'].'%</b> | Invested: <b>$'.number_format($post['amouuntInvested2'], 0).'</b></span>
                        <br/><img src="'.$chart['chart2'].'" width="70" />
                        <br/><span style="font-size: 7pt;">Capital Available For Legacy Needs:</span>
                        <br/><span class="percentage-result">$'.number_format($post['amouuntInvested2'], 0).'</span><br/>
                    </div>
                </td>
            </tr>
        </table>

        <table width="100%" class="mb-0">
            <tr><td class="text-center"><h2 class="mb-0" style="font-size: 10pt;">Optimized Tactical Retirement Income Plan</h2></td></tr>
        </table>

        <table width="100%" cellpadding="5" cellspacing="0" class="mb-0">
            <tr>
                <td width="33.33%">
                    <div class="bucket-block text-center"style="margin:0; padding:0;">
                        <div class="bucket-header"style="margin-top:0; padding-top:0;">Income Bucket</div>
                        <span class="label-light">Assets: <b>'.number_format(($post['doptimizedPlan'] * 100) / $post['bretirementAssets'], 0).'%</b> | Invested*: <b>$'.number_format($post['doptimizedPlan'], 0).'</b></span>
                        <br/>
                        <table width="100%" class="mb-0"style="margin:0; padding:0;">
                            <tr>
                                <td align="center" width="50%" class="text-center"><img src="'.$chart['chart4'].'" width="45"/></td>
                                <td align="center" width="45%" class="text-center"><img src="'.$chart['chart5'].'" width="45"/></td>
                            </tr>
                        </table>
                        <span style="font-size: 7pt;">Income Plan Capital Requirement Achieved:</span>
                        <br/><span class="percentage-result">100%</span><br/>
                    </div>
                </td>
                <td width="33.33%">
                    <div class="bucket-block text-center"style="margin:0; padding:0;">
                        <div class="bucket-header"style="margin-top:0; padding-top:0;">Discretionary Bucket</div>
                        <span class="label-light">Assets: <b>'.$post['asstesAllocated1'].'%</b> | Invested: <b>$'.number_format($post['fifthDicbucket'], 0).'</b></span>
                        <br/><img src="'.$chart['chart6'].'" width="70" />
                        <br/><span style="font-size: 7pt;">Capital Available For Discretionary Needs:</span>
                        <br/><span class="percentage-result">$'.number_format($post['fifthDicbucket'], 0).'</span><br/>
                    </div>
                </td>
                <td width="33.33%">
                    <div class="bucket-block text-center"style="margin:0; padding:0;">
                        <div class="bucket-header"style="margin-top:0; padding-top:0;">Legacy Bucket</div>
                        <span class="label-light">Assets: <b>'.$post['asstesAllocated2'].'%</b> | Invested: <b>$'.number_format($post['sixDicBucket'], 0).'</b></span>
                        <br/><img src="'.$chart['chart7'].'" width="70" />
                        <br/><span style="font-size: 7pt;">Capital Available For Legacy Needs:</span>
                        <br/><span class="percentage-result">$'.number_format($post['sixDicBucket'], 0).'</span><br/>
                    </div>
                </td>
            </tr>
        </table>
        <div style="margin-left: 20px;">
            <span class="footer-calc bg-white border-card">
                (*LIBR=$'.number_format($post['libr_val'], 0).' + Bridge=$'.number_format($post['bridge_val'], 0).')
            </span>
        </div>';

        // 4. Execution Logic
        try {
            $this->load->library('Pdf');
            $pdf = new Pdf('L', 'mm', 'A4', true, 'UTF-8', false);
            
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);
            $pdf->SetMargins(10, 8, 10);
            $pdf->SetAutoPageBreak(TRUE, 5);
            $pdf->AddPage('L'); 
            
            // --- WRITE MAIN CONTENT ---
            $pdf->writeHTML($html, true, false, true, false, '');

            $pdf->SetAutoPageBreak(FALSE);
            $pdf->SetY(-15); 
            
            // Footer ka HTML alag se banaya hai taaki ye neeche fix rahe
            $footer_html = '
            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td width="50%" align="left" style="vertical-align: bottom;">
                        <img src="'.$logo_src.'" height="35" style="display:block;" />
                    </td>
                </tr>
            </table>';
            
            $pdf->writeHTML($footer_html, true, false, true, false, '');
            
            ob_end_clean();
            $pdf->Output('Landscape_Retirement_Report.pdf', 'I');
            exit;
        } catch (Exception $e) {
            die("Landscape Error: " . $e->getMessage());
        }
    }
}
