<?php $db = db_connect(); ?>

<!-- Sidebar -->
<?= view('common/sidebar'); ?>
<style>
    .highcharts-credits {
        display: none !important;
    }
</style>
<!-- Content Wrapper -->
<div class="content-wrapper">
  <!-- Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-5">
          <h1 class="m-0">Tender Analytics</h1>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">

      <!-- Validation Errors -->
      <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger mt-2">
          <?= implode('<br>', session()->getFlashdata('errors')); ?>
        </div>
      <?php endif; ?>
      
      <!-- Filters -->
      <form action="<?= base_url('tenderAnalytics') ?>" method="get" id="contractorsFilter">
        <div class="card mb-3">
          <div class="card-body">
            <div class="row">
              <!-- Always Visible Filters -->
              <div class="col-md-3">
                <label>Department</label>
                <?= populateDropdownAnalytics('departments', 'department_id', 'department_name', '', '', $_GET['departments'] ?? '') ?>
              </div>
              <div class="col-md-3">
                <label>GO</label>
                <?= populateDropdownAnalytics('govt_orders', 'govt_order_id', 'go_number', '', '', $_GET['govt_orders'] ?? '') ?>
              </div>
              <div class="col-md-3">
                <label>Scheme Name</label>
                <?= populateDropdownAnalytics('scheme', 'Sid', 'Sname', '', '', $_GET['scheme'] ?? '') ?>
              </div>
              <div class="col-md-3">
                <label>Date From</label>
                <input type="date" name="dateFrom" class="form-control" value="<?= $_GET['dateFrom'] ?? '' ?>">
              </div>
              <div class="col-md-3">
                <label>Date To</label>
                <input type="date" name="dateTo" class="form-control" value="<?= $_GET['dateTo'] ?? '' ?>">
              </div>
              <div class="col-md-3">
                <label>Division</label>
                <?= populateDropdownAnalytics('divisions', 'division_id', 'division_name', '', 'class="form-control" id="divisionDropdown"', $_GET['divisions'] ?? '') ?>
              </div>
              <div class="col-md-3">
                <label>District</label>
                <?= populateDropdownAnalytics('districts', 'district_id', 'district_name', '', 'class="form-control" id="districtDropdown"', $_GET['districts'] ?? '') ?>
              </div>
              <div class="col-md-3">
                <label>Package</label>
                <select name="package" id="package" class="form-control">
                  <option value="">Select Package</option>
                </select>
              </div>
            </div>

            <!-- Show More Filters Toggle -->
            <div class="row mt-2">
              <div class="col-md-12">
                <a href="#" id="toggleFilters" style="text-decoration: underline; font-size: 14px;">Show more filters</a>
              </div>
            </div>

            <!-- Hidden Filters -->
            <div id="moreFilters" style="display: none;">
              <div class="row mt-2">
                <div class="col-md-3">
                  <label>Notification Date</label>
                  <input type="date" name="notification_date" class="form-control" value="<?= $_GET['notification_date'] ?? '' ?>">
                </div>

                <div class="col-md-3">
                  <label>Tender Ref No</label>
                  <select name="tender_ref_number" id="tender_ref" class="form-control" data-selected="<?= $_GET['tender_ref_number'] ?? '' ?>">
                    <option value="">Select</option>
                  </select>
                </div>

                <div class="col-md-3 form-group">
                  <label>Work Type<span class="text-red">*</span></label>
                  <select class="form-control" name="work_type_main_cat_id" id="work_type_main_cat_id">
                    <option value="">Select Work Type</option>
                    <?php foreach ($categories as $cat): ?>
                      <option value="<?= $cat->work_type_main_id ?>" <?= (!empty($_GET['work_type_main_cat_id']) && $_GET['work_type_main_cat_id'] == $cat->work_type_main_id) ? 'selected' : '' ?>>
                        <?= esc($cat->work_type_main) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="col-md-3 form-group">
                  <label>Sub Work Type<span class="text-red">*</span></label>
                  <select class="form-control" name="work_type_sub_cat_id" id="work_type_sub_cat_id">
                    <option value="">Select Sub Category</option>
                  </select>
                </div>

               <div class="col-md-3">
  <label>Service Type<span class="text-red">*</span></label>
  <select name="service_type" id="service_type" class="form-control select2">
  <option value="">Select Service Type</option>
  <?php if (!empty($service_types['results'])): ?>
    <?php foreach ($service_types['results'] as $stype): ?>
      <option value="<?= esc($stype->service_type_main_id) ?>"
        <?= ($_GET['service_type'] ?? '') == $stype->service_type_main_id ? 'selected' : '' ?>>
        <?= esc($stype->service_type_main) ?>
      </option>
    <?php endforeach; ?>
  <?php endif; ?>
</select>
</div>


               <div class="col-md-3">
  <label>Category<span class="text-red">*</span></label>
  <select name="category" id="category" class="form-control select2">
  <option value="">Select Category Type</option>
  <?php if (!empty($categories_list['results'])): ?>
    <?php foreach ($categories_list['results'] as $ctype): ?>
      <option value="<?= esc($ctype->category_type_main_id) ?>"
        <?= ($_GET['category'] ?? '') == $ctype->category_type_main_id ? 'selected' : '' ?>>
        <?= esc($ctype->category_type_main) ?>
      </option>
    <?php endforeach; ?>
  <?php endif; ?>
</select>

</div>
                
              </div>
            </div>

            <!-- Filter & Clear Buttons -->
            <div class="row justify-content-center m-3">
              <div class="col-auto">
                <button type="submit" name="clearFilters" value="1" class="btn btn-secondary px-5 py-3 rounded-pill shadow-sm fs-5">Clear</button>
              </div>
              <div class="col-auto">
                <button type="submit" id="filterButton" class="btn btn-success px-5 py-3 rounded-pill shadow-sm fs-5" name="filterContractors" value="filter">Get</button>
              </div>
            </div>
            

            <!-- Info Message -->
            <?php if (!$filtersApplied && empty($_GET)): ?>
              <div class="alert text-center text-dark">Please click "Get" to view the tender analytics.</div>
            <?php endif; ?>
          </div>
        </div>
      </form>

      <!-- Charts -->
      <?php if ($filtersApplied || count($_GET) > 0): ?>
      <div class="row">
          
          <div class="col-md-12">
          <div class="card card-success">
            <div class="card-header"><h3 class="card-title">Tender Count by Division</h3>
            
            <div class="card-tools">
              <div class="dropdown">
                <button class="btn btn-tool dropdown-toggle" type="button" id="downloadMenudivision" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="fa-solid fa-bars"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="downloadMenudivision">
                  <a class="dropdown-item" href="#" onclick="downloaddivisionChart('png')" style="color: black;">Download PNG</a>
                  <a class="dropdown-item" href="#" onclick="downloaddivisionChart('pdf')" style="color: black;">Download PDF</a>
                </div>
              </div>
            </div>
            </div>
            
            <div class="card-body"><div id="tendercountbydivision"></div></div>
          </div>
        </div>
        
        <div class="col-md-12">
          <div class="card card-success"> 
            <div class="card-header"><h3 class="card-title">Tender Count by District</h3>
            
            <div class="card-tools">
              <div class="dropdown">
                <button class="btn btn-tool dropdown-toggle" type="button" id="downloadMenudistrict" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="fa-solid fa-bars"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="downloadMenudistrict">
                  <a class="dropdown-item" href="#" onclick="downloaddistrictChart('png')" style="color: black;">Download PNG</a>
                  <a class="dropdown-item" href="#" onclick="downloaddistrictChart('pdf')" style="color: black;">Download PDF</a>
                </div>
              </div>
            </div>
            
            </div>
            <div class="card-body"><div id="tendercountbydistrict"></div></div>
          </div>
        </div>
        <div class="col-md-12">
          <div class="card card-success">
            <div class="card-header"><h3 class="card-title">Tender Amount by District and Year</h3>
            
            <div class="card-tools">
              <div class="dropdown">
                <button class="btn btn-tool dropdown-toggle" type="button" id="downloadMenuamount" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="fa-solid fa-bars"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="downloadMenuamount">
                  <a class="dropdown-item" href="#" onclick="downloadamountChart('png')" style="color: black;">Download PNG</a>
                  <a class="dropdown-item" href="#" onclick="downloadamountChart('pdf')" style="color: black;">Download PDF</a>
                </div>
              </div>
            </div>
            </div>
            <div class="card-body"><div id="tenderamountbydistrictandyear"></div></div>
          </div>
        </div>
        
      </div>

      
      <!-- Tender Table -->
      <div class="card mt-4">
        <div class="card-header">
          <h3 class="card-title">Tenders List</h3>
          <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
          </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table text-sm display nowrap" id="TenderstableReport1" style="width:100%">
          
            <thead>
              <tr>
                <th>Tender Reference</th>
                <th>Tender ID</th>
                <th>Division</th>
                <th>District</th>
                <th>Department</th>
                <th>GO #</th>
                <th>GO Date</th>
                <th>Total AS amount (Rs.)</th>
                <!--<th>Total Packages</th>-->
                <th>Work Package</th>
                <th>Scheme Name</th>
                <th>Work Type</th>
                <th>Work Sub Type</th>
                <th>Service Type</th>
                <th>Category</th>
                <th>Strength</th>
                <th>Count</th>
                <th>Status</th>
                <th>Bid Type</th>
                <th>Work Value (Rs.)</th>
                <th>EMD (Rs.)</th>
                <th>Notification Date</th>
                <th>Tender Period From</th>
                <th>Tender Period To</th>
                <th>Pre Bid Meeting Date</th>
                <th>Last Date For Submission</th>
                <th>Tender Opening Date</th>
                <th>Tender Created Date</th>
                <th>Tech Open date</th>
                <th>Financial Open date</th>
                <th>Tender Extension Date</th>
              </tr>
            </thead>
            <tbody>
  <?php if($tender_initiation): ?>
    <?php foreach($tender_initiation as $ti): 
      $docs = getTendetInitiationDocs($ti->tender_initiation_id);
      $boqdoc = $tenderdoc = $drawingsdoc = $conditionsdoc = $rfpdoc = $paperAddoc = $otherddoc = 'No';
      if($docs){
        foreach($docs as $dc){
          $boqdoc = docAvailable($dc->document_id,"boq") ?: $boqdoc;
          $tenderdoc = docAvailable($dc->document_id,"tender") ?: $tenderdoc;
          $drawingsdoc = docAvailable($dc->document_id,"drawings") ?: $drawingsdoc;
          $conditionsdoc = docAvailable($dc->document_id,"conditions") ?: $conditionsdoc;
          $rfpdoc = docAvailable($dc->document_id,"rfp") ?: $rfpdoc;
          $paperAddoc = docAvailable($dc->document_id,"paperAd") ?: $paperAddoc;
          $otherddoc = docAvailable($dc->document_id,"other") ?: $otherddoc;
        }
      }
    ?>
      <tr>
        <td><?= $ti->tender_ref_number ?></td>
        <td><?= $ti->tender_id ?></td>
        <td><?= $ti->division_name ?></td>
        <td><?= $ti->district_name ?></td>
        <td><?= $ti->department_name ?></td>
        <td><?= $ti->go_number ?></td>
        <td><?= $ti->go_date ?></td>
        <td><?= $ti->go_final_amount ?></td>
        <!--<td><?= $ti->go_package_number ?></td>-->
        <td><?= $ti->gopackageNo ?></td>
        <td><?= $ti->SchemeName ?></td>
        <td><?= $ti->work_type_main_name ?></td>
        <td><?= $ti->work_type_sub_name ?></td>
        <td><?= $ti->work_Service_type ?></td>
        <td><?= $ti->work_type_cat ?></td>
        <td><?= $ti->Strength ?></td>
        <td><?= $ti->count ?></td>
        <td><?= $ti->tender_status ?></td>
        <!--<td><?= $ti->tender_bid_type ?></td>-->
        <td>
    <?= ($ti->tender_bid_type == 1) ? 'Single Cover' : (($ti->tender_bid_type == 2) ? 'Two Cover' : '') ?>
        </td>
        <td><?= $ti->tender_boq_amount ?></td>
        <td><?= $ti->tender_emd ?></td> 
        <!--<td><?= $ti->tender_announcement_date ?></td>-->
        <!--<td><?= $ti->tender_available_from_date ?></td>-->
        <!--<td><?= $ti->tender_available_to_date ?></td>-->
        <!--<td><?= $ti->tender_pre_bid_meeting_date ?></td>-->
        <!--<td><?= $ti->tender_last_date_submission ?></td>-->
        <!--<td><?= $ti->tender_opening_date ?></td>-->
        <!--<td><?= $ti->tender_created_at ?></td>-->
        <!--<td><?= $ti->tender_technical_bid_opening_date ?></td>-->
        <!--<td><?= $ti->tender_financial_bid_opening_date ?></td>-->
        <!--<td><?= $ti->extension_date ?></td>-->
        <td><?= (!empty($ti->tender_announcement_date) && $ti->tender_announcement_date != '0000-00-00 00:00:00') ? date('m/d/Y h:i A', strtotime($ti->tender_announcement_date)) : '' ?></td>
<td><?= (!empty($ti->tender_available_from_date) && $ti->tender_available_from_date != '0000-00-00 00:00:00') ? date('m/d/Y h:i A', strtotime($ti->tender_available_from_date)) : '' ?></td>
<td><?= (!empty($ti->tender_available_to_date) && $ti->tender_available_to_date != '0000-00-00 00:00:00') ? date('m/d/Y h:i A', strtotime($ti->tender_available_to_date)) : '' ?></td>
<td><?= (!empty($ti->tender_pre_bid_meeting_date) && $ti->tender_pre_bid_meeting_date != '0000-00-00 00:00:00') ? date('m/d/Y h:i A', strtotime($ti->tender_pre_bid_meeting_date)) : '' ?></td>
<td><?= (!empty($ti->tender_last_date_submission) && $ti->tender_last_date_submission != '0000-00-00 00:00:00') ? date('m/d/Y h:i A', strtotime($ti->tender_last_date_submission)) : '' ?></td>
<td><?= (!empty($ti->tender_opening_date) && $ti->tender_opening_date != '0000-00-00 00:00:00') ? date('m/d/Y h:i A', strtotime($ti->tender_opening_date)) : '' ?></td>
<td><?= (!empty($ti->tender_created_at) && $ti->tender_created_at != '0000-00-00 00:00:00') ? date('m/d/Y h:i A', strtotime($ti->tender_created_at)) : '' ?></td>
<td><?= (!empty($ti->tender_technical_bid_opening_date) && $ti->tender_technical_bid_opening_date != '0000-00-00 00:00:00') ? date('m/d/Y h:i A', strtotime($ti->tender_technical_bid_opening_date)) : '' ?></td>
<td><?= (!empty($ti->tender_financial_bid_opening_date) && $ti->tender_financial_bid_opening_date != '0000-00-00 00:00:00') ? date('m/d/Y h:i A', strtotime($ti->tender_financial_bid_opening_date)) : '' ?></td>
<td><?= (!empty($ti->extension_date) && $ti->extension_date != '0000-00-00 00:00:00') ? date('m/d/Y h:i A', strtotime($ti->extension_date)) : '' ?></td>


      </tr>
    <?php endforeach; ?>
  <?php else: ?>
    <tr>
      <td colspan="30">No data found.</td>
    </tr>
  <?php endif; ?>
</tbody>
          </table>
            </div>
        </div>
      </div>
<?php endif; ?>  
    </div>
  </section>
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


<!-- Scripts -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/no-data-to-display.js"></script>
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    div.dataTables_wrapper div.dataTables_length select {
    width: 50px;
    display: inline-block;
    }
</style>

<script>  
  $(document).ready(function () {
    // Initialize Division -> District dropdown change
    $('#divisionDropdown').on('change', function () {
    const divisionId = $(this).val();
    if (divisionId) {
        $.ajax({
            url: "<?= base_url('tenderAnalytics') ?>",
            data: {
                type: 'districts_by_division',
                parent_id: divisionId
            },
            success: function (response) {
                $('#districtDropdown').html(response).trigger('change');
            },
            error: function () {
                alert("Failed to load districts.");
            }
        });
    } else {
        $('#districtDropdown').html('<option value="">Select District</option>').trigger('change');
    }
});

    
     
    // Initialize Tender Table
    initializeTenderTable();

    
    // Spinner helpers
  function showSpinner() {
    $('#spinnerOverlay').show();
  }

  function hideSpinner() {
    $('#spinnerOverlay').hide();
  }


     
  // Initialize DataTable
  function initializeTenderTable() {
    if ($.fn.DataTable.isDataTable('#TenderstableReport1')) {
      $('#TenderstableReport1').DataTable().clear().destroy();
    }

    $('#TenderstableReport1').DataTable({
      paging: true,
      searching: true,
      ordering: true,
      lengthChange: true,
      pageLength: 10,
      scrollX: true,
      dom: 'Bfrtip',
      buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
      order: [[6, 'desc']]
    });
  }
  
   // Show spinner on form submit (skip clear filters)
    document.getElementById('contractorsFilter')?.addEventListener('submit', function (e) {
        if (e.submitter && e.submitter.name === 'clearFilters') return;
        
        e.preventDefault();
        
        var formData = new FormData(this);
        var formDataWithoutExcludedParam = Array.from(formData.entries()).filter(function([key]) {
            return key !== 'TenderstableReport1_length';
        });
        
        var isAnyFieldFilled = formDataWithoutExcludedParam.some(function([key, value]) {
            return value !== '';
        });
        
        if (isAnyFieldFilled) {
            showSpinner();
            this.submit();
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'Fetching Full data',
                text: 'It may take more than usual time.',
                showCancelButton: true,
                confirmButtonText: 'Continue',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    showSpinner();
                    this.submit();
                }
            });
        }
    });
        

  // Hide spinner after full load
  window.addEventListener('load', function () {
    hideSpinner();
  });
 });


  // Chart Data from PHP
 var labels = <?= $jsonDistrictLabels ?? '[]' ?>;
var counts = <?= $jsonDistrictCounts ?? '[]' ?>;
const labelsdivision = <?= $jsonDivisionLabels ?? '[]' ?>;
const countsdivision = <?= $jsonDivisionCounts ?? '[]' ?>;
const amountSeries = <?= $tenderAmountByYearDistrict ?? '[]' ?>;

// Tender Count by District Chart

Highcharts.setOptions({
  lang: {
    noData: "No data found"
  }
});


Highcharts.chart('tendercountbydistrict', {
    chart: {
        type: 'column',
        events: {
            load: function () {
                const chart = this;
                const series = chart.series[0];
                const data = series?.data ?? [];

                const allZero = data.length === 0 || data.every(point => point.y === 0);

                if (allZero) {
                    chart.showNoData('No data found');
                    
                    // Hide axes
                    chart.xAxis[0].update({ visible: false });
                    chart.yAxis[0].update({ visible: false });

                    // Remove series from chart
                    series.remove(false); // Don't redraw yet
                    chart.redraw(); // Redraw with updates
                }
            }
        }
    },
    title: { text: 'Tender Count by District' },
    xAxis: {
        categories: labels,
        title: { text: null }
    },
    yAxis: {
        min: 0,
        title: { text: 'No. of Tenders' }
    },
    series: [{
        name: 'Tenders',
        data: counts
    }],
    noData: {
        style: {
            fontWeight: 'bold',
            fontSize: '14px',
            color: '#666'
        },
        position: {
            align: 'center',
            verticalAlign: 'middle'
        }
    }
});


// Tender Amount by District and Year Chart
Highcharts.chart('tenderamountbydistrictandyear', {
    chart: {
        type: 'column',
        events: {
            load: function () {
                if (!this.series.length || this.series.every(s => !s.data.length || s.data.every(d => d.y === 0))) {
                    this.showNoData();
                }
            }
        }
    },
    title: { text: 'Tender Amount by District and Year' },
    xAxis: { categories: labels },
    yAxis: { min: 0, title: { text: 'Amount (â‚¹)' } },
    series: amountSeries,
    noData: {
        style: {
            fontWeight: 'bold',
            fontSize: '14px',
            color: '#666'
        },
        text: 'No data found'
    }
});

// Tender Count by Division Chart
Highcharts.chart('tendercountbydivision', {
    chart: {
        type: 'column',
        events: { load: function () {
                const chart = this;
                const data = chart.series[0]?.data ?? [];
                const allZero = data.length === 0 || data.every(point => point.y === 0);

                if (allZero) {
                    chart.showNoData('No data found');

                    // Hide X and Y axes
                    chart.xAxis[0].update({ visible: false });
                    chart.yAxis[0].update({ visible: false });

                    // Remove series (hide bars)
                    chart.series[0].remove(false); // Don't redraw yet
                    chart.redraw(); // Apply updates
                }
            }
            
        }
    },
    title: { text: 'Tender Count by Division' },
    xAxis: { categories: labelsdivision },
    yAxis: { min: 0, title: { text: 'No. of Tenders' } },
    series: [{ name: 'Tenders', data: countsdivision }],
    noData: {
        style: {
            fontWeight: 'bold',
            fontSize: '14px',
            color: '#666'
        },
        text: 'No data found'
    }
});



  
  
  async function downloaddivisionChart(type) {
    const chartCard = document.querySelector('#tendercountbydivision').closest('.card.card-success');
    const dropdownMenu = document.querySelector('#downloadMenudivision').nextElementSibling;

    dropdownMenu.style.display = 'none'; // Hide dropdown during capture

    try {
      const canvas = await html2canvas(chartCard, {
        useCORS: true,
        scale: 2
      });

      if (type === 'png') {
        const link = document.createElement('a');
        link.href = canvas.toDataURL('image/png');
        link.download = 'Tender_Count_by_Division.png';
        link.click();
      } else if (type === 'pdf') {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF('p', 'pt', 'a4');
        const imgData = canvas.toDataURL('image/png');
        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

        pdf.addImage(imgData, 'PNG', 20, 20, pdfWidth - 40, pdfHeight);
        pdf.save('Tender_Count_by_Division.pdf');
      }
    } catch (err) {
      console.error("Download error:", err);
    } finally {
      dropdownMenu.style.display = ''; // Show dropdown again
    }
  }
  
  async function downloaddistrictChart(type) {
    const chartCard = document.querySelector('#tendercountbydistrict').closest('.card.card-success');
    const dropdownMenu = document.querySelector('#downloadMenudistrict').nextElementSibling;

    dropdownMenu.style.display = 'none'; // Hide dropdown during capture

    try {
      const canvas = await html2canvas(chartCard, {
        useCORS: true,
        scale: 2
      });

      if (type === 'png') {
        const link = document.createElement('a');
        link.href = canvas.toDataURL('image/png');
        link.download = 'Tender_Count_by_District.png';
        link.click();
      } else if (type === 'pdf') {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF('p', 'pt', 'a4');
        const imgData = canvas.toDataURL('image/png');
        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

        pdf.addImage(imgData, 'PNG', 20, 20, pdfWidth - 40, pdfHeight);
        pdf.save('Tender_Count_by_District.pdf');
      }
    } catch (err) {
      console.error("Download error:", err);
    } finally {
      dropdownMenu.style.display = ''; // Show dropdown again
    }
  }
  
  async function downloadamountChart(type) {
    const chartCard = document.querySelector('#tenderamountbydistrictandyear').closest('.card.card-success');
    const dropdownMenu = document.querySelector('#downloadMenuamount').nextElementSibling;

    dropdownMenu.style.display = 'none'; // Hide dropdown during capture

    try {
      const canvas = await html2canvas(chartCard, {
        useCORS: true,
        scale: 2
      });

      if (type === 'png') {
        const link = document.createElement('a');
        link.href = canvas.toDataURL('image/png');
        link.download = 'Tender_Amount_by_District_and_Year.png';
        link.click();
      } else if (type === 'pdf') {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF('p', 'pt', 'a4');
        const imgData = canvas.toDataURL('image/png');
        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

        pdf.addImage(imgData, 'PNG', 20, 20, pdfWidth - 40, pdfHeight);
        pdf.save('Tender_Amount_by_District_and_Year.pdf');
      }
    } catch (err) {
      console.error("Download error:", err);
    } finally {
      dropdownMenu.style.display = ''; // Show dropdown again
    }
  }
</script>

<script>
$(document).ready(function () {
    const getPackage = "<?= $_GET['package'] ?? '' ?>";
    const govtOrderId = $('#govt_orders').val();

    if (getPackage && getPackage !== '0') {
        getPackageDetails(getPackage);
    } else if (govtOrderId) {
        getPackageDetails();
    }

    $('#govt_orders').on('change', function () {
        getPackageDetails();
    });

    function getPackageDetails(selectedPackage = null) {
        const govtOrderId = $('#govt_orders').val();
        const $package = $('#package');

        if (!govtOrderId) {
            $package.html('<option value="">Select Package</option>');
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
                        const selectedAttr = selectedPackage === value ? 'selected' : '';
                        return `<option value="${value}" ${selectedAttr}>${value}</option>`;
                    });
                    $package.html('<option value="">Select Package</option>' + options.join(''));
                } else {
                    $package.html('<option value="">No packages found</option>');
                }
            },
            error: function () {
                $package.html('<option value="">Error loading Package</option>');
            }
        });
    }

    // Package → Tender Ref No
  $('#package').on('change', function () {
    const packageVal = $(this).val();

    $.ajax({
        url: "<?= base_url('tenderAnalytics') ?>",
        type: 'GET',
        dataType: 'json',
        data: {
            type: 'tender_ref',
            parent_id: packageVal,   // send as-is  
            govt_id: $('#govt_orders').val()
        },
        success: function (data) {
            if (Array.isArray(data) && data.length > 0) {
                const options = data.map(item => 
                    `<option value="${item.tender_ref_number}">${item.tender_ref_number}</option>`
                );
                $('#tender_ref').html('<option value="">Select</option>' + options.join(''));
            } else {
                $('#tender_ref').html('<option value="">No tenders found</option>');
            }
        },
        error: function () {
            $('#tender_ref').html('<option value="">Error loading tenders</option>');
        }
    });
});

    // Work Type → Sub Work Type
$('#work_type_main_cat_id').on('change', function () {
    const workTypeId = $(this).val();

    if (!workTypeId) {
        $('#work_type_sub_cat_id').html('<option value="">Select Sub Category</option>');
        return;
    }

    $.ajax({
        url: "<?= base_url('tenderAnalytics') ?>",
        type: 'GET',
        dataType: 'json',
        data: {
            type: 'sub_work_type',
            parent_id: workTypeId
        },
        success: function (data) {
            if (Array.isArray(data) && data.length > 0) {
                const options = data.map(item =>
                    `<option value="${item.work_type_id}">${item.work_type_sub}</option>`
                );
                $('#work_type_sub_cat_id').html('<option value="">Select Sub Category</option>' + options.join(''));
            } else {
                $('#work_type_sub_cat_id').html('<option value="">No sub work types</option>');
            }
        },
        error: function () {
            $('#work_type_sub_cat_id').html('<option value="">Error loading sub work types</option>');
        }
    });
});


    // Toggle more filters
    $('#toggleFilters').click(function (e) {
        e.preventDefault();
        var $mf = $('#moreFilters');
        $mf.slideToggle(200, function() {
            $('#toggleFilters').text($mf.is(':visible') ? "Show less filters" : "Show more filters");
        });
    });
    
     const preselectedPackage = "<?= $_GET['package'] ?? '' ?>";
    const preselectedGovt = "<?= $_GET['govt_orders'] ?? '' ?>";
    const preselectedTenderRef = "<?= $_GET['tender_ref_number'] ?? '' ?>";

    if (preselectedPackage && preselectedGovt) {
        $.ajax({
            url: "<?= base_url('tenderAnalytics') ?>",
            type: 'GET',
            dataType: 'json',
            data: {
                type: 'tender_ref',
                parent_id: preselectedPackage,
                govt_id: preselectedGovt
            },
            success: function (data) {
                if (Array.isArray(data) && data.length > 0) {
                    const options = data.map(item => {
                        const selected = item.tender_ref_number == preselectedTenderRef ? 'selected' : '';
                        return `<option value="${item.tender_ref_number}" ${selected}>${item.tender_ref_number}</option>`;
                    });
                    $('#tender_ref').html('<option value="">Select</option>' + options.join(''));
                } else {
                    $('#tender_ref').html('<option value="">No tenders found</option>');
                }
            },
            error: function () {
                $('#tender_ref').html('<option value="">Error loading tenders</option>');
            }
        });
    }
    
    // Pre-select Work Type -> Sub Work Type on page load
const preselectedWorkType = "<?= $_GET['work_type_main_cat_id'] ?? '' ?>";
const preselectedSubWorkType = "<?= $_GET['work_type_sub_cat_id'] ?? '' ?>";


if (preselectedWorkType) {
    $.ajax({
        url: "<?= base_url('tenderAnalytics') ?>",
        type: 'GET',
        dataType: 'json',
        data: {
            type: 'sub_work_type',
            parent_id: preselectedWorkType
        },
        success: function (data) {
            if (Array.isArray(data) && data.length > 0) {
                const options = data.map(item => {
                    const selected = item.work_type_id == preselectedSubWorkType ? 'selected' : '';
                    return `<option value="${item.work_type_id}" ${selected}>${item.work_type_sub}</option>`;
                });
                $('#work_type_sub_cat_id').html('<option value="">Select Sub Category</option>' + options.join(''));
            } else {
                $('#work_type_sub_cat_id').html('<option value="">No Sub Work Types Found</option>');
            }
        },
        error: function () {
            $('#work_type_sub_cat_id').html('<option value="">Error loading sub work types</option>');
        }
    });
}


});
</script>

  
