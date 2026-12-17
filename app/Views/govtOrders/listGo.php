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
          <div class="col-sm-8">
            <h1 class="m-0">List of Government Orders</h1>
          </div><!-- /.col -->
                     
           
          
          <div class="col-sm-4">
            <!--ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol-->
            <a href="tender/createGO" class="btn btn-primary btn-block btn-sm"><i class="fa fa-plus" aria-hidden="true"></i>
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
                      
                    </tr>
                  </thead>
                  <tbody>
                      <?php foreach($gorders as $go) {
                          $totalSpent = 0;
                          $tenders = $db->query("Select * from  tender_initiation where tender_govt_id = ".$go['govt_order_id'])->getResult();
                          if($tenders)
                          {
                              
                              foreach($tenders as $gotenders){
                                 $totalSpent +=  $gotenders->tender_boq_amount;
                                  
                              }
                          }
                      $builder = $db->table('tender_initiation');
                      $tenderCount = $builder->select('tender_initiation_id')->where('tender_govt_id = ', $go['govt_order_id'])->countAllResults();
                      $totalGOamt = $go['go_amount']+$go['go_revised_amount'];
                      ?>
                    <tr>
                        <td><?=$go['department_name'];?></td>
                      <td><?=$go['go_number'];?><br>
                      <?=$go['govt_order_name'];?></td>
                       
                      <td data-sort="<?=strtotime($go['go_date']);?>"><?=date('d M Y',strtotime($go['go_date']));?></td>
                      <td class="text-right"><?=$go['go_amount'];?></td>
                      <td class="text-right"><?php if($go['go_revised_amount']!=""){echo $go['go_revised_amount'];}else{ echo '0.00';}?></td>
                      <td class="text-right"><?=number_format($totalGOamt,2,'.','');?></td>
                       <td class="text-right"><?=number_format($totalSpent,2,'.','');?></td><!--Amount Spent-->
                        <td class="text-right"><?=number_format(($totalGOamt-$totalSpent),2,'.','');?><?php if($totalSpent>$totalGOamt){ ?> <span class="badge badge-danger btn-sm" style="font-size:9px;"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
Exceeded</span><?php } ?></td><!--Amount pending-->
                      <td><a target="_blank" href="<?= base_url() ?>/uploads/godocument/<?= $go['go_attachment'] ?>"><i class="fa fa-fw fa-file"></i></a></td>
                      
                      <td>
                          
                          <?php if($tenderCount): ?>
                           <a href="<?=base_url();?>/viewTendersByGO/<?=$go['govt_order_id'];?>"><span class="badge badge-success btn-lg" style="font-size:12px;">Tenders (<span class="text-white"><?=$tenderCount?></span>)</span></a>
                          <?php else: ?>
                          <a href="javascript:;"><span class="badge badge-warning btn-lg" style="font-size:12px;">No Tenders</span></a>
                          <?php endif; ?>
                          <a href="<?=base_url();?>/tender/editGO/<?=$go['govt_order_id'];?>"><i class="fas fa-edit" aria-hidden="true"></i></a>
                          </td>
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
  
  <footer class="main-footer">
    <strong>Copyright &copy; <?=esc(cfg('footer.copyright_year'))?> <a href="#"><?=esc(cfg('brand.org_short'))?></a>.</strong>
    All rights reserved.
     
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->






 

 

    