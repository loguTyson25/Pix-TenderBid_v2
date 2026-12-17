 <!--sidebar-->
 <?php echo view('common/sidebar');
  $db = db_connect();
 ?>
  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      
      <?php 
if (session()->has('message')): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert"
       style="background-color: #2e7d32; color: white; border-color: #27632a;">
    <?= esc(session()->getFlashdata('message')) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"
            style="filter: invert(1);"></button>
  </div>
<?php endif; ?>  

    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">List of Government Orders</h1>
          </div><!-- /.col -->
                     
          <div class="col-sm-2"></div>
          <div class="col-sm-2">
            <!--ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol-->
          
          </div>
          <div class="col-sm-2">
            <!--ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol-->
           
 <a href="tender/createGO" class="btn btn-success btn-block btn-sm"><i class="fa fa-plus" aria-hidden="true"></i>
 Create new GO</a>
          </div>

          
          
          <!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                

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
              <div class="card-body dataTables_wrapper dt-bootstrap4" id="example2_wrapper" >
                <div class="table-responsive">
                <table class="table text-xs" id="listGo">
                  <thead>
                    <tr>
                        <th >Department</th>
                      <th>GO Details</th>
                    
                      <th>GO Date </th>
                      <th>GO Amount</th>
                       <th>Revised Amount</th>
                        <th>Final Amount</th>
                         <th>Amount Spent</th>
                         <th>Amount Pending</th>
                      <th>GO</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody style="text-align:center;">
                      <?php foreach($gorders as $go) {
                          // total_spent / tender_count come pre-aggregated from TendersController::governmentOrders()
                          $totalSpent = (float) $go['total_spent'];
                          $tenderCount = (int) $go['tender_count'];
                      $totalGOamt = $go['go_amount']+$go['go_revised_amount'];
                      ?>
                    <tr>
                        <td><?=$go['department_name'];?></td>
                      <td><?=$go['go_number'];?><br>
                      <?=$go['govt_order_name'];?></td>
                       
                      <td data-sort="<?=strtotime($go['go_date']);?>"><?=date('d M Y',strtotime($go['go_date']));?></td>
                      <td class="text-right"><?=formatBOQ($go['go_amount']);?></td>
                      <td class="text-right"><?php if($go['go_revised_amount']!=""){echo formatBOQ($go['go_revised_amount']);}else{ echo '0.00';}?></td>
                      <td class="text-right"><?=formatBOQ($totalGOamt);?></td>
                       <td class="text-right"><?=formatBOQ($totalSpent);?></td><!--Amount Spent-->
                        <td class="text-right"><?=formatBOQ(($totalGOamt-$totalSpent));?><br><?php if($totalSpent>$totalGOamt){ ?> <span class="badge badge-danger btn-sm" style="font-size:9px;"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
Exceeded</span><?php } ?></td><!--Amount pending-->
                      <td><a target="_blank" href="<?= base_url(); ?>/uploads/godocument/<?= $go['go_attachment'] ?>"><i class="fa fa-fw fa-file"></i></a></td>
                      
                      <td>
                          
                          <?php if($tenderCount): ?>
                           <a href="<?=base_url();?>/viewTendersByGO/<?=$go['govt_order_id'];?>"><span class="badge badge-success btn-lg" style="font-size:12px;">Tenders (<span class="text-white"><?=$tenderCount?></span>)</span></a>
                          <?php else: ?>
                          <a href="javascript:;"><span class="badge badge-warning btn-lg text-dark" style="font-size:12px;">No Tenders</span></a>
                          <?php endif; ?>
                          <br><br><a class="btn btn-info btn-xs" href="<?=base_url();?>/tender/editGO/<?=$go['govt_order_id'];?>"><i class="fas fa-edit" aria-hidden="true"></i>Edit GO</a>
                          <br><br><button class="btn btn-success btn-xs initiateTender" data-deptid="<?=$go['department_id'];?>" data-gid="<?=$go['govt_order_id'];?>"><i class="fa fa-plus"></i>&nbsp;Initiate Tender</button>  
                        </td>
                    </tr>
                   <?php } ?>
                  </tbody>
                </table>
                </div>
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
 <!--<script src="http://code.jquery.com/jquery-1.11.0.min.js"></script>-->
 <script src="<?php echo site_url(); ?>theme/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery-ui/jquery-ui.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<script type="text/javascript">

  $(document).ready(function(){
      $( ".initiateTender" ).click(function( event ) {
        //   alert();
        // $("#asd_demand_draft_div").show();
        var departmentID = $(this).data("deptid");
        var goID = $(this).data("gid");
        console.log(departmentID);
        console.log(goID);
        //return false;

        if(departmentID != '' && goID !="")
        {
            var postForm = { //Fetch form data
                'department_id'     : departmentID,
                'tender_govt_id' : goID
            };
            $.ajax({
                url:"<?php echo base_url('/initiateFromGO') ?>",
                method:"post",
                data : postForm,
                success:function(data1)
                {
                 // console.log(data1);
                 window.location.href = '<?php echo base_url('/tender/create') ?>';
                
                 }
            });
        }
         

     });
  });
  </script>




 

 

    