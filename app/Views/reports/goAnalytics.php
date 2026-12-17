 <!--sidebar-->
 <?php echo view('common/sidebar'); 
 $db = db_connect();
 ?>

 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-5">
            <h1 class="m-0">GO Analytics</h1>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

  
    <!-- Main content -->
            <section class="content">
                    <div class="row">
                                 <div class="container-fluid">
                                    <div class="col-lg-12 col-xs-12">
                                        <div class="row">
                                          <?php $validation = \Config\Services::validation(); 
                                            if($validation->getErrors()){
                                                $v_errors = $validation->getErrors();
                                               foreach($v_errors as $v){ ?>
                                                    <div class='alert alert-danger mt-2'>
                                                      <?=$v;?> 
                                                   </div>
                                                   
                                              <?php }   }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                 
                                 <div class="row">
                                        <div class="col-md-12">
                                                <div class="card">
                                                        <div class="card-body"> 
                                                            <form action="<?= base_url('goAnalytics') ?>" method="get" id="golistFilter">
                                                                   <div class="row">    
                                                                       <div class="col-md-12" id="golist">
                                                                            <div class="row">
                                                                        <div class="col-md-4" >
                                                                                    <label>Department</label>
                                                                              <?=populateDropdownAnalytics('departments','department_id','department_name',"","",$_GET['departments'] ?? '');?>
                                                                            </div>
                                                                            
                                                                            <div class="col-md-4" >
                                                                              <label>GO Number</label>
                                                                            <?= populateDropdownAnalytics('govt_orders', 'govt_order_id', 'go_number', '', '', $_GET['govt_orders'] ?? '') ?>
                                                                        </div> 
                                                                        <div class="col-md-4" >
                                                                              <label>Minimum Amount</label>
                                                                            <!--<input type="number"   name="min_amount" class="form-control" id="min_amountmin_amount" >-->
                                                                            <input type="number" name="min_amount" class="form-control" value="<?= htmlspecialchars($_GET['min_amount'] ?? '') ?>">
                                                                        </div>  
                                                                        
                                                                        <div class="col-md-4" >
                                                                              <label>Maximum Amount</label>
                                                                            <!--<input type="number"   name="max_amount" class="form-control" id="max_amount" >-->
                                                                            <input type="number" name="max_amount" class="form-control" value="<?= htmlspecialchars($_GET['max_amount'] ?? '') ?>">
                                                                        </div> 
                                                                        
                                                                        <div class="col-md-4" >
                                                                              <label>GO Date From</label>
                                                                            <input type="date" name="dateFrom" class="form-control" id="dateFrom" value="<?= htmlspecialchars($_GET['dateFrom'] ?? ''); ?>">
                                                                        </div> 
                                                                        <div class="col-md-4" >
                                                                               <label>GO Date to</label>
                                                                            <input type="date" name="dateTo" class="form-control"   id="dateTo"  value="<?= htmlspecialchars($_GET['dateTo'] ?? ''); ?>">
                                                                        </div> 
                                                                        
                                                                        <div class="col-md-4" >
                                                                               <label>Notification Date</label>
                                                                            <input type="date"  name="notification_date" class="form-control" id="notification_date" value="<?= htmlspecialchars($_GET['notification_date'] ?? '') ?>">
                                                                        </div>
                                                                        
                                                                        <div class="col-md-4">
                                                                            <label>Package</label>
                                                                            <select name="package" id="package" class="form-control ajaxContractorChart">
                                                                                <option value="">Select Package</option>
                                                                            </select>
                                                                        </div>
                                                                        
                                                                        <div class="col-md-3 d-none" >
                                                                             <label>Output</label>
                                                                          <?=populateDropdown('output','id','outputType');?>
                                                                        </div> 
                                                                        <div class="col-md-2 d-none" >
                                                                             <label>Work Type</label>
                                                                          <?=populateDropdownwt('work_type','work_type_main_id','work_type_main','work_type_main_id',"",$_GET['work_type'] ?? '');?>
                                                                        </div> 
                                                                        <div class="col-md-3 d-none" >
                                                                             <label>Work Sub Type</label>
                                                                          <?=populateDropdownworktype('work_type','work_type_id','work_type_sub',"",$_GET['work_type'] ?? '');?>
                                                                        </div> 
                                                                        <!--<div class="col-md-12" ><br>-->
                                                                        <!--<button type="submit" class="btn btn-info btn-block btn-lg" name="filterContractors">Filter</button>-->
                                                                        <!--</div>-->
                                                                        <div class="row justify-content-center m-3">
                           <!-- Clear Button -->
                          <div class="col-auto">
    <button 
  type="submit" 
  name="clearFilters" 
  value="1" 
  class="btn btn-secondary px-5 py-3 rounded-pill shadow-sm fs-5"
>
  Clear
</button>
  </div>
  <!-- Filter Button -->
  <div class="col-auto">
    <button 
      type="submit" 
      id="filterButton" 
      class="btn btn-success px-5 py-3 rounded-pill shadow-sm fs-5" 
      name="filterContractors" 
      value="filter">
      Get
    </button>
  </div>
</div>
<!-- 🔁 Full-screen Spinner Overlay -->
<div id="spinnerOverlay" style="display: none;">
  <div style="
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
  ">
    <div class="spinner-border text-light" role="status" style="width: 4rem; height: 4rem;">
      <span class="visually-hidden">Loading...</span>
    </div>
  </div>
</div>

<?php if (!$hasGetRequest): ?>
<!-- Default info when no filter is applied -->
  <div class="alert text-center text-dark">Please click "Get" to view the GO analytics.</div>
                                                                    </div>
                                                                        </div>
                                                                    </div>
                                                            </form>    
                                                        </div>
                                                </div>
                                        </div>
                                </div>
<?php else: ?>
        <div class="col-md-12"><br>
        <div class="card card-success">
          <div class="card-header">
            <h3 class="card-title">Govt Orders count by department</h3>
            <div class="card-tools">
  <div class="dropdown">
    <button class="btn btn-tool dropdown-toggle" type="button" id="downloadMenudepart" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
      <i class="fa-solid fa-bars"></i>
    </button>
    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="downloadMenudepart">
      <a class="dropdown-item" href="#" onclick="downloaddepartChart('png')" style="color: black;">Download PNG</a>
      <a class="dropdown-item" href="#" onclick="downloaddepartChart('pdf')" style="color: black;">Download PDF</a>
    </div>
  </div>
</div>
          </div>
          <div class="card-body">
            <div id="gocntbydepartmentoptions22"></div>
            <?php
$dataString = $gocntBydepartmentdata; // "[53,16,15]"
$dataArray = json_decode($dataString, true);
$totalCount = array_sum($dataArray);
?>
<div id="total-count" style="margin-top: 10px; font-size: 18px; font-weight: bold; text-align: center;">
  Total: <?= $totalCount ?>
</div>

</div>

          </div>
        </div>
      </div>
      <div class="col-12">
    <div class="card">
        <div class="card-header">
            <h3 id="ContentUpdate" class="card-title">GO Analytics</h3> 
        </div>
        <div class="card-body">
            <table class="table table-head-fixed text-nowrap text-xs hover" id="goAnalytics">
                <thead>
                    <tr>
                        <th>Department</th>
                        <th>GO Details</th>
                        <th>GO Date</th>
                        <th>Division</th>
                        <th>AS Amount</th>
                        <th>RAS Amount</th>
                        <th>Total AS Amount</th>
                        <th>Package Name</th>
                        <th>No. of Works</th>
                        <th>Notification Date</th>
                        <th>Tender Period From</th>
                        <th>Tender Period To</th>
                        <th>Pre Bid Meeting Date</th>
                        <th>Pre Bid Meeting Invite Link</th>
                        <th>Last Date for Submission</th>
                        <th>Tender Opening Date</th>
                        <th>Tender Extension Date</th>
                    </tr>
                </thead>
                <tbody>
    <?php if (!empty($goorders) && is_array($goorders)): ?>
    <?php foreach ($goorders as $goo): ?>
        <tr>
            <td><?= $goo->department_name; ?></td>
            <td><?= $goo->go_number; ?></td>
            <td><?= $goo->go_date; ?></td>
            <td><?= $goo->division; ?></td>
            <td><?= $goo->go_amount ?></td>
            <td><?= $goo->go_revised_amount; ?></td>
            <td><?= $goo->go_final_amount; ?></td>
            <td><?= !empty($goo->package) ? 'Package ' . $goo->package : ''; ?></td>
            <td><?= $goo->work; ?></td>
            <td><?= $goo->tender_announcement_date; ?></td>
            <td><?= $goo->tender_available_from_date; ?></td>
            <td><?= $goo->tender_available_to_date; ?></td>
            <td><?= $goo->tender_pre_bid_meeting_date; ?></td>
            <td><?= $goo->tender_pre_bid_meeting_invite_link; ?></td>
            <td><?= $goo->tender_last_date_submission; ?></td>
            <td><?= $goo->tender_opening_date; ?></td>
            <td><?= $goo->extension_date; ?></td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr><td colspan="15">No data found.</td></tr>
<?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

                        </div>
                        
                    </div>
            </section>
  </div>
 <!-- ✅ DataTables Core CSS -->
<!--<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">-->
<!-- ✅ DataTables Buttons CSS -->
<!--<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">-->

<!-- ✅ jQuery -->
<!--<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>-->

<!-- ✅ DataTables Core JS -->
<!--<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>-->

<!-- ✅ DataTables Buttons JS -->
<!--<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>-->
<!--<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>-->
<!--<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>-->
<!--<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.colVis.min.js"></script>-->
<!--<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>-->
<!-- ✅ Dependencies for Excel/PDF Export -->
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script> <!-- Excel -->-->
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script> <!-- PDF -->-->
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>-->
<!--<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>-->
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>-->

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.colVis.min.js"></script>

<!-- Export dependencies -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<!-- ApexCharts -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<!-- html2canvas -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<!-- jsPDF (Missing in your code) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<style>
    div.dataTables_wrapper div.dataTables_length select {
    width: 50px;
    display: inline-block;
}
</style>
// <script type="text/javascript">
// $(document).ready(function() {
// var gocntbydepartmentoptions22 = {
//   labels: <?=$gocntBydepartmentlabels?>,
//   series: <?=$gocntBydepartmentdata?>,

//   chart: {
//     type: 'polarArea',
//     height: 300
//   },

//   dataLabels: {
//     enabled: true,
//     style: {
//       fontSize: '14px',
//       fontWeight: 'bold',
//       colors: ['#000']
//     },
//     formatter: function (val, opts) {
//       return Math.round(opts.w.config.series[opts.seriesIndex]);
//     }
//   },

//   stroke: {
//     colors: ['#fff']
//   },

//   fill: {
//     opacity: 0.8
//   },

//   legend: {
//     show: true,
//     position: 'right'
//   },

//   yaxis: {
//     labels: {
//       formatter: function (val) {
//         return Number.isInteger(val) ? val : '';
//       }
//     }
//   },

//   responsive: [{
//     breakpoint: 480,
//     options: {
//       chart: {
//         width: 200
//       },
//       legend: {
//         position: 'bottom'
//       }
//     }
//   }]
// };

// var chart = new ApexCharts(document.querySelector("#gocntbydepartmentoptions22"), gocntbydepartmentoptions22);
// chart.render();


// if ($.fn.DataTable.isDataTable('#goAnalytics')) {
//   $('#goAnalytics').DataTable().destroy(); // Destroy if already exists
// }

// $('#goAnalytics').DataTable({
//   dom: '<"top"lfB>rt<"bottom"ip><"clear">', // Custom layout with Buttons
//   buttons: [
//     {
//       extend: 'excelHtml5',
//       title: '<?=esc(cfg('brand.org_short'), 'js')?> - GO Analytics', // Sheet title
//       filename: '<?=esc(cfg('brand.org_short'), 'js')?> - GO Analytics', // File name
//       text: 'Excel',
//       exportOptions: {
//         columns: ':visible'
//       }
//     }
//   ],
//   paging: true,
//   searching: true,
//   ordering: true,
//   scrollX: true,
//   autoWidth: true,
//   lengthChange: true,
//   pageLength: 50,
//   order: [[2, 'asc']],
//   lengthMenu: [
//     [50, 100, 150, 500, -1],
//     [50, 100, 150, 500, "All"]
//   ]
// });

// document.getElementById('golistFilter').addEventListener('submit', function (e) {
//   const minVal = document.querySelector("input[name='min_amount']").value;
//   const maxVal = document.querySelector("input[name='max_amount']").value;

//   if (minVal && maxVal) {
//     const min = parseFloat(minVal);
//     const max = parseFloat(maxVal);
//     if (min > max) {
//       alert("Maximum Amount should be greater than or equal to Minimum Amount.");
//       e.preventDefault(); // prevent form submission
//       return;
//     }
//   }

// });
   

// const fromDateInput = document.getElementById('dateFrom');
//   const toDateInput = document.getElementById('dateTo');

//   fromDateInput.addEventListener('change', function () {
//     const fromDate = fromDateInput.value;

//     // Set the minimum date in "GO Date To"
//     toDateInput.min = fromDate;

//     // Optional: Clear previous to-date if it's invalid
//     if (toDateInput.value && toDateInput.value < fromDate) {
//       toDateInput.value = "";
//     }
//   });
  
//   // Filter button spinner show
//     $('#filterButton').on('click', function () {
//       $('#spinnerOverlay').show();
//     });

//     // Hide spinner after full page load
//     window.addEventListener('load', function () {
//       $('#spinnerOverlay').hide();
//     });
  
// });
<!--</script>-->
<script>
    $(document).ready(function () {
        const govermentGOId = $('#govt_orders').val();
        const getPackage = "<?= $_GET['package'] ?? 0 ?>";
        
        if(getPackage != null && getPackage != 0){
            getPackageDetails(getPackage);
        }else if(govermentGOId != null && govermentGOId != ''){
            getPackageDetails();
        }
        
        $(document).on('change', '#govt_orders', function () {
             getPackageDetails();
        });
        
        function getPackageDetails(seletedPackage = null){
            const govtOrders = $('#govt_orders');
            const govtOrderId = govtOrders.val();
            const packageSelect = $('#package');

            if (!govtOrderId) {
                packageSelect.val('').html('<option value="">Select Package</option>');
                return;
            }

            $.ajax({
                url: '<?= site_url("tender/get-package-details") ?>',
                type: 'POST',
                dataType: 'json',
                data: { govt_order_id: govtOrderId },
                success: function (data) {
                    if (Array.isArray(data)) {
                        const options = data.map(item => {
                            const value = `Package ${item.package}`;
                            const isSelected = seletedPackage == item.package ? 'selected' : '';
                            return `<option value="${item.package}" ${isSelected}>${value}</option>`;
                        });
                        packageSelect.html('<option value="">Select Package</option>' + options.join(''));
                    } else {
                         packageSelect.html('<option value="">No packages found</option>');
                    }
                },
                error: function () {
                    packageSelect.html('<option value="">Error loading Package</option>');
                }
            });
        }
    });
</script>

<script type="text/javascript">
$(document).ready(function () {
  // ApexCharts configuration
  if (document.querySelector("#gocntbydepartmentoptions22")) {
    var gocntbydepartmentoptions22 = {
      labels: <?= !empty($gocntBydepartmentlabels) ? $gocntBydepartmentlabels : '[]' ?>,
      series: <?= !empty($gocntBydepartmentdata) ? $gocntBydepartmentdata : '[]' ?>,
      chart: {
        type: 'polarArea',
        height: 300
      },
      noData: {
       text: 'No data found'
     },
      dataLabels: {
        enabled: true,
        style: {
          fontSize: '14px',
          fontWeight: 'bold',
          colors: ['#000']
        },
        formatter: function (val, opts) {
          return Math.round(opts.w.config.series[opts.seriesIndex]);
        }
      },
      stroke: {
        colors: ['#fff']
      },
      fill: {
        opacity: 0.8
      },
      legend: {
        show: true,
        position: 'right'
      },
      yaxis: {
        labels: {
          formatter: function (val) {
            return Number.isInteger(val) ? val : '';
          }
        }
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

    var chart = new ApexCharts(document.querySelector("#gocntbydepartmentoptions22"), gocntbydepartmentoptions22);
    chart.render();
  }

  // DataTable initialization
  if ($.fn.DataTable.isDataTable('#goAnalytics')) {
    $('#goAnalytics').DataTable().destroy();
  }

  $('#goAnalytics').DataTable({
    dom: '<"top"lfB>rt<"bottom"ip><"clear">',
    buttons: [{
      extend: 'excelHtml5',
      title: '<?=esc(cfg('brand.org_short'), 'js')?> - GO Analytics',
      filename: '<?=esc(cfg('brand.org_short'), 'js')?> - GO Analytics',
      text: 'Excel',
      exportOptions: {
        columns: ':visible'
      }
    }],
    paging: true,
    searching: true,
    ordering: true,
    scrollX: true,
    autoWidth: true,
    lengthChange: true,
    pageLength: 50,
    order: [[2, 'asc']],
    lengthMenu: [
      [50, 100, 150, 500, -1],
      [50, 100, 150, 500, "All"]
    ]
  });

  document.getElementById('golistFilter').addEventListener('submit', function (e) {
  if (e.submitter && e.submitter.name === 'clearFilters') {
    // Clear button clicked — don't show spinner
    return;
  }

  const minVal = document.querySelector("input[name='min_amount']").value;
  const maxVal = document.querySelector("input[name='max_amount']").value;

  if (minVal && maxVal) {
    const min = parseFloat(minVal);
    const max = parseFloat(maxVal);
    if (min > max) {
      alert("Maximum Amount should be greater than or equal to Minimum Amount.");
      e.preventDefault();
      return;
    }
  }

  $('#spinnerOverlay').show();
});



  // Date validation: From date should be <= To date
  const fromDateInput = document.getElementById('dateFrom');
  const toDateInput = document.getElementById('dateTo');

  fromDateInput.addEventListener('change', function () {
    const fromDate = fromDateInput.value;
    toDateInput.min = fromDate;

    if (toDateInput.value && toDateInput.value < fromDate) {
      toDateInput.value = "";
    }
  });

  // Hide spinner after full page load
  window.addEventListener('load', function () {
    $('#spinnerOverlay').hide();
  });
});
 

async function downloaddepartChart(type) {
  const chartCard = document.querySelector('#gocntbydepartmentoptions22')?.closest('.card.card-success');
  const dropdownMenu = document.querySelector('#downloadMenudepart')?.nextElementSibling;

  if (!chartCard || !dropdownMenu) return;

  dropdownMenu.style.display = 'none';
  $('#spinnerOverlay').show();

  try {
    const canvas = await html2canvas(chartCard, {
      useCORS: true,
      scale: 2
    });

    if (type === 'png') {
      const link = document.createElement('a');
      link.href = canvas.toDataURL('image/png');
      link.download = 'Govt_Orders_count_by_department.png';
      link.click();
    } else if (type === 'pdf') {
      const { jsPDF } = window.jspdf;
      const pdf = new jsPDF('p', 'pt', 'a4');
      const imgData = canvas.toDataURL('image/png');
      const imgProps = pdf.getImageProperties(imgData);
      const pdfWidth = pdf.internal.pageSize.getWidth();
      const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

      pdf.addImage(imgData, 'PNG', 20, 20, pdfWidth - 40, pdfHeight);
      pdf.save('Govt_Orders_count_by_department.pdf');
    }
  } catch (err) {
    console.error("Download error:", err);
  } finally {
    $('#spinnerOverlay').hide();
    dropdownMenu.style.display = '';
  }
}
</script>
 <script>
  $(document).ready(function() {
    $('#departments').select2({
      width: '100%' // use string here
    });
  });
</script>
<style>
    .buttons-excel{
        margin-left: 100px;
    }
</style>
