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
          <h1 class="m-0">Tender Contracts Applied</h1>
          </div><!-- /.col -->
              
            
           
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

  
    <!-- Main content -->
    <section class="content">
        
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

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tender Contracts Applied</h3>
        
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
            <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <form action="FiltercontroctorApply" method="post" id="tendercontractorsFilter">
                            <div class="col-md-4" >
                                <label>Tender Reference</label>
                                    <?=populateDropdownAnalytics('tender_initiation','tender_initiation_id','tender_ref_number',"","",$_GET['tender_initiation']);?>
                            </div>
                            <div class="col-md-2" >
                                  <label>Tender Created From</label>
                                    <input type="date"   name="dateFrom" class="form-control" id="dateFrom" value="<?=$_GET['dateFrom'];?>">
                            </div> 
                            <div class="col-md-2" >
                                   <label>Tender Created To</label>
                                <input type="date"    name="dateTo" class="form-control"   id="dateTo" value="<?=$_GET['dateTo'];?>">
                            </div> 
                            <div class="col-md-2" >
                                <button type="submit" class="btn btn-info btn-block" name="filterContractors">Filter</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>    
                
    <div class="row">  
     
        <div class="card-body dataTables_wrapper dt-bootstrap4" id="example6_wrapper">
 
            <table class="table table-head-fixed text-nowrap text-xs hover" id="publishedTenders">
                  <thead>
                    <tr>
                     <th>Tender Reference #</th>
                      <th>Work Value</th>
                      <th>Published on</th>
                      <th>Tender Division</th>
                      <th>Tender District</th>
                      <th>Contractor Reg. No</th>
                      <th>Contractor Name</th>
                      <th>Company Name</th>
                      <th>Division</th>
                      <th>District</th>
                      <th>Category / Class</th>
                      <th>Mobile</th>
                     
                      
                    </tr>
                  </thead>
                <tbody>
                    <?php 
                    foreach($tender_initiation as $ti){ ?>
                                <tr>
                                    <td><?=$ti->tref_number?></td>
                                    <td><?=$ti->work_value ?> </td>
                                    <td><?=$ti->published_on ?> </td>
                                    <td><?=$ti->tender_division ?></td>
                                    <td><?=$ti->tender_district ?></td>
                                    <td><?=$ti->con_number?></td>
                                    <td><?=$ti->con_name?></td>
                                    <td><?=$ti->con_com_name ?></td>
                                    <td><?=$ti->con_division ?></td>
                                    <td><?=$ti->con_district ?></td>
                                    <td><?=$ti->cat_name ?> / <?=$ti->class_name ?></td>
                                    <td><?=$ti->con_mobile ?></td>
                                </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
     
    </div>

</div> <!--card ends-->
 </div>        
    </section>
    <!-- /.content -->
</div>
<!-- ./wrapper -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery-ui/jquery-ui.min.js"></script>
