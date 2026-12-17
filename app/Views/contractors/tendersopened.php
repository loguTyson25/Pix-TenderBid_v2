 <!--sidebar-->
 <?php echo view('common/sidebar'); ?>
 
<?php //pr($appliedTenders); 
$db = db_connect();
?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4">
            <h1 class="m-0">Tenders Opened</h1>
          </div><!-- /.col -->
                    <div class="col-sm-4">
             
          </div><!-- /.col -->
           
         
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        
          <section class="content">
      <div class="col-lg-12 col-sm-6 col-12 text-sm" >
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
<h3 class="card-title"><b>Opened Tenders List  <?php if($awardedTenders){ ?>( <?=count($awardedTenders);?>) <?php } ?></b></h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
<button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
<i class="fas fa-times"></i>
</button>
</div>
</div>
<div class="card-body p-0">
<table class="table table-striped projects text-sm">
<thead>
<tr>
<th style="width: 1%">
<input type="checkbox" class="d-none" name="alltenderIds[]"   id="checkAll">
 </th>

<th >
Tender Details
</th>
<th>
Zone
</th>
<th>Eligibility</th>
<th >
Dates
</th>
 <th >
Status
</th>
</tr>
</thead>
<tbody>
    
      <?php if($awardedTenders){ ?>
    
     <?php foreach($awardedTenders as $ti){ ?>
                                                           
                                                           
                                                               
    
<tr>
<td>
<input name="tenderIds[]" type="checkbox" class="d-none"  value="<?=$ti->tender_initiation_id.'_'.$ti->tender_bid_type.'_'.$ti->tender_division.'_'.$ti->tender_district?>">
</td>

<td>
     <?=$ti->tender_id?><br>
                                                                        <?=$ti->tender_ref_number?><br><br>
                                                                    <?=$ti->tender_title?>
                                                                     Work value : <?=formatBOQ($ti->tender_boq_amount);?>  (<?php echo getIndianCurrency($ti->tender_boq_amount); ?>)
 
 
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
<td>
    <span class="badge badge-info">
                                            <?php  if(($ti->tender_bid_type==2) || ($ti->tender_bid_type==1 )){ ?>
                                            <?php echo 'Eligible'; }else { echo 'Not Eligible'; } ?>

                                        </span>
    <!--<span class="badge badge-warning">Pending</span>-->
    </td>
<td class="project-state text-left">
      Last Date for submission :<?=date('d F Y',strtotime($ti->tender_last_date_submission));?><br>
      Tender Opening Date: <?=date('d F Y',strtotime($ti->tender_opening_date));?> 
 
</td>
<td><?php if($ti->tender_opened[0]->tender_opened_status==1): ?>
   <h5><a href="/viewAndopenSessionContractor/<?=$ti->tender_initiation_id?>"><span class="badge badge-success btn-md">Opened</span></a></h5>
<?php else: ?>


  <span class="badge badge-warning btn-md"><h5>Not Opened</h5></span>
<?php endif ?></td>
 
</tr>
 
 
  <?php }}else{ ?>
 
 <tr><td colspan="5">No Tender(s) Opened.</td></tr>
 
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






 

 

    