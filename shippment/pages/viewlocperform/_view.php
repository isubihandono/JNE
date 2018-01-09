<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>



<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Trace Details | <!-- <?=$sConnote;?> --></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'bootstrap/dist/css/bootstrap.min.css');?>">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'font-awesome/css/font-awesome.min.css');?>">
  <!-- Ionicons -->
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'ionicons/css/ionicons.min.css');?>">


  

  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'datatables/dataTables.bootstrap.css');?>">
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'datatables/extensions/Scroller/css/dataTables.scroller.min.css');?>">
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'select2/select2.min.css');?>">
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'bootstrap-datepicker/css/bootstrap-datepicker.min.css');?>">

  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'adminlte/dist/css/AdminLTE.min.css');?>">
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'adminlte/dist/css/skins/skin-blue.css');?>">


  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
<body class="hold-transition skin-blue layout-top-nav">
<div class="wrapper">

  <header class="main-header">
    <nav class="navbar navbar-static-top">
      <div class="container">
        <div class="navbar-header">
          <!-- <a href="#" class="navbar-brand"><b>Admin</b>LTE</a> -->
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
            <i class="fa fa-bars"></i>
          </button>
        </div>

               <!-- /.navbar-custom-menu -->
      </div>
      <!-- /.container-fluid -->
    </nav>
  </header>
  <!-- Full Width Column -->
  <div class="content-wrapper">
    <div class="container">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <h1>
          <!-- <?=' '.$sConnote;?> -->
          <small>Data Details</small>
        </h1>

      </section>

      <!-- Main content -->
      <section class="content">
        
      <div class="box">

        <div class="box-header with-border">
          <h3 class="box-title">Actions</h3>
          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fa fa-times"></i></button>
          </div>
        </div>

        <div class="box-body">
          <div class="row" style="margin-bottom: 10px padding-top:10px">
            <div class="col-md-12 text-center" style="width: 99%; padding-top: 10px;">
                <div id="the-message"></div>
            </div>
          <div class="col-md-7">

          
            </div>

            <div class="col-md-5">
              <div class="col-md-12 text-right" style="width: 99%; padding-top: 10px;">
                <button type="button" onclick="create_action()" class=" btn btn-primary">Create</button>
              </div>
            </div>

            <div class="col-md-12" style="width: 99%; padding-top: 10px;">
        
        <table class="table table-bordered table-striped" id="oprtraceshpinstruction">
          <thead>
              <tr>
                <th width="2px">No</th>
                <th width="45%">Instructions / Actions</th>
                <th>Date Time</th>
                <th>Users</th>
                <th>Group Member</th>
                <th>Station</th>
              </tr>
          </thead>      
         </table>


            </div>
          </div>


        </div>
        <!-- /.box-body -->
        <div class="box-footer">

        </div>
        <!-- /.box-footer-->
      </div>



      </section>
      <!-- /.content -->
    </div>
    <!-- /.container -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 1.0.0
    </div>
    <strong>Copyright &copy; 2017 <a href="http://jne.co.id/id/beranda" target="popup" onclick="window.open('http://jne.co.id/id/beranda')">Niaga Elok Tangerang</a>.</strong> All rights
    reserved.
  </footer>

</div>
<!-- ./wrapper -->







<div class="modal fade bd-example-modal-lg" id="modal_form" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">


            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">Create Actions</h3>
            </div>

            <div class="modal-body">
                <form action="#" id="fCreateaction" class="form-vertical">
                  
                    <div class="container-fluid">
                        <div class="form-group">
                          <input type="hidden" name="txtactconnote" id="txtactconnote">
                            <div class="form-group col-md-12">
                              <label for="txtinstruction" class="col-form-label">Instructions</label>                              
                              <textarea class="form-control" rows="5" id="txtinstruction" name="txtinstruction" placeholder="Instructions"></textarea>
                            </div>                        
                        </div>
                    </div>
                </form>
            </div>
                

            <div class="modal-footer">
                <button type="button" id="btnSave" onclick="save_insaction()" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>




<!-- jQuery 2.2.3 -->
<script src="<?= base_url(ASSET_VENDOR_PATH.'jquery/jquery-3.1.1.min.js');?>"></script>
 <!-- Bootstrap 3.3.6 -->
<script src="<?= base_url(ASSET_VENDOR_PATH.'bootstrap/dist/js/bootstrap.min.js');?>"></script>
<!-- SlimScroll -->
<script src="<?= base_url(ASSET_VENDOR_PATH.'slimScroll/jquery.slimscroll.min.js');?>"></script>
<!-- FastClick -->
<script src="<?= base_url(ASSET_VENDOR_PATH.'fastclick/fastclick.min.js');?>"></script>


<script src="<?= base_url(ASSET_VENDOR_PATH.'datatables/jquery.dataTables.js');?>"></script>
<script src="<?= base_url(ASSET_VENDOR_PATH.'datatables/dataTables.bootstrap.min.js');?>"></script>
<script src="<?= base_url(ASSET_VENDOR_PATH.'datatables/extensions/Scroller/js/dataTables.scroller.min.js');?>"></script>
<script src="<?= base_url(ASSET_VENDOR_PATH.'select2/select2.full.min.js');?>"></script>
<script src="<?= base_url(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.js');?>"></script>
<script src="<?= base_url(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.date.extensions.js');?>"></script>
<script src="<?= base_url(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.extensions.js');?>"></script>
<script src="<?= base_url(ASSET_VENDOR_PATH.'bootstrap-datepicker/js/bootstrap-datepicker.min.js');?>"></script>
<script src="<?= base_url(ASSET_VENDOR_PATH.'moment/min/moment.min.js');?>"></script>

<!-- AdminLTE App -->
<script src="<?= base_url(ASSET_VENDOR_PATH.'adminlte/dist/js/app.js');?>"></script>

<script src="<?= base_url(ASSET_APP_PATH.'HudpZyG'.$this->config->item('min').'.js?v='.$this->config->item('appver'));?>"></script>

                                  



</body>
</html>
