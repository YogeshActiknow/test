<?php
if ($_SESSION['admin_type'] == '2') {
    if (!empty($_GET['cola'])) {
        $redirect1 = 'agent/married/' . $_GET['cola'];
    } else if (!empty($this->uri->segment(4))) {
        $redirect1 = 'agent/married/' . $this->uri->segment(4);
    } else {
        $redirect1 = 'agent/';
    }
}
if (isset($id))
    $url = "married/index/" . $id . '/Y29sYU0x';
else
    $url = "agent/married/Y29sYU0x";
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    const pageType = '<?= $_GET['cola'] ?? $this->uri->segment(4) ?? 'Y29sYU0x'; ?>';
    $('input.number').number(true, 0);

    $(document).ready(function() {

        if ($('#IncomePlanning').hasClass('active') || $('#IncomePlanning').hasClass('show')) {
            $('#income_C3').val('Current');
            $('#income_D3').val('Optimized').change();
            calculationRemaining();
        }

        // Listen for tab shown event
        $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
            var target = $(e.target).attr("href"); // e.g. "#IncomePlanning"

            if (target === '#IncomePlanning') {
                $('#income_C3').val('Current');
                $('#income_D3').val('Optimized');
                calculationRemaining()
            }
        });

        $('#state').change(function() {
            $('#state_name').val($("#state option:selected").text());
        });

        // set value from EBIX Api Premium Needed.
        $(document).on('click', '.ebixPremiumNeeded', function(e) {
            var PremiumNeed = $.trim($(this).attr('getPremiumNeeded'));
            $('#intake_H54').val($.trim($(this).attr('getPremiumNeeded')));
            $('#company_name').val($.trim($(this).attr('getCompanyName')));
            $('#product_name').val($.trim($(this).attr('getProductName')));
            $('#company_ratings').val($.trim($(this).attr('getCompanyRating')));
            $('#company_name_input').val($.trim($(this).attr('getCompanyName')));
            $('#product_name_input').val($.trim($(this).attr('getProductName')));
            $('#company_rating_input').val($.trim($(this).attr('getCompanyRating')));
            var per_roth_act = $("#intake_H54a").val();
            // const fraction = per_roth_act;
            const [first, second] = per_roth_act.split('/').map(Number);

            var roth_intake = '$' + (PremiumNeed * first / 100).toFixed(2) + ' / ' + '$' + (PremiumNeed * second / 100).toFixed(2);
            // console.log('roth_intake', roth_intake);
            $("#roth_intake_H54a").val(roth_intake);
        });

        // get EBIX Api Product list.
        $('#getXMLData').click(function() {
            var clientName1 = $.trim($('#intake_H4').val());
            var clientName2 = $.trim($('#intake_K4').val());
            var clientAge1 = parseInt($('#intake_H6').val());
            var clientCurrentAge = parseInt($('#intake_show_H6').val());
            var clientAge2 = parseInt($('#intake_K6').val());
            var clientState = $.trim($('#state').val());
            var clientIncomeNeeded = $.trim($('#intake_H52').val());
            var clientMarriedJoint = $.trim($('#intake_H57').val());
            var incomeStartAge = parseInt($('#intake_H21').val());
            var incomeStartAgeSecond = parseInt($('#intake_K21').val());
            var type = $.trim($('#intake_H57').val());
            var spouse = $.trim($('#intake_spouse').val());
            if (clientAge1.length == 0) {
                intakeMarriedError('ebixDataMsg', 'danger', 'Spouse 1, Age,', 'is mandatory.');
                return false;
            } else if (clientAge2.length == 0) {
                intakeMarriedError('ebixDataMsg', 'danger', 'Spouse 2, Age,', 'is mandatory.');
                return false;
            } else if (clientState.length == 0) {
                intakeMarriedError('ebixDataMsg', 'danger', 'State,', 'is mandatory.');
                return false;
            } else if (clientIncomeNeeded.length == 0) {
                intakeMarriedError('ebixDataMsg', 'danger', 'Inflation Adj. Income Gap at Age all SSB Begin', 'is mandatory.');
                return false;
            } else {
                $.ajax({
                    url: '<?= site_url("ebixMarried"); ?>',
                    method: 'post',
                    data: {
                        clientName1: clientName1,
                        type: type,
                        incomeStartAge: incomeStartAge,
                        spouse: spouse,
                        clientName2: clientName2,
                        incomeStartAgeSecond: incomeStartAgeSecond,
                        clientAge1: clientAge1,
                        clientAge2: clientAge2,
                        clientState: clientState,
                        clientIncomeNeeded: clientIncomeNeeded,
                        clientMarriedJoint: clientMarriedJoint,
                        clientCurrentAge: clientCurrentAge,
                        requesttype: 1
                    },
                    dataType: 'html',
                    success: function(data) {
                        if (data != '') {
                            $('#ebixData').html(data);
                            $('#ebixData').show();
                            return false;
                        }
                    }
                });

            }
        });

        <?php if (isset($_GET['cola'])) {
            if ($_GET['cola'] == base64_encode("colaM1")) { ?>
                $('#type').val(10);
                $('#profile').val(3);
                // $('#intake_H26, #intake_K26').attr("disabled", false).css("color","#F8F5F0");
                event_intake_H26_K26($('#intake_H26').val('No'), 'H');
                event_intake_H26_K26($('#intake_K26').val('No'), 'K');
            <?php } else if ($_GET['cola'] == base64_encode("colaM2")) { ?>
                $('#profile').val(3);
                $('#type').val(11);
            <?php } else if ($_GET['cola'] == base64_encode("colaM3")) { ?>
                $('#profile').val(4);
                $('#type').val(12);
            <?php } else if ($_GET['cola'] == base64_encode("colaM4")) { ?>
                $('#profile').val(5);
                $('#type').val(13);
                // $('#intake_H26, #intake_K26').attr("disabled", false).css("color","#F8F5F0");
                event_intake_H26_K26($('#intake_H26').val('No'), 'H');
                event_intake_H26_K26($('#intake_K26').val('No'), 'K');
            <?php } else if ($_GET['cola'] == base64_encode("colaM5")) { ?>
                $('#profile').val(5);
                $('#type').val(14);
            <?php } else if ($_GET['cola'] == base64_encode("colaM6")) { ?>
                $('#profile').val(6);
                $('#type').val(15);
        <?php }
        } ?>

        fieldShowHide($('#type').val()); // Call fun to show/hide input fields.

        var countTabCalculation = 1; // Initialize for count.

        $('#InTakeDataTabClick').click(function() {
            countTabCalculation = 1; // Set value zero.
        });

        $('.InTakeCalculationTabClick').click(function() { // Remaining Calculation.
            if (countTabCalculation == 1) {
                $(".loader").fadeIn();
                calculationRemaining();
                $(".loader").fadeOut();
            }
            countTabCalculation = countTabCalculation + 1;
        });


        // Hide/Show input fields on profile value......
        function fieldShowHide(type) {
            
            $('#intake_H26, #intake_K26').prop('disabled', false);
            if (type == 10) {
                // Married
                $('#intake_H26').val('No').prop('disabled', true);
                $('#intake_K26').val('No').prop('disabled', true);
                event_intake_H8_K8($('#intake_H8').val('No'), 'H');
                event_intake_H8_K8($('#intake_K8').val('No'), 'K');
                $('#WITHAutomaticCOLASection, #showHide_intake_H11_text, #showHidePensionSection').hide();
            } else if (type == 11 || type == 12) {
                $('#intake_H26, #intake_K26').prop('disabled', false);
                event_intake_H8_K8($('#intake_H8').val('No'), 'H');
                event_intake_H8_K8($('#intake_K8').val('No'), 'K');
                $('#WITHAutomaticCOLASection, #showHide_intake_H11_text').hide();
            } else if (type == 13) {
                // Married one spouse already filed
                $('#intake_H26').val('No').prop('disabled', true);
                $('#intake_K26').val('No').prop('disabled', true);
                event_intake_H8_K8($('#intake_H8').val('No'), 'H');
                event_intake_H8_K8($('#intake_K8').val(), 'K');
                $('#intake_K8 option[value="No"]').attr("disabled", true);
                $('#showHide_intake_K11, #showHidePensionSection, #showHide_intake_H11_text, .showHideWITHAutomaticCOLA').hide();
            } else if (type == 14) {
                $('#intake_H26, #intake_K26').prop('disabled', false);
                event_intake_H8_K8($('#intake_H8').val('No'), 'H');
                event_intake_H8_K8($('#intake_K8').val(), 'K');
                $('#intake_K8 option[value="No"]').attr("disabled", true);
                $('#showHide_intake_K11, #showHide_intake_H11_text, .showHideWITHAutomaticCOLA').hide();
            }
        }


        function showHide_Before_1954(year, spouse) {
            if ((year < 1954) || ($('#intake_' + spouse + '5').val() === '1954-01-01')) {
                $('#intake_' + spouse + '23, #intake_' + spouse + '25').show();
            } else {
                $('#intake_' + spouse + '23, #intake_' + spouse + '25').hide();
                $('#intake_' + spouse + '23').val('No');
            }
            // Show/Hide on year 1954.....
            var self_dob = new Date($('#intake_H5').val());
            var self_year = check_val(self_dob.getFullYear());
            var spouse_dob = new Date($('#intake_K5').val());
            var spouse_year = check_val(spouse_dob.getFullYear());

            if (((self_year >= 1954) && ($('#intake_H5').val() !== '1954-01-01')) && ((spouse_year >= 1954) && ($('#intake_K5').val() !== '1954-01-01'))) {
                $('.showHide_1954').hide();
                if (($('#type').val() == 10) || ($('#type').val() == 13)) {
                    $('#showHide_1954_HR').hide();
                } else {
                    $('#showHide_1954_HR').show();
                }
            } else {
                $('.showHide_1954, #showHide_1954_HR').show();
            }
        }

        function getType() {
            alert('ab');
        }

        <?php if (!empty($clientID)) { ?> // For Update Client Info.
            var clientID = <?= $clientID ?>;
            $('#id').val(clientID);
            if (clientID != '') {
                $.ajax({
                    url: '<?= site_url("married/fetchEditEnrollment"); ?>',
                    method: 'POST',
                    data: {
                        clientID: clientID
                    },
                    dataType: 'json',
                    success: function(data) {
                        //alert("ab");
                        $("#save_intake_married_btn span").text('Update & Continue');
                        $('#profile').val(data.profile);
                        $('#type').val(data.type);
                        fieldShowHide(data.type);
                        var self_dob = new Date(data.intake_H5);
                        var self_year = self_dob.getFullYear();
                        var spouse_dob = new Date(data.intake_K5);
                        var spouse_year = spouse_dob.getFullYear();
                        var intake_H23 = (data.intake_H23 == null) ? "No" : "Yes";
                        var intake_K23 = (data.intake_K23 == null) ? "No" : "Yes";
                        var intake_H29 = (data.intake_H29 == null) ? "No" : "Yes";
                        var intake_K29 = (data.intake_K29 == null) ? "No" : "Yes";

                        // API's data
                        var prob1a = data.getProb?.prob8 ?? '';
                        var prob1b = data.getProbTwo?.prob8 ?? '';
                        var prob1c = data.getProbThree?.prob8 ?? '';

                        var prob2a = data.getProb?.prob1 ?? '';
                        var prob2b = data.getProbTwo?.prob1 ?? '';
                        var prob2c = data.getProbThree?.prob1 ?? '';

                        var prob3a = data.getProb?.prob4 ?? '';
                        var prob3b = data.getProbTwo?.prob4 ?? '';
                        var prob3c = data.getProbThree?.prob4 ?? '';

                        var prob4a = data.getProb?.prob6 ?? '';
                        var prob4b = data.getProbTwo?.prob6 ?? '';
                        var prob4c = data.getProbThree?.prob6 ?? '';

                        var prob5a = data.getProb?.prob2 ?? '';
                        var prob5b = data.getProbTwo?.prob2 ?? '';
                        var prob5c = data.getProbThree?.prob2 ?? '';

                        var prob6a = data.getProb?.prob3 ?? '';
                        var prob6b = data.getProbTwo?.prob3 ?? '';
                        var prob6c = data.getProbThree?.prob3 ?? '';

                        var prob7a = data.getProb?.prob5 ?? '';
                        var prob7b = data.getProbTwo?.prob5 ?? '';
                        var prob7c = data.getProbThree?.prob5 ?? '';

                        var prob8a = data.getProb?.prob7 ?? '';
                        var prob8b = data.getProbTwo?.prob7 ?? '';
                        var prob8c = data.getProbThree?.prob7 ?? '';

                        var prob9a = data.getProb?.prob9 ?? '';
                        var prob9b = data.getProbTwo?.prob9 ?? '';
                        var prob9c = data.getProbThree?.prob9 ?? '';

                        var prob_C14 = data.getProb?.sustainable_withdrawal_rate ?? '';
                        var prob_E14 = data.getProbTwo?.sustainable_withdrawal_rate ?? '';
                        var prob_D14 = data.getProbThree?.sustainable_withdrawal_rate ?? '';

                        var prob_C15 = data.getProb?.actual_sustainable_income ?? '';
                        var prob_E15 = data.getProbTwo?.actual_sustainable_income ?? '';
                        var prob_D15 = data.getProbThree?.actual_sustainable_income ?? '';

                        var prob_C18 = data.getProb?.income_variance_vs_goal ?? '';
                        var prob_E18 = data.getProbTwo?.income_variance_vs_goal ?? '';
                        var prob_D18 = data.getProbThree?.income_variance_vs_goal ?? '';

                        var prob_C19 = data.getProb?.desired_withdrawal_rate ?? '';
                        var prob_E19 = data.getProbTwo?.desired_withdrawal_rate ?? '';
                        var prob_D19 = data.getProbThree?.desired_withdrawal_rate ?? '';

                        var prob_C20 = data.getProb?.actual_probability_of_success ?? '';
                        var prob_E20 = data.getProbTwo?.actual_probability_of_success ?? '';
                        var prob_D20 = data.getProbThree?.actual_probability_of_success ?? '';

                        var prob_C21 = data.getProb?.earliest_year_failure ?? '';
                        var prob_E21 = data.getProbTwo?.earliest_year_failure ?? '';
                        var prob_D21 = data.getProbThree?.earliest_year_failure ?? '';

                        var opOutputC23 = data.opOutput_C23;

                        $('#intake_H52, #intake_H55').val(opOutputC23);


                        // Api's data end

                        $('#intake_H23').val(data.intake_H23);
                        $('.income_goal').val(data.income_goal);

                        $('#intake_K23').val(data.intake_K23);
                        $('#annual_fee').val(data.annual_fee);
                        $('#intake_H29').val(data.intake_H29);
                        $('#intake_K29').val(data.intake_K29);
                        // assignValuesByYear(self_year, 'H');
                        // assignValuesByYear(spouse_year, 'K');
                        assignValuesByYear(self_dob, 'H');
                        assignValuesByYear(spouse_dob, 'K');
                        event_intake_H8_K8(data.intake_H8, 'H');
                        event_intake_H8_K8(data.intake_K8, 'K');
                        setVal_intake_H16_K16(data.intake_H8, 'H');
                        setVal_intake_H16_K16(data.intake_K8, 'K');
                        check_event_H23_K23('H');
                        check_event_H23_K23('K');
                        event_intake_H26_K26(data.intake_H26, 'H');
                        event_intake_H26_K26(data.intake_K26, 'K');
                        changeHTMLintake_H53(data.intake_H53);
                        // if((data.type == 10) || (data.type == 13)){
                        //     $('#intake_H26, #intake_K26').attr("disabled", false).css("color","#F8F5F0");
                        // }
                        // console.log('prob1a',prob1a);

                        // Api's data
                        $('#prob_C23').val(prob1a);
                        $('#prob_D23N').val(prob1b);
                        $('#intake_H38').val(data.intake_H38);

                        $('#monthly_benefit_spouse_one').val(data.monthly_benefit_spouse_one);
                        $('#monthly_benefit_spouse_two').val(data.monthly_benefit_spouse_two);
                        $('.intake_H38').val(data.intake_H54a);
                        $('.intake_H38t').val(data.roth_intake_H54a);
                        $('#intake_K38').val(data.intake_K38);
                        $('#intake_H38t').val(data.intake_H38t);
                        $('#intake_K38t').val(data.intake_K38t);
                        $('#prob_E23').val(prob1c);
                        $('#prob_C24').val(prob2a);
                        $('#prob_D24N').val(prob2b);
                        $('#prob_E24').val(prob2c);
                        $('#prob_C25').val(prob3a);
                        $('#prob_D25N').val(prob3b);
                        $('#prob_E25').val(prob3c);
                        $('#prob_C26').val(prob4a);
                        $('#prob_D26').val(prob4b);
                        $('#prob_E26').val(prob4c);
                        $('#prob_C27').val(prob5a);
                        $('#prob_D27').val(prob5b);
                        $('#prob_E27').val(prob5c);
                        $('#prob_C28').val(prob6a);
                        $('#prob_D28').val(prob6b);
                        $('#prob_E28').val(prob6c);
                        $('#prob_C29').val(prob7a);
                        $('#prob_D29').val(prob7b);
                        $('#prob_E29').val(prob7c);
                        $('#prob_C30').val(prob8a);
                        $('#prob_D30').val(prob8b);
                        $('#prob_E30').val(prob8c);
                        $('#prob_C31').val(prob9a);
                        $('#prob_D31').val(prob9b);
                        $('#prob_E31').val(prob9c);

                        $('#prob_C14').val(intake_H44);
                        $('#prob_E14').val(intake_H46);
                        $('#prob_D14').val('N/A');



                        $('#prob_D15').val(opOutput_C23);



                        $('#prob_D18').val('0');



                        $('#prob_D19').val('N/A');

                        $('#prob_C20').val(prob_C20);
                        $('#prob_E20').val(prob_E20);
                        $('#prob_D20').val(100);

                        $('#prob_C21').val(prob_C21 + ' Years');
                        $('#prob_E21').val(prob_E21 + ' Years');
                        $('#prob_D21').val('Never');

                        // Api's data end

                        $('#state').val(data.state);
                        $("#excess_capital_ratio").val(data.excess_capital_ratio);
                        $('#state_name').val(data.state_name);
                        $('#intake_H4').val(data.intake_H4);
                        $('#intake_K4').val(data.intake_K4);
                        $('#intake_H5').val(data.intake_H5);
                        $('#intake_K5').val(data.intake_K5);
                        showHide_Before_1954(self_year, 'H');
                        showHide_Before_1954(spouse_year, 'K');
                        $('#intake_H6').val(data.intake_H6);
                        $('#intake_K6').val(data.intake_K6);
                        $('#intake_show_H6').val(parseFloat(data.intake_H6).toFixed(2));
                        $('#intake_show_K6').val(parseFloat(data.intake_K6).toFixed(2));
                        $('#intake_H7').val(data.intake_H7);

                        $('#intake_K7').val(data.intake_K7);
                        $('#intake_H8').val(data.intake_H8);
                        $('#intake_K8').val(data.intake_K8);
                        $('#intake_H9').val(data.intake_H9);
                        $('#intake_K9').val(data.intake_K9);
                        $('#intake_H10').val(data.intake_H10);
                        $('#intake_K10').val(data.intake_K10);
                        $('#intake_H11').val(data.intake_H11);
                        $('#intake_K11').val(data.intake_K11);
                        $('#intake_H13, #intake_show_H13').val(data.intake_H13);
                        $('#intake_K13, #intake_show_K13').val(data.intake_K13);
                        $('#intake_H14, #intake_show_H14').val(data.intake_H14);
                        $('#intake_K14, #intake_show_K14').val(data.intake_K14);
                        $('#intake_H15, #intake_show_H15').val(data.intake_H15);
                        $('#intake_K15, #intake_show_K15').val(data.intake_K15);
                        $('#intake_H16').val(data.intake_H16);
                        $('#intake_K16').val(data.intake_K16);
                        $('#intake_H18').val(data.intake_H18);
                        $('#intake_K18').val(data.intake_K18);
                        $('#intake_H19').val(data.intake_H19);
                        $('#intake_K19').val(data.intake_K19);
                        $('#intake_H20').val(data.intake_H20);
                        $('#intake_K20').val(data.intake_K20);
                        $('#intake_H21').val(data.intake_H21);
                        $('#intake_K21').val(data.intake_K21);
                        $('#intake_H25').val(data.intake_H25);
                        $('#intake_K25').val(data.intake_K25);
                        $('#intake_H26').val(data.intake_H26);
                        $('#intake_K26').val(data.intake_K26);
                        $('#intake_H27').val(data.intake_H27);
                        $('#intake_K27').val(data.intake_K27);
                        $('#intake_H28').val(data.intake_H28);
                        $('#intake_K28').val(data.intake_K28);
                        $('#intake_H30').val(data.intake_H30);
                        $('#intake_K30').val(data.intake_K30);
                        $('#intake_H31, #intake_show_H31').val(data.intake_H31);
                        $('#intake_K31, #intake_show_K31').val(data.intake_K31);
                        $('#intake_H33').val(data.intake_H33);
                        $('#intake_K33').val(data.intake_K33);
                        $('#intake_H34').val(data.intake_H34);
                        $('#intake_K34').val(data.intake_K34);
                        $('#intake_H35').val(data.intake_H35);
                        $('#intake_K35').val(data.intake_K35);
                        $('#intake_H36').val(data.intake_H36);
                        $('#intake_K36').val(data.intake_K36);
                        $('#intake_H37').val(data.intake_H37);
                        $('#intake_K37').val(data.intake_K37);
                        $('#intake_H39').val(data.intake_H39);
                        $('#intake_H40').val(data.intake_H40);
                        $('#intake_H41').val(data.intake_H41);
                        $('#intake_H42').val(data.intake_H42);
                        $('#intake_H43').val(data.intake_H43);
                        $('#intake_H49').val(data.intake_H49);
                        $('#intake_H51').val(data.intake_H51);
                        $('#intake_H53').val(data.intake_H53);
                        $('#intake_H54').val(data.intake_H54);
                        $('#intake_H54a').val(data.intake_H54a);
                        $('#roth_intake_H54a').val(data.roth_intake_H54a);
                        $('#intake_H56').val(data.intake_H56);
                        $('#intake_H57').val(data.intake_H57);
                        $('#company_name').val(data.company_name);
                        $('#product_name').val(data.product_name);
                        $('#company_ratings').val(data.company_ratings);
                        $('#company_name_input').val(data.company_name);
                        $('#product_name_input').val(data.product_name);
                        $('#company_rating_input').val(data.company_ratings);
                        $('#income_C3').val(data.income_C3);
                        $('#income_D3').val(data.income_D3);
                        $('#income_goal').val(data.income_goal);

                        $('#intake_H40b').val(data.intake_H40b);

                        $('#intake_H35tax').val(data.intake_H35tax);
                        $('#intake_K35tax').val(data.intake_K35tax);
                        $('#intake_H36age').val(data.intake_H36age);
                        $('#intake_K36age').val(data.intake_K36age);

                        $('#intake_H43s').val(data.intake_H43s);
                        $("#intake_H40a").val(data.intake_H40a);
                        $("#intake_spouse").val(data.intake_spouse);

                        calculationIntakeData();
                    }
                });
            }
        <?php } ?>

        function handleDateChange(value, year, type) {
            $(".loader").fadeIn();
            
            let age = YEARFRAC(value);

            $('#intake_' + type + '6').val(age);
            $('#intake_show_' + type + '6').val(parseFloat(age).toFixed(2));

            assignValuesByYear(value, type);
            showHide_Before_1954(year, type);

            $(".loader").fadeOut();
        }

        $('#intake_H5').datepicker({
            onSelect: function(value, ui) {
                $(".loader").fadeIn();
                var age = YEARFRAC(value);
                $('#intake_H6').val(age);
                $('#intake_show_H6').val(parseFloat(age).toFixed(2));
                // assignValuesByYear(ui.selectedYear, 'H');
                assignValuesByYear(value, 'H');
                showHide_Before_1954(ui.selectedYear, 'H');
                $(".loader").fadeOut();
            },
            maxDate: '+0d',
            changeMonth: true,
            changeYear: true,
            //yearRange: "1954:+nn",
            defaultDate: '-65yr',
            dateFormat: 'yy-mm-dd',
        });

        $('#intake_H5').on('change blur', function () {
            let value = $(this).val();

            if (value) {
                let date = new Date(value);
                let year = date.getFullYear();

                handleDateChange(value, year, 'H');
            }
        });


        $('#intake_K5').datepicker({
            onSelect: function(value, ui) {
                $(".loader").fadeIn();
                var age = YEARFRAC(value);
                $('#intake_K6').val(age);
                $('#intake_show_K6').val(parseFloat(age).toFixed(2));
                // assignValuesByYear(ui.selectedYear, 'K');
                assignValuesByYear(value, 'K');
                showHide_Before_1954(ui.selectedYear, 'K');
                $(".loader").fadeOut();
            },
            maxDate: '+0d',
            changeMonth: true,
            changeYear: true,
            //yearRange: "1954:+nn",
            defaultDate: '-65yr',
            dateFormat: 'yy-mm-dd'
        });

        $('#intake_K5').on('change blur', function () {
            let value = $(this).val();

            if (value) {
                let date = new Date(value);
                let year = date.getFullYear();

                handleDateChange(value, year, 'K');
            }
        });

        function YEARFRAC(dob) {
            var today = new Date();
            var DOB = new Date(dob);
            var DOB_day = DOB.getDate();
            var DOB_month = DOB.getMonth() + 1;
            var DOB_year = DOB.getFullYear();
            var today_day = today.getDate();
            var today_month = today.getMonth() + 1;
            var today_year = today.getFullYear();
            var diff_year = check_val((parseInt(today_year) - parseInt(DOB_year)) * 360);
            var diff_month = check_val((parseInt(today_month) - parseInt(DOB_month)) * 30);
            var diff_day = check_val(parseInt(today_day) - parseInt(DOB_day));
            var age = check_val((parseFloat(diff_day) + parseFloat(diff_month) + parseFloat(diff_year)) / 360);
            if ($('#profile').val() == 6) {
                return parseFloat(age).toFixed(3);
            } else if ($('#profile').val() == 5) {
                return parseFloat(age);
            } else {
                return parseFloat(age).toFixed(2);
            }
        }

        $('#intake_H8').change(function() {
            event_intake_H8_K8($(this).val(), 'H');
            setVal_intake_H16_K16($(this).val(), 'H');
        });

        $('#intake_H37').on('input change paste', function() {
            var rothPercentage = $("#intake_H38").val();
            var splitValue = rothPercentage.split("/");
            var firstRothValue = parseFloat(splitValue[0]);
            var secondRothValue = (splitValue[1]);
            var getMainSelectedValue = $("#intake_H37").val();

            var FirstRothAmount = (firstRothValue / 100) * getMainSelectedValue;
            var SecondRothAmount = (secondRothValue / 100) * getMainSelectedValue;
            var rothFinalData = '$' + Math.round(FirstRothAmount).toLocaleString() + '/$' + Math.round(SecondRothAmount).toLocaleString();

            $('#intake_H38t').val(rothFinalData);
            $("#intake_H38").trigger("change");
        });
        $('#intake_H38').change(function() {
            var rothPercentage = $(this).val();
            var splitValue = rothPercentage.split("/");
            var firstRothValue = parseFloat(splitValue[0]);
            var secondRothValue = (splitValue[1]);
            var getMainSelectedValue = $("#intake_H37").val();

            var FirstRothAmount = (firstRothValue / 100) * getMainSelectedValue;
            var SecondRothAmount = (secondRothValue / 100) * getMainSelectedValue;
            var rothFinalData = '$' + Math.round(FirstRothAmount).toLocaleString() + '/$' + Math.round(SecondRothAmount).toLocaleString();

            $('#intake_H38t').val(rothFinalData);

        });
        $('#intake_K37').on('input change paste', function() {
            var rothPercentage = $("#intake_K38").val();
            var splitValue = rothPercentage.split("/");
            var firstRothValue = parseFloat(splitValue[0]);
            var secondRothValue = (splitValue[1]);
            var getMainSelectedValue = $("#intake_K37").val();

            var FirstRothAmount = (firstRothValue / 100) * getMainSelectedValue;
            var SecondRothAmount = (secondRothValue / 100) * getMainSelectedValue;
            var rothFinalData = '$' + Math.round(FirstRothAmount).toLocaleString() + '/$' + Math.round(SecondRothAmount).toLocaleString();
            $('#intake_K38t').val(rothFinalData);

            $("#intake_K38").trigger("change");
        });
        $('#intake_K38').change(function() {
            var rothPercentage = $(this).val();
            var splitValue = rothPercentage.split("/");
            var firstRothValue = parseFloat(splitValue[0]);
            var secondRothValue = (splitValue[1]);
            var getMainSelectedValue = $("#intake_K37").val();

            var FirstRothAmount = (firstRothValue / 100) * getMainSelectedValue;
            var SecondRothAmount = (secondRothValue / 100) * getMainSelectedValue;
            var rothFinalData = '$' + Math.round(FirstRothAmount).toLocaleString() + '/$' + Math.round(SecondRothAmount).toLocaleString();
            $('#intake_K38t').val(rothFinalData);

        });
        $('#intake_H54').on('input change paste', function() {
            var rothPercentage = $("#intake_H54a").val();
            var splitValue = rothPercentage.split("/");
            var firstRothValue = parseFloat(splitValue[0]);
            var secondRothValue = (splitValue[1]);
            var getMainSelectedValue = $("#intake_H54").val();

            var FirstRothAmount = (firstRothValue / 100) * getMainSelectedValue;
            var SecondRothAmount = (secondRothValue / 100) * getMainSelectedValue;
            var rothFinalData = '$' + Math.round(FirstRothAmount).toLocaleString() + '/$' + Math.round(SecondRothAmount).toLocaleString();

            $('#roth_intake_H54a').val(rothFinalData);

            $('#intake_H54a').trigger('change');
        });
        $('#intake_H54a').change(function() {
            var rothPercentage = $(this).val();
            var splitValue = rothPercentage.split("/");
            var firstRothValue = parseFloat(splitValue[0]);
            var secondRothValue = (splitValue[1]);
            var getMainSelectedValue = $("#intake_H54").val();

            var FirstRothAmount = (firstRothValue / 100) * getMainSelectedValue;
            var SecondRothAmount = (secondRothValue / 100) * getMainSelectedValue;
            var rothFinalData = '$' + Math.round(FirstRothAmount).toLocaleString() + '/$' + Math.round(SecondRothAmount).toLocaleString();

            $('#roth_intake_H54a').val(rothFinalData);

        });
        $('#intake_K8').change(function() {
            event_intake_H8_K8($(this).val(), 'K');
            setVal_intake_H16_K16($(this).val(), 'K');
        });

        check_event_H23_K23('H');
        check_event_H23_K23('K');
        $('#intake_H23').change(function() {
            event_intake_H23_K23($(this).val(), 'H');
        });
        $('#intake_K23').change(function() {
            event_intake_H23_K23($(this).val(), 'K');
        });
        $('#intake_H26').change(function() {
            event_intake_H26_K26($(this).val(), 'H');
        });
        $('#intake_K26').change(function() {
            event_intake_H26_K26($(this).val(), 'K');
        });
        $('#intake_H29').change(function() {
            event_intake_H29_K29($(this).val(), 'H');
        });
        $('#intake_K29').change(function() {
            event_intake_H29_K29($(this).val(), 'K');
        });
        $('#intake_H53').change(function() {
            changeHTMLintake_H53($(this).val());
        });

        function setVal_intake_H16_K16(value, spouse) {
            // if (($('#profile').val() == 5 || $('#profile').val() == 6) && (value == "Yes")) {
            //     $('#intake_' + spouse + '16').val(0).css("color", "#F8F5F0");
            // } else {
                var DOB = new Date($('#intake_' + spouse + '5').val());
                // $('#intake_' + spouse + '16').val(yearRange(DOB.getFullYear())).css("color", "#495057");
                $('#intake_' + spouse + '16').val(yearRange(DOB)).css("color", "#495057");
            // }
        }

        function check_event_H23_K23(spouse) {
            if (($('#profile').val() == 5) || ($('#profile').val() == 6)) {
                $('#intake_' + spouse + '23').removeAttr("disabled").css("color", "#495057");
                event_intake_H23_K23($('#intake_' + spouse + '23').val(), spouse);
            }
        }

        // Create function for events........
        function event_intake_H8_K8(option, spouse) {
            if (option == 'Yes') {
                $('#intake_' + spouse + '9').removeAttr("disabled").css("color", "#495057");
                $('#intake_' + spouse + '10').prop("readonly", false).css("color", "#495057");
                $('#intake_' + spouse + '11').prop("readonly", true).css("color", "#F8F5F0");

                if (($('#profile').val() == 3) || ($('#profile').val() == 4)) {
                    $('#intake_' + spouse + '23, #intake_' + spouse + '25').attr("disabled", true).css("color", "#F8F5F0");
                } else {
                    $('#intake_' + spouse + '23').removeAttr("disabled").css("color", "#495057");
                    $('#intake_' + spouse + '18, #intake_' + spouse + '19, #intake_' + spouse + '20, #intake_' + spouse + '21').val(0);
                    event_intake_H23_K23($('#intake_' + spouse + '23').val(), spouse);
                }
            } else {
                $('#intake_' + spouse + '9').attr("disabled", true).css("color", "#F8F5F0");
                $('#intake_' + spouse + '10').prop("readonly", true).css("color", "#F8F5F0");
                $('#intake_' + spouse + '11').prop("readonly", false).css("color", "#495057");

                if (($('#profile').val() == 3) || ($('#profile').val() == 4)) {
                    $('#intake_' + spouse + '23').removeAttr("disabled").css("color", "#495057");
                    event_intake_H23_K23($('#intake_' + spouse + '23').val(), spouse);
                }
            }
        }

        function event_intake_H23_K23(option, spouse) {
            if (option == "Yes") {
                $('#intake_' + spouse + '25').removeAttr("disabled").css("color", "#495057");
            } else {
                $('#intake_' + spouse + '25').attr("disabled", true).css("color", "#F8F5F0");
            }
        }

        function event_intake_H26_K26(option, spouse) {
            if (option == 'Yes') {
                $('#intake_' + spouse + '27, #intake_' + spouse + '28, #intake_' + spouse + '29').removeAttr("disabled").css("color", "#495057");
                event_intake_H29_K29($('#intake_' + spouse + '29').val(), spouse);
            } else {
                $('#intake_' + spouse + '27, #intake_' + spouse + '28, #intake_' + spouse + '29, #intake_' + spouse + '30, #intake_' + spouse + '31, #intake_show_' + spouse + '31').attr("disabled", true).css("color", "#F8F5F0");
            }
        }

        function event_intake_H29_K29(option, spouse) {
            if (option == 'Public') {
                $('#intake_' + spouse + '30, #intake_' + spouse + '31, #intake_show_' + spouse + '31').removeAttr("disabled").css("color", "#495057");
            } else {
                $('#intake_' + spouse + '30, #intake_' + spouse + '31, #intake_show_' + spouse + '31').attr("disabled", true).css("color", "#F8F5F0");
            }
        }

        function changeHTMLintake_H53(value) {
            if (value == 1) {
                $(".textInsurance").html('Single Premium Immediate Annuity (SPIA)');
            } else if (value == 2) {
                $(".textInsurance").html('Deferred Annuity with Income Rider (DAIR)');
            } else {
                $(".textInsurance").html('Deferred Income Annuity (DIA)');
            }
        } // End...


        // Event on focusout (Call calcluation function) ........................
        $('#intake_H10, #intake_K10, #intake_H11, #intake_K11, #intake_H27, #intake_K27, #intake_H30, #intake_K30, #intake_H33, #intake_K33, #intake_H35, #intake_K35, #intake_H39, #intake_H54').focusout(function() {
            $(".loader").fadeIn();
            calculationIntakeData();
            $(".loader").fadeOut();
        });

        // Event on change (Call calcluation function) ........................
        $('#intake_H8, #intake_K8, #intake_H18, #intake_K18, #intake_H21, #intake_K21, #intake_H26, #intake_K26, #intake_H29, #intake_K29').change(function() {
            $(".loader").fadeIn();
            calculationIntakeData();
            $(".loader").fadeOut();
        });

        $('#intake_H57').change(function() {
            $('#ebixData').hide();
            return false;
        });

        function autoSelectAge() {
            var profile = $('#profile').val();
            var intake_K8 = $('#intake_K8').val();
            var intake_K9 = $('#intake_K9').val();

            if (profile == '5' && intake_K8 === 'Yes') {
                var age = intake_K9;

                ['intake_K19','intake_K20','intake_K21'].forEach(function(id){
                    var select = document.getElementById(id);

                    for (var i = 0; i < select.options.length; i++) {
                        var text = select.options[i].text;

                        if (text.includes(',')) {
                            var cleanText = text.split(',')[0].trim();
                            select.options[i].text = cleanText;
                            text = cleanText; // update for comparison
                        }

                        if (text == age) {
                            select.selectedIndex = i;
                        }
                        // if (select.options[i].text.includes(age)) { // FIXED
                        //     select.selectedIndex = i;
                        //     break;
                        // }
                    }

                    $(select).prop('disabled', true);
                });
            } else {
                // agar condition false ho jaye toh enable bhi kar de
                ['intake_K19','intake_K20','intake_K21'].forEach(function(id){
                    $('#' + id).prop('disabled', false);
                });
            }
        }
        $('#intake_K8, #intake_K9, #profile').on('change', function(){
            autoSelectAge();
        });
        var ajax_H44_val = 0;
        // Create function for all calculation...........................
        async function calculationIntakeData() {
            var profile = $('#profile').val();
            var intake_H6 = $('#intake_H6').val();
            var intake_K6 = $('#intake_K6').val();
            var intake_H8 = $('#intake_H8').val();
            var intake_K8 = $('#intake_K8').val();
            var intake_H9 = getValueFRA($('#intake_H9').val());
            var intake_K9 = getValueFRA($('#intake_K9').val());
            var intake_H10 = check_val($('#intake_H10').val());
            var intake_K10 = check_val($('#intake_K10').val());
            var intake_H11 = check_val($('#intake_H11').val());
            var intake_K11 = check_val($('#intake_K11').val());
            var intake_H26 = $('#intake_H26').val();
            var intake_K26 = $('#intake_K26').val();
            var intake_H27 = check_val($('#intake_H27').val());
            var intake_K27 = check_val($('#intake_K27').val());
            var intake_H29 = $('#intake_H29').val();
            var intake_K29 = $('#intake_K29').val();
            var intake_H30 = check_val($('#intake_H30').val());
            var intake_K30 = check_val($('#intake_K30').val());
            var intake_H33 = check_val($('#intake_H33').val());
            var intake_K33 = check_val($('#intake_K33').val());
            var intake_H35 = check_val($('#intake_H35').val());
            var intake_H35tax = check_val($('#intake_H35tax').val());
            var intake_K35tax = check_val($('#intake_K35tax').val());
            var intake_K35 = check_val($('#intake_K35').val());
            var intake_H39 = check_val($('#intake_H39').val());
            var intake_H41 = $('#intake_H41').val();
            var intake_H42 = $('#intake_H42').val();
            var intake_annual_fee = $("#annual_fee").val();
            var intake_H43 = $('#intake_H43').val();
            var intake_H54 = check_val($('#intake_H54').val());
            var intake_H54a = check_val($('#intake_H54a').val());
            var roth_intake_H54a = check_val($('#roth_intake_H54a').val());

            console.log("profile",profile);
            if (profile == '5' && intake_K8 === 'Yes') {
                var age = intake_K9;

                ['intake_K19','intake_K20','intake_K21'].forEach(function(id){
                    var select = document.getElementById(id);

                    for (var i = 0; i < select.options.length; i++) {
                        var text = select.options[i].text;

                        if (text.includes(',')) {
                            var cleanText = text.split(',')[0].trim();
                            select.options[i].text = cleanText;
                            text = cleanText; // update for comparison
                        }

                        if (text == age) {
                            select.selectedIndex = i;
                        }
                    }            

                    $(select).prop('disabled', true);
                });
            }

            // intake H13/K13.............................................            
            var intake_H13 = (intake_H8 == "Yes") ? intake_H10 : intake_H11;
            var intake_K13 = (intake_K8 == "Yes") ? intake_K10 : intake_K11;

            $('#intake_H13, #intake_show_H13').val(intake_H13);
            $('#intake_K13, #intake_show_K13').val(intake_K13);

            // intake H31/K31.............................................
            var intake_H31 = check_val(Math.min(getIntake_H31_K31(intake_H30), (parseFloat(0.5) * parseFloat(intake_H27))));

            var intake_K31 = check_val(Math.min(getIntake_H31_K31(intake_K30), (parseFloat(0.5) * parseFloat(intake_K27))));
            $('#intake_H31, #intake_show_H31').val(intake_H31);
            $('#intake_K31, #intake_show_K31').val(intake_K31);
            // console.log("intake_H31",intake_H31);
            // console.log("intake_K31",intake_K31);
            intake_H31 = 0;
            intake_K31 = 0;
            

            // intake H14/K14.............................................
            var intake_H14 = (intake_H26 == "Yes" && intake_H29 == "Public") ? Math.max(check_val(parseFloat(intake_H13) - parseFloat(intake_H31)), 0) : Math.max(intake_H13, 0);

            // console.log("intake_H14",intake_H14);
            

            var intake_K14 = (intake_K26 == "Yes" && intake_K29 == "Public") ? Math.max(check_val(parseFloat(intake_K13) - parseFloat(intake_K31)), 0) : Math.max(intake_K13, 0);

            $('#intake_H14, #intake_show_H14').val(intake_H14);
            $('#intake_K14, #intake_show_K14').val(intake_K14);

            var self_dob = new Date($('#intake_H5').val());
            var self_year = self_dob.getFullYear();
            var spouse_dob = new Date($('#intake_K5').val());
            var spouse_year = spouse_dob.getFullYear();

            if (intake_H8 == 'Yes') {
                await benefitFactorRatio(self_year, intake_H9, intake_H14, 'H');
            }
            if (intake_K8 == 'Yes') {
                await benefitFactorRatio(spouse_year, intake_K9, intake_K14, 'K');
            }

            intake_H13 = parseFloat($('#intake_H13').val());
            intake_K13 = parseFloat($('#intake_K13').val());

            // intake H15/K15.............................................
            // if (intake_H26 == "Yes" && intake_H29 == "Public" && (parseFloat(intake_H13) + (parseFloat(2 / 3) * parseFloat(intake_H27))) < (parseFloat(0.5) * parseFloat(intake_K13))) {
            //     var intake_H15 = check_val((parseFloat(0.5) * parseFloat(intake_K13)) - (parseFloat(intake_H13) + (parseFloat(2 / 3) * parseFloat(intake_H27))));
            // } else {
            //     if (intake_H26 == "Yes" && intake_H29 == "Public" && (parseFloat(intake_H13) + (parseFloat(2 / 3) * parseFloat(intake_H27))) >= (parseFloat(0.5) * parseFloat(intake_K13))) {
            //         var intake_H15 = 0;
            //     } else {
            //         if (parseFloat(intake_H13) < ((parseFloat(0.5) * parseFloat(intake_K13)))) {
            //             var intake_H15 = check_val((parseFloat(0.5) * parseFloat(intake_K13)) - parseFloat(intake_H13));
            //         } else {
            //             var intake_H15 = 0;
            //         }
            //     }
            // }

            // if (intake_K26 == "Yes" && intake_K29 == "Public" && (parseFloat(intake_K13) + (parseFloat(2 / 3) * parseFloat(intake_K27))) < (parseFloat(0.5) * parseFloat(intake_H13))) {
            //     var intake_K15 = check_val((parseFloat(0.5) * parseFloat(intake_H13)) - (parseFloat(intake_K13) + (parseFloat(2 / 3) * parseFloat(intake_K27))));
            // } else {
            //     if (intake_K26 == "Yes" && intake_K29 == "Public" && (parseFloat(intake_K13) + (parseFloat(2 / 3) * parseFloat(intake_K27))) >= (parseFloat(0.5) * parseFloat(intake_H13))) {
            //         var intake_K15 = 0;
            //     } else {
            //         if (parseFloat(intake_K13) < ((parseFloat(0.5) * parseFloat(intake_H13)))) {
            //             var intake_K15 = check_val((parseFloat(0.5) * parseFloat(intake_H13)) - parseFloat(intake_K13));
            //         } else {
            //             var intake_K15 = 0;
            //         }
            //     }
            // }

            let ssbSpouse1 = intake_H13;
            let ssbSpouse2 = intake_K13;

            intake_H15 = (ssbSpouse1 >= ssbSpouse2 / 2) ? 0 : (ssbSpouse2 / 2 - ssbSpouse1);
            intake_K15 = (ssbSpouse2 >= ssbSpouse1 / 2) ? 0 : (ssbSpouse1 / 2 - ssbSpouse2);

            $('#intake_H15, #intake_show_H15').val(intake_H15);
            $('#intake_K15, #intake_show_K15').val(intake_K15);

            // intake H24/K24.........................................
            var intake_H24 = getValueFRA($('#intake_H16').val());
            var intake_K24 = getValueFRA($('#intake_K16').val());
            $('#intake_H24').val(intake_H24);
            $('#intake_K24').val(intake_K24);


            // intake H44.............................................
            if (intake_H41 != '' || intake_H42 != '' || intake_H43 != '') {

                var ajax_H44, ajax_H45 = '';
                $.ajax({
                    url: '<?= site_url("married/getIntake_H44_H45"); ?>',
                    method: 'POST',
                    data: {
                        intake_H41: intake_H41,
                        intake_H42: intake_H42,
                        intake_H43: intake_H43,
                        intake_annual_fee: intake_annual_fee
                    },
                    async: false,
                    global: false,
                    dataType: 'json',
                    success: function(data) {
                        ajax_H44 = data['intake_H44'].intake_H44;
                        ajax_H45 = data['intake_H45'].intake_H45;
                    }
                });
                //alert(ajax_H44)
                ajax_H44_val = check_val(ajax_H44);
                var intake_H44 = check_val(ajax_H44);

                var intake_H45 = check_val(ajax_H45);

            }

            var FRAintake_H16 = getValueFRA($('#intake_H16').val());
            var FRAintake_K16 = getValueFRA($('#intake_K16').val());
            var FRAintake_H18 = getValueFRA($('#intake_H18 option:selected').text());
            var FRAintake_K18 = getValueFRA($('#intake_K18 option:selected').text());
            var FRAintake_H20 = getValueFRA($('#intake_H20 option:selected').text());
            var FRAintake_K20 = getValueFRA($('#intake_K20 option:selected').text());
            var FRAintake_H21 = getValueFRA($('#intake_H21 option:selected').text());
            var FRAintake_K21 = getValueFRA($('#intake_K21 option:selected').text());
            var FRAintake_H19 = getValueFRA($('#intake_H19 option:selected').text());
            var FRAintake_K19 = getValueFRA($('#intake_K19 option:selected').text());

            var FRA_H20 = FRA_H46_H47($('#intake_H20 option:selected').text());
            var FRA_K20 = FRA_H46_H47($('#intake_K20 option:selected').text());
            var FRA_H18 = FRA_H46_H47($('#intake_H18 option:selected').text());
            var FRA_K18 = FRA_H46_H47($('#intake_K18 option:selected').text());

            if (profile <= 5) {
                var BridgePeriodStart = Math.min(check_val(parseFloat(FRAintake_H18) - parseFloat(intake_H6)), check_val(parseFloat(FRAintake_K18) - parseFloat(intake_K6)));
                var BridgePeriodAlter = Math.max(check_val(parseFloat(FRAintake_H20) - parseFloat(intake_H6)), check_val(parseFloat(FRAintake_K20) - parseFloat(intake_K6)));
                var BridgePeriodCurr = Math.max(check_val(parseFloat(FRAintake_H19) - parseFloat(intake_H6)), check_val(parseFloat(FRAintake_K19) - parseFloat(intake_K6)));
                var BridgeAmount = parseFloat(BridgePeriodAlter) - parseFloat(BridgePeriodStart);
                var BridgeCurrent = BridgePeriodCurr - BridgePeriodStart;





                // var calH46 = check_val(parseFloat(intake_H45) - (((parseFloat(intake_H45) - parseFloat(intake_H44)) / 5) * (5 - (parseFloat(FRA_H20) - parseFloat(FRA_H18)))));
                // var calH47 = check_val(parseFloat(intake_H45) - (((parseFloat(intake_H45) - parseFloat(intake_H44)) / 5) * (5 - (parseFloat(FRA_K20) - parseFloat(FRA_K18)))));

                var calH46 = check_val(parseFloat(intake_H44) + parseFloat(BridgeAmount) * (parseFloat(intake_H45) - parseFloat(intake_H44)) / 5);

                var calH47 = check_val(parseFloat(intake_H44) + parseFloat(BridgeCurrent) * (parseFloat(intake_H45) - parseFloat(intake_H44)) / 5);
                intake_H44

                var intake_H46 = parseFloat(calH46).toFixed(3);
                var intake_H47 = parseFloat(calH47).toFixed(3);
                intake_H44 = parseFloat(calH47).toFixed(2);



            } else {
                var intake_H46 = check_val(parseFloat(intake_H45) - (((parseFloat(intake_H45) - parseFloat(intake_H44)) / 5) * (5 - (parseFloat(FRA_H20) - parseFloat(FRA_H18)))));
                var intake_H47 = check_val(parseFloat(intake_H45) - (((parseFloat(intake_H45) - parseFloat(intake_H44)) / 5) * (5 - (parseFloat(FRA_K20) - parseFloat(FRA_K18)))));
            }

            $('#intake_H44').val(intake_H44);
            $('#intake_H45').val(intake_H45);
            $('#intake_H46').val(intake_H46);
            $('#intake_H47').val(intake_H47);

            if (profile == 3 || profile == 4) {
                spouseTableDesign(self_year, intake_H14, 'H');
                spouseTableDesign(spouse_year, intake_K14, 'K');
            } else if (profile == 5 || profile == 6) {
                spouseTableDesign(self_year, intake_H13, 'H');
                spouseTableDesign(spouse_year, intake_K13, 'K');
            }


            var VALintake_H21 = $('#intake_H21').val();
            var VALintake_K21 = $('#intake_K21').val();

            // intake H51.............................................
            var intake_H51 = $('#intake_H39').val();
            $('#intake_H51').val(intake_H51);

            // CALCULATION FOR intake H52/H55.......................
            var opC11 = check_val(intake_H51);

            var opC13 = (intake_H8 == "Yes") ? check_val(12 * parseFloat(intake_H10)) : annualFromSpouse(VALintake_H21, 'H');
            var opC14 = (intake_K8 == "Yes") ? check_val(12 * parseFloat(intake_K10)) : annualFromSpouse(VALintake_K21, 'K');

            var CalopC15 = check_val(parseFloat(FRAintake_H16) - parseFloat(FRAintake_H21)) * 12;
            var opC15 = (CalopC15 <= 36) ? Math.max(CalopC15 * check_val(parseFloat(0.6944) / 100), 0) : Math.max((parseFloat(0.25) * check_val(parseFloat(FRAintake_H16) - parseFloat(FRAintake_H21) - 3) * 12 * check_val(parseFloat(0.4166) / 100)), 0);

            var CalopC16 = check_val(parseFloat(FRAintake_K16) - parseFloat(FRAintake_K21)) * 12;
            var opC16 = (CalopC16 <= 36) ? Math.max(CalopC16 * check_val(parseFloat(0.6944) / 100), 0) : Math.max((parseFloat(0.25) * check_val(parseFloat(FRAintake_K16) - parseFloat(FRAintake_K21) - 3) * 12 * check_val(parseFloat(0.4166) / 100)), 0);

            var opC12 = check_val(((parseFloat(opC13) + parseFloat(opC14)) + ((1 - parseFloat(opC15)) * parseFloat(intake_H15) * 12)) + ((1 - parseFloat(opC16)) * parseFloat(intake_K15) * 12));

            var opC18 = (intake_H26 == "Yes") ? check_val(12 * parseFloat(intake_H27)) : 0;
            var opC19 = (intake_K26 == "Yes") ? check_val(12 * parseFloat(intake_K27)) : 0;

            var opC21 = check_val((12 * parseFloat(intake_H33)) + (12 * parseFloat(intake_H35)) + (12 * parseFloat(intake_H35tax)));
            var opC22 = check_val((12 * parseFloat(intake_K33)) + (12 * parseFloat(intake_K35)) + (12 * parseFloat(intake_K35tax)));

            var opC20 = check_val(parseFloat(opC21) + parseFloat(opC22));

            var opC26 = check_val(intake_H54);

            if (profile == 3 || profile == 4) {
                var CalopC29 = Math.min(check_val(parseFloat(FRAintake_H18) - parseFloat(intake_H6)), check_val(parseFloat(FRAintake_K18) - parseFloat(intake_K6)));
            } else if (profile == 5 || profile == 6) {
                if (intake_H8 == "Yes") {
                    var CalopC29 = check_val(parseFloat(FRAintake_K18) - parseFloat(intake_K6));
                } else {
                    var CalopC29 = (intake_K8 == "Yes") ? check_val(parseFloat(FRAintake_H18) - parseFloat(intake_H6)) : 0;
                }
            }
            var opC29 = parseFloat(CalopC29).toFixed(2);

            if (profile == 3 || profile == 4) {
                var CalopC30 = Math.max(check_val(parseFloat(FRAintake_H21) - parseFloat(intake_H6)), check_val(parseFloat(FRAintake_K21) - parseFloat(intake_K6)));
            } else if (profile == 5 || profile == 6) {
                if (intake_H8 == "Yes") {
                    var CalopC30 = check_val(parseFloat(FRAintake_K21) - parseFloat(intake_K6));
                } else {
                    var CalopC30 = (intake_K8 == "Yes") ? check_val(parseFloat(FRAintake_H21) - parseFloat(intake_H6)) : 0;
                }
            }
            var opC30 = parseFloat(CalopC30).toFixed(2);

            if (profile == 4 || profile == 6) {
                var opC17X = (intake_H26 == "Yes") ? check_val(12 * parseFloat(intake_H27)) : 0;
                var opC17Y = (intake_K26 == "Yes") ? check_val(12 * parseFloat(intake_K27)) : 0;
                var opC17 = parseFloat(opC17X) + parseFloat(opC17Y);
                var opD17 = opC17;
            } else {
                var opC17 = check_val((parseFloat(opC18) + parseFloat(opC19)) * Math.pow(parseFloat(1.025), check_val(parseFloat(opC30) - parseFloat(opC29))));
            }

            var CalopC23 = Math.max(check_val((check_val(parseFloat(opC11) - parseFloat(opC12)) * Math.pow(parseFloat(1.031), check_val(parseFloat(opC30) - parseFloat(opC29)))) - check_val(parseFloat(opC17) + parseFloat(opC20))));


            var opC23 = Math.max(CalopC23, 0);

            if (Math.round(opC23) != $('#intake_H52').val()) {
                $('#ebixData').hide();
            }

            // $('#intake_H52, #intake_H55').val(opOutputC23); //check

            const ssbIntendedAgeClient2 = calculateClient2Benefit();
            const ssbIntendedAgeClient1 = calculateClient1Benefit();

            $("#ssbIntendedAgeClient2").val(ssbIntendedAgeClient2);
            $("#ssbIntendedAgeClient1").val(ssbIntendedAgeClient1);
            function calculateClient2Benefit()
            {
                const intRetireAgeClient2 = parseInt($('#intake_K19 option:selected').text());
                const piaGrowthClient2 = 0;
                const ageClient2 = parseInt($('#intake_show_K6').val());
                const curBenefitTrueClient2 = intake_K8;
                const spouse = "K";

                try {
                    // VLOOKUP equivalent
                    let lookupValue = getLookupValue(intRetireAgeClient2, spouse);

                    let result = calculateBenefit(
                        curBenefitTrueClient2,
                        piaGrowthClient2,
                        intRetireAgeClient2,
                        ageClient2,
                        lookupValue
                    );
                    return result;

                } catch (e) {
                    console.error(e);
                    return null;
                }
            }
            function calculateClient1Benefit()
            {
                const intRetireAgeClient1 = parseInt($('#intake_H19 option:selected').text());
                const piaGrowthClient1 = 0;
                const ageClient1 = parseInt($('#intake_show_H6').val());
                
                const curBenefitTrueClient1 = intake_H8;
                const spouse = "H";

                try {
                    // VLOOKUP equivalent
                    let lookupValue = getLookupValue(intRetireAgeClient1, spouse);

                    let result = calculateBenefit(
                        curBenefitTrueClient1,
                        piaGrowthClient1,
                        intRetireAgeClient1,
                        ageClient1,
                        lookupValue
                    );
                    return result;

                } catch (e) {
                    console.error(e);
                    return null;
                }
            }

            // Get monthly value from table
            function getLookupValue(age, spouse)
            {
                let element = $('#monthly_' + spouse + '_' + age);                

                if (!element.length) return 0;

                let value = element.text().replace(/,/g, '');

                return parseFloat(value) || 0;
            }

            function calculateBenefit(
                curBenefitTrueClient,
                piaGrowthClient,
                intRetireAgeClient,
                ageClient,
                lookupValue
            ) {
                try {
                    let baseValue = (curBenefitTrueClient === "Yes") ? 0 : lookupValue;

                    let result = baseValue * Math.pow(
                        (1 + piaGrowthClient),
                        (intRetireAgeClient - ageClient)
                    );

                    return result;

                } catch (e) {
                    return null;
                }
            }

        } // End for IntakeData Calculation.............

        function benefitFactorRatio(year, age, value, type) {
            return new Promise((resolve, reject) => {
                $.ajax({
                    url: '<?= site_url("married/getFactor"); ?>',
                    method: 'POST',
                    data: {
                        birthYear: year,
                        retirementAge: age
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success && response.data) {
                            const factor = response.data[type === 'H' ? 'spouse1' : 'spouse2'];
                            const result = parseFloat(value) / factor;
                            const rounded = result.toFixed(2);
                            if (type === 'H') {
                                $('#intake_H13, #intake_show_H13').val(rounded);
                            } else {
                                $('#intake_K13, #intake_show_K13').val(rounded);
                            }
                            resolve();
                        } else {
                            reject('Invalid response');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error:", status, error, xhr.responseText);
                        reject(error);
                    }
                });
            });
        }

        function BridgeData(amount) {
            var res = amount * 3.1 / 100;
            var res = res + amount;
            return res;
        }


        async function calculationRemaining() {

            var intake_H4 = $('#intake_H4').val();
            var intake_K4 = $('#intake_K4').val();
            var intake_H6 = check_val($('#intake_H6').val());
            var intake_K6 = check_val($('#intake_K6').val());
            var intake_H7 = check_val($('#intake_H7').val());

            var intake_K7 = check_val($('#intake_K7').val());
            var intake_H8 = $('#intake_H8').val();
            var intake_K8 = $('#intake_K8').val();
            var intake_H9 = getValueFRA($('#intake_H9').val());
            var intake_K9 = getValueFRA($('#intake_K9').val());
            var intake_H10 = check_val($('#intake_H10').val());
            var intake_K10 = check_val($('#intake_K10').val());
            var intake_H11 = check_val($('#intake_H11').val());
            var intake_K11 = check_val($('#intake_K11').val());
            var intake_H13 = check_val($('#intake_H13').val());
            var intake_K13 = check_val($('#intake_K13').val());
            var intake_H14 = check_val($('#intake_H14').val());
            var intake_K14 = check_val($('#intake_K14').val());
            var intake_H15 = check_val($('#intake_H15').val());
            var intake_K15 = check_val($('#intake_K15').val());
            var intake_H16 = getValueFRA($('#intake_H16').val());
            var intake_K16 = getValueFRA($('#intake_K16').val());
            var intake_H23 = $('#intake_H23').val();
            var intake_K23 = $('#intake_K23').val();
            var intake_H25 = getValueFRA($('#intake_H25').val());
            var intake_K25 = getValueFRA($('#intake_K25').val());
            var intake_H26 = $('#intake_H26').val();
            var intake_K26 = $('#intake_K26').val();
            var intake_H27 = check_val($('#intake_H27').val());
            var intake_K27 = check_val($('#intake_K27').val());
            var intake_H28 = getValueFRA($('#intake_H28').val());
            var intake_K28 = getValueFRA($('#intake_K28').val());
            var intake_H29 = $('#intake_H29').val();
            var intake_K29 = $('#intake_K29').val();
            var intake_H30 = check_val($('#intake_H30').val());
            var intake_K30 = check_val($('#intake_K30').val());
            var intake_H31 = check_val($('#intake_H31').val());
            var intake_K31 = check_val($('#intake_K31').val());
            var intake_H33 = check_val($('#intake_H33').val());
            var intake_H35tax = check_val($('#intake_H35tax').val());
            var intake_K35tax = check_val($('#intake_K35tax').val());
            var intake_K33 = check_val($('#intake_K33').val());
            var intake_H34 = getValueFRA($('#intake_H34').val());
            var intake_K34 = getValueFRA($('#intake_K34').val());
            var intake_H35 = check_val($('#intake_H35').val());
            var intake_K35 = check_val($('#intake_K35').val());
            var intake_H36 = getValueFRA($('#intake_H36').val());
            var intake_K36 = getValueFRA($('#intake_K36').val());
            var intake_H37 = check_val($('#intake_H37').val());
            var intake_K37 = check_val($('#intake_K37').val());
            var intake_H39 = check_val($('#intake_H39').val());
            var intake_H40 = $('#intake_H40').val();
            var intake_H41 = $('#intake_H41').val();
            var intake_H42 = $('#intake_H42').val();
            var intake_H43 = $('#intake_H43').val();
            var intake_H44 = check_val($('#intake_H44').val());

            var intake_H45 = check_val($('#intake_H45').val());
            var intake_H46 = check_val($('#intake_H46').val());
            var intake_H47 = check_val($('#intake_H47').val());
            var intake_H49 = $('#intake_H49').val();
            var intake_H51 = check_val($('#intake_H51').val());
            var intake_H52 = check_val($('#intake_H52').val());
            var intake_H53 = $('#intake_H53').val();
            var intake_H54 = check_val($('#intake_H54').val());
            var intake_H54a = check_val($('#intake_H54a').val());
            var roth_intake_H54a = check_val($('#roth_intake_H54a').val());
            var intake_H55 = check_val($('#intake_H55').val());
            var intake_H56 = $('#intake_H56').val();
            var intake_H57 = $('#intake_H57').val();

            var VALintake_H18 = $('#intake_H18').val();
            var VALintake_K18 = $('#intake_K18').val();
            var VALintake_H19 = $('#intake_H19').val();
            var VALintake_K19 = $('#intake_K19').val();
            var VALintake_H20 = $('#intake_H20').val();
            var VALintake_K20 = $('#intake_K20').val();
            var VALintake_H21 = $('#intake_H21').val();
            var VALintake_K21 = $('#intake_K21').val();

            var TEXTintake_H18 = $('#intake_H18 option:selected').text();
            var TEXTintake_K18 = $('#intake_K18 option:selected').text();
            var TEXTintake_H19 = $('#intake_H19 option:selected').text();
            var TEXTintake_K19 = $('#intake_K19 option:selected').text();
            var TEXTintake_H20 = $('#intake_H20 option:selected').text();
            var TEXTintake_K20 = $('#intake_K20 option:selected').text();
            var TEXTintake_H21 = $('#intake_H21 option:selected').text();
            var TEXTintake_K21 = $('#intake_K21 option:selected').text();

            var TEXTintake_H18 = (TEXTintake_H18 == 0) ? "" : TEXTintake_H18;
            var TEXTintake_K18 = (TEXTintake_K18 == 0) ? "" : TEXTintake_K18;
            var TEXTintake_H19 = (TEXTintake_H19 == 0) ? "" : TEXTintake_H19;
            var TEXTintake_K19 = (TEXTintake_K19 == 0) ? "" : TEXTintake_K19;
            var TEXTintake_H20 = (TEXTintake_H20 == 0) ? "" : TEXTintake_H20;
            var TEXTintake_K20 = (TEXTintake_K20 == 0) ? "" : TEXTintake_K20;
            var TEXTintake_H21 = (TEXTintake_H21 == 0) ? "" : TEXTintake_H21;
            var TEXTintake_K21 = (TEXTintake_K21 == 0) ? "" : TEXTintake_K21;

            var FRAintake_H16 = getValueFRA($('#intake_H16').val());
            var FRAintake_K16 = getValueFRA($('#intake_K16').val());
            var FRAintake_H18 = getValueFRA($('#intake_H18 option:selected').text());
            var FRAintake_K18 = getValueFRA($('#intake_K18 option:selected').text());
            var FRAintake_H19 = getValueFRA($('#intake_H19 option:selected').text());
            var FRAintake_K19 = getValueFRA($('#intake_K19 option:selected').text());
            var FRAintake_H20 = getValueFRA($('#intake_H20 option:selected').text());
            var FRAintake_K20 = getValueFRA($('#intake_K20 option:selected').text());
            var FRAintake_H21 = getValueFRA($('#intake_H21 option:selected').text());
            var FRAintake_K21 = getValueFRA($('#intake_K21 option:selected').text());

            // API's Data

            var prob1a = $('#prob_C23').val();
            var prob1b = $('#prob_D23N').val();
            var prob1c = $('#prob_E23').val();

            var prob2a = $('#prob_C24').val();
            var prob2b = $('#prob_D24N').val();
            var prob2c = $('#prob_E24').val();

            var prob3a = $('#prob_C25').val();
            var prob3b = $('#prob_D25N').val();
            var prob3c = $('#prob_E25').val();

            var prob4a = $('#prob_C26').val();
            var prob4b = $('#prob_D26').val();
            var prob4c = $('#prob_E26').val();

            var prob5a = $('#prob_C27').val();
            var prob5b = $('#prob_D27').val();
            var prob5c = $('#prob_E27').val();

            var prob6a = $('#prob_C28').val();
            var prob6b = $('#prob_D28').val();
            var prob6c = $('#prob_E28').val();

            var prob7a = $('#prob_C29').val();
            var prob7b = $('#prob_D29').val();
            var prob7c = $('#prob_E29').val();

            var prob8a = $('#prob_C30').val();
            var prob8b = $('#prob_D30').val();
            var prob8c = $('#prob_E30').val();

            var prob9a = $('#prob_C31').val();
            var prob9b = $('#prob_D31').val();
            var prob9c = $('#prob_E31').val();

            var prob_D14 = 0;

            var prob_D18 = 0;


            var prob_D19 = 0;

            var prob_C20 = $('#prob_C20').val();
            var prob_E20 = $('#prob_E20').val();
            var prob_D20 = $('#prob_D20').val();

            var prob_C21 = $('#prob_C21').val();
            var prob_E21 = $('#prob_E21').val();
            var prob_D21 = 0;

            var profile = $('#profile').val();

            if (intake_H42 == 1) {
                var c_intake_H42 = "15";
            } else if (intake_H42 == 2) {
                var c_intake_H42 = "20";
            } else if (intake_H42 == 3) {
                var c_intake_H42 = "25";
            } else if (intake_H42 == 4) {
                var c_intake_H42 = "30";
            } else if (intake_H42 == 5) {
                var c_intake_H42 = "35";
            } else {
                var c_intake_H42 = "40";
            }

            if (intake_H43 == 1) {
                var c_intake_H43 = "99";
            } else if (intake_H43 == 2) {
                var c_intake_H43 = "95";
            } else if (intake_H43 == 3) {
                var c_intake_H43 = "90";
            } else if (intake_H43 == 4) {
                var c_intake_H43 = "80";
            } else {
                var c_intake_H43 = "50";
            }

            /* ||||||||||||||||||||| Bridge Capital |||||||||||||||||||||| */


            if (TEXTintake_H18 == '66, 8 Months') {
                TEXTintake_H18 = '66.8';
            }

            if (TEXTintake_K18 == '66, 8 Months') {
                TEXTintake_K18 = '66.8';
            }

            if (TEXTintake_H19 == '66, 8 Months') {
                TEXTintake_H19 = '66.8';
            }

            if (TEXTintake_H20 == '66, 8 Months') {
                TEXTintake_H20 = '66.8';
            }

            if (TEXTintake_H21 == '66, 8 Months') {
                TEXTintake_H21 = '66.8';
            }

            if (TEXTintake_K19 == '66, 8 Months') {
                TEXTintake_K19 = '66.8';
            }

            if (TEXTintake_K20 == '66, 8 Months') {
                TEXTintake_K20 = '66.8';
            }

            if (TEXTintake_K21 == '66, 8 Months') {
                TEXTintake_K21 = '66.8';
            }
            var current_age_diff = Math.round(TEXTintake_H19 - TEXTintake_H18);
            var alternative_age_diff = Math.round(TEXTintake_H20 - TEXTintake_H18);
            var optimize_age_diff = Math.round(TEXTintake_H21 - TEXTintake_H18);

            // total values
            // for current
            var total_bridgeC1 = 0;
            var total_bridgeC_SP1 = 0;
            var total_bridgeC_SP2 = 0;

            // for alternative
            var total_bridgeA1 = 0;
            var total_bridgeA_SP1 = 0;
            var total_bridgeA_SP2 = 0;

            // for alternative
            var total_bridgeS1 = 0;
            var total_bridgeS_SP1 = 0;
            var total_bridgeS_SP2 = 0;

            // for Inflation Adjusted Income Goal

            $(".bridgeC1").each(function(index) {
                if (index < current_age_diff) {
                    var amount = parseFloat(intake_H39);
                    if (!isNaN(amount)) {
                        var result = amount;
                        for (var i = 0; i <= index; i++) {
                            result = BridgeData(result);
                        }
                        total_bridgeC1 += result; // Add the result to the total sum
                        // console.log('result', result);
                        $(this).text('$' + result.toFixed(2));
                    } else {
                        $(this).text('$0.00');
                    }
                } else {
                    $(this).text('$0.00');
                }
            });

            $(".bridgeA1").each(function(index) {
                if (index < alternative_age_diff) {
                    var amount = parseFloat(intake_H39);
                    if (!isNaN(amount)) {
                        var result = amount;
                        for (var i = 0; i <= index; i++) {
                            result = BridgeData(result);
                        }
                        total_bridgeA1 += result;
                        $(this).text('$' + result.toFixed(2));
                    } else {
                        $(this).text('$0.00');
                    }
                } else {
                    $(this).text('$0.00');
                }
            });

            $(".bridgeS1").each(function(index) {
                if (index < optimize_age_diff) {
                    var amount = parseFloat(intake_H51);
                    if (!isNaN(amount)) {
                        var result = amount;
                        for (var i = 0; i <= index; i++) {
                            result = BridgeData(result);
                        }
                        total_bridgeS1 += result;
                        $(this).text('$' + result.toFixed(2));
                    } else {
                        $(this).text('$0.00');
                    }
                } else {
                    $(this).text('$0.00');
                }
            });

            // for Inflation Adjusted SSB (Sp 1)

            $(".bridgeC_SP1").each(function(index) {
                if (index < current_age_diff) {
                    var amount = parseFloat(intake_H11);
                    if (!isNaN(amount)) {
                        var result = amount * 12;
                        for (var i = 0; i <= index; i++) {
                            result = BridgeData(result);
                        }
                        total_bridgeC_SP1 += result;
                        $(this).text('$' + result.toFixed(2));
                    } else {
                        $(this).text('$0.00');
                    }
                } else {
                    $(this).text('$0.00');
                }
            });

            $(".bridgeC_SP2").each(function(index) {
                if (index < current_age_diff) {
                    var amount = parseFloat(intake_K11);
                    if (!isNaN(amount)) {
                        var result = amount * 12;
                        for (var i = 0; i <= index; i++) {
                            result = BridgeData(result);
                        }
                        total_bridgeC_SP2 += result;
                        $(this).text('$' + result.toFixed(2));
                    } else {
                        $(this).text('$0.00');
                    }
                } else {
                    $(this).text('$0.00');
                }
            });

            $(".bridgeA_SP1").each(function(index) {
                if (index < alternative_age_diff) {
                    var amount = parseFloat(intake_H11);
                    if (!isNaN(amount)) {
                        var result = amount * 12;
                        for (var i = 0; i <= index; i++) {
                            result = BridgeData(result);
                        }
                        total_bridgeA_SP1 += result;
                        $(this).text('$' + result.toFixed(2));
                    } else {
                        $(this).text('$0.00');
                    }
                } else {
                    $(this).text('$0.00');
                }
            });

            $(".bridgeA_SP2").each(function(index) {
                if (index < alternative_age_diff) {
                    var amount = parseFloat(intake_K11);
                    if (!isNaN(amount)) {
                        var result = amount * 12;
                        for (var i = 0; i <= index; i++) {
                            result = BridgeData(result);
                        }
                        total_bridgeA_SP2 += result;
                        $(this).text('$' + result.toFixed(2));
                    } else {
                        $(this).text('$0.00');
                    }
                } else {
                    $(this).text('$0.00');
                }
            });

            $(".bridgeS_SP1").each(function(index) {
                if (index < optimize_age_diff) {
                    var amount = parseFloat(intake_H11);
                    if (!isNaN(amount)) {
                        var result = amount * 12;
                        for (var i = 0; i <= index; i++) {
                            result = BridgeData(result);
                        }
                        total_bridgeS_SP1 += result;
                        $(this).text('$' + result.toFixed(2));
                    } else {
                        $(this).text('$0.00');
                    }
                } else {
                    $(this).text('$0.00');
                }
            });

            $(".bridgeS_SP2").each(function(index) {
                if (index < optimize_age_diff) {
                    var amount = parseFloat(intake_K11);
                    if (!isNaN(amount)) {
                        var result = amount * 12;
                        for (var i = 0; i <= index; i++) {
                            result = BridgeData(result);
                        }
                        total_bridgeS_SP2 += result;
                        $(this).text('$' + result.toFixed(2));
                    } else {
                        $(this).text('$0.00');
                    }
                } else {
                    $(this).text('$0.00');
                }
            });

            const ageSpouse1 = parseFloat(intake_H6);
            const ageSpouse2 = parseFloat(intake_K6);

            let bpEndAlter = 0;
            if (profile == 3 || profile == 4) {
                bpEndAlter = Number(Math.max(parseFloat(FRAintake_H20) - parseFloat(intake_H6), parseFloat(FRAintake_K20) - parseFloat(intake_K6)));
            } else if (profile == 5 || profile == 6) {
                bpEndAlter = (() => {
                    if (intake_H8 === "Yes") {
                        return Number((parseFloat(FRAintake_K20) - ageSpouse2).toFixed(2)); // alterRetireAgeSpouse2 - ageSpouse2
                    } else if (intake_K8 === "Yes") {
                        return Number((parseFloat(FRAintake_H20) - ageSpouse1).toFixed(2)); // alterRetireAgeSpouse1 - ageSpouse1
                    } else {
                        return 0;
                    }
                })();
            }

            let bpStartAlter = 0;
            if (profile == 3 || profile == 4) {
                bpStartAlter = Number(
                    Math.min(
                        FRAintake_H18 - ageSpouse1,
                        FRAintake_K18 - ageSpouse2
                    )
                );
            } else if (profile == 5 || profile == 6) {
                bpStartAlter = (() => {
                    if (intake_H8 === "Yes") {
                        return Number((parseFloat(FRAintake_K18) - ageSpouse2).toFixed(2));
                    } else if (intake_K8 === "Yes") {
                        return Number((parseFloat(FRAintake_H18) - ageSpouse1).toFixed(2));
                    } else {
                        return 0;
                    }
                })();
            }
            // ======================
            let bpEndCurrent = 0;
            if (profile == 3 || profile == 4) {
                bpEndCurrent = Number(
                    Math.max(
                        parseFloat(FRAintake_H19) - ageSpouse1,
                        parseFloat(FRAintake_K19) - ageSpouse2
                    )
                );
            } else if (profile == 5 || profile == 6) {
                bpEndCurrent = (() => {
                    if (intake_H8 === "Yes") {
                        return Number((parseFloat(FRAintake_K19) - ageSpouse2).toFixed(2)); // intRetireAgeSpouse2 - ageSpouse2
                    } else if (intake_K8 === "Yes") {
                        return Number((parseFloat(FRAintake_H19) - ageSpouse1).toFixed(2)); // intRetireAgeSpouse1 - ageSpouse1
                    } else {
                        return 0;
                    }
                })();
            }

            let bpStartCurrent = 0;
            if (profile == 3 || profile == 4) {
                bpStartCurrent = Number(
                    Math.min(
                        FRAintake_H18 - ageSpouse1,
                        FRAintake_K18 - ageSpouse2
                    )
                );                
            } else if (profile == 5 || profile == 6) {
                bpStartCurrent = (() => {
                    if (intake_H8 === "Yes") {
                        return Number((parseFloat(FRAintake_K18) - ageSpouse2).toFixed(2));
                    } else if (intake_K8 === "Yes") {
                        return Number((parseFloat(FRAintake_H18) - ageSpouse1).toFixed(2));
                    } else {
                        return 0;
                    }
                })();
            }
            // console.log("profile",profile);
            

            // ===================
            let bpEndOptimum = 0;
            if (profile == 3 || profile == 4) {
                bpEndOptimum = Number(
                    Math.max(
                        FRAintake_H21 - ageSpouse1,
                        FRAintake_K21 - ageSpouse2
                    )
                );
            } else if (profile == 5 || profile == 6) {
                bpEndOptimum = (() => {
                    if (intake_H8 === "Yes") {
                        return Number((FRAintake_K21 - ageSpouse2).toFixed(2)); // optRetireAgeSpouse2 - ageSpouse2
                    } else if (intake_K8 === "Yes") {
                        return Number((FRAintake_H21 - ageSpouse1).toFixed(2)); // optRetireAgeSpouse1 - ageSpouse1
                    } else {
                        return 0;
                    }
                })();
            }           


            const bpStartOptimum = bpStartCurrent;

            // Total fetch Amount for bridge capital

            var total_current_amt = (total_bridgeC1 + total_bridgeC_SP1 + total_bridgeC_SP2).toFixed(2);
            var total_alternative_amt = (total_bridgeA1 + total_bridgeA_SP1 + total_bridgeA_SP2).toFixed(2);
            var total_optimize_amt = (total_bridgeS1 + total_bridgeS_SP1 + total_bridgeS_SP2).toFixed(2);

            // Display the total current amount
            $("#total_current_amount").html('$' + total_current_amt);
            $("#total_alternative_amount").html('$' + total_alternative_amt);
            $("#total_optimize_amount").html('$' + total_optimize_amt);

            /* ||||||||||||||||||||| CURRENT |||||||||||||||||||||| */

            // current H4/K4, H33/K33..............................
            $('#current_H4, #current_H33').val(check_val(12 * parseFloat(intake_H14)));
            // $('#current_H4, #current_H33').val(check_val(12 * parseFloat(intake_H11)));
            $('#current_K4, #current_K33').val(check_val(12 * parseFloat(intake_K14)));

            // current H5/K5.......................................
            $('#current_H5, #current_H34').val(TEXTintake_H18);
            $('#current_K5, #current_K34').val(TEXTintake_K18);

            // current H7/K7.......................................
            $('#current_H7').val(TEXTintake_H19);
            $('#current_K7').val(TEXTintake_K19);

            // current H15.........................................
            $('#current_H15').val(intake_H44);

            // current H36/K36.....................................
            $('#current_H36').val(TEXTintake_H20);
            $('#current_K36').val(TEXTintake_K20);

            // current H44.........................................

            var current_H44 = check_val((parseFloat(intake_H46))).toFixed(4);


            $('#current_H44').val(current_H44);


            /* ||||||||||||||||||||| SS PLANNING |||||||||||||||||||||| */

            // ss C5/D5............................................
            var ss_C5 = check_val(intake_H51);
            var ss_D5 = ss_C5;
            $('#ss_C5, #ss_D5').val(ss_C5);

            $('#ss_H18, #ss_H18a').html(TEXTintake_H18);
            $('#ss_K18, #ss_K18a').html(TEXTintake_K18);

            $('#ss_H19').html(TEXTintake_H19);
            $('#ss_K19').html(TEXTintake_K19);
            $('#ss_H20c').html(TEXTintake_H20);
            $('#ss_K20').html(TEXTintake_K20);

            $("#yeartocheck").html(c_intake_H42);
            var totalAmount = parseFloat(parseFloat(intake_H37) + parseFloat(intake_K37)).toLocaleString();
            $("#totalAmount").html("$" + totalAmount);


            // ss C7/D7............................................
            var ss_C7 = (intake_H8 == "Yes") ? check_val(12 * parseFloat(intake_H10)) : annualFromSpouse(VALintake_H19, 'H'); //need to check
            var ss_D7 = (intake_H8 == "Yes") ? check_val(12 * parseFloat(intake_H10)) : annualFromSpouse(VALintake_H20, 'H');

            // ss C8/D8............................................
            var ss_C8 = (intake_K8 == "Yes") ? check_val(12 * parseFloat(intake_K10)) : annualFromSpouse(VALintake_K19, 'K');
            var ss_D8 = (intake_K8 == "Yes") ? check_val(12 * parseFloat(intake_K10)) : annualFromSpouse(VALintake_K20, 'K');

            // ss C9/D9............................................
            var CalssC9 = check_val(parseFloat(FRAintake_H16) - parseFloat(FRAintake_H19)) * 12;
            var CalssD9 = check_val(parseFloat(FRAintake_H16) - parseFloat(FRAintake_H20)) * 12;

            var ss_C9 = (CalssC9 <= 36) ? Math.max(CalssC9 * check_val(parseFloat(0.6944) / 100), 0) : Math.max((parseFloat(0.25) * check_val(parseFloat(FRAintake_H16) - parseFloat(FRAintake_H19) - 3) * 12 * check_val(parseFloat(0.4166) / 100)), 0);

            var ss_D9 = (CalssD9 <= 36) ? Math.max(CalssD9 * check_val(parseFloat(0.6944) / 100), 0) : Math.max((parseFloat(0.25) * check_val(parseFloat(FRAintake_H16) - parseFloat(FRAintake_H20) - 3) * 12 * check_val(parseFloat(0.4166) / 100)), 0);

            // ss C10/D10..........................................
            var CalssC10 = check_val(parseFloat(FRAintake_K16) - parseFloat(FRAintake_K19)) * 12;
            var CalssD10 = check_val(parseFloat(FRAintake_K16) - parseFloat(FRAintake_K20)) * 12;

            var ss_C10 = (CalssC10 <= 36) ? Math.max(CalssC10 * check_val(parseFloat(0.6944) / 100), 0) : Math.max((parseFloat(0.25) + check_val(parseFloat(FRAintake_K16) - parseFloat(FRAintake_K19) - 3) * 12 * check_val(parseFloat(0.4166) / 100)), 0);

            var ss_D10 = (CalssD10 <= 36) ? Math.max(CalssD10 * check_val(parseFloat(0.6944) / 100), 0) : Math.max((parseFloat(0.25) + check_val(parseFloat(FRAintake_K16) - parseFloat(FRAintake_K20) - 3) * 12 * check_val(parseFloat(0.4166) / 100)), 0);

            // ss C6/D6............................................
            var opOutput_C13 = (intake_H8 == "Yes") ? check_val(12 * parseFloat(intake_H10)) : annualFromSpouse(VALintake_H21, 'H');
            var opOutput_C14 = (intake_K8 == "Yes") ? check_val(12 * parseFloat(intake_K10)) : annualFromSpouse(VALintake_K21, 'K');

            $('#current_H8').val(ss_C7);
            $('#current_K8').val(ss_C8);

            $('#current_H37').val(ss_D7);
            $('#current_K37').val(ss_D8);

            var curStartyearsbSpouse1 = 0;
            var curBRfactorSpouse1 = 0;

            function calculate_current_H6() {
                try {
                    const curBenefitTrueSpouse1 = intake_H8;
                    const curBenefitTrueSpouse2 = intake_K8;
                    const SpousalBenefitSpouse1 = intake_H15;
                    const fraSpouse1 = intake_H16;
                    const ageSpouse1 = intake_H6;
                    const ageSpouse2 = intake_K6;
                    const intRetireAgeSpouse1 = FRAintake_H19;
                    const intRetireAgeSpouse2 = FRAintake_K19;
                    const curBenefitAgeSpouse1 = intake_H9;
                    const curBenefitAgeSpouse2 = intake_K9;
                    const ssbSpouse2 = intake_K13;
                    const C15 = parseFloat($('#current_H8').val()) || 0;

                    // Step 1: curStartyearsbSpouse1
                    let start1 = (curBenefitTrueSpouse1 === "Yes" ? curBenefitAgeSpouse1 : intRetireAgeSpouse1) - ageSpouse1;
                    let start2 = (curBenefitTrueSpouse2 === "Yes" ? curBenefitAgeSpouse2 : intRetireAgeSpouse2) - ageSpouse2;
                    curStartyearsbSpouse1 = SpousalBenefitSpouse1 > 0 ? Math.max(start1, start2, 0) : 0;

                    // Step 2: curBRfactorSpouse1
                    curBRfactorSpouse1 = 0;
                    if (SpousalBenefitSpouse1 > 0) {
                        const earlyMonths = ((fraSpouse1 - ageSpouse1) - curStartyearsbSpouse1) * 12;
                        if (earlyMonths <= 36) {
                            curBRfactorSpouse1 = Math.max(earlyMonths * (0.6944 / 100), 0);
                        } else {
                            const extraMonths = earlyMonths - 36;
                            curBRfactorSpouse1 = Math.max(0.25 + (extraMonths * (0.4166 / 100)), 0);
                        }
                    }

                    // Step 3: current_H6 logic
                    let result = 0;
                    if (curBenefitTrueSpouse1 === "Yes") {
                        result = (1 - curBRfactorSpouse1) * 12 * SpousalBenefitSpouse1;
                    } else if (intRetireAgeSpouse1 <= fraSpouse1) {
                        result = (1 - curBRfactorSpouse1) * 12 * SpousalBenefitSpouse1;
                    } else {
                        const halfSSB2 = (12 * ssbSpouse2) / 2;
                        result = Math.min(halfSSB2, Math.max(halfSSB2 - C15, 0));
                    }

                    return result.toFixed(2);
                } catch (error) {
                    console.error("Error in calculate_current_H6:", error);
                    return "";
                }
            }

            var curStartyearsbSpouse2 = 0;
            var curBRfactorSpouse2 = 0;
            function calculateCurrentK6() {
                try {
                    const curBenefitTrueSpouse2 = intake_K8; // Yes/No
                    const curBenefitTrueSpouse1 = intake_H8; // Yes/No

                    const SpousalBenefitSpouse2 = intake_K15;
                    const fraSpouse2 = intake_K16;
                    const ageSpouse2 = intake_K6;
                    const ageSpouse1 = intake_H6;

                    const intRetireAgeSpouse2 = FRAintake_K19;
                    const intRetireAgeSpouse1 = FRAintake_H19;

                    const curBenefitAgeSpouse2 = intake_K9;
                    const curBenefitAgeSpouse1 = intake_H9;

                    const ssbSpouse1 = intake_H13; // Used in fallback
                    const C16 = parseFloat($('#current_K8').val()) || 0;


                    // Step 1: curStartyearsbSpouse2
                    let start1 = (curBenefitTrueSpouse2 === "Yes" ? curBenefitAgeSpouse2 : intRetireAgeSpouse2) - ageSpouse2;
                    let start2 = (curBenefitTrueSpouse1 === "Yes" ? curBenefitAgeSpouse1 : intRetireAgeSpouse1) - ageSpouse1;
                    curStartyearsbSpouse2 = SpousalBenefitSpouse2 > 0 ? Math.max(start1, start2, 0) : 0;
                    function calculate_curBRfactorSpouse2(
                        SpousalBenefitSpouse2,
                        fraSpouse2,
                        ageSpouse2,
                        curStartyearsbSpouse2
                    ) {
                        try {

                            if (SpousalBenefitSpouse2 > 0) {

                                const earlyMonths =
                                    ((fraSpouse2 - ageSpouse2) - curStartyearsbSpouse2) * 12;

                                let value;

                                if (earlyMonths <= 36) {

                                    value = earlyMonths * (0.6944 / 100);

                                } else {

                                    value = 0.25 + ((earlyMonths - 36) * (0.4166 / 100));

                                }

                                return Math.max(value, 0);

                            }

                            return 0;

                        } catch (e) {
                            return 0; // IFERROR equivalent
                        }
                    }

                    // Step 2: curBRfactorSpouse2
                    curBRfactorSpouse2 = 0;
                    if (SpousalBenefitSpouse2 > 0) {
                        const earlyMonths = ((fraSpouse2 - ageSpouse2) - curStartyearsbSpouse2) * 12;
                        if (earlyMonths <= 36) {
                            curBRfactorSpouse2 = Math.max(earlyMonths * (0.6944 / 100), 0);
                        } else {
                            const extraMonths = earlyMonths - 36;
                            curBRfactorSpouse2 = Math.max(0.25 + (extraMonths * (0.4166 / 100)), 0);
                        }
                    }                    

                    // Step 3: Main calculation
                    let result = 0;
                    if (curBenefitTrueSpouse2 === "Yes") {
                        result = (1 - curBRfactorSpouse2) * 12 * SpousalBenefitSpouse2;
                    } else if (intRetireAgeSpouse2 <= fraSpouse2) {
                        result = (1 - curBRfactorSpouse2) * 12 * SpousalBenefitSpouse2;
                    } else {
                        const halfSSB1 = (12 * ssbSpouse1) / 2;
                        result = Math.min(halfSSB1, Math.max(halfSSB1 - C16, 0));
                    }

                    return result.toFixed(2);
                } catch (err) {
                    console.error("Error calculating current_K6:", err);
                    return "";
                }
            }

            var alterStartyearsbSpouse1 = 0;
            var alterBRfactorSpouse1 = 0;
            function calculateAlternateH35() {
                try {

                    const curBenefitTrueSpouse1 = intake_H8;
                    const SpousalBenefitSpouse1 = intake_H15;
                    const fraSpouse1 = intake_H16;
                    const ageSpouse1 = intake_H6;
                    const ageSpouse2 = intake_K6;
                    const curBenefitAgeSpouse1 = intake_H9;
                    const alterRetireAgeSpouse1 = FRAintake_H20; //
                    const curBenefitTrueSpouse2 = intake_K8;
                    const curBenefitAgeSpouse2 = intake_K9;
                    const alterRetireAgeSpouse2 = FRAintake_K20; //
                    const ssbSpouse2 = intake_K13;

                    const D15 = parseFloat($('#current_H37').val()) || 0; //

                    // --- Step 1: alterStartyearsbSpouse1
                    let start1 = (curBenefitTrueSpouse1 === "Yes" ? curBenefitAgeSpouse1 : alterRetireAgeSpouse1) - ageSpouse1;
                    let start2 = (curBenefitTrueSpouse2 === "Yes" ? curBenefitAgeSpouse2 : alterRetireAgeSpouse2) - ageSpouse2;
                    alterStartyearsbSpouse1 = SpousalBenefitSpouse1 > 0 ? Math.max(start1, start2, 0) : 0;

                    // --- Step 2: alterBRfactorSpouse1
                    alterBRfactorSpouse1 = 0;
                    if (SpousalBenefitSpouse1 > 0) {
                        const earlyMonths = ((fraSpouse1 - ageSpouse1) - alterStartyearsbSpouse1) * 12;
                        if (earlyMonths <= 36) {
                            alterBRfactorSpouse1 = Math.max(earlyMonths * (0.6944 / 100), 0);
                        } else {
                            const extraMonths = earlyMonths - 36;
                            alterBRfactorSpouse1 = Math.max(0.25 + (extraMonths * (0.4166 / 100)), 0);
                        }
                    }

                    // --- Step 3: Main Calculation
                    let result = 0;
                    if (curBenefitTrueSpouse1 === "Yes") {
                        result = (1 - alterBRfactorSpouse1) * 12 * SpousalBenefitSpouse1;
                    } else if (alterRetireAgeSpouse1 <= fraSpouse1) {
                        result = (1 - alterBRfactorSpouse1) * 12 * SpousalBenefitSpouse1;
                    } else {
                        const halfSSB2 = (12 * ssbSpouse2) / 2;
                        result = Math.min(halfSSB2, Math.max(halfSSB2 - D15, 0));
                    }

                    return result.toFixed(2);
                } catch (err) {
                    console.error("Error calculating current_K6:", err);
                    return "";
                }
            }

            var alterStartyearsbSpouse2 = 0;
            var alterBRfactorSpouse2 = 0;
            function calculateAlternateK35() {
                try {
                    const curBenefitTrueSpouse2 = intake_K8; // "Yes" or "No"
                    const SpousalBenefitSpouse2 = intake_K15;
                    // const fraSpouse2 = intake_K16;
                    const fraSpouse2 = intake_K16;
                    const ageSpouse2 = intake_K6;
                    const ageSpouse1 = intake_H6;
                    const curBenefitAgeSpouse2 = intake_K9;
                    const alterRetireAgeSpouse2 = FRAintake_K20;
                    const curBenefitTrueSpouse1 = intake_H8; // "Yes" or "No"
                    const curBenefitAgeSpouse1 = intake_H9;
                    const alterRetireAgeSpouse1 = FRAintake_H20;
                    const ssbSpouse1 = intake_H13;
                    const D16 = parseFloat($('#current_K37').val()) || 0;


                    // Step 1: alterStartyearsbSpouse2
                    const start1 = (curBenefitTrueSpouse2 === "Yes" ? curBenefitAgeSpouse2 : alterRetireAgeSpouse2) - ageSpouse2;
                    const start2 = (curBenefitTrueSpouse1 === "Yes" ? curBenefitAgeSpouse1 : alterRetireAgeSpouse1) - ageSpouse1;
                    alterStartyearsbSpouse2 = SpousalBenefitSpouse2 > 0 ? Math.max(start1, start2, 0) : 0;

                    // Step 2: alterBRfactorSpouse2
                    alterBRfactorSpouse2 = 0;
                    if (SpousalBenefitSpouse2 > 0) {
                        const earlyMonths = ((fraSpouse2 - ageSpouse2) - alterStartyearsbSpouse2) * 12;
                        if (earlyMonths <= 36) {
                            alterBRfactorSpouse2 = Math.max(earlyMonths * (0.6944 / 100), 0);
                        } else {
                            const extraMonths = earlyMonths - 36;
                            alterBRfactorSpouse2 = Math.max(0.25 + (extraMonths * (0.4166 / 100)), 0);
                        }
                    }

                    // Step 3: Main calculation
                    let result = 0;
                    if (curBenefitTrueSpouse2 === "Yes") {
                        result = (1 - alterBRfactorSpouse2) * 12 * SpousalBenefitSpouse2;
                    } else if (alterRetireAgeSpouse2 <= fraSpouse2) {
                        result = (1 - alterBRfactorSpouse2) * 12 * SpousalBenefitSpouse2;
                    } else {
                        const halfSSB1 = (12 * ssbSpouse1) / 2;
                        result = Math.min(halfSSB1, Math.max(halfSSB1 - D16, 0));
                    }

                    return result.toFixed(2);

                } catch (error) {
                    console.error("Error calculating current_K35:", error);
                    return "";
                }
            }
            const C15 = parseFloat($('#current_H8').val()) || 0;

            const C16 = parseFloat($('#current_K8').val()) || 0;

            const C21 = parseFloat(calculate_current_H6()) || 0;

            const C22 = parseFloat(calculateCurrentK6()) || 0;
            // console.log("curStartyearsbSpouse2",curStartyearsbSpouse2);
            // console.log("curBRfactorSpouse2",curBRfactorSpouse2);

            //spousalbenefitClient2
            function calculateSSBenefit() {
                try {
                    const ageClient2 = intake_K6;
                    const curBenefitTrueClient2= intake_K8;

                    const spousalbrfactorClient2 = curBRfactorSpouse2;

                    const excspousalbenefitClient2 = intake_K15;

                    const intRetireAgeClient2 = $('#intake_K19 option:selected').text();

                    const fraClient2=$('#intake_K16').val();

                    const N39 = $('#intake_K15').val()

                    const ssbClient1=intake_H13;
                    const ssbIntendedAgeClient2 = $("#ssbIntendedAgeClient2").val();

                    if (ageClient2 === "-") {
                        return 0;
                    }

                    if (curBenefitTrueClient2 === "Yes") {
                        return (1 - spousalbrfactorClient2) * excspousalbenefitClient2;
                    }

                    if (intRetireAgeClient2 <= fraClient2) {
                        return (1 - spousalbrfactorClient2) * N39;
                    }

                    return Math.min(
                        ssbClient1 / 2,
                        Math.max((ssbClient1 / 2) - ssbIntendedAgeClient2, 0)
                    );

                } catch (e) {
                    return "";
                }
            }
            // console.log("calculateSSBenefit",calculateSSBenefit());

            //spousalbenefitClient1
            function calculateClient1Benefit() {
                try {
                    const curBenefitTrueClient1 = intake_H8;
                    const spousalbrfactorClient1 = curBRfactorSpouse1;
                    const excspousalbenefitClient1 = intake_H15;
                    const intRetireAgeClient1 = $('#intake_H19 option:selected').text();
                    const fraClient1 = $("#intake_H16").val();
                    const ssbClient2 = intake_H13;
                    const ssbIntendedAgeClient1 = $("#ssbIntendedAgeClient1").val();
                    const G39 = $('#intake_H15').val();

                    if (curBenefitTrueClient1 === "Yes") {
                        return (1 - spousalbrfactorClient1) * excspousalbenefitClient1;
                    }

                    if (intRetireAgeClient1 <= fraClient1) {
                        return (1 - spousalbrfactorClient1) * G39;
                    }

                    return Math.min(
                        ssbClient2 / 2,
                        Math.max((ssbClient2 / 2) - ssbIntendedAgeClient1, 0)
                    );

                } catch (e) {
                    console.log("e==>",e);
                    
                    return "";
                }
            }
            // console.log("calculateClient1Benefit",calculateClient1Benefit());
            
            const calculateAnnualHouseholdSS = C15 + C16 + C21 + C22;

            // console.log("calculateAnnualHouseholdSS", calculateAnnualHouseholdSS);

            var ss_C6 = calculateAnnualHouseholdSS;

            const D15 = parseFloat($('#current_H37').val()) || 0;

            const D16 = parseFloat($('#current_K37').val()) || 0;

            const D21 = parseFloat(calculateAlternateH35()) || 0;

            const D22 = parseFloat(calculateAlternateK35()) || 0;

            var ss_D6 = D15 + D16 + D21 + D22;
            // var ss_C6 = check_val(((parseFloat(ss_C7) + parseFloat(ss_C8)) + ((1 - parseFloat(ss_C9)) * parseFloat(intake_H15) * 12)) + ((1 - parseFloat(ss_C10)) * parseFloat(intake_K15) * 12));


            // var ss_D6 = check_val(((parseFloat(ss_D7) + parseFloat(ss_D8)) + ((1 - parseFloat(ss_D9)) * parseFloat(intake_H15) * 12)) + ((1 - parseFloat(ss_D10)) * parseFloat(intake_K15) * 12));



            $('#ss_C6').val(ss_C6);
            $('#ss_D6').val(ss_D6);
            var company_name = $("#company_name_input").val();
            //alert(company_name);
            var product_name_input = $("#product_name_input").val();
            var company_rating_input = $("#company_rating_input").val();
            $('#company_name').val(company_name);
            $('#product_name').val(product_name_input);
            $('#company_ratings').val(company_rating_input);

            // ss C12/D12............................................
            var ss_C12 = (intake_H26 == "Yes") ? check_val(12 * parseFloat(intake_H27)) : 0;
            var ss_D12 = ss_C12;

            // ss C13/D13............................................
            var ss_C13 = (intake_K26 == "Yes") ? check_val(12 * parseFloat(intake_K27)) : 0;
            var ss_D13 = ss_C13;

            // ss C15/D15, C16/D16...................................
            var ss_C15 = check_val((12 * parseFloat(intake_H33)) + (12 * parseFloat(intake_H35)) + (12 * parseFloat(intake_H35tax)));
            var ss_D15 = ss_C15;
            var ss_C16 = check_val((12 * parseFloat(intake_K33)) + (12 * parseFloat(intake_K35)) + (12 * parseFloat(intake_K35tax)));
            var ss_D16 = ss_C16;

            // ss C14/D14............................................
            var ss_C14 = check_val(parseFloat(ss_C15) + parseFloat(ss_C16));
            var ss_D14 = check_val(parseFloat(ss_D15) + parseFloat(ss_D16));

            $('#ss_C14').val(ss_C14);
            $('#ss_D14').val(ss_D14);

            // ss C23/D23............................................
            if (profile == 3 || profile == 4) {
                var ss_C23 = Math.min(check_val(parseFloat(FRAintake_H18) - parseFloat(intake_H6)), check_val(parseFloat(FRAintake_K18) - parseFloat(intake_K6))).toFixed(2);
            } else if (profile == 5 || profile == 6) {
                if (intake_H8 == "Yes") {
                    var ss_C23 = check_val(parseFloat(FRAintake_K18) - parseFloat(intake_K6)).toFixed(2);
                } else {
                    var ss_C23 = (intake_K8 == "Yes") ? check_val(parseFloat(FRAintake_H18) - parseFloat(intake_H6)).toFixed(2) : 0;
                }
            }
            var ss_D23 = ss_C23;

            // ss C24/D24............................................
            //alert(profile)
            if (profile == 3 || profile == 4) {
                var ss_C24 = Math.max(check_val(parseFloat(FRAintake_H19) - parseFloat(intake_H6)), check_val(parseFloat(FRAintake_K19) - parseFloat(intake_K6))).toFixed(2);
                var ss_D24 = Math.max(check_val(parseFloat(FRAintake_H20) - parseFloat(intake_H6)), check_val(parseFloat(FRAintake_K20) - parseFloat(intake_K6))).toFixed(2);
                //alert(ss_D24)
            } else if (profile == 5 || profile == 6) {
                if (intake_H8 == "Yes") {
                    var ss_C24 = check_val(parseFloat(FRAintake_K19) - parseFloat(intake_K6)).toFixed(2);
                    var ss_D24 = check_val(parseFloat(FRAintake_K20) - parseFloat(intake_K6)).toFixed(2);
                } else {
                    var ss_C24 = (intake_K8 == "Yes") ? check_val(parseFloat(FRAintake_H19) - parseFloat(intake_H6)).toFixed(2) : 0;
                    var ss_D24 = (intake_K8 == "Yes") ? check_val(parseFloat(FRAintake_H20) - parseFloat(intake_H6).toFixed(2)) : 0;
                }
            }

            // ss C11/D11............................................
            if (profile == 3 || profile == 5) {
                var ss_C11 = check_val(parseFloat(ss_C12) + parseFloat(ss_C13)) * Math.pow(parseFloat(1.025), check_val(parseFloat(ss_C24) - parseFloat(ss_C23)));
                var ss_D11 = check_val(parseFloat(ss_D12) + parseFloat(ss_D13)) * Math.pow(parseFloat(1.025), check_val(parseFloat(ss_D24) - parseFloat(ss_D23)));
            } else if (profile == 4 || profile == 6) {
                var ss_C11X = (intake_H26 == "Yes") ? check_val(12 * parseFloat(intake_H27)) : 0;
                var ss_C11Y = (intake_K26 == "Yes") ? check_val(12 * parseFloat(intake_K27)) : 0;
                var ss_C11 = parseFloat(ss_C11X) + parseFloat(ss_C11Y);
                var ss_D11 = ss_C11;
            }
            $('#ss_C11').val(ss_C11);
            $('#ss_D11').val(ss_D11);
            var ss_C21 = check_val($('#ss_C21').val());
            $('#ss_C24').val(ss_C24);
            $('#ss_C23').val(ss_C23);



            // ss C17/D17............................................
            // var getData = Math.pow(parseFloat(1.031), check_val(parseFloat(ss_C24) - parseFloat(ss_C23)));
            // var ss_C17 = Math.max(check_val((parseFloat(ss_C5) - parseFloat(ss_C6)) * Math.pow(parseFloat(1.031), check_val(parseFloat(ss_C24) - parseFloat(ss_C23))) - (parseFloat(ss_C11) + parseFloat(ss_C14))), 0);

            var ss_C17 = Math.max(
                (check_val((parseFloat(ss_C5) - parseFloat(ss_C6)))) * Math.pow(parseFloat(1.031), bpEndCurrent - bpStartCurrent) - (parseFloat(ss_C11) + parseFloat(ss_C14)),
                0
            );

            //alert(ss_C17)
            var ss_D17 = Math.max(check_val((parseFloat(ss_D5) - parseFloat(ss_D6)) * Math.pow(parseFloat(1.031), check_val(parseFloat(ss_D24) - parseFloat(ss_D23))) - (parseFloat(ss_D11) + parseFloat(ss_D14))), 0);
            ss_D17 = Math.round(ss_D17);
            ss_C17 = Math.round(ss_C17);



            $('#ss_C17').val(ss_C17);
            $('#ss_D17').val(ss_D17);

            $('#ss_D24').val(ss_D24);
            $('#ss_D23').val(ss_D23);

            const H51 = bpEndCurrent - bpStartCurrent;
            const K51 = bpEndAlter - bpStartAlter;
            console.log("H51", H51);
            console.log("bpEndAlter", bpEndAlter);
            console.log("bpStartAlter", bpStartAlter);
            console.log("K51", K51);
            const H47 = c_intake_H42;
            const H46 = intake_H41;

            const H48 = c_intake_H43;
            const H45 = $("#annual_fee").val();

            function ceiling(value, significance) {
                return Math.ceil(value / significance) * significance;
            }
            const startSpouse1 = Math.max(15, ceiling(H47 - H51, 5)); //START
            const startSpouse2 = Math.max(15, ceiling(H47 - K51, 5)); //START

            function floor(value, significance) {
                return Math.floor(value / significance) * significance;
            }
            const endSpouse1 = Math.max(15, Math.floor((H47 - H51) / 5) * 5);
            const endSpouse2 = Math.max(15, Math.floor((H47 - K51) / 5) * 5);
            console.log("endSpouse1", endSpouse1);
            console.log("endSpouse2", endSpouse2);


            const keys = {
                swrH55: H46 + startSpouse1 + H48 + H45,
                swrK55: H46 + startSpouse2 + H48 + H45,
                swrH56: H46 + endSpouse1 + H48 + H45,
                swrK56: H46 + endSpouse2 + H48 + H45
            };


            async function fetchSwrValues(H46, H48, H45, startSpouse1, startSpouse2, endSpouse1, endSpouse2) {
                try {
                    const response = await $.ajax({
                        url: '<?= site_url("married/getSwrValues"); ?>',
                        type: 'POST',
                        data: {
                            h46: H46,
                            h48: H48,
                            h45: H45,
                            startSpouse1: startSpouse1,
                            startSpouse2: startSpouse2,
                            endSpouse1: endSpouse1,
                            endSpouse2: endSpouse2
                        },
                        dataType: 'json'
                    });

                    if (response.success) {
                        // return the E values for each key
                        return {
                            swrH55: response.swrH55 ?? '-',
                            swrK55: response.swrK55 ?? '-',
                            swrH56: response.swrH56 ?? '-',
                            swrK56: response.swrK56 ?? '-'
                        };
                    } else {
                        // fallback if backend returns success: false
                        return {
                            swrH55: '-',
                            swrK55: '-',
                            swrH56: '-',
                            swrK56: '-'
                        };
                    }

                } catch (error) {
                    console.error("AJAX error fetching SWR values:", error);
                    return {
                        startSpouse1: '-',
                        swrK55: '-',
                        swrH56: '-',
                        swrK56: '-'
                    };
                }
            }



            // async function fetchSafeInitialWithdrawal(H45, H46, H47, H48, H51, K51) {
            //     return $.ajax({
            //         url: '<?= site_url("married/getSwrValues"); ?>',
            //         type: 'POST',
            //         data: {
            //             h45: H45,
            //             h46: H46,
            //             h47: H47,
            //             h48: H48,
            //             h51: H51,
            //             K51: K51
            //         },
            //         dataType: 'json'
            //     }).then(function(response) {
            //         if (response.success) {
            //             return {
            //                 value1: response.value1,
            //                 value2: response.value2
            //             };
            //         } else {
            //             return {
            //                 value1: '-',
            //                 value2: '-'
            //             };
            //         }
            //     }).catch(function(error) {
            //         console.error("AJAX error fetching SWR values:", error);
            //         return {
            //             value1: '-',
            //             value2: '-'
            //         };
            //     });
            // }

            // function calculateSWRInterpolation(H51, H52, H53) {
            //     if (H51 <= 5) {
            //         return H52 + H51 * (H53 - H52) / 5;
            //     } else if (H51 <= 10) {
            //         return H52 + H51 * (H53 - H52) / 10;
            //     } else if (H51 <= 15) {
            //         return H52 + H51 * (H53 - H52) / 15;
            //     } else {
            //         return "-";
            //     }
            // }

            // function calculateSWR(K51, H52, K53) {
            //     if (K51 <= 5) {
            //         return H52 + K51 * (K53 - H52) / 5;
            //     } else if (K51 <= 10) {
            //         return H52 + K51 * (K53 - H52) / 10;
            //     } else if (K51 <= 15) {
            //         return H52 + K51 * (K53 - H52) / 15;
            //     } else {
            //         return "-";
            //     }
            // }


            // const result = await fetchSafeInitialWithdrawal(H45, H46, H47, H48, H51, K51);
            // .then(function(result) {

            // const H53 = result.value1;
            // const K53 = result.value2;
            // const H52 = ajax_H44_val;

            const swrResult = await fetchSwrValues(H46, H48, H45, startSpouse1, startSpouse2, endSpouse1, endSpouse2);
            // console.log("swrResult", swrResult);

            const H55 = swrResult.swrH55; //SWR Start
            const K55 = swrResult.swrK55; //SWR Start
            const H56 = swrResult.swrH56; //SWR End
            const K56 = swrResult.swrK56; //SWR End

            const swr1 = parseFloat(H55) + (parseFloat(H51) % 5) * (parseFloat(H56) - parseFloat(H55)) / 5;
            const swr2 = parseFloat(K55) + (parseFloat(K51) % 5) * (parseFloat(K56) - parseFloat(K55)) / 5;

            // const swr1 = calculateSWRInterpolation(parseFloat(H51), parseFloat(H52), parseFloat(H53));
            // const swr2 = calculateSWR(parseFloat(K51), parseFloat(H52), parseFloat(K53));

            $("intake_H44").val(swr1);
            $("intake_H46").val(swr2);
            var intake_H44 = swr1;
            var intake_H46 = swr2;
            var prob_C14 = intake_H44;
            var prob_E14 = intake_H46;

            $('#current_H15').val(check_val((parseFloat(intake_H44))).toFixed(2));
            $('#current_H44').val(check_val((parseFloat(intake_H46))).toFixed(2));
            console.log("swr2", swr2);

            // ss C20/D20............................................
            var ss_C20 = check_val(parseFloat(ss_C17) / check_val(parseFloat(0.01) * parseFloat(swr1)));

            var ss_D20 = check_val(
                parseFloat(ss_D17) / (check_val(parseFloat(0.01)) * check_val(parseFloat(swr2)))
            );

            $('#ss_C20').val(ss_C20);
            $('#ss_D20').val(ss_D20);



            // ss C25/D25............................................
            if (profile == 3 || profile == 4) {
                var ss_C25 = check_val(parseFloat(FRAintake_H18) - parseFloat(intake_H6)).toFixed(2);
                var ss_D25 = ss_C25;
            } else if (profile == 5 || profile == 6) {
                if (intake_H8 == "Yes") {
                    var ss_C25 = ss_C23;
                    var ss_D25 = ss_D23;
                } else {
                    var ss_C25 = check_val(parseFloat(FRAintake_H18) - parseFloat(intake_H6)).toFixed(2);
                    var ss_D25 = ss_C25;
                }
            }

            // ss C26/D26............................................
            if (profile == 3 || profile == 4) {
                var ss_C26 = check_val(parseFloat(FRAintake_K18) - parseFloat(intake_K6)).toFixed(2);
                var ss_D26 = ss_C26;
            } else if (profile == 5 || profile == 6) {
                if (intake_K8 == "Yes") {
                    var ss_C26 = ss_C23;
                    var ss_D26 = ss_D23;
                } else {
                    var ss_C26 = check_val(parseFloat(FRAintake_K18) - parseFloat(intake_K6)).toFixed(2);
                    var ss_D26 = ss_C26;
                }
            }

            // ss C27/D27............................................
            if (profile == 3 || profile == 4) {
                var ss_C27 = Math.max(check_val(parseFloat(FRAintake_H19) - parseFloat(intake_H6)), 0).toFixed(2);
                var ss_D27 = Math.max(check_val(parseFloat(FRAintake_H20) - parseFloat(intake_H6)), 0).toFixed(2);
            } else if (profile == 5 || profile == 6) {
                if (intake_H8 == "Yes") {
                    var ss_C27 = ss_C23;
                    var ss_D27 = ss_D23;
                } else {
                    var ss_C27 = check_val(parseFloat(FRAintake_H19) - parseFloat(intake_H6)).toFixed(2);
                    var ss_D27 = check_val(parseFloat(FRAintake_H20) - parseFloat(intake_H6)).toFixed(2);
                }
            }

            // ss C28/D28............................................
            if (profile == 3 || profile == 4) {
                var ss_C28 = Math.max(check_val(parseFloat(FRAintake_K19) - parseFloat(intake_K6)), 0).toFixed(2);
                var ss_D28 = Math.max(check_val(parseFloat(FRAintake_K20) - parseFloat(intake_K6)), 0).toFixed(2);
            } else if (profile == 5 || profile == 6) {
                if (intake_K8 == "Yes") {
                    var ss_C28 = ss_C23;
                    var ss_D28 = ss_D23;
                } else {
                    var ss_C28 = check_val(parseFloat(FRAintake_K19) - parseFloat(intake_K6)).toFixed(2);
                    var ss_D28 = check_val(parseFloat(FRAintake_K20) - parseFloat(intake_K6)).toFixed(2);
                }
            }

            // ss C29/D29............................................
            var ss_C29 = (intake_H26 == "Yes" && check_val(parseFloat(intake_H28) - parseFloat(intake_H6)) < ss_C24) ? Math.max(check_val(parseFloat(intake_H28) - parseFloat(intake_H6)), ss_C23).toFixed(2) : 0;

            var ss_D29 = (intake_H26 == "Yes" && check_val(parseFloat(intake_H28) - parseFloat(intake_H6)) < ss_D24) ? Math.max(check_val(parseFloat(intake_H28) - parseFloat(intake_H6)), ss_D23).toFixed(2) : 0;

            // ss C30/D30............................................
            var ss_C30 = (intake_K26 == "Yes" && check_val(parseFloat(intake_K28) - parseFloat(intake_K6)) < ss_C24) ? Math.max(check_val(parseFloat(intake_K28) - parseFloat(intake_K6)), ss_C23).toFixed(2) : 0;

            var ss_D30 = (intake_K26 == "Yes" && check_val(parseFloat(intake_K28) - parseFloat(intake_K6)) < ss_D24) ? Math.max(check_val(parseFloat(intake_K28) - parseFloat(intake_K6)), ss_D23).toFixed(2) : 0;

            // ss C31/D31............................................
            var ss_C31 = (check_val(parseFloat(intake_H34) - parseFloat(intake_H6)) < ss_C24) ? Math.max(check_val(parseFloat(intake_H34) - parseFloat(intake_H6)), ss_C23).toFixed(2) : 0;

            var ss_D31 = (check_val(parseFloat(intake_H34) - parseFloat(intake_H6)) < ss_D24) ? Math.max(check_val(parseFloat(intake_H34) - parseFloat(intake_H6)), ss_D23).toFixed(2) : 0;

            // ss C32/D32............................................
            var ss_C32 = (check_val(parseFloat(intake_K34) - parseFloat(intake_K6)) < ss_C24) ? Math.max(check_val(parseFloat(intake_K34) - parseFloat(intake_K6)), ss_C23).toFixed(2) : 0;

            var ss_D32 = (check_val(parseFloat(intake_K34) - parseFloat(intake_K6)) < ss_D24) ? Math.max(check_val(parseFloat(intake_K34) - parseFloat(intake_K6)), ss_D23).toFixed(2) : 0;

            // ss C33/D33............................................
            var ss_C33 = (check_val(parseFloat(intake_H36age) - parseFloat(intake_H6)) < bpEndCurrent) ? Math.max(check_val(parseFloat(intake_H36age) - parseFloat(intake_H6)), bpStartCurrent).toFixed(2) : 0;

            //CHECK D33 AND D34
            var ss_D33 = (check_val(parseFloat(intake_H36age) - parseFloat(intake_H6)) < bpEndAlter) ? Math.max(check_val(parseFloat(intake_H36age) - parseFloat(intake_H6)), bpStartAlter).toFixed(2) : 0;

            // ss C34/D34............................................
            var ss_C34 = (check_val(parseFloat(intake_K36age) - parseFloat(intake_K6)) < bpEndCurrent) ? Math.max(check_val(parseFloat(intake_K36age) - parseFloat(intake_K6)), bpStartCurrent).toFixed(2) : 0;

            var ss_D34 = (check_val(parseFloat(intake_H36age) - parseFloat(intake_K6)) < bpEndAlter) ? Math.max(check_val(parseFloat(intake_H36age) - parseFloat(intake_K6)), bpStartAlter).toFixed(2) : 0;

            // ss C35/D35, C36/D36....................................
            if (intake_H23 == "Yes" && check_val(parseFloat(FRAintake_K19) - parseFloat(intake_K6)) < check_val(70 - parseFloat(intake_H6))) {
                var ss_C35 = Math.max(check_val(parseFloat(FRAintake_K19) - parseFloat(intake_K6)), check_val(parseFloat(intake_H25) - parseFloat(intake_H6)), ss_C23).toFixed(2);

                var ss_C36 = check_val(70 - parseFloat(intake_H6)).toFixed(2);
            } else {
                var ss_C35 = 0;
                var ss_C36 = 0;
            }

            if (intake_H23 == "Yes" && check_val(parseFloat(FRAintake_K20) - parseFloat(intake_K6)) < check_val(70 - parseFloat(intake_H6))) {
                var ss_D35 = Math.max(check_val(parseFloat(FRAintake_K20) - parseFloat(intake_K6)), check_val(parseFloat(intake_H25) - parseFloat(intake_H6)), ss_D23).toFixed(2);

                var ss_D36 = check_val(70 - parseFloat(intake_H6)).toFixed(2);
            } else {
                var ss_D35 = 0;
                var ss_D36 = 0;
            }

            // ss C37/D37...........................................
            var ss_C37 = (12 * parseFloat(intake_K11) * parseFloat(0.5) * check_val(parseFloat(ss_C36) - parseFloat(ss_C35))) * Math.pow(parseFloat(1.025), check_val(parseFloat(ss_C36) - parseFloat(ss_C35)));

            var ss_D37 = (12 * parseFloat(intake_K11) * parseFloat(0.5) * check_val(parseFloat(ss_D36) - parseFloat(ss_D35))) * Math.pow(parseFloat(1.025), check_val(parseFloat(ss_D36) - parseFloat(ss_D35)));

            // ss C38/D38, C39/D39..................................
            if (intake_K23 == "Yes" && check_val(parseFloat(FRAintake_H19) - parseFloat(intake_H6)) < check_val(70 - parseFloat(intake_K6))) {
                var ss_C38 = Math.max(check_val(parseFloat(FRAintake_H19) - parseFloat(intake_H6)), check_val(parseFloat(intake_K25) - parseFloat(intake_K6)), ss_C23).toFixed(2);

                var ss_C39 = check_val(70 - parseFloat(intake_K6)).toFixed(2);
            } else {
                var ss_C38 = 0;
                var ss_C39 = 0;
            }

            if (intake_K23 == "Yes" && check_val(parseFloat(FRAintake_H20) - parseFloat(intake_H6)) < check_val(70 - parseFloat(intake_K6))) {
                var ss_D38 = Math.max(check_val(parseFloat(FRAintake_H20) - parseFloat(intake_H6)), check_val(parseFloat(intake_K25) - parseFloat(intake_K6)), ss_D23).toFixed(2);

                var ss_D39 = check_val(70 - parseFloat(intake_K6)).toFixed(2);
            } else {
                var ss_D38 = 0;
                var ss_D39 = 0;
            }

            // ss C40/D40...........................................
            var ss_C40 = (12 * parseFloat(intake_H11) * parseFloat(0.5) * check_val(parseFloat(ss_C39) - parseFloat(ss_C38))) * Math.pow(parseFloat(1.025), check_val(parseFloat(ss_C39) - parseFloat(ss_C38)));

            var ss_D40 = (12 * parseFloat(intake_H11) * parseFloat(0.5) * check_val(parseFloat(ss_D39) - parseFloat(ss_D38))) * Math.pow(parseFloat(1.025), check_val(parseFloat(ss_D39) - parseFloat(ss_D38)));

            // ss C22/D22...........................................
            var ss_C22 = 0;
            var ss_D22 = check_val(parseFloat(ss_D37) + parseFloat(ss_D40));
            $('#ss_C22').val(ss_C22);
            $('#ss_D22').val(ss_D22);

            // let intake_H36age = $("intake_H36age").val();
            let uncountableAgeSpouse1 = parseFloat(intake_H36);
            let uncountableAgeSpouse2 = parseFloat(intake_K36);
            let alterUncountableIncmStartSpouse1 = Math.round(
                (
                    (uncountableAgeSpouse1 - ageSpouse1) < bpEndAlter ?
                    Math.max(uncountableAgeSpouse1 - ageSpouse1, bpStartAlter) :
                    0
                ));

            let alterUncountableIncmStartSpouse2 = Math.round((
                (uncountableAgeSpouse2 - ageSpouse2) < bpEndAlter ?
                Math.max(uncountableAgeSpouse2 - ageSpouse2, bpStartAlter) :
                0
            ));


            const curUncountableIncmStartSpouse1 = Math.round((((uncountableAgeSpouse1 - ageSpouse1) < bpEndCurrent ? Math.max(uncountableAgeSpouse1 - ageSpouse1, bpStartCurrent) : 0)));

            const curUncountableIncmStartSpouse2 = Math.round((
                (uncountableAgeSpouse2 - ageSpouse2) < bpEndCurrent ?
                Math.max(uncountableAgeSpouse2 - ageSpouse2, bpStartCurrent) :
                0
            ));




            // ss C21/D21...........................................
            // micro('ss_C21', 'ss_show_C21', profile, intake_H7, intake_K7, intake_H8, intake_K8, intake_H10, intake_K10, intake_H26, intake_K26, intake_H27, intake_K27, intake_H33, intake_K33, intake_H35, intake_K35, VALintake_H19, VALintake_K19, intake_H39, ss_C23, ss_C24, ss_C25, ss_C26, ss_C27, ss_C28, ss_C29, ss_C30, ss_C31, ss_C32, ss_C33, ss_C34, 'microCalculation_ss_C21');

            micro('ss_C21', 'ss_show_C21', profile, intake_H7, intake_K7, intake_H8, intake_K8, intake_H10, intake_K10, intake_H26, intake_K26, intake_H27, intake_K27, intake_H33, intake_K33, intake_H35tax, intake_K35tax, intake_H35, intake_K35, VALintake_H19, VALintake_K19, intake_H39, bpStartCurrent, bpEndCurrent, ss_C25, ss_C26, ss_C27, ss_C28, ss_C29, ss_C30, ss_C31, ss_C32, ss_C33, ss_C34, curUncountableIncmStartSpouse1, curUncountableIncmStartSpouse2, 'microCalculation_ss_C21');

            // micro('ss_D21', 'ss_show_D21', profile, intake_H7, intake_K7, intake_H8, intake_K8, intake_H10, intake_K10, intake_H26, intake_K26, intake_H27, intake_K27, intake_H33, intake_K33, intake_H35, intake_K35, VALintake_H20, VALintake_K20, intake_H39, ss_D23, ss_D24, ss_D25, ss_D26, ss_D27, ss_D28, ss_D29, ss_D30, ss_D31, ss_D32, ss_D33, ss_D34, 'microCalculation_ss_D21');

            micro('ss_D21', 'ss_show_D21', profile, intake_H7, intake_K7, intake_H8, intake_K8, intake_H10, intake_K10, intake_H26, intake_K26, intake_H27, intake_K27, intake_H33, intake_K33, intake_H35tax, intake_K35tax, intake_H35, intake_K35, VALintake_H20, VALintake_K20, intake_H39, bpStartAlter, bpEndAlter, ss_D25, ss_D26, ss_D27, ss_D28, ss_D29, ss_D30, ss_D31, ss_D32, ss_D33, ss_D34, alterUncountableIncmStartSpouse1, alterUncountableIncmStartSpouse2, 'microCalculation_ss_D21');

            var ss_C21 = check_val($('#ss_C21').val());

            var ss_D21 = check_val($('#ss_D21').val());

            // ss C41/D41...........................................
            var ss_C41 = check_val((parseFloat(ss_C20) + parseFloat(ss_C21)) - parseFloat(ss_C22));
            var ss_D41 = check_val((parseFloat(ss_D20) + parseFloat(ss_D21)) - parseFloat(ss_D22));
            //alert(ss_D41);
            $('#ss_C41').val(ss_C41);
            $('#ss_D41').val(ss_D41);

            // ss C42/D42...........................................
            var ss_C42 = check_val(parseFloat(ss_C6) * Math.pow(parseFloat(1.031), check_val(parseFloat(ss_C24) - parseFloat(ss_C23))));
            var ss_D42 = check_val(parseFloat(ss_D6) * Math.pow(parseFloat(1.031), check_val(parseFloat(ss_D24) - parseFloat(ss_D23))));

            // ss C43/D43...........................................
            var ss_C43 = check_val(parseFloat(ss_C42) * parseFloat(0.5));
            var ss_D43 = check_val(parseFloat(ss_D42) * parseFloat(0.5));

            // ss C44/D44...........................................

            var rothPercentage = $("#intake_H38").val();
            var splitValue = rothPercentage.split("/");
            var firstRothValue = parseFloat(splitValue[0]);
            var secondRothValue = parseFloat(splitValue[1]);
            var getMainSelectedValue = $("#intake_H37").val();

            var FirstRothAmount = parseFloat((firstRothValue / 100) * getMainSelectedValue);

            var rothPercentageSpouse = $("#intake_K38").val();
            var splitValueSpouse = rothPercentageSpouse.split("/");
            var firstRothValueSpouse = parseFloat(splitValueSpouse[0]);
            var getMainSelectedValueSpouse = $("#intake_K37").val();

            var FirstRothAmountSpouse = (firstRothValueSpouse / 100) * getMainSelectedValueSpouse;
            var totalAmountEntered = check_val(parseFloat(getMainSelectedValue) + parseFloat(getMainSelectedValueSpouse));
            var valueSelected = check_val(parseFloat(FirstRothAmount) + parseFloat(FirstRothAmountSpouse));

            var totalPercentageOfTax = check_val(parseFloat(valueSelected) / parseFloat(totalAmountEntered)).toFixed(2);

            var ss_C44 = check_val(
                parseFloat(ss_C11) +
                parseFloat(ss_C14) +
                parseFloat(ss_C17) * parseFloat(totalPercentageOfTax) -
                12 * (parseFloat(intake_H35) + parseFloat(intake_K35) + parseFloat(intake_H35tax) + parseFloat(intake_K35tax))
            );


            var ss_D44 = check_val(parseFloat(ss_D11) + parseFloat(ss_D14) + parseFloat(ss_D17) * parseFloat(totalPercentageOfTax) - 12 * (parseFloat(intake_H35) + parseFloat(intake_K35) + parseFloat(intake_H35tax) + parseFloat(intake_K35tax)));
            //alert(ss_D44); 20,515.48744752
            ss_C44 = Math.round(ss_C44)
            ss_D44 = Math.round(ss_D44)


            // ss C45/D45...........................................

            // var ss_C45 = check_val(parseFloat(intake_H35) + parseFloat(intake_K35));

            var ss_C45 = check_val(12 * (parseFloat(intake_H35tax) + parseFloat(intake_K35tax)));

            var ss_D45 = ss_C45;

            // ss C46/D46...........................................
            var ss_C46 = check_val(parseFloat(ss_C43) + parseFloat(ss_C44) + parseFloat(ss_C45));
            var ss_D46 = check_val(parseFloat(ss_D43) + parseFloat(ss_D44) + parseFloat(ss_D45));


            // ss C47/D47...........................................
            var ss_C47 = 0;
            var ss_D47 = 0;


            // ss C48/D48, C49/D49..................................
            if (ss_C46 > ss_C47) {
                var ss_C48 = 'Yes';
                var ss_C49 = check_val(parseFloat(ss_C46) - parseFloat(ss_C47));
            } else {
                var ss_C48 = 'No';
                var ss_C49 = 0;
            }

            if (ss_D46 > ss_D47) {
                var ss_D48 = 'Yes';
                var ss_D49 = check_val(parseFloat(ss_D46) - parseFloat(ss_D47));
            } else {
                var ss_D48 = 'No';
                var ss_D49 = 0;
            }

            // ss C50/D50, C53/D53...........................................
            if (intake_H49 == 1) {
                var ss_C50 = 32000;
                var ss_D50 = ss_C50;
                var ss_C53 = 12000;
                var ss_D53 = ss_C53;
            } else if (intake_H49 == 2) {
                var ss_C50 = 25000;
                var ss_D50 = ss_C50;
                var ss_C53 = 9000;
                var ss_D53 = ss_C53;
            } else {
                var ss_C50 = 0;
                var ss_D50 = ss_C50;
                var ss_C53 = 0;
                var ss_D53 = ss_C53;
            }

            // ss C51/D51, C52/D52...........................................
            if (ss_C49 > ss_C50) {
                var ss_C51 = 'Yes';
                var ss_C52 = check_val(parseFloat(ss_C49) - parseFloat(ss_C50));
            } else {
                var ss_C51 = 'No';
                var ss_C52 = 0;
            }


            if (ss_D49 > ss_D50) {
                var ss_D51 = 'Yes';
                var ss_D52 = check_val(parseFloat(ss_D49) - parseFloat(ss_D50));
            } else {
                var ss_D51 = 'No';
                var ss_D52 = 0;
            }

            // ss C54/D54..................................
            var ss_C54 = (ss_C52 > ss_C53) ? check_val(parseFloat(ss_C52) - parseFloat(ss_C53)) : 0;
            var ss_D54 = (ss_D52 > ss_D53) ? check_val(parseFloat(ss_D52) - parseFloat(ss_D53)) : 0;

            // ss C55/D55..................................
            var ss_C55 = Math.min(ss_C52, ss_C53);
            var ss_D55 = Math.min(ss_D52, ss_D53);

            // ss C56/D56..................................
            var ss_C56 = check_val(parseFloat(ss_C55) / 2);
            var ss_D56 = check_val(parseFloat(ss_D55) / 2);

            // ss C57/D57..................................
            var ss_C57 = Math.min(ss_C43, ss_C56);
            var ss_D57 = Math.min(ss_D43, ss_D56);

            // ss C58/D58...........................................

            var ss_C58 = check_val(parseFloat(ss_C54) * parseFloat(0.85));
            var ss_D58 = check_val(parseFloat(ss_D54) * parseFloat(0.85));


            // ss C59/D59...........................................
            var ss_C59 = (intake_H49 == 3) ? check_val(parseFloat(ss_C49) * parseFloat(0.85)) : check_val(parseFloat(ss_C57) + parseFloat(ss_C58));
            var ss_D59 = (intake_H49 == 3) ? check_val(parseFloat(ss_D49) * parseFloat(0.85)) : check_val(parseFloat(ss_D57) + parseFloat(ss_D58));
            //alert(ss_C58)

            var intakeCurrentStart = FRAintake_H18;
            var intakeCurrentEnd = FRAintake_H19;
            var intakeAlterEnd = FRAintake_H20;
            // alert(intake_H51)

            var C13 = intake_H51;
            var CAlternative13 = intake_H51;
            //alert(intake_H51)
            var Inflation = (0.031);
            var secondDisc = ss_C6;
            var secondDiscAlter = ss_D6;

            // var getProjectedIncome = Math.round(ss_C6 * Math.pow((1 + Inflation), (intakeCurrentEnd - intakeCurrentStart)));
            // var currentProjectedIncome = getProjectedIncome + ss_C11 + ss_C14 + ss_C17;

            const IncomeGoal = intake_H39;
            var getProjectedIncome = Math.round(IncomeGoal * Math.pow((1 + Inflation), (bpEndCurrent - bpStartCurrent)));
            var currentProjectedIncome = getProjectedIncome;

            // var getProjectedIncomeAlterNative = secondDiscAlter * Math.pow((1 + Inflation), (intakeAlterEnd - intakeCurrentStart));
            // var aleterProjectedIncome = getProjectedIncomeAlterNative + ss_D11 + ss_D14 + ss_D17;

            var getProjectedIncomeAlterNative = Math.round(IncomeGoal * Math.pow((1 + Inflation), (bpEndAlter - bpStartAlter)));
            var aleterProjectedIncome = getProjectedIncomeAlterNative;

            var resultCurrent = Math.round(C13 * Math.pow((1 + Inflation), (intakeCurrentEnd - intakeCurrentStart)));
            var resultAlterNative = Math.floor(CAlternative13 * Math.pow((1 + Inflation), (intakeAlterEnd - intakeCurrentStart)));

            var formattedResult = currentProjectedIncome.toLocaleString('en-US', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });


            $("#disDataCurrent").html(formattedResult) // first current dis
            $("#disclosures_project_income_current").val(currentProjectedIncome)
            $("#disclosures_project_income_alter").val(aleterProjectedIncome)
            var formattedResultAlter = aleterProjectedIncome.toLocaleString('en-US', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });
            var resultAlter = Math.round(IncomeGoal * Math.pow((1 + Inflation), (bpEndAlter - bpStartAlter)));
            var formattedResultAlter = resultAlter.toLocaleString('en-US', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });
            $("#disDataAlternative").html(formattedResultAlter) // first alter dis

            var percentageCurrent = (ss_C46 / currentProjectedIncome) * 100;
            var theAlter = (ss_D46 / aleterProjectedIncome) * 100;





            var resultCurrent = Math.round(secondDisc * Math.pow((1 + Inflation), (bpEndCurrent - bpStartCurrent)));
            var resultAlterNative = secondDiscAlter * Math.pow((1 + Inflation), (bpEndAlter - bpStartAlter));
            //alert(resultAlterNative)
            var formattedResult = resultCurrent.toLocaleString('en-US', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });
            var formattedResultAlter = resultAlterNative.toLocaleString('en-US', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });
            $("#disclosures_social_current").val(resultCurrent)
            $("#disclosures_social_alter").val(resultAlterNative)
            $("#secDataCurrent").html(formattedResult) // second current dis
            $("#secDataAlternative").html(formattedResultAlter) // second alter dis


            // ss C60/D60...........................................
            var ss_C60 = check_val(parseFloat(ss_C42) * parseFloat(0.85));
            //alert(ss_C42);
            var ss_D60 = check_val(parseFloat(ss_D42) * parseFloat(0.85));

            // ss C61/D61..................................
            var ss_C61 = Math.min(ss_C59, ss_C60); //65,66
            var ss_D61 = Math.min(ss_D59, ss_D60);

            // ss C62/D62...........................................
            var ss_C62 = check_val(parseFloat(ss_C5) - parseFloat(ss_C6));
            var ss_D62 = check_val(parseFloat(ss_D5) - parseFloat(ss_D6));

            //check roath

            var rothPercentage = $("#intake_H38").val();
            var splitValue = rothPercentage.split("/");
            var firstRothValue = parseFloat(splitValue[0]) / 100;
            var secondRothValue = parseFloat(splitValue[1]) / 100;




            var ss_C65 = ss_C6;
            var ss_D65 = ss_D6;
            var ss_C66 = ss_C61;
            var ss_D66 = ss_D61;
            var ss_C67 = ss_C44;
            var ss_D67 = ss_D44;
            var ss_C68 = check_val(parseFloat(ss_C66) + parseFloat(ss_C67));
            var ss_D68 = check_val(parseFloat(ss_D66) + parseFloat(ss_D67));
            ss_D68 = Math.round(ss_D68)
            ss_C68 = Math.round(ss_C68)

            $('#ss_C65').val(ss_C65);
            $('#ss_D65').val(ss_D65);
            $('#ss_C66').val(ss_C66);
            $('#ss_D66').val(ss_D66);
            $('#ss_C67').val(ss_C67);
            $('#ss_D67').val(ss_D67);
            $('#ss_C68').val(ss_C68);
            $('#ss_D68').val(ss_D68);
            $('#ss_spouse1').val(intake_H4);
            $('#ss_spouse2').val(intake_K4);

            const percentageOfCurrent = parseFloat(ss_C68) / parseFloat(getProjectedIncome) * 100;
            $("#theDataCurrent").html(percentageOfCurrent.toFixed(2));

            const percentageOfAlter = parseFloat(ss_D68) / parseFloat(getProjectedIncomeAlterNative) * 100;
            $("#theDataAlter").html(percentageOfAlter.toFixed(2));

            $("#current_projected_income_tax").val(percentageOfCurrent.toFixed(2))
            $("#alter_projected_income_tax").val(percentageOfAlter.toFixed(2))

            // ss C71/D71...........................................
            var ss_C71 = check_val(Math.min(check_val((parseFloat(ss_C6) + parseFloat(ss_C11) + parseFloat(ss_C14)) / parseFloat(ss_C5)), 1) * 100);
            var ss_D71 = check_val(Math.min(check_val((parseFloat(ss_D6) + parseFloat(ss_D11) + parseFloat(ss_D14)) / parseFloat(ss_D5)), 1) * 100);
            $('#ss_C71').val(ss_C71);
            $('#ss_D71').val(ss_D71);

            // ss C72/D72...........................................
            if (profile == 4 || profile == 6) {
                var ss_C72 = check_val(Math.min(check_val(parseFloat(ss_C6) / parseFloat(ss_C5)), 1) * 100);
                var ss_D72 = check_val(Math.min(check_val(parseFloat(ss_D6) / parseFloat(ss_D5)), 1) * 100);
            } else {
                var ss_C72 = check_val(Math.min(check_val((parseFloat(ss_C6) + parseFloat(ss_C11)) / parseFloat(ss_C5)), 1) * 100);
                var ss_D72 = check_val(Math.min(check_val((parseFloat(ss_D6) + parseFloat(ss_D11)) / parseFloat(ss_D5)), 1) * 100);
            }
            $('#ss_C72').val(ss_C72);
            $('#ss_D72').val(ss_D72);

            // ss C73/D73...........................................
            var CalssC73 = (ss_C62 > check_val(parseFloat(ss_C11) + parseFloat(ss_C14))) ? check_val((parseFloat(ss_C62) + parseFloat(ss_C61)) / parseFloat(ss_C5)) : check_val((parseFloat(ss_C11) + parseFloat(ss_C14) + parseFloat(ss_C61)) / parseFloat(ss_C5));

            var ss_C73 = parseFloat(ss_C68) / (parseFloat(ss_C5) * Math.pow((1 + Inflation), (bpEndCurrent - bpStartCurrent)));
            // console.log("ss_C68",ss_C68);


            ss_C73 = Math.min(ss_C73, 1) * 100;


            var d5New = ss_D5 * Math.pow(parseFloat(1.025), check_val(3.10));
            var CalssD73 = (ss_D62 > check_val(parseFloat(ss_D11) + parseFloat(ss_D14))) ? check_val((parseFloat(ss_D62) + parseFloat(ss_D61)) / parseFloat(d5New)) : check_val((parseFloat(ss_D11) + parseFloat(ss_D14) + parseFloat(ss_D61)) / parseFloat(ss_D5));

            //alert(d5New);
            var ss_D73 = ss_D68 / (ss_D5 * Math.pow((1 + Inflation), (bpEndAlter - bpStartAlter)));
            ss_D73 = Math.min(ss_D73, 1) * 100;
            // alert(ss_D73)
            // alert(ss_D73);

            $('#ss_C73').val(ss_C73);
            $('#ss_D73').val(ss_D73);

            $('#ss_TH').val(c_intake_H42 + ' Years');
            $('#ss_H20').val(c_intake_H43);

            // ss C74/D74...........................................
            // var ss_C74 = (intake_H49 == 2)? 0 : Math.max(ss_C7, ss_C8);
            // var ss_D74 = (intake_H49 == 2)? 0 : Math.max(ss_D7, ss_D8);

            var ss_C74 = Math.max(ss_C7, ss_C8); //c15,c16

            var ss_D74 = Math.max(ss_D7, ss_D8); //D16,D16

            var ss_C741 = Math.max(ss_C7, ss_C8);
            var ss_D741 = Math.max(ss_D7, ss_D8);

            const pensionTrueSpouse1 = $("#intake_H26").val(); // Yes/No
            const pensionTrueSpouse2 = $("#intake_K26").val(); // Yes/No

            const pensionSpouse1 = parseFloat($("#intake_H27").val()) || 0;
            const pensionSpouse2 = parseFloat($("#intake_K27").val()) || 0;

            const survivorBenefitSpouse1 = parseFloat($("#monthly_benefit_spouse_one").val()) || 0;
            const survivorBenefitSpouse2 = parseFloat($("#monthly_benefit_spouse_two").val()) || 0;

            var checkFirstSpouse = pensionTrueSpouse1; //PensionTrueSpouse1
            var checkSecondSpouse = pensionTrueSpouse2; //PensionTrueSpouse2
            // if (checkFirstSpouse == 'Yes') {
            //     var pensionGurAmount = $("#intake_H27").val(); //PensionSpouse1
            //     var pensionAmount = check_val(parseFloat(pensionGurAmount) * 12);
            //     var pensionGurAmountSpouse = $("#monthly_benefit_spouse_one").val();
            //     var pensionAmountSpouse = check_val(parseFloat(pensionGurAmountSpouse) * 12);
            //     var ss_C74 = check_val(parseFloat(ss_C74) + parseFloat(pensionAmountSpouse));
            //     var ss_D74 = check_val(parseFloat(ss_D74) + parseFloat(pensionAmountSpouse));
            //     var ss_C74_spouse = check_val(parseFloat(ss_C74_spouse) + parseFloat(pensionAmount));
            //     var ss_D74_spouse = check_val(parseFloat(ss_D74_spouse) + parseFloat(pensionAmount));
            // }

            if (pensionTrueSpouse1 === "Yes") {
                ss_C74 += 12 * pensionSpouse1;
                ss_D74 += 12 * pensionSpouse1;
            }
            if (pensionTrueSpouse2 === "Yes") {
                ss_C74 += 12 * survivorBenefitSpouse2;
                ss_D74 += 12 * survivorBenefitSpouse2;
            }

            // For ss_C741 and ss_D741
            if (pensionTrueSpouse2 === "Yes") {
                ss_C741 += 12 * pensionSpouse2;
                ss_D741 += 12 * pensionSpouse2;
            }
            if (pensionTrueSpouse1 === "Yes") {
                ss_C741 += 12 * survivorBenefitSpouse1;
                ss_D741 += 12 * survivorBenefitSpouse1;
            }
            $("#ss_C74").val(check_val(ss_C74));
            $("#ss_D74").val(check_val(ss_D74));
            $("#ss_C741").val(check_val(ss_C741));
            $("#ss_D741").val(check_val(ss_D741));

            var ss_C74_spouse = ss_C74;
            var ss_D74_spouse = ss_D74;

            // $('#ss_C74').val(ss_C74_spouse);
            // $('#ss_D74').val(ss_D74_spouse);

            // $('#ss_C741').val(ss_C74);
            // $('#ss_D741').val(ss_D74);


            // Remaining Current fields.......
            // $('#current_H6').val(check_val((1 - parseFloat(ss_C9)) * parseFloat(intake_H15) * 12));
            // $('#current_K6').val(check_val((1 - parseFloat(ss_C10)) * parseFloat(intake_K15) * 12));
            const resultCurrentH6 = calculate_current_H6();
            $('#current_H6').val(resultCurrentH6);

            const resultCurrentK6 = calculateCurrentK6();
            $('#current_K6').val(resultCurrentK6);

            // $('#current_H35').val(check_val((1 - parseFloat(ss_D9)) * parseFloat(intake_H15) * 12));
            // $('#current_K35').val(check_val((1 - parseFloat(ss_D10)) * parseFloat(intake_K15) * 12));

            // $('#current_H8').val(ss_C7);
            // $('#current_K8').val(ss_C8);
            console.log("ss_C5", ss_C5);

            $('#current_H10').val(ss_C5);
            $('#current_H11').val(ss_C6);
            $('#current_H12').val(ss_C11);
            $('#current_H13').val(ss_C14);
            $('#current_H14').val(ss_C17);
            $('#current_H16').val(ss_C20);
            $('#current_H17').val(ss_C21);
            $('#current_H18').val(ss_C41);
            // $('#current_H37').val(ss_D7);
            // $('#current_K37').val(ss_D8);
            $('#current_H39').val(ss_D5);
            $('#current_H40').val(ss_D6);
            $('#current_H41').val(ss_D11);
            $('#current_H42').val(ss_D14);
            $('#current_H43').val(ss_D17); //check
            $('#current_H45').val(ss_D20);
            $('#current_H46').val(ss_D21);
            $('#current_H47').val(check_val(parseFloat(ss_D37) + parseFloat(ss_D40)));
            $('#current_H48').val(ss_D41);

            $('#current_TH').val(c_intake_H42 + ' Years');
            $('#current_H20').val(c_intake_H43);
            $('#current_TH1').val(c_intake_H42 + ' Years');
            $('#current_H201').val(c_intake_H43);

            const resultAlternateH35 = calculateAlternateH35();
            $('#current_H35').val(resultAlternateH35);

            const resultAlternateK35 = calculateAlternateK35();
            $('#current_K35').val(resultAlternateK35);

            /* |||||||||||||||||||||||| OPTIMIZED INPUT |||||||||||||||||||||||| */

            $('#opInput_H4').val(check_val(12 * parseFloat(intake_H14)));
            $('#opInput_K4').val(check_val(12 * parseFloat(intake_K14)));
            $('#opInput_H5').val(TEXTintake_H18);
            $('#opInput_K5').val(TEXTintake_K18);
            $('#opInput_H7').val(TEXTintake_H21);
            $('#opInput_K7').val(TEXTintake_K21);
            if (intake_H53 == 1) {
                $("#opInput_H21").val('Single Premium Immediate Annuity (SPIA)');
            } else if (intake_H53 == 2) {
                $("#opInput_H21").val('Deferred Annuity with Income Rider (DAIR)');
            } else {
                $("#opInput_H21").val('Deferred Income Annuity (DIA)');
            }
            $('#opInput_H22').val(intake_H54);
            var opInput_H23 = intake_H55;
            $('#opInput_H23').val(opInput_H23);
            var opInput_H24 = intake_H56;
            $('#opInput_H24').val(opInput_H24);
            var opInput_H25 = intake_H57;
            $('#opInput_H25').val(opInput_H25);

            $('#opInput_TH').val(c_intake_H42 + ' Years');
            $('#opInput_H20').val(c_intake_H43);



            $('#opOutput_spouse1').val(intake_H4);
            $('#opOutput_spouse2').val(intake_K4);

            /* |||||||||||||||||||||||| OPTIMIZED OUTPUT |||||||||||||||||||||||| */

            // opOutput C11/D11.....................................
            var opOutput_C11 = check_val(intake_H51);
            $('#opOutput_C11').val(opOutput_C11);

            // opOutput C13, C14....................................
            var opOutput_C13 = (intake_H8 == "Yes") ? check_val(12 * parseFloat(intake_H10)) : annualFromSpouse(VALintake_H21, 'H');
            var opOutput_C14 = (intake_K8 == "Yes") ? check_val(12 * parseFloat(intake_K10)) : annualFromSpouse(VALintake_K21, 'K');

            // opOutput C15........................................
            var CalopOutputC15 = check_val(parseFloat(FRAintake_H16) - parseFloat(FRAintake_H21)) * 12;
            var opOutput_C15 = (CalopOutputC15 <= 36) ? Math.max(CalopOutputC15 * check_val(parseFloat(0.6944) / 100), 0) : Math.max((parseFloat(0.25) * check_val(parseFloat(FRAintake_H16) - parseFloat(FRAintake_H21) - 3) * 12 * check_val(parseFloat(0.4166) / 100)), 0);
            //var opOutput_C15 =  Math.max((parseFloat(0.25) * check_val(parseFloat(FRAintake_H16) - parseFloat(FRAintake_H21) - 3) * 12 * check_val(parseFloat(0.4166) / 100)), 0);

            // opOutput C16........................................
            var CalopOutputC16 = check_val(parseFloat(FRAintake_K16) - parseFloat(FRAintake_K21)) * 12;
            var opOutput_C16 = (CalopOutputC16 <= 36) ? Math.max(CalopOutputC16 * check_val(parseFloat(0.6944) / 100), 0) : Math.max((parseFloat(0.25) * check_val(parseFloat(FRAintake_K16) - parseFloat(FRAintake_K21) - 3) * 12 * check_val(parseFloat(0.4166) / 100)), 0);

            // opOutput C12........................................
            // var opOutput_C12 = check_val(((parseFloat(opOutput_C13) + parseFloat(opOutput_C14)) + ((1 - parseFloat(opOutput_C15)) * parseFloat(intake_H15) * 12)) + ((1 - parseFloat(opOutput_C16)) * parseFloat(intake_K15) * 12));            
            $('#opInput_H8').val(opOutput_C13);
            $('#opInput_K8').val(opOutput_C14);

            function calculateOpInputH6() {
                try {
                    const curBenefitTrueSpouse1 = (intake_H8 || "").trim(); // "Yes" or "No"
                    const SpousalBenefitSpouse1 = parseFloat(intake_H15) || 0;
                    const fraSpouse1 = parseFloat(intake_H16) || 0;
                    const ageSpouse1 = parseFloat(intake_H6) || 0;
                    const ageSpouse2 = parseFloat(intake_K6) || 0;
                    const curBenefitAgeSpouse1 = parseFloat(intake_H9) || 0;
                    const optRetireAgeSpouse1 = parseFloat(FRAintake_H21) || 0;
                    const curBenefitTrueSpouse2 = (intake_K8 || "").trim(); // "Yes" or "No"
                    const curBenefitAgeSpouse2 = parseFloat(intake_K9) || 0;
                    const optRetireAgeSpouse2 = parseFloat(FRAintake_K21) || 0;
                    const ssbSpouse2 = parseFloat(intake_K13) || 0;
                    const SpousalBenefitSpouse2 = parseFloat(intake_K15) || 0;
                    const D24 = parseFloat($('#opInput_H8').val()) || 0;

                    // Step 1: optStartyearsbSpouse1
                    let optStartyearsbSpouse1 = 0;
                    if (SpousalBenefitSpouse1 > 0) {
                        const spouse1Start = (curBenefitTrueSpouse1 === "Yes" ? curBenefitAgeSpouse1 : optRetireAgeSpouse1) - ageSpouse1;
                        const spouse2Start = (curBenefitTrueSpouse2 === "Yes" ? curBenefitAgeSpouse2 : optRetireAgeSpouse2) - ageSpouse2;
                        optStartyearsbSpouse1 = Math.max(spouse1Start, spouse2Start, 0);
                    }


                    // Step 2: optBRfactorSpouse1
                    let optBRfactorSpouse1 = 0;
                    if (SpousalBenefitSpouse1 > 0) {
                        const earlyMonths = ((fraSpouse1 - ageSpouse1) - optStartyearsbSpouse1) * 12;

                        if (earlyMonths > 0) {
                            if (earlyMonths <= 36) {
                                optBRfactorSpouse1 = earlyMonths * (0.6944 / 100);
                            } else {
                                const extraMonths = earlyMonths - 36;
                                optBRfactorSpouse1 = 0.25 + (extraMonths * 0.4166 / 100);
                            }
                            optBRfactorSpouse1 = Math.max(optBRfactorSpouse1, 0);
                        }
                    }

                    // Step 3: Final Benefit Calculation
                    let result = 0;

                    const halfSSB2 = (12 * ssbSpouse2) / 2;

                    if (curBenefitTrueSpouse1 === "Yes") {
                        result = (1 - optBRfactorSpouse1) * 12 * SpousalBenefitSpouse1;
                    } else if (optRetireAgeSpouse1 <= fraSpouse1) {
                        result = (1 - optBRfactorSpouse1) * 12 * SpousalBenefitSpouse1;
                    } else {
                        result = Math.min(halfSSB2, Math.max(halfSSB2 - D24, 0));
                    }

                    return result.toFixed(2);
                } catch (err) {
                    console.error("Error calculating opInput_H6:", err);
                    return "";
                }
            }

            function calculateOpInputK6() {
                try {
                    const curBenefitTrueSpouse2 = intake_K8; // "Yes" or "No"
                    const SpousalBenefitSpouse2 = intake_K15;
                    const fraSpouse2 = intake_K16;
                    const ageSpouse2 = intake_K6;
                    const curBenefitAgeSpouse2 = intake_K9;
                    const optRetireAgeSpouse2 = FRAintake_K21;

                    const curBenefitTrueSpouse1 = intake_H8; // "Yes" or "No"
                    const curBenefitAgeSpouse1 = intake_H9;
                    const optRetireAgeSpouse1 = FRAintake_H21;
                    const ageSpouse1 = intake_H6;
                    const ssbSpouse1 = intake_H13;
                    const D25 = parseFloat($('#opInput_K8').val()) || 0;

                    // Step 1: optStartyearsbSpouse2
                    const start1 = (curBenefitTrueSpouse1 === "Yes" ? curBenefitAgeSpouse1 : optRetireAgeSpouse1) - ageSpouse1;
                    const start2 = (curBenefitTrueSpouse2 === "Yes" ? curBenefitAgeSpouse2 : optRetireAgeSpouse2) - ageSpouse2;
                    const optStartyearsbSpouse2 = SpousalBenefitSpouse2 > 0 ? Math.max(start1, start2, 0) : 0;

                    // Step 2: optBRfactorSpouse2
                    let optBRfactorSpouse2 = 0;
                    if (SpousalBenefitSpouse2 > 0) {
                        const earlyMonths = ((fraSpouse2 - ageSpouse2) - optStartyearsbSpouse2) * 12;
                        if (earlyMonths <= 36) {
                            optBRfactorSpouse2 = Math.max(earlyMonths * (0.6944 / 100), 0);
                        } else {
                            const extraMonths = earlyMonths - 36;
                            optBRfactorSpouse2 = Math.max(0.25 + (extraMonths * (0.4166 / 100)), 0);
                        }
                    }

                    // Step 3: Final Calculation
                    let result = 0;
                    if (curBenefitTrueSpouse2 === "Yes") {
                        result = (1 - optBRfactorSpouse2) * 12 * SpousalBenefitSpouse2;
                    } else if (optRetireAgeSpouse2 <= fraSpouse2) {
                        result = (1 - optBRfactorSpouse2) * 12 * SpousalBenefitSpouse2;
                    } else {
                        const halfSSB1 = (12 * ssbSpouse1) / 2;
                        result = Math.min(halfSSB1, Math.max(halfSSB1 - D25, 0));
                    }

                    return result.toFixed(2);
                } catch (err) {
                    console.error("Error calculating opInput_K6:", err);
                    return "";
                }
            }

            const resultOpInputH6 = calculateOpInputH6();
            $('#opInput_H6').val(resultOpInputH6);

            const resultOpK6 = calculateOpInputK6();
            $('#opInput_K6').val(resultOpK6);

            let D241 = parseFloat(opOutput_C13);
            let D251 = parseFloat(opOutput_C14);
            let D301 = parseFloat(resultOpInputH6);
            let D311 = parseFloat(resultOpK6);

            var opOutput_C12 = Math.round(D241) + Math.round(D251) + D301 + D311;

            $('#opOutput_C12').val(opOutput_C12);

            // opOutput C18, C19...................................
            var opOutput_C18 = (intake_H26 == "Yes") ? check_val(12 * parseFloat(intake_H27)) : 0;
            var opOutput_C19 = (intake_K26 == "Yes") ? check_val(12 * parseFloat(intake_K27)) : 0;

            // opOutput C21, C22...................................
            var opOutput_C21 = check_val((12 * parseFloat(intake_H33)) + (12 * parseFloat(intake_H35)) + (12 * parseFloat(intake_H35tax)));
            var opOutput_C22 = check_val((12 * parseFloat(intake_K33)) + (12 * parseFloat(intake_K35)) + (12 * parseFloat(intake_K35tax)));

            // opOutput C20........................................
            var opOutput_C20 = check_val(parseFloat(opOutput_C21) + parseFloat(opOutput_C22));
            $('#opOutput_C20').val(opOutput_C20);

            // opOutput C26........................................
            var opOutput_C26 = check_val(intake_H54);
            $('#opOutput_C26').val(opOutput_C26);

            // opOutput C29........................................
            if (profile == 3 || profile == 4) {
                var opOutput_C29 = Math.min(check_val(parseFloat(FRAintake_H18) - parseFloat(intake_H6)), check_val(parseFloat(FRAintake_K18) - parseFloat(intake_K6))).toFixed(2);
            } else if (profile == 5 || profile == 6) {
                if (intake_H8 == "Yes") {
                    var opOutput_C29 = check_val(parseFloat(FRAintake_K18) - parseFloat(intake_K6)).toFixed(2);
                } else {
                    var opOutput_C29 = (intake_K8 == "Yes") ? check_val(parseFloat(FRAintake_H18) - parseFloat(intake_H6)).toFixed(2) : 0;
                }
            }

            // opOutput C30........................................
            if (profile == 3 || profile == 4) {
                var opOutput_C30 = Math.max(check_val(parseFloat(FRAintake_H21) - parseFloat(intake_H6)), check_val(parseFloat(FRAintake_K21) - parseFloat(intake_K6))).toFixed(2);
            } else if (profile == 5 || profile == 6) {
                if (intake_H8 == "Yes") {
                    var opOutput_C30 = check_val(parseFloat(FRAintake_K21) - parseFloat(intake_K6)).toFixed(2);
                } else {
                    var opOutput_C30 = (intake_K8 == "Yes") ? check_val(parseFloat(FRAintake_H21) - parseFloat(intake_H6)).toFixed(2) : 0;
                }
            }
            var opOutput_C29 = bpStartOptimum;
            var opOutput_C30 = bpEndOptimum;

            // opOutput C17........................................
            if (profile == 4 || profile == 6) {
                var opOutput_C17X = (intake_H26 == "Yes") ? check_val(12 * parseFloat(intake_H27)) : 0;
                var opOutput_C17Y = (intake_K26 == "Yes") ? check_val(12 * parseFloat(intake_K27)) : 0;
                var opOutput_C17 = parseFloat(opOutput_C17X) + parseFloat(opOutput_C17Y);
                var opOutput_D17 = opOutput_C17;
            } else {
                var opOutput_C17 = check_val((parseFloat(opOutput_C18) + parseFloat(opOutput_C19)) * Math.pow(parseFloat(1.025), check_val(parseFloat(opOutput_C30) - parseFloat(opOutput_C29))));
            }
            $('#opOutput_C17').val(opOutput_C17);
            $("#opOutput_C30").val(opOutput_C30);
            $("#opOutput_C29").val(opOutput_C29);

            // opOutput C5........................................
            var opOutput_C5 = Math.min(check_val((parseFloat(opOutput_C12) + parseFloat(opOutput_C17) + parseFloat(opOutput_C20) + parseFloat(opInput_H23)) / parseFloat(opOutput_C11)), 1) * 100;
            $('#opOutput_C5').val(opOutput_C5);

            // opOutput C6........................................
            if (profile == 4 || profile == 6) {
                var CalopOutputC6 = (opInput_H24 == "Yes") ? check_val((parseFloat(opOutput_C12) + parseFloat(opInput_H23)) / parseFloat(opOutput_C11)) : check_val(parseFloat(opOutput_C12) / parseFloat(opOutput_C11));
            } else {
                if(profile == 5 || profile == 3){ //old formula made active on 27/feb/2026
                    // var CalopOutputC6 = (opInput_H24 == "Yes") ? check_val((parseFloat(opOutput_C12) + parseFloat(opOutput_C17) + parseFloat(opOutput_C20) + parseFloat(opInput_H23)) / parseFloat(opOutput_C11)) : check_val((parseFloat(opOutput_C12) + parseFloat(opOutput_C17)) / parseFloat(opOutput_C11));
                    var CalopOutputC6 = (opInput_H24 == "Yes") ? check_val((parseFloat(opOutput_C12) + parseFloat(opOutput_C17) + parseFloat(opInput_H23)) / parseFloat(opOutput_C11)) : check_val((parseFloat(opOutput_C12) + parseFloat(opOutput_C17)) / parseFloat(opOutput_C11));
                }else{
                    var CalopOutputC6 = (opInput_H24 == "Yes") ? check_val((parseFloat(opOutput_C12) + parseFloat(opInput_H23)) / parseFloat(opOutput_C11)) : check_val(parseFloat(opOutput_C12) / parseFloat(opOutput_C11));
                }                
            }
            console.log("profile",profile);
            
            var opOutput_C6 = Math.min(CalopOutputC6, 1) * 100;
            $('#opOutput_C6').val(opOutput_C6);

            // opOutput C23........................................

            var CalopOutputC23 = check_val((check_val(parseFloat(opOutput_C11) - parseFloat(opOutput_C12)) * Math.pow(parseFloat(1.031), check_val(parseFloat(opOutput_C30) - parseFloat(opOutput_C29)))) - check_val(parseFloat(opOutput_C17) + parseFloat(opOutput_C20)));

            var opOutput_C23 = Math.max(CalopOutputC23, 0);
            $('#opOutput_C23').val(opOutput_C23);
            console.log("intake_H52", opOutput_C23);

            // $('#intake_H52, #intake_H55').val(opOutput_C23);
            $('#intake_H52').val(opOutput_C23);
            $('#intake_H55').val(opOutput_C23);


            // opOutput C31, C32, C33, C34........................................
            if (profile == 3 || profile == 4) {
                var opOutput_C31 = check_val(parseFloat(FRAintake_H18) - parseFloat(intake_H6)).toFixed(2);
                var opOutput_C32 = check_val(parseFloat(FRAintake_K18) - parseFloat(intake_K6)).toFixed(2);

                var opOutput_C33 = Math.max(check_val(parseFloat(FRAintake_H21) - parseFloat(intake_H6)), 0).toFixed(2);
                var opOutput_C34 = Math.max(check_val(parseFloat(FRAintake_K21) - parseFloat(intake_K6)), 0).toFixed(2);
            } else if (profile == 5 || profile == 6) {
                if (intake_H8 == "Yes") {
                    var opOutput_C31 = opOutput_C29;
                    var opOutput_C33 = opOutput_C29;
                } else {
                    var opOutput_C31 = check_val(parseFloat(FRAintake_H18) - parseFloat(intake_H6)).toFixed(2);
                    var opOutput_C33 = Math.max(check_val(parseFloat(FRAintake_H21) - parseFloat(intake_H6)), 0).toFixed(2);
                }
                if (intake_K8 == "Yes") {
                    var opOutput_C32 = opOutput_C29;
                    var opOutput_C34 = opOutput_C29;
                } else {
                    var opOutput_C32 = check_val(parseFloat(FRAintake_K18) - parseFloat(intake_K6)).toFixed(2);
                    var opOutput_C34 = Math.max(check_val(parseFloat(FRAintake_K21) - parseFloat(intake_K6)), 0).toFixed(2);
                }
            }

            // opOutput C35........................................
            if (profile == 3 || profile == 4) {
                var opOutput_C35 = (intake_H26 == "Yes" && check_val(parseFloat(intake_H28) - parseFloat(intake_H6)) < opOutput_C30) ? Math.max(check_val(parseFloat(intake_H28) - parseFloat(intake_H6)), opOutput_C29).toFixed(2) : 0;
            } else if (profile == 5 || profile == 6) {
                var opOutput_C35 = (intake_K26 == "Yes" && check_val(parseFloat(intake_H28) - parseFloat(intake_H6)) < opOutput_C30) ? Math.max(check_val(parseFloat(intake_H28) - parseFloat(intake_H6)), opOutput_C29).toFixed(2) : 0;
            }

            // opOutput C35, C36........................................
            var opOutput_C35 = (intake_H26 == "Yes" && check_val(parseFloat(intake_H28) - parseFloat(intake_H6)) < opOutput_C30) ? Math.max(check_val(parseFloat(intake_H28) - parseFloat(intake_H6)), opOutput_C29).toFixed(2) : 0;
            var opOutput_C36 = (intake_K26 == "Yes" && check_val(parseFloat(intake_K28) - parseFloat(intake_K6)) < opOutput_C30) ? Math.max(check_val(parseFloat(intake_K28) - parseFloat(intake_K6)), opOutput_C29).toFixed(2) : 0;

            // opOutput C37, C38........................................
            var opOutput_C37 = (check_val(parseFloat(intake_H34) - parseFloat(intake_H6)) < opOutput_C30) ? Math.max(check_val(parseFloat(intake_H34) - parseFloat(intake_H6)), opOutput_C29).toFixed(2) : 0;
            var opOutput_C38 = (check_val(parseFloat(intake_K34) - parseFloat(intake_K6)) < opOutput_C30) ? Math.max(check_val(parseFloat(intake_K34) - parseFloat(intake_K6)), opOutput_C29).toFixed(2) : 0;

            // opOutput C39, C40........................................
            var opOutput_C39 = (check_val(parseFloat(intake_H36age) - parseFloat(intake_H6)) < opOutput_C30) ? Math.max(check_val(parseFloat(intake_H36age) - parseFloat(intake_H6)), opOutput_C29).toFixed(2) : 0;

            var opOutput_C40 = (check_val(parseFloat(intake_K36) - parseFloat(intake_K6)) < opOutput_C30) ? Math.max(check_val(parseFloat(intake_K36) - parseFloat(intake_K6)), opOutput_C29).toFixed(2) : 0;

            // opOutput C41, C42........................................
            var opOutput_C41 = (intake_H23 == "Yes" && check_val(parseFloat(FRAintake_K21) - parseFloat(intake_K6)) < check_val(70 - parseFloat(intake_H6))) ? Math.max(check_val(parseFloat(FRAintake_K21) - parseFloat(intake_K6)), check_val(parseFloat(intake_H25) - parseFloat(intake_H6)), opOutput_C29).toFixed(2) : 0;
            var opOutput_C42 = (intake_H23 == "Yes" && check_val(parseFloat(FRAintake_K21) - parseFloat(intake_K6)) < check_val(70 - parseFloat(intake_H6))) ? check_val(70 - parseFloat(intake_H6)).toFixed(2) : 0;

            // opOutput C43........................................
            var opOutput_C43 = check_val((12 * parseFloat(intake_K11) * parseFloat(0.5) * check_val(parseFloat(opOutput_C42) - parseFloat(opOutput_C41))) * Math.pow(parseFloat(1.025), check_val(parseFloat(opOutput_C42) - parseFloat(opOutput_C41))));

            // opOutput C44, C45........................................
            var opOutput_C44 = (intake_K23 == "Yes" && check_val(parseFloat(FRAintake_H21) - parseFloat(intake_H6)) < check_val(70 - parseFloat(intake_K6))) ? Math.max(check_val(parseFloat(FRAintake_H21) - parseFloat(intake_H6)), check_val(parseFloat(intake_K25) - parseFloat(intake_K6)), opOutput_C29).toFixed(2) : 0;

            var opOutput_C45 = (intake_K23 == "Yes" && check_val(parseFloat(FRAintake_H21) - parseFloat(intake_H6)) < check_val(70 - parseFloat(intake_K6))) ? check_val(70 - parseFloat(intake_K6)).toFixed(2) : 0;

            // opOutput C46........................................
            var opOutput_C46 = check_val((12 * parseFloat(intake_H11) * parseFloat(0.5) * check_val(parseFloat(opOutput_C45) - parseFloat(opOutput_C44))) * Math.pow(parseFloat(1.025), check_val(parseFloat(opOutput_C45) - parseFloat(opOutput_C44))));

            // opOutput C28........................................
            var opOutput_C28 = check_val(parseFloat(opOutput_C43) + parseFloat(opOutput_C46));
            $('#opOutput_C28').val(opOutput_C28);


            var bridgeOptimizedEnd = FRAintake_H21;
            var COptimized13 = intake_H39;

            var Inflation = (0.031);
            var secondDiscOpti = opOutput_C12;


            // var optimizedProjectedIncome = Math.round(secondDiscOpti * Math.pow((1 + Inflation), (bridgeOptimizedEnd - intakeCurrentStart)));
            var optimizedProjectedIncome = Math.round(IncomeGoal * Math.pow((1 + Inflation), (bpEndOptimum - bpStartOptimum)));
            console.log("IncomeGoal",IncomeGoal);
            console.log("Inflation",(1 + Inflation));
            console.log("bpEndOptimum",bpEndOptimum);
            console.log("bpStartOptimum",bpStartOptimum);
            
            var optimizedProjectedReIncome = optimizedProjectedIncome + opOutput_C17 + opOutput_C20 + opOutput_C23;

            var resultCurrentOpti = Math.floor(COptimized13 * Math.pow((1 + Inflation), (bridgeOptimizedEnd - intakeCurrentStart)));

            var formattedResultOpti = optimizedProjectedIncome.toLocaleString('en-US', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });

            $("#disDataOptimized").html(formattedResultOpti)
            $("#disclosures_project_income_optimized").val(optimizedProjectedIncome)



            var secondDiscOpti = opOutput_C12;


            var resultCurrent = Math.round(secondDiscOpti * Math.pow((1 + Inflation), (bpEndOptimum - bpStartOptimum)));

            var formattedResultOpti = resultCurrent.toLocaleString('en-US', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });

            $("#secDataOptimized").html(formattedResultOpti)
            $("#disclosures_social_optimized").val(resultCurrent)

            let optUncountableIncmStartSpouse1 = Math.round((
                (uncountableAgeSpouse1 - ageSpouse1) < bpEndOptimum ?
                Math.max(uncountableAgeSpouse1 - ageSpouse1, bpStartOptimum) :
                0));

            let optUncountableIncmStartSpouse2 = Math.round((
                (uncountableAgeSpouse2 - ageSpouse2) < bpEndOptimum ?
                Math.max(uncountableAgeSpouse2 - ageSpouse2, bpStartOptimum) :
                0
            ));



            // opOutput C27........................................
            // micro('opOutput_C27', 'opOutput_show_C27', profile, intake_H7, intake_K7, intake_H8, intake_K8, intake_H10, intake_K10, intake_H26, intake_K26, intake_H27, intake_K27, intake_H33, intake_K33, intake_H35, intake_K35, VALintake_H21, VALintake_K21, intake_H39, opOutput_C29, opOutput_C30, opOutput_C31, opOutput_C32, opOutput_C33, opOutput_C34, opOutput_C35, opOutput_C36, opOutput_C37, opOutput_C38, opOutput_C39, opOutput_C40, 'microCalculation_opOutput_C27');

            micro('opOutput_C27', 'opOutput_show_C27', profile, intake_H7, intake_K7, intake_H8, intake_K8, intake_H10, intake_K10, intake_H26, intake_K26, intake_H27, intake_K27, intake_H33, intake_K33, intake_H35tax, intake_K35tax, intake_H35, intake_K35, VALintake_H21, VALintake_K21, intake_H39, bpStartOptimum, bpEndOptimum, opOutput_C31, opOutput_C32, opOutput_C33, opOutput_C34, opOutput_C35, opOutput_C36, opOutput_C37, opOutput_C38, opOutput_C39, opOutput_C40, optUncountableIncmStartSpouse1, optUncountableIncmStartSpouse2, 'microCalculation_opOutput_C27');

            var opOutput_C27 = check_val($('#opOutput_C27').val());

            var opOutput_C47 = check_val((parseFloat(opOutput_C26) + parseFloat(opOutput_C27)) - parseFloat(opOutput_C28));
            //alert(opOutput_C47);
            $('#opOutput_C47').val(opOutput_C47);
            var rothPercentageOptimize = $("#intake_H54a").val();
            var splitValueOptimize = rothPercentageOptimize.split("/");
            var firstRothValueOptimize = parseFloat(splitValueOptimize[0]);

            var getMainSelectedValueOptimize = $("#intake_H54").val();
            //alert(getMainSelectedValueOptimize)

            var FirstRothAmountOptimize = parseFloat((firstRothValueOptimize / 100) * getMainSelectedValueOptimize);


            var totalAmountEnteredOptimize = check_val(parseFloat(getMainSelectedValueOptimize));
            var valueSelectedOptimize = check_val(parseFloat(FirstRothAmountOptimize));
            //alert(FirstRothAmountOptimize)

            var totalPercentageOfTaxOptimized = check_val(parseFloat(valueSelectedOptimize) / parseFloat(totalAmountEnteredOptimize)).toFixed(2);

            var opOutput_C48 = check_val(parseFloat(opOutput_C12) * Math.pow(parseFloat(1.031), check_val(parseFloat(opOutput_C30) - parseFloat(opOutput_C29))));

            var opOutput_C49 = check_val(parseFloat(opOutput_C48) * parseFloat(0.5));
            var opOutput_C50 = Math.round(check_val(parseFloat(opOutput_C17) + parseFloat(opOutput_C20) + parseFloat(opOutput_C23) * parseFloat(totalPercentageOfTaxOptimized) - 12 * (parseFloat(intake_H35tax) + parseFloat(intake_K35tax) + parseFloat(intake_H35) + parseFloat(intake_K35))));
            // alert(totalPercentageOfTaxOptimized);
            //alert(opOutput_C50)
            // var opOutput_C51 = check_val(parseFloat(intake_H35) + parseFloat(intake_K35));
            var opOutput_C51 = check_val(12 * (parseFloat(intake_H35tax) + parseFloat(intake_K35tax)));
            var opOutput_C52 = check_val(parseFloat(opOutput_C49) + parseFloat(opOutput_C50) + parseFloat(opOutput_C51));

            var opOutput_C53 = 0;
            var opOutput_C54 = (opOutput_C52 > opOutput_C53) ? "Yes" : "No";
            var opOutput_C55 = (opOutput_C52 > opOutput_C53) ? check_val(parseFloat(opOutput_C52) - parseFloat(opOutput_C53)) : 0;

            if (intake_H49 == 1) {
                var opOutput_C56 = 32000;
                var opOutput_C59 = 12000;
            } else if (intake_H49 == 2) {
                var opOutput_C56 = 25000;
                var opOutput_C59 = 9000;
            } else {
                var opOutput_C56 = 0;
                var opOutput_C59 = 0;
            }

            var opOutput_C57 = (opOutput_C55 > opOutput_C56) ? "Yes" : "No";
            var opOutput_C58 = (opOutput_C55 > opOutput_C56) ? check_val(parseFloat(opOutput_C55) - parseFloat(opOutput_C56)) : 0;
            var opOutput_C60 = (opOutput_C58 > opOutput_C59) ? check_val(parseFloat(opOutput_C58) - parseFloat(opOutput_C59)) : 0;
            var opOutput_C61 = Math.min(opOutput_C58, opOutput_C59);
            var opOutput_C62 = check_val(parseFloat(opOutput_C61) / 2);
            var opOutput_C63 = Math.min(opOutput_C49, opOutput_C62);
            var opOutput_C64 = check_val(parseFloat(opOutput_C60) * parseFloat(0.85));

            var opOutput_C65 = (intake_H49 == 3) ? check_val(parseFloat(opOutput_C55) * parseFloat(0.85)) : check_val(parseFloat(opOutput_C63) + parseFloat(opOutput_C64));

            var opOutput_C66 = check_val(parseFloat(opOutput_C48) * parseFloat(0.85));
            var opOutput_C67 = Math.min(opOutput_C65, opOutput_C66);
            var opOutput_C68 = check_val(parseFloat(opOutput_C11) - parseFloat(opOutput_C12));

            // opOutput C7........................................
            var d5New = opOutput_C11 * Math.pow(parseFloat(1.025), check_val(3.10));


            //var CalopOutputC7 = (opOutput_C68 > check_val(parseFloat(opOutput_C17) + parseFloat(opOutput_C20))) ? check_val((parseFloat(opOutput_C68) + parseFloat(opOutput_C67)) / parseFloat(opOutput_C11)) : check_val((parseFloat(opOutput_C17) + parseFloat(opOutput_C20) + parseFloat(opOutput_C67)) / parseFloat(opOutput_C11));



            // opOutput C8........................................
            // if(intake_H49 == 2){
            //     var opOutput_C8 = 0;
            // } else {
            //     if(opInput_H25 == "Joint"){
            //         var opOutput_C8 = check_val(parseFloat(opInput_H23) + Math.max(opOutput_C13, opOutput_C14));
            //     } else {
            //         var opOutput_C8 = check_val(Math.max(opOutput_C13, opOutput_C14));
            //     }
            // }

            // if (opInput_H25 == "Joint") {
            //     var opOutput_C8 = check_val(parseFloat(opInput_H23) + Math.max(opOutput_C13, opOutput_C14));
            // } else {
            //     var opOutput_C8 = check_val(Math.max(opOutput_C13, opOutput_C14));
            // }
            // if (checkFirstSpouse == 'Yes') {
            //     var pensionGurAmount = $("#intake_H27").val();
            //     var pensionAmount = check_val(parseFloat(pensionGurAmount) * 12);
            //     var pensionGurAmountSpouse = $("#monthly_benefit_spouse_one").val();
            //     var pensionAmountSpouse = check_val(parseFloat(pensionGurAmountSpouse) * 12);
            //     var opOutput_C8Before = opOutput_C8;
            //     var opOutput_C8 = check_val(parseFloat(opOutput_C8) + parseFloat(pensionAmountSpouse));
            //     var opOutput_C8Spouse = check_val(parseFloat(opOutput_C8Before) + parseFloat(pensionAmount));
            // } else {
            //     var opOutput_C8Spouse = check_val(parseFloat(opOutput_C8));
            // }
            // $('#opOutput_C8').val(opOutput_C8);
            $("#intake_H57, #intake_spouse").on("change", function() {
                recalculateOutputs();
            });
            var opOutput_C74a = 0;
            var opOutput_D741 = 0;

            function recalculateOutputs() {
                const intakeSpouseVal = $("#intake_spouse").val(); // "1" or "2"
                const intakeH57 = $("#intake_H57").val(); // "Joint" or "Single"
                const intakeSpouse = intakeSpouseVal == 1 ? "Spouse1" : "Spouse2";

                let filingStatus = intakeH57 == "Joint" ? "Joint" : intakeSpouse;
                // var filingStatus = opInput_H25;
                var optimizedOutput = parseFloat($("#opInput_H23").val()) || 0;
                var survivorSpouse2 = survivorBenefitSpouse2; // SurvivorBenefitSpouse2
                var survivorSpouse1 = survivorBenefitSpouse1; // SurvivorBenefitSpouse1

                var maxVal = Math.max(D241, D251);

                const optimizedOutputD36 = parseFloat($("#opOutput_C23").val()) || 0;

                // ---------- SPOUSE 1 Output: opOutput_C74a ----------                        

                // Pension + Survivor Benefits
                if (pensionTrueSpouse1 === "Yes") {
                    opOutput_C74a += 12 * pensionSpouse1;
                }
                if (pensionTrueSpouse2 === "Yes") {
                    opOutput_C74a += 12 * survivorBenefitSpouse2;
                }
                // Add max of D24, D25
                opOutput_C74a += maxVal;

                // Conditionally add Optimized Output D36
                if (filingStatus == "Joint" || filingStatus == "Spouse1") {
                    opOutput_C74a += optimizedOutputD36;
                }
                opOutput_C74a = check_val(opOutput_C74a);
                $("#opOutput_C74a").val(opOutput_C74a);

                // ---------- SPOUSE 2 Output: opOutput_D741 ----------                       

                if (pensionTrueSpouse2 === "Yes") {
                    opOutput_D741 += 12 * pensionSpouse2;
                }
                if (pensionTrueSpouse1 === "Yes") {
                    opOutput_D741 += 12 * survivorBenefitSpouse1;
                }

                // Add max of D24, D25
                opOutput_D741 += maxVal;

                // Conditionally add Optimized Output D36
                if (filingStatus === "Joint" || filingStatus === "Spouse2") {
                    opOutput_D741 += optimizedOutputD36;
                }
                opOutput_D741 = check_val(opOutput_D741);
                $("#opOutput_D741").val(opOutput_D741);

            }
            recalculateOutputs();

            var opOutput_C8 = opOutput_D741;

            var opOutput_C71 = opOutput_C12;
            var opOutput_C72 = Math.round(opOutput_C67);
            var opOutput_C73 = Math.round(opOutput_C50);
            var opOutput_C74 = check_val(parseFloat(opOutput_C72) + parseFloat(opOutput_C73));
            opOutput_C74 = Math.round(opOutput_C74);

            var CalopOutputC7 = opOutput_C74 / (opOutput_C11 * Math.pow((1 + Inflation), (bpEndOptimum - bpStartOptimum)));


            var opOutput_C7 = Math.min(CalopOutputC7, 1) * 100;


            $('#opOutput_C7').val(opOutput_C7);
            const percentageOfOptimized = (opOutput_C74 / parseFloat(optimizedProjectedIncome)) * 100;
            $("#theDataOptimized").html(percentageOfOptimized.toFixed(2))
            $("#optimized_projected_income_tax").val(percentageOfOptimized.toFixed(2))

            $('#opOutput_C71').val(opOutput_C71);
            $('#opOutput_C72').val(opOutput_C72);
            $('#opOutput_C73').val(opOutput_C73);
            $('#opOutput_C74').val(opOutput_C74);
            // $('#opOutput_C74a').val(opOutput_C8Spouse);//
            $('#opOutput_D74a').val(ss_D74);

            $('#opOutput_C741').val(ss_D741);
            // $('#opOutput_D741').val(opOutput_C8);//

            $('#opOutput_D5').val(ss_D71);
            $('#opOutput_D6').val(ss_D72);
            $('#opOutput_D7').val(ss_D73);
            $('#opOutput_D8').val(ss_D74);
            $('#opOutput_D11').val(ss_D5);
            $('#opOutput_D12').val(ss_D6);
            $('#opOutput_D17').val(ss_D11);
            $('#opOutput_D20').val(ss_D14);
            $('#opOutput_D23').val(ss_D17);
            $('#opOutput_D26').val(ss_D20);
            $('#opOutput_D27').val(ss_D21);
            $('#opOutput_D28').val(ss_D22);
            $('#opOutput_D47').val(ss_D41);
            $('#opOutput_D71').val(ss_D65);
            $('#opOutput_D72').val(ss_D66);
            $('#opOutput_D73').val(ss_D67);
            $('#opOutput_D74').val(ss_D68);

            $('#opOutput_TH').val(c_intake_H42 + ' Years');
            $('#opOutput_H20').val(c_intake_H43);

            // $('#opInput_H6').val(check_val((1 - parseFloat(opOutput_C15)) * parseFloat(intake_H15) * 12));
            // $('#opInput_K6').val(check_val((1 - parseFloat(opOutput_C15)) * parseFloat(intake_K15) * 12));

            // $('#opInput_H8').val(opOutput_C13);
            // $('#opInput_K8').val(opOutput_C14);
            $('#opInput_H10').val(opOutput_C11);
            $('#opInput_H11').val(opOutput_C12);
            $('#opInput_H12').val(opOutput_C17);
            $('#opInput_H13').val(opOutput_C20);
            $('#opInput_H14').val(opOutput_C23);
            $('#opInput_H15').val(opOutput_C26);
            $('#opInput_H16').val(opOutput_C27);
            $('#opInput_H17').val(opOutput_C28);
            $('#opInput_H18').val(opOutput_C47);

            $('#opOutput_H18, #opOutput_H18a').html(TEXTintake_H18);
            $('#opOutput_K18, #opOutput_K18a').html(TEXTintake_K18);

            $('#opOutput_H20a').html(TEXTintake_H20);
            $('#opOutput_K20').html(TEXTintake_K20);
            $('#opOutput_H21').html(TEXTintake_H21);
            $('#opOutput_K21').html(TEXTintake_K21);


            // Remaining Optimized Input fields.......

            /* ||||||||||||||||||||||| PLAN COMPARISON ||||||||||||||||||||||| */

            $('#returnOF').html(intake_H40);

            $('#plan_C5').val(ss_C71);
            $('#plan_C6').val(ss_C72);
            $('#plan_C7').val(ss_C73);
            $('#plan_C8').val(ss_C74_spouse);
            $('#plan_C11').val(intake_H39);
            $('#plan_C12').val(ss_C6);
            $('#plan_C13').val(ss_C11);
            $('#plan_C14').val(ss_C14);
            $('#plan_C15').val(ss_C17);
            $('#plan_C1A').val(intake_H39);

            $('#plan_D5').val(opOutput_C5);
            $('#plan_D6').val(opOutput_C6);
            $('#plan_D7').val(opOutput_C7);
            $('#plan_D8').val(opOutput_C74a);
            $('#plan_D11').val(intake_H51);
            $('#plan_D12').val(opOutput_C12);
            $('#plan_D13').val(opOutput_C17);
            $('#plan_D14').val(opOutput_C20);
            $('#plan_D15').val(opOutput_C23);
            $('#plan_D1A').val(intake_H39);

            $('#plan_E5').val(ss_D71);
            $('#plan_E6').val(ss_D72);
            $('#plan_E7').val(ss_D73);
            $('#plan_E8').val(ss_D74_spouse);
            $('#plan_E11').val(intake_H39);
            $('#plan_E12').val(ss_D6);
            $('#plan_E13').val(ss_D11);
            $('#plan_E14').val(ss_D14);
            $('#plan_E15').val(ss_D17);
            $('#plan_E1A').val(intake_H39);

            var plan_C18 = check_val(parseFloat(intake_H37) + parseFloat(intake_K37));

            var plan_D18 = plan_C18;//
            var prob_D13 = check_val(parseFloat(plan_D18) - parseFloat(opOutput_C47));

            var plan_E18 = plan_C18;

            var totalCurrentValueofCapitalAvailable = (plan_C18 - ss_C21);
            var totalCurrentintake_H44 = intake_H44;

            var valueOfprob_C15 = (totalCurrentintake_H44 / 100) * totalCurrentValueofCapitalAvailable;
            var prob_C15 = valueOfprob_C15;

            var alternativeVal = (plan_E18 - ss_D21);
            var alternativeData = intake_H46;

            var alternativeDatat = (alternativeData / 100) * alternativeVal;
            var prob_C15 = valueOfprob_C15;
            var prob_E15 = alternativeDatat;
            var prob_D15 = $('#prob_D15').val(); //

            var prob_C18 = ss_C17 - prob_C15;
            if (prob_C18 < 1)
                prob_C18 = 0;
            var prob_E18 = opOutput_C23 - prob_E15;
            if (prob_E18 < 1)
                prob_E18 = 0;

            $('#plan_C18').val(plan_C18);
            $('#plan_D18').val(plan_D18);
            $('#plan_E18').val(plan_E18);

            $('#plan_H18C, #plan_H18A, #plan_H18Op').html(TEXTintake_H18);
            $('#plan_K18C, #plan_K18A, #plan_K18Op').html(TEXTintake_K18);

            $('#plan_H19').html(TEXTintake_H19);
            $('#plan_H20A').html(TEXTintake_H20);
            $('#plan_H21').html(TEXTintake_H21);
            $('#plan_K19').html(TEXTintake_K19);
            $('#plan_K20A').html(TEXTintake_K20);
            $('#plan_K21').html(TEXTintake_K21);








            var plan_C19 = ss_C41;
            var plan_D19 = opOutput_C47;
            var plan_E19 = ss_D41;

            var plan_C2C = intake_H39 / plan_C19 * 100;
            var plan_D2C = intake_H39 / plan_D19 * 100;
            var plan_E2C = intake_H39 / plan_E19 * 100;

            $('#plan_C2C').val(parseFloat(plan_C2C).toFixed(2));

            $('#plan_D2C').val(plan_D2C.toFixed(2));
            $('#plan_E2C').val(plan_E2C.toFixed(2));

            $('#plan_C19').val(plan_C19);
            $('#plan_D19').val(plan_D19);
            $('#plan_E19').val(plan_E19);

            $('#plan_C1B').val(plan_C19);
            $('#plan_D1B').val(plan_D19);
            $('#plan_E1B').val(plan_E19);

            console.log("plan_E19", plan_E19);

            var plan_C20 = check_val(parseFloat(plan_C18) - parseFloat(plan_C19));
            var plan_D20 = check_val(parseFloat(plan_D18) - parseFloat(plan_D19));
            var plan_E20 = check_val(parseFloat(plan_E18) - parseFloat(plan_E19 ?? 0));

            $('#plan_C20').val(plan_C20);
            $('#plan_D20').val(plan_D20);
            $('#plan_E20').val(plan_E20);

            var PERintake_H40 = check_val(parseFloat(intake_H40) / 100); // Change into Percent....
            //alert(PERintake_H40)
            var intake_H40a = $("#intake_H40a").val();
            var intake_H40b = $("#intake_H40b").val();
            $('#returnOFAlt').html(intake_H40a);
            $('#returnOFOp').html(intake_H40b);
            var plan_E24_data = 0;
            var planAlternativeTen = 0;
            var planAlternativeTwenty = 0;
            var planAlternativeThirty = 0;

            var plan_D23_data = 0;
            var planOptimizedTen = 0;
            var planOptimizedTwenty = 0;
            var planOptimizedThirty = 0;
            for (let i = 1; i <= 30; i++) {
                if (i == 1) {
                    var increaseCurrent = (intake_H40a / 100) * plan_E20;
                    var amountCurrent = increaseCurrent + plan_E20;
                    plan_E24_data += amountCurrent;

                    var increaseOptimized = (intake_H40b / 100) * plan_D20;
                    var amountOptimized = increaseOptimized + plan_D20;
                    plan_D23_data += amountOptimized;
                } else {
                    var amountAlertantive = (intake_H40a / 100) * plan_E24_data;
                    plan_E24_data += amountAlertantive;
                    if (i == 10)
                        planAlternativeTen = plan_E24_data;
                    if (i == 20)
                        planAlternativeTwenty = plan_E24_data;
                    if (i == 30)
                        planAlternativeThirty = plan_E24_data;



                    var amountOptimized = (intake_H40b / 100) * plan_D23_data;
                    plan_D23_data += amountOptimized;
                    if (i == 10)
                        planOptimizedTen = plan_D23_data;
                    if (i == 20)
                        planOptimizedTwenty = plan_D23_data;
                    if (i == 30)
                        planOptimizedThirty = plan_D23_data;

                    if (planAlternativeTen < 0)
                        planAlternativeTen = 0;
                    if (planAlternativeTwenty < 0)
                        planAlternativeTwenty = 0;
                    if (planAlternativeThirty < 0)
                        planAlternativeThirty = 0;

                    if (planOptimizedTen < 0)
                        planOptimizedTen = 0;
                    if (planOptimizedTwenty < 0)
                        planOptimizedTwenty = 0;
                }
            }
            if (planOptimizedThirty < 0)
                planOptimizedThirty = 0;
            if (planAlternativeThirty < 0)
                planAlternativeThirty = 0;
            $('#plan_C23').val(check_val(Math.max(parseFloat(plan_C20) * Math.pow(1 + parseFloat(PERintake_H40), 10), 0)));
            $('#plan_D23').val(planOptimizedTen);
            $('#plan_E23').val(planAlternativeTen);
            $('#plan_C24').val(check_val(Math.max(parseFloat(plan_C20) * Math.pow(1 + parseFloat(PERintake_H40), 20), 0)));
            $('#plan_D24').val(planOptimizedTwenty);
            $('#plan_E24').val(planAlternativeTwenty);
            $('#plan_C25').val(check_val(Math.max(parseFloat(plan_C20) * Math.pow(1 + parseFloat(PERintake_H40), 30), 0)));
            $('#plan_D25').val(planOptimizedThirty);
            $('#plan_E25').val(planAlternativeThirty);
            //alert(Math.max(parseFloat(plan_E20) * Math.pow(1 + parseFloat(intake_H40a), 10), 0));

            $('#plan_TH').val(c_intake_H42 + ' Years');
            $('#plan_H20').val(c_intake_H43);

            $('#plan_C8a').val(ss_C741);
            $('#plan_D8a').val(opOutput_C8);
            $('#plan_E8a').val(ss_D741);

            // $('#plan_D741').val(ss_D74);

            $('#plan_spouse1').val(intake_H4);
            $('#plan_spouse2').val(intake_K4);

            /* ||||||||||||||||||||||| Possibilities vs Probabilities ||||||||||||||||||||||| */

            $('#returnOF').html(intake_H40);

            var prob_D12 = opOutput_C47;

            var prob_C13 = (plan_C18 - ss_C21);
            var prob_E13 = (plan_E18 - ss_D21);

            var prob_C19 = parseFloat(ss_C17 / prob_C13).toFixed(4);
            prob_C19 = parseFloat(prob_C19 * 100).toFixed(2);
            var prob_E19 = parseFloat(opOutput_C23 / prob_E13).toFixed(4);
            prob_E19 = parseFloat(prob_E19 * 100).toFixed(2);

            $('#prob_C5').val(ss_C71);
            $('#prob_C6').val(ss_C72);
            $('#prob_C7').val(ss_C73);
            $('#prob_C8').val(ss_C74);
            $('#prob_C11').val(ss_C17);
            $('#prob_C12').val(ss_C41);
            $('#prob_C13').val(prob_C13);

            $('#prob_C14').val(intake_H44.toFixed(2));
            $('#prob_C15').val(prob_C15);

            $('#prob_C33').val(c_intake_H42);
            $('.prob_C33').val(c_intake_H42);
            $('#prob_C34').val(c_intake_H43);

            // Api's prob data
            $('#prob_C23').val(prob1a);
            $('#prob_C24').val(prob2a);
            $('#prob_C25').val(prob3a);
            $('#prob_C26').val(prob4a);
            $('#prob_C27').val(prob5a);
            $('#prob_C28').val(prob6a);
            $('#prob_C29').val(prob7a);
            $('#prob_C30').val(prob8a);
            $('#prob_C31').val(prob9a);

            $('#prob_D23N').val(prob1b);
            $('#prob_D24N').val(prob2b);
            $('#prob_D25N').val(prob3b);
            $('#prob_D26').val(prob4b);
            $('#prob_D27').val(prob5b);
            $('#prob_D28').val(prob6b);
            $('#prob_D29').val(prob7b);
            $('#prob_D30').val(prob8b);
            $('#prob_D31').val(prob9b);

            $('#prob_E23').val(prob1c);
            $('#prob_E24').val(prob2c);
            $('#prob_E25').val(prob3c);
            $('#prob_E26').val(prob4c);
            $('#prob_E27').val(prob5c);
            $('#prob_E28').val(prob6c);
            $('#prob_E29').val(prob7c);
            $('#prob_E30').val(prob8c);
            $('#prob_E31').val(prob9c);

            $('#prob_D5').val(opOutput_C5);
            $('#prob_D6').val(opOutput_C6);
            $('#prob_D7').val(opOutput_C7);
            $('#prob_D8').val(opOutput_C8);
            // $('#prob_D11').val(ss_D17);
            $('#prob_D11').val(opOutput_C23);
            $('#prob_D12').val(opOutput_C47);
            $('#prob_D13').val(prob_D13);
            $('#prob_D14').val('N/A');
            $('#prob_D15').val(opOutput_C23);
            // $('#prob_D33').val(intake_H42);
            // $('#prob_D34').val(intake_H43);

            $('#prob_E5').val(ss_D71);
            $('#prob_E6').val(ss_D72);
            $('#prob_E7').val(ss_D73);
            $('#prob_E8').val(ss_D74);
            $('#prob_E11').val(intake_H39);
            $('#prob_E12').val(ss_D41);
            $('#prob_E13').val(prob_E13);
            $('#prob_E14').val(parseFloat(prob_E14).toFixed(2));
            $('#prob_E15').val(prob_E15);
            // $('#prob_E01').val(opOutput_C23);
            $('#prob_E01').val(ss_D17);
            // $('#prob_E34').val(intake_H43);

            // var prob_C18 = check_val(parseFloat(intake_H37) + parseFloat(intake_K37));
            // var prob_D18 = prob_C18;
            // var prob_E18 = prob_C18;

            $('#prob_C18').val(prob_C18);
            $('#prob_D18').val(0);
            $('#prob_E18').val(prob_E18);

            // var prob_C19 = ss_C41;
            // var prob_D19 = opOutput_C47;
            // var prob_E19 = ss_D41;

            $('#prob_C19').val(prob_C19);
            $('#prob_D19').val('N/A');
            $('#prob_E19').val(prob_E19);

            // var prob_C20 = check_val(parseFloat(prob_C18) - parseFloat(prob_C19));
            // var prob_D20 = check_val(parseFloat(prob_D18) - parseFloat(prob_D19));
            // var prob_E20 = check_val(parseFloat(prob_E18) - parseFloat(prob_E19));

            $('#prob_C20').val(prob_C20);
            $('#prob_D20').val(prob_D20);
            $('#prob_E20').val(prob_E20);

            $('#prob_C21').val(prob_C21);
            $('#prob_D21').val('Never');
            $('#prob_E21').val(prob_E21);

            $('#prob_C32').val(intake_H39);
            $('#prob_D32').val(intake_H39);
            $('#prob_E32').val(intake_H39);

            $('#prob_C33c').val(prob_C21);
            $('#prob_D33').val(prob_E21);
            $('#prob_E33').val('Never');

            let numerator = parseFloat(prob5c);
            let denominator = parseFloat(prob5a);
            let optimizedprob5a = 0;
            if (denominator !== 0) {
                optimizedprob5a = numerator / denominator;
            } else {
                optimizedprob5a = 0; 
            }
            // var optimizedprob5a = prob5c / prob5a;

            optimizedprob5a = (optimizedprob5a * 100).toFixed(2);
            let numericValue5a = parseFloat(optimizedprob5a);
            if (numericValue5a >= 100 && numericValue5a < 200) {
                // Drop the hundreds digit (e.g. 123.00 → 23.00)
                optimizedprob5a = optimizedprob5a.substring(1);
                if (optimizedprob5a.startsWith('0')) {
                    optimizedprob5a = optimizedprob5a.substring(1);
                }
            } else if (numericValue5a >= 200) {
                // Subtract 100 from the percentage (e.g. 234.00 → 134.00, 320.00 → 220.00)
                optimizedprob5a = (numericValue5a - 100).toFixed(2);
            }            

            // optimizedprob5a = optimizedprob5a.toFixed(2);
            // optimizedprob5a = optimizedprob5a.toString();
            // optimizedprob5a = optimizedprob5a.substring(optimizedprob5a.indexOf('.') + 1);
            // var optimizedTotalFile = (prob_C13 * 1.99).toFixed(2);
            var optimizedTotalFile = (plan_C18 * 1.99).toFixed(2);
            $("#optimized_percentage").html(Math.round(optimizedprob5a));
            $("#optimized_percentageamount").html(Math.round(plan_C18).toLocaleString());
            $("#optimized_amount").html(Math.round(optimizedTotalFile).toLocaleString());


            let numerator2 = parseFloat(prob6c);
            let denominator2 = parseFloat(prob6a);
            let optimizedSecond = 0;
            if (denominator2 !== 0) {
                optimizedSecond = numerator2 / denominator2;
            } else {
                optimizedSecond = 0; 
            }
            // optimizedSecond = optimizedSecond.toFixed(2);
            optimizedSecond = (optimizedSecond * 100).toFixed(2);

            let numericValueSecond = parseFloat(optimizedSecond);

            if (numericValueSecond >= 100 && numericValueSecond < 200) {
                optimizedSecond = optimizedSecond.substring(1);
                if (optimizedSecond.startsWith('0')) {
                    optimizedSecond = optimizedSecond.substring(1);
                }
            } else if (numericValueSecond >= 200) {
                optimizedSecond = (numericValueSecond - 100).toFixed(2);
            }

            // optimizedSecond = optimizedSecond.toString();
            // optimizedSecond = optimizedSecond.substring(optimizedSecond.indexOf('.') + 1);

            var optimizedTotalFileSecond = plan_C18 * 2;
            var optimizedTotalFileListSecond = plan_C18 * 2.99;
            $("#optimized_percentage_second").html(Math.round(optimizedSecond));
            $("#optimized_percentageamountsecond").html(Math.round(optimizedTotalFileSecond).toLocaleString());
            $("#optimized_amount_second").html(Math.round(optimizedTotalFileListSecond).toLocaleString());


            let numerator3 = parseFloat(prob7c);
            let denominator3 = parseFloat(prob7a);
            let optimizedThird = 0;
            if (denominator2 !== 0) {
                optimizedThird = numerator3 / denominator3;
            } else {
                optimizedThird = 0; 
            }
            optimizedThird = (optimizedThird * 100).toFixed(2);

            let numericValueThird = parseFloat(optimizedThird);

            if (numericValueThird >= 100 && numericValueThird < 200) {
                optimizedThird = optimizedThird.substring(1);
                if (optimizedThird.startsWith('0')) {
                    optimizedThird = optimizedThird.substring(1);
                }
            } else if (numericValueThird >= 200) {
                optimizedThird = (numericValueThird - 100).toFixed(2);
            }
            console.log("numericValueThird",numericValueThird);
            console.log("optimizedThird",optimizedThird);
            
            // optimizedThird = optimizedThird.toString();
            // optimizedThird = optimizedThird.substring(optimizedThird.indexOf('.') + 1);
            // optimizedThird = optimizedThird.replace(/^0+/, '');
            //alert(optimizedThird) 
            var optimizedTotalFileThird = plan_C18 * 3;
            var optimizedTotalFileListThird = plan_C18 * 4.99;
            if (optimizedThird != '')
                $("#optimized_percentage_third").html('you are <strong>' + Math.round(optimizedThird) + ' %</strong> more likely to have');
            else {
                $("#optimized_percentage_third").html('you are JUST as likely to have');
                $("#conditionCalls").html("as");
            }
            $("#optimized_percentageamountthird").html(optimizedTotalFileThird.toLocaleString());
            $("#optimized_amount_third").html(optimizedTotalFileListThird.toLocaleString());



            var optimizedFourthLast = check_val(parseFloat(prob1a) + parseFloat(prob2a) + parseFloat(prob3a) + parseFloat(prob4a));
            var numberTODivide = check_val(parseFloat(prob9a));
            var finalFourthAmount = optimizedFourthLast / numberTODivide;


            $("optimzed_year").html(c_intake_H42)
            var optimizedFourth = prob1a / prob9a;
            optimizedFourth = optimizedFourth;
            //optimizedFourth = optimizedFourth.toString();
            //optimizedFourth = optimizedFourth.substring(optimizedFourth.indexOf('.')+1);
            $("#optimizedFourth").html(optimizedFourth);
            $("#optimizedFourthLast").html(finalFourthAmount.toFixed(2));
            // console.log("prob7c",prob7c);
            // console.log("prob7a",prob7a);

            if (parseFloat(prob7c) < parseFloat(prob7a)) {
                $("#checkValues").hide();
            }
            if (prob1a > prob9a) {
                $("#optimizedFourthData").show();
                $("#secondSecnario").hide();
            } else {
                $("#optimizedFourthData").hide();
                $("#secondSecnario").show();
            }

            $("#optimizedList").html(prob1c);



            var PERintake_H40 = check_val(parseFloat(intake_H40) / 100); // Change into Percent....

            // $('#prob_C23').val(check_val(Math.max(parseFloat(prob_C20) * Math.pow(1 + parseFloat(PERintake_H40), 10), 0)));
            // $('#prob_D23').val(check_val(Math.max(parseFloat(prob_D20) * Math.pow(1 + parseFloat(PERintake_H40), 10), 0)));
            // $('#prob_E23').val(check_val(Math.max(parseFloat(prob_E20) * Math.pow(1 + parseFloat(PERintake_H40), 10), 0)));
            // $('#prob_C24').val(check_val(Math.max(parseFloat(prob_C20) * Math.pow(1 + parseFloat(PERintake_H40), 20), 0)));
            // $('#prob_D24').val(check_val(Math.max(parseFloat(prob_D20) * Math.pow(1 + parseFloat(PERintake_H40), 20), 0)));
            // $('#prob_E24').val(check_val(Math.max(parseFloat(prob_E20) * Math.pow(1 + parseFloat(PERintake_H40), 20), 0)));
            // $('#prob_C25').val(check_val(Math.max(parseFloat(prob_C20) * Math.pow(1 + parseFloat(PERintake_H40), 30), 0)));
            // $('#prob_D25').val(check_val(Math.max(parseFloat(prob_D20) * Math.pow(1 + parseFloat(PERintake_H40), 30), 0)));
            // $('#prob_E25').val(check_val(Math.max(parseFloat(prob_E20) * Math.pow(1 + parseFloat(PERintake_H40), 30), 0)));

            /* ||||||||||||||||||||||| RETIREMENT INCOME PLAN SUMMARY ||||||||||||||||||||||| */

            var income_C8, income_C9, income_C10, income_C11, income_C15, income_C16, income_C17, income_C18, income_C21, income_C22, income_D8, income_D9, income_D10, income_D11, income_D15, income_D16, income_D17, income_D18, income_D21, income_D22;

            $('#income_C3').change(function() {
                income_C3_change();
                optionTextC($('#income_C3').val());
            });

            $('#income_D3').change(function() {
                income_D3_change();
                optionTextD($('#income_D3').val());
            });

            optionTextC($('#income_C3').val());
            optionTextD($('#income_D3').val());
            income_C3_change();
            income_D3_change();
            fun_income_calculation();

            // To calculate for change income_C3.
            function income_C3_change() {
                income_C8 = check_val(parseFloat(intake_H39));
                income_C21 = check_val(parseFloat(intake_H37) + parseFloat(intake_K37));
                var newincome_c8 = income_C8.toLocaleString();
                // var newincomeplan_c8 = newincome_c8.replace();
                $('#income_C8').val(newincome_c8);
                $('.income_C8').val(newincome_c8);

                $('#income_C21').val(income_C21);
                if ($('#income_C3').val() == 'Current') {
                    $('#income_C4').val(TEXTintake_H19);
                    $('#income_C5').val(TEXTintake_K19);
                    income_C9 = check_val(parseFloat(ss_C6) + parseFloat(ss_C11) + parseFloat(ss_C14));
                    income_C10 = ss_C17;
                    income_C11 = ss_C74;
                    income_C15 = ss_C65;
                    income_C16 = ss_C66;
                    income_C17 = ss_C67;
                    income_C18 = ss_C68;
                    income_C22 = ss_C41;
                } else {
                    $('#income_C4').val(TEXTintake_H20);
                    $('#income_C5').val(TEXTintake_K20);
                    income_C9 = check_val(parseFloat(ss_D6) + parseFloat(ss_D11) + parseFloat(ss_D14));
                    income_C10 = ss_D17;
                    income_C11 = ss_D74;
                    income_C15 = ss_D65;
                    income_C16 = ss_D66;
                    income_C17 = ss_D67;
                    income_C18 = ss_D68;
                    income_C22 = ss_D41;
                }
                $('#income_C9').val(income_C9);
                $('#income_C10').val(income_C10);
                $('#income_C11').val(income_C11);
                $('#income_C15').val(income_C15);
                $('#income_C16').val(income_C16);
                $('#income_C17').val(income_C17);
                $('#income_C18').val(income_C18);
                $('#income_C22').val(income_C22);
                fun_income_calculation();
            }
            // To calculate for change income_D3
            function income_D3_change() {
                income_D21 = check_val(parseFloat(intake_H37) + parseFloat(intake_K37));
                $('#income_D21').val(income_D21);
                if ($('#income_D3').val() == 'Alternative') {
                    $('#income_D4').val(TEXTintake_H20);
                    $('#income_D5').val(TEXTintake_K20);
                    income_D8 = intake_H39;
                    income_D9 = check_val(parseFloat(ss_D6) + parseFloat(ss_D11) + parseFloat(ss_D14));
                    income_D10 = ss_D17;
                    income_D11 = ss_D74;
                    income_D15 = ss_D65;
                    income_D16 = ss_D66;
                    income_D17 = ss_D67;
                    income_D18 = ss_D68;
                    income_D22 = ss_D41;
                } else {
                    $('#income_D4').val(TEXTintake_H21);
                    $('#income_D5').val(TEXTintake_K21);
                    income_D8 = intake_H51;
                    income_D9 = check_val(parseFloat(opOutput_C12) + parseFloat(opOutput_C17) + parseFloat(opOutput_C20));
                    income_D10 = opOutput_C23;
                    income_D11 = opOutput_C8;
                    income_D15 = opOutput_C71;
                    income_D16 = opOutput_C72;
                    income_D17 = opOutput_C73;
                    income_D18 = opOutput_C74;
                    income_D22 = opOutput_C47;
                }
                $('#income_D8').val(income_D8);
                $(".income_D8").val(income_D8);
                $('#income_D9').val(income_D9);
                $('#income_D10').val(income_D10);
                $('#income_D11').val(income_D11);
                $('#income_D15').val(income_D15);
                $('#income_D16').val(income_D16);
                $('#income_D17').val(income_D17);
                $('#income_D18').val(income_D18);
                $('#income_D22').val(income_D22);
                fun_income_calculation();
            }
            // Calculation for income planning fields.
            function fun_income_calculation() {
                $('#income_E8').val(check_val(parseFloat(income_D8) - parseFloat(income_C8)));
                $('#income_E9').val(check_val(parseFloat(income_D9) - parseFloat(income_C9)));
                $('#income_E10').val(check_val(parseFloat(income_D10) - parseFloat(income_C10)));
                $('#income_E11').val(check_val(parseFloat(income_D11) - parseFloat(income_C11)));
                $('#income_E15').val(check_val(parseFloat(income_D15) - parseFloat(income_C15)));
                $('#income_E16').val(check_val(parseFloat(income_D16) - parseFloat(income_C16)));
                $('#income_E17').val(check_val(parseFloat(income_D17) - parseFloat(income_C17)));
                $('#income_E18').val(check_val(parseFloat(income_D18) - parseFloat(income_C18)));
                $('#income_E22').val(check_val(parseFloat(income_D22) - parseFloat(income_C22)));
                var income_C23 = check_val(parseFloat(income_C21) - parseFloat(income_C22));
                var income_D23 = check_val(parseFloat(income_D21) - parseFloat(income_D22));
                $('#income_C23').val(income_C23);
                $('#income_D23').val(income_D23);
                $('#income_E23').val(check_val(parseFloat(income_D23) - parseFloat(income_C23)));
            }

            /* |||||||||||||||||||||||||||| COST OF INCOME ||||||||||||||||||||||||||||||||| */

            var TEXTintake_H42 = $('#intake_H42 option:selected').text();
            var cost_C5 = ss_C17;
            var cost_D5 = opOutput_C23;
            var cost_E5 = ss_D17;
            $('#cost_C5').val(cost_C5);
            $('#cost_D5').val(cost_D5);
            $('#cost_E5').val(cost_E5);
            var cost_C6 = ss_C23;
            var cost_D6 = opOutput_C29;
            var cost_E6 = ss_D23;
            var cost_C7 = ss_C24;
            var cost_D7 = opOutput_C30;
            var cost_E7 = ss_D24;
            var cost_C8 = TEXTintake_H42;
            var cost_D8 = TEXTintake_H42;
            var cost_E8 = TEXTintake_H42;
            var cost_C9 = check_val((parseFloat(cost_C6) + parseFloat(cost_C8)) - parseFloat(cost_C7));
            var cost_D9 = check_val((parseFloat(cost_D6) + parseFloat(cost_D8)) - parseFloat(cost_D7));
            var cost_E9 = check_val((parseFloat(cost_E6) + parseFloat(cost_E8)) - parseFloat(cost_E7));
            $('#cost_C9').val(cost_C9.toFixed(2));
            $('#cost_D9').val(cost_D9.toFixed(2));
            $('#cost_E9').val(cost_E9.toFixed(2));
            var cost_C10 = -fv(0.031, cost_C9, cost_C5);
            var cost_D10 = -fv(0.031, cost_D9, cost_D5);
            var cost_E10 = -fv(0.031, cost_E9, cost_E5);
            $('#cost_C10').val(cost_C10);
            $('#cost_D10').val(cost_D10);
            $('#cost_E10').val(cost_E10);
            $('#cost_C13').val(ss_C20);
            $('#cost_D13').val(opOutput_C26);
            $('#cost_E13').val(ss_D20);
            var cost_D14 = (intake_H56 == "Yes") ? 0 : check_val(parseFloat(cost_D10) - (parseFloat(cost_D5) * parseFloat(cost_D9)));
            $('#cost_D14').val(cost_D14);
            $('#cost_C15').val(cost_C10);
            $('#cost_D15').val(cost_D10);
            $('#cost_E15').val(cost_E10);
            $('#cost_C16').val((check_val(ss_C20 / cost_C10)).toFixed(2));
            $('#cost_D16').val((check_val((parseFloat(opOutput_C26) + parseFloat(cost_D14)) / parseFloat(cost_D10))).toFixed(2));
            $('#cost_E16').val((check_val(ss_D20 / cost_E10)).toFixed(2));
            $('#cost_C9T').val(c_intake_H42 + ' Years');
            $('#cost_D9T').val(c_intake_H42 + ' Years');
            $('#cost_E9T').val(c_intake_H42 + ' Years');

            /* |||||||||||||||||||||||||||| RATE MATRIX ||||||||||||||||||||||||||||||||| */

            $('#rate_D57').val(plan_C18);
            $('#rate_F57').val(plan_D18);
            $('#rate_H57').val(plan_E18);
            $('#rate_D58').val(plan_C19);
            $('#rate_F58').val(plan_D19);
            $('#rate_H58').val(plan_E19);
            $('#rate_D59').val(plan_C20);
            $('#rate_F59').val(plan_D20);
            $('#rate_H59').val(plan_E20);

            /* |||||||||||||||||||||||||||| GRAPH DESIGN ||||||||||||||||||||||||||||||||| */

            var chart = AmCharts.makeChart("chartdiv", { // Graph SS Planning.
                "type": "serial",
                "theme": "light",
                "categoryField": "year",
                "rotate": false,
                "startDuration": 1,
                "categoryAxis": {
                    "gridPosition": "start",
                    "position": "left"
                },
                "legend": {
                    "useGraphSettings": true
                },
                "trendLines": [],
                "graphs": [{
                        "balloonText": "Current:[[value]]%",
                        "fillAlphas": 0.8,
                        "id": "AmGraph-1",
                        "lineAlpha": 0.2,
                        "title": "Current",
                        "type": "column",
                        "valueField": "current",
                        "lineColor": "rgb(250,166,52)"
                    },
                    {
                        "balloonText": "Alternative:[[value]]%",
                        "fillAlphas": 0.8,
                        "id": "AmGraph-2",
                        "lineAlpha": 0.2,
                        "title": "Alternative",
                        "type": "column",
                        "valueField": "alternative",
                        "lineColor": "rgb(193,56,50)"
                    }
                ],
                "guides": [],
                "valueAxes": [{
                    "id": "ValueAxis-1",
                    "position": "bottom",
                    "axisAlpha": 0,
                    "minimum": 0,
                    "unit": "%"
                }],
                "allLabels": [],
                "balloon": {},
                "titles": [],
                "dataProvider": [{
                        "year": 'Pct Of Income Goal \n Guaranteed For Life',
                        "current": parseFloat(ss_C71).toFixed(0),
                        "alternative": parseFloat(ss_D71).toFixed(0)
                    },
                    {
                        "year": 'Pct Of Guaranteed Income \n Adjusted For Inflation',
                        "current": parseFloat(ss_C72).toFixed(0),
                        "alternative": parseFloat(ss_D72).toFixed(0)
                    },
                    {
                        "year": 'Pct. Of Income \n Considered Taxable',
                        "current": parseFloat(ss_C73).toFixed(0),
                        "alternative": parseFloat(ss_D73).toFixed(0)
                    }
                ],
                "export": {
                    "enabled": false
                }
            });

            var chart1 = AmCharts.makeChart("chart1div", { // Graph for Optimized Output.
                "type": "serial",
                "theme": "light",
                "categoryField": "year",
                "rotate": false,
                "startDuration": 1,
                "categoryAxis": {
                    "gridPosition": "start",
                    "position": "left"
                },
                "legend": {
                    "useGraphSettings": true
                },
                "trendLines": [],
                "graphs": [{
                        "balloonText": "Current:[[value]]%",
                        "fillAlphas": 0.8,
                        "id": "AmGraph-1",
                        "lineAlpha": 0.2,
                        "title": "Current",
                        "type": "column",
                        "valueField": "current",
                        "lineColor": "rgb(250,166,52)"
                    },

                    {
                        "balloonText": "Alternative:[[value]]%",
                        "fillAlphas": 0.8,
                        "id": "AmGraph-3",
                        "lineAlpha": 0.2,
                        "title": "Alternative",
                        "type": "column",
                        "valueField": "alternative",
                        "lineColor": "rgb(193,56,50)"
                    },
                    {
                        "balloonText": "Optimized:[[value]]%",
                        "fillAlphas": 0.8,
                        "id": "AmGraph-2",
                        "lineAlpha": 0.2,
                        "title": "Optimized",
                        "type": "column",
                        "valueField": "optimized",
                        "lineColor": "rgb(0,103,172)"
                    }
                ],
                "guides": [],
                "valueAxes": [{
                    "id": "ValueAxis-1",
                    "position": "bottom",
                    "axisAlpha": 0,
                    "minimum": 0,
                    "unit": "%"
                }],
                "allLabels": [],
                "balloon": {},
                "titles": [],
                "dataProvider": [{
                        "year": 'Pct Of Income Goal \n Guaranteed For Life',
                        "current": parseFloat(ss_C71).toFixed(0),
                        "alternative": parseFloat(ss_D71).toFixed(0),
                        "optimized": parseFloat(opOutput_C5).toFixed(0)
                    },
                    {
                        "year": 'Pct Of Guaranteed Income \n Adjusted For Inflation',
                        "current": parseFloat(ss_C72).toFixed(0),
                        "alternative": parseFloat(ss_D72).toFixed(0),
                        "optimized": parseFloat(opOutput_C6).toFixed(0)
                    },
                    {
                        "year": 'Pct. Of Income \n Considered Taxable',
                        "current": parseFloat(ss_C73).toFixed(0),
                        "alternative": parseFloat(ss_D73).toFixed(0),
                        "optimized": parseFloat(opOutput_C7).toFixed(0)
                    }
                ],
                "export": {
                    "enabled": false
                }
            });

            var chart2 = AmCharts.makeChart("chart2div", { // Graph for Plan Comparison.
                "type": "serial",
                "theme": "light",
                "categoryField": "year",
                "rotate": false,
                "startDuration": 1,
                "categoryAxis": {
                    "gridPosition": "start",
                    "position": "left"
                },
                "legend": {
                    "useGraphSettings": true
                },
                "trendLines": [],
                "graphs": [{
                        "balloonText": "Current:[[value]]",
                        "fillAlphas": 0.8,
                        "id": "AmGraph-1",
                        "lineAlpha": 0.2,
                        "title": "Current",
                        "type": "column",
                        "valueField": "current",
                        "lineColor": "rgb(250,166,52)"
                    },
                    {
                        "balloonText": "Alternative:[[value]]",
                        "fillAlphas": 0.8,
                        "id": "AmGraph-3",
                        "lineAlpha": 0.2,
                        "title": "Alternative",
                        "type": "column",
                        "valueField": "alternative",
                        "lineColor": "rgb(193,56,50)"
                    },
                    {
                        "balloonText": "Optimized:[[value]]",
                        "fillAlphas": 0.8,
                        "id": "AmGraph-2",
                        "lineAlpha": 0.2,
                        "title": "Optimized",
                        "type": "column",
                        "valueField": "optimized",
                        "lineColor": "rgb(0,103,172)"
                    }
                ],
                "guides": [],
                "valueAxes": [{
                    "id": "ValueAxis-1",
                    "position": "bottom",
                    "axisAlpha": 0
                }],
                "allLabels": [],
                "balloon": {},
                "titles": [],
                "dataProvider": [{
                        "year": 'Capital Available',
                        "current": parseFloat(plan_C18).toFixed(0),
                        "alternative": parseFloat(plan_E18).toFixed(0),
                        "optimized": parseFloat(plan_D18).toFixed(0)
                    },
                    {
                        "year": 'Capital Required to Close \n Income Gap',
                        "current": parseFloat(plan_C19).toFixed(0),
                        "alternative": parseFloat(plan_E19).toFixed(0),
                        "optimized": parseFloat(plan_D19).toFixed(0)
                    },
                    {
                        "year": 'Excess Capital',
                        "current": parseFloat(plan_C20).toFixed(0),
                        "alternative": parseFloat(plan_E20).toFixed(0),
                        "optimized": parseFloat(plan_D20).toFixed(0)
                    }
                ],
                "export": {
                    "enabled": false
                }
            });

            var chart4 = AmCharts.makeChart("chartdiv4", {
                "type": "serial",
                "theme": "light",
                "categoryField": "year",
                "rotate": false,
                "startDuration": 0,
                "categoryAxis": {
                    "gridPosition": "start",
                    "position": "left"
                },
                "legend": {
                    "useGraphSettings": true
                },
                "trendLines": [],
                "graphs": [{
                        "balloonText": "Current:[[value]]%",
                        "fillAlphas": 0.8,
                        "id": "AmGraph-1",
                        "lineAlpha": 0.2,
                        "title": "Current",
                        "type": "column",
                        "valueField": "current",
                        "lineColor": "#f2837f"
                    },
                    {
                        "balloonText": "Alternative:[[value]]%",
                        "fillAlphas": 0.8,
                        "id": "AmGraph-2",
                        "lineAlpha": 0.2,
                        "title": "Alternative",
                        "type": "column",
                        "valueField": "alternative",
                        "lineColor": "#6c94bc"
                    },


                    {
                        "balloonText": "Optimized:[[value]]%",
                        "fillAlphas": 0.8,
                        "id": "AmGraph-3",
                        "lineAlpha": 0.2,
                        "title": "Optimized",
                        "type": "column",
                        "valueField": "optimized",
                        "lineColor": "#a7f097"
                    }

                ],
                "guides": [],
                "valueAxes": [{
                    "id": "ValueAxis-1",
                    "position": "bottom",
                    "axisAlpha": 0,
                    "minimum": 0,
                    "unit": "%"
                }],
                "allLabels": [],
                "balloon": {},
                "titles": [],
                "dataProvider": [{
                        "year": '< 0%',
                        "current": parseFloat(prob1a).toFixed(0),
                        "alternative": parseFloat(prob1b).toFixed(0),
                        "optimized": parseFloat(prob1c).toFixed(0)
                    },
                    {
                        "year": '0 to 24%',
                        "current": parseFloat(prob2a).toFixed(0),
                        "alternative": parseFloat(prob2b).toFixed(0),
                        "optimized": parseFloat(prob2c).toFixed(0)
                    },
                    {
                        "year": '25 to 49%',
                        "current": parseFloat(prob3a).toFixed(0),
                        "alternative": parseFloat(prob3b).toFixed(0),
                        "optimized": parseFloat(prob3c).toFixed(0)
                    },
                    {
                        "year": '50 to 99%',
                        "current": parseFloat(prob4a).toFixed(0),
                        "alternative": parseFloat(prob4b).toFixed(0),
                        "optimized": parseFloat(prob4c).toFixed(0)
                    },
                    {
                        "year": '100 to 199%',
                        "current": parseFloat(prob5a).toFixed(0),
                        "alternative": parseFloat(prob5b).toFixed(0),
                        "optimized": parseFloat(prob5c).toFixed(0)
                    },
                    {
                        "year": '200 to 299%',
                        "current": parseFloat(prob6a).toFixed(0),
                        "alternative": parseFloat(prob6b).toFixed(0),
                        "optimized": parseFloat(prob6c).toFixed(0)
                    },
                    {
                        "year": '300 to 499%',
                        "current": parseFloat(prob7a).toFixed(0),
                        "alternative": parseFloat(prob7b).toFixed(0),
                        "optimized": parseFloat(prob7c).toFixed(0)
                    },
                    {
                        "year": '500 to 999%',
                        "current": parseFloat(prob8a).toFixed(0),
                        "alternative": parseFloat(prob8b).toFixed(0),
                        "optimized": parseFloat(prob8c).toFixed(0)
                    },
                    {
                        "year": '> 1000%',
                        "current": parseFloat(prob9a).toFixed(0),
                        "alternative": parseFloat(prob9b).toFixed(0),
                        "optimized": parseFloat(prob9c).toFixed(0)
                    }
                ],
                "export": {
                    "enabled": true,
                    "menu": []
                }
            });

            const data = chart4.dataProvider;
            const lessThanOriginalSum =
                parseFloat(data[0].current) +
                parseFloat(data[1].current) +
                parseFloat(data[2].current) +
                parseFloat(data[3].current);


            const greaterThan10x = parseFloat(data[8].current);

            const xxx = greaterThan10x > 0 ? Math.round((lessThanOriginalSum / greaterThan10x).toFixed(2)) : '0';

            const liElement = document.getElementById("likelihoodText");
            liElement.innerHTML = liElement.innerHTML.replace(/<strong>xxx times<\/strong>/, `<strong>${xxx} times</strong>`);
            // });

        } // End...

        function getOptimizerInputs(){

            return {

                profile : $('#profile').val(),

                intake_H54 : check_val($('#intake_H54').val()),
                intake_K11 : check_val($('#intake_K11').val()),
                intake_H23 : $('#intake_H23').val(),
                intake_K23 : $('#intake_K23').val(),

                intake_H6 : check_val($('#intake_H6').val()),
                intake_K6 : check_val($('#intake_K6').val()),

                intake_H7 : check_val($('#intake_H7').val()),
                intake_K7 : check_val($('#intake_K7').val()),

                intake_H8 : $('#intake_H8').val(),
                intake_K8 : $('#intake_K8').val(),

                intake_H10 : check_val($('#intake_H10').val()),
                intake_K10 : check_val($('#intake_K10').val()),

                intake_H11 : check_val($('#intake_H11').val()),

                intake_H26 : $('#intake_H26').val(),
                intake_K26 : $('#intake_K26').val(),

                intake_H27 : check_val($('#intake_H27').val()),
                intake_K27 : check_val($('#intake_K27').val()),

                intake_H28 : getValueFRA($('#intake_H28').val()),
                intake_K28 : getValueFRA($('#intake_K28').val()),

                intake_H33 : check_val($('#intake_H33').val()),
                intake_K33 : check_val($('#intake_K33').val()),

                intake_H34 : getValueFRA($('#intake_H34').val()),
                intake_K34 : getValueFRA($('#intake_K34').val()),

                intake_H35tax : check_val($('#intake_H35tax').val()),
                intake_K35tax : check_val($('#intake_K35tax').val()),

                intake_H35 : check_val($('#intake_H35').val()),
                intake_K35 : check_val($('#intake_K35').val()),

                intake_H36 : getValueFRA($('#intake_H36').val()),
                intake_K36 : getValueFRA($('#intake_K36').val()),

                intake_H36age : check_val($('#intake_H36age').val()),

                intake_H39 : check_val($('#intake_H39').val()),

                intake_H25 : getValueFRA($('#intake_H25').val()),
                intake_K25 : getValueFRA($('#intake_K25').val()),

                FRAintake_H18 : getValueFRA($('#intake_H18 option:selected').text()),
                FRAintake_K18 : getValueFRA($('#intake_K18 option:selected').text())

            };

        }

        function microCalculation_opOutput_C27(
            profile,
            intake_H7, intake_K7,
            intake_H8, intake_K8, //5
            intake_H10, intake_K10,
            intake_H26, intake_K26,
            intake_H27, intake_K27,
            intake_H33, intake_K33,
            intake_H35tax, intake_K35tax, //15
            uncountableIncomeSpouse1, uncountableIncomeSpouse2,
            VALintake_H, VALintake_K,
            intake_H39, //20
            arg_C23_C29, arg_C24_C30,
            arg_C25_C31, arg_C26_C32,
            arg_C27_C33, arg_C28_C34,
            arg_C29_C35, arg_C30_C36,
            arg_C31_C37, arg_C32_C38,
            arg_C33_C39, arg_C34_C40,
            curUncountableIncmStartSpouse1,
            curUncountableIncmStartSpouse2
            ){

            let returnMicro = 0;

            let H27 = (intake_H26 == "Yes") ? intake_H27 : 0;
            let K27 = (intake_K26 == "Yes") ? intake_K27 : 0;
            
            let table1, table2;

            if ((profile == 5) || (profile == 6)) {
                table1 = (intake_H8 == "Yes") ? check_val(12 * parseFloat(intake_H10)) : annualFromSpouse(VALintake_H, 'H');
                table2 = (intake_K8 == "Yes") ? check_val(12 * parseFloat(intake_K10)) : annualFromSpouse(VALintake_K, 'K');
            } else {
                table1 = annualFromSpouse(VALintake_H, 'H');
                table2 = annualFromSpouse(VALintake_K, 'K');
            }
            let counter1 = check_val(arg_C24_C30 - arg_C23_C29);
            
            let count =
            (counter1 - parseInt(counter1)) != 0
            ? parseInt(counter1)+1
            : parseInt(counter1);

            const bpStartCurrent = arg_C23_C29;
            const bpEndCurrent = arg_C24_C30;

            for(let i=1;i<=count;i++){

                let fact = parseFloat((parseFloat(arg_C23_C29) + parseInt(i)) - 1).toFixed(2);

                let con1 = check_val(parseFloat(arg_C24_C30) - parseFloat(fact));
                Factor = (con1 < 1) ? con1 : 1;
                let Factor1 = Factor;
                if (i === count) {
                    console.log("in=>con1",con1);
                    console.log("in=>arg_C24_C30",arg_C24_C30);
                    console.log("in=>fact",fact);
                    console.log("in=>Factor1",Factor1);                    
                }

                /* income spouse1 */
                let con2 = check_val(parseFloat(arg_C25_C31) - parseFloat(fact));
                if (con2 <= 0) {
                    Factor = 0;
                } else if ((con2 < Factor) && (con2 > 0)) {
                    Factor = con2;
                } else {
                    Factor = Factor;
                }

                income1 = parseFloat(intake_H7) * parseFloat(Factor);
                Factor = Factor1;

                /* income spouse2 */
                let con3 = check_val(parseFloat(arg_C26_C32) - parseFloat(fact));
                if (con3 <= 0) {
                    Factor = 0;
                } else if ((con3 < Factor) && (con3 > 0)) {
                    Factor = con3;
                } else {
                    Factor = Factor;
                }
                
                let income2 = intake_K7 * Factor;

                if (i === count) {
                    console.log("in=>con3",con3);
                    console.log("in=>intake_K7",intake_K7);
                    console.log("in=>Factor",Factor);                    
                }
                Factor = Factor1;

                /* benefit1 */

                let con4 = check_val(Math.round(arg_C27_C33) - fact);

                if(con4 > 0 && con4 < 1 && arg_C27_C33 < arg_C24_C30)
                Factor = 1 - con4;
                else if(con4 > 0)
                Factor = 0;

                let benefit1 = table1 * Factor;               

                if (i === count) {
                    console.log("table1=>",table1);
                    console.log("Factor=>",Factor);
                    console.log("arg_C27_C33=>",arg_C27_C33);
                    console.log("fact=>",fact);
                }
                Factor = Factor1;

                /* benefit2 */

                let con5 = check_val(arg_C28_C34 - fact);

                if(con5 > 0 && con5 < 1 && arg_C28_C34 < arg_C24_C30)
                Factor = 1 - con5;
                else if(con5 > 0)
                Factor = 0;

                let benefit2 = table2 * Factor;

                Factor = Factor1;

                /* pension */

                let pension1 = 12 * H27 * Factor;
                let pension2 = 12 * K27 * Factor;

                /* guaranteed income */

                let guranteed1 = 12 * intake_H33 * Factor;
                let guranteed2 = 12 * intake_K33 * Factor;

                /* tax exempt interest */

                let interest1 = 12 * intake_H35tax * Factor;
                let interest2 = 12 * intake_K35tax * Factor;

                /* uncountable income */

                let uncountableIncome1 = 12 * uncountableIncomeSpouse1 * Factor;
                let uncountableIncome2 = 12 * uncountableIncomeSpouse2 * Factor;

                /* income goal */

                let IncomeGoal = intake_H39 * Factor;

                /* inflation */

                benefit1 *= Math.pow(1.031,i-1);
                benefit2 *= Math.pow(1.031,i-1);

                if(profile != 4 && profile != 6){
                    pension1 *= Math.pow(1.031,i-1);
                    pension2 *= Math.pow(1.031,i-1);
                }

                IncomeGoal *= Math.pow(1.031,i-1);

                /* period income */

                let period =
                income1 + income2 +
                benefit1 + benefit2 +
                pension1 + pension2 +
                guranteed1 + guranteed2 +
                uncountableIncome1 + uncountableIncome2 +
                interest1 + interest2;

                /* bridge */

                let bridge = (IncomeGoal >= period)
                ? IncomeGoal - period
                : 0;

                returnMicro += bridge;
                if (i === count) {
                    console.log("IncomeGoal",IncomeGoal);
                    console.log("table1",table1);
                    console.log("table2",table2);
                    console.log("<============>");
                    console.log("income1",income1);
                    console.log("income2",income2);
                    console.log("benefit1",benefit1);
                    console.log("benefit2",benefit2);
                    console.log("pension1",pension1);
                    console.log("pension2",pension2);
                    console.log("guranteed1",guranteed1);
                    console.log("guranteed2",guranteed2);
                    console.log("uncountableIncome1",uncountableIncome1);
                    console.log("uncountableIncome2",uncountableIncome2);
                    console.log("interest1",interest1);
                    console.log("interest2",interest2);
                    console.log("<============>");
                    
                    console.log("period",period);
                    console.log("bridge",bridge);

                    console.log("Final returnMicro (last iteration):", returnMicro);
                }

            }
            console.log("returnMicro",returnMicro);
            // console.log("table2",table2);

            return returnMicro;

        }

        async function calculateAllOptimumCapitalFast(inputs, spouse1Ages, spouse2Ages,spouse1StartAge,
        spouse2StartAge){

            let results = [];
            let best = null;

            let minSpouse2Age = Math.min(...Object.values(spouse2Ages));
            let isFirstRow = true;

            Object.entries(spouse1Ages).forEach(([val1, age1]) => {

                let s2StartAge = isFirstRow ? spouse2StartAge : minSpouse2Age;

                Object.entries(spouse2Ages).forEach(([val2, age2]) => {

                    if(age2 < s2StartAge) return;

                    /* ===== FRA values ===== */

                    let FRAintake_H21 = getValueFRA(age1);
                    let FRAintake_K21 = getValueFRA(age2);
                    let VALintake_H21 = val1; 
                    let VALintake_K21 = val2;

                    const ageSpouse1 = parseFloat(inputs.intake_H6);
                    const ageSpouse2 = parseFloat(inputs.intake_K6);                    

                    /* ===== bpStartOptimum ===== */
                    let bpStartOptimum = 0;
                    if (inputs.profile == 3 || inputs.profile == 4) {
                        bpStartOptimum = Number(
                            Math.min(
                                inputs.FRAintake_H18 - ageSpouse1,
                                inputs.FRAintake_K18 - ageSpouse2
                            )
                        );                
                    } else if (inputs.profile == 5 || inputs.profile == 6) {
                        bpStartOptimum = (() => {
                            if (inputs.intake_H8 === "Yes") {
                                return Number((parseFloat(inputs.FRAintake_K18) - ageSpouse2).toFixed(2));
                            } else if (inputs.intake_K8 === "Yes") {
                                return Number((parseFloat(inputs.FRAintake_H18) - ageSpouse1).toFixed(2));
                            } else {
                                return 0;
                            }
                        })();
                    }

                    /* ===== bpEndOptimum ===== */

                    let bpEndOptimum = 0;
                    if (inputs.profile == 3 || inputs.profile == 4) {
                        bpEndOptimum = Number(
                            Math.max(
                                FRAintake_H21 - ageSpouse1,
                                FRAintake_K21 - ageSpouse2
                            )
                        );
                    } else if (inputs.profile == 5 || inputs.profile == 6) {
                        bpEndOptimum = (() => {
                            if (inputs.intake_H8 === "Yes") {
                                return Number((FRAintake_K21 - ageSpouse2).toFixed(2)); // optRetireAgeSpouse2 - ageSpouse2
                            } else if (inputs.intake_K8 === "Yes") {
                                return Number((FRAintake_H21 - ageSpouse1).toFixed(2)); // optRetireAgeSpouse1 - ageSpouse1
                            } else {
                                return 0;
                            }
                        })();
                    }                   

                    /* ===== C29 C30 ===== */

                    let opOutput_C29 = bpStartOptimum;
                    let opOutput_C30 = bpEndOptimum;

                    /* ===== C31 C32 C33 C34 ===== */

                    let opOutput_C31, opOutput_C32, opOutput_C33, opOutput_C34;

                    if (inputs.profile == 3 || inputs.profile == 4){

                        opOutput_C31 = check_val(parseFloat(inputs.FRAintake_H18) - parseFloat(ageSpouse1)).toFixed(2);
                        opOutput_C32 = check_val(parseFloat(inputs.FRAintake_K18) - parseFloat(ageSpouse2)).toFixed(2);

                        opOutput_C33 = Math.max(check_val(parseFloat(FRAintake_H21) - parseFloat(ageSpouse1)), 0).toFixed(2);
                        opOutput_C34 = Math.max(check_val(parseFloat(FRAintake_K21) - parseFloat(ageSpouse2)), 0).toFixed(2);
                    }
                    else{

                        if(inputs.intake_H8=="Yes"){
                            opOutput_C31 = opOutput_C29;
                            opOutput_C33 = opOutput_C29;
                        }else{
                            opOutput_C31 = check_val(parseFloat(inputs.FRAintake_H18) - parseFloat(ageSpouse1)).toFixed(2);
                            opOutput_C33 = Math.max(check_val(parseFloat(FRAintake_H21) - parseFloat(ageSpouse1)), 0).toFixed(2);
                        }

                        if(inputs.intake_K8=="Yes"){
                            opOutput_C32 = opOutput_C29;
                            opOutput_C34 = opOutput_C29;
                        }else{
                            opOutput_C32 = check_val(parseFloat(inputs.FRAintake_K18) - parseFloat(ageSpouse2)).toFixed(2);
                            opOutput_C34 = Math.max(check_val(parseFloat(FRAintake_K21) - parseFloat(ageSpouse2)), 0).toFixed(2);
                        }

                    }                    

                    /* ===== C35 C36 ===== */

                    // let opOutput_C35 =
                    // (inputs.intake_H26=="Yes" && (inputs.intake_H28-ageSpouse1)<opOutput_C30)
                    // ? Math.max((inputs.intake_H28-ageSpouse1),opOutput_C29) : 0;

                    let opOutput_C35 = (inputs.intake_H26 == "Yes" && check_val(parseFloat(inputs.intake_H28) - parseFloat(ageSpouse1)) < opOutput_C30) ? Math.max(check_val(parseFloat(inputs.intake_H28) - parseFloat(ageSpouse1)), opOutput_C29).toFixed(2) : 0;

                    // let opOutput_C36 =
                    // (inputs.intake_K26=="Yes" && (inputs.intake_K28-ageSpouse2)<opOutput_C30)
                    // ? Math.max((inputs.intake_K28-ageSpouse2),opOutput_C29) : 0;
                    let opOutput_C36 =(inputs.intake_K26 == "Yes" && check_val(parseFloat(inputs.intake_K28) - parseFloat(ageSpouse2)) < opOutput_C30) ? Math.max(check_val(parseFloat(inputs.intake_K28) - parseFloat(ageSpouse2)),opOutput_C29).toFixed(2): 0;

                    /* ===== C37 C38 ===== */

                    let opOutput_C37 =(check_val(parseFloat(inputs.intake_H34) - parseFloat(ageSpouse1)) < opOutput_C30) ? Math.max(check_val(parseFloat(inputs.intake_H34) - parseFloat(ageSpouse1)),opOutput_C29).toFixed(2): 0;

                    let opOutput_C38 =(check_val(parseFloat(inputs.intake_K34) - parseFloat(ageSpouse2)) < opOutput_C30) ? Math.max(check_val(parseFloat(inputs.intake_K34) - parseFloat(ageSpouse2)),opOutput_C29).toFixed(2) : 0;

                    /* ===== C39 C40 ===== */
                    let opOutput_C39 =(check_val(parseFloat(inputs.intake_H36age) - parseFloat(ageSpouse1)) < opOutput_C30) ? Math.max(check_val(parseFloat(inputs.intake_H36age) - parseFloat(ageSpouse1)),opOutput_C29).toFixed(2): 0;

                    let opOutput_C40 =(check_val(parseFloat(inputs.intake_K36) - parseFloat(ageSpouse2)) < opOutput_C30) ? Math.max(check_val(parseFloat(inputs.intake_K36) - parseFloat(ageSpouse2)), opOutput_C29).toFixed(2) : 0;

                    /* ===== Uncountable Income ===== */
                    let optUncountableIncmStartSpouse1 = Math.round(
                    (
                        (parseFloat(inputs.intake_H36) - parseFloat(ageSpouse1)) < bpEndOptimum
                    )
                    ? Math.max(
                        parseFloat(inputs.intake_H36) - parseFloat(ageSpouse1),
                        bpStartOptimum
                    )
                    : 0
                    );

                    let optUncountableIncmStartSpouse2 = Math.round(
                    (
                        (parseFloat(inputs.intake_K36) - parseFloat(ageSpouse2)) < bpEndOptimum
                    )
                    ? Math.max(
                        parseFloat(inputs.intake_K36) - parseFloat(ageSpouse2),
                        bpStartOptimum
                    )
                    : 0
                    );                   

                    /* ===== MICRO ===== */

                    let opOutput_C27 = microCalculation_opOutput_C27(

                        inputs.profile, //1
                        inputs.intake_H7, //2
                        inputs.intake_K7, //3
                        inputs.intake_H8, //4
                        inputs.intake_K8, //5
                        inputs.intake_H10, //6
                        inputs.intake_K10, //7
                        inputs.intake_H26, //8
                        inputs.intake_K26, //9
                        inputs.intake_H27, //10
                        inputs.intake_K27, //11
                        inputs.intake_H33, //12
                        inputs.intake_K33, //13
                        inputs.intake_H35tax, //14
                        inputs.intake_K35tax, //15
                        inputs.intake_H35, //16
                        inputs.intake_K35, //17
                        VALintake_H21, //18
                        VALintake_K21, //19
                        inputs.intake_H39, //20
                        bpStartOptimum, //21
                        bpEndOptimum, //22
                        opOutput_C31, //23
                        opOutput_C32, //24
                        opOutput_C33, //25
                        opOutput_C34, //26
                        opOutput_C35, //27
                        opOutput_C36, //28
                        opOutput_C37, //29
                        opOutput_C38, //30
                        opOutput_C39, //31
                        opOutput_C40, //32
                        optUncountableIncmStartSpouse1, //33
                        optUncountableIncmStartSpouse2 //34
                    );                    

                    /* ===== C41 C42 ===== */

                    let opOutput_C41 =
                    (inputs.intake_H23=="Yes" &&
                    (FRAintake_K21-ageSpouse2)<(70-ageSpouse1))
                    ? Math.max((FRAintake_K21-ageSpouse2),(inputs.intake_H25-ageSpouse1),opOutput_C29)
                    :0;

                    let opOutput_C42 =
                    (inputs.intake_H23=="Yes" &&
                    (FRAintake_K21-ageSpouse2)<(70-ageSpouse1))
                    ? (70-ageSpouse1)
                    :0;

                    /* ===== C43 ===== */

                    let opOutput_C43 =
                    (12*inputs.intake_K11*0.5*(opOutput_C42-opOutput_C41))
                    * Math.pow(1.025,(opOutput_C42-opOutput_C41));

                    /* ===== C44 C45 ===== */

                    let opOutput_C44 =
                    (inputs.intake_K23=="Yes" &&
                    (FRAintake_H21-ageSpouse1)<(70-ageSpouse2))
                    ? Math.max((FRAintake_H21-ageSpouse1),(inputs.intake_K25-ageSpouse2),opOutput_C29)
                    :0;

                    let opOutput_C45 =
                    (inputs.intake_K23=="Yes" &&
                    (FRAintake_H21-ageSpouse1)<(70-ageSpouse2))
                    ? (70-ageSpouse2)
                    :0;

                    /* ===== C46 ===== */

                    let opOutput_C46 =
                    (12*inputs.intake_H11*0.5*(opOutput_C45-opOutput_C44))
                    * Math.pow(1.025,(opOutput_C45-opOutput_C44));

                    /* ===== FINAL ===== */

                    let opOutput_C26 = inputs.intake_H54;
                    let opOutput_C28 = opOutput_C43 + opOutput_C46;
                    if(age1 == '65' && age2 == '62'){
                        console.log("opOutput_C32",opOutput_C32);
                        console.log("bpStartOptimum",bpStartOptimum);
                        console.log("bpEndOptimum",bpEndOptimum);
                        console.log("opOutput_C26",opOutput_C26);
                        console.log("opOutput_C27",opOutput_C27);
                        console.log("opOutput_C28",opOutput_C28);
                    }
                    

                    let opOutput_C47 =
                    (parseFloat(opOutput_C26) + parseFloat(opOutput_C27))
                    - parseFloat(opOutput_C28);

                    let row = {
                        spouse1Age: age1,
                        spouse2Age: age2,
                        capital: opOutput_C47
                    };

                    results.push(row);

                    if(!best || opOutput_C47 < best.capital){
                        best = row;
                    }
                    // return false;
                });
                isFirstRow = false;
                    // return false;   
            });

            return { results, best };

        }

        $('#generateRetirementTable').on('click', async function(e){
            e.preventDefault();

            $(".loader").fadeIn();
            let inputs = getOptimizerInputs();
            
            //current age spouse1
            let intake_H6 = Math.floor(parseFloat($("#intake_H6").val())) || 0;
            let intake_K6 = Math.floor(parseFloat($("#intake_K6").val())) || 0;

            //take dropdown option to generate secenerio
            // intake_H18
            // intake_K18

            let spouse1StartAge = getStartAge('#intake_H18', intake_H6);
            let spouse2StartAge = getStartAge('#intake_K18', intake_K6);

            console.log("Start Ages =>", spouse1StartAge, spouse2StartAge);

            // let startAge = parseInt($('#intake_H18 option:selected').text().trim());

            // let spouse1Ages = getAgesFromSelect('#intake_H18', spouse1StartAge);
            // let spouse2Ages = getAgesFromSelect('#intake_K18');

            let spouse1Ages = getAgesFromSelect('#intake_H18', spouse1StartAge);
            let spouse2Ages = getAgesFromSelect('#intake_K18', spouse2StartAge);
            
            await new Promise(r => setTimeout(r,200));
            let result =  await calculateAllOptimumCapitalFast(inputs, spouse1Ages, spouse2Ages,spouse1StartAge,
            spouse2StartAge);

            console.log("spouse1Ages", spouse1Ages);
            console.log("Best Combination", result.best);
            console.log("All Results", result.results);

            const tbody = $('#retirementScenarioTable tbody');
            tbody.empty();

            result.results.forEach(row => {

                let highlight = '';

                if(
                    row.spouse1Age == result.best.spouse1Age &&
                    row.spouse2Age == result.best.spouse2Age
                ){
                    highlight = 'style="background:#d4edda;font-weight:bold;"';
                }

                tbody.append(`
                    <tr ${highlight}>
                        <td>${row.spouse1Age}</td>
                        <td>${row.spouse2Age}</td>
                        <td>${Math.round(row.capital).toLocaleString()}</td>
                    </tr>
                `);

            });
            $(".loader").fadeOut();
        });

        function getAgesFromSelect(selector, minAge = 0){
            console.log("minage",minAge);
            
            let ages = {};

            $(selector + " option").each(function(){

                let key = $(this).val().trim();     // e.g. 139, 140
                let value = parseInt($(this).text().trim()); // e.g. 62, 63

                if(key !== "" && !isNaN(value) && value >= minAge){
                    ages[key] = value;
                }

            });

            return ages;
        }
        function getStartAge(selector, currentAge = 0){

            let ages = [];

            $(selector + " option").each(function(){
                let v = parseInt($(this).text().trim());
                if(!isNaN(v)){
                    ages.push(v);
                }
            });

            ages.sort((a,b)=>a-b);

            // ✅ If exact age exists → use it
            if(ages.includes(currentAge)){
                return currentAge;
            }

            // ✅ Else return first available >= currentAge
            let valid = ages.find(v => v >= currentAge);

            return valid ? valid : ages[0];
        }
        // USED FUNCTION IN CALCULATION............................
        function check_val(value) { // To remove indeterminate form of values.
            if (isNaN(value)) {
                return 0;
            } else if (value == '') {
                return 0;
            } else {
                return value;
            }
        }

        function optionTextC(value) { // Change text Current/Alternative on income C3.
            if (value == 'Current') {
                $(".optionTextC").html('Current');
            } else {
                $(".optionTextC").html('Alternative');
            }
        }

        function optionTextD(value) { // Change text Alternative/Optimized on income D3.
            if (value == 'Alternative') {
                $(".optionTextD").html('Alternative');
            } else {
                $(".optionTextD").html('Optimized');
            }
        }

        function annualFromSpouse(index, spouse) { // Value from table using index on Self table.
            if (spouse == 'H')
                return $('#indexSpouse1_' + index).html();
            else
                return $('#indexSpouse2_' + index).html();
        }

        function fv(rate, nper, pmt, pv, type) { // FV Function.
            var pv = 0;
            var type = 0;
            if (type != 0 && type != 1) {
                return false;
            }
            if (rate != 0.0) {
                return -pv * Math.pow(1 + rate, nper) - pmt * (1 + rate * type) * (Math.pow(1 + rate, nper) - 1) / rate;
            } else {
                return -pv - pmt * nper;
            }
        }

        // Password Error Msg Function..........................
        function intakeMarriedError(id, color, header, title) {
            $('#' + id).html('<div class="alert alert-dismissible alert-' + color + '"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>' + header + '</strong> ' + title + '</div>');
        }

        // Submit form.......................................................
        $('#save_intake_married_btn').click(async function() {

            var self_name = $('#intake_H4').val();
            var spouse_name = $('#intake_K4').val();
            var self_dob = $('#intake_H5').val();
            var spouse_dob = $('#intake_K5').val();
            if (self_name == '') {
                intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Enter Self Name.');
                return false;
            } else if (spouse_name == '') {
                intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Enter Spouse Name.');
                return false;
            } else if (self_dob == '') {
                intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Select Self DOB.');
                return false;
            } else if (spouse_dob == '') {
                intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Select Spouse DOB.');
                return false;
            } else {
                await calculationRemaining();
                console.log('Sending intake_H52:', $('#intake_H52').val());
                $.ajax({
                    url: '<?= site_url("married/saveEnrollment"); ?>',
                    method: 'POST',
                    data: $('#enrollmentMarriedForm').serialize(),
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#enrollmentMarriedForm')[0].reset();
                            // console.log("redirect1", response.redirectUrl);
                            window.location = response.redirectUrl;
                            return false;
                            // window.location = '<?= site_url($url); ?>';
                        } else {
                            intakeMarriedError('intakeMarriedError', 'warning', 'OOPS!,', 'Something Went Wrong.');
                            //alert("ab")
                            return false;
                        }
                    }
                });
            }
        });

        // Run Simulation (get and Insert into database Api Data ).......................................................
        // $('#run_api_data').click(function() {
        $(document).on('click', '#run_api_data', function(e) {
            e.preventDefault(); 
            if (countTabCalculation == 1) {
                calculationRemaining()
            }
            countTabCalculation++;
            
            setTimeout(function () {

                $('#intake_H26, #intake_K26').prop('disabled', false);
                var self_name = $('#intake_H4').val();
                var spouse_name = $('#intake_K4').val();
                var self_dob = $('#intake_H5').val();
                var spouse_dob = $('#intake_K5').val();

                var desired_re1 = $('#intake_H18').val();
                var desired_re2 = $('#intake_K18').val();

                var curr_age1 = $('#intake_H19').val();
                var curr_age2 = $('#intake_K19').val();

                var alt_age1 = $('#intake_H20').val();
                var alt_age2 = $('#intake_K20').val();

                var opt_age1 = $('#intake_H21').val();
                var opt_age2 = $('#intake_K21').val();

                var annual_fee = $('#annual_fee').val();
                var timeHorizon = $('#intake_H42').val();
                var desired_probability_of_success = $('#intake_H43').val();
                var portfolio = $('#intake_H41').val();
                var initial_capital_C = $('#plan_C18').val();
                var capital_invested_C = $('#ss_C21').val();
                var desired_income_C = $('#ss_C17').val();
                
                if (self_name == '') {
                    intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Enter Self Name.');
                    return false;
                } else if (spouse_name == '') {
                    intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Enter Spouse Name.');
                    return false;
                } else if (self_dob == '') {
                    intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Select Self DOB.');
                    return false;
                } else if (spouse_dob == '') {
                    intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Select Spouse DOB.');
                    return false;
                } else if (desired_re1 == '' || desired_re1 == '') {
                    intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Enter Desired Retirement Age.');
                    return false;
                } else if (curr_age1 == '' || curr_age2 == '') {
                    intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Enter Current Age you Intend to Take Social Security Benefits.');
                    return false;
                } else if (alt_age1 == '' || alt_age2 == '') {
                    intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Enter Alternative Age to Take Social Security Benefits');
                    return false;
                } else if (opt_age1 == '' || opt_age2 == '') {
                    intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Enter Optimum Age to Take Social Security Benefits');
                    return false;
                } else if (annual_fee == '') {
                    intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Enter Assumed Annual Fee');
                    return false;
                } else if (timeHorizon == '') {
                    intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Enter Retirement Period');
                    return false;
                } else if (desired_probability_of_success == '') {
                    intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Enter Probability of Success');
                    return false;
                } else if (portfolio == '') {
                    intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Enter Portfolio Construct');
                    return false;
                } else if (initial_capital_C == '') {
                    intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Enter Plan Capital Requirement for All');
                    return false;
                } else if (capital_invested_C == '') {
                    intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Enter Bridge Capital Required for All');
                    return false;
                } else if (desired_income_C == '') {
                    intakeMarriedError('intakeMarriedError', 'danger', 'Please,', 'Enter Annual Income Gap for All');
                    return false;
                } else {
                    $("#runSimulatorLoader").fadeIn();
                    $.ajax({
                        url: '<?= site_url("married/saveApiData"); ?>',
                        method: 'POST',
                        data: $('#enrollmentMarriedForm').serialize(),
                        // beforeSend: function() {
                        //     $(".loader").fadeIn(); // Show loader
                        // },
                        beforeSend: function(jqXHR, settings) {
                            console.log("AJAX `beforeSend` triggered. Request is about to be sent.");
                        },
                        // success: function(data) {
                        //     $(".loader").fadeOut();
                        //     // return false;
                        //     if (data == 'success') {
                        //         intakeMarriedError('intakeMarriedError', 'success', 'Success,', 'Your data has been run successfully.');
                        //         // return true;
                        //     } else {
                        //         intakeMarriedError('intakeMarriedError', 'warning', 'OOPS!,', 'Something Went Wrong.');
                        //         return false;
                        //     }
                        // },
                        success: function (data) {
                            // console.log(data);
                            // return false;
                            if (data === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Simulator Completed',
                                    text: 'Simulator ran successfully. Click OK to refresh the data.',
                                    confirmButtonText: 'OK',
                                    allowOutsideClick: false
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        location.reload();
                                    }
                                });
                            } else {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Oops!',
                                    text: 'Something went wrong while running the simulator.'
                                });
                            }
                        },
                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An unexpected error occurred. Please try again.'
                            });
                        },

                        complete: function () {
                            $("#runSimulatorLoader").fadeOut();
                        }
                    });
                }
            }, 700); // ⏱️ delay (500–1000ms safe)
        });

        // Seperate function defined for fetch records from Database.
        function yearRangeOld(year) {
            if (year != '') {
                if (year <= 1955) {
                    return '66';
                } else if (year == 1956) {
                    return '66, 2 Months';
                } else if (year == 1957) {
                    return '66, 4 Months';
                } else if (year == 1958) {
                    return '66, 6 Months';
                } else if (year == 1959) {
                    return '66, 8 Months';
                } else if (year == 1960) {
                    return '66, 10 Months';
                } else {
                    return '67';
                }
            }
        }

        function yearRange(dobInput) {
            if (!dobInput) return '';

            const dob = new Date(dobInput);
            const d = (v) => new Date(v);

            if (dob <= d('1955-01-01')) {
                return '66';
            } else if (dob >= d('1955-01-02') && dob <= d('1956-01-01')) {
                return '66, 2 Months';
            } else if (dob >= d('1956-01-02') && dob <= d('1957-01-01')) {
                return '66, 4 Months';
            } else if (dob >= d('1957-01-02') && dob <= d('1958-01-01')) {
                return '66, 6 Months';
            } else if (dob >= d('1958-01-02') && dob <= d('1959-01-01')) {
                return '66, 8 Months';
            } else if (dob >= d('1959-01-02') && dob <= d('1960-01-01')) {
                return '66, 10 Months';
            } else {
                return '67';
            }
        }


        // function assignValuesByYear(year, spouse) {
        //     if (year != '' && spouse != '') {
        //         var option = '';
        //         var setZero = (($('#profile').val() == 5) || ($('#profile').val() == 6)) ? 0 : 1;

        //         if (($('#profile').val() == 5 || $('#profile').val() == 6) && $('#intake_' + spouse + '8').val() == "Yes") {
        //             $('#intake_' + spouse + '16').val(0).css("color", "#F8F5F0");
        //         } else {
        //             $('#intake_' + spouse + '16').val(yearRange(year)).css("color", "#495057");
        //         }

        //         $.ajax({
        //             url: '<?= site_url("married/fetchAgeOption"); ?>',
        //             method: 'POST',
        //             data: {
        //                 year: year,
        //                 setZero: setZero
        //             },
        //             async: false,
        //             global: false,
        //             success: function(data) {
        //                 option = data;
        //             }
        //         });
        //         $('#intake_' + spouse + '18, #intake_' + spouse + '19, #intake_' + spouse + '20, #intake_' + spouse + '21').html(option);
        //     }
        // }

        // Add by 04092023
        function assignValuesByYear(year, spouse) {
            if (year != '' && spouse != '') {
                var option = '';
                var setZero = (($('#profile').val() == 5) || ($('#profile').val() == 6)) ? 0 : 1;

                if (($('#profile').val() == 5 || $('#profile').val() == 6) && $('#intake_' + spouse + '8').val() == "Yes") {
                    // $('#intake_' + spouse + '16').val(0).css("color", "#F8F5F0");
                    $('#intake_' + spouse + '16').val(yearRange(year)).css("color", "#495057");
                } else {
                    $('#intake_' + spouse + '16').val(yearRange(year)).css("color", "#495057");
                }

                var parsedYear = new Date(year).getFullYear();

                $.ajax({
                    url: '<?= site_url("married/fetchAgeOption"); ?>',
                    method: 'POST',
                    data: {
                        year: parsedYear,
                        setZero: setZero
                    },
                    async: false,
                    global: false,
                    success: function(data) {
                        option = data;
                        $('#intake_' + spouse + '19, #intake_' + spouse + '20, #intake_' + spouse + '21').html(option);
                    }
                });

                // Second call
                $.ajax({
                    url: '<?= site_url("married/fetchSpecificAgeOption"); ?>',
                    method: 'POST',
                    data: {
                        year: parsedYear,
                        setZero: setZero
                    },
                    async: false,
                    global: false,
                    success: function(data) {
                        $('#intake_' + spouse + '18').html(data);
                    }
                });
                // End
            }
        }
        //End

        // get FRA values...............................
        function getValueFRA(fra) {
            if (fra != '') {
                if (fra == '66, 2 Months') {
                    return 66.17; // 66 + (1/6)
                } else if (fra == '66, 4 Months') {
                    return 66.33; // 66 + (2/6);
                } else if (fra == '66, 6 Months') {
                    return 66.5; // 66 + (3/6);
                } else if (fra == '66, 8 Months') {
                    return 66.67; // 66 + (4/6);
                } else if (fra == '66, 10 Months') {
                    return 66.83; // 66 + (5/6);
                } else if ((fra == 0) || (isNaN(fra))) {
                    return 0; // 0;
                } else {
                    return fra;
                }
            }
        }

        // get FRA values...............................
        function FRA_H46_H47(fra) {
            if (fra != '') {
                if (fra == '66, 2 Months') {
                    return fra = 66.16666666666667; // 66 + (1/6)
                } else if (fra == '66, 4 Months') {
                    return fra = 66.33333333333333; // 66 + (2/6);
                } else if (fra == '66, 6 Months') {
                    return fra = 66.5; // 66 + (3/6);
                } else if (fra == '66, 8 Months') {
                    return fra = 66.66666666666667; // 66 + (4/6);
                } else if (fra == '66, 10 Months') {
                    return fra = 66.83333333333333; // 66 + (5/6);
                } else if ((fra == 0) || (isNaN(fra))) {
                    return 0; // 0;
                } else {
                    return fra = fra;
                }
            }
        }

        // To get intake_H30/intake_K30.............................
        function getIntake_H31_K31(value) {
            if (value != '') {
                var intake_H31_K31 = '';
                $.ajax({
                    url: '<?= site_url("married/getIntake_H31_K31"); ?>',
                    method: 'POST',
                    data: {
                        value: value
                    },
                    async: false,
                    global: false,
                    dataType: 'json',
                    success: function(data) {
                        intake_H31_K31 = data.reduction
                    }
                });
                return intake_H31_K31;
            }
        }

        // For show table for Self on Current Input and Optimized Input page............
        function spouseTableDesign(year, value, spouse) {
            var value = check_val(value);
            if (year != '' && spouse != '') {
                var html = '';
                $.ajax({
                    url: '<?= site_url("married/spouseTableDesign"); ?>',
                    method: 'POST',
                    data: {
                        year: year,
                        value: value,
                        spouse: spouse
                    },
                    async: false,
                    global: false,
                    success: function(data) {
                        html = data;
                    }
                });
                if (spouse == 'H') {
                    $('.spouse1TableDesign').html(html);
                } else {
                    $('.spouse2TableDesign').html(html);
                }
            }
        }

        function micro(index1, index2, profile, intake_H7, intake_K7, intake_H8, intake_K8, intake_H10, intake_K10, intake_H26, intake_K26, intake_H27, intake_K27, intake_H33, intake_K33, intake_H35tax, intake_K35tax, uncountableIncomeSpouse1, uncountableIncomeSpouse2, VALintake_H, VALintake_K, intake_H39, arg_C23_C29, arg_C24_C30, arg_C25_C31, arg_C26_C32, arg_C27_C33, arg_C28_C34, arg_C29_C35, arg_C30_C36, arg_C31_C37, arg_C32_C38, arg_C33_C39, arg_C34_C40, curUncountableIncmStartSpouse1, curUncountableIncmStartSpouse2, index3) {

            var table1, table2, count, income1, income2, benefit1, benefit2, pension1, pension2, guranteed1, guranteed2, interest1, interest2, period, bridge, Factor, IncomeGoal;
            var returnMicro = 0;

            var H27 = (intake_H26 == "Yes") ? intake_H27 : 0;
            var K27 = (intake_K26 == "Yes") ? intake_K27 : 0;

            if ((profile == 5) || (profile == 6)) {
                table1 = (intake_H8 == "Yes") ? check_val(12 * parseFloat(intake_H10)) : annualFromSpouse(VALintake_H, 'H');
                table2 = (intake_K8 == "Yes") ? check_val(12 * parseFloat(intake_K10)) : annualFromSpouse(VALintake_K, 'K');
            } else {
                table1 = annualFromSpouse(VALintake_H, 'H');
                table2 = annualFromSpouse(VALintake_K, 'K');
            }

            var counter1 = check_val(arg_C24_C30 - arg_C23_C29);

            if ((counter1 - parseInt(counter1)) != 0) {
                count = parseInt(counter1) + 1;
            } else {
                count = parseInt(counter1);
            }

            //arg_C24_C30 = bpEndCurrent; 
            //arg_C23_C29 = bpStartCurrent;
            const bpStartCurrent = arg_C23_C29;
            const bpEndCurrent = arg_C24_C30;
            var newArr = [];
            for (var i = 1; i <= count; i++) {

                var fact = parseFloat((parseFloat(bpStartCurrent) + parseInt(i)) - 1).toFixed(2);

                var con1 = check_val(parseFloat(bpEndCurrent) - parseFloat(fact));
                Factor = (con1 < 1) ? con1 : 1;
                var Factor1 = Factor;
                
                // Projected Income from Spouse 1
                var con2 = check_val(parseFloat(arg_C25_C31) - parseFloat(fact));
                if (con2 <= 0.1) {
                    Factor = 0;
                } else if ((con2 < Factor) && (con2 > 0)) {
                    Factor = con2;
                } else {
                    Factor = Factor;
                }
                // if (index3 == 'microCalculation_ss_C21' && i == 2) {
                //     console.log("fact===>",fact);
                //     console.log("bpEndCurrent===>",bpEndCurrent);
                //     console.log("con2===>",con2);
                //     console.log("arg_C25_C31===>",arg_C25_C31);
                //     console.log("intake_H7===>",intake_H7);
                //     console.log("Factor===>"+i,Factor);
                // }

                income1 = parseFloat(intake_H7) * parseFloat(Factor);
                Factor = Factor1;

                // Projected Income from Spouse 2
                var con3 = check_val(parseFloat(arg_C26_C32) - parseFloat(fact));
                if (con3 <= 0) {
                    Factor = 0;
                } else if ((con3 < Factor) && (con3 > 0)) {
                    Factor = con3;
                } else {
                    Factor = Factor;
                }
                income2 = parseFloat(intake_K7) * parseFloat(Factor);
                Factor = Factor1;

                // SS Benefits from Spouse 1
                var con4 = check_val(parseFloat(arg_C27_C33) - parseFloat(fact));
                if ((con4 > 0) && (con4 < 1) && (arg_C27_C33 < arg_C24_C30)) {
                    Factor = 1 - parseFloat(con4);
                } else if (con4 > 0) {
                    Factor = 0;
                } else {
                    Factor = Factor;
                }
                benefit1 = parseFloat(table1) * parseFloat(Factor);
                Factor = Factor1;

                // SS Benefits from Spouse 2
                var con5 = check_val(parseFloat(arg_C28_C34) - parseFloat(fact));
                if ((con5 > 0) && (con5 < 1) && (arg_C28_C34 < arg_C24_C30)) {
                    Factor = 1 - parseFloat(con5);
                } else if (con5 > 0) {
                    Factor = 0;
                } else {
                    Factor = Factor;
                }
                benefit2 = parseFloat(table2) * parseFloat(Factor);
                Factor = Factor1;

                // Pension from Spouse 1
                var con6 = check_val(parseFloat(arg_C29_C35) - parseFloat(fact));
                if ((con6 > 0) && (con6 < 1) && (arg_C29_C35 < arg_C24_C30)) {
                    Factor = 1 - parseFloat(con6);
                } else if (con6 > 0) {
                    Factor = 0;
                } else {
                    Factor = Factor;
                }
                pension1 = 12 * parseFloat(H27) * parseFloat(Factor);
                Factor = Factor1;

                // Pension from Spouse 2
                var con7 = check_val(parseFloat(arg_C30_C36) - parseFloat(fact));
                if ((con7 > 0) && (con7 < 1) && (arg_C30_C36 < arg_C24_C30)) {
                    Factor = 1 - parseFloat(con7);
                } else if (con7 > 0) {
                    Factor = 0;
                } else {
                    Factor = Factor;
                }
                pension2 = 12 * parseFloat(K27) * parseFloat(Factor);
                Factor = Factor1;

                // Other Guaranteed Income from Spouse 1
                var con8 = check_val(parseFloat(arg_C31_C37) - parseFloat(fact));
                if ((con8 > 0) && (con8 < 1) && (arg_C31_C37 < arg_C24_C30)) {
                    Factor = 1 - parseFloat(con8);
                } else if (con8 > 0) {
                    Factor = 0;
                } else {
                    Factor = Factor;
                }
                guranteed1 = 12 * parseFloat(intake_H33) * parseFloat(Factor);
                Factor = Factor1;

                // Other Guaranteed Income from Spouse 2
                var con9 = check_val(parseFloat(arg_C32_C38) - parseFloat(fact));
                if ((con9 > 0) && (con9 < 1) && (arg_C32_C38 < arg_C24_C30)) {
                    Factor = 1 - parseFloat(con9);
                } else if (con9 > 0) {
                    Factor = 0;
                } else {
                    Factor = Factor;
                }
                guranteed2 = 12 * parseFloat(intake_K33) * parseFloat(Factor);
                Factor = Factor1;

                // Uncountable Income from Spouse 1
                if (
                    (curUncountableIncmStartSpouse1 - (bpStartCurrent + i - 1)) > 0 &&
                    (curUncountableIncmStartSpouse1 - (bpStartCurrent + i - 1)) < 1 &&
                    curUncountableIncmStartSpouse1 < bpEndCurrent
                ) {
                    Factor = 1 - (curUncountableIncmStartSpouse1 - (bpStartCurrent + i - 1));
                } else if ((curUncountableIncmStartSpouse1 - (bpStartCurrent + i - 1)) > 0) {
                    Factor = 0;
                } else {
                    // keep Factor unchanged
                    Factor = Factor1;
                }

                let uncountableIncome1 = 12 * uncountableIncomeSpouse1 * Factor;

                // second condition
                if ((bpEndCurrent - (bpStartCurrent + i - 1)) < 1) {
                    Factor = bpEndCurrent - (bpStartCurrent + i - 1);
                } else {
                    Factor = 1;
                }

                // 'Uncoutable Income from Spouse 2
                if (
                    (curUncountableIncmStartSpouse2 - (bpStartCurrent + i - 1)) > 0 &&
                    (curUncountableIncmStartSpouse2 - (bpStartCurrent + i - 1)) < 1 &&
                    curUncountableIncmStartSpouse2 < bpEndCurrent
                ) {
                    Factor = 1 - (curUncountableIncmStartSpouse2 - (bpStartCurrent + i - 1));
                } else if ((curUncountableIncmStartSpouse2 - (bpStartCurrent + i - 1)) > 0) {
                    Factor = 0;
                } else {
                    // keep previous Factor
                    Factor = Factor1;
                }

                let uncountableIncome2 = 12 * uncountableIncomeSpouse2 * Factor;

                // adjust factor again based on bpEndCurrent
                if ((bpEndCurrent - (bpStartCurrent + i - 1)) < 1) {
                    Factor = bpEndCurrent - (bpStartCurrent + i - 1);
                } else {
                    Factor = 1;
                }

                // Tax-Exempt Interest from Spouse 1
                var con10 = check_val(parseFloat(arg_C33_C39) - parseFloat(fact));
                if ((con10 > 0) && (con10 < 1) && (arg_C33_C39 < arg_C24_C30)) {
                    Factor = 1 - parseFloat(con10);
                } else if (con10 > 0) {
                    Factor = 0;
                } else {
                    Factor = Factor;
                }
                interest1 = 12 * parseFloat(intake_H35tax) * parseFloat(Factor);

                Factor = Factor1;

                // Tax-Exempt Interest from Spouse 2
                var con11 = check_val(parseFloat(arg_C34_C40) - parseFloat(fact));
                if ((con11 > 0) && (con11 < 1) && (arg_C34_C40 < arg_C24_C30)) {
                    Factor = 1 - parseFloat(con11);
                } else if (con11 > 0) {
                    Factor = 0;
                } else {
                    Factor = Factor;
                }
                interest2 = 12 * parseFloat(intake_K35tax) * parseFloat(Factor);
                Factor = Factor1;

                //alert(intake_H39)

                IncomeGoal = parseFloat(intake_H39) * parseFloat(Factor);

                // Inflated Amounts
                benefit1 = parseFloat(benefit1) * (Math.pow(1.031, parseFloat(i) - 1));
                benefit2 = parseFloat(benefit2) * (Math.pow(1.031, parseFloat(i) - 1));
                if (profile != 4 && profile != 6) {
                    pension1 = parseFloat(pension1) * (Math.pow(1.031, parseFloat(i) - 1));
                    pension2 = parseFloat(pension2) * (Math.pow(1.031, parseFloat(i) - 1));
                }
                IncomeGoal = parseFloat(IncomeGoal) * (Math.pow(1.031, parseFloat(i) - 1));

                // Bridge Period Income Calcualtion
                period = parseFloat(income1) + parseFloat(income2) + parseFloat(benefit1) + parseFloat(benefit2) + parseFloat(pension1) + parseFloat(pension2) + parseFloat(guranteed1) + parseFloat(guranteed2) + parseFloat(uncountableIncome1) + parseFloat(uncountableIncome2) + parseFloat(interest1) + parseFloat(interest2);

                if (IncomeGoal >= period) {
                    bridge = parseFloat(IncomeGoal) - parseFloat(period);
                } else {
                    bridge = 0;
                }
                //alert(IncomeGoal);                 
                returnMicro = parseFloat(bridge) + parseFloat(returnMicro);

                if (index1 == 'opOutput_C27' && i === count) {                    
                    console.log("period",period);
                    console.log("bridge",bridge);

                    console.log("Final returnMicro (last iteration):", returnMicro);
                }

                newArr['Current' + i] = "Year " + i;
                newArr['Income Goal' + i] = parseFloat(IncomeGoal).toFixed(0);
                newArr['Proj Incm SP1' + i] = parseFloat(income1).toFixed(0);
                newArr['Proj Incm SP2' + i] = parseFloat(income2).toFixed(0);
                newArr['SSB SP1' + i] = parseFloat(benefit1).toFixed(0);
                newArr['SSB SP2' + i] = parseFloat(benefit2).toFixed(0);
                newArr['Pension Sp1' + i] = parseFloat(pension1).toFixed(0);
                newArr['Pension Sp2' + i] = parseFloat(pension2).toFixed(0);
                newArr['OGI SP1' + i] = parseFloat(guranteed1).toFixed(0);
                newArr['OGI SP2' + i] = parseFloat(guranteed2).toFixed(0);
                newArr['TEI SP1' + i] = parseFloat(interest1).toFixed(0);
                newArr['TEI SP2' + i] = parseFloat(interest2).toFixed(0);

                newArr['Bridge Cap Req' + i] = parseFloat(bridge).toFixed(0);
            }
            //newArr['Bridge Per Inc'+i]  =   parseFloat(period).toFixed(0);
            $('#' + index1 + ', #' + index2).val(returnMicro);

            var keyArr = ["Current", "Income Goal", "Proj Incm SP1", "Proj Incm SP2", "SSB SP1", "SSB SP2", "Pension Sp1", "Pension Sp2", "OGI SP1", "OGI SP2", "TEI SP1", "TEI SP2", "Bridge Cap Req"];
            var scName = "CURRENT";
            if (index3 == "microCalculation_ss_D21")
                var scName = "ALTERNATIVE";
            else if (index3 == "microCalculation_opOutput_C27")
                var scName = "OPTIMIZED";
            var html = '<table width="100%" cellpadding="5px"><tr style="color:#ffffff;font-weight: bold;background-color: #6e9334;"><td width="5%" align="left" style="font-size: 12px; padding: 5px;white-space: nowrap;">SCENARIO - ' + scName + '</td><td width="95%" align="right" style="font-size: 12px; padding: 5px;white-space: nowrap;">BRIDGE CAPITAL CALCULATION</td></tr>';
            var htmlPdf = '<tr style="font-weight:bold;color:#ffffff;background-color: #6e9334;"><td width="18%" style="font-size: 9px;">Scenario - ' + scName + '</td><td width="82%" colspan="15" align="center" style="font-size: 9px;"></td></tr>'
            var sumTotalAmount = 0;
            var arr = [];
            var widthData = (82 / count);
            for (var x = 0; x < keyArr.length; x++) {
                if (x == 0)
                    html += '<tr style="color:#4d4d4d;font-weight: bold;font-size: 11px;background-color: #d3dec2;border-bottom:1px solid #ccc">';
                else
                    html += '<tr align="center" style="font-size: 10px;border-bottom:1px solid #ccc">';
                if (x % 2 == 0)
                    htmlPdf += '<tr style="font-weight:bold;color:#4d4d4d;background-color: #d3dec2;"><td  style="font-size: 8px;">' + keyArr[x] + '</td>';
                else
                    htmlPdf += '<tr style="color:#4d4d4d;"><td  style="font-size: 8px;">' + keyArr[x] + '</td>';
                html += '<td align="left" style="padding: 5px;white-space: nowrap;">' + keyArr[x] + '</td><td><table width="100%" cellpadding="5px"><tr>';
                for (i = 1; i <= count; i++) {
                    if (keyArr[x] != 'Current') {
                        var amountToShow = '$' + parseFloat(newArr[keyArr[x] + i]).toLocaleString();

                    } else {
                        var amountToShow = newArr[keyArr[x] + i];
                    }
                    // html += '<td align="center" width="5%" style="padding: 5px; white-space: nowrap;">' + amountToShow + '<td>';
                    html += '<td align="center" style="padding: 5px; white-space: nowrap; text-align: center;width: 7%;">' + amountToShow + '</td>';
                    htmlPdf += '<td width="' + widthData + '%" align="center" style="font-size: 8px;">' + amountToShow + '</td>';
                    if (keyArr[x] == 'Bridge Cap Req')
                        sumTotalAmount += parseInt(newArr[keyArr[x] + i]);
                    var obj = {};
                    obj[keyArr[x] + i] = newArr[keyArr[x] + i];
                    arr.push(obj);
                }
                html += '</tr></table></td></tr>';
                htmlPdf += '</tr>';

            }
            html += '<tr style="font-size: 11px;"><td align="center" colspan="2">&nbsp;</td></tr><tr style="font-size: 11px;"><td style="font-size: 11px; text-align: center; min-height: 25px; height: 45px;">Total ' + scName + ' Scenario Bridge Period Capital Requirement </td><td><table width="100%"><tr><td id="" width="15%" style="font-size: 11px; min-height: 25px; height: 45px; background-color: #d3dec2; width: 100%;justify-content: center;align-items: center;display: flex;">$' + sumTotalAmount.toLocaleString() + '</td><td width="85%" style="font-size: 11px; text-align: center; height: 25px;">&nbsp;</td></tr> </table></td></tr></table>';



            //  htmlPdf += '<tr><td colspan="16" align="center" style="font-size: 3px;">&nbsp;</td></tr><tr style="color:#4d4d4d"><td width="10%" rowspan="2" align="center" style="font-weight:bold; font-size: 10px;">'+scName+' Scenario Bridge Period Capital Requirement</td><td rowspan="2" width="10%"  align="center" valign="middle" style="font-weight:bold;background-color: #e2efda;font-size: 10px;text-align:center;height:25px; line-height:25px;">$'+sumTotalAmount.toLocaleString()+'</td></tr>';
            htmlPdf += '<tr><td colspan="16" align="center" style="font-size: 3px;">&nbsp;</td></tr><tr><td width="100%"><table width="100%"><tr style="color:#4d4d4d"><td width="25%" align="center" style="font-weight:bold; font-size: 10px;">' + scName + ' Scenario Bridge Period Capital Requirement</td><td width="25%" align="center" valign="middle" style="font-weight:bold;background-color: #e2efda;font-size: 10px;text-align:center;height:25px; line-height:25px;">$' + sumTotalAmount.toLocaleString() + '</td></tr></table></td></tr>';

            // console.log(JSON.stringify(arr));

            $('#' + index3).html(html);
            var idt = $("#id").val();
            $.ajax({
                url: '<?= site_url("married/getBridgeValues"); ?>',
                method: 'post',
                data: {
                    clientName1: htmlPdf,
                    id: idt,
                    index3: index3
                },
                dataType: 'html',
                success: function(data) {

                }
            });
        }
    });

    // console.log('table1==='+table1+'======'+table2);
    // console.log('profile==='+profile);
    // console.log('H7==='+intake_H7+'====='+intake_K7);
    // console.log('H8==='+intake_H8+'====='+intake_K8);
    // console.log('H10==='+intake_H10+'===='+intake_K10);
    // console.log('H26==='+intake_H26+'===='+intake_K26);
    // console.log('H27==='+intake_H27+'===='+intake_K27);
    // console.log('H33==='+intake_H33+'===='+intake_K33);
    // console.log('H35==='+intake_H35+'===='+intake_K35);
    // console.log('H39==='+intake_H39);
    // console.log('H35==='+H27+'===='+K27);
    // console.log('arg_C23_C29==='+arg_C23_C29);
    // console.log('arg_C24_C30==='+arg_C24_C30);
    // console.log('arg_C25_C31==='+arg_C25_C31);
    // console.log('arg_C26_C32==='+arg_C26_C32);
    // console.log('arg_C27_C33==='+arg_C27_C33);
    // console.log('arg_C28_C34==='+arg_C28_C34);
    // console.log('arg_C29_C35==='+arg_C29_C35);
    // console.log('arg_C30_C36==='+arg_C30_C36);
    // console.log('arg_C31_C37==='+arg_C31_C37);
    // console.log('arg_C32_C38==='+arg_C32_C38);
    // console.log('arg_C33_C39==='+arg_C33_C39);
    // console.log('arg_C34_C40==='+arg_C34_C40);

    // console.log("opOutput_C26==="+opOutput_C26);
    // console.log("opOutput_C27==="+opOutput_C27);
    // console.log("opOutput_C28==="+opOutput_C28);
    // console.log("opOutput_C29==="+opOutput_C29);
    // console.log("opOutput_C30==="+opOutput_C30);
    // console.log("opOutput_C31==="+opOutput_C31);
    // console.log("opOutput_C32==="+opOutput_C32);
    // console.log("opOutput_C33==="+opOutput_C33);
    // console.log("opOutput_C34==="+opOutput_C34);
    // console.log("opOutput_C35==="+opOutput_C35);
    // console.log("opOutput_C36==="+opOutput_C36);
    // console.log("opOutput_C37==="+opOutput_C37);
    // console.log("opOutput_C38==="+opOutput_C38);
    // console.log("opOutput_C39==="+opOutput_C39);
    // console.log("opOutput_C40==="+opOutput_C40);
    // console.log("opOutput_C41==="+opOutput_C41);
    // console.log("opOutput_C42==="+opOutput_C42);
    // console.log("opOutput_C43==="+opOutput_C43);
    // console.log("opOutput_C44==="+opOutput_C44);
    // console.log("opOutput_C45==="+opOutput_C45);
    // console.log("opOutput_C46==="+opOutput_C46);
    // console.log("opOutput_C47==="+opOutput_C47);

    // console.log('ss_C5==='+ss_C5+'===='+ss_D5);
    // console.log('ss_C6==='+ss_C6+'===='+ss_D6);
    // console.log('ss_C7==='+ss_C7+'===='+ss_D7);
    // console.log('ss_C8==='+ss_C8+'===='+ss_D8);
    // console.log('ss_C9==='+ss_C9+'===='+ss_D9);
    // console.log('ss_C10==='+ss_C10+'===='+ss_D10);
    // console.log('ss_C11==='+ss_C11+'===='+ss_D11);
    // console.log('ss_C12==='+ss_C12+'===='+ss_D12);
    // console.log('ss_C13==='+ss_C13+'===='+ss_D13);
    // console.log('ss_C14==='+ss_C14+'===='+ss_D14);
    // console.log('ss_C15==='+ss_C15+'===='+ss_D15);
    // console.log('ss_C16==='+ss_C16+'===='+ss_D16);
    // console.log('ss_C17==='+ss_C17+'===='+ss_D17);

    // console.log('ss_C20==='+ss_C20+'===='+ss_D20);
    // console.log('ss_C21==='+ss_C21+'===='+ss_D21);
    // console.log('ss_C22==='+ss_C22+'===='+ss_D22);
    // console.log('ss_C23==='+ss_C23+'===='+ss_D23);
    // console.log('ss_C24==='+ss_C24+'===='+ss_D24);
    // console.log('ss_C25==='+ss_C25+'===='+ss_D25);
    // console.log('ss_C26==='+ss_C26+'===='+ss_D26);
    // console.log('ss_C27==='+ss_C27+'===='+ss_D27);
    // console.log('ss_C28==='+ss_C28+'===='+ss_D28);
    // console.log('ss_C29==='+ss_C29+'===='+ss_D29);
    // console.log('ss_C30==='+ss_C30+'===='+ss_D30);
    // console.log('ss_C31==='+ss_C31+'===='+ss_D31);
    // console.log('ss_C32==='+ss_C32+'===='+ss_D32);
    // console.log('ss_C33==='+ss_C33+'===='+ss_D33);
    // console.log('ss_C34==='+ss_C34+'===='+ss_D34);
    // console.log('ss_C35==='+ss_C35+'===='+ss_D35);
    // console.log('ss_C36==='+ss_C36+'===='+ss_D36);
    // console.log('ss_C37==='+ss_C37+'===='+ss_D37);
    // console.log('ss_C38==='+ss_C38+'===='+ss_D38);
    // console.log('ss_C39==='+ss_C39+'===='+ss_D39);
    // console.log('ss_C40==='+ss_C40+'===='+ss_D40);
    // console.log('ss_C41==='+ss_C41+'===='+ss_D41);

    // console.log('ss_C42==='+ss_C42+'===='+ss_D42);
    // console.log('ss_C43==='+ss_C43+'===='+ss_D43);
    // console.log('ss_C44==='+ss_C44+'===='+ss_D44);
    // console.log('ss_C45==='+ss_C45+'===='+ss_D45);
    // console.log('ss_C46==='+ss_C46+'===='+ss_D46);
    // console.log('ss_C47==='+ss_C47+'===='+ss_D47);
    // console.log('ss_C48==='+ss_C48+'===='+ss_D48);
    // console.log('ss_C49==='+ss_C49+'===='+ss_D49);
    // console.log('ss_C50==='+ss_C50+'===='+ss_D50);
    // console.log('ss_C51==='+ss_C51+'===='+ss_D51);
    // console.log('ss_C52==='+ss_C52+'===='+ss_D52);
    // console.log('ss_C53==='+ss_C53+'===='+ss_D53);
    // console.log('ss_C54==='+ss_C54+'===='+ss_D54);
    // console.log('ss_C55==='+ss_C55+'===='+ss_D55);
    // console.log('ss_C56==='+ss_C56+'===='+ss_D56);
    // console.log('ss_C57==='+ss_C57+'===='+ss_D57);
    // console.log('ss_C58==='+ss_C58+'===='+ss_D58);
    // console.log('ss_C59==='+ss_C59+'===='+ss_D59);
    // console.log('ss_C60==='+ss_C60+'===='+ss_D60);
    // console.log('ss_C61==='+ss_C61+'===='+ss_D61);
    // console.log('ss_C62==='+ss_C62+'===='+ss_D62);
</script>