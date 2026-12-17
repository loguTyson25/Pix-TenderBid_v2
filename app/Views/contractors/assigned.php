 <!--sidebar-->
 <?php echo view('common/sidebar'); ?>
 
<?php 
$db = db_connect();


?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4">
            <h1 class="m-0">Tenders Eligible to Apply</h1>
          </div><!-- /.col -->
                    <div class="col-sm-4">
             <?php //pr($contractor); ?>
          </div><!-- /.col -->
           
         
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="col-lg-12 col-sm-6 col-12" >
<div class="info-box" style="background-color:#6c757d;color:#FFFFFF;">
  
  <div class="info-box-content">
    <span class="info-box-number"><?=$contractor->contractor_name;?> - <?=$contractor->contractor_number;?></span>
   
    <span class="info-box-number"><?=$contractor->division_name;?> Division / <?=$contractor->district_name;?> District </span>
 
    <span class="info-box-number">Community <?=$contractor->community_name;?>   / Caste <?=$contractor->caste_name;?> </span>
    <span class="info-box-number">Category <?=$contractor->category_name;?>  / Class <?=$contractor->class_name;?> </span>
    
  </div>
</div>
</div>

      
            <div class="card">
<div class="card-header">
<h3 class="card-title"><b>Assigned Tenders List  <?php if($tender_initiation){ 
 // pr($tender_initiation);
  ?>( <?=count($tender_initiation);?>) <?php } ?></b></h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
 
</div>
</div>
<div class="card-body dataTables_wrapper dt-bootstrap4">
<table class="table table-striped projects text-sm" id="assignedTenders2">
<thead>
<tr>
 <th>
Tender Details
</th>
<th>
Zone
</th>
<th>
Tender Available Date
</th>
<th>
Last date of submission
</th>
<th >
Tender opening date
</th>
 <th >
Actions
</th>
</tr>
</thead>
<tbody>
    
      <?php if($tender_initiation){ ?>
    
     <?php foreach($tender_initiation as $ti){ ?>
                                                           
                                                           
                                                               
    
<tr>
 

<td>
     <?=$ti->tender_id?>  <?=$ti->tender_initiation_id?><br>
                                                                        <?=$ti->tender_ref_number?><br>
                                                                    <?=$ti->tender_title?><br>
                                                                     Work Value : <?=formatBOQ($ti->tender_boq_amount);?><br>  (<?php echo getIndianCurrency($ti->tender_boq_amount); ?>)
 <br>
 
<?php if(!empty($ti->tender_bid_type) && is_numeric($ti->tender_bid_type)){ 
                      echo'<span class="badge badge-info btn-md">'. $db->query('select * from bid_type where bid_type_id='.$ti->tender_bid_type)->getRow()->bid_type; } ?></span><br>
                       <span class="badge badge-success btn-md">        <?php if(!empty($ti->work_type_main_cat_id) && is_numeric($ti->work_type_main_cat_id)){
                      echo $db->query('select * from work_type where work_type_id='.$ti->work_type_sub_cat_id)->getRow()->work_type_sub; } ?></span> </h6>
                      
                      
 
</td>
<td  >
  <?php if(!empty($ti->tender_division) && is_numeric($ti->tender_division)){
                      echo 'Division : ' .$db->query('select * from divisions where division_id='.$ti->tender_division)->getRow()->division_name; } ?><br>
                                                                        <?php if(!empty($ti->tender_district) && is_numeric($ti->tender_district)){
                      echo 'District : ' . $db->query('select * from districts where district_id='.$ti->tender_district)->getRow()->district_name; } ?><br>
</td>
<td class="text-left" data-sort="<?=strtotime($ti->tender_available_from_date);?>"><?=date('d F Y h:i A',strtotime($ti->tender_available_from_date));?></td>
<td class="text-left" data-sort="<?=strtotime($ti->tender_last_date_submission);?>">
    
<?=date('d F Y h:i A',strtotime($ti->tender_last_date_submission));?><?php //=date('d F Y h:i A',strtotime($ti->tender_financial_bid_opening_date));?></td>
<?php if($ti->tender_bid_type==2){ ?>
<td class="ext-left" data-sort="<?=strtotime($ti->tender_financial_bid_opening_date);?>"><?=date('d F Y h:i A',strtotime($ti->tender_financial_bid_opening_date));?></td>
<?php }else{ ?>
<td class="ext-left" data-sort="<?=strtotime($ti->tender_opening_date);?>"><?=date('d F Y h:i A',strtotime($ti->tender_opening_date));?></td>
<?php } ?>
<td>
      <?php 
      $builder = $db->table('contractor_submitted_tenders');
    $builder->where('contractor_id', $contractor->contractor_id);
    $builder->where('tender_id', $ti->tender_initiation_id);

$submissionDetails   = $builder->get()->getResult();
$submissionDetails = $submissionDetails[0];

 //pr($submissionDetails);
$asdAmount = round(encrypt_decrypt('DECRYPT',$submissionDetails->security_deposit_amount));
        $emdpaymentStatus = checkEMDPaymentStatus($ti->tender_initiation_id,$contractor->contractor_id);
       
       // echo 'EMDPaymentStatus : '.$emdpaymentStatus;
       // echo 'asdAmount : '.$asdAmount;

        $asdpaymentStatus = checkASDPaymentStatus($ti->tender_initiation_id,$contractor->contractor_id);

        if((!$asdpaymentStatus && !$emdpaymentStatus)){
          $emdasd = 'EMD & ASD Payment Pending';
        }else if(!$asdpaymentStatus && $emdpaymentStatus && $asdAmount>0){
          $emdasd = 'ASD Payment Pending';
        }elseif(($asdpaymentStatus || $asdAmount==0) && !$emdpaymentStatus){
          $emdasd = 'EMD Payment Pending';
        }else{
            $emdasd = 'Applied';
        }
//echo $emdasd;
      //  echo '<br>ASDPaymentStatus : '.$asdpaymentStatus;
        $submissionStatus = checkcontractorSubmitted($ti->tender_initiation_id,$contractor->contractor_id);
        
        if(!$submissionStatus){ 
        ?>
    <a class="btn btn-info btn-block btn-flat viewandapply" id="viewandapply" data-id="<?=$ti->tender_initiation_id;?>" href="javascript:void(0);"   >View & Apply</a>
    <?php }else if((!$asdpaymentStatus && $asdAmount!=0) || !$emdpaymentStatus){ ?>
      <span style="font-size:14px;margin-bottom:3px;" class="badge badge-warning btn-lg"><?=$emdasd;?></span> 
      <a class="btn btn-info btn-block btn-flat proceedtopay" id="proceedtopay" data-id="<?=$ti->tender_initiation_id;?>" href="javascript:void(0);"   >Proceed to Pay</a>
    <?php }else if($submissionStatus && $emdpaymentStatus && ($asdpaymentStatus || $asdAmount==0)){ ?>
    <span style="font-size:14px;margin-bottom:3px;" class="badge badge-success btn-lg"><i class="fa fa-check-circle" aria-hidden="true"></i> <?=$emdasd;?></span> 
      <a class="btn bg-teal btn-block btn-sm text-lg proceedtopay" data-id="<?=$ti->tender_initiation_id;?>">View Payment Details</a>
      <?php } ?>
    </td>
 
</tr>
 
 
  <?php }}else{ ?>
 
 <tr><td colspan="5">No Tenders assigned to you at the moment.</td></tr>
 
 <?php } ?>

</tbody>
</table>
</div>

</div> <!--card ends-->
  </section>
  </div>
  <script src="<?php echo site_url(); ?>theme/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery-ui/jquery-ui.min.js"></script>
<script type="text/javascript">

  $(document).ready(function(){
      $('.viewandapply').click(function(event){
         
            //$("#triggerModelOpen").trigger('click');
           // $('#modal-default').modal('show');
         
        var tenderId = $(this).data("id");

       


        if(tenderId != '')
        {
          var postForm = { //Fetch form data
            'tenderSessionID'     : tenderId
          };
            $.ajax({
                url:"<?php echo base_url('/setTendersession') ?>",
                method:"post",
                data : postForm,
                success:function(data)
                {
               //   console.log(data);
               window.location.href = '<?php echo base_url('/viewAndapplyTender') ?>';
                 }
            });
          }
       
      });
      $('.proceedtopay').click(function(event){
         
         //$("#triggerModelOpen").trigger('click');
        // $('#modal-default').modal('show');
      
     var tenderId = $(this).data("id");

    


     if(tenderId != '')
     {
       var postForm = { //Fetch form data
         'tenderSessionID'     : tenderId
       };
         $.ajax({
             url:"<?php echo base_url('/setTendersession') ?>",
             method:"post",
             data : postForm,
             success:function(data)
             {
            //   console.log(data);
            window.location.href = '<?php echo base_url('/processPayment') ?>';
              }
         });
       }
    
   });
  });
  </script>






 

 

    