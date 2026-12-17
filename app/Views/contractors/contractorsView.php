<!--Karan-->
<!--sidebar-->
<?php 
 header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0); // for preflight
}
 $session = session();
 echo view('common/sidebar'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    table {
        width: 100%;
        border-collapse: collapse;
        font-family: Arial, sans-serif;
    }

    th,
    td {
        padding: 12px;
        text-align: center;
        border: 1px solid #ddd;
    }

    th {
        background-color: purple;
        color: white;
    }

    .badge {
        padding: 5px 10px;
        border-radius: 5px;
        color: white;
        font-weight: bold;
    }

    .green {
        background-color: green;
    }

    .red {
        background-color: red;
    }

    .yellow {
        background-color: orange;
    }

    .performance-container {
        border: 2px solid #1e90ff;
        border-radius: 8px;
        padding: 15px;
    }

    #approvalHistoryTable {
        width: 100% !important;
    }

    .title {
        background: purple;
        color: white;
        padding: 10px;
        border-radius: 6px 6px 0 0;
        font-size: 20px;
    }

    .avatar-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .avatar-container {
        position: relative;
        width: 100px;
        height: 100px;
        margin: auto;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid #3399ff;
    }

    .avatar-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    .profileimg {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .file-input {
        font-size: 14px;
        padding: 5px;
    }

    thead.gray-header {
        background-color: #f0f0f0;
        color: #000;
    }

    #CregNo {
        background-color: white;
        font-weight: bold;
        font-size: 1.5rem;
        /* slightly smaller than h1 */
        padding: 5px 10px;
        border-radius: 4px;
        color: #000;
        float: right;
        display: inline-block;
    }
</style>






<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-5">
                    <h1 class="m-0"> <?= !empty($approve_mode) ? 'Contractor Approval' : 'Contractor Details' ?> </h1>
                </div><!-- /.col -->
                <div class="col-sm-5">

                </div><!-- /.col -->
                <div class="col-sm-2">
                    <span id="CregNo">
                        <?= $contractor['contractor_number']; ?>
                    </span>
                </div><!-- /.col -->


            </div><!-- /.row -->
            <div>
            <div class="col-sm-12" style="text-align:right;">
<?php if ($session->get('login_type') == 5 && isset($contractor['contractor_id']) && 
          $contractor['blocked_status'] != 1 && 
          $contractor['terminated_status'] != 1 && 
          $contractor['rejected_status'] != 1) { ?>
          <a href="<?= base_url('contractors/edit/' . $contractor['contractor_id']); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-edit"></i> Edit
        </a>
    <?php } ?>
</div>
</div>
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->


    <!-- Main content -->
    <section class="content">
        <div class="row">

            <div class="container-fluid">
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
                <?php $validation = \Config\Services::validation(); 

 
    if($validation->getErrors()){
        $v_errors = $validation->getErrors();
       foreach($v_errors as $v){ ?>
                <div class='alert alert-danger mt-2'>
                    <?=$v;?>
                </div>

                <?php }   }
    ?>

                <form id="contractorCreationForm" enctype="multipart/form-data"
                    action="<?=site_url('contractors/update/'.$contractor['contractor_id'])?>" method="POST">
                    <div class="col-lg-12 col-xs-12">
                        <!--//////Accordion section starts here//////-->
                        <div class="row">
                            <!--<div class="col-lg-12 col-xs-12 text-end"><em><span class="text-red">*</span> Marked fields are mandatory</em></div>-->
                            <div class="col-lg-12 col-xs-12">
                                <h4
                                    style="background:#8e0671; color:#FFFFFF; padding:15px; font-size:16px; margin:10px 0px 20px 0px; font-weight:bold;border-radius: 5px;">
                                    General Details
                                </h4>
                            </div>
                            <div class="row">

                                <div class="col-md-6 col-xs-12 form-group">
                                    <label>Community<span class="text-red">*</span></label>
                                    <select name="contractor_community" id="contractor_community" class="form-control"
                                        required>
                                        <option value="">Select Community</option>
                                        <?php
                                                            foreach($community as $c)
                                                            { ?>
                                        <option value="<?=$c->community_id;?>" <?php
                                            if($contractor['contractor_community']==$c->community_id){ ?>Selected
                                            <?php } ?>>
                                            <?php echo $c->community_name; ?>
                                        </option>


                                        <?php }
                                                            ?>
                                    </select>
                                </div>

                                <div class="col-md-6 col-xs-12 form-group">
                                    <label>Caste<span class="text-red">*</span></label>
                                    <select name="contractor_caste" id="contractor_caste" class="form-control" required>
                                        <option value="">Select Caste</option>
                                        <?php
                                                            foreach($caste1 as $c)
                                                            { ?>
                                        <option value="<?=$c->caste_id;?>" <?php
                                            if($contractor['contractor_caste']==$c->caste_id){ ?>Selected
                                            <?php } ?>>
                                            <?php echo $c->caste_name; ?>
                                        </option>


                                        <?php }
                                                            ?>
                                    </select>
                                </div>

                                <div class="col-md-6 col-xs-12 form-group">
                                    <label>Division <span class="text-red">*</span></label>

                                    <select name="contractor_division" id="contractor_division" class="form-control"
                                        required>
                                        <option value="">Select Division</option>
                                        <?php
                                                            foreach($divisions as $d)
                                                            {?>
                                        <option value="<?=$d->division_id;?>" <?php
                                            if($contractor['contractor_division']==$d->division_id){ ?>Selected
                                            <?php } ?>>
                                            <?php echo $d->division_name; ?>
                                        </option>

                                        <?php }
                                                            ?>
                                    </select>
                                </div>
                                <div class="col-md-6 col-xs-12 form-group">
                                    <label>Contractor District <span class="text-red">*</span></label>
                                    <select name="contractor_district" id="contractor_district" class="form-control"
                                        required>
                                        <option value="">Select District</option>
                                        <?php foreach($districts as $dt)
                                                            {?>
                                        <option value="<?=$dt->district_id;?>" <?php
                                            if($contractor['contractor_district']==$dt->district_id){ ?>Selected
                                            <?php } ?>>
                                            <?php echo $dt->district_name; ?>
                                        </option>

                                        <?php }
                                                            ?>
                                    </select>
                                </div>
                                <div class="col-md-6 col-xs-12 form-group">
                                    <label>Category<span class="text-red">*</span></label>
                                    <select name="contractor_category" id="contractor_category" class="form-control"
                                        required>
                                        <option value="">Select Category</option>
                                        <?php
                                                            foreach($category as $ct)
                                                            {?>


                                        <option value="<?=$ct->category_id;?>" <?php
                                            if($contractor['contractor_category']==$ct->category_id){ ?>Selected
                                            <?php } ?>>
                                            <?php echo $ct->category_name; ?>(<?=$ct->category_cost ?>)
                                        </option>
                                        <?php }
                                                            ?>

                                    </select>
                                </div>
                                <div class="col-md-6 col-xs-12 form-group">
                                    <label>Class <span class="text-red">*</span></label>
                                    <select name="contractor_class" id="contractor_class" required class="form-control">
                                        <option value="">Select Class</option>
                                        <?php
                                                            foreach($class1 as $cl)
                                                            { ?>
                                        <option value="<?=$cl->class_id;?>" <?php
                                            if($contractor['contractor_class']==$cl->class_id){ ?>Selected
                                            <?php } ?>>
                                            <?php echo $cl->class_name; ?>
                                        </option>

                                        <?php }
                                                            ?>
                                    </select>
                                </div>
                                <div class="col-md-6 col-xs-12 form-group">
                                    <label>Status</label>

                                    <select name="contractor_status" id="contractor_status" class="form-control">

                                        <option value="1" <?php if($contractor['contractor_status']==1){ ?>Selected
                                            <?php } ?>>Active
                                        </option>
                                        <option value="0" <?php if($contractor['contractor_status']==0){ ?>Selected
                                            <?php } ?>>Inactive
                                        </option>
                                    </select>
                                </div>
                                <?php
                                                        $app_status='';
                                                        if ($contractor['approved_status'] == 1 ) {
                                                            $app_status='Pending for Approval';
                                                        }else if( $contractor['approved_status'] == 2 ) {
                                                            $app_status='Approved';
                                                        }else if( $contractor['reneval_status'] == 1 ) {
                                                            $app_status='Pending Renewal';
                                                        }else if( $contractor['blocked_status'] == 1) {
                                                            $app_status='Blocked';
                                                        }else if( $contractor['terminated_status'] == 1) {
                                                            $app_status='Terminated';
                                                        }else if( $contractor['rejected_status'] == 1) {
                                                            $app_status='Rejected';
                                                        }
                                                        ?>
                                                    
                                <div class="col-md-6 col-xs-12 form-group">
                                    <label>Approval status </label>
                                    <input type="text" class="form-control" name="Approval_status"
                                        value="<?=$app_status?>" readonly>
                                </div>
                                
                                <div class="col-lg-6 col-xs-12 form-group">
                                            <label>Valid From<span class="text-red">*</span></label>
                                            <input type="date" required class="form-control" name="valid_from"
                                                value="<?=$contractor['valid_from']?>" readonly>
                                        </div>

                                        <?php
                                                            $today = date('Y-m-d');
                                                            $threeYearsLater = date('Y-m-d', strtotime('+3 years'));
                                                        ?>

                                        <div class="col-lg-6 col-xs-12 form-group">
                                            <label>Valid To <span class="text-red">*</span></label>
                                            <input type="date" required class="form-control" name="valid_to"
                                                min="<?php echo $today; ?>" max="<?php echo $threeYearsLater; ?>"
                                                value="<?=$contractor['valid_to']?>">
                                        </div>

                                <div class="col-md-6 col-xs-12 form-group">
                                    <label>Mode of Registration </label>
                                    <input type="text" class="form-control" name="contractor_registration_source"
                                        value="Form" readonly>
                                </div>

                                <div class="clearfix"></div>


                            </div>
                            <div class="col-lg-12 col-xs-12">
                                <h4
                                    style="background:#8e1f06; color:#FFFFFF; padding:15px; font-size:16px; margin:10px 0px 20px 0px; font-weight:bold;border-radius: 5px;">
                                    Contractor Details
                                </h4>
                            </div>
                            <div class="panel-body">
                                <div class="row">


                                    <!-- <div class="col-md-6 col-xs-12 form-group">-->
                                    <!--    <div class="col-md-4 col-xs-12 avatar-wrapper">-->
                                    <!--        <div class="avatar-container">-->
                                    <!--            <img id="profileImage" src="uploads/default-avatar.png" alt="Profile">-->
                                    <!--            <input type="file" class="file-input" id="fileChooser" accept="image/*">-->
                                    <!--         </div>-->
                                    <!--    </div>-->

                                    <!--    <div class="col-md-4 col-xs-12avatar-wrapper">-->
                                    <!--        <div class="avatar-container">-->
                                    <!--            <img id="profileImage" src="https://via.placeholder.com/150/CCCCCC/808080?text=+" alt="Profile">-->
                                    <!--            <input type="file" class="file-input" id="fileChooser" accept="image/*">-->
                                    <!--         </div>-->
                                    <!--    </div>-->



                                    <!--    <div class="col-md-4 col-xs-12avatar-wrapper">-->
                                    <!--        <div class="avatar-container">-->
                                    <!--            <img id="profileImage" src="https://via.placeholder.com/150/CCCCCC/808080?text=+" alt="Profile">-->
                                    <!--            <input type="file" class="file-input" id="fileChooser" accept="image/*">-->
                                    <!--         </div>-->
                                    <!--    </div>-->

                                    <!--</div>-->


                                    <div class="col-md-6 col-xs-12 form-group">
                                        <div class="row justify-content-center">

                                            <!-- Avatar 1 -->
                                            <div class="col-md-4 col-xs-4 avatar-wrapper text-center">
                                                <div class="avatar-container">

                                                    <img src="<?php echo base_url(!empty($contractor['profile']) ? $contractor['profile'] : 'uploads/default-avatar.png'); ?>"
                                                        class="picture-src" id="profileImage1" title="" />
                                                    <input type="file" name="profileimg" class="profileimg"
                                                        id="wizard-picture1" accept="image/*" required>
                                                </div>
                                                <label>Partner 1</label>
                                            </div>

                                            <!-- Avatar 2 -->
                                            <div class="col-md-4 col-xs-4 avatar-wrapper text-center">
                                                <div class="avatar-container">

                                                    <img id="profileImage2"
                                                        src="<?php echo base_url(!empty($contractor['joinprofile1']) ? $contractor['joinprofile1'] : 'uploads/default-avatar.png'); ?>"
                                                        alt="Profile">
                                                    <input type="file" class="profileimg" id="wizard-picture2"
                                                        accept="image/*">
                                                </div>
                                                <label>Partner 2</label>
                                            </div>

                                            <!-- Avatar 3 -->
                                            <div class="col-md-4 col-xs-4 avatar-wrapper text-center">
                                                <div class="avatar-container">

                                                    <img id="profileImage3"
                                                        src="<?php echo base_url(!empty($contractor['joinprofile2']) ? $contractor['joinprofile2'] : 'uploads/default-avatar.png'); ?>"
                                                        alt="Profile">
                                                    <input type="file" class="profileimg" id="wizard-picture3"
                                                        accept="image/*">
                                                </div>
                                                <label>Partner 3</label>
                                            </div>


                                        </div>
                                    </div>




                                    <div class="col-md-6 col-xs-12 form-group">
                                        <label>Contractor Name <span class="text-red">*</span></label>
                                        <input required type="text" class="form-control" name="contractor_name"
                                            value="<?=$contractor['contractor_name']?>">
                                    </div>
                                    <div class="col-md-6 col-xs-12 form-group">
                                        <label>Home District </label>
                                        <select required name="contractor_company_district"
                                            id="contractor_company_district" class="form-control">
                                            <option value="">Select District</option>
                                            <?php foreach($districts1 as $dt)
                                                                                {?>
                                            <option value="<?=$dt->district_id;?>" <?php
                                                if($contractor['contractor_company_district']==$dt->district_id){
                                                ?>Selected
                                                <?php } ?>>
                                                <?php echo $dt->district_name; ?>
                                            </option>

                                            <?php }
                                                                                ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6 col-xs-12 form-group">
                                        <label>Contractor Address </label>
                                        <input type="text" class="form-control" name="contractor_address"
                                            value="<?=$contractor['contractor_address']?>">
                                    </div>

                                    <div class="col-md-6 col-xs-12 form-group">
                                        <label>Contractor Mobile <span class="text-red">*</span></label>
                                        <input minlength="10" maxlength="10" required type="text"
                                            class="form-control numbers" name="contractor_mobile"
                                            value="<?=$contractor['contractor_mobile']?>">
                                    </div>
                                    <div class="col-md-6 col-xs-12 form-group">
                                        <label>Contractor Alternative Mobile </label>
                                        <input minlength="10" maxlength="10" type="text" class="form-control numbers"
                                            name="contractor_alt_mobile"
                                            value="<?=$contractor['contractor_alt_mobile']?>">
                                    </div>
                                    <div class="col-md-6 col-xs-12 form-group">
                                        <label>Contractor Email <span class="text-red">*</span></label>
                                        <input required type="email" class="form-control" name="contractor_email"
                                            id="contractor_email" value="<?=$contractor['contractor_email']?>">
                                    </div>



                                    <div class="col-md-6 col-xs-12 form-group">
                                        <label>Contractor Community Cert No <span class="text-red">*</span></label>
                                        <input required type="text" class="form-control"
                                            name="contractor_community_ctf_number"
                                            value="<?=$contractor['contractor_community_ctf_number']?>">
                                    </div>

                                    <!-- EOF Contractor details fields-->
                                    <div class="col-lg-12 col-xs-12">
                                        <h4
                                            style="background:#068e8e; color:#FFFFFF; padding:15px; font-size:16px; margin:10px 0px 20px 0px; font-weight:bold;border-radius: 5px;">
                                            Contractor Company Details
                                        </h4>
                                    </div>
                                    <div class="row">

                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>Company Name<span class="text-red">*</span></label>
                                            <input required type="text" class="form-control"
                                                name="contractor_companyname"
                                                value="<?=$contractor['contractor_companyname']?>" readonly>
                                        </div>

                                        


                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>
                                                Partner's name 1
                                            </label>
                                            <input type="text" class="form-control" name="contractor_partnersname1"
                                                value="<?=$contractor['contractor_partnersname1']?>">
                                        </div>
                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>
                                                Partner's name 2
                                            </label>
                                            <input type="text" class="form-control" name="contractor_partnersname2"
                                                value="<?=$contractor['contractor_partnersname2']?>">
                                        </div>

                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>
                                                Partner's name 3
                                            </label>
                                            <input type="text" class="form-control" name="contractor_partnersname3"
                                                value="<?=$contractor['contractor_partnersname3']?>">
                                        </div>

                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>
                                                Company Street name 1
                                            </label>
                                            <input type="text" class="form-control" name="contractor_companystreet1"
                                                value="<?=$contractor['contractor_companystreet1']?>">
                                        </div>
                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>
                                                Company Street name 2
                                            </label>
                                            <input type="text" class="form-control" name="contractor_companystreet2"
                                                value="<?=$contractor['contractor_companystreet2']?>">
                                        </div>
                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>Contractor Company City </label>
                                            <input type="text" class="form-control" name="contractor_company_city"
                                                value="<?=$contractor['contractor_company_city']?>">
                                        </div>
                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>Contractor Company Division <span class="text-red">*</span></label>
                                            <select required name="contractor_company_division"
                                                id="contractor_company_division" class="form-control">
                                                <option value="">Select Division</option>
                                                <?php
                                   foreach($divisions as $d)
                                    { ?>
                                                <option value="<?=$d->division_id;?>" <?php
                                                    if($contractor['contractor_company_division']==$d->division_id){
                                                    ?>Selected
                                                    <?php } ?>>
                                                    <?php echo $d->division_name; ?>
                                                </option>
                                                <?php  }
                                    ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6 col-xs-12 form-group d-none">
                                            <label>Contractor Company District <span class="text-red">*</span></label>
                                            <select name="contractor_company_district11"
                                                id="contractor_company_district11" class="form-control">
                                                <option value="">Select District</option>
                                                <?php foreach($districts as $dt)
                                                            {?>
                                                <option value="<?=$dt->district_id;?>" <?php
                                                    if($contractor['contractor_district']==$dt->district_id){ ?>Selected
                                                    <?php } ?>>
                                                    <?php echo $dt->district_name; ?>
                                                </option>

                                                <?php }
                                                            ?>
                                            </select>
                                        </div>

                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>State <span class="text-red">*</span></label>
                                            <input readonly type="text" class="form-control"
                                                name="contractor_company_state"
                                                value="<?=$contractor['contractor_company_state']?>">
                                        </div>
                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>Pincode <span class="text-red">*</span></label>
                                            <input required type="text" class="form-control numbers"
                                                name="contractor_company_pincode" minlength="6" maxlength="6"
                                                value="<?=$contractor['contractor_company_pincode']?>">
                                        </div>
                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>Company Mobile 1 <span class="text-red">*</span></label>
                                            <input required minlength="10" maxlength="10" type="text"
                                                class="form-control numbers" name="contractor_company_mobile1"
                                                value="<?=$contractor['contractor_company_mobile1']?>">
                                        </div>
                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>Company Mobile 2 </label>
                                            <input type="text" minlength="10" maxlength="10"
                                                class="form-control numbers" name="contractor_company_mobile2"
                                                value="<?=$contractor['contractor_company_mobile2']?>">
                                        </div>

                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>Contractor Solvency <span class="text-red">*</span></label>
                                            <?php if (!empty($contractor['contractor_solvency_doc'])): ?>
                                            <a target="_blank"
                                                href="<?php echo base_url($contractor['contractor_solvency_doc']); ?>">
                                                <i class="fa fa-fw fa-file"></i>
                                            </a>
                                            <?php else: ?>
                                            <span class="text-muted">No document uploaded</span>
                                            <?php endif; ?>
                                            <input required type="text" class="form-control" name="contractor_solvency"
                                                value="<?=$contractor['contractor_solvency']?>">
                                            <!-- &nbsp;-->
                                            <!--<input type="file" name="contractor_solvency_doc" class="dropify" required />-->

                                        </div>
                                        <!--div class="col-md-6 col-xs-12 form-group" >
                                                            <label>Contractor company Reg No </label>
                                                            <input type="text" class="form-control" name="contractor_company_reg_no"  value="<?=$contractor['contractor_company_reg_no']?>">
                                                        </div-->


                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>Company Date of Registration <span class="text-red">*</span></label>
                                            <?php if (!empty($contractor['contractor_date_of_registration_doc'])): ?>
                                            <a target="_blank"
                                                href="<?php echo base_url($contractor['contractor_date_of_registration_doc']); ?>">
                                                <i class="fa fa-fw fa-file"></i>
                                            </a>
                                            <?php else: ?>
                                            <span class="text-muted">No document uploaded</span>
                                            <?php endif; ?>

                                            <input required type="date" class="form-control"
                                                name="contractor_company_reg_date"
                                                value="<?=$contractor['contractor_company_reg_date']?>">

                                            <!--&nbsp;-->
                                            <!--<input type="file" name="contractor_company_reg_date_doc" class="dropify" required />-->

                                        </div>

                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>Reg Number/Corporate Identification Number (CIN)<span
                                                    class="text-red">*</span></label>
                                            <?php if (!empty($contractor['contractor_cin_doc'])): ?>
                                            <a target="_blank"
                                                href="<?php echo base_url($contractor['contractor_cin_doc']); ?>">
                                                <i class="fa fa-fw fa-file"></i>
                                            </a>
                                            <?php else: ?>
                                            <span class="text-muted">No document uploaded</span>
                                            <?php endif; ?>
                                            <input minlength="21" maxlength="21" type="text" class="form-control"
                                                name="contractor_cin" value="<?=$contractor['contractor_cin']?>">
                                            <!--&nbsp;-->
                                            <!--<input type="file" name="contractor_cin_doc" class="dropify" required/>-->
                                        </div>

                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>Permanent Account Number (PAN)<span class="text-red">*</span></label>
                                            <?php if (!empty($contractor['contractor_pan_doc'])): ?>
                                            <a target="_blank"
                                                href="<?php echo base_url($contractor['contractor_pan_doc']); ?>">
                                                <i class="fa fa-fw fa-file"></i>
                                            </a>
                                            <?php else: ?>
                                            <span class="text-muted">No document uploaded</span>
                                            <?php endif; ?>

                                            <input minlength="10" maxlength="10" required type="text"
                                                class="form-control" name="contractor_pan"
                                                value="<?=$contractor['contractor_pan']?>">
                                            <!--&nbsp;-->
                                            <!--<input type="file" name="contractor_pan_doc" class="dropify" required />-->
                                        </div>
                                        <div class="col-md-6 col-xs-12 form-group">
                                            <label>Goods and Services Tax Identification Number (GSTIN) <span
                                                    class="text-red">*</span></label>
                                            <?php if (!empty($contractor['contractor_gstin_doc'])): ?>
                                            <a target="_blank"
                                                href="<?php echo base_url($contractor['contractor_gstin_doc']); ?>">
                                                <i class="fa fa-fw fa-file"></i>
                                            </a>
                                            <?php else: ?>
                                            <span class="text-muted">No document uploaded</span>
                                            <?php endif; ?>

                                            <input minlength="15" maxlength="15" required type="text"
                                                class="form-control" name="contractor_gstin"
                                                value="<?=$contractor['contractor_gstin']?>">
                                            <!-- &nbsp;-->
                                            <!--<input type="file" name="contractor_gstin_doc_file" class="dropify" required />-->
                                        </div>



                                        <div class="clearfix"></div>

                                    </div>
                                    <div class="clearfix"></div>
                                    <div class="performance-container">

                                        <div class="title">Performance Metrics</div>
                                        <table class="table table-bordered table-striped" id="tenderTable">
                                            <thead class="gray-header">
                                                <tr style="background-color: #5eaaea; color: #000;">
                                                    <th>SNo</th>
                                                    <th>Tender ID</th>
                                                    <th>Tender Status</th>
                                                    <th>Work Status</th>
                                                    <th>Awarded Date</th>
                                                    <th>Commencement Date</th>
                                                    <th>Completion Date</th>
                                                    <th>Duration (Days)</th>
                                                    <th>Difference (Date)</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div class="performance-container">

                                        <div class="title">History</div>
                                        <?php if (!empty($approval_history)) : ?>

                                        <table id="approvalHistoryTable" class="table table-bordered table-striped">
                                            <thead>
                                                <tr style="background-color: #5eaaea; color: #000;">
                                                    <th>#</th>
                                                    <th>Valid To</th>
                                                    <th>Status</th>
                                                    <th>Reason</th>
                                                    <th>ActionBy</th>
                                                    <th>ActionAt</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($approval_history as $index => $row): ?>
                                                <tr>
                                                    <td>
                                                        <?= $index + 1 ?>
                                                    </td>

                                                    <td>
                                                        <?= date('d-m-Y', strtotime($row['valid_to'])) ?>
                                                    </td>


                                                    <td>
                                                        <?= esc($row['statusname']) ?>
                                                    </td>
                                                    <td>
                                                        <?= esc($row['approval_reason']) ?>
                                                    </td>
                                                    <td>
                                                        <?= esc($row['approved_by_name']) ?>
                                                    </td>
                                                    <td>
                                                        <?= date('d-m-Y', strtotime($row['approved_at'])) ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach ?>
                                            </tbody>
                                        </table>


                                        <?php else: ?>
                                        <div class="mt-4" style="color: black; font-weight: bold; font-size: 20px">No history found.</div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="row justify-content-center m-3">
                                    <div class="col-auto">
                                        <button type="button" id="backButton"
                                            class="btn btn-secondary px-5 py-3 rounded-pill shadow-sm fs-5"
                                            onclick="history.back()">Back</button>
                                    </div>
                                    <?php if (!empty($approve_mode)) { echo view('contractors/approve_actions'); } ?>
                                    <!--<div class="col-auto">-->
                                    <!--    <button class="btn btn-success px-5 py-3 rounded-pill shadow-sm fs-5" type="submit" name="update" value="update">Save</button>-->
                                    <!--</div>-->
                                </div>



                                <div class="clearfix"></div>
                                <!-- Hidden Remarks Section -->

                                <!--<div id="remarksSection" class="mt-3 text-center" style="display: none;">-->
                                <!--    <textarea id="remarks" class="form-control" rows="3" placeholder="Enter remarks..." required></textarea>-->
                                <!--    <button type="button" class="btn btn-primary mt-2" id="submitRemarks">Submit</button>-->
                                <!--</div>-->
                            </div><br> <br>
                        </div>
                    </div>
                    <div class="clearfix"></div>
            </div>
            </form>
        </div>
</div>
</section>
<!-- /.content -->

<!-- /.content-wrapper -->

</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Call API on page load
    $(document).ready(function () {
        $('input').prop('readonly', true);
        $('select').prop('disabled', true); // Disable all dropdowns
        $('input[type="file"]').prop('disabled', true);
        // const remarksValue = <?= json_encode($contractor['remarks'] ?? '') ?>;
        // const remarksSection = document.getElementById('remarksSection');

        // if (remarksValue.trim() !== '') {
        //     remarksSection.style.display = 'block';
        //     document.getElementById('remarks').value = remarksValue;
        // } else {
        //     remarksSection.style.display = 'none';
        // }

        $('#approvalHistoryTable').DataTable({
            responsive: true,
            autoWidth: false,
            pageLength: 10,
            order: [[0, 'asc']], // Sort by first column
        });
         // 👇 Correct place for console.log
    console.log("Contractor Email: ", $('#contractor_email').val());
console.log(<?= json_encode($contractor['contractor_id']) ?>);
        
        $.ajax({
  url: '<?php echo base_url('contractor/PerfomanceContractor') ?>',
  type: "POST",
  dataType: "json",
  contentType: "application/json",
  crossDomain: true,
  data: JSON.stringify({
    Contractor: $('#contractor_email').val(),
  }),
            success: function (response) {
                if (response.status === "SUCCESS" && Array.isArray(response.data)) {
                    let tableBody = "";
                    response.data.forEach((item, index) => {
                        tableBody += `
          <tr>
            <td>${index + 1}</td>
            <td>${item.tenderNumber || "-"}</td>
            <td>${item.tenderStatus || "-"}</td>
            <td>${item.workStatus || "-"}</td>
            <td>${formatDate(item.awardedDate)}</td>
            <td>${formatDate(item.workCommencementDate)}</td>
            <td>${formatDate(item.workCompletionDate)}</td>
            <td>${item.workDurationInDays ?? "-"}</td>
            <td>${item.dateDifference ?? "-"}</td>
          </tr>
        `;
                    });

                    // Replace table content
                    $("#tenderTable tbody").html(tableBody);

                    // Destroy and reinitialize DataTable
                    if ($.fn.DataTable.isDataTable('#tenderTable')) {
                        $('#tenderTable').DataTable().clear().destroy();
                    }

                    $('#tenderTable').DataTable({
  responsive: true,
  autoWidth: false,
  lengthChange: true,
  dom: 'Bfrtip',
  order: [[0, 'asc']],
  buttons: [
    {
      extend: 'excelHtml5',
      title: 'Performance Metrics', // File title
      filename: 'Performance Metrics', // Saved file name
      customize: function(xlsx) {
        var sheet = xlsx.xl.worksheets['sheet1.xml'];
        var title = 'Performance Metrics';

        // First row A1 cell value change
        $('row c[r^="A1"] t', sheet).text(title);
      }
    },
    {
      extend: 'pdfHtml5',
      title: 'Performance Metrics', // Heading in PDF
      filename: 'Performance Metrics', // File name
      orientation: 'landscape',
      pageSize: 'A4'
    },
    {
      extend: 'print',
      title: 'Performance Metrics', // Heading in print
      customize: function (win) {
        $(win.document.body)
          .css('font-size', '10pt')
          .prepend('<h3 style="text-align:center;">Performance Metrics</h3>');
      }
    }
  ]
});
                    $('.dt-buttons').css('margin-top', '10px');
                    $('.dataTables_filter input').css({
    'width': '300px',
    'display': 'inline-block'
});


                } else {
                    $("#tenderTable tbody").html("<tr><td colspan='9' class='text-center'>No data found</td></tr>");
                }
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", status, error);
                $("#tenderTable tbody").html("<tr><td colspan='9' class='text-center'>Performance data is not available right now</td></tr>");
            }
});


    function formatDate(dateStr) {
        const date = new Date(dateStr);
        return date.getFullYear() > 1900 ? date.toLocaleDateString() : "-";
    }

    let actionType = ''; // To track the clicked button
    let contractorId = '';


    $('#contractorTerminated, #contractorBlock, #contractorReject').click(function () {
        actionType = this.id;
        contractorId = $(this).data('id');  // Get contractorId from the clicked button

        $('#remarksSection').show();
        $('#remarks').val('');
        $('#contractorIdField').val(contractorId); // Optional hidden field if used in form
    });


    $('#submitRemarks').click(function () {


        const $button = $(this); // button reference
        const remarks = $('#remarks').val().trim();

        if (!remarks) {
            Swal.fire({
                icon: 'warning',
                title: 'Remarks Required',
                text: 'Please enter remarks before submitting.'
            });
            return;
        }

        const actionText = {
            contractorBlock: 'Block',
            contractorTerminated: 'Terminate',
            contractorReject: 'Reject'
        }[actionType] || 'proceed';

        Swal.fire({
            title: 'Are you sure?',
            text: `You are about to ${actionText} this contractor.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, proceed!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Disable button and show spinner
                $button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...');

                $.ajax({
                    url: '<?= base_url('contractor/statuschangeContractor') ?>',
                    type: 'POST',
                    data: {
                    contractorId: contractorId,
                    remarks: remarks,
                    action: actionType
                },
                    success: function (response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message ?? 'Action submitted successfully!'
                        }).then(() => {
                            window.history.back();
                        });
                        $('#remarksSection').hide();
                    },
                    error: function (xhr) {
                        const errorMsg = xhr.responseJSON?.message || 'Something went wrong!';
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg
                        });

                        // Re-enable button and reset text
                        $button.prop('disabled', false).html('Submit');
                    }
            });
    }
    });
});






    // $('#contractorApproved').click(function () {
    //     const $button = $(this);
    //     const contractorId = $button.data('id');

    //     Swal.fire({
    //         title: 'Approve Contractor',
    //         html: `
    //             <input type="date" id="validTo" class="swal2-input" placeholder="Valid To">
    //             <textarea id="approvalReason" class="swal2-textarea" placeholder="Approval Reason"></textarea>
    //         `,
    //         icon: 'question',
    //         showCancelButton: true,
    //         confirmButtonColor: '#28a745',
    //         cancelButtonColor: '#d33',
    //         confirmButtonText: 'Approve',
    //         preConfirm: () => {
    //             const validTo = $('#validTo').val();
    //             const approvalReason = $('#approvalReason').val().trim();

    //             if (!validTo || !approvalReason) {
    //                 Swal.showValidationMessage('Please enter both Valid To date and Approval Reason.');
    //                 return false;
    //             }

    //             return { validTo, approvalReason };
    //         }
    //     }).then((result) => {
    //         if (result.isConfirmed) {
    //             const { validTo, approvalReason } = result.value;

    //             $button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Approving...');

    //             $.ajax({
    //                 url: '<?= base_url('contractor/approveContractor') ?>',
    //                 type: 'POST',
    //                 data: {
    //                     contractorId,
    //                     validTo,
    //                     approvalReason,
    //                     status: 'Active',
    //                     action:'approve'
    //                 },
    //                 success: function (response) {
    //                     Swal.fire({
    //                         icon: 'success',
    //                         title: 'Approved!',
    //                         text: response.message ?? 'The contractor has been successfully approved.'
    //                     }).then(() => {
    //                         window.history.back();
    //                     });
    //                 },
    //                 error: function (xhr) {
    //                     let msg = 'Something went wrong during approval.';
    //                     if (xhr.responseJSON?.message) {
    //                         msg = xhr.responseJSON.message;
    //                     }

    //                     Swal.fire({
    //                         icon: 'error',
    //                         title: 'Error!',
    //                         text: msg
    //                     });

    //                     $button.prop('disabled', false).html('Approve');
    //                 }
    //             });
    //         }
    //     });
    // });
    $('#contractorApproved').click(function () {
        const $button = $(this);
        const contractorId = $button.data('id');

        // Get today's date in yyyy-mm-dd format
        const today = new Date().toISOString().split('T')[0];

        Swal.fire({
            title: 'Approve Contractor',
            html: `
            <label for="validTo">Valid To Date</label>
            <input type="date" id="validTo" class="swal2-input" min="${today}">
             <label for="approvalReason">Approval Reason</label>
            <textarea id="approvalReason" class="swal2-textarea" placeholder="Approval Reason"></textarea>
        `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Approve',
            preConfirm: () => {
                const validTo = $('#validTo').val();
                const approvalReason = $('#approvalReason').val().trim();

                if (!validTo || !approvalReason) {
                    Swal.showValidationMessage('Please enter both a future Valid Until date and an Approval Reason.');
                    return false;
                }

                return { validTo, approvalReason };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const { validTo, approvalReason } = result.value;

                $button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Approving...');

                $.ajax({
                    url: '<?= base_url('contractor/approveContractor') ?>',
                    type: 'POST',
                    data: {
                    contractorId,
                    validTo,
                    approvalReason,
                    status: 'Active',
                    action: 'approve'
                },
                    success: function (response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Approved!',
                            text: response.message ?? 'The contractor has been successfully approved.'
                        }).then(() => {
                            window.history.back();
                        });
                    },
                    error: function (xhr) {
                        let msg = 'Something went wrong during approval.';
                        if (xhr.responseJSON?.message) {
                            msg = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: msg
                        });

                        $button.prop('disabled', false).html('Approve');
                    }
            });
    }
    });
});




  });


</script>

<script>
    function setupPreview(inputId, imageId) {
        document.getElementById(inputId).addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    document.getElementById(imageId).src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    setupPreview("wizard-picture1", "profileImage1");
    setupPreview("wizard-picture2", "profileImage2");
    setupPreview("wizard-picture3", "profileImage3");
</script>

<!-- ./wrapper -->