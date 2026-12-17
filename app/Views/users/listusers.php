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
            <h1 class="m-0">Users List</h1>
          </div><!-- /.col -->
            <div class="col-sm-4">
            
          </div>
          <div class="col-sm-2">
           
          </div>
          <div class="col-sm-2">
          <a href="/register" class="btn btn-primary btn-block btn-sm"><i class="fa fa-plus" aria-hidden="true"></i>
 Add new User</a>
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
<div class="col-lg-4 col-6">

<div class="small-box bg-info">
<div class="inner">
<h3><span class="count"><?=$total;?></span> </h3>
<p>Total Users</p>
</div>
<div class="icon">
<i class="ion ion-bag"></i>
</div>
 
</div>
</div>

<div class="col-lg-4 col-6">

<div class="small-box bg-success">
<div class="inner">
<h3><span class="count"> <?=$activeUsers1;?></span></h3>
<p>Active Users</p>
</div>
<div class="icon">
<i class="ion ion-stats-bars"></i>
</div>
 
</div>
</div>

<div class="col-lg-4 col-6">

<div class="small-box bg-warning">
<div class="inner">
<h3 class="text-white"><span class="count"> <?=$inactiveUsers1;?></span></h3>
<p >Inactive Users</p>
</div>
<div class="icon">
<i class="ion ion-person-add"></i>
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
                <h3 class="card-title">List of registered users</h3>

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
              <div class="card-body table-responsive">
                <table class="table table-head-fixed text-nowrap text-xs" id="usersList">
                  <thead>
                    <tr>
                    <?php if(isAdmin()){ ?>
                          <th>Actions</th>
                          <?php } ?>
                      <th>Username</th>
                      <th>UserType / Role</th>
                       <th style="width:50px !important">Access Level</th>
                      <th>Email</th>
                      
                      
                      <th>Created at</th>
                      <th>Created By</th>
                       
                     
                    </tr>
                  </thead>
                  <tbody>
                      <?php 
                     if($users){
 
                      foreach($users as $con) {
                        
                      ?>
                    <tr>
                    <?php if(isAdmin()){ ?>
                          <td><?php if($con["usertype"] !=5){ ?> <a href="/editUser/<?=base64_encode($con["userid"])?>" class="btn btn-info btn-xs"><i class="fas fa-pencil"></i></a><?php }else{ echo 'Contractor';} ?> </td>
                          <?php } ?>
                      <td><?=$con['username'];?>&nbsp<?php if($con['userstatus']==0){?><small class="badge badge-warning">Inactive</small> <?php } ?>
                      </td>
                        <td><?php if(!empty($con['usertype']) && is_numeric($con['usertype'])){
                            if($con['usertype']==1){
                                $ty = 'IT Admin';
                                
                            }elseif($con['usertype']==2){ 
                                $ty = 'HQ Admin';
                                
                            }elseif($con['usertype']==3){
                                $ty = 'Divisional Admin
';}elseif($con['usertype']==4){
                                    $ty = 'Executive Staff
';
                                    
                                }
                                else{$ty="Contractor";}
                                ;
                       echo $ty;
                        } ?></td>
                       <td data-sort="<?=$con['usertype']?>"><?php if(!empty($con['usertype']) && is_numeric($con['usertype'])){
                            if($con['usertype']==1){ $ty = 'Full Access';}elseif($con['usertype']==2){ $ty = 'All Tenders & Contractors Management';}elseif($con['usertype']==3){$ty = 'Divisional Tenders & Contractors Management';}elseif($con['usertype']==4){$ty = 'View Access only';}else{$ty="Contractor Activities";};
                       echo $ty;
                        }  ?></td>
                      <td><?=$con['useremail'];?></td>
                   
                   
                       <td data-sort="<?=strtotime($con['usercreated_at']);?>"><?=date('d F Y',strtotime($con['usercreated_at']));?></td>
                        <td ><?php if($con['usercreated_by']==1){ echo 'Admin'; }?></td>
                        
                      
                    </tr>
                   <?php }
                     }
                   ?>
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
   

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->






 

 

    