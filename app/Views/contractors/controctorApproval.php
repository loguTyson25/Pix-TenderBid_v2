<!-- Sidebar -->
<?php echo view('common/sidebar'); 

$db = db_connect();
?> 

<style>
.activeinactive{
    max-width: 50% !important;
}
    
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" style="background-color:#FFFFFF !important;">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-4">
                    <h1 class="m-0"><?= $contractor_heading ?></h1>

                </div>
                <div class="col-sm-4"></div>
                <div class="col-sm-2 d-none">
                    <a href="uploadContractors" class="btn btn-primary btn-block btn-sm">
                        <i class="fa fa-upload" aria-hidden="true"></i> Upload Contractors
                    </a>
                </div>
                <div class="col-sm-4 d-none">
                    <?php if($this->session->login_type == 1) { ?>
                    <a href="contractors/create" class="btn btn-primary btn-block btn-sm d-none">
                        <i class="fa fa-plus" aria-hidden="true"></i> Add new Contractor
                    </a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
                <div class="row text-center">
            <!-- Total -->
            <div class="col">
                <div class="small-box total" style="background-color:#CB1DA6;">
                    <div class="inner">
                        <a href="javascript:void(0)" id="btnTotalContractors" style="text-decoration: none; color: #FFFF;">
                            <p>Total</p>
                            <h3><span class="count"><?=$contractorsTotalcount?></span></h3>
                        </a>
                    </div>
                    <!--<div class="icon">-->
                    <!--    <i class="fas fa-users" aria-hidden="true"></i>-->
                    <!--</div>-->
                    <div class="icon">
                        <i class="fas fa-angle-right" ></i>
                    </div>
                </div>
            </div>
            
            <div class="col activeinactive">
            <div class="row">
                <!-- Active Contractors Box -->
                <div class="col-lg-6 col-sm-12">
                    <div class="small-box working" style="background-color:#CB1DA6;">
                        <div class="inner">
                            <a href="javascript:void(0)" id="btnworkingContractors" style="text-decoration: none; color: #FFF;">
                                <p>Active</p>
                                <h3><span class="count"><?= htmlspecialchars($workingContractorsCount); ?></span></h3>
                            </a>
                        </div>
                        <div class="icon">
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            
                <!-- View Contractors Icon -->
                <div class="col-lg-6 col-sm-12 text-center align-self-center">
                    <a href="<?= site_url('ContractorsApproval?filter=unworking') ?>" style="text-decoration: none; Color: #ffffff;">
                    <div class="small-box unworking" style="background-color:#FF2F43;">
                        <div class="inner">
                            <a href="javascript:void(0)" id="btnunworkingContractors" style="text-decoration: none; color: #FFF;">
                                <p>Inactive</p>
                                <h3><span class="count"><?= htmlspecialchars($unworkingContractorsCount); ?></span></h3>
                            </a>
                        </div>
                        <div class="icon">
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                    </a>
                </div>
            </div>
        </div>
            
            
        
            <!-- Approved -->
            <div class="col">
                <div class="small-box approved bg-success">
                    <div class="inner">
                        <a href="javascript:void(0)" id="btnApprovedContractors" style="text-decoration: none; color: #ffffff;">
                            <p>Approved</p>
                            <h3><span class="count"><?=$activeContractorsCount?></span></h3>
                        </a>
                    </div>
                    <!--<div class="icon">-->
                    <!--    <i class="fa fa-check-circle" aria-hidden="true"></i>-->
                    <!--</div>-->
                    <div class="icon">
                        <i class="fas fa-angle-right" ></i>
                    </div>
                </div>
            </div>
        
            <!-- Awaiting Approval -->
            <div class="col">
                <div class="small-box active bg-info">
                    <div class="inner">
                        <a href="javascript:void(0)" id="btnActiveContractors" style="text-decoration: none; color: #ffffff;">
                            <p>Pending For Approval</p>
                            <h3><span class="count"><?=$WaitingforApprovalContractorsCount?></span></h3>
                        </a>
                    </div>
                    <!--<div class="icon"> -->
                    <!--    <i class="fas fa-users" aria-hidden="true"></i>-->
                    <!--</div>-->
                    <div class="icon">
                        <i class="fas fa-angle-right" ></i>
                    </div>
                </div>
            </div>
        
            <!-- Blocked -->

            <div class="col">
                <div class="small-box blocked" style="background-color:#FF2F43;">
                    <div class="inner">
                        <a href="javascript:void(0)" id="btnBlockedContractors" style="text-decoration: none; color: #D3D3D5;">
                            <p>Blocked</p>
                            <h3><span class="count"><?=$BlockedContractorsCount?></span></h3>
                        </a>
                    </div>
                    <!--<div class="icon">-->
                    <!--    <i class="fa fa-ban" aria-hidden="true"></i>-->
                    <!--</div>-->
                    <div class="icon">
                        <i class="fas fa-angle-right" ></i>
                    </div>
                </div>
            </div>

            <!-- Terminated -->
            <div class="col">
                <div class="small-box terminated bg-dark">
                    <div class="inner">
                        <a href="javascript:void(0)" id="btnTerminatedContractors" style="text-decoration: none; color: #ffffff;">
                            <p>Terminated</p>
                            <h3><span class="count"><?=$TerminateContractorsCount?></span></h3>
                        </a>
                    </div>
                    <!--<div class="icon">-->
                    <!--    <i class="fa fa-ban" aria-hidden="true"></i>-->
                    <!--</div>-->
                    <div class="icon">
                        <i class="fas fa-angle-right" ></i>
                    </div>
                </div>
            </div>
        
            <!-- Rejected -->
            <div class="col">
                <div class="small-box rejected" style="background-color:#FF2F43;">
                    <div class="inner">
                        <a href="javascript:void(0)" id="btnRejectedContractors" style="text-decoration: none; color: #D3D3D5;">
                            <p>Rejected</p>
                            <h3><span class="count"><?=$RejectedContractorsCount?></span></h3>
                        </a>
                    </div>
                    <!--<div class="icon">-->
                    <!--    <i class="fa fa-ban" aria-hidden="true"></i>-->
                    <!--</div>-->
                    <div class="icon">
                        <i class="fas fa-angle-right" ></i>
                    </div>
                </div>
            </div>
        </div>

            <!-- Contractor List -->
            <div class="row">
                <?php 
                $session = session();
                if($session->has('message')) { 
                ?>
                    <div class="alert <?= $session->getFlashdata('alert-class') ?>">
                        <?= $session->getFlashdata('message') ?>
                    </div>
                <?php } ?>
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                             <h3 id="ContentUpdate" class="card-title"><?= $contractor_heading ?></h3>
                        </div>
                        <div class="card-body">
                            <?php
                                $filter = $_GET['filter'] ;
                                // echo $filter;
                                // Map filter to label and DB column
                                $dateColumnMap = [
                                    'working'    => ['label' => 'Applied Date', 'field' => 'contractor_created_at'],
                                    'unworking'    => ['label' => 'Applied Date', 'field' => 'contractor_created_at'],
                                    'approved'    => ['label' => 'Approved Date', 'field' => 'approved_at'],
                                    'active'      => ['label' => 'Applied Date', 'field' => 'contractor_created_at'],
                                    'rejected'    => ['label' => 'Rejected Date', 'field' => 'rejected_at'],
                                    'terminated'  => ['label' => 'Terminated Date', 'field' => 'terminated_at'],
                                    'blocked'     => ['label' => 'Blocked Date', 'field' => 'blocked_at'],
                                ];
                                
                                // Fallback label and field
                                    $default = ['label' => 'Applied Date', 'field' => 'contractor_created_at'];
                                    
                                    // Get the corresponding mapping or fallback
                                    $filterMeta = $dateColumnMap[$filter] ?? $default;
                                     
                                    // Access label and field
                                    $label = $filterMeta['label'];
                                    $field = $filterMeta['field'];
                                    // echo "$label $field ";
                            
                            ?>

                            <table class="table table-head-fixed text-nowrap text-xs hover" id="contractorHome">
                                <thead>
                                    <tr>
                                        <th>Contractor Reg. No</th>
                                        <th>Company Name</th>
                                        <th>Division</th>
                                        <th>District</th>
                                        <th>Category / Class</th>
                                        <th>Mobile</th>
                                        <th>Status</th>
                                        <th>Valid To</th>
                                        <th><?=$label;?></th>
                                        <?php if($filter == 'rejected' || $filter == 'terminated' || $filter == 'blocked'  ){ ?>
                                        <th>Reason</th>
                                        
                                        <?php } ?>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    foreach($contractors as $con) { 
                                    ?>
                                    <tr>
                                        <td><?=$con['contractor_number'];?></td>
                                        <td><?=$con['contractor_companyname'];?></td>
                                        <td><?= esc(lookupName('divisions','division_id','division_name',$con['contractor_division'])) ?></td>
                                        <td><?= esc(lookupName('districts','district_id','district_name',$con['contractor_district'])) ?></td>
                                        <td><?= esc(lookupName('contractor_category','category_id','category_name',$con['contractor_category'])) ?> / <?= esc(lookupName('contractor_class','class_id','class_name',$con['contractor_class'])) ?></td>
                                        <td><?=$con['contractor_mobile'];?></td>
                                        <td><?=$con['contractor_status'] == 1 ? 'Active' : 'Inactive';?></td>
                                        <td><?= !empty($con['valid_to']) ? date('d F Y', strtotime($con['valid_to'])) : ''; ?></td>
                                        <td>
  <?= !empty($con[$field]) ? date('d F Y', strtotime($con[$field])) : ''; ?>
</td>
 <?php if($filter == 'rejected' || $filter == 'terminated' || $filter == 'blocked'  ){ ?>
                                        <td><?= mb_strimwidth($con['remarks'], 0, 20, '...'); ?></td>
                                        <?php } ?> 
                                        <td>
                                            <?php if($filter == 'rejected' || $filter == 'terminated' || $filter == 'blocked'){  ?>
                                            
                                                <a href="<?=site_url();?>contractors/approve/<?=$con['contractor_id'];?>" class="restore-link"><i class="fas fa-check"></i></a>
                                                
                                            <?php } ?>
                                            <a href="<?=site_url();?>contractors/approve/<?=$con['contractor_id'];?>" class="approve-link"><i class="fas fa-check"></i></a>
                                            <a href="<?=site_url();?>contractors/contractorsView/<?=$con['contractor_id'];?>"><i class="fas fa-eye"></i></a>
                                            <?php if($this->session->login_type == 1 ) { ?>
    &nbsp;<a href="<?=site_url('contractors/edit/'.$con['contractor_id']).'?filter='.$filter;?>">
        <i class="fas fa-edit"></i>
    </a>
<?php } ?>

                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div> 
        </div>
    </section>
</div>


<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterParam = new URLSearchParams(window.location.search).get('filter');

    const filterMap = {
        total: 'Total Contractors',
        approved: 'Approved Contractors',
        working: 'Active Contractors',
        unworking: 'Inactive Contractors',
        active: 'Pending For Approval',
        terminated: 'Terminated Contractors',
        blocked: 'Blocked Contractors',
        rejected: 'Rejected Contractors'
    };

    const updateBoxesByFilter = (filterType) => {
        // First reset all columns to their default state
        document.querySelectorAll('.col').forEach(col => {
            col.style.display = 'block';
            col.style.flex = '';
            col.style.width = '';
            col.style.maxWidth = '';
            col.style.margin = '';
            col.style.float = 'left';
        });
    
        // If specific filter is applied (not 'all')
        if (filterType && filterType !== 'all') {
            // Hide all columns first
            document.querySelectorAll('.col').forEach(col => {
                col.style.display = 'none';
            });
    
            // Show only the target column with compact styling
            const targetCol = document.querySelector(`.small-box.${filterType}`)?.closest('.col');
            if (targetCol) {
                targetCol.style.display = 'block';
                targetCol.style.maxWidth = '350px'; // Set maximum width
                targetCol.style.margin = '0';   // Center the single box
            }
        }
    
        // Update heading
        const heading = document.getElementById('ContentUpdate');
        if (heading) {
            heading.textContent = filterMap[filterType] || 'Total Contractors';
        }
    };

    // Apply initial filter
    if (filterParam && filterMap[filterParam]) {
        updateBoxesByFilter(filterParam);
    } else {
        updateBoxesByFilter('all'); // Show all by default
    }

    // Add click handlers
    const contractorClickHandler = (buttonId, filterType) => {
        const btn = document.getElementById(buttonId);
        if (btn) {
            btn.addEventListener('click', () => {
                window.location.href = '<?= site_url("ContractorsApproval") ?>?filter=' + filterType;
            });
        }
    };

    contractorClickHandler('btnTotalContractors', 'total');
    contractorClickHandler('btnApprovedContractors', 'approved');
    contractorClickHandler('btnworkingContractors', 'working');
    contractorClickHandler('btnunworkingContractors', 'unworking');
    contractorClickHandler('btnActiveContractors', 'active');
    contractorClickHandler('btnTerminatedContractors', 'terminated');
    contractorClickHandler('btnBlockedContractors', 'blocked');
    contractorClickHandler('btnRejectedContractors', 'rejected');
    
    const urlParams = new URLSearchParams(window.location.search);
    const filter = urlParams.get('filter');

    if (filter !== 'active') {
        $('.approve-link').hide(); // Hide edit links if not approved
    }
});
</script>
