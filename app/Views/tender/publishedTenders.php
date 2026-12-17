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
                    <h1 class="m-0">Published Tenders</h1>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <!--Toaster-->
        <?php if (session()->has('message')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert"
                 style="background-color: #2e7d32; color: white; border-color: #27632a;">
                <?= esc(session()->getFlashdata('message')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"
                        style="filter: invert(1);"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Published Tenders List</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>

            <div class="row">  
                <div class="card-body dataTables_wrapper dt-bootstrap4" id="example6_wrapper">
                    <div class="table-responsive">
                        <table class="table table-head-fixed text-nowrap text-xs hover" id="publishedTenders" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Tender Reference #</th>
                                    <th>Scheme Name</th>
                                    <th>Package</th>
                                    <th>Work Value</th>
                                    <th>Published on</th>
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
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div> <!--card ends-->
    </section>
    <!-- /.content -->
</div>

<style>
    .dataTables_processing {
        position: absolute;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%);
        background: rgba(255, 255, 255, 0.95) !important;
        border: 1px solid #dee2e6 !important;
        border-radius: 6px !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
        padding: 12px 24px !important;
        font-weight: 600 !important;
        color: #007bff !important;
        z-index: 1050 !important;
    }
    .dt-buttons {
        margin-bottom: 8px;
    }
    .dataTables_length {
        display: inline-block;
        margin-right: 15px;
    }
</style>

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    if ($.fn.DataTable.isDataTable('#publishedTenders')) {
        $('#publishedTenders').DataTable().destroy();
    }

    $('#publishedTenders').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "<?= base_url('getPublishedTenders') ?>",
            type: "GET",
            dataType: "json",
            error: function (xhr, error, thrown) {
                console.error("DataTable Ajax error:", xhr.responseText);
                if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Data Load Failed',
                        text: 'Unable to load published tenders data from server (HTTP ' + xhr.status + '). Please ensure the latest controller routes are deployed on the server.',
                        confirmButtonColor: '#d33'
                    });
                }
            }
        },
        columns: [
            { data: 'tender_ref_number', defaultContent: '-' },
            { data: 'SchemeName', defaultContent: '-' },
            { data: 'gopackageno', defaultContent: '-' },
            { data: 'work_value', defaultContent: '-' },
            { data: 'published_on', defaultContent: '-' },
            { data: 'contractor_number', defaultContent: '-' },
            { data: 'contractor_name', defaultContent: '-' },
            { data: 'contractor_companyname', defaultContent: '-' },
            { data: 'division_name', defaultContent: '-' },
            { data: 'district_name', defaultContent: '-' },
            {
                data: null,
                render: function (data, type, row) {
                    return (row.category_name || '') + ' / ' + (row.class_name || '');
                }
            },
            { data: 'contractor_mobile', defaultContent: '-' }
        ],
        dom: 'Blfrtip',
        buttons: ['excel'],
        lengthMenu: [
            [25, 50, 100, 500],
            [25, 50, 100, 500]
        ],
        pageLength: 25,
        order: [[4, 'desc']], // Order by 'published_on' column
        responsive: true,
        autoWidth: false
    });
});
</script>
