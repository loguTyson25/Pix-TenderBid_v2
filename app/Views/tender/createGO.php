 <!--sidebar-->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css">
 <?php echo view('common/sidebar'); ?>
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-5">
            <h1 class="m-0">Enter Govt Order details</h1>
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
    <form  method="post" id="createGOFORM" action="<?php echo site_url('tender/submitGO'); ?>" enctype="multipart/form-data">
    
    <div class="card">
 <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
    GOVERNMENT ORDER 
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
                                <div class="col-lg-4 col-xs-12 ">
                                    <label>Department<span class="text-red">*</span></label>
                                    <select name="department_id" id="department_id" class="form-control" required>
                                        <option value>Select Department</option>
                                        <?php foreach($departments as $dp){ ?>
                                                            <option value="<?=$dp->department_id;?>"><?=$dp->department_name;?></option>
                                                            <?php } ?>
                                    </select>
                                </div>
                                <div class="col-lg-4 col-xs-12 ">
                                    <label>GO Details<span class="text-red">*</span></label>
                                    <input required type="text"  class="form-control" id="go_number" name="go_number" value>
                                </div>
                                
                                <div class="col-lg-4 col-xs-12 ">
                                    <label>GO Date<span class="text-red">*</span></label> 
                                    
                                    <!--<input type="datetime-local" required class="form-control" name="go_date" id="go_date"   value="">-->
                                    <input type="date" required class="form-control" name="go_date" id="go_date"   value="">
                                    
                                  </div>
                                <div class="col-lg-4 col-xs-12  mt-2">
                                    <label>AS Amount<span class="text-red">*</span></label>
                                    <input type="number" required class="form-control gototal" id="go_amount" name="go_amount" value>

                                </div>
                                <div class="col-lg-4 col-xs-12  mt-2">
                                    <label>RAS Amount</label>
                                    <input type="number"  class="form-control gototal" id="go_revised_amount" name="go_revised_amount" value>
 
                                </div>
                                <div class="col-lg-4 col-xs-12  mt-2">
                                    <label>Total AS Amount</label>
                                    <input type="number" readonly class="form-control" id="go_final_amount" name="go_final_amount" value>
                                    <p id="amount-in-words" class="mt-1"></p>
                                </div>

                                 <div class="col-lg-4 col-xs-12  mt-2">
                                    <label>Upload G.O/AS/RAS<span class="text-red">*</span></label>
                                    <input type="file" required class="form-control validatepdf" accept=".pdf" placeholder="Upload GO"  name="userfile">
                                    <span class="pdf-validation-error" style="color:red;"></span>
                                     </div>
                                <!--     <div class="col-lg-4 col-xs-12  mt-2">-->
                                <!--    <label>No. of Works / Packages <span class="text-red">*</span></label>-->
                                <!--    <input type="number"  required class="form-control gototal" id="go_package_number" name="go_package_number"  min="1" value>-->
                                <!--</div>-->
                                
                               <div class="col-lg-4 col-xs-12 mt-2">
                                    <label for="go_work_number">
                                        No. of Works
                                        <span class="text-red">*</span>
                                        <i class="fas fa-info-circle text-muted" data-bs-toggle="tooltip" data-bs-placement="top" 
                                           title="Enter the total number of work packages. Must be at least 1."></i>
                                    </label>
                                    <input type="number" required class="form-control gototal" id="go_work_number" 
                                           name="go_work_number" min="1" value
                                           data-bs-toggle="tooltip" data-bs-placement="top" 
                                           title="Enter the total number of work .">
                                </div>
<!--                                <div class="col-lg-4 col-xs-12 mt-2">-->
<!--                                    <label for="go_package_number">-->
<!--                                        No. of Packages -->
<!--                                        <span class="text-red">*</span>-->
<!--                                        <i class="fas fa-info-circle text-muted" data-bs-toggle="tooltip" data-bs-placement="top" -->
<!--                                           title="Enter the total number of work packages. Must be at least 1."></i>-->
<!--                                    </label>-->
<!--                                    <input type="number" required class="form-control gototal" id="go_package_number" -->
<!--                                           name="go_package_number" min="1" value-->
<!--                                           data-bs-toggle="tooltip" data-bs-placement="top" -->
<!--                                           title="Enter the total number of packages.">-->
<!--                                </div>-->
                             
                                 
<!--                        </div>-->
<!--<div class="generated-buttons" style="margin: 10px;" ></div>-->
<!--<table id="workTable" class="display mt-4" style="width:100%">-->
<!--    <thead>-->
<!--        <tr>-->
<!--            <th>Package</th>-->
<!--            <th>Count</th>-->
<!--            <th>Division</th>-->
<!--            <th>Stattics</th>-->
<!--            <th>Status</th>-->
<!--            <th>Action</th>-->
<!--        </tr>-->
<!--    </thead>-->
<!--    <tbody></tbody>-->
<!--</table>-->


<div class="col-lg-4 col-xs-12 mt-2">
    <label for="go_package_number">
        No. of Packages 
        <span class="text-red">*</span>
        <i class="fas fa-info-circle text-muted" data-bs-toggle="tooltip" data-bs-placement="top" 
           title="Enter the total number of work packages. Must be at least 1."></i>
    </label>
    <input type="number" required class="form-control gototal" id="go_package_number" 
           name="go_package_number" min="1"
           data-bs-toggle="tooltip" data-bs-placement="top" 
           title="Enter the total number of packages.">
</div>

<!-- Add Row Button -->
<!--<div class="generated-buttons mt-3">-->
<!--    <button type="button" class="btn btn-primary" id="addRowBtn">Add Row</button>-->
<!--    <span id="packageError" class="text-danger ms-3" style="display:none;"></span>-->
<!--</div>-->

<!-- Table -->
<!--<table id="workTable" class="table table-striped display mt-4" style="width:100%">-->
<!--    <thead>-->
<!--        <tr>-->
<!--            <th>Package</th>-->
<!--            <th>Count</th>-->
<!--            <th>Division</th>-->
<!--            <th>Statics</th>-->
<!--            <th>Status</th>-->
<!--            <th>Action</th>-->
<!--        </tr>-->
<!--    </thead>-->
<!--    <tbody></tbody>-->
<!--</table>-->
<!--<div class="mb-2 text-end">-->
<!--  <button type="button" class="btn btn-primary btn-add-top"><i class="fas fa-plus"></i> Add Package</button>-->
<!--</div>-->
<!--<table id="packageTable" class="display">-->
<!--    <thead>-->
<!--        <tr>-->
<!--            <th>Action</th>-->
<!--            <th>Package</th>-->
<!--            <th>Work</th>-->
<!--            <th>Division</th>-->
<!--            <th>Statics</th>-->
<!--            <th>Status</th>-->
<!--        </tr>-->
<!--    </thead>-->
<!--    <tbody></tbody>-->
<!--</table>-->


                        </div>
                        </div>                                                            
                        </div>                                                            
                        </div>
                        </div>   
                        </div>
                        
                        
                        
                        
    <!--PACKAGE DETAILS                    -->
    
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
                             
                                 
                                
                                <div class="row mt-3"> 
<div class="mb-2 text-end">
  <button type="button" class="btn btn-primary btn-add-top"><i class="fas fa-plus"></i> Add Package</button>
</div>
<table id="packageTable" class="table text-center">
    <thead>
        <tr>
            <th>Action</th>
            <th>Package</th>
            <th>Work</th>
            <th>Division</th>
            <th>Statistics</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>


                        </div>
                        </div>                                                            
                        </div>                                                            
                        </div>
                        </div>   
                        </div>
    
    
                     <!-- WORK TYPE DETAILS -->   
                     <?php //workTypeGO($subworktype);  ?>
                         
                      <!-- Dates details view --> 
                     <?php // echo view('tender/datesTender'); ?>

                                                                
<div class="card">

 <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
                                                       NOTIFICATION DETAILS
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
    <!--                                            <div class="col-lg-6 mt-2">-->
    <!--    <label>Tender Notification Details<span class="text-red">*</span></label>-->
    <!--    <input required  type="text" class="form-control" name="tender_notofication_details"  id="tender_notofication_details" value="">-->
    <!--</div>-->
                                         <div class="col-lg-6 col-xs-12 form-group d-none">
                                                <label>tender Notification Details<span class="text-red">*</span></label>
                                                <input type="Text" class="form-control"  name="tender_notif_details" >
                                            </div>

                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Notification Date<span class="text-red">*</span></label>
                                                <input  type="date" required class="form-control" name="notfi_date" id="notfi_date">
                                            </div>

                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <!--<label>Tender Drawings<span class="text-red">*</span></label>-->
                                                <label>Tender Period From<span class="text-red">*</span></label>
                                                <input  type="date" required class="form-control" name="tender_period_from" id="tender_period_from">
                                            </div>
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender Period To<span class="text-red">*</span></label>
                                                <input  type="date" required class="form-control" name="tender_period_to" id="tender_period_to">
                                            </div>
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Pre Bid Meeting Date<span class="text-red">*</span></label>
                                                
                                                <input  type="date" required class="form-control" name="meeting_date" id="meeting_date">
                                            </div>
                                            
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Pre Bid Meeting Invite Link<span class="text-red">*</span></label>
                                                <div class="input-group mb-3">
                                                  <span class="input-group-text" id="basic-addon3">http://</span>
                                                  <input type="text" class="form-control"  name="meeting_link" >
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Last Date for Submission<span class="text-red">*</span></label>
                                                <input  type="date" required class="form-control" name="submissing_date" id="submissing_date">
                                            </div>
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender Opening Date<span class="text-red">*</span></label>
                                                <input  type="date" required class="form-control" name="opening_date" id="opening_date">
                                            </div>
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender Extension Date</label>
                                                <input  type="date" class="form-control" name="extension_date" id="extension_date">
                                            </div>
                                           
                                         
   </div>                                              
  </div>
  <!-- /.card-body -->
</div>  

<script>
    $(document).ready(function(){
        
        $(document).on("input", "#notfi_date", function(){
            const $from = $(this);
            const fromDate = $from.val();
            const $to = $('#tender_period_from');
            const $fieldsToReset = $('#tender_period_from, #tender_period_to, #meeting_date, #submissing_date, #opening_date, #extension_date');
            updateDate($from, fromDate, $to, $fieldsToReset);
        });
        
        $(document).on("input", "#tender_period_from", function () {
            const $from = $(this);
            const fromDate = $from.val();
            const $to = $('#tender_period_to');
            const $fieldsToReset = $('#tender_period_to, #meeting_date, #submissing_date, #opening_date, #extension_date');
            updateDate($from, fromDate, $to, $fieldsToReset);
        });
        
        $(document).on("input", "#tender_period_to", function(){
            const $from = $(this);
            const fromDate = $from.val();
            const $to = $('#submissing_date');
            const $fieldsToReset = $('#meeting_date, #submissing_date, #opening_date, #extension_date');
            updateDate($from, fromDate, $to, $fieldsToReset);
        });
        
        $(document).on("input", "#submissing_date", function(){
            const $from = $(this);
            const fromDate = $from.val();
            const $to = $('#opening_date, #extension_date');
            const extensionDate = $('#extension_date').val();
            const $fieldsToReset = $('#opening_date, #extension_date');
            if (!fromDate) {
               $fieldsToReset.val('').attr('min', '');
               return;
            }
            
            let nextDate;
            if (extensionDate == '') {
                nextDate = new Date(fromDate);
            } else {
                const newdate = new Date(fromDate);
                newdate.setDate(newdate.getDate() + 1);
                const minToDateNew = newdate.toISOString().split('T')[0];
                $('#extension_date').attr('min', minToDateNew);
                nextDate = new Date(extensionDate);
            }
            
            nextDate.setDate(nextDate.getDate() + 1);

            const minToDate = nextDate.toISOString().split('T')[0];
            $('#opening_date').val('').attr('min', minToDate);

            const toDate = $('#extension_date').val();
            if (toDate && fromDate > toDate) {
                const nextDay = new Date(fromDate);
                nextDay.setDate(nextDay.getDate() + 1);
                const minDateStr = nextDay.toISOString().split('T')[0];
                $fieldsToReset.val('').attr('min', minDateStr);
            }else{
                $('#extension_date').attr('min', minToDate);
            }
        });
        
        $(document).on("input", "#extension_date", function () {
            const $extensionDate = $(this);
            const extensionVal = $extensionDate.val();
            const $openingDate = $('#opening_date');
            const $fieldsToReset = $openingDate;

            const setMinDate = (date) => {
                if (date) {
                    const nextDay = new Date(date);
                    nextDay.setDate(nextDay.getDate() + 1);
                    const minDateStr = nextDay.toISOString().split('T')[0];
                    $fieldsToReset.val('').attr('min', minDateStr);
                } else {
                    $fieldsToReset.val('').attr('min', '');
                }
            };

            if (!extensionVal) {
                setMinDate($("#submissing_date").val());
                return;
            }

            setMinDate(extensionVal);

            const openingVal = $openingDate.val();
            if (openingVal && extensionVal > openingVal) {
                $fieldsToReset.val('');
            }
        });

        
        $(document).on("input", "#tender_period_from, #tender_period_to", function(){
            const tenderPeriodFrom = $("#tender_period_from").val();
            const tenderPeriodTo = $("#tender_period_to").val();
            if(tenderPeriodFrom && tenderPeriodTo){
                $('#meeting_date').attr('min', tenderPeriodFrom).attr('max', tenderPeriodTo);
            }else{
                $('#meeting_date').val('');
            }
        });
        
        function updateDate($from, fromDate, $to, $fieldsToReset){
            if (!fromDate) {
               $fieldsToReset.val('').attr('min', '');
               return;
            }

            const nextDate = new Date(fromDate);
            nextDate.setDate(nextDate.getDate() + 1);

            const minToDate = nextDate.toISOString().split('T')[0];
            $to.attr('min', minToDate);

            const toDate = $to.val();
            if (toDate && fromDate > toDate) {
                const nextDay = new Date(fromDate);
                nextDay.setDate(nextDay.getDate() + 1);
                const minDateStr = nextDay.toISOString().split('T')[0];
                $fieldsToReset.val('').attr('min', minDateStr);
            }
        }
        
    });
</script>


                                                    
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
                                                
                                        
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender  Document<span class="text-red">*</span></label>
                                                <input  type="file" accept=".pdf" required class="form-control validatepdf" name="tender_document" >
                                                <span class="pdf-validation-error" style="color:red;"></span>
                                                <small class="text-danger d-none">Invalid file type. Allowed: PDF, Word, Excel, Image</small>
                                            </div>

                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender Drawings</label>
                                                <input  type="file" accept=".pdf, .jpg, .jpeg, .png" class="form-control validatepdfjpgjpegpng" name="tender_drawings_document" >
                                                <span class="pdf-validation-error" style="color:red;"></span>
                                                <small class="text-danger d-none">Invalid file type. Allowed: PDF, Word, Excel, Image</small>
                                            </div>
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender Conditions<span class="text-red">*</span> </label>
                                                <input  type="file" accept=".pdf" required class="form-control validatepdf" name="tender_conditions_document"  >
                                                <span class="pdf-validation-error" style="color:red;"></span>
                                                <small class="text-danger d-none">Invalid file type. Allowed: PDF, Word, Excel, Image</small>
                                            </div>
                                                   <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Paper Advertisement <span class="text-red">*</span></label>
                                                <input type="file" accept=".pdf" required  class="form-control validatepdf" name="tender_paper_ad_document" >
                                                <span class="pdf-validation-error" style="color:red;"></span>
                                                <small class="text-danger d-none">Invalid file type. Allowed: PDF, Word, Excel, Image</small>
                                            </div>
                                           
                                         
   </div>                                              
  </div>
  <!-- /.card-body -->
</div>
<!-- /.card -->                                                      
    
                        
                         <div class="col-lg-12 col-xs-12 mt-4">   
                                  <div class="text-center">
                                <!--<button type="submit" name="submit" value="submit" class="btn btn-success btn-lg">Submit GO</button>-->
                                <!-- rename or remove the name/id that collides with “submit” -->
                                    <button type="submit" name="go_submit" class="btn btn-success btn-lg">Submit GO</button>
                                <br><br> </div></div>
                        </div>
                        
                   
                
            </div>
            </form>
            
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

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- ./wrapper -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery-ui/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<!--<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>-->

<?php
// Generate the division options once and pass it to JS
$divisionOptions = '<option value="">Select Division</option>';
foreach ($divisions as $d1) {
    $divisionOptions .= '<option value="' . $d1->division_id . '">' . $d1->division_name . '</option>';
}
?>
<style>
.btn-remove,
.btn-add-row {
    color: white !important;
}
.form-control:disabled, .form-control[readonly] {
     background-color: white; 
    opacity: 1;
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
<script>
const divisionOptions = `<?= addslashes($divisionOptions) ?>`;
let packageTable;
let usedPackageNumbers = new Set(); // Track assigned numbers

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
    let total = 0;
    let maxWorks = parseInt($('#go_work_number').val()) || 0;
    let lastRow = null;
    let lastWorkInput = null;
    let previousTotal = 0;

    // Loop to calculate total and track last row
    $('#packageTable tbody tr').each(function () {
        const workInput = $(this).find('.work-input');
        const workVal = workInput.val();
        const work = parseInt(workVal);

        if (!isNaN(work) && work > 0) {
            total += work;
            $(this).find('.statics').text(`0/${work}`);
            lastRow = $(this);
            lastWorkInput = workInput;
        } else {
            $(this).find('.statics').text(`0/0`);
        }
    });

    if (total > maxWorks && lastWorkInput && lastRow) {
        // Calculate previous total without last row
        let correctedTotal = 0;
        $('#packageTable tbody tr').not(lastRow).each(function () {
            const val = parseInt($(this).find('.work-input').val()) || 0;
            correctedTotal += val;
        });

        const remaining = maxWorks - correctedTotal;
        const safeVal = remaining > 0 ? remaining : 0;

        // Reset last row value
        lastWorkInput.val(safeVal);
        lastRow.find('.statics').text(`0/${safeVal}`);

        Swal.fire({
            icon: 'warning',
            title: 'Exceeded Work Limit',
            text: `Work count exceeded. Auto-adjusted to fit the limit.`,
        });

        // Recalculate after fixing
        //updateStatics();
    }
}






function addRow() {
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

    const packageNumber = getNextAvailablePackageNumber();

    const row = $(`
        <tr>
            <td class="gap-1">
                <button type="button" class="btn btn-sm btn-danger btn-remove">
  <i class="fas fa-times"></i>
</button>


            </td>
            <td><input type="number" name="package[]" class="form-control package-input" value="${packageNumber}" readonly></td>
            <td><input type="number" name="work[]" class="form-control work-input"></td>
            <td>
                <select name="division[]" class="form-control division-select">
                    ${divisionOptions}
                </select>
            </td>
            <td class="statics">0/0</td>
            <td><input type="text" name="status[]" value="Not Created" readonly/></td>
        </tr>
    `);

    packageTable.row.add(row).draw(false);
    updateStatics();
}



$(document).ready(function () {
    packageTable = $('#packageTable').DataTable({
    paging: false,
    searching: false,
    info: false,
    stripeClasses: [], // <--- ADD THIS to disable zebra striping
    createdRow: function (row, data, dataIndex) {
        // Remove any default classes added
        $(row).removeClass('odd even');
    }
});

    // ✅ Top Add Button
    $('.btn-add-top').on('click', function () {
        addRow();
    });

    // ✅ Add Button Inside Row
    $('#packageTable').on('click', '.btn-add-row', function () {
        addRow();
    });

    // ❌ Remove Row with Confirm
    $('#packageTable').on('click', '.btn-remove', function () {
        const row = $(this).closest('tr');
        const pkgNum = parseInt(row.find('.package-input').val());

        Swal.fire({
            icon: 'warning',
            title: 'Confirm Package Deletion',
            text: `Delete Work Package #${pkgNum}?`,
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if (result.isConfirmed) {
                releasePackageNumber(pkgNum);
                packageTable.row(row).remove().draw(false);
                updateStatics();
            }
        });
    });

    // 📊 Update Statics on Change
    $('#packageTable').on('input', '.work-input', function () {
        updateStatics();
    });

    // 🔄 Validate Package Count <= Work Count
    $('#go_package_number, #go_work_number').on('change', function () {
        const packages = parseInt($('#go_package_number').val()) || 0;
        const works = parseInt($('#go_work_number').val()) || 0;
        if (packages > works) {
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Entry',
                text: 'No. of Packages cannot exceed No. of Works.',
            });
            $('#go_package_number').val(works);
        }
    });

    // ▶️ Preload Initial Packages
    const initPackages = parseInt($('#go_package_number').val()) || 0;
    for (let i = 0; i < initPackages; i++) {
        addRow();
    }
    

// $('#createGOFORM').on('submit', function (e) {
//     e.preventDefault();

//     let valid = true;

//     $('#packageTable tbody tr').each(function () {
//         const packageNo = $(this).find('.package-input').val() || 'Unknown'; // Adjust selector if needed
//         const work = $(this).find('.work-input').val();
//         const division = $(this).find('.division-select').val();

//         if (!work || parseInt(work) <= 0) {
//             Swal.fire({
//                 icon: 'warning',
//                 title: 'No. of Works Missing',
//                 text: `Please enter No. of Works value in Package ${packageNo}.`,
//             });
//             valid = false;
//             return false; // break loop
//         }

//         if (!division) {
//             Swal.fire({
//                 icon: 'warning',
//                 title: 'Division Missing',
//                 text: `Please select a division in Package ${packageNo}.`,
//             });
//             valid = false;
//             return false; // break loop
//         }
//     });
//     $(this).find('input[required], select[required]').each(function () {
//         if (!$(this).val()) {
//           isValid = false;
//           $(this).addClass('error'); // optional: add error class
//         } else {
//           $(this).removeClass('error');
//         }
//       });

//     if (!valid) return;

//     $('#spinnerOverlay').show();

//     const form = document.getElementById('createGOFORM');
//     setTimeout(() => {
//         if (form) form.submit();
//     }, 100);
// });

$('#createGOFORM').on('submit', function (e) {
    e.preventDefault(); // prevent default submit initially

    let isValid = true;

    // Clear any previous error classes
    $(this).find('input[required], select[required]').removeClass('error');

    // 1. Check all required fields
    $(this).find('input[required], select[required]').each(function () {
        if (!$(this).val().trim()) {
            isValid = false;
            $(this).addClass('error'); // highlight invalid
        }
    });

    // 2. Check package table rows
    $('#packageTable tbody tr').each(function () {
        const packageNo = $(this).find('.package-input').val() || 'Unknown';
        const work = $(this).find('.work-input').val();
        const division = $(this).find('.division-select').val();

        if (!work || parseInt(work) <= 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No. of Works Missing',
                text: `Please enter No. of Works value in Package ${packageNo}.`
            });
            isValid = false;
            return false; // break .each()
        }

        if (!division) {
            Swal.fire({
                icon: 'warning',
                title: 'Division Missing',
                text: `Please select a division in Package ${packageNo}.`
            });
            isValid = false;
            return false;
        }
    });

    // If invalid, stop and don't show spinner
    if (!isValid) return;

    // All validations passed: show spinner and submit
    $('#spinnerOverlay').show();

    // Allow small delay to show spinner, then submit
    setTimeout(() => {
        $('#createGOFORM')[0].submit();
    }, 100);
});



});
</script>



<!--<script type="text/javascript">-->
    <!--// $('.dropify').dropify();-->
    
<!--    $(document).ready(function(){-->
<!--  $('#go_package_number').on('change', function(){-->
<!--    var count = parseInt($(this).val());-->
<!--    var outputDiv = $('.generated-buttons');-->
    <!--outputDiv.empty(); // clear previous buttons-->

<!--    if (!isNaN(count) && count > 0) {-->
<!--      for (let i = 1; i <= count; i++) {-->
<!--        outputDiv.append('<button type="button" class="btn btn-success">Package ' + i + '</button> ');-->
<!--      }-->
<!--    }-->
<!--  });-->
<!--});-->

<!--</script>-->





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

document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>

<script>
    function getIndianCurrency(amount) {
        const words = [
            '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
            'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen',
            'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'
        ];
        const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
        const scales = ['', 'Thousand', 'Lakh', 'Crore'];

        function numToWords(n) {
            if (n < 20) return words[n];
            if (n < 100) return tens[Math.floor(n / 10)] + (n % 10 ? ' ' + words[n % 10] : '');
            if (n < 1000) return words[Math.floor(n / 100)] + ' Hundred' + (n % 100 ? ' and ' + numToWords(n % 100) : '');
            if (n < 100000) return numToWords(Math.floor(n / 1000)) + ' Thousand' + (n % 1000 ? ' ' + numToWords(n % 1000) : '');
            if (n < 10000000) return numToWords(Math.floor(n / 100000)) + ' Lakh' + (n % 100000 ? ' ' + numToWords(n % 100000) : '');
            return numToWords(Math.floor(n / 10000000)) + ' Crore' + (n % 10000000 ? ' ' + numToWords(n % 10000000) : '');
        }

        const intPart = Math.floor(amount);
        const decimalPart = Math.round((amount - intPart) * 100);
        let result = numToWords(intPart) + ' Rupees';
        if (decimalPart > 0) result += ' and ' + numToWords(decimalPart) + ' Paise';
        return result + ' only';
    }

    function updateTotalAmountInWords() {
        const total = parseFloat(document.getElementById('go_final_amount').value) || 0;
        document.getElementById('amount-in-words').textContent = getIndianCurrency(total);
    }

    // Attach event listeners to update the total and amount in words
    document.querySelectorAll('.gototal').forEach(input => {
        input.addEventListener('input', function () {
            const asAmount = parseFloat(document.getElementById('go_amount').value) || 0;
            const rasAmount = parseFloat(document.getElementById('go_revised_amount').value) || 0;
            const total = asAmount + rasAmount;
            document.getElementById('go_final_amount').value = total;
            updateTotalAmountInWords();
        });
    });

    // Initial call on page load
    document.addEventListener('DOMContentLoaded', updateTotalAmountInWords);
    
        function updateTotalAmountInWords() {
            const total = parseFloat(document.getElementById('go_final_amount').value);
            const display = document.getElementById('amount-in-words');
        
            if (!total || total === 0) {
                display.textContent = ''; // Clear text when empty or zero
            } else {
                display.textContent = '(' + getIndianCurrency(total) + ')';
            }
        }
</script>







