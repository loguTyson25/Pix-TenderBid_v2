 <!--sidebar-->
 <?php echo view('common/sidebar'); 
  
  $db = db_connect();
  
 
 ?>
 


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper" style="background-color:#FFFFFF !important;">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4">
            <h1 class="m-0">contactor block</h1>
          </div><!-- /.col -->
                    <div class="col-sm-4">
             
          </div><!-- /.col -->
           <div class="col-sm-2 d-none">
              <a href="uploadContractors" class="btn btn-primary btn-block btn-sm"><i class="fa fa-upload" aria-hidden="true"></i> Upload Contractors</a>
          </div><!-- /.col -->
          
          <div class="col-sm-4">
            <!--ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol-->
            <?php if($this->session->login_type == 1) { ?>
            <a href="contractors/create" class="btn btn-primary btn-block btn-sm d-none"><i class="fa fa-plus" aria-hidden="true"></i>
 Add new Contractor</a>
 <?php } ?>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
<div class="col-lg-6 col-6 text-center d-none">

<div class="small-box bg-primary">
<div class="inner">
<h3><span class="count"><?=$totalContractorsCount?></span></h3>
<p>Total</p>
</div>
<div class="icon">
<i class="fas fa-users"></i>
</div>
 
</div>
</div>

<div class="col-lg-6 col-6 text-center d-none">

<div class="small-box bg-success">
<div class="inner">
<h3><span class="count"><?=$approvedContractorsCount?><sup style="font-size: 20px"></sup></span></h3>
<p>Approved</p>
</div>
<div class="icon">
<i class="fa fa-ban" aria-hidden="true"></i>
</i>
</div>
 
</div>
</div>

 

<!--div class="col-lg-3 col-6">

<div class="small-box bg-danger">
<div class="inner">
<h3>65</h3>
<p>Unique Visitors</p>
</div>
<div class="icon">
<i class="ion ion-pie-graph"></i>
</div>
<a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
</div>
</div-->
<div class="col-lg-4 col-4 text-center d-none">

<div class="small-box bg-info">
<div class="inner">
<h3><span class="count"><?=$WaitingforApprovalContractorsCount?></span></h3>
<p>Awaiting For Approval</p>
</div>
<div class="icon">
<i class="fas fa-users"></i>
</div>
 
</div>
</div>

<div class="col-lg-4 col-4 text-center d-none">

<div class="small-box bg-warning">
<div class="inner">
<h3><span class="count"><?=$threemntContractorsCount?><sup style="font-size: 20px"></sup></span></h3>
<p>Next 3 Month Renval</p>
</div>
<div class="icon">
<i class="fa fa-ban" aria-hidden="true"></i>
</i>
</div>
 
</div>
</div>
<div class="col-lg-4 col-4 text-center d-none">

<div class="small-box bg-warning">
<div class="inner">
<h3><span class="count"><?=$sixmntContractorsCount?><sup style="font-size: 20px"></sup></span></h3>
<p>Next 6 Month Reneval</p>
</div>
<div class="icon">
<i class="fa fa-ban" aria-hidden="true"></i>
</i>
</div>
 
</div>
</div>
<div class="col-lg-6 col-6 text-center">

<div class="small-box bg-danger">
<div class="inner">
<h3><span class="count"><?=$inactiveContractorsCount?><sup style="font-size: 20px"></sup></span></h3>
<p>Blocked</p>
</div>
<div class="icon">
<i class="fa fa-ban" aria-hidden="true"></i>
</i>
</div>
 
</div>
</div>
<div class="col-lg-6 col-6 text-center d-none">

<div class="small-box bg-dark">
<div class="inner">
<h3><span class="count"><?=$inactiveContractorsCount?><sup style="font-size: 20px"></sup></span></h3>
<p>Terminated</p>
</div>
<div class="icon">
<i class="fa fa-ban" aria-hidden="true"></i>
</i>
</div>
 
</div>
</div>
</div>
        <div class="row">
             <?php 
 $session = session();
// Display Response
if($session->has('message')){
?>
   <div class="alert <?= $session->getFlashdata('alert-class') ?>">
     <?= $session->getFlashdata('message') ?>
   </div>
<?php
}
?>
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">List of registered contractors</h3>

                <!--div class="card-tools">
                  <div class="input-group input-group-sm" style="width: 150px;">
                    <input type="text" name="table_search" class="form-control float-right" placeholder="Search">

                    <div class="input-group-append">
                      <button type="submit" class="btn btn-default">
                        <i class="fas fa-search"></i>
                      </button>
                    </div>
                  </div>
                </div-->
              </div>
              <!-- /.card-header -->
              <!--List of Fields to show under list of registered contractors below 
              Dashboard 1. Contractor Reg. No, 2. Community, 3. Caste, 4.Company Name, 
              5.Division, 6. District, 7.Class, 8.Category, 9.Mobile number, 10.Status-->
              <!--div class="card-body dataTables_wrapper dt-bootstrap4" id="example4_wrapper"-->
              <div class="card-body">
                  
                <table class="table table-head-fixed text-nowrap text-xs hover" id="contractorHome">
                     
                  <thead>
                    <tr>
                      <th>Contractor Reg. No</th>
                      <!--th>Community / Caste</th-->
                      <th>Company Name</th>
                      <th>Division</th>
                      <th>District</th>
                      <th>Category / Class</th>
                      <th>Mobile</th>
                      <th>Status</th>
                      <th>Created</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                      <?php 
                     
 
                      foreach($contractors as $con) {
                        
                      ?>
                    <tr>
                      <td><?=$con['contractor_number'];?></td>
                      
                       <!--td><?php //if(!empty($con['contractor_community']) && is_numeric($con['contractor_community'])){
                     // echo $db->query('select * from community where community_id='.$con['contractor_community'])->getRow()->community_name; } ?> / <?php //if(!empty($con['contractor_caste']) && is_numeric($con['contractor_caste'])){
                    //  echo $db->query('select * from caste where caste_id='.$con['contractor_caste'])->getRow()->caste_name; } ?></td-->
                      
                      
                      
                      <td><?=$con['contractor_companyname'];?></td>
                      <td><?php if(!empty($con['contractor_division']) && is_numeric($con['contractor_division'])){
                      echo lookupName('divisions','division_id','division_name',$con['contractor_division']); } ?></td>
                      
                       <td><?php if(!empty($con['contractor_district']) && is_numeric($con['contractor_district'])){
                      echo lookupName('districts','district_id','district_name',$con['contractor_district']); } ?></td>
                      
                       <td><?php if(!empty($con['contractor_category']) && is_numeric($con['contractor_category'])){
                      echo lookupName('contractor_category','category_id','category_name',$con['contractor_category']); } ?> / <?php if(!empty($con['contractor_class']) && is_numeric($con['contractor_class'])){
                      echo lookupName('contractor_class','class_id','class_name',$con['contractor_class']); } ?>  </td>
                      
                   
                       
                       
                      <td><?=$con['contractor_mobile'];?></td>
                      
                      <td><?php if($con['contractor_status']==1){echo 'Active';}else{echo 'Inactive';};
                      ?></td>
                        <td data-sort="<?=strtotime($con['contractor_created_at']);?>"><?=date('d F Y',strtotime($con['contractor_created_at']));?></td>
                      <td><a href="<?=site_url();?>contractorView/<?=$con['contractor_id'];?>"><i class="fas fa-eye" aria-hidden="true"></i></a>  <?php if($this->session->login_type == 1) { ?>&nbsp<a href="<?=site_url();?>contractors/edit/<?=$con['contractor_id'];?>"><i class="fas fa-edit" aria-hidden="true"></i></a><?php } ?>&nbsp 
                      
</a></td>
                    </tr>
                   <?php } ?>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div> 
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
 






 

 

    