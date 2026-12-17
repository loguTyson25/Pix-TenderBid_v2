<?= view('common/sidebar'); ?>
<?php $db = db_connect(); 
?>

<?php  $contractor = $contractors;
?>


<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-5">
          <h1 class="m-0">Contractor Analytics</h1>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="row">
      <div class="container-fluid">
        <div class="col-lg-12 col-xs-12">
          <div class="row">
            <?php if ($validation = \Config\Services::validation()) :
              if ($validation->getErrors()) :
                foreach ($validation->getErrors() as $error) : ?>
                  <div class='alert alert-danger mt-2'><?= $error; ?></div>
            <?php endforeach; endif; endif; ?>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-body">
                  <form action="" method="get" id="contractorsFilter">
                    <div class="row" id="contractors">
                        <div class="col-md-3">
    <label>Status</label>
    <select name="status" class="form-control">
      <option value="">-- Select Status --</option>
      <option value="1" <?= ($_GET['status'] ?? '') == '1' ? 'selected' : '' ?>>Active</option>
      <option value="0" <?= ($_GET['status'] ?? '') == '0' ? 'selected' : '' ?>>Inactive</option>
    </select>
  </div>
                      <?php
                      $filters = [
                        // ['label' => 'By Status', 'name' => 'status', 'table' => 'status', 'id' => 'statusid', 'nameField' => 'status_text'],
                        ['label' => 'Community', 'name' => 'community', 'table' => 'community', 'id' => 'community_id', 'nameField' => 'community_name'],
                        ['label' => 'Caste', 'name' => 'caste', 'table' => 'caste', 'id' => 'caste_id', 'nameField' => 'caste_name'],
                        ['label' => 'Division', 'name' => 'divisions', 'table' => 'divisions', 'id' => 'division_id', 'nameField' => 'division_name', 'extraId' => 'divisionDropdown'],
                        ['label' => 'District', 'name' => 'districts', 'table' => 'districts', 'id' => 'district_id', 'nameField' => 'district_name', 'extraId' => 'districtDropdown'],
                        ['label' => 'Category', 'name' => 'contractor_category', 'table' => 'contractor_category', 'id' => 'category_id', 'nameField' => 'category_name'],
                        ['label' => 'Class', 'name' => 'contractor_class', 'table' => 'contractor_class', 'id' => 'class_id', 'nameField' => 'class_name']
                      ];
                      foreach ($filters as $f) : ?>
                        <div class="col-md-3">
                          <label><?= $f['label'] ?></label>
                          <?= populateDropdownAnalytics(
                            $f['table'],
                            $f['id'],
                            $f['nameField'],
                            '',
                            'form-control',
                            $_GET[$f['name']] ?? '',
                            $f['extraId'] ?? ''
                          ); ?>
                        </div>
                      <?php endforeach; ?>

                      <div class="col-md-3">
                        <label>Approve Status</label>
                        <select name="AppStatus" class="form-control">
                          <option value="">-- Select Application Status --</option>
                          <?php
                          $statuses = [
                            1 => 'Approved', 2 => 'Pending', 3 => 'Blocked',
                            4 => 'Terminated', 5 => 'Rejected'
                          ];
                          foreach ($statuses as $key => $label) : ?>
                            <option value="<?= $key ?>" <?= (($_GET['AppStatus'] ?? '') == $key) ? 'selected' : '' ?>><?= $label ?></option>
                          <?php endforeach; ?>
                        </select>
                      </div>

                      <div class="col-md-3 d-none">
                        <label>By Gender</label>
                        <?= populateDropdownAnalytics('gender', 'gender_id', 'gender', "", "form-control", $_GET['gender'] ?? '') ?>
                      </div>

                      <!--<div class="col-md-12 mt-3">-->
                      <!--  <button type="submit" class="btn btn-info btn-block">Filter</button>-->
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
  <div class="alert text-center text-dark">Please click "Get" to view the contractor analytics.</div>

                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
<?php else: ?>
  <!-- Show charts and analytics table only when filters are applied -->
          <!-- Contractors Count by District -->
          <div class="row">
              <!-- Contractors Count by Division -->
            <div class="col-md-12">
              <div class="card card-success">
                <div class="card-header">
                  <h3 class="card-title">Contractors count by Division</h3>
                  <div class="card-tools">
                      <div class="dropdown">
                        <button class="btn btn-tool dropdown-toggle" type="button" id="downloadMenucontracters" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <i class="fa-solid fa-bars"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="downloadMenucontracters">
                          <a class="dropdown-item" href="#" onclick="downloadcontractersChart('png')" style="color: black;">Download PNG</a>
                          <a class="dropdown-item" href="#" onclick="downloadcontractersChart('pdf')" style="color: black;">Download PDF</a>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="card-body">
                  <div id="Contractorcountbydivisionsandyear"></div>
                </div>
              </div>
            </div>
            <div class="col-md-12">
              <div class="card card-success">
                <div class="card-header">
                  <h3 class="card-title">Contractors count by District</h3>
                  <div class="card-tools">
                      <div class="dropdown">
                        <button class="btn btn-tool dropdown-toggle" type="button" id="downloadMenucontractersdistrict" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <i class="fa-solid fa-bars"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="downloadMenucontractersdistrict">
                          <a class="dropdown-item" href="#" onclick="downloadcontractersdistrictChart('png')" style="color: black;">Download PNG</a>
                          <a class="dropdown-item" href="#" onclick="downloadcontractersdistrictChart('pdf')" style="color: black;">Download PDF</a>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="card-body">
                  <div id="Contractorcountbydistrictandyear"></div>
                </div>
              </div>
            </div>
            
            
            <div class="col-12">
    <div class="card">
        <div class="card-header">
            <h3 id="ContentUpdate" class="card-title">Contractor Analytics</h3>
        </div>
        <div class="card-body">
            <table class="table table-head-fixed text-nowrap text-xs hover" id="contractorAnalytics">
                <thead>
                    <tr>
                        <th>Contractor Reg. No</th>
                        <th>Company Name</th>
                        <th>Division</th>
                        <th>District</th>
                        <th>Category / Class</th>
                        <th>Mobile</th>
                        <th>Status</th>
                        <th>Valid To</th>
                        <th>Community</th>
                        <th>Caste</th>
                        <th>Mode of Registration</th>
                        <th>Contractor Name</th>
                        <th>Home district</th>
                        <th>Contractor Address</th>
                        <th>Contractor Mobile</th>
                        <th>Contractor Alternative Mobile</th>
                        <th>Contractor Email</th>
                        <th>Contractor Community Cert No</th>
                        <th>Partner's name 1</th>
                        <th>Partner's name 2</th>
                        <th>Partner's name 3</th>
                        <th>Company Street name 1</th>
                        <th>Company Street name 2</th>
                        <th>Contractor Company City</th>
                        <th>Contractor Company Division</th>
                        <th>State</th>
                        <th>Pincode</th>
                        <th>Company Mobile 1</th>
                        <th>Company Mobile 2</th>
                        <th>Contractor Solvency</th>
                        <th>Company Date of Registration</th>
                        <th>Corporate Identification Number</th>
                        <th>Permanent Account Number</th>
                        <th>Goods and Services Tax Identification Number</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($contractors) && is_array($contractors)): ?>
                    <?php foreach($contractors as $con): ?>
                        <tr>
                            <td><?= esc($con->contractor_number ?? ''); ?></td>
                            <td><?= esc($con->contractor_companyname ?? ''); ?></td>
                            <td><?= esc($con->division_name ?? '-'); ?></td>
                            <td><?= esc($con->district_name ?? '-'); ?></td>
                            <td>
                                <?= esc($con->category_name ?? '-'); ?> /
                                <?= esc($con->class_name ?? '-'); ?>
                            </td>
                            <td><?= esc($con->contractor_mobile ?? ''); ?></td>
                            <td><?= ($con->contractor_status == 1) ? 'Active' : 'Inactive'; ?></td>
                            <td><?= esc($con->valid_to ?? ''); ?></td>
                            
                            <td><?= esc($con->community_name ?? '-'); ?></td>
                            <td><?= esc($con->caste_name ?? '-'); ?></td>
                            <td><?= esc($con->contractor_registration_source ?? ''); ?></td>
                            <td><?= esc($con->contractor_name ?? ''); ?></td>
                            <td><?= esc($con->company_district_name ?? '-'); ?></td>
                            <td><?= esc($con->contractor_address ?? ''); ?></td>
                            <td><?= esc($con->contractor_mobile ?? ''); ?></td>
                            <td><?= esc($con->contractor_alt_mobile ?? ''); ?></td>
                            <td><?= esc($con->contractor_email ?? ''); ?></td>
                            <td><?= esc($con->contractor_community_ctf_number ?? ''); ?></td>
                            <td><?= esc($con->contractor_partnersname1 ?? ''); ?></td>
                            <td><?= esc($con->contractor_partnersname2 ?? ''); ?></td>
                            <td><?= esc($con->contractor_partnersname3 ?? ''); ?></td>
                            <td><?= esc($con->contractor_companystreet1 ?? ''); ?></td>
                            <td><?= esc($con->contractor_companystreet2 ?? ''); ?></td>
                            <td><?= esc($con->contractor_company_city ?? ''); ?></td>
                            <td><?= esc($con->company_division_name ?? '-'); ?></td>
                            <td><?= esc($con->contractor_company_state ?? ''); ?></td>
                            <td><?= esc($con->contractor_company_pincode ?? ''); ?></td>
                            <td><?= esc($con->contractor_company_mobile1 ?? ''); ?></td>
                            <td><?= esc($con->contractor_company_mobile2 ?? ''); ?></td>
                            <td><?= esc($con->contractor_solvency ?? ''); ?></td>
                            <td><?= esc($con->contractor_date_of_registration ?? ''); ?></td>
                            <td><?= esc($con->contractor_cin ?? ''); ?></td>
                            <td><?= esc($con->contractor_pan ?? ''); ?></td>
                            <td><?= esc($con->contractor_gstin ?? ''); ?></td>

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

            </div>
<?php endif; ?>
          </div>
          
          

        </div> <!-- col-lg-12 -->
      </div> <!-- container-fluid -->
    </div> <!-- row -->
  </section>
</div>
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- DataTables Buttons -->
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.colVis.min.js"></script>

<!-- Required for Excel export -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<!-- Required for PDF export (optional) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<style>
    div.dataTables_wrapper div.dataTables_length select {
    width: 50px;
    display: inline-block;
}
</style>


<script>
$(document).ready(function () {

  // Spinner helpers
  function showSpinner() {
    $('#spinnerOverlay').show();
  }

  function hideSpinner() {
    $('#spinnerOverlay').hide();
  }

  // Division → District AJAX with spinner
  $('#divisionDropdown').on('change', function () {
    const divisionId = $(this).val();
    if (divisionId) {
      showSpinner();
      $.ajax({
        url: "<?= base_url('reports/getDistrictsByDivision') ?>",
        data: { division_id: divisionId },
        success: function (response) {
          $('#districtDropdown').html(response).trigger('change');
        },
        complete: function () {
          hideSpinner();
        },
        error: function () {
          alert('Failed to load districts. Please try again.');
          hideSpinner();
        }
      });
    } else {
      $('#districtDropdown').html('<option value="">-- Select District --</option>').trigger('change');
    }
  });

  // Initialize DataTable
  if ($.fn.DataTable.isDataTable('#contractorAnalytics')) {
    $('#contractorAnalytics').DataTable().destroy();
  }

  $('#contractorAnalytics').DataTable({
    dom: '<"top"lfB>rt<"bottom"ip><"clear">',
    buttons: [
      {
        extend: 'excelHtml5',
        title: 'Contractor Analytics',
        filename: '<?=esc(cfg('brand.org_short'), 'js')?>_Contractor_Analytics',
        text: 'Excel',
        exportOptions: {
          columns: ':visible'
        }
      }
    ],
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

    // Show spinner on form submit (skip clear filters)
    document.getElementById('contractorsFilter')?.addEventListener('submit', function (e) {
        if (e.submitter && e.submitter.name === 'clearFilters') return;
        
        e.preventDefault();
        
        var formData = new FormData(this);
        var formDataWithoutExcludedParam = Array.from(formData.entries()).filter(function([key]) {
            return key !== 'contractorAnalytics_length';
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

// Chart download with spinner
async function downloadcontractersChart(type) {
  const chartCard = document.querySelector('#Contractorcountbydivisionsandyear')?.closest('.card.card-success');
  const dropdownMenu = document.querySelector('#downloadMenucontracters')?.nextElementSibling;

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
      link.download = 'Contractors_count_by_Division_Chart.png';
      link.click();
    } else if (type === 'pdf') {
      const { jsPDF } = window.jspdf;
      const pdf = new jsPDF('p', 'pt', 'a4');
      const imgData = canvas.toDataURL('image/png');
      const imgProps = pdf.getImageProperties(imgData);
      const pdfWidth = pdf.internal.pageSize.getWidth();
      const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

      pdf.addImage(imgData, 'PNG', 20, 20, pdfWidth - 40, pdfHeight);
      pdf.save('Contractors_count_by_Division_Chart.pdf');
    }
  } catch (err) {
    console.error("Download error:", err);
  } finally {
    $('#spinnerOverlay').hide();
    dropdownMenu.style.display = '';
  }
}

async function downloadcontractersdistrictChart(type) {
  const chartCard = document.querySelector('#Contractorcountbydistrictandyear')?.closest('.card.card-success');
  const dropdownMenu = document.querySelector('#downloadMenucontractersdistrict')?.nextElementSibling;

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
      link.download = 'Contractors_count_by_District_Chart.png';
      link.click();
    } else if (type === 'pdf') {
      const { jsPDF } = window.jspdf;
      const pdf = new jsPDF('p', 'pt', 'a4');
      const imgData = canvas.toDataURL('image/png');
      const imgProps = pdf.getImageProperties(imgData);
      const pdfWidth = pdf.internal.pageSize.getWidth();
      const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

      pdf.addImage(imgData, 'PNG', 20, 20, pdfWidth - 40, pdfHeight);
      pdf.save('Contractors_count_by_District_Chart.pdf');
    }
  } catch (err) {
    console.error("Download error:", err);
  } finally {
    $('#spinnerOverlay').hide();
    dropdownMenu.style.display = '';
  }
}
</script>
