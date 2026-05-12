<?php
header('Content-Type: text/html; charset=utf-8');
defined('BASEPATH') or exit('No direct script access allowed');

class MarriedPDF extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if ($this->session->userdata('admin_type') != '2') {
            return redirect('login');
        }
        $this->load->model('PDF_Model');
        $this->load->model('Married_Model');
    }

    public function index($id = "")
    {
        $data['title'] = 'PDF Generate';
        $this->load->view('common/header', $data);

        $row   =   $this->PDF_Model->generateImage($id);
        // echo "<pre>";
        // print_r($row);exit;
        // $pieChartSources = ($row['clientData']->intake_H33 * 12) + $row['clientData']->current_H11 + $row['clientData']->current_H12;
        // $denominator = $row['clientData']->current_H10;
        // $pieChartSources = ($denominator != 0) ? $pieChartSources / $row['clientData']->current_H10 : 0;
        // $pieChartSaving = $row['clientData']->current_H14 + $row['clientData']->opInput_H13;
        // $pieChartSaving = ($denominator != 0) ? $pieChartSaving / $row['clientData']->current_H10 : 0;
        // $pieChartSources = round($pieChartSources * 100);
        // $pieChartSaving = round($pieChartSaving * 100);

        $h11 = $row['clientData']->current_H11;
        $h12 = $row['clientData']->current_H12;
        $h13 = $row['clientData']->current_H13;
        $h10 = $row['clientData']->current_H10;
        if ($h10 != 0) {
            $pieChartSources = round((($h11 + $h12 + $h13) / $h10) * 100);
        } else {
            $pieChartSources = 0; // avoid division by zero
        }
        // for red part
        $pieChartSaving = 100 - $pieChartSources;

        return $this->load->view('agent/married/pdf', ['row' => $row, 'pieChartSources' => $pieChartSources, 'pieChartSaving' => $pieChartSaving]);
        exit();
    }

    public function makeDirectry()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
        $id = $_POST['id'];
        if (!empty($id)) {
            $upload_dir  = FCPATH . "docPDF/married/" . $id . "/";
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777);
            }
            chmod($upload_dir, 0777);
            $imageNumber = $_POST['number'];
            $root = $upload_dir . $imageNumber . '.png';
            // move_uploaded_file($_FILES['image']['tmp_name'], $root);
            // chmod($root, 0777);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $root)) {
                chmod($root, 0777);
                echo json_encode(['status' => 'success', 'path' => $root]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Upload failed']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'ID is missing']);
        }
        exit;
    }
    // public function getCurelParams()
    // {
    //     $ch = curl_init();
    //     curl_setopt($ch, CURLOPT_URL, 'http://44.230.62.131:5000/api?initial_capital=1000000&capital_invested=1000000&desired_income=40000&number_of_simulations=10000&stock_allocation=60&bond_allocation=40&cash_allocation=0&fees=1&time_horizon=30&income_delay=0&desired_probability_of_success=95&probability_intervals=[24,49,99,199,299,499,999]');
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     //curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
    //     $response = curl_exec($ch);
    //     $result = json_decode($response);
    //     curl_close($ch); // Close the connection

    //     return $result;
    // }

    public function getParamsData($client_id, $type)
    {
        $query = $this->db->query('SELECT * FROM tbl_api_data WHERE client_id = ? AND type = ?', array($client_id, $type));
        $response = $query->row();
        // echo "<pre>";
        // print_r($response);
        // exit();
        return $response;
    }

    function adjustOptimizedPercentage($numerator, $denominator)
    {
        if ($denominator == 0) {
            return '0.00'; // Avoid division by zero
        }

        $rawPercentage = ($numerator / $denominator) * 100;

        if ($rawPercentage >= 100 && $rawPercentage < 200) {
            // Drop the first digit (e.g., 123 → 23)
            $adjusted = $rawPercentage - 100;
        } elseif ($rawPercentage >= 200) {
            // Subtract 100 (e.g., 234 → 134)
            $adjusted = $rawPercentage - 100;
        } else {
            $adjusted = $rawPercentage;
        }

        return number_format($adjusted, 2); // Return with 2 decimal places
    }


    public function married()
    {
        ob_start();
        $this->load->library('Pdf');

        $id     = $this->uri->segment(3);


        // echo $id; exit;

        $row    = $this->PDF_Model->fetchMarriedRecords($id);
        // $pdfURL = base_url("docPDF/married/" . $row->id . "/5.png");
        // echo "<pre>";
        // print_r($pdfURL);exit;

        // $this->load->view('agent/married/pdf',['row'=>$row]);exit;


        $intake_H4 = crypto_string('decrypt', $row->intake_H4);
        $intake_K4 = crypto_string('decrypt', $row->intake_K4);
        $intake_H5 = crypto_string('decrypt', $row->intake_H5);
        $intake_K5 = crypto_string('decrypt', $row->intake_K5);

        // if($row->type == 10 || $row->type == 13){
        //     $text_intake_H8 = $text_intake_H9 = $text_intake_H11 = '';
        // } else {
        //     $text_intake_H8 = ', if any';
        //     $text_intake_H9 = 'If Yes, ';
        //     $text_intake_H11 = 'If No, ';
        // }

        // Saved PDF Page name...
        if ($row->type == 10) {
            $pdfPageName = "Married No Pension ";
        } else if ($row->type == 11) {
            $pdfPageName = "Married Pension WITH Automatic COLA ";
        } else if ($row->type == 12) {
            $pdfPageName = "Married Pension NO Automatic COLA ";
        } else if ($row->type == 13) {
            $pdfPageName = "Married One Spouse already Filed No Pension ";
        } else if ($row->type == 14) {
            $pdfPageName = "Married One Spouse Already Filed Pension WITH Automatic COLA ";
        } else {
            $pdfPageName = "Married One Spouse Already Filed Pension NO Automatic COLA ";
        }

        if ($row->intake_H49 == 1) {
            $intake_H49 = "Married filing jointly";
        } else if ($row->intake_H49 == 2) {
            $intake_H49 = "Single, head of household, qualifying widow(er), or married filing separately and you lived apart from your spouse for all of the prior year";
        } else {
            $intake_H49 = "Married filing separately and you lived with your spouse at any time in prior tax year";
        }

        if ($row->intake_H53 == 1) {
            $Insurance_text = "Single Premium Immediate Annuity (SPIA)";
        } else if ($row->intake_H53 == 2) {
            $Insurance_text = "Deferred Annuity with Income Rider (DAIR)";
        } else {
            $Insurance_text = "Deferred Income Annuity (DIA)";
        }

        if ($row->intake_H41 == 1) {
            $intake_H41 = "20/80";
        } else if ($row->intake_H41 == 2) {
            $intake_H41 = "40/60";
        } else if ($row->intake_H41 == 3) {
            $intake_H41 = "60/40";
        } else {
            $intake_H41 = "80/20";
        }

        if ($row->intake_H42 == 1) {
            $intake_H42 = "15";
        } else if ($row->intake_H42 == 2) {
            $intake_H42 = "20";
        } else if ($row->intake_H42 == 3) {
            $intake_H42 = "25";
        } else if ($row->intake_H42 == 4) {
            $intake_H42 = "30";
        } else if ($row->intake_H42 == 5) {
            $intake_H42 = "35";
        } else {
            $intake_H42 = "40";
        }

        if ($row->intake_H43 == 1) {
            $intake_H43 = "99";
        } else if ($row->intake_H43 == 2) {
            $intake_H43 = "95";
        } else if ($row->intake_H43 == 3) {
            $intake_H43 = "90";
        } else if ($row->intake_H43 == 4) {
            $intake_H43 = "80";
        } else {
            $intake_H43 = "50";
        }

        if ($row->intake_H8 == "Yes") {
            $intake_H10 = '$ ' . number_format($row->intake_H10);
            $intake_H9  = $row->intake_H9;
            $intake_H11 = NULL;
        } else {
            $intake_H9  = $intake_H10 = NULL;
            $intake_H11 = '$ ' . number_format($row->intake_H11);
        }

        if ($row->intake_K8 == "Yes") {
            $intake_K10 = '$ ' . number_format($row->intake_K10);
            $intake_K9  = $row->intake_K9;
            $intake_K11 = NULL;
        } else {
            $intake_K9  = $intake_K10 = NULL;
            $intake_K11 = '$ ' . number_format($row->intake_K11);
        }

        if ($row->profile == 3 || $row->profile == 4) {
            if ($row->intake_H8 == "Yes") {
                $intake_H23 = $intake_H25 = NULL;
            } else {
                $intake_H23 = $row->intake_H23;
                $intake_H25 = $row->intake_H25;
            }
        } else {
            $intake_H23 = $row->intake_H23;
            $intake_H25 = $row->intake_H25;
        }
        if ($row->profile == 3 || $row->profile == 4) {
            if ($row->intake_K8 == "Yes") {
                $intake_K23 = $intake_K25 = NULL;
            } else {
                $intake_K23 = $row->intake_K23;
                $intake_K25 = $row->intake_K25;
            }
        } else {
            $intake_K23 = $row->intake_K23;
            $intake_K25 = $row->intake_K25;
        }

        // set value of H27, H28, H29
        if ($row->intake_H26 == "Yes") {
            $intake_H27 = '$ ' . number_format($row->intake_H27);
            $intake_H28 = $row->intake_H28;
            $intake_H29 = $row->intake_H29;
            $intake_H30 = $row->intake_H30;
            $intake_H31 = '$ ' . number_format($row->intake_H31);
        } else {
            $intake_H27 = $intake_H28 = $intake_H29 = $intake_H30 = $intake_H31 = NULL;
        }
        // set value of K27, K28, K29
        if ($row->intake_K26 == "Yes") {
            $intake_K27 = '$ ' . number_format($row->intake_K27);
            $intake_K28 = $row->intake_K28;
            $intake_K29 = $row->intake_K29;
            $intake_K30 = $row->intake_K30;
            $intake_K31 = '$ ' . number_format($row->intake_K31);
        } else {
            $intake_K27 = $intake_K28 = $intake_K29 = $intake_K30 = $intake_K31 = NULL;
        }

        // set value of H30, H31
        //echo $row->intake_H29;exit;
        if ($intake_H29 == "Public") {
            $intake_H30 = $row->intake_H30;
            $intake_H31 = '$ ' . number_format($row->intake_H31);
        } else {
            $intake_H30 =  NULL;
        }
        // set value of K30, K31
        if ($intake_K29 == "Public") {
            $intake_K30 = $row->intake_K30;
            $intake_K31 = '$ ' . number_format($row->intake_K31);
        } else {
            $intake_K30 = NULL;
        }

        $intake_H16 = ($row->intake_H16 == 0) ? NULL : $row->intake_H16;
        $intake_K16 = ($row->intake_K16 == 0) ? NULL : $row->intake_K16;

        $income_C3_text = ($row->income_C3 == 'Current') ? 'Current' : 'Alternative';
        $income_D3_text = ($row->income_D3 == 'Alternative') ? 'Alternative' : 'Optimized';

        $self_tbl   = $this->tableDesign(date('Y', strtotime($intake_H5)), $row->intake_H13, 'H');
        $spouse_tbl = $this->tableDesign(date('Y', strtotime($intake_K5)), $row->intake_K13, 'K');
        $plan_C18 = $row->intake_H37 + $row->intake_K37;
        $planFOr = $plan_C18 - $row->ss_C21;


        $alternativeVal = $plan_C18 - $row->ss_D21;
        $alternativeData = $row->current_H44;
        //echo $alternativeData;exit;

        $alternativeDatat = ($alternativeData / 100) * $alternativeVal;

        $prob_E15 = $alternativeDatat;
        $incomeList = round($row->opOutput_C23 - $prob_E15);
        if ($incomeList < 1)
            $incomeList = 0;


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
        if ($op_C6PlanningFinal == 0)
            $op_C6PlanningFinal = $row->opOutput_C12;
        $op_C6PlanningFinal = $op_C6PlanningFinal - 1;
        $optimizedPlanFinal = $optimizedPlanFinal - 2;

        if ($currentPlanFinal == 0)
            $currentPlanFinal = $row->plan_C11;
        if ($alternativePlanFinal == 0)
            $alternativePlanFinal = $row->plan_E11;
        if ($optimizedPlanFinal == 0)
            $optimizedPlanFinal = $row->plan_D11;

        $rowList   =   $this->PDF_Model->generateImage($id);

        $currentPlanFinal = $row->disclosures_project_income_current;
        $alternativePlanFinal = $row->disclosures_project_income_alter;
        $optimizedPlanFinal = $row->disclosures_project_income_optimized;
        $ss_C6PlanningFinal = $row->disclosures_social_current;
        $al_C6PlanningFinal = $row->disclosures_social_alter;
        $op_C6PlanningFinal = $row->disclosures_social_optimized;


        // $pieChartSources = ($rowList['clientData']->intake_H33 * 12) + $rowList['clientData']->current_H11 + $rowList['clientData']->current_H12;
        // $pieChartSources = $pieChartSources / $rowList['clientData']->current_H10;
        // $pieChartSaving = $rowList['clientData']->current_H14 + $rowList['clientData']->opInput_H13;
        // $pieChartSaving = $pieChartSaving / $rowList['clientData']->current_H10;
        // $pieChartSources = round($pieChartSources * 100);

        // $pieChartSaving = round($pieChartSaving * 100);
        $h11 = $rowList['clientData']->current_H11;
        $h12 = $rowList['clientData']->current_H12;
        $h13 = $rowList['clientData']->current_H13;
        $h10 = $rowList['clientData']->current_H10;
        if ($h10 != 0) {
            $pieChartSources = round((($h11 + $h12 + $h13) / $h10) * 100);
        } else {
            $pieChartSources = 0; // avoid division by zero
        }
        // for red part
        $pieChartSaving = 100 - $pieChartSources;


        //percentage calculate for RETIREMENT INCOME PLAN EFFECTIVENESS
        $percentage1Raw = ($row->ss_C17 != 0)
            ? (($row->plan_C18 * 0.024) / $row->ss_C17) * 100
            : 0;

        $percentage1 = number_format($percentage1Raw);
        $percentage2 = 100;

        $withoutMarketPer1 =  $row->ss_C72;
        $withoutMarketPer2 =  $row->opOutput_C6;

        $notTaxablePer1 = ($row->disclosures_project_income_current != 0)
            ? round((($row->disclosures_project_income_current - $row->ss_C68) / $row->disclosures_project_income_current) * 100)
            : 0;

        $notTaxablePer2 = round(((($optimizedPlanFinal - $row->ss_D68) / $optimizedPlanFinal) * 100));

        $survivorIncomePer1 = round((($row->ss_C74 / $row->income_goal) * 100));
        $survivorIncomePer2 = round((($row->opOutput_C74a / $row->income_goal) * 100));

        $acSurvivorIncomePer1 = round((($row->ss_C741 / $row->income_goal) * 100));
        $acSurvivorIncomePer2 = round((($row->opOutput_D741 / $row->income_goal) * 100));

        $capitalAvailablePer1 = round((($row->plan_C18 / $row->ss_C41) * 100));
        $capitalAvailablePer2 = round((($row->plan_D18 / $row->opOutput_C47) * 100));

        $group1 = [
            (float) $percentage1,
            (float) $withoutMarketPer1,
            (float) $notTaxablePer1,
            (float) $survivorIncomePer1,
            (float) $acSurvivorIncomePer1,
            (float) $capitalAvailablePer1
        ];

        // Group all the "2" variables
        $group2 = [
            (float) $percentage2,
            (float) $withoutMarketPer2,
            (float) $notTaxablePer2,
            (float) $survivorIncomePer2,
            (float) $acSurvivorIncomePer2,
            (float) $capitalAvailablePer2
        ];
        $planEffectiveScore1 = count($group1) ? round(array_sum($group1) / count($group1), 2) : 0;
        $planEffectiveScore2 = count($group2) ? round(array_sum($group2) / count($group2), 2) : 0;


        // TCPDF Library......
        $pdf = new Pdf('P', 'mm', 'A4', true, 'UTF-8', false);


        // $pdf->setData($template);

        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->SetFontSize(12);
        $pdf->SetFooterMargin(18);
        $pdf->SetTitle($pdfPageName);
        $getProb = $this->getParamsData($id, 1);
        $getProbTwo = $this->getParamsData($id, 2);
        $getProbThree = $this->getParamsData($id, 3);
        $prob1a = round($getProb->prob8);
        $prob9a = round($getProb->prob9);
        $prob1 = round($getProb->prob1);
        $prob4 = round($getProb->prob4);
        $prob6 = round($getProb->prob6);
        $prob7c = round($getProbThree->prob5);
        $prob7a = round($getProb->prob5);

        $adjustedPercentage = $this->adjustOptimizedPercentage(round($getProbThree->prob2), round($getProb->prob2));

        $adjustedPercentageSecond = $this->adjustOptimizedPercentage(round($getProbThree->prob3), round($getProb->prob3));

        $adjustedPercentageThird = $this->adjustOptimizedPercentage(round($getProbThree->prob5), round($getProb->prob5));
        $thirdColumn = '<tr style="color:#4d4d4d;">
                            <td colspan="4" align="center" style="font-size: 5px;">&nbsp;</td>
                        </tr>
                        <tr style="color:#4d4d4d;background-color: #e2efda;">
                                    <td width="5%">&#x2022;</td>
                                    <td width="95%" align="left" style="font-size: 9px;">Under the <b>OPTIMIZED</b> scenario
                                        you are <b>' . number_format($adjustedPercentageThird) . '% </b> more likely to have <b>$' . number_format($plan_C18 * 3) . '</b> to <b>$' . number_format($plan_C18 * 4.99) . '</b> in year ' . $intake_H42 . ' than you are
                                        in the Current scenario.</td>
                                </tr>';
        $columnStyle4 = 'color:#4d4d4d;';                                
        $columnStyle5 = 'color:#4d4d4d;background-color: #e2efda;';                               
        if ($prob7c < $prob7a){
            $columnStyle4 = 'color:#4d4d4d;background-color: #e2efda;';
            $columnStyle5 = 'color:#4d4d4d;';
            $thirdColumn = '';
        }
        $optimizedFourth  = number_format($prob1a / $prob9a);
        $sentance = 'In year ' . $intake_H42 . ' it is <strong>' . $optimizedFourth . '</strong> more likely the account value will be exhausted than it will be worth <strong>10</strong> times its value in the Current scenario.';
        // if ($prob1a > $prob9a) {
        $totalAmount = $prob1a + $prob1 + $prob4 + $prob6;
        if ($prob9a > 0) {
            $totalAmount = number_format($totalAmount / $prob9a);
        }else{
            $totalAmount = 0;
        }
        // $sentance = 'Under the <b>CURRENT</b> scenario it is  <strong>' . $totalAmount . '</strong> times more likely  the account value will be less than its original value than it will be worth <strong>10</strong> times its original value in ' . $intake_H42 . ' years';
        //}

        $sentenceTemplate = 'Under the <strong>CURRENT</strong> scenario it is <strong>%s times</strong> more likely the account value will be less than its original value than it will be worth 10 times its original value in 30 years.';

        $sentance = sprintf($sentenceTemplate, $totalAmount);


        // echo $sentance;exit;



        // echo "<pre>";
        // echo $getProb->actual_probability_of_success;
        // exit();

        //$this->load->view('agent/married/pdf', ['row' => $row,'getProb'=>$getProb,'getProbTwo'=>$getProbTwo]);
        //exit;


        $pdf->SetFooterMargin(0);
        $pdf->SetAutoPageBreak(TRUE, 0);
        $pdf->SetMargins(0, 22, 0, true);
        $pdf->AddPage('P');
        $firstPage = '<table width="100%" style="font-family:arial;font-size:12pt;color:#4d4d4d;">
      <tr style="color:rgb(80,145,205);font-size:18px;">
          <br/><br/><br/><br/><br/>
          <td align="center">
              <div>
                  <img width="280" src="http://52.89.164.142/demonew/ssov2/assets/img/ssov2.png" >
              </div>
          </td>
      </tr>
      <br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>
      <tr>
          <td style="color:#4d4d4d;">
            <table width="100%">
                <tr>
                    <td width="4%"></td>
                    <td>
                        <h2 style="margin-bottom: 15px;font-size:16pt;">Optimization Analysis</h2>
                        <br/>
                        <p style="font-size:12px;margin-bottom: 0px;line-height:18px;"><b><label>Prepared for:</label></b> ' . $intake_H4 . ' <b>and</b> ' . $intake_K4 . '</p>
                        <p style="font-size:12px;margin-bottom: 0px;line-height:5px;"><b><label>Prepared by:</label></b> ' . $this->session->userdata('admin_name') . '</p>
                        <p style="font-size:12px;margin-bottom: 0px;line-height:5px;"><b><label>Date:</label></b> ' . date("m/d/Y") . '</p>
                    </td>
                </tr>
            </table>

          </td>
      </tr>
      <br/><br/><br/>
      <tr style="background-color:#5f7f38;">
        <td>
            <table width="100%" cellpadding="36">
                <tr>
                    <td style="font-size:13pt;">
                        &nbsp;
                        <br/>
                    </td>
                </tr>
            </table>
        </td>
      </tr>
  </table>';





        $pdf->writeHTML($firstPage, true, false, false, false, '');

        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);

        $pdf->AddPage('P');
        $secondPage = '
<table width="100%" style="font-family:arial;font-size:11pt;color:#4d4d4d;text-align:justify;">
    <tr style="color:#4d4d4d;">
        <td align="center" style="font-size: 20px; font-weight: bold;">Purpose</td>
    </tr>
    <tr style="color:#4d4d4d; font-size: 10px;">
        <td colspan="2" align="center">&nbsp;</td>
    </tr>
    <tr>
        <td><p style="font-size: 10px;">Social Security benefits are a crucial element in the overall retirement income plan of nearly all Americans. Traditionally, the analysis of when those benefits should be taken has been made with a very narrow focus in mind - achieving the maximum dollar amount of benefit based on assumptions related to anticipated mortality. Such analysis focuses purely on the gross dollar amount an applicant should expect to receive over the course of their projected lifetime and proposes a date certain for the filing of benefits that purports to provide the applicant with a maximum benefit. However, missing from this benefit evaluation is the most critical of all components of the retirement income puzzle - fortified annual income designed to fully sustain a client`s income needs for the duration of their life and that of their spouse.  Social Security Optimization does just that, analyzes retirement income needs and formulates a plan to optimize retirement dollars to insure clients never face the single greatest threat to their retirement - the threat of running out of money.</p></td>
    </tr>
</table>';


        $pdf->writeHTML($secondPage, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('P');

        $thirdPage = '
<table width="100%" style="font-family:arial;font-size:11pt;color:#4d4d4d;text-align:justify;">
    <tr style="color:#4d4d4d;">
        <td colspan="3" align="center" style="font-size: 20px; font-weight: bold;">Basic Facts About Social Security Benefits</td>
    </tr>
    <tr style="color:#4d4d4d; font-size: 10px;">
        <td colspan="3" align="center">&nbsp;</td>
    </tr>
    <tr>
        <td width="48%" style="font-size: 10px;">Social Security benefits are based on the amount of credits earned by a worker throughout their employment history. As you work and pay Social Security taxes, you earn Social Security credits. To be eligible for benefits, you must be fully insured, meaning you have earned a minimum of 40 credits, which equates to a minimum of 10 years of full-time employment. If you stop working before you have enough credits to qualify for benefits, the credits you have earned will remain on your record with Social Security and if you later return to work, the additional credits will be added to help reach the 40 credit minimum.
            <br/><br/>
            Widows and widowers, along with children of covered workers, may also be entitled to benefits based on the worker`s record, even if they don`t meet the definition of fully insured.
            <br/><br/>
            There are several categories of employees who are not covered by Social Security and they include: most federal employees hired before 1984, railroad employees with more than 10 years of service, and employees of some state and local governments that chose not to participate in the Social Security program.
            <br/><br/>
            Your actual benefit amount is based on your "average monthly wage" or "average indexed monthly earnings" for the highest 35 years of earnings. This is called the "Primary Insurance Amount".
            <br/><br/>
            Each year, Congress establishes an earnings ceiling subject to Social Security taxes. Income exceeding the ceiling is not accounted for in the calculation of the Primary Insurance Amount.
            <br/><br/>
            Only fully insured individuals are eligible for retirement benefits.
        </td>
        <td width="2%"></td>
        <td width="48%" style="font-size: 10px;">A fully insured worker retiring at Full Retirement Age is entitled to a lifetime monthly benefit equal to the primary insurance amount as defined above.
            <br/><br/>
            An individual may choose to begin taking retirement benefits as early as age 62. However, their benefits will be permanently reduced as a consequence of filing before their Full Retirement Age. This reduction can be as much as 30%.
            <br/><br/>
            When filing for Social Security benefits, timing is the most critical decision. As stated earlier, if you begin to receive benefits prior to Full Retirement Age, your benefit amount is reduced permanently and will also reduce the amount of spousal benefit and survivor benefits for which your family is eligible. Further, if you claim benefits prior to Full Retirement Age and continue working, you may lose some or all of your Social Security benefit as a result of the "earnings test".
            <br/><br/>
            There are a number of other factors that must be considered before deciding when to elect benefits including life expectancy, health status, ability to work, intent to work, monthly income goals and how concerned you are about longevity risk - the risk of running out of money - if you live longer than anticipated. If you are married, there are several other factors that must be taken into consideration, all of which are addressed in this report. The factors that affect this critical decision are complex and require careful analysis and consideration.
            <br/><br/>
            As stated, this process is one that should be discussed in depth with your financial advisor who will consider your Social Security election options in conjunction with your other sources of retirement income, as well as your retirement assets, in order to achieve the optimal strategy.
        </td>
    </tr>
</table>';

        $pdf->writeHTML($thirdPage, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('P');

        $fourthPage = '
<table width="100%" style="font-family:arial;color:#4d4d4d;text-align:justify;">
    <tr style="color:#4d4d4d;">
        <td colspan="3" align="center" style="font-size: 20px; font-weight: bold;">Key Definitions</td>
    </tr>
    <tr style="color:#4d4d4d; font-size: 10px;">
        <td colspan="3" align="center">&nbsp;</td>
    </tr>
    <tr>
        <td width="48%" style="font-size: 10px;"><b>Bridge Capital:</b> The amount of capital needed to meet
        the annual household retirement income goal beginning at the first spouse&#039;s desired retirement age and ending on the date all social security benefits have begun.
            <br/><br/>
            <b>Cost of Living Adjustment (COLA):</b> Represents a potential annual increase applied to a Primary Insurance Amount (PIA), the purpose of which is to ensure the purchasing power of Social Security benefits is not eroded by inflation. The COLA is based on the percentage increase in the Consumer Price Index for Urban Wage Earners and Clerical Workers (CPI-W) from the third quarter of the year prior to the third quarter of the then current year. If there is no increase, there can be no COLA. Social Security cost of living adjustments, declared regularly since 1975, have averaged 3.725% as of October 2025.
            <br/><br/>
            <b>Covered Employment:</b> Employment in a position where Social Security and Medicare tax are deducted from wages.
            <br/><br/>
            <b>Delayed Retirement Credits (DRC):</b> The increase in monthly Social Security benefits you may receive if you delay taking benefits beyond Full Retirement Age, up to age 70.
            <br/><br/>
            <b>Desired Retirement Age (DRA):</b> The age at which you plan to stop working, irrespective of whether or not you begin taking Social Security benefits.
            <br/><br/>
            <b>Earnings Record:</b> The history of your earnings for the years you have worked during your lifetime used by the Social Security Administration to calculate your Primary Insurance Amount.
            <br/><br/>
        </td>
        <td width="2%"></td>
        <td width="48%" style="font-size: 10px;"><b>Earnings Test:</b> The formula applied by the Social Security Administration which reduces the amount of benefit you will receive if you continue work and earn income above a set threshold while receiving benefits. This test does not apply after reaching Full Retirement Age as there is then no limit on earnings.
            <br/><br/>
            <b>Full Retirement Age (FRA):</b> The age at which you are eligible to receive your full monthly benefit as calculated by the Social Security Administration based on your birth year.
            <br/><br/>
            <b>Income Gap:</b> The difference between the income from guaranteed sources and the annual income goal.
            <br/><br/>
            <b>Inflation:</b> The overall general upward price movement of goods and services in an economy.
            <br/><br/>
            <b>Inflation Risk:</b> The risk that inflation will erode purchasing power.
            <br/><br/>
            <b>Longevity Risk:</b> The risk of running out of money in your lifetime.
            <br/><br/>
            <b>Primary Insurance Amount (PIA):</b> The basis for benefits that are paid to an individual by the Social Security Administration and reflects the amount of benefit you will receive at Full Retirement Age.
            <br/><br/>
            <b>Spousal Benefits:</b> Benefits paid to the spouse of an eligible worker.
            <br/><br/>
            <b>Survivor Benefits:</b>  Benefits paid to the surviving spouse, minor or disabled children and/or dependent parents of a deceased eligible worker.
            <br/><br/>
            &nbsp;
        </td>
    </tr>
</table>';

        $pdf->writeHTML($fourthPage, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('P');

        $txt1 = '
<table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="2">
    <tr style="color:#4d4d4d;">
        <td align="center" colspan="3" style="font-size: 12px; font-weight: bold;">SUMMARY OF DATA USED TO CREATE ANALYSIS</td>
    </tr>
    <tr style="font-weight:bold;color:#4d4d4d;background-color:#C6E0B4;">
        <td width="60%" align="left" style="font-weight:bold; font-size: 8px;">Client Information</td>
        <td width="20%" align="center" style="font-weight:bold; font-size: 8px;">Spouse 1</td>
        <td width="20%" align="center" style="font-weight:bold; font-size: 8px;">Spouse 2</td>
    </tr>
     <tr>
        <td align="right" style="font-size: 8px;">Client Name : </td>
        <td align="center" style="font-size: 8px;">' . $intake_H4 . '</td>
        <td align="center" style="font-size: 8px;">' . $intake_K4 . '</td>
     </tr>
     <tr style="background-color: #E2EFDA;">
        <td align="right" style="font-size: 8px;">DOB (yyyy/mm/dd) : </td>
        <td style="font-size: 8px;" align="center">' . $intake_H5 . '</td>
        <td style="font-size: 8px;" align="center">' . $intake_K5 . '</td>
     </tr>

     <tr>
        <td style="font-size: 8px;" align="right">State : </td>
        <td colspan="2" style="font-size: 8px;" align="center">' . $row->state_name . '</td>
    </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 8px;" align="right">Current Age (CA) : </td>
        <td style="font-size: 8px;" align="center">' . number_format((float)$row->intake_H6, 2) . '</td>
        <td style="font-size: 8px;" align="center">' . number_format((float)$row->intake_K6, 2) . '</td>
     </tr>
     <tr>
        <td style="font-size: 8px;" align="right">Projected Annual Earned Income Between CA and Desired Retirement Age (DRA) : </td>
        <td style="font-size: 8px;" align="center">$' . number_format($row->intake_H7) . '</td>
        <td style="font-size: 8px;" align="center">$' . number_format($row->intake_K7) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 8px;" align="right">Currently Receiving Social Security Benefits : </td>
        <td style="font-size: 8px;" align="center">' . $row->intake_H8 . '</td>
        <td style="font-size: 8px;" align="center">' . $row->intake_K8 . '</td>
     </tr>
     <tr>
        <td style="font-size: 8px;" align="right">If Yes, Age Income Begins/Began : </td>
        <td style="font-size: 8px;" align="center">' . $intake_H9 . '</td>
        <td style="font-size: 8px;" align="center">' . $intake_K9 . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 8px;" align="right">Benefit Amount : </td>
        <td style="font-size: 8px;" align="center">' . $intake_H10 . '</td>
        <td style="font-size: 8px;" align="center">' . $intake_K10 . '</td>
     </tr>
     <tr>
        <td style="font-size: 8px;" align="right">If No, Primary Insurance Amount (PIA - Monthly) : </td>
        <td style="font-size: 8px;" align="center">' . $intake_H11 . '</td>
        <td style="font-size: 8px;" align="center">' . $intake_K11 . '</td>
     </tr>
     <tr style="background-color:#C6E0B4;">
        <td colspan="3" style="font-size: 5px;">&nbsp;</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 8px;" align="right">Social Security Benefits (Monthly) : </td>
        <td style="font-size: 8px;" align="center">$' . number_format($row->intake_H13) . '</td>
        <td style="font-size: 8px;" align="center">$' . number_format($row->intake_K13) . '</td>
     </tr>
     <tr>
        <td style="font-size: 8px;" align="right">Spousal Benefit, if any (Monthly) : </td>
        <td style="font-size: 8px;" align="center">$' . number_format($row->intake_H15) . '</td>
        <td style="font-size: 8px;" align="center">$' . number_format($row->intake_K15) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 8px;" align="right">Full Retirement Age (FRA) : </td>
        <td style="font-size: 8px;" align="center">' . $intake_H16 . '</td>
        <td style="font-size: 8px;" align="center">' . $intake_K16 . '</td>
     </tr>
     <tr style="color:#4d4d4d;background-color: #C6E0B4;">
        <td colspan="3" style="font-size: 5px;">&nbsp;</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 8px;" align="right">Desired Retirement Age (DRA) : </td>
        <td style="font-size: 8px;" align="center">' . $row->ageH18 . '</td>
        <td style="font-size: 8px;" align="center">' . $row->ageK18 . '</td>
     </tr>
     <tr>
        <td style="font-size: 8px;" align="right">Current Age you Intend to Take Social Security Benefits : </td>
        <td style="font-size: 8px;" align="center">' . $row->ageH19 . '</td>
        <td style="font-size: 8px;" align="center">' . $row->ageK19 . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 8px;" align="right">Alternative Age to Take Social Security Benefits : </td>
        <td style="font-size: 8px;" align="center">' . $row->ageH20 . '</td>
        <td style="font-size: 8px;" align="center">' . $row->ageK20 . '</td>
     </tr>
     <tr>
        <td style="font-size: 8px;" align="right">Optimum Age to Take Social Security Benefits : </td>
        <td style="font-size: 8px;" align="center">' . $row->ageH21 . '</td>
        <td style="font-size: 8px;" align="center">' . $row->ageK21 . '</td>
     </tr>
     <tr style="background-color: #C6E0B4;">
        <td colspan="3" style="font-size: 5px;">&nbsp;</td>
     </tr>
     <tr>
        <td style="font-size: 8px;" align="right">Do you Have a Pension (Y/N)? : </td>
        <td style="font-size: 8px;" align="center">' . $row->intake_H26 . '</td>
        <td style="font-size: 8px;" align="center">' . $row->intake_K26 . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 8px;" align="right">Monthly Pension Amount : </td>
        <td style="font-size: 8px;" align="center">' . $intake_H27 . '</td>
        <td style="font-size: 8px;" align="center">' . $intake_K27 . '</td>
     </tr>
     <tr>
        <td style="font-size: 8px;" align="right">Age Income Begins/Began : </td>
        <td style="font-size: 8px;" align="center">' . $intake_H28 . '</td>
        <td style="font-size: 8px;" align="center">' . $intake_K28 . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
     <td style="font-size: 8px;" align="right">Monthly Survivor Benefit, if any  : </td>
     <td style="font-size: 8px;" align="center">$' . number_format($row->monthly_benefit_spouse_one) . '</td>
     <td style="font-size: 8px;" align="center">$' . number_format($row->monthly_benefit_spouse_two) . '</td>
  </tr>

     <tr style="background-color: #C6E0B4;">
        <td colspan="3" style="font-size: 5px;">&nbsp;</td>
     </tr>
     <tr>
        <td style="font-size: 8px;" align="right">Other Guaranteed Income Amount (Monthly), if any : </td>
        <td style="font-size: 8px;" align="center">$' . number_format($row->intake_H33) . '</td>
        <td style="font-size: 8px;" align="center">$' . number_format($row->intake_K33) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 8px;" align="right">Age Income Begins/Began : </td>
        <td style="font-size: 8px;" align="center">' . $row->intake_H34 . '</td>
        <td style="font-size: 8px;" align="center">' . $row->intake_K34 . '</td>
     </tr>
     <tr>
        <td style="font-size: 8px;" align="right">Uncountable Income(Monthly), if any<sup>*</sup> : </td>
        <td style="font-size: 8px;" align="center">$' . number_format($row->intake_H35) . '</td>
        <td style="font-size: 8px;" align="center">$' . number_format($row->intake_K35) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 8px;" align="right">Age Income Begins/Began : </td>
        <td style="font-size: 8px;" align="center">' . $row->intake_H36 . '</td>
        <td style="font-size: 8px;" align="center">' . $row->intake_K36 . '</td>
     </tr>
     <tr>
        <td style="font-size: 8px;" align="right">Tax-Exempt Interest Income Amount (Monthly), if any : </td>
        <td style="font-size: 8px;" align="center">$' . number_format($row->intake_H35tax) . '</td>
        <td style="font-size: 8px;" align="center">$' . number_format($row->intake_K35tax) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 8px;" align="right">Age Income Begins/Began : </td>
        <td style="font-size: 8px;" align="center">' . $row->intake_H36age . '</td>
        <td style="font-size: 8px;" align="center">' . $row->intake_K36age . '</td>
     </tr>
     <tr>
        <td style="font-size: 8px;" align="right">Retirement Capital Available : </td>
        <td style="font-size: 8px;" align="center">$' . number_format($row->intake_H37) . '</td>
        <td style="font-size: 8px;" align="center">$' . number_format($row->intake_K37) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 8px;" align="right">Percentage of Retirement Capital in Traditional vs Roth Accounts : </td>
        <td style="font-size: 8px;" align="center">' . $row->intake_H38 . '%</td>
        <td style="font-size: 8px;" align="center">' . $row->intake_K38 . '%</td>
     </tr>
     <tr>
     <td style="font-size: 8px;" align="right">Traditional vs Roth : </td>
     <td style="font-size: 8px;" align="center">' . $row->intake_H38t . '</td>
     <td style="font-size: 8px;" align="center">' . $row->intake_K38t . '</td>
  </tr>
     <tr style="background-color: #C6E0B4;">
        <td colspan="3" style="font-size: 5px;">&nbsp;</td>
     </tr>
     <tr>
        <td style="font-size: 8px;" align="right">Household Annual Pre-Tax Retirement Income Goal : </td>
        <td colspan="2" style="font-size: 8px;" align="center">$' . number_format($row->intake_H39) . '</td>
    </tr>
    <tr style="background-color: #e2efda;">
    <td style="font-size: 8px;" align="right">Household Annual Pre-Tax Survivor Income Goal : </td>
    <td colspan="2" style="font-size: 8px;" align="center">$' . number_format($row->income_goal) . '</td>
</tr>
    <tr>
        <td style="font-size: 8px;" align="right">Assumed Rate of Return on Excess Capital (Current Scenario) : </td>
        <td colspan="2" style="font-size: 8px;" align="center">' . number_format((float)$row->intake_H40, 2) . '%</td>
    </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 8px;" align="right">Assumed Rate of Return on Excess Capital (Alternative Scenario) : </td>
        <td colspan="2" style="font-size: 8px;" class="check" align="center">' . number_format((float)$row->intake_H40a, 2) . '%</td>
    </tr>
     <tr>
        <td style="font-size: 8px;" align="right">Assumed Rate of Return on Excess Capital (Optimized Scenario) : </td>
        <td colspan="2"  style="font-size: 8px;" class="check" align="center">' . number_format((float)$row->intake_H40b, 2) . '%</td>
    </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 8px;" align="right">Assumed Annual Fee : </td>
        <td colspan="2" style="font-size: 8px;" class="check" align="center">' . number_format((float)$row->annual_fee, 2) . '%</td>
     </tr>
     <tr>
        <td style="font-size: 8px;" align="right">Portfolio Construct : </td>
        <td colspan="2" style="font-size: 8px;" align="center">' . $intake_H41 . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 8px;" align="right">Retirement Period : </td>
        <td colspan="2" style="font-size: 8px;" align="center">' . $intake_H42 . ' Years</td>
     </tr>
     <tr>
        <td style="font-size: 8px;" align="right"> Desired Probability of Success : </td>
        <td colspan="2" style="font-size: 8px;" align="center">' . $intake_H43 . '%</td>
     </tr>

     <tr>
        <td style="font-size: 8px;" align="right">Marital/Tax Status : </td>
        <td  colspan="2" style="font-size: 8px;" class="check" align="center">' . $intake_H49 . '</td>
     </tr>
     <tr>
        <td colspan="2" style="font-size: 9px;">* Qualified distributions from Roth IRA’s and/or policy loans from life insurance contracts.</td>
     </tr>
</table>';

        $pdf->writeHTML($txt1, true, false, true, false, '');

        // $pdf->AddPage('P');
        //<tr>
        //      <td>Marital/Tax Status </td>
        //    <td colspan="2" align="center">'.$intake_H49.'</td>
        // </tr>
        $txt1_2 = '
<table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="3" >

    <tr style="background-color: #C6E0B4;">
        <td align="center" colspan="3" style="font-size: 12px; font-weight:bold; color:#4d4d4d;">SUMMARY OF DATA USED TO CREATE ANALYSIS</td>
    </tr>
    <tr style="color:#4d4d4d;">
        <td colspan="3" style="font-weight:bold; font-size: 10px;">&nbsp;</td>
    </tr>
    <tr>
        <td width="60%" style="font-size: 9px;" align="right">Carrier Name : </td>
        <td width="40%" colspan="2" style="font-size: 9px;" class="check" align="center">' . $row->company_name . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Product Name : </td>
        <td style="font-size: 9px;" colspan="2" class="check" align="center">' . $row->product_name . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Company Rating : </td>
        <td style="font-size: 9px;" colspan="2" class="check" align="center">' . $row->company_ratings . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Income Goal : </td>
        <td style="font-size: 9px;" colspan="2" align="center">$' . number_format($row->intake_H51) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Inflation Adj. Income Gap at Age all SSB Begin : </td>
        <td style="font-size: 9px;" colspan="2" align="center">$' . number_format($row->intake_H52) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Insurance Benefit Type : </td>
        <td style="font-size: 9px;" colspan="2" align="center">' . $Insurance_text . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">' . $Insurance_text . ' Premium : </td>
        <td style="font-size: 9px;" colspan="2" align="center">$' . number_format($row->intake_H54) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">% of Premium from Traditional vs Roth Accounts : </td>
        <td style="font-size: 9px;" colspan="2" align="center">100% / 0%</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Premiums from Traditional and Roth : </td>
        <td style="font-size: 9px;" colspan="2" align="center">$' . number_format($row->intake_H54) . ' / $0</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">' . $Insurance_text . ' Payout : </td>
        <td style="font-size: 9px;" colspan="2" align="center">$' . number_format($row->intake_H55) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">' . $Insurance_text . ' Inflation Adj. : </td>
        <td style="font-size: 9px;" colspan="2" align="center">' . $row->intake_H56 . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">' . $Insurance_text . ' Account Type : </td>
        <td style="font-size: 9px;" colspan="2" align="center">' . $row->intake_H57 . '</td>
     </tr>
</table>';

        // $pdf->writeHTML($txt1_2, true, false, true, false, '');

        $pdf->AddPage('P');

        $txt2_1 = '
<table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="3">
    <tr style="color:#4d4d4d;">
        <td align="center" colspan="3" style="font-size: 12px; font-weight: bold;">CURRENT FILING STRATEGY</td>
    </tr>
    <tr  style="color:#4d4d4d;background-color: #C6E0B4;">
        <td colspan="3" align="center"style="font-size: 9px; font-weight: bold;">Plan Objectives</td>
    </tr>
    <tr>
        <td width="60%" style="font-size: 9px;" align="right">Time Horizon : </td>
        <td width="40%" colspan="2" class="check" style="font-size: 9px; text-align: center;">' . $intake_H42 . ' Years </td>
    </tr>
    <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Desired Probability of Success : </td>
        <td colspan="2" class="check" style="font-size: 9px; text-align: center;">' . $intake_H43 . '%</td>
    </tr>
    <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
        <td width="60%" style="font-size: 9px;" align="left">Current Plan</td>
        <td width="20%" align="center" style="font-size: 9px;">Spouse 1</td>
        <td width="20%" align="center" style="font-size: 9px;">Spouse 2</td>
    </tr>
    <tr>
        <td style="font-size: 9px;" align="right">Primary Insurance Amount : </td>
        <td style="font-size: 9px;" align="center">$' . number_format($row->current_H4) . '</td>
        <td style="font-size: 9px;" align="center">$' . number_format($row->current_K4) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Desired Retirement Age : </td>
        <td style="font-size: 9px;" align="center">' . $row->ageH18 . '</td>
        <td style="font-size: 9px;" align="center">' . $row->ageK18 . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Spousal Benefit, if any : </td>
        <td style="font-size: 9px;" align="center">$' . number_format($row->current_H6) . '</td>
        <td style="font-size: 9px;" align="center">$' . number_format($row->current_K6) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Age Social Security Benefits Will Begin : </td>
        <td style="font-size: 9px;" align="center">' . $row->current_H7 . '</td>
        <td style="font-size: 9px;" align="center">' . $row->current_K7 . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right"><strong>Benefit Amount at Age Income Begins/Began</strong> : </td>
        <td style="font-size: 9px;" align="center"><strong>$' . number_format($row->current_H8) . '</strong></td>
        <td style="font-size: 9px;" align="center"><strong>$' . number_format($row->current_K8) . '</strong></td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Annual Household Pre-Tax Retirement Income Goal : </td>
        <td colspan="2" style="font-size: 9px;" align="center">$' . number_format($row->current_H10) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Annual Household Social Security Benefits<sup>1</sup> : </td>
        <td colspan="2" style="font-size: 9px;" align="center">$' . number_format($row->current_H11) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Pension Benefits : </td>
        <td colspan="2" style="font-size: 9px;" align="center">$' . number_format($row->current_H12) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Other Guaranteed Income : </td>
        <td colspan="2" style="font-size: 9px;" align="center">$' . number_format($row->current_H13) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Annual Inflation Adjusted Income Gap<sup>2</sup> : </td>
        <td colspan="2" style="font-size: 9px;" align="center">$' . number_format($row->current_H14) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Sustainable Initial Safe Withdrawal Rate<sup>3</sup> : </td>
        <td colspan="2" style="font-size: 9px;" align="center">' . number_format((float)$row->current_H15, 2) . '%</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Capital Required to Close Gap<sup>4</sup> : </td>
        <td colspan="2" style="font-size: 9px;" align="center">$' . number_format($row->current_H16) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Bridge Capital Required<sup>5</sup> : </td>
        <td colspan="2" style="font-size: 9px;" align="center">$' . number_format($row->current_H17) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right"><strong>Total Capital Required to Complete Plan<sup>6</sup></strong> : </td>
        <td colspan="2" style="font-size: 9px;" align="center"><strong>$' . number_format($row->current_H18) . '</strong></td>
    </tr>
    <tr>
      <td colspan="3">
        <table width="100%" cellpadding="3">
             <tr style="background-color: #C6E0B4;">
                <td width="48%" align="center" style="font-size: 9px;"><strong>Estimated Social Security Benefit Spouse 1</strong></td>
                 <td  width="2%" >&nbsp;</td>
                <td width="48%" align="center" style="font-size: 9px;"><strong>Estimated Social Security Benefit Spouse 2</strong></td>
             </tr>
             <tr>
                 <td>' . $self_tbl . '</td>
                <td style="background-color: #C6E0B4;">&nbsp;</td>
               <td colspan="2">' . $spouse_tbl . '</td>
             </tr>
        </table>
      </td>
   </tr>
</table>';

        $pdf->writeHTML($txt2_1, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('P');

        $txt2_2 = '
<table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="3">
       <tr style="color:#4d4d4d;">
        <td align="center" colspan="3" style="font-size: 12px; font-weight: bold;">ALTERNATIVE FILING STRATEGY</td>
    </tr>
    <tr style="color:#4d4d4d;background-color: #C6E0B4;">
        <td colspan="3" style="font-weight:bold; font-size: 9px;" align="center">Plan Objectives</td>
    </tr>
    <tr>
    <td width="60%" style="font-size: 9px;" align="right">Time Horizon : </td>
    <td  width="40%" style="font-size: 9px;" class="check" align="center">' . $intake_H42 . ' Years</td>
    </tr>
    <tr style="background-color: #e2efda;">
    <td  width="60%" style="font-size: 9px;" align="right">Desired Probability of Success : </td>
    <td  width="40%" style="font-size: 9px;" class="check" align="center">' . $intake_H43 . '%</td>
    </tr>
     <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
        <td style="font-size: 9px;" width="60%" align="left">Alternative Plan</td>
        <td style="font-size: 9px;" width="20%" align="center">Spouse 1</td>
        <td style="font-size: 9px;" width="20%" align="center">Spouse 2</td>
    </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Primary Insurance Amount : </td>
        <td style="font-size: 9px;" align="center">$' . number_format($row->current_H33) . '</td>
        <td style="font-size: 9px;" align="center">$' . number_format($row->current_K33) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Desired Retirement Age : </td>
        <td style="font-size: 9px;" align="center">' . $row->current_H34 . '</td>
        <td style="font-size: 9px;" align="center">' . $row->current_K34 . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Spousal Benefit, if any : </td>
        <td style="font-size: 9px;" align="center">$' . number_format($row->current_H35) . '</td>
        <td style="font-size: 9px;" align="center">$' . number_format($row->current_K35) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Age Social Security Benefits Will Begin : </td>
        <td style="font-size: 9px;" align="center">' . $row->current_H36 . '</td>
        <td style="font-size: 9px;" align="center">' . $row->current_K36 . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right"><strong>Benefit Amount at Age Income Begins/Began</strong> : </td>
        <td style="font-size: 9px;" align="center"><strong>$' . number_format($row->current_H37) . '</strong></td>
        <td style="font-size: 9px;" align="center"><strong>$' . number_format($row->current_K37) . '</strong></td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Annual Household Pre-Tax Retirement Income Goal : </td>
        <td colspan="2" style="font-size: 9px;" align="center">$' . number_format($row->current_H39) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Annual Household Social Security Benefits<sup>1</sup> : </td>
        <td colspan="2" style="font-size: 9px;" align="center">$' . number_format($row->current_H40) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Pension Benefits : </td>
        <td colspan="2" style="font-size: 9px;" align="center">$' . number_format($row->current_H41) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Other Guaranteed Income : </td>
        <td colspan="2" style="font-size: 9px;" align="center">$' . number_format($row->current_H42) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Annual Inflation Adjusted Income Gap<sup>2</sup> : </td>
        <td colspan="2" style="font-size: 9px;" align="center">$' . number_format($row->current_H43) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Sustainable Initial Safe Withdrawal Rate<sup>3</sup> : </td>
        <td colspan="2" style="font-size: 9px;" align="center">' . number_format($row->current_H44, 4) . '%</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Capital Required to Close Gap<sup>4</sup> : </td>
        <td colspan="2" style="font-size: 9px;" align="center">$' . number_format($row->current_H45) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Bridge Capital Required<sup>5</sup> : </td>
        <td colspan="2" style="font-size: 9px;" align="center">$' . number_format($row->current_H46) . '</td>
     </tr>

     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right"><strong>Total Capital Required to Complete Plan<sup>6</sup></strong> : </td>
        <td colspan="2" style="font-size: 9px;" align="center"><strong>$' . number_format($row->current_H48) . '</strong></td>
     </tr>
   <tr>
        <td colspan="3">
            <table width="100%" cellpadding="3">
                <tr style="background-color: #C6E0B4;">
                    <td width="48%" align="center" style="font-size: 9px;"><strong>Estimated Social Security Benefit Spouse 1</strong></td>
                    <td width="2%">&nbsp;</td>
                    <td width="48%" align="center" style="font-size: 9px;"><strong>Estimated Social Security Benefit Spouse 2</strong></td>
                </tr>
                <tr>
                    <td>' . $self_tbl . '</td>
                    <td style="background-color: #C6E0B4;">&nbsp;</td>
                <td colspan="2">' . $spouse_tbl . '</td>
                </tr>
            </table>
        </td>
   </tr>

</table>';

        $pdf->writeHTML($txt2_2, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('P');

        $txt3 = '
<table width="100%" style="font-family:arial;color:#4d4d4d;"  cellpadding="1.5">
    <tr style="color:#4d4d4d;">
        <td align="center" colspan="3" style="font-size: 12px; font-weight: bold;">THE POWER OF SOCIAL SECURITY PLANNING</td>
    </tr>
    <tr style="color:#4d4d4d;background-color: #C6E0B4;">
        <td align="center" colspan="3" style="font-weight:bold; font-size: 9px;">Plan Objectives</td>
    </tr>
    <tr>
    <td width="60%" style="font-size: 9px;" align="right">Time Horizon : </td>
    <td width="40%" style="font-size: 9px;" class="check" align="center">' . $intake_H42 . ' Years</td>
    </tr>
    <tr style="background-color: #e2efda;">
    <td style="font-size: 9px;" align="right">Desired Probability of Success : </td>
    <td style="font-size: 9px;" class="check" align="center">' . $intake_H43 . '%</td>
    </tr>
    <tr style="font-weight:bold;color:#FFFFFF;background-color: #5EA13B;">
        <td style="font-size: 9px;" width="60%" align="left">Strategies</td>
        <td style="font-size: 9px;" width="20%" align="center">Current</td>
        <td style="font-size: 9px;" width="20%" align="center">Alternative</td>
    </tr>
    <tr style="font-weight:bold;color:#4d4d4d;background-color: #C6E0B4">
        <td></td>
        <td align="center" style="font-size: 9px;"><b>Spouse 1 | Spouse 2</b></td>
        <td align="center" style="font-size: 9px;"><b>Spouse 1 | Spouse 2</b></td>
    </tr>
    <tr>
    <td align="right" style="font-size: 9px;">Desired Retirement Age : </td>
    <td align="center" style="font-size: 9px;">' . $row->ageH18 . ' | ' . $row->ageK18 . '</td>
    <td align="center" style="font-size: 9px;">' . $row->ageH18 . ' | ' . $row->ageK18 . '</td>
    </tr>
    <tr style="background-color: #e2efda;">
    <td align="right" style="font-size: 9px;">Age to File for Benefits : </td>
    <td align="center" style="font-size: 9px;">' . $row->ageH19 . ' | ' . $row->ageK19 . '</td>
    <td align="center" style="font-size: 9px;">' . $row->ageH20 . ' | ' . $row->ageK20 . '</td>
    </tr>
    <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
        <td width="60%" align="left" style="font-size: 9px;">Income Analysis</td>
        <td width="20%" align="center" style="font-size: 9px;">Current Plan</td>
        <td width="20%" align="center" style="font-size: 9px;">Alternative Plan</td>
    </tr>
    <tr>
        <td align="right" style="font-size: 9px;">Annual Household Pre-Tax Retirement Income Goal : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C5) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D5) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td align="right" style="font-size: 9px;">Annual Household Social Security Benefits<sup>1</sup> : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C6) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D6) . '</td>
     </tr>
     <tr>
        <td align="right" style="font-size: 9px;">Pension Benefits : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C11) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D11) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td align="right" style="font-size: 9px;">Other Guaranteed Income : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C14) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D14) . '</td>
     </tr>
     <tr>
        <td align="right" style="font-size: 9px;"><b>Annual Inflation Adjusted Income Gap<sup>2</sup></b> : </td>
        <td align="center" style="font-size: 9px;"><b>$' . number_format($row->ss_C17) . '</b></td>
        <td align="center" style="font-size: 9px;"><b>$' . number_format($row->ss_D17) . '</b></td>
     </tr>
     <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
        <td colspan="3" style="font-size: 9px;">Capital Requirements</td>
    </tr>
     <tr>
        <td  align="right" style="font-size: 9px;">Capital Required to Close Gap<sup>4</sup> : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C20) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D20) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td align="right" style="font-size: 9px;">Bridge Capital Required<sup>5</sup> : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C21) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D21) . '</td>
     </tr>

     <tr>
        <td align="right" style="font-size: 9px;"><b>Total Capital Required To Complete Plan<sup>6</sup></b> : </td>
        <td align="center" style="font-size: 9px;"><b>$' . number_format($row->ss_C41) . '</b></td>
        <td align="center" style="font-size: 9px;"><b>$' . number_format($row->ss_D41) . '</b></td>
     </tr>
     <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
        <td colspan="3" style="font-size: 9px;">Tax Analysis</td>
    </tr>
     <tr>
        <td align="right" style="font-size: 9px;">Total Household Social Security Benefits : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C65) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D65) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td align="right" style="font-size: 9px;">Taxable Social Security Benefits : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C66) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D66) . '</td>
     </tr>
     <tr>
        <td align="right" style="font-size: 9px;">Other Fully Taxable Income : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C67) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D67) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td align="right" style="font-size: 9px;"><b>Total Taxable Income</b> : </td>
        <td align="center" style="font-size: 9px;"><b>$' . number_format($row->ss_C68) . '</b></td>
        <td align="center" style="font-size: 9px;"><b>$' . number_format($row->ss_D68) . '</b></td>
     </tr>
     <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
        <td colspan="3" style="font-size: 9px;">Results</td>
    </tr>
     <tr>
        <td align="right" style="font-size: 9px;">Percentage of Income Goal Guaranteed for Life<sup>7</sup> : </td>
        <td align="center" style="font-size: 9px;">' . number_format($row->ss_C71) . '%</td>
        <td align="center" style="font-size: 9px;">' . number_format($row->ss_D71) . '%</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td align="right" style="font-size: 9px;">Percentage of Guaranteed Income Adjusted for Inflation<sup>8</sup> : </td>
        <td align="center" style="font-size: 9px;">' . number_format($row->ss_C72) . '%</td>
        <td align="center" style="font-size: 9px;">' . number_format($row->ss_D72) . '%</td>
     </tr>
     <tr>
        <td align="right" style="font-size: 9px;">Percentage of Income Considered Taxable <sup>9</sup> : </td>
        <td align="center" style="font-size: 9px;">' . $row->ss_C73 . '%</td>
        <td align="center" style="font-size: 9px;">' . $row->ss_D73 . '%</td>
     </tr>
     <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
        <td colspan="3" style="font-size: 9px;">Guaranteed Survivor Benefits<sup>10</sup></td>
    </tr>
    <tr>
        <td align="right" style="font-size: 9px;">' . $intake_H4 . ' : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C74) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D74) . '</td>

     </tr>
     <tr style="background-color: #e2efda;">
        <td align="right" style="font-size: 9px;">' . $intake_K4 . ' : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C741) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D741) . '</td>

     </tr>

     <tr>
        <td colspan="3" style="font-size: 3px;">&nbsp;</td>
    </tr>
     <tr style="color:#4d4d4d;">
        <td colspan="3" style="font-size: 9px;">* For the purposes of estimating total taxable income, we make an assumption that all Social Security benefits are inflation adjusted annually by 3.1% until the end of the bridge period.			</td>
     </tr>

     <tr style="color:#4d4d4d;">
        <td colspan="3" align="center" style="font-size: 9px; font-weight: bold;">Benefits of SS Planning</td>
    </tr>
     <tr valign="top">
        <td colspan="3"><img src="' . base_url("docPDF/married/" . $row->id . "/1.png") . '"></td>
     </tr>
</table>';


        $pdf->writeHTML($txt3, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('P');
        $plan = explode('/', $row->intake_H54a);

        $txt4 = '
<table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="2">
    <tr style="color:#4d4d4d;">
        <td colspan="3" align="center" style="font-size: 12px; font-weight: bold;">OPTIMIZED FILING STRATEGY</td>
    </tr>
    <tr style="color:#4d4d4d;background-color: #C6E0B4;">
        <td colspan="3" style="font-size: 9px; font-weight: bold;" align="center">Plan Objectives</td>
    </tr>
    <tr>
    <td width="60%" style="font-size: 9px;" align="right">Time Horizon : </td>
    <td width="40%" class="check" align="center" style="font-size: 9px;" data-id="need to check">' . $intake_H42 . ' Years</td>
    </tr>
    <tr style="background-color: #e2efda;">
    <td style="font-size: 9px;" align="right">Desired Probability of Success : </td>
    <td  class="check" align="center" style="font-size: 9px;" data-id="need to check">' . $intake_H43 . '%</td>
    </tr>
    <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
        <td width="60%" align="left" style="font-size: 9px;">Client Information</td>
        <td width="20%" align="center" style="font-size: 9px;">Spouse 1</td>
        <td width="20%" align="center" style="font-size: 9px;">Spouse 2</td>
    </tr>
    <tr>
        <td style="font-size: 9px;" align="right">Primary Insurance Amount : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opInput_H4) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opInput_K4) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Desired Retirement Age : </td>
        <td align="center" style="font-size: 9px;">' . $row->opInput_H5 . '</td>
        <td align="center" style="font-size: 9px;">' . $row->opInput_K5 . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Spousal Benefit, if any : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opInput_H6) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opInput_K6) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Recommended Age to Take Social Security Benefits : </td>
        <td align="center" style="font-size: 9px;">' . $row->opInput_H7 . '</td>
        <td align="center" style="font-size: 9px;">' . $row->opInput_K7 . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right"><strong>Benefit Amount at Age Income Begins/Began</strong> : </td>
        <td align="center" style="font-size: 9px;"><strong>$' . number_format($row->opInput_H8) . '</strong> </td>
        <td align="center" style="font-size: 9px;"><strong>$' . number_format($row->opInput_K8) . '</strong> </td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Annual Household Pre-Tax Retirement Income Goal<sup>1</sup> : </td>
        <td colspan="2" align="center" style="font-size: 9px;">$' . number_format($row->opInput_H10) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Annual Household Social Security Benefits : </td>
        <td colspan="2" align="center" style="font-size: 9px;">$' . number_format($row->opInput_H11) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Pension Benefits : </td>
        <td colspan="2" align="center" style="font-size: 9px;">$' . number_format($row->opInput_H12) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Other Guaranteed Income : </td>
        <td colspan="2" align="center" style="font-size: 9px;">$' . number_format($row->opInput_H13) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Annual Inflation Adjusted Income Gap<sup>2</sup> : </td>
        <td colspan="2" align="center" style="font-size: 9px;">$' . number_format($row->opInput_H14) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Annuity Premium Required to Close Annual Income Gap<sup>11</sup> : </td>
        <td colspan="2" align="center" style="font-size: 9px;">$' . number_format($row->opInput_H15) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Bridge Capital Required<sup>5</sup> : </td>
        <td colspan="2" align="center" style="font-size: 9px;">$' . number_format($row->opInput_H16) . '</td>
     </tr>

     <tr>
        <td style="font-size: 9px;" align="right"><strong>Total Capital Required to Complete Plan<sup>6</sup></strong> : </td>
        <td colspan="2" align="center" style="font-size: 9px;"><strong>$' . number_format($row->opInput_H18) . '</strong></td>
     </tr>
     <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
        <td colspan="3" style="font-size: 9px;">Product Information</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Company Name : </td>
        <td colspan="2" align="center" style="font-size: 9px;">' . $row->company_name . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Product Name : </td>
        <td colspan="2" align="center" style="font-size: 9px;">' . $row->product_name . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Company Rating : </td>
        <td colspan="2" align="center" style="font-size: 9px;">' . $row->company_ratings . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Insurance Benefit Type : </td>
        <td colspan="2" align="center" style="font-size: 9px;">' . $Insurance_text . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">' . $Insurance_text . ' Premium : </td>
        <td colspan="2" align="center" style="font-size: 9px;">$' . number_format($row->opInput_H22) . '</td>
     </tr>
     <tr  style="background-color: #e2efda;">
      <td style="font-size: 9px;" align="right">Percentage of Premium from Traditional vs Roth Accounts : </td>
      <td colspan="2" class="check" align="center" style="font-size: 9px;">' . $plan[0] . '%/' . $plan[1] . '%</td>
     </tr>
     <tr>
     <td style="font-size: 9px;" align="right">Premium from Traditional vs Roth Accounts : </td>
     <td colspan="2" class="check" align="center" style="font-size: 9px;">' . $row->roth_intake_H54a . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">' . $Insurance_text . ' Payout<sup>12</sup> : </td>
        <td colspan="2" align="center" style="font-size: 9px;">$' . number_format($row->opInput_H23) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">' . $Insurance_text . ' Inflation Adjusted (Y/N?) : </td>
        <td colspan="2" align="center" style="font-size: 9px;">' . $row->opInput_H24 . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">' . $Insurance_text . ' Account Type : </td>
        <td colspan="2" align="center" style="font-size: 9px;">' . $row->opInput_H25 . '</td>
     </tr>
   <tr>
      <td colspan="3" >
        <table width="100%" cellpadding="3">
             <tr style="background-color: #C6E0B4;">
                <td width="48%" align="center" style="font-size: 9px;"><strong>Estimated Social Security Benefit Spouse 1</strong></td>
                 <td width="2%">&nbsp;</td>
                <td width="48%" align="center" style="font-size: 9px;"><strong>Estimated Social Security Benefit Spouse 2</strong></td>
             </tr>
             <tr>
                <td>' . $self_tbl . '</td>
                <td style="background-color: #C6E0B4;">&nbsp;</td>
                <td>' . $spouse_tbl . '</td>
             </tr>
        </table>
      </td>
   </tr>
</table>';

        $pdf->writeHTML($txt4, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('P');

        $txt5 = '
<table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="1.5">
    <tr style="color:#4d4d4d;">
        <td colspan="3" align="center" style="font-size: 12px; font-weight: bold;">THE POWER OF SOCIAL SECURITY OPTIMIZATION</td>
    </tr>
    <tr style="color:#4d4d4d;background-color: #C6E0B4;">
        <td colspan="3" align="center" style="font-size: 9px; font-weight: bold;">Plan Objectives</td>
    </tr>
    <tr>
    <td width="50%" style="font-size: 9px;" align="right">Time Horizon : </td>
    <td width="50%" class="check" align="center" style="font-size: 9px;" data-id="need to check">' . $intake_H42 . ' Years</td>
    </tr>
    <tr style="background-color: #e2efda;">
    <td style="font-size: 9px;" align="right">Desired Probability of Success : </td>
    <td style="font-size: 9px;" class="check" align="center" data-id="need to check">' . $intake_H43 . '%</td>
    </tr>
    <tr style="color:#4d4d4d;">
        <td colspan="3" style="font-size: 3px;">&nbsp;</td>
    </tr>
    <tr style="font-weight:bold;color:#ffffff;background-color: #5EA13B;">
        <td width="50%" align="left" style="font-size: 9px;">Strategies</td>
        <td width="25%" align="center" style="font-size: 9px;">Alternative Plan</td>
        <td width="25%" align="center" style="font-size: 9px;">Optimized Plan</td>
    </tr>

    <tr style="background-color: #C6E0B4;">
    <td ></td>
    <td align="center" style="font-size: 9px;"><b>Spouse 1 | Spouse 2</b></td>
    <td align="center" style="font-size: 9px;"><b>Spouse 1 | Spouse 2</b></td>
    </tr>
    <tr>
    <td style="font-size: 9px;" align="right">Desired Retirement Age : </td>
    <td align="center" style="font-size: 9px;">' . $row->ageH18 . '    | ' . $row->ageK18 . '</td>
    <td align="center" style="font-size: 9px;">' . $row->ageH18 . ' | ' . $row->ageK18 . '</td>
    </tr>
    <tr style="background-color: #e2efda;">
    <td style="font-size: 9px;"  align="right">Age to File for Benefits : </td>
    <td align="center" style="font-size: 9px;">' . $row->ageH20 . ' | ' . $row->ageK20 . '</td>
    <td align="center" style="font-size: 9px;">' . $row->ageH21 . ' | ' . $row->ageK21 . '</td>
    </tr>
    <tr style="font-weight:bold;background-color: #c6e0b4;" align="right">
      <td align="left" style="font-size: 9px;"><b>Results</b>   </td>
      <td colspan="2" align="center" style="font-size: 9px;">&nbsp;</td>
     </tr>

    <tr>
        <td style="font-size: 9px;" align="right">Percentage of Income Goal Guaranteed for Life<sup>7</sup> : </td>
        <td align="center" style="font-size: 9px;">' . number_format($row->opOutput_D5) . '%</td>
        <td align="center" style="font-size: 9px;">' . number_format($row->opOutput_C5) . '%</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Percentage of Guaranteed Income Adjusted for Inflation<sup>8</sup> : </td>
        <td align="center" style="font-size: 9px;">' . number_format($row->opOutput_D6) . '%</td>
        <td align="center" style="font-size: 9px;">' . number_format($row->opOutput_C6) . '%</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Percentage of Income Considered Taxable<sup>9</sup> : </td>
        <td align="center" style="font-size: 9px;">' . number_format($row->opOutput_D7) . '%</td>
        <td align="center" style="font-size: 9px;">' . number_format($row->opOutput_C7) . '%</td>
     </tr>
     <tr style="font-weight:bold;background-color: #c6e0b4;" align="right">
      <td align="left" style="font-size: 9px;"><b>Guaranteed Survivor Benefits</b><sup>10</sup>   </td>
      <td colspan="2" align="center" style="font-size: 9px;">&nbsp;</td>
     </tr>
      <tr>
        <td align="right" style="font-size: 9px;">' . $intake_H4 . ' : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_D74a) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_C74a) . '</td>


     </tr>
     <tr style="background-color: #e2efda;">
        <td align="right" style="font-size: 9px;">' . $intake_K4 . ' : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_C741) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_D741) . '</td>

     </tr>

     <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
      <td colspan="3" style="font-size: 9px;">Income Analysis</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Annual Household Pre-Tax Retirement Income Goal : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_D11) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_C11) . '</td>
     </tr>
     <tr  style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Annual Household Social Security Benefits<sup>1</sup> : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_D12) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_C12) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Pension Benefits : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_D17) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_C17) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Other Guaranteed Income : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_D20) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_C20) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right"><b>Annual Inflation Adjusted Income Gap<sup>2</sup></b> : </td>
        <td align="center" style="font-size: 9px;"><b>$' . number_format($row->opOutput_D23) . '</b></td>
        <td align="center" style="font-size: 9px;"><b>$' . number_format($row->opOutput_C23) . '</b></td>
     </tr>
     <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
      <td colspan="3" style="font-size: 9px;">Capital Requirements</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Capital Required to Close Gap<sup>4</sup> : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_D26) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_C26) . '</td>
     </tr>
     <tr  style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Bridge Capital Required<sup>5</sup> : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_D27) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_C27) . '</td>
     </tr>

     <tr>
        <td style="font-size: 9px;" align="right"><b>Total Capital Required To Complete Plan*<sup>6</sup></b> : </td>
        <td align="center" style="font-size: 9px;"><b>$' . number_format($row->opOutput_D47) . '</b></td>
        <td align="center" style="font-size: 9px;"><b>$' . number_format($row->opOutput_C47) . '</b></td>
     </tr>
     <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
      <td colspan="3" style="font-size: 9px;">Tax Analysis</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Total Social Security Benefits : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_D71) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_C71) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">Taxable Social Security Benefits : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_D72) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_C72) . '</td>
     </tr>
     <tr>
        <td style="font-size: 9px;" align="right">Other Fully Taxable Income : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_D73) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_C73) . '</td>
     </tr>
     <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right"><b>Total Taxable Income</b> : </td>
        <td align="center" style="font-size: 9px;"><b>$' . number_format($row->opOutput_D74) . '</b></td>
        <td align="center" style="font-size: 9px;"><b>$' . number_format($row->opOutput_C74) . '</b></td>
     </tr>
     <tr style="font-weight:bold;color:#4d4d4d;">
         <td colspan="3" style="font-size: 2px;">&nbsp;</td>
     </tr>
     <tr>
      <td colspan="3" style="text-align:justify;font-size: 9px;">* Optimized Plan Utilizes a Deffered Annuity with Income Rider (DAIR) to close any remaining income gap.</td>
     </tr>
     <tr>
         <td colspan="3" style="text-align:justify;font-size: 9px;">** For the purposes of estimating total taxable income, we make an assumption that all Social Security benefits are inflation adjusted annually by 3.1% until the end of the bridge period.</td>
     </tr>
     <tr style="font-weight:bold;color:#4d4d4d;">
         <td colspan="3" style="font-size: 2px;">&nbsp;</td>
     </tr>
     <tr style="color:#4d4d4d;">
        <td colspan="3" align="center" style="font-size: 9px; font-weight: bold;">Benefits of SS Planning</td>
    </tr>
     <tr valign="top">
        <td colspan="3"><img src="' . base_url("docPDF/married/" . $row->id . "/2.png") . '"></td>
     </tr>
</table>';

        $pdf->writeHTML($txt5, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('P');

        $txt6 = '<table width="100%" style="font-family:arial;color:#4d4d4d;"  cellpadding="1.3">
      <tr style="color:#4d4d4d;">
          <td colspan="4" align="center" style="font-size: 12px; font-weight: bold;">PLAN COMPARISON</td>
      </tr>
      <tr style="color:#4d4d4d; background-color: #C6E0B4;">
          <td colspan="4" style="font-size: 9px; font-weight:bold;" align="center">Plan Objectives</td>
      </tr>
      <tr>
      <td width="43%" style="font-size: 9px;" align="right">Time Horizon : </td>
      <td width="57%" class="check" style="font-size: 9px;" align="center">' . $intake_H42 . ' Years</td>
      </tr>
    <tr style="background-color: #e2efda;">
    <td style="font-size: 9px;" align="right">Desired Probability of Success : </td>
    <td  class="check" align="center" style="font-size: 9px;">' . $intake_H43 . '%</td>
    </tr>
    <tr style="font-weight:bold;color:#ffffff; background-color: #5EA13B;">
        <td width="43%" align="left" style="font-size: 9px;">Strategies</td>
        <td width="19%" align="center" style="font-size: 9px;">Current Plan</td>
        <td width="19%" align="center" style="font-size: 9px;">Alternative Plan</td>
        <td width="19%" align="center" style="font-size: 9px;">Optimized Plan</td>

    </tr>
 <tr style="background-color: #C6E0B4;">
 <td>&nbsp;</td>
 <td align="center" style="font-size: 9px;">Spouse 1 | Spouse 2</td>
 <td align="center" style="font-size: 9px;">Spouse 1 | Spouse 2</td>
 <td align="center" style="font-size: 9px;">Spouse 1 | Spouse 2</td>
</tr>
<tr>
 <td style="font-size: 9px;" align="right">Desired Retirement Age : </td>
 <td align="center" style="font-size: 9px;">' . $row->ageH18 . ' | ' . $row->ageK18 . '</td>
 <td align="center" style="font-size: 9px;">' . $row->ageH18 . ' | ' . $row->ageK18 . '</td>
 <td align="center" style="font-size: 9px;">' . $row->ageH18 . ' | ' . $row->ageK18 . '</td>
</tr>
<tr  style="background-color: #e2efda;">
 <td style="font-size: 9px;" align="right">Age to File for Benefits : </td>
 <td align="center" style="font-size: 9px;">' . $row->ageH19 . ' | ' . $row->ageK19 . '</td>
 <td align="center" style="font-size: 9px;">' . $row->ageH20 . ' | ' . $row->ageK20 . '</td>
 <td align="center" style="font-size: 9px;">' . $row->ageH21 . ' | ' . $row->ageK21 . '</td>
</tr>
<tr style="font-weight:bold;background-color: #c6e0b4;" align="right">
      <td align="left" style="font-size: 9px;"><b>Results</b>   </td>
      <td colspan="3" align="center" style="font-size: 9px;">&nbsp;</td>
</tr>
    <tr>
         <td style="font-size: 9px;" align="right">Percentage of Income Goal Guaranteed for Life<sup>7</sup> : </td>
         <td align="center" style="font-size: 9px;">' . number_format($row->plan_C5) . '%</td>
         <td align="center" style="font-size: 9px;">' . number_format($row->plan_E5) . '%</td>
         <td align="center" style="font-size: 9px;">' . number_format($row->plan_D5) . '%</td>
      </tr>
      <tr style="background-color: #e2efda;">
         <td style="font-size: 9px;" align="right">Percentage of Guaranteed Income Adjstd for Inflation<sup>8</sup> : </td>
         <td align="center" style="font-size: 9px;">' . number_format($row->plan_C6) . '%</td>
         <td align="center" style="font-size: 9px;">' . number_format($row->plan_E6) . '%</td>
         <td align="center" style="font-size: 9px;">' . number_format($row->plan_D6) . '%</td>
      </tr>
      <tr>
         <td style="font-size: 9px;" align="right">Percentage of Income Considered Taxable <sup>9</sup> : </td>
         <td align="center" style="font-size: 9px;">' . number_format($row->ss_C73) . '%</td>
         <td align="center" style="font-size: 9px;">' . number_format($row->ss_D73) . '%</td>
         <td align="center" style="font-size: 9px;">' . number_format($row->opOutput_C7) . '%</td>
      </tr>
      <tr style="background-color: #c6e0b4;">
         <td align="left" style="font-size: 9px;" align="left"><b>Guaranteed Survivor Benefits<sup>10</sup></b></td>
         <td align="center" style="font-size: 9px;"></td>
         <td align="center" style="font-size: 9px;"></td>
         <td align="center" style="font-size: 9px;"></td>
      </tr>
      <tr>
         <td style="font-size: 9px;" align="right">' . $intake_H4 . ' : </td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C74) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D74) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_C74a) . '</td>
    </tr>
      <tr style="background-color: #e2efda;">
         <td style="font-size: 9px;" align="right">' . $intake_K4 . ' : </td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C741) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D741) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_D741) . '</td>
      </tr>
      <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
      <td colspan="4" style="font-size: 9px;">Income Analysis</td>
     </tr>
      <tr>
         <td style="font-size: 9px;" align="right">Annual Household Pre-Tax Retirement Income Goal : </td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C11) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_E11) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D11) . '</td>
      </tr>
      <tr  style="background-color: #e2efda;">
         <td style="font-size: 9px;" align="right">Annual Household Social Security Benefits : </td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C12) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_E12) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D12) . '</td>
      </tr>
      <tr>
         <td style="font-size: 9px;" align="right">Pension Benefits : </td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C13) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_E13) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D13) . '</td>
      </tr>
      <tr style="background-color: #e2efda;">
         <td style="font-size: 9px;" align="right">Other Guaranteed Income : </td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C14) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_E14) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D14) . '</td>
      </tr>
      <tr>
         <td style="font-size: 9px;" align="right"><b>Annual Inflation Adjusted Income Gap</b> : </td>
         <td align="center" style="font-size: 9px;"><b>$' . number_format($row->plan_C15) . '</b></td>
         <td align="center" style="font-size: 9px;"><b>$' . number_format($row->plan_E15) . '*</b></td>
         <td align="center" style="font-size: 9px;"><b>$' . number_format($row->plan_D15) . '*</b></td>
      </tr>
      <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
      <td colspan="4" style="font-size: 9px;">Plan Capital Requirement</td>
     </tr>
      <tr style="background-color: #e2efda;">
         <td style="font-size: 9px;" align="right">Capital Available  : </td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C18) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_E18) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D18) . '</td>
      </tr>
      <tr>
         <td style="font-size: 9px;" align="right">Total Capital Required to Complete Plan<sup>4</sup> : </td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C19) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_E19) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D19) . '</td>
      </tr>
      <tr style="background-color: #e2efda;">
         <td style="font-size: 9px;" align="right">Excess Capital : </td>
         <td align="center" style="font-size: 9px;"><b>$' . number_format($row->income_C23) . '</b></td>
          <td align="center" style="font-size: 9px;"><b>$' . number_format($row->plan_E18 - $row->plan_E19) . '</b></td>
          <td align="center" style="font-size: 9px;"><b>$' . number_format($row->plan_D18 - $row->plan_D19) . '</b></td>
      </tr>
      <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
      <td colspan="4" style="font-size: 9px;">Return on Capital Analysis <sup>13</sup></td>
     </tr>
      <tr style="background-color: #e2efda;">
         <td style="font-size: 9px;" align="right">Annual Plan Income : </td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C11) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_E11) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D11) . '</td>
      </tr>
      <tr>
         <td style="font-size: 9px;" align="right">Capital Required : </td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C41) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D41) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_C47) . '</td>
      </tr>
      <tr style="background-color: #e2efda;">
         <td style="font-size: 9px;" align="right">Return on Capital : </td>
         <td align="center" style="font-size: 9px;">' . ($row->ss_C41 != 0 ? number_format(($row->intake_H39 / $row->ss_C41) * 100, 2) . '%' : '0') . '</td>
        <td align="center" style="font-size: 9px;">' . ($row->ss_D41 != 0 ? number_format(($row->intake_H39 / $row->ss_D41) * 100, 2) . '%' : '0') . '</td>
        <td align="center" style="font-size: 9px;">' . ($row->opOutput_C47 != 0 ? number_format(($row->intake_H39 / $row->opOutput_C47) * 100, 2) . '%' : '0') . '</td>
      </tr>
      <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
      <td colspan="4" style="font-size: 9px;">Future Value of Excess Capital **</td>
     </tr>
      <tr>
         <td style="font-size: 9px;" align="right">Year 10 : </td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C23) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_E23) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D23) . '</td>
      </tr>
      <tr  style="background-color: #e2efda;">
         <td style="font-size: 9px;" align="right">Year 20 : </td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C24) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_E24) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D24) . '</td>
      </tr>
      <tr>
         <td style="font-size: 9px;" align="right"><b>Year 30</b> : </td>
         <td align="center" style="font-size: 9px;"><b>$' . number_format($row->plan_C25) . '</b></td>
         <td align="center" style="font-size: 9px;"><b>$' . number_format($row->plan_E25) . '</b></td>
         <td align="center" style="font-size: 9px;"><b>$' . number_format($row->plan_D25) . '</b></td>

      </tr>
      <tr>
         <td colspan="4" style="font-size: 8px;">* Inflation Adjusted</td>
      </tr>
      <tr>
         <td colspan="4" style="font-size: 8px;">**Assumed annual rate of return of ' . number_format((float)$row->intake_H40, 2) . '%(Current),' . number_format((float)$row->intake_H40a, 2) . '%(Alternative),' . number_format((float)$row->intake_H40b, 2) . '%(Optimized)</td>
      </tr>
      <tr style="color:#4d4d4d;">
        <td colspan="4" align="center" style="font-size: 8px; font-weight: bold;">Plan Capital Requirements (000)</td>
      </tr>
      <tr>
      <td colspan="4"><img src="' . base_url("docPDF/married/" . $row->id . "/3.png") . '"></td>
      </tr>
</table>';

        $pdf->writeHTML($txt6, true, false, true, false, '');


        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('P');

        $txt7New = '<table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="2">
        <tr>
            <td>
                <table width="100%" style="font-family:arial;color:#4d4d4d;">
                    <tr style="color:#4d4d4d;">
                        <td align="center" style="font-size: 12px; font-weight: bold;">POSSIBILITIES vs PROBABILITIES</td>
                    </tr>
                    <tr style="color:#4d4d4d;">
                        <td align="center"style="font-size: 3px;">&nbsp;</td>
                    </tr>
                    <tr style="color:#4d4d4d;">
                        <td style="font-size: 9px;">During this unprecedented shift from employer-funded to employee-funded retirement income plans, it is critical that retirees assess their unique retirement situation through an unfiltered lens. As such, we believe the use of a quantitative analysis provides the necessary level of scrutiny required to make the most informed decision regarding retirement income planning. For many, the ability to differentiate between “possibilities” and “probabilities” is the gateway to finding the optimal strategy for generating retirement income.
                        </td>
                    </tr>
                    <tr style="color:#4d4d4d;">
                        <td align="center" style="font-size: 5px;">&nbsp;</td>
                    </tr>
                    <tr style="color:#4d4d4d;">
                        <td style="font-size: 9px;">Merriam-Webster, through its definitions, illustrates the difference very clearly. “Possible” means something that <i>may or may not occur</i>. For instance, it is possible you may win the lottery. “Probable” is described as <em>likely to be or become true</em>. The lottery example makes the difference easy to discern. If you buy a lottery ticket it is possible you may win, realistically however the likelihood of winning is 1 in 292.2M<i><sup>14</sup></i> which makes it highly <i>improbable</i>. Employing this perspective in the decision-making process is critical to preventing retirees from making catastrophic financial decisions.
                        </td>
                    </tr>
                    <tr style="color:#4d4d4d;">
                        <td align="center" style="font-size: 5px;">&nbsp;</td>
                    </tr>
                    <tr style="color:#4d4d4d;">
                        <td style="font-size: 9px;">The chart below compares the three planning scenarios considered in this report and explores the likelihood, or probability, that the given strategy will successfully meet the stated retirement income objectives as well as the likelihood the portfolio will be exhausted.
                        </td>
                    </tr>
                    <tr style="color:#4d4d4d;">
                        <td align="center" style="font-size: 5px;">&nbsp;</td>
                    </tr>
                    <tr style="color:#4d4d4d;">
                        <td align="center">
                            <table width="100%" style="color:#4d4d4d;" cellpadding="1.6">
                                <tr style="background-color: #5EA13B; color:#FFFFFF;font-weight: bold;">
                                    <td align="left"width="61%" style="font-size: 9px;">Scenarios</td>
                                    <td align="center" width="13%" style="font-size: 9px;">Current</td>
                                    <td align="center" width="13%" style="font-size: 9px;">Alternative
                                    </td>
                                    <td align="center" width="13%" style="font-size: 9px;">Optimized
                                    </td>
                                </tr>
                                <tr style="background-color: #C6E0B4;">
                                    <td align="left" colspan="4"
                                        style="font-size: 9px; font-weight: bold;">Income Plan Assesment
                                    </td>
                                </tr>
                                <tr style="background-color: #e2efda;">
                                    <td align="right" style="font-size: 9px;">Retirement Period :</td>
                                    <td align="center" colspan="3" style="font-size: 9px;">' . $intake_H42 . ' Years</td>
                                </tr>
                                <tr>
                                    <td align="right" style="font-size: 9px;">Desired Probability of Success :</td>
                                    <td align="center" colspan="3" style="font-size: 9px;">' . $intake_H43 . '%</td>
                                </tr>
                                <tr style="background-color: #e2efda;">
                                    <td align="right" style="font-size: 9px;">Annual Household Pre-Tax Retirement Income Goal :</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C11) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->plan_E11) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D11) . '</td>
                                </tr>
                                <tr >
                                    <td align="right" style="font-size: 9px;">Percentage of Income Goal
                                        Guaranteed for Life :</td>
                                        <td align="center" style="font-size: 9px;">' . number_format($row->plan_C5) . '%</td>
                                        <td align="center" style="font-size: 9px;">' . number_format($row->plan_E5) . '%</td>
                                        <td align="center" style="font-size: 9px;">' . number_format($row->plan_D5) . '%</td>

                                </tr>
                                <tr style="background-color: #e2efda;">
                                    <td align="right" style="font-size: 9px;">Percentage of Guaranteed Income
                                        Adjusted for Inflation :</td>
                                        <td align="center" style="font-size: 9px;">' . number_format($row->plan_C6) . '%</td>
                                        <td align="center" style="font-size: 9px;">' . number_format($row->plan_E6) . '%</td>
                                        <td align="center" style="font-size: 9px;">' . number_format($row->plan_D6) . '%</td>
                                </tr>
                                <tr>
                                    <td align="right" style="font-size: 9px;">Percentage of Income Considered Taxable :</td>
                                    <td align="center" style="font-size: 9px;">' . number_format($row->plan_C7) . '%</td>
                                    <td align="center" style="font-size: 9px;">' . number_format($row->plan_E7) . '%</td>
                                    <td align="center" style="font-size: 9px;">' . number_format($row->plan_D7) . '%</td>
                                </tr>

                                <tr style="background-color: #C6E0B4;">
                                    <td align="left" colspan="4"
                                        style="font-size: 9px; font-weight: bold;">Guaranteed Survivor Benefit</td>
                                </tr>

                                <tr style="background-color: #e2efda;">
                                    <td align="right" style="font-size: 9px;">' . $intake_H4 . ' :</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C8) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->plan_E8) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D8) . '</td>
                                </tr>
                                <tr>
                                    <td align="right" style="font-size: 9px;">' . $intake_K4 . ' :</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C8) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->plan_E8) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D8) . '</td>
                                </tr>
                                <tr style="background-color: #C6E0B4;">
                                    <td align="left" colspan="4"
                                        style="font-size: 9px; font-weight: bold;">Income Gap Analysis</td>
                                </tr>
                                <tr>
                                    <td align="right" style="font-size: 9px;">Annual Inflation Adjusted Income Gap :</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C17) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D17) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->cost_D5) . '</td>
                                </tr>
                                <tr style="background-color: #e2efda;">
                                    <td align="right" style="font-size: 9px;">Capital Required :</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->income_C22) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_D47) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_C47) . '</td>
                                </tr>
                                <tr>
                                    <td align="right" style="font-size: 9px;">Capital Available<sup>15</sup>  :</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C18 - $row->ss_C21) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->plan_E18 - $row->ss_D21) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D20) . '</td>
                                </tr>
                                <tr style="background-color: #e2efda;">
                                    <td align="right" style="font-size: 9px;">Sustainable Initial Safe Withdrawal Rate :</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format((float)$row->current_H15, 2) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($row->current_H44, 2) . '%</td>
                                    <td align="center" style="font-size: 9px;">N/A</td>
                                </tr>
                                <tr>
                                    <td align="right" style="font-size: 9px;">Actual Sustainable Income from Assets :</td>
                                    <td align="center" style="font-size: 9px;">$' .  number_format($row->actual_sustainable_income) . '</td>
                                    <td align="center" style="font-size: 9px;">$' .  number_format($prob_E15) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->cost_D5) . '</td>
                                </tr>
                                <tr style="background-color: #C6E0B4;">
                                    <td align="left" colspan="4"
                                        style="font-size: 9px; font-weight: bold;">Income Plan Viability Analysis</td>
                                </tr>
                                <tr>
                                    <td align="right" style="font-size: 9px;">Additional Income Needed to Close Income Gap :</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($row->additional_income_gap) . '</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($incomeList) . '</td>
                                    <td align="center" style="font-size: 9px;">0</td>
                                </tr>
                                <tr style="background-color: #e2efda;">
                                    <td align="right" style="font-size: 9px;">Actual Initial Withdrawal Rate* :</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProb->desired_withdrawal_rate * 100, 2) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbTwo->desired_withdrawal_rate * 100, 2) . '%</td>
                                    <td align="center" style="font-size: 9px;">N/A</td>
                                </tr>
                                <tr>
                                    <td align="right" style="font-size: 9px;">Actual Income Plan Probability of Success :</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProb->actual_probability_of_success) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbTwo->actual_probability_of_success) . '%</td>
                                    <td align="center" style="font-size: 9px;">100%</td>

                                </tr>
                                <tr style="background-color: #e2efda;">
                                    <td align="right" style="font-size: 9px;">Soonest Income from Assets Ends :</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProb->earliest_year_failure) . ' Years</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbTwo->earliest_year_failure) . ' Years</td>
                                    <td align="center" style="font-size: 9px;">NEVER</td>
                                </tr>
                                <tr>
                                    <td colspan="4" style="font-size: 3px;">&nbsp;
                                    </td>
                                </tr>
                                <tr style="background-color: #5EA13B; color:#FFFFFF;font-weight: bold;">
                                    <td align="left" width="61%" style="font-size: 9px;">Scenarios</td>
                                    <td align="center" width="13%" style="font-size: 9px;">Current</td>
                                    <td align="center" width="13%" style="font-size: 9px;">Alternative</td>
                                    <td align="center" width="13%" style="font-size: 9px;">Optimized</td>
                                </tr>
                                <tr style="background-color: #C6E0B4;">
                                    <td align="left" colspan="4"
                                        style="font-size: 9px; font-weight: bold;">Future Value Projections</td>
                                </tr>
                                <tr>
                                    <td align="center" colspan="4" style="font-size: 9px; font-weight: bold;">Probability in year ' . $intake_H42 . '  the inflation adjusted account value will be worth the following percentages of the original $' . number_format($row->plan_C18) . '  account value</td>
                                </tr>
                                <tr style="background-color: #e2efda;">
                                    <td align="right" style="font-size: 9px;">< 0% of starting value :</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProb->prob8) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbTwo->prob8) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbThree->prob8) . '%</td>
                                </tr>
                                <tr>
                                    <td align="right" style="font-size: 9px;">0 to 24% of starting value :</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProb->prob1) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbTwo->prob1) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbThree->prob1) . '%</td>
                                </tr>
                                <tr style="background-color: #e2efda;">
                                    <td align="right" style="font-size: 9px;">25 to 49% of starting value :</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProb->prob4) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbTwo->prob4) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbThree->prob4) . '%</td>
                                </tr>
                                <tr>
                                    <td align="right" style="font-size: 9px;">50 to 99% of starting value :</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProb->prob6) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbTwo->prob6) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbThree->prob6) . '%</td>
                                </tr>
                                <tr style="background-color: #e2efda;">
                                    <td align="right" style="font-size: 9px;">100 to 199% of starting value :</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProb->prob2) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbTwo->prob2) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbThree->prob2) . '%</td>
                                </tr>
                                <tr>
                                    <td align="right" style="font-size: 9px;">200 to 299% of starting value :</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProb->prob3) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbTwo->prob3) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbThree->prob3) . '%</td>
                                </tr>
                                <tr style="background-color: #e2efda;">
                                    <td align="right" style="font-size: 9px;">300 to 499% of starting value :</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProb->prob5) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbTwo->prob5) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbThree->prob5) . '%</td>
                                </tr>
                                <tr>
                                    <td align="right" style="font-size: 9px;">500 to 999% of starting value :</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProb->prob7) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbTwo->prob7) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbThree->prob7) . '%</td>
                                </tr>
                                <tr style="background-color: #e2efda;">
                                    <td align="right" style="font-size: 9px;">> 1,000% of starting value :</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProb->prob9) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbTwo->prob9) . '%</td>
                                    <td align="center" style="font-size: 9px;">' .  number_format($getProbThree->prob9) . '%</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>';

        $pdf->writeHTML($txt7New, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('P');





        $txt7NewB = ' <table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="2">
        <tr>
            <td>
                <table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="2">
                    <tr style="color:#4d4d4d;">
                        <td align="center" style="font-size: 12px; font-weight: bold;">POSSIBILITIES vs
                            PROBABILITIES</td>
                    </tr>
                    <tr style="color:#4d4d4d;">
                        <td align="center" style="font-size: 5px;">&nbsp;</td>
                    </tr>
                    <tr style="color:#4d4d4d;">
                        <td align="center">
                            <table width="100%" style="color:#4d4d4d;" cellpadding="3">

                                <tr style="background-color: #C6E0B4; color:#4d4d4d;font-weight: bold;">
                                    <td align="center" style="font-size: 9px;">COMPARISON</td>
                                </tr>
                                <tr valign="top">
                                    <td colspan="4"><img src="' . base_url("docPDF/married/" . $row->id . "/5.png") . '"></td>
                                </tr>

                                <tr style="color:#4d4d4d;">
                                    <td colspan="4" align="center" style="font-size: 8px;">&nbsp;</td>
                                </tr>
                                <tr style="color:#4d4d4d;background-color: #C6E0B4;">
                                    <td colspan="4" align="center"
                                        style="font-size: 9px; font-weight: bold;padding: 9px">OVERALL PLAN ASSESMENT
                                    </td>
                                </tr>
                                <tr style="background-color: #5EA13B; color:#FFFFFF;font-weight: bold;">
                                    <td colspan="4" align="left" style="font-size: 9px;">Income</td>
                                </tr>
                                <tr style="background-color: #C6E0B4;font-weight: bold;">
                                    <td width="61%" style="font-size: 9px;">&nbsp;</td>
                                    <td width="13%" align="center" style="font-size: 9px;">Current</td>
                                    <td width="13%" align="center" style="font-size: 9px;">Alternative</td>
                                    <td width="13%" align="center" style="font-size: 9px;">Optimized</td>
                                </tr>
                                <tr>
                                    <td align="left" style="font-size: 9px;">Actual Probability of
                                        Success</td>
                                        <td align="center" style="font-size: 9px;">' . round($getProb->actual_probability_of_success) . '%</td>
                                        <td align="center" style="font-size: 9px;">' . round($getProbTwo->actual_probability_of_success) . '%</td>
                                        <td align="center" style="font-size: 9px;">' . round($getProbThree->actual_probability_of_success) . '%</td>
                                </tr>
                                <tr style="background-color: #e2efda;">
                                    <td align="left" style="font-size: 9px;">Soonest Income from Assets
                                        Ends</td>
                                        <td align="center" style="font-size: 9px;">' . $getProb->earliest_year_failure . ' Years</td>
                                        <td align="center" style="font-size: 9px;">' . $getProbTwo->earliest_year_failure . ' Years</td>
                                        <td align="center" style="font-size: 9px;">NEVER</td>
                                </tr>
                                <tr style="background-color: #5EA13B; color:#FFFFFF;font-weight: bold;">
                                    <td colspan="4" align="left" style="font-size: 9px;">Growth</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td colspan="4" align="center" style="font-size: 11px;font-family:Calibri;">
                                    <b><i>A summary of projected future dollar values for Optimized verses Current scenarios:</i></b>
                                    </td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td colspan="4" align="center" style="font-size: 5px;">&nbsp;</td>
                                </tr>
                                <tr style="color:#4d4d4d;background-color: #e2efda;">
                                    <td width="5%">&#x2022;</td>
                                    <td width="95%" align="left" style="font-size: 9px;">Under the <b>OPTIMIZED</b> scenario
                                        you are <b>' . number_format($adjustedPercentage) . '%</b> more likely to have <b>$' . number_format($plan_C18) . '</b> to <b>$' . number_format($plan_C18 * 1.99) . '</b> in year ' . $intake_H42 . ' than you are
                                        in the Current scenario.</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td colspan="4" align="center" style="font-size: 5px;">&nbsp;</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td width="5%">&#x2022;</td>
                                    <td width="95%" align="left" style="font-size: 9px;">Under the <b>OPTIMIZED</b> scenario
                                        you are <b>' . number_format($adjustedPercentageSecond) . '%</b> more likely to have <b>$' . number_format($plan_C18 * 2) . '</b> to <b>$' . number_format($plan_C18 * 2.99) . '</b> in year ' . $intake_H42 . ' than you are
                                        in the Current scenario.</td>
                                </tr>
                                ' . $thirdColumn . '
                                <tr style="color:#4d4d4d;">
                                    <td colspan="4" align="center" style="font-size: 5px;">&nbsp;</td>
                                </tr>
                                <tr style="' . $columnStyle4 . '">
                                    <td width="5%">&#x2022;</td>
                                    <td width="95%" align="left" style="font-size: 9px;">' . $sentance . '</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td colspan="4" align="center" style="font-size: 5px;">&nbsp;</td>
                                </tr>
                                <tr style="' . $columnStyle5 . '">
                                    <td width="5%">&#x2022;</td>
                                    <td width="95%" align="left" style="font-size: 9px;">There is a <b>' . number_format($row->prob_E23) . '% </b>chance the
                                        account value will ever be exhausted and a <b>100%</b> chance the guaranteed income
                                        will never end in the Optimized plan.</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td width="100%" align="center" style="font-size: 8px;">&nbsp;</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td width="100%" align="center" style="font-size: 8px;">&nbsp;</td>
                                </tr>
                                <tr style="color:#4d4d4d;background-color: #C6E0B4;">
                                    <td width="100%" align="left" style="font-size: 9px; font-weight: bold;padding: 9px">Monte
                                        Carlo Simulations</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td width="100%" align="left" style="font-size: 9px;padding: 9px"><i>Monte
                                        Carlo simulations offer a powerful tool for predicting outcomes across a diverse
                                        array of fields, from finance to engineering and beyond. By employing random
                                        sampling techniques, Monte Carlo simulations generate numerous scenarios based
                                        on input variables and their associated probability distributions. These
                                        simulations then iteratively model the systems behavior, providing a range of
                                        possible outcomes rather than a single deterministic result. This approach is
                                        particularly useful when dealing with complex systems or when precise analytical
                                        solutions are unattainable. By running thousands of iterations, Monte Carlo
                                        simulations offer insights into the likelihood of various outcomes, helping
                                        decision-makers assess risks, optimize strategies, and make informed choices in
                                        the face of uncertainty.</i></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>';

        $pdf->writeHTML($txt7NewB, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);


        $pdf->AddPage('P');

        $txt7 = '
<table width="100%" style="font-family:arial;font-size:12pt;color:#4d4d4d;"cellpadding="4">
    <tr style="color:#4d4d4d;">
        <td colspan="4" align="center" style="font-size: 12px; font-weight: bold;">RETIREMENT INCOME PLAN SUMMARY</td>
    </tr>
    <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
        <td width="55%" align="left" style="font-size: 9px;">Social Security Filing Strategy</td>
        <td width="15%" align="center" style="font-size: 9px;">' . $row->income_C3 . '</td>
        <td width="15%" align="center" style="font-size: 9px;">' . $row->income_D3 . '</td>
        <td width="15%" align="center" style="font-size: 9px;"></td>
    </tr>
    <tr>
          <td style="font-size: 9px;" align="right">Age Spouse One Files for Benefits : </td>
          <td align="center" style="font-size: 9px;">' . $row->income_C4 . '</td>
          <td align="center" style="font-size: 9px;">' . $row->income_D4 . '</td>
          <td align="center" style="font-size: 9px;"></td>
       </tr>
       <tr style="background-color: #e2efda;">
          <td style="font-size: 9px;" align="right">Age Spouse Two Files for Benefits : </td>
          <td align="center" style="font-size: 9px;">' . $row->income_C5 . '</td>
          <td align="center" style="font-size: 9px;">' . $row->income_D5 . '</td>
          <td align="center" style="font-size: 9px;"></td>
       </tr>
       <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
            <td width="55%"  align="left" style="font-size: 9px;">Income Analysis</td>
            <td width="15%" align="center" style="font-size: 9px;">' . $income_C3_text . '</td>
            <td width="15%" align="center" style="font-size: 9px;">' . $income_D3_text . '</td>
            <td width="15%" align="center" style="font-size: 9px;">Impact</td>
        </tr>
       <tr>
          <td style="font-size: 9px;" align="right">Annual Household Pre-Tax Retirement Income Goal : </td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C11) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->plan_E11) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D11) . '</td>
       </tr>
       <tr style="background-color: #e2efda;">
          <td style="font-size: 9px;" align="right">Guaranteed Annual Household Income : </td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_C9) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_D9) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_E9) . '</td>
       </tr>
       <tr>
          <td style="font-size: 9px;" align="right">Additional Household Income Required <sup>*</sup>: </td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_C10) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_D10) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_E10) . '</td>
       </tr>
       <tr style="background-color: #e2efda;">
          <td style="font-size: 9px;" align="right"><b>Guaranteed Survivor Income</b> : </td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_C11) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_D11) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_E11) . '</td>
       </tr>
       <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
            <td width="55%"  align="left" style="font-size: 9px;">Tax Analysis</td>
            <td width="15%" align="center" style="font-size: 9px;">' . $income_C3_text . '</td>
            <td width="15%" align="center" style="font-size: 9px;">' . $income_D3_text . '</td>
            <td width="15%" align="center" style="font-size: 9px;">Impact</td>
        </tr>
       <tr>
          <td style="font-size: 9px;" align="right">Total Household Social Security Income : </td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_C15) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_D15) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_E15) . '</td>
       </tr>
       <tr  style="background-color: #e2efda;">
          <td style="font-size: 9px;" align="right">Taxable Social Security Income : </td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_C16) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_D16) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_E16) . '</td>
       </tr>
       <tr>
          <td style="font-size: 9px;" align="right">Additional Fully Taxable Income : </td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_C17) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_D17) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_E17) . '</td>
       </tr>
       <tr  style="background-color: #e2efda;">
          <td style="font-size: 9px;" align="right"><b>Total Taxable Income <sup>**</sup></b> : </td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_C18) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_D18) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_E18) . '</td>
       </tr>
       <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
            <td width="55%"  align="left" style="font-size: 9px;">Capital Analysis</td>
            <td width="15%" align="center" style="font-size: 9px;">' . $income_C3_text . '</td>
            <td width="15%" align="center" style="font-size: 9px;">' . $income_D3_text . '</td>
            <td width="15%" align="center" style="font-size: 9px;">Impact</td>
        </tr>
       <tr>
          <td style="font-size: 9px;" align="right">Capital Available : </td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_C21) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_D21) . '</td>
          <td align="center" style="font-size: 9px;">-</td>
       </tr>
       <tr style="background-color: #e2efda;">
          <td style="font-size: 9px;" align="right">Capital Required to Complete Plan : </td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_C22) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_D22) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->income_E22) . '</td>
       </tr>
       <tr>
          <td style="font-size: 9px;" align="right"><b>Capital Excess or Deficiency</b> : </td>
          <td align="center" style="font-size: 9px;"><b>$' . number_format($row->income_C23) . '</b></td>
          <td align="center" style="font-size: 9px;"><b>$' . number_format($row->income_D23) . '</b></td>
          <td align="center" style="font-size: 9px;"><b>$' . number_format($row->income_E23) . '</b></td>
       </tr>
        <tr>
            <td colspan="3" style="text-align:justify; font-size: 8px;">&nbsp;</td>
        </tr>
       <tr>
         <td colspan="3" style="text-align:justify; font-size: 9px;">* Inflation Adjusted.</td>
      </tr>
      <tr>
         <td colspan="4" style="text-align:justify; font-size: 9px;">** These are projections only for specific tax advice consult a tax professional.</td>
      </tr>
</table>';

        $pdf->writeHTML($txt7, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('P');

        $txt8 = '
<table width="100%" style="font-family:arial;font-size:12pt;color:#4d4d4d;text-align:justify;" cellpadding="2">
    <tr style="color:#4d4d4d;">
        <td colspan="4" align="center" style="font-size: 12px; font-weight: bold;">COST OF INCOME</td>
    </tr>
    <tr>
        <td colspan="4">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="4" style="font-size: 9px;">When comparing and contrasting income solutions, we seek to synthesize all variables into a simple but effective quantitative comparison. We accomplish this objective by first aggregating the inflation adjusted income* the plan is designed to provide once the plan culminates. For the purposes of our analysis, we assume the plan culminates once all participants have begun receiving Social Security benefits. At that time, a permanent “income gap” is established and an aggregate amount of income is calculated. To be clear, the permanent “income gap” is the amount of income needed once all guaranteed sources of income have been deducted from a plan’s income goal. The “income gap” is the portion of the plan income a retiree’s retirement savings will need to provide. The aggregate amount of income is the sum of the “income gap” inflated by 3.1% annually for the duration of the retirement income plan.</td>
    </tr>
    <tr>
        <td colspan="4" style="font-size: 8px;">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="4" style="font-size: 9px;">To complete the “cost of income” analysis, we divide the “aggregated income” by the amount of capital required to close the “income gap” using a sustainable initial safe withdrawal rate or annuity premium. The cost of income is impacted by a number of variables including a plan’s probability of success. Plans utilizing an annuity have a 100% probability of success while plans designed using a safe withdrawal rate may vary from as little as a 50% probability of success to a maximum of 99%. When comparing and contrasting the “cost of income” analysis be sure to review the plans chosen probability of success on page five. Plans whose funding requirements are linked directly to a
        sustainable initial safe withdrawal rate assume retirement savings are the only funding source for the plan and, as a result, require a capital to income ratio consistent with a “self -insurance” model. Conversely, a plan funded with an annuity leverages the strength in numbers only afforded to an insurance solution and results in a significantly lower capital to income ratio. Like with any insurance model, the insurer only needs to create a large enough pool to protect the income for those in the pool who are longevity outliers and live far beyond the traditional mortality models.</td>
    </tr>
    <tr>
        <td colspan="4">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="4">&nbsp;</td>
    </tr>
    <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
        <td rowspan="2" width="55%" align="left" style="font-size: 9px;">Income Analysis</td>
        <td width="15%" align="center" style="font-size: 9px;">Current</td>
        <td width="15%" align="center" style="font-size: 9px;">Alternative</td>
        <td width="15%" align="center" style="font-size: 9px;">Optimized</td>
    </tr>
    <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
        <td align="center" style="font-size: 9px;">Plan</td>
        <td align="center" style="font-size: 9px;">Plan</td>
        <td align="center" style="font-size: 9px;">Plan</td>

    </tr>
    <tr>
          <td style="font-size: 9px;" align="right">Annual Inflation Adjusted Income Gap : </td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C17) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D17) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->cost_D5) . '</td>
       </tr>
       <tr  style="background-color: #e2efda;">
          <td style="font-size: 9px;" align="right">Time Horizon Chosen : </td>
          <td align="center" style="font-size: 9px;">' . $intake_H42 . '</td>
          <td align="center" style="font-size: 9px;">' . $intake_H42 . '</td>
          <td align="center" style="font-size: 9px;">' . $intake_H42 . '</td>
       </tr>
       <tr  style="">
          <td style="font-size: 9px;" align="right">Time Period in which Income is Required : </td>
          <td align="center" style="font-size: 9px;">' . number_format((float)$row->cost_C9, 2) . '</td>
          <td align="center" style="font-size: 9px;">' . number_format((float)$row->cost_E9, 2) . '</td>
          <td align="center" style="font-size: 9px;">' . number_format((float)$row->cost_D9, 2) . '</td>
       </tr>
       <tr style="background-color: #e2efda;">
          <td style="font-size: 9px;" align="right"><b>Aggregate Income Plan Provides During Time Period</b> : </td>
          <td align="center" style="font-size: 9px;"><b>$' . number_format($row->cost_C10) . '</b></td>
          <td align="center" style="font-size: 9px;"><b>$' . number_format($row->cost_E10) . '</b></td>
          <td align="center" style="font-size: 9px;"><b>$' . number_format($row->cost_D10) . '</b></td>
       </tr>
       <tr>
           <td colspan="4"style="font-size: 5px;">&nbsp;</td>
       </tr>
       <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
            <td colspan="4" style="font-size: 9px;">Cost of Income</td>
        </tr>
       <tr>
          <td style="font-size: 9px;" align="right">Capital Required to Close Annual Income Gap : </td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->cost_C13) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->cost_E13) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->cost_D13) . '</td>
       </tr>
       <tr  style="background-color: #e2efda;">
          <td style="font-size: 9px;" align="right">Amount of Plan Income Attributable to Inflation* : </td>
          <td align="center" style="font-size: 9px;">-</td>
          <td align="center" style="font-size: 9px;">-</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->cost_D14) . '</td>
       </tr>
       <tr>
          <td style="font-size: 9px;" align="right">Total Amount of Income Plan is Required to Provide : </td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->cost_C15) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->cost_E15) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->cost_D15) . '</td>
       </tr>
       <tr style="background-color: #e2efda;">
          <td style="font-size: 9px;" align="right"><b>Capital Plan Requires per Dollar of Income Need</b> : </td>
          <td align="center" style="font-size: 9px;"><b>' . number_format((float)$row->cost_C16, 2) . '</b></td>
          <td align="center" style="font-size: 9px;"><b>' . number_format((float)$row->cost_E16, 2) . '</b></td>
          <td align="center" style="font-size: 9px;"><b>' . number_format((float)$row->cost_D16, 2) . '</b></td>
       </tr>
       <tr>
            <td colspan="4"style="font-size: 8px;">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4" style="text-align:justify;font-size: 9px;">*If zero, the annuity chosen provides an automatic inflation adjustment. If more than zero, the amount equals the additional capital required to gross up the annual income by 3.1% per year to account for the necessary inflation adjustment.</td>
        </tr>
        <tr>
            <td colspan="4"style="font-size: 8px;">&nbsp;</td>
        </tr>
</table>';

        $pdf->writeHTML($txt8, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);








        $pdf->AddPage('P');

        $txt9 = '<table width="100%" style="font-family:arial;font-size:11pt;color:#4d4d4d;text-align:justify;">
      <tr style="color:#4d4d4d;font-weight:bold;">
          <td colspan="3" align="center" style="font-size: 12px;">DISCLOSURES</td>
      </tr>
      <br/>
      <tr>
          <td width="5%" style="font-size: 10px;">&#x2022;</td>
          <td width="95%" style="font-size: 9px;">Social Security Optimization is NOT provided by a government agency, nor is it in any way affiliated with the Social Security Administration.</td>
      </tr>
      <br/>
      <tr>
          <td width="5%" style="font-size: 10px;">&#x2022;</td>
          <td width="95%" style="font-size: 9px;">This report is for informational purposes only and has not been approved or endorsed by the Social Security Administration or any other governmental agency.</td>
      </tr>
      <br/>
      <tr>
          <td width="5%" style="font-size: 10px;">&#x2022;</td>
          <td width="95%" style="font-size: 9px;">This report is not intended to replace the advice of tax, legal or financial planning professionals. It is an assessment tool, designed solely for the purpose of providing consumers with a summary of the options that may be available to them based on current law, statute, regulation and tax code. It is in no way intended to be tax, legal or investment advice. The dollar amounts represented herein are not guarantees but based on the information currently available.</td>
      </tr>
      <br/>
      <tr>
          <td width="5%" style="font-size: 10px;">&#x2022;</td>
          <td width="95%" style="font-size: 9px;">Future changes, if any, to Social Security regulations or rules cannot be anticipated. Substantial effort however has been taken to ensure the accuracy of all calculations contained herein and relies on the data provided. Benefits received may differ from the exact amount received at the time of application given that this report is based on current law and intended for hypothetical purposes only.</td>
      </tr>
      <br/>
      <tr>
          <td width="5%" style="font-size: 10px;">&#x2022;</td>
          <td width="95%" style="font-size: 9px;">There are elements of the Social Security retirement system that are not accounted for in this report including, but not limited to:</td>
      </tr>
      <tr cellpadding="3">
          <td width="5%" style="font-size: 9px;">&nbsp;</td>
          <td width="5%" style="font-size: 10px;">o</td>
          <td width="90%" style="font-size: 9px;">Any period of disability which effects the Primary Insurance Amount;</td>
      </tr>
      <tr cellpadding="3">
          <td width="5%" style="font-size: 10px;">&nbsp;</td>
          <td width="5%" style="font-size: 10px;">o</td>
          <td width="90%" style="font-size: 9px;">The annual Earnings Test which applies whenever someone under Full Retirement Age begins taking benefits and continues working at the same time;
          </td>
      </tr>
      <tr cellpadding="3">
          <td width="5%" style="font-size: 10px;">&nbsp;</td>
          <td width="5%" style="font-size: 10px;">o</td>
          <td width="90%" style="font-size: 9px;">The availability for the addition of children`s benefits, dependent benefits or caregiver benefits, if applicable;</td>
      </tr>
      <tr cellpadding="3">
          <td width="5%" style="font-size: 10px;">&nbsp;</td>
          <td width="5%" style="font-size: 10px;">o</td>
          <td width="90%" style="font-size: 9px;">Some earnings under the Railroad Retirement system or earnings from service in the Armed Forces, the receipt of which may require an adjustment of the amounts reflected;</td>
      </tr>
      <tr cellpadding="3">
          <td width="5%" style="font-size: 10px;">&nbsp;</td>
          <td width="5%" style="font-size: 10px;">o</td>
          <td width="90%" style="font-size: 9px;">Widow(er)s benefits elected prior to age Full Retirement Age (FRA)</td>
      </tr>
      <br/>
      <tr>
          <td width="5%" style="font-size: 10px;">&#x2022;</td>
          <td width="95%" style="font-size: 9px;">This report, as with all projection models, utilizes particular assumptions. The assumptions that have or may have been used to prepare this data include, but are not limited to:</td>
      </tr>
      <tr cellpadding="3">
          <td width="5%" style="font-size: 10px;">&nbsp;</td>
          <td width="5%" style="font-size: 10px;">o</td>
          <td width="90%" style="font-size: 9px;">Annual benefit cost-of-living adjustments</td>
      </tr>

      <tr cellpadding="3">
          <td width="5%" style="font-size: 10px;">&nbsp;</td>
          <td width="5%" style="font-size: 10px;">o</td>
          <td width="90%" style="font-size: 9px;">Safe withdrawal rates</td>
      </tr>
      <tr cellpadding="3">
          <td width="5%" style="font-size: 10px;">&nbsp;</td>
          <td width="5%" style="font-size: 10px;">o</td>
          <td width="90%" style="font-size: 9px;">Income tax code as of 2026</td>
      </tr>
      <tr cellpadding="3">
          <td width="5%" style="font-size: 10px;">&nbsp;</td>
          <td width="5%" style="font-size: 10px;">o</td>
          <td width="90%" style="font-size: 9px;">Rates of return on excess capital between 1% and 8%</td>
      </tr>
      <tr cellpadding="3">
          <td width="5%" style="font-size: 10px;">&nbsp;</td>
          <td width="5%" style="font-size: 10px;">o</td>
          <td width="90%" style="font-size: 9px;">These assumptions can be found on the assumptions summary page for each scenario presented.</td>
      </tr>
      <br/>
      <tr>
          <td width="5%" style="font-size: 10px;">&#x2022;</td>
          <td width="95%" style="font-size: 9px;">Assumptions and Disclaimer: This plan incorporates information entered by the user with respect to your income, expenses and asset holdings. The plan analysis is based solely upon these inputs. In addition, they are based on our current expectations of the behavior of the accounts and products being represented. This is a hypothetical example only and is not intended to predict the actual performance of any specific product. The returns have been illustrated to continue unchanged for all years shown but this is not likely to occur and actual results may be more or less favorable. All investments have risks associated with them and future loss is possible. For assets allocated to insurance/annuity contracts, the guarantees of the contract are subject to the claims paying ability of the issuing carrier. Annuity distributions may be subject to withdrawal charges, premium bonus recapture charges and market value adjustments (if applicable) and may result in a loss of principal. Withdrawals from an annuity prior to age 59 and a half may be subject to a 10% Federal Tax Penalty. All withdrawals made from annuities with pre-tax contributions are taxed as ordinary income. All withdrawals from an annuity purchased with non-qualified monies are taxable as ordinary income only to the extent there is a gain in the policy. Insurance company product recommendations must be accompanied by approved illustrations and/or brochures. Other investment recommendations must be accompanied by an approved prospectus. The income portion of this analysis does not take into account any taxes unless otherwise noted. All Income projections are hypothetical and should not be considered indicative of actual income. The tax calculations and tax projections shown in this report are approximate. A tax professional should be consulted before making any decisions.</td>
      </tr>
      <br/>
      <tr>
          <td width="5%" style="font-size: 10px;">&#x2022;</td>
          <td width="95%" style="font-size: 9px;">If any values within the plan presentation are derived from an annuity illustration, and if those values are not guaranteed, the National Association of Insurance Commissioners has specifically required that the consumer be given an illustration from their financial representative disclosing all aspects of how that product works and what the minimum guarantees are. This document does not generate the required illustration that must be furnished separately. If any values within the plan presentation are derived from an annuity income rider using non-guaranteed assumptions, your financial representative must provide a report showing the minimum guaranteed values that would be provided by the rider. This document is not included as part of this report. The information contained in this report is not guaranteed to be exact, complete or timely. Neither your advisor nor anyone who helped your advisor create or populate this report, including, but not limited to, any software or information <br/> <br/> provider, shall be liable for any damages or losses related to your use of the information contained in it. If any values within the plan presentation are derived from an annuity illustration, and if those values are not guaranteed, the National Association of Insurance Commissioners has specifically required that the consumer be given an illustration from their financial representative disclosing all aspects of how that product works and what the minimum guarantees are. This document does not generate the required illustration and that must be furnished separately. If any values within the plan presentation are derived from an annuity income rider using non-guaranteed assumptions, your financial representative must provide a report showing the minimum guaranteed values that would be provided by the rider.</td>
      </tr>
      <br/>
      <tr>
          <td width="5%" style="font-size: 10px;">&#x2022;</td>
          <td width="95%" style="font-size: 9px;">The financial representative that provided this report is licensed by Trusted Resource, LLC (TR) to provide this service. However, they are not agents of Trusted Resource, LLC, owner of Social Security Optimization and they, their agency, and any financial product or financial services companies they represent are independent of Social Security Optimization and Trusted Resource, LLC.</td>
      </tr>
      <br/>
      <tr>
          <td width="5%" style="font-size: 10px;">&#x2022;</td>
          <td width="95%" style="font-size: 9px;">Inflation: While not reflected in the Social Security, pension or "other guaranteed income" values, the income gap analysis and taxation analysis assume a 3.1% annual inflation adjustment beginning at the time of the initial spouse`s retirement. Income goal values, Social Security and, where applicable, pensions and other guaranteed income are inflated by 3.1% annually until the end of the bridge period. As a result, each scenario`s stated income gap is fully inflated when calculated.</td>
      </tr>
      <br/>
      <tr>
      <td width="5%" style="font-size: 10px;">&#x2022;</td>
      <td width="95%" style="font-size: 9px;">Capital requirements may be understated as the analysis assumes an average overall cost for asset management between .25 and 2.0%. Forbes research indicates the average cost for an actively managed portfolio to be 2.1%. As a result, please be certain the fee assumption used in this analysis is consistent with what you are currently being charged.</td>
     </tr>
     <br/>
     <tr>
     <td width="5%" style="font-size: 10px;">&#x2022;</td>
     <td width="95%" style="font-size: 9px;">Although the income goal and Social Security benefit values illustrated in the report are not adjusted for inflation, they have been adjusted for the purposes of calculating "Total Taxable Income" and "Percentage of Income Considered Taxable".  The annual inflation adjustment utilized is 3.1%. For clarity, the actual projected income goal and inflation adjusted Social Security benefits utilized for this analysis are provided below along with the projected taxable income figure already provided in the body of the report. Again, all tax references are projections and should be verified by a tax professional.</td>
    </tr>
     <tr>
      <td width="5%">&nbsp;</td>
      <td width="95%">&nbsp; </td>
     </tr>
     <tr>
      <td width="5%"></td>
      <td width="95%">
         <table width="100%" cellpadding="2">
            <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
               <td align="center" style="font-size: 7px;">Scenarios;</td>
               <td align="center" style="font-size: 7px;">Projected Income Goal</td>
               <td align="center" style="font-size: 7px;">Projected Social Security Benefits</td>
               <td align="center" style="font-size: 7px;">Taxable Social Security Benefits</td>
               <td align="center" style="font-size: 7px;">Other Fully Taxable Income</td>
               <td align="center" style="font-size: 7px;">Projected Taxable Income</td>
               <td align="center" style="font-size: 7px;">Projected % of Income Considered Taxable</td>
            </tr>
            <tr style="font-weight:bold;color:#4d4d4d;">
               <td align="center" style="font-size: 7px;">Current </td>
               <td align="center" style="font-size: 7px;">$' . number_format($currentPlanFinal) . '</td>
               <td align="center" style="font-size: 7px;" data-id="need to check">$' . number_format($ss_C6PlanningFinal) . '</td>
               <td align="center" style="font-size: 7px;" data-id="need to check">$' . number_format($row->ss_C66) . '</td>
               <td align="center" style="font-size: 7px;" data-id="need to check">$' . number_format($row->ss_C67) . '</td>
               <td align="center" style="font-size: 7px;" data-id="need to check">$' . number_format($row->ss_C68) . '</td>
               <td align="center" style="font-size: 7px;" data-id="need to check">' . number_format($row->current_projected_income_tax, 2) . '%</td>
            </tr>
            <tr style="font-weight:bold;color:#4d4d4d;background-color: #E2EFDA;">
               <td align="center" style="font-size: 7px;">Alternative </td>
               <td align="center" style="font-size: 7px;">$' . number_format($alternativePlanFinal) . '</td>
               <td align="center" style="font-size: 7px;">$' . number_format($al_C6PlanningFinal) . '</td>
               <td align="center" style="font-size: 7px;">$' . number_format($row->ss_D66) . '</td>
               <td align="center" style="font-size: 7px;">$' . number_format($row->ss_D67) . '</td>
               <td align="center" style="font-size: 7px;">$' . number_format($row->opOutput_D74) . '</td>
               <td align="center" style="font-size: 7px;">' . number_format($row->alter_projected_income_tax, 2) . '%</td>
            </tr>
            <tr style="font-weight:bold;color:#4d4d4d;">
               <td align="center" style="font-size: 7px;">Optimized </td>
               <td align="center" style="font-size: 7px;">$' . number_format($optimizedPlanFinal) . '</td>
               <td align="center" style="font-size: 7px;">$' . number_format($op_C6PlanningFinal) . '</td>
               <td align="center" style="font-size: 7px;">$' . number_format($row->opOutput_C72) . '</td>
               <td align="center" style="font-size: 7px;">$' . number_format($row->opOutput_C73) . '</td>
               <td align="center" style="font-size: 7px;">$' . number_format($row->opOutput_C74) . '</td>
               <td align="center" style="font-size: 7px;">' . number_format($row->optimized_projected_income_tax, 2) . '%</td>
            </tr>
         </table>
      </td>
     </tr>

     <br/>
      <tr>
          <td width="5%" style="font-size: 10px;">&#x2022;</td>
          <td width="95%" style="font-size: 9px;">ANNUITIES ARE PRODUCTS OF THE INSURANCE INDUSTRY AND NOT GUARANTEED BY ANY BANK NOR INSURED BY FDIC OR NCUA/NCUSIF, MAY LOSE VALUE, NO BANK/CREDIT UNION GUARANTEE, NOT A DEPOSIT, NOT INSURED BY ANY FEDERAL GOVERNMENT AGENCY, MAY ONLY BE OFFERED BY A LICENSED ISURANCE AGENT.</td>
      </tr>
      <tr>
          <td colspan="2" style="font-size: 9px;">&nbsp;</td>
      </tr>
      <tr>
          <td colspan="2" style="font-size: 9px;">&nbsp;</td>
      </tr>

      <tr>
          <td colspan="2" align="center" style="font-size: 9px; font-weight:bold;">PRIVACY POLICY</td>
      </tr>
      <tr>
          <td colspan="2" style="font-size: 9px;">Trusted Resource, LLC uses the personal information contained herein solely for the purpose of generating a Social Security Optimization ® report for the user. TR does not share this information with any other third party for any other purpose. We restrict access to this information to those individuals involved in the creation of the Social Security Optimization ® report and we require those individuals to protect this information and keep it confidential. We maintain the highest-level physical, electronic and procedural safeguards available in order to guard this information from view or use by any unauthorized entity or individual.</td>
      </tr>
  </table>';

        $pdf->writeHTML($txt9, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('P');

        $txt10 .= '
<table width="100%" style="font-family:arial;font-size:11pt;color:#4d4d4d;">
    <tr style="color:#4d4d4d;">
        <td align="center"style="font-size: 12px; font-weight: bold;">ENDNOTES</td>
    </tr>
    <tr><td>&nbsp;</td></tr>

</table>';

        $txt10 .= '
<table width="100%" style="font-family:arial;font-size:11pt;color:#4d4d4d;text-align:justify;" cellpadding="2">
    <tr>
        <td width="5%" style="font-size: 9px;">1.</td>
        <td width="95%" style="font-size: 9px;"><strong>Annual Household Social Security Benefits</strong> represents the total projected value of annual benefits to be received based on the information provided by applicant, this includes desired retirement age and recommended retirement age.
        </td>
    </tr>
    <br/>
    <tr>
        <td width="5%" style="font-size: 9px;">2.</td>
        <td width="95%" style="font-size: 9px;"><strong>Annual Inflation Adjusted Income Gap</strong> represents the difference, if any, between the annual income goal, Social Security and other guaranteed sources of income.</td>
    </tr>
    <br/>
    <tr>
        <td width="5%" style="font-size: 9px;">3.</td>
        <td width="95%" style="font-size: 9px;">Our <strong>Initial Safe Withdrawal Rate</strong> methodology follows the same general approach of other works in this area. We perform 10,000 Monte Carlo simulations to arrive at the sustainable initial safe withdrawal rate used for current and alternative scenarios presented in this report. In each instance, a portfolio is defined with allocation between one or more different types of financial assets (stocks, bonds, cash). These assets appreciate or depreciate from year to year according to a variable rate of return. The portfolio’s value and/or performance is reduced each year due to the annual fees a money manager may charge for their services. The actual cost is a percentage value of each asset, the percentage rate being held constant for these simulations. Finally, value is extracted at every time step as a percentage of the initial portfolio value and then scales with inflation each year thereafter.
        <br/><br/>
        We require the user to select three variables that control how each simulation runs: portfolio construct, retirement period, and annual fees. They further select a desired probability of success, which is used to determine the safe initial withdrawal rate.  An outcome is considered successful if the value of the portfolio remains positive for the duration. Although the 30 year mean for inflation, the three asset classes and standard deviation are referenced in our research (Calculating Safe Withdrawal Rates - the Material Flow Analysis Approach, Lindahl and Robertson, January 2024), all simulations, for the purposes of determining an initial safe withdrawal rate, are considered together, each subject to different randomly generated returns and inflation rates. Due to the randomness, except in extreme cases, there will be a mixture of successful and unsuccessful portfolios. The probability of success can therefore be determined by counting the number of successful simulations and dividing by the total.
        <br/><br/>
        As with all work of this type, a large enough number of simulations must be chosen such that this probability converges, along with any other metric used to determine portfolio success. Figure 1 below shows the probability of success determined after considering a set number of simulations, as well as the mean and standard deviation for final portfolio value. As more and more simulations are considered, the estimated value for each of these metrics converges towards the value that it would arrive at as the number of simulations approach infinity. As Figure 1 demonstrates, beyond 10,000 simulations there is negligible change in the estimated value. As a result, we believe this to be an appropriate sample size for the purposes of our work.
        </td>
    </tr>
    <tr style="color:#4d4d4d;">
        <td colspan="2">
            <table width="100%">
                <tr>
                    <td align="center" >
                        <img src="http://52.89.164.142/demonew/ssov2/assets/img/13_pageimg.png" style="height:300px"/>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td align="center" colspan="2" style="font-size: 9px; font-weight:bold;">Figure 1 - Convergence plot for up to 10,000 simulations for a 30 year withdrawal rate simulation</td>
    </tr>
    <br/>
    <br/>
    <tr>
        <td width="5%" style="font-size: 9px;">4.</td>
        <td width="95%" style="font-size: 9px;"><strong>Capital Required to Close the Annual Income Gap</strong> represents the amount of capital required to meet the annual income goal over the remaining life of the plan, calculated by dividing the income gap by the stated sustainable initial safe withdrawal rate.</td>
    </tr>
    <br/>
    <tr>
        <td width="5%" style="font-size: 9px;">5.</td>
        <td width="95%" style="font-size: 9px;"><strong>Bridge Capital</strong> is the amount of money needed to fund the income goal until all Social Security benefits begin.</td>
    </tr>
    <br/>
    <tr>
        <td width="5%" style="font-size: 9px;">6.</td>
        <td width="95%" style="font-size: 9px;"><strong>Total Capital Required to Complete the Plan</strong> is the amount of capital required to close the income gap as defined in (#4) above plus the bridge capital as defined in (#5) above.</td>
    </tr>
    <br/>
    <tr>
        <td width="5%" style="font-size: 9px;">7.</td>
        <td width="95%" style="font-size: 9px;"><strong>Percentage of Income Goal Guaranteed for Life</strong> represents the percentage of the annual income goal that is guaranteed for life.  Remember guarantees are based on the claims paying abilities of the Social Security Administration, pension providers and any issuing insurance carrier.</td>
    </tr>
    <br/>
    <tr>
        <td width="5%"style="font-size: 9px;">8.</td>
        <td width="95%"style="font-size: 9px;"><strong>Percentage of Guaranteed Income Automatically Adjusted for Inflation</strong> is the percentage of all income that is automatically and annual adjusted for inflation.  For Social Security purposes, the adjustments are based on the Consumer Price Index for Urban Wage Earners or CPI-W.</td>
    </tr>
    <br/>
    <tr>
        <td width="5%" style="font-size: 9px;">9.</td>
        <td width="95%" style="font-size: 9px;"><strong>Percentage of Income Considered Taxable</strong> represents the percentage of the overall income, Social Security and other sources, that may be considered taxable. This is an estimate and all tax estimates should be verified by a tax professional.</td>
    </tr>
    <br/>
    <tr>
        <td width="5%" style="font-size: 9px;">10.</td>
        <td width="95%" style="font-size: 9px;"><strong>Value of the Guaranteed Survivor Income</strong> includes any survivor income benefit payable from either spouses’ pension as entered when completing the software data intake process plus any Social Security survivor benefit. The Social Security survivor benefit assumes applicants were to pass away at the time Social Security benefits were scheduled to begin in each scenario.  Actual survivor benefits may vary depending upon the age an applicant commences benefits. Consult with a qualified advisor if you have any questions.</td>
    </tr>
    <br/>
    <tr>
        <td width="5%" style="font-size: 9px;">11.</td>
        <td width="95%" style="font-size: 9px;"><strong>Annuity Premium Required to Close the Annual Income Gap</strong> represents the annuity premium required to close the Optimized scenario projected income gap.</td>
    </tr>
    <br/>
    <tr>
        <td width="5%" style="font-size: 9px;">12.</td>
        <td width="95%" style="font-size: 9px;"><strong>Deferred Annuity with Income Rider (DAIR) Payout</strong> is the estimated lifetime annual income benefit value the annuity will provide.</td>
    </tr>
    <br/>
    <tr>
        <td width="5%" style="font-size: 9px;">13.</td>
        <td width="95%" style="font-size: 9px;"><strong>Return on Capital</strong> measures the value annual income represents as a percentage of the total capital required to fully fund a plan.</td>
    </tr>
    <br/>
    <tr>
        <td width="5%" style="font-size: 9px;">14.</td>
        <td width="95%" style="font-size: 9px;">“The Lottery: Is it Ever Worth Playing?” Investopedia. Investopedia-Personal Finance, October 2023. Web.</td>
    </tr>
    <br/>
    <tr>
        <td width="5%" style="font-size: 9px;">15.</td>
        <td width="95%" style="font-size: 9px;"><strong>Capital Available</strong> is the amount of capital remaining after funding the bridge capital in both the current and alternative scenarios. Additionally, in the optimized scenario, the capital available is the amount remaining after funding both the bridge capital and any annuity.</td>
    </tr>
    <br />

</table>';

        $pdf->writeHTML($txt10, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('L');
        $query = $this->db->query('SELECT * FROM tbl_client_bridge_capital WHERE client_id = ? AND type = ?', array($row->id, 'microCalculation_ss_C21'));
        $response = $query->row();


        $txt11 = '<table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="2">
        <tr>
            <td width="2%"></td>
            <td width="96%">
                <table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="2">
                    <tr style="color:#4d4d4d;font-weight: bold;">
                        <td colspan="16"  align="center" style="font-size: 12px;">BRIDGE CAPITAL ANALYSIS</td>
                    </tr>
                    ';

        $txt11 .= $response->html_content;

        $txt11 .= '
                </table>
            </td>
            <td width="2%"></td>
        </tr><tr style="color:#4d4d4d">
                        <td colspan="12" align="center" style="font-size: 10px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td colspan="16" align="center" style="font-size: 3px;">&nbsp;</td>
                    </tr>
                    <tr style="font-weight:bold;color:#4d4d4d;">
                        <td colspan="16" style="font-size: 9px;">Bridge Period</td>
                    </tr>
                    <tr style="color:#4d4d4d;">
                        <td colspan="16" style="font-size: 9px;">The Bridge Period begins when the first spouse reaches their desired retirement age (DRA) and ends
                            when the second spouse begins receiving Social Security benefits. Once the second spouse begins receiving
                            Social Security benefits we are able to calculate the remaining, permanent, income gap that must be provided
                            for by utilizing retirement savings. However, between the retirement of spouse 1 and the taking of benefits
                            by spouse 2, we calculate the amount of retirement savings that must be utilized to back fill the inflation adjusted
                            income need during each year of the Bridge Period. The chart above provides a detailed analysis of how we arrived at the
                            total amount of capital needed to fund the Bridge Period.
                        </td>
                    </tr>
                    <tr>
                        <td colspan="16" align="center"style="font-size: 5px;">&nbsp;</td>
                    </tr>
                    <tr style="font-weight:bold;color:#4d4d4d;">
                        <td colspan="16" style="font-size: 9px;">Bridge Capital</td>
                    </tr>
                    <tr style="color:#4d4d4d;">
                        <td colspan="16" style="font-size: 9px;">Bridge Capital is the amount of capital the plan will need to back fill any income shortfall during
                            the Bridge Period. Once the Bridge Period ends we can calculate the permanent income gap which we will
                            fund utilizing one of two financial planning concepts; Asset Allocation or Asset Optimization. The amount
                            of Bridge Capital required assumes all the money needed to back fill any income shortfall during the Bridge
                            Period will be invested in cash or a cash equivalent vehicle.
                        </td>
                    </tr>
  </table>';

        $pdf->writeHTML($txt11, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $query = $this->db->query('SELECT * FROM tbl_client_bridge_capital WHERE client_id = ? AND type = ?', array($row->id, 'microCalculation_ss_D21'));
        $response = $query->row();

        $pdf->AddPage('L');



        $txt12 = '<table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="2">
        <tr>
            <td width="2%"></td>
            <td width="96%">
                <table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="2">
                    <tr style="color:#4d4d4d;font-weight: bold;">
                        <td colspan="16"  align="center" style="font-size: 12px;">BRIDGE CAPITAL ANALYSIS</td>
                    </tr>
                    ';
        $txt12 .= $response->html_content;
        $txt12 .= '
                </table>
            </td>
            <td width="2%"></td>
        </tr>
                    <tr style="color:#4d4d4d">
                        <td colspan="12" align="center" style="font-size: 10px;">&nbsp;</td>
                    </tr>
                    <tr style="color:#4d4d4d">
                        <td colspan="12" align="center" style="font-size: 3px;">&nbsp;</td>
                    </tr>
                    <tr style="font-weight:bold;color:#4d4d4d;">
                        <td colspan="16" style="font-size: 9px;">Bridge Period</td>
                    </tr>
                    <tr style="color:#4d4d4d;">
                        <td colspan="16" style="font-size: 9px;">The Bridge Period begins when the first spouse reaches their desired retirement age (DRA) and ends
                            when the second spouse begins receiving Social Security benefits. Once the second spouse begins receiving
                            Social Security benefits we are able to calculate the remaining, permanent, income gap that must be provided
                            for by utilizing retirement savings. However, between the retirement of spouse 1 and the taking of benefits
                            by spouse 2, we calculate the amount of retirement savings that must be utilized to back fill the inflation adjusted
                            income need during each year of the Bridge Period. The chart above provides a detailed analysis of how we arrived at the
                            total amount of capital needed to fund the Bridge Period.
                        </td>
                    </tr>
                    <tr>
                        <td colspan="16" align="center"style="font-size: 3px;">&nbsp;</td>
                    </tr>
                    <tr style="font-weight:bold;color:#4d4d4d;">
                        <td colspan="16" style="font-size: 9px;">Bridge Capital</td>
                    </tr>
                    <tr style="color:#4d4d4d;">
                        <td colspan="16" style="font-size: 9px;">Bridge Capital is the amount of capital the plan will need to back fill any income shortfall during
                            the Bridge Period. Once the Bridge Period ends we can calculate the permanent income gap which we will
                            fund utilizing one of two financial planning concepts; Asset Allocation or Asset Optimization. The amount
                            of Bridge Capital required assumes all the money needed to back fill any income shortfall during the Bridge
                            Period will be invested in cash or a cash equivalent vehicle.
                        </td>
                    </tr>
  </table>';
        $pdf->writeHTML($txt12, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('L');
        $query = $this->db->query('SELECT * FROM tbl_client_bridge_capital WHERE client_id = ? AND type = ?', array($row->id, 'microCalculation_opOutput_C27'));
        $response = $query->row();
        $txt13 = ' <table width="100%" style="font-family:arial;color:#4d4d4d;"cellpadding="2">
            <tr>
                <td width="2%"></td>
                <td width="96%">
                        <table width="100%" style="font-family:arial;color:#4d4d4d;"cellpadding="2">
                            <tr style="color:#4d4d4d;font-weight: bold;">
                                <td colspan="16"  align="center" style="font-size: 12px;">BRIDGE CAPITAL ANALYSIS</td>
                            </tr>
                            ';



        $txt13 .= $response->html_content;
        $txt13 .= '</table>
            </td>
            <td width="2%"></td>
        </tr>
        <tr style="color:#4d4d4d">
                                <td colspan="12" align="center" style="font-size: 10px;">&nbsp;</td>
                            </tr>
                            <tr>
                                <td colspan="16" align="center" style="font-size: 3px;">&nbsp;</td>
                            </tr>
                            <tr style="font-weight:bold;color:#4d4d4d;">
                                <td colspan="16" style="font-size: 9px;">Bridge Period</td>
                            </tr>
                            <tr style="color:#4d4d4d;">
                                <td colspan="16" style="font-size: 9px;">The Bridge Period begins when the first spouse reaches their desired retirement age (DRA) and ends
                                    when the second spouse begins receiving Social Security benefits. Once the second spouse begins receiving
                                    Social Security benefits we are able to calculate the remaining, permanent, income gap that must be provided
                                    for by utilizing retirement savings. However, between the retirement of spouse 1 and the taking of benefits
                                    by spouse 2, we calculate the amount of retirement savings that must be utilized to back fill the inflation adjusted
                                    income need during each year of the Bridge Period. The chart above provides a detailed analysis of how we arrived at the
                                    total amount of capital needed to fund the Bridge Period.
                                </td>
                            </tr>
                            <tr>
                                <td colspan="16" align="center"style="font-size: 3px;">&nbsp;</td>
                            </tr>
                            <tr style="font-weight:bold;color:#4d4d4d;">
                                <td colspan="16" style="font-size: 9px;">Bridge Capital</td>
                            </tr>
                            <tr style="color:#4d4d4d;">
                                <td colspan="16" style="font-size: 9px;">Bridge Capital is the amount of capital the plan will need to back fill any income shortfall during
                                    the Bridge Period. Once the Bridge Period ends we can calculate the permanent income gap which we will
                                    fund utilizing one of two financial planning concepts; Asset Allocation or Asset Optimization. The amount
                                    of Bridge Capital required assumes all the money needed to back fill any income shortfall during the Bridge
                                    Period will be invested in cash or a cash equivalent vehicle.
                                </td>
                            </tr>
                        </table>
                </td>
                <td width="2%"></td>
            </tr>
        </table>';
        $pdf->writeHTML($txt13, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('P');

        $txt11 = '<table width="100%" style="font-family:arial;color:#4d4d4d;"cellpadding="2">
      <tr style="color:#4d4d4d;">
          <td colspan="4" align="center" style="font-size: 12px;font-weight: bold;">SURVIVOR BENEFIT AND EXCESS CAPITAL COMPARISON</td>
      </tr>
      <tr style="color:#4d4d4d;background-color: #c6e0b4;">
          <td width="40%" style="font-size: 9px; font-weight: bold;">Strategies</td>
          <td width="20%" align="center" style="font-size: 9px;font-weight: bold;">Current</td>
          <td width="20%" align="center" style="font-size: 9px;font-weight: bold;">Alternative</td>
          <td width="20%" align="center" style="font-size: 9px;font-weight: bold;">Optimized</td>
      </tr>
      <tr style="color:#4d4d4d;">
          <td style="font-size: 9px;" align="right">Desired Retirement Age : </td>
          <td align="center" style="font-size: 9px;">' . $row->ageH18 . ' | ' . $row->ageK18 . '</td>
 <td align="center" style="font-size: 9px;">' . $row->ageH18 . ' | ' . $row->ageK18 . '</td>
 <td align="center" style="font-size: 9px;">' . $row->ageH18 . ' | ' . $row->ageK18 . '</td>
      </tr>
      <tr style="color:#4d4d4d;background-color: #e2efda;">
          <td style="font-size: 9px;" align="right">Age to File for Benefits : </td>
          <td align="center" style="font-size: 9px;">' . $row->ageH19 . ' | ' . $row->ageK19 . '</td>
            <td align="center" style="font-size: 9px;">' . $row->ageH20 . ' | ' . $row->ageK20 . '</td>
            <td align="center" style="font-size: 9px;">' . $row->ageH21 . ' | ' . $row->ageK21 . '</td>
      </tr>
      <tr style="color:#4d4d4d;background-color: #c6e0b4;">
          <td colspan="4" style="font-size: 9px; font-weight: bold;">Plan Guaranteed Survivor Benefit<sup>10</sup></td>
      </tr>
      <tr>
         <td style="font-size: 9px;" align="right">' . $intake_H4 . ' : </td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C74 ?? '') . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D74 ?? '') . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_C74a ?? '') . '</td>
    </tr>
      <tr style="background-color: #e2efda;">
        <td style="font-size: 9px;" align="right">' . $intake_K4 . ' : </td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_C741 ?? '') . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->ss_D741 ?? '') . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->opOutput_D741 ?? '') . '</td>
      </tr>
      <tr style="color:#4d4d4d;background-color: #c6e0b4;">
          <td colspan="4" style="font-size: 9px; font-weight: bold;">Plan Capital Requirements</td>
      </tr>
      <tr>
        <td align="right" style="font-size: 9px;">Capital Available  :</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C18) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->plan_E18) . '</td>
        <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D18) . '</td>
                                </tr>
      <tr style="color:#4d4d4d;background-color: #e2efda;">
          <td style="font-size: 9px;" align="right">Total Capital Required To Complete Plan : </td>
          <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C19) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_E19) . '</td>
         <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D19) . '</td>
      </tr>
      <tr style="color:#4d4d4d;">
          <td style="font-size: 9px; font-weight: bold;" align="right">Excess Capital : </td>
          <td align="center" style="font-size: 9px;"><b>$' . number_format($row->income_C23) . '</b></td>
          <td align="center" style="font-size: 9px;"><b>$' . number_format($row->plan_E18 - $row->plan_E19) . '</b></td>
          <td align="center" style="font-size: 9px;"><b>$' . number_format($row->plan_D18 - $row->plan_D19) . '</b></td>
      </tr>
      <tr style="color:#4d4d4d;background-color: #c6e0b4;">
          <td colspan="4" style="font-size: 9px; font-weight: bold;">Future Value of Excess Capital **</td>
      </tr>
      ';
        $yearOneCurrent = $row->income_C23;
        $yearOneAlertNative = $row->plan_E18 - $row->plan_E19;
        $yearOneOptimized = $row->plan_D18 - $row->plan_D19;
        $amountCurrentIncrease = 0;
        $amountAlternativeIncrease = 0;
        $amountOptimizedIncrease = 0;
        $percentage = $row->intake_H40 / 100;
        for ($j = 1; $j <= 30; $j++) {
            if ($j == 1) {
                $increaseCurrent  = ($row->intake_H40a / 100) * $yearOneCurrent;
                $amountCurrent = $increaseCurrent + $yearOneCurrent;
                $amountCurrentIncrease += $amountCurrent;

                $increaseAlternative  = ($row->intake_H40a / 100) * $yearOneAlertNative;
                $amountAlertantive = $increaseAlternative + $yearOneAlertNative;
                $amountAlternativeIncrease = $amountAlertantive;


                $increaseOptimized  = ($row->intake_H40b / 100) * $yearOneOptimized;
                $amountOptimized = $increaseOptimized + $yearOneOptimized;
                $amountOptimizedIncrease = $amountOptimized;
            } else {
                $amountCurrent  = ($row->intake_H40a / 100) * $amountCurrentIncrease;
                $amountCurrentIncrease += $amountCurrent;


                $amountAlertantive  = ($row->intake_H40a / 100) * $amountAlternativeIncrease;
                $amountAlternativeIncrease += $amountAlertantive;


                $amountOptimized  = ($row->intake_H40b / 100) * $amountOptimizedIncrease;
                $amountOptimizedIncrease += $amountOptimized;
            }
            if ($amountAlternativeIncrease < 0)
                $amountAlternativeIncrease = 0;
            if ($amountOptimizedIncrease < 0)
                $amountOptimizedIncrease = 0;
            if ($amountCurrentIncrease < 0)
                $amountCurrentIncrease = 0;
            if ($j & 1)
                $txt11 .= '<tr style="color:#4d4d4d;background-color: #e2efda;">';
            else
                $txt11 .= '<tr >';
            $txt11 .= ' <td style="font-size: 9px;" align="right">Year ' . $j . ' : </td>
          <td align="center" style="font-size: 9px;">$' . number_format($amountCurrentIncrease, 2) .'</td>
          <td align="center" style="font-size: 9px;">$' . number_format($amountAlternativeIncrease, 2) . '</td>
          <td align="center" style="font-size: 9px;">$' . number_format($amountOptimizedIncrease, 2) . '</td>
      </tr>';
        }


        $txt11 .= ' <tr style="color:#4d4d4d;font-weight: bold;">
          <td align="center" style="font-size: 8px;">&nbsp;</td>
      </tr>
      <tr style="color:#4d4d4d;">
          <td colspan="4" style="font-size: 9px;"><i>
              ** Assumed annual rate of return of ' . number_format((float)$row->intake_H40, 2) . '% (Current), ' . number_format((float)$row->intake_H40a, 2) . '
% (Alternative), ' . number_format((float)$row->intake_H40b, 2) . '% (Optimized)
          </i>
          </td>
      </tr>
  </table>';
        $pdf->writeHTML($txt11, true, false, true, false, '');

        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('P');


        $txt14 = ' <table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="7">
      <tr style="color:#4d4d4d;">
          <td colspan="5" align="center" style="font-size: 12px;font-weight: bold;">RETIREMENT INCOME PLAN EFFECTIVENESS REPORT</td>
      </tr>
      <tr style="color:#4d4d4d;">
        <td colspan="5" align="center" style="font-size: 10px;font-weight: bold;">&nbsp;</td>
    </tr>
      <tr style="color:#4d4d4d;background-color: #c6e0b4;">
          <td width="50%" style="font-size: 10px; font-weight: bold;">Plan Income Analysis</td>
          <td width="15%" align="center" style="font-size: 10px;font-weight: bold;">Current</td>
          <td width="10%" align="center" style="font-size: 10px;font-weight: bold;"></td>
          <td width="15%" align="center" style="font-size: 10px;font-weight: bold;">Optimized</td>
          <td width="10%" align="center" style="font-size: 10px;font-weight: bold;"></td>
      </tr>
      <tr>
                <td colspan="5">
                    <table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="7">
                        <tr>
                            <td  width="50%" style="font-size: 10px;" align="right">Inflation Adjusted Pre-Tax Income Goal* : </td>
                            <td width="15%" align="center" style="font-size: 10px;">$' . number_format($row->disclosures_project_income_current) . '</td>
                            <td width="10%" align="center" style="font-size: 10px;"></td>
                            <td width="15%" align="center" style="font-size: 10px;">$' . number_format($row->disclosures_project_income_optimized) . '</td>
                            <td width="10%" align="center" style="font-size: 10px;"></td>
                        </tr>
                        <tr style="color:#4d4d4d;background-color: #e2efda;">
                            <td style="font-size: 10px;" align="right">Income Required from Assets : </td>
                            <td align="center" style="font-size: 10px;">$' . number_format($row->plan_C15) . '</td>
                            <td align="center" style="font-size: 10px;"></td>
                            <td align="center" style="font-size: 10px;">$' . number_format($row->plan_D15) . '</td>
                            <td align="center" style="font-size: 10px;"></td>
                        </tr>
                        <tr style="color:#4d4d4d;">
                            <td style="font-size: 10px;" align="right">Actual Sustainable Income from Assets** : </td>
                            <td align="center" style="font-size: 10px;">$' . number_format($row->actual_sustainable_income) . '</td>
                            <td align="center" style="font-size: 10px;">' . number_format(((($row->plan_C18 * 0.024) / $row->ss_C17) * 100)) . '%</td>
                            <td align="center" style="font-size: 10px;">$' . number_format($row->plan_D15) . '</td>
                            <td align="center" style="font-size: 10px;">100%</td>
                        </tr>
                        <tr style="color:#4d4d4d;background-color: #e2efda;">
                            <td style="font-size: 10px;" align="right">Amount of Income Adjusted for Inflation without Market Exposure : </td>
                            <td align="center" style="font-size: 10px;">$' . number_format($row->ss_C6) . '</td>
                            <td align="center" style="font-size: 10px;">' . number_format($row->ss_C72) . '%</td>
                            <td align="center" style="font-size: 10px;">$' . number_format(floatval($optimizedPlanFinal) * ((float)$row->opOutput_C6 / 100)) . '</td>
                            <td align="center" style="font-size: 10px;">' . round($row->opOutput_C6) . '%</td>
                        </tr>
                        <tr style="color:#4d4d4d;">
                            <td style="font-size: 10px;" align="right">Amount of Income Considered Not Taxable*** : </td>
                            <td align="center" style="font-size: 10px;">$' . number_format($row->disclosures_project_income_current - $row->ss_C68) . '</td>
                            <td align="center" style="font-size: 10px;">' . round(((($row->disclosures_project_income_current - $row->ss_C68) / $row->disclosures_project_income_current) * 100)) . '%</td>
                            <td align="center" style="font-size: 10px;">$' . number_format($optimizedPlanFinal - $row->opOutput_C74) . '</td>
                            <td align="center" style="font-size: 10px;">' . round(((($optimizedPlanFinal - $row->opOutput_C74) / $optimizedPlanFinal) * 100)) . '%</td>
                        </tr>                        
                        <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
                            <td colspan="5" style="font-size: 9px;">Guaranteed Survivor Income Analysis **</td>
                        </tr>
                        <tr style="color:#4d4d4d;background-color: #e2efda;">
                            <td style="font-size: 10px;" align="right">Guaranteed Survivor Income Goal : </td>
                            <td align="center" style="font-size: 10px;">$' . number_format($row->income_goal) . '</td>
                            <td align="center" style="font-size: 10px;"></td>
                            <td align="center" style="font-size: 10px;">$' . number_format($row->income_goal) . '</td>
                            <td align="center" style="font-size: 10px;"></td>
                        </tr>
                        <tr>
                            <td style="font-size: 10px;" align="right">' . $intake_H4 . ' : </td>
                            <td align="center" style="font-size: 10px;">$' . number_format($row->ss_C74) . '</td>
                            <td align="center" style="font-size: 10px;">' . round((($row->ss_C74 / $row->income_goal) * 100))  . '%</td>
                            <td align="center" style="font-size: 10px;">$' . number_format($row->opOutput_C74a) . '</td>
                            <td align="center" style="font-size: 10px;">' . round((($row->opOutput_C74a / $row->income_goal) * 100))  . '%</td>
                        </tr>
                        <tr style="">
                            <td style="font-size: 10px;" align="right">' . $intake_K4 . ' : </td>
                            <td align="center" style="font-size: 10px;">$' . number_format($row->ss_C741) . '</td>
                            <td align="center" style="font-size: 10px;">' . round((($row->ss_C741 / $row->income_goal) * 100))  . '%</td>
                            <td align="center" style="font-size: 10px;">$' . number_format($row->opOutput_D741) . '</td>
                            <td align="center" style="font-size: 10px;">' . round((($row->opOutput_D741 / $row->income_goal) * 100))  . '%</td>
                        </tr>
                        <tr style="font-weight:bold;color:#4d4d4d;background-color: #c6e0b4;">
                            <td colspan="5" style="font-size: 9px;">Plan Capital Analysis</td>
                        </tr>
                        <tr style="color:#4d4d4d;background-color: #e2efda;">
                            <td style="font-size: 10px;" align="right">Capital Required : </td>
                            <td align="center" style="font-size: 10px;">$ ' . number_format($row->ss_C41) . '</td>
                            <td align="center" style="font-size: 10px;"></td>
                            <td align="center" style="font-size: 10px;">$ ' . number_format($row->opOutput_C47) . '</td>
                            <td align="center" style="font-size: 10px;"></td>
                        </tr>

                      <tr style="color:#4d4d4d;">
                            <td style="font-size: 10px;" align="right">Capital Available : </td>
                            <td align="center" style="font-size: 10px;">$' . number_format($row->plan_C18) . '</td>
                            <td align="center" style="font-size: 10px;">' . round((($row->plan_C18 / $row->ss_C41) * 100)) . '%</td>
                            <td align="center" style="font-size: 10px;">$' . number_format($row->plan_D18) . '</td>
                            <td align="center" style="font-size: 10px;">' . round((($row->plan_D18 / $row->opOutput_C47) * 100)) . '%</td>
                        </tr>
                    </table>
                </td>
      </tr>
      <tr style="color:#4d4d4d;background-color: #c6e0b4;">
          <td style="font-size: 10px;font-weight: bold;" align="right">PLAN EFFECTIVENESS SCORE**** : </td>
          <td align="center" style="font-size: 10px;font-weight: bold;">' . round($planEffectiveScore1) . '%</td>
          <td align="center" style="font-size: 10px;"></td>
          <td align="center" style="font-size: 10px;font-weight: bold;">' . round($planEffectiveScore2) . '%</td>
          <td align="center" style="font-size: 10px;"></td>
      </tr>
      <tr style="color:#4d4d4d;">
          <td colspan="5" style="font-size: 8;">&nbsp;</td>
      </tr>
      <tr style="color:#4d4d4d;">
          <td colspan="5" style="font-size: 9px;"><i>* Income Goal provided is adjusted by 3.1% each year to account for inflation</i></td>
      </tr>
      <tr style="color:#4d4d4d;">
          <td colspan="5" style="font-size: 9px;"><i>** Amount of income plan would reasonably deliver given the sustainable, initial, safe withdrawal rate for Current Scenario</i></td>
      </tr>
      <tr style="color:#4d4d4d;">
          <td colspan="5" style="font-size: 9px;"><i>*** Amount NOT considered taxable arrived at by subtracting the projected taxable income from the total plan income</i></td>
      </tr>
      <tr style="color:#4d4d4d;">
          <td colspan="5" style="font-size: 9px;"><i>**** Considers the average/median performance of each element of the retirement income plan relative to the stated plan goals</i></td>
      </tr>
  </table>';
        $pdf->writeHTML($txt14, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);

        $pdf->AddPage('P');
        $pieurl = site_url() . '/assets/img/current_option.png';
        $ids = json_decode($id);
        if (file_exists(FCPATH . 'docPDF/married/' . $ids . '/4.png')) {
            $pieurl = site_url() . '/docPDF/married/' . $ids . '4.png';
        }

        $txt7NewC = ' <table width="100%" style="font-family:arial;color:#4d4d4d;">
        <tr>
            <td>
                <table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="1.7">
                    <tr style="color:#4d4d4d;">
                        <td align="center" style="font-size: 12px; font-weight: bold;">PROJECTED FUTURE VALUE COMPARISON</td>
                    </tr>
                    <tr style="color:#4d4d4d;">
                        <td align="center">
                            <table width="100%" style="color:#4d4d4d;"cellpadding="2">
                                <tr style="background-color: #5EA13B; color:#FFFFFF;font-weight: bold;">
                                    <td colspan="3" style="font-size: 9px; font-weight: bold;">INCOME</td>
                                </tr>
                                <tr style="background-color: #C6E0B4; color:#4d4d4d;font-weight: bold;">
                                    <td width="74%" style="font-size: 9px;">&nbsp;</td>
                                    <td align="center" width="13%" style="font-size: 9px;">Current</td>
                                    <td align="center" width="13%" style="font-size: 9px;">Optimized</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td align="left" style="font-size: 9px;">Pre-Tax Income Goal</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->current_H10) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->opInput_H10) . '</td>
                                </tr>
                                <tr style="color:#4d4d4d;background-color: #e2efda;">
                                    <td align="left" style="font-size: 9px;">Guaranteed Income</td>
                                    <td  align="center" style="font-size: 9px;">&nbsp;</td>
                                    <td  align="center" style="font-size: 9px;">$'. number_format($row->opInput_H14).'</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td align="left" style="font-size: 9px;">Social Security Income</td>
                                     <td align="center" style="font-size: 9px;">$' . number_format($row->current_H11) . '</td>
                                     <td align="center" style="font-size: 9px;">$' . number_format($row->opInput_H11) . '</td>
                                </tr>
                                <tr style="color:#4d4d4d;background-color: #e2efda;">
                                    <td align="left" style="font-size: 9px;">Pension Income</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->current_H12) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->opInput_H12) . '</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td align="left" style="font-size: 9px;">Other Guaranteed Income</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->current_H13) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->opInput_H13) . '</td>
                                </tr>
                                <tr style="color:#4d4d4d;background-color: #e2efda;">
                                    <td align="left" style="font-size: 9px;">Income Required from Retirement Savings</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->current_H14) . '</td>
                                    <td align="center" style="font-size: 9px;">$0</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td colspan="3" align="center" style="font-size: 3px;">&nbsp;</td>
                                </tr>
                                <tr style="color:#4d4d4d;background-color: #C6E0B4;">
                                    <td colspan="3" align="center" style="font-size: 11px; font-weight: bold;padding: 9px">Breakdown of Income Sources</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td colspan="3" align="center" style="font-size: 3px;">&nbsp;</td>
                                </tr>
                                <tr style="color:#4d4d4d;font-weight: bold;">
                                    <td colspan="3">
                                        <table width="100%" style="color:#4d4d4d;" cellpadding="2">
                                            <tr style="background-color: #C6E0B4; color:#4d4d4d;font-weight: bold;">
                                                <td align="center" width="50%" style="font-size: 9px;">Current</td>
                                                <td align="center" width="50%" style="font-size: 9px;">Optimized</td>
                                            </tr>
                                            <tr style="color:#4d4d4d;font-weight: bold;">
                                                <td align="center" style="font-size: 9px; overflow: hidden;"><img src="' . base_url("docPDF/married/" . $row->id . "/8.png") . '" style=""></td>
                                                <td align="center" style="font-size: 9px; overflow: hidden;"><img src="http://52.89.164.142/demonew/ssov2/assets/img/optimized_image.png" style=""></td>
                                            </tr>
                                            <tr style="color:#4d4d4d;font-weight: bold;">
                                                <td align="center" style="font-size: 9px; overflow: hidden;">
                                                    <table width="100%" style="color:#4d4d4d;" cellpadding="2">
                                                        <tr>
                                                            <td align="center" style="font-size: 9px;">
                                                                <table width="100%" style="color:#4d4d4d;">
                                                                    <tr>
                                                                        <td width="10%" style="background-color: #ff0000;"></td>
                                                                        <td width="90%" style="font-size: 7px;">Retirement Savings(' . $pieChartSaving . '%)</td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                            <td align="center" style="font-size: 9px;">
                                                                <table width="100%" style="color:#4d4d4d;">
                                                                    <tr>
                                                                        <td width="10%" style="background-color: #5ea13b;"></td>
                                                                        <td width="90%" style="font-size: 7px;">Guaranteed Sources(' . $pieChartSources . '%)</td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td align="center" style="font-size: 9px; overflow: hidden;">
                                                    <table width="100%" style="color:#4d4d4d;" cellpadding="2">
                                                        <tr>
                                                            <td align="center" style="font-size: 9px;">
                                                                <table width="100%" style="color:#4d4d4d;">
                                                                    <tr>
                                                                        <td width="10%" style="background-color: #ff0000;"></td>
                                                                        <td width="90%" style="font-size: 7px;">Retirement Savings(0%)</td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                            <td align="center" style="font-size: 9px;">
                                                                <table width="100%" style="color:#4d4d4d;">
                                                                    <tr>
                                                                        <td width="10%" style="background-color: #5ea13b;"></td>
                                                                        <td width="90%" style="font-size: 7px;">Guaranteed sources(100%)</td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td colspan="3" align="center" style="font-size: 1px;">&nbsp;</td>
                                </tr>
                                <tr style="background-color: #5EA13B; color:#FFFFFF;font-weight: bold;">
                                    <td colspan="3" style="font-size: 9px; font-weight: bold;padding: 9px">GROWTH</td>
                                </tr>
                                <tr style="background-color: #C6E0B4; color:#4d4d4d;font-weight: bold;">
                                    <td style="font-size: 9px;">&nbsp;</td>
                                    <td align="center" style="font-size: 9px;">Current</td>
                                    <td align="center" style="font-size: 9px;">Optimized</td>
                                </tr>
                                 <tr style="color:#4d4d4d;">
                                    <td align="left" style="font-size: 9px;">Total Retirement Savings:</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C18) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D18) . '</td>
                                </tr>
                                <tr style="color:#4d4d4d;background-color: #e2efda;">
                                    <td align="left" style="font-size: 9px;">Amount Committed to Bridge Capital:</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->current_H17) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->opInput_H16) . '</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td align="left" style="font-size: 9px;">Amount Committed to Guaranteed Income Solutions</td>
                                    <td align="center" style="font-size: 9px;">$0</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->opInput_H15) . '</td>
                                </tr>
                                <tr style="color:#4d4d4d;background-color: #e2efda;">
                                    <td align="left" style="font-size: 9px;">Amount Invested</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->plan_C18 - $row->current_H17) . '</td>
                                    <td align="center" style="font-size: 9px;">$' . number_format($row->plan_D18 - ($row->opInput_H15  + $row->opInput_H16)) . '</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td colspan="3">
                                        <table width="100%" style="color:#4d4d4d;">
                                            <tr>
                                                <td align="center">
                                                <td colspan="3"><img src="' . base_url("docPDF/married/" . $row->id . "/10.png") . '"></td>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td colspan="3" align="left" style="font-size: 9px;"><em>Optimized strategy provides a <b>' . str_replace('.', '', strstr(number_format(round($getProbThree->prob2) / round($getProb->prob2), 2), '.')) . '</b> % greater likelihood your future value will be  <b> $' . number_format($row->plan_C18) . '</b> to <b>$' . number_format($row->plan_C18 * 1.99) . '</b> in year ' . $intake_H42 . '*  than the current plan</em></td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td colspan="3" align="left" style="font-size: 9px; font-weight: bold;">DISCLOSURE</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td colspan="3" align="left" style="font-size: 7.5px;">This page and the prior page titled, Plan Effectiveness Report, provide a summary of the outcomes of this report. Please contact an authorized representative to receive a copy of the complete analysis and report. Neither the software or the user are affiliated with the Social Security Administration or any governmental agency.</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>';

        $pdf->writeHTML($txt7NewC, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('P');

        $txt25 = ' <table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="2">
         <tr style="color:#4d4d4d;">
            <td colspan="3" align="center" style="font-size: 12px;font-weight: bold;padding: 10px;">SSO as Simple as One, Two, Three...</td>
         </tr>
         <tr style="color:#4d4d4d;">
            <td colspan="3">&nbsp;</td>
         </tr>
         <tr style="color:#4d4d4d;background-color: #C6E0B4;">
            <td colspan="3" align="center" style="font-size: 10px;font-weight: bold;padding: 10px;">Retirement Income Action Plan</td>
         </tr>
         <tr style="color:#4d4d4d;">
            <td colspan="3" align="center" style="font-size: 10px;font-weight: bold;">&nbsp;</td>
         </tr>
         <tr>
            <td width="100%">
               <table width="100%" style="font-family:arial;color:#4d4d4d;"  cellpadding="3">
                  <tr style="color:#4d4d4d;">
                     <td rowspan="4" width="50%">
                        <table width="100%"cellpadding="2">
                           <tr>
                              <td width="15%">&nbsp;</td>
                              <td width="70%">&nbsp;</td>
                              <td width="15%">&nbsp;</td>
                           </tr>
                           <tr>
                              <td>&nbsp;</td>
                              <td align="center" style="font-size: 12px; font-weight: bold;">
                                 Step One
                                 <br/>
                              </td>
                              <td>&nbsp;</td>
                           </tr>
                           <tr>
                              <td>&nbsp;</td>
                              <td align="center" style="font-weight: bold; font-size: 12px;line-height: 25px;border: 4px solid #000; padding: 30px 10px; margin: 0;">
                                 Determine Optimized
                                 <br/>
                                 Social Security
                                 <br/>
                                 Filing Strategy
                              </td>
                              <td>&nbsp;</td>
                           </tr>
                           <tr>
                              <td>&nbsp;</td>
                              <td align="center" style="font-family:dejavusans; font-size: 50px;font-weight: bold;">
                                &#x2193;
                            </td>
                              <td>&nbsp;</td>
                           </tr>
                        </table>
                     </td>
                     <td width="25%" style="font-size: 10px; font-weight: bold;padding: 10px;">&nbsp;</td>
                     <td width="25%" style="font-size: 10px; font-weight: bold;padding: 10px;">&nbsp;</td>
                  </tr>

                  <tr style="color:#4d4d4d;">
                     <td style="font-size: 10px; font-weight: bold;padding: 10px;">
                        <br/><br/><br/><br/><br/>
                        Spouse 1 File at Age:</td>
                     <td style="font-size: 10px; font-weight: bold;padding: 10px;">
                        <br/><br/><br/><br/><br/>
                        ' . $row->ageH21 . '
                     </td>
                  </tr>
                  <tr style="color:#4d4d4d;">
                     <td style="font-size: 10px; font-weight: bold;padding: 10px;">
                        <br/><br/>
                        Spouse 2 File at Age:
                     </td>
                     <td style="font-size: 10px; font-weight: bold;padding: 10px;">
                        <br/><br/>
                         ' . $row->ageK21 . '
                     </td>
                  </tr>
              <tr style="color:#4d4d4d;">
                  <td colspan="3" align="center" style="font-size: 10px;font-weight: bold;">&nbsp;</td>
              </tr>
               <tr style="color:#4d4d4d;">
                  <td rowspan="4" width="50%">
                     <table width="100%"cellpadding="3">
                        <tr>
                           <td width="15%">&nbsp;</td>
                           <td width="70%">&nbsp;</td>
                           <td width="15%">&nbsp;</td>
                        </tr>
                        <tr>
                           <td>&nbsp;</td>
                           <td align="center" style="font-size: 12px; font-weight: bold;">
                              Step Two
                              <br/>
                           </td>
                           <td>&nbsp;</td>
                        </tr>
                        <tr>
                           <td>&nbsp;</td>
                           <td align="center" style="font-weight: bold; font-size: 12px;line-height: 25px;border: 4px solid #000; padding: 30px 10px; margin: 0;">
                              Fund Bridge Capital
                           </td>
                           <td>&nbsp;</td>
                        </tr>
                        <tr>
                           <td>&nbsp;</td>
                           <td align="center" style="font-family:dejavusans; font-size: 50px;font-weight: bold;">
                            &#x2193;
                           </td>
                           <td>&nbsp;</td>
                        </tr>
                     </table>
                  </td>
                  <td width="25%" style="font-size: 10px; font-weight: bold;padding: 10px;">&nbsp;</td>
                  <td width="25%" style="font-size: 10px; font-weight: bold;padding: 10px;">&nbsp;</td>
               </tr>
               <tr>
                     <td style="font-size: 10px; font-weight: bold;padding: 10px;">
                        <br/><br/><br/><br/><br/>
                        Bridge Capital Amount :
                     </td>
                     <td style="font-size: 10px; font-weight: bold;padding: 10px;">
                        <br/><br/><br/><br/><br/>
                        $' . number_format($row->opOutput_C27) . '
                     </td>
               </tr>
              <tr style="color:#4d4d4d;">
                  <td colspan="3" align="center" style="font-size: 10px;font-weight: bold;">&nbsp;</td>
              </tr>
              <tr style="color:#4d4d4d;">
                  <td colspan="3" align="center" style="font-size: 10px;font-weight: bold;">&nbsp;</td>
              </tr>
              <tr style="color:#4d4d4d;">
                  <td rowspan="4" width="50%">
                     <table width="100%"cellpadding="3">
                        <tr>
                           <td width="15%">&nbsp;</td>
                           <td width="70%">&nbsp;</td>
                           <td width="15%">&nbsp;</td>
                        </tr>
                        <tr>
                           <td>&nbsp;</td>
                           <td align="center" style="font-size: 12px; font-weight: bold;">
                              Step Three
                              <br/>
                           </td>
                           <td>&nbsp;</td>
                        </tr>
                        <tr>
                           <td>&nbsp;</td>
                           <td align="center" style="font-weight: bold; font-size: 12px;line-height: 25px;border: 4px solid #000; padding: 30px 10px; margin: 0;">
                              Purchase Annuity
                              <br/>
                              with Lifetime Income
                              <br/>
                              Benefit Rider
                           </td>
                           <td>&nbsp;</td>
                        </tr>
                     </table>
                  </td>
                  <td width="25%" style="font-size: 10px; font-weight: bold;padding: 10px;">&nbsp;</td>
                  <td width="25%" style="font-size: 10px; font-weight: bold;padding: 10px;">&nbsp;</td>
               </tr>
              <tr style="color:#4d4d4d;">
                  <td style="font-size: 10px; font-weight: bold;padding: 10px;">
                     <br/><br/><br/><br/><br/>
                     Carrier Name :
                  </td>
                  <td style="font-size: 10px; font-weight: bold;padding: 10px;">
                     <br/><br/><br/><br/><br/>
                     ' . $row->company_name . '
                  </td>
              </tr>
              <tr style="color:#4d4d4d;">
                  <td style="font-size: 10px; font-weight: bold;padding: 10px;">
                     <br/>
                     Product Name :
                  </td>
                  <td style="font-size: 10px; font-weight: bold;padding: 10px;">
                     <br/>
                     ' . $row->product_name . '
                  </td>
              </tr>
              <tr style="color:#4d4d4d;">
                  <td style="font-size: 10px; font-weight: bold;padding: 10px;">
                     <br/>
                     Premium :
                  </td>
                  <td style="font-size: 10px; font-weight: bold;padding: 10px;">
                     <br/>
                     $' . number_format($row->intake_H54) . '
                  </td>
              </tr>
          </table>
          </td>
      </tr>
  </table>';
        $pdf->writeHTML($txt25, true, false, true, false, '');
        $pdf->SetFooterMargin(18);
        $pdf->SetAutoPageBreak(TRUE, 18);
        $pdf->SetMargins(10, 22, 10, true);
        $pdf->AddPage('P');

        $txt26 = ' <table width="100%" style="font-family:arial;color:#4d4d4d; cellpadding="2"">
      <tr>
          <td>
              <table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="8">
                  <tr style="color:#4d4d4d;">
                      <td align="center" style="font-size: 12px;font-weight: bold;">The Power of Social Security Optimization</td>
                  </tr>
                  <tr style="color:#4d4d4d;">
                      <td>&nbsp;</td>
                  </tr>
                  <tr>
                    <td>
                        <table width="100%" style="font-family:arial;color:#4d4d4d;" cellpadding="8">

                                <tr style="color:#4d4d4d;background-color: #c6e0b4;">
                                    <td width="30%" style="font-size: 9px; font-weight: bold;"></td>
                                    <td width="5%"></td>
                                    <td width="30%" align="center" style="font-size: 10px;font-weight: bold;"><i>Before</i></td>
                                    <td width="5%"></td>
                                    <td width="30%" align="center" style="font-size: 10px;font-weight: bold;"><i>After</i></td>
                                </tr>
                                <br/>
                                <tr style="color:#4d4d4d;">
                                    <td style="font-size: 10px; font-weight: bold;" align="right">Pct. Income Guaranteed</td>
                                    <td></td>
                                    <td align="center" style="font-size: 10px; border-bottom: 2px solid #4d4d4d;">' . number_format($row->plan_C5) . '%</td>
                                    <td></td>
                                    <td align="center" style="font-size: 10px; border-bottom: 2px solid #4d4d4d;">' . number_format($row->plan_D5) . '%</td>
                                </tr>
                                <br/>
                                <tr style="color:#4d4d4d;">
                                    <td style="font-size: 10px; font-weight: bold;" align="right">Pct. Inflation Adjusted</td>
                                    <td></td>
                                    <td align="center" style="font-size: 10px; border-bottom: 2px solid #4d4d4d;">' . number_format($row->plan_C6) . '%</td>
                                    <td></td>
                                    <td align="center" style="font-size: 10px; border-bottom: 2px solid #4d4d4d;">' . number_format($row->plan_D6) . '%</td>
                                </tr>
                                <br/>
                                <tr style="color:#4d4d4d;">
                                    <td style="font-size: 10px; font-weight: bold;" align="right">Pct. Considered Taxable</td>
                                    <td></td>
                                    <td align="center" style="font-size: 10px; border-bottom: 2px solid #4d4d4d;">' . number_format($row->ss_C73) . '%</td>
                                    <td></td>
                                    <td align="center" style="font-size: 10px; border-bottom: 2px solid #4d4d4d;">' . number_format($row->plan_D7) . '%</td>
                                </tr>
                                <br/>
                               <tr style="color:#4d4d4d;">
                                    <td style="font-size: 10px; font-weight: bold;" align="right">Survivor Benefit</td>
                                    <td></td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td style="font-size: 9px;" align="right">' . $intake_H4 . ' : </td>
                                    <td></td>
                                    <td align="center" style="font-size: 9px; border-bottom: 2px solid #4d4d4d;">' . number_format($row->ss_C74) . '</td>
                                    <td></td>
                                    <td align="center" style="font-size: 9px; border-bottom: 2px solid #4d4d4d;">' . number_format($row->opOutput_C74a) . '</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td style="font-size: 9px;" align="right">' . $intake_K4 . ' : </td>
                                    <td></td>
                                    <td align="center" style="font-size: 9px; border-bottom: 2px solid #4d4d4d;">' . number_format($row->ss_C741) . '</td>
                                    <td></td>
                                    <td align="center" style="font-size: 9px; border-bottom: 2px solid #4d4d4d;">' . number_format($row->opOutput_D741) . '</td>
                                </tr>
                                <br/>
                                <tr style="color:#4d4d4d;">
                                    <td style="font-size: 10px; font-weight: bold;" align="right">Capital Available</td>
                                    <td></td>
                                    <td align="center" style="font-size: 10px; border-bottom: 2px solid #4d4d4d;">$' . number_format($row->intake_H37 + $row->intake_K37) . '</td>
                                    <td></td>
                                    <td align="center" style="font-size: 10px; border-bottom: 2px solid #4d4d4d;">$' . number_format($row->intake_H37 + $row->intake_K37) . '</td>
                                </tr>
                                <br/>
                                <tr style="color:#4d4d4d;">
                                    <td style="font-size: 10px; font-weight: bold;" align="right">Capital Required</td>
                                    <td></td>
                                    <td align="center" style="font-size: 10px; border-bottom: 2px solid #4d4d4d;">$' . number_format($row->ss_C41) . '</td>
                                    <td></td>
                                    <td align="center" style="font-size: 10px; border-bottom: 2px solid #4d4d4d;">$' . number_format($row->opOutput_C47) . '</td>
                                </tr>
                                <br/>
                                <tr style="color:#4d4d4d;">
                                    <td style="font-size: 10px; font-weight: bold;" align="right">Funding Status +/-</td>
                                    <td></td>
                                    <td align="center" style="font-size: 10px; border-bottom: 2px solid #4d4d4d;">$' . number_format(($row->intake_H37 + $row->intake_K37) - $row->ss_C41) . '</td>
                                    <td></td>
                                    <td align="center" style="font-size: 10px;font-weight: bold; border-bottom: 2px solid #4d4d4d;" data-id="need to check">$' . number_format(($row->intake_H37 + $row->intake_K37) - $row->opOutput_C47) . '</td>
                                </tr>
                        </table>
                    </td>
                  </tr>
                  <tr style="color:#4d4d4d;">
                      <td colspan="3" style="font-size: 10px;">&nbsp;</td>
                  </tr>
                  <tr style="color:#4d4d4d;">
                      <td colspan="3" style="font-size: 10px;">&nbsp;</td>
                  </tr>
                  <tr style="color:#4d4d4d;">
                      <td colspan="3" style="font-size: 10px;">&nbsp;</td>
                  </tr>
                  <tr style="font-weight:bold;color:#4d4d4d">
                      <td colspan="3" style="font-size:10px">Disclosure:</td>
                  </tr>
                  <tr style="color:#4d4d4d">
                      <td colspan="3" style="font-size:10px"><i>
                          Social Security Optimization is a registered Trademark of Trusted Resource,
                      LLC. Social Security Optimization is NOT a government agency, nor is it in any way affiliated with the Social
                      Security Administration. Annuities contain features, exclusions and limitations that vary by state. For a
                      full explanation of an annuity please refer to the Certificate of Disclosure for costs and complete details.
                      Guarantees provided by annuities are subject to the financial strength of the issuing insurance company.
                      </i>
                  </td>
                  </tr>
              </table>
          </td>
      </tr>
  </table>';
        $pdf->writeHTML($txt26, true, false, true, false, '');


        ob_end_clean();
        $pdf->Output($pdfPageName . date("Y-m-d h-i-s") . '.pdf', 'I');
    } // END married(). -->


    public function tableDesign($year = "", $value = "", $spouse = "")
    {
        if ($year != '' && $value != '' && $spouse != '') {
            $data = $this->Married_Model->spouseTableDesign($year);
            if (count($data) > 0) {
                $output = "";
                $output .=  '<table width="100%"cellpadding="2">';
                $output .=  '<tr style="color:#4d4d4dFFF;background-color: #e2efda;">
                                <td align="center" style="font-size: 9px;"><strong>FRA</strong></td>
                                <td align="center" style="font-size: 9px;"><strong>Monthly</strong></td>
                                <td align="center" style="font-size: 9px;"><strong>Annual</strong></td>
                            </tr>';
                $i = 1;
                if ($spouse == 'H') {
                    foreach ($data as $key) {
                        $bg = ($i % 2 == 0) ? "background-color: #e2efda;" : "background-color: rgb(255,255,255);";
                        $monthly =  $key->spouse1 * $value;
                        $annual  =  12 * $monthly;
                        $output .=  '<tr style="' . $bg . '">';
                        $output .=  '<td align="center" style="font-size: 9px;">' . $key->age . '</td>';
                        $output .=  '<td align="center" style="font-size: 9px;">$' . number_format($monthly) . '</td>';
                        $output .=  '<td align="center" style="font-size: 9px;">$' . number_format($annual) . '</td>';
                        $output .=  '</tr>';
                        $i++;
                    }
                } else {
                    foreach ($data as $key) {
                        $bg = ($i % 2 == 0) ? "background-color: #e2efda;" : "background-color: rgb(255,255,255);";
                        $monthly =  $key->spouse1 * $value;
                        $annual  =  12 * $monthly;
                        $output .=  '<tr style="' . $bg . '">';
                        $output .=  '<td align="center" style="font-size: 9px;">' . $key->age . '</td>';
                        $output .=  '<td align="center" style="font-size: 9px;">$' . number_format($monthly) . '</td>';
                        $output .=  '<td align="center" style="font-size: 9px;">$' . number_format($annual) . '</td>';
                        $output .=  '</tr>';
                        $i++;
                    }
                }
                $output .=  '</table>';
                return $output;
            }
        }
    }
}
