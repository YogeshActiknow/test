<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Single extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if ($this->session->userdata('admin_type') != '2') {
            return redirect('login');
        }
        $this->load->model('Single_Model');
        $this->load->model('PDF_Model');
    }

    public function index($id = "")
    {
        if (!empty($id)) {
            $data['title']     = 'Edit Enrollment';
            $data['clientID']     = base64_decode($id);
            $row    = $this->PDF_Model->fetchMarriedRecords($id);
            $data['row'] = $row;
            $data['id']     = $id;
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
        // echo "<pre>";print_r($data);exit;
        $this->load->view('common/header', $data);
        $this->load->view('common/navbar');
        $this->load->view('common/sidebar-single');
        return $this->load->view('agent/single/addEnrollment', ['data' => $data]);
        exit();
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

        $annuity_price  = (float)$data['intake_H54'];
        $annuity_income = (float)$data['intake_H52'];

        // ================
        $annuity_price_Ac  = 1;
        $annuity_income_Ac  = 0;

        // echo $id; exit();
        // $getProb = $this->getCurelParams($initial_capital_C, $capital_invested_C, $desired_income_C, $timeHorizon, $incomeDelay_C, $desired_probability_of_success, $stock_allocation, $bond_allocation, $annual_fee,$annuity_scales,$annuity_return,$annuity_allocation);

        // $getProbTwo = $this->getCurelParams($initial_capital_C, $capital_invested_A, $desired_income_A, $timeHorizon, $incomeDelay_A, $desired_probability_of_success, $stock_allocation, $bond_allocation, $annual_fee,$annuity_scales,$annuity_return,$annuity_allocation);

        // $getProbThree = $this->getCurelParams($initial_capital_C, $capital_invested_O, $desired_income_O, $timeHorizon, $incomeDelay_O, $desired_probability_of_success, $stock_allocation, $bond_allocation, $annual_fee,$annuity_scales,$annuity_return,$annuity_allocation);

        // // Start total timer
        $paramsArray = [
            ['initial_capital' => $initial_capital_C, 'capital_invested' => $capital_invested_C, 'desired_income' => $desired_income_C, 'timeHorizon' => $timeHorizon, 'incomeDelay' => $incomeDelay_C, 'desired_probability_of_success' => $desired_probability_of_success, 'stock_allocation' => $stock_allocation, 'bond_allocation' => $bond_allocation, 'annual_fee' => $annual_fee, 'annuity_scales' => $annuity_scales, 'annuity_price'=>$annuity_price_Ac,'annuity_income'=>$annuity_income_Ac],
            ['initial_capital' => $initial_capital_C, 'capital_invested' => $capital_invested_A, 'desired_income' => $desired_income_A, 'timeHorizon' => $timeHorizon, 'incomeDelay' => $incomeDelay_A, 'desired_probability_of_success' => $desired_probability_of_success, 'stock_allocation' => $stock_allocation, 'bond_allocation' => $bond_allocation, 'annual_fee' => $annual_fee, 'annuity_scales' => $annuity_scales, 'annuity_price'=>$annuity_price_Ac,'annuity_income'=>$annuity_income_Ac],
            ['initial_capital' => $initial_capital_C, 'capital_invested' => $capital_invested_O, 'desired_income' => $desired_income_O, 'timeHorizon' => $timeHorizon, 'incomeDelay' => $incomeDelay_O, 'desired_probability_of_success' => $desired_probability_of_success, 'stock_allocation' => $stock_allocation, 'bond_allocation' => $bond_allocation, 'annual_fee' => $annual_fee, 'annuity_scales' => $annuity_scales, 'annuity_price'=>$annuity_price,'annuity_income'=>$annuity_income]
        ];

        list($getProb, $getProbTwo, $getProbThree) = $this->getCurelParamsParallel($paramsArray);


        //echo 'data';exit;

        // echo "<pre>";print_r($getProb);
        // echo "<pre>";print_r($getProbTwo);
        // echo "<pre>";print_r($getProbThree);exit;

        $intake_H44 = $data['intake_H44'] ?? 0;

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
                'intake_H44' => $intake_H44,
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
                'intake_H44' => $intake_H44,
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
                'intake_H44' => $intake_H44,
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

    public function getCurelParamsParallel($paramsArray)
    {
        $multiCurl = [];
        $result = [];
        $mh = curl_multi_init();

        foreach ($paramsArray as $key => $p) {
            $url = "http://44.237.173.197:5000/api?initial_capital={$p['initial_capital']}&capital_invested={$p['capital_invested']}&desired_income={$p['desired_income']}&number_of_simulations=10000&stock_allocation={$p['stock_allocation']}&bond_allocation={$p['bond_allocation']}&cash_allocation=0&fees={$p['annual_fee']}&time_horizon={$p['timeHorizon']}&income_delay={$p['incomeDelay']}&desired_probability_of_success={$p['desired_probability_of_success']}&annuity_price={$p['annuity_price']}&annuity_income={$p['annuity_income']}&annuity_scales_with_inflation={$p['annuity_scales']}&probability_intervals=[24,49,99,199,299,499,999]";

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
            // curl_setopt($ch, CURLOPT_TIMEOUT, 25);
            curl_setopt($ch, CURLOPT_FAILONERROR, true);

            curl_multi_add_handle($mh, $ch);
            $multiCurl[$key] = $ch;
        }

        $running = null;
        do {
            curl_multi_exec($mh, $running);
            curl_multi_select($mh);
        } while ($running > 0);

        foreach ($multiCurl as $key => $ch) {
            $response = curl_multi_getcontent($ch);
            $result[$key] = json_decode($response);
            curl_multi_remove_handle($mh, $ch);
        }

        curl_multi_close($mh);
        // echo "<pre>";print_r($result);exit;
        return $result;
    }


    public function getCurelParams($initial_capital, $capital_invested, $desired_income, $timeHorizon, $incomeDelay, $desired_probability_of_success, $stock_allocation, $bond_allocation, $annual_fee,$annuity_scales,$annuity_return,$annuity_allocation)
    {
        // echo "<pre>";
        // print_r($annual_fee);
        // exit();

        $url = "http://44.237.173.197:5000/api?initial_capital={$initial_capital}&capital_invested={$capital_invested}&desired_income={$desired_income}&number_of_simulations=10000&stock_allocation={$stock_allocation}&bond_allocation={$bond_allocation}&cash_allocation=0&fees={$annual_fee}&time_horizon={$timeHorizon}&income_delay=$incomeDelay&desired_probability_of_success={$desired_probability_of_success}&annuity_allocation=$annuity_allocation&annuity_return=$annuity_return&annuity_scales_with_inflation=$annuity_scales&probability_intervals=[24,49,99,199,299,499,999]";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // max 25s for total request
        curl_setopt($ch, CURLOPT_FAILONERROR, true);  // fail if HTTP error
        //curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
        $response = curl_exec($ch);
        // echo "<pre>";print_r($url);exit;
        $result = json_decode($response);
        curl_close($ch); // Close the connection

        return $result;
    }
    public function fetchAgeOption()
    {
        $year = $this->input->post('year');
        if ($year != '') {
            $data = $this->Single_Model->fetchAgeOption($year);
            foreach ($data as $key => $val) {
                echo '<option value="' . $val->id . '">' . $val->age . '</option>';
            }
        }
    }

    public function getIntake_H31_K31()
    {
        $value = $this->input->post('value');
        if ($value != '') {
            echo json_encode($this->Single_Model->getIntake_H31_K31($value));
            exit();
        }
    }

    public function getIntake_H44_H45()
    {
        $intake_H41 = $this->input->post('intake_H41');
        $intake_H42 = $this->input->post('intake_H42');
        $intake_H43 = $this->input->post('intake_H43');
        $BridgeCurrent = $this->input->post('BridgeCurrent');
        $intake_annual_fee = $this->input->post('intake_annual_fee');

        echo json_encode($this->Single_Model->getIntake_H44_H45($intake_H41, $intake_H42, $intake_H43, $intake_annual_fee, $BridgeCurrent));
        exit();
    }

    public function getSwrWithoutBridgePeriod()
    {
        $intake_H41 = $this->input->post('intake_H41');
        $intake_H42 = $this->input->post('intake_H42');
        $intake_H43 = $this->input->post('intake_H43');
        $intake_annual_fee = $this->input->post('intake_annual_fee');
        $type = $this->input->post('type');
        echo json_encode($this->Single_Model->getSwrWithoutBridgePeriod($intake_H41, $intake_H42, $intake_H43, $intake_annual_fee, $type));
        exit();
    }

    public function spouseTableDesign()
    {
        $year = $this->input->post('year');
        $value = $this->input->post('value');
        if ($year != '') {
            $data = $this->Single_Model->spouseTableDesign($year);
            if (count($data) > 0) {
                $output =     "";
                echo    "	<table class='table table-default table-bordered table-striped spouse-table-style'>
                    			<thead>
		                            <tr>
		                                <th>FRA</th>
		                                <th>Monthly</th>
		                                <th>Annual</th>
		                            </tr>
		                        </thead>";
                $output .=    "<tbody>";
                foreach ($data as $key) {
                    $monthly =     $key->spouse2 * $value;
                    $annual  =    12 * $monthly;
                    $output .=    "<tr>";
                    $output .=    "<td>" . $key->age . "</td>";
                    $output .=    "<td>" . number_format($monthly) . "</td>";
                    $output .=    "<td>" . number_format($annual) . "</td>";
                    $output .=    "<td id='indexSpouse1_" . $key->id . "' style='display: none;'>" . $annual . "</td>";
                    $output .=    "</tr>";
                }
                $output .=    "<tbody>";
                $output .=    "</table>";
                echo $output;
            }
        }
    }

    public function saveEnrollment()
    {
        $data = $this->input->post('data');

        $result = $this->Single_Model->saveEnrollment($data);
        if ($result['status'] == 'success') {
            $encodedId = base64_encode($result['id']);
            $url = "single/index/" . $encodedId;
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
            $result = $this->Single_Model->fetchEditEnrollment($clientID);
            $result = (array)$result;
            $result['intake_H4'] = crypto_string('decrypt', $result['intake_H4']);
            $result['intake_H5'] = crypto_string('decrypt', $result['intake_H5']);

            //echo "<pre>";print_r($result);exit;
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
        echo $this->Single_Model->deleteEnrollment($id, $password);
        exit();
    }

    //Add by 04092023
    public function fetchSpecificAgeOption()
    {
        $year = $this->input->post('year');
        if ($year != '') {
            $data = $this->Single_Model->fetchAgeOptionSpecific($year);
            foreach ($data as $key => $val) {
                echo '<option value="' . $val->id . '">' . $val->age . '</option>';
            }
        }
    }
    // End
}
