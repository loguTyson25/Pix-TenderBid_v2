<?php $this->session = session(); ?>
<!-- Main Sidebar Container -->
<!--aside class="main-sidebar sidebar-dark-primary elevation-4"-->
<?php  $contractor = $contractors ?? []; ?>
<?php
// Active menu item is decided from the current URL (page + ?filter=), so each menu entry highlights on its own page.
$__path = '/' . trim(urldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH)), '/');
$__filter = $_GET['filter'] ?? null;
$__is = function (string $href) use ($__path, $__filter): bool {
    $p = parse_url($href);
    $hp = '/' . trim($p['path'] ?? '', '/');
    if (strlen($__path) < strlen($hp) || substr_compare($__path, $hp, -strlen($hp), null, true) !== 0) {
        return false;
    }
    if (!empty($p['query'])) {
        parse_str($p['query'], $q);
        if (isset($q['filter'])) {
            return $__filter === $q['filter'];
        }
    }
    return true;
};
$__ctLinks = ['/Contractors', '/ContractorsApproval?filter=total', '/ContractorsApproval?filter=approved', '/ContractorsApproval?filter=active',
    '/ContractorsReneval?filter=threemonths', '/ContractorsReneval?filter=sixmonths', '/ContractorsApproval?filter=blocked',
    '/ContractorsApproval?filter=terminated', '/ContractorsApproval?filter=rejected', '/uploadContractors'];
$__ctAny = false;
foreach ($__ctLinks as $__l) { if ($__is($__l)) { $__ctAny = true; break; } }
// contractor detail pages (approve / view / edit / create) belong to the Contractors group too
if (!$__ctAny && preg_match('#/(contractors/(approve|edit|contractorsView|create)|contractorView)(/|$)#i', $__path)) { $__ctAny = true; }

$__baLinks = ['/governmentOrders', '/tender/create', '/tenderDatesChange', '/publishedTenders', '/RepublishedTenders', '/controctorApply', '/openTendersList', '/awardConfirmation'];
$__baAny = false;
foreach ($__baLinks as $__l) { if ($__is($__l)) { $__baAny = true; break; } }
if (!$__baAny && preg_match('#/(tender|governmentOrders|controctorApply|openTendersList|awardConfirmation)(/|$)#i', $__path)) { $__baAny = true; }

$__anLinks = ['/analyticsDashboard', '/goAnalytics', '/tenderAnalytics', '/contractorAnalytics'];
$__anAny = false;
foreach ($__anLinks as $__l) { if ($__is($__l)) { $__anAny = true; break; } }
?>
<style>
    .btn-excel {
        margin-left: 10px;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_processing,
    .dataTables_wrapper .dataTables_paginate {
        color: #333;
        margin-right: 10px;
    }
</style>
<aside class="main-sidebar sidebar-light-primary elevation-4 accent-primary">
    <!-- Brand Logo -->

    <center><img src="<?php echo base_url(); ?>/<?=esc(cfgImagePath('brand.logo'))?>" 
                 onerror="if(!this.dataset.triedPublic && this.src.indexOf('/public/') === -1){ this.dataset.triedPublic='1'; this.src=this.src.replace('/images/branding/', '/public/images/branding/'); } else if(!this.dataset.triedDefault){ this.dataset.triedDefault='1'; this.src='<?= esc(base_url('images/tipslogo.png')) ?>'; } else { this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'150\' height=\'60\' viewBox=\'0 0 150 60\'><rect width=\'100%\' height=\'100%\' fill=\'%23f8fafc\' stroke=\'%23cbd5e1\' rx=\'4\'/><text x=\'50%\' y=\'50%\' dominant-baseline=\'middle\' text-anchor=\'middle\' fill=\'%2364748b\' font-size=\'12\'>PIXOUS</text></svg>'; }" 
                 alt="<?=esc(cfg('brand.org_short'))?> Logo" class="img-fluid" width="150">
    </center>




    <!-- Sidebar -->
    <div class="sidebar">
        <!--div class="sidebar" style="color:#FFFFFF!important;background-image: url(<?=base_url();?>/images/nodes2.gif); opacity:1"-->
        <!-- Sidebar user panel (optional) -->
        <!-- Sidebar Menu -->
        <nav class="mt-3">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false"
                style="font-size:13px !important;font-color:#FFFFFF!important;font-weight:700!important;">
                <?php if ($this->session->login_type == 5) { ?>

                <li class="nav-item">
                    <a href="/" class="nav-link <?= ($__path === '/' || $__is('/Contractors')) ? 'active' : '' ?>">
                        <p>Home</p>
                    </a>
                </li>

                <!-- Ensure contractor details are set -->
                <?php 
    // Avoid undefined index errors
    $blocked = isset($contractor['blocked_status']) ? $contractor['blocked_status'] : 0;
    $terminated = isset($contractor['terminated_status']) ? $contractor['terminated_status'] : 0;
    $rejected = isset($contractor['rejected_status']) ? $contractor['rejected_status'] : 0;
    ?>

                <!-- Only show these two menus if the contractor is NOT blocked, terminated, or rejected -->
                <?php if ($blocked != 1 && $terminated != 1 && $rejected != 1): ?>
                <li class="nav-item">
                    <a href="/eligibletoApply" class="nav-link <?= $__is('/eligibletoApply') ? 'active' : ($eligible ?? '') ?>">
                        <i class="fas fa-circle nav-icon"></i>
                        <p>Tenders Eligible to apply</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/preBidmeeting" class="nav-link <?= $__is('/preBidmeeting') ? 'active' : ($preBid ?? '') ?>">
                        <i class="fas fa-circle nav-icon"></i>
                        <p>Pre-Bid Meeting</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Always show these menus -->
                <li class="nav-item">
                    <a href="/appliedTenders" class="nav-link <?= $__is('/appliedTenders') ? 'active' : ($applied ?? '') ?>">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Tenders Submitted</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/tendersOpened" class="nav-link <?= $__is('/tendersOpened') ? 'active' : ($activeTenders ?? '') ?>">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Tenders Opened</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/awardedTenders" class="nav-link <?= $__is('/awardedTenders') ? 'active' : ($awarded ?? '') ?>">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Tenders Awarded</p>
                    </a>
                </li>

                <?php } ?>






                <?php   if($this->session->login_type != 5 ){ ?>
                <li class="nav-item <?= $__ctAny ? 'menu-open' : ($contractors_menu_open ?? '') ?>">
                    <a href="#" class="nav-link <?= $__ctAny ? 'active' : ($contractors_menu_sidebar ?? '') ?>">
                        <i class="fas fa-users nav-icon"></i>
                        <p>
                            Contractors
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <?php   if($this->session->login_type != 5){ ?>
                        <li class="nav-item">
                            <a href="/Contractors" class="nav-link <?= $__is('/Contractors') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>


                        <li class="nav-item">
                            <a href="/ContractorsApproval?filter=total" class="nav-link <?= $__is('/ContractorsApproval?filter=total') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Total Contractors</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/ContractorsApproval?filter=approved" class="nav-link <?= $__is('/ContractorsApproval?filter=approved') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Approved Contractors</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/ContractorsApproval?filter=active" class="nav-link <?= $__is('/ContractorsApproval?filter=active') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Pending For Approval</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/ContractorsReneval?filter=threemonths" class="nav-link <?= $__is('/ContractorsReneval?filter=threemonths') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>3 Months Renewal </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/ContractorsReneval?filter=sixmonths" class="nav-link <?= $__is('/ContractorsReneval?filter=sixmonths') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>6 Months Renewal </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/ContractorsApproval?filter=blocked" class="nav-link <?= $__is('/ContractorsApproval?filter=blocked') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Blocked Contractors</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/ContractorsApproval?filter=terminated" class="nav-link <?= $__is('/ContractorsApproval?filter=terminated') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Terminated Contractors</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/ContractorsApproval?filter=rejected" class="nav-link <?= $__is('/ContractorsApproval?filter=rejected') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Rejected Contractors</p>
                            </a>
                        </li>
                        <?php   if($this->session->login_type == 1){ ?>
                        <li class="nav-item">
                            <a href="/uploadContractors" class="nav-link <?= $__is('/uploadContractors') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Load and Approve Contractors</p>
                            </a>
                        </li>
                        <?php } ?>
                        <div></div>
                        <?php } ?>


                    </ul>
                </li>
                <!-- EOF Contractors menu items -->
                <!-- business admin -->

                <li class="nav-item <?= $__baAny ? 'menu-open' : ($BA_menu_open ?? '') ?>">
                    <a href="#" class="nav-link <?= $__baAny ? 'active' : ($BA_menu_active ?? '') ?>">
                        <i class="nav-icon fas fa-th"></i>
                        <p>
                            Business Admin
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="/governmentOrders" class="nav-link <?= $__is('/governmentOrders') ? 'active' : ($tender_golist_active ?? '') ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>GO List</p>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a href="/tender/create" class="nav-link <?= $__is('/tender/create') ? 'active' : ($tender_initiate_active ?? '') ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Tender Initation</p>
                            </a>
                        </li>
                        <?php   if($this->session->login_type == 1){ ?>
                        <li class="nav-item">
                            <a href="/tenderDatesChange" class="nav-link <?= $__is('/tenderDatesChange') ? 'active' : ($tenderDatesChange ?? '') ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Tender Dates Change</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/publishedTenders" class="nav-link <?= $__is('/publishedTenders') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Tenders Published</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/RepublishedTenders" class="nav-link <?= $__is('/RepublishedTenders') ? 'active' : '' ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Reprocess Published Tender</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/controctorApply" class="nav-link <?= $__is('/controctorApply') ? 'active' : ($controctorApply ?? '') ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Tender Contracts Applied</p>
                            </a>
                        </li>
                        <?php } ?>
                        <li class="nav-item">
                            <a href="/openTendersList" class="nav-link <?= $__is('/openTendersList') ? 'active' : ($openTender ?? '') ?>">
                                <i class="nav-icon fas fa-copy"></i>
                                <p>
                                    Tender Open and Award

                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/awardConfirmation" class="nav-link <?= $__is('/awardConfirmation') ? 'active' : ($tender_award_confirmation ?? '') ?>">
                                <i class="nav-icon fas fa-copy"></i>
                                <p>Tender Award Confirmation</p>
                            </a>

                        </li>
                    </ul>
                </li>
                <?php } ?>

                <?php   if($this->session->login_type == 1){ ?>

                <li class="nav-item <?= $__anAny ? 'menu-open' : ($analytics_menu_open ?? '') ?>">
                    <a href="/analyticsDashboard" class="nav-link <?= $__anAny ? 'active' : ($reports ?? '') ?>">
                        <i class="nav-icon fas fa-chart-pie"></i>
                        <p>
                            Analytics
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/analyticsDashboard" class="nav-link <?= $__is('/analyticsDashboard') ? 'active' : ($dashboardAnalytics ?? '') ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Dashboard</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/goAnalytics" class="nav-link <?= $__is('/goAnalytics') ? 'active' : ($goAnalytics ?? '') ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>GO Analytics</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/tenderAnalytics" class="nav-link <?= $__is('/tenderAnalytics') ? 'active' : ($tenderAnalytics ?? '') ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Tender Analytics</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/contractorAnalytics" class="nav-link <?= $__is('/contractorAnalytics') ? 'active' : ($contractorAnalytics ?? '') ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Contractor Analytics</p>
                                </a>
                            </li>
                    </ul>
                </li>
                <?php   if($this->session->login_type == 1){ ?>
                
                <li class="nav-item">
                    <a href="/userManagement" class="nav-link <?= $__is('/userManagement') ? 'active' : ($userManagement ?? '') ?>">
                        <i class="nav-icon fa fa fa-users"></i>
                        <p>
                            User Management

                        </p>
                    </a>

                </li>
                
                <?php } ?>

                <li class="nav-item">
                    <a href="/siteSettings" class="nav-link <?= $__is('/siteSettings') ? 'active' : ($siteVariables ?? '') ?>">
                        <i class="nav-icon fa fa-cog"></i>
                        <p>
                            Settings

                        </p>
                    </a>

                </li>

                <?php } ?>

                <li class="nav-item">
                    <a onclick="return confirm('Are you sure to logout?');" href="/logout" class="nav-link">

                        <p>
                            Logout
                            <i class="right fa fa-sign-out-alt"></i>
                        </p>
                    </a>



                </li>

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>