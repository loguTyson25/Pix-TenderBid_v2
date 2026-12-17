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
          <h1 class="m-0">Tender Contractors Apply </h1>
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
        <h3 class="card-title">Tender Contractors Apply</h3>
        
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
            <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>
 
    <div class="row">  
        <div class="card-body dataTables_wrapper dt-bootstrap4" id="example6_wrapper">
            <div class="table-responsive">
                <table class="table table-striped table-bordered dt-responsive nowrap" width="100%" cellspacing="0" id="publishedTendersnew">
                      <thead>
                        <tr>
                          <th>Tender Reference #</th>
                          <th>Scheme Name </th>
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
                    <tbody></tbody>
                </table>
            </div>
            <?php
            // Rows are handed to DataTables as data with deferred rendering: only the visible page is built in the browser
            // (4,000+ table rows made the page very slow). Search, the column filters and the Copy/CSV/Excel/PDF/Print exports
            // still work on ALL rows.
            $applyRows = [];
            if (is_iterable($tender_initiation)) {
                foreach ($tender_initiation as $ti) {
                    $applyRows[] = [$ti->tref_number, $ti->SchemeName, $ti->work_value, $ti->published_on, $ti->tender_division, $ti->tender_district, $ti->con_number, $ti->con_name, $ti->con_com_name, $ti->con_division, $ti->con_district, $ti->cat_name . ' / ' . $ti->class_name, $ti->con_mobile];
                }
            }
            ?>
            <script>var tenderApplyRows = <?= json_encode($applyRows, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE) ?>;</script>
        </div>
    </div>

</div> <!--card ends-->
 </div>        
    </section>
    <!-- /.content -->
</div>
<!-- ./wrapper -->
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

<script type="text/javascript">
  $(document).ready(function () {
    var table = $('#publishedTendersnew').DataTable({
        data: tenderApplyRows,
        deferRender: true,
        responsive: true,
        orderCellsTop: true,
        Sort: false,
        fixedHeader: false,
        dom: 'Blfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ],
        lengthMenu: [
            [25, 50, 100, 500, -1],
            [25, 50, 100, 500, "All"]
        ],
        pageLength: 25
    });
});
</script>
