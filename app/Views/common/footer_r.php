<footer class="main-footer">
<div class="copyright">© <?=esc(cfg('brand.org_copyright'))?>. All rights Reserved.</div>
          <div class="btm-address"><?=esc(cfg('contact.address'))?>
            <br>
            <a href="mailto:<?=esc(cfg('contact.email'))?>"><?=esc(cfg('contact.email'))?></a> | 
          <a href="#"><?=esc(cfg('contact.phone'))?></a>
          </div>
          
            
          
          <div class="social-icons">
            <?php if (cfg('social.facebook') !== ''): ?><a href="<?=esc(cfg('social.facebook'))?>" class="facebook" target="_blank"><i class="fab fa-facebook" aria-hidden="true"></i></a><?php endif; ?>
            <?php if (cfg('social.twitter') !== ''): ?><a href="<?=esc(cfg('social.twitter'))?>" class="twitter" target="_blank"><i class="fab fa-twitter" aria-hidden="true"></i></a><?php endif; ?>
            <a href="#" class="google-plus"><i class="fab fa-google-plus" aria-hidden="true"></i></a>
            <?php if (cfg('social.youtube') !== ''): ?><a href="<?=esc(cfg('social.youtube'))?>" class="youtube-play"><i class="fab fa-youtube" aria-hidden="true"></i></a><?php endif; ?>
            <?php if (cfg('social.linkedin') !== ''): ?><a href="<?=esc(cfg('social.linkedin'))?>" class="linkedin"><i class="fab fa-linkedin" aria-hidden="true"></i></a><?php endif; ?>
            <?php if (cfg('social.instagram') !== ''): ?><a href="<?=esc(cfg('social.instagram'))?>" class="instagram" target="_blank"><i class="fab fa-instagram" aria-hidden="true"></i></a><?php endif; ?>
          </div>
          <?php if (cfg('footer.developed_by') !== ''): ?><div class="copyright">Developed by <a href="<?=esc(cfg('footer.developed_by_url'))?>" target="_blank"><?=esc(cfg('footer.developed_by'))?></a></div><?php endif; ?>
</footer>

<aside class="control-sidebar control-sidebar-dark">

</aside>

</div>

<style>
.select2-container .select2-selection--single {
    height: 38px !important;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 36px !important;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px !important;
    top: 1px !important;
}
</style>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
        $('select').select2({
            width: '100%'
        });
    });
</script>

<!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/html-to-image"></script>


<!-- jQuery -->
<!--<script src="<?php echo site_url(); ?>theme/plugins/jquery/jquery.min.js"></script>-->
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="<?php echo site_url(); ?>theme/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>


<!-- ChartJS -->
<script src="<?php echo site_url(); ?>theme/plugins/chart.js/Chart.min.js"></script>

<!-- Sparkline -->
<script src="<?php echo site_url(); ?>theme/plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<!--script src="<?php //echo site_url(); ?>theme/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="<?php //echo site_url(); ?>theme/plugins/jqvmap/maps/jquery.vmap.usa.js"></script-->
<!-- jQuery Knob Chart -->
<!--script src="<?php //echo site_url(); ?>theme/plugins/jquery-knob/jquery.knob.min.js"></script-->
<!-- daterangepicker -->
<script src="<?php echo site_url(); ?>theme/plugins/moment/moment.min.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?php echo site_url(); ?>theme/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="<?php echo site_url(); ?>theme/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="<?php echo site_url(); ?>theme/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo site_url(); ?>theme/dist/js/adminlte.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="<?php echo site_url(); ?>theme/dist/js/demo.js"></script>
<script src="<?php echo site_url(); ?>theme/dist/js/apexcharts.js"></script>

<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<!--script src="<?php //echo site_url(); ?>theme/dist/js/pages/dashboard.js"></script-->

<!--Form wizard -->
<script src="<?php echo site_url(); ?>theme/dist/js/jquery.smartWizard.min.js" type="text/javascript"></script>
<script src="<?php echo site_url(); ?>theme/dist/js/demoFormWizard.js" type="text/javascript"></script>
<script src="<?php echo site_url(); ?>theme/dist/js/xlsx.min.js" type="text/javascript"></script>
<script src="<?php echo site_url(); ?>theme/plugins/toastr/toastr.min.js"></script>


<script src="<?php echo site_url(); ?>theme/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/jszip/jszip.min.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/datatables-buttons/js/buttons.html5.min.js"></script>

<script src="<?php echo site_url(); ?>theme/plugins/datatables-buttons/js/buttons.print.min.js"></script>
 

<script src="<?php echo site_url(); ?>theme/plugins/pdfmake/pdfmake.min.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/pdfmake/vfs_fonts.js"></script>


 
<script>
/*https://apexcharts.com/javascript-chart-demos/bar-charts/*/
$(document).ready(function(){
    // $('.dropify').dropify();
    
    //   $('#TenderstableReport1').DataTable({
//          "buttons": ["excel"],
//         lengthMenu: [
//             [50, 100, 150, -1],
//             [50, 100, 150,'All'],
//         ],
//           "order": [[2, 'asc']],
//             "scrollX": true,
//         "responsive": true, "lengthChange": true, "autoWidth": true,
     
//     }).buttons().container().appendTo('#TenderstableReport1_wrapper .col-md-6:eq(0)');
//     $('#TenderstableReport1').DataTable({
//     paging: true,
//     searching: true,
//     ordering: true,
//     lengthChange: true,
//     pageLength: 10,
//     scrollX: true,
//     dom: 'Bfrtip',
//     lengthMenu: [
//             [50, 100, 150, -1],
//             [50, 100, 150,'All'],
//         ],
//           "order": [[2, 'asc']],
//       buttons: [
//          'excel',
//       ]
//   });
$(document).ready(function(){
  $('#TenderstableReport1').DataTable({
    paging: true,
    searching: true,
    ordering: true,
    scrollX: true,
    autoWidth: true,
    lengthChange: true,
    pageLength: 50,
    order: [[6, 'desc']],
    dom: '<"top"lfB>rt<"bottom"ip><"clear">',
    lengthMenu: [
      [50, 100, 150, 500, -1],
      [50, 100, 150, 500, "All"]
    ],
    buttons: ['excel']
  });
});

  
});

$('#divisions').change(function(){

var divsion_id = $('#divisions').val();



if(divsion_id != '')
{
    $.ajax({
        url:"<?php echo base_url('/getDistrict') ?>/"+divsion_id,
        method:"GET",
        dataType:"JSON",
        success:function(data)
        {
            console.log(data);
            var html = '<option value="">Select District</option>';

            for(var count = 0; count < data.length; count++)
            {

                html += '<option value="'+data[count].district_id+'">'+data[count].district_name+'</option>';

            }

            $('#districts').html(html).trigger('change');
        }
    });
}
else
{
    $('#districts').val('').trigger('change');
}

});




<?php if(!empty($contractorcnt2) && !empty($jsonDistricts)) { ?>
 var contractorsbyDist = {
          series: [{
          name: 'Contractors',
          data: <?=$contractorcnt2;?>
        }],
          chart: {
          type: 'bar',
          
          stacked: true,
           toolbar: {
      show: true
    }
        },
        plotOptions: {
          bar: {
            horizontal: true,
            dataLabels: {
              total: {
                enabled: true,
                offsetX: 0,
                style: {
                  fontSize: '13px',
                  fontWeight: 900
                }
              }
            }
          },
        },
        stroke: {
          width: 0,
          colors: ['#fff']
        },
       /* title: {
          text: 'Contractors'
        },*/
        xaxis: {
          categories: <?=$jsonDistricts?>,
          labels: {
            formatter: function (val) {
              return val
            }
          }
        },
        yaxis: {
          title: {
            text: undefined
          },
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val
            }
          }
        },
        fill: {
          opacity: 1
        },
        legend: {
          position: 'top',
          horizontalAlign: 'left',
          offsetX: 40
        }
        };

        var contractorsbyDist = new ApexCharts(document.querySelector("#contractorsbyDist"), contractorsbyDist);
        contractorsbyDist.render();
        
 <?php } ?>       
 <?php if(!empty($tendercnt) && !empty($jsonDistricts1)){ ?>
        // Tenders count by district 
        var tenderscountbydistrict = {
          series: [{
          name: 'Tenders',
          data: <?=$tendercnt;?>
        }],
          chart: {
          type: 'bar',
          
          stacked: true,
           toolbar: {
      show: true
    }
        },
        plotOptions: {
          bar: {
            horizontal: true,
            dataLabels: {
              total: {
                enabled: true,
                offsetX: 0,
                style: {
                  fontSize: '13px',
                  fontWeight: 900
                }
              }
            }
          },
        },
        stroke: {
          width: 0,
          colors: ['#fff']
        },
        /*title: {
          text: 'Tenders'
        },*/
        xaxis: {
          categories: <?=$jsonDistricts1?>,
          labels: {
            formatter: function (val) {
              return val
            }
          }
        },
        yaxis: {
          title: {
            text: undefined
          },
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val
            }
          }
        },
        fill: {
          opacity: 1
        },
        legend: {
          position: 'top',
          horizontalAlign: 'left',
          offsetX: 40
        }
        };

        var tenderscountbydistrict = new ApexCharts(document.querySelector("#tenderscountbydistrict"), tenderscountbydistrict);
        tenderscountbydistrict.render();
        
     <?php } ?>   
        
      /* BOF - Dash board page reports http://etender.pixoustech.com/analyticsDashboard */
     <?php if (!empty($dashboardAnalytics) && isset($initiated, $submitted, $awarded, $AU, $INAU, $Acontractors, $INAcontractors, $AGO, $INAGO)): ?>
        if (document.querySelector("#tenderchart")) {
          var tenderoptions = { // polar
            series: [<?=$initiated?>, <?=$submitted?>,<?=$awarded?>],
            labels: ['Initiated', 'Submitted','Awarded'],
            chart: {
            type: 'polarArea',
          },
          stroke: {
            colors: ['#fff']
          },
          fill: {
            opacity: 0.9
          },
         
          responsive: [{
            breakpoint: 480,
            options: {
              chart: {
                width: 200
              },
              legend: {
                position: 'bottom'
              }
            }
          }]
          };

          var tenderchart = new ApexCharts(document.querySelector("#tenderchart"), tenderoptions);
          tenderchart.render();
        }
        
        if (document.querySelector("#tenderchart1")) {
          var tenderoptions1 = {
            series: [<?=$AU;?>, <?=$INAU;?>],
            labels: ['Active', 'Inactive'],
            chart: {
              type: 'polarArea',
              height: 350
            },
            stroke: {
              colors: ['#eee']
            },
            fill: {
              opacity: 0.9
            },
            dataLabels: {
              enabled: true,
              style: {
                fontSize: '14px',
                fontWeight: 'bold',
                colors: ['#000']
              },
              formatter: function (val, opts) {
                return opts.w.config.series[opts.seriesIndex]; // show actual count
              }
            },
            legend: {
              position: 'right'
            },
            responsive: [{
              breakpoint: 480,
              options: {
                chart: {
                  width: 200
                },
                legend: {
                  position: 'bottom'
                }
              }
            }]
          };

          var tenderchart1 = new ApexCharts(document.querySelector("#tenderchart1"), tenderoptions1);
          tenderchart1.render();
        }
        
        if (document.querySelector("#donutchart")) {
          var donutoptions = { // donut
            series: [<?=$Acontractors?>,<?=$INAcontractors?>],
             labels: ['Active', 'Inactive'],
            chart: {
            type: 'donut',
          },
          dataLabels: {
            enabled: true,
            formatter: function (val, opts) {
              return opts.w.config.series[opts.seriesIndex];
            },
            style: {
              fontSize: '16px',
              colors: ['#fff']
            },
            dropShadow: {
              enabled: true,
              top: 0,
              left: 0,
              blur: 3,
              color: '#000',
              opacity: 1
            },
          },
           fill: {
            colors: ['#F44336', '#E91E63']
          },
          responsive: [{
            breakpoint: 480,
            options: {
              chart: {
                width: 200
              },
              legend: {
                position: 'bottom'
              }
            }
          }]
          };

          var donutchart = new ApexCharts(document.querySelector("#donutchart"), donutoptions);
          donutchart.render();
        }
        
        if (document.querySelector("#donutchart1")) {
          var donutoptions1 = { // donut
            series: [<?=$AGO;?>, <?=$INAGO;?>],
             labels: ['Active', 'Inactive'],
            chart: {
            type: 'donut',
          },
          fill: {
            colors: ['#28a745','#007bff']
          },
          responsive: [{
            breakpoint: 480,
            options: {
              chart: {
                width: 200
              },
              legend: {
                position: 'bottom'
              }
            }
          }]
          };

          var donutchart1 = new ApexCharts(document.querySelector("#donutchart1"), donutoptions1);
          donutchart1.render();
        }
     <?php endif; ?>
     /* EOF - Dash board page reports http://etender.pixoustech.com/analyticsDashboard */    
        
       
       
       
       /* BOF GO analytics chart*/
    <?php    if(!empty($activeGocnt) && !empty($inactiveGocnt)): ?>
        var goanalytics = { // donut
          series: [<?=$activeGocnt?>, <?=$inactiveGocnt?>],
           labels: ['Active', 'Inactive'],
          chart: {
          type: 'donut',
          height: 350
          
        },
         fill: {
  colors: ['#28a745', '#007bff']
},
        responsive: [{
          breakpoint: 480,
          options: {
            chart: {
              width: 200,
               height: 350
            },
            legend: {
              position: 'bottom'
            }
          }
        }]
        };

        var goanalytics = new ApexCharts(document.querySelector("#goanalytics"), goanalytics);
        goanalytics.render();
        
      <?php endif ?>  
        //-----------------------
  <?php if(!empty($departments) && !empty($yearGrp)) { ?>
        var gobydepartment = {
          series: <?=$departments?>/*[{
          name: 'PRODUCT A',
          data: [44, 55, 41, 67, 22, 43]
        }, {
          name: 'PRODUCT B',
          data: [13, 23, 20, 8, 13, 27]
        }, {
          name: 'PRODUCT C',
          data: [11, 17, 15, 15, 21, 14]
        }, {
          name: 'PRODUCT D',
          data: [21, 7, 25, 13, 22, 8]
        }],*/,
          chart: {
          type: 'bar',
          height: 350,
          stacked: true,
          toolbar: {
            show: true
          },
          zoom: {
            enabled: false
          }
        },
        responsive: [{
          breakpoint: 480,
          options: {
            legend: {
              position: 'bottom',
              offsetX: -10,
              offsetY: 0
            }
          }
        }],
        plotOptions: {
          bar: {
            horizontal: false,
            borderRadius: 10,
            dataLabels: {
              total: {
                enabled: true,
                style: {
                  fontSize: '13px',
                  fontWeight: 900
                }
              }
            }
          },
        },
        xaxis: {
          type: 'year',
          /*categories: ['01/01/2011 GMT', '01/02/2011 GMT', '01/03/2011 GMT', '01/04/2011 GMT',
            '01/05/2011 GMT', '01/06/2011 GMT'
          ]*/
          categories: <?=$yearGrp;?>,
        },
        legend: {
          position: 'right',
          offsetY: 40
        },
        fill: {
          opacity: 1
        }
        };
        

        if (document.querySelector("#gobydepartment")) {
          var gobydepartment = new ApexCharts(document.querySelector("#gobydepartment"), gobydepartment);
          gobydepartment.render();
        }
      
      //----------------------------
       <?php } ?> 
        
       /* EOF goAnalytics */ 
        
      
        
      /*  var url = 'http://my-json-server.typicode.com/apexcharts/apexcharts.js/yearly';

$.getJSON(url, function(response) {
  chart.updateSeries([{
    name: 'Sales',
    data: response
  }])
});
     */  
     /* applied and eligible */
     
     var contractorappliedeeliglbe = {
          series: [{
          labels : "Eligble",      
          data: [44, 55, 41, 64, 22, 43, 21]
        }, {
            labels : "Applied",
          data: [53, 32, 33, 52, 13, 44, 32]
        }],
          chart: {
          type: 'bar',
          height: 430
        },
        plotOptions: {
          bar: {
            horizontal: true,
            dataLabels: {
              position: 'top',
            },
          }
        },
        dataLabels: {
          enabled: true,
          offsetX: -6,
          style: {
            fontSize: '12px',
            colors: ['#fff']
          }
        },
        stroke: {
          show: true,
          width: 1,
          colors: ['#fff']
        },
        tooltip: {
          shared: true,
          intersect: false
        },
        xaxis: {
          categories: [2001, 2002, 2003, 2004, 2005, 2006, 2007],
        },
        };

        if (document.querySelector("#contractorappliedeeliglbe")) {
          var contractorappliedeeliglbe = new ApexCharts(document.querySelector("#contractorappliedeeliglbe"), contractorappliedeeliglbe);
          contractorappliedeeliglbe.render();
        }
       //----------------------
       
       
        <?php if(!empty($departmentsChart) && !empty($yearGrp)) { ?>
       var goAnalyticsGroupbar = {
          /*series: [{
          data: [44, 55, 41, 64, 22, 43, 21]
        }, {
          data: [53, 32, 33, 52, 13, 44, 32]
        }],*/
        series : <?=$departmentsChart?>,
          chart: {
          type: 'bar',
          stacked: true,
          height: 430,
           toolbar: {
      show: true
    },
        },
       
        plotOptions: {
          bar: {
            horizontal: true,
            dataLabels: {
              position: 'top',
            },
          }
        },
        dataLabels: {
          enabled: true,
          offsetX: -6,
          style: {
            fontSize: '12px',
            colors: ['#fff']
          }
        },
        stroke: {
          show: true,
          width: 1,
          colors: ['#fff']
        },
        tooltip: {
          shared: true,
          intersect: false,
          y: {
            formatter: function (val) {
            //  return (val/10000000) + " Cr"
              return val 
            }
          }
        },
       
        xaxis: {
          categories: <?=$yearGrp;?>,
          labels: {
            formatter: function (val) {
             // return (val/10000000) + " Cr"
             return val
            }
          }
        },
        };

        if (document.querySelector("#goAnalyticsGroupbar")) {
          var goAnalyticsGroupbar = new ApexCharts(document.querySelector("#goAnalyticsGroupbar"), goAnalyticsGroupbar);
          goAnalyticsGroupbar.render();
        }

      /*  var options6 = {
  chart: {
      height: 350,
      type: 'bar',
      stacked: true,
  },
  dataLabels: {
      enabled: false
  },
  series: [],
  title: {
      text: 'Ajax Example',
  },
  noData: {
    text: 'Loading...'
  }
}*/

/*var goAnalyticsGroupbar = new ApexCharts(document.querySelector("#goAnalyticsGroupbar"), options6);
        goAnalyticsGroupbar.render();*/

       // var url = 'https://my-json-server.typicode.com/apexcharts/apexcharts.js/yearly';

/*$.getJSON(url, function(response) {
  goAnalyticsGroupbar.updateSeries([{
    name: 'Sales',
    data: response
  }])
});
*/
      
 <?php } ?>
 
 <?php if(!empty($gocntBydepartmentlabels) && !empty($gocntBydepartmentdata)) { ?>
 // GO count by department
 var gocntbydepartmentoptions = {
         labels: <?=$gocntBydepartmentlabels?>,
          series:<?=$gocntBydepartmentdata?>,
         //gocntBydepartment
        
          chart: {
          type: 'polarArea',
          height : 300,
        },
        stroke: {
          colors: ['#fff']
        },
        fill: {
          opacity: 0.8
        },
        responsive: [{
          breakpoint: 480,
          options: {
            chart: {
              width: 200
            },
            legend: {
              position: 'bottom'
            }
          }
        }]
        };

        if (document.querySelector("#gocntbydepartmentoptions")) {
          var gocntbydepartmentoptions = new ApexCharts(document.querySelector("#gocntbydepartmentoptions"), gocntbydepartmentoptions);
          gocntbydepartmentoptions.render();
        }
        <?php } ?>
        
        <?php if(!empty($gocntByworktypelabels) && !empty($gocntByworktypedata)) { ?>
 // GO count by department
 var gocntbyworktypeoptions = {
         labels: <?=$gocntByworktypelabels?>,
          series:<?=$gocntByworktypedata?>,
         //gocntBydepartment
        
          chart: {
          type: 'polarArea',
          height : 300,
        },
        stroke: {
          colors: ['#fff']
        },
        fill: {
          opacity: 0.8
        },
        responsive: [{
          breakpoint: 480,
          options: {
            chart: {
              width: 200
            },
            legend: {
              position: 'bottom'
            }
          }
        }]
        };

        if (document.querySelector("#gocntbyworktypeoptions")) {
          var gocntbyworktypeoptions = new ApexCharts(document.querySelector("#gocntbyworktypeoptions"), gocntbyworktypeoptions);
          gocntbyworktypeoptions.render();
        }
        <?php } ?>
        
        
        
        <?php if(!empty($gocntBysubworktypelabels) && !empty($gocntBysubworktypedata)) { ?>
 // GO count by department
 var gocntbysubworktypeoptions = {
         labels: <?=$gocntBysubworktypelabels?>,
          series:<?=$gocntBysubworktypedata?>,
         //gocntBydepartment
        
          chart: {
          type: 'polarArea',
          height : 300,
        },
        stroke: {
          colors: ['#fff']
        },
        fill: {
          opacity: 0.8
        },
        responsive: [{
          breakpoint: 480,
          options: {
            chart: {
              width: 200
            },
            legend: {
              position: 'bottom'
            }
          }
        }]
        };

        if (document.querySelector("#gocntbysubworktypeoptions")) {
          var gocntbysubworktypeoptions = new ApexCharts(document.querySelector("#gocntbysubworktypeoptions"), gocntbysubworktypeoptions);
          gocntbysubworktypeoptions.render();
        }
        <?php } ?>
        
        
        
        
        /* BOQ Module JS */
        
        <?php if(!empty($jsonDistricts1) && !empty($countOftendersBydistrict)){ ?>
    /* tenders count by district and year */
    var tendercountbydistrictandyear = {
        series: <?=$countOftendersBydistrict;?>,
        chart: {
          type: 'bar',
          stacked: true,
        },
        plotOptions: {
          bar: {
            horizontal: true,
            dataLabels: {
              total: {
                enabled: true,
                offsetX: 0,
                style: {
                  fontSize: '13px',
                  fontWeight: 900
                }
              }
            }
          },
        },
        stroke: {
          width: 1,
          colors: ['#fff']
        },
        xaxis: {
          categories: <?=$jsonDistricts1?>,
          labels: {
            formatter: function (val) {
              return val;
            }
          }
        },
        yaxis: {
          title: {
            text: undefined
          },
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val;
            }
          }
        },
        fill: {
          opacity: 1
        },
        legend: {
          position: 'top',
          horizontalAlign: 'left',
          offsetX: 40
        }
        };

        if (document.querySelector("#tendercountbydistrictandyear")) {
          var tendercountbydistrictandyear = new ApexCharts(document.querySelector("#tendercountbydistrictandyear"), tendercountbydistrictandyear);
          tendercountbydistrictandyear.render();
        }
        <?php } ?>
        
        
         <?php if(!empty($jsonDistricts1) && !empty($sumOftendersamountBydistrict)){ ?>
    /* tenders count by district and year */
    var tenderamountbydistrictandyear = {
          series : <?=$sumOftendersamountBydistrict?>,
          
          chart: {
          type: 'bar',
         // height: 350,
          stacked: true,
        },
        plotOptions: {
          bar: {
            horizontal: true,
            dataLabels: {
              total: {
                enabled: true,
                offsetX: 0,
                style: {
                  fontSize: '13px',
                  fontWeight: 900
                }
              }
            }
          },
        },
        stroke: {
          width: 1,
          colors: ['#fff']
        },
        /*title: {
          text: 'Fiction Books Sales'
        },*/
        xaxis: {
         // categories: [2008, 2009, 2010, 2011, 2012, 2013, 2014],
          categories: <?=$jsonDistricts1?>,
          labels: {
            formatter: function (val) {
             // return val + "K"
              return val
            }
          }
        },
        yaxis: {
          title: {
            text: undefined
          },
        },
        tooltip: {
          y: {
            formatter: function (val) {
              //return val + "K"
              return val
            }
          }
        },
        fill: {
          opacity: 1
        },
        legend: {
          position: 'top',
          horizontalAlign: 'left',
          offsetX: 40
        }
        };

        if (document.querySelector("#tenderamountbydistrictandyear")) {
          var tenderamountbydistrictandyear = new ApexCharts(document.querySelector("#tenderamountbydistrictandyear"), tenderamountbydistrictandyear);
          tenderamountbydistrictandyear.render();
        }
        <?php } ?>
        
        if (document.querySelector("#optionsAjax")) {
          var optionsAjaxConfig = {
            chart: {
                height: 350,
                type: 'bar',
                 toolbar: {
                show: true
              }
            },
            dataLabels: {
                enabled: false
            },
            series: [],
            title: {
                text: 'Contractors',
            },
            noData: {
              text: 'No data found'
            }
          };

          var optionsAjax = new ApexCharts(
            document.querySelector("#optionsAjax"),
            optionsAjaxConfig
          );

          optionsAjax.render();
        }
    var url = 'https://my-json-server.typicode.com/apexcharts/apexcharts.js/yearly';

$.getJSON(url, function(response) {
  optionsAjax.updateSeries([{
    name: 'Sales',
    data: response
  }])
});



//  <?php if($jsonDistrictsContractor && $countOfcontractorsBydistrict){ ?>
//     /* tenders count by district and year */
//     var ContractorcountbydistrictandyearOptions = {
//       series: <?=$countOfcontractorsBydistrict;?>,
//       //  series: [],
//         /* title: {
//       text: 'Contractors By districts',
//   },*/
//   noData: {
//     text: 'No data found'
//   },
        
//           chart: {
//   type: 'bar',
//   height: 1000, // 🔺 Increase this value as needed (e.g., 1000 for many rows)
//   stacked: true,
//   toolbar: {
//     show: false
//   }
// },
//         plotOptions: {
//           bar: {
//             horizontal: true,
//             dataLabels: {
//               total: {
//                 enabled: true,
//                 offsetX: 0,
//                 style: {
//                   fontSize: '13px',
//                   fontWeight: 900
//                 }
//               }
//             }
//           },
//         },
//         stroke: {
//           width: 1,
//           colors: ['#fff']
//         },
//         /*title: {
//           text: 'Fiction Books Sales'
//         },*/
//         xaxis: {
//          // categories: [2008, 2009, 2010, 2011, 2012, 2013, 2014],
//           categories: <?=$jsonDistricts1?>,
//           labels: {
//             formatter: function (val) {
//              // return val + "K"
//               return val
//             }
//           }
//         },
//         yaxis: {
//           title: {
//             text: undefined
//           },
//         },
//         tooltip: {
//           y: {
//             formatter: function (val) {
//               //return val + "K"
//               return val
//             }
//           }
//         },
//         fill: {
//           opacity: 1
//         },
//         legend: {
//           position: 'top',
//           horizontalAlign: 'left',
//           offsetX: 40
//         }
//         };

//         var Contractorcountbydistrictandyear = new ApexCharts(document.querySelector("#Contractorcountbydistrictandyear"), ContractorcountbydistrictandyearOptions);
//         Contractorcountbydistrictandyear.render();
//         <?php } ?>
  
  
  
  <?php if(!empty($jsonDistrictsContractor) && !empty($countOfcontractorsBydistrict) && !empty($jsonDistricts1)){ ?>
  if (document.querySelector("#Contractorcountbydistrictandyear")) {
    var seriesData = <?=$countOfcontractorsBydistrict;?>;
    var categoriesData = <?=$jsonDistricts1?>;

    // Check if there's any non-zero value in the series
    var hasValidData = seriesData.length > 0 && seriesData.some(s => s.data && s.data.length > 0 && s.data.some(val => val > 0));

    if (!hasValidData) {
      document.querySelector("#Contractorcountbydistrictandyear").innerHTML = '<div style="text-align:center; padding: 20px; font-size: 16px;">No data found</div>';
    } else {
      var ContractorcountbydistrictandyearOptions = {
        series: seriesData,
        chart: {
          type: 'bar',
          height: 1000,
          stacked: true,
          toolbar: {
            show: false
          }
        },
        noData: {
          text: 'No data found'
        },
        plotOptions: {
          bar: {
            horizontal: true,
            dataLabels: {
              total: {
                enabled: true,
                offsetX: 0,
                style: {
                  fontSize: '13px',
                  fontWeight: 900
                }
              }
            }
          },
        },
        stroke: {
          width: 1,
          colors: ['#fff']
        },
        xaxis: {
          categories: categoriesData,
          labels: {
            formatter: function (val) {
              return val;
            }
          }
        },
        yaxis: {
          title: {
            text: undefined
          },
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val;
            }
          }
        },
        fill: {
          opacity: 1
        },
        legend: {
          position: 'top',
          horizontalAlign: 'left',
          offsetX: 40
        }
      };

      var Contractorcountbydistrictandyear = new ApexCharts(document.querySelector("#Contractorcountbydistrictandyear"), ContractorcountbydistrictandyearOptions);
      Contractorcountbydistrictandyear.render();
    }
  }
<?php } ?>
      
        
        /* contractros by divisions*/
        
<?php if(!empty($jsonDivisionsContractors) && !empty($countOfcontractorsBydivision)){ ?>
if (document.querySelector("#Contractorcountbydivisionsandyear")) {
  var seriesData = <?=$countOfcontractorsBydivision;?>;
  var categoriesData = <?=$jsonDivisionsContractors?>;

  if (seriesData.length === 0 || seriesData.every(s => !s.data || s.data.length === 0)) {
    document.querySelector("#Contractorcountbydivisionsandyear").innerHTML = '<div style="text-align:center; padding:20px; font-size:16px;">No data found</div>';
  } else {
    var ContractorcountbydivisionsandyearOptions = {
      series: seriesData,
      chart: {
        type: 'bar',
        stacked: true,
        toolbar: {
          show: true,
          tools: {
            download: false,
            selection: true,
            zoom: true,
            zoomin: true,
            zoomout: true,
            pan: true,
            reset: true,
          }
        }
      },
      plotOptions: {
        bar: {
          horizontal: true,
          dataLabels: {
            total: {
              enabled: true,
              offsetX: 0,
              style: {
                fontSize: '13px',
                fontWeight: 900
              }
            }
          }
        }
      },
      stroke: {
        width: 1,
        colors: ['#fff']
      },
      xaxis: {
        categories: categoriesData,
        labels: {
          formatter: function (val) {
            return val;
          }
        }
      },
      yaxis: {
        title: {
          text: undefined
        }
      },
      tooltip: {
        y: {
          formatter: function (val) {
            return val;
          }
        }
      },
      fill: {
        opacity: 1
      },
      legend: {
        position: 'top',
        horizontalAlign: 'left',
        offsetX: 40
      }
    };

    var Contractorcountbydivisionsandyear = new ApexCharts(document.querySelector("#Contractorcountbydivisionsandyear"), ContractorcountbydivisionsandyearOptions);
    Contractorcountbydivisionsandyear.render();
  }
}
<?php } ?>

    
 
 
</script>
</body>
</html>