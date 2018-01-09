
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Cargo Checklist | Log in</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'bootstrap/dist/css/bootstrap.min.css');?>">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'font-awesome/css/font-awesome.min.css');?>">
  <!-- Ionicons -->
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'ionicons/css/ionicons.min.css');?>">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'adminlte/dist/css/AdminLTE.min.css');?>">
  <link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'adminlte/dist/css/skins/skin-blue.css');?>">

  <!-- iCheck -->
<!--   <link rel="stylesheet" href="../../plugins/iCheck/square/blue.css">
 --><link rel="stylesheet" href="<?= base_url(ASSET_VENDOR_PATH.'iCheck/square/blue.css');?>">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <b>Cargo Checklist</b>
  </div>
  <!-- /.login-logo -->
  <div class="login-box-body">
    <p class="login-box-msg">Sign in to start your session</p>
    <form action="login" method="post" accept-charset="utf-8">
      <div class="form-group has-feedback">
<!--         <input type="email" class="form-control" placeholder="Email">
 -->        <?php echo lang('login_identity_label', 'identity');?>
            <?php echo form_input($identity,'','class="form-control"');?>
      <?php echo form_hidden($this->security->get_csrf_token_name(),$this->security->get_csrf_hash());?>
        <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback">
<!--         <input type="password" class="form-control" placeholder="Password">
 -->
      <?php echo lang('login_password_label', 'password');?>
      <?php echo form_input($password,'','class="form-control"');?>
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>
      <div class="row">
        <div class="col-xs-8">
          <div class="checkbox icheck">
            <label>
              <input type="checkbox" id="remember" name="remember" value="1"> Remember Me
            </label>
          </div>
        </div>
        <!-- /.col -->
        <div class="col-xs-4">
<!--           <button type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button>
 -->    <?php echo form_submit('submit', lang('login_submit_btn'), array('class'=>'btn btn-primary btn-block btn-flat'));?>    
        </div>
        <!-- /.col -->
      </div>
    </form>

  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->

<!-- jQuery 2.2.3 -->
<script src="<?= base_url(ASSET_VENDOR_PATH.'jquery/jquery-3.1.1.min.js');?>"></script>
 <!-- Bootstrap 3.3.6 -->
<script src="<?= base_url(ASSET_VENDOR_PATH.'bootstrap/dist/js/bootstrap.min.js');?>"></script>
<!-- iCheck -->
<script src="<?= base_url(ASSET_VENDOR_PATH.'iCheck/icheck.min.js');?>"></script>

<script>
  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' // optional
    });
  });
</script>
</body>
</html>
