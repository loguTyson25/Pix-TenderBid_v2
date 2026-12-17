 <!--sidebar-->
 <?php echo view('common/sidebar'); ?>
 
<?php //pr($eligibleTenders);
$db = db_connect();
?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4">
            <h1 class="m-0">Pre-Bid meeting details</h1>
          </div><!-- /.col -->
                    <div class="col-sm-4">
             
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
<h3 class="card-title"><b>Tenders List  <?php if($tender_initiation){ ?>( <?=count($tender_initiation);?>) <?php } ?></b></h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
 
</div>
</div>
<div class="card-body">
<table class="table table-striped projects text-sm" id="prebidMeetingdt">
<thead>
<tr>
 

<th >
Tender Details
</th>
<th>
Zone
</th>
<th >
Pre-Bid Meeting Date
</th>
<th >
Dates
</th>
  
</tr>
</thead>
<tbody>
    
      <?php if($tender_initiation){ ?>
    
     <?php foreach($tender_initiation as $ti){ ?>
                                                           
                                                           
                                                               
    
<tr>
 

<td>
     <?=$ti->tender_id?>&nbsp;<?=$ti->tender_initiation_id?><br>
                                                                        <?=$ti->tender_ref_number?><br>
                                                                    <?=$ti->tender_title?><br>
                                                                     Work Value: <?=formatBOQ($ti->tender_boq_amount);?><br>  (<?php echo getIndianCurrency($ti->tender_boq_amount); ?>)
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
<td class="project-state text-left" data-sort="<?=strtotime($ti->tender_pre_bid_meeting_date);?>">
     
 <h6><?=date('d F Y h:i A',strtotime($ti->tender_pre_bid_meeting_date));?> </h6>
  	 <a href="<?php echo $ti->tender_pre_bid_meeting_invite_link; ?>" target="_blank">Meeting link </a>	
</td>
<td class="project-state text-left" data-sort="<?=strtotime($ti->tender_last_date_submission);?>">
      Last Date for submission :<?=date('d F Y',strtotime($ti->tender_last_date_submission));?><br>
      Tender Opening Date: <?=date('d F Y',strtotime($ti->tender_opening_date));?> 
 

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
 






 

 

    