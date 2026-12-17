 <!--sidebar-->
 <?php echo view('common/sidebar');
 
  $db = db_connect();
 $session = session();
 ?>
 
<?php  $contractor = $contractors;
?>


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4">
            <h1 class="m-0">Welcome, <?=ucfirst($contractor['contractor_name']);?></h1>
          </div><!-- /.col -->
            <div class="col-sm-6">


                   <?php
$today = date('Y-m-d');
$threeMonthsLater = date('Y-m-d', strtotime('+3 months'));
$sixMonthsLater = date('Y-m-d', strtotime('+6 months'));

if ($contractor['approved_status'] == 1) {

    echo '<h5 class="m-0" style="color:red;"><b>Please validate your documents and update your status promptly.</b></h5>';

} 



if ($contractor['blocked_status'] == 1) { 

    echo '<h5 class="m-0" style="color:red;"><b>Your account is currently blocked. Please contact the administrator for assistance.</b></h5>';

} 



if ($contractor['terminated_status'] == 1) { 

    echo '<h5 class="m-0" style="color:red;"><b>Your account has been terminated. Please contact the administrator for further assistance.</b></h5>';

} 



if ($contractor['rejected_status'] == 1) { 

    echo '<h5 class="m-0" style="color:red;"><b>Your account has been rejected. Please contact the administrator for clarification.</b></h5>';

} 



// Renewal warnings (only if approved)

if ($contractor['approved_status'] == 2 && !empty($contractor['valid_to'])) {

    $validTo = date('Y-m-d', strtotime($contractor['valid_to']));



    if ($validTo >= $today && $validTo <= $threeMonthsLater) {

        echo '<h5 class="m-0" style="color:red;"><b>Your contract will expire within the next 3 months. Please renew it to avoid service interruption.</b></h5>';

    } elseif ($validTo > $threeMonthsLater && $validTo <= $sixMonthsLater) {

        echo '<h5 class="m-0" style="color:orange;"><b>Your contract will expire within the next 6 months. Consider renewing it in advance to maintain uninterrupted access.</b></h5>';

    }

}
?>

 
            </div>
            <div class="col-sm-2">
            
          </div><!-- /.col -->
           
         
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
              <div class="row">
                  
                    <div class="col-lg-12 col-12 text-center py-2 d-flex justify-content-center align-items-center">
                        <a href="<?= base_url('/contractors/contractorsView/' . $contractor['contractor_id']); ?>" class="d-flex align-items-center gap-2 text-decoration-none">
                            <h3 class="m-0 pe-2"><?= ucfirst($contractor['contractor_number']); ?></h3>
                            <i class="fas fa-arrow-circle-right fa-lg"></i>
                        </a>
                    </div>
        
        
        <?php if ($contractor['blocked_status'] != 1 && $contractor['terminated_status'] != 1 && $contractor['rejected_status'] != 1): ?>          
<div class="col-lg-6 col-6 text-center">

<div class="small-box bg-info text-center">
<div class="inner">
<h3><span class="count"><?=$tendersAssigned; ?></span></h3>
<!--<h4><?=$contractor_ids; ?></h4>-->

<p>Tenders Eligible to Apply</p>
</div>
<div class="icon">
<i class="ion ion-bag"></i>
</div>
<a href="<?=base_url('/eligibletoApply')?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
</div>
</div>

<div class="col-lg-6 col-6 text-center">

<div class="small-box" style="background-color:#561435;color:#ffffff">
<div class="inner">
<h3><span class="count"><?=$tendersAssigned; ?></span></h3>
<p>Pre-Bid meeting</p>
</div>
<div class="icon">
<i class="ion ion-stats-bars"></i>
</div>
<a href="<?=base_url('/preBidmeeting')?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
</div>
</div>

<?php endif; ?>

<div class="col-lg-6 col-6 text-center">

<div class="small-box" style="background-color:#8c68cd;color:#FFFFFF">
<div class="inner">
<h3><span class="count"><?=count($tendersSubmitted1); ?></span></h3>
<p>Tenders Submitted</p>
</div>
<div class="icon">
<i class="ion ion-person-add"></i>
</div>
<a href="<?=base_url('/appliedTenders')?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
</div>
</div>

<div class="col-lg-6 col-6 text-center">

<div class="small-box bg-success">
<div class="inner">
<h3><span class="count"><?=$tendersAwarded; ?></span></h3>
<p>Tenders Awarded</p>
</div>
<div class="icon">
<i class="ion ion-pie-graph"></i>
</div>
<a href="<?=base_url('/awardedTenders')?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
</div>
</div>

</div>
<!--<h4><?=$tenArray; ?></h4>-->
          <div class="row">
              
              
              <div class="col-sm-4 d-none" >
<div class="card collapsed-card card-warning">
<div class="card-header">
<h3 class="card-title">Contractor Details</h3>
<div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i></button>
    </div>
</div>
<div class="card-body" style="display:none;">
      <div class="row">
  <div class="col-md-12 col-xs-12 form-group"  >
                                                    <label>Contractor Name </label>
                                                <?=$contractor['contractor_name']?>
                                                </div> 
                                                 <div class="col-md-12 col-xs-12 form-group"  >
                                                    <label>Contractor Gender </label>
                                               
                                                  <?=$contractor['gender'];?>
                                            
                                                </div> 
                                                <div class="col-md-12 col-xs-12 form-group">
                                                <label>Contractor Address </label>
                                                 <?=$contractor['contractor_address']?> 
                                                </div>  
                                                   <div class="col-md-12 col-xs-12 form-group">
                                                <label>Contractor Mobile </label>
                                                 <?=$contractor['contractor_mobile']?> 
                                                </div>                                                
                                             <div class="col-md-12 col-xs-12 form-group">
                                                    <label>Contractor Alternative Mobile </label>
                                                     <?=$contractor['contractor_alt_mobile']?> 
                                                </div>  
                                               <div class="col-md-12 col-xs-12 form-group">
                                               <label>Contractor Email </label>
                                                 <?=$contractor['contractor_email']?>
                                            </div>
                                              <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Contractor Community Cert No </label>
                                                        <?=$contractor['contractor_community_ctf_number']?> 
                                                    </div>
                                            <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Home District </label>
                                                          <?=$contractor['contractor_company_district'];?>
                                                    </div>
</div>
</div>
<div class="card-footer"> 
</div>
</div>
</div>
<div class="col-sm-4 d-none">
<div class="card collapsed-card card-info">
<div class="card-header">
<h3 class="card-title">General Details</h3>
<div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i></button>
    </div>
</div>
<div class="card-body" style="display:none;">
                                           <div class="row">
                                                        
                                                    <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Community</label>
                                                        <?=$contractor['community_name'];?>
                                                    </div>
                                                    
                                                     <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Caste</label>
                                                       <?=$contractor['caste_name'];?>
                                                    </div>
                                                    
                                                    <div class="col-md-12 col-xs-12 form-group" >
                                                        <label>Division </label>
                                                        
                                                        
                                                        <?=$contractor['division_name'];?>
                                                    
                                                    </div>
                                                    <div class="col-md-12 col-xs-12 form-group" >
                                                        <label>Contractor District </label>
                                                      
                                                     <?=$contractor['district_name'];?>
                                                      
                                                    </div>  
                                                    <div class="col-md-12 col-xs-12 form-group" >
                                                        <label>Category</label>
                                                          <?=$contractor['category_name'];?>
                                                    </div> 
                                                    <div class="col-md-12 col-xs-12 form-group" >
                                                        <label>Class </label>
                                                      <?=$contractor['class_name'];?>
                                                    </div> 
                                                    <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Status</label>
                                                        
                                                         
                                                        
                                                          <?php if($contractor['contractor_status']==1){  echo 'Active'; } else {echo 'Inactive';} ?> 
                                                         
                                                    </div>
                                                    <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Mode of Registration </label>
                                                        
                                                    <?=$contractor['contractor_registration_source']; ?>
                                                    </div>
                                                   
                                                     
                                                    
                                                
                                            
                                                                               
                                      
                                </div>
</div>
<div class="card-footer">
 </div>
</div>
</div>

<div class="col-sm-4 d-none">
<div class="card collapsed-card card-danger">
<div class="card-header" style="background-color:#ca6510;">
<h3 class="card-title">Contractor Company Details</h3>
<div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i></button>
    </div>
</div>

<div class="card-body" style="display:none;">
<div class="row">
                                                    
                                                    <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Company Name</label>
                                                        <?=$contractor['contractor_companyname']?> 
                                                    </div>
                                                     <div class="col-md-12 col-xs-12 form-group">
                                                        <label>
                                                            Partner's name 1
                                                        </label>
                                                         <?=$contractor['contractor_partnersname1']?>
                                                    </div>
                                                     <div class="col-md-12 col-xs-12 form-group">
                                                        <label>
                                                            Partner's name 2
                                                        </label>
                                                         <?=$contractor['contractor_partnersname2']?>
                                                    </div>
                                                    
                                                       <div class="col-md-12 col-xs-12 form-group">
                                                        <label>
                                                            Partner's name 3
                                                        </label>
                                                        <?=$contractor['contractor_partnersname3']?>
                                                    </div>
                                                    
                                                      <div class="col-md-12 col-xs-12 form-group">
                                                        <label>
                                                            Company Street name 1 
                                                        </label>
                                                         <?=$contractor['contractor_companystreet1']?>
                                                    </div>
                                                      <div class="col-md-12 col-xs-12 form-group">
                                                        <label>
                                                             Company Street name 2 
                                                        </label>
                                                        <?=$contractor['contractor_companystreet2']?>
                                                    </div>
                                                    <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Contractor Company City </label>
                                                         <?=$contractor['contractor_company_city']?>
                                                    </div>
                                                     <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Contractor Company Division </label>
                                                         <?=$contractor['contractor_company_division'];?>
                           
                                                    </div>
                                                    
                            
                             <div class="col-md-12 col-xs-12 form-group">
                                                        <label>State </label>
                                                         <?=$contractor['contractor_company_state']?>
                                                    </div>
                                                    <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Pincode </label>
                                                        <?=$contractor['contractor_company_pincode']?>
                                                    </div>
                                                      <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Company Mobile 1 </label>
                                                         <?=$contractor['contractor_company_mobile1']?>
                                                    </div>
                                                    <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Company Mobile 2 </label>
                                                         <?=$contractor['contractor_company_mobile2']?>
                                                    </div>
                                                    
                                                      <div class="col-md-12 col-xs-12 form-group">
                                               <label>Contractor Solvency </label>
                                                <?=$contractor['contractor_solvency']?>
                                            </div>
                                             <div class="col-md-12 col-xs-12 form-group" >
                                                        <label>Contractor company Reg No </label>
                                                        <?=$contractor['contractor_company_reg_no']?>
                                                    </div>
                                                    
                                                     
                                                    <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Company Date of Registration</label>
                                                        <?=$contractor['contractor_company_reg_date']?>
                                                        
                                                  </div>
                                             
                                            <div class="col-md-12 col-xs-12 form-group">
                                                 <label>Reg Number/Corporate Identification Number (CIN) </label>
                                                <?=$contractor['contractor_cin']?> 
                                            </div>
                                             <div class="col-md-12 col-xs-12 form-group">
                                                 <label>Tax Identification Number (TIN) </label>
                                                 <?=$contractor['contractor_tin']?> 
                                            </div>
                                            <div class="col-md-12 col-xs-12 form-group">
                                                <label>Permanent Account Number (PAN) </label>
                                                <?=$contractor['contractor_pan']?> 
                                            </div>
                                            <div class="col-md-12 col-xs-12 form-group">
                                              <label>Goods and Services Tax Identification Number (GSTIN) </label>
                                                 <?=$contractor['contractor_gstin']?> 
                                            </div>
                                                    
                                                 
                                                   
                            
                         
                    </div>
</div>
<div class="card-footer">
 
</div>
</div>
</div>
 
</div>
        <!-- Small boxes (Stat box) -->
        
    
           
 



</div>
      </div><!-- /.container-fluid -->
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






 

 

    