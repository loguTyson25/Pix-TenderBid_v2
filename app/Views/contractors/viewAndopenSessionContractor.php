 <!--sidebar-->
 <?php 
 session();
 echo view('common/sidebar'); $db = db_connect();
 
 ?>
 
   <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4">
            <h3 class="m-0">Tender details</h3>
          </div><!-- /.col -->
                    <div class="col-sm-2">
             <?php //pr($tender);
//pr($contractors);
//$tender = $tender[0];

?><span class="badge badge-success btn-lg text-lg"> <?=$tender->bid_type;?></span> 
 
          </div><!-- /.col1 -->
           
         
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
<section class="content">
<div class="container-fluid">
      <div class="row">
                     
                         
                            
                                
                        </div>   
<div class="row text-sm">
<!--div class="col-md-6">  

<div class="card card-primary">
<div class="card-header">
<h3 class="card-title">Overview</h3>
</div>


<div class="card-body">
    
    <table cellpadding="5" cellspacing="5">
        <tr><td>GO Number </td><td><?=$tender->go_number;?></td></tr>
         <tr><td>GO Name</td><td><?=$tender->govt_order_name;?></td></tr>
        
        <tr><td>Tender ID </td><td><?=$tender->tender_id;?></td></tr>
         <tr><td>Tender Title</td><td><?=$tender->tender_title;?></td></tr>
        <tr><td>Division / Disctrict </td><td><?=$tender->division_name;?> / <?=$tender->district_name;?></td></tr>
      
        
    </table>
 


</div>

</div>


</div>



<div class="col-md-6">  

<div class="card card-primary">
<div class="card-header">
<h3 class="card-title">Tender Details</h3>
</div>

<div class="card-body">
    
   <table cellpadding="5" cellspacing="5">
        <tr><td>Work Type</td><td><?=$tender->work_type_main;?></td></tr>
         <tr><td>Work Sub Type</td><td><?=$tender->work_type_sub;?></td></tr>
        <tr><td>Bid Type</td><td><?=$tender->bid_type;?></td></tr>
        <tr><td>Put to Tender(BOQ Amount)</td><td><?=formatBOQ($tender->tender_boq_amount);?></td></tr>
        <tr><td>EMD Amount</td><td><?=$tender->tender_emd;?></td></tr>
    </table>
 


</div>

</div>

</div>
</div--> <!--info div ends -->
<?php 
$tenderOpenedStatus = $db->query("select * from tender_opened where tender_id = '".$tender->tender_initiation_id."' AND tender_opened_status = 1")->getNumRows();
if($tenderOpenedStatus){
?>
<div class="row">
     <?php //echo $this->session->get("tenderDivision");
   //  echo '<br>'.$this->session->get("tenderDistrict");
   //  echo '<br>'.$this->session->get("tenderBidType");
   if($contractors):
      // pr($currentSession);
     if($currentSession->tender_opened_status==1): ?>
    <div class="col-md-12">
    <?php if($currentSession->tender_id==$tender->tender_initiation_id && $currentSession->tender_opened_status==1): ?>
    <div class="row">
        <div class="col-md-12">
    <button disabled type="button" class="btn btn-block bg-gradient-warning btn-flat  btn-sm" > This page will refresh every 30 seconds </button></div>
    <div class="col-md-12">
    
    </div></div>
    </div>
    <?php elseif ($currentSession->tender_division==$tender->tender_division): ?>
     <button disabled type="button" class="btn btn-block bg-gradient-warning btn-flat  btn-lg"> Another tender session Already Opened in Same division</button>
     <?php else: ?>
     <div class="col-md-12"><button type="button" class="btn btn-block bg-gradient-success btn-flat btn-lg" id="btnOpenSession" data-id =<?=$tender->tender_initiation_id;?> >Open Session [<?=count($contractors);?> Bidder(s)]</button>
    <?php endif; ?>
    <br><br>
 <?php else: ?>
   <div class="col-md-12"><button type="button" class="btn btn-block bg-gradient-success btn-flat  btn-lg" id="btnOpenSession" data-id =<?=$tender->tender_initiation_id;?> >Open Session [<?=count($contractors);?> Bidder(s)]</button>
   <?php endif ?>
    </div><br>
</div>
<?php else: ?>
 <button disabled type="button" class="btn btn-block bg-gradient-warning btn-flat  btn-lg"> No bidders for this tender</button></div>
<?php endif ?>
<!-- Accordion 1 List of bidders-->

   <?php if($currentSession->tender_id==$tender->tender_initiation_id):?>
    <div class="card">
<div class="card-header">
<h3 class="card-title">List of Bidders</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>

</div>
</div>
<div class="card-body dataTables_wrapper dt-bootstrap4">
<table class="table table-striped projects text-sm datatables">
<thead>
<tr>
 
<th >
Contractor Details
</th>
<th>Tender Details</th>
<th>
Work value
</th>

<th >
Technical Document Status
</th>
<th>Financial Amt Status</th>

<th>Ratings</th>
<!--th>Bid Amount</th>
<th>Negotiated Amount</th>
<th>Final Amount</th-->
<!--th>Selected</th-->
 <th>Award Status</th>
</tr>
</thead>
<tbody>
    
                                    
                                                           
  <?php if($contractors): 
  foreach($contractors as $cn):
     // pr($cn->sessionDetails);
      
  ?>
  
    
<tr>
    
 <?php
 //echo "select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND contractor_id = '".$cn->contractor_id."' AND session_step_name = technical_documents AND is_published = 1";
 $istechicalVerified = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND contractor_id = '".$cn->contractor_id."' AND session_step_name = 'technical_documents' AND is_published = 1")->getNumRows();
$isFinancialBidcompleted = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND contractor_id = '".$cn->contractor_id."' AND session_step_name = 'financial_bid' AND is_published = 1")->getNumRows();
 $conid = $cn->contractor_id;
 
 ?>
<!--a class="btn btn-primary btn-xs proceedtofinal_btn" href="javascript:;" id="proceedtofinal_btn_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>">
<i class="far fa-fw fa-file-pdf">
</i>
Proceed to Financial
</a><br><br>
<a class="btn btn-primary btn-xs financialbid_btn" href="javascript:;" id="financialbid_btn_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>">
<i class="far fa-fw fa-file-pdf">
</i>
Financial Bid
</a-->
 
 
<td>
Contractor Name <?=$cn->contractor_name;?>-<?=$cn->contractor_id;?><br>
Company Name <?=$cn->contractor_companyname;?><br>
Date Submitted <?=date('d F Y',strtotime($cn->created_at));?><br>
EMD Amount : <?=formatBOQ($tender->tender_emd);?>
<!--
 [EMD_amount] => 
            [EMD_amount_dd] => 
            [EMD_amount_info] =>
-->
</td>
<td><?=$tender->tender_ref_number;?> </td>
<td>
     
 <?=formatBOQ($tender->tender_boq_amount);?>
 <?=formatBOQ($tender->contractor_tender_quote_final_amount);?><br>
</td>
<td >
<i class="fa fa-clock-o" aria-hidden="true"></i>
<?php if($istechicalVerified): ?>
 
<i class="fas fa-badge-check" title="Technical documents verified" aria-hidden="true" style="color:#28a745;font-size:30px;"></i>
<?php else: ?>
Pending
<?php endif ?>


</td>
<td>
      
<i class="fa fa-clock-o" aria-hidden="true"></i>
<?php if(!empty($isFinancialBidcompleted)){ ?>
<i class="fas fa-badge-check" title="Financial Bid verified" aria-hidden="true" style="color:#28a745;font-size:30px;"></i>
<?php }else{ ?> Pending <?php } ?>
</td>
<td>
    <h4>
<?php if($istechicalVerified){
   if($cn->sessionDetails){
      // echo 'step1';
  foreach($cn->sessionDetails as $sd){
      
          if($sd->session_step_name=='technical_documents' && $sd->is_published==1){
              //pr($sd);
              // echo 'step2';
               $td1 = json_decode($sd->session_step_details);
               // pr($td1);
                $avgr = 'average_rating_'.$cn->contractor_id;
               // echo $avgr;
          }  
  }
   }
 
    ?> <?php  if(isset($td1->$avgr)): ?>
    <span class="badge badge-success"><?=number_format($td1->$avgr,1);?></span>
    <?php endif;?>
    <?php }else{ ?>
   
     <span class="badge badge-warning">Pending</span>
    <?php } ?>
    </h4>
    </td>
<!--td><?php /*if(!empty($isFinancialBidcompleted)){ 
   
    if($cn->contractor_tender_quote_final_amount){
         echo $cn->contractor_tender_quote_final_amount;
        echo '<br>'.getIndianCurrency($cn->contractor_tender_quote_final_amount);
    }
   

}else{ ?> Pending <?php } ?></td>
<td>
<!--negotiated amount-->
<?php if(!empty($isFinancialBidcompleted)){ 
   
    if($cn->sessionDetails){
      // echo 'step1';
  foreach($cn->sessionDetails as $sd){
      
          if($sd->session_step_name=='financial_bid' && $sd->is_published==1){
             $fb = json_decode($sd->session_step_details);
              
               $fna = 'contractor_negotiated_amount_'.$cn->contractor_id;
              //pr($fqa);
              if(!empty($fb->$fna))
              {
              echo abs($fb->$fna);
              echo '<br>'.getIndianCurrency(abs($fb->$fna));
              }
          }
  }
    }  
 
}else{ ?> Pending <?php } ?></td>
<td><!--Final amount-->
<?php if(!empty($isFinancialBidcompleted)){ 
   
    if($cn->sessionDetails){
      // echo 'step1';
  foreach($cn->sessionDetails as $sd){
      
          if($sd->session_step_name=='financial_bid' && $sd->is_published==1){
             $fb = json_decode($sd->session_step_details);
            //  pr($fb);
               $fqa = 'contractor_final_amount_'.$cn->contractor_id;
              //pr($fqa);
              if(!empty($fb->$fqa))
              {
              echo abs($fb->$fqa);
              echo '<br>'.getIndianCurrency(abs($fb->$fqa));
              }
          }
  }
    }  
 
}else{ ?> Pending <?php } */ ?></td>
<!--td>Selected</td-->
<td><i class="fa fa-clock-o" aria-hidden="true"></i>
<?php
$tenderAwarded = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND session_step_name = 'tender_award'")->getNumRows();
if(!$tenderAwarded){
echo 'Pending';
}else{
    $tenderAwardedContractor = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND session_step_name = 'tender_award' AND contractor_id ='".$cn->contractor_id."'")->getNumRows();
if($tenderAwardedContractor){
?>
 <button type="button" class="btn btn-success btn-disabled" disabled align="middle"><i class='fas fa-award' style='font-size:36px'></i>Tender Awarded</button>
<?php }else{ ?>
     <button type="button" class="btn btn-info btn-disabled" disabled align="middle">Tender Completed</button>
    <?php
}

}
?>
</td>

</tr>
 
 <?php endforeach ?>
  <?php else: ?>
  <tr><td colspan="7">No Bidders for this tender</td></tr>
 <?php endif ?>
 
 

</tbody>
</table>
</div>

</div> <!--card ends-->
 <?php if($contractors): 
  foreach($contractors as $cn):
   
  ?>
  <!-- 
.tenderSections
technical_documents_
proceedtofinal_
financialbid_
award_documents_
-->
<!-- Technical document section -->

 
  <div class="card card-primary d-none accordionDiv accordionClass_<?=$cn->contractor_id;?>" id="technical_documents_<?=$cn->contractor_id;?>">
<div class="card-header">
<h3 class="card-title">Technical Documents For Contractor <?=$cn->contractor_name;?></h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>

</div>

</div>
<div class="card-body p-0">
  <?php 
  $conid = $cn->contractor_id;
 // pr($cn->sessionDetails);
  if($cn->sessionDetails){
  foreach($cn->sessionDetails as $sd){
          if($sd->session_step_name=='technical_documents'){
             // pr(json_decode($sd->session_step_details));
              $td1 = json_decode($sd->session_step_details);
             // pr($td1);
              $ppc = 'previous_project_checkbox_'.$conid;
      $svc = 'solvency_checkbox_'.$conid;
      $bgc = 'bank_guarantee_checkbox_'.$conid;
      $sbec = 'single_building_exp_checkbox_'.$conid;
      $tvwc = 'total_value_workdone_checkbox_'.$conid;
      $ftc = 'financial_turnover_checkbox_'.$conid;
      $mtc = 'max_turnover_checkbox_'.$conid;
      $cvc = 'class_validity_checkbox_'.$conid;
      $cec = 'class_eligibility_checkbox_'.$conid;
      $avgr = 'average_rating_'.$conid;
      
      
        $ppcv = 'previous_project_rating_'.$conid;
      $svcv = 'solvency_rating_'.$conid;
      $bgcv = 'bank_guarantee_rating_'.$conid;
      $sbecv = 'single_building_exp_rating_'.$conid;
      $tvwcv = 'total_value_workdone_rating_'.$conid;
      $ftcv = 'financial_turnover_rating_'.$conid;
      $mtcv = 'max_turnover_rating_'.$conid;
      $cvcv = 'class_validity_rating_'.$conid;
      $cecv = 'class_eligibility_rating_'.$conid; 
          } 
          
      } 
      
     
  }else{
      
      $td1 = "";
  }
      ?>
     
                                                                  <form  method="POST" class = "add_technical_docs_form" data-contractorID="<?=$cn->contractor_id;?>" id="add_technical_docs_form_<?=$cn->contractor_id;?>" action="<?=base_url('/ajaxPostTechnicaldocumentsinfo') ?>">    
                                                                            <table class="table-sm table table-bordered " width="60%">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th width="22%">Documents</th>
                                                                                        <th width="12%">Verification Status</th>
                                                                                        <th  width="22%">Weightage Scale 10</th>                                                                                     
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                            <tr>
                                                                <td>Previous Project</td>
                                                                <td class="table-data" align="center"><input class="tdcb" name="previous_project_checkbox_<?=$cn->contractor_id;?>" data-test="<?=$td1->$ppc;?>" data-id="<?=$cn->contractor_id;?>" id="previous_project_checkbox_<?=$cn->contractor_id;?>"  type="checkbox" <?php if(isset($td1->$ppc)):?> checked <?php endif ?>></td>
                                                                <td><input type="number" min="0" max="10" name="previous_project_rating_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="previous_project_rating_<?=$cn->contractor_id;?>" class="form-control-sm rating rating1_<?=$cn->contractor_id;?>" style="width:70px;" required <?php if(!isset($td1->$ppc)):?> value="0" disabled <?php else: ?> value="<?=$td1->$ppcv?>" <?php endif ?>></td>                                                                                    
                                                            </tr>
                                                            <tr>
                                                                <td>Solvency</td>
                                                               <td class="table-data" align="center"><input class="tdcb" name="solvency_checkbox_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="solvency_checkbox_<?=$cn->contractor_id;?>" type="checkbox" <?php if(isset($td1->$svc)):?> checked <?php endif ?>></td>
                                                               <td><input type="number" min="0" max="10" name="solvency_rating_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="solvency_rating_<?=$cn->contractor_id;?>" class="form-control-sm rating rating1_<?=$cn->contractor_id;?>" style="width:70px;" required <?php if(!isset($td1->$svc)):?> value="0" disabled <?php else: ?> value="<?=$td1->$svcv?>" <?php endif ?>></td>                                                                                     
                                                            </tr>
                                                            <tr>
                                                                <td>Bank Guarantee</td>
                                                                <td class="table-data" align="center"><input class="tdcb" name="bank_guarantee_checkbox_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="bank_guarantee_checkbox_<?=$cn->contractor_id;?>" type="checkbox" <?php if(isset($td1->$bgc)):?> checked <?php endif ?>></td>
                                                                 <td><input type="number" min="0" max="10" name="bank_guarantee_rating_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="bank_guarantee_rating_<?=$cn->contractor_id;?>" class="form-control-sm rating rating1_<?=$cn->contractor_id;?>" style="width:70px;" required <?php if(!isset($td1->$bgc)):?> value="0" disabled <?php else: ?> value="<?=$td1->$bgcv?>" <?php endif ?>></td>                                                                                       
                                                            </tr>
                                                            <tr>
                                                                <td>Single Building Exp</td>
                                                               <td class="table-data" align="center"><input class="tdcb" name="single_building_exp_checkbox_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="single_building_exp_checkbox_<?=$cn->contractor_id;?>" type="checkbox" <?php if(isset($td1->$sbec)):?> checked <?php endif ?>></td>
                                                                <td><input type="number" min="0" max="10" name="single_building_exp_rating_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="single_building_exp_rating_<?=$cn->contractor_id;?>" class="form-control-sm rating rating1_<?=$cn->contractor_id;?>" style="width:70px;" required <?php if(!isset($td1->$sbec)):?> value="0" disabled <?php else: ?> value="<?=$td1->$sbecv?>" <?php endif ?>></td>                                                                                     
                                                            </tr>
                                                            <tr>
                                                                <td>Total value of work done &amp; Year</td>
                                                               <td class="table-data" align="center"><input class="tdcb" name="total_value_workdone_checkbox_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="total_value_workdone_checkbox_<?=$cn->contractor_id;?>" type="checkbox" <?php if(isset($td1->$tvwc)):?> checked <?php endif ?>></td>
                                                                 <td><input type="number" min="0" max="10" name="total_value_workdone_rating_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="total_value_workdone_rating_<?=$cn->contractor_id;?>" class="form-control-sm rating rating1_<?=$cn->contractor_id;?>" style="width:70px;" required <?php if(!isset($td1->$tvwc)):?> value="0" disabled <?php else: ?> value="<?=$td1->$tvwcv?>" <?php endif ?>></td>   
                                                            </tr>
                                                            <tr>
                                                                <td>Financial Turn-over</td>
                                                                <td class="table-data" align="center"><input class="tdcb" name="financial_turnover_checkbox_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="financial_turnover_checkbox_<?=$cn->contractor_id;?>" type="checkbox" <?php if(isset($td1->$mtc)):?> checked <?php endif ?>></td>
                                                                 <td><input type="number" min="0" max="10" name="financial_turnover_rating_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="financial_turnover_rating_<?=$cn->contractor_id;?>" class="form-control-sm rating rating1_<?=$cn->contractor_id;?>" style="width:70px;" required <?php if(!isset($td1->$mtc)):?> value="0" disabled <?php else: ?> value="<?=$td1->$ftcv?>" <?php endif ?>></td>                                                                                    
                                                            </tr>
                                                            <tr>
                                                                <td>Max Value of Turnover done &amp; year</td>
                                                                <td class="table-data" align="center"><input class="tdcb" name="max_turnover_checkbox_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="max_turnover_checkbox_<?=$cn->contractor_id;?>" type="checkbox" <?php if(isset($td1->$mtc)):?> checked <?php endif ?>></td>
                                                                <td><input type="number" min="0" max="10" name="max_turnover_rating_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="max_turnover_rating_<?=$cn->contractor_id;?>" class="form-control-sm rating rating1_<?=$cn->contractor_id;?>" style="width:70px;" required <?php if(!isset($td1->$mtc)):?> value="0" disabled <?php else: ?> value="<?=$td1->$mtcv?>" <?php endif ?>> </td>                                                                                
                                                            </tr>
                                                            <tr>
                                                                <td>Class Validity</td>
                                                                <td class="table-data" align="center"><input class="tdcb" name="class_validity_checkbox_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="class_validity_checkbox_<?=$cn->contractor_id;?>" type="checkbox" <?php if(isset($td1->$cvc)):?> checked <?php endif ?>></td>
                                                                <td><input type="number" min="0" max="10" name="class_validity_rating_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="class_validity_rating_<?=$cn->contractor_id;?>" class="form-control-sm rating rating1_<?=$cn->contractor_id;?>" style="width:70px;" required <?php if(!isset($td1->$cvc)):?> value="0" disabled <?php else: ?> value="<?=$td1->$cvcv?>" <?php endif ?>></td>                                                                                      
                                                            </tr>
                                                            <tr>
                                                                <td>Class eligitbilty</td>
                                                              <td class="table-data" align="center"><input class="tdcb" name="class_eligibility_checkbox_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="class_eligibility_checkbox_<?=$cn->contractor_id;?>" type="checkbox" <?php if(isset($td1->$cec)):?> checked <?php endif ?>></td>
                                                                <td><input type="number" min="0" max="10" name="class_eligibility_rating_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="class_eligibility_rating_<?=$cn->contractor_id;?>" class="form-control-sm rating rating1_<?=$cn->contractor_id;?>" style="width:70px;" required <?php if(isset($td1->$cec)):?> value="<?=$td1->$cecv?>" <?php else: ?> value="0" disabled <?php endif ?>></td>                                                                                      
                                                            </tr>
                                                           
                                                                                <tr>
                                                                                     <td></td>                                                                                        
                                                                                       <td align="right"><h2>Average</h2></td>
                                                                                        <td><b><h2> <input readonly type="text" name="average_rating_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>" id="average_rating_<?=$cn->contractor_id;?>" class="form-control-sm" style="width:50px;" value="<?php if(isset($td1->$avgr)): ?><?=$td1->$avgr;?><?php endif?>">  </h2></b></td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                             <div class="col-lg-12 col-xs-12 form-group" align="left">
                                            <input type="hidden" name="tenderID" id="tenderID" value="<?=$tender->tender_initiation_id?>">  
                                            <input type="hidden" name="contractorID" id="contractorID" value="<?=$cn->contractor_id;?>">  
                                              <input type="hidden" name="tendersessionID" id="tendersessionID" value="<?=$this->session->get("tenderopenedId");?>">  
                                               <input type="hidden" name="sessionStep" id="sessionStep" value="technical_documents">  
                                 <?php 
                                 $istechicalVerified1 = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND contractor_id = '".$cn->contractor_id."' AND session_step_name = 'technical_documents' AND is_published = 1")->getNumRows();
                                if(!$istechicalVerified1){
                                 ?>
                              <button type="submit" class="btn btn-primary" data-contractorID="<?=$cn->contractor_id;?>" id="add_post_btn_<?=$cn->contractor_id;?>">Save</button>
                                <button type="button" disabled class="btn btn-secondary publishFinancials" id="publishFinancials_<?=$cn->contractor_id;?>" data-contractorid="<?=$cn->contractor_id;?>" data-tenderid="<?=$tender->tender_initiation_id?>"  align="middle">Publish</button>
                              <?php }else{ ?>
                              <button type="button" class="btn btn-success" disabled>Published</button>
                              <?php } ?>
                              
                              <?php 
                              $allContractorcheck1 = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND session_step_name = 'technical_documents'")->getNumRows();
                               $allContractorcheck2 = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND session_step_name = 'technical_documents' AND is_published = 1")->getNumRows();
                              if(($allContractorcheck1==$allContractorcheck2) && count($contractors)==$allContractorcheck2){
                              ?>
                               <button type="button" class="btn btn-info proceedTofinancials" data-contractorid="<?=$cn->contractor_id;?>"  align="middle">Proceed to Financials</button>
                               <?php }else{ ?>
                               <button type="button" disabled class="btn btn-warning btn-disabled" title="All contractors technical documents to be verified"   align="middle">Proceed to Financials</button>
                               <?php } ?>
                            </div>
                                                                    </form>     
                                                                       
                                                                    
    
    </div>
    </div><!-- EOF Technical document section -->
    
    
    
    <!-- Proceed to Financial document section -->
  <div class="card-primary d-none accordionDiv accordionClass_<?=$cn->contractor_id;?>" id="proceedtofinal_<?=$cn->contractor_id;?>">
<div class="card-header">
<h3 class="card-title">Proceed to Financial For Contractor <?=$cn->contractor_name;?></h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>

</div>
</div>
<div class="card-body p-0">
    
    
   <?php
                                            /*
                                        {"pre_qualification_documents_checked":"No",
                                        "no_resequence_checked_":"No",
                                        "rating_provided_checked":"No",
                                        "tenderID":"10",
                                        "contractorID":"12",
                                        "tendersessionID":"",
                                        "sessionStep":"proceed_financial"}    
                                            */   
                                            ?>
                                                            
                                                        <div class="container-fluid">
                                                             <form  method="POST" class = "add_proceed_to_financials_form" data-contractorID="<?=$cn->contractor_id;?>" id="add_proceed_to_financials_form_<?=$cn->contractor_id;?>" action="<?=base_url('/ajaxPostProceedFinancials') ?>">  
                                                           <div class="row">
                                                            <div class="col-lg-12 col-xs-12">
                                                             <?php
                                                             if($cn->esign){
  
      $ptF = json_decode($cn->esign->session_step_details);
      //pr($ptF);
                                                           
 }
                                                             ?>
                                                               <br>
<div class="bg-info color-palette p-1"><h5>Please check the list below and esign to proceed further</h5></div></div>
                                                              
                                                            </div>  <br>
                                                           <div class="row">
                                                               <blockquote class="quote-info">

                                                           <h5>
                                                                All Bidders Pre-Qualification documents checked</h5>  
<div class="btn-group btn-group-toggle" data-toggle="buttons">
<label class="btn bg-olive <?php if($ptF->pre_qualification_documents_checked=='Yes'){?> active<?php } ?> ">
<input type="radio" name="pre_qualification_documents_checked" data-tenderid="<?=$tender->tender_initiation_id;?>" <?php if($ptF->pre_qualification_documents_checked=='Yes'){?> checked<?php } ?> value="Yes" autocomplete="off"> Yes
</label>
<label class="btn bg-olive <?php if(empty($cn->esign) || $ptF->pre_qualification_documents_checked=='No'){?> active<?php } ?> ">
<input type="radio" name="pre_qualification_documents_checked"  data-tenderid="<?=$tender->tender_initiation_id;?>" <?php if(empty($cn->esign) || $ptF->pre_qualification_documents_checked=='No'){?> checked<?php } ?>   value="No" autocomplete="off"> No
</label>
</div>
                                                            
</blockquote>
                                                     <blockquote class="quote-info">
                                                            
                                                          <h5>No re-sequence of order of the qualified bidder </h5>    
  <div class="btn-group btn-group-toggle" data-toggle="buttons">
<label class="btn bg-olive <?php if($ptF->no_resequence_checked=='Yes') { ?> active <?php } ?>">
<input type="radio" name="no_resequence_checked" data-tenderid="<?=$tender->tender_initiation_id;?>"  <?php if($ptF->no_resequence_checked=='Yes'){?> checked<?php } ?>    value="Yes" autocomplete="off" > Yes
</label>
<label class="btn bg-olive <?php if(empty($cn->esign) || $ptF->no_resequence_checked=='No') {?> active<?php } ?>">
<input type="radio" name="no_resequence_checked" data-tenderid="<?=$tender->tender_initiation_id;?>" <?php if(empty($cn->esign) || $ptF->no_resequence_checked=='No'){?> checked<?php } ?>    value="No" autocomplete="off"> No
</label>
 
</div>                                                               
                                                               
</blockquote> 
<blockquote class="quote-info">
                                                            <h5>
                                                                Ratings are provided and concurance with contractors</h5> 
  <div class="btn-group btn-group-toggle" data-toggle="buttons">
<label class="btn bg-olive <?php if($ptF->rating_provided_checked=='Yes'){?> active<?php } ?> ">
<input type="radio" name="rating_provided_checked" data-tenderid="<?=$tender->tender_initiation_id;?>"    <?php if($ptF->rating_provided_checked=='Yes'){?> checked<?php } ?>   value="Yes" autocomplete="off" > Yes
</label>
<label class="btn bg-olive <?php if(empty($cn->esign) || $ptF->rating_provided_checked=='No'){?> active<?php } ?> ">
<input type="radio" name="rating_provided_checked" data-tenderid="<?=$tender->tender_initiation_id;?>"  <?php if(empty($cn->esign) || $ptF->rating_provided_checked=='No'){?> checked<?php } ?>    value="No" autocomplete="off"> No
</label>
 
</div>                                                                  
                                                               
                                                           
                                                            </blockquote>
                                                             </div>
                                                           
                                                                            <div class="col-lg-12 col-xs-12 form-group" align="left">
                                            <input type="hidden" name="tenderID" id="tenderID" value="<?=$tender->tender_initiation_id?>">  
                                            <input type="hidden" name="contractorID" id="contractorID" value="<?=$cn->contractor_id;?>">  
                                              <input type="hidden" name="tendersessionID" id="tendersessionID" value="<?=$this->session->get("tenderopenedId");?>">  
                                               <input type="hidden" name="sessionStep" id="sessionStep" value="proceed_financial">  
                                <?php
             $proceedToFinancialCheck = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND session_step_name = 'proceed_financial' AND is_published = 1")->getNumRows();
             if(!$proceedToFinancialCheck){
             ?>
                             
                                <button type="submit" class="btn btn-secondary publishProceedFinancials" id="publishProceedFinancials_<?=$cn->contractor_id;?>" data-contractorid="<?=$cn->contractor_id;?>" data-tenderid="<?=$tender->tender_initiation_id?>"   align="middle">Verify</button>
                               
                               
                               <?php }else{ ?>
                               <button type="button" disabled class="btn btn-success">Verified</button>
                                
                               <button type="button" class="btn btn-info financialbid_btn" data-id="<?=$cn->contractor_id;?>" data-contractorid="<?=$cn->contractor_id;?>"  align="middle">Proceed to Financial Bid</button>
                               <?php } ?>
                            </div>
                                                     </form>
                                                        </div>

                                                
                                                
    
    </div>
    </div> <!-- EOF Proceed to Financial document section -->
    
     
    <!--  Financial BID section -->
  <div class="card-primary d-none accordionDiv accordionClass_<?=$cn->contractor_id;?>" id="financialbid_<?=$cn->contractor_id;?>">
<div class="card-header">
<h3 class="card-title">Financial Bid For Contractor <?=$cn->contractor_name;?></h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>

</div>
</div>
<div class="card-body p-0">
    
    
    
    <div class="bg-form">
                                                           <!-- show only for two cover-->
                                                                 
                                <!--BOQ list-->
                                  
                                <?php if($tender->tender_bid_type==2){
                                 //$arrDiff =   array_diff((array) $tender->boqDetails,(array) $cn->boqDetails);
                                 
                                  
                                    // TENDER boq details 
                                if($tender->boqDetails){
                                   //pr($tender->boqDetails);
                                      $boq = $tender->boqDetails;
                           ?>
                           
                               <div class="col-md-12">
                                    <div class="row">
                               <div class="col-sm"><h2>Tender BOQ Details</h2></div></div>
                                   <div class="row">
                               <div class="col-sm">Req.qty</div><div class="col-sm">Measurement</div><div class="col-sm">Item</div><div class="col-sm">Desc</div><div class="col-sm">TNBP</div><div class="col-sm">NBC</div><div class="col-sm">Unit price(Rs)</div><div class="col-sm">Units</div><div class="col-sm">Sub Total</div></div></div>
                           <?php 
                           $total = 0;
                           $cnt = 0;
                           for($b=0;$b<count($boq);$b++){ 
                           $cnt++;
                           ?>
                           <div class="col-md-12"> <div class="row">
                          <div class="col-sm"><input type="number" readonly name="boq_qty[]" value="<?=$boq[$b]->quantity;?>" class="form-control form-control-sm "   data-id="<?=$b?>"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->measurement;?>" name="boq_measurement[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->item;?>" work="" excavation="" name="boq_item_name[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->description;?>" work="" excavation="" name="boq_item_description[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->tnbp;?>" name="boq_tnbp[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->nbc;?>" name="boq_nbc[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="number" readonly value="<?=$boq[$b]->unit_price;?>"   name="boq_unit_price[]"   class="form-control form-control-sm" data-id="<?=$b?>" ></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->units;?>" cum="" name="boq_units[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->sub_total;?>" name="boq_sub_total[]"   class="form-control form-control-sm" data-id="<?=$b?>"></div>
                           </div></div>
                           <?php
                           $total += $boq[$b]->sub_total;
                               
                           }  
                                }
                            ?>
                               <div class="row">
                               <div class="col-sm"></div> <div class="col-sm"></div> <div class="col-sm"></div>
                                <div class="col-sm"></div> <div class="col-sm"></div> <div class="col-sm"></div>
                               <div class="col-sm"><h6>Total</h6></div><div class="col-sm text-sm"><?=getIndianCurrency(round($total));?></div><div class="col-sm"><h6 class="text-right"><?=round($total);?></h6></div></div>                                      
                                                                
                            <?php
                                
                                //contractor boq details
                                if($cn->boqDetails){ 
                                $boq = $cn->boqDetails;
                                 $boqtender = $tender->boqDetails;
                                ?>
                                <div class="row">
                               <div class="col-sm"><h2>Contractor BOQ Details</h2></div></div>
                                  <div class="row"><div class="col-sm">Req.qty</div><div class="col-sm">New Req.qty</div><div class="col-sm">Measurement</div><div class="col-sm">Item</div><div class="col-sm">Desc</div><div class="col-sm">TNBP</div><div class="col-sm">NBC</div><div class="col-sm">Unit price(Rs)</div><div class="col-sm">New Unit price(Rs)</div><div class="col-sm">Units</div><div class="col-sm">New Sub Total</div><div class="col-sm">Sub Total</div></div>
                           <?php 
                           $total = 0;
                           $cnt = 0;
                           for($b=0;$b<count($boq);$b++){ 
                               
                                     if(($boqtender[$b]->quantity == $boq[$b]->quantity && $boqtender[$b]->unit_price == $boq[$b]->unit_price && $boqtender[$b]->sub_total == $boq[$b]->sub_total)){
                                           $class1 = "style='background-color:#FF0000 !important;'";
                                     }else{
                                       
                                    $class1 = "";
                                     }
                               
                              
                           $cnt++;
                           ?>
                           <div class="row " <?=$class1;?> >
                          <div class="col-sm"><input type="number" readonly   value="<?=$boq[$b]->quantity;?>" class="form-control form-control-sm "   data-id="<?=$b?>" ></div>
                            <div class="col-sm"><input type="number" name="boq_qty[]" value="<?=$boq[$b]->quantity;?>" class="form-control form-control-sm boq_qty_class" onchange="updateqty1(<?=$b?>,<?=$cn->contractor_id;?>)" data-id="<?=$b?>" id="boq_qty_<?=$b?>"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->measurement;?>" name="boq_measurement[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->item;?>" work="" excavation="" name="boq_item_name[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->description;?>" work="" excavation="" name="boq_item_description[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->tnbp;?>" name="boq_tnbp[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->nbc;?>" name="boq_nbc[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="number" readonly value="<?=$boq[$b]->unit_price;?>"    class="form-control form-control-sm " data-id="<?=$b?>" ></div>
                            <div class="col-sm"><input type="number" value="<?=$boq[$b]->unit_price;?>"   name="boq_unit_price[]" onchange="updateunitprice1(<?=$b?>,<?=$cn->contractor_id;?>)" class="form-control form-control-sm boq_unit_price_class" data-id="<?=$b?>" id="boq_unit_price_<?=$b?>"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->units;?>" cum="" name="boq_units[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->sub_total;?>" name="boq_sub_total[]" id="boq_sub_total_<?=$b?>" onchange="updatesubtotal1(<?=$b?>,<?=$cn->contractor_id;?>)" class="form-control form-control-sm boq_sub_total_class" data-id="<?=$b?>"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->sub_total;?>" class="form-control form-control-sm" data-id="<?=$b?>"></div>
                           </div>
                           <?php
                           $total += $boq[$b]->sub_total;
                               
                           }    
                             }       //pr($cn->boqDetails);
                                
                                }
                                
                                ?>
                             <div class="row">
                               <div class="col-sm"></div> <div class="col-sm"></div> <div class="col-sm"></div>
                                <div class="col-sm"></div> <div class="col-sm"></div> <div class="col-sm"><h6>Total</h6></div><div class="col-sm"><input type="text" class="form-control form-control-sm" name="contractor_tender_quote_final_amount_boq_<?=$cn->contractor_id;?>" id="contractor_tender_quote_final_amount_boq_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>"  value = "<?=round($total);?>" ></div>
                               <div class="col-sm text-sm"><?=getIndianCurrency(round($total));?></div><div class="col-sm"><h6 class="text-right"><h6><input type="text" class="form-control form-control-sm" name="contractor_tender_quote_final_amount_boq_old_<?=$cn->contractor_id;?>" id="contractor_tender_quote_final_amount_boq_old_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>"  value = "<?=round($total);?>" ></h6></div></div>                                      
                                                                
                                                              
                                                                 
                                                               
                                                                
                                                                      
                                                                 
                                                                
                                                                
                                                             <div class="clearfix"></div>
                                                                     
             <?php 
  $conid = $cn->contractor_id;
 // pr($cn->sessionDetails);
  if($cn->sessionDetails){
  foreach($cn->sessionDetails as $sd){
          if($sd->session_step_name=='financial_bid'){
             // pr(json_decode($sd->session_step_details));
              $td1 = json_decode($sd->session_step_details);
             // pr($td1);
              $ppc = 'previous_project_checkbox_'.$conid;
      $ngpc = 'contractor_negotiated_pc_'.$conid;
      $ngamt = 'contractor_negotiated_amount_'.$conid;
      $finalamount = 'contractor_final_amount_'.$conid;
     
  
          } 
          
      } 
      
     
  }else{
      
      $td1 = "";
  }
      ?>                                                          
              <form  method="POST" class = "add_financial_bid_form" data-contractorid="<?=$cn->contractor_id;?>" id="add_financial_bid_form_<?=$cn->contractor_id;?>" action="<?=base_url('/ajaxPostFinancialBid') ?>">                                                 
                                                        <div class="col-lg-12 col-xs-12 form-group text-sm"> 
                                                        <div class="row">

                                                                <div class="col-lg-6 col-xs-12 form-group">
 
                                                                    <label>Contractor</label>
                                                                    <input type="text" class="form-control form-control-sm" id="contractor_name_<?=$cn->contractor_id;?>"  name="contractor_name_<?=$cn->contractor_id;?>"  data-contractorId = "<?=$cn->contractor_id;?>" value="<?=$cn->contractor_name;?>-<?=$cn->contractor_id;?>-<?=$tender->tender_initiation_id;?>" readonly="">
                                                                </div>

                                                                <div class="col-lg-6 col-xs-12 form-group">
                                                                    <label>Company Name</label>
                                                                    <input type="text" class="form-control form-control-sm" id="contractor_company_name_<?=$cn->contractor_id;?>"  name="contractor_company_name_<?=$cn->contractor_id;?>"  data-contractorId = "<?=$cn->contractor_id;?>" value="<?=$cn->contractor_companyname;?>" readonly="">
                                                                </div>

                                                                <div class="col-lg-3 col-xs-12 form-group">
                                                                    <label>Date Submitted</label>
                                                                    <input type="text" class="form-control form-control-sm" id="contractor_tender_submitted_date_<?=$cn->contractor_id;?>"  name="contractor_tender_submitted_date_<?=$cn->contractor_id;?>"  data-contractorId = "<?=$cn->contractor_id;?>" value="<?=date('d F Y',strtotime($cn->contractor_submitted_date));?>" readonly="">
                                                                </div>

                                                                <div class="col-lg-3 col-xs-12 form-group">
                                                                    <label>Put to Tender Amount</label>
                                                                    <input type="text" class="form-control form-control-sm" id="contractor_boq_amount_<?=$cn->contractor_id;?>"  name="contractor_boq_amount_<?=$cn->contractor_id;?>"  data-contractorId = "<?=$cn->contractor_id;?>" value="<?=round($tender->tender_boq_amount);?>" readonly="">
                                                                <?=getIndianCurrency(round($tender->tender_boq_amount));?>
                                                                </div>

                                                                <div class="col-lg-3 col-xs-12 form-group">
                                                                    <label>Quote %</label>
                                                                    <input type="text" class="form-control form-control-sm" id="contractor_quoted_pc_<?=$cn->contractor_id;?>"  name="contractor_quoted_pc_<?=$cn->contractor_id;?>"  data-contractorId = "<?=$cn->contractor_id;?>" value="<?=round($cn->contractor_quote_percentage);?>" readonly="">
                                                                </div>
                                                                
                                                                <div class="col-lg-3 col-xs-12 form-group">
                                                                    <label>Quote Amount</label>
                                                                    <input type="text" class="form-control form-control-sm" id="contractor_quoted_amount_<?=$cn->contractor_id;?>"  name="contractor_quoted_amount_<?=$cn->contractor_id;?>"  data-contractorId = "<?=$cn->contractor_id;?>" value="<?=round($cn->contractor_tender_quote_final_amount);?>" readonly="">
                                                                <?=getIndianCurrency(round($cn->contractor_tender_quote_final_amount));?>
                                                                </div>
                                                                 

                                                                <div class="col-lg-3 col-xs-12 form-group">
                                                                    <label>Negotiated %</label>
                                                                    <input type="number" min="-10" max="10" class="form-control form-control-sm negotiatedpc" id="contractor_negotiated_pc_<?=$cn->contractor_id;?>"  name="contractor_negotiated_pc_<?=$cn->contractor_id;?>" value="<?=$td1->$ngpc;?>"  data-contractorId = "<?=$cn->contractor_id;?>" value="">
                                                                </div>

                                                                <div class="col-lg-3 col-xs-12 form-group">
                                                                    <label>Negotiated Amount</label>
                                                                    <input type="text" class="form-control form-control-sm negotiatedamount" id="contractor_negotiated_amount_<?=$cn->contractor_id;?>"  name="contractor_negotiated_amount_<?=$cn->contractor_id;?>" onchange="testngamt(this.value);"  value="<?=abs($td1->$ngamt);?>"  data-contractorId = "<?=$cn->contractor_id;?>" value="">
                                                               <span id="negotiatedamountinwords_<?=$cn->contractor_id;?>"><?php if(!empty($td1->$ngamt)){  echo getIndianCurrency(abs($td1->$ngamt));}?></span>
                                                                </div>
                                                               
                                                                <div class="col-lg-3 col-xs-12 form-group">
                                                                    <label>Final Amount</label>
                                                                    <input type="text" class="form-control form-control-sm" id="contractor_final_amount_<?=$cn->contractor_id;?>"  name="contractor_final_amount_<?=$cn->contractor_id;?>"  data-contractorId = "<?=$cn->contractor_id;?>" value="<?php if(empty($td1->$finalamount)){echo round($cn->contractor_tender_quote_final_amount);}else{ echo round($td1->$finalamount);}?>" readonly="">
                                                               <span id="finalamountinwords_<?=$cn->contractor_id;?>"> <?php
                                                               if(empty($td1->$finalamount)){$vv= $cn->contractor_tender_quote_final_amount;}else{ $vv = $td1->$finalamount;}
                                                               echo getIndianCurrency(round($vv));?></span>
                                                                </div>
                                                                </div>
                                                                
                                                                
                                                                 <div class="col-lg-6 col-xs-12 form-group">
 <input type="hidden" name="tenderID" id="tenderID" value="<?=$tender->tender_initiation_id?>">  
                                            <input type="hidden" name="contractorID" id="contractorID" value="<?=$cn->contractor_id;?>">  
                                              <input type="hidden" name="tendersessionID" id="tendersessionID" value="<?=$this->session->get("tenderopenedId");?>">  
                                               <input type="hidden" name="sessionStep" id="sessionStep" value="financial_bid">  
                                                                    
  <?php 
                                 $isFinancialBidVerified = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND contractor_id = '".$cn->contractor_id."' AND session_step_name = 'financial_bid' AND is_published = 1")->getNumRows();
                                if(!$isFinancialBidVerified){
                                 ?>
 <button type="submit" class="btn btn-primary" id="add_financial_bid_btn_<?=$cn->contractor_id;?>" data-contractorid="<?=$cn->contractor_id;?>" data-tenderid="<?=$tender->tender_initiation_id?>" > Confirm Negotiation</button>
                            <?php }else{ ?>
  <button type="button" class="btn btn-success" disbaled>Negotiation Completed</button>
                            <?php } ?>
                                      
                                                                 

                                                                </div>
                                                                </div>
                                                                </form>
                                                                  
                                                                     <div class="col-lg-12 col-xs-12 d-none">
                                                                    <h4 style="background:#06568e;color:#FFFFFF; padding:10px 15px; font-size:16px; margin:10px 0; font-weight:bold;">
                                                                    Contactor  BOQ details for Negotiation
                                                                    </h4>
                                                                </div>
                                                                    <div class="clearfix">
                                                                        <div class="col-lg-12 col-xs-12 form-group  d-none" align="left">
                                                                            <div class="table-responsive">
                                                                                <div class="table-wrapper">
                                                                                    <table class="table table-bordered">
                                                                                        <thead>
                                                                                            <tr>

                                                                                                <th>S.No</th>
                                                                                                <th>Item Description</th>
                                                                                                <th>Units</th>
                                                                                                <th>Rate</th>
                                                                                                <th>Quantity</th>
                                                                                                <th>Bid Amount</th>
                                                                                                <th>Negotiated Amount</th>
                                                                                                <th>Final Rate</th>


                                                                                            </tr>
                                                                                        </thead>
                                                                                        <tbody>
                                                                                            <tr>
                                                                                                <td>1</td>
                                                                                                <td>Earth work Excavation</td>
                                                                                                <td>CUM</td>
                                                                                                <td>19200</td>
                                                                                                <td>1</td>
                                                                                                <td>19200</td>
                                                                                                <td>0</td>
                                                                                                <td>19200</td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>2</td>
                                                                                                <td>40mm Concrete</td>
                                                                                                <td>CUM</td>
                                                                                               <td>19200</td>
                                                                                                <td>1</td>
                                                                                                <td>19200</td>
                                                                                                <td>0</td>
                                                                                                <td>19200</td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>3</td>
                                                                                                <td>Earth filling</td>
                                                                                                <td>CUM</td>
                                                                                                <td>19200</td>
                                                                                                <td>1</td>
                                                                                                <td>19200</td>
                                                                                                <td>0</td>
                                                                                                <td>19200</td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>4</td>
                                                                                                <td>Pilnth level concerte</td>
                                                                                                <td>CUM</td>
                                                                                                 <td>19200</td>
                                                                                                <td>1</td>
                                                                                                <td>19200</td>
                                                                                                <td>0</td>
                                                                                                <td>19200</td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>5</td>
                                                                                                <td>Palstering</td>
                                                                                                <td>CUM</td>
                                                                                               <td>19200</td>
                                                                                                <td>1</td>
                                                                                                <td>19200</td>
                                                                                                <td>0</td>
                                                                                                <td>18700</td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td></td>
                                                                                                <td></td>
                                                                                                <td></td>
                                                                                                <td></td>
                                                                                                <td></td>
                                                                                                <td></td>
                                                                                                <td align="right"><h2>Total</h2></td>
                                                                                                <td><b><h2>95500</h2></b></td>
                                                                                            </tr>
                                                                                        </tbody>
                                                                                    </table>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="clearfix"></div>




                                                                <div class="clearfix"></div>
                                                                <br>
                                            

                                                                <div class="clearfix">
                                                                </div>
                                                            </div>
                                                    
                                                </div>
                                                                   
                                            </div>
                                            
                                            
    
    </div>
    </div> <!-- EOF Finalcial BID section -->
    
    
    
  <!--  Awward documents section -->
  <div class="card d-none" id="award_documents_<?=$cn->contractor_id;?>">
<div class="card-header">
<h3 class="card-title">Award documents For Contractor <?=$cn->contractor_name;?></h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>

</div>
</div>
<div class="card-body p-0">
    <div class="row">
      
    <div class="col-lg-6 col-xs-12 form-group">
                                                                <input type="submit" class="btn btn-primary" value="Generate  Letter of Acceptance">

                                                                
                                                            </div>
     <div class="col-lg-6 col-xs-12 form-group">
                                                                

                                                                <input type="submit" class="btn btn-secondary" value="Generate  Work Order Number">
                                                            </div>
    </div>
     </div>
    </div> <!-- EOF Award documents section -->
    
     <?php endforeach ?>
  <?php else: ?>
 No Bidders for this tender 
 <?php endif ?>
   <?php endif ?>
   <?php } ?>
   
    
 



</div> 
        
 
</div>
</div>
</div><!-- /.container-fluid -->
</section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <strong>Copyright &copy; <?=esc(cfg('footer.copyright_year'))?> <a href="#"><?=esc(cfg('brand.org_short'))?></a>.</strong>
    All rights reserved.
     
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->






 

 

    