 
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
          <div class="row align-items-center mb-3">
  <div class="col-sm-6">
    <h1 class="m-0">Analytics Dashboard</h1>
  </div>
  <div class="col-sm-6 d-flex justify-content-end">
    <!-- Button with printer icon -->
    <button class="btn btn-outline-dark print-button" onclick="printChart()">
  <i class="fas fa-print"></i> Print
</button>



  </div>
</div>

<!--  <div class="dashboard-header p-3 mb-3 d-flex justify-content-between align-items-center">-->
<!--    <h1 class="dashboard-title mb-0">ANALYTICS DASHBOARD</h1>-->
<!--    <button class="btn btn-outline-dark print-button" onclick="printChart()">-->
<!--        <i class="fas fa-print"></i> Print-->
<!--    </button>-->
<!--</div>-->


          <!-- /.col -->
                <?php
                 // pr($tenderData);
               // pr($tenderData);
              //   pr($tender_initiation);
              
                ?>
            
           
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

  
    <!-- Main content -->
    <section class="content">
      <div class="row">
        
                       <div class="container-fluid">
                            <div class="col-lg-12 col-xs-12">
                           <div class="row">
                
  <?php $validation = \Config\Services::validation(); 

 
    if($validation->getErrors()){
        $v_errors = $validation->getErrors();
       foreach($v_errors as $v){ ?>
            <div class='alert alert-danger mt-2'>
              <?=$v;?> 
           </div>
           
      <?php }   }
    ?>
              
 
 


 
<div class="row d-none">
     
    <div class="col-md-6">
        <select name="reportName" id="reportName" class="form-control">
            <option value="">Select Report</option>
             <option value="golist">List of Contractors</option>

 <option value="golist">List of Gos</option>
 <option value="tenderlist">List of Tenders</option>
 <option value="golist">List of Contractors by Tender</option>

 <option value="golist">List of Tenders applied</option>
 <option value="golist">List of Contractors applied by Tender</option>

 <option value="golist">List of Tenders Awarded</option>
 <option value="golist">List of Tenders with contractor evaluation</option>

        </select>
        </div>
        
         <div class="col-md-6">
        <select name="reportType" id="reportType" class="form-control">
            <option value="">Select Report Type</option>
            <option value="table">Table</option>
            <option value="chart">Chart</option>
        </select>
        </div>
        </div>
        <div class="row d-none">
     <form action="" method="get" id="contractorsFilter">
           <div class="row">    <div class="col-md-12" id="contractors">
                    <div class="row">
            <div class="col-md-3" >
             
                    <label>By Status</label>
          <?=populateDropdown('status','statusid','status_text');?>
        </div>
    <div class="col-md-3" >
          <label>By Community</label>
         
             <?=populateDropdown('community','community_id','community_name');?>
        </div> 
        <div class="col-md-3" >
              <label>By Caste</label>
         <?=populateDropdown('caste','caste_id','caste_name');?>
        </div> 
        <div class="col-md-3" >
              <label>By Division</label>
         <?=populateDropdown('divisions','division_id','division_name');?>
        </div> 
        <div class="col-md-3" >
             <label>By District</label>
          <?=populateDropdown('districts','district_id','district_name');?>
        </div> 
          <div class="col-md-3" >
             <label>By Category</label>
         <?=populateDropdown('contractor_category','category_id','category_name');?>
        </div> 
        <div class="col-md-3" >
             <label>By Class</label>
       <?=populateDropdown('contractor_class','class_id','class_name');?>
        </div> 
          
        <div class="col-md-3" >
             <label>By Gender</label>
         <?=populateDropdown('gender','gender_id','gender');?>
        </div> 
         <div class="col-md-12" ><br>
        <button type="submit" class="btn btn-info btn-block" name="filterContractors">Filter</button><br>
        </div>
        </div>
        
 </div>
  
 </div>

 </form>
 </div>

                      
<div class="row">
    <?php  //pr($districts); ?>
    
    
        

 <div class="col-md-6">
<div class="card card-success">
<div class="card-header">
<h3 class="card-title">Tenders</h3>
<div class="card-tools">
  <div class="dropdown">
    <button class="btn btn-tool dropdown-toggle" type="button" id="downloadMenutender" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
      <i class="fa-solid fa-bars"></i>
    </button>
    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="downloadMenutender">
      <a class="dropdown-item" href="#" onclick="downloadChartTender('png')" style="color: black;">Download PNG</a>
      <a class="dropdown-item" href="#" onclick="downloadChartTender('pdf')" style="color: black;">Download PDF</a>
    </div>
  </div>
</div>

</div>
<div class="card-body">
     <!--<div id="tenderchart11"></div>-->
     <!-- Chart Container -->
<div id="tenderchart11"></div>

<!-- Total Count Shown Below -->
<div style="text-align: center; font-size: 18px; font-weight: bold;">
  Total: <?= ($initiated ?? 0) + ($submitted ?? 0) + ($awarded ?? 0) ?>
</div>

</div>

</div>

</div>


<div class="col-md-6">
<div class="card card-success">
<div class="card-header">
<h3 class="card-title">Contractors</h3>
<div class="card-tools">
  <div class="dropdown">
    <button class="btn btn-tool dropdown-toggle" type="button" id="downloadMenuContractors" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
      <i class="fa-solid fa-bars"></i>
    </button>
    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="downloadMenuContractors">
      <a class="dropdown-item" href="#" onclick="downloadContractorChart('png')" style="color: black;">Download PNG</a>
      <a class="dropdown-item" href="#" onclick="downloadContractorChart('pdf')" style="color: black;">Download PDF</a>
    </div>
  </div>
</div>

</div>
<div class="card-body">
     <div id="donutchart11"></div>
     <div id="total-count" style="margin-top: 10px; font-size: 18px; font-weight: bold; text-align: center;">
  Total: <?= ($Acontractors ?? 0) + ($INAcontractors ?? 0) ?>
</div>
</div>

</div></div>


 <div class="col-md-6 columnchart">
<div class="card card-success">
<div class="card-header">
<h3 class="card-title">Govt Orders</h3>
<div class="card-tools">
  <div class="dropdown">
    <button class="btn btn-tool dropdown-toggle" type="button" id="downloadMenugovt" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
      <i class="fa-solid fa-bars"></i>
    </button>
    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="downloadMenugovt">
      <a class="dropdown-item" href="#" onclick="downloadgovtChart('png')" style="color: black;">Download PNG</a>
      <a class="dropdown-item" href="#" onclick="downloadgovtChart('pdf')" style="color: black;">Download PDF</a>
    </div>
  </div>
</div>
</div>
<div class="card-body">
    <div id="donutchart22"></div>
    <div id="total-count" style="margin-top: 10px; font-size: 18px; font-weight: bold; text-align: center;">
  Total: <?= ($AGO ?? 0) + ($INAGO ?? 0) ?>
</div>
</div>

</div></div>
    <div class="col-md-6 columnchart">
<div class="card card-success">
<div class="card-header">
<h3 class="card-title">Users</h3>
<div class="card-tools">
  <div class="dropdown">
    <button class="btn btn-tool dropdown-toggle" type="button" id="downloadMenuusers" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
      <i class="fa-solid fa-bars"></i>
    </button>
    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="downloadMenuusers">
      <a class="dropdown-item" href="#" onclick="downloadusersChart('png')" style="color: black;">Download PNG</a>
      <a class="dropdown-item" href="#" onclick="downloadusersChart('pdf')" style="color: black;">Download PDF</a>
    </div>
  </div>
</div>
</div>
<div class="card-body">
    <!--<div id="tenderchart22"></div>-->
   <div id="tenderchart22"></div>

<!-- Total Count Shown Outside the Chart -->
<div id="total-count" style="margin-top: 10px; font-size: 18px; font-weight: bold; text-align: center;">
  Total: <?= (($AU ?? 0) + ($INAU ?? 0)) - 1 ?>
</div>


</div>

</div></div>

 



</div></div>
</div></div></div></section></div>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<style>
.print-button:hover {
    background-color: #28a745;
    color: white;
    border-color: #28a745;
}
</style>


<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script> 

var options = {
  chart: {
    height: 350,
    type: 'polarArea'
  },
  series: [<?= ($initiated ?? 0) ?>, <?= ($submitted ?? 0) ?>, <?= ($awarded ?? 0) ?>],
  labels: ['Initiated', 'Submitted', 'Awarded'],
  colors: ['#007bff', '#28a745', '#ffc107'],
  dataLabels: {
    enabled: true,
    style: {
      fontSize: '16px',
      fontWeight: 'bold',
      colors: ['#000']
    },
    formatter: function (val, opts) {
      return opts.w.config.series[opts.seriesIndex]; // actual count
    }
  },
  legend: {
    show: true,
    position: 'right'
  },
  stroke: {
    colors: ['#fff']
  },
  fill: {
    opacity: 0.9
  },
  responsive: [{
    breakpoint: 480,
    options: {
      chart: {
        width: 200
      },
      legend: {
        position: 'bottom'
      }
    }
  }]
};

var chart = new ApexCharts(document.querySelector("#tenderchart11"), options);
chart.render();


 var donutoptions = {
  series: [<?= ($Acontractors ?? 0) ?>, <?= ($INAcontractors ?? 0) ?>],
  labels: ['Active', 'Inactive'],
  chart: {
    type: 'donut',
    height: 350
  },
  fill: {
    colors: ['#28a745', '#dc3545']
  },
  dataLabels: {
    enabled: true,
    formatter: function (val, opts) {
      // Show actual count instead of percent
      return opts.w.config.series[opts.seriesIndex];
    },
    style: {
      fontSize: '16px',
      fontWeight: 'bold',
      colors: ['#fff']
    },
    dropShadow: {
      enabled: true,
      top: 0,
      left: 0,
      blur: 3,
      color: '#000',
      opacity: 1
    }
  },
  plotOptions: {
    pie: {
      donut: {
        labels: {
          show: true,
          name: {
            show: true
          },
          value: {
            show: true,
            fontSize: '16px',
            fontWeight: 600,
            color: '#000', // center value color (optional)
            formatter: function (val, opts) {
              return opts.w.config.series[opts.seriesIndex];
            }
          },
          total: {
            show: true,
            label: 'Total',
            fontSize: '18px',
            fontWeight: 600,
            color: '#000', // center total color
            formatter: function () {
              return <?= ($Acontractors ?? 0) ?> + <?= ($INAcontractors ?? 0) ?>;
            }
          }
        }
      }
    }
  },
  legend: {
    show: true,
    position: 'right'
  },
  stroke: {
    colors: ['#fff']
  },
  responsive: [{
    breakpoint: 480,
    options: {
      chart: {
        width: 200
      },
      legend: {
        position: 'bottom'
      }
    }
  }]
};

var donutchart = new ApexCharts(document.querySelector("#donutchart11"), donutoptions);
donutchart.render();


var donutoptions1 = {
  series: [<?= ($AGO ?? 0) ?>, <?= ($INAGO ?? 0) ?>],
  labels: ['Active', 'Inactive'],
  chart: {
    type: 'donut',
    height: 350
  },
  fill: {
    colors: ['#28a745', '#dc3545']
  },
  dataLabels: {
    enabled: true,
    formatter: function (val, opts) {
      // Show actual count instead of percent
      return opts.w.config.series[opts.seriesIndex];
    },
    style: {
      fontSize: '16px',
      fontWeight: 'bold',
      colors: ['#fff']
    },
    dropShadow: {
      enabled: true,
      top: 0,
      left: 0,
      blur: 3,
      color: '#000',
      opacity: 1
    }
  },
  plotOptions: {
    pie: {
      donut: {
        labels: {
          show: true,
          name: {
            show: true
          },
          value: {
            show: true,
            fontSize: '16px',
            fontWeight: 600,
            color: '#000', // center value color (optional)
            formatter: function (val, opts) {
              return opts.w.config.series[opts.seriesIndex];
            }
          },
          total: {
            show: true,
            label: 'Total',
            fontSize: '18px',
            fontWeight: 600,
            color: '#000', // center total color
            formatter: function () {
              return <?= ($AGO ?? 0) ?> + <?= ($INAGO ?? 0) ?>;
            }
          }
        }
      }
    }
  },
  legend: {
    show: true,
    position: 'right'
  },
  stroke: {
    colors: ['#fff']
  },
  responsive: [{
    breakpoint: 480,
    options: {
      chart: {
        width: 200
      },
      legend: {
        position: 'bottom'
      }
    }
  }]
};

var donutchart1 = new ApexCharts(document.querySelector("#donutchart22"), donutoptions1);
donutchart1.render();


var tenderoptions1 = {
  series: [<?= max(0, ($AU ?? 1) - 1); ?>, <?= ($INAU ?? 0); ?>],
  labels: ['Active', 'Inactive'],
  chart: {
    type: 'polarArea',
    height: 350
  },
  colors: ['#28a745', '#dc3545'], // Green for Active, Red for Inactive
  stroke: {
    colors: ['#eee']
  },
  fill: {
    opacity: 0.9
  },
  dataLabels: {
    enabled: true,
    style: {
      fontSize: '14px',
      fontWeight: 'bold',
      colors: ['#000']
    },
    formatter: function (val, opts) {
      return opts.w.config.series[opts.seriesIndex]; // show actual count
    }
  },
  legend: {
    position: 'right'
  },
  responsive: [{
    breakpoint: 480,
    options: {
      chart: {
        width: 200
      },
      legend: {
        position: 'bottom'
      }
    }
  }]
};


var tenderchart1 = new ApexCharts(document.querySelector("#tenderchart22"), tenderoptions1);
tenderchart1.render();

function printChart() {
    const cards = document.querySelectorAll('.card.card-success');
    const promises = [];

    cards.forEach(card => {
        const chartArea = card.querySelector('.card-body');
        promises.push(html2canvas(chartArea));
    });

    Promise.all(promises).then(canvases => {
        let html = `
            <html>
            <head>
                <title>Print Charts</title>
                <style>
                    body {
                        font-family: sans-serif;
                        text-align: center;
                        padding: 20px;
                    }
                    h2 {
                        margin-top: 30px;
                        font-size: 18px;
                        font-weight: bold;
                    }
                    img {
                        max-width: 90%;
                        margin-bottom: 10px;
                    }
                    .page-break {
                        page-break-after: always;
                    }
                </style>
            </head>
            <body>
        `;

        cards.forEach((card, i) => {
            const title = card.querySelector('.card-title')?.innerText || `Chart ${i + 1}`;
            const dataURL = canvases[i].toDataURL();
            html += `
                <div class="page-break">
                    <h2>${title}</h2>
                    <img src="${dataURL}" />
                </div>
            `;
        });

        html += `</body></html>`;

        const win = window.open('', '_blank', 'width=1000,height=800');
        win.document.write(html);
        win.document.close();

        win.onload = function () {
            win.focus();
            win.print();
        };
    }); 
}

async function downloadChartTender(type) {
    const chartCard = document.querySelector('.card.card-success'); // Adjust if needed
    const dropdownMenu = document.querySelector('#downloadMenutender').nextElementSibling;

    // Temporarily hide dropdown to avoid capturing it
    dropdownMenu.style.display = 'none';

    try {
      const canvas = await html2canvas(chartCard, {
        useCORS: true,
        scale: 2
      });

      if (type === 'png') {
        const link = document.createElement('a');
        link.href = canvas.toDataURL('image/png');
        link.download = 'Tenders_chart.png';
        link.click();
      } else if (type === 'pdf') {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF('p', 'pt', 'a4');
        const imgData = canvas.toDataURL('image/png');
        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

        pdf.addImage(imgData, 'PNG', 20, 20, pdfWidth - 40, pdfHeight);
        pdf.save('Tenders_chart.pdf');
      }
    } catch (err) {
      console.error("Error generating download:", err);
    } finally {
      dropdownMenu.style.display = '';
    }
  }

async function downloadContractorChart(type) {
    const chartCard = document.querySelector('#donutchart11').closest('.card.card-success');
    const dropdownMenu = document.querySelector('#downloadMenuContractors').nextElementSibling;

    dropdownMenu.style.display = 'none'; // Hide dropdown during capture

    try {
      const canvas = await html2canvas(chartCard, {
        useCORS: true,
        scale: 2
      });

      if (type === 'png') {
        const link = document.createElement('a');
        link.href = canvas.toDataURL('image/png');
        link.download = 'Contractors_chart.png';
        link.click();
      } else if (type === 'pdf') {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF('p', 'pt', 'a4');
        const imgData = canvas.toDataURL('image/png');
        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

        pdf.addImage(imgData, 'PNG', 20, 20, pdfWidth - 40, pdfHeight);
        pdf.save('Contractors_chart.pdf');
      }
    } catch (err) {
      console.error("Download error:", err);
    } finally {
      dropdownMenu.style.display = ''; // Show dropdown again
    }
  }

async function downloadgovtChart(type) {
    const chartCard = document.querySelector('#donutchart22').closest('.card.card-success');
    const dropdownMenu = document.querySelector('#downloadMenugovt').nextElementSibling;

    dropdownMenu.style.display = 'none'; // Hide dropdown during capture

    try {
      const canvas = await html2canvas(chartCard, {
        useCORS: true,
        scale: 2
      });

      if (type === 'png') {
        const link = document.createElement('a');
        link.href = canvas.toDataURL('image/png');
        link.download = 'Govt_Orders_chart.png';
        link.click();
      } else if (type === 'pdf') {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF('p', 'pt', 'a4');
        const imgData = canvas.toDataURL('image/png');
        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

        pdf.addImage(imgData, 'PNG', 20, 20, pdfWidth - 40, pdfHeight);
        pdf.save('Govt_Orders_chart.pdf');
      }
    } catch (err) {
      console.error("Download error:", err);
    } finally {
      dropdownMenu.style.display = ''; // Show dropdown again
    }
  }
  
  async function downloadusersChart(type) {
    const chartCard = document.querySelector('#tenderchart22').closest('.card.card-success');
    const dropdownMenu = document.querySelector('#downloadMenuusers').nextElementSibling;

    dropdownMenu.style.display = 'none'; // Hide dropdown during capture

    try {
      const canvas = await html2canvas(chartCard, {
        useCORS: true,
        scale: 2
      });

      if (type === 'png') {
        const link = document.createElement('a');
        link.href = canvas.toDataURL('image/png');
        link.download = 'Users_chart.png';
        link.click();
      } else if (type === 'pdf') {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF('p', 'pt', 'a4');
        const imgData = canvas.toDataURL('image/png');
        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

        pdf.addImage(imgData, 'PNG', 20, 20, pdfWidth - 40, pdfHeight);
        pdf.save('Users_chart.pdf');
      }
    } catch (err) {
      console.error("Download error:", err);
    } finally {
      dropdownMenu.style.display = ''; // Show dropdown again
    }
  }
  
  
</script>
           
                            