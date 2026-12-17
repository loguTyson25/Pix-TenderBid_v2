 <!--sidebar-->
 <?php echo view('common/sidebar'); 
 $db = db_connect();
 ?>
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
          <h1 class="m-0">Dates Change - Tender Initiataion</h1>
          </div><!-- /.col -->
                <?php
                 // pr($tenderData);
               // pr($tenderData);
              //   pr($tender_initiation);
              
                ?>
            
           
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

  
    <!-- Main content -->
    <section class="content">
        
     


 

 
            <div class="card">
<div class="card-header">
<h3 class="card-title">Tenders List</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
 
</div>
</div>
<div class="card-body">
<table class="table table-striped projects text-sm" id="tendersDatechange">
<thead>
<tr>
 

<th >
Tender Details
</th>
<th>
Zone
</th>
<th >
Dates
</th>
<th >
    Actions
</th>
</tr>
</thead>
<tbody>
    
      <?php if($tender_initiation){ ?>
    
     <?php foreach($tender_initiation as $ti){ 
      $isPublished = $db->query("select * from contractors_tenders where tender_id=".$ti->tender_initiation_id)->getNumRows();
      $contra = isContractsAvailableForTender($ti->tender_initiation_id);
     ?>
                                                           
                                                           
                                                               
    
<tr>
 

<td>
     <?=$ti->tender_id?><br>
                                                                        <strong><?=$ti->tender_ref_number?></strong><br>
                                                                   
                                                                     Work value : <?=formatBOQ($ti->tender_boq_amount);?> <br><?=getIndianCurrency($ti->tender_boq_amount);?>
 <br>
<h6>
<?php if(!empty($ti->tender_bid_type) && is_numeric($ti->tender_bid_type)){ 
                      echo'<span class="badge badge-info btn-md">'. $db->query('select * from bid_type where bid_type_id='.$ti->tender_bid_type)->getRow()->bid_type; } ?></span><br>
                      <?php if(!empty($ti->work_type_main_cat_id) && is_numeric($ti->work_type_main_cat_id)){
                     // echo $db->query('select * from work_type where work_type_main_id='.$ti->work_type_main_cat_id)->getRow()->work_type_main; 
                     } ?>
</h6>
<h6>    <span class="badge badge-success btn-md">        <?php if(!empty($ti->work_type_main_cat_id) && is_numeric($ti->work_type_main_cat_id)){
                      echo $db->query('select * from work_type where work_type_id='.$ti->work_type_sub_cat_id)->getRow()->work_type_sub; } ?></span> </h6>
<!-- contractors avaialble for publish tenders-->
<?php if(!empty($contra['rows'])){ ?>
 <div class="card card-primary collapsed-card">
<div class="card-header">
<h6 class="card-title">Contractors</h6>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-plus"></i>
</button>
 
</div>
</div>
<div class="card-body text-cs">
    <?php 
    $contractorsList = $contra['results'];
    foreach($contractorsList as $cl){
       echo $cl->contractor_name;
       echo '/';
       echo $cl->contractor_companyname;
       echo '<br>';
    }
    
    ?>
    
    </div>
    </div>
    <?php } ?>
</td>
<td  >
  <?php if(!empty($ti->tender_division) && is_numeric($ti->tender_division)){
                      echo 'Division : ' .$db->query('select * from divisions where division_id='.$ti->tender_division)->getRow()->division_name; } ?><br>
                                                                        <?php if(!empty($ti->tender_district) && is_numeric($ti->tender_district)){
                      echo 'District : ' . $db->query('select * from districts where district_id='.$ti->tender_district)->getRow()->district_name; } ?><br>
</td>
<td class="project-state text-left">
      Last Date :<?=date('d F Y',strtotime($ti->tender_last_date_submission));?><br>
      Opening Date: <?php if($ti->tender_bid_type==1){
      $dt = $ti->tender_opening_date;
          
      }else{
       $dt = $ti->tender_financial_bid_opening_date;    
      }
      ?>
      <?=date('d F Y',strtotime($dt));?> 
 
</td>
<td class="project-actions text-left">
  <?php  if(!empty($isPublished)){ ?>
  <h6><span class="badge badge-success btn-md">PUBLISHED</span></h6>
  <?php } ?>
<!--a class="btn btn-primary btn-xs" href="#">
<i class="fas fa-folder">
</i>
View
</a-->
<a class="btn btn-info btn-xs" href="<?php echo base_url().'/tender/editDate/'.base64_encode($ti->tender_initiation_id);?>">
<i class="fas fa-pencil-alt">
</i>
Adjust Dates
</a>
 
</a>
 
</td>
</tr>
 
 
  <?php }} ?>
 
 
 
 

</tbody>
</table>
</div>

</div> <!--card ends-->
<br> 
  
  
                     
 </div>  
 
          
    </section>
    <!-- /.content -->

</div>
<!-- ./wrapper -->