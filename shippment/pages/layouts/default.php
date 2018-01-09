<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>


<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title> Niaga Elok <?= $mytitle;?></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'/bootstrap/dist/css/bootstrap.min.css');?>">
    <!-- Font Awesome -->
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'/font-awesome/css/font-awesome.min.css');?>">
  <!-- Ionicons -->
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'/ionicons/css/ionicons.min.css');?>">
  <!-- Theme style -->

  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. --> 
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'adminlte/dist/css/skins/skin-blue.css');?>">

  
  <?php echo $this->layouts->print_css(); ?>

  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'adminlte/dist/css/AdminLTE.min.css');?>">

    <style>
        .word-table {
            border:1px solid black !important; 
            border-collapse: collapse !important;
            width: 100%;
        }
        .word-table tr th, .word-table tr td{
            border:1px solid black !important; 
            padding: 5px 10px;
        }
    </style>

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->


</head>

<?php

  if (ENVIRONMENT == 'production')
  {
    echo "<body class='sidebar-mini skin-blue fixed layout-boxed' oncontextmenu='return false'>";
  }
  else
  {
    echo "<body class='sidebar-mini skin-blue fixed layout-boxed'>";
  }
?>

<!--   <body class="sidebar-mini skin-red fixed layout-boxed" oncontextmenu="return false">
 -->  
<!-- Site wrapper -->
<div class="wrapper">

<?php include('header.php');?>
  <!-- =============================================== -->

<?php include('sidebar.php');?>

<!-- jQuery 2.2.3 -->
<script src="<?= base_url(ASSET_VENDOR_PATH.'jquery/jquery-3.1.1.min.js');?>"></script>

 <!-- Bootstrap 3.3.6 -->
<script src="<?= base_url(ASSET_VENDOR_PATH.'bootstrap/dist/js/bootstrap.min.js');?>"></script>
<!-- SlimScroll -->
<script src="<?= base_url(ASSET_VENDOR_PATH.'slimScroll/jquery.slimscroll.min.js');?>"></script>
<!-- FastClick -->
<script src="<?= base_url(ASSET_VENDOR_PATH.'fastclick/fastclick.min.js');?>"></script>
<!-- AdminLTE App -->
<script src="<?= base_url(ASSET_VENDOR_PATH.'adminlte/dist/js/app.js');?>"></script>
<script src="<?= base_url(ASSET_APP_PATH.'myapp.js');?>"></script>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <?=$page_name;?>
        <small><?=$page_desc;?></small>
      </h1>
      <ol class="breadcrumb">
<!--         <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
         <li><a href="#">Database</a></li>
         <li class="active">Buildings</li> -->
         <?php echo $breadcrumbs ?>
      </ol>
    </section>
    <?= $mycontent; ?>    
  </div>
  <!-- /.content-wrapper -->






<?php include('footer.php');?>
 
 

<script>
  
$(document).ready(function(e){
var url=window.location

$('.treeview-menu a').each(function(e)
{
    var link = $(this).attr('href');
    if(link==url)
    {
        $(this).parent('li').addClass('active');
        $(this).closest('.treeview').addClass('active');
    }
  });  
});
</script>

<?php echo $this->layouts->print_js(); ?>



</body>


</html>
