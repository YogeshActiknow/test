<?php error_reporting(E_ALL & ~E_NOTICE);  ?>
<div class="container-fluid">
    <div class="content">
        <div class="container-fluid">

            <form method="post" id="enrollmentMarriedForm">
                <!-- <span id="intakeMarriedError"></span> -->
                <div id="myTabContent" class="tab-content skin-white p-2">
                    <div class="tab-pane fade show active" id="IntakeData">
                        <div class="container tab-padding-left-right">
                            <h4 class="font-weight-bolder text-center p-4">INTAKE DATA</h4><br />
                            <!-- <h4 class="font-weight-bolder text-center p-4">INTAKE <span class="text-danger">DATA</span></h4><br /> -->
                            <div class="form-group row font-weight-bolder ss_head">
                                <label class="col-md-6 text-upper">Client Information</label>
                                <label class="col-md-3 text-center">Spouse 1</label>
                                <label class="col-md-3 text-center">Spouse 2</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Client Name</label>
                                <input type="hidden" name="data[profile]" id="profile">
                                <input type="hidden" name="data[ss_C24]" id="ss_C24">
                                <input type="hidden" name="data[ss_C23]" id="ss_C23">
                                <input type="hidden" name="data[ss_D24]" id="ss_D24">
                                <input type="hidden" name="data[ss_D23]" id="ss_D23">
                                <input type="hidden" name="data[opOutput_C30]" id="opOutput_C30">
                                <input type="hidden" name="data[opOutput_C29]" id="opOutput_C29">
                                <input type="hidden" name="data[type]" id="type">
                                <input type="hidden" name="data[id]" id="id" class="form-control form-control-sm">

                                <input type="hidden" name="data[disclosures_project_income_current]" id="disclosures_project_income_current">
                                <input type="hidden" name="data[disclosures_project_income_alter]" id="disclosures_project_income_alter">
                                <input type="hidden" name="data[disclosures_project_income_optimized]" id="disclosures_project_income_optimized">
                                <input type="hidden" name="data[disclosures_social_current]" id="disclosures_social_current">
                                <input type="hidden" name="data[disclosures_social_alter]" id="disclosures_social_alter">
                                <input type="hidden" name="data[disclosures_social_optimized]" id="disclosures_social_optimized">


                                <input type="hidden" name="data[current_projected_income_tax]" id="current_projected_income_tax">
                                <input type="hidden" name="data[alter_projected_income_tax]" id="alter_projected_income_tax">
                                <input type="hidden" name="data[optimized_projected_income_tax]" id="optimized_projected_income_tax">

                                <div class="col-md-3">
                                    <input type="text" name="data[intake_H4]" id="intake_H4" class="form-control form-control-sm text-center">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="data[intake_K4]" id="intake_K4" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">DOB (yyyy-mm-dd)</label>
                                <div class="col-md-3">
                                    <input type="text" name="data[intake_H5]" id="intake_H5" class="form-control form-control-sm text-center">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="data[intake_K5]" id="intake_K5" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">State</label>
                                <div class="col-md-6">
                                    <input type="hidden" name="data[state_name]" id="state_name" class="form-control form-control-sm">
                                    <select name="data[state]" id="state" class="select-arrow form-control form-control-sm">
                                        <option value="">Select State</option>
                                        <option value="AL">Alabama</option>
                                        <option value="AK">Alaska</option>
                                        <option value="AZ">Arizona</option>
                                        <option value="AR">Arkansas</option>
                                        <option value="CA">California</option>
                                        <option value="CO">Colorado</option>
                                        <option value="CT">Connecticut</option>
                                        <option value="DE">Delaware</option>
                                        <option value="FL">Florida</option>
                                        <option value="GA">Georgia</option>
                                        <option value="HI">Hawaii</option>
                                        <option value="ID">Idaho</option>
                                        <option value="IL">Illinois</option>
                                        <option value="IN">Indiana</option>
                                        <option value="IA">Iowa</option>
                                        <option value="KS">Kansas</option>
                                        <option value="KY">Kentucky</option>
                                        <option value="LA">Louisiana</option>
                                        <option value="ME">Maine</option>
                                        <option value="MD">Maryland</option>
                                        <option value="MA">Massachusetts</option>
                                        <option value="MI">Michigan</option>
                                        <option value="MN">Minnesota</option>
                                        <option value="MS">Mississippi</option>
                                        <option value="MO">Missouri</option>
                                        <option value="MT">Montana</option>
                                        <option value="NE">Nebraska</option>
                                        <option value="NV">Nevada</option>
                                        <option value="NH">New Hampshire</option>
                                        <option value="NJ">New Jersey</option>
                                        <option value="NM">New Mexico</option>
                                        <option value="NY">New York</option>
                                        <option value="NC">North Carolina</option>
                                        <option value="ND">North Dakota</option>
                                        <option value="OH">Ohio</option>
                                        <option value="OK">Oklahoma</option>
                                        <option value="OR">Oregon</option>
                                        <option value="PA">Pennsylvania</option>
                                        <option value="RI">Rhode Island</option>
                                        <option value="SC">South Carolina</option>
                                        <option value="SD">South Dakota</option>
                                        <option value="TN">Tennessee</option>
                                        <option value="TX">Texas</option>
                                        <option value="UT">Utah</option>
                                        <option value="VT">Vermont</option>
                                        <option value="VA">Virginia</option>
                                        <option value="WA">Washington</option>
                                        <option value="DC">Washington DC</option>
                                        <option value="WV">West Virginia</option>
                                        <option value="WI">Wisconsin</option>
                                        <option value="WY">Wyoming</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Current Age (CA)</label>
                                <div class="col-md-3">
                                    <input type="text" name="intake_show_H6" id="intake_show_H6" class="form-control form-control-sm text-center" readonly>
                                    <input type="hidden" name="data[intake_H6]" id="intake_H6">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="intake_show_K6" id="intake_show_K6" class="form-control form-control-sm text-center" readonly>
                                    <input type="hidden" name="data[intake_K6]" id="intake_K6">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Projected Annual Earned Income Between CA and DRA</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[intake_H7]" id="intake_H7" class="form-control form-control-sm number">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[intake_K7]" id="intake_K7" class="form-control form-control-sm number">
                                    </div>
                                </div>
                            </div>
                            <div id="">
                                <div class="form-group row">
                                    <label class="col-md-6">Currently Receiving Social Security Benefits<span class="showHideWITHAutomaticCOLA d-none">, if any</span></label>
                                    <div class="col-md-3">
                                        <select name="data[intake_H8]" id="intake_H8" class="select-arrow form-control form-control-sm showHideWITHAutomaticCOLA">
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <select name="data[intake_K8]" id="intake_K8" class="select-arrow form-control form-control-sm">
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6"><span class="showHideWITHAutomaticCOLA">If Yes, </span>Age Income Begins/Began</label>
                                    <div class="col-md-3">
                                        <input type="text" name="data[intake_H9]" id="intake_H9" class="form-control form-control-sm text-center showHideWITHAutomaticCOLA">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="data[intake_K9]" id="intake_K9" class="form-control form-control-sm text-center">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Benefit Amount</label>
                                    <div class="col-md-3">
                                        <div class="input-group showHideWITHAutomaticCOLA postition-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[intake_H10]" id="intake_H10" class="form-control form-control-sm number">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[intake_K10]" id="intake_K10" class="form-control form-control-sm number">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6"><span id="showHide_intake_H11_text">If No, </span>Primary Insurance Amount (PIA - Monthly)</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[intake_H11]" id="intake_H11" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative" id="showHide_intake_K11">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[intake_K11]" id="intake_K11" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <div class="form-group row">
                                <label class="col-md-6">Social Security Benefits (Monthly)</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="intake_show_H13" id="intake_show_H13" class="form-control form-control-sm number" readonly>
                                        <input type="hidden" name="data[intake_H13]" id="intake_H13">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="intake_show_K13" id="intake_show_K13" class="form-control form-control-sm number" readonly>
                                        <input type="hidden" name="data[intake_K13]" id="intake_K13">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <input type="hidden" name="intake_show_H14" id="intake_show_H14" class="form-control form-control-sm number" readonly>
                                <input type="hidden" name="data[intake_H14]" id="intake_H14">
                                <input type="hidden" name="intake_show_K14" id="intake_show_K14" class="form-control form-control-sm number" readonly>
                                <input type="hidden" name="data[intake_K14]" id="intake_K14">
                                <!-- <label class="col-md-6">Windfall Elimination Provision (WEP) Adjusted PIA</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">

                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="intake_show_H14" id="intake_show_H14" class="form-control form-control-sm number" readonly>
                                        <input type="hidden" name="data[intake_H14]" id="intake_H14">
                                    </div>
                                </div>  -->

                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Spousal Benefits, if any (Monthly)</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="intake_show_H15" id="intake_show_H15" class="form-control form-control-sm number" readonly>
                                        <input type="hidden" name="data[intake_H15]" id="intake_H15">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="intake_show_K15" id="intake_show_K15" class="form-control form-control-sm number" readonly>
                                        <input type="hidden" name="data[intake_K15]" id="intake_K15">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Full Retirement Age (FRA)</label>
                                <div class="col-md-3">
                                    <input type="text" name="data[intake_H16]" id="intake_H16" class="form-control form-control-sm text-center" readonly>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="data[intake_K16]" id="intake_K16" class="form-control form-control-sm text-center" readonly>
                                </div>
                            </div>
                            <hr />
                            <div class="form-group row">
                                <label class="col-md-6">Desired Retirement Age (DRA)</label>
                                <div class="col-md-3">
                                    <select name="data[intake_H18]" id="intake_H18" class="select-arrow form-control form-control-sm">
                                        <option value=""></option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="data[intake_K18]" id="intake_K18" class="select-arrow form-control form-control-sm">
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Current Age you Intend to Take Social Security Benefits</label>
                                <div class="col-md-3">
                                    <select name="data[intake_H19]" id="intake_H19" class="select-arrow form-control form-control-sm">
                                        <option value=""></option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="data[intake_K19]" id="intake_K19" class="select-arrow form-control form-control-sm">
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Alternative Age to Take Social Security Benefits</label>
                                <div class="col-md-3">
                                    <select name="data[intake_H20]" id="intake_H20" class="select-arrow form-control form-control-sm">
                                        <option value=""></option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="data[intake_K20]" id="intake_K20" class="select-arrow form-control form-control-sm">
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Optimum Age to Take Social Security Benefits</label>
                                <div class="col-md-3">
                                    <select name="data[intake_H21]" id="intake_H21" class="select-arrow form-control form-control-sm">
                                        <option value=""></option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="data[intake_K21]" id="intake_K21" class="select-arrow form-control form-control-sm">
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                            <hr />
                            <!--<div class="form-group row">
                                <label class="col-md-6 showHide_1954">Do You Intend to File a Restricted Application</label>
                                <div class="col-md-3">
                                    <select name="data[intake_H23]" id="intake_H23" class="select-arrow form-control form-control-sm" disabled>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="data[intake_K23]" id="intake_K23" class="select-arrow form-control form-control-sm" disabled>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>
                            </div> -->
                            <!-- <div class="form-group row">
                                <label class="col-md-6 showHide_1954">If Yes, at what age?</label>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <input type="text" name="data[intake_H25]" id="intake_H25" class="form-control form-control-sm text-center" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <input type="text" name="data[intake_K25]" id="intake_K25" class="form-control form-control-sm text-center" disabled>
                                    </div>
                                </div>
                            </div> -->
                            <div id="">
                                <div class="form-group row">
                                    <label class="col-md-6">Do you Have a Pension (Y/N)?</label>
                                    <div class="col-md-3">
                                        <select name="data[intake_H26]" id="intake_H26" class="select-arrow form-control form-control-sm">
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <select name="data[intake_K26]" id="intake_K26" class="select-arrow form-control form-control-sm">
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Monthly Pension Amount</label>
                                    <div class="col-md-3">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[intake_H27]" id="intake_H27" class="form-control form-control-sm number">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[intake_K27]" id="intake_K27" class="form-control form-control-sm number">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Age Income Begins/Began</label>
                                    <div class="col-md-3">
                                        <input type="text" name="data[intake_H28]" id="intake_H28" class="form-control form-control-sm text-center">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="data[intake_K28]" id="intake_K28" class="form-control form-control-sm text-center">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Monthly Survivor Benefit, if any</label>
                                    <div class="col-md-3">
                                        <div class="input-group position-relative">
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[monthly_benefit_spouse_one]" id="monthly_benefit_spouse_one" class="form-control form-control-sm number">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group position-relative">
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[monthly_benefit_spouse_two]" id="monthly_benefit_spouse_two" class="form-control form-control-sm number">
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="intake_H29" id="intake_H29" class="form-control form-control-sm number" readonly>
                                <input type="hidden" name="data[intake_K29]" id="intake_K29">
                                <input type="hidden" name="data[intake_H30]" id="intake_H30">
                                <input type="hidden" name="data[intake_K30]" id="intake_K30">
                                <input type="hidden" name="intake_show_H31" id="intake_show_H31" class="form-control form-control-sm number" readonly>
                                <input type="hidden" name="data[intake_H31]" id="intake_H31">
                                <input type="hidden" name="intake_show_K31" id="intake_show_K31" class="form-control form-control-sm number" readonly>
                                <input type="hidden" name="data[intake_K31]" id="intake_K31">
                                <input type="hidden" id="ssbIntendedAgeClient1">
                                <input type="hidden" id="ssbIntendedAgeClient2">
                                <input type="hidden" id="intake_H15_v1">
                                <input type="hidden" id="intake_K15_v1">


                            </div>
                            <span id="showHide_1954_HR">
                                <hr />
                            </span>
                            <hr />
                            <div class="form-group row">
                                <label class="col-md-6">Other Guaranteed Income Amount (Monthly), if any</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[intake_H33]" id="intake_H33" class="form-control form-control-sm number">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[intake_K33]" id="intake_K33" class="form-control form-control-sm number">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Age Income Begins/Began</label>
                                <div class="col-md-3">
                                    <input type="text" name="data[intake_H34]" id="intake_H34" class="form-control form-control-sm text-center">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="data[intake_K34]" id="intake_K34" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Uncountable Income Amount (Monthly), if any*</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[intake_H35]" id="intake_H35" class="form-control form-control-sm number">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[intake_K35]" id="intake_K35" class="form-control form-control-sm number">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Age Income Begins/Began</label>
                                <div class="col-md-3">
                                    <input type="text" name="data[intake_H36]" id="intake_H36" class="form-control form-control-sm text-center">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="data[intake_K36]" id="intake_K36" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Tax-Exempt Interest Income Amount (Monthly), if any</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[intake_H35tax]" id="intake_H35tax" class="form-control form-control-sm number">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[intake_K35tax]" id="intake_K35tax" class="form-control form-control-sm number">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Age Income Begins/Began</label>
                                <div class="col-md-3">
                                    <input type="text" name="data[intake_H36age]" id="intake_H36age" class="form-control form-control-sm text-center">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="data[intake_K36age]" id="intake_K36age" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Retirement Capital Available</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[intake_H37]" id="intake_H37" value="" class="form-control form-control-sm number">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[intake_K37]" id="intake_K37" class="form-control form-control-sm number">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Percentage of Retirement Capital in Traditional vs Roth Accounts </label>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <!--  <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">%</span>
                                        <select name="data[intake_H38]" id="intake_H38" class="select-arrow form-control form-control-sm">
                                            <?php
                                            $columns = 100;
                                            for ($k = 0; $k < 101; $k++) {
                                            ?>
                                                <option value="<?php echo $columns - $k; ?>/<?php echo $k ?>"><?php echo $columns - $k; ?>% / <?php echo $k ?>%</option>
                                            <?php } ?>

                                        </select>

                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">%</span>
                                        <select name="data[intake_K38]" id="intake_K38" class="select-arrow form-control form-control-sm">
                                            <?php
                                            $columns = 100;
                                            for ($k = 0; $k < 101; $k++) {
                                            ?>
                                                <option value="<?php echo $columns - $k; ?>/<?php echo $k ?>"><?php echo $columns - $k; ?>% / <?php echo $k ?>%</option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Traditional vs Roth</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <!-- <span class="dollar-sign">$</span> -->
                                        <input type="text" name="data[intake_H38t]" id="intake_H38t" class="text-center form-control form-control-sm">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <!-- <span class="dollar-sign">$</span> -->
                                        <input type="text" name="data[intake_K38t]" id="intake_K38t" class="text-center form-control form-control-sm">
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <div class="form-group row">
                                <label class="col-md-6">Household Annual Pre-Tax Retirement Income Goal</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[intake_H39]" id="intake_H39" class="form-control form-control-sm number">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Household Annual Pre-Tax Survivor Income Goal</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_goal]" id="income_goal" class="income_goal form-control form-control-sm number">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Assumed Rate of Return on Excess Capital (Current Scenario)</label>
                                <div class="col-md-6">
                                    <span class="dollar-sign">%</span>
                                    <select name="data[intake_H40]" id="intake_H40" class="select-arrow form-control form-control-sm">
                                        <option value="1.0">1.0 %</option>
                                        <option value="1.5">1.5 %</option>
                                        <option value="2.0">2.0 %</option>
                                        <option value="2.5">2.5 %</option>
                                        <option value="3.0">3.0 %</option>
                                        <option value="3.5">3.5 %</option>
                                        <option value="4.0">4.0 %</option>
                                        <option value="4.5">4.5 %</option>
                                        <option value="5.0">5.0 %</option>
                                        <option value="6.0">6.0 %</option>
                                        <option value="7.0">7.0 %</option>
                                        <option value="8.0">8.0 %</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Assumed Rate of Return on Excess Capital (Alternative Scenario)</label>
                                <div class="col-md-6">
                                    <span class="dollar-sign">%</span>
                                    <select name="data[intake_H40a]" id="intake_H40a" class="select-arrow form-control form-control-sm">
                                        <option value="1.0">1.0 %</option>
                                        <option value="1.5">1.5 %</option>
                                        <option value="2.0">2.0 %</option>
                                        <option value="2.5">2.5 %</option>
                                        <option value="3.0">3.0 %</option>
                                        <option value="3.5">3.5 %</option>
                                        <option value="4.0">4.0 %</option>
                                        <option value="4.5">4.5 %</option>
                                        <option value="5.0">5.0 %</option>
                                        <option value="5.5">5.5 %</option>
                                        <option value="6.0">6.0 %</option>
                                        <option value="6.5">6.5 %</option>
                                        <option value="7.0">7.0 %</option>
                                        <option value="7.5">7.5 %</option>
                                        <option value="8.0">8.0 %</option>
                                        <option value="8.5">8.5 %</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Assumed Rate of Return on Excess Capital (Optimized Scenario)</label>
                                <div class="col-md-6">
                                    <span class="dollar-sign">%</span>
                                    <select name="data[intake_H40b]" id="intake_H40b" class="select-arrow form-control form-control-sm">
                                        <option value="1.0">1.0 %</option>
                                        <option value="1.5">1.5 %</option>
                                        <option value="2.0">2.0 %</option>
                                        <option value="2.5">2.5 %</option>
                                        <option value="3.0">3.0 %</option>
                                        <option value="3.5">3.5 %</option>
                                        <option value="4.0">4.0 %</option>
                                        <option value="4.5">4.5 %</option>
                                        <option value="5.0">5.0 %</option>
                                        <option value="6.0">6.0 %</option>
                                        <option value="7.0">7.0 %</option>
                                        <option value="8.0">8.0 %</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Assumed Annual Fee</label>
                                <div class="col-md-6">
                                    <span class="dollar-sign">%</span>
                                    <select name="data[annual_fee]" id="annual_fee" class="select-arrow form-control form-control-sm">
                                        <option value="0.25">0.25 %</option>
                                        <option value="0.50">0.50 %</option>
                                        <option value="0.75">0.75 %</option>
                                        <option value="1.00">1.00 %</option>
                                        <option value="1.25">1.25 %</option>
                                        <option value="1.50">1.50 %</option>
                                        <option value="1.75">1.75 %</option>
                                        <option value="2.00">2.00 %</option>

                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6"> Excess Capital Discretionary and Legacy Ratio </label>
                                <div class="col-md-6">
                                    <select name="data[excess_capital_ratio]" id="excess_capital_ratio" class="select-arrow form-control form-control-sm">
                                        <option value="20/80">20/80</option>
                                        <option value="30/70">30/70</option>
                                        <option value="40/60">40/60</option>
                                        <option value="50/50">50/50</option>
                                        <option value="60/40">60/40</option>
                                        <option value="70/30">70/30</option>
                                        <option value="70/30">80/20</option>

                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Portfolio Construct</label>
                                <div class="col-md-6">
                                    <select name="data[intake_H41]" id="intake_H41" class="select-arrow form-control form-control-sm">
                                        <option value="1">20/80</option>
                                        <option value="2">40/60</option>
                                        <option value="3">60/40</option>
                                        <option value="4">80/20</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Retirement Period</label>
                                <div class="col-md-6">
                                    <select name="data[intake_H42]" id="intake_H42" class="select-arrow form-control form-control-sm">
                                        <option value="1">15</option>
                                        <option value="2">20</option>
                                        <option value="3">25</option>
                                        <option value="4">30</option>
                                        <option value="5">35</option>
                                        <option value="6">40</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Probability of Success</label>
                                <div class="col-md-6">
                                    <span class="dollar-sign">%</span>
                                    <select name="data[intake_H43]" id="intake_H43" class="select-arrow form-control form-control-sm">
                                        <option value="1">99 %</option>
                                        <option value="2">95 %</option>
                                        <option value="3">90 %</option>
                                        <option value="4">80 %</option>
                                        <option value="5">50 %</option>
                                    </select>
                                </div>
                            </div>
                            <!--<div class="form-group row">
                                <label class="col-md-6">Safe Withdrawal Rate</label>
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div>
                                         <input type="text" name="data[intake_H43s]" id="intake_H43s" class="form-control form-control-sm number">
                                    </div>
                                </div>
                            </div>
                            <hr />-->
                            <div class="form-group row">
                                <label class="col-md-6">Marital/Tax Status</label>
                                <div class="col-md-6">
                                    <select name="data[intake_H49]" id="intake_H49" class="select-arrow form-control form-control-sm">
                                        <option value="1">Married filing jointly</option>
                                        <option value="2">Single, head of household, qualifying widow(er), or married filing separately and you lived apart from your spouse for all of the prior year</option>
                                        <option value="3">Married filing separately and you lived with your spouse at any time in prior tax year</option>
                                    </select>
                                </div>
                            </div>
                            <input type="hidden" id="intake_H24">
                            <input type="hidden" id="intake_K24">
                            <input type="hidden" id="intake_H44">
                            <input type="hidden" id="intake_H45">
                            <input type="hidden" id="intake_H46">
                            <input type="hidden" id="intake_H47">
                            <hr />
                            <div>
                                <div class="form-group row font-weight-bolder ss_head">
                                    <label class="col-md-6 text-upper">Optimized Intake Data</label>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Company Name</label>
                                    <div class="col-md-6">
                                        <div class="input-group">

                                            <input type="text" onchange="return updateDetails();" id="company_name_input" class="form-control form-control-sm text-center">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Product Name</label>
                                    <div class="col-md-6">
                                        <div class="input-group">

                                            <input type="text" onchange="return updateDetails();" id="product_name_input" class="form-control form-control-sm text-center">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Company Rating</label>
                                    <div class="col-md-6">
                                        <div class="input-group">

                                            <input type="text" onchange="return updateDetails();" id="company_rating_input" class="form-control form-control-sm text-center">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Income Goal</label>
                                    <div class="col-md-6">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[intake_H51]" id="intake_H51" class="form-control form-control-sm number" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Inflation Adj. Income Gap at Age all SSB Begin</label>
                                    <div class="col-md-6">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[intake_H52]" id="intake_H52" class="form-control form-control-sm number" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Insurance Benefit Type</label>
                                    <div class="col-md-6">
                                        <select name="data[intake_H53]" id="intake_H53" class="select-arrow form-control form-control-sm">
                                            <option value="2" selected>Deferred Annuity with Income Rider (DAIR)</option>
                                            <option value="3">Deferred Income Annuity (DIA)</option>
                                            <option value="1">Single Premium Immediate Annuity (SPIA)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6"><span class="textInsurance">Single Premium Immediate Annuity (SPIA)</span> Premium</label>
                                    <div class="col-md-6">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[intake_H54]" id="intake_H54" class="form-control form-control-sm number">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">% of Premium from Traditional vs Roth Accounts
                                    </label>
                                    <div class="col-md-6">
                                        <div class="input-group">

                                            <select name="data[intake_H54a]" id="intake_H54a" class="select-arrow form-control form-control-sm">
                                                <?php
                                                $columns = 100;
                                                for ($k = 0; $k < 101; $k++) {
                                                ?>
                                                    <option value="<?php echo $columns - $k; ?>/<?php echo $k ?>"><?php echo $columns - $k; ?>% / <?php echo $k ?>%</option>
                                                <?php } ?>

                                            </select>

                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Premiums from Traditional and Roth
                                    </label>
                                    <div class="col-md-6">
                                        <div class="input-group position-relative">

                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[roth_intake_H54a]" id="roth_intake_H54a" class="form-control form-control-sm text-center roth_intake_H54a">

                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6"><span class="textInsurance">Single Premium Immediate Annuity (SPIA)</span> Payout</label>
                                    <div class="col-md-6">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[intake_H55]" id="intake_H55" class="form-control form-control-sm number" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6"><span class="textInsurance">Single Premium Immediate Annuity (SPIA)</span> Inflation Adj.</label>
                                    <div class="col-md-6">
                                        <select name="data[intake_H56]" id="intake_H56" class="select-arrow form-control form-control-sm">
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <input type="hidden" name="data[assumed_rate]" id="intake_H56" value="0.25">
                                <!--<div class="form-group row">
                                    <label class="col-md-6"><span class="textInsurance">Assumed Rate</span> </label>
                                    <div class="col-md-6">
                                        <select name="data[assumed_rate]" id="intake_H56" class="form-control form-control-sm">
                                            <option value="0.25">0.25</option>
                                            <option value="0.50">0.50</option>
                                            <option value="0.75">0.75</option>
                                        </select>
                                    </div>
                                </div> -->
                                <div class="form-group row">
                                    <label class="col-md-6"><span class="textInsurance">Single Premium Immediate Annuity (SPIA)</span> Account Type</label>
                                    <div class="col-md-6">
                                        <select name="data[intake_H57]" id="intake_H57" class="select-arrow form-control form-control-sm" onchange="return getType()">
                                            <option value="Single">Single</option>
                                            <option value="Joint" selected>Joint</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6"><span class="textInsurance">Select Spouse type</label>
                                    <div class="col-md-6">
                                        <select name="data[intake_spouse]" id="intake_spouse" class="select-arrow form-control form-control-sm">
                                            <option value="1">Spouse 1</option>
                                            <option value="2">Spouse 2</option>
                                        </select>
                                    </div>
                                </div>
                                <br />
                                <div class="form-group row">

                                    <label class="col-md-12">* Qualified distributions from Roth IRA’s and/or policy loans from life insurance contracts.</label>
                                </div>
                                <br /><br />
                            </div>
                            <hr />
                        </div>

                        <div class="col-md-12 text-center">
                            <button type="button" class="btn btn-md btn-primary" id="getXMLData">ARW APPLY</button>
                            <button type="button" class="btn btn-md btn-primary InTakeCalculationTabClick" data-toggle="tab" onclick="return getinTake();">Custom Plan</button>
                        </div>
                        <span id="ebixDataMsg" class="col-md-12 mt-1"></span>

                        <div class="row" id="ebixData">

                        </div>
                        <div class="footer-form"></div>

                    </div>
                    <div class="tab-pane fade" id="CurrentInputs">
                        <div class="container tab-padding-left-right">
                            <h4 class="font-weight-bolder text-center p-4">CURRENT FILING STRATEGY</h4><br />
                            <!-- <h4 class="font-weight-bolder text-center p-4">CURRENT AND ALTERNATIVE <span class="text-danger">PLAN ASSUMPTIONS</span></h4><br /> -->
                            <!-- <div class="form-group row font-weight-bolder ss_head">
                                <label class="col-md-6 text-upper">Current Plan</label>
                            </div> -->
                            <div class="form-group row font-weight-bolder ss_head">
                                <label class="col-md-6 text-upper">Plan Objectives</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Time Horizon</label>
                                <div class="col-md-6">
                                    <input type="text" id="current_TH" class="form-control form-control-sm text-center" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Desired Probability of Success</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">

                                        <input type="text" id="current_H20" class="form-control form-control-sm text-center" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Plan Analysis</label>
                                <label class="col-md-3 text-center">Spouse 1</label>
                                <label class="col-md-3 text-center">Spouse 2</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Primary Insurance Amount</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H4]" id="current_H4" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_K4]" id="current_K4" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Desired Retirement Age</label>
                                <div class="col-md-3">
                                    <input type="text" name="data[current_H5]" id="current_H5" class="form-control form-control-sm text-center" readonly>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="data[current_K5]" id="current_K5" class="form-control form-control-sm text-center" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Spousal Benefit, if any</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H6]" id="current_H6" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_K6]" id="current_K6" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Age Social Security Benefits Will Begin</label>
                                <div class="col-md-3">
                                    <input type="text" name="data[current_H7]" id="current_H7" class="form-control form-control-sm text-center" readonly>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="data[current_K7]" id="current_K7" class="form-control form-control-sm text-center" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Benefit Amount at Age Income Begins/Began</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[current_H8]" id="current_H8" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[current_K8]" id="current_K8" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row">
                                <label class="col-md-6">Annual Household Pre-Tax Retirement Income Goal</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H10]" id="current_H10" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Annual Household Social Security Benefits</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H11]" id="current_H11" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Pension Benefits</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H12]" id="current_H12" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Other Guaranteed Income</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H13]" id="current_H13" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Annual Inflation Adjusted Income Gap</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H14]" id="current_H14" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Sustainable Initial Safe Withdrawal Rate</label>
                                <div class="col-md-6">
                                    <input type="text" name="data[current_H15]" id="current_H15" class="form-control form-control-sm text-center" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Capital Required to Close Gap</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H16]" id="current_H16" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Bridge Capital Required</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H17]" id="current_H17" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Total Capital Required to Complete Plan</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[current_H18]" id="current_H18" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-center">Estimated Social Security Benefit Spouse 1</label>
                                <label class="col-md-6 text-center">Estimated Social Security Benefit Spouse 2</label>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-6">
                                    <span class="spouse1TableDesign"></span>
                                </div>
                                <div class="col-md-6">
                                    <span class="spouse2TableDesign"></span>
                                </div>
                            </div>
                            <br />
                        </div>
                        <div class="footer-form"></div>
                    </div>
                    <div class="tab-pane fade" id="AlternativeStrategy">
                        <div class="container tab-padding-left-right">
                            <h4 class="font-weight-bolder text-center p-4">ALTERNATIVE FILING STRATEGY</h4><br />
                            <!-- <div class="form-group row font-weight-bolder ss_head">
                                <label class="col-md-6 text-upper">ALTERNATIVE PLAN</label>
                            </div> -->
                            <div class="form-group row font-weight-bolder ss_head">
                                <label class="col-md-6 text-upper">Plan Objectives</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Time Horizon</label>
                                <div class="col-md-6">
                                    <input type="text" id="current_TH1" class="form-control form-control-sm text-center" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Desired Probability of Success</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">

                                        <input type="text" id="current_H201" class="form-control form-control-sm text-center" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Plan Analysis</label>
                                <label class="col-md-3 text-center">Spouse 1</label>
                                <label class="col-md-3 text-center">Spouse 2</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Primary Insurance Amount</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H33]" id="current_H33" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_K33]" id="current_K33" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Desired Retirement Age</label>
                                <div class="col-md-3">
                                    <input type="text" name="data[current_H34]" id="current_H34" class="form-control form-control-sm text-center" readonly>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="data[current_K34]" id="current_K34" class="form-control form-control-sm text-center" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Spousal Benefit, if any</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H35]" id="current_H35" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_K35]" id="current_K35" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Age Social Security Benefits Will Begin</label>
                                <div class="col-md-3">
                                    <input type="text" name="data[current_H36]" id="current_H36" class="form-control form-control-sm text-center" readonly>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="data[current_K36]" id="current_K36" class="form-control form-control-sm text-center" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Benefit Amount at Age Income Begins/Began</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[current_H37]" id="current_H37" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[current_K37]" id="current_K37" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row">
                                <label class="col-md-6">Annual Household Pre-Tax Retirement Income Goal</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H39]" id="current_H39" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Annual Household Social Security Benefits</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H40]" id="current_H40" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Pension Benefits</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H41]" id="current_H41" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Other Guaranteed Income</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H42]" id="current_H42" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Annual Inflation Adjusted Income Gap</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H43]" id="current_H43" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Sustainable Initial Safe Withdrawal Rate</label>
                                <div class="col-md-6">
                                    <input type="text" name="data[current_H44]" id="current_H44" class="form-control form-control-sm text-center" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Capital Required to Close Gap</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H45]" id="current_H45" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="data[current_H47]" id="current_H47" class="form-control form-control-sm number" readonly>
                            <div class="form-group row">
                                <label class="col-md-6">Bridge Capital Required</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[current_H46]" id="current_H46" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="form-group row" id="showHidePensionSection">
                                <label class="col-md-6">Less Spousal Benefits Received from Restricted App nn</label>
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div>
                                        <input type="text" name="data[current_H47]" id="current_H47" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>    -->
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Total Capital Required to Complete Plan</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[current_H48]" id="current_H48" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-center">Estimated Social Security Benefit Spouse 1</label>
                                <label class="col-md-6 text-center">Estimated Social Security Benefit Spouse 2</label>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-6">
                                    <span class="spouse1TableDesign"></span>
                                </div>
                                <div class="col-md-6">
                                    <span class="spouse2TableDesign"></span>
                                </div>
                            </div>
                        </div>
                        <div class="footer-form"></div>
                    </div>
                    <div class="tab-pane fade" id="SSPlanning">
                        <div class="container tab-padding-left-right">
                            <h4 class="font-weight-bolder text-center p-4">THE POWER OF SOCIAL SECURITY PLANNING</h4><br />
                            <!-- <h4 class="font-weight-bolder text-center p-4">THE POWER OF <span class="text-danger">SOCIAL SECURITY PLANNING</span></h4><br /> -->
                            <!-- <div class="row">
                                <div class="col-md-6" id="microCalculation_ss_C21"></div>
                                <div class="col-md-6" id="microCalculation_ss_D21"></div>
                            </div> -->
                            <br />
                            <div class="form-group row font-weight-bolder ss_head">
                                <label class="col-md-6 text-upper">Plan Objectives</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Time Horizon</label>
                                <div class="col-md-6">
                                    <input type="text" id="ss_TH" class="form-control form-control-sm text-center" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Desired Probability of Success</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">

                                        <input type="text" id="ss_H20" class="form-control form-control-sm text-center" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Strategies</label>
                                <label class="col-md-3 text-upper text-center">Current</label>
                                <label class="col-md-3 text-upper text-center">Alternative</label>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6"></label>
                                <label class="col-md-3 text-center">Spouse 1 | Spouse 2</label>
                                <label class="col-md-3 text-center">Spouse 1 | Spouse 2</label>
                            </div>
                            <div class="form-group row align-items-center">
                                <label class="col-md-6">Desired Retirement Age</label>

                                <div class="col-md-3">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="ss_H18"></span> | <span id="ss_K18"></span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="ss_H18a"></span> | <span id="ss_K18a"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row align-items-center">
                                <label class="col-md-6">Age to File for Benefits</label>

                                <div class="col-md-3">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="ss_H19"></span> | <span id="ss_K19"></span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="ss_H20c"></span> | <span id="ss_K20"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Income Analysis</label>
                                <label class="col-md-3 text-upper"></label>
                                <label class="col-md-3 text-upper"></label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Annual Household Pre-Tax Retirement Income Goal</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[ss_C5]" id="ss_C5" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[ss_D5]" id="ss_D5" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Annual Household Social Security Benefits</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[ss_C6]" id="ss_C6" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[ss_D6]" id="ss_D6" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Pension Benefits</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[ss_C11]" id="ss_C11" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[ss_D11]" id="ss_D11" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Other Guaranteed Income</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[ss_C14]" id="ss_C14" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[ss_D14]" id="ss_D14" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Annual Inflation Adjusted Income Gap</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[ss_C17]" id="ss_C17" class="form-control number font-weight-bolder form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[ss_D17]" id="ss_D17" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Capital Requirements</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Capital Required to Close Gap</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[ss_C20]" id="ss_C20" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[ss_D20]" id="ss_D20" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Bridge Capital Required </label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="ss_show_C21" class="form-control form-control-sm number" readonly>
                                        <input type="hidden" name="data[ss_C21]" id="ss_C21">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="ss_show_D21" class="form-control form-control-sm number" readonly>
                                        <input type="hidden" name="data[ss_D21]" id="ss_D21">
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="data[ss_C22]" id="ss_C22" class="form-control number form-control-sm" readonly>
                            <!--<div class="form-group row">
                                <label class="col-md-6">Less Spousal Benefits Received from Restricted App</label>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div>
                                        <input type="text" name="data[ss_C22]" id="ss_C22" class="form-control number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div>
                                        <input type="text" name="data[ss_D22]" id="ss_D22" class="form-control number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>-->
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Total Capital Required To Complete Plan</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[ss_C41]" id="ss_C41" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[ss_D41]" id="ss_D41" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Tax Analysis</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Total Household Social Security Benefits</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[ss_C65]" id="ss_C65" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[ss_D65]" id="ss_D65" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Taxable Social Security Benefits</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[ss_C66]" id="ss_C66" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[ss_D66]" id="ss_D66" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Other Fully Taxable Income</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[ss_C67]" id="ss_C67" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[ss_D67]" id="ss_D67" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Total Taxable Income</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[ss_C68]" id="ss_C68" class="form-control number font-weight-bolder form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[ss_D68]" id="ss_D68" class="form-control number font-weight-bolder form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Results</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Percentage of Income Goal Guaranteed for Life</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[ss_C71]" id="ss_C71" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[ss_D71]" id="ss_D71" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Percentage of Guaranteed Income Adjstd for Inflation</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[ss_C72]" id="ss_C72" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[ss_D72]" id="ss_D72" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Percentage of Income Considered Taxable</label>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[ss_C73]" id="ss_C73" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <?php if (isset($data['row']->opOutput_D74)) { ?>
                                            <input type="text" name="data[ss_D73]" id="ss_D73" class="form-control form-control-sm number" value="<?php echo number_format($data['row']->opOutput_D74 / $data['alternativePlanFinal'], 2) * 100; ?>" readonly>
                                        <?php } else { ?>
                                            <input type="text" name="data[ss_D73]" id="ss_D73" class="form-control form-control-sm number" value="" readonly>
                                        <?php } ?>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Guaranteed Survivor Benefits</label>
                            </div>
                            <div class="form-group row">
                                <input class="col-md-6 font-weight-bolder" id="ss_spouse1" readonly style="border: none;"></input>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[ss_C74]" id="ss_C74" class="form-control number font-weight-bolder  form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[ss_D74]" id="ss_D74" class="form-control number font-weight-bolder  form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <input class="col-md-6 font-weight-bolder" id="ss_spouse2" readonly style="border: none;"></input>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[ss_C741]" id="ss_C741" class="form-control number font-weight-bolder  form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[ss_D741]" id="ss_D741" class="form-control number font-weight-bolder  form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <br /><br />
                            <div class="form-group row font-weight-bolder ss_head">
                                <label class="col-md-12 text-upper">BENEFITS OF SS PLANNING</label>
                            </div>
                            <div id="chartdiv" class="chartdiv"></div>
                        </div>
                        <div class="footer-form"></div>
                    </div>
                    <div class="tab-pane fade" id="OptimizedInput">
                        <div class="container tab-padding-left-right">
                            <h4 class="font-weight-bolder text-center p-4">OPTIMIZED FILING STRATEGY</h4><br />
                            <!-- <h4 class="font-weight-bolder text-center p-4">OPTIMIZED PLAN <span class="text-danger">ASSUMPTIONS</span></h4><br /> -->
                            <div class="form-group row font-weight-bolder ss_head">
                                <label class="col-md-6 text-upper">Plan Objectives</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Time Horizon</label>
                                <div class="col-md-6">
                                    <input type="text" id="opInput_TH" class="form-control form-control-sm text-center" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Desired Probability of Success</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">

                                        <input type="text" id="opInput_H20" class="form-control form-control-sm text-center" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Client Information</label>
                                <label class="col-md-3 text-center">Spouse 1</label>
                                <label class="col-md-3 text-center">Spouse 2</label>
                            </div>
                            <div id="">
                                <div class="form-group row">
                                    <label class="col-md-6">Primary Insurance Amount</label>
                                    <div class="col-md-3">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[opInput_H4]" id="opInput_H4" class="form-control form-control-sm number" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[opInput_K4]" id="opInput_K4" class="form-control form-control-sm number" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Desired Retirement Age</label>
                                    <div class="col-md-3">
                                        <input type="text" name="data[opInput_H5]" id="opInput_H5" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="data[opInput_K5]" id="opInput_K5" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Spousal Benefit, if any</label>
                                    <div class="col-md-3">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[opInput_H6]" id="opInput_H6" class="form-control form-control-sm number" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[opInput_K6]" id="opInput_K6" class="form-control form-control-sm number" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Recommended Age to Take Social Security Benefits</label>
                                    <div class="col-md-3">
                                        <input type="text" name="data[opInput_H7]" id="opInput_H7" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="data[opInput_K7]" id="opInput_K7" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6 font-weight-bolder">Benefit Amount at Age Income Begins/Began</label>
                                    <div class="col-md-3">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                            </div> -->
                                            <span class="dollar-sign font-weight-bolder">$</span>
                                            <input type="text" name="data[opInput_H8]" id="opInput_H8" class="form-control font-weight-bolder number  form-control-sm" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                            </div> -->
                                            <span class="dollar-sign font-weight-bolder">$</span>
                                            <input type="text" name="data[opInput_K8]" id="opInput_K8" class="form-control font-weight-bolder number  form-control-sm" readonly>
                                        </div>
                                    </div>
                                </div>
                                <br />
                                <div class="form-group row">
                                    <label class="col-md-6">Annual Household Pre-Tax Retirement Income Goal</label>
                                    <div class="col-md-6">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[opInput_H10]" id="opInput_H10" class="form-control form-control-sm number" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Annual Household Social Security Benefits</label>
                                    <div class="col-md-6">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[opInput_H11]" id="opInput_H11" class="form-control form-control-sm number" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Pension Benefits</label>
                                    <div class="col-md-6">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[opInput_H12]" id="opInput_H12" class="form-control form-control-sm number" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Other Guaranteed Income</label>
                                    <div class="col-md-6">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[opInput_H13]" id="opInput_H13" class="form-control form-control-sm number" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Annual Inflation Adjusted Income Gap</label>
                                    <div class="col-md-6">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[opInput_H14]" id="opInput_H14" class="form-control form-control-sm number" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6"><span class="textInsurance">Single Premium Immediate Annuity (SPIA)</span> Premium</label>
                                    <div class="col-md-6">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[opInput_H15]" id="opInput_H15" class="form-control form-control-sm number" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-6">Bridge Capital Required</label>
                                    <div class="col-md-6">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div> -->
                                            <span class="dollar-sign">$</span>
                                            <input type="text" name="data[opInput_H16]" id="opInput_H16" class="form-control form-control-sm number" readonly>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="data[opInput_H17]" id="opInput_H17" class="form-control form-control-sm number" readonly>
                                <!-- <div class="form-group row">
                                    <label class="col-md-6">Less Spousal Benefits Received from Restricted App</label>
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm">$</span>
                                            </div>
                                            <input type="text" name="data[opInput_H17]" id="opInput_H17" class="form-control form-control-sm number" readonly>
                                        </div>
                                    </div>
                                </div> -->
                                <div class="form-group row prod-div">
                                    <label class="col-md-6 font-weight-bolder">Total Capital Required</label>
                                    <div class="col-md-6">
                                        <div class="input-group position-relative">
                                            <!-- <div class="input-group-prepend">
                                                <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                            </div> -->
                                            <span class="dollar-sign font-weight-bolder">$</span>
                                            <input type="text" name="data[opInput_H18]" id="opInput_H18" class="form-control font-weight-bolder number  form-control-sm" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-12 text-upper">Product Information</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Company Name</label>
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <input type="text" name="data[company_name]" id="company_name" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Product Name</label>
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <input type="text" name="data[product_name]" id="product_name" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Company Rating</label>
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <input type="text" name="data[company_ratings]" id="company_ratings" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                            </div>
                            <!--<div class="form-group row">
                                <label class="col-md-6">Income Goal</label>
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <input type="text"  id="income_goal" class="form-control form-control-sm text-center income_goal" readonly>
                                    </div>
                                </div>
                            </div> -->
                            <input type="hidden" id="income_goal1" class="form-control form-control-sm text-center income_goal" readonly>
                            <!--<div class="form-group row">
                                <label class="col-md-6">Inflation Adj. Income Gap at Age all SSB Begin</label>
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <input type="text"  id="income_goal1" class="form-control form-control-sm text-center income_goal" readonly>
                                    </div>
                                </div>
                            </div> -->

                            <div class="form-group row">
                                <label class="col-md-6">Insurance Benefit Type</label>
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <input type="text" name="data[opInput_H21]" id="opInput_H21" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6"><span class="textInsurance">Single Premium Immediate Annuity (SPIA)</span> Premium</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opInput_H22]" id="opInput_H22" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Percentage of Premium from Traditional vs Roth Accounts</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">%</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder" style="padding:6px">%</span>
                                        <input type="text" id="intake_H38" class="form-control form-control-sm text-center intake_H38" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Premiums from Traditional and Roth</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" id="intake_H38t" class="form-control form-control-sm text-center intake_H38t" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6"><span class="textInsurance">Single Premium Immediate Annuity (SPIA)</span> Payout</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opInput_H23]" id="opInput_H23" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6"><span class="textInsurance">Single Premium Immediate Annuity (SPIA)</span> Inflation Adjusted (Y/N?)</label>
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <input type="text" name="data[opInput_H24]" id="opInput_H24" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6"><span class="textInsurance">Single Premium Immediate Annuity (SPIA)</span> Account Type</label>
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <input type="text" name="data[opInput_H25]" id="opInput_H25" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-12">Estimated Social Security Benefit Amounts</label>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6 text-center">Spouse 1</label>
                                <label class="col-md-6 text-center">Spouse 2</label>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-6">
                                    <span class="spouse1TableDesign"></span>
                                </div>
                                <div class="col-md-6">
                                    <span class="spouse2TableDesign"></span>
                                </div>
                            </div>
                            <br />
                        </div>
                        <div class="footer-form"></div>
                    </div>
                    <div class="tab-pane fade" id="OptimizedOutput">
                        <div class="container tab-padding-left-right">
                            <h4 class="font-weight-bolder text-center p-4">THE POWER OF SOCIAL SECURITY OPTIMIZATION</h4><br />
                            <!-- <h4 class="font-weight-bolder text-center p-4">OPTIMIZED <span class="text-danger">PLAN</span></h4><br /> -->
                            <div class="form-group row font-weight-bolder ss_head">
                                <label class="col-md-6 text-upper">Plan Objectives</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Time Horizon</label>
                                <div class="col-md-6">
                                    <input type="text" id="opOutput_TH" class="form-control form-control-sm text-center" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Desired Probability of Success</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">

                                        <input type="text" id="opOutput_H20" class="form-control form-control-sm text-center" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Strategies</label>
                                <label class="col-md-3 text-upper text-center">Alternative</label>
                                <label class="col-md-3 text-upper text-center">Optimized</label>

                            </div>
                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6"></label>
                                <label class="col-md-3 text-center">Spouse 1 | Spouse 2</label>
                                <label class="col-md-3 text-center">Spouse 1 | Spouse 2</label>
                            </div>
                            <div class="form-group row align-items-center">
                                <label class="col-md-6">Desired Retirement Age</label>

                                <div class="col-md-3">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="opOutput_H18"></span> | <span id="opOutput_K18"></span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="opOutput_H18a"></span> | <span id="opOutput_K18a"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row align-items-center">
                                <label class="col-md-6">Age to File for Benefits</label>

                                <div class="col-md-3">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="opOutput_H20a"></span> | <span id="opOutput_K20"></span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="opOutput_H21"></span> | <span id="opOutput_K21"></span>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-12" id="microCalculation_opOutput_C27"></div><br/> -->
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Results</label>
                                <label class="col-md-3 text-upper"></label>
                                <label class="col-md-3 text-upper"></label>

                            </div>
                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6 text-upper">Benefits of Social Security Planning</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Percentage of Income Goal Guaranteed for Life</label>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[opOutput_D5]" id="opOutput_D5" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[opOutput_C5]" id="opOutput_C5" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Percentage of Guaranteed Income Adjstd for Inflation</label>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[opOutput_D6]" id="opOutput_D6" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[opOutput_C6]" id="opOutput_C6" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Percentage of Income Considered Taxable</label>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[opOutput_D7]" id="opOutput_D7" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <?php if (isset($data['row']->opOutput_C74)) { ?>
                                            <input type="text" name="data[opOutput_C7]" id="opOutput_C7" value="<?php echo number_format($data['row']->opOutput_C74 / $data['optimizedPlanFinal'], 2) * 100; ?>" class="form-control form-control-sm number" readonly>
                                        <?php  } else {  ?>
                                            <input type="text" name="data[opOutput_C7]" id="opOutput_C7" value="" class="form-control form-control-sm number" readonly>
                                        <?php } ?>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6 text-upper">Guaranteed Survivor Benefits</label>
                            </div>
                            <div class="form-group row">
                                <input class="col-md-6 font-weight-bolder" id="opOutput_spouse1" readonly style="border: none;"></input>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[opOutput_D74a]" id="opOutput_D74a" class="form-control number font-weight-bolder  form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[opOutput_C74a]" id="opOutput_C74a" class="form-control number font-weight-bolder  form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <input class="col-md-6 font-weight-bolder" id="opOutput_spouse2" readonly style="border: none;"></input>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[opOutput_C741]" id="opOutput_C741" class="form-control number font-weight-bolder  form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[opOutput_D741]" id="opOutput_D741" class="form-control number font-weight-bolder  form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6 text-upper">Income Analysis</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Annual Household Pre-Tax Retirement Income Goal</label>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_D11]" id="opOutput_D11" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_C11]" id="opOutput_C11" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Annual Household Social Security Benefits</label>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_D12]" id="opOutput_D12" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_C12]" id="opOutput_C12" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Pension Benefits</label>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_D17]" id="opOutput_D17" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_C17]" id="opOutput_C17" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Other Guaranteed Income</label>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_D20]" id="opOutput_D20" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_C20]" id="opOutput_C20" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Annual Inflation Adjusted Income Gap</label>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[opOutput_D23]" id="opOutput_D23" class="form-control number font-weight-bolder form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[opOutput_C23]" id="opOutput_C23" class="form-control number font-weight-bolder form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6 text-upper">Capital Requirements</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Capital Required to Close Gap</label>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_D26]" id="opOutput_D26" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_C26]" id="opOutput_C26" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Bridge Capital Required</label>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_D27]" id="opOutput_D27" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="opOutput_show_C27" class="form-control form-control-sm number" readonly>
                                        <input type="hidden" name="data[opOutput_C27]" id="opOutput_C27">
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="data[opOutput_D28]" id="opOutput_D28" class="form-control form-control-sm number">
                            <input type="hidden" name="data[opOutput_C28]" id="opOutput_C28" class="form-control form-control-sm number">
                            <!--<div class="form-group row">
                                <label class="col-md-6">Less Spousal Benefits Received from Restricted App</label>

                                <div class="col-md-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div>
                                        <input type="text" name="data[opOutput_D28]" id="opOutput_D28" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div>
                                        <input type="text" name="data[opOutput_C28]" id="opOutput_C28" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>-->
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Total Capital Required To Complete Plan</label>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[opOutput_D47]" id="opOutput_D47" class="form-control number font-weight-bolder form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[opOutput_C47]" id="opOutput_C47" class="form-control number font-weight-bolder form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6 text-upper">Tax Analysis</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Total Social Security Benefits</label>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_D71]" id="opOutput_D71" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_C71]" id="opOutput_C71" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Taxable Social Security Benefits</label>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_D72]" id="opOutput_D72" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_C72]" id="opOutput_C72" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Other Fully Taxable Income</label>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_D73]" id="opOutput_D73" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[opOutput_C73]" id="opOutput_C73" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Total Taxable Income</label>

                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[opOutput_D74]" id="opOutput_D74" class="form-control number font-weight-bolder form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[opOutput_C74]" id="opOutput_C74" class="form-control number font-weight-bolder form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <br /><br />
                            <div class="form-group row font-weight-bolder ss_head">
                                <label class="col-md-12">BENEFITS OF SS PLANNING</label>
                            </div>
                            <div id="chart1div" class="chartdiv"></div>
                        </div>
                        <div class="footer-form"></div>
                    </div>
                    <div class="tab-pane fade" id="PlanComparison">
                        <div class="container tab-padding-left-right">
                            <h4 class="font-weight-bolder text-center p-4">PLAN COMPARISON</h4><br />
                            <!-- <h4 class="font-weight-bolder text-center p-4">PLAN <span class="text-danger">COMPARISON</span></h4><br /> -->
                            <div class="form-group row font-weight-bolder ss_head">
                                <label class="col-md-6 text-upper">Plan Objectives</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Time Horizon</label>
                                <div class="col-md-6">
                                    <input type="text" id="plan_TH" class="form-control form-control-sm text-center" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Desired Probability of Success</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">

                                        <input type="text" id="plan_H20" class="form-control form-control-sm text-center" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Strategies</label>
                                <label class="col-md-2 text-upper text-center">Current</label>
                                <label class="col-md-2 text-upper text-center">Alternative</label>
                                <label class="col-md-2 text-upper text-center">Optimized</label>

                            </div>
                            <!-- <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-3"></label>
                                <label class="col-md-3 text-center">Spouse 1 | Spouse 2</label>
                                <label class="col-md-3 text-center">Spouse 1 | Spouse 2</label>
                                <label class="col-md-3 text-center">Spouse 1 | Spouse 2</label>
                            </div> -->
                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6 text-upper">Desired Retirement Age</label>
                            </div>
                            <div class="form-group row align-items-center">
                                <small class="col-md-6">Spouse 1</small>
                                <div class="col-md-2">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="plan_H18C"></span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="plan_H18A"></span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="plan_H18Op"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row align-items-center">
                                <small class="col-md-6">Spouse 2</small>
                                <div class="col-md-2">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="plan_K18C"></span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="plan_K18C"></span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="plan_K18C"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6 text-upper">Age to File for Benefits</label>
                            </div>
                            <div class="form-group row align-items-center">
                                <small class="col-md-6">Spouse 1</small>
                                <div class="col-md-2">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="plan_H19"></span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="plan_H20A"></span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="plan_H21"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row align-items-center">
                                <small class="col-md-6">Spouse 2</small>
                                <div class="col-md-2">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="plan_K19"></span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="plan_K20A"></span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span id="plan_K21"></span>
                                    </div>
                                </div>
                            </div>

                            <!-- <div class="col-md-3">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span>66, 4 Months </span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span>66, 4 Months </span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div style="padding: 0.25rem 0.5rem;; border: 1px solid #ced4da; text-align: center;background-color: #f8f5f0;">
                                        <span>66, 4 Months </span>
                                    </div>
                                </div>
                            </div>-->
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Results</label>
                                <!-- <label class="col-md-2 text-upper text-center">Current &nbsp; &nbsp; &nbsp; Plan</label>
                                <label class="col-md-2 text-upper text-center">Alternative Plan</label>
                                <label class="col-md-2 text-upper text-center">Optimized &nbsp; &nbsp; Plan</label> -->

                            </div>
                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6 text-upper">Benefits of Social Security Planning</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Percentage of Income Goal Guaranteed for Life</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[plan_C5]" id="plan_C5" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[plan_E5]" id="plan_E5" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[plan_D5]" id="plan_D5" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Percentage of Guaranteed Income Adjstd for Inflation</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[plan_C6]" id="plan_C6" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[plan_E6]" id="plan_E6" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[plan_D6]" id="plan_D6" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Percentage of Income Considered Taxable</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[plan_C7]" id="plan_C7" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[plan_E7]" id="plan_E7" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" name="data[plan_D7]" id="plan_D7" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right: 0; padding:6px">%</span>
                                    </div>
                                </div>

                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6 text-upper">Guaranteed Survivor Benefits</label>
                            </div>
                            <div class="form-group row">
                                <input class="col-md-6 font-weight-bolder" id="plan_spouse1" readonly style="border: none;"></input>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[plan_C8]" id="plan_C8" class="form-control number font-weight-bolder  form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[plan_E8]" id="plan_E8" class="form-control number font-weight-bolder  form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[plan_D8]" id="plan_D8" class="form-control number font-weight-bolder  form-control-sm" readonly>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group row">
                                <input class="col-md-6 font-weight-bolder" id="plan_spouse2" readonly style="border: none;"></input>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[plan_C8]" id="plan_C8a" class="form-control number font-weight-bolder  form-control-sm" readonly>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[plan_E8]" id="plan_E8a" class="form-control number font-weight-bolder  form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[plan_D8]" id="plan_D8a" class="form-control number font-weight-bolder  form-control-sm" readonly>
                                    </div>
                                </div>

                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6 text-upper">Income Analysis</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Annual Household Pre-Tax Retirement Income Goal</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_C11]" id="plan_C11" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_E11]" id="plan_E11" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_D11]" id="plan_D11" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Annual Household Social Security Benefit</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_C12]" id="plan_C12" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_E12]" id="plan_E12" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_D12]" id="plan_D12" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Pension Benefits</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_C13]" id="plan_C13" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_E13]" id="plan_E13" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_D13]" id="plan_D13" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Other Guaranteed Income</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_C14]" id="plan_C14" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_E14]" id="plan_E14" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_D14]" id="plan_D14" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Annual Inflation Adjusted Income Gap</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[plan_C15]" id="plan_C15" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[plan_E15]" id="plan_E15" class="form-control font-weight-bolder number form-control-sm" readonly>
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">*</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[plan_D15]" id="plan_D15" class="form-control font-weight-bolder number form-control-sm" readonly>
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">*</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6 text-upper">Plan Capital Requirement</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Capital Available</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_C18]" id="plan_C18" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_E18]" id="plan_E18" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_D18]" id="plan_D18" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Total Capital Required to Complete Plan</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_C19]" id="plan_C19" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_E19]" id="plan_E19" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_D19]" id="plan_D19" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Excess Capital</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[plan_C20]" id="plan_C20" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[plan_E20]" id="plan_E20" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[plan_D20]" id="plan_D20" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>

                            </div><br />

                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6 text-upper">Return on Capital Analysis</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Annual Plan Income</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="plan_C1A" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="plan_E1A" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="plan_D1A" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Capital Required</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="plan_C1B" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="plan_E1B" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="plan_D1B" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Return on Capital</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">%</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder" style="padding:6px">%</span>
                                        <input type="text" id="plan_C2C" class="form-control font-weight-bolder text-center form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">%</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder" style="padding:6px">%</span>
                                        <input type="text" id="plan_E2C" class="form-control font-weight-bolder text-center form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">%</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder" style="padding:6px">%</span>
                                        <input type="text" id="plan_D2C" class="form-control font-weight-bolder text-center form-control-sm" readonly>
                                    </div>
                                </div>

                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6 text-upper">Future Value of Excess Capital **</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Year 10</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_C23]" id="plan_C23" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_E23]" id="plan_E23" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_D23]" id="plan_D23" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Year 20</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_C24]" id="plan_C24" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_E24]" id="plan_E24" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_D24]" id="plan_D24" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Year 30</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[plan_C25]" id="plan_C25" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[plan_E25]" id="plan_E25" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[plan_D25]" id="plan_D25" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>

                            </div>
                            <br />
                            <div class="form-group row">
                                <label class="col-md-12">* Inflation Adjusted</label>
                                <label class="col-md-12">** Assumed annual rate of return of <span id="returnOF"></span>% (Current), <span id="returnOFAlt"></span>% (Alternative), <span id="returnOFOp"></span>% (Optimized)</label>
                            </div>
                            <br /><br />
                            <div class="form-group row font-weight-bolder ss_head">
                                <label class="col-md-12">PLAN CAPITAL REQUIREMENT('000)</label>
                            </div>
                            <div id="chart2div" class="chartdiv"></div>
                        </div>
                        <div class="footer-form"></div>
                    </div>

                    <!-- New section add  -->

                    <div class="tab-pane fade" id="PossVsProb">
                        <div class="container tab-padding-left-right">
                            <h4 class="font-weight-bolder text-center p-4 text-upper">Possibilities <span style="text-transform: lowercase;">vs</span> Probabilities</h4><br />
                            <!-- <h4 class="font-weight-bolder text-center p-4">Possibilities <span class="text-danger">vs</span> Probabilities</h4><br /> -->
                            <p style="padding: 10px; font-size: 16px;">During this unprecedented shift from employer-funded to employee-funded retirement income plans, it is critical that retirees assess their unique retirement situation through an unfiltered lens. As such, we believe the use of a quantitative analysis provides the necessary level of scrutiny required to make the most informed decision regarding retirement income planning. For many, the ability to differentiate between “possibilities” and “probabilities” is the gateway to finding the optimal strategy for generating retirement income.</p>
                            <p style="padding: 10px; font-size: 16px;">Merriam-Webster, through its definitions, illustrates the difference very clearly. “Possible” means something that <em>may or may not occur</em>. For instance, it is possible you may win the lottery. “Probable” is described as <em>likely to be or become true</em>. The lottery example makes the difference easy to discern. If you buy a lottery ticket it is possible you may win, realistically however the likelihood of winning is 1 in 292.2M<em><sup>14</sup></em> which makes it highly <em>improbable</em>. Employing this perspective in the decision-making process is critical to preventing retirees from making catastrophic financial decisions.</p>
                            <p style="padding: 10px; font-size: 16px;">The chart below compares the three planning scenarios considered in this report and explores the likelihood, or probability, that the given strategy will successfully meet the stated retirement income objectives as well as the likelihood the portfolio will be exhausted.</p><br />
                            <div class="form-group row font-weight-bolder ss_head">
                                <label class="col-md-6 text-upper">Options</label>
                                <label class="col-md-2 text-upper text-center">Current</label>
                                <label class="col-md-2 text-upper text-center">Alternative</label>
                                <label class="col-md-2 text-upper text-center">Optimized</label>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Income Plan Assesment</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Retirement Period</label>
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <input type="text" id="prob_C33" class="prob_C33 form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Desired Probability of Success</label>
                                <div class="col-md-6">
                                    <div class="input-group position-relative">
                                        <input type="text" id="prob_C34" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding:6px;">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Annual Household Pre-Tax Retirement Income Goal</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="income_C8" class=" income_C8 form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="income_D8" class="income_D8 form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="prob_E11" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Pct of Income Goal Guaranteed for Life</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" id="prob_C5" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" id="prob_E5" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" id="prob_D5" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Pct of Guaranteed Income Adjusted for Inflation</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" id="prob_C6" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" id="prob_E6" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" id="prob_D6" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Pct of Income Considered Taxable</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" id="prob_C7" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" id="prob_E7" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <input type="text" id="prob_D7" class="form-control form-control-sm number" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Guaranteed Survivor Benefit</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" id="prob_C8" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" id="prob_E8" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" id="prob_D8" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Income Gap Analysis</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Annual Inflation Adjusted Income Gap</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="prob_C11" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="prob_E01" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="prob_D11" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Capital Required</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="prob_C12" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="prob_E12" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="prob_D12" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Capital Available</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="prob_C13" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="prob_E13" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="prob_D13" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Sustainable Initial Safe Withdrawal Rate</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">

                                        <input type="text" id="prob_C14" class="form-control text-center form-control-sm" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">

                                        <input type="text" id="prob_E14" class="form-control text-center form-control-sm" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">

                                        <input type="text" id="prob_D14" class="form-control text-center form-control-sm" value="N/A" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Actual Sustainable Income from Assets</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[actual_sustainable_income]" id="prob_C15" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" id="prob_E15" class="form-control font-weight-bolder number form-control-sm" readonly>
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">*</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" id="prob_D15" class="form-control font-weight-bolder number form-control-sm" readonly>
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">*</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Income Plan Viability Analysis</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Additional Income Needed to Close Income Gap</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[additional_income_gap]" id="prob_C18" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="prob_E18" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="prob_D18" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Actual Initial Withdrawal Rate*</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">

                                        <input type="text" id="prob_C19" class="form-control text-center form-control-sm" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">

                                        <input type="text" id="prob_E19" class="form-control text-center form-control-sm" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">

                                        <input type="text" id="prob_D19" class="form-control text-center form-control-sm" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Actual Income Plan Probability of Success</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">

                                        <input type="text" id="prob_C20" class="form-control font-weight-bolder number form-control-sm" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">

                                        <input type="text" id="prob_E20" class="form-control font-weight-bolder number form-control-sm" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">

                                        <input type="text" id="prob_D20" class="form-control font-weight-bolder number form-control-sm" readonly>
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">%</span>
                                        </div> -->
                                        <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Soonest Income from Assets Ends</label>
                                <div class="col-md-2">
                                    <div class="input-group">

                                        <input type="text" id="prob_C21" class="form-control text-center font-weight-bolder form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">

                                        <input type="text" id="prob_E21" class="form-control text-center font-weight-bolder form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">

                                        <input type="text" id="prob_D21" class="form-control text-center font-weight-bolder form-control-sm" readonly>
                                    </div>
                                </div>
                            </div><br />
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Future Value Projections</label>
                            </div>
                            <h4 style="font-size: 15px; padding: 5px; font-weight: 600; text-align: center;">Probability in year <span id="yeartocheck">30</span> the inflation adjusted account value will be worth the following percentages of
                                original <span id="totalAmount">$800,000</span> account value</h4>
                            <table width="100%">
                                <tbody>
                                    <tr class="ss_subsubhead">
                                        <td width="51.5%"></td>
                                        <td width="14%"><label>Current</label></td>
                                        <td width="3.25%"></td>
                                        <td width="14%"><label>Alternative</label></td>
                                        <td width="3.25%"></td>
                                        <td width="14%"><label>Optimized</label></td>
                                    </tr>
                                    <tr style="border-bottom:1px solid #ccc;">
                                        <td><label style="margin-top:4px"> &lt; 0% of starting value</label></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_C23]" id="prob_C23" class="bg-transparent border-0 text-left form-control form-control-sm number" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_D23N]" id="prob_D23N" class="bg-transparent border-0 text-left form-control form-control-sm number" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_E23]" id="prob_E23" class="bg-transparent border-0 text-left form-control form-control-sm number" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style="border-bottom:1px solid #ccc;">
                                        <td><label style="margin-top:4px">0 to 24% of starting value</label></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_C24]" id="prob_C24" class="bg-transparent border-0 text-left form-control form-control-sm number" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_D24N]" id="prob_D24N" class="bg-transparent border-0 text-left form-control form-control-sm number" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_E24]" id="prob_E24" class="bg-transparent border-0 text-left form-control form-control-sm number" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style="border-bottom:1px solid #ccc;">
                                        <td><label style="margin-top:4px">25 to 49% of starting value</label></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_C25]" id="prob_C25" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_D25N]" id="prob_D25N" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_E25]" id="prob_E25" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style="border-bottom:1px solid #ccc;">
                                        <td><label style="margin-top:4px">50 to 99% of starting value</label></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_C26]" id="prob_C26" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_D26]" id="prob_D26" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_E26]" id="prob_E26" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style="border-bottom:1px solid #ccc;">
                                        <td><label style="margin-top:4px">100 to 199% of starting value</label></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_C27]" id="prob_C27" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_D27]" id="prob_D27" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_E27]" id="prob_E27" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style="border-bottom:1px solid #ccc;">
                                        <td><label style="margin-top:4px">200 to 299% of starting value</label></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_C28]" id="prob_C28" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_D28]" id="prob_D28" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_E28]" id="prob_E28" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style="border-bottom:1px solid #ccc;">
                                        <td><label style="margin-top:4px">300 to 499% of starting value</label></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_C29]" id="prob_C29" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_D29]" id="prob_D29" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_E29]" id="prob_E29" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style="border-bottom:1px solid #ccc;">
                                        <td><label style="margin-top:4px">500 to 999% of starting value</label></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_C30]" id="prob_C30" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_D30]" id="prob_D30" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_E30]" id="prob_E30" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style="border-bottom:1px solid #ccc;">
                                        <td><label style="margin-top:4px">&gt; 1,000% of starting value</label></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_C31]" id="prob_C31" class="form-control bg-transparent border-0 text-left font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_D31]" id="prob_D31" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td>
                                            <div class="input-group position-relative">

                                                <input type="text" name="data[prob_E31]" id="prob_E31" class="bg-transparent border-0 text-left form-control font-weight-bolder number form-control-sm" readonly="">
                                                <!-- <div class="input-group-prepend">
                                                    <span class="input-group-text form-control-sm">%</span>
                                                </div> -->
                                                <span class="dollar-sign" style="right:0; padding: 6px;">%</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <!-- <div class="form-group row">
                                <label class="col-md-6"> < 0% of starting value</label>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div>
                                        <input type="text" id="prob_C23" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div>
                                        <input type="text" id="prob_D23N" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div>
                                        <input type="text" id="prob_E23" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">0 to 24% of starting value</label>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div>
                                        <input type="text"  id="prob_C24" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div>
                                        <input type="text"  id="prob_D24N" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div>
                                        <input type="text"  id="prob_E24" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">25 to 49% of starting value</label>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text"  id="prob_C25" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text" id="prob_D25N" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text"  id="prob_E25" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">50 to 99% of starting value</label>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text" id="prob_C26" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text"  id="prob_D26" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text" id="prob_E26" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">100 to 199% of starting value</label>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text"  id="prob_C27" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text"  id="prob_D27" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text" id="prob_E27" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">200 to 299% of starting value</label>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text" id="prob_C28" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text" name="data[prob_D28]" id="prob_D28" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text" name="data[prob_E28]" id="prob_E28" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">300 to 499% of starting value</label>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text" name="data[prob_C29]" id="prob_C29" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text" name="data[prob_D29]" id="prob_D29" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text" name="data[prob_E29]" id="prob_E29" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">500 to 999% of starting value</label>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text" name="data[prob_C30]" id="prob_C30" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text" name="data[prob_D30]" id="prob_D30" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text" name="data[prob_E30]" id="prob_E30" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder"> > 1,000% of starting value</label>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text" name="data[prob_C31]" id="prob_C31" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text" name="data[prob_D31]" id="prob_D31" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div>
                                        <input type="text" name="data[prob_E31]" id="prob_E31" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div> -->
                            <br />


                            <div class="form-group row font-weight-bolder ss_head">
                                <label class="col-md-12">FUTURE VALUE PROJECTIONS </label>
                            </div>
                            <!-- <div id="chart2div" class="chartdiv"></div> -->
                            <div id="chartdiv4" class="chartdiv"></div>
                            <div class="form-group row font-weight-bolder ss_head">
                                <label class="col-md-6 text-upper">OVERALL PLAN ASSESMENT</label>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Income</label>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subsubhead">
                                <label class="col-md-6"></label>
                                <label class="col-md-2 text-center">Current</label>
                                <label class="col-md-2 text-center">Alternative</label>
                                <label class="col-md-2 text-center">Optimized</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Annual Household Pre-Tax Retirement Income Goal</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="prob_C32" class="form-control form-control-sm number" readonly="">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="prob_D32" class="form-control form-control-sm number" readonly="">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" id="prob_E32" class="form-control form-control-sm number" readonly="">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Soonest Income from Assets Ends</label>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <input type="text" id="prob_C33c" class="form-control text-center form-control-sm" readonly="">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <input type="text" id="prob_D33" class="form-control text-center form-control-sm " readonly="">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <input type="text" id="prob_E33" class="form-control text-center form-control-sm" readonly="">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Growth</label>
                            </div>
                            <div class="form-group row font-weight-bolder">
                                <label class="col-md-12 text-center font-italic">A summary of projected future dollar values for Optimized verses Current scenarios:</label>
                            </div>
                            <div class="form-group row">
                                <ul class="col-12">
                                    <li style="list-style-type: circle; padding: 10px;">Under the Optimized scenario you are <strong><span id="optimized_percentage">0.97</span>%</strong> more likely to have <strong>$<span id="optimized_percentageamount">1,830,000</span></strong> to <strong>$<span id="optimized_amount">3,641,700</span></strong> in year 30 than you are in the Current scenario.</li>

                                    <li style="list-style-type: circle; padding: 10px;">Under the Optimized scenario you are <strong><span id="optimized_percentage_second">1.11</span>%</strong> more likely to have <strong>$<span id="optimized_percentageamountsecond">3,660,000</span></strong> to <strong>$<span id="optimized_amount_second">5,471,700</span></strong> in year 30 than you are in the Current scenario.</li>


                                    <li style="list-style-type: circle; padding: 10px;" id="checkValues">Under the Optimized scenario <span id="optimized_percentage_third"></span> <strong>$<span id="optimized_percentageamountthird">5,490,000</span> to</strong> <strong>$<span id="optimized_amount_third">9,131,700</span></strong> in year 30 <span id="conditionCalls">than</span> you are in the Current scenario.</li>

                                    <li id="likelihoodText" style="list-style-type: circle; padding: 10px;">
                                        Under the <strong>CURRENT</strong> scenario it is <strong>xxx times</strong> more likely the account value will be less than its original value than it will be worth 10 times its original value in 30 years.
                                    </li>
                                    <!-- <li style="list-style-type: circle; padding: 10px;" id="optimizedFourthData">In year <span class="optimzed_year">30</span> it is <strong><span id="optimizedFourth">3.54</span> times</strong> more likely the account value will be exhausted than it will be worth <strong>10</strong> times its value in the Current scenario.</li> -->


                                    <!--<li style="list-style-type: circle; padding: 10px;" id="optimizedFourthData">In year <span id="optimzed_year">30</span> it is <strong><span id="optimizedFourth">3.54</span>%</strong> more likely the account value will be exhausted than it will be worth 10 times its original value in the Current scenario.</li> -->

                                    <!-- <li style="list-style-type: circle; padding: 10px;" id="secondSecnario">Under the Current scenario it is <strong><span id="optimizedFourthLast">3 </span></strong> times more likely the account value will be less than its original value than it will be worth <strong>10</strong> times its original value in <span class="optimzed_year">30 years</span>.</li> -->

                                    <li style="list-style-type: circle; padding: 10px;">There is a <strong><span id="optimizedList">18.11</span>%</strong> chance the account value will ever be exhausted and a <strong>100%</strong> chance the guaranteed income will continue for life in the Optimized scenario.</li>



                                </ul>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Monte Carlo Simulations</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-12" style="font-weight: 500">Monte Carlo simulations offer a powerful tool for predicting outcomes across a diverse array of fields, from finance to engineering and beyond. By employing random sampling techniques, Monte Carlo simulations generate numerous scenarios based on input variables and their associated probability distributions. These simulations then iteratively model the systems behavior, providing a range of possible outcomes rather than a single deterministic result. This approach is particularly useful when dealing with complex systems or when precise analytical solutions are unattainable. By running thousands of iterations, Monte Carlo simulations offer insights into the likelihood of various outcomes, helping decision-makers assess risks, optimize strategies, and make informed choices in the face of uncertainty</label>
                            </div>
                        </div>
                        <div class="footer-form"></div>
                    </div>

                    <!-- new section -->

                    <div class="tab-pane fade" id="IncomePlanning">
                        <div class="container tab-padding-left-right">
                            <h4 class="font-weight-bolder text-center p-4">RETIREMENT INCOME PLAN SUMMARY</h4><br />
                            <!-- <h4 class="font-weight-bolder text-center p-4">RETIREMENT INCOME <span class="text-danger">PLAN SUMMARY</span></h4><br /> -->
                            <div class="form-group row font-weight-bolder ss_head align-items-center">
                                <label class="col-md-6 text-upper">Social Security filing strategy</label>
                                <div class="col-md-2">
                                    <select name="data[income_C3]" id="income_C3" class="form-control font-weight-bolder form-control-sm">
                                        <option value="Current">Current</option>
                                        <option value="Alternative">Alternative</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="data[income_D3]" id="income_D3" class="form-control font-weight-bolder form-control-sm">

                                        <option value="Optimized">Optimized</option>
                                        <option value="Alternative">Alternative</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Age Spouse One Files for Benefits</label>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <input type="text" name="data[income_C4]" id="income_C4" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <input type="text" name="data[income_D4]" id="income_D4" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Age Spouse Two Files for Benefits</label>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <input type="text" name="data[income_C5]" id="income_C5" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <input type="text" name="data[income_D5]" id="income_D5" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Income Analysis</label>
                                <label class="col-md-2 text-center"><span class="optionTextC text-upper">Current</span></label>
                                <label class="col-md-2 text-center"><span class="optionTextD text-upper">Alternative</span></label>
                                <label class="col-md-2 text-upper text-center">Impact</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Annual Income Goal</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_C8]" id="income_C8" class="income_C8 text-center form-control form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_D8]" id="income_D8" class="income_D8 form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_E8]" id="income_E8" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Guaranteed Annual Household Income</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_C9]" id="income_C9" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_D9]" id="income_D9" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_E9]" id="income_E9" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Additional Household Income Required</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_C10]" id="income_C10" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_D10]" id="income_D10" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_E10]" id="income_E10" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Guaranteed Survivor Income</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_C11]" id="income_C11" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_D11]" id="income_D11" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_E11]" id="income_E11" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Tax Analysis</label>
                                <label class="col-md-2 text-center"><span class="optionTextC text-upper">Current</span></label>
                                <label class="col-md-2 text-center"><span class="optionTextD text-upper">Alternative</span></label>
                                <label class="col-md-2 text-upper text-center">Impact</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Total Household Social Security Income</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_C15]" id="income_C15" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_D15]" id="income_D15" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_E15]" id="income_E15" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Taxable Social Security Income</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_C16]" id="income_C16" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_D16]" id="income_D16" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_E16]" id="income_E16" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Additional Fully Taxable Income</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_C17]" id="income_C17" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_D17]" id="income_D17" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_E17]" id="income_E17" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Total Taxable Income</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_C18]" id="income_C18" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_D18]" id="income_D18" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_E18]" id="income_E18" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <br />
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Capital Analysis</label>
                                <label class="col-md-2 text-center"><span class="optionTextC text-upper">Current</span></label>
                                <label class="col-md-2 text-center"><span class="optionTextD text-upper">Alternative</span></label>
                                <label class="col-md-2 text-upper text-center">Impact</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Capital Available</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_C21]" id="income_C21" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_D21]" id="income_D21" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <input type="text" class="form-control form-control-sm text-center" value="-" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Capital Required to Complete Plan</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_C22]" id="income_C22" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_D22]" id="income_D22" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[income_E22]" id="income_E22" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Capital Excess or Deficiency</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[income_C23]" id="income_C23" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[income_D23]" id="income_D23" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[income_E23]" id="income_E23" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="footer-form"></div>
                    </div>
                    <div class="tab-pane fade" id="CostIncome">
                        <div class="container tab-padding-left-right">
                            <h4 class="font-weight-bolder text-center p-4">COST OF INCOME</h4><br />
                            <!-- <h4 class="font-weight-bolder text-center p-4">COST OF <span class="text-danger">INCOME</span></h4><br /> -->
                            <div class="form-group row font-weight-bolder ss_head">
                                <label class="col-md-6 text-upper">Plan Options</label>
                                <label class="col-md-2 text-upper text-center">Current</label>
                                <label class="col-md-2 text-upper text-center">Alternative</label>
                                <label class="col-md-2 text-upper text-center">Optimized</label>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Amount of Income</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Annual Inflation Adjusted Income Gap</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[cost_C5]" id="cost_C5" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[cost_E5]" id="cost_E5" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[cost_D5]" id="cost_D5" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Time Horizon Chosen</label>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <input type="text" name="data[cost_C9T]" id="cost_C9T" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <input type="text" name="data[cost_E9T]" id="cost_E9T" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <input type="text" name="data[cost_D9T]" id="cost_D9T" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Time Period in which Income is Required</label>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <input type="text" name="data[cost_C9]" id="cost_C9" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <input type="text" name="data[cost_E9]" id="cost_E9" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <input type="text" name="data[cost_D9]" id="cost_D9" class="form-control form-control-sm text-center" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Aggregate Income Plan Provides During Time Period</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[cost_C10]" id="cost_C10" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[cost_E10]" id="cost_E10" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm font-weight-bolder">$</span>
                                        </div> -->
                                        <span class="dollar-sign font-weight-bolder">$</span>
                                        <input type="text" name="data[cost_D10]" id="cost_D10" class="form-control font-weight-bolder number form-control-sm" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row font-weight-bolder ss_subhead">
                                <label class="col-md-6 text-upper">Cost of Income</label>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Capital Required to Close Annual Income Gap</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[cost_C13]" id="cost_C13" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[cost_E13]" id="cost_E13" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[cost_D13]" id="cost_D13" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Amount of Plan Income Attributable to Inflation</label>
                                <div class="col-md-2">
                                    <input type="text" value="-" class="form-control form-control-sm text-center" readonly>
                                </div>
                                <div class="col-md-2">
                                    <input type="text" value="-" class="form-control form-control-sm text-center" readonly>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[cost_D14]" id="cost_D14" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Total Amount of Income Plan is Required to Provide</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[cost_C15]" id="cost_C15" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[cost_E15]" id="cost_E15" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[cost_D15]" id="cost_D15" class="form-control form-control-sm number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 font-weight-bolder">Capital Plan Requires per Dollar of Income Need</label>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[cost_C16]" id="cost_C16" class="form-control font-weight-bolder form-control-sm text-center" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[cost_E16]" id="cost_E16" class="form-control font-weight-bolder form-control-sm text-center" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group position-relative">
                                        <!-- <div class="input-group-prepend">
                                            <span class="input-group-text form-control-sm">$</span>
                                        </div> -->
                                        <span class="dollar-sign">$</span>
                                        <input type="text" name="data[cost_D16]" id="cost_D16" class="form-control font-weight-bolder form-control-sm text-center" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row mt-4">
                                <label class="col-md-12 fw-500"><em>*If zero, the annuity chosen provides an automatic inflation adjustment. If more than zero, the amount equals the additional capital required to gross up the annual income by 3.1% per year to account for the necessary inflation adjustment</em></label>
                            </div>
                        </div>
                        <div class="footer-form"></div>
                    </div>
                    <!-- generate optimimun Scenarios -->
                    <div class="tab-pane fade" id="OptimumSolutions">
                        <div class="container tab-padding-left-right">
                            <h4 class="font-weight-bolder text-center p-4">Retirement Scenarios</h4>
                            <br />
                            <div class="card-body">
                            <!-- Button Section -->
                            <div class="text-center mb-4">
                                <button type="button" id="generateRetirementTable" class="btn btn-primary px-4">
                                Generate Retirement Scenarios
                                </button>
                            </div>

                            <!-- Table -->
                            <div class="table-responsive">
                                <table id="retirementScenarioTable" class="table table-striped table-hover text-center align-middle">
                                <thead class="thead-dark">
                                    <tr>
                                    <th>Spouse 1 Age</th>
                                    <th>Spouse 2 Age</th>
                                    <th>Total Capital Required</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                </table>
                            </div>
                            </div>
                        </div>
                        <div class="footer-form"></div>
                    </div>

                    <!-- Bridge capital analysis -->

                    <div class="tab-pane fade" id="BridgeCapitalAnalysis">
                        <div class="container tab-padding-left-right">
                            <h4 class="font-weight-bolder text-center p-4">BRIDGE CAPITAL ANALYSIS</h4><br />
                            <!-- <h4 class="font-weight-bolder text-center p-4">BRIDGE CAPITAL <span class="text-danger">ANALYSIS</span></h4><br /> -->
                            <div class="" style="overflow-x: auto;">
                                <table width="100%" cellpadding="5px" style="table-layout: fixed;overflow-x: auto;">
                                    <tr style="color:#4d4d4d;font-weight: bold;">
                                        <td align="center">
                                            <span id="microCalculation_ss_C21">
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="" style="overflow-x: auto;">
                                <table class="mt-5 alternative-table" width="100%" cellpadding="5px" style="table-layout: fixed;overflow-x: auto;">
                                    <!-- <tr style="color:#ffffff;font-weight: bold;background-color: #6e9334;">
                                        <td align="center" style="font-size: 12px; padding:5px;">BRIDGE CAPITAL ANALYSIS</td>
                                    </tr> -->
                                    <tr style="color:#4d4d4d;font-weight: bold;">
                                        <td>
                                            <span id="microCalculation_ss_D21">
                                            </span>
                                        </td>
                                    </tr>

                                </table>
                            </div>
                            <div class="mt-5" style="overflow-x: auto;">
                                <table width="100%" cellpadding="5px" style="table-layout: fixed;overflow-x: auto;">
                                    <!-- <tr style="color:#ffffff;font-weight: bold;background-color: #6e9334;">
                                        <td align="center" style="font-size: 12px; padding: 5px;">BRIDGE CAPITAL ANALYSIS</td>
                                    </tr> -->
                                    <tr style="color:#4d4d4d;font-weight: bold;">
                                        <td>
                                            <span id="microCalculation_opOutput_C27"></span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <table>

                                <tr>
                                    <td>&nbsp;</td>
                                </tr>
                                <tr style="color:#4d4d4d;font-weight: bold;">
                                    <td>Bridge Period</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td>The Bridge Period begins when the first spouse reaches their desired retirement age (DRA) and ends when the second spouse begins receiving Social Security benefits. Once the second spouse begins receiving Social Security benefits we are able to calculate the remaining, permanent, income gap that must be provided for by utilizing retirement savings. However, between the retirement of spouse one and the taking of benefits by spouse 2, we calculate the amount of retirement savings that must be utilized to back fill the inflation adjusted income need during each year of the Bridge Period. The chart above provides a detailed analysis of how we arrived at the total amount of capital needed to fund the Bridge Period.</td>
                                </tr>
                                <tr>
                                    <td>&nbsp;</td>
                                </tr>
                                <tr style="color:#4d4d4d;font-weight: bold;">
                                    <td>Bridge Capital</td>
                                </tr>
                                <tr style="color:#4d4d4d;">
                                    <td>Bridge Capital is the amount of capital the plan will need to back fill any income shortfall during the Bridge Period. Once the Bridge period ends we can calculate the permanent income gap which we will fund utilizing one of two financial planning concepts; Asset Allocation or Asset Optimization. The amount of Bridge Capital required assumes all the money needed to back fill any income shortfall during the Bridge Period will be invested in cash or a cash equivalent vehicle.</td>
                                </tr>

                            </table>
                        </div>
                        <div class="footer-form"></div>
                    </div>

                    <!--// Bridge capital analysis -->
                    <div class="tab-pane fade" id="disclosures">
                        <div class="container tab-padding-left-right">
                            <h4 class="font-weight-bolder text-center p-4 text-upper">Disclosures</h4><br />
                            <!-- <h4 class="font-weight-bolder text-center p-4">BRIDGE CAPITAL <span class="text-danger">ANALYSIS</span></h4><br /> -->
                            <ul style="list-style-position: outside; list-style-type: disc;">
                                <li style="margin-bottom: 10px;">Social Security Optimization is NOT provided by a government agency, nor is it in any way affiliated with the Social Security Administration.</li>
                                <li style="margin-bottom: 10px;">This report is for informational purposes only and has not been approved or endorsed by the Social Security Administration or any other governmental agency.</li>
                                <li style="margin-bottom: 10px;">This report is not intended to replace the advice of tax, legal or financial planning professionals. It is an assessment tool, designed solely for the purpose of providing consumers with a summary of the options that may be available to them based on current law, statute, regulation and tax code. It is in no way intended to be tax, legal or investment advice. The dollar amounts represented herein are not guarantees but based on the information currently available.</li>
                                <li style="margin-bottom: 10px;">Future changes, if any, to Social Security regulations or rules cannot be anticipated. Substantial effort however has been taken to ensure the accuracy of all calculations contained herein and relies on the data provided. Benefits received may differ from the exact amount received at the time of application given that this report is based on current law and intended for hypothetical purposes only.</li>
                                <li style="margin-bottom: 10px;">There are elements of the Social Security retirement system that are not accounted for in this report including, but not limited to:</li>
                                <ul style="list-style-position: outside; list-style-type: circle; margin-left: 20px;">
                                    <li style="margin-bottom: 10px;">Any period of disability which effects the Primary Insurance Amount;</li>
                                    <li style="margin-bottom: 10px;">The annual Earnings Test which applies whenever someone under Full Retirement Age begins taking benefits and continues working at the same time;</li>
                                    <li style="margin-bottom: 10px;">The availability for the addition of children`s benefits, dependent benefits or caregiver benefits, if applicable;</li>
                                    <li style="margin-bottom: 10px;">Some earnings under the Railroad Retirement system or earnings from service in the Armed Forces, the receipt of which may require an adjustment of the amounts reflected;</li>
                                    <li style="margin-bottom: 10px;">Widow(er)s benefits elected prior to age Full Retirement Age (FRA)</li>
                                </ul>
                                <li style="margin-bottom: 10px;">This report, as with all projection models, utilizes particular assumptions. The assumptions that have or may have been used to prepare this data include, but are not limited to:</li>
                                <ul style="list-style-position: outside; list-style-type: circle; margin-left: 20px;">
                                    <li style="margin-bottom: 10px;">Annual benefit cost-of-living adjustments</li>
                                    <li style="margin-bottom: 10px;">Safe withdrawal rates</li>
                                    <li style="margin-bottom: 10px;">Income tax code as of 2026</li>
                                    <li style="margin-bottom: 10px;">Rates of return on excess capital between 1% and 8%</li>
                                    <li style="margin-bottom: 10px;">These assumptions can be found on the assumptions summary page for each scenario presented.</li>
                                </ul>
                                <li style="margin-bottom: 10px;">Assumptions and Disclaimer: This plan incorporates information entered by the user with respect to your income, expenses and asset holdings. The plan analysis is based solely upon these inputs. In addition, they are based on our current expectations of the behavior of the accounts and products being represented. This is a hypothetical example only and is not intended to predict the actual performance of any specific product. The returns have been illustrated to continue unchanged for all years shown but this is not likely to occur and actual results may be more or less favorable. All investments have risks associated with them and future loss is possible. For assets allocated to insurance/annuity contracts, the guarantees of the contract are subject to the claims paying ability of the issuing carrier. Annuity distributions may be subject to withdrawal charges, premium bonus recapture charges and market value adjustments (if applicable) and may result in a loss of principal. Withdrawals from an annuity prior to age 59 and a half may be subject to a 10% Federal Tax Penalty. All withdrawals made from annuities with pre-tax contributions are taxed as ordinary income. All withdrawals from an annuity purchased with non-qualified monies are taxable as ordinary income only to the extent there is a gain in the policy. Insurance company product recommendations must be accompanied by approved illustrations and/or brochures. Other investment recommendations must be accompanied by an approved prospectus. The income portion of this analysis does not take into account any taxes unless otherwise noted. All Income projections are hypothetical and should not be considered indicative of actual income. The tax calculations and tax projections shown in this report are approximate. A tax professional should be consulted before making any decisions.</li>
                                <li style="margin-bottom: 10px;">If any values within the plan presentation are derived from an annuity illustration, and if those values are not guaranteed, the National Association of Insurance Commissioners has specifically required that the consumer be given an illustration from their financial representative disclosing all aspects of how that product works and what the minimum guarantees are. This document does not generate the required illustration that must be furnished separately. If any values within the plan presentation are derived from an annuity income rider using non-guaranteed assumptions, your financial representative must provide a report showing the minimum guaranteed values that would be provided by the rider. This document is not included as part of this report. The information contained in this report is not guaranteed to be exact, complete or timely. Neither your advisor nor anyone who helped your advisor create or populate this report, including, but not limited to, any software or information provider, shall be liable for any damages or losses related to your use of the information contained in it. If any values within the plan presentation are derived from an annuity illustration, and if those values are not guaranteed, the National Association of Insurance Commissioners has specifically required that the consumer be given an illustration from their financial representative disclosing all aspects of how that product works and what the minimum guarantees are. This document does not generate the required illustration and that must be furnished separately. If any values within the plan presentation are derived from an annuity income rider using non-guaranteed assumptions, your financial representative must provide a report showing the minimum guaranteed values that would be provided by the rider.</li>
                                <li style="margin-bottom: 10px;">The financial representative that provided this report is licensed by Trusted Resource, LLC (TR) to provide this service. However, they are not agents of Trusted Resource, LLC, owner of Social Security Optimization and they, their agency, and any financial product or financial services companies they represent are independent of Social Security Optimization and Trusted Resource, LLC.</li>
                                <li style="margin-bottom: 10px;">Inflation: While not reflected in the Social Security, pension or "other guaranteed income" values, the income gap analysis and taxation analysis assume a 3.1% annually inflation adjustment beginning at the time of the initial spouse`s retirement. Income goal values, Social Security and, where applicable, pensions and other guaranteed income are inflated by 3.1% annually until the end of the bridge period. As a result, each scenario`s stated income gap is fully inflated when calculated.</li>
                                <li style="margin-bottom: 10px;">Capital requirements may be understated as the analysis assumes an average overall cost for asset management between .25 and 2.0%. Forbes research indicates the average cost for an actively managed portfolio to be 2.1%. As a result, please be certain the fee assumption used in this analysis is consistent with what you are currently being charged.</li>
                                <li style="margin-bottom: 10px;">Although the income goal and Social Security benefit values illustrated in the report are not adjusted for inflation, they have been adjusted for the purposes of calculating "Total Taxable Income" and "Percentage of Income Considered Taxable". The annual inflation adjustment utilized is 3.1%. For clarity, the actual projected income goal and inflation adjusted Social Security benefits utilized for this analysis are provided below along with the projected taxable income figure already provided in the body of the report. Again, all tax references are projections and should be verified by a tax professional.</li>
                            </ul>

                            <table style="margin-bottom: 25px">
                                <tr class="ss_head number">
                                    <th style="font-weight: 600; text-align: left; color: #fff; padding: 5px;">Scenarios</th>
                                    <th style="font-weight: 600; color: #fff; padding: 5px;">Projected Income Goal</th>
                                    <th style="font-weight: 600; color: #fff; padding: 5px;">Projected Social Security Benefits</th>
                                    <th style="font-weight: 600; color: #fff; padding: 5px;">Taxable Social Security Benefits</th>
                                    <th style="font-weight: 600; color: #fff; padding: 5px;">Other Fully Taxable Income</th>
                                    <th style="font-weight: 600; color: #fff; padding: 5px;">Projected Taxable Income</th>
                                    <th style="font-weight: 600; color: #fff; padding: 5px;">Projected % of Income Considered Taxable</th>
                                </tr>
                                <tr class="number">
                                    <th style="font-weight: 600; text-align: left; padding: 5px;">Current</th>
                                    <td style="padding: 5px;">$<span id="disDataCurrent"><?php echo number_format($data['currentPlanFinal']) ?></span></td>
                                    <td style="padding: 5px;">$<span id="secDataCurrent"><?php echo number_format($data['ss_C6PlanningFinal']) ?></span></td>

                                    <td style="padding: 5px;">$<?php echo number_format($data['row']->ss_C66) ?></td>
                                    <td style="padding: 5px;">$<?php echo number_format($data['row']->ss_C67) ?></td>
                                    <td style="padding: 5px;">$<?php echo number_format($data['row']->ss_C68) ?></td>
                                    <td style="padding: 5px;"><span id="theDataCurrent"><?php if (isset($data['row']->ss_C68)) {
                                                                                            echo number_format($data['row']->ss_C68 / $data['currentPlanFinal'], 2) * 100;
                                                                                        }  ?></span>%</td>
                                </tr>
                                <tr class="number">
                                    <th style="font-weight: 600; text-align: left; padding: 5px;">Alternative</th>
                                    <td style="padding: 5px;">$<span id="disDataAlternative"><?php echo number_format($data['alternativePlanFinal']) ?></span></td>
                                    <td style="padding: 5px;">$<span id="secDataAlternative"><?php echo number_format($data['al_C6PlanningFinal']) ?></span></td>

                                    <td style="padding: 5px;">$<?php echo number_format($data['row']->ss_D66) ?></td>
                                    <td style="padding: 5px;">$<?php echo number_format($data['row']->ss_D67) ?></td>
                                    <td style="padding: 5px;">$<?php echo number_format($data['row']->opOutput_D74) ?></td>
                                    <td style="padding: 5px;"><span id="theDataAlter">0</span>%</td>
                                </tr>
                                <tr class="number">
                                    <th style="font-weight: 600; text-align: left; padding: 5px;">Optimized</th>
                                    <td style="padding: 5px;">$<span id="disDataOptimized"><?php echo number_format($data['optimizedPlanFinal']) ?></span></td>
                                    <td style="padding: 5px;">$<span id="secDataOptimized"><?php echo number_format($data['op_C6PlanningFinal']) ?></span></td>

                                    <td style="padding: 5px;">$<?php echo number_format($data['row']->opOutput_C72) ?></td>
                                    <td style="padding: 5px;">$<?php echo number_format($data['row']->opOutput_C73) ?></td>
                                    <td style="padding: 5px;">$<?php echo number_format($data['row']->opOutput_C74) ?></td>
                                    <td style="padding: 5px;"><span id="theDataOptimized"><?php if (isset($data['row'])) {
                                                                                                echo number_format($data['row']->opOutput_C74 / $data['optimizedPlanFinal'], 2) * 100;
                                                                                            } ?></span>%</td>
                                </tr>
                            </table>

                            <p style="margin-bottom: 25px">ANNUITIES ARE PRODUCTS OF THE INSURANCE INDUSTRY AND NOT GUARANTEED BY ANY BANK NOR INSURED BY FDIC OR NCUA/NCUSIF, MAY LOSE VALUE, NO BANK/CREDIT UNION GUARANTEE, NOT A DEPOSIT, NOT INSURED BY ANY FEDERAL GOVERNMENT AGENCY, MAY ONLY BE OFFERED BY A LICENSED ISURANCE AGENT.</p>
                            <p style="font-weight: 600;text-align:center; font-size: 15px">PRIVACY POLICY</p>
                            <p>Trusted Resource, LLC uses the personal information contained herein solely for the purpose of generating a Social Security Optimization ® report for the user. TR does not share this information with any other third party for any other purpose. We restrict access to this information to those individuals involved in the creation of the Social Security Optimization ® report and we require those individuals to protect this information and keep it confidential. We maintain the highest-level physical, electronic and procedural safeguards available in order to guard this information from view or use by any unauthorized entity or individual.</p>
                        </div>
                        <div class="footer-form"></div>
                    </div>
                    <div class="tab-pane fade" id="RateMatrix">
                        <div class="container tab-padding-left-right">
                            <div class="form-group text-center">
                                <button type="button" class="btn btn-primary btn-lg" id="">
                                    <span>Save & Continue</span>
                                </button>

                                <button type="button" class="btn btn-primary btn-lg" id="run_api_data">
                                    <span>Run Simulation</span>
                                </button>
                            </div>
                            <br /><br /><br /><br />
                            <div class="form-group text-center">
                                <label>After clicking on the above button you will able to view all client`s records. Where you can able to modify, generate reports and delete records for a particular client.</label>
                            </div>
                        </div>
                        <div class="footer-form"></div>
                    </div>

                </div>
            </form>

        </div>
    </div>
</div>
<script type="text/javascript" src="<?= base_url("assets/js/jquery-3.3.1.js"); ?>"></script>

<script type="text/javascript">
    function getinTake() {
        $("#company_name_input").focus();
        //$("#IntakeData").removeClass("show active");
        // $("#OptimizedInput").addClass("show active");
        // $("#InTakeDataTabClick").removeClass('show active');
        //  $("#OptimizedInput").addClass("show active");
        //  $("#otdata").addClass("show active")
        // $('html, body').animate({
        //   scrollTop: $(".prod-div").offset().top
        //}, 2000);
    }

    function updateDetails() {
        var company_name = $("#company_name_input").val();
        //alert(company_name);
        var product_name_input = $("#product_name_input").val();
        var company_rating_input = $("#company_rating_input").val();
        $('#company_name').val(company_name);
        $('#product_name').val(product_name_input);
        $('#company_ratings').val(company_rating_input);
    }
</script>
<script type="text/javascript" src="<?= base_url("assets/js/popper.min.js"); ?>"></script>
<script type="text/javascript" src="<?= base_url("assets/js/bootstrap.min.js"); ?>"></script>
<script type="text/javascript" src="<?= base_url("assets/datepicker/jquery-ui.min.js"); ?>"></script>
<script type="text/javascript" src="<?= base_url("assets/js/jquery.number.min.js"); ?>"></script>
<script type="text/javascript" src="<?= base_url("assets/js/amcharts.js"); ?>"></script>
<script type="text/javascript" src="<?= base_url("assets/js/serial.js"); ?>"></script>
<script type="text/javascript" src="<?= base_url("custom-js/custom.js"); ?>"></script>

<?php require_once('calculation.php'); ?>
</body>

</html>