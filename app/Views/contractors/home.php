 <!--sidebar-->
 <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
 <style>
        body {
            font-family: 'Arial', sans-serif;
            padding: 0;
            background: #f9f9f9;
        }
        /*.chart-container {*/
        /*    width: 100%;*/
        /*    background: white;*/
        /*    padding: 20px;*/
        /*    border-radius: 12px;*/
        /*    box-shadow: 0 2px 8px rgba(0,0,0,0.1);*/
        /*}*/
        .chart-container {
    width: 100%;
    max-width: 100%;
    height: auto;
    max-height: 100vh;
    overflow-x: auto;
    overflow-y: hidden;
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    box-sizing: border-box;
}

#contractorChart {
    width: 100% !important;
    height: 500px !important; /* or dynamic based on label count */
    display: block;
} 

        .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_processing, .dataTables_wrapper .dataTables_paginate {
    color: #333;
    margin-right: 5px;
}
    </style>
 <?php echo view('common/sidebar'); 
  
  $db = db_connect();
  
 
 ?>

  <div class="content-wrapper" style="background-color:#FFFFFF !important;">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
                    <div class="col-sm-4">
             
          </div><!-- /.col -->
           <div class="col-sm-2 d-none">
              <a href="uploadContractors" class="btn btn-primary btn-block btn-sm"><i class="fa fa-upload" aria-hidden="true"></i> Upload Contractors</a>
          </div><!-- /.col -->
          <!--Karan-->
          <div class="col-sm-4">

            <?php if($this->session->login_type == 1) { ?>
            <a href="contractors/create" class="btn btn-primary btn-block btn-sm"><i class="fa fa-plus" aria-hidden="true"></i>
 Add New Contractor</a>
 <?php } ?>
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
<div class="col-lg-4 col-4 text-center">

<div class="small-box" style="background-color:#CB1DA6;">
<div class="inner">
    <a href="<?= site_url('ContractorsApproval?filter=total') ?>" style="text-decoration: none; Color: #ffffff;">

<h4>Total</h4>
<h3><span class="count"><?=$contractor_count?></span></h3>
</div>
<div class="icon">
<i class="fas fa-angle-right" ></i>

</div>
 </a>
</div>
</div>




<div class="col-lg-4 col-4 text-center">

<div class="small-box" style="background-color:#007bff;">
<div class="inner">
    <a href="<?= site_url('ContractorsApproval?filter=working') ?>" style="text-decoration: none; Color: #ffffff;">

<h4>Active</h4>
<h3><span class="count"><?=$workingContractorsCount?></span></h3>
</div>
<div class="icon">
<i class="fas fa-angle-right" ></i>

</div>
 </a>
</div>
</div>




<div class="col-lg-4 col-4 text-center">

<div class="small-box" style="background-color:#1DA13B;">
    
<div class="inner">
<a href="<?= site_url('ContractorsApproval?filter=approved') ?>" style="text-decoration: none; Color: #ffffff;">
    
<h4>Approved</h4>
<h3><span class="count"><?=$activeContractorsCount?><sup style="font-size: 20px"></sup></span></h3>

</div>

<div class="icon">
<i class="fas fa-angle-right" ></i>
</div>
 </a>
</div>
</div>

<div class="col-lg-4 col-4 text-center">

<div class="small-box" style="background-color:#F0B400;">
<div class="inner">
    <a href="<?= site_url('ContractorsApproval?filter=active') ?>" style="text-decoration: none; Color: #ffffff;">
<h4>Pending For Approval</h4>
<h3><span class="count"><?=$WaitingforApprovalContractorsCount?></span></h3>
</div>
<div class="icon">
<i class="fas fa-angle-right" ></i>
</div>
 </a>
</div>
</div>

<div class="col-lg-4 col-4 text-center">

<div class="small-box" style="background-color:#17A2B8;">
<div class="inner">
    <a href="<?= site_url('ContractorsReneval?filter=threemonths') ?>" style="text-decoration: none; Color: #ffffff;">
<h4> 3 Months Renewal</h4>
<h3><span class="count"><?=$threemntContractorsCount?><sup style="font-size: 20px"></sup></span></h3>

</div>
<div class="icon">
<i class="fas fa-angle-right" ></i>
</i>
</div>  
 </a> 
</div> 
</div>
<div class="col-lg-4 col-4 text-center">

<div class="small-box" style="background-color:#B415FF;">
<div class="inner">
<a href="<?= site_url('ContractorsReneval?filter=sixmonths') ?>" style="text-decoration: none; Color: #ffffff;">
<h4> 6 Months Renewal</h4>
<h3><span class="count"><?=$sixmntContractorsCount?><sup style="font-size: 20px"></sup></span></h3>

</div>
<div class="icon">
<i class="fas fa-angle-right" ></i>
</i>
</div>
 </a>
</div>
</div>
<div class="col-lg-4 col-4 text-center">

<div class="small-box" style="background-color:#FF2F43;">
<div class="inner">
    <a href="<?= site_url('ContractorsApproval?filter=blocked') ?>" style="text-decoration: none; Color: #ffffff;">
<h4>Blocked</h4>
<h3><span class="count"><?=$inactiveContractorsCount?><sup style="font-size: 20px"></sup></span></h3>

</div>
<div class="icon">
<i class="fas fa-angle-right" ></i>
</i>
</div>
 </a>
</div>
</div>

<div class="col-lg-4 col-4 text-center">

<div class="small-box" style="background-color:#626262;">
<div class="inner">
    <a href="<?= site_url('ContractorsApproval?filter=terminated') ?>" style="text-decoration: none; Color: #ffffff;">
<h4>Terminated</h4>
<h3><span class="count"><?=$TerminateContractorsCount?><sup style="font-size: 20px"></sup></span></h3>

</div>
<div class="icon">
<i class="fas fa-angle-right" ></i>
</i>
</div>
 </a>
</div>
</div>
<div class="col-lg-4 col-4 text-center">

<div class="small-box" style="background-color:#FF2F43;">
<div class="inner">
    <a href="<?= site_url('ContractorsApproval?filter=rejected') ?>" style="text-decoration: none; Color: #ffffff;">
<h4>Rejected</h4>
<h3><span class="count"><?=$RejectedContractorsCount?><sup style="font-size: 20px"></sup></span></h3>

</div>
<div class="icon">
<i class="fas fa-angle-right" ></i>
</i>
</div>
 </a>
</div>
</div>
</div> 
        <div class="row">

          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Contractors Count by Active/Inactive</h3>

             
              <div class="card-body table-responsive"> 
                  
                <table class="table table-head-fixed text-nowrap text-xs hover" id="contractorHome2">
                     
                  <thead>
                   
                    <tr>
                        <th>Division</th>
                        <th>District</th>
                        <th>Total</th>
                        <th>Active</th>
                        <th>Inactive</th>
                    </tr>
                  </thead>
                  <tbody>
                      <?php 
                     
 
                      foreach($contractor_summary as $con) {
                        
                      ?>
                    <tr class="text-center">

                      <td><?=$con['division_name'];?></td>
                      <td><?=$con['district_name'];?></td>
                      <td><?=$con['total_contractors'];?></td>
                      <td><?=$con['active_contractors'];?></td>
                      <td><?=$con['inactive_contractors'];?></td>
                    </tr>
                   <?php } ?>
                  </tbody>
                </table>
              </div>




              <!-- /.card-body -->
            </div>
              <div class="card-header">
                <h3 class="card-title">Contractors Count by Division/District</h3>

             
              <div class="card-body table-responsive"> 
                  
                <table class="table table-head-fixed text-nowrap text-xs hover" id="contractorHome1">
                     
                  <thead>
                   
                    <tr>
                      
                        <th>Division</th>
                        <th>District</th>
                        <th>Total</th>
                        <th>Approved</th>
                        <th>Pending For Approval</th>
                        <th>6 Month Renewal</th>
                        <th>3 Month Renewal</th>
                        <th>Blocked</th>
                        <th>Terminated</th>
                        <th>Rejected</th>
                    </tr>
                  </thead>
                  <tbody>
                      <?php 
                     
 
                      foreach($contractor_summary as $con) {
                        
                      ?>
                    <tr class="text-center">

                      <td><?=$con['division_name'];?></td>
                      
                      
                      <td><?=$con['district_name'];?></td>
                      <td><?=$con['total_contractors'];?></td>
                      <td><?=$con['approved_contractors'];?></td>
                      <td><?=$con['waiting_for_approval'];?></td>
                      <td><?=$con['renewal_due_6_month'];?></td>
                      
                      <td><?=$con['renewal_due_3_month'];?></td>
                      <td><?=$con['blocked_contractors'];?></td>
                      <td><?=$con['terminated_contractors'];?></td>
                        <td><?=$con['rejected_contractors'];?></td>
                    </tr>
                   <?php } ?>
                  </tbody>
                </table>
              </div>




              <!-- /.card-body -->
            </div>
            <div class="chart-container mb-3">
    <div class="d-flex align-items-center">
  <h2 class="mr-3">Contractors Count by Status</h2>

  <!-- Button with printer icon -->
  <button class="ml-auto" onclick="printChart()">
    <i class="fas fa-print"></i>
  </button>
</div>
    <canvas id="contractorChart"></canvas>
</div>
<script>
    const total = <?= $contractor_count ?>;
    Chart.register(ChartDataLabels);
    const data = {
        labels: [
            'Rejected',
            'Terminated',
            'Blocked',
            '6 Month Renewal',
            '3 Month Renewal',
            'Waiting For Approval',
            'Approved',
            'Total'
        ],
        datasets: [{
            label: 'Count',
            data: [
                <?= $RejectedContractorsCount ?>,
                <?= $TerminateContractorsCount ?>,
                <?= $inactiveContractorsCount ?>,
                <?= $sixmntContractorsCount ?>,
                <?= $threemntContractorsCount ?>,
                <?= $WaitingforApprovalContractorsCount ?>,
                <?= $activeContractorsCount ?>,
                <?= $contractor_count ?>
            ],
            backgroundColor: [
                '#8B4513',
                '#FF4C61',
                '#D633FF',
                '#00BCD4',
                '#FFC107',
                '#28A745',
                '#DA1DCA',
                '#007BFF'
            ],
            borderRadius: 20,
            barThickness: 25
        }]
    };

    const config = {
        type: 'bar',
        data: data,
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Count: ' + context.parsed.x;
                        }
                    }
                },
                title: {
                    display: false
                },
                datalabels: {
                anchor: 'end',
                align: 'right',
                color: '#000',
                font: {
                    size: 14,
                    weight: 'bold'
                },
                formatter: value => `${value}`
            }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Count'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Status'
                    }
                }
            }
        },
        plugins: [ChartDataLabels]
    };

    new Chart(
        document.getElementById('contractorChart'),
        config
    );
    
    let chartInstance;

function renderChart() {
    const ctx = document.getElementById('contractorChart').getContext('2d');

    // Optional: Set height based on data rows
    document.getElementById('contractorChart').height = data.labels.length * 50;

    // Destroy existing chart
    if (chartInstance) chartInstance.destroy();

    chartInstance = new Chart(ctx, config);
}

renderChart(); // Initial load

// 🔁 Redraw on window resize (helps with zoom too)
window.addEventListener('resize', () => {
    renderChart();
});


    // Function to print the chart
    function printChart() {
        const chartCanvas = document.getElementById('contractorChart');
        const chartImage = chartCanvas.toDataURL('image/png');
        
        const win = window.open('');
        win.document.write('<html><head><title>Contractors Count by Status</title></head><body>');
        win.document.write('<img src="' + chartImage + '" style="width: 100%;" />');
        win.document.write('</body></html>');
        
        win.document.close();
        
        win.onload = function() {
            win.focus();
            win.print();
            win.close();
        };
    }
        
        
</script>
            <!-- /.card -->
          </div>
        </div> 
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->