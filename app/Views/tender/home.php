 <!--sidebar-->
 <?php echo view('common/sidebar'); ?>
 


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4">
            <h1 class="m-0">Tenders</h1>
          </div><!-- /.col -->
                    <div class="col-sm-4">
             
          </div><!-- /.col -->
           <div class="col-sm-2">
             
          </div><!-- /.col -->
          
          <div class="col-sm-2">
            <!--ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol-->
            <a href="tender/create" class="btn btn-primary btn-block btn-sm"><i class="fa fa-plus" aria-hidden="true"></i>
 Initiate new tender</a>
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
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">List of Tenders</h3>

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
              <div class="card-body table-responsive p-0">
                <table class="table table-head-fixed text-nowrap">
                  <thead>
                    <tr>
                      <th>Tender Title</th>
                      <th>Tender Ref Number</th>
                      <th>Tender Id</th>
                      <th>BOQ Amount</th>
                      
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                      <?php foreach($tenders as $ten) {?>
                    <tr>
                      <td><?=$ten['tender_title'];?></td>
                      <td><?=$ten['tender_ref_number'];?></td>
                      <td><?=$ten['tender_id'];?></td>
                      <td><?=$ten['tender_boq_amount'];?></td>
                       
            
 <td><a href="<?=site_url();?>tender/edit/<?=$ten['tender_initiation_id'];?>"><i class="fas fa-edit" aria-hidden="true"></i></a>&nbsp  </td>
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






 

 

    