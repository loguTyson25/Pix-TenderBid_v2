 <!--sidebar-->
 <?php echo view('common/sidebar'); 
  
  $db = db_connect();
  
 
 ?>
 


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper" style="background-color:#FFFFFF !important;">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4">
            <h1 id="ContentUpdate" class="m-0"><?=$contractor_heading  ?></h1>

          </div><!-- /.col -->
                    <div class="col-sm-4">
             
          </div><!-- /.col -->
           <div class="col-sm-2 d-none">
              <a href="uploadContractors" class="btn btn-primary btn-block btn-sm"><i class="fa fa-upload" aria-hidden="true"></i> Upload Contractors</a>
          </div><!-- /.col -->
          
          <div class="col-sm-4">
            <!--ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol-->
            <?php if($this->session->login_type == 1) { ?>
 <!--           <a href="contractors/create" class="btn btn-primary btn-block btn-sm"><i class="fa fa-plus" aria-hidden="true"></i>-->
 <!--Add new Contractor</a>-->
 <!--<?php } ?>-->
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row text-center">
            <!-- Total Box -->
            <div class="col-md-4 mb-3" id="totalBox">
                <div class="small-box total-box" style="background-color:#CB1DA6;">
                    <div class="inner">
                        <div id="BtnTotalRenewalVal" class="box-content" style="text-decoration: none; color: #FFFF;">
                            <h3><span class="count"><?= $TotalRenewalValue ?></span></h3>
                            <p>Total</p>
                        </div>
                    </div>
                    <div class="icon">
                        <!--<i class="fas fa-users" aria-hidden="true"></i>-->
                        <i class="fas fa-angle-right" ></i>
                    </div>
                </div>
            </div>
            
            <!-- 3 Month Renewal Box -->
            <div class="col-md-4 mb-3" id="threeMonthBox">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <div id="Btn3MonRenewalVal" class="box-content" style="text-decoration: none; color: #FFFF;">
                            <h3><span class="count"><?= $threemntContractorsCount ?></span></h3>
                            <p>3 Month Renewal</p>
                        </div>
                    </div>
                    <div class="icon">
                        <!--<i class="fas fa-calendar-alt" aria-hidden="true"></i>-->
                        <i class="fas fa-angle-right" ></i>
                    </div>
                </div>
            </div>
            
            <!-- 6 Month Renewal Box -->
            <div class="col-md-4 mb-3" id="sixMonthBox">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <div id="Btn6MonRenewalVal" class="box-content" style="text-decoration: none; color: #FFFF;">
                            <h3><span class="count"><?= $sixmntContractorsCount ?></span></h3>
                            <p>6 Month Renewal</p>
                        </div>
                    </div>
                    <div class="icon">
                        <!--<i class="fas fa-calendar" aria-hidden="true"></i>-->
                        <i class="fas fa-angle-right" ></i>
                    </div>
                </div>
            </div>
        </div>

      </div>
        <div class="row">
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
          <div class="col-12">
            <div class="card">
                 <div class="card-header">
                             <h3 id="ContentUpdate" class="card-title"><?= $contractor_heading ?></h3>
                 </div>
              <!-- /.card-header -->
              <!--List of Fields to show under list of registered contractors below 
              Dashboard 1. Contractor Reg. No, 2. Community, 3. Caste, 4.Company Name, 
              5.Division, 6. District, 7.Class, 8.Category, 9.Mobile number, 10.Status-->
              <!--div class="card-body dataTables_wrapper dt-bootstrap4" id="example4_wrapper"-->
              <div class="card-body">
                  
                <table class="table table-head-fixed text-nowrap text-xs hover" id="contractorHome">
                     
                  <thead>
                    <tr>
                      <th>Contractor Reg. No</th>
                      <!--th>Community / Caste</th-->
                      <th>Company Name</th>
                      <th>Division</th>
                      <th>District</th>
                      <th>Category / Class</th>
                      <th>Mobile</th>
                      <th>Status</th>
                      <th>Valid To</th>
                      <!--<th>Renewal Month Type</th>-->
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                      <?php 
                     
 
                      foreach($contractors as $con) {
                        
                      ?>
                    <tr>
                      <td><?=$con['contractor_number'];?></td>
                      
                       <!--td><?php //if(!empty($con['contractor_community']) && is_numeric($con['contractor_community'])){
                     // echo $db->query('select * from community where community_id='.$con['contractor_community'])->getRow()->community_name; } ?> / <?php //if(!empty($con['contractor_caste']) && is_numeric($con['contractor_caste'])){
                    //  echo $db->query('select * from caste where caste_id='.$con['contractor_caste'])->getRow()->caste_name; } ?></td-->
                      
                      
                      
                      <td><?=$con['contractor_companyname'];?></td>
                      <td><?php if(!empty($con['contractor_division']) && is_numeric($con['contractor_division'])){
                      echo lookupName('divisions','division_id','division_name',$con['contractor_division']); } ?></td>
                      
                       <td><?php if(!empty($con['contractor_district']) && is_numeric($con['contractor_district'])){
                      echo lookupName('districts','district_id','district_name',$con['contractor_district']); } ?></td>
                      
                       <td><?php if(!empty($con['contractor_category']) && is_numeric($con['contractor_category'])){
                      echo lookupName('contractor_category','category_id','category_name',$con['contractor_category']); } ?> / <?php if(!empty($con['contractor_class']) && is_numeric($con['contractor_class'])){
                      echo lookupName('contractor_class','class_id','class_name',$con['contractor_class']); } ?>  </td>
                      
                      <td><?=$con['contractor_mobile'];?></td>
                      
                      <td><?php if($con['contractor_status']==1){echo 'Active';}else{echo 'Inactive';};
                      ?></td>
                        <td data-sort="<?=strtotime($con['valid_to']);?>"><?=date('d F Y',strtotime($con['valid_to']));?></td>
                        
                      <td>  <?php if($this->session->login_type !== 5) { ?>&nbsp<a href="#" class="notify-bell" data-name="<?=$con['contractor_companyname'];?>" data-id="<?=$con['contractor_id'];?>">&nbsp; <i class="fas fa-bell" aria-hidden="true"></i></a><?php } ?>&nbsp 
                      </a>
                      <a href="<?=site_url();?>contractors/contractorsView/<?=$con['contractor_id'];?>"><i class="fas fa-eye"></i></a> &nbsp 
                      <a href="<?=site_url('contractors/edit/'.$con['contractor_id']).(empty($filter ?? ($_GET['filter'] ?? '')) ? '' : '?filter='.urlencode($filter ?? $_GET['filter']));?>">
        <i class="fas fa-edit"></i>    </a>
                      </td>
                    </tr>
                   <?php } ?>
</a>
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
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    
        const filterParam = new URLSearchParams(window.location.search).get('filter');
        const filterMap = {
            total: 'Total Renewals',
            threemonths: '3 Months Renewal ',
            sixmonths: '6 Months Renewal '
        };
    
        // Add hidden class immediately to prevent flash
        document.querySelectorAll('.col-md-4').forEach(col => {
            col.classList.add('initially-hidden');
        });
    
        const updateBoxesByFilter = (filterType) => {
            // First remove all hidden classes
            document.querySelectorAll('.col-md-4').forEach(col => {
                col.classList.remove('initially-hidden');
                col.style.display = 'none';
                col.style.flex = '';
                col.style.width = '';
                col.style.maxWidth = '';
                col.style.margin = '';
            });
    
            // Show specific column based on filter
            if (filterType && filterType !== 'all') {
                let targetCol;
                if (filterType === 'total') {
                    targetCol = document.getElementById('totalBox');
                } else if (filterType === 'threemonths') {
                    targetCol = document.getElementById('threeMonthBox');
                } else if (filterType === 'sixmonths') {
                    targetCol = document.getElementById('sixMonthBox');
                }
    
                if (targetCol) {
                    targetCol.style.display = 'block';
                    targetCol.style.maxWidth = '350px';
                    targetCol.style.margin = '0';
                }
            } else {
                // Show all columns if no filter or 'all'
                document.querySelectorAll('.col-md-4').forEach(col => {
                    col.style.display = 'block';
                    col.style.maxWidth = '';
                    col.style.margin = '';
                });
            }
    
            // Update heading
            const heading = document.getElementById('ContentUpdate');
            if (heading) {
                heading.textContent = filterMap[filterType] || 'Total Contractor Renewals';
            }
        };
    
        // Apply initial filter from URL
        if (filterParam && filterMap[filterParam]) {
            updateBoxesByFilter(filterParam);
        } else {
            updateBoxesByFilter('all');
        }
    
        // Click handler function
        const contractorClickHandler = (buttonId, filterType, headingText) => {
            const btn = document.getElementById(buttonId);
            if (btn) {
                btn.addEventListener('click', () => {
                    window.location.href = '<?= site_url("ContractorsReneval") ?>?filter=' + filterType;
                });
            }
        };
    
        // Set up click handlers
        contractorClickHandler('BtnTotalRenewalVal', 'total', 'Total Renewals');
        contractorClickHandler('Btn3MonRenewalVal', 'threemonths', '3 Months Renewal Contractors');
        contractorClickHandler('Btn6MonRenewalVal', 'sixmonths', '6 Months Renewal Contractors');

    
    //  document.querySelectorAll('.notify-bell').forEach(el => {
    //   el.addEventListener('click', function (e) {
    //     e.preventDefault();
    
    //     const contractorId = this.getAttribute('data-id');
    //     const contractorName = this.getAttribute('data-name');
    
    //     Swal.fire({
    //       title: 'Are you sure?',
    //       text: "Send reminder to Company Name: " + contractorName,
    //       icon: 'question',
    //       showCancelButton: true,
    //       confirmButtonText: 'Yes, send it!',
    //       cancelButtonText: 'Cancel'
    //     }).then((result) => {
    //       if (result.isConfirmed) {
    //         // Send AJAX request
    //         $.ajax({
    //           url: '/contractors/notify', // Adjust to your route
    //           type: 'POST',
    //           data: {
    //             contractorId: contractorId
    //           },
    //           xhrFields: {
    //             withCredentials: true
    //           },
    //           headers: {
    //             'X-Requested-With': 'XMLHttpRequest'
    //           },
    //           crossDomain: true,
    //           success: function (response) {
                 
    //             Swal.fire({
    //               icon: response.status,
    //               title: response.status === 'success' ? 'Reminder Sent!' : 'Reminder not Sent',
    //               text: response.message || 'The contractor has been successfully reminded.'
    //             }).then(() => {
    //               location.reload();
    //             });
    //           },
    //           error: function (xhr) {
    //             let msg = 'Something went wrong.';
    //             if (xhr.responseJSON && xhr.responseJSON.message) {
    //               msg = xhr.responseJSON.message;
    //             }
    //             Swal.fire({
    //               icon: 'error',
    //               title: 'Error!',
    //               text: msg
    //             });
    //           }
    //         });
    //       }
    //     });
    //   });
    //  });
    document.querySelectorAll('.notify-bell').forEach(el => {
  el.addEventListener('click', function (e) {
    e.preventDefault();

    const contractorId = this.getAttribute('data-id');
    const contractorName = this.getAttribute('data-name');

    Swal.fire({
      title: 'Are you sure?',
      text: "Send reminder to Company Name: " + contractorName,
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Yes, send it!',
      cancelButtonText: 'Cancel'
    }).then((result) => {
      if (result.isConfirmed) {

        // Show loading while waiting for AJAX response
        Swal.fire({
          title: 'Sending Reminder...',
          text: 'Please wait...',
          allowOutsideClick: false,
          allowEscapeKey: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });

        // Send AJAX request
        $.ajax({
          url: '/contractors/notify',
          type: 'POST',
          data: {
            contractorId: contractorId
          },
          xhrFields: {
            withCredentials: true
          },
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          },
          crossDomain: true,
          success: function (response) {
            Swal.fire({
              icon: response.status,
              title: response.status === 'success' ? 'Reminder Sent!' : 'Reminder not Sent',
              text: ''
            }).then(() => {
              location.reload();
            });
          },
          error: function (xhr) {
            let msg = 'Something went wrong.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
              msg = xhr.responseJSON.message;
            }
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: msg
            });
          }
        });

      }
    });
  });
});





  });
</script>


 

 

    