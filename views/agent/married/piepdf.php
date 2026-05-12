
<style type="text/css">
.loader2{
  position : fixed;
left : 0px;
top : 0px;
right : 0px;
bottom : 0px;
width : 100%;
height : 100%;
background-color : rgba(255, 255, 255, 1);
z-index : 9999;
background-image : url("../../assets/img/loading.gif");
background-repeat : no-repeat;
background-position-x : 50%;
background-position-y :50%;
}
</style>

<script type="text/javascript" src="<?= base_url("assets/js/jquery-3.3.1.js"); ?>"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts/3.21.14/amcharts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts/3.21.14/gauge.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts/3.21.14/xy.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts/3.21.14/serial.js"></script>
<script src="https://www.amcharts.com/lib/3/pie.js"></script>
<script src="https://www.amcharts.com/lib/3/plugins/animate/animate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts/3.21.14/plugins/export/export.js"></script>

        <div class="loader2" style="display: block;"></div>
		<div class="container">
			<br/>
			<div id="chartdiv" class="chartdiv"></div>
			<br/>
			<div id="chart1div" class="chartdiv"></div>
			<br/>
			<div id="chart2div" class="chartdiv"></div>
		</div>
	</body>
</html>

<script>
$(document).ready(function(){

    var chartData = [
  [{
    "answer": "Yes",
    "value": 35109,
    "color": "#00bdae"
  }, {
    "answer": "No",
    "value": 32010,
    "color": "#357cd2"
  }, {
    "answer": "I don't know",
    "value": 5110,
    "color": "#736dba"
  }],
  [{
    "answer": "Yes",
    "value": 32111,
    "color": "#00bdae"
  }, {
    "answer": "No",
    "value": 36116,
    "color": "#357cd2"
  }, {
    "answer": "I don't know",
    "value": 2090,
    "color": "#736dba"
  }],
  [{
    "answer": "Yes",
    "value": 24995,
    "color": "#00bdae"
  }, {
    "answer": "No",
    "value": 48109,
    "color": "#357cd2"
  }, {
    "answer": "I don't know",
    "value": 6110,
    "color": "#736dba"
  }],
  [{
    "answer": "Yes",
    "value": 41561,
    "color": "#00bdae"
  }, {
    "answer": "No",
    "value": 32222,
    "color": "#357cd2"
  }, {
    "answer": "I don't know",
    "value": 6055,
    "color": "#736dba"
  }],
  [{
    "answer": "Yes",
    "value": 45695,
    "color": "#00bdae"
  }, {
    "answer": "No",
    "value": 26843,
    "color": "#357cd2"
  }, {
    "answer": "I don't know",
    "value": 4400,
    "color": "#736dba"
  }]
];

var chart = AmCharts.makeChart("chartdiv", {
  "type": "pie",
  "startDuration": 0,
  "theme": "none",
  "balloon":{
    "adjustBorderColor":false,
    "color":"#FFFFFF"
  },
  "addClassNames": true,
  "innerRadius": "30%",
  "pullOutRadius": 0,
  "autoMargins": false,
  "marginTop": 0,
  "marginBottom": 0,
  "marginLeft": 0,
  "marginRight": 0,
  "color": "#357cd2",
  "fontSize":16,
  "outlineThickness":2,
  "outlineAlpha":1,
  "dataProvider": chartData[0],
  "valueField": "value",
  "titleField": "answer",
  "colorField": "color",
    "listeners": [ {
    "event": "init",
    "method": function( e ) {
      var chart = e.chart, current = 0;

      function getCurrentData() {
        var data = chartData[current];
        current++;
        if (current > (chartData.length - 1) )
          current = 0;
        return data;
      }

      function loop() {
        var data = getCurrentData();
        chart.animateData( data, {
          duration: 1000,
          complete: function() {
            setTimeout( loop, 2000 );
          }
        } );
      }

      loop();
    }
  } ]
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
        var blob = new Blob(byteArrays, {type: contentType});
        return blob;
    }

    function exportReport() {
        // So that we know export was started
        console.log("Starting export...");

        // Define IDs of the charts we want to include in the report
        var ids = ["chartdiv","chart1div", "chart2div"];
        console.log("ID "+ ids);

        // Collect actual chart objects out of the AmCharts.charts array
        var charts = {},
        charts_remaining = ids.length;
        for (var i = 0; i < ids.length; i++) {
            for (var x = 0; x < AmCharts.charts.length; x++) {
                if (AmCharts.charts[x].div.id == ids[i])
                charts[ids[i]] = AmCharts.charts[x];
            }
        }

        var gid =  "288";

        var link = '<?= site_url("MarriedPDF/married/"); ?>'+gid;
        // Trigger export of each chart

        var imageNumberKey = 1 ;

        for(var x in charts){
            if(charts.hasOwnProperty(x)){
                var chart = charts[x];     //console.log(chart);
                chart["export"].capture({}, function() {

                    var gid =  "<?= base64_decode($this->uri->segment(3)); ?>";

                    this.toPNG({}, function(base64) {
                        var block = base64.split(";");
                        // Get the content type
                        var contentType = block[0].split(":")[1];  // In this case "image/gif"
                        // get the real base64 content of the file
                        var realData = block[1].split(",")[1];// In this case "iVBORw0KGg...."

                        // Convert to blob
                        var blob = b64toBlob(realData, contentType);

                        // Create a FormData and append the file
                        var fd = new FormData();
                        fd.append("image", blob);
                        fd.append("id", gid);
                        fd.append("number", imageNumberKey);

                        $.ajax({
                            url             :   '<?= site_url("MarriedPDF/makeDirectry/"); ?>',
                            data            :   fd,
                            type            :   "POST",
                            contentType     :   false,
                            processData     :   false,
                            cache           :   false,
                            dataType        :   "json",
                            error           :   function(err){
                                console.error(err);
                            },
                            success         :   function(data){
                                console.log(data);
                            },
                            complete        :   function(){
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
    setTimeout(function(){ exportReport(); }, 1000);

</script>