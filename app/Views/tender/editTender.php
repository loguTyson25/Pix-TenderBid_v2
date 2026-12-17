 <!--sidebar-->
 <?php echo view('common/sidebar');$db = db_connect(); ?>
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      <!--Toaster-->
       <?php 
if (session()->has('message')): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert"
       style="background-color: #2e7d32; color: white; border-color: #27632a;">
    <?= esc(session()->getFlashdata('message')) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"
            style="filter: invert(1);"></button>
  </div>
<?php endif; ?>

    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-10">
            <h1 class="m-0">Welcome to Tender Initiation - Edit Tender</h1>
          </div><!-- /.col -->
                <?php
                // echo $Package";
                //   pr($Package);
                  
                // pr($tenderData);
                // echo "tender_initiation";
                // pr($tender_initiation);
            //   pr($tender_initiation['SchemeName']);
            
                ?>
            
            
           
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
   

                    <div class="col-lg-12 col-xs-12 mt-3">
                         <div class="row">
                           
                          <div id="pageloader">
   <img src="http://cdnjs.cloudflare.com/ajax/libs/semantic-ui/0.16.1/images/loader-large.gif" alt="processing..." />
</div>
                                    <form name="tender" id="tenderInitiateForm" method="post" action="<?php echo site_url('tender/update/'.$tender_initiation['tender_initiation_id']); ?>" enctype="multipart/form-data">
                                     
                             
                                                <div class="row">
                                      <input type="hidden" value="<?=$tender_initiation['tender_bid_type']?>">    
                                      
                                      <?php
                                      if($tender_initiation['tender_bid_type']==1){
                                          $twDate = "d-none";
                                          $scDate = "";
                                      }else{
                                          $twDate = "";
                                          $scDate = "d-none";  
                                      }
                                      ?>
                                                     <div class="col-lg-12 col-xs-12">
                                                    <h4 style="background:#050354;color:#FFFFFF; padding:10px 15px; font-size:16px; margin:10px 0; font-weight:bold;">
                                                        <div class="row">
                                                     <div class="col-lg-2 col-xs-12 align-middle">
                                                        Select Department :  </div><div class="col-lg-10 col-xs-12 text-start">
                                                            
                                                            <input type="hidden" name="department_id" value="<?=$tender_initiation['department_id']?>"/>
                                                            <select id="department_id" class="form-control" disabled>
                                                            <option value="">Select Department</option>
                                                            <?php foreach($departments as $dp){ ?>
                                                             <option value="<?=$dp->department_id?>" <?php if($dp->department_id==$tender_initiation['department_id']){?>Selected<?php } ?>><?=$dp->department_name;?></option>
                                                            <?php } ?>
                                                            </select> 
                                                            
                                                            </div></div>
                                                    </h4>
                                                </div>
                                                
                                                     <div class="col-lg-12 col-xs-12">
                                                    <h4 style="background:#050354;color:#FFFFFF; padding:10px 15px; font-size:16px; margin:10px 0; font-weight:bold;">
                                                        <div class="row">
                                                     <div class="col-lg-2 col-xs-12 align-middle">Select GO : </div><div class="col-lg-10 col-xs-12 text-start">
                                                          <input type="hidden" name="tender_govt_id" value="<?=$tender_initiation['tender_govt_id']?>"/>
                                                         <select id="tender_govt_id" class="form-control"  disabled>
                                                            <option value="">Select GO</option>
                                                           
                                                            <?php foreach($golist as $go){ ?>
                                                             <option value="<?=$go->govt_order_id?>" <?php if($go->govt_order_id==$tender_initiation['tender_govt_id']){?>Selected<?php } ?>><?=$go->go_number ?></option>
                                                             
                                                            <?php }  ?>
                                                           
                                                             
                                                             
                                                             
                                                               </select>
                                                   </div></div> </h4>
                                                   
                                                    <h4 style="background:#050354;color:#FFFFFF; padding:10px 15px; font-size:16px; margin:10px 0; font-weight:bold;">
                                                        <div class="row">
                                                     <div class="col-lg-2 col-xs-12 align-middle">
                                                        Name of Package :  </div>
                                                        <div class="col-lg-10 col-xs-12 text-start">
                                                            <?php 
                                                            $packageCount = $goInfo[0]['go_package_number'] ?? 0; // e.g., 5
                                                            // echo "packagecount $packageCount";
                                                                if (!is_array($Package) || empty($Package)) {
                                                                    $usedPackages = [];
                                                                } else {
                                                                    $usedPackages = array_map(function($item) {
                                                                        return $item->gopackageNo ?? null;
                                                                    }, $Package);
                                                                }
                                                            ?>
                                                            <!--<select name="gopackage" id="gopackage" class="form-control" required>-->
                                                                
                                                                <?php
                                                                if($packageCount >0){?>
                                                                    <!--<option value="">Select Package</option>-->
<?php
$packagename = trim($tender_initiation['gopackageNo']);

foreach (range(1, $packageCount) as $i):
    $value = 'Package ' . $i;
    
    $isSelected = ($value === $packagename);
    $isUsed = in_array($value, $usedPackages);

    $selected = $isSelected ? 'selected' : '';
    if($selected)
        {
            //echo $value;
        }else{
            $disabled = ($isUsed && !$isSelected) ? 'disabled' : '';
        }

?>
    <!--<option value="<?= $value ?>"  <?= $disabled ?> <?= $selected ?>><?= $value ?></option>-->
<?php endforeach; } ?>

                                                               
                                                            <!--</select>-->
                                                            <input type="text" class="form-control" name="gopackage" value="<?=$packagename?>" readonly required />
                                                            </div></div>
                                                    </h4>
                                                   <div class="col-lg-12 col-xs-12" id="goDetails">

                                                   <!-- GOVERNMENT ORDER DETAILS -->
                                                   <?php
$goInfo = $goInfo[0];
$db=db_connect();
if($goInfo){
  
?>

<div class = "initiateFromGoclass">
<div class="card text-sm ">
<div class="card-header">
<h3 class="card-title">Government Order details &nbsp;&nbsp;<a id="editGoBtn" class="btn btn-info btn-xs" href="<?=base_url();?>/tender/editGO/<?=$goInfo['govt_order_id'];?>"><i class="fas fa-edit" aria-hidden="true"></i>Edit GO</a></h3>
</div>
<div class="card-body p-0" style="display: block;">
<table class="table table-striped projects">
<thead>
<tr>
<th>
GO Details
</th>
 
<th>
AS Amount
</th>
 <th>RAS Amount</th>
                        <th>Total AS Amount</th>
                         <th>Amount Spent</th>
                         <th>Amount Pending</th>
<th>
View Order Copy
</th>
 
</tr>
</thead>
<tbody>

<tr>
<td>
<?php //=$goInfo['govt_order_name'];?>
<?=$goInfo['go_number'];?><br>
 <?=date('d M Y',strtotime($goInfo['go_date']));?>
</td>
 
<td class="project_progress">
  <?php   $totalSpent = 0;
  $pending = 0;
  
  $totalGOamt = 0;
                          $tenders = $db->query("Select * from  tender_initiation where tender_govt_id = ".$goInfo['govt_order_id'])->getResult(); 
                           if($tenders)
                          {
                              
                              foreach($tenders as $gotenders){
                                 $totalSpent +=  $gotenders->tender_boq_amount;
                                  
                              }
                          }
                          $totalGOamt = $goInfo['go_amount']+$goInfo['go_revised_amount'];
                          $pending = $totalGOamt-$totalSpent;
                          ?>
    <?=formatBOQ($goInfo['go_amount']);?><br><?=getIndianCurrency($goInfo['go_amount']);?>

</td>
 <td class="text-right"><?php if($goInfo['go_revised_amount']!=""){echo formatBOQ($goInfo['go_revised_amount']);}else{ echo '0.00';}?><br><?php if($goInfo['go_revised_amount']>0){ echo getIndianCurrency($goInfo['go_revised_amount']); } ?></td>
   <td class="text-right"><?=formatBOQ($totalGOamt);?><br><?=getIndianCurrency($totalGOamt);?></td>
                       <td class="text-right"><?=formatBOQ($totalSpent);?><br><?=getIndianCurrency($totalSpent);?></td><!--Amount Spent-->
                       <td class="text-right"><?=formatBOQ(($totalGOamt-$totalSpent));?><?php if($totalSpent>$totalGOamt){ ?> <span class="badge badge-danger btn-sm" style="font-size:9px;"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
Exceeded</span><?php } ?><br><?=getIndianCurrency(abs($pending));?></td></td>
<td class="project_progress">
    <a target="_blank" href="<?=base_url()."/uploads/godocument/".$goInfo['go_attachment'];?>"><i class="fa fa-file" style="font-size:20px;color:#050354"></i></a>

</td>
 
</tr>
 
</tbody>
</table>
</div>
</div>

<div class="card">
 <div class="card-header" style="font-size:12px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
                                                       GO DOCUMENTS
                                                    </h3>
                                                    <div class="card-tools">
      <!-- Collapse Button -->
      
    </div>
    <!-- /.card-tools -->
  </div>
<div class="card-body">
      <div class="row">                                                     
                                                
                                         <div class="col-lg-6 col-xs-12 form-group d-none">
                                                <label>BOQ Document</label>  <?php //echo getGOAttachment($goInfo['govt_order_id'],$goInfo['department_id'],1) ?>
                                               
                                            </div>

                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender  Document</label>  <?php echo getGOAttachment($goInfo['govt_order_id'],$goInfo['department_id'],2) ?>
                                               
                                            </div>

                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender Drawings</label>  <?php echo getGOAttachment($goInfo['govt_order_id'],$goInfo['department_id'],3) ?>
                                             
                                            </div>
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender Conditions </label>  <?php echo getGOAttachment($goInfo['govt_order_id'],$goInfo['department_id'],4) ?>
                                              
                                            </div>
                                            
                                             <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Paper Advertisement </label>  <?php echo getGOAttachment($goInfo['govt_order_id'],$goInfo['department_id'],5) ?>
                                              
                                            </div>
                                           
                                         
   </div>                                              
  </div>
 </div>
 </div>
 <?php } ?>
                                                   </div>
                                                </div>
                                                
                                                <div class="card">
 <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
                                                     TENDER DATES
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
                                                
                                                    <div class="col-lg-6 mt-2">
                                                        <label>Notification Date<span class="text-red">*</span></label>
             <input type="datetime-local" class="form-control" name="tender_announcement_date" id="tender_announcement_date" value="<?php echo formatDateMDYGO($tender_initiation['tender_announcement_date']); ?>" required>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 mt-2">
                                                     
                                                     <label>Tender Period From<span class="text-red">*</span></label>
                                                    
                                                     <input required type="datetime-local" class="form-control" name="tender_available_from_date"  id="tender_available_from_date" min="<?= date('Y-m-d\TH:i', strtotime($tender_initiation['tender_announcement_date'] . ' +1 day')); ?>" value="<?php echo formatDateMDYGO($tender_initiation['tender_available_from_date']); ?>">
                                                    
                                                 </div>
                                                    
                                                        <div class="col-lg-6 mt-2">
                                                        <label>Tender Period To<span class="text-red">*</span></label>
                                                            <input type="datetime-local" class="form-control" name="tender_available_to_date" id="tender_available_to_date" min="<?= date('Y-m-d\TH:i', strtotime($tender_initiation['tender_available_from_date'] . ' +1 day')); ?>" value="<?php echo formatDateMDYGO($tender_initiation['tender_available_to_date']); ?>" required>
                                                        </div>
                                                         <div class="col-lg-6 mt-2">
                                                        <label>Pre Bid Meeting Date<span class="text-red">*</span></label>
                                                            <input type="datetime-local" class="form-control" name="tender_pre_bid_meeting_date" id="tender_pre_bid_meeting_date" min="<?php echo formatDateMDYGO($tender_initiation['tender_available_from_date']); ?>" max="<?php echo formatDateMDYGO($tender_initiation['tender_available_to_date']); ?>" value="<?php echo formatDateMDYGO($tender_initiation['tender_pre_bid_meeting_date']); ?>" required>
                                                        </div>
                                                        
                                                        <div class="col-lg-6 mt-2">
                                                            <label>Pre Bid Meeting Invite Link</label>
                                                            <div class="input-group mb-3">
                                                              <span class="input-group-text" id="basic-addon3">http://</span>
                                                              <input type="text" class="form-control"  name="tender_pre_bid_meeting_invite_link" id="tender_pre_bid_meeting_invite_link" value="<?php echo $tender_initiation['tender_pre_bid_meeting_invite_link']; ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6 mt-2">
                                                        <label>Last Date for Submission<span class="text-red">*</span></label>
                                                            <input type="datetime-local" class="form-control" name="tender_last_date_submission" id="tender_last_date_submission" min="<?= date('Y-m-d\TH:i', strtotime($tender_initiation['tender_available_to_date'] . ' +1 day')); ?>" value="<?php echo formatDateMDYGO($tender_initiation['tender_last_date_submission']); ?>" required>
                                                        </div>
                                                       <?php
                                                            $submissionDate = $tender_initiation['tender_last_date_submission'];
                                                            $extensionDate = $tender_initiation['extension_date'];

                                                            $finalDate = '';

                                                            if (!empty($submissionDate) && !empty($extensionDate)) {
                                                                $finalDate = (strtotime($extensionDate) > strtotime($submissionDate)) ? $extensionDate : $submissionDate;
                                                            } elseif (!empty($extensionDate)) {
                                                                $finalDate = $extensionDate;
                                                            } elseif (!empty($submissionDate)) {
                                                                $finalDate = $submissionDate;
                                                            }
                                                        ?>
                                                    <div class="col-lg-6 mt-2 <?=$scDate;?>" id="tender_opening_date_div">
                                                        <label>Tender Opening Date<span class="text-red">*</span></label>
                                                        <?php 
                                                            if($tender_initiation['tender_bid_type'] == 2){
                                                                $openingDateRequired = "";
                                                            }else{
                                                                $openingDateRequired = "required";
                                                            }
                                                        ?>
                                                        <input type="datetime-local" class="form-control" name="tender_opening_date" id="tender_opening_date" min="<?= !empty($finalDate) ? date('Y-m-d\TH:i', strtotime($finalDate . ' +1 day')) : '' ?>" value="<?php echo formatDateMDYGO($tender_initiation['tender_opening_date']); ?>" <?= $openingDateRequired ?>>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 mt-2" id="extension_date_div">
                                                        <label>Tender Extension Date</label>
                                                        <input  type="datetime-local" class="form-control" name="extension_date" id="tender_extension_date" min="<?= date('Y-m-d\TH:i', strtotime($tender_initiation['tender_last_date_submission'] . ' +1 day')); ?>" value="<?php echo formatDateMDYGO(eVar($tender_initiation['extension_date'])); ?>" >
                                                    </div>
                                                    
                                                    <div class="col-lg-6 mt-2 <?=$twDate;?>" id="tender_financial_bid_opening_date_div" >
                                                        <label>Technical & Financial Bid Opening Date<span class="text-red">*</span></label>
                                                        <input type="datetime-local" class="form-control" name="tender_financial_bid_opening_date" id="tender_financial_bid_opening_date" min="<?= !empty($finalDate) ? date('Y-m-d\TH:i', strtotime($finalDate . ' +1 day')) : '' ?>" value="<?php echo formatDateMDYGO($tender_initiation['tender_financial_bid_opening_date']); ?>" required>
                                                    </div>
                                                     
                                                     
                                                       <div class="col-lg-6 mt-2 <?=$twDate;?>" id="tender_technical_bid_opening_date_div" >
                                                        <label>Technical & Financial Bid End Date<span class="text-red">*</span></label>
                                                        <input type="datetime-local" class="form-control"  name="tender_financial_bid_end_date" id="tender_financial_bid_end_date" min="<?= date('Y-m-d\TH:i', strtotime($tender_initiation['tender_financial_bid_opening_date'] . ' +1 day')); ?>" value="<?php echo formatDateMDYGO($tender_initiation['tender_financial_bid_end_date']); ?>" required>
                                                    </div>
                                                     
  </div>                                              
  </div>
  <!-- /.card-body -->
</div>
<script>
    $(document).ready(function(){
        const dateFields = {
            tender_announcement_date: $('#tender_announcement_date'),
            tender_available_from_date: $('#tender_available_from_date'),
            tender_available_to_date: $('#tender_available_to_date'),
            tender_last_date_submission: $('#tender_last_date_submission'),
            tender_opening_date: $('#tender_opening_date'),
            tender_extension_date: $('#tender_extension_date'),
            tender_financial_bid_opening_date: $('#tender_financial_bid_opening_date'),
            tender_financial_bid_end_date: $('#tender_financial_bid_end_date')
        };

        // Define date sequence as [fromField, toField]
        const datePairs = [
            ['tender_announcement_date', 'tender_available_from_date'],
            ['tender_available_from_date', 'tender_available_to_date'],
            ['tender_available_to_date', 'tender_last_date_submission'],
            ['tender_last_date_submission', 'tender_extension_date'],
            ['tender_financial_bid_opening_date', 'tender_financial_bid_end_date']
        ];

        datePairs.forEach(([fromKey, toKey]) => {
            updateMinDate(dateFields[fromKey], dateFields[toKey]);
        });
        
        updateOpeningDate();

        function updateMinDate($from, $to) {
            const fromDateStr = $from.val();
            if (!fromDateStr) {
                $to.attr('min', '');
                return;
            }

            const nextDate = new Date(fromDateStr);
            nextDate.setDate(nextDate.getDate() + 1);

            $to.attr('min', formatDateTimeLocal(nextDate));
        }
        
        function updateOpeningDate(){
            const extensionDate = $('#tender_extension_date').val();
            const submissionDate = $('#tender_last_date_submission').val();
            if(extensionDate != ''){
                const nextDate = new Date(extensionDate);
                nextDate.setDate(nextDate.getDate() + 1);
                $('#tender_financial_bid_opening_date, #tender_opening_date').attr('min', formatDateTimeLocal(nextDate));
            }else{
                const nextDate = new Date(submissionDate);
                nextDate.setDate(nextDate.getDate() + 1);
                $('#tender_financial_bid_opening_date, #tender_opening_date').attr('min', formatDateTimeLocal(nextDate));
            }
        }

        function formatDateTimeLocal(date) {
            const pad = (n) => n.toString().padStart(2, '0');
            return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
        }
        
        $(document).on("input", "#tender_announcement_date", function(){
            const $from = $(this);
            const fromDate = $from.val();
            const $to = $('#tender_available_from_date');
            const $fieldsToReset = $('#tender_available_from_date, #tender_available_to_date, #tender_pre_bid_meeting_date, #tender_last_date_submission, #tender_opening_date, #tender_extension_date');
            updateDate($from, fromDate, $to, $fieldsToReset);
        });
        
        $(document).on("input", "#tender_available_from_date", function(){
            const $from = $(this);
            const fromDate = $from.val();
            const $to = $('#tender_available_to_date');
            const $fieldsToReset = $('#tender_available_to_date, #tender_pre_bid_meeting_date, #tender_last_date_submission, #tender_opening_date, #tender_extension_date');
            updateDate($from, fromDate, $to, $fieldsToReset);
        });
        
        
        
        $(document).on("input", "#tender_available_to_date", function(){
            const $from = $(this);
            const fromDate = $from.val();
            const $to = $('#tender_last_date_submission');
            const $fieldsToReset = $('#tender_pre_bid_meeting_date, #tender_last_date_submission, #tender_opening_date, #tender_extension_date');
            updateDate($from, fromDate, $to, $fieldsToReset);
        });
        
        $(document).on("input", "#tender_last_date_submission", function(){
            const $from = $(this);
            const fromDate = $from.val();
            const $to = $('#tender_opening_date, #tender_extension_date, #tender_financial_bid_opening_date');
            const extensionDate = $('#tender_extension_date').val();
            const $fieldsToReset = $('#tender_opening_date, #tender_extension_date, #tender_financial_bid_opening_date');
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
                const minToDateNew = toDatetimeLocalString(newdate);
                $('#tender_extension_date').attr('min', minToDateNew);
                nextDate = new Date(extensionDate);
            }
            
            nextDate.setDate(nextDate.getDate() + 1);

            const minToDate = toDatetimeLocalString(nextDate);
            $('#tender_opening_date').attr('min', minToDate);
            $('#tender_financial_bid_opening_date').attr('min', minToDate);
            if(extensionDate == ''){
                $('#tender_extension_date').attr('min', minToDate);
            }

            const toDate = $('#tender_extension_date').val();
            if (toDate && fromDate > toDate) {
                const nextDay = new Date(fromDate);
                nextDay.setDate(nextDay.getDate() + 1);
                const minDateStr = toDatetimeLocalString(nextDay);
                $fieldsToReset.val('').attr('min', minDateStr);
            }
        });
        
        $(document).on("input", "#tender_financial_bid_opening_date", function(){
            const $from = $(this);
            const fromDate = $from.val();
            const $to = $('#tender_financial_bid_end_date');
            const $fieldsToReset = $('#tender_financial_bid_end_date');
            updateDate($from, fromDate, $to, $fieldsToReset);
        });
        
        $(document).on("input", "#tender_extension_date", function(){
            const $extensionDate = $(this);
            const extensionVal = $extensionDate.val();
            const $openingDate = $('#tender_opening_date, #tender_financial_bid_opening_date');
            const $fieldsToReset = $openingDate;
            
            const setMinDate = (date) => {
                if (date) {
                    const nextDay = new Date(date);
                    nextDay.setDate(nextDay.getDate() + 1);
                    const minDateStr = toDatetimeLocalString(nextDay);
                    $fieldsToReset.val('').attr('min', minDateStr);
                } else {
                    $fieldsToReset.val('').attr('min', '');
                }
            };
            
            if (!extensionVal) {
                setMinDate($("#tender_last_date_submission").val());
                return;
            }

            setMinDate(extensionVal);

            let openingVal;
            const bitTypeValue =  $('#tender_bid_type').val();
            console.log(bitTypeValue);
            if(bitTypeValue == 2){
                 openingVal = $('#tender_financial_bid_opening_date').val();
            }else{
                openingVal = $('#tender_opening_date').val();
            }
            if (openingVal && extensionVal > openingVal) {
                $fieldsToReset.val('');
            }
        });
        
        $(document).on("input", "#tender_available_from_date, #tender_available_to_date", function(){
            const tenderPeriodFrom = $("#tender_available_from_date").val();
            const tenderPeriodTo = $("#tender_available_to_date").val();
            if(tenderPeriodFrom && tenderPeriodTo){
                $('#tender_pre_bid_meeting_date').removeAttr('readonly').attr('min', tenderPeriodFrom).attr('max', tenderPeriodTo);
            }else{
                $('#tender_pre_bid_meeting_date').val('').attr('readonly', true);
            }
        });
        
        function updateDate($from, fromDate, $to, $fieldsToReset){
            if (!fromDate) {
               $fieldsToReset.val('').attr('min', '');
               return;
            }

            const nextDate = new Date(fromDate);
            nextDate.setDate(nextDate.getDate() + 1);

            const minToDate = toDatetimeLocalString(nextDate);
            $to.attr('min', minToDate);

            const toDate = $to.val();
            if (toDate && new Date(fromDate) > new Date(toDate)) {
                const nextDay = new Date(fromDate);
                nextDay.setDate(nextDay.getDate() + 1);
                const minDateStr = toDatetimeLocalString(nextDay);
                $fieldsToReset.val('').attr('min', minDateStr);
            }
        }
        
        function toDatetimeLocalString(date) {
            function pad(n) {
                return n.toString().padStart(2, '0');
            }

            return date.getFullYear() + '-' +
                pad(date.getMonth() + 1) + '-' +
                pad(date.getDate());
        }
        
    });
</script>



<div class="card">
 <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
                                                       PACKAGE DOCUMENTS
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
            <?php
            // print_r($tender_initiation['tender_initiation_id']);
            $ttt = $tender_initiation['tender_initiation_id'];
$attachments = $db->query("select * from tender_documents where reference_type = 'tender_initiation' and tender_id = $ttt  ")->getResult();
// pr($attachments);
foreach($attachments as $docs){ ?>

<?=getTadhoDocument($docs->document_name,$docs->path); ?>
 <?php } ?>
      </div>
      <div class="row">                                                     
                                                
                                         <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender BOQ Document<span class="text-red">*</span></label>
                                                <input type="file" accept=".pdf"  class="form-control validatepdf"  name="tender_boq_document" >
                                                <span class="pdf-validation-error" style="color:red;"></span>
                                            </div>

                                            <!--div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender  Document  <span class="text-red">*</span></label>
                                                <input  type="file"  class="form-control" name="tender_document" >
                                            </div>

                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender Drawings<span class="text-red">*</span></label>
                                                <input  type="file"  class="form-control" name="tender_drawings_document" >
                                            </div>
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender Conditions<span class="text-red">*</span> </label>
                                                <input  type="file"  class="form-control" name="tender_conditions_document" >
                                            </div>
                                            
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Request for Proposal </label>
                                                <input type="file"  class="form-control" name="tender_rfp_document" >
                                            </div>
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>PAPER Advertisement </label>
                                                <input type="file"  class="form-control" name="tender_paper_ad_document" >
                                            </div-->
                                           
                                            
                                            
                                             <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender Document & Plan <span class="text-red">*</span> </label>
                                                <!--<input type="file"  class="form-control" name="other_tender_documents[]" multiple >-->
                                                <input type="file" accept=".pdf"  class="form-control validatepdf" name="other_tender_documents"  >
                                                <span class="pdf-validation-error" style="color:red;"></span>
                                            </div>
                                         
   </div>                                              
  </div>
  <!-- /.card-body -->
</div>
                                          
                                          
                                          
                                          
                    <div class="col-lg-12 col-xs-12 mt-3"> 
    <div class="card">
 <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
                                                      WORK TYPE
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
                                                        <label>Work Type<span class="text-red">*</span></label>
 <select class="form-control" name="work_type_main_cat_id" id="work_type_main_cat_id" required>
                                                            
                                                            <option value="">Select Work Type</option>
                               <?php  foreach($categories as $cat) { ?>
                             
                                  
                                     <option value="<?=$cat->work_type_main_id?>" <?php if($cat->work_type_main_id==$tender_initiation['work_type_main_cat_id']){?>Selected<?php } ?>><?=$cat->work_type_main ?></option>
                               <?php  }  ?>
                                                        </select>
                                                        </div>
            <div class="col-lg-6 col-xs-12 form-group">
                                    <label>Sub Work Type<span class="text-red">*</span></label>
                                    <select class="form-control" name="work_type_sub_cat_id" id="work_type_sub_cat_id" required>
                                        <option value="">Select Sub Work Type</option>
                                         <?php pr($subcategories); foreach($subcategories as $cat) { ?>
                             
                                  
                                     <option value="<?=$cat->work_type_id?>" <?php if($cat->work_type_id==$tender_initiation['work_type_sub_cat_id']){?>Selected<?php } ?>><?=$cat->work_type_sub ?></option>
                               <?php  }  ?>
                                       
                           
                                    </select>
                                </div>
           <div class="col-lg-6 col-xs-12 form-group">
    <label>Service Type <span class="text-red">*</span></label>
    <select class="form-control" name="work_Service_type" id="work_Service_type" required>
        <option value="">Select Category Type</option>
        <option value="New" <?= set_select('work_Service_type', 'New') ?: (isset($tender_initiation['work_Service_type']) && $tender_initiation['work_Service_type'] == 'New' ? 'selected' : ''); ?>>New</option>
        <option value="Repair" <?= set_select('work_Service_type', 'Repair') ?: (isset($tender_initiation['work_Service_type']) && $tender_initiation['work_Service_type'] == 'Repair' ? 'selected' : ''); ?>>Repair</option>
        <option value="New/Repair" <?= set_select('work_Service_type', 'New/Repair') ?: (isset($tender_initiation['work_Service_type']) && $tender_initiation['work_Service_type'] == 'New/Repair' ? 'selected' : ''); ?>>New/Repair</option>
    </select>
</div>


            
            <div class="col-lg-6 col-xs-12 form-group">
    <label>Category<span class="text-red">*</span></label>
    <select class="form-control" name="work_type_cat" id="work_type_cat" required>
        <option value="">Select Category Type</option>
        <option value="Boys" <?= set_value('work_type_cat', isset($tender_initiation['work_type_cat']) ? $tender_initiation['work_type_cat'] : '') == 'Boys' ? 'selected' : '' ?>>Boys</option>
        <option value="Girls" <?= set_value('work_type_cat', isset($tender_initiation['work_type_cat']) ? $tender_initiation['work_type_cat'] : '') == 'Girls' ? 'selected' : '' ?>>Girls</option>
        <option value="Both" <?= set_value('work_type_cat', isset($tender_initiation['work_type_cat']) ? $tender_initiation['work_type_cat'] : '') == 'Both' ? 'selected' : '' ?>>Both</option>
    </select>
</div>

           <!-- <div class="col-lg-6 mt-2">-->
           <!--     <label>Strength<span class="text-red"></span></label>-->
               <!--<input type="text"  class="form-control"  id="Strength" name="Strength"  value="<?php echo $tender_initiation['Strength']; ?>" >-->
           <!--</div>-->
           <!--<div class="col-lg-6 mt-2">-->
           <!--     <label>Count<span class="text-red"></span></label>-->
               <!--<input type="number"  class="form-control"  id="Count" name="Count"  value="<?php echo $tender_initiation['count']; ?>" >-->
           <!--</div>-->
           
           <div class="col-lg-6 mt-2">
    <label for="Strength">
        Strength
        <i class="fas fa-info-circle text-muted" data-bs-toggle="tooltip" data-bs-placement="top"
           title="Enter the type or description of the strength (e.g., manpower)."></i>
    </label>
    <input type="text"  class="form-control"  id="Strength" name="Strength"  value="<?php echo $tender_initiation['Strength']; ?>" >
</div>

<div class="col-lg-6 mt-2">
    <label for="Count">
        Count
        <i class="fas fa-info-circle text-muted" data-bs-toggle="tooltip" data-bs-placement="top"
           title="Enter the count of sub work types."></i>
    </label>
    <input type="number"  class="form-control"  id="Count" name="Count"  value="<?php echo $tender_initiation['count']; ?>" >
</div>
      </div>
  </div>
 </div>
</div>
      
                                                
                                                
                                                
                                                
                                                
                                                <div class="col-lg-12 col-xs-12 mt-3">
                                                <div class="card">
 <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
    TENDER WORK DETAILS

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
                                                        <label>Division<span class="text-red">*</span></label>
                                                        <input type="hidden" name="tender_division" value="<?=$tender_initiation['tender_division'];?>"/>
                                                        <select class="form-control" id="tender_division" disabled>
                                                            
                                                            <option value="">Select Division</option>
                               <?php  foreach($divisions as $d1) { ?>
                                     
                                     <option value="<?=$d1->division_id?>" <?php if($d1->division_id==$tender_initiation['tender_division']){?>Selected<?php } ?>><?=$d1->division_name ?></option>
                               <?php } ?>
                                                        </select>
                                                    </div>

                                                    <div class="col-lg-6 col-xs-12 form-group">
                                                        <label>District<span class="text-red">*</span></label>
                                                        <select class="form-control" name="tender_district" id="tender_district" required>
                                                            <option value="">Select District</option>
                                                          <?php  foreach($districts as $dt) { ?>
                             
                                  
                                     <option value="<?=$dt->district_id?>" <?php if($dt->district_id==$tender_initiation['tender_district']){?>Selected<?php } ?>><?=$dt->district_name ?></option>
                               <?php  }  ?>  

                                                        </select>
                                                    </div>
                                                      
                                                       
                                
                                <div class="col-lg-6 col-xs-12 form-group">
                                                            <label>Scheme Name<span class="text-red"></span></label>
                                                            <select class="form-control" name="SchemeName" id="SchemeName1" >
                                                            <option value="">Select scheme </option>
                                                               
                                                               <?php
                                                              
                                                               foreach($schame as $catt) { echo $catt->Sid; ?>
                                                                     <option value="<?=$catt->Sid?>" <?= ($catt->Sid == $tender_initiation['SchemeName']) ? 'selected' : '' ?>>
    <?=$catt->Sname ?>
</option>

                                                               <?php  }  ?>
                                                   
                                                            </select>
                                                        </div>
                                                        <div class="col-lg-6 d-none">
                                                           <label>Work Serial No<span class="text-red"></span></label>
                                                               <input type="text"  class="form-control"  id="Workserialno" name="Workserialno"  value="<?php echo $tender_initiation['Workserialno']; ?>"  >
                                                           </div>
                                <div class="d-none">
                                 <div class="col-md-6 col-xs-12 form-group d-none" id="uploadBBQ">
                                     <label>BOQ List</label>
                                     <input type="file" class="form-control" id="file_upload" />
                                     </div>
                                      <div class="col-md-6 col-xs-12 form-group">
                                           <br>
                                    <button type="button" class="btn btn-info btn-md" style="margin-top:7px;" onclick="upload()">Upload
                                    </button>	
                                    <br>
                                    <br>
                                    </div>
                                    <div class="row  input-group mb-3 col-md-12 col-xs-12 form-group" id="display_excel_data">
                                    </div> 
                                         </div>
                                    
                                <div id="existingBOQ" class="row">
                               <?php //pr($tender_initiation['boqDetails']);
                               
                              if($tender_initiation['boqDetails']) { ?>
                              <div class="row"><div class="col-sm">Req.qty</div><div class="col-sm">Measurement</div><div class="col-sm">Item</div><div class="col-sm">Desc</div><div class="col-sm">TNBP</div><div class="col-sm">NBC</div><div class="col-sm">Unit price(Rs)</div><div class="col-sm">Units</div><div class="col-sm">Sub Total</div></div>
                              <?php
                                  $i=0;
                                  $cnt = 0;
                                  $total = 0;
                              foreach($tender_initiation['boqDetails'] as $row){
                               $cnt++;
                               ?>
                               
                               <div class="row"><div class="col-sm"><input type="hidden" readonly name="boq_id[]" value="<?=$row["boq_id"]?>">
                               <input type="number" name="boq_qty[]" value="<?=$row["quantity"]?>" class="form-control form-control-sm boq_qty_class" onchange="updateqty(<?=$i?>)" data-id="<?=$i?>" id="boq_qty_<?=$i?>"></div>
                               <div class="col-sm"><input type=text readonly value="<?=$row["measurement"]?>" name=boq_measurement[] class="form-control form-control-sm"></div>
                               <div class="col-sm"><input type=text readonly value="<?=$row["item"]?>" name=boq_item_name[] class="form-control form-control-sm"></div>
                               <div class="col-sm"><input type=text readonly value="<?=$row["description"]?>" name=boq_item_description[] class="form-control form-control-sm"></div>
                               <div class="col-sm"><input type=text readonly value="<?=$row["tnbp"]?>" name=boq_tnbp[] class="form-control form-control-sm"></div>
                               <div class="col-sm"><input type=text readonly value="<?=$row["nbc"]?>" name=boq_nbc[] class="form-control form-control-sm"></div>
                               <div class="col-sm"><input type=number value="<?=$row["unit_price"]?>" id="boq_unit_price_<?=$i?>" name=boq_unit_price[] onchange=updateunitprice(<?=$i?>) class="form-control form-control-sm boq_unit_price_class" data-id='+i+'></div>
                               <div class="col-sm"><input type=text readonly value="<?=$row["units"]?>" name=boq_units[] class="form-control form-control-sm"></div>
                               <div class="col-sm"><input type=text readonly value="<?=$row["sub_total"]?>" name=boq_sub_total[] id='boq_sub_total_<?=$i?>' onchange=updatesubtotal(<?=$i?>) class="form-control form-control-sm boq_sub_total_class" data-id='+i+'>
                               </div>
                               </div>
                               
              
              <?php 
              $total += $row["unit_price"]*$row["quantity"];
              
              $i++;} ?>
              <div class="row">
                  <div class="col-sm"></div>
                  <div class="col-sm"></div>
                  <div class="col-sm"></div>
                  <div class="col-sm"></div>
                  <div class="col-sm"></div>
                  <div class="col-sm"></div>
                  <div class="col-sm"></div>
              <div class="col-sm">Total</div>
              <div class="col-sm"><input type=text class="form-control form-control-sm boq_total" id="boq_total" readonly value="<?=number_format($total,2,".","");?>"></div>
              </div>
          <input type="hidden" readonly name="totalitems" 
          value="<?=$cnt;?>">
              <?php   } ?>
              </div>
                                                        
        
         <div class="col-lg-6 mt-2">
                                                        <label>Work ID<span class="text-red">*</span></label>
                                                            <input type="text" class="form-control" id="tender_id" name="tender_id"  value="<?php echo $tender_initiation['tender_id']; ?>" required>
                                                        </div>
                                                        
                                                            <div class="col-lg-6 mt-2">
                                                        <label>Tender Reference</label>
                                                            <input disabled="disabled" type="text" class="form-control" id="tender_id" name="tender_id"  value="<?php echo $tender_initiation['tender_ref_number']; ?>" >
                                                        </div>
                                                        
                                                        
                                                        
                                                        <!-- <div class="col-lg-6 mt-2">-->
                                                        <!--<label>Document Cost</label>-->
                                                        <!--    <input type="number" class="form-control" id="tender_document_cost" name="tender_document_cost"  value="<?php echo $tender_initiation['tender_document_cost']; ?>" >(<?php echo getIndianCurrency($tender_initiation['tender_document_cost']); ?>)-->
                                                        <!--    </div>-->
                                                        
                                                        
                                                        <!-- <div class="col-lg-6 mt-2">
                                                        <label>VPT (Value Put Tender)<span class="text-red">*</span></label>
                                                            <input type="number" class="form-control" id="tender_boq_amount" name="tender_boq_amount"  value="<?php echo $tender_initiation['tender_boq_amount']; ?>" required>(<?php echo getIndianCurrency($tender_initiation['tender_boq_amount']); ?>)
                                                        </div>
                                                        
                                                         <div class="col-lg-6 mt-2">
                                                        <label>Earnest Money Deposit (EMD)<span class="text-red">*</span></label>
                                                            <input type="number" class="form-control" id="tender_emd" name="tender_emd"  value="<?php echo $tender_initiation['tender_emd']; ?>" readonly >(<?php echo getIndianCurrency($tender_initiation['tender_emd']); ?>)
                                                    
                                                        </div> -->
                                                        
                                                        <div class="col-lg-6 mt-2">
                                                        <label>VPT (Value Put Tender)<span class="text-red">*</span></label>
                                                        <input type="number" class="form-control" id="tender_boq_amount" name="tender_boq_amount"
                                                                value="<?php echo $tender_initiation['tender_boq_amount']; ?>" required>
                                                        <div id="vpt-in-words" class="mt-1 text-muted">
                                                            (<?php echo getIndianCurrency($tender_initiation['tender_boq_amount']); ?>)
                                                        </div>
                                                        </div>

                                                        <div class="col-lg-6 mt-2">
                                                        <label>Earnest Money Deposit (EMD)<span class="text-red">*</span></label>
                                                        <input type="number" class="form-control" id="tender_emd" name="tender_emd"
                                                                value="<?php echo $tender_initiation['tender_emd']; ?>" readonly>
                                                        <div id="emd-in-words" class="mt-1 text-muted">
                                                            (<?php echo getIndianCurrency($tender_initiation['tender_emd']); ?>)
                                                        </div>
                                                        </div>


                                                    <div class="col-lg-6 mt-2">
                                                        <label>Bid Type<span class="text-red">*</span></label>
                                                        <select class="form-control" name="tender_bid_type" id="tender_bid_type" readonly>
                                                            <option value="">Select Bid Type</option>
                                                            <?php foreach($bidType as $bt) { ?>
      <option value="<?=$bt->bid_type_id?>" <?php if($bt->bid_type_id==$tender_initiation['tender_bid_type']){ ?>Selected<?php } ?> ><?=$bt->bid_type ?></option>                                                      
                                   
                               <?php  }
                                ?>
                                                           </select>
                                                    </div>                                             
                                                    </div> 
                                                  </div>
  <!-- /.card-body -->
</div>
<!-- /.card -->          




   
<!-- /.card -->                                                      
    
                                                   
                                                    

<!-- /.card -->                                                      
    
  
  
  
<!-- /.card -->         

<!-- DOCUMENTS UPLOAD SECTION-->
                                                 
                                                    

<!-- /.card -->                                                      
    
  
  
                                             <div class="row">
                                                <div class="col-lg-12 col-xs-12 form-group">
                                                        <div class="col-lg-12 col-xs-12 form-group"><div class="row">
                                                        
                                                    <!--input type="submit" class="btn btn-success" value="Add to Cart"><i class="bi bi-cart"></i-->
                                                    <button type="submit" id="tenderInitiateUpdate" class="btn btn-success btn-lg" value="update" ><i class="fas fa-shopping-cart"></i>&nbsp;&nbsp;&nbsp;UPDATE TENDER</button>

                                                    </div>  </div>
                                                     <!--div class="col-lg-6 col-xs-12 form-group">
                                                     <input type="button" class="btn btn-secondary" value="Clear">
                                                     </div-->
                                                </div>
                                               </div>      
                                                </div>
                                     <br>  <br>  <br>  <br>
                                    </form>
                    </div>
                             
                           
                        
                        <!--div class="form-group">
                            <div align="left">
                                <a href="revenue_form.php?rID=&amp;mode=Approve" class="btn btn-success">Submit (Publish)</a>
                            </div>
                        </div-->
                    
                </div>
                
            </div>
    </section>
    <!-- /.content -->
 </div>
  <!-- /.content-wrapper -->
   </div>
 </div>
</div>
<!-- ./wrapper -->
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

<!--Toaster-->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

// <script>
//     document.addEventListener('DOMContentLoaded', function () {
//         var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
//         tooltipTriggerList.map(function (tooltipTriggerEl) {
//             return new bootstrap.Tooltip(tooltipTriggerEl)
//         });
//     });
// </script>

// <script>
// document.getElementById('tenderInitiateForm').addEventListener('submit', function () {
//     document.getElementById('spinnerOverlay').style.display = 'block';
// });
// </script>
<script>
document.getElementById('tenderInitiateForm').addEventListener('submit', function (e) {
    const bidType = document.getElementById('tender_bid_type')?.value;

    // Skip validation for financial bid fields if Single Cover (1)
    const skipFields = ['tender_financial_bid_opening_date', 'tender_financial_bid_end_date'];
    if (bidType === '1') {
        skipFields.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.removeAttribute('required'); // Disable required check
            }
        });
    }

    if (!this.checkValidity()) {
        e.preventDefault();
        console.log("Form is invalid. Missing/incorrect fields:");
        Array.from(this.elements).forEach(el => {
            if (!el.checkValidity()) {
                console.log(`⛔ Invalid field: ${el.name || el.id} ➡ ${el.validationMessage}`);
            }
        });
    } else {
        document.getElementById('spinnerOverlay').style.display = 'block';
    }
});
</script>

<script>
// ----- Number to Words Conversion for Indian Currency -----
const words = [
  '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
  'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen',
  'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'
];
const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

function numToWords(n) {
  if (n < 20) return words[n];
  if (n < 100) return tens[Math.floor(n / 10)] + (n % 10 ? ' ' + words[n % 10] : '');
  if (n < 1000) return words[Math.floor(n / 100)] + ' Hundred' + (n % 100 ? ' and ' + numToWords(n % 100) : '');
  if (n < 100000) return numToWords(Math.floor(n / 1000)) + ' Thousand' + (n % 1000 ? ' ' + numToWords(n % 1000) : '');
  if (n < 10000000) return numToWords(Math.floor(n / 100000)) + ' Lakh' + (n % 100000 ? ' ' + numToWords(n % 100000) : '');
  return numToWords(Math.floor(n / 10000000)) + ' Crore' + (n % 10000000 ? ' ' + numToWords(n % 10000000) : '');
}

function getIndianCurrency(amount) {
  const intPart = Math.floor(amount);
  const decimalPart = Math.round((amount - intPart) * 100);
  let result = numToWords(intPart) + ' Rupees';
  if (decimalPart > 0) {
    result += ' and ' + numToWords(decimalPart) + ' Paise';
  }
  return result + ' only';
}

// ----- Update Input Field in Words -----
function updateAmountInWords(inputId, outputId) {
  const input = document.getElementById(inputId);
  const output = document.getElementById(outputId);
  const amount = parseFloat(input.value.replace(/,/g, '')) || 0;
  output.textContent = amount > 0 ? '(' + getIndianCurrency(amount) + ')' : '';
}

// ----- Percentage Calculation Helper -----
function percentage(percent, amount) {
  return (percent / 100) * amount;
}

document.addEventListener('DOMContentLoaded', function () {
  const vptInputId = 'tender_boq_amount';
  const emdInputId = 'tender_emd';
  const vptOutputId = 'vpt-in-words';
  const emdOutputId = 'emd-in-words';

  // Initial update if prefilled
  updateAmountInWords(vptInputId, vptOutputId);
  updateAmountInWords(emdInputId, emdOutputId);

  // On VPT change (blur or change event)
  $("#tender_boq_amount").on("change input blur", function () {
    let boqAmount = parseFloat($("#tender_boq_amount").val()) || 0;
    let emd = 0;

    if (boqAmount >= 2000000) {
      let tempAmount = boqAmount - 2000000;
      emd = parseFloat(percentage(1, 2000000)) + parseFloat(percentage(0.5, tempAmount));
    } else {
      emd = parseFloat(percentage(1, boqAmount));
    }

    $("#tender_emd").val(Math.round(emd));

    // Update both in words
    updateAmountInWords(vptInputId, vptOutputId);
    updateAmountInWords(emdInputId, emdOutputId);
  });
});
</script>

<script>
$(window).on('load', function() {
    let initialForm;
    
    setTimeout(function () {
      initialForm = $('form').serialize();
    }, 1000);

    function isFormChanged() {
        return $('form').serialize() !== initialForm;
    }

    $(document).on('click', '#editGoBtn', function(e) {
        e.preventDefault(); // Prevent the default redirection

        let redirectUrl = $(this).attr('href');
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
                    window.location.href = redirectUrl;
                } else {
                    return;
                }
            });
        } else {
            window.location.href = redirectUrl;
        }
    });
});
</script>
