 <!--sidebar-->
 <?php echo view('common/sidebar'); 
 $db = db_connect();
 $session = session();
 ?>
 



  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4">
            <h1 class="m-0">Payment Gateway</h1>
              
          </div><!-- /.col -->
                    <div class="col-sm-2">
                  <?php      
            
             //pr($tender);
//pr($contractorDetail);
//$tender = $tender[0];

?>
 
          </div><!-- /.col1 -->
           
         
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
  <section>
<div class="container-fluid">

<?php if ($session->getFlashdata('payment_message')) {?>
        <div class="alert alert-info alert-dismissible">
 
<h5><?php $message = $session->getFlashdata('payment_message');
foreach($message as $key=>$value){
  echo $key.' : '.$value;
  echo '<br>';
}

?>

</h5>

</div>

<?php }?>
            <!--STEP 1-->
          
            

            <?php
            //   pr($submissionDetails);
             // echo '===================';
           //   pr($paymentDetails);
           //pr($paidDetails);
         
             
            //die();
            $tender = getTenderDetails($submissionDetails->tender_id);
            //pr($tenderDetails);
            $emdpaymentStatus = checkEMDPaymentStatus($submissionDetails->tender_id,$submissionDetails->contractor_id);
       
        //echo 'EMDPaymentStatus : '.$emdpaymentStatus;

        $asdAmount =(getIndianCurrency( $submissionDetails->security_deposit_amount));
        // echo "$submissionDetails->security_deposit_amount";
        // $asdAmount = encrypt_decrypt('DECRYPT',$submissionDetails->security_deposit_amount);
        // echo $asdAmount; 
        $asdpaymentStatus = checkASDPaymentStatus($submissionDetails->tender_id,$submissionDetails->contractor_id);
        $clSuccess = 'bg-warning';
        if(!$asdpaymentStatus && $asdAmount>0 && !$emdpaymentStatus){
          $totalAmount =  round($submissionDetails->EMD_amount) + $asdAmount;
          $emdasd = 'EMD & ASD Payment Pending';
          $paymentmoderef = 'online-online';
          $submittedStatus = 'Not Submitted';
        }else if(!$asdpaymentStatus && $emdpaymentStatus && $asdAmount>0){
          $totalAmount =  $asdAmount;
          $emdasd = 'ASD Payment Pending';
          $emdclass = 'd-none';
          $paymentmoderef = 'paid-online';
          $submittedStatus = 'Not Submitted';
        }elseif(($asdpaymentStatus || $asdAmount==0) && !$emdpaymentStatus){
          $totalAmount =  round($submissionDetails->EMD_amount);
          $emdasd = 'EMD Payment Pending';
          $asdclass = 'd-none';
          $paymentmoderef = 'online-paid';
          $submittedStatus = 'Not Submitted';
        }else{
          $emdasd = 'EMD & ASD PAID';
          $asdclass = 'd-none';
          $emdclass = 'd-none';
          $paymentmoderef = 'paid-paid';
          $totaltext = 'd-none';
          $clSuccess = 'bg-success';
          $submittedStatus = 'Submitted';
        }
       
              ?>
                <section>

<div class="card card-primary">
<div class="card-header">
<h3 class="card-title">Tender Details</h3>
<div class="card-tools">
 
 
</div>
</div>
<div class="card-body">
<div class="row">
    <div class="col-12 col-md-12 col-lg-4 order-2 order-md-1">
 
<h5 class="text-success"><?=$tender->tender_id;?></h5>
<h5 class="text-success"><?=$tender->tender_ref_number;?></h5>

 
<div class="text-muted">
<p class="text-sm">GO Number
<b class="d-block"><?=$tender->go_number;?></b>
 </p>


<p class="text-sm">Division / District
<b class="d-block"><?=$tender->division_name;?> / <?=$tender->district_name;?></b>
</p>
 
 

<span class="badge bg-info btn-lg text-lg"> <?=$tender->bid_type;?></span> <br><br>
<h4>
    <?php if($submittedStatus=='Submitted'){ ?>
 <span class="badge bg-success text-lg"><i class="fa fa-check-circle" aria-hidden="true"></i>    
<?=$submittedStatus;?></span>
<?php }else{ ?>
<span class="badge bg-warning text-lg text-white"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i>    
<?=$submittedStatus;?></span>
<?php } ?>

</h4>
</div>

 
</div>
<div class="col-12 col-md-12 col-lg-8 order-1 order-md-2">
<div class="row">
      <div class="alert text-sm bg-info disabled">
 <table class="table table-borderless table-sm">
     <tr><td>Last date of submission </td><td><i class="icon far fa-calendar-alt"></i> <?=date('d F Y h:i A',strtotime($tender->tender_last_date_submission));?></td></tr>
    
 <?php if($tender->tender_bid_type==1){ ?>
 
 <tr><td>Tender Opening Date </td><td><i class="icon far fa-calendar-alt"></i> <?=date('d F Y h:i A',strtotime($tender->tender_opening_date));?></td></tr>
<?php }else{ 
if($tender->tender_financial_bid_opening_date != "" && $tender->tender_financial_bid_end_date != ""){
?>
 <tr><td> Financial Bid Opening Date </td><td><i class="icon far fa-calendar-alt"></i> <?=date('d F Y h:i A',strtotime($tender->tender_financial_bid_opening_date));?></td></tr>
  <tr><td> Financial Bid End Date  </td><td><i class="icon far fa-calendar-alt"></i> <?=date('d F Y h:i A',strtotime($tender->tender_financial_bid_end_date));?></td></tr>
<?php } } ?>
 </table>
 
</div>




</div>

 
 <div class="row">
 
  <div class="col-sm-6 p-0">
<div class="info-box bg-info">
<div class="info-box-content">
<span class="info-box-text text-center ">Work Type / Work Sub Type</span>
<span class="info-box-number text-center  mb-0"><?=$tender->work_type_main;?> / <?=$tender->work_type_sub;?></span>
<span class="info-box-text text-center ">Bid Type</span>
<span class="info-box-number text-center  mb-0"><?=$tender->bid_type;?></span>
</div>
</div>
</div>

  <div class="col-sm-6 px-1">
<div class="info-box bg-info">
<div class="info-box-content">
<span class="info-box-text text-center ">Work Value</span>
<span class="info-box-number text-center  mb-0"><?=round($tender->tender_boq_amount);?></span>
<span class="info-box-text text-center ">EMD Amount</span>
<span class="info-box-number text-center  mb-0"><?=round($tender->tender_emd);?></span>
</div>
</div>
</div>


 
 

 
</div>
 
 

 
 
 

</div>
</div>

</div>

</section>
<!--STEP 4-->  
<div class="card card-primary">
<div class="card-header">
<h3 class="card-title">Payment Details</h3>
</div>

<div class="card-body">  
<?php 
 $session = session();
// Display Response
if($session->has('allpaid')){
?>
   <div class="alert <?= $session->getFlashdata('alert-class') ?>">
     <?= $session->getFlashdata('allpaid') ?>
   </div>
<?php
}
?>

            <div id="step-4" class="tab-pane" role="tabpanel" aria-labelledby="step-4">
            <form  name="frmPayment" action="<?php echo base_url().'/ccavRequestHandler';?>" method="POST"  enctype="multipart/form-data"> 
                    <div class="row">
                         <div class="col-lg-12 col-xs-12"><br>
                        <label class="badge <?=$clSuccess?> btn-lg text-lg"> <?php echo $emdasd; ?></label><br><br>
                        </div></div>
                        
                        <div class="row">
                <div class="col-lg-6 col-xs-12 form-group">
                                                <label>EMD <span class="redtxt">*</span><span class="text-green text-xs"> <?=getIndianCurrency(round($submissionDetails->EMD_amount));?></span></label>
                                                <input type="text" class="form-control" name="EMD_amount" id="EMD_amount" value="<?=round($submissionDetails->EMD_amount);?>" readonly   required>
                                                <br>
  <div class="btn-group btn-group-toggle <?=$emdclass;?>" data-toggle="buttons"> 
  <label class="btn bg-olive active">
<input type="radio" name="emdPaymentMethod" id="emdPaymentMethodOnline" checked value="online" autocomplete="off"> Online
</label>
 <label class="btn bg-olive ">
<input type="radio" name="emdPaymentMethod" id="emdPaymentMethodDD" value="demanddraft" autocomplete="off"> Demand Draft
</label>                                                         


 
</div>
 <div class="row" id="emd_demand_draft_div" style="display:none;">
                                            <div class="col-lg-12 col-xs-12 form-group">
                                                <label>DD number for EMD (Upload Demand Draft Copy) <span class="redtxt">*</span></label>
                                                <input type="text" readonly class="form-control ddemd" placeholder="DD Amount of EMD" name="EMD_amount_info" value="<?=round($tender->tender_emd);?>" ><br>
                                                <input type="date" max="<?php echo date("Y-m-d"); ?>" class="form-control ddemd" placeholder="EMD DD Date" name="EMD_date" id="EMD_date" ><br>
                                                <input type="text" class="form-control ddemd" placeholder="Bank Issued" name="EMD_bank_issued"  ><br>
                                                <input type="file" class="form-control ddemd" placeholder="EMD DD Copy" name="EMD_amount_dd" >
                                            </div></div>
                                            
                                            
                                            </div>      
                                            <?php
                                            $asdamount = (getIndianCurrency($submissionDetails->security_deposit_amount));
											 echo "asdamount - $submissionDetails->security_deposit_amount";
                                            //  $asdamountamt = encrypt_decrypt('DECRYPT',$submissionDetails->security_deposit_amount);
                                             $asdamountamt =$asdamount;
                                            ?>
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Additional Securty Deposit <span class="redtxt">*</span><span class="text-green text-xs" id="asd_inwords1"><?=getIndianCurrency($asdamount)?></span></label>
                                                 <input type="text" class="form-control Test" name="security_deposit_amount" id="security_deposit_amount" data-value="<?=$asdamount?>"  value="<?=$asdamount?>"  required readonly>
                                                <br><?php 
                                                // echo $asdamountamt;
                                                if($asdamountamt>0){ ?>
  <div class="btn-group btn-group-toggle <?=$asdclass;?>" data-toggle="buttons">
      <label class="btn bg-olive active">
<input type="radio" name="asdPaymentMethod" id="asdaymentMethodOnline" checked value="online" autocomplete="off"> Online
</label>
<label class="btn bg-olive ">
<input type="radio" name="asdPaymentMethod" id="asdaymentMethodDD" value="demanddraft" autocomplete="off"> Demand Draft
</label>                                                                                         


 
</div>
                                            
                                          <div class="row" id="asd_demand_draft_div" style="display:none;">                                         
                                            <div class="col-lg-12 col-xs-12 form-group">
                                               
                                                
                                                  <label>DD number for ASD (Upload Demand Draft Copy) <span class="redtxt">*</span></label>
                                                <input type="text" readonly class="form-control ddasd" placeholder="DD Amount" name="security_deposit_amount_info" id="asdAmountDD" value="<?=$asdamountamt;?>" ><br>
                                                <input type="date" max="<?php echo date("Y-m-d"); ?>" class="form-control ddasd" placeholder="ASD DD Date" name="security_deposit_date" ><br>
                                                <input type="text" class="form-control ddasd" placeholder="Bank Issued" name="security_deposit_bank_issued" ><br>
                                                <input type="file" class="form-control ddasd" placeholder="ASD DD Copy" name="security_deposit_amount_dd" >
                                            </div>
                                            </div>   
                                            </div>  
                                           <?php } ?> 
                                               
                                                                                            
                                           
                                            
                                            
                </div>            
             <input type="hidden" id="emdPaymentMode" name="emdPaymentMode" value="online">
             <input type="hidden" id="asdPaymentMode" name="asdPaymentMode" value="online">
             <input type="hidden" id="emdpaidstatus" name="emdpaidstatus" value="<?=$emdpaymentStatus?>">
             <input type="hidden" id="asdpaidstatus" name="emdpaidstatus" value="<?=$asdpaymentStatus?>">
             
             <div class="col-lg-6 col-xs-12 form-group">       
    <input type="hidden" name="merchant_id" value="2252879"> 
    <input type="hidden" name="language" value="EN"> 
    <span class="totalamttext <?=$totaltext;?>">Total Amount Payable via Online: 
    <input type="text" readonly class="form-control" name="amount" id="amount" value="<?=$totalAmount;?>"></span>
    <input type="hidden" name="currency" value="INR"> 
    <input type="hidden" name="merchant_param1" value="<?=$_SESSION['id'];?>"> 
    <input type="hidden" name="merchant_param2" id="paymentmoderef" value="<?=$paymentmoderef;?>"> 
    <input type="hidden" name="merchant_param3" id="emdasdamount" value="<?php echo round($submissionDetails->EMD_amount).'_'.round($asdamountamt);?>"> 
    <input type="hidden" name="merchant_param4" value="<?=$submissionDetails->contractor_id;?>"> 
    <input type="hidden" name="merchant_param5" value="<?=$submissionDetails->tender_id;?>"> 
    <input type="hidden" name="redirect_url" value="<?php echo base_url('/processPayment') ?>"> 
    <input type="hidden" name="cancel_url" value="<?php echo base_url('/processPayment') ?>"> 
    
    <div>
    <input type="hidden" name="billing_name" value="Tahdco" class="form-field" Placeholder="Billing Name"> 
    <input type="hidden" name="billing_address" value="Tahdco" class="form-field" Placeholder="Billing Address">
    </div>
    <div>
    <input type="hidden" name="billing_state" value="TN" class="form-field" Placeholder="State"> 
    <input type="hidden" name="billing_zip" value="600001" class="form-field" Placeholder="Zipcode">
    </div>
    <div>
    <input type="hidden" name="billing_country" value="India" class="form-field" Placeholder="Country">
    <input type="hidden" name="billing_tel" value="9999999999" class="form-field" Placeholder="Phone">
    </div> 
    <div>
    <input type="hidden" name="billing_email" value="info@pixoustech.com" class="form-field" Placeholder="Email">
    </div>
    <div><br>
     <?php   if($emdpaymentStatus && ($asdpaymentStatus || $asdamountamt==0)){ 
     echo showEMDPaymentMode($submissionDetails->tender_id,$submissionDetails->contractor_id);
     echo '<br>';
      echo showASDPaymentMode($submissionDetails->tender_id,$submissionDetails->contractor_id);
     ?><br>
      <span class="btn btn-success btn-lg text-lg"><i class="fa fa-check-circle" aria-hidden="true"></i>
 PAID</span>
      <a href="/appliedTenders" class="btn btn-secondary btn-lg text-lg"><i class="fa fa-arrow-circle-left" aria-hidden="true"></i> BACK </a>
</button>
    <?php }else{ ?>
<button class="btn btn-success btn-lg text-lg" id="submitPayment" type="submit">Pay & Submit</button>
 <a href="/eligibletoApply" class="btn btn-secondary btn-lg text-lg"><i class="fa fa-arrow-circle-left" aria-hidden="true"></i> BACK </a>
  <?php   } ?>
    
    </div>
</div>
</form>    
             

  
</div></div></div></div>
            
 
      

    <!-- Confirm Modal -->
   
    
      <!-- Final declaration before submit -->
    
    <?php
 $session = session();
$sessData = $session->get($ses_data); 
?>
    <input type="hidden" name="otpType" id="otpType" value="contractor_submit_tender">
<input type="hidden" name="userID" id="userID" value="<?=$sessData['id'];?>">
<input type="hidden" name="userEmail" id="userEmail" value="<?=$sessData['email'];?>">
<input type="hidden" name="DLTTemplateId" id="DLTTemplateId" value="1107168111674529766">
<input type="hidden" name="tenderID" id="tenderID" value="<?=$tender->tender_initiation_id;?>">

<!--Form wizard for tender submission ends-->
</div>
</div>
</div><!-- /.container-fluid -->
 
</section>
    <!-- /.content -->
  </div>
   

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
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
		  
            
            Enter OTP to proceed <input minlength="4" maxlength="4" type="text" name="otpValue" id="otpValue" value=""><br>
            <div id="ajaxResponse" class=""></div>
          </div>
          <div class="modal-footer">
               <button type="button" class="btn btn-primary" onclick="ValidateOTP()">Validate</button>
           
          </div>
        </div>
      </div>
    </div>
    
</div>


<script src="<?php echo site_url(); ?>theme/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery-ui/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">

  $(document).ready(function(){
        var paymentstatus  = <?php echo $emdpaymentStatus;?>;
        var asdpaymentstatus  = <?php echo $asdpaymentStatus;?>;
        var asdamt  = <?php echo $asdAmount;?>;
        
        if(paymentstatus && (asdpaymentstatus || (asdamt !=0 && asdamt==0) )){
            Swal.fire({
                title: 'Tender Submitted Successfully!',
                text: 'Do you want to go to the TENDER Submit page?',
                icon: 'success',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, send me there!'
             }).then(function(result) {
               if (result.isConfirmed) {
                 location.assign("<?php echo site_url(); ?>appliedTenders")
               }
             });
        }
        
        $(function(){
            var dtToday = new Date();
            
            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if(month < 10)
                month = '0' + month.toString();
            if(day < 10)
                day = '0' + day.toString();
            
            var maxDate = year + '-' + month + '-' + day;
            // alert(maxDate);
            // $('#EMD_date').attr('max', maxDate);
        });
    

});
</script>

 

 

    