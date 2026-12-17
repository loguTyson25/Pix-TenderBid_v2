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
          <div class="col-sm-4">
            <h1 class="m-0">Edit user </h1>
          </div><!-- /.col -->
            <div class="col-sm-4">
            
          </div>
          <div class="col-sm-2">
          
          </div>
          <div class="col-sm-2">
          <a href="/userManagement" class="btn btn-success btn-block btn-sm"> 
 Users List</a>
          </div>
          <?php //pr($users);?>
         
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
 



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
<?php if (session()->has('errors')) : ?>
    <div class="alert alert-warning mt-3 alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>

        <h6 class="alert-heading">Validation Errors</h6>
        <?php foreach(session('errors') as $se): ?>
        <p><?=$se?></p>
        <?php endforeach; ?>
    </div>
<?php endif ?>
          <div class="col-12">
         <div class="card card-primary">
<div class="card-header">
<h3 class="card-title">User Details</h3>
</div>


<form action="<?= site_url('attemptupdate'); ?>" id="userRegister" method="POST" accept-charset="UTF-8" >
<div class="card-body">
<div class="col-md-6 col-xs-12">
    <?php
  //  pr($userDetails);
    $u = $userDetails[0]
    ?>
    <div class="form-group">
    <input type="hidden" name="userid" readonly id="userid" value="<?= $u->userid; ?>">
    <label for="username">Username</label>
<input type="text" name="username" class="form-control" id="username" readonly placeholder="Enter username" required value="<?= $u->username; ?>">
</div>
<div class="form-group">
<label for="emailaddress">Email address</label>
<input type="email" name="emailaddress" class="form-control" id="emailaddress" placeholder="Enter email" required  value="<?= $u->useremail; ?>">
</div>
 
 
<div class="form-group">
<label for="mobile">Mobile</label>
<input type="number" name="mobile" minlength="10" maxlength="10" class="form-control" id="mobile" placeholder="Mobile number" required value="<?= $u->usermobile; ?>" >
</div>
<div class="form-group">
<label for="user_type">User Type</label>
<select name="user_type" id="user_type" class="form-control">
    <option value="">--Select user Type--</option>
<?php foreach($userTypes as $utype){
    if($utype->user_type_id==$u->usertype) {$sel1 = 'selected';}else{ $sel1 = '';}
    ?>
    <option <?=$sel1;?> value="<?=$utype->user_type_id;?>"><?=$utype->user_type;?></option>
<?php } ?>
</select>
</div>
<div class="form-group">
<label for="divisions">Division</label>
  <?php //=populateDropdown('divisions','division_id','division_name');?>
   <select multiple class="form-control" name="divisions[]" id="divisions" required>
                                                            
                                                          
                                                             
                               <?php $sel = explode(",",$u->divisionAccess);  foreach($divisions as $d1) { ?>
                                     
                            <option <?php if(in_array($d1->division_id, $sel)){?> selected<?php } ?> value="<?=$d1->division_id?>"><?=$d1->division_name ?></option>
                               <?php } ?>
                                                        </select>
</div>

<div class="form-group">
                                                        <label>Status</label>
                                                        
                                                         <select name="userstatus" id="userstatus" class="form-control">
                                                        
                                                        <option value="1" <?php if($u->userstatus==1){ ?>Selected<?php } ?>>Active</option>
                                                        <option value="0" <?php if($u->userstatus==0){ ?>Selected<?php } ?>>Inactive</option>
                                                        </select>
                                                    </div>

 
</div>

<div class="card-footer">
<button name="registerButton" class="btn btn-primary shadow-2 mb-4">Update</button>
</div>
</form>
         </div>
</div>
            <!-- /.card -->
          </div>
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






 

 

    