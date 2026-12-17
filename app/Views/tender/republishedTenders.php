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
                    <h1 class="m-0">Reprocess Published Tender</h1>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <?php 
        $session = session();
        if ($session->has('message')): ?>
            <div class="alert <?= $session->getFlashdata('alert-class') ?? 'alert-success' ?>">
                <?= $session->getFlashdata('message') ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Reprocess Published Tender</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <button type="button" class="btn btn-primary" id="republishSelectedBtn">
                        <i class="fas fa-redo mr-1"></i> Republish Selected
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-head-fixed text-nowrap text-xs hover" id="republishedTendersTable" style="width: 100%;">
                        <thead>
                            <tr>
                                <th style="width: 80px;"><input type="checkbox" id="selectAll"> All</th>
                                <th>Tender ID</th>
                                <th>Tender Reference</th>
                                <th>Scheme Name</th>
                                <th>Work Value</th>
                                <th>Published on</th>
                                <th>Division</th>
                                <th>District</th>
                                <th>Tender Last Date Submission</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($tender_initiation)): ?>
                                <?php foreach ($tender_initiation as $ti): ?>
                                    <tr>
                                        <td><input type="checkbox" class="tenderCheckbox" name="tenderIds[]" value="<?= esc($ti->tender_initiation_id) ?>"></td>
                                        <td><?= esc($ti->tender_initiation_id) ?></td>
                                        <td><?= esc($ti->tender_ref_number) ?></td>
                                        <td><?= esc($ti->SchemeName) ?></td>
                                        <td><?= esc($ti->work_value) ?></td>
                                        <td><?= esc($ti->published_on) ?></td>
                                        <td><?= esc($ti->division_name) ?></td>
                                        <td><?= esc($ti->district_name) ?></td>
                                        <td><?= esc($ti->tender_last_date_submission) ?></td>
                                        <td>
                                            <button class="btn btn-success btn-xs republishBtn" data-id="<?= esc($ti->tender_initiation_id) ?>">
                                                <i class="fas fa-redo mr-1"></i> Republish
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <button type="button" class="btn btn-primary" id="republishSelectedBtnBottom">
                        <i class="fas fa-redo mr-1"></i> Republish Selected
                    </button>
                </div>
            </div>
        </div> <!--card ends-->
    </section>
    <!-- /.content -->
</div>

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    var table = $('#republishedTendersTable').DataTable({
        responsive: true,
        autoWidth: false,
        pageLength: 25,
        lengthMenu: [
            [25, 50, 100, 500, -1],
            [25, 50, 100, 500, "All"]
        ],
        order: [[1, 'desc']], // Sort by Tender ID descending
        columnDefs: [
            { orderable: false, targets: [0, 9] } // Disable sorting on checkbox & action columns
        ]
    });

    // Select/Deselect All Functionality (across all pages in DataTable)
    $('#selectAll').on('change', function() {
        var isChecked = this.checked;
        table.$('.tenderCheckbox').prop('checked', isChecked);
    });

    // Republish Selected Tenders function
    function republishSelected() {
        var selectedTenderIds = table.$('.tenderCheckbox:checked').map(function() {
            return $(this).val();
        }).get();

        if (selectedTenderIds.length === 0) {
            Swal.fire('No Selection', 'Please select at least one tender to republish.', 'warning');
            return;
        }

        Swal.fire({
            title: 'Republish Selected Tenders?',
            text: 'Are you sure you want to republish ' + selectedTenderIds.length + ' selected tender(s)?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: '<i class="fas fa-redo mr-1"></i> Yes, republish selected!'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Processing...',
                    text: 'Please wait while the tenders are being republished.',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: '<?= base_url('/reassignTenderstoContractors') ?>',
                    type: 'POST',
                    data: { tenderIds: selectedTenderIds },
                    dataType: 'json',
                    success: function(response) {
                        Swal.close();
                        Swal.fire(
                            'Republished!',
                            'Selected tenders have been republished successfully.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr, status, error) {
                        Swal.close();
                        Swal.fire(
                            'Error!',
                            'There was an error republishing the selected tenders.',
                            'error'
                        );
                    }
                });
            }
        });
    }

    $(document).on('click', '#republishSelectedBtn, #republishSelectedBtnBottom', republishSelected);

    // Single tender republish
    $(document).on('click', '.republishBtn', function() {
        var tenderId = $(this).data('id');

        Swal.fire({
            title: 'Republish Tender #' + tenderId + '?',
            text: "Do you want to reassign and republish this tender to eligible contractors?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: '<i class="fas fa-redo mr-1"></i> Yes, republish it!'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Processing...',
                    text: 'Please wait while the tender is being republished.',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: '<?= base_url('/singlereassignTenderstoContractors') ?>',
                    type: 'POST',
                    data: { tenderId: tenderId },
                    dataType: 'json',
                    success: function(response) {
                        Swal.close();
                        Swal.fire(
                            'Republished!',
                            'Tender has been republished successfully.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr, status, error) {
                        Swal.close();
                        Swal.fire(
                            'Error!',
                            'There was an error republishing the tender.',
                            'error'
                        );
                    }
                });
            }
        });
    });
});
</script>
