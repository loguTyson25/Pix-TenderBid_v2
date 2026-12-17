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
                    <h3 class="m-0">Tender Open and Award</h3>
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
                <div class="alert alert-info">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <i class="icon fa fa-info"></i> Last date for submission -
                    <?=date('d F Y h:i A',strtotime($tender->tender_last_date_submission));?>
                    <br><br><i class="icon fa fa-info"></i> Tender Opening Date - 
                   <?php if($ti->tender_bid_type == 2 ){

echo date('d F Y h:i A',strtotime($tender->tender_financial_bid_opening_date));
}else{
    echo date('d F Y h:i A',strtotime($tender->tender_opening_date));
} ?>
                    <?//=date('d F Y h:i A',strtotime($tender->tender_opening_date));?>

                    

                </div>




            </div>
            <div class="row text-sm">
            <div class="col-sm">

                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Overview</h3>
                        </div>


                        <div class="card-body">

                            <table cellpadding="5" cellspacing="5">
                                <tr>
                                    <td>GO Number </td>
                                    <td><?=$tender->go_number;?></td>
                                </tr>
                                
                                <tr>
                                    <td>Tender ID </td>
                                    <td><?=$tender->tender_id;?></td>
                                </tr>
                               
                                <tr>
                                    <td>Tender Ref</td>
                                    <td><?=$tender->tender_ref_number;?></td>
                                </tr>
                                <tr>
                                    <td>Division / District </td>
                                    <td><?=$tender->division_name;?> / <?=$tender->district_name;?></td>
                                </tr>
                                <tr>
                                    <td colspan="2"><br></td>
                                    
                                </tr>


                            </table>
<br>


                        </div>

                    </div>


                </div>



                <div class="col-sm">

                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Tender Details</h3>
                        </div>

                        <div class="card-body">

                            <table cellpadding="5" cellspacing="5">
                                <tr>
                                    <td>Work Type</td>
                                    <td><?=$tender->work_type_main;?></td>
                                </tr>
                                <tr>
                                    <td>Work Sub Type</td>
                                    <td><?=$tender->work_type_sub;?></td>
                                </tr>
                                <tr>
                                    <td>Bid Type</td>
                                    <td><?=$tender->bid_type;?></td>
                                </tr>
                                <tr>
                                    <td>Work Value</td>
                                    <td><?=$tender->tender_boq_amount;?></td>
                                </tr>
                                <tr>
                                    <td>EMD Amount</td>
                                    <td><?=$tender->tender_emd;?></td>
                                </tr>
                            </table>

<br>

                        </div>

                    </div>

                </div>
                <div class="col-sm">
                <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Tender Documents</h3>
                        </div>

                        <div class="card-body">

<?php
$attachments = $db->query("select * from tender_documents where reference_type = 'tender_initiation' and tender_id = ".$tender->tender_initiation_id)->getResult();
//pr($attachments);
if($attachments){
foreach($attachments as $docs){ ?>
<?=getTadhoDocument($docs->document_name,$docs->path); ?>
<?php } }?>


<?php 
  $tender_govt_id = $tender->tender_govt_id; 
  $department_id = $tender->department_id;
  if(!empty($tender_govt_id) && !empty($department_id)){
  ?>
<br><br>
<span class="info-box-text text-left text-blue"><h6>GO Documents</h6></span>
  <?php echo getGOAttachment($tender_govt_id,$department_id,1) ?>&nbsp;BOQ  <br> 
     <?php echo getGOAttachment($tender_govt_id,$department_id,2) ?>&nbsp;Tender  Document<br>
      <?php echo getGOAttachment($tender_govt_id,$department_id,3) ?>&nbsp;Tender Drawings<br>
      <?php echo getGOAttachment($tender_govt_id,$department_id,4) ?>&nbsp;Tender Conditions<br>
    <?php echo getGOAttachment($tender_govt_id,$department_id,5) ?>&nbsp;Paper Advertisement


<?php } ?>

                        </div>
</div>
                </div>
                
            </div>
            <!--info div ends -->
            <div class="row">
                <div id="otpmessage" class="text-green"></div>
                <?php //echo $this->session->get("tenderDivision");
   //  echo '<br>'.$this->session->get("tenderDistrict");
   //  echo '<br>'.$this->session->get("tenderBidType");
  // if(!isTenderAwarded($tender->tender_initiation_id)){
   if($contractors){
       //pr($contractors);
      
     if($currentSession->tender_opened_status==1){ ?>
                <div class="col-md-12">
                    <?php if($currentSession->tender_id==$tender->tender_initiation_id && $currentSession->tender_opened_status==1){ ?>
                    <div class="row">
                        <div class="col-md-12">
                            <button disabled type="button" class="btn btn-block bg-gradient-warning btn-flat  btn-lg">
                                Session Opened </button>
                        </div>
                        <div class="col-md-12">
                            <button type="button" class="btn btn-block bg-gradient-danger btn-flat btn-lg"
                                id="btnCloseSession" data-id=<?=$tender->tender_initiation_id;?>> Close session</button>
                        </div>
                    </div>
                </div>
                <?php }elseif ($currentSession->tender_division==$tender->tender_division){ ?>
                <button disabled type="button" class="btn btn-block bg-gradient-warning btn-flat  btn-lg"> Another
                    tender session Already Opened in Same division</button>
                <?php }else{ ?>
                <div class="col-md-12"><button type="button" class="btn btn-block bg-gradient-success btn-flat btn-lg"
                        id="btnOpenSession" data-id=<?=$tender->tender_initiation_id;?>>Open Session
                        [<?=count($contractors);?> Bidder(s)]</button>
                    <?php } ?>
                    <br><br>
                    <?php }else{ ?>
                    <div class="col-md-12"><button type="button"
                            class="btn btn-block bg-gradient-success btn-flat  btn-lg" id="btnOpenSession"
                            data-id=<?=$tender->tender_initiation_id;?>>Open Session [<?=count($contractors);?>
                            Bidder(s)]</button>
                        <?php } ?>
                    </div><br>
                </div>
                <?php }else{ ?>
                <button disabled type="button" class="btn btn-block bg-gradient-warning btn-flat  btn-lg"> No bidders
                    for this tender</button>
            </div>
            <?php
              
            }
  // }else{
      ?>
      <button disabled type="button" class="btn btn-block bg-gradient-success btn-flat  btn-lg d-none"><i class="fas fa-award" style="font-size:36px"></i>Tender Awarded</button>
      <?php
 //  }
            ?>
            <!-- Accordion 1 List of bidders-->
<?php 
$tenderOpenedStatus = $db->query("select * from tender_opened where tender_id = '".$tender->tender_initiation_id."' AND tender_opened_status = 1")->getNumRows();
?>
            <?php
            if($tenderOpenedStatus){
            if($currentSession->tender_id==$tender->tender_initiation_id):?>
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
                                <th>
                                    Documents
                                </th>

                                <th>
                                    Contractor Details
                                </th>
                                <th>
                                    Work Value
                                </th>

                                <th>
                                    Technical Document Status
                                </th>
                                <th>Financial Amt Status</th>

                                <th>Eligibility</th>
                                <th>Bid Amount</th>
                                <th>Negotiated Amount</th>
                                <th>Final Amount</th>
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
                                <td class="project-actions text-left">
                                    <?php
 //echo "select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND contractor_id = '".$cn->contractor_id."' AND session_step_name = technical_documents AND is_published = 1";
 $istechicalVerified = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND contractor_id = '".$cn->contractor_id."' AND session_step_name = 'technical_documents' AND is_published = 1")->getNumRows();
$isFinancialBidcompleted = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND contractor_id = '".$cn->contractor_id."' AND session_step_name = 'financial_bid' AND is_published = 1")->getNumRows();
 $conid = $cn->contractor_id;
 
 if($istechicalVerified): ?>
                                    <button type="button" id="technical_documents_btn_<?=$cn->contractor_id;?>"
                                        data-id="<?=$cn->contractor_id;?>"
                                        class="btn btn-block bg-gradient-success btn-flat  btn-lg technical_documents_btn">
                                        Open </button>
                                    <?php else: ?>
                                    <a class="btn btn-primary btn-xs technical_documents_btn" href="javascript:;"
                                        id="technical_documents_btn_<?=$cn->contractor_id;?>"
                                        data-id="<?=$cn->contractor_id;?>">
                                        <i class="far fa-fw fa-file-pdf">
                                        </i>
                                        Open
                                    </a><br><br>
                                    <?php endif ?>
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

                                </td>
                                <td>
                                    Contractor Name <?=$cn->contractor_name;?>-<?=$cn->contractor_id;?><br>
                                    Company Name <?=$cn->contractor_companyname;?><br>
                                    Date Submitted <?=date('d F Y',strtotime($cn->created_at));?><br>
                                    EMD Status : <?=$tender->tender_emd;?>
                                    <!--
 [EMD_amount] => 
            [EMD_amount_dd] => 
            [EMD_amount_info] =>
-->
                                </td>

                                <td>

                                    <?=$tender->tender_boq_amount;?>
                                    <?=$tender->contractor_tender_quote_final_amount;?><br>
                                </td>
                                <td>
                                    <i class="fa fa-clock-o" aria-hidden="true"></i>
                                    <?php if($istechicalVerified): ?>

                                    <i class="fas fa-badge-check" title="Technical documents verified"
                                        aria-hidden="true" style="color:#28a745;font-size:30px;"></i>
                                    <?php else: ?>
                                    Pending
                                    <?php endif ?>


                                </td>
                                <td>

                                    <i class="fa fa-clock-o" aria-hidden="true"></i>
                                    <?php if(!empty($isFinancialBidcompleted)){ ?>
                                    <i class="fas fa-badge-check" title="Financial Bid verified" aria-hidden="true"
                                        style="color:#28a745;font-size:30px;"></i>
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
                                        <span class="badge badge-info">
                                            <?php  if(($tender->tender_bid_type==2 && $td1->$avgr ==7) || ($tender->tender_bid_type==1 && $td1->$avgr ==4)){ ?>
                                            <?php echo 'Eligible'; }else { echo 'Not Eligible'; } ?>

                                        </span>
                                        <?php endif;?>
                                        <?php }else{ ?>

                                        <span class="badge badge-warning">Pending</span>
                                        <?php } ?>
                                    </h4>
                                </td>
                                <td><?php if(!empty($isFinancialBidcompleted)){ 
   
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
 
}else{ ?> Pending <?php } ?>
                                </td>
                                <td>
                                    <!--Final amount-->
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
 
}else{ ?> Pending <?php } ?>
                                </td>
                                <!--td>Selected</td-->
                                <td><i class="fa fa-clock-o" aria-hidden="true"></i>
                                    <?php
$tenderAwarded = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND session_step_name = 'tender_award'")->getNumRows();
if(!$tenderAwarded){
$allContractorcheck1 = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND session_step_name = 'financial_bid'")->getNumRows();
                               $allContractorcheck2 = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND session_step_name = 'financial_bid' AND is_published = 1")->getNumRows();
                              if(($allContractorcheck1==$allContractorcheck2) && count($contractors)==$allContractorcheck2){
                                  ?>

                                    
                                        <?php  if(($tender->tender_bid_type==2 && $td1->$avgr ==7) || ($tender->tender_bid_type==1 && $td1->$avgr ==4)){ ?>
                                            <button type="button" class="btn btn-info awardTender"
                                        data-contractorid="<?=$cn->contractor_id;?>"
                                        data-tenderid="<?=$tender->tender_initiation_id;?>" align="middle">Award
                                        Tender</button>
                                            <?php }else { echo 'Not Eligible'; } ?>
                                    <?php }else{
?>
                                    Pending
                                    <?php } 
}else{
    $tenderAwardedContractor = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND session_step_name = 'tender_award' AND contractor_id ='".$cn->contractor_id."'")->getNumRows();
if($tenderAwardedContractor){
?>
                                    <button type="button" class="btn btn-success btn-disabled" disabled align="middle"><i class='fas fa-award' style='font-size:36px'></i>Tender
                                        Awarded</button>
                                        
                                        <!--<button type="button" class="btn btn-default btn-sm" data-toggle="modal" data-target="#modal-workorder">-->
                                         <button type="button" class="btn btn-default btn-sm" data-name="<?=$cn->contractor_name;?>" id="workorderpdfbutton">  View Work Order </button>   
<button type="button" class="btn btn-default  btn-sm" data-toggle="modal" data-target="#modal-negotiation">
Negotiation Details
</button>     
<div id="workorderpdf" class="d-none">
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col align-items-center">
                  <!--<img src="https://etender.pixoustech.com/images/logo-workorder.png" alt="">-->
                </div>
                <div class="col align-items-center">
                  <p class="align-items-center"><B>TAHDCO</B><h5 class="card-title">Tamilnadu Adi Dravidar Housing & Development Corporation Ltd.</h5><br/><B>Work Order</B></p>
                </div>
                <div class="col align-items-center">
                  <!--<img src="https://etender.pixoustech.com/images/logo-workorder.png" alt="">-->
                </div>
              </div>
            
        </div>
        <div class="row"> 
            <div class="card-body">
                <div class="col-md-6">
                    <p><B>From : </B> Executive Engineer,</p>
                    <pre>TAMILNADU ADI DRAVIDAR HOUSING & DEVELOPMENT CORPORATION LIMITED</pre>
                     <p><pre> <?=$tender->division_name;?> </pre> </p><pre> <?=$tender->district_name;?></pre></p>
                </div>
                
                <div class="col-md-6"
                    <P><B>To : </B><?=$cn->contractor_name;?>,</p>
                    <P><pre><?=$cn->contractor_companyname; ?></pre></p>
                    <P><pre><?=$cn->contractor_companystreet1; ?></pre></p>
                    <P><pre><?=$cn->contractor_company_city;?></pre></p>
                    <P><pre><?=getDistrictName($cn->contractor_company_district);?></pre></p>
                    <P><pre><?=$cn->contractor_company_state;?>-<?=$cn->contractor_company_pincode ;?></pre></p>
                    
                </div>
                
                <div class="col-xl-12">
                    <p> <b>Lr.No. </b> </p>
                        <pre><b>Sub: </b> TAHDCO  - <?=$tender->division_name;?> -  <?=$tender->work_type_sub;?>  - Tender
                            accepted <B>- Work Order(<?=$tender->tender_ref_number;?>) </B>- Reg.</p>
                        <p><b>Ref:	<?=$tender->tender_ref_number;?>  </b> Your Tender Dt. <?=date('d-F-Y',strtotime($tender->tender_announcement_date));?> 	.</p>
                        <p>Your tender for the work of <B><?=$tender->work_type_sub;?> is accepted  for Rs.<?=formatBOQ($td1->$finalamount);?>/- </B> (<?=getIndianCurrency($td1->$finalamount);?> only) over the departmental value of Rs.<?=formatBOQ($tender->tender_boq_amount);?>/- (<?=getIndianCurrency($tender->tender_boq_amount);?> Only)  with Estimate Rate. You are requested to attend this office for signing the agreement with the following particulars.</p>
                        <p><?php if($cn->security_deposit_amount>0){ ?>1.	Additional security deposit of Rs.  <?=formatBOQ($cn->security_deposit_amount);?>/- <?=getIndianCurrency($cn->security_deposit_amount);?> in the shape of small savings certificate / Deposit account pledged in favour of Executive Engineer, TAHDCO.
                        <?php }else{ ?>
                        1.No Additional Security Deposit
                        <?php } ?></p>
                        <p> 2.	Necessary Technical Assistant particulars as specified in the tender condition.
                        </p><p>3.	Non judicial stamp paper for a value of Rs. 20/- (Rupees Twenty only).</p>
                        <p></p>
                        <div>
                            <p>
                                <pre>
                                    <br />
                                    <br />
                                    <br />
                                    <br />
                                    <div class=""><br /></div>
                                    <div class=""><br /></div>
                                </pre>
                            </p>
                        </div>
                        <div class="col-xl-12">
                            <p class="m-5"> <B>EXECUTIVE ENGINEER TAHDCO</B></p>
                        </div>
                        <div class=""><br /></div>
                        <div class=""><br /></div>
                        <div class=""><br /></div>
                        <br />
                        <br />
                        <div class="col-xl-12">
                           <p>
                             <pre>TAMILNADU ADI DRAVIDAR HOUSING & DEVELOPMENT CORPORATION LIMITED</pre>
                             <pre> <?=$tender->division_name;?> </pre> </p><pre> <?=$tender->district_name;?></pre>
                            </p>
                        </div>
                </div>
            </div>
        </div>
    </div> 
</div>
<div class="modal fade" id="modal-workorder">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h4 class="modal-title">TAHDCO - Tender open and Award</h4>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
 <span aria-hidden="true">&times;</span>
</button>
</div>
<div class="modal-body">
    <?php 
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


<table class="table text-md"  id="workorder">
<thead>
                    <tr>
                        <th >Work Order</th>
                      
                    </tr>
                  </thead>
                  <tbody>
                  
        <tr><td align="center">TAMILNADU ADI DRAVIDAR HOUSING & DEVELOPMENT CORPORATION LIMITED </td></tr>
        <tr>
                           
                        <td>From : <br>Executive Engineer,<br>
                        TAMILNADU ADI DRAVIDAR HOUSING & DEVELOPMENT CORPORATION LIMITED<br>
                      <?=$tender->division_name;?> <br> <?=$tender->district_name;?>
                       
                    </td>
                       
        </tr>
        <tr><td>To : <br><?=$cn->contractor_name;?><br>
                                    <?=$cn->contractor_companyname; ?><br>
                                    <?=$cn->contractor_companystreet1; ?><br>
                                    <?=$cn->contractor_company_city;?><br>
                                    <?=getDistrictName($cn->contractor_company_district);?><br>
                                    <?=$cn->contractor_company_state;?>-<?=$cn->contractor_company_pincode ;?>
                                    <?php
                                   // pr($cn);
                                    ?>
                                     
                                </td></tr>
        <tr><td>Lr.No.  
        <tr><td>Sub: TAHDCO  - <?=$tender->division_name;?> -  <?=$tender->work_type_sub;?>  - Tender
            accepted - Work Order(<?=$tender->tender_ref_number;?>) - Reg.</td></tr>
        <tr><td>Ref:	<?=$tender->tender_ref_number;?> Your Tender Dt. <?=date('d-F-Y',strtotime($tender->tender_announcement_date));?> 	.</td></tr>
        <tr><td>Your tender for the work of <?=$tender->work_type_sub;?> is accepted  for Rs.<?=formatBOQ($td1->$finalamount);?>/- (<?=getIndianCurrency($td1->$finalamount);?> only) over the departmental value of Rs.<?=formatBOQ($tender->tender_boq_amount);?>/- (<?=getIndianCurrency($tender->tender_boq_amount);?> Only)  with Estimate Rate. You are requested to attend this office for signing the agreement with the following particulars.</td></tr>
        <tr><td><?php if($cn->security_deposit_amount>0){ ?>1.	Additional security deposit of Rs.  <?=formatBOQ($cn->security_deposit_amount);?>/- <?=getIndianCurrency($cn->security_deposit_amount);?> in the shape of small savings certificate / Deposit account pledged in favour of Executive Engineer, TAHDCO.
        <?php }else{ ?>
        1.No Additional Security Deposit
        <?php } ?>
        </td></tr> <tr><td> 2.	Necessary Technical Assistant particulars as specified in the tender condition.
        </td></tr> <tr><td>3.	Non judicial stamp paper for a value of Rs. 20/- (Rupees Twenty only).</td></tr>
        <tr><td>EXECUTIVE ENGINEER<br> TAHDCO</td></tr>
                    
                  </tbody>
        
    </table>
    </div>
<div class="modal-footer justify-content-between">
<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

</div>
</div>

</div>

</div>


<div class="modal fade" id="modal-negotiation">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h4 class="modal-title">TAHDCO - Tender open and Award</h4>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
 <span aria-hidden="true">&times;</span>
</button>
</div>
<div class="modal-body">



<table class="table text-md"  id="negotiation">
<thead>
                    <tr>
                        <th >Negotiation Details</th>
                      
                    </tr>
                  </thead>
                  <tbody>
                  
        <tr><td>TAMIL NADU ADI DRAVIDAR HOUSING DEVELOPMENT AND CORPORATION  </td></tr>
        <tr><td>No.31,CENATOPH ROAD.TEYNAMPET, CHENNAI - 18. </td></tr>
        <tr><td>Er. K.Alagupandian, B.E., </td></tr>
        <tr><td>General Manager (Tech)</td></tr>
        


        <tr>
                           
                        <td>Letter No. C/   -------------- /21-22/S.No: ---------- /AEE 1/dt. ---------- .03.2022</td>
                       
        </tr>
        <tr><td>To : ----------</td></tr>
        <tr><td>Gentleman,  </td></tr>
        <tr><td>Sub:
TAHDCO -      ---------------------    Tender Negotiation called for - Regarding.</td></tr>
<tr><td>Ref:</td></tr>
        <tr><td>1. Tender Notice No:   ---------------------    /2021- 2022 Dt: 10.02.2022.</td></tr>

        <tr><td> 2. Your Tender Dt: 15.03.2022. S.No.</td></tr>
        <tr><td>Your tender for ---------------------  is under consideration. </td></tr>
        <tr><td> In this connection, you are requested to offer your further negotiation immediately on receipt of this letter for taking further course of action.</td></tr>
         <tr><td align="right"> GENERAL MANAGER (TECH)</td></tr>
         <tr><td>Copy to: The Executive Engineer, TAHDCO, --------------------- Division for information and   necessary action.</td></tr>
       
                    
                  </tbody>
        
    </table>
    </div>
<div class="modal-footer justify-content-between">
<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

</div>
</div>

</div>

</div>
 
                                    <?php }else{ ?>
                                    <button type="button" class="btn btn-info btn-disabled" disabled
                                        align="middle">Tender Completed</button>
                                    <?php
}

}
?>
                                </td>

                            </tr>
                           

                            <?php endforeach ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="7">No Bidders for this tender</td>
                            </tr>
                            <?php endif ?>



                        </tbody>
                    </table>
                </div>

            
            <!--card ends-->
            <?php if($contractors): 
  foreach($contractors as $cn):
   
  ?>
           
             <!-- Technical document section -->


            <div class="card card-primary d-none accordionDiv accordionClass_<?=$cn->contractor_id;?>"
                id="technical_documents_<?=$cn->contractor_id;?>">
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

                    <form method="POST" class="add_technical_docs_form" data-contractorID="<?=$cn->contractor_id;?>"
                        id="add_technical_docs_form_<?=$cn->contractor_id;?>"
                        action="<?=base_url('/ajaxPostTechnicaldocumentsinfo') ?>">
                        <table class="table-sm table table-bordered " width="60%">
                            <thead>
                                <tr>
                                    <th width="22%">Documents</th>
                                    <th width="10%">Attachments</th>
                                    <th width="12%">Verification Status</th>
                                    <th width="22%">Eligible/Not Eliglble</th>
                                    <th width="22%">Eligible/Not Eliglble</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Live Certificate</td>
                                    <td><?=getContractorsAttachment($tender->tender_initiation_id,$cn->contractor_id,1);?>
                                    </td>
                                    <td class="table-data" align="center"><input class="tdcb"
                                            name="previous_project_checkbox_<?=$cn->contractor_id;?>"
                                            data-test="<?=$td1->$ppc;?>" data-id="<?=$cn->contractor_id;?>"
                                            id="previous_project_checkbox_<?=$cn->contractor_id;?>" type="checkbox"
                                            <?php if(isset($td1->$ppc)):?> checked <?php endif ?>></td>
                                    <td>
                                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                            <label class="btn bg-olive">
                                                <input type="radio" name="liveCertification1"
                                                    data-tenderid="<?=$tender->tender_initiation_id;?>" value="1"
                                                    autocomplete="off"
                                                    onchange="checkeligible(this.value,<?=$cn->contractor_id?>,1);"> Yes
                                            </label>
                                            <label class="btn bg-red ">
                                                <input type="radio" name="liveCertification1"
                                                    data-tenderid="<?=$tender->tender_initiation_id;?>" value="0"
                                                    autocomplete="off"
                                                    onchange="checkeligible(this.value,<?=$cn->contractor_id?>,1);"> No
                                            </label>
                                        </div>
                                    </td>
                                    <td><input type="number" min="0" max="1"
                                            name="previous_project_rating_<?=$cn->contractor_id;?>"
                                            data-id="<?=$cn->contractor_id;?>"
                                            id="previous_project_rating_<?=$cn->contractor_id;?>"
                                            class="form-control-sm rating rating1_<?=$cn->contractor_id;?>"
                                            style="width:70px;" required <?php if(!isset($td1->$ppc)):?> value="0"
                                            disabled <?php else: ?> value="<?=$td1->$ppcv?>" <?php endif ?>></td>

                                </tr>
                                <tr>
                                    <td>Work Experience</td>
                                    <td><?=getContractorsAttachment($tender->tender_initiation_id,$cn->contractor_id,2);?>
                                    </td>
                                    <td class="table-data" align="center"><input class="tdcb"
                                            name="solvency_checkbox_<?=$cn->contractor_id;?>"
                                            data-id="<?=$cn->contractor_id;?>"
                                            id="solvency_checkbox_<?=$cn->contractor_id;?>" type="checkbox"
                                            <?php if(isset($td1->$svc)):?> checked <?php endif ?>></td>
                                    <td>
                                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                            <label class="btn bg-olive">
                                                <input type="radio" name="workexperince1"
                                                    data-tenderid="<?=$tender->tender_initiation_id;?>" value="1"
                                                    autocomplete="off"
                                                    onchange="checkeligible(this.value,<?=$cn->contractor_id?>,2);"> Yes
                                            </label>
                                            <label class="btn bg-red ">
                                                <input type="radio" name="workexperince1"
                                                    data-tenderid="<?=$tender->tender_initiation_id;?>" value="0"
                                                    autocomplete="off"
                                                    onchange="checkeligible(this.value,<?=$cn->contractor_id?>,2);"> No
                                            </label>
                                        </div>
                                    </td>
                                    <td><input type="number" min="0" max="1"
                                            name="solvency_rating_<?=$cn->contractor_id;?>"
                                            data-id="<?=$cn->contractor_id;?>"
                                            id="solvency_rating_<?=$cn->contractor_id;?>"
                                            class="form-control-sm rating rating1_<?=$cn->contractor_id;?>"
                                            style="width:70px;" required <?php if(!isset($td1->$svc)):?> value="0"
                                            disabled <?php else: ?> value="<?=$td1->$svcv?>" <?php endif ?>></td>
                                </tr>
                                <tr>
                                    <td>Annual Turn over (Any single cover exp in past 5 years)</td>
                                    <td><?=getContractorsAttachment($tender->tender_initiation_id,$cn->contractor_id,3);?>
                                    </td>
                                    <td class="table-data" align="center"><input class="tdcb"
                                            name="bank_guarantee_checkbox_<?=$cn->contractor_id;?>"
                                            data-id="<?=$cn->contractor_id;?>"
                                            id="bank_guarantee_checkbox_<?=$cn->contractor_id;?>" type="checkbox"
                                            <?php if(isset($td1->$bgc)):?> checked <?php endif ?>></td>
                                    <td>
                                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                            <label class="btn bg-olive">
                                                <input type="radio" name="annualturnover1"
                                                    data-tenderid="<?=$tender->tender_initiation_id;?>" value="1"
                                                    autocomplete="off"
                                                    onchange="checkeligible(this.value,<?=$cn->contractor_id?>,3);"> Yes
                                            </label>
                                            <label class="btn bg-red ">
                                                <input type="radio" name="annualturnover1"
                                                    data-tenderid="<?=$tender->tender_initiation_id;?>" value="0"
                                                    autocomplete="off"
                                                    onchange="checkeligible(this.value,<?=$cn->contractor_id?>,3);"> No
                                            </label>
                                        </div>
                                    </td>
                                    <td><input type="number" min="0" max="1"
                                            name="bank_guarantee_rating_<?=$cn->contractor_id;?>"
                                            data-id="<?=$cn->contractor_id;?>"
                                            id="bank_guarantee_rating_<?=$cn->contractor_id;?>"
                                            class="form-control-sm rating rating1_<?=$cn->contractor_id;?>"
                                            style="width:70px;" required <?php if(!isset($td1->$bgc)):?> value="0"
                                            disabled <?php else: ?> value="<?=$td1->$bgcv?>" <?php endif ?>></td>
                                </tr>
                               
                                <?php if($tender->tender_bid_type==2):?>
                                <tr>
                                    <td>Share Capital</td>
                                    <td><?=getContractorsAttachment($tender->tender_initiation_id,$cn->contractor_id,5);?>
                                    </td>
                                    <td class="table-data" align="center"><input class="tdcb"
                                            name="total_value_workdone_checkbox_<?=$cn->contractor_id;?>"
                                            data-id="<?=$cn->contractor_id;?>"
                                            id="total_value_workdone_checkbox_<?=$cn->contractor_id;?>" type="checkbox"
                                            <?php if(isset($td1->$tvwc)):?> checked <?php endif ?>></td>
                                    <td>
                                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                            <label class="btn bg-olive">
                                                <input type="radio" name="sharecapital1"
                                                    data-tenderid="<?=$tender->tender_initiation_id;?>" value="1"
                                                    autocomplete="off"
                                                    onchange="checkeligible(this.value,<?=$cn->contractor_id?>,5);"> Yes
                                            </label>
                                            <label class="btn bg-red ">
                                                <input type="radio" name="sharecapital1"
                                                    data-tenderid="<?=$tender->tender_initiation_id;?>" value="0"
                                                    autocomplete="off"
                                                    onchange="checkeligible(this.value,<?=$cn->contractor_id?>,5);"> No
                                            </label>
                                        </div>
                                    </td>
                                    <td><input type="number" min="0" max="1"
                                            name="total_value_workdone_rating_<?=$cn->contractor_id;?>"
                                            data-id="<?=$cn->contractor_id;?>"
                                            id="total_value_workdone_rating_<?=$cn->contractor_id;?>"
                                            class="form-control-sm rating rating1_<?=$cn->contractor_id;?>"
                                            style="width:70px;" required <?php if(!isset($td1->$tvwc)):?> value="0"
                                            disabled <?php else: ?> value="<?=$td1->$tvwcv?>" <?php endif ?>></td>
                                </tr>
                                <tr>
                                    <td>Prior/Block listed contract history (Undertaking)</td>
                                    <td><?=getContractorsAttachment($tender->tender_initiation_id,$cn->contractor_id,6);?>
                                    </td>
                                    <td class="table-data" align="center"><input class="tdcb"
                                            name="financial_turnover_checkbox_<?=$cn->contractor_id;?>"
                                            data-id="<?=$cn->contractor_id;?>"
                                            id="financial_turnover_checkbox_<?=$cn->contractor_id;?>" type="checkbox"
                                            <?php if(isset($td1->$mtc)):?> checked <?php endif ?>></td>
                                    <td>
                                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                            <label class="btn bg-olive">
                                                <input type="radio" name="contracthistory1"
                                                    data-tenderid="<?=$tender->tender_initiation_id;?>" value="1"
                                                    autocomplete="off"
                                                    onchange="checkeligible(this.value,<?=$cn->contractor_id?>,6);"> Yes
                                            </label>
                                            <label class="btn bg-red ">
                                                <input type="radio" name="contracthistory1"
                                                    data-tenderid="<?=$tender->tender_initiation_id;?>" value="0"
                                                    autocomplete="off"
                                                    onchange="checkeligible(this.value,<?=$cn->contractor_id?>,6);"> No
                                            </label>
                                        </div>
                                    </td>
                                    <td><input type="number" min="0" max="1"
                                            name="financial_turnover_rating_<?=$cn->contractor_id;?>"
                                            data-id="<?=$cn->contractor_id;?>"
                                            id="financial_turnover_rating_<?=$cn->contractor_id;?>"
                                            class="form-control-sm rating rating1_<?=$cn->contractor_id;?>"
                                            style="width:70px;" required <?php if(!isset($td1->$mtc)):?> value="0"
                                            disabled <?php else: ?> value="<?=$td1->$ftcv?>" <?php endif ?>></td>
                                </tr>
                                <tr>
                                    <td>ManPower requirement at site ( Undertaking)</td>
                                    <td><?=getContractorsAttachment($tender->tender_initiation_id,$cn->contractor_id,7);?>
                                    </td>
                                    <td class="table-data" align="center"><input class="tdcb"
                                            name="max_turnover_checkbox_<?=$cn->contractor_id;?>"
                                            data-id="<?=$cn->contractor_id;?>"
                                            id="max_turnover_checkbox_<?=$cn->contractor_id;?>" type="checkbox"
                                            <?php if(isset($td1->$mtc)):?> checked <?php endif ?>></td>
                                    <td>
                                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                            <label class="btn bg-olive">
                                                <input type="radio" name="manpower1"
                                                    data-tenderid="<?=$tender->tender_initiation_id;?>" value="1"
                                                    autocomplete="off"
                                                    onchange="checkeligible(this.value,<?=$cn->contractor_id?>,7);"> Yes
                                            </label>
                                            <label class="btn bg-red ">
                                                <input type="radio" name="manpower1"
                                                    data-tenderid="<?=$tender->tender_initiation_id;?>" value="0"
                                                    autocomplete="off"
                                                    onchange="checkeligible(this.value,<?=$cn->contractor_id?>,7);"> No
                                            </label>
                                        </div>
                                    </td>
                                    <td><input type="number" min="0" max="1"
                                            name="max_turnover_rating_<?=$cn->contractor_id;?>"
                                            data-id="<?=$cn->contractor_id;?>"
                                            id="max_turnover_rating_<?=$cn->contractor_id;?>"
                                            class="form-control-sm rating rating1_<?=$cn->contractor_id;?>"
                                            style="width:70px;" required <?php if(!isset($td1->$mtc)):?> value="0"
                                            disabled <?php else: ?> value="<?=$td1->$mtcv?>" <?php endif ?>> </td>
                                </tr>
                                <?php endif ?>
                                <tr>
                                    <td>Payment status (EMD & ASD)</td>
                                    <td><?//=getContractorsAttachment($tender->tender_initiation_id,$cn->contractor_id,4);?>
                                    <?php pr(showPaymentDetails($tender->tender_initiation_id,$cn->contractor_id));
                                    ?>
                                    </td>
                                    <td class="table-data" align="center"><input class="tdcb"
                                            name="single_building_exp_checkbox_<?=$cn->contractor_id;?>"
                                            data-id="<?=$cn->contractor_id;?>"
                                            id="single_building_exp_checkbox_<?=$cn->contractor_id;?>" type="checkbox"
                                            <?php if(isset($td1->$sbec)):?> checked <?php endif ?>></td>
                                    <td>
                                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                            <label class="btn bg-olive">
                                                <input type="radio" name="emd1"
                                                    data-tenderid="<?=$tender->tender_initiation_id;?>" value="1"
                                                    autocomplete="off"
                                                    onchange="checkeligible(this.value,<?=$cn->contractor_id?>,4);"> Yes
                                            </label>
                                            <label class="btn bg-red ">
                                                <input type="radio" name="emd1"
                                                    data-tenderid="<?=$tender->tender_initiation_id;?>" value="0"
                                                    autocomplete="off"
                                                    onchange="checkeligible(this.value,<?=$cn->contractor_id?>,4);"> No
                                            </label>
                                        </div>
                                    </td>
                                    <td><input type="number" min="0" max="1"
                                            name="single_building_exp_rating_<?=$cn->contractor_id;?>"
                                            data-id="<?=$cn->contractor_id;?>"
                                            id="single_building_exp_rating_<?=$cn->contractor_id;?>"
                                            class="form-control-sm rating rating1_<?=$cn->contractor_id;?>"
                                            style="width:70px;" required <?php if(!isset($td1->$sbec)):?> value="0"
                                            disabled <?php else: ?> value="<?=$td1->$sbecv?>" <?php endif ?>></td>
                                </tr>

                                <tr>
                                    <td colspan="3"></td>
                                    <td align="right">
                                        <h2>Total</h2>
                                    </td>
                                    <td><b>
                                            <h2> <input readonly type="text"
                                                    name="average_rating_<?=$cn->contractor_id;?>"
                                                    data-id="<?=$cn->contractor_id;?>"
                                                    id="average_rating_<?=$cn->contractor_id;?>" class="form-control-sm"
                                                    style="width:50px;"
                                                    value="<?php if(isset($td1->$avgr)): ?><?=$td1->$avgr;?><?php endif?>">
                                            </h2>
                                        </b></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="col-lg-12 col-xs-12 form-group" align="left">
                            <input type="hidden" name="tenderID" id="tenderID"
                                value="<?=$tender->tender_initiation_id?>">
                            <input type="hidden" name="contractorID" id="contractorID" value="<?=$cn->contractor_id;?>">
                            <input type="hidden" name="tendersessionID" id="tendersessionID"
                                value="<?=$this->session->get("tenderopenedId");?>">
                            <input type="hidden" name="sessionStep" id="sessionStep" value="technical_documents">
                            <?php 
                                 $istechicalVerified1 = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND contractor_id = '".$cn->contractor_id."' AND session_step_name = 'technical_documents' AND is_published = 1")->getNumRows();
                                if(!$istechicalVerified1){
                                 ?>
                            <button type="submit" class="btn btn-primary" data-contractorID="<?=$cn->contractor_id;?>"
                                id="add_post_btn_<?=$cn->contractor_id;?>">Save</button>
                            <button type="button" disabled class="btn btn-secondary publishFinancials"
                                id="publishFinancials_<?=$cn->contractor_id;?>"
                                data-contractorid="<?=$cn->contractor_id;?>"
                                data-tenderid="<?=$tender->tender_initiation_id?>" align="middle">Publish</button>
                            <?php }else{ ?>
                            <button type="button" class="btn btn-success" disabled>Published</button>
                            <?php } ?>

                            <?php 
                              $allContractorcheck1 = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND session_step_name = 'technical_documents'")->getNumRows();
                               $allContractorcheck2 = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND session_step_name = 'technical_documents' AND is_published = 1")->getNumRows();
                              if(($allContractorcheck1==$allContractorcheck2) && count($contractors)==$allContractorcheck2){
                              ?>
                            <button type="button" class="btn btn-info proceedTofinancials"
                                data-contractorid="<?=$cn->contractor_id;?>" align="middle">Proceed to
                                Financials</button>
                            <?php }else{ ?>
                            <button type="button" disabled class="btn btn-warning btn-disabled"
                                title="All contractors technical documents to be verified" align="middle">Proceed to
                                Financials</button>
                            <?php } ?>
                        </div>
                    </form>



                </div>
            </div><!-- EOF Technical document section -->



            <!-- Proceed to Financial document section -->
            <div class="card-primary d-none accordionDiv accordionClass_<?=$cn->contractor_id;?>"
                id="proceedtofinal_<?=$cn->contractor_id;?>">
                <div class="card-header">
                    <h3 class="card-title">Proceed to Financial For Contractor <?=$cn->contractor_name;?></h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                            <i class="fas fa-minus"></i>
                        </button>

                    </div>
                </div>
                <div class="card-body p-0 logu">
                    <div class="container-fluid">
                        <form method="POST" class="add_proceed_to_financials_form"
                            data-contractorID="<?=$cn->contractor_id;?>"
                            id="add_proceed_to_financials_form_<?=$cn->contractor_id;?>"
                            action="<?=base_url('/ajaxPostProceedFinancials') ?>">
                            <div class="row">
                                <div class="col-lg-12 col-xs-12">
                                    <?php
                                                             if($cn->esign){
  
                                                              $ptF = json_decode($cn->esign->session_step_details);
                                                              //pr($ptF);
                                                                                                                   
                                                         }
                                                             ?>
                                    <br>
                                    <div class="bg-info color-palette p-1">
                                        <h5>Please check the list below and esign to proceed further</h5>
                                    </div>
                                </div>

                            </div> <br>
                            <div class="row">
                                <blockquote class="quote-info">

                                    <h5>
                                        All Bidders Pre-Qualification documents checked</h5>
                                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                        <label
                                            class="btn bg-olive <?php if($ptF->pre_qualification_documents_checked=='Yes'){?> active<?php } ?> ">
                                            <input type="radio" name="pre_qualification_documents_checked"
                                                data-tenderid="<?=$tender->tender_initiation_id;?>"
                                                <?php if($ptF->pre_qualification_documents_checked=='Yes'){?>
                                                checked<?php } ?> value="Yes" autocomplete="off"> Yes
                                        </label>
                                        <label
                                            class="btn bg-red <?php if(empty($cn->esign) || $ptF->pre_qualification_documents_checked=='No'){?> active<?php } ?> ">
                                            <input type="radio" name="pre_qualification_documents_checked"
                                                data-tenderid="<?=$tender->tender_initiation_id;?>"
                                                <?php if(empty($cn->esign) || $ptF->pre_qualification_documents_checked=='No'){?>
                                                checked<?php } ?> value="No" autocomplete="off"> No
                                        </label>
                                    </div>

                                </blockquote>
                                <blockquote class="quote-info">

                                    <h5>No re-sequence of order of the qualified bidder </h5>
                                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                        <label
                                            class="btn bg-olive <?php if($ptF->no_resequence_checked=='Yes') { ?> active <?php } ?>">
                                            <input type="radio" name="no_resequence_checked"
                                                data-tenderid="<?=$tender->tender_initiation_id;?>"
                                                <?php if($ptF->no_resequence_checked=='Yes'){?> checked<?php } ?>
                                                value="Yes" autocomplete="off"> Yes
                                        </label>
                                        <label
                                            class="btn bg-red <?php if(empty($cn->esign) || $ptF->no_resequence_checked=='No') {?> active<?php } ?>">
                                            <input type="radio" name="no_resequence_checked"
                                                data-tenderid="<?=$tender->tender_initiation_id;?>"
                                                <?php if(empty($cn->esign) || $ptF->no_resequence_checked=='No'){?>
                                                checked<?php } ?> value="No" autocomplete="off"> No
                                        </label>

                                    </div>

                                </blockquote>
                                <blockquote class="quote-info">
                                    <h5>
                                        Ratings are provided and concurance with contractors</h5>
                                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                        <label
                                            class="btn bg-olive <?php if($ptF->rating_provided_checked=='Yes'){?> active<?php } ?> ">
                                            <input type="radio" name="rating_provided_checked"
                                                data-tenderid="<?=$tender->tender_initiation_id;?>"
                                                <?php if($ptF->rating_provided_checked=='Yes'){?> checked<?php } ?>
                                                value="Yes" autocomplete="off"> Yes
                                        </label>
                                        <label
                                            class="btn bg-red <?php if(empty($cn->esign) || $ptF->rating_provided_checked=='No'){?> active<?php } ?> ">
                                            <input type="radio" name="rating_provided_checked"
                                                data-tenderid="<?=$tender->tender_initiation_id;?>"
                                                <?php if(empty($cn->esign) || $ptF->rating_provided_checked=='No'){?>
                                                checked<?php } ?> value="No" autocomplete="off"> No
                                        </label>

                                    </div>


                                </blockquote>
                            </div>

                            <div class="col-lg-12 col-xs-12 form-group" align="left">
                                <input type="hidden" name="tenderID" id="tenderID"
                                    value="<?=$tender->tender_initiation_id?>">
                                <input type="hidden" name="contractorID" id="contractorID"
                                    value="<?=$cn->contractor_id;?>">
                                <input type="hidden" name="tendersessionID" id="tendersessionID"
                                    value="<?=$this->session->get("tenderopenedId");?>">
                                <input type="hidden" name="sessionStep" id="sessionStep" value="proceed_financial">
                                <?php
             $proceedToFinancialCheck = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND session_step_name = 'proceed_financial' AND is_published = 1")->getNumRows();
             if(!$proceedToFinancialCheck){
             ?>

                                <button type="submit" class="btn btn-secondary publishProceedFinancials"
                                    id="publishProceedFinancials_<?=$cn->contractor_id;?>"
                                    data-contractorid="<?=$cn->contractor_id;?>"
                                    data-tenderid="<?=$tender->tender_initiation_id?>" align="middle">Verify</button>


                                <?php }else{ ?>
                                <button type="button" disabled class="btn btn-success">Verified</button>

                                <button type="button" class="btn btn-info financialbid_btn"
                                    data-id="<?=$cn->contractor_id;?>" data-contractorid="<?=$cn->contractor_id;?>"
                                    align="middle">Proceed to Financial Bid</button>
                                <?php } ?>
                            </div>
                        </form>
                    </div>




                </div>
            </div> <!-- EOF Proceed to Financial document section -->


            <!--  Financial BID section -->
            <div class="card-primary d-none accordionDiv accordionClass_<?=$cn->contractor_id;?>"
                id="financialbid_<?=$cn->contractor_id;?>">
                <div class="card-header">
                    <h3 class="card-title">Financial Bid For Contractor <?=$cn->contractor_name;?></h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                            <i class="fas fa-minus"></i>
                        </button>

                    </div>
                </div>
                <div class="card-body p-0 logu">
                    <div class="bg-form">
                        <?php if(getContractorsAttachment($tender->tender_initiation_id,$cn->contractor_id,8)!="NA"){?>
                    <br>
                   <div class="col-lg-3">
                    <div class="info-box bg-gradient-warning">
  
                    <div class="info-box-content">
    <span class="info-box-text"> Contractor BOQ Document</span>
    <span class="info-box-number"><?=getContractorsAttachment($tender->tender_initiation_id,$cn->contractor_id,8);?></span>
  </div>
 
                </div>
                                </div>
                                <?php } ?>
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
                                <div class="col-sm">
                                    <h2>Tender BOQ Details</h2>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">Req.qty</div>
                                <div class="col-sm">Measurement</div>
                                <div class="col-sm">Item</div>
                                <div class="col-sm">Desc</div>
                                <div class="col-sm">TNBP</div>
                                <div class="col-sm">NBC</div>
                                <div class="col-sm">Unit price(Rs)</div>
                                <div class="col-sm">Units</div>
                                <div class="col-sm">Sub Total</div>
                            </div>
                        </div>
                        <?php 
                           $total = 0;
                           $cnt = 0;
                           for($b=0;$b<count($boq);$b++){ 
                           $cnt++;
                           ?>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-sm"><input type="number" readonly name="boq_qty[]"
                                        value="<?=$boq[$b]->quantity;?>" class="form-control form-control-sm "
                                        data-id="<?=$b?>"></div>
                                <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->measurement;?>"
                                        name="boq_measurement[]" class="form-control form-control-sm"></div>
                                <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->item;?>" work=""
                                        excavation="" name="boq_item_name[]" class="form-control form-control-sm"></div>
                                <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->description;?>"
                                        work="" excavation="" name="boq_item_description[]"
                                        class="form-control form-control-sm"></div>
                                <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->tnbp;?>"
                                        name="boq_tnbp[]" class="form-control form-control-sm"></div>
                                <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->nbc;?>"
                                        name="boq_nbc[]" class="form-control form-control-sm"></div>
                                <div class="col-sm"><input type="number" readonly value="<?=$boq[$b]->unit_price;?>"
                                        name="boq_unit_price[]" class="form-control form-control-sm" data-id="<?=$b?>">
                                </div>
                                <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->units;?>" cum=""
                                        name="boq_units[]" class="form-control form-control-sm"></div>
                                <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->sub_total;?>"
                                        name="boq_sub_total[]" class="form-control form-control-sm" data-id="<?=$b?>">
                                </div>
                            </div>
                        </div>
                        <?php
                           $total += $boq[$b]->sub_total;
                               
                           }  
                                }
                            ?>
                        <div class="row d-none">
                            <div class="col-sm"></div>
                            <div class="col-sm"></div>
                            <div class="col-sm"></div>
                            <div class="col-sm"></div>
                            <div class="col-sm"></div>
                            <div class="col-sm"></div>
                            <div class="col-sm">
                                <h6>Total</h6>
                            </div>
                            <div class="col-sm text-sm"><?=getIndianCurrency(round($total));?></div>
                            <div class="col-sm">
                                <h6 class="text-right"><?=round($total);?></h6>
                            </div>
                        </div>

                            <?php
                                 $isFinancialBidVerified = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND contractor_id = '".$cn->contractor_id."' AND session_step_name = 'financial_bid'  AND is_published = 1")->getNumRows();
                                 
                                // echo "select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND contractor_id = '".$cn->contractor_id."' AND session_step_name = 'financial_bid'  AND is_published = 1";
                                //contractor boq details
                                if($cn->boqDetails){ 
                                $boq = $cn->boqDetails;
                                 $boqtender = $tender->boqDetails;
                                
                                 $isFinancialBidBOQVerified = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND contractor_id = '".$cn->contractor_id."' AND session_step_name = 'boq_negotiation'  AND is_published = 1")->getNumRows();
                                 $total = 0;
                                 $cnt = 0;
                                 echo 'boq'.$isFinancialBidBOQVerified;
                                 if(!$isFinancialBidBOQVerified){
                                  $class2='d-none';
                                  $readonly = '';
                                 }else{
                                  $class2='';
                                  $readonly = 'readonly';
                                 }
                                ?>
                        <div class="row">
                            <div class="col-sm">
                                <h2>Contractor BOQ Details</h2>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">Req.qty</div>
                            <div class="col-sm colnegotiate_<?=$cn->contractor_id;?> <?=$class2;?>">Neg. Req.qty</div>
                            <div class="col-sm">Measurement</div>
                            <div class="col-sm">Item</div>
                            <div class="col-sm">Desc</div>
                            <div class="col-sm">TNBP</div>
                            <div class="col-sm">NBC</div>
                            <div class="col-sm">Quoted Unit price(Rs)</div>
                            <div class="col-sm colnegotiate_<?=$cn->contractor_id;?> <?=$class2;?>">Neg. Unit price(Rs)
                            </div>
                            <div class="col-sm">Units</div>

                            <div class="col-sm">Quoted Sub Total</div>
                            <div class="col-sm colnegotiate_<?=$cn->contractor_id;?> <?=$class2;?>">Neg. Sub Total</div>
                        </div>
                        <?php 
                            
                           for($b=0;$b<count($boq);$b++){ 
                               
                                     if(($boqtender[$b]->quantity == $boq[$b]->quantity && $boqtender[$b]->unit_price == $boq[$b]->unit_price && $boqtender[$b]->sub_total == $boq[$b]->sub_total)){
                                           $class1 = "style='background-color:#FF0000 !important;'";
                                     }else{
                                       
                                    $class1 = "";
                                     }
                               
                              
                           $cnt++;
                           ?>
                        <form method="POST" class="add_financial_bid_boq_form"
                                data-contractorid="<?=$cn->contractor_id;?>"
                                id="add_financial_bid_boq_form_<?=$cn->contractor_id;?>"
                                action="<?=base_url('/ajaxPostFinancialBidBOQ') ?>">
                                <div class="row " <?=$class1;?>>
                                    <div class="col-sm"><input type="number" readonly value="<?=$boq[$b]->quantity;?>"
                                            name="boq_qty[]" class="form-control form-control-sm " data-id="<?=$b?>"></div>
                                    <div class="col-sm colnegotiate_<?=$cn->contractor_id;?> <?=$class2;?>"><input
                                            <?=$readonly?> type="number" min="0" name="boq_qty_new[]"
                                            value="<?=$boq[$b]->quantity;?>"
                                            class="form-control form-control-sm boq_qty_class"
                                            onchange="updateqty1(<?=$b?>,<?=$cn->contractor_id;?>)" data-id="<?=$b?>"
                                            id="boq_qty_<?=$b?>_<?=$cn->contractor_id;?>"></div>
                                    <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->measurement;?>"
                                            name="boq_measurement[]" class="form-control form-control-sm"></div>
                                    <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->item;?>" work=""
                                            excavation="" name="boq_item_name[]" class="form-control form-control-sm"></div>
                                    <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->description;?>"
                                            work="" excavation="" name="boq_item_description[]"
                                            class="form-control form-control-sm"></div>
                                    <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->tnbp;?>"
                                            name="boq_tnbp[]" class="form-control form-control-sm"></div>
                                    <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->nbc;?>"
                                            name="boq_nbc[]" class="form-control form-control-sm"></div>
                                    <div class="col-sm"><input type="number" readonly value="<?=$boq[$b]->unit_price;?>"
                                            name="boq_unit_price[]" class="form-control form-control-sm " data-id="<?=$b?>">
                                    </div>
                                    <div class="col-sm colnegotiate_<?=$cn->contractor_id;?> <?=$class2;?>"><input
                                            <?=$readonly?> type="number" value="<?=$boq[$b]->unit_price;?>"
                                            name="boq_unit_price_new[]"
                                            onchange="updateunitprice1(<?=$b?>,<?=$cn->contractor_id;?>)"
                                            class="form-control form-control-sm boq_unit_price_class" data-id="<?=$b?>"
                                            id="boq_unit_price_<?=$b?>_<?=$cn->contractor_id;?>"></div>
                                    <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->units;?>" cum=""
                                            name="boq_units[]" class="form-control form-control-sm"></div>
                                    <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->sub_total;?>"
                                            name="boq_sub_total[]" class="form-control form-control-sm" data-id="<?=$b?>">
                                    </div>
                                    <div class="col-sm colnegotiate_<?=$cn->contractor_id;?> <?=$class2;?>"><input
                                            type="text" readonly="" value="<?=$boq[$b]->sub_total;?>"
                                            name="boq_sub_total_new[]" id="boq_sub_total_<?=$b?>_<?=$cn->contractor_id;?>"
                                            onchange="updatesubtotal1(<?=$b?>,<?=$cn->contractor_id;?>)"
                                            class="form-control form-control-sm boq_sub_total_class_<?=$cn->contractor_id;?>" data-id="<?=$cn->contractor_id;?>">
                                    </div>
    
                                </div>
                                <input type="hidden" name="tenderidboq" id="tenderidboq"
                                    value="<?=$tender->tender_initiation_id?>">
                                <input type="hidden" name="contractorIDboq" id="contractorIDboq"
                                    value="<?=$cn->contractor_id;?>">
                                <?php
                               $total += $boq[$b]->sub_total;
                                   
                               }    
                                 }       //pr($cn->boqDetails);
                                    
                                  ?>
                                <div class="row d-none">
                                    <div class="col-sm"></div>
                                    <div class="col-sm"></div>
                                    <div class="col-sm"></div>
                                    <div class="col-sm"></div>
                                    <div class="col-sm"></div>
                                    <div class="col-sm text-sm"></div>
                                    <div class="col-sm">
                                        <h6><input type="hidden" name="totalitems" value="<?=$cnt;?>"></h6>
                                    </div>
                                    <div class="col-sm">
                                        <h6 class="text-right">
                                            <input type="hidden" class="form-control form-control-sm"
                                                    name="contractor_tender_quote_final_amount_boq_old_<?=$cn->contractor_id;?>"
                                                    id="contractor_tender_quote_final_amount_boq_old_<?=$cn->contractor_id;?>"
                                                    data-id="<?=$cn->contractor_id;?>" value="<?=round($total);?>"></h6>
                                    </div>
                                    <div class="col-sm colnegotiate_<?=$cn->contractor_id;?> <?=$class2;?>"><input
                                            type="text" class="form-control form-control-sm"
                                            name="contractor_tender_quote_final_amount_boq_<?=$cn->contractor_id;?>"
                                            id="contractor_tender_quote_final_amount_boq_<?=$cn->contractor_id;?>"
                                            data-id="<?=$cn->contractor_id;?>" value="<?=round($total);?>"></div>
                                </div>
                                <div class="d-none">
                                    <?php
                                      // echo 'FinancialBid'.$isFinancialBidVerified;
                                      if(!$isFinancialBidVerified){     ?>
                                    <button type="button" class="btn btn-info negotiateBtn" data-id="<?=$cn->contractor_id;?>"
                                        id="negotiateBtn_<?=$cn->contractor_id;?>">Negotiate</button>
                                    <button type="submit" class="btn btn-info negotiateSubmitBtn d-none"
                                        data-id="<?=$cn->contractor_id;?>" data-tender="<?=$tender->tender_initiation_id;?>"
                                        id="negotiateSubmitBtn_<?=$cn->contractor_id;?>">Submit</button>
                                    <button type="button" class="btn btn-info negotiateCancelBtn d-none"
                                        data-id="<?=$cn->contractor_id;?>"
                                        id="negotiateCancelBtn_<?=$cn->contractor_id;?>">Cancel</button>
                                         
                                    <?php }else{ ?>
                                   
                                    <button type="button" class="btn btn-info disabled" disabled>Negotiation completed</button>
        
                                    <?php }
                                          }
                                        
                                        ?>
                                </div>
                        </form>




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
                        <br>
                        <form method="POST" class="add_financial_bid_form" data-contractorid="<?=$cn->contractor_id;?>"
                            id="add_financial_bid_form_<?=$cn->contractor_id;?>"
                            action="<?=base_url('/ajaxPostFinancialBid') ?>">
                            <div class="col-lg-12 col-xs-12 form-group text-sm">
                                <div class="row">

                                    <div class="col-lg-6 col-xs-12 form-group">

                                        <label>Contractor</label>
                                        <input type="text" class="form-control form-control-sm"
                                            id="contractor_name_<?=$cn->contractor_id;?>"
                                            name="contractor_name_<?=$cn->contractor_id;?>"
                                            data-contractorId="<?=$cn->contractor_id;?>"
                                            value="<?=$cn->contractor_name;?>-<?=$cn->contractor_id;?>-<?=$tender->tender_initiation_id;?>"
                                            readonly="">
                                    </div>

                                    <div class="col-lg-6 col-xs-12 form-group">
                                        <label>Company Name</label>
                                        <input type="text" class="form-control form-control-sm"
                                            id="contractor_company_name_<?=$cn->contractor_id;?>"
                                            name="contractor_company_name_<?=$cn->contractor_id;?>"
                                            data-contractorId="<?=$cn->contractor_id;?>"
                                            value="<?=$cn->contractor_companyname;?>" readonly="">
                                    </div>

                                    <div class="col-lg-3 col-xs-12 form-group">
                                        <label>Date Submitted</label>
                                        <input type="text" class="form-control form-control-sm"
                                            id="contractor_tender_submitted_date_<?=$cn->contractor_id;?>"
                                            name="contractor_tender_submitted_date_<?=$cn->contractor_id;?>"
                                            data-contractorId="<?=$cn->contractor_id;?>"
                                            value="<?=date('d F Y',strtotime($cn->contractor_submitted_date));?>"
                                            readonly="">
                                    </div>

                                    <div class="col-lg-3 col-xs-12 form-group">
                                        <label>Work Value</label>
                                        <input type="text" class="form-control form-control-sm"
                                            id="contractor_boq_amount_<?=$cn->contractor_id;?>"
                                            name="contractor_boq_amount_<?=$cn->contractor_id;?>"
                                            data-contractorId="<?=$cn->contractor_id;?>"
                                            value="<?=round($tender->tender_boq_amount);?>" readonly="">
                                        <?=getIndianCurrency(round($tender->tender_boq_amount));?>
                                    </div>

                                    <div class="col-lg-3 col-xs-12 form-group">
                                        <label>Quote %</label>
                                        <input type="text" class="form-control form-control-sm"
                                            id="contractor_quoted_pc_<?=$cn->contractor_id;?>"
                                            name="contractor_quoted_pc_<?=$cn->contractor_id;?>"
                                            data-contractorId="<?=$cn->contractor_id;?>"
                                            value="<?=$cn->contractor_quote_percentage;?>" readonly="">
                                    </div>

                                    <div class="col-lg-3 col-xs-12 form-group">
                                        <label>Quote Amount</label>
                                        <input type="text" class="form-control form-control-sm"
                                            id="contractor_quoted_amount_<?=$cn->contractor_id;?>"
                                            name="contractor_quoted_amount_<?=$cn->contractor_id;?>"
                                            data-contractorId="<?=$cn->contractor_id;?>"
                                            value="<?=round($cn->contractor_tender_quote_final_amount);?>" readonly="">
                                        <?=getIndianCurrency(round($cn->contractor_tender_quote_final_amount));?>
                                    </div>


                                    <div class="col-lg-3 col-xs-12 form-group">
                                        <label>Negotiated %</label>
                                        <input  type="text" step=".01"  min="-20" max="2.5" oninput="validateAndSetDefaultValue()"
                                            class="form-control form-control-sm numberClassinput numbers negotiatedpc"
                                             placeholder="0.00" autocomplete="off"
                                            id="contractor_negotiated_pc_<?=$cn->contractor_id;?>"
                                            name="contractor_negotiated_pc_<?=$cn->contractor_id;?>"
                                            value="<?=$td1->$ngpc;?>" data-contractorId="<?=$cn->contractor_id;?>"
                                            >
                                    </div>
                                    <div class="col-lg-3 col-xs-12 form-group">
                                        <label>Negotiated Amount</label>
                                        <input type="text" class="form-control form-control-sm negotiatedamount"
                                            id="contractor_negotiated_amount_<?=$cn->contractor_id;?>"
                                            name="contractor_negotiated_amount_<?=$cn->contractor_id;?>"
                                            onchange="testngamt(this.value);" value="<?=abs($td1->$ngamt);?>"
                                            data-contractorId="<?=$cn->contractor_id;?>" value="">
                                        <span
                                            id="negotiatedamountinwords_<?=$cn->contractor_id;?>"><?php if(!empty($td1->$ngamt)){  echo getIndianCurrency(abs($td1->$ngamt));}?></span>
                                    </div>

                                    <div class="col-lg-3 col-xs-12 form-group">
                                        <label>Final Amount</label>
                                        <input type="text" class="form-control form-control-sm"
                                            id="contractor_final_amount_<?=$cn->contractor_id;?>"
                                            name="contractor_final_amount_<?=$cn->contractor_id;?>"
                                            data-contractorId="<?=$cn->contractor_id;?>"
                                            value="<?php if(empty($td1->$finalamount)){echo round($cn->contractor_tender_quote_final_amount);}else{ echo round($td1->$finalamount);}?>"
                                            readonly="">
                                        <span id="finalamountinwords_<?=$cn->contractor_id;?>"> <?php
                                                               if(empty($td1->$finalamount)){$vv= $cn->contractor_tender_quote_final_amount;}else{ $vv = $td1->$finalamount;}
                                                               echo getIndianCurrency(round($vv));?></span>
                                    </div>
                                </div>


                                <div class="col-lg-6 col-xs-12 form-group">
                                    <input type="hidden" name="tenderID" id="tenderID"
                                        value="<?=$tender->tender_initiation_id?>">
                                    <input type="hidden" name="contractorID" id="contractorID"
                                        value="<?=$cn->contractor_id;?>">
                                    <input type="hidden" name="tendersessionID" id="tendersessionID"
                                        value="<?=$this->session->get("tenderopenedId");?>">
                                    <input type="hidden" name="sessionStep" id="sessionStep" value="financial_bid">

                                    <?php 
                              $isFinancialBidVerified1 = $db->query("select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND contractor_id = '".$cn->contractor_id."' AND session_step_name = 'financial_bid'  AND is_published = 1")->getNumRows();
                              
                             // echo "select * from tender_session_info where tender_id = '".$tender->tender_initiation_id."' AND contractor_id = '".$cn->contractor_id."' AND session_step_name = 'financial_bid'  AND is_published = 1";
                              
                                if(!$isFinancialBidVerified1){
                                 ?>
                                    <button type="submit" class="btn btn-primary"
                                        id="add_financial_bid_btn_<?=$cn->contractor_id;?>"
                                        data-contractorid="<?=$cn->contractor_id;?>"
                                        data-tenderid="<?=$tender->tender_initiation_id?>"> Confirm Negotiation</button>
                                       <button type="button" class="btn btn-success" id="quoteshowverfied"  >Quote show
                                        </button>
                                    <?php }else{ ?>
                                    <button type="button" class="btn btn-success disabled" disbaled  >Quote show
                                        </button>
                                    <button type="button" class="btn btn-success disabled" disbaled>Negotiation
                                        Completed</button>
                                    <?php } ?>



                                </div>
                            </div>
                        </form>




                    </div>

                </div>



            
                 <!-- EOF Finalcial BID section -->
        
        
        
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

<?php
 $session = session();
$sessData = $session->get($ses_data); 
?>
<input type="hidden" name="otpType" id="otpType" value="admin_open_session">
<input type="hidden" name="userID" id="userID" value="<?=$sessData['id'];?>">
<input type="hidden" name="userEmail" id="userEmail" value="<?=$sessData['email'];?>">
<input type="hidden" name="DLTTemplateId" id="DLTTemplateId" value="1107169390086699077">
<input type="hidden" name="DLTTemplateId11" id="DLTTemplateId11" value="1107168111666010736">
<input type="hidden" name="tenderID" id="tenderID" value="<?=$tender->tender_initiation_id;?>">
</div>
</div>

</div><!-- /.container-fluid -->


</section>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->

<!-- Control Sidebar -->
 
<!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel1">OTP Verification</h5>

            </div>
            <div class="modal-body">


                Enter OTP to proceed <input minlength="4" maxlength="4" type="text" name="otpValue" id="otpValue"
                    value=""><br>
                <div id="ajaxResponse" class=""></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="ValidateOTP()">Validate</button>

            </div>
        </div>
    </div>
</div>
<div id="editor"></div>

<!--<button id="workorderpdfbutton">generate PDF</button>-->
<script src="<?php echo site_url(); ?>theme/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery-ui/jquery-ui.min.js"></script>
<!--<script src="<?php //echo site_url(); ?>theme/sweetalert.js"></script>-->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!--<script src="<?php //echo site_url(); ?>theme/dist/js/script.js"></script>-->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/highcharts/5.0.7/highcharts.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
  <script src="https://github.com/devongovett/pdfkit/releases/download/v0.6.2/pdfkit.js"></script>
  <script src="<?php echo site_url(); ?>theme/dist/js/rgbcolor.js"></script>
  <script src="<?php echo site_url(); ?>theme/dist/js/canvg.js"></script>
  <!--<script src="<?php //echo site_url(); ?>theme/dist/js/script.js"></script>-->
<script type="text/javascript">

  $(document).ready(function(){
      function validateAndSetDefaultValue() {
          alert();
        //   const inputElement = $('.negotiatedpc').val();document.getElementById('contractor_quote_percentage');
          const inputValue = $('.negotiatedpc').val();;
          // Use regular expression to check if the input is valid
          const isValid = /^-?\d(\.\d{1,2})?$/.test(inputValue);
          
          if (isValid) {
            const numericValue = parseFloat(inputValue).toFixed(2);
            alert(numericValue);
            if (numericValue >= -20 && numericValue <= 2.50) {
             // alert('Input is valid and within the desired range.');
              // You can do further processing here
            } else {
             // alert('Input is valid, but it is not within the desired range.');
              // Set a default value if the condition is not met
              inputElement.value = '0.00';
            }
          } else {
            // alert('Invalid input. Please enter a valid number with up to two decimal places.');
            // Set a default value if the input is not valid
            inputElement.value = '0.00';
          }
        }
      $('#quoteshowverfied').click(function(event){
         let tenderID= $('#tenderID').val();
         let contractorID= $('#contractorID').val();
         let tendersessionID= $('#tendersessionID').val();
         
         var postForm = { //Fetch form data
         'tenderID'     : tenderID,
         'contractorID': contractorID,
         'tendersessionID':tendersessionID,
         'sessionStep':"financial_bid_quote_show"
         
       };
//           let  formData = new FormData();
// 			formData.append('tenderID', $('#tenderID').val());
// 			formData.append('contractorID', $('#contractorID').val());
// 			formData.append('tendersessionID', $('#tendersessionID').val());
// 			formData.append('sessionStep', "proceed_financial");
		
			console.log(postForm);
			
// 			swal({
//                     title: "Are you sure?",
//                     text: "Do you want Quote show?!",
//                     type: "warning",
//                     showCancelButton: true,
//                     confirmButtonClass: "btn-success",
//                     confirmButtonText: "Yes, show it!",
//                     closeOnConfirm: false
//                 },
                // async function(){
                    $.ajax({
                        type:"post",
                        url:"<?php echo base_url('/ajaxPostProceedFinancials') ?>",
                        // headers: { 'X-CSRF-Token' : $('meta[name=_token]').attr('content') },
                        data:postForm,
                        
                        success:function(response){
                            console.log(response);
                            // swal.close();
                            // document.body.scrollTop = 0; // For Safari
                            // document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
                            if(response=="true"){
                               $('.accordionClass_'+tenderID).addClass("d-none");
                                Swal.fire({
                                    title: 'Successfully Qutoe showed!',
                                    text: 'Do you want to go to the Tender Open and Award page?',
                                    icon: 'success',
                                    showCancelButton: true,
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Yes, send me there!'
                                 }).then(function(result) {
                                     $('.accordionClass_'+tenderID).addClass("d-none");
                                      $('#technical_documents_'+tenderID).addClass("d-none");
                                      $('#proceedtofinal_'+tenderID).addClass("d-none");
                                      $('#financialbid_'+tenderID).addClass("d-none");
                                //   if (result.isConfirmed) {
                                //       $('.accordionClass_'+tenderID).addClass("d-none");
                                //       $('#technical_documents_'+tenderID).addClass("d-none");
                                //       $('#proceedtofinal_'+tenderID).addClass("d-none");
                                //       $('#financialbid_'+tenderID).addClass("d-none");
                                      
                                //   }
                                 });
                                
                                
                            }else{
                                swal("errors", "warning");
                            }
                        }
                    });
                // });
      });
      function generatePDF(){
				const pdf = new jspdf.jsPDF({
		  			orientation: "portrait",
				  	unit: "mm",
				  	format: "a4"
				});
				
				const htmlText = document.getElementById("workorderpdf").innerHTML;
				var cname = "<?php echo $cn->contractor_companyname; ?>";
				let pdfname = cname+' - WorkOrder'+'.pdf';
				pdf.html(htmlText, {
					callback: function (pdf) {
						pdf.save(pdfname);
					}
				});
			}
			
      var doc = new jsPDF();
      
        var specialElementHandlers = {
        '#editor': function (element, renderer) {
            return true;
        }
    };
      $('#workorderpdfbutton').click(function(event){
                 let corname = $(this).attr("data-name");
                           
				var cname = "<?php echo $cn->contractor_name; ?>";
				var doc = new jsPDF('portrait', 'pt', 'a4', true);
      
                    var specialElementHandlers = {
                    '#editor': function (element, renderer) {
                        return true;
                    }
                };
				 var img = new Image();
                    img.onload = function() {
                        var dataUrl;
                        dataUrl = canvas.toDataURL('image/png');
					
                        doc.addImage(dataUrl, 'PNG', 20, 300, 560, 350);
                    }
            
            doc.fromHTML($('#workorderpdf').html(), 15, 15, {
                'width': 500,
                    'elementHandlers': specialElementHandlers
            });
            let pdfname = corname+' - WorkOrder'+'.pdf';
            doc.save(pdfname);
        });
      
  });
</script>