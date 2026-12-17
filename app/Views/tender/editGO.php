 <!--sidebar-->
 <?php echo view('common/sidebar'); ?>
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-5">
            <h1 class="m-0">Update Govt Order details</h1>
          </div><!-- /.col -->
                    <div class="col-sm-5">
             
          </div><!-- /.col -->
           <div class="col-sm-2">
              
          </div><!-- /.col -->
          
           
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

<?php 
 //pr($departments);
    if(!empty($errors)){
      
       foreach($errors as $v){ ?>
            <div class='alert alert-danger mt-2'>
              <?=$v;?> 
           </div>
           
      <?php }   }
    ?>
    <!-- Main content -->
    <section class="content">
    <form id="createGOFORM"  method="post" action="<?php echo site_url('tender/submiteditGO'); ?>" enctype="multipart/form-data">
    <div class="card">
 <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
    EDIT GOVERNMENT ORDER 
                                                    </h3>
    <div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
    </div>
    <!-- /.card-tools -->
  </div>
  <!-- /.card-header -->
  <div class="card-body">
      <div class="row">
                        
                       <div class="container-fluid">
                    
                       
                        <div class="col-lg-12 col-xs-12">
                             
                                 
                               
                                <div class="row mt-3"> 
                                 <?php
                                // pr($gorders[0]);
                                // pr($package);
                                 ?>
                                
                                <div class="col-lg-4 col-xs-12 ">
                                    <label>Department<span class="text-red">*</span></label>
                                    <select name="department_id" id="department_id" class="form-control">
                                        <option value>Select Department</option>
                                        <?php foreach($departments as $dp){ ?>
                                                            <option <?php if($dp->department_id==$gorders[0]['department_id']){ ?>selected<?php } ?> value="<?=$dp->department_id;?>"><?=$dp->department_name;?></option>
                                                            <?php } ?>
                                    </select>
                                </div>
                                <div class="col-lg-4 col-xs-12 ">
                                    <label>GO Number <span class="text-red">*</span></label>
                                   
                                    <input type="text" required class="form-control" id="go_number" name="go_number" value="<?= isset($gorders[0]['go_number']) && $gorders[0]['go_number'] !== '' ? $gorders[0]['go_number'] : '0'; ?>">

                                </div>
                               
                                <div class="col-lg-4 col-xs-12 ">
                                    <label>GO Date<span class="text-red">*</span></label> 
                                    
                                    <input type="date" required class="form-control" name="go_date" id="go_date" data-target="#go_date" value="<?=formatDateMDYGONew($gorders[0]['go_date']);?>">
                                    
                                  </div>

                                  
                                                          
                                <div class="col-lg-4 col-xs-12  mt-2">
                                    <label>AS Amount<span class="text-red">*</span></label>
                                    <input type="number"  required class="form-control" id="go_amount" name="go_amount" value="<?=$gorders[0]['go_amount'];?>">

                                </div>
                                <div class="col-lg-4 col-xs-12  mt-2">
                                    <!--<label>GO Revised Amount</label>-->
                                    <label>RAS Amount</label>
                                    <input type="number"  class="form-control" id="go_revised_amount" name="go_revised_amount" value="<?=$gorders[0]['go_revised_amount'];?>">

                                </div>
                                <div class="col-lg-4 col-xs-12  mt-2">
                                    <label>Total AS Amount</label>
                                    <input type="number" readonly class="form-control" id="go_final_amount" name="go_final_amount"
                                        value="<?= number_format($gorders[0]['go_amount'] + $gorders[0]['go_revised_amount'], 2, '.', ''); ?>">
                                    <p id="amount-in-words" class="mt-1"></p>
                                </div>



                                <input type="hidden"  class="form-control" id="extensionolddate" name="extensionolddate" value="<?=$gorders[0]['extension_date'];?>">
                                 <div class="col-lg-4 col-xs-12  mt-2">
                                    <label>Upload G.O/AS/RAS<span class="text-red">*</span></label><a target="_blank" href="<?php echo base_url().'/uploads/godocument/'.$gorders[0]['go_attachment']?>"><i class="fa fa-fw fa-file"></i></a>
                                    <input type="file" accept=".pdf" class="form-control validatepdf"  placeholder="Upload GO"  name="userfile">
                                    <span class="pdf-validation-error" style="color:red;"></span>
                                     </div>
                                     
                                    <div class="col-lg-4 col-xs-12 mt-2">
                                    <label for="go_package_number">
                                        No. of Works
                                        <span class="text-red">*</span>
                                        <!--<i class="fas fa-info-circle text-muted" data-bs-toggle="tooltip" data-bs-placement="top" -->
                                        <!--   title="Enter the total number of work packages. Must be at least 1."></i>-->
                                    </label>
                                    <input type="number" required class="form-control gototal" id="go_work_number" 
                                           name="go_work_number" min="1" value="<?=$gorders[0]['go_no_work'];?>"
                                           data-bs-toggle="tooltip" data-bs-placement="top" 
                                           title="Enter the total number of work .">
                                </div>
                                     
                                     
                                     <div class="col-lg-4 col-xs-12  mt-2">
                                    <!--<label>GO Revised Amount</label>-->
                                    <label>No. of Packages<span class="text-red">*</span></label>
                                    <input type="number" required class="form-control" id="go_package_number" name="go_package_number" value="<?=$gorders[0]['go_package_number'];?>">

                                </div>
                                      
                                </div>
                                
                                <!--<div class="generated-buttons" style="margin: 10px;" ></div>-->

                        </div>
                       
                        </div>  </div>   
                        
                        </div>  </div>
                        
    
        <div class="card">
 <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
    PACKAGE DETAILS 
                                                    </h3>
    <div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
    </div>
    <!-- /.card-tools -->
  </div>
  <!-- /.card-header -->
  <div class="card-body">
      <div class="row">
                        
                       <div class="container-fluid">
                    
                       
                        <div class="col-lg-12 col-xs-12">
                             
                                
                                <!--<div class="generated-buttons" style="margin: 10px;" ></div>-->
                                
                                <div class="mb-2 text-end">
  <button id="addPackage" type="button" class="btn btn-primary btn-add-top"><i class="fas fa-plus"></i> Add Package</button>
</div>


<!--<table id="packageTable" class="display table text-center">-->
<table id="packageTable" class="table text-center">

    <thead>
        <tr>
            <th>Remove</th>
            <th>Package</th>
            <th>Work</th>
            <th>Division</th>
            <th>Statistics</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tfoot>
    <tr>
        <th colspan="1" class="text-end">Total</th>
        <th id="package-count">0</th>
        <!--<th colspan="1" class="text-end">Total Work:</th>-->
        <th id="work-total">0</th>
        <th colspan="3"></th>
    </tr>
</tfoot>

    <tbody>
        <?php foreach ($packageWorkList as $item): ?>
        <?php
            $package = $item['package'] ?? '';
            $departmentID = $item['department_id'] ?? ($gorders[0]['department_id'] ?? 0);
            $govtOrderID = $item['govt_order_id'] ?? ($gorders[0]['govt_order_id'] ?? 0);
        ?>
        <tr>
            <input type="hidden" name="id[]" value="<?= $item['id'] ?>"/>
            <td>
    <?php if ($item['status'] === 'Not Created'): ?>
        <button type="button" class="btn btn-sm btn-danger btn-remove">
            <i class="fas fa-times"></i>
        </button>
    <?php else: ?>
        <button type="button" class="btn btn-sm btn-danger" disabled>
            <i class="fas fa-times"></i>
        </button>
    <?php endif; ?>
</td>

            <td>
                <input type="number" name="package[]" class="form-control package-input" value="<?= $package ?>" readonly>
            </td>
            <td>
                <input type="number" name="work[]" class="form-control work-input" value="<?= $item['work'] ?>" min="1">
            </td>
            <td>
                <?php if ($item['status'] === 'Not Created'): ?>
                <select name="division[]" class="form-control division-select">
                    <option value="">Select Division</option>
                    <?php foreach ($divisions as $d1): ?>
                        <option value="<?= $d1->division_id ?>" <?= ($item['division'] == $d1->division_id) ? 'selected' : '' ?>>
                            <?= $d1->division_name ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php else: ?>
                <input type="hidden" name="division[]" value="<?=$item['division']?>" />
                <select class="form-control division-select" disabled>
                    <option value="">Select Division</option>
                    <?php foreach ($divisions as $d1): ?>
                        <option value="<?= $d1->division_id ?>" <?= ($item['division'] == $d1->division_id) ? 'selected' : '' ?>>
                            <?= $d1->division_name ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php endif; ?>
            </td>
            <td class="statics"><?= $item['statics'] ?>/<?= $item['work'] ?></td>
            <td>
                <input type="text" name="status[]" class="form-control status-input" value="<?= $item['status'] ?>" readonly />
            </td>
            <?php
$staticsParts = explode('/', $item['statics']);
$completed = isset($staticsParts[0]) ? (int)$staticsParts[0] : 0;
$total = isset($staticsParts[1]) ? (int)$staticsParts[1] : 0;
$isFullyCompleted = ($completed >= $total);
?>

<td class="action-buttons">
    <?php if ($item['status'] === 'Not Created'): ?>
        <button type="button" 
                class="btn btn-sm btn-primary btn-initiate"
                data-package="<?= $package ?>"
                data-deptid="<?= $departmentID ?>"
                data-gid="<?= $govtOrderID ?>">
            Initiate
        </button>

    <?php elseif ($item['status'] === 'Tender Created' || $item['status'] === 'Tender Published'): ?>
        <?php $completedCount = ($item['work'] ?? 0) - ($item['statics'] ?? 0); ?>
        <?php if ($completedCount < 0 ){ ?>
            <!-- Only show Initiate if not fully completed -->
            <button type="button" 
                    class="btn btn-sm btn-primary btn-initiate"
                    data-package="<?= $package ?>"
                    data-deptid="<?= $departmentID ?>"
                    data-gid="<?= $govtOrderID ?>">
                Initiate
            </button>
        <?php } ?>

        <button type="button" 
                class="btn btn-sm ml-2 btn-success btn-publish"
                data-gid="<?= $govtOrderID ?>"
                data-package="<?= $package ?>">
            View
        </button>
    <?php endif; ?>
</td>


        </tr>
        <?php endforeach; ?>
    </tbody>
</table>


                                 
                        </div>
                       
                        </div>  </div>   
                        
                        </div>  </div>

                        <?php //workTypeGO($subworktype,$subworktypego,1);  ?>
                        <?php  echo view('tender/datesTenderEdit'); ?>




                        <div class="card">
                            
 <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
                                                       NOTIFICATION DOCUMENTS
                                                    </h3>
    <div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
    </div>
    <!-- /.card-tools -->
  </div>
  <!-- /.card-header -->
  <div class="card-body">
      <div class="row">                                                      
                                                
                                         <div class="col-lg-6 col-xs-12 form-group d-none">
                                                <label>BOQ Document</label>  <?php //echo getGOAttachment($gorders[0]['govt_order_id'],$gorders[0]['department_id'],1) ?>
                                                <input type="file" accept=".pdf" class="form-control validatepdf"  name="tender_boq_document" >
                                                <span class="pdf-validation-error" style="color:red;"></span>
                                            </div>

                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender  Document<span class="text-red">*</span></label>  <?php echo getGOAttachment($gorders[0]['govt_order_id'],$gorders[0]['department_id'],2) ?>
                                                <input  type="file" accept=".pdf"  class="form-control validatepdf" name="tender_document" >
                                                <span class="pdf-validation-error" style="color:red;"></span>
                                                <small class="text-danger d-none">Invalid file type. Allowed: PDF, Word, Excel, Image</small>
                                            </div>

                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender Drawings</label>  <?php echo getGOAttachment($gorders[0]['govt_order_id'],$gorders[0]['department_id'],3) ?>
                                                <input  type="file" accept=".pdf, .jpg, .jpeg, .png"  class="form-control validatepdfjpgjpegpng" name="tender_drawings_document" >
                                                <span class="pdf-validation-error" style="color:red;"></span>
                                                <small class="text-danger d-none">Invalid file type. Allowed: PDF, Word, Excel, Image</small>
                                            </div>
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender Conditions <span class="text-red">*</span></label>  <?php echo getGOAttachment($gorders[0]['govt_order_id'],$gorders[0]['department_id'],4) ?>
                                                <input  type="file" accept=".pdf"  class="form-control validatepdf" name="tender_conditions_document"  >
                                                <span class="pdf-validation-error" style="color:red;"></span>
                                                <small class="text-danger d-none">Invalid file type. Allowed: PDF, Word, Excel, Image</small>
                                            </div>
                                            
                                             <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Paper Advertisement<span class="text-red">*</span></label> <?php echo getGOAttachment($gorders[0]['govt_order_id'],$gorders[0]['department_id'],5) ?>
                                                <input type="file" accept=".pdf"  class="form-control validatepdf" name="tender_paper_ad_document" >
                                                <span class="pdf-validation-error" style="color:red;"></span>
                                                <small class="text-danger d-none">Invalid file type. Allowed: PDF, Word, Excel, Image</small>
                                            </div>
                                           
                                         
   </div>                                              
  </div>
  <!-- /.card-body -->
</div>   
                         <div class="col-lg-12 col-xs-12 mt-4">   
                         <div class="text-center">
                         <input type="hidden"  name="wt_batchid" value="<?=$gorders[0]['wt_batchid'];?>">
                                 <input type="hidden"  name="department_id" value="<?=$gorders[0]['department_id'];?>">
                                      <input type="hidden"  class="form-control" id="govt_order_id" name="govt_order_id" value="<?=$gorders[0]['govt_order_id'];?>">
                                <button type="submit" name="button" id="updateButton" value="submit" class="btn btn-success">Update GO</button>
                                <br><br></div></div>
                        </div>
                    </form>


                   
                
            </div>
            </div>
                            
                                 </div>
                               
    </section>
    <!-- /.content -->
 
  <!-- /.content-wrapper -->
   
 </div>
</div>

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


<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- ./wrapper -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery-ui/jquery-ui.min.js"></script>
<style>
.btn-remove {
    color: white !important;
}
.bg-orange {
    background-color: #f57c00 !important; /* or your preferred orange */
}
.form-control:disabled, .form-control[readonly] {
     background-color: white; 
    opacity: 1;
}
#packageTable td.action-buttons {
    text-align: left !important;
}
/* Center all cell text */
  #packageTable th,
  #packageTable td {
    text-align: center !important;
    vertical-align: middle !important;
  }

  #packageTable .division-select {
    min-width: 145px;
    height: 38px;
    white-space: nowrap;
  }

/* Optional: also clear hover effect if needed */
table.dataTable.display tbody tr:hover > .sorting_1,
table.dataTable.order-column.hover tbody tr:hover > .sorting_1 {
    background-color: transparent !important;
}


  /* Make "Status" input look like plain text */
 #packageTable input[name="status[]"], 
#packageTable input[name="package[]"] {
  border: none;
  background: transparent;
  text-align: center;
  box-shadow: none;
  pointer-events: none;
}

</style>
<?php /*
// Legacy unused button generator (commented out)
*/ ?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const allowedExtensions = [
        "pdf", "doc", "docx", "xls", "xlsx", 
        "png", "jpg", "jpeg", "gif"
    ];

    const fileInputs = document.querySelectorAll('input[type="file"]');

    fileInputs.forEach(input => {
        input.addEventListener("change", function () {
            const file = this.files[0];
            const errorMessageEl = this.nextElementSibling;

            if (file) {
                const fileExtension = file.name.split('.').pop().toLowerCase();
                if (!allowedExtensions.includes(fileExtension)) {
                    errorMessageEl.classList.remove('d-none');
                    this.value = ""; // Clear invalid file
                } else {
                    errorMessageEl.classList.add('d-none');
                }
            } else {
                errorMessageEl.classList.add('d-none');
            }
        });
    });
});
</script>

<script>
    function getIndianCurrency(amount) {
        var words = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
            'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen',
            'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        var tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        function convert(n) {
            if (n < 20) return words[n];
            if (n < 100) return tens[Math.floor(n / 10)] + (n % 10 ? ' ' + words[n % 10] : '');
            if (n < 1000) return words[Math.floor(n / 100)] + ' Hundred' + (n % 100 ? ' and ' + convert(n % 100) : '');
            if (n < 100000) return convert(Math.floor(n / 1000)) + ' Thousand' + (n % 1000 ? ' ' + convert(n % 1000) : '');
            if (n < 10000000) return convert(Math.floor(n / 100000)) + ' Lakh' + (n % 100000 ? ' ' + convert(n % 100000) : '');
            return convert(Math.floor(n / 10000000)) + ' Crore' + (n % 10000000 ? ' ' + convert(n % 10000000) : '');
        }

        let number = parseFloat(amount);
        if (isNaN(number) || number === 0) return '';

        let intPart = Math.floor(number);
        let decimalPart = Math.round((number - intPart) * 100);

        let result = convert(intPart) + ' Rupees';
        if (decimalPart > 0) {
            result += ' and ' + convert(decimalPart) + ' Paise';
        }

        return result + ' only';
    }

    function updateAmountInWords() {
        let totalInput = document.getElementById("go_final_amount");
        let wordsDisplay = document.getElementById("amount-in-words");
    
        let amount = parseFloat(totalInput.value);
        if (!isNaN(amount) && amount > 0) {
            let words = getIndianCurrency(amount);
            wordsDisplay.textContent = "(" + words + ")";
        } else {
            wordsDisplay.textContent = "";
        }
    }


    function calculateTotalAmount() {
        let as = parseFloat(document.getElementById("go_amount").value) || 0;
        let ras = parseFloat(document.getElementById("go_revised_amount").value) || 0;
        let total = (as + ras).toFixed(2);
        document.getElementById("go_final_amount").value = total;
        updateAmountInWords();
    }

    // Run when page loads
    document.addEventListener("DOMContentLoaded", function () {
        updateAmountInWords();

        document.getElementById("go_amount").addEventListener("input", calculateTotalAmount);
        document.getElementById("go_revised_amount").addEventListener("input", calculateTotalAmount);
    });
</script>



<?php
// Generate the division options once and pass it to JS
$divisionOptionsList = '<option value="">Select Division</option>';
foreach ($divisions as $d1) {
    $divisionOptionsList .= '<option value="' . $d1->division_id . '">' . $d1->division_name . '</option>';
}
?>

<!-- Hidden inputs for department and GO ID (ensure these are populated from server-side PHP) -->
<input type="hidden" id="department_id" value="<?= $departmentID ?>">
<input type="hidden" id="govt_order_id" value="<?= $govtOrderID ?>">

<script>
    let initialForm = $('form').serialize();

    // Function to check if the form has changed
    function isFormChanged() {
        return $('form').serialize() !== initialForm;
    }
const divisionOptionsList = `<?= addslashes($divisionOptionsList) ?>`;
let packageTable;
let usedPackageNumbers = new Set();
let isUpdating = false;


function getNextAvailablePackageNumber() {
    let i = 1;
    while (usedPackageNumbers.has(i)) i++;
    usedPackageNumbers.add(i);
    return i;
}

function releasePackageNumber(num) {
    usedPackageNumbers.delete(num);
}


function updateStatics() {
    if (isUpdating) return;
    isUpdating = true;

    const maxWorks = parseInt($('#go_work_number').val()) || 0;
    let total = 0;

    $('#packageTable tbody tr').each(function () {
        const row = $(this);
        const workInput = row.find('.work-input');
        const staticsCell = row.find('.statics');

        const newWork = parseInt(workInput.val()) || 0;
        total += newWork;

        let [completed, prevTotal] = staticsCell.text().trim().split('/').map(Number);
        if (isNaN(completed)) completed = 0;
        if (isNaN(prevTotal)) prevTotal = 0;

        // ❌ Prevent completed > new work
        if (completed > newWork && workInput.val() !== '') {
    // Auto-adjust to completed count
    workInput.val(completed);

    // Update the statics cell
    staticsCell.text(`${completed}/${completed}`);

    Swal.fire({
        icon: 'warning',
        title: 'Adjusted Automatically',
        text: `Work count updated to match completed (${completed}).`,
    });

    isUpdating = false;
    return;
}



        // ✅ Keep completed value unchanged
        staticsCell.text(`${completed}/${newWork}`);
    });

    // Prevent total from exceeding go_work_number
    if (total > maxWorks && lastEditedRow) {
        let correctedTotal = 0;

        $('#packageTable tbody tr').not(lastEditedRow).each(function () {
            correctedTotal += parseInt($(this).find('.work-input').val()) || 0;
        });

        const remaining = maxWorks - correctedTotal;
        const safeVal = remaining > 0 ? remaining : 0;

        const workInput = lastEditedRow.find('.work-input');
        workInput.val(safeVal);

        const staticsCell = lastEditedRow.find('.statics');
        let [completed] = staticsCell.text().trim().split('/').map(Number);
        if (completed > safeVal) completed = safeVal;

        staticsCell.text(`${completed}/${safeVal}`);

        Swal.fire({
            icon: 'warning',
            title: 'Exceeded Work Limit',
            text: `Work count exceeded. Auto-adjusted to fit the limit.`,
        });
    }

    applyStatusColor();
    isUpdating = false;
}




let lastEditedRow = null; // Global tracker for last edited row

// This should be placed outside the function (already shared earlier)
$('#packageTable').on('input', '.work-input', function () {
    lastEditedRow = $(this).closest('tr'); // Track the last edited row
    updateStatics();
});


function updateActionButtons(departmentID, govtOrderID) {
    $('#packageTable tbody tr').each(function () {
        const row = $(this);
        const status = row.find('.status-input').val().trim();
        const actionCell = row.find('.action-buttons');
        const packageNo = row.find('.package-input').val();
        const staticsText = row.find('.statics').text().trim();
        const [completed, total] = staticsText.split('/').map(Number);

        actionCell.empty();

        if (!packageNo) return;

        const isFullyCompleted = completed >= total;

        const initiateBtn = `<button type="button" class="btn btn-sm btn-primary btn-initiate"
                                data-package="${packageNo}" data-deptid="${departmentID}" data-gid="${govtOrderID}">
                                Initiate
                            </button>`;

        const publishBtn = `<button type="button" class="btn btn-sm ml-2 btn-success btn-publish"
                                data-gid="${govtOrderID}" data-package="${packageNo}">
                                View
                            </button>`;

        if (status === 'Not Created') {
            actionCell.append(initiateBtn);
        } else if (status === 'Tender Created' || status === 'Tender Published') {
            if (!isFullyCompleted) {
                actionCell.append(initiateBtn);
            }
            actionCell.append(publishBtn);
        }
    });
}


function addRow(packageNumber = null, work = '', division = '', status = 'Not Created', statics = '0/0') {
    const maxWorks = parseInt($('#go_work_number').val()) || 0;
    const maxPackages = parseInt($('#go_package_number').val()) || 0;
    const currentRows = packageTable.rows().count();

    if (currentRows >= maxPackages) {
        Swal.fire({
            icon: 'error',
            title: 'Maximum Packages Reached',
            text: `Can't add more than ${maxPackages} packages.`,
        });
        return;
    }

    if (maxPackages > maxWorks) {
        Swal.fire({
            icon: 'error',
            title: 'Invalid Input',
            text: 'No. of Packages cannot be more than No. of Works.',
        });
        return;
    }

    const pkgNumber = packageNumber ?? getNextAvailablePackageNumber();

    const row = $(
        `<tr>
            <input type="hidden" name="id[]" value=""/>
            <td>
                <button type="button" class="btn btn-sm btn-danger btn-remove"><i class="fas fa-times"></i></button>
            </td>
            <td>
                <input type="number" name="package[]" class="form-control package-input" value="${pkgNumber}" readonly>
            </td>
            <td>
                <input type="number" name="work[]" class="form-control work-input" value="${work}" min="1">
            </td>
            <td>
                <select name="division[]" class="form-control division-select">
                    ${divisionOptionsList}
                </select>
            </td>
            <td class="statics">${statics}</td>
            <td>
                <input type="text" name="status[]" class="form-control status-input" value="${status}" readonly />
            </td>
            <td class="action-buttons"></td>
        </tr>`
    );

    packageTable.row.add(row).draw(false);

    // Select division value
    if (division) {
        row.find('select.division-select').val(division);
    }

    updateStatics();
}




function applyStatusColor() {
    $('#packageTable tbody tr').each(function () {
        const $row = $(this);
        const $statusInput = $row.find('input[name="status[]"]');
        const $staticsCell = $row.find('.statics');
        const staticsText = $staticsCell.text().trim();
        const status = $statusInput.val().trim();

        const [completed, total] = staticsText.split('/').map(Number);

        $statusInput.removeClass('bg-secondary bg-warning bg-info bg-success bg-orange text-white text-dark');

        if (status === 'Not Created') {
            $statusInput.addClass('bg-secondary text-white'); // Gray
        } else if (status === 'Tender Created') {
            if (completed === total) {
                $statusInput.addClass('bg-info text-white'); // Blue
            } else {
                $statusInput.addClass('bg-orange text-white'); // Orange
            }
        } else if (status === 'Tender Published') {
            if (completed === total) {
                $statusInput.addClass('bg-success text-white'); // Green
            } else {
                $statusInput.addClass('bg-warning text-dark'); // Yellow
            }
        }
    });
}


$(document).ready(function () {
    const deptID = $('#department_id').val();
    const goID = $('#govt_order_id').val();
    
    $('.package-input').each(function () {
        const val = parseInt($(this).val());
        if (!isNaN(val)) {
            usedPackageNumbers.add(val);
        }
    });  

packageTable = $('#packageTable').DataTable({
    paging: false,
    searching: true,
    ordering: true,
    info: true,
    autoWidth: false,
    stripeClasses: [], // <--- ADD THIS to disable zebra striping
    
  order: [[1, 'asc']],
    
    columnDefs: [
    {
        targets: [1, 2, 3, 5], // Package, Work, Division, Status
        orderable: true,
        render: function (data, type, row, meta) {
            if (type === 'sort' || type === 'type') {
                const div = document.createElement('div');
                div.innerHTML = data;

                const input = div.querySelector('input');
                const select = div.querySelector('select');

                if (input) return input.value.trim().toLowerCase();
                if (select) return select.options[select.selectedIndex].text.trim().toLowerCase();

                return data;
            }
            return data;
        }
    }
],


    drawCallback: function () {
        applyStatusColor(); // ✅ Still working
        const deptID = $('#department_id').val();
        const goID = $('#govt_order_id').val();
        updateActionButtons(deptID, goID); // ✅ Still working
    },

    footerCallback: function (row, data, start, end, display) {
        const api = this.api();
        let totalWork = 0;
        let packageCount = 0;

        api.rows({ page: 'current' }).every(function () {
            const rowNode = this.node();
            const workInput = $(rowNode).find('.work-input').val();
            totalWork += parseInt(workInput) || 0;
            packageCount++;
        });

        $('#work-total').text(totalWork);
        $('#package-count').text(packageCount);
    }
});





    // Load existing data if editing
    const existingData = window.editPackageData || [];
    if (existingData.length > 0) {
    existingData.forEach(pkg => {
        addRow(parseInt(pkg.package), pkg.work, pkg.division, pkg.status, true);
    });

    // Important: After rows are added, update statics
    setTimeout(() => updateStatics(), 100); // slight delay ensures DOM is ready
}


    // Add package button
    $('.btn-add-top').on('click', function () {
        addRow();
    });

    // Remove row
    $('#packageTable').on('click', '.btn-remove', function () {
        const row = $(this).closest('tr');
        const pkgNum = parseInt(row.find('.package-input').val());

        Swal.fire({
            icon: 'warning',
            title: 'Confirm Package Deletion',
            text: `Delete Work Package ${pkgNum}?`,
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if (result.isConfirmed) {
                releasePackageNumber(pkgNum);
                packageTable.row(row).remove().draw(false);
                updateStatics();
                updateActionButtons(deptID, goID);
            }
        });
    });

    // Update statics when work is edited
    $('#packageTable').on('input', '.work-input', function () {
        updateStatics();
    });

    // Restrict max packages and works
    $('#go_package_number, #go_work_number').on('change', function () {
        const packages = parseInt($('#go_package_number').val()) || 0;
        const works = parseInt($('#go_work_number').val()) || 0;
        const currentPackages = packageTable.rows().count();

        if (packages > works) {
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Entry',
                text: 'No. of Packages cannot exceed No. of Works.',
            });
            $('#go_package_number').val(works);
            return;
        }

        if (packages < currentPackages) {
            Swal.fire({
                icon: 'warning',
                title: 'Package Count Reduced',
                text: `You currently have ${currentPackages} packages. Please remove ${currentPackages - packages} row(s).`,
            });
            $('#go_package_number').val(currentPackages);
        }
    });

    // Handle Initiate click
    
    $(document).on('click', '.btn-initiate', function () {
        if (isFormChanged()) {
            Swal.fire({
                icon: 'warning',
                title: 'Are you sure?',
                text: 'Are you sure you want to leave without saving?',
                showCancelButton: true,
                confirmButtonText: 'Continue',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    const packageNo = $(this).data('package');
                    const deptID = $(this).data('deptid');
                    const gid = $(this).data('gid');
                    initiateFromGO(deptID, gid, packageNo);
                }else{
                    return;
                }
            });
        }else{
            const packageNo = $(this).data('package');
                    const deptID = $(this).data('deptid');
                    const gid = $(this).data('gid');
                    initiateFromGO(deptID, gid, packageNo);
        }
    });
    
    function initiateFromGO(deptID, gid, packageNo){
        var postForm = { //Fetch form data
                        'department_id' : deptID,
                        'tender_govt_id' : gid,
                        'packagename' : packageNo
                    };
                    $.ajax({
                        url:"<?php echo base_url('/initiateFromGO') ?>",
                        method:"post",
                        data : postForm,
                        success:function(data1)
                        {
                            window.location.href = '<?php echo base_url('/tender/create') ?>';
                        }
                    });
    }

    // Handle Publish click
    $(document).on('click', '.btn-publish', function () {
        if (isFormChanged()) {
            Swal.fire({
                icon: 'warning',
                title: 'Are you sure?',
                text: 'Are you sure you want to leave without saving?',
                showCancelButton: true,
                confirmButtonText: 'Continue',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    const packageNo = $(this).data('package');
                    const gid = $(this).data('gid');
                    window.location.href = `/viewTendersByGO/${gid}/${packageNo}`;
                }else{
                    return;
                }
            });
        }else{
            const packageNo = $(this).data('package');
            const gid = $(this).data('gid');
            window.location.href = `/viewTendersByGO/${gid}/${packageNo}`;
        }
    });
});


// $('#createGOFORM').on('submit', function (e) {
//     let valid = true;

//     $('#packageTable tbody tr').each(function () {
//         const packageNo = $(this).find('.package-input').val();
//         const work = parseInt($(this).find('.work-input').val()) || 0;
//         const division = $(this).find('.division-select').val();
//         const statics = $(this).find('.statics').text().trim();
//         const [completed, total] = statics.split('/').map(Number);

//         if (!work || work <= 0) {
//             Swal.fire({
//                 icon: 'warning',
//                 title: 'No. of Works Missing',
//                 text: `Please enter No. of Works in Package ${packageNo}.`,
//             });
//             valid = false;
//             return false;
//         }

//         if (!division) {
//             Swal.fire({
//                 icon: 'warning',
//                 title: 'Division Missing',
//                 text: `Please select a division in Package ${packageNo}.`,
//             });
//             valid = false;
//             return false;
//         }

//         if (completed > work) {
//             Swal.fire({
//                 icon: 'error',
//                 title: 'Invalid Statics',
//                 text: `In Package ${packageNo}, completed (${completed}) cannot be more than total work (${work}).`,
//             });
//             valid = false;
//             return false;
//         }
//     });

//     if (!valid) {
//         e.preventDefault();
//         return;
//     }

//     $('#spinnerOverlay').show();
// });

$('#createGOFORM').on('submit', function (e) {
    e.preventDefault(); // Prevent form submission initially

    let valid = true;

    $('#packageTable tbody tr').each(function () {
        const packageNo = $(this).find('.package-input').val() || 'Unknown';
        const work = parseInt($(this).find('.work-input').val()) || 0;
        const division = $(this).find('.division-select').val();
        const statics = $(this).find('.statics').text().trim();
        const [completed, total] = statics.split('/').map(Number);

        if (!work || work <= 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No. of Works Missing',
                text: `Please enter No. of Works in Package ${packageNo}.`,
            });
            valid = false;
            return false; // Break .each loop
        }

        if (!division) {
            Swal.fire({
                icon: 'warning',
                title: 'Division Missing',
                text: `Please select a division in Package ${packageNo}.`,
            });
            valid = false;
            return false;
        }

        if (completed > work) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Statics',
                text: `In Package ${packageNo}, completed (${completed}) cannot be more than total work (${work}).`,
            });
            valid = false;
            return false;
        }
    });

    if (valid) {
        $('#spinnerOverlay').show();
        this.submit(); // Submit the form only after validation
    }
});



</script>
