<?php ?>
<?php
$aincodeGoal = $data->intake_H51;
$bretirementAssets = $data->intake_H37 + $data->intake_K37;
$ccurrentPlanCapital = $data->current_H18;
$doptimizedPlan = $data->opInput_H18;
$ecapitalRequiredtoClos = $data->current_H16 + $data->current_H17;
$faccessCapital = $data->plan_C20 + $data->plan_D20;
$gincomeBucket = $data->opOutput_C47;
$hcapitalrequiredtoClos = $data->opOutput_C26 + $data->opOutput_D26;
$ratioList = explode('/', $data->excess_capital_ratio);
$remainingAmount = $bretirementAssets - $doptimizedPlan;
$fifthDicbucket = ($ratioList[0] / 100) * $remainingAmount;
$sixDicBucket = ($ratioList[1] / 100) * $remainingAmount;
$assetsCap = $bretirementAssets - $ccurrentPlanCapital;
$assetsLi = $bretirementAssets - $doptimizedPlan;
$excessCapitalCurrent = $data->plan_C20;
// print_r(($ratioList[1] / 100) * $assetsCap);exit;
?>
<style type="text/css">
    label
    {
        font-size: 12px;
    }
</style>
<div class="container-fluid">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 text-right">
                    <button type="button" class="btn btn-primary" onclick="downloadPdf()" id="pdfBtn">
                        <i class="fa fa-download" style="padding-top: 6px;"></i> Download PDF
                    </button>
                </div>
                <div class="col-md-12 text-center">
                    <h2>Current Plan vs. Optimized Plan</h2>
                </div>
                <div class="col-md-6 offset-md-3 bg-white py-2">
                    <div class="row">
                        <div class="col-md-6 offset-md-3">
                            <label class="font-weight-light text-center">Annual Income Goal</label>
                            <div class="input-group mb-1">
                                <div class="input-group-prepend">
                                    <span class="input-group-text input-md">$</span>
                                </div>
                                <input type="text" class="form-control input-md" placeholder="" value="<?php echo number_format($aincodeGoal, 0) ?>">
                            </div>
                        </div>
                        <div class="col-md-6 offset-md-3">
                            <label class="font-weight-light text-center">Retirement Assets Available</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text input-md">$</span>
                                </div>
                                <input type="text" value="<?php echo number_format($bretirementAssets, 0) ?>" class="form-control input-md" placeholder="">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="font-weight-light">Current Plan's Capital Requirement</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text input-md">$</span>
                                </div>
                                <input type="text" class="form-control input-md" placeholder="" value="<?php echo number_format($ccurrentPlanCapital, 0) ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="font-weight-light">Optimized Plan's Capital Requirement</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text input-md">$</span>
                                </div>
                                <input type="text" class="form-control input-md" placeholder="" value="<?php echo number_format($doptimizedPlan, 0) ?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 offset-md-3 bg-white py-2">
                    <div class="row">
                        <div class="col-md-6">
                            <label>+/- Ret Assets-Cap Req's</label>
                           <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text input-md">$</span>
                                </div>
                                <input type="text" class="form-control input-md" placeholder="" value="<?php echo (!stristr($assetsCap,'-')?'+':''). number_format($assetsCap,0) ?> ">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>+/- Ret Assets-Cap Req's</label>
                           <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text input-md">$</span>
                                </div>
                                <input type="text" class="form-control input-md" placeholder="" value="<?php echo (!stristr($assetsLi,'-')?'+':'').number_format($assetsLi,0) ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-12 text-center">
                    <h2>Current Tactical Retirement Income Plan</h2>
                </div>
                <div class="col-md-12">
                    <div class="row mt-2">
                        <div class="col-md-4">
                            <div class="block bg-white p-2">
                                <label class="font-weight-light text-center ft-lg">Income Bucket</label><br><br>
                                <div class="row">
                                    <div class="col-md-6"><label class="font-weight-light">Assets Allocated</label></div>
                                    <?php
                                    $asstesAllocated = ($ccurrentPlanCapital * 100) / $bretirementAssets;
                                    
                                    $checkOtherTab = 0;
                                    if ($asstesAllocated >= 100) {
                                        $asstesAllocated = 100;
                                        $amouuntInvested = $bretirementAssets;
                                        $L = ($bretirementAssets * 100) / $ccurrentPlanCapital;
                                        $remainingPercentage = 0;
                                        $remaingGoalAmount = 0;
                                        $remaingAmountTodistribute = 0;
                                        $thirdDicbucket = 0;
                                        $fourthDicBucket = 0;

                                        $checkOtherTab = 1;
                                    } else {
                                        $remainingPercentage = 100 - $asstesAllocated;
                                        $amouuntInvested = $ccurrentPlanCapital;
                                        $remaingGoalAmount = $bretirementAssets - $ccurrentPlanCapital;
                                        $remaingGoalAmount = ($remainingPercentage / 100) * $bretirementAssets;
                                        $remaingAmountTodistribute = ($remainingPercentage / 100) * $remaingGoalAmount;
                                        $thirdDicbucket = ($ratioList[0] / 100) * $remaingGoalAmount;
                                        $fourthDicBucket = ($ratioList[1] / 100) * $remaingGoalAmount;
                                        $L = ($bretirementAssets * 100) / $ccurrentPlanCapital;                                        
                                    }
                                    ?>
                                    <div class="col-md-6">
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend"><input type="text" class="form-control input-md" placeholder="" value="<?php echo number_format($asstesAllocated,0); ?>"><span class="input-group-text input-md">%</span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-1">
                                    <div class="col-md-6"><label class="font-weight-light text-center">Amount Invested</label></div>
                                    <div class="col-md-6">
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text input-md">$</span>
                                            </div>
                                            <input type="text" value="<?php echo number_format($amouuntInvested,0); ?>" class="form-control input-md" placeholder="">
                                        </div>
                                    </div>
                                </div>
                                <div class="row"> 
                                    <div class="col-md-6">
                                         <div id="chartdiv" style="height: 160px"></div>
                                    </div>
                                    
                                        <div class="col-md-6 py-4  text-center">
                                        Income Plan Capital Requirement Achieved : <br> <span style="color: #000;font-weight: bold;"> <?php echo number_format($L,0) ?>% </span>
                                        
                                    </div>
                                </div>  
                                
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="block bg-white p-2">
                                <label class="font-weight-light text-center ft-lg">Discretionary Bucket</label><br><br>
                                <div class="row">
                                    <?php
                                    // $asstesAllocated1 = ($checkOtherTab == 1 ? 0 : $ratioList[0]);
                                    // $amouuntInvested1 = ($checkOtherTab == 1 ? 0 : $thirdDicbucket);
                                    $L1 = ($checkOtherTab == 1?0:$ratioList[0]);
                                    $asstesAllocated1 = $ratioList[0];
                                    $invested1 = ($ratioList[0] / 100) * $excessCapitalCurrent;
                                    $amouuntInvested1 = ($checkOtherTab == 1 ? 0 : $invested1);
                                    // $L1 = $ratioList[0];
                                    ?>
                                    <div class="col-md-6"><label class="font-weight-light">Assets Allocated</label></div>
                                    <div class="col-md-6">
                                    	<div class="input-group-prepend"><input type="text" class="form-control input-md" placeholder="" value="<?php echo $asstesAllocated1 ?>"><span class="input-group-text input-md">%</span></div>

                                    	</div>
                                </div>
                                <div class="row mt-1">
                                    <div class="col-md-6"><label class="font-weight-light text-center">Amount Invested</label></div>
                                    <div class="col-md-6">
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text input-md">$</span>
                                            </div>
                                            <input type="text" class="form-control input-md" placeholder="" value="<?php echo number_format($amouuntInvested1,0) ?> " >
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-1">   
                                    <div class="col-md-6">   
                                        <div id="chartdiv1" style="height: 160px"></div>
                                    </div>
                                     <div class="col-md-6 py-4  text-center">
                                        Capital Available For Discretionary Needs : <br> <span style="color: #000;font-weight: bold;"> $<?php echo number_format($amouuntInvested1,0) ?> </span>
                                        
                                    </div>
                                </div>  
                                
                            </div>
                        </div>
                        <div class="col-md-4">
                            <?php
                            // $asstesAllocated2 = ($checkOtherTab == 1 ? 0 : $ratioList[1]);
                            // $amouuntInvested2 = ($checkOtherTab == 1 ? 0 : $fourthDicBucket);
                            $L2 = ($checkOtherTab == 1 ? 0 : $ratioList[1]);
                            $asstesAllocated2 = $ratioList[1];
                            $invested2 = ($ratioList[1] / 100) * $excessCapitalCurrent;
                            $amouuntInvested2 = ($checkOtherTab == 1 ? 0 : $invested2);
                            // $L2 = $ratioList[1];
                            ?>
                            <div class="block bg-white p-2">
                                <label class="font-weight-light text-center ft-lg">Legacy Bucket</label><br><br>
                                <div class="row">
                                    <div class="col-md-6"><label class="font-weight-light">Assets Allocated</label></div>
                                    <div class="col-md-6">
                                    	<div class="input-group-prepend"><input type="text" value="<?php echo $asstesAllocated2 ?>" class="form-control input-md" placeholder="" ><span class="input-group-text input-md">%</span></div>
                                    	</div>
                                </div>
                                <div class="row mt-1">
                                    <div class="col-md-6"><label class="font-weight-light text-center">Amount Invested</label></div>
                                    <div class="col-md-6">
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text input-md">$</span>
                                            </div>
                                            <input type="text" value="<?php echo number_format($amouuntInvested2, 0) ?>" class="form-control input-md" placeholder="">
                                        </div>
                                    </div>
                                </div>
                               <div class="row mt-1">   
                                    <div class="col-md-6">   
                                        <div id="chartdiv2" style="height: 160px"></div>
                                    </div>
                                     <div class="col-md-6 py-4  text-center">
                                        Capital Available For Legacy Needs : <br> <span style="color: #000;font-weight: bold;"> $<?php echo number_format($amouuntInvested2, 0) ?> </span>
                                        
                                    </div>
                                </div>  
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-12 text-center">
                    <h2>Optimized  Tactical Retirement Income Plan</h2>
                </div>
                <div class="col-md-12">
                    <div class="row mt-2">
                        <div class="col-md-4">
                            <div class="block bg-white p-2">
                                <?php
                                $aList = ($doptimizedPlan * 100) / $bretirementAssets;
                                ?>
                                <label class="font-weight-light text-center ft-lg">Income Bucket</label><br><br>
                                <div class="row">
                                    <div class="col-md-6"><label class="font-weight-light">Assets Allocated</label></div>
                                                                        <div class="col-md-6">
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend"><input type="text" class="form-control input-md" value="<?php echo number_format($aList,0) ?>" placeholder=""><span class="input-group-text input-md">%</span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6"><label class="font-weight-light text-center">Amount Invested*</label></div>
                                    <div class="col-md-6">
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text input-md">$</span>
                                            </div>
                                            <input type="text" class="form-control input-md" placeholder="" value="<?php echo number_format($doptimizedPlan, 0) ?>">
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- <div class="row mt-1">
                                	<div class="col-md-6 offset-md-2">
                                		<div class="row">
		                                    <div class="col-md-6"><label class="font-weight-light">Assets Allocated</label></div>
		                                    <div class="col-md-6">
		                                    	<div class="input-group-prepend"><input type="text" class="form-control input-md" value="<?php echo number_format($aList,0) ?>" placeholder=""><span class="input-group-text input-md">%</span></div>
		                                    	</div>
		                                </div>
                                		<div class="row mt-1">
                                			 <div class="col-md-6"><label class="font-weight-light text-center">Amount Invested*</label></div>
				                                    <div class="col-md-6">
				                                        <div class="input-group mb-3">
				                                            <div class="input-group-prepend">
				                                                <span class="input-group-text input-md">$</span>
				                                            </div>
				                                            <input type="text" class="form-control input-md" placeholder="" value="<?php echo number_format($doptimizedPlan, 0) ?>">
				                                        </div>
				                                    </div>
                                		</div>
                                	</div>                                    
                                </div> -->
                                <div class="row mt-1">
                                    <div class="col-md-4">
                                        <div id="chartdiv4" style="height: 160px"></div>
                                    </div>
                                    <div class="col-md-2 py-4  text-center" style="font-size: 9px;">
                                        Income Plan Capital <br>Requirement Achieved : <span style="color: #000;font-weight: bold;"> <?php echo '100' ?>% </span>
                                        
                                    </div>
                                    <div class="col-md-4">
                                        <div id="chartdiv5" style="height: 160px"></div>
                                    </div>
                                    <!-- <div class="col-md-6">
                                       <div id="chartdiv5" style="height: 100px"></div>
                                       </div> -->
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="block bg-white p-2">
                                <label class="font-weight-light text-center ft-lg">Discretionary Bucket</label><br><br>
                                <div class="row mt-1">
                                    <div class="col-md-6"><label class="font-weight-light">Assets Allocated</label></div>
                                    <div class="col-md-6">
                                    	<div class="input-group-prepend"><input type="text" value="<?php echo $ratioList[0] ?>"  class="form-control input-md"  placeholder=""><span class="input-group-text input-md">%</span></div>
                                    	</div>
                                </div>
                                <div class="row mt-1">
                                    <div class="col-md-6"><label class="font-weight-light text-center">Amount Invested</label></div>
                                    <div class="col-md-6">
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text input-md">$</span>
                                            </div>
                                            <input type="text" class="form-control input-md" placeholder=""value="<?php echo number_format($fifthDicbucket,0) ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-1">   
                                    <div class="col-md-6">   
                                        <div id="chartdiv6" style="height: 160px"></div>
                                    </div>
                                     <div class="col-md-6 py-4 px-0  text-center" style="font-size: 9px;">
                                        Capital Available For <br> Discretionary Needs :  <span style="color: #000;font-weight: bold;"> $<?php echo number_format($fifthDicbucket,0) ?> </span>
                                        
                                    </div>
                                </div>  
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="block bg-white p-2">
                                <label class="font-weight-light text-center ft-lg">Legacy Bucket</label><br><br>
                                <div class="row mt-1">
                                    <div class="col-md-6"><label class="font-weight-light">Assets Allocated</label></div>
                                    <div class="col-md-6">
                                    	<div class="input-group-prepend"><input type="text" class="form-control input-md" value="<?php echo $ratioList[1] ?>" placeholder=""><span class="input-group-text input-md">%</span></div>
                                    	</div>
                                </div>
                                <div class="row mt-1">
                                    <div class="col-md-6"><label class="font-weight-light text-center">Amount Invested</label></div>
                                    <div class="col-md-6">
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text input-md">$</span>
                                            </div>
                                            <input type="text" class="form-control input-md" placeholder="" value="<?php echo number_format($sixDicBucket,0) ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-1">   
                                    <div class="col-md-6">   
                                        <div id="chartdiv7" style="height: 160px"></div>
                                    </div>
                                     <div class="col-md-6 py-4 px-0  text-center" style="font-size: 9px;">
                                        Capital Available For<br> Legacy Needs :  <span style="color: #000;font-weight: bold;"> $<?php echo number_format($sixDicBucket,0) ?> </span>
                                        
                                    </div>
                                </div>  
                                
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 d-flex justify-content-center">
                            <p class="font-weight-bold" style="font-size: 12px;">
                                (*LIBR=$<?php echo number_format($data->opOutput_C26, 0) ?>
                                + Bridge=$<?php echo number_format($data->opOutput_C27, 0) ?>)
                            </p>
                        </div>
                    </div>

                </div>
            </div>
           
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= base_url("assets/js/jquery-3.3.1.js"); ?>"></script>
<script type="text/javascript" src="<?= base_url("assets/js/popper.min.js"); ?>"></script>
<script type="text/javascript" src="<?= base_url("assets/js/bootstrap.min.js"); ?>"></script>
<script type="text/javascript" src="<?= base_url("assets/datepicker/jquery-ui.min.js"); ?>"></script>
<script type="text/javascript" src="<?= base_url("assets/js/jquery.number.min.js"); ?>"></script> 
<script src="https://www.amcharts.com/lib/4/core.js"></script>
<script src="https://www.amcharts.com/lib/4/charts.js"></script>
<script src="https://www.amcharts.com/lib/4/themes/animated.js"></script>
<script type="text/javascript">
    async function downloadPdf() {
        const btn = document.getElementById('pdfBtn');
        const originalText = btn.innerHTML;
        
        // 1. Show loading state
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';
        try {
            // Helper to get image from amCharts 4 instances
            const getImg = async (chartVar) => {
                try {
                    return chartVar ? await chartVar.exporting.getImage("png") : '';
                } catch (e) {
                    console.error("Chart capture failed", e);
                    return '';
                }
            };

            // 2. Prepare the Data Object
            const formData = {
                // Chart Images (Mapping your specific instances)
                'chart_images[chart]':  await getImg(chart),
                'chart_images[chart1]': await getImg(chart1),
                'chart_images[chart2]': await getImg(chart2),
                'chart_images[chart4]': await getImg(chart4),
                'chart_images[chart5]': await getImg(chart5),
                'chart_images[chart6]': await getImg(chart6),
                'chart_images[chart7]': await getImg(chart7),

                // Financial Data from your PHP logic
                'aincodeGoal': '<?= $aincodeGoal ?>',
                'bretirementAssets': '<?= $bretirementAssets ?>',
                'ccurrentPlanCapital': '<?= $ccurrentPlanCapital ?>',
                'doptimizedPlan': '<?= $doptimizedPlan ?>',
                'ecapitalRequiredtoClos': '<?= $ecapitalRequiredtoClos ?>',
                'faccessCapital': '<?= $faccessCapital ?>',
                'gincomeBucket': '<?= $gincomeBucket ?>',
                'hcapitalrequiredtoClos': '<?= $hcapitalrequiredtoClos ?>',
                'fifthDicbucket': '<?= $fifthDicbucket ?>',
                'sixDicBucket': '<?= $sixDicBucket ?>',
                'assetsCap': '<?= $assetsCap ?>',
                'assetsLi': '<?= $assetsLi ?>',
                'L': '<?= $L ?>',
                'L1': '<?= $L1 ?>',
                'L2': '<?= $L2 ?>',
                'asstesAllocated': '<?= $asstesAllocated ?>',
                'asstesAllocated1': '<?= $asstesAllocated1 ?>',
                'asstesAllocated2': '<?= $asstesAllocated2 ?>',
                'amouuntInvested': '<?= $amouuntInvested ?>',
                'amouuntInvested1': '<?= $amouuntInvested1 ?>',
                'amouuntInvested2': '<?= $amouuntInvested2 ?>',
                'libr_val': '<?= $data->opOutput_C26 ?>',
                'bridge_val': '<?= $data->opOutput_C27 ?>',

            };

            // 3. Create and Submit Hidden Form
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= site_url("married/downloadPdf"); ?>',
            form.target = '_blank';

            for (const key in formData) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = formData[key];
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);            
            
        } catch (error) {
            alert("An error occurred while generating the PDF.");
        }finally {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }        
    }
    /**
     * ---------------------------------------
     * This demo was created using amCharts 4.
     * 
     * For more information visit:
     * https://www.amcharts.com/
     * 
     * Documentation is available at:
     * https://www.amcharts.com/docs/v4/
     * ---------------------------------------
     */

// Themes begin
    am4core.useTheme(am4themes_animated);
// Themes end

    var iconPath = "M438.028,177.164c-2.686,20.979-19.951,29.62-20.68,29.983l-0.574,0.252c-4.955,1.961-10.581,2.876-16.738,2.876 c-61.536,0-176.46-90.583-213.124-120.825c-1.46,0.46-2.975,0.775-4.585,0.775c-8.491,0-15.376-6.887-15.376-15.382 c0-8.495,6.89-15.381,15.376-15.381c8.509,0,15.377,6.886,15.377,15.381c0,0.657-0.115,1.289-0.187,1.926 c53.428,43.998,171.536,130.967,212.789,115.418c1.456-0.812,10.048-6.074,11.365-17.382c1.414-11.957-4.81-32.723-39.819-65.251 l-6.947,63.229c-36.779-10.496-102.208-52.044-160.921-98.726c-0.427-17.136-14.414-30.898-31.65-30.898 c-17.489,0-31.673,14.183-31.673,31.683c0,17.5,14.184,31.675,31.673,31.675c0.502,0,0.985-0.049,1.478-0.072 c46.057,37.087,126.675,96.377,186.337,109.656l-24.426,222.183c-0.614,5.586-5.331,9.811-10.957,9.811H62.052 c-5.669,0-10.417-4.306-10.966-9.953L9.773,12.085c-0.307-3.092,0.711-6.17,2.802-8.471C14.665,1.316,17.62,0,20.739,0h360.856 c3.143,0,6.117,1.332,8.208,3.664c2.092,2.336,3.088,5.447,2.741,8.563l-8.47,77.111 C422.997,123.114,441.174,152.666,438.028,177.164z"

    var chart7 = am4core.create("chartdiv7", am4charts.SlicedChart);
    chart7.hiddenState.properties.opacity = 0; // this makes initial fade in effect
    chart7.paddingLeft = 0;
    var valueB = <?php echo 100 - $ratioList[1] ?>;
    var valueA = <?php echo $ratioList[1] ?>;
    chart7.data = [{
            "name": "",
            "value": valueB,
            "disabled": true,
            "color": am4core.color("#6e9334")
        }, {
            "name": "",
            "value": valueA,
            "color": am4core.color("#b3ce4e"),
            "disabled": true
        }];
    var title = chart7.createChild(am4core.Label);
    title.align = "center";

    title.fontWeight = "600";
    title.text = "Growth";

    var series7 = chart7.series.push(new am4charts.PictorialStackedSeries());
    series7.dataFields.value = "value";
    series7.dataFields.category = "name";
    series7.startLocation = 0.3
    series7.endLocation = 0.85

    series7.slicesContainer.background.fill = am4core.color("#6e9334")

    series7.maskSprite.path = iconPath;

   // series7.labelsContainer.width = am4core.percent(100);
    series7.alignLabels = true;
    series7.slices.template.propertyFields.fill = "color";
    series7.slices.template.propertyFields.stroke = "color";
// this makes only A label to be visible
    series7.labels.template.propertyFields.disabled = "disabled";
    series7.ticks.template.propertyFields.disabled = "disabled";


    series7.maskSprite.path = iconPath;
    series7.ticks.template.locationX = 1;
    series7.ticks.template.locationY = 0;

//series7.labelsContainer.width = 100;

    /*chart.legend = new am4charts.Legend();
     chart.legend.position = "top";
     chart.legend.paddingRight = 160;
     chart.legend.paddingBottom = 40;*/
    let marker7 = chart7.legend.markers.template.children.getIndex(0);
            chart7.legend.markers.template.width = 40;
            chart7.legend.markers.template.height = 40;
            marker7.cornerRadius(20, 20, 20, 20);</script>

<script type="text/javascript">
            /**
             * ---------------------------------------
             * This demo was created using amCharts 4.
             * 
             * For more information visit:
             * https://www.amcharts.com/
             * 
             * Documentation is available at:
             * https://www.amcharts.com/docs/v4/
             * ---------------------------------------
             */

// Themes begin
            am4core.useTheme(am4themes_animated);
// Themes end

    var iconPath = "M438.028,177.164c-2.686,20.979-19.951,29.62-20.68,29.983l-0.574,0.252c-4.955,1.961-10.581,2.876-16.738,2.876 c-61.536,0-176.46-90.583-213.124-120.825c-1.46,0.46-2.975,0.775-4.585,0.775c-8.491,0-15.376-6.887-15.376-15.382 c0-8.495,6.89-15.381,15.376-15.381c8.509,0,15.377,6.886,15.377,15.381c0,0.657-0.115,1.289-0.187,1.926 c53.428,43.998,171.536,130.967,212.789,115.418c1.456-0.812,10.048-6.074,11.365-17.382c1.414-11.957-4.81-32.723-39.819-65.251 l-6.947,63.229c-36.779-10.496-102.208-52.044-160.921-98.726c-0.427-17.136-14.414-30.898-31.65-30.898 c-17.489,0-31.673,14.183-31.673,31.683c0,17.5,14.184,31.675,31.673,31.675c0.502,0,0.985-0.049,1.478-0.072 c46.057,37.087,126.675,96.377,186.337,109.656l-24.426,222.183c-0.614,5.586-5.331,9.811-10.957,9.811H62.052 c-5.669,0-10.417-4.306-10.966-9.953L9.773,12.085c-0.307-3.092,0.711-6.17,2.802-8.471C14.665,1.316,17.62,0,20.739,0h360.856 c3.143,0,6.117,1.332,8.208,3.664c2.092,2.336,3.088,5.447,2.741,8.563l-8.47,77.111 C422.997,123.114,441.174,152.666,438.028,177.164z"

    var chart2 = am4core.create("chartdiv2", am4charts.SlicedChart);
    chart2.hiddenState.properties.opacity = 0; // this makes initial fade in effect
    chart2.paddingLeft = 0;
    var valueB = <?php echo 100 - $L2 ?>;
    var valueA = <?php echo $L2 ?>;
    chart2.data = [{
            "name": "B",
            "value": valueB,
            "disabled": true,
            "color": am4core.color("#6e9334")
        }, {
            "name": "",
            "value": valueA,
            "color": am4core.color("#b3ce4e"),
            "disabled": true

        }];

    var series2 = chart2.series.push(new am4charts.PictorialStackedSeries());
    series2.dataFields.value = "value";
    series2.dataFields.category = "name";
    series2.startLocation = 0.3
    series2.endLocation = 0.85

    series2.slicesContainer.background.fill = am4core.color("#6e9334")

    series2.maskSprite.path = iconPath;

   // series2.labelsContainer.width = am4core.percent(100);
    series2.alignLabels = true;
    series2.slices.template.propertyFields.fill = "color";
    series2.slices.template.propertyFields.stroke = "color";



    series2.labels.template.propertyFields.disabled = "disabled";
    series2.ticks.template.propertyFields.disabled = "disabled";


    series2.maskSprite.path = iconPath;
    series2.ticks.template.locationX = 1;
    series2.ticks.template.locationY = 0;

//series2.labelsContainer.width = 100;

    /*chart.legend = new am4charts.Legend();
     chart.legend.position = "top";
     chart.legend.paddingRight = 160;
     chart.legend.paddingBottom = 40;*/
    let marker2 = chart2.legend.markers.template.children.getIndex(0);
            chart2.legend.markers.template.width = 40;
            chart2.legend.markers.template.height = 40;
            marker2.cornerRadius(20, 20, 20, 20);</script>
<script type="text/javascript">
            /**
             * ---------------------------------------
             * This demo was created using amCharts 4.
             * 
             * For more information visit:
             * https://www.amcharts.com/
             * 
             * Documentation is available at:
             * https://www.amcharts.com/docs/v4/
             * ---------------------------------------
             */

            // Themes begin
            am4core.useTheme(am4themes_animated);
    // Themes end

    var iconPath = "M438.028,177.164c-2.686,20.979-19.951,29.62-20.68,29.983l-0.574,0.252c-4.955,1.961-10.581,2.876-16.738,2.876 c-61.536,0-176.46-90.583-213.124-120.825c-1.46,0.46-2.975,0.775-4.585,0.775c-8.491,0-15.376-6.887-15.376-15.382 c0-8.495,6.89-15.381,15.376-15.381c8.509,0,15.377,6.886,15.377,15.381c0,0.657-0.115,1.289-0.187,1.926 c53.428,43.998,171.536,130.967,212.789,115.418c1.456-0.812,10.048-6.074,11.365-17.382c1.414-11.957-4.81-32.723-39.819-65.251 l-6.947,63.229c-36.779-10.496-102.208-52.044-160.921-98.726c-0.427-17.136-14.414-30.898-31.65-30.898 c-17.489,0-31.673,14.183-31.673,31.683c0,17.5,14.184,31.675,31.673,31.675c0.502,0,0.985-0.049,1.478-0.072 c46.057,37.087,126.675,96.377,186.337,109.656l-24.426,222.183c-0.614,5.586-5.331,9.811-10.957,9.811H62.052 c-5.669,0-10.417-4.306-10.966-9.953L9.773,12.085c-0.307-3.092,0.711-6.17,2.802-8.471C14.665,1.316,17.62,0,20.739,0h360.856 c3.143,0,6.117,1.332,8.208,3.664c2.092,2.336,3.088,5.447,2.741,8.563l-8.47,77.111 C422.997,123.114,441.174,152.666,438.028,177.164z"

    var chart = am4core.create("chartdiv", am4charts.SlicedChart);
    chart.hiddenState.properties.opacity = 0; // this makes initial fade in effect
    chart.paddingLeft = 0;
    var valueB = <?php echo ($L == 100 ? 0 : 100 - $L) ?>;
    var valueA = <?php echo $L ?>;

    chart.data = [{
            "name": "B",
            "value": valueB,
            "disabled": true,
            "color": am4core.color("#6e9334"),
        }, {
            "name": "Capital Income Plan Required",
            "value": valueA,
            "color": am4core.color("#b3ce4e"),
            "disabled":true
        }];

    var series = chart.series.push(new am4charts.PictorialStackedSeries());
    series.dataFields.value = "value";
    series.dataFields.category = "name";
    series.startLocation = 0.3
    series.endLocation = 0.85

    series.slicesContainer.background.fill = am4core.color("#6e9334")

    series.maskSprite.path = iconPath;

  //  series.labelsContainer.width = am4core.percent(100);
    series.alignLabels = true;
    series.slices.template.propertyFields.fill = "color";
    series.slices.template.propertyFields.stroke = "color";
    // this makes only A label to be visible
    series.labels.template.propertyFields.disabled = "disabled";
    series.ticks.template.propertyFields.disabled = "disabled";


    series.maskSprite.path = iconPath;
    series.ticks.template.locationX = 1;
    series.ticks.template.locationY = 0;
    //


    /*series.labelsContainer.width = 200;*/
    series.labelsContainer.marginLeft= 0;

    /*chart.legend = new am4charts.Legend();
     chart.legend.position = "top";
     chart.legend.paddingRight = 160;
     chart.legend.paddingBottom = 40;*/
    let marker = chart.legend.markers.template.children.getIndex(0);
            chart.legend.markers.template.width = 40;
            chart.legend.markers.template.height = 40;
            marker.cornerRadius(20, 20, 20, 20);</script>



<script type="text/javascript">
            /**
             * ---------------------------------------
             * This demo was created using amCharts 4.
             * 
             * For more information visit:
             * https://www.amcharts.com/
             * 
             * Documentation is available at:
             * https://www.amcharts.com/docs/v4/
             * ---------------------------------------
             */

            // Themes begin
            am4core.useTheme(am4themes_animated);
    // Themes end

    var iconPath = "M438.028,177.164c-2.686,20.979-19.951,29.62-20.68,29.983l-0.574,0.252c-4.955,1.961-10.581,2.876-16.738,2.876 c-61.536,0-176.46-90.583-213.124-120.825c-1.46,0.46-2.975,0.775-4.585,0.775c-8.491,0-15.376-6.887-15.376-15.382 c0-8.495,6.89-15.381,15.376-15.381c8.509,0,15.377,6.886,15.377,15.381c0,0.657-0.115,1.289-0.187,1.926 c53.428,43.998,171.536,130.967,212.789,115.418c1.456-0.812,10.048-6.074,11.365-17.382c1.414-11.957-4.81-32.723-39.819-65.251 l-6.947,63.229c-36.779-10.496-102.208-52.044-160.921-98.726c-0.427-17.136-14.414-30.898-31.65-30.898 c-17.489,0-31.673,14.183-31.673,31.683c0,17.5,14.184,31.675,31.673,31.675c0.502,0,0.985-0.049,1.478-0.072 c46.057,37.087,126.675,96.377,186.337,109.656l-24.426,222.183c-0.614,5.586-5.331,9.811-10.957,9.811H62.052 c-5.669,0-10.417-4.306-10.966-9.953L9.773,12.085c-0.307-3.092,0.711-6.17,2.802-8.471C14.665,1.316,17.62,0,20.739,0h360.856 c3.143,0,6.117,1.332,8.208,3.664c2.092,2.336,3.088,5.447,2.741,8.563l-8.47,77.111 C422.997,123.114,441.174,152.666,438.028,177.164z"

    var chart4 = am4core.create("chartdiv4", am4charts.SlicedChart);
    chart4.hiddenState.properties.opacity = 0; // this makes initial fade in effect
    chart4.paddingLeft = 0;

    chart4.data = [{
            "name": "B",
            "value": 0,
            "disabled": true,
            "color": am4core.color("#6e9334")
        }, {
            "name": "Plan Capital Required",
            "value": 100,
            "color": am4core.color("#b3ce4e"),
             "disabled": true,
        }];

    var title = chart4.createChild(am4core.Label);
    title.align = "center";
    title.fontSize=11;
    title.fontWeight = "600";
    title.text = "Annuity";



    var series4 = chart4.series.push(new am4charts.PictorialStackedSeries());
    series4.dataFields.value = "value";
    series4.dataFields.category = "name";
    series4.startLocation = 0.3
    series4.endLocation = 0.85

    series4.slicesContainer.background.fill = am4core.color("#6e9334")

    series4.maskSprite.path = iconPath;

   // series4.labelsContainer.width = am4core.percent(100);
    series4.alignLabels = true;
    series4.slices.template.propertyFields.fill = "color";
    series4.slices.template.propertyFields.stroke = "color";
    // this makes only A label to be visible
    series4.labels.template.propertyFields.disabled = "disabled";
    series4.ticks.template.propertyFields.disabled = "disabled";


    series4.maskSprite.path = iconPath;
    series4.ticks.template.locationX = 1;
    series4.ticks.template.locationY = 0;

    //series4.labelsContainer.width = 100;

    /*chart.legend = new am4charts.Legend();
     chart.legend.position = "top";
     chart.legend.paddingRight = 160;
     chart.legend.paddingBottom = 40;*/
    let marker4 = chart4.legend.markers.template.children.getIndex(0);
            chart4.legend.markers.template.width = 40;
            chart4.legend.markers.template.height = 40;
            marker4.cornerRadius(20, 20, 20, 20);</script>
<script type="text/javascript">
            /**
             * ---------------------------------------
             * This demo was created using amCharts 4.
             * 
             * For more information visit:
             * https://www.amcharts.com/
             * 
             * Documentation is available at:
             * https://www.amcharts.com/docs/v4/
             * ---------------------------------------
             */

            // Themes begin
            am4core.useTheme(am4themes_animated);
    // Themes end

    var iconPath = "M438.028,177.164c-2.686,20.979-19.951,29.62-20.68,29.983l-0.574,0.252c-4.955,1.961-10.581,2.876-16.738,2.876 c-61.536,0-176.46-90.583-213.124-120.825c-1.46,0.46-2.975,0.775-4.585,0.775c-8.491,0-15.376-6.887-15.376-15.382 c0-8.495,6.89-15.381,15.376-15.381c8.509,0,15.377,6.886,15.377,15.381c0,0.657-0.115,1.289-0.187,1.926 c53.428,43.998,171.536,130.967,212.789,115.418c1.456-0.812,10.048-6.074,11.365-17.382c1.414-11.957-4.81-32.723-39.819-65.251 l-6.947,63.229c-36.779-10.496-102.208-52.044-160.921-98.726c-0.427-17.136-14.414-30.898-31.65-30.898 c-17.489,0-31.673,14.183-31.673,31.683c0,17.5,14.184,31.675,31.673,31.675c0.502,0,0.985-0.049,1.478-0.072 c46.057,37.087,126.675,96.377,186.337,109.656l-24.426,222.183c-0.614,5.586-5.331,9.811-10.957,9.811H62.052 c-5.669,0-10.417-4.306-10.966-9.953L9.773,12.085c-0.307-3.092,0.711-6.17,2.802-8.471C14.665,1.316,17.62,0,20.739,0h360.856 c3.143,0,6.117,1.332,8.208,3.664c2.092,2.336,3.088,5.447,2.741,8.563l-8.47,77.111 C422.997,123.114,441.174,152.666,438.028,177.164z"

    var chart5 = am4core.create("chartdiv5", am4charts.SlicedChart);
    chart5.hiddenState.properties.opacity = 0; // this makes initial fade in effect
    chart5.paddingLeft = 0;

    chart5.data = [{
            "name": "B",
            "value": 0,
            "disabled": true,
            "color": am4core.color("#6e9334")
        }, {
            "name": "Plan Capital Required",
            "value": 100,
            "color": am4core.color("#b3ce4e"),
             "disabled": true,
        }];


    var title = chart5.createChild(am4core.Label);
    title.align = "center";
    title.fontSize=11;
    title.fontWeight = "600";
    title.text = "Bridge Capital";

    var series5 = chart5.series.push(new am4charts.PictorialStackedSeries());
    series5.dataFields.value = "value";
    series5.dataFields.category = "name";
    series5.startLocation = 0.3
    series5.endLocation = 0.85

    series5.slicesContainer.background.fill = am4core.color("#6e9334")

    series5.maskSprite.path = iconPath;

   // series5.labelsContainer.width = am4core.percent(100);
    series5.alignLabels = true;
    series5.slices.template.propertyFields.fill = "color";
    series5.slices.template.propertyFields.stroke = "color";
    // this makes only A label to be visible
    series5.labels.template.propertyFields.disabled = "disabled";
    series5.ticks.template.propertyFields.disabled = "disabled";


    series5.maskSprite.path = iconPath;
    series5.ticks.template.locationX = 1;
    series5.ticks.template.locationY = 0;

    //series5.labelsContainer.width = 100;

    /*chart.legend = new am4charts.Legend();
     chart.legend.position = "top";
     chart.legend.paddingRight = 160;
     chart.legend.paddingBottom = 40;*/
    let marker5 = chart5.legend.markers.template.children.getIndex(0);
            chart5.legend.markers.template.width = 40;
            chart5.legend.markers.template.height = 40;
            marker5.cornerRadius(20, 20, 20, 20);</script>
<script type="text/javascript">
            /**
             * ---------------------------------------
             * This demo was created using amCharts 4.
             * 
             * For more information visit:
             * https://www.amcharts.com/
             * 
             * Documentation is available at:
             * https://www.amcharts.com/docs/v4/
             * ---------------------------------------
             */

            // Themes begin
            am4core.useTheme(am4themes_animated);
    // Themes end

    var iconPath = "M438.028,177.164c-2.686,20.979-19.951,29.62-20.68,29.983l-0.574,0.252c-4.955,1.961-10.581,2.876-16.738,2.876 c-61.536,0-176.46-90.583-213.124-120.825c-1.46,0.46-2.975,0.775-4.585,0.775c-8.491,0-15.376-6.887-15.376-15.382 c0-8.495,6.89-15.381,15.376-15.381c8.509,0,15.377,6.886,15.377,15.381c0,0.657-0.115,1.289-0.187,1.926 c53.428,43.998,171.536,130.967,212.789,115.418c1.456-0.812,10.048-6.074,11.365-17.382c1.414-11.957-4.81-32.723-39.819-65.251 l-6.947,63.229c-36.779-10.496-102.208-52.044-160.921-98.726c-0.427-17.136-14.414-30.898-31.65-30.898 c-17.489,0-31.673,14.183-31.673,31.683c0,17.5,14.184,31.675,31.673,31.675c0.502,0,0.985-0.049,1.478-0.072 c46.057,37.087,126.675,96.377,186.337,109.656l-24.426,222.183c-0.614,5.586-5.331,9.811-10.957,9.811H62.052 c-5.669,0-10.417-4.306-10.966-9.953L9.773,12.085c-0.307-3.092,0.711-6.17,2.802-8.471C14.665,1.316,17.62,0,20.739,0h360.856 c3.143,0,6.117,1.332,8.208,3.664c2.092,2.336,3.088,5.447,2.741,8.563l-8.47,77.111 C422.997,123.114,441.174,152.666,438.028,177.164z"

    var chart6 = am4core.create("chartdiv6", am4charts.SlicedChart);
    chart6.hiddenState.properties.opacity = 0; // this makes initial fade in effect
    chart6.paddingLeft = 0;
     var valueB = <?php echo (100 - $ratioList[0]) ?>;
    var valueA = <?php echo $ratioList[0] ?>;
    chart6.data = [{
            "name": "",
            "value": valueB,
            "disabled": true,
            "color": am4core.color("#6e9334")
        }, {
            "name": "",
            "value": valueA,
            "color": am4core.color("#b3ce4e"),
            "disabled": true

        }];

    var title = chart6.createChild(am4core.Label);
    title.align = "center";

    title.fontWeight = "600";
    title.text = "Cash";

    var series6 = chart6.series.push(new am4charts.PictorialStackedSeries());
    series6.dataFields.value = "value";
    series6.dataFields.category = "name";
    series6.startLocation = 0.3
    series6.endLocation = 0.85

   

    series6.slicesContainer.background.fill = am4core.color("#6e9334")

    series6.maskSprite.path = iconPath;
     series6.slices.template.tooltipText = "";
     series6.labels=false;
   // series6.labelsContainer.width = am4core.percent(100);
    series6.Labels =false;
    series6.slices.template.propertyFields.fill = "color";
    series6.slices.template.propertyFields.stroke = "color";
    // this makes only A label to be visible
    series6.labels.template.propertyFields.disabled = "disabled";
    series6.ticks.template.propertyFields.disabled = "disabled";


    series6.maskSprite.path = iconPath;
    series6.ticks.template.locationX = 1;
    series6.ticks.template.locationY = 0;

    //series6.labelsContainer.width = 100;

    /*chart.legend = new am4charts.Legend();
     chart.legend.position = "top";
     chart.legend.paddingRight = 660;
     chart.legend.paddingBottom = 40;*/
    let marker6 = chart6.legend.markers.template.children.getIndex(0);
            chart6.legend.markers.template.width = 40;
            chart6.legend.markers.template.height = 40;
            marker6.cornerRadius(20, 20, 20, 20);</script>
<script type="text/javascript">
            /**
             * ---------------------------------------
             * This demo was created using amCharts 4.
             * 
             * For more information visit:
             * https://www.amcharts.com/
             * 
             * Documentation is available at:
             * https://www.amcharts.com/docs/v4/
             * ---------------------------------------
             */

            // Themes begin
            am4core.useTheme(am4themes_animated);
    // Themes end

    var iconPath = "M438.028,177.164c-2.686,20.979-19.951,29.62-20.68,29.983l-0.574,0.252c-4.955,1.961-10.581,2.876-16.738,2.876 c-61.536,0-176.46-90.583-213.124-120.825c-1.46,0.46-2.975,0.775-4.585,0.775c-8.491,0-15.376-6.887-15.376-15.382 c0-8.495,6.89-15.381,15.376-15.381c8.509,0,15.377,6.886,15.377,15.381c0,0.657-0.115,1.289-0.187,1.926 c53.428,43.998,171.536,130.967,212.789,115.418c1.456-0.812,10.048-6.074,11.365-17.382c1.414-11.957-4.81-32.723-39.819-65.251 l-6.947,63.229c-36.779-10.496-102.208-52.044-160.921-98.726c-0.427-17.136-14.414-30.898-31.65-30.898 c-17.489,0-31.673,14.183-31.673,31.683c0,17.5,14.184,31.675,31.673,31.675c0.502,0,0.985-0.049,1.478-0.072 c46.057,37.087,126.675,96.377,186.337,109.656l-24.426,222.183c-0.614,5.586-5.331,9.811-10.957,9.811H62.052 c-5.669,0-10.417-4.306-10.966-9.953L9.773,12.085c-0.307-3.092,0.711-6.17,2.802-8.471C14.665,1.316,17.62,0,20.739,0h360.856 c3.143,0,6.117,1.332,8.208,3.664c2.092,2.336,3.088,5.447,2.741,8.563l-8.47,77.111 C422.997,123.114,441.174,152.666,438.028,177.164z"

    var chart1 = am4core.create("chartdiv1", am4charts.SlicedChart);
    chart1.hiddenState.properties.opacity = 0; // this makes initial fade in effect
    chart1.paddingLeft = 0;
    var valueB = <?php echo 100 - $L1 ?>;
    var valueA = <?php echo $L1 ?>;
    chart1.data = [{
            "name": "B",
            "value": valueB,
            "disabled": true,
            "color": am4core.color("#6e9334")
        }, {
            "name": "",
            "value": valueA,
            "color": am4core.color("#b3ce4e"),
            "disabled": true
        }];

    var series1 = chart1.series.push(new am4charts.PictorialStackedSeries());
    series1.dataFields.value = "value";
    series1.dataFields.category = "name";
    series1.startLocation = 0.3
    series1.endLocation = 0.85

    series1.slicesContainer.background.fill = am4core.color("#6e9334")

    series1.maskSprite.path = iconPath;

   // series1.labelsContainer.width = am4core.percent(100);
    series1.alignLabels = true;
    series1.slices.template.propertyFields.fill = "color";
    series1.slices.template.propertyFields.stroke = "color";
    // this makes only A label to be visible
    series1.labels.template.propertyFields.disabled = "disabled";
    series1.ticks.template.propertyFields.disabled = "disabled";


    series1.maskSprite.path = iconPath;
    series1.ticks.template.locationX = 1;
    series1.ticks.template.locationY = 0;

    //series1.labelsContainer.width = 100;

    /*chart.legend = new am4charts.Legend();
     chart.legend.position = "top";
     chart.legend.paddingRight = 160;
     chart.legend.paddingBottom = 40;*/
    let marker1 = chart1.legend.markers.template.children.getIndex(0);
            chart1.legend.markers.template.width = 40;
            chart1.legend.markers.template.height = 40;
            marker1.cornerRadius(20, 20, 20, 20);</script>


<script type="text/javascript" src="<?= base_url("assets/js/amcharts.js"); ?>"></script> 
<script type="text/javascript" src="<?= base_url("assets/js/serial.js"); ?>"></script> 
<script type="text/javascript" src="<?= base_url("custom-js/custom.js"); ?>"></script>
<?php require_once('calculation.php'); ?>
</body>
</html>