      <ul class="sidebar-menu">
        <li class="header">MAIN NAVIGATION</li>
        <li>
          <a href="<?= base_url('dashboard'); ?>">
            <i class="fa fa-dashboard"></i> <span>Home</span>
            <span class="pull-right-container">
              <small class="label pull-right bg-green">Hot</small>
            </span>
          </a>
        </li>

        <li class="treeview">
          <a href="#">
            <i class="fa fa-cog fa-spin fa-2x fa-fw"></i> <span>Master</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="<?= base_url('couriers'); ?>"><i class="fa fa-circle-o"></i> Courier</a></li>
          </ul>
        </li>

<li class="treeview">
          <a href="#">
            <i class="fa fa-empire"></i> <span>Database</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="<?= base_url('vendor'); ?>"><i class="fa fa-circle-o"></i> vendor</a></li>
            <li><a href="<?= base_url('contact'); ?>"><i class="fa fa-circle-o"></i> contact</a></li>
          </ul>
        </li>



        <li class="treeview">
          <a href="#">
            <i class="fa fa-lock"></i> <span>Permission</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="<?= base_url('grouplist'); ?>"><i class="fa fa-circle-o"></i> Group</a></li>
            <li><a href="<?= base_url('userlist'); ?>"><i class="fa fa-circle-o"></i> User</a></li>
            <li><a href="<?= base_url('auth/change_password'); ?>"><i class="fa fa-circle-o"></i> Change Password</a></li>            
          </ul>
        </li>
      </ul>
