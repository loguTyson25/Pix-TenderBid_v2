 <!--sidebar-->
 <?php echo view('common/sidebar'); ?>
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    
       <?php 
if (session()->has('message')): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert"
       style="background-color: #2e7d32; color: white; border-color: #27632a;">
    <?= esc(session()->getFlashdata('message')) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"
            style="filter: invert(1);"></button>
  </div>
<?php endif; ?> 

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-5">
            <h1 class="m-0">Tender WORK Initiation</h1>
          </div>
          <div class="col-sm-3"></div>
             <?php if(!empty($tender_initiation)) { ?>
       <div class="col-sm-4">
   <div class="center"> <div class="buttons d-flex flex-row"> <div class="cart"><i class="fa fa-shopping-cart"></i></div> <button onclick="window.location.href = '/viewCart';" class="btn btn-success cart-button px-5">View Tender works (<?php echo count($tender_initiation); ?>)</button></div> </div>
              </div>
<?php } ?>
          <!-- /.col -->
                <?php
                //   pr($tenderData);
                // pr($golist);
                //  pr($Package);
                 
            //   pr($goInfo[0]['go_package_number']);
            //   pr($goInfo[0]['go_package_number']);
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
                                    <form name="tender" id="tenderInitiateForm" method="post" action="<?php echo base_url('submitTenderInitiation'); ?>" enctype="multipart/form-data">
                                     
                             <div class="row">
                                                    
                                                     <div class="col-lg-12 col-xs-12">
                                                    <h4 style="background:#050354;color:#FFFFFF; padding:10px 15px; font-size:16px; margin:10px 0; font-weight:bold;">
                                                        <div class="row">
                                                     <div class="col-lg-2 col-xs-12 align-middle">
                                                        Department :  </div><div class="col-lg-10 col-xs-12 text-start">
                                                            
                                                            <?php if(!empty($tenderData['department_id'])){ ?>
                                                            <select name="department_id" id="department_id" class="form-control">
                                                            <option value="">Select Department</option>
                                                            <?php foreach($departments as $dp){ ?>
                                                             <option value="<?=$dp->department_id?>" <?php if($tenderData['department_id']==$dp->department_id){?>Selected<?php } ?>><?=$dp->department_name;?></option>
                                                            <?php } ?>
                                                            </select> 
                                                            <?php } else { ?>
                                                            <select name="department_id" id="department_id" class="form-control" required>
                                                            <option value="">Select Department</option>
                                                            <?php foreach($departments as $dp){ ?>
                                                             <option value="<?=$dp->department_id?>" <?php echo set_select('department_id',$dp->department_id, ( !empty($postdata['department_id']) && $postdata['department_id'] == $dp->department_id ? TRUE : FALSE )); ?>><?=$dp->department_name;?></option>
                                                            <?php } ?>
                                                            </select> 
                                                            <?php } ?>
                                                            </div></div>
                                                    </h4>
                                                </div>
                                                
                                                     <div class="col-lg-12 col-xs-12">
                                                    <h4 style="background:#050354;color:#FFFFFF; padding:10px 15px; font-size:16px; margin:10px 0; font-weight:bold;">
                                                        <div class="row">
                                                     <div class="col-lg-2 col-xs-12 align-middle">GO : </div><div class="col-lg-10 col-xs-12 text-start">
                                                          <?php if(!empty($tenderData['govt_order_id'])){ 
                                                          
                                                          ?>
                                                         <input type="hidden" name="tender_govt_id1" id="tender_govt_id1" value="<?= trim($tenderData['govt_order_id']); ?>">

                                                         <select name="tender_govt_id" id="tender_govt_id" class="form-control" required >
                                                            <option value="">Select GO</option>
                                                           
                                                            <?php foreach($golist as $go){ 
                                                                // echo $tenderData['govt_order_id']. "<br>";
 ?>                                                             <option value="<?= $go->govt_order_id ?>" <?= (trim($go->govt_order_id) == trim($tenderData['govt_order_id'])) ? 'selected' : '' ?>>
    <?= $go->go_number ?>
</option>
                                                              
                                                            <?php }  ?>
                                                           <!--</select>-->
                                                             <?php }else{ ?>
                                                             <select name="tender_govt_id" id="tender_govt_id" class="form-control" required>
                                                            <option value="">Select GO</option>
                                                                <?php foreach($golist as $go){ ?>
                                                             <option value="<?=$go->govt_order_id?>" <?php echo set_select('tender_govt_id',$go->govt_order_id, ( !empty($postdata['tender_govt_id']) && $postdata['tender_govt_id'] == $go->govt_order_id ? TRUE : FALSE )); ?>><?=$go->go_number ?></option>
                                                             
                                                            <?php }  ?>
                                                             
                                                             <?php } ?>
                                                               </select>
                                                   </div></div> </h4>
                                                    <h4 style="background:#050354;color:#FFFFFF; padding:10px 15px; font-size:16px; margin:10px 0; font-weight:bold;">
                                                        <div class="row">
                                                     <div class="col-lg-2 col-xs-12 align-middle">
                                                        Name of Package :</div>
<div class="col-lg-10 col-xs-12 text-start">
    <select name="gopackage" id="gopackage" class="form-control" required>
        <option value="">Select Package</option>
    </select>
</div>

                                                            </div>
                                                    </h4>
                                                   <div class="col-lg-12 col-xs-12" id="goDetails">
                                                       

                                                   <?php
$goInfo = is_array($goInfo) && isset($goInfo[0]) ? $goInfo[0] : null;
$db=db_connect();
if(!empty($goInfo)){
  
?>
                                               
<div class = "initiateFromGoclass">
<div class="card text-sm ">
<div class="card-header">
<h3 class="card-title">Government Order details &nbsp;&nbsp;<a class="btn btn-info btn-xs" id="editGoBtn" href="<?=base_url();?>/tender/editGO/<?=$goInfo['govt_order_id'];?>"><i class="fas fa-edit" aria-hidden="true"></i>Edit GO</a></h3>
</div>
<div class="card-body p-0" style="display: block;">
<table class="table table-striped projects">
<thead style="text-align:center;">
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
<tbody style="text-align:center;">

<tr>
<td>
<?=$goInfo['govt_order_name'];?><br>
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
                                                       PACKAGE DOCUMENTS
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
                                                <?php 
                                                $tender_announcement_date = '';
                                                $tender_available_from_date = '';
                                                $tender_available_to_date = '';
                                                $tender_pre_bid_meeting_date = '';
                                                $tender_pre_bid_meeting_invite_link = '';
                                                $tender_last_date_submission = '';
                                                $tender_opening_date = '';
                                                $extension_date = '';

                                                if(!empty($goInfo)){
                                                  
                                                  $tender_announcement_date = formatDateMDYGO(eVar($goInfo['tender_announcement_date'] ?? ''));
                                                  $tender_available_from_date = formatDateMDYGO(eVar($goInfo['tender_available_from_date'] ?? ''));
                                                  $tender_available_to_date = formatDateMDYGO(eVar($goInfo['tender_available_to_date'] ?? ''));
                                                  $tender_pre_bid_meeting_date = formatDateMDYGO(eVar($goInfo['tender_pre_bid_meeting_date'] ?? ''));
                                                  $tender_pre_bid_meeting_invite_link = eVar($goInfo['tender_pre_bid_meeting_invite_link'] ?? '');
                                                  $tender_last_date_submission = formatDateMDYGO(eVar($goInfo['tender_last_date_submission'] ?? ''));
                                                  $tender_opening_date = formatDateMDYGO(eVar($goInfo['tender_opening_date'] ?? ''));
                                                  $extension_date = formatDateMDYGO(eVar($goInfo['extension_date'] ?? ''));
                                        
                                                  
                                                }
                                                ?>
                                                    <div class="col-lg-6 mt-2">
                                                        <label>Notification Date<span class="text-red">*</span></label>
                                                        <input required type="datetime-local"  class="form-control" name="tender_announcement_date" id="tender_announcement_date" value="<?=$tender_announcement_date;?>">
                                                    </div>
                                                    
                                                   
                                                    <div class="col-lg-6 mt-2">
                                                     
                                                     <label>Tender Period From<span class="text-red">*</span></label>
                                                    
                                                     <input required type="datetime-local" class="form-control" name="tender_available_from_date"  id="tender_available_from_date" min="<?= !empty($tender_announcement_date) ? date('Y-m-d\TH:i', strtotime($tender_announcement_date . ' +1 day')) : ''; ?>" value="<?=$tender_available_from_date;?>">
                                                    
                                                 </div>
                                                        <div class="col-lg-6 mt-2">
                                                        <label>Tender Period To<span class="text-red">*</span></label>
                                                            <input  required type="datetime-local" class="form-control" name="tender_available_to_date" id="tender_available_to_date" min="<?= !empty($tender_available_from_date) ? date('Y-m-d\TH:i', strtotime($tender_available_from_date . ' +1 day')) : ''; ?>" value="<?=$tender_available_to_date;?>">
                                                        </div>
                                                         <div class="col-lg-6 mt-2">
                                                        <label>Pre Bid Meeting Date<span class="text-red">*</span></label>
                                                            <input  type="datetime-local" required class="form-control" name="tender_pre_bid_meeting_date" id="tender_pre_bid_meeting_date" min="<?=$tender_available_from_date;?>" max="<?=$tender_available_to_date;?>" value="<?=$tender_pre_bid_meeting_date;?>" >
                                                        </div>
                                                        
                                                        <div class="col-lg-6 mt-2">
                                                            <label>Pre Bid Meeting Invite Link</label>
                                                            <div class="input-group mb-3">
                                                              <span class="input-group-text" id="basic-addon3">http://</span>
                                                              <input type="text" class="form-control"  name="tender_pre_bid_meeting_invite_link" id="tender_pre_bid_meeting_invite_link" value="<?=$tender_pre_bid_meeting_invite_link;?>"> 
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="col-lg-6 mt-2">
                                                        <label>Last Date For Submission<span class="text-red">*</span></label>
                                                            <input  type="datetime-local" required class="form-control" name="tender_last_date_submission" id="tender_last_date_submission" min="<?= !empty($tender_available_from_date) ? date('Y-m-d\TH:i', strtotime($tender_available_from_date . ' +1 day')) : ''; ?>" value="<?=$tender_last_date_submission;?>">
                                                        </div>
                                                        <?php
                                                        // time restrict  stop  R: loganathan 
                                                            // $submissionDate = $tender_last_date_submission;
                                                            // $extensionDate = $extension_date;

                                                            // $finalDate = '';

                                                            // if (!empty($submissionDate) && !empty($extensionDate)) {
                                                            //     $finalDate = (strtotime($extensionDate) > strtotime($submissionDate)) ? $extensionDate : $submissionDate;
                                                            // } elseif (!empty($extensionDate)) {
                                                            //     $finalDate = $extensionDate;
                                                            // } elseif (!empty($submissionDate)) {
                                                            //     $finalDate = $submissionDate;
                                                            // }
                                                            
                                                            $submissionDate = $tender_last_date_submission;
$extensionDate  = $extension_date;
$finalDate      = '';

if (!empty($submissionDate)) {
    $submissionDate = date('Y-m-d', strtotime($submissionDate)); // strip time
}

if (!empty($extensionDate)) {
    $extensionDate = date('Y-m-d', strtotime($extensionDate)); // strip time
}

if (!empty($submissionDate) && !empty($extensionDate)) {
    // Compare only by date (no time)
    $finalDate = ($extensionDate > $submissionDate) ? $extensionDate : $submissionDate;
} elseif (!empty($extensionDate)) {
    $finalDate = $extensionDate;
} elseif (!empty($submissionDate)) {
    $finalDate = $submissionDate;
}

                                                        ?>
                                                    <div class="col-lg-6 mt-2" id="tender_opening_date_div">
                                                        <label>Tender Opening Date<span class="text-red">*</span></label>
                                                        <input  required type="datetime-local" class="form-control" name="tender_opening_date" id="tender_opening_date"  value="<?=$tender_opening_date;?>" >
                                                    </div>
                                                    
                                                    <div class="col-lg-6 mt-2" id="extension_date">
                                                        <label>Tender Extension Date</label>
                                                        <input type="datetime-local" class="form-control date-only" name="extension_date" id="tender_extension_date" min="<?= !empty($tender_last_date_submission) ? date('Y-m-d\TH:i', strtotime($tender_last_date_submission . ' +1 day')) : ''; ?>" value="<?=$extension_date;?>">
                                                    </div>
                                                     
                                                    <div class="col-lg-6 mt-2" id="tender_financial_bid_opening_date_div" style="display:none;">
                                                        <label>Technical & Financial Bid Opening Date<span class="text-red">*</span></label>
                                                        <input required type="datetime-local" class="form-control" name="tender_financial_bid_opening_date" id="tender_financial_bid_opening_date" min="<?= !empty($finalDate) ? date('Y-m-d\TH:i', strtotime($finalDate . ' +1 day')) : '' ?>"  value="<?=$tender_opening_date;?>" >
                                                    </div>
                                                     
                                                     <div class="col-lg-6 mt-2" id="tender_technical_bid_opening_date_div" style="display:none;">
                                                        <label>Technical & Financial Bid End Date<span class="text-red">*</span></label>
                                                        <input required type="datetime-local" class="form-control"  name="tender_financial_bid_end_date" id="tender_financial_bid_end_date" min="<?= !empty($tender_opening_date) ? date('Y-m-d\TH:i', strtotime($tender_opening_date . ' +1 day')) : ''; ?>" value="<?php echo set_value('tender_financial_bid_end_date'); ?>">
                                                    </div>
                                                     
  </div>                                              
  </div>
  <!-- /.card-body -->
</div>
<!-- /.card --> 
<script>
    $(document).ready(function(){
        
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
            const $fieldsToReset = $('#tender_pre_bid_meeting_date,  #tender_opening_date, #tender_extension_date');
            updateDate($from, fromDate, $to, $fieldsToReset);
        });
        
        $(document).on("input", "#tender_last_date_submission", function () {
    const $from = $(this);
    const fromDate = $from.val();

    const $extensionDate = $('#tender_extension_date');
    const extensionDateVal = $extensionDate.val();

    const $openingDate = $('#tender_opening_date');
    const $financialBidDate = $('#tender_financial_bid_opening_date');
    const $fieldsToReset = $openingDate.add($extensionDate).add($financialBidDate);

    if (!fromDate) {
        $fieldsToReset.val('').attr('min', '');
        return;
    }

    let baseDate;
    if (!extensionDateVal) {
        baseDate = new Date(fromDate);
        const nextDay = new Date(baseDate);
        nextDay.setDate(nextDay.getDate() + 1);
        $extensionDate.attr('min', toDatetimeLocalString(nextDay));
    } else {
        baseDate = new Date(extensionDateVal);
    }

    baseDate.setDate(baseDate.getDate() + 1);
    const minDateStr = toDatetimeLocalString(baseDate);

    $openingDate.attr('min', minDateStr);
    $financialBidDate.attr('min', minDateStr);

    if (!extensionDateVal) {
        $extensionDate.attr('min', minDateStr);
    }

    // Reset if fromDate is later than extensionDate
    if (extensionDateVal && new Date(fromDate) > new Date(extensionDateVal)) {
        const resetMinDate = new Date(fromDate);
        resetMinDate.setDate(resetMinDate.getDate() + 1);
        const resetMinStr = toDatetimeLocalString(resetMinDate);
        $fieldsToReset.val('').attr('min', resetMinStr);
    }
});

  $(document).on("input", "#tender_available_to_date", function () {
    let fromDate = $(this).val();
    $("#tender_last_date_submission").val(fromDate);
});

$(document).on("input", "#tender_available_to_date", function () {
    let fromDate = $("#tender_available_to_date").val();
    $("#tender_last_date_submission").val(fromDate);
});
      
        $(document).on("input", "#tender_financial_bid_opening_date", function(){
            const $from = $(this);
            const fromDate = $from.val();
            const $to = $('#tender_financial_bid_end_date');
            const $fieldsToReset = $('#tender_financial_bid_end_date');
            updateDate($from, fromDate, $to, $fieldsToReset);
        });
        
        $(document).on("input", "#tender_extension_date", function () {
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
                $('#tender_pre_bid_meeting_date').attr('min', tenderPeriodFrom).attr('max', tenderPeriodTo);
            }else{
                $('#tender_pre_bid_meeting_date').val('');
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
                                                
                                         <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender BOQ Document<span class="text-red">*</span></label>
                                                <input type="file" accept=".pdf" required class="form-control validatepdf"  name="tender_boq_document" >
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
                                                <input type="file" accept=".pdf" required class="form-control validatepdf" name="other_tender_documents[]"  >
                                                <span class="pdf-validation-error" style="color:red;"></span>
                                            </div>
                                         
   </div>                                              
  </div>
  <!-- /.card-body -->
</div>
<!-- /.card -->      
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
                     
                          
                             <option value="<?=$cat->work_type_main_id?>" <?php echo set_select('work_type_main_cat_id',$cat->work_type_main_id, ( !empty($postdata['work_type_main_cat_id']) && $postdata['work_type_main_cat_id'] == $cat->work_type_main_id ? TRUE : FALSE )); ?>><?=$cat->work_type_main ?></option>
                       <?php  }  ?>
                </select>
            </div>
            <div class="col-lg-6 col-xs-12 form-group">
                                                            <label>Sub Work Type<span class="text-red">*</span></label>
                                                            <select class="form-control" name="work_type_sub_cat_id" id="work_type_sub_cat_id" required>
                                                                <option value="">Select Sub Category</option>
                                                               
                                                               
                                                   
                                                            </select>
                                                        </div>
            <div class="col-lg-6 col-xs-12 form-group">
                <label>Service Type<span class="text-red">*</span></label>
                <select class="form-control" name="work_Service_type" id="work_Service_type" required>
                      <option value="">Select Category Type</option>
                    <option value="New" <?= set_value('work_Service_type') == 'New' ? 'selected' : '' ?>>New</option>
                    <option value="Repair" <?= set_value('work_Service_type') == 'Repair' ? 'selected' : '' ?>>Repair</option>
                    <option value="New/Repair" <?= set_value('work_Service_type') == 'New/Repair' ? 'selected' : '' ?>>New/Repair</option>  
                </select>
            </div>
            
            <div class="col-lg-6 col-xs-12 form-group">
                <label>Category<span class="text-red">*</span></label>
                <select class="form-control" name="work_type_cat" id="work_type_cat" required>
                    <option value="">Select Sub Work Type</option>
                    <option value="Boys" <?= set_value('work_type_cat') == 'Boys' ? 'selected' : '' ?>>Boys</option>
                    <option value="Girls" <?= set_value('work_type_cat') == 'Girls' ? 'selected' : '' ?>>Girls</option>
                    <option value="Both" <?= set_value('work_type_cat') == 'Both' ? 'selected' : '' ?>>Both</option>
                </select>

            </div>    
           <!-- <div class="col-lg-6 mt-2">-->
           <!--     <label>Strength<span class="text-red"></span></label>-->
               <!--<input type="text"  class="form-control" title="Strength" id="Strength" name="Strength"  value="<?php echo set_value('Strength'); ?>" >-->
           <!--</div>-->
           <!--<div class="col-lg-6 mt-2">-->
           <!--     <label>Count<span class="text-red"></span></label>-->
               <!--<input type="number"  class="form-control"  id="Count" name="Count"  value="<?php echo set_value('Count'); ?>" >-->
           <!--</div>-->
           <div class="col-lg-6 mt-2">
    <label for="Strength">
        Strength
        <i class="fas fa-info-circle text-muted" data-bs-toggle="tooltip" data-bs-placement="top"
           title="Enter the type or description of the strength (e.g., manpower)."></i>
    </label>
    <input type="text"  class="form-control" title="Strength" id="Strength" name="Strength"  value="<?php echo set_value('Strength'); ?>" >
</div>

<div class="col-lg-6 mt-2">
    <label for="Count">
        Count
        <i class="fas fa-info-circle text-muted" data-bs-toggle="tooltip" data-bs-placement="top"
           title="Enter the count of sub work types."></i>
    </label>
    <input type="number"  class="form-control"  id="Count" name="Count"  value="<?php echo set_value('Count'); ?>" >
</div>

      </div>
  </div>
 </div>
</div>
          
                                                
                                               <div class="col-lg-12 col-xs-12 mt-3"> 
                                                <div class="card">
 <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
                                                      WORK TYPE DETAILS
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
                                                        <input type="hidden" id="tender_division_hi" name="tender_division" value="" required />
                                                        <input type="hidden" id="tender_status" name="status" value="Tender Created"/>
                                                        <select class="form-control" name="tender_division" id="tender_division" disabled required>
                                                            
                                                            <option value="">Select Division</option>
                               <?php  foreach($divisions as $d1) { ?>
                                     
                                     <option value="<?=$d1->division_id?>" <?php echo set_select('tender_division',$d1->division_id, ( !empty($postdata['tender_division']) && $postdata['tender_division'] == $d1->division_id ? TRUE : FALSE )); ?>><?=$d1->division_name ?></option>
                               <?php } ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-lg-6 col-xs-12 form-group">
                                                        <label>District<span class="text-red">*</span></label>
                                                        <select class="form-control" name="tender_district" id="tender_district" required>
                                                            <option value="">Select District</option>
                                                        </select>
                                                    </div>
                                                      
                                                        <div class="col-lg-6 col-xs-12 form-group">
                                                            <label>Scheme Name<span class="text-red"></span></label>
                                                            <select class="form-control" name="SchemeName" id="SchemeName" >
                                                            </select>
                                                        </div>
                                                        <div class="col-lg-6 d-none">
                                                           <label>Work Serial No<span class="text-red"></span></label>
                                                               <input type="text"  class="form-control"  id="Workserialno" name="Workserialno"  value="<?php echo set_value('Workserialno'); ?>" >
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
                                    
                                    </div>
                                    <div class="row  input-group mb-3 col-md-12 col-xs-12 form-group" id="display_excel_data">
                                    </div> 
                               </div>
    <!--<div class="row">-->
                                                        
                                                    
                                                    
                                                        <!--div class="col-lg-6 mt-2">
                                                           <label>Tender Ref Number<span class="text-red">*</span></label>
                                                               <input type="text" class="form-control" id="tender_ref_number" name="tender_ref_number"  value="<?php echo set_value('tender_ref_number'); ?>" >
                                                           </div-->
                                                           
                                                            <div class="col-lg-6">
                                                           <label>Work ID<span class="text-red">*</span></label>
                                                               <input type="text" required class="form-control"  id="tender_id" name="tender_id"  value="<?php echo set_value('tender_id'); ?>" >
                                                           </div>
                               <!--</div>-->
                                                           <div class="row">   
                                                           
                                                           <!-- <div class="col-lg-6 mt-2">-->
                                                           <!--<label>Document Cost</label>-->
                                                           <!--    <input type="number" class="form-control" id="tender_document_cost" name="tender_document_cost"  value="<?php echo set_value('tender_document_cost'); ?>" >-->
                                                           <!--</div>-->
                                                           
                                                           
                                                           <!--<div class="col-lg-6 mt-2">-->
                                                           <!--<label>VPT (Value Put Tender)<span class="text-red">*</span></label>-->
                                                           <!--    <input type="number" class="form-control" required id="tender_boq_amount" name="tender_boq_amount"  value="<?php echo set_value('tender_boq_amount'); ?>" >-->
                                                           <!--    <p id="amount-in-words" class="mt-1"></p>-->
                                                           <!--</div>-->
                                                           
                                                           <!-- <div class="col-lg-6 mt-2">-->
                                                           <!--<label>Earnest Money Deposit (EMD)<span class="text-red">*</span></label>-->
                                                           <!--    <input type="number" class="form-control" id="tender_emd" name="tender_emd"  value="<?php echo set_value('tender_emd'); ?>" readonly >-->
                                                           <!--    <p id="amount-in-words" class="mt-1"></p>-->
                                                           <!--</div>-->
                                                           
                                                           <div class="col-lg-6 mt-2">
    <label>VPT (Value Put Tender)<span class="text-red">*</span></label>
    <input type="number" class="form-control" required id="tender_boq_amount" name="tender_boq_amount" value="<?php echo set_value('tender_boq_amount'); ?>">
    <p id="vpt-in-words" class="mt-1 text-muted"></p>
</div>

<div class="col-lg-6 mt-2">
    <label>Earnest Money Deposit (EMD)<span class="text-red">*</span></label>
    <input type="number" class="form-control" id="tender_emd" name="tender_emd" value="<?php echo set_value('tender_emd'); ?>" readonly>
    <p id="emd-in-words" class="mt-1 text-muted"></p>
</div>


                                                           
                                                       <div class="col-lg-6 mt-2">
                                                           <label>Bid Type<span class="text-red">*</span></label>
                                                           <select class="form-control" name="tender_bid_type" id="tender_bid_type" readonly>
                                                               <option value="">Select Bid Type</option>
                                                               <?php foreach($bidType as $bt) { ?>
         <option value="<?=$bt->bid_type_id?>" <?php echo set_select('tender_bid_type',$bt->bid_type_id, ( !empty($postdata['tender_bid_type']) && $postdata['tender_bid_type'] == $bt->bid_type_id ? TRUE : FALSE )); ?>><?=$bt->bid_type ?></option>                                                      
                                      
                                  <?php  }
                                   ?>
                                                              </select>
                                                       </div>
                                                       <script>
                                                           $(document).ready(function(){
                                                               $('#tender_bid_type').val('<?= $postdata['tender_bid_type'] ?? '' ?>').trigger('change');
                                                           });
                                                       </script>
                                                         
          </div>      
                               
                                                        
         </div>                                              
  </div>
  <!-- /.card-body -->
</div>
<!-- /.card -->          


 


                                         
    
  
  
  
<!-- /.card -->                                           
                                             <div class="row">
                                                <div class="col-lg-12 col-xs-12 form-group">
                                                        <div class="col-lg-12 col-xs-12 form-group">
                                                            <div class="col text-center">
                                                                <button type="submit" name="action" id="tenderInitiateSubmit" class="btn btn-success btn-lg submitbtn" style="display:none;" value="submit" ><i class="fas fa-check"></i>&nbsp;&nbsp;&nbsp;SUBMIT</button>
                                                                <button type="submit" name="action" id="tenderInitiateSubmit" class="btn btn-primary btn-lg nextbtn"  style="display:none;" value="next" ><i class="fa fa-arrow-right"></i>&nbsp;&nbsp;&nbsp;NEXT</button>
                                                    <!--  <div class="col-auto">  -->
                                                    <!--input type="submit" class="btn btn-success" value="Add to Cart"><i class="bi bi-cart"></i-->
                                                    <!--<button type="submit" id="tenderInitiateSubmit" class="btn btn-secondary px-5 py-3 rounded-pill shadow-sm fs-5" value="Add to cart" ><i class="fas fa-shopping-cart"></i>&nbsp;&nbsp;&nbsp;ADD TENDER WORK</button>-->
                                                    <!-- </div>-->
                                                    <!-- <div class="col-auto">  -->
                                                    <!--<button type="button" id="backButton" class="btn btn-secondary px-5 py-3 rounded-pill shadow-sm fs-5" onclick="history.back()">Back</button>-->
                                                    <!-- </div>-->
                                                    </div> 
                                                    </div>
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

<!-- ./wrapper -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        loadDate();
        const selectedGoPackageNumber = <?= !empty($tenderData['packagename']) ? json_encode($tenderData['packagename']) : 'null' ?>;
        $('.nextbtn, .submitbtn').hide();
        const tenderGovermentId = $('#tender_govt_id').val();
        
        if(tenderGovermentId != null && tenderGovermentId != 0){
            getPackageDetails(selectedGoPackageNumber).then(function() {
                loadDate(); // wait after package is loaded
            });
        }
        
        $(document).on('change', '#tender_govt_id', function(){
            getPackageDetails().then(function() {
                loadDate();
            });
        });
        
        function loadDate(){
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

        
        }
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
    //          const pad = (n) => n.toString().padStart(2, '0');
    // return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
        }
        
        function getPackageDetails(defaultPackage = null){
            const govermentIdValue = $('#tender_govt_id').val();
            const packageSelect = $('#gopackage');
            
            if (!govermentIdValue) {
                packageSelect.val('').prop('disabled', true).html('<option value="">Select Package</option>');
                return Promise.resolve();
            }
    
            return $.ajax({
                url: '<?= site_url("tender/get-package-details") ?>',  
                type: 'POST',
                dataType: 'json',
                data: {
                    govt_order_id : govermentIdValue
                },
                success:function(data)
                {
                    const options = data.map(d => {
                        const work = d.work ?? 0;
                        const statics = d.statics ?? 0;
                        const remainingCount = work - statics;
                        const disabled = remainingCount <= 0 ? 'disabled' : '';
                        const selected = defaultPackage == d.package ? 'selected' : '';
                        return `<option value="${d.package}" ${disabled} ${selected}>Package ${d.package}</option>`;
                    });
                    packageSelect.html('<option value="">Select Package</option>' + options.join(''));
                    if(defaultPackage != null){
                        handleButtonView();
                    }
                },
                error: function () {
                    packageSelect.html('<option value="">Error loading Package</option>');
                }
            });
        }
        
        $(document).on('change', '#gopackage', function(){
            handleButtonView();
        });
        
        
        function handleButtonView(){
            const packageValue = $('#gopackage').val();
            const govermentValue = $('#tender_govt_id').val();
            $.ajax({
                url: '<?= site_url("tender/get-single-package-details") ?>',  
                type: 'POST',
                dataType: 'json',
                data: {
                    govt_order_id : govermentValue,
                    package: packageValue
                },
                beforeSend: function(xhr) {
                    $('.nextbtn, .submitbtn').hide();
                },
                success: function(response) {
                    if(response.status === 'success'){
                        const data = response.data;
                        if(data){
                            const tenderStatus = data['status'] == 'Not Created' ? 'Tender Created' : data['status'];
                            $('#tender_status').val(tenderStatus);
                            $('#tender_division').val(data['division']).trigger('change');
                            $('#tender_division_hi').val(data['division']);
                            const remainingCount = data['work'] - data['statics'];
                            if(remainingCount <= 0){
                                $('.nextbtn, .submitbtn').hide();
                            }else if(remainingCount == 1){
                                $('.submitbtn').show();
                                $('.nextbtn').hide();
                            }else if(remainingCount > 1){
                                $('.submitbtn').show();
                                $('.nextbtn').show();
                            }else{
                                $('.nextbtn, .submitbtn').hide();
                            }
                        }else{
                            $('#tender_division').val('').trigger('change');
                            $('#tender_division_hi').val('');
                            $('#tender_status').val('Tender Created');
                        }
                    }
                    getDistrict();
                },
                error: function(xhr, status, error) {
                    // Called on error (e.g. network issues, 500 errors)
                    $('.nextbtn, .submitbtn').hide();
                    console.error('AJAX Error:', status, error);
                    alert('Something went wrong!');
                }
            });
        }
        
        function getDistrict(){
            const divisionId = $('#tender_division').val();
            const districtSelect = $('#tender_district');

            if (!divisionId) {
                districtSelect.val('').html('<option value="">Select District</option>');
                return;
            }
            
            districtSelect.prop('disabled', false);
            
            $.ajax({
                url:"<?php echo base_url('/getDistrict') ?>/"+divisionId,
                method:"GET",
                dataType:"JSON",
                success:function(data)
                {
                    const options = data.map(d => `<option value="${d.district_id}">${d.district_name}</option>`);
                    districtSelect.html('<option value="">Select District</option>' + options.join(''));
                },
                error: function () {
                    districtSelect.html('<option value="">Error loading districts</option>');
                }
            });
        }
    });
    
    document.addEventListener('DOMContentLoaded', function () {
    const extensionDate = document.querySelector('[name="tender_extension_date"]');
    
    // Example: dynamically set min based on tender opening date
    const tenderOpeningDate = document.querySelector('[name="tender_opening_date"]');
    
    if (extensionDate && tenderOpeningDate && tenderOpeningDate.value) {
        const minDate = new Date(tenderOpeningDate.value);
        if (!isNaN(minDate.getTime())) {
            minDate.setDate(minDate.getDate() + 1); // Require extension to be AFTER opening

            // Format for datetime-local input
            const isoMin = minDate.toISOString().slice(0, 16);
            extensionDate.min = isoMin;
        }
    }
});

</script>
<script>
//     function getIndianCurrency(amount) {
//         const words = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
//             'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen',
//             'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
//         const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

//         function numToWords(n) {
//             if (n < 20) return words[n];
//             if (n < 100) return tens[Math.floor(n / 10)] + (n % 10 ? ' ' + words[n % 10] : '');
//             if (n < 1000) return words[Math.floor(n / 100)] + ' Hundred' + (n % 100 ? ' and ' + numToWords(n % 100) : '');
//             if (n < 100000) return numToWords(Math.floor(n / 1000)) + ' Thousand' + (n % 1000 ? ' ' + numToWords(n % 1000) : '');
//             if (n < 10000000) return numToWords(Math.floor(n / 100000)) + ' Lakh' + (n % 100000 ? ' ' + numToWords(n % 100000) : '');
//             return numToWords(Math.floor(n / 10000000)) + ' Crore' + (n % 10000000 ? ' ' + numToWords(n % 10000000) : '');
//         }

//         const intPart = Math.floor(amount);
//         const decimalPart = Math.round((amount - intPart) * 100);
//         let result = numToWords(intPart) + ' Rupees';
//         if (decimalPart > 0) result += ' and ' + numToWords(decimalPart) + ' Paise';
//         return result + ' only';
//     }

//     function updateAmountInWords(inputId, outputId) {
//         const input = document.getElementById(inputId);
//         const output = document.getElementById(outputId);
//         const amount = parseFloat(input.value.replace(/,/g, '')) || 0;

//         if (!amount || amount === 0) {
//             output.textContent = '';
//         } else {
//             output.textContent = '(' + getIndianCurrency(amount) + ')';
//         }
//     }

//     document.addEventListener('DOMContentLoaded', function () {
//         const vptInput = document.getElementById('tender_boq_amount');
//         const emdInput = document.getElementById('tender_emd');

//         // Initial update
//         updateAmountInWords('tender_boq_amount', 'vpt-in-words');
//         updateAmountInWords('tender_emd', 'emd-in-words');

//         vptInput.addEventListener('input', function () {
//             // Update VPT in words
//             updateAmountInWords('tender_boq_amount', 'vpt-in-words');

//             // Auto calculate EMD (example: 5% of VPT)
//             const vpt = parseFloat(vptInput.value) || 0;
//             const emd = Math.round(vpt * 0.05); // adjust percentage as needed
//             emdInput.value = emd;

//             // Manually update EMD in words (because input event won't fire on readonly)
//             updateAmountInWords('tender_emd', 'emd-in-words');
//         });
//     });
</script>
<!-- <script>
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

    // ----- Auto-calculate EMD based on VPT -----
    function calculateEMD(vptInputId, emdInputId) {
        const vptInput = document.getElementById(vptInputId);
        const emdInput = document.getElementById(emdInputId);

        const vpt = parseFloat(vptInput.value) || 0;
        const emd = Math.round(vpt * 0.05); // 5% of VPT, adjust if needed
        emdInput.value = emd;
    }

    // ----- Initialize Event Listeners -----
    document.addEventListener('DOMContentLoaded', function () {
        const vptInputId = 'tender_boq_amount';
        const emdInputId = 'tender_emd';
        const vptOutputId = 'vpt-in-words';
        const emdOutputId = 'emd-in-words';

        // Initial update
        updateAmountInWords(vptInputId, vptOutputId);
        updateAmountInWords(emdInputId, emdOutputId);

        // On VPT input change
        document.getElementById(vptInputId).addEventListener('input', function () {
            updateAmountInWords(vptInputId, vptOutputId);
            calculateEMD(vptInputId, emdInputId);
            updateAmountInWords(emdInputId, emdOutputId);
        });
    });

</script> -->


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
    
$(document).ready(function () {
    const $financialOpen = $('[name="tender_financial_bid_opening_date"]');
    const $financialEnd = $('[name="tender_financial_bid_end_date"]');
    const $tenderOpen = $('[name="tender_opening_date"]');

    function updateFinanceDateValidation() {
        const bidType = $('[name="tender_bid_type"]').val();
        const isTwoCover = bidType === 'Two Cover' || bidType === '2';
        

        if (!isTwoCover) {
            // Disable required + constraints if not Two Cover
            $financialOpen.prop('required', false).removeAttr('min').removeAttr('max');
            $financialEnd.prop('required', false).removeAttr('min').removeAttr('max');
            console.log("ℹ️ Financial bid dates disabled for Single Cover");
        } else {
            // Restore required and attributes if needed
            $tenderOpen.prop('required', false).removeAttr('min').removeAttr('max');
            $financialOpen.prop('required', true);
            $financialEnd.prop('required', true);
            // Optional: set min if you had it dynamically
        }
    }

    // Initial run
    updateFinanceDateValidation();

    // Run on bid type change
    $('[name="tender_bid_type"]').on('change', updateFinanceDateValidation);

    $('#tenderInitiateForm').on('submit', function (e) {
        e.preventDefault();
        console.clear();
        console.log("🔍 Starting validation...");

        let form = this;
        let isValid = true;

        const bidType = $('[name="tender_bid_type"]').val();

        $(form).find('[required]').each(function () {
            const $field = $(this);
            const name = $field.attr('name');

            if ($field.is('[readonly]') || $field.is(':disabled')) return;

            // These are now dynamically skipped via removal of `required` attribute
            if (!$field.val()) {
                isValid = false;
                console.warn('❌ Missing required:', name);
                $field.addClass('is-invalid');
            } else {
                $field.removeClass('is-invalid');
            }
        });

        const invalidFields = [...form.elements].filter(el => !el.checkValidity());
        if (invalidFields.length > 0) {
            isValid = false;
            console.warn('⚠️ Form is invalid due to HTML5 constraints (e.g. min, max, pattern)');
            invalidFields.forEach(el => {
                console.warn(`⛔ Field '${el.name || el.id}' failed constraint. Value: '${el.value}'`);
                $(el).addClass('is-invalid');
            });
        }

        if (isValid) {
            console.log('✅ All checks passed. Showing spinner & submitting.');
            $('#spinnerOverlay').show();
            form.submit();
        } else {
            console.log('❌ Validation failed. Spinner hidden.');
            $('#spinnerOverlay').hide();
            form.reportValidity(); // Show browser-native errors
            alert('Please fill all required fields correctly.');
        }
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
