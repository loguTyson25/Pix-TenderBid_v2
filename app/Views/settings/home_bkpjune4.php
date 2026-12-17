 <!--sidebar-->
 <?php echo view('common/sidebar'); ?>
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-5">
            <h1 class="m-0">Configure Application Variables</h1>
          </div><!-- /.col -->
                    <div class="col-sm-5">
             
          </div><!-- /.col -->
           <div class="col-sm-2">
              
          </div><!-- /.col -->
          
           
           
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

 
    <!-- Main content -->
    <section class="content">
      <div class="row">
          <div class="col-md-3 text-sm">
          <div class="card card-info">
<div class="card-header">
<h3 class="card-title">EMD & SD</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
</div>
</div>
<div class="card-body p-0">
<table class="table">
<thead>
<tr>
<th>Name</th>
<th>Value</th>
<th></th>
</tr>
</thead>
<tbody>
    <?php
 
    foreach($appVariables as $av): ?>
<tr>
<td><?=$av->varname;?></td>
<td><?=$av->value1;?></td>
<td class="text-right py-0 align-middle">
<div class="btn-group btn-group-xs">
<a href="#" class="btn btn-info btn-xs"><i class="fas fa-pencil"></i></a>

</div>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

</div>
           </div>
           
           
            <div class="col-md-5 text-sm">
          <div class="card card-info">
<div class="card-header">
<h3 class="card-title">Classes & category</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
</div>
</div>
<div class="card-body p-0">
<table class="table">
<thead>
<tr>
<th>Class Type</th>
<th>Category</th>
<th>Min Amount</th>
<th>Max Amount</th>
<th></th>
</tr>
</thead>
<tbody>
    <?php
 
    foreach($classes1 as $cl): ?>
<tr>
<td><?=$cl->class_name;?></td>
<td><?=$cl->category_name;?></td>
<td><?=$cl->mini;?></td>
<td><?=$cl->maxi;?></td>
<td class="text-right py-0 align-middle">
<div class="btn-group btn-group-xs">
<a href="#" class="btn btn-info btn-xs"><i class="fas fa-pencil"></i></a>

</div>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

</div>
           </div>
             <!--Bid type-->
           <div class="col-md-4 text-sm">
          <div class="card card-info">
<div class="card-header">
<h3 class="card-title">Bid Type</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
</div>
</div>
<div class="card-body p-0">
<table class="table">
<thead>
<tr>
<th>Bid type</th>
 
<th></th>
</tr>
</thead>
<tbody>
    <?php
 
    foreach($bidType as $bt): ?>
<tr>
<td><?=$bt->bid_type;?></td>
 
<td class="text-right py-0 align-middle">
<div class="btn-group btn-group-xs">
<a href="#" class="btn btn-info btn-xs"><i class="fas fa-pencil"></i></a>

</div>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

</div>
           </div>
           <!--Work type-->
           <div class="col-md-6 text-sm d-none">
          <div class="card card-info">
<div class="card-header">
<h3 class="card-title">Work Type</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
</div>
</div>
<div class="card-body p-0">
<table class="table">
<thead>
<tr>
<th>Work type</th>
 
<th></th>
</tr>
</thead>
<tbody>
    <?php
 
    foreach($worktype as $wt): ?>
<tr>
<td><?=$wt->work_type_main;?></td>
 
<td class="text-right py-0 align-middle">
<div class="btn-group btn-group-xs">
<a href="#" class="btn btn-info btn-xs"><i class="fas fa-pencil"></i></a>

</div>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

</div>
           </div>
           
           
            <!--Sub Work type-->
           <div class="col-md-6 text-sm">
          <div class="card card-info">
<div class="card-header">
<h3 class="card-title">Work Type</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
</div>
</div>
<div class="card-body p-0">
<table class="table">
<thead>
<tr>
    <th>Work type</th>
<th>Category</th>
 
<th></th>
</tr>
</thead>
<tbody>
    <?php
 
    foreach($subworktype as $swt): ?>
<tr>
    <td><?=$swt->work_type_sub;?></td>
<td><?=$swt->work_type_main;?></td>
 
<td class="text-right py-0 align-middle">
<div class="btn-group btn-group-xs">
<a href="#" class="btn btn-info btn-xs"><i class="fas fa-pencil"></i></a>

</div>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

</div>
           </div>
      <!--Divisions-->
         <div class="col-md-6 text-sm">
          <div class="card card-info">
<div class="card-header">
<h3 class="card-title">Divisions</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
</div>
</div>
<div class="card-body p-0">
<table class="table">
<thead>
<tr>
<th>Division name</th>
 
<th></th>
</tr>
</thead>
<tbody>
    <?php
 
    foreach($divisions as $dv): ?>
<tr>
<td><?=$dv->division_name;?></td>
 
<td class="text-right py-0 align-middle">
<div class="btn-group btn-group-xs">
<a href="#" class="btn btn-info btn-xs"><i class="fas fa-pencil"></i></a>

</div>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

</div>
           </div>
           
           
             <!--Districts-->
         <div class="col-md-6 text-sm">
          <div class="card card-info">
<div class="card-header">
<h3 class="card-title">Districts</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
</div>
</div>
<div class="card-body p-0">
<table class="table">
<thead>
<tr>
<th>District name</th>
 <th>Division name</th>
<th></th>
</tr>
</thead>
<tbody>
    <?php
 
    foreach($districts as $dt): ?>
<tr>
<td><?=$dt->district_name;?></td>
 <td><?=$dt->division_name;?></td>
<td class="text-right py-0 align-middle">
<div class="btn-group btn-group-xs">
<a href="#" class="btn btn-info btn-xs"><i class="fas fa-pencil"></i></a>

</div>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

</div>
           </div>
           
           
           
       </div>                
    </section>
    <!-- /.content -->
 
  <!-- /.content-wrapper -->
   
 </div>
</div>
<!-- ./wrapper -->