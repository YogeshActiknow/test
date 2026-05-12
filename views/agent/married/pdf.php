<style type="text/css">
    .loader2 {
        position: fixed;
        left: 0px;
        top: 0px;
        right: 0px;
        bottom: 0px;
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 255, 1);
        z-index: 9999;
        background-image: url("../../assets/img/loading.gif");
        background-repeat: no-repeat;
        background-position-x: 50%;
        background-position-y: 50%;
    }
</style>

<script type="text/javascript" src="<?= base_url("assets/js/jquery-3.3.1.js"); ?>"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts/3.21.14/amcharts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts/3.21.14/gauge.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts/3.21.14/xy.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts/3.21.14/serial.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts/3.21.15/plugins/responsive/responsive.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts/3.21.14/pie.js"></script>
<script src="https://www.amcharts.com/lib/3/themes/light.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts/3.21.14/plugins/export/export.js"></script>



<div class="loader2" style="display: block;"></div>
<div class="container">
    <br />
    <div id="chartdiv" class="chartdiv"></div>
    <br />
    <div id="chart1div" class="chartdiv"></div>
    <br />
    <div id="chart2div" class="chartdiv"></div>
    <br />
    <div id="chartdiv3" class="chartdiv"></div>
    <br />
    <div id="chartdiv4" class="chartdiv"></div>


    <br />
    <div id="chartdiv5" class="chartdiv"></div>
    <div id="chartdiv6" class="chartdiv"></div>
    <div id="chartdiv7" class="chartdiv"></div>
    <div id="chartdiv8" class="chartdiv"></div>
    <div id="chartdiv9" class="chartdiv"></div>
</div>
</body>

</html>

<script>
    $(document).ready(function() {

        // <?php
            //  echo "<pre>";
            // print_r($row['clientData']->ss_C71);
            // die();
            //
            ?>

        var ss_C71 = <?= isset($row['clientData']->ss_C71) ? json_encode($row['clientData']->ss_C71) : '""' ?>;
        var ss_D71 = <?= isset($row['clientData']->ss_D71) ? json_encode($row['clientData']->ss_D71) : '""' ?>;
        var ss_C72 = <?= isset($row['clientData']->ss_C72) ? json_encode($row['clientData']->ss_C72) : '""' ?>;
        var ss_D72 = <?= isset($row['clientData']->ss_D72) ? json_encode($row['clientData']->ss_D72) : '""' ?>;
        var ss_C73 = <?= isset($row['clientData']->ss_C73) ? json_encode($row['clientData']->ss_C73) : '""' ?>;
        var ss_D73 = <?= isset($row['clientData']->ss_D73) ? json_encode($row['clientData']->ss_D73) : '""' ?>;

        var opOutput_C5 = <?= isset($row['clientData']->opOutput_C5) ? json_encode($row['clientData']->opOutput_C5) : '""' ?>;
        var opOutput_C6 = <?= isset($row['clientData']->opOutput_C6) ? json_encode($row['clientData']->opOutput_C6) : '""' ?>;
        var opOutput_C7 = <?= isset($row['clientData']->opOutput_C7) ? json_encode($row['clientData']->opOutput_C7) : '""' ?>;

        var plan_C18 = <?= isset($row['clientData']->plan_C18) ? json_encode($row['clientData']->plan_C18) : '""' ?>;
        var plan_D18 = <?= isset($row['clientData']->plan_D18) ? json_encode($row['clientData']->plan_D18) : '""' ?>;
        var plan_E18 = <?= isset($row['clientData']->plan_E18) ? json_encode($row['clientData']->plan_E18) : '""' ?>;

        var plan_C19 = <?= isset($row['clientData']->plan_C19) ? json_encode($row['clientData']->plan_C19) : '""' ?>;
        var plan_D19 = <?= isset($row['clientData']->plan_D19) ? json_encode($row['clientData']->plan_D19) : '""' ?>;
        var plan_E19 = <?= isset($row['clientData']->plan_E19) ? json_encode($row['clientData']->plan_E19) : '""' ?>;

        var plan_C20 = <?= isset($row['clientData']->plan_C20) ? json_encode($row['clientData']->plan_C20) : '""' ?>;
        var plan_D20 = <?= isset($row['clientData']->plan_D20) ? json_encode($row['clientData']->plan_D20) : '""' ?>;
        var plan_E20 = <?= isset($row['clientData']->plan_E20) ? json_encode($row['clientData']->plan_E20) : '""' ?>;

        // Possibility chart
        var prob1a = <?= isset($row['apiData'][0]->prob8) ? json_encode($row['apiData'][0]->prob8) : '""' ?>;
        var prob1b = <?= isset($row['apiData'][1]->prob8) ? json_encode($row['apiData'][1]->prob8) : '""' ?>;
        var prob1c = <?= isset($row['apiData'][2]->prob8) ? json_encode($row['apiData'][2]->prob8) : '""' ?>;

        var prob2a = <?= isset($row['apiData'][0]->prob1) ? json_encode($row['apiData'][0]->prob1) : '""' ?>;
        var prob2b = <?= isset($row['apiData'][1]->prob1) ? json_encode($row['apiData'][1]->prob1) : '""' ?>;
        var prob2c = <?= isset($row['apiData'][2]->prob1) ? json_encode($row['apiData'][2]->prob1) : '""' ?>;

        var prob3a = <?= isset($row['apiData'][0]->prob4) ? json_encode($row['apiData'][0]->prob4) : '""' ?>;
        var prob3b = <?= isset($row['apiData'][1]->prob4) ? json_encode($row['apiData'][1]->prob4) : '""' ?>;
        var prob3c = <?= isset($row['apiData'][2]->prob4) ? json_encode($row['apiData'][2]->prob4) : '""' ?>;

        var prob4a = <?= isset($row['apiData'][0]->prob6) ? json_encode($row['apiData'][0]->prob6) : '""' ?>;
        var prob4b = <?= isset($row['apiData'][1]->prob6) ? json_encode($row['apiData'][1]->prob6) : '""' ?>;
        var prob4c = <?= isset($row['apiData'][2]->prob6) ? json_encode($row['apiData'][2]->prob6) : '""' ?>;

        var prob5a = <?= isset($row['apiData'][0]->prob2) ? json_encode($row['apiData'][0]->prob2) : '""' ?>;
        var prob5b = <?= isset($row['apiData'][1]->prob2) ? json_encode($row['apiData'][1]->prob2) : '""' ?>;
        var prob5c = <?= isset($row['apiData'][2]->prob2) ? json_encode($row['apiData'][2]->prob2) : '""' ?>;

        var prob6a = <?= isset($row['apiData'][0]->prob3) ? json_encode($row['apiData'][0]->prob3) : '""' ?>;
        var prob6b = <?= isset($row['apiData'][1]->prob3) ? json_encode($row['apiData'][1]->prob3) : '""' ?>;
        var prob6c = <?= isset($row['apiData'][2]->prob3) ? json_encode($row['apiData'][2]->prob3) : '""' ?>;

        var prob7a = <?= isset($row['apiData'][0]->prob5) ? json_encode($row['apiData'][0]->prob5) : '""' ?>;
        var prob7b = <?= isset($row['apiData'][1]->prob5) ? json_encode($row['apiData'][1]->prob5) : '""' ?>;
        var prob7c = <?= isset($row['apiData'][2]->prob5) ? json_encode($row['apiData'][2]->prob5) : '""' ?>;

        var prob8a = <?= isset($row['apiData'][0]->prob7) ? json_encode($row['apiData'][0]->prob7) : '""' ?>;
        var prob8b = <?= isset($row['apiData'][1]->prob7) ? json_encode($row['apiData'][1]->prob7) : '""' ?>;
        var prob8c = <?= isset($row['apiData'][2]->prob7) ? json_encode($row['apiData'][2]->prob7) : '""' ?>;

        var prob9a = <?= isset($row['apiData'][0]->prob9) ? json_encode($row['apiData'][0]->prob9) : '""' ?>;
        var prob9b = <?= isset($row['apiData'][1]->prob9) ? json_encode($row['apiData'][1]->prob9) : '""' ?>;
        var prob9c = <?= isset($row['apiData'][2]->prob9) ? json_encode($row['apiData'][2]->prob9) : '""' ?>;

        var incomePie = <?php echo json_encode(isset($pieChartSources) && $pieChartSources ? $pieChartSources : []); ?>;
        var pieChartSaving = <?php echo json_encode(isset($pieChartSaving) && $pieChartSaving ? $pieChartSaving : []); ?>;

        console.log("incomePie",incomePie);
        


        // Graph for SS Planning..........................................
        var chart = AmCharts.makeChart("chartdiv", {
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
                "enabled": true,
                "menu": []
            }
        });

        // Graph for Optimized Output..........................................
        var chart1 = AmCharts.makeChart("chart1div", {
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
                },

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
                    "optimized": parseFloat(opOutput_C5).toFixed(0),
                    "alternative": parseFloat(ss_D71).toFixed(0)
                },
                {
                    "year": 'Pct Of Guaranteed Income \n Adjusted For Inflation',
                    "current": parseFloat(ss_C72).toFixed(0),
                    "optimized": parseFloat(opOutput_C6).toFixed(0),
                    "alternative": parseFloat(ss_D72).toFixed(0)
                },
                {
                    "year": 'Pct. Of Income \n Considered Taxable',
                    "current": parseFloat(ss_C73).toFixed(0),
                    "optimized": parseFloat(opOutput_C7).toFixed(0),
                    "alternative": parseFloat(ss_D73).toFixed(0)
                },

            ],
            "export": {
                "enabled": true,
                "menu": []
            }
        });

        // Graph for Plan Comparison..........................................
        var chart2 = AmCharts.makeChart("chart2div", {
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
                }, {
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
                    "optimized": parseFloat(plan_D18).toFixed(0),
                    "alternative": parseFloat(plan_E18).toFixed(0)
                },
                {
                    "year": 'Capital Required to Close \n Income Gap',
                    "current": parseFloat(plan_C19).toFixed(0),
                    "optimized": parseFloat(plan_D19).toFixed(0),
                    "alternative": parseFloat(plan_E19).toFixed(0)
                }, {
                    "year": 'Excess Capital',
                    "current": parseFloat(plan_C20).toFixed(0),
                    "optimized": parseFloat(plan_D20).toFixed(0),
                    "alternative": parseFloat(plan_E20).toFixed(0)
                }
            ],
            "export": {
                "enabled": true,
                "menu": []
            }
        });
        var chart3 = AmCharts.makeChart("chartdiv3", {
            "type": "pie",
            "theme": "light",
            "colorField": "color",
            "labelColorField": "labelColor",
            "labelRadius": -150,
            "labelsEnabled": true,
            "labelText": "[[percents]]%",
            "dataProvider": [{
                    "country": "Retirement Savings",
                    "color": "#008000", //color pulled from here
                    "labelColor": "#008000",
                    "litres": 84
                },
                {
                    "country": "Guaranteed Saving",
                    "color": "#ff0000",
                    "labelColor": "#ff0000",
                    "litres": 16
                }
            ],
            "valueField": "litres",
            "titleField": "country",
            "outlineAlpha": 0.4,
            "depth3D": 12,
            "outerRadius": 35,
            "angle": 40,
            "autoMargins": false,
            "marginTop": 0,
            "marginBottom": 0,
            "marginLeft": 8,
            "marginRight": 8,
            "pullOutRadius": 0,

            "balloon": {
                "fixedPosition": true
            },
            "export": {
                "enabled": true,
                "menu": []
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
        var chart5 = AmCharts.makeChart("chartdiv5", {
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
                    "balloonText": "Optimized:[[value]]%",
                    "fillAlphas": 0.8,
                    "id": "AmGraph-2",
                    "lineAlpha": 0.2,
                    "title": "Optimized",
                    "type": "column",
                    "valueField": "optimized",
                    "lineColor": "#6c94bc"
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
                    "current": parseFloat(ss_C71).toFixed(0),

                    "optimized": parseFloat(ss_D71).toFixed(0)
                },
                {
                    "year": '0 to 24%',
                    "current": parseFloat(ss_C72).toFixed(0),

                    "optimized": parseFloat(ss_D73).toFixed(0)
                },
                {
                    "year": '25 to 49%',
                    "current": parseFloat(ss_C73).toFixed(0),

                    "optimized": parseFloat(ss_D73).toFixed(0)
                },
                {
                    "year": '50 to 99%',
                    "current": parseFloat(ss_C73).toFixed(0),

                    "optimized": parseFloat(ss_C73).toFixed(0)
                },
                {
                    "year": '100 to 199%',
                    "current": parseFloat(ss_C73).toFixed(0),

                    "optimized": parseFloat(ss_D73).toFixed(0)
                },
                {
                    "year": '200 to 299%',
                    "current": parseFloat(ss_C73).toFixed(0),

                    "optimized": parseFloat(ss_C73).toFixed(0)
                },
                {
                    "year": '300 to 499%',
                    "current": parseFloat(ss_C73).toFixed(0),

                    "optimized": parseFloat(ss_D73).toFixed(0)
                },
                {
                    "year": '500 to 999%',
                    "current": parseFloat(ss_C73).toFixed(0),

                    "optimized": parseFloat(ss_D73).toFixed(0)
                },
                {
                    "year": '> 1000%',
                    "current": parseFloat(ss_C73).toFixed(0),

                    "optimized": parseFloat(ss_D71).toFixed(0)
                }
            ],
            "export": {
                "enabled": true,
                "menu": []
            }
        });
        var chart6 = AmCharts.makeChart("chartdiv6", {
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

                    "optimized": parseFloat(prob1c).toFixed(0)
                },
                {
                    "year": '0 to 24%',
                    "current": parseFloat(prob2a).toFixed(0),

                    "optimized": parseFloat(prob2c).toFixed(0)
                },
                {
                    "year": '25 to 49%',
                    "current": parseFloat(prob3a).toFixed(0),

                    "optimized": parseFloat(prob3c).toFixed(0)
                },
                {
                    "year": '50 to 99%',
                    "current": parseFloat(prob4a).toFixed(0),

                    "optimized": parseFloat(prob4c).toFixed(0)
                },
                {
                    "year": '100 to 199%',
                    "current": parseFloat(prob5a).toFixed(0),

                    "optimized": parseFloat(prob5c).toFixed(0)
                },
                {
                    "year": '200 to 299%',
                    "current": parseFloat(prob6a).toFixed(0),

                    "optimized": parseFloat(prob6c).toFixed(0)
                },
                {
                    "year": '300 to 499%',
                    "current": parseFloat(prob7a).toFixed(0),

                    "optimized": parseFloat(prob7c).toFixed(0)
                },
                {
                    "year": '500 to 999%',
                    "current": parseFloat(prob8a).toFixed(0),

                    "optimized": parseFloat(prob8c).toFixed(0)
                },
                {
                    "year": '> 1000%',
                    "current": parseFloat(prob9a).toFixed(0),

                    "optimized": parseFloat(prob9c).toFixed(0)
                }
            ],
            "export": {
                "enabled": true,
                "menu": []
            }
        });

        var chart7 = AmCharts.makeChart("chartdiv7", {
            "type": "pie",
            "theme": "light",
            "colorField": "color",
            "startDuration": 0,
            "series": [{
                "type": "PieSeries",
                "alignLabels": false,
                "ticks": {
                    "disabled": true
                },
                "labels": {
                    "radius": "-40%",
                    "fill": "white"
                }
            }],
            "dataProvider": [{
                    "title": '',
                    "value": parseFloat(incomePie).toFixed(0),
                    "color": "#5EA13B"
                },
                {
                    "title": '',
                    "value": parseFloat(pieChartSaving).toFixed(0),
                    "color": "#ff0000"
                }
            ],

            "titleField": "title",
            "valueField": "value",
            "labelRadius": 5,

            "radius": "42%",
            "innerRadius": "60%",
            "labelText": "[[title]]",


            "export": {
                "enabled": true
            }
        });
        var chart8 = AmCharts.makeChart("chartdiv8", {
            "type": "pie",
            "theme": "light",
            "colorField": "color",
            "startDuration": 0,
            "series": [{
                "type": "PieSeries",
                "alignLabels": false,
                "ticks": {
                    "disabled": true
                },
                "labels": {
                    "radius": "-40%",
                    "fill": "white"
                }
            }],
            "dataProvider": [{
                    "title": '',
                    "value": parseFloat(99).toFixed(0),
                    "color": "#5EA13B"
                },
                {
                    "title": '',
                    "value": parseFloat(2).toFixed(0),
                    "color": "#ff0000"
                }
            ],

            "titleField": "title",
            "valueField": "value",
            "labelRadius": 5,

            "radius": "42%",
            "innerRadius": "60%",
            "labelText": "[[title]]",


            "export": {
                "enabled": true
            }
        });

        var chart9 = AmCharts.makeChart("chartdiv9", {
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
                // {
                //     "balloonText": "Alternative:[[value]]%",
                //     "fillAlphas": 0.8,
                //     "id": "AmGraph-2",
                //     "lineAlpha": 0.2,
                //     "title": "Alternative",
                //     "type": "column",
                //     "valueField": "alternative",
                //     "lineColor": "#6c94bc"
                // },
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
                    // "alternative": parseFloat(prob1b).toFixed(0),
                    "optimized": parseFloat(prob1c).toFixed(0)
                },
                {
                    "year": '0 to 24%',
                    "current": parseFloat(prob2a).toFixed(0),
                    // "alternative": parseFloat(prob2b).toFixed(0),
                    "optimized": parseFloat(prob2c).toFixed(0)
                },
                {
                    "year": '25 to 49%',
                    "current": parseFloat(prob3a).toFixed(0),
                    // "alternative": parseFloat(prob3b).toFixed(0),
                    "optimized": parseFloat(prob3c).toFixed(0)
                },
                {
                    "year": '50 to 99%',
                    "current": parseFloat(prob4a).toFixed(0),
                    // "alternative": parseFloat(prob4b).toFixed(0),
                    "optimized": parseFloat(prob4c).toFixed(0)
                },
                {
                    "year": '100 to 199%',
                    "current": parseFloat(prob5a).toFixed(0),
                    // "alternative": parseFloat(prob5b).toFixed(0),
                    "optimized": parseFloat(prob5c).toFixed(0)
                },
                {
                    "year": '200 to 299%',
                    "current": parseFloat(prob6a).toFixed(0),
                    // "alternative": parseFloat(prob6b).toFixed(0),
                    "optimized": parseFloat(prob6c).toFixed(0)
                },
                {
                    "year": '300 to 499%',
                    "current": parseFloat(prob7a).toFixed(0),
                    // "alternative": parseFloat(prob7b).toFixed(0),
                    "optimized": parseFloat(prob7c).toFixed(0)
                },
                {
                    "year": '500 to 999%',
                    "current": parseFloat(prob8a).toFixed(0),
                    // "alternative": parseFloat(prob8b).toFixed(0),
                    "optimized": parseFloat(prob8c).toFixed(0)
                },
                {
                    "year": '> 1000%',
                    "current": parseFloat(prob9a).toFixed(0),
                    // "alternative": parseFloat(prob9b).toFixed(0),
                    "optimized": parseFloat(prob9c).toFixed(0)
                }
            ],
            "export": {
                "enabled": true,
                "menu": []
            }
        });
    });
</script>

<script type="text/javascript">
    function b64toBlob(b64Data, contentType, sliceSize) {
        contentType = contentType || '';
        sliceSize = sliceSize || 512;
        var byteCharacters = atob(b64Data);
        var byteArrays = [];
        for (var offset = 0; offset < byteCharacters.length; offset += sliceSize) {
            var slice = byteCharacters.slice(offset, offset + sliceSize);
            var byteNumbers = new Array(slice.length);
            for (var i = 0; i < slice.length; i++) {
                byteNumbers[i] = slice.charCodeAt(i);
            }
            var byteArray = new Uint8Array(byteNumbers);
            byteArrays.push(byteArray);
        }
        var blob = new Blob(byteArrays, {
            type: contentType
        });
        return blob;
    }

    function exportReport() {
        // So that we know export was started
        console.log("Starting export...");

        // Define IDs of the charts we want to include in the report
        var ids = ["chartdiv", "chart1div", "chart2div", "chartdiv3", "chartdiv4", "chartdiv5", "chartdiv6", "chartdiv7", "chartdiv8","chartdiv9"];
        console.log("ID " + ids);

        // Collect actual chart objects out of the AmCharts.charts array
        var charts = {},
            charts_remaining = ids.length;
        // for (var i = 0; i < ids.length; i++) {
        //     for (var x = 0; x < AmCharts.charts.length; x++) {
        //         if (AmCharts.charts[x].div.id == ids[i])
        //             charts[ids[i]] = AmCharts.charts[x];
        //     }
        // }
        for (var i = 0; i < ids.length; i++) {
            for (var x = 0; x < AmCharts.charts.length; x++) {
                var chartInstance = AmCharts.charts[x];
                if (chartInstance && chartInstance.div && chartInstance.div.id === ids[i]) {
                    charts[ids[i]] = chartInstance;
                }
            }
        }

        var gid = "<?= $this->uri->segment(3); ?>";

        var link = '<?= site_url("MarriedPDF/married/"); ?>' + gid;
        // Trigger export of each chart

        var imageNumberKey = 1;

        for (var x in charts) {
            if (charts.hasOwnProperty(x)) {
                var chart = charts[x]; //console.log(chart);
                chart["export"].capture({}, function() {

                    var gid = "<?= base64_decode($this->uri->segment(3)); ?>";

                    this.toPNG({}, function(base64) {
                        var block = base64.split(";");
                        // Get the content type
                        var contentType = block[0].split(":")[1]; // In this case "image/gif"
                        // get the real base64 content of the file
                        var realData = block[1].split(",")[1]; // In this case "iVBORw0KGg...."

                        // Convert to blob
                        var blob = b64toBlob(realData, contentType);

                        // Create a FormData and append the file
                        var fd = new FormData();
                        fd.append("image", blob);
                        fd.append("id", gid);
                        fd.append("number", imageNumberKey);

                        $.ajax({
                            url: '<?= site_url("MarriedPDF/makeDirectry/"); ?>',
                            data: fd,
                            type: "POST",
                            contentType: false,
                            processData: false,
                            cache: false,
                            dataType: "json",
                            error: function(err) {
                                console.error(err);
                            },
                            success: function(data) {
                                console.log(data);
                            },
                            complete: function() {
                                charts_remaining--;
                                if (charts_remaining == 0) {
                                    console.log("Ok Report");
                                    window.location.replace(link);
                                }
                            }
                        });
                        imageNumberKey++;
                    });
                });
            }
        }
    }
    setTimeout(function() {
        exportReport();
    }, 1000);
</script>