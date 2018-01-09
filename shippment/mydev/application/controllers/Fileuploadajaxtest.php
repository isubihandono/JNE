<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fileuploadajaxtest extends MY_Controller {

	private $pageuser, $pagerole;

	public function __construct()
	{
		parent::__construct();
		if (!$this->ion_auth->logged_in())
		{
			// redirect them to the login page
			redirect('auth', '	refresh');
		}
		else
		{
            $ingrp = array(1);
            if (!$this->ion_auth->in_group($ingrp))
            {
                redirect('auth/logout','refresh');
            }
            else
            {
                $this->pageuser = $this->ion_auth->user()->row();
                $this->pagerole = $this->ion_auth->get_users_groups($this->pageuser->id)->row();                
                $this->load->model('Fileuploadajaxtest_model','modfileupload');
            }
		}
	}


	public function index()
	{
		$bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";

		$this->layouts->set_title('File Upload with Ajax');
		$this->layouts->set_pagename('File Upload With Ajax');

		$this->layouts->add_css(ASSET_VENDOR_PATH.'datatables/dataTables.bootstrap.css')
					  ->add_css(ASSET_VENDOR_PATH.'datatables/extensions/Scroller/css/dataTables.scroller.min.css')
					  ->add_css(ASSET_VENDOR_PATH.'select2/select2.min.css')
					  ->add_css(ASSET_VENDOR_PATH.'bootstrap-datepicker/css/bootstrap-datepicker.min.css');

		$this->layouts->add_js(ASSET_VENDOR_PATH.'datatables/jquery.dataTables.js')
			          ->add_js(ASSET_VENDOR_PATH.'datatables/dataTables.bootstrap.min.js')
			          ->add_js(ASSET_VENDOR_PATH.'datatables/extensions/Scroller/js/dataTables.scroller.min.js')
			          ->add_js(ASSET_VENDOR_PATH.'select2/select2.full.min.js')
			          ->add_js(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.js')
			          ->add_js(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.date.extensions.js')
			          ->add_js(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.extensions.js')
			          ->add_js(ASSET_VENDOR_PATH.'bootstrap-datepicker/js/bootstrap-datepicker.min.js')
			          ->add_js(ASSET_VENDOR_PATH.'moment/min/moment.min.js')
                      ->add_js(ASSET_APP_PATH.'FLau82AC1'.$this->config->item('min').'.js?v='.$this->config->item('appver'));					  

        $bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";
        $bread.= "<li class='active'><a href='".base_url('fileuploadajaxtest')."'><i class='fa fa-server'></i> File Upload Ajax Test</a></li>";

		 $data = array(
		 	'user' => $this->pageuser,
		 	'group'=> $this->pagerole,
		 	'breadcrumbs'=>$bread,
		 	);
		 //$this->layouts->set_pagedesc($user_data->first_name.$user_data->last_name);
		 $this->layouts->view('fileuploadajaxtest/_list', $data);
	}


	function getlist()
	{
		header('Content-Type: application/json');
        echo $this->modfileupload->json();
	}


	function simpen()
	{
		// echo '<pre>';
		// print_r($_FILES);
		// echo '</pre>';
		header('Content-Type: application/json');
		echo json_encode($_FILES);

	}

}

/* End of file Fileuploadajaxtest.php */
/* Location: ./application/controllers/Fileuploadajaxtest.php */