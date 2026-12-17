 <!--sidebar-->
 <?php echo view('common/sidebar'); ?>
 
<?php //pr($appliedTenders); 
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
            <h1 class="m-0">Tenders You Submitted</h1>
          </div><!-- /.col -->
                    <div class="col-sm-4">
             
          </div><!-- /.col -->
           
         
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <?php if ($session->getFlashdata('message')) {?>
        <div class="alert alert-success alert-dismissible">
 
<h5><i class="icon fas fa-check"></i> <?php echo $session->getFlashdata('message');?></h5>

</div>

<?php }?>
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
<h3 class="card-title"><b>Submitted Tenders List  <?php if($appliedTenders){ ?>( <?=count($appliedTenders);?>) <?php } ?></b></h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>

</div>
</div>
<div class="card-body">
<table class="table table-striped projects text-xs " id="appliedTenders">
<thead>
<tr>
<!--th style="width: 1%">
<input type="checkbox" name="alltenderIds[]"   id="checkAll">
 </th-->

<th >
Tender Details
</th>
<th>
Zone
</th>
<th>Applied At</th>

<th >
Status
</th>
<th>Tender Opening Date</th>
<th>
Last Date for submission
</th>
<th>Actions</th> 
</tr>
</thead>
<tbody>
    
      <?php if($appliedTenders){ ?>
    
     <?php foreach($appliedTenders as $ti){ ?>
                                                           
                                                           
                                                               
    
<tr>
<!--td>
<input name="tenderIds[]" type="checkbox"  value="//=$ti->tender_initiation_id.'_'.$ti->tender_bid_type.'_'.$ti->tender_division.'_'.$ti->tender_district">
</td-->

<td>
     <?=$ti->tender_id?>&nbsp;<?=$ti->tender_initiation_id?><br>
                                                                        <?=$ti->tender_ref_number?><br>
                                                                    <?=$ti->tender_title?><br>
                                                                     Work Value : <?=formatBOQ($ti->tender_boq_amount);?> <br> (<?php echo getIndianCurrency($ti->tender_boq_amount); ?>)
 <br>
 
<?php if(!empty($ti->tender_bid_type) && is_numeric($ti->tender_bid_type)){ 
                      echo'<span class="badge badge-info btn-md">'. $db->query('select * from bid_type where bid_type_id='.$ti->tender_bid_type)->getRow()->bid_type; } ?></span><br>
                      <h6> <span class="badge badge-success btn-md">        <?php if(!empty($ti->work_type_main_cat_id) && is_numeric($ti->work_type_main_cat_id)){
                      echo $db->query('select * from work_type where work_type_id='.$ti->work_type_sub_cat_id)->getRow()->work_type_sub; } ?></span> </h6>
 
</td>
<td  >
  <?php if(!empty($ti->tender_division) && is_numeric($ti->tender_division)){
                      echo 'Division : ' .$db->query('select * from divisions where division_id='.$ti->tender_division)->getRow()->division_name; } ?><br>
                                                                        <?php if(!empty($ti->tender_district) && is_numeric($ti->tender_district)){
                      echo 'District : ' . $db->query('select * from districts where district_id='.$ti->tender_district)->getRow()->district_name; } ?><br>
</td>
<td data-sort="<?=strtotime($ti->submittedDetails->created_at);?>"><?=date('d F Y',strtotime($ti->submittedDetails->created_at));?> </td>

<td>Submitted</td>
<?php if($ti->tender_bid_type==2){ ?>
<?php $sortDate = strtotime($ti->tender_financial_bid_opening_date);?>
<?php }else{ ?>
<?php $sortDate = strtotime($ti->tender_opening_date);?>
<?php } ?>
<td data-sort="<?=$sortDate;?>"><?php if($ti->tender_bid_type==2){ ?>
<?=date('d F Y',strtotime($ti->tender_financial_bid_opening_date));?>
<?php }else{ ?>
<?=date('d F Y',strtotime($ti->tender_opening_date));?>
<?php } ?></td>
<td data-sort="<?=strtotime($ti->tender_last_date_submission);?>" class="project-state text-left">
       <?=date('d F Y',strtotime($ti->tender_last_date_submission));?><br>
      
 
</td>
 <td> <a class="btn bg-teal btn-block btn-sm text-sm proceedtopay" data-id="<?=$ti->tender_initiation_id;?>">View Payment Details</a></td>
 
</tr>
 
 
  <?php }}else{ ?>
 
 <tr><td colspan="7">No Tenders Applied.</td></tr>
 
 <?php } ?>

</tbody>
</table>
</div>

</div> <!--card ends-->
<br> 
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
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





 

 

    