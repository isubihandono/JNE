<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		if (!$this->ion_auth->logged_in())
		{
			// redirect them to the login page
			redirect('auth', 'refresh');
		}
    	$this->load->model('Dashboard_model', 'moddashboard');
	}

	public function index()
	{
		$bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";

		 $this->layouts->set_title('Dashboard');
		 $this->layouts->set_pagename('Welcome');
    $this->layouts->add_css(ASSET_VENDOR_PATH.'datatables/datatables.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'datatables/DataTables-1.10.16/css/dataTables.bootstrap.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'datatables/Scroller-1.4.3/css/scroller.bootstrap.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'datatables/Buttons-1.4.2/css/buttons.dataTables.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'datatables/Buttons-1.4.2/css/buttons.bootstrap4.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'datatables/FixedHeader-3.1.3/css/fixedHeader.bootstrap.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'datatables/Responsive-2.2.0/css/responsive.bootstrap.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'select2/select2.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'bootstrap-datepicker/css/bootstrap-datepicker.min.css');


    $this->layouts->add_js(ASSET_VENDOR_PATH.'datatables/DataTables-1.10.16/js/jquery.dataTables.min.js')
                ->add_js(ASSET_VENDOR_PATH.'datatables/DataTables-1.10.16/js/dataTables.bootstrap.min.js')
                ->add_js(ASSET_VENDOR_PATH.'datatables/Buttons-1.4.2/js/dataTables.buttons.min.js')
                ->add_js(ASSET_VENDOR_PATH.'datatables/Buttons-1.4.2/js/buttons.flash.min.js')
                ->add_js(ASSET_VENDOR_PATH.'datatables/JSZip-2.5.0/jszip.min.js')
                ->add_js(ASSET_VENDOR_PATH.'datatables/pdfmake-0.1.32/pdfmake.min.js')
                ->add_js(ASSET_VENDOR_PATH.'datatables/Buttons-1.4.2/js/buttons.html5.min.js')
                ->add_js(ASSET_VENDOR_PATH.'datatables/Buttons-1.4.2/js/buttons.print.min.js')
                ->add_js(ASSET_VENDOR_PATH.'datatables/Scroller-1.4.3/js/dataTables.scroller.min.js')
                      ->add_js(ASSET_VENDOR_PATH.'datatables/FixedHeader-3.1.3/js/dataTables.fixedHeader.min.js')
                      ->add_js(ASSET_VENDOR_PATH.'datatables/Responsive-2.2.0/js/dataTables.responsive.min.js')
                      ->add_js(ASSET_VENDOR_PATH.'datatables/Responsive-2.2.0/js/responsive.bootstrap.min.js')
                      ->add_js(ASSET_VENDOR_PATH.'select2/select2.full.min.js')
                      ->add_js(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.js')
                      ->add_js(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.date.extensions.js')
                      ->add_js(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.extensions.js')
                      ->add_js(ASSET_VENDOR_PATH.'bootstrap-datepicker/js/bootstrap-datepicker.min.js')
                      ->add_js(ASSET_VENDOR_PATH.'moment/min/moment.min.js')
                      // ->add_js(ASSET_APP_PATH.'Li3Unjd70pOlqRz5d'.$this->config->item('min').'.js?v='.$this->config->item('appver'))
                      ;                				  
		 $user=$this->ion_auth->user()->row();
		 $role=$this->ion_auth->get_users_groups($user->id)->row();
		 $data = array(
		 	'user' => $user,
		 	'group'=> $role,
		 	'breadcrumbs'=>$bread,
		 	);
		 $this->layouts->view('dashboard/dashboard', $data);
			
	}

	public function applogout()
	{
		redirect('auth/logout','refresh');
	}

}

/* End of file Dashboard.php */
/* Location: ./application/controllers/Dashboard.php */