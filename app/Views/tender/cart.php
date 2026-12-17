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
          <div class="col-sm-5">
            <h1 class="m-0">Tender Works</h1>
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
              
<?php $cnt = 0; 
      $cnt1 = 0;
      if($tender_initiation){ ?>
 <button type="button" class="btn btn-block bg-gradient-success btn-lg" onclick="history.back()">Back to Tender Initiation</button><br><br>
<div class="card">
<div class="card-header">
<h3 class="card-title"><b> </b></h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
 
</div>
</div>
<div class="card-body p-0">
<table class="table table-striped projects text-sm">
<thead>
<tr>
 <th class="table-head">
                                                                       
                                                                        <input type="checkbox" name="alltenderIds[]"   id="checkAll">
                                                                    </th>
                                                                      <th>Tender Details</th>
                                                                        
                                                                    
                                                                    <th>Division/District</th>
                                                                      
                                                                      <th>Put to Tender</th>
                                                                       <th>Tender last date to Submit</th>
      <th>Tender Opening date</th>
      <th>Actions</th>
</tr>
</thead>
<tbody>
                    
                         
                       
                            
                             
                                               <form id="assignTenderstoContractors"  action="<?php echo site_url('assignTenderstoContractors'); ?>" method="post">
                                   
                                                                <?php foreach($tender_initiation as $ti){
                                                                 $cnt1++;
                                                                  $isPublished = $db->query("select * from contractors_tenders where tender_id=".$ti->tender_initiation_id)->getNumRows();
                                                                ?>
                                                                <tr>
                                                                    <td class="table-data"> 
                                                                        
   <?php
     $contra = isContractsAvailableForTender($ti->tender_initiation_id);
  
   if($isPublished){
    $cnt++; 
    ?>
   <i class="fa fa-check-circle" aria-hidden="true" title="Published"></i>

<?php }else{  
 if($contra['rows']){
?>
     <input name="tenderIds[]" type="checkbox"  value="<?=$ti->tender_initiation_id.'_'.$ti->tender_bid_type.'_'.$ti->tender_division.'_'.$ti->tender_district?>">
    <?php }else{
    echo 'No Contractors';
}
} ?>
                                                                    </td>
                                                                    
<?php //pr($ti);?>
                                                                       <td><?=$goInfo[0]['go_number']?>
                                                                       <br><?=$ti->tender_id?>
                                                                       <br><?=$ti->tender_ref_number?>
                                                                       <br><?=$ti->tender_title?>
                                                                       <br><?php if(!empty($ti->tender_bid_type) && is_numeric($ti->tender_bid_type)){
                      echo $db->query('select * from bid_type where bid_type_id='.$ti->tender_bid_type)->getRow()->bid_type; } ?>
                      <br><?php if(!empty($ti->work_type_main_cat_id) && is_numeric($ti->work_type_main_cat_id)){
                      echo  $db->query('select * from work_type where work_type_id='.$ti->work_type_sub_cat_id)->getRow()->work_type_sub; } ?>
                                                                     
                                           <!-- contractors avaialble for publish tenders-->
<?php if($contra['rows']){ ?>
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
    // Pr($contractorsList);die();
    foreach($contractorsList as $cl){
        if($cl->contractor_status ==1){
           echo $cl->contractor_name;
           echo '/';
           echo $cl->contractor_companyname;
           echo '<br>';
        }
       
    }
    
    ?>
    
    </div>
    </div>
    <?php } ?>                           
                                                                      
                                                                       </td>
                                                                       
                      
                                                                  
                                                                     <td><?php if(!empty($ti->tender_division) && is_numeric($ti->tender_division)){
                      echo $db->query('select * from divisions where division_id='.$ti->tender_division)->getRow()->division_name; } ?> / <?php if(!empty($ti->tender_district) && is_numeric($ti->tender_district)){
                      echo $db->query('select * from districts where district_id='.$ti->tender_district)->getRow()->district_name; } ?></td>
                                                                     
                                                                      <td><?=$ti->tender_boq_amount?><br>(<?php echo getIndianCurrency($ti->tender_boq_amount); ?>)</td>
                                                                        <td><?=date('d F Y',strtotime($ti->tender_last_date_submission));?></td>
                                                                        <td> <?php if($ti->tender_bid_type==1){
      $dt = $ti->tender_opening_date;
          
      }else{
       $dt = $ti->tender_financial_bid_opening_date;    
      }
      ?>
      <?=date('d F Y',strtotime($dt));?> </td>
      <td>
      <?php   if($isPublished){ ?>
   <a class="btn btn-success btn-xs" href="<?php echo base_url().'/tender/view/'.base64_encode($ti->tender_initiation_id);?>">Published</a>

<?php }else{  ?>  
          <a class="btn btn-info btn-xs" href="<?php echo base_url().'/tender/edit/'.base64_encode($ti->tender_initiation_id);?>">
<i class="fas fa-pencil-alt">
</i>
Edit
</a>
<?php } ?>
</td>

                                                                    
                                                                </tr>
                                                                <?php } ?>
                                                                 
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div><br><br>
                                               
                                                <br><br>
                                                <div class="col-12">
          <div class="col-12"> 
            <div id="otpmessage" class="text-green"></div>
            
           <?php  if($cnt!=$cnt1){ ?>
          <button type="submit" id="tendersPublish" name="submitForm" value="submitForm" class="btn btn-success btn-lg btn-block">Submit (Publish)</button></div></div><br><br>
          <?php }else{ ?>
           <button type="submit" class="btn btn-lg btn-block btn-secondary disabled">No Tenders available to Publish</button></div></div><br><br>
          <?php } ?>      
                                                <!--input type="submit" class="btn btn-success" name="publish" value="Submit (Publish)"-->
                                    </div>
                                    </form>
                                
                            </div>
                          
                          
                                     
                    </div>
                             
                           
                        
                        <!--div class="form-group">
                            <div align="left">
                                <a href="revenue_form.php?rID=&amp;mode=Approve" class="btn btn-success">Submit (Publish)</a>
                            </div>
                        </div-->
                    
                </div>  <?php }else{ ?>
              <div class="col-lg-12 col-xs-12 mt-3">
                    
                    Your cart is Empty
                </div>
                <?php } ?>
            </div>
            <?php
 $session = session();
$sessData = $session->get($ses_data); 
?>
<input type="hidden" name="otpType" id="otpType" value="admin_publish_tender">
<input type="hidden" name="userID" id="userID" value="<?=$sessData['id'];?>">
<input type="hidden" name="userEmail" id="userEmail" value="<?=$sessData['email'];?>">
<input type="hidden" name="DLTTemplateId" id="DLTTemplateId" value="1107168111685942519">

            <div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="confirmModalLabel1">Tender Verification</h5>
            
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
    </section>
    <!-- /.content -->
 </div>
  <!-- /.content-wrapper -->
   </div>
 </div>
</div>
<!-- ./wrapper -->