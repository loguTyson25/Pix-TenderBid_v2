 <!--sidebar-->
 <?php echo view('common/sidebar'); 
 $db = db_connect();
 ?>
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
       
       <!--Toaster-->
        <?php 
if (session()->has('message')): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert"
       style="background-color: #2e7d32; color: white; border-color: #27632a;">
    <?= esc(session()->getFlashdata('message')) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"
            style="filter: invert(1);"></button>
  </div>
<?php endif; ?>


    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-5">
           
          </div><!-- /.col -->
                <?php
                $session = session();
                $sessData = $session->get(); 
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
        
     



<div class="col-sm-6">
<div class="card card-info">
<div class="card-header">
<h3 class="card-title">GO Details</h3>
</div>
<div class="card-body">
GO Number : <?=$goInfo[0]['go_number']?><br>
GO Date : <?=date('d F Y',strtotime($goInfo[0]['go_date']))?><br>
 GO Amount :<?=$goInfo[0]['go_amount'];?> (<?php echo getIndianCurrency($goInfo[0]['go_amount']); ?>)<br>
                    Revised Amount :<?php if($goInfo[0]['go_revised_amount']!=""){echo $goInfo[0]['go_revised_amount'];
                    echo '('.getIndianCurrency($goInfo[0]['go_revised_amount']).')';
                    }else{ echo '0.00';}?> <br>
                      Total Amount : <?=number_format($goInfo[0]['go_amount']+$goInfo[0]['go_revised_amount'],2,'.','');?> (<?php echo getIndianCurrency(number_format($goInfo[0]['go_amount']+$goInfo[0]['go_revised_amount'],2,'.','')); ?>)<br>
</div>
<div class="card-footer">

</div>
</div>
</div>


       <form id="assignTenderstoContractors"  action="<?php echo site_url('assignTenderstoContractors'); ?>" method="post">
            <div class="card">
<div class="card-header d-flex justify-content-between">
<h3 class="card-title">Tenders List</h3>
<div class="d-flex ms-auto">
<a class="btn btn-info btn-xs" href="<?=base_url();?>/tender/editGO/<?=$goInfo[0]['govt_order_id'];?>"><i class="fas fa-edit" aria-hidden="true"></i>BackGO</a>&nbsp&nbsp
<a href="<?=base_url();?>/viewTendersByGO/<?=$goInfo[0]['govt_order_id'];?>" class="btn btn-secondary btn-sm me-2">View All</a>  
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
 </div>
</div>
</div>
<div class="card-body">
<table class="table table-striped projects text-sm datatables" id="tendersListByGO">
<thead>
<tr>
<th style="width: 1%">
                                                                         <input type="checkbox" name="alltenderIds[]"   id="checkAll">
 </th>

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
    
      <?php $cnt = 0; 
      $cnt1 = 0;
      if($tender_initiation){ ?>
     
     <?php foreach($tender_initiation as $ti){ 
     $cnt1++;
      $isPublished = $db->query("select * from contractors_tenders where tender_id=".$ti->tender_initiation_id)->getNumRows();
     ?>
                                                           
                                                           
                                                               
    
<tr>
<td>
     <?php 
    $contra = isContractsAvailableForTender($ti->tender_initiation_id);
    
   
   
    if($isPublished){  
      $cnt++; ?>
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

<td>
     <b><?=$ti->gopackageNo?> </b> &nbsp; - <?=$ti->tender_ref_number?><br>
                                                                        <?=$ti->tender_id?><br>
                                                                   
                                                                     Work Value : <?=$ti->tender_boq_amount?> <br><?=getIndianCurrency($ti->tender_boq_amount);?>
 <br>
  <h6>
<?php if(!empty($ti->tender_bid_type) && is_numeric($ti->tender_bid_type)){ 
                      echo'<span class="badge badge-info btn-md">'. $db->query('select * from bid_type where bid_type_id='.$ti->tender_bid_type)->getRow()->bid_type; } ?></span><br>
                      <?php if(!empty($ti->work_type_main_cat_id) && is_numeric($ti->work_type_main_cat_id)){
                     // echo $db->query('select * from work_type where work_type_main_id='.$ti->work_type_main_cat_id)->getRow()->work_type_main; 
                     } ?>
               </h6>       
                       <h6>    <span class="badge badge-success btn-sm">        <?php if(!empty($ti->work_type_main_cat_id) && is_numeric($ti->work_type_main_cat_id)){
                      echo $db->query('select * from work_type where work_type_id='.$ti->work_type_sub_cat_id)->getRow()->work_type_sub; } ?></span> </h6>
 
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
    // print_r($contractorsList);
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
  <?php  if(empty($isPublished)){ ?>
<!--a class="btn btn-primary btn-xs" href="#">
<i class="fas fa-folder">
</i>
View
</a-->
<a class="btn btn-info btn-xs" href="<?php echo base_url().'/tender/edit/'.base64_encode($ti->tender_initiation_id);?>"><i class="fas fa-pencil-alt"></i>Edit</a>
<button type="button" class="btn btn-danger btn-xs deletebtn" data-id="<?= $ti->tender_initiation_id ?>" data-govermentid="<?= $ti->tender_govt_id ?>" data-package="<?= $ti->gopackageNo ?>" ><i class="fa fa-trash"></i>Delete</button>
<?php }else{ ?>
<h4><a class="btn btn-success btn-xs" href="<?php echo base_url().'/tender/view/'.base64_encode($ti->tender_initiation_id);?>">Published</a></h4>
<?php if(($sessData['email'] ?? '') == 'tahdcoedp@gmail.com'){
  ?>
  <a class="btn btn-info btn-xs" href="<?php echo base_url().'/tender/edit/'.base64_encode($ti->tender_initiation_id);?>">
        <i class="fas fa-pencil-alt">
        </i>
        Edit
        </a>
<?php
}
} ?>
 
</td>
</tr>
 
 
  <?php }} ?>
 
 
 
 

</tbody>
</table>
</div>

<input type="hidden" name="otpType" id="otpType" value="admin_publish_tender">
<input type="hidden" name="userID" id="userID" value="<?=$sessData['id'] ?? '';?>">
<input type="hidden" name="userEmail" id="userEmail" value="<?=$sessData['email'] ?? '';?>">
<input type="hidden" name="DLTTemplateId" id="DLTTemplateId" value="1107168111685942519">

</div> <!--card ends-->
<br> 
   <div class="col-12">
          <div class="col-12"> 
            <div id="otpmessage" class="text-green"></div>
            
           <?php  if($cnt!=$cnt1){ ?>
          <button type="submit" id="tendersPublish" name="submitForm" value="submitForm" class="btn btn-success btn-lg btn-block">Submit (Publish)</button></div></div><br><br>
          <?php }else{ ?>
           <button type="submit" class="btn btn-lg btn-block btn-secondary disabled">No Tenders available to Publish</button></div></div><br><br>
          <?php } ?>   
</form>
  
                     
 </div>  
 
          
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
<!-- ./wrapper -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!--Toaster-->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>


<script>
    $(document).ready(function(){
        $(document).on("click", ".deletebtn", function(){
            const id = $(this).data('id');
            const package = $(this).data('package');
            const govermentid = $(this).data('govermentid');
            const cleanedId = package.replace(/Package|\s/g, '');
            
            Swal.fire({
                title: 'Are you sure want to detete?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?php echo base_url().'/tender/delete'; ?>',
                        type: 'POST',
                        data: {
                            id:id,
                            package: cleanedId,
                            govt_id: govermentid,
                        },
                        success: function(response) {
                            Swal.fire({
    title: 'Deleted!',
    text: 'The record has been deleted.',
    icon: 'success',
    showConfirmButton: true
}).then((result) => {
    if (result.isConfirmed) {
        location.reload();
    }
});
                        },
                        error: function() {
                            Swal.fire('Error!', 'Something went wrong.', 'error');
                        }
                    });
                }
            });
        });
    });
</script>