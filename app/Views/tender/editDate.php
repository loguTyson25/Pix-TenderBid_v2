 <!--sidebar-->
 <?php echo view('common/sidebar');$db = db_connect(); ?>
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-8">
            <h1 class="m-0">Tender Initiation - Modify Tender Dates</h1>
          </div><!-- /.col -->
                <?php
                 // pr($tenderData);
               // pr($tenderData);
              //  pr($tender_initiation);
              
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
            <?php 
// Display Response
if(session()->has('message')){
?>
   <div class="alert <?= session()->getFlashdata('alert-class') ?>">
      <?= session()->getFlashdata('message'); ?>
   </div>
<?php
}
?>    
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
                                    <form name="tender" id="tenderdateEditForm" method="post" action="<?php echo site_url('tender/updateDates'); ?>" >
                                     
                             
                                                
                                      <input type="hidden" name="tenderBidType" value="<?=$tender_initiation->tender_bid_type?>">    
                   
           <input type="hidden" name="tenderID" value="<?=$tender_initiation->tender_initiation_id?>">
           
                                      <?php
                                      if($tender_initiation->tender_bid_type==1){
                                          $twDate = "d-none";
                                          $scDate = "";
                                      }else{
                                          $twDate = "";
                                          $scDate = "d-none";  
                                      }
                                      ?>
                                                     
                                                
                                                     
                                              
                         
                                                <div class="card">
 
<div class="card-body">
<table class="table table-striped projects text-sm">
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
Status
</th>
</tr>
</thead>
<tbody>
    
      <?php
      $db = db_connect();
      if($tender_initiation){ 
       
        ?>
    
     <?php $ti = $tender_initiation;
      $isPublished = $db->query("select * from contractors_tenders where tender_id=".$ti->tender_initiation_id)->getNumRows();
     ?>
                                                           
                                                           
                                                               
    
<tr>
 

<td>
     <?=$ti->tender_ref_number?> <br>
                                                                        <?=$ti->tender_id?><br>
                                                                    <?php //=$ti->tender_title?>
                                                                     Work value : <?=$ti->tender_boq_amount?> <br><?=getIndianCurrency($ti->tender_boq_amount);?>
 <br>
<h6>
<?php if(!empty($ti->tender_bid_type) && is_numeric($ti->tender_bid_type)){ 
                      echo'<span class="badge badge-info btn-md">'. $db->query('select * from bid_type where bid_type_id='.$ti->tender_bid_type)->getRow()->bid_type; } ?></span><br>
                    
</h6>
 <h6>    <span class="badge badge-success btn-md">        <?php if(!empty($ti->work_type_main_cat_id) && is_numeric($ti->work_type_main_cat_id)){
                      echo $db->query('select * from work_type where work_type_id='.$ti->work_type_sub_cat_id)->getRow()->work_type_sub; } ?></span> </h6>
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
    <h4>
  <?php  if(!empty($isPublished)){ ?>
  <span class="badge badge-success">PUBLISHED</span>
  <?php }else{ ?>
    <span class="badge badge-warning">NOT PUBLISHED</span>
  <?php } ?>
  </h4>
<!--a class="btn btn-primary btn-xs" href="#">
<i class="fas fa-folder">
</i>
View
</a-->
 
 
</a>
 
</td>
</tr>
 
 
  <?php } ?>
 
 
 
 

</tbody>
</table>
</div>

</div> <!--card ends-->

   <div class="card">
 <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
                                                    MODIFY TENDER DATES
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
         <input type="datetime-local" class="form-control" name="tender_announcement_date" id="tender_announcement_date" value="<?php echo formatDateMDYGO($tender_initiation->tender_announcement_date); ?>" required>
                                                </div>
                                                
                                                <div class="col-lg-6 mt-2">
                                                     
                                                     <label>Tender Period From<span class="text-red">*</span></label>
                                                    
                                                     <input required type="datetime-local" class="form-control" name="tender_available_from_date"  id="tender_available_from_date" value="<?php echo formatDateMDYGO($tender_initiation->tender_available_from_date); ?>">
                                                    
                                                 </div>
                                                
                                                    <div class="col-lg-6 mt-2">
                                                    <label>Tender Period To<span class="text-red">*</span></label>
                                                        <input type="datetime-local" class="form-control" name="tender_available_to_date" id="tender_available_to_date" value="<?php echo formatDateMDYGO($tender_initiation->tender_available_to_date); ?>" required>
                                                    </div>
                                                     <div class="col-lg-6 mt-2">
                                                    <label>Pre Bid Meeting Date <span class="text-red">*</span></label>
                                                        <input type="datetime-local" class="form-control" name="tender_pre_bid_meeting_date" id="tender_pre_bid_meeting_date" value="<?php echo formatDateMDYGO($tender_initiation->tender_pre_bid_meeting_date); ?>" required>
                                                    </div>
                                                    <div class="col-lg-6 mt-2">
                                                    <label>Pre Bid Meeting Invite Link  </label>
                                                        <input type="text" class="form-control" name="tender_pre_bid_meeting_invite_link" id="tender_pre_bid_meeting_invite_link" value="<?php echo $tender_initiation->tender_pre_bid_meeting_invite_link; ?>">
                                                    </div>
                                                    
                                                    <div class="col-lg-6 mt-2">
                                                    <label>Last Date For Submission <span class="text-red">*</span></label>
                                                        <input type="datetime-local" class="form-control" name="tender_last_date_submission" id="tender_last_date_submission" value="<?php echo formatDateMDYGO($tender_initiation->tender_last_date_submission); ?>" required>
                                                    </div>
                                                   
                                                <div class="col-lg-6 mt-2 <?=$scDate;?>" id="tender_opening_date_div">
                                                    <label>Opening date<span class="text-red">*</span></label>
                                                    <input type="datetime-local" class="form-control" name="tender_opening_date" id="tender_opening_date" value="<?php echo formatDateMDYGO($tender_initiation->tender_opening_date); ?>" required>
                                                </div>
                                                
                                                <div class="col-lg-6 mt-2" id="extension_date">
                                                    <label>Tender Extension Date</label>
                                                    <input type="datetime-local" class="form-control date-only" name="extension_date" id="extension_date" value="<?php echo formatDateMDYGO($tender_initiation->tender_last_date_submission); ?>">
                                                  </div>
                                                
                                                  <div class="col-lg-6 mt-2 <?=$twDate;?>" id="tender_financial_bid_opening_date_div" >
                                                    <label>Tender Technical & Financial Bid Opening date<span class="text-red">*</span></label>
                                                    <input type="datetime-local" class="form-control" name="tender_financial_bid_opening_date" id="tender_financial_bid_opening_date" value="<?php echo formatDateMDYGO($tender_initiation->tender_financial_bid_opening_date); ?>" required>
                                                </div>
                                                 
                                                 
                                                   <div class="col-lg-6 mt-2 <?=$twDate;?>" id="tender_technical_bid_opening_date_div" >
                                                    <label>Tender Technical & Financial Bid End date<span class="text-red">*</span></label>
                                                    <input type="datetime-local" class="form-control"  name="tender_financial_bid_end_date" id="tender_financial_bid_end_date" value="<?php echo formatDateMDYGO($tender_initiation->tender_financial_bid_end_date); ?>" required>
                                                </div>
                                                 
</div>   
  <!-- /.card-body -->
  
                                              
                                                        <div class="col-lg-6 col-xs-12 form-group"> 
                                                        <br>
                                                   
                                                    <button type="submit" id="tenderInitiateUpdate" class="btn btn-success btn-md" value="update" >UPDATE TENDER DATES</button>

                                                      </div>
                                                
                                              
                                             
</div>
<!-- /.card -->                                                      
    
                                                   
                                                    
                                        
    
  
                                            
                                                
                                                </div>
                                     <br>  <br>  <br>  <br>
                                    </form>
                  
                             
                           
                    
               
                
            </div>
    </section>
    <!-- /.content -->
 </div>
  <!-- /.content-wrapper -->
   </div>
 </div>
</div>
<!-- ./wrapper -->