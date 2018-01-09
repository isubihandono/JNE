<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>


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
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'adminlte/dist/css/AdminLTE.min.css');?>">


<h1><?php echo lang('change_password_heading');?></h1>



<section class="content"> 
<div class="box">
      <div class="box-header with-border">
        <h3 class="box-title">Change User Password</h3>
        <div class="box-tools pull-right">
          <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
            <i class="fa fa-minus"></i></button>
          <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
            <i class="fa fa-times"></i></button>
        </div>
      </div>

      <div class="row" style="margin-bottom: 10px padding-top:10px">
        <div class="col-md-12 text-center" style="width: 99%; padding-top: 10px;">
            <div id="infoMessage"><?php echo $message;?></div>
        </div>
      </div>
      
      <div class="box-body">

<?php echo form_open("auth/change_password");?>

      <p>
            <?php echo lang('change_password_old_password_label', 'old_password');?> <br />
            <?php echo form_input($old_password);?>
      </p>

      <p>
            <label for="new_password"><?php echo sprintf(lang('change_password_new_password_label'), $min_password_length);?></label> <br />
            <?php echo form_input($new_password);?>
      </p>

      <p>
            <?php echo lang('change_password_new_password_confirm_label', 'new_password_confirm');?> <br />
            <?php echo form_input($new_password_confirm);?>
      </p>

      <?php echo form_input($user_id);?>
      <p><?php echo form_submit('submit', lang('change_password_submit_btn'), array('class'=>'btn btn-primary'));
            echo anchor('dashboard', 'Dashboard', array('class'=>'btn btn-danger','role'=>'button'));?>
      </p>


<?php echo form_close();?>
      </div>
</div>

</section>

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