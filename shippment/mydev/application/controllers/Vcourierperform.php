<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class vcourierperform extends MY_Controller {

	private $pageuser, $pagerole;

	public function __construct()
	{
		parent::__construct();
		if (!$this->ion_auth->logged_in())
		{
			redirect('auth', '	refresh');
		}
		else
		{
            $ingrp = array(1,2,4);
            if (!$this->ion_auth->in_group($ingrp))
            {
                redirect('auth/logout','refresh');
            }
            else
            {
                $this->pageuser = $this->ion_auth->user()->row();
                $this->pagerole = $this->ion_auth->get_users_groups($this->pageuser->id)->row();                
                $this->load->model('Vcourierperform_model', 'modcouperform');
            }
		}
	}

	public function index(){
		$bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";

		$this->layouts->set_title('View Courier Performance');
		$this->layouts->set_pagename('View Courier Performance');

		$this->layouts->add_css(ASSET_VENDOR_PATH.'datatables/dataTables.bootstrap.css')
					  ->add_css(ASSET_VENDOR_PATH.'datatables/extensions/Scroller/css/dataTables.scroller.min.css')
            ->add_css(ASSET_VENDOR_PATH.'datatables/extensions/Buttons/css/buttons.dataTables.min.css')
            ->add_css(ASSET_VENDOR_PATH.'datatables/extensions/Buttons/css/buttons.bootstrap4.min.css')
					  ->add_css(ASSET_VENDOR_PATH.'select2/select2.min.css')
					  ->add_css(ASSET_VENDOR_PATH.'bootstrap-datepicker/css/bootstrap-datepicker.min.css')
					  ->add_css(ASSET_VENDOR_PATH.'daterangepicker/daterangepicker-bs3.css');

		$this->layouts->add_js(ASSET_VENDOR_PATH.'datatables/jquery.dataTables.js')
			          ->add_js(ASSET_VENDOR_PATH.'datatables/dataTables.bootstrap.min.js')
                ->add_js(ASSET_VENDOR_PATH.'datatables/extensions/Buttons/js/dataTables.buttons.min.js')
                ->add_js(ASSET_VENDOR_PATH.'datatables/extensions/Buttons/js/buttons.flash.min.js')
                ->add_js(ASSET_VENDOR_PATH.'datatables/extensions/Buttons/js/jszip.min.js')
                ->add_js(ASSET_VENDOR_PATH.'datatables/extensions/Buttons/js/pdfmake.min.js')
                ->add_js(ASSET_VENDOR_PATH.'datatables/extensions/Buttons/js/vfs_fonts.js')
                ->add_js(ASSET_VENDOR_PATH.'datatables/extensions/Buttons/js/buttons.html5.min.js')
                ->add_js(ASSET_VENDOR_PATH.'datatables/extensions/Buttons/js/buttons.print.min.js')
			          ->add_js(ASSET_VENDOR_PATH.'datatables/extensions/Scroller/js/dataTables.scroller.min.js')
			          ->add_js(ASSET_VENDOR_PATH.'select2/select2.full.min.js')
			          ->add_js(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.js')
			          ->add_js(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.date.extensions.js')
			          ->add_js(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.extensions.js')
			          ->add_js(ASSET_VENDOR_PATH.'bootstrap-datepicker/js/bootstrap-datepicker.min.js')
			          ->add_js(ASSET_VENDOR_PATH.'moment/min/moment.min.js')
			          ->add_js(ASSET_VENDOR_PATH.'daterangepicker/daterangepicker.js')
                ->add_js(ASSET_APP_PATH.'Udn123zB'.$this->config->item('min').'.js?v='.$this->config->item('appver'));	    				  

        $bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";
        $bread.= "<li class='active'><a href='".base_url('vcourierperform')."'><i class='fa fa-modx'></i> Courier Performance</a></li>";

		 $data = array(
		 	'user' => $this->pageuser,
		 	'group'=> $this->pagerole,
		 	'breadcrumbs'=>$bread,
		 	);
		 $this->layouts->view('vcourierperform/_list', $data);
	}

	public function getlist()
	{
    $myloc = $this->input->post('myloc',TRUE);
    $daterange = str_replace('/','-',str_replace('-', 'AND', $this->input->post('mydaterange',TRUE)));
    if (!empty($daterange))
      {
        $dwh1=date('Y-m-d', strtotime(substr($daterange,0,10)));
        $dwh2=date('Y-m-d', strtotime(substr($daterange,15,10)));
      }else{
        $dwh1='0000-00-00';
        $dwh2='0001-01-01';
      }
        header('Content-Type: application/json');
        echo $this->modcouperform->json($dwh1, $dwh2, $myloc);
	}

  public function getexcel()
  {
    $iLoc=$this->uri->segment('4');
    $daterange = str_replace('AND',' AND ',$this->uri->segment('3'));
    $dwh="dbtracequeue.dDate BETWEEN '".date('Y-m-d', strtotime('0000-00-00'))."' AND '".date('Y-m-d', strtotime('0000-00-00'))."'";
      if (!empty($daterange))
      {
          $dwh="dbtracequeue.dDate BETWEEN '".date('Y-m-d', strtotime(substr($daterange,0,10)))."' AND '".date('Y-m-d', strtotime(substr($daterange,15,10)))."'";
      }
      $this->modcouperform->getexcel($dwh, $iLoc);
      echo '<script>setTimeout(function(){ww.close();}, 5000);</script>';
  }

  public function getexcel2(){
    $id=$this->uri->segment('4');
    $daterange = str_replace('AND',' AND ',$this->uri->segment('3'));
    if (!empty($daterange))
      {
        $dwh1=date('Y-m-d', strtotime(substr($daterange,0,10)));
        $dwh2=date('Y-m-d', strtotime(substr($daterange,15,10)));
      }else{
        $dwh1='0000-00-00';
        $dwh2='0001-01-01';
      }
    $param=null;
    if(!empty($id))
      $param="(dbtracequeue.dDate Between '$dwh1' and '$dwh2') AND (dbtracequeue.iStatResp = 0) AND (dbtracequeue.sCr_ID = '$id')";
    $this->modcouperform->getexcel2($param);
    echo '<script>setTimeout(function(){ww.close();}, 5000);</script>';
  }

  public function getviewopencase(){
    $id=$this->input->post('ffilcou',true);
    $daterange = str_replace('/','-',str_replace('-', 'AND', $this->input->post('ffildaterange',true)));
    if (!empty($daterange))
      {
        $dwh1=date('Y-m-d', strtotime(substr($daterange,0,10)));
        $dwh2=date('Y-m-d', strtotime(substr($daterange,15,10)));
      }else{
        $dwh1='0000-00-00';
        $dwh2='0001-01-01';
      }
    $param=null;
    if(!empty($id))
      $param="(dbtracequeue.dDate Between '$dwh1' and '$dwh2') AND (dbtracequeue.iStatResp = 0) AND (dbtracequeue.sCr_ID = '$id')";
    header('Content-Type: application/json');
    echo $this->modcouperform->getviewopencase($param);
  }

  public function gettinternal(){
    $courier=$this->input->post('ffilcou',true);
    $daterange = str_replace('/','-',str_replace('-', 'AND', $this->input->post('ffildaterange',true)));
    $problem=$this->input->post('ffilproblem',true);
    if (!empty($daterange))
      {
        $dwh1=date('Y-m-d', strtotime(substr($daterange,0,10)));
        $dwh2=date('Y-m-d', strtotime(substr($daterange,15,10)));
      }else{
        $dwh1='0000-00-00';
        $dwh2='0001-01-01';
      }
    $param=null;
    if(!empty($courier)&&!empty($daterange)&&!empty($problem))
      $param="(dbtracequeue.dDate Between '$dwh1' and '$dwh2') AND (dbtracequeue.iStatResp = '$problem') AND (dbtracequeue.sCr_ID = '$courier')";
    header('Content-Type: application/json');
    echo $this->modcouperform->getproblem($param); 
  }

  public function gettinconclusion(){
    $courier=$this->input->post('ffilcou',true);
    $category=$this->input->post('ffilcategory',true);
    $daterange = str_replace('/','-',str_replace('-', 'AND', $this->input->post('ffildaterange',true)));
    $this->db->select("dbtracequeue.iStatResp, dbstatresp.sStatResp, count(dbtracequeue.sConnote) as countof");
    $this->db->from("dbtracequeue");
    $this->db->join('dbstatresp','dbtracequeue.iStatResp = dbstatresp.iStatResp','inner');
    if (!empty($daterange))
      {
        $dwh1=date('Y-m-d', strtotime(substr($daterange,0,10)));
        $dwh2=date('Y-m-d', strtotime(substr($daterange,15,10)));
      }else{
        $dwh1='0000-00-00';
        $dwh2='0001-01-01';
      }
    $param=null;
    if(!empty($courier)&&!empty($daterange)&& $category !== ''){
      $param="(dbtracequeue.dDate Between '$dwh1' and '$dwh2') AND (dbstatresp.iCategory = ".$category.") AND (dbtracequeue.sCr_ID= '$courier')";
    }else{
      $param="(dbtracequeue.dDate = '0000-00-00') AND (dbtracequeue.iHub = '999999') AND (dbtracequeue.sCr_ID='000000')";
    }
    $this->db->where($param);
    $this->db->group_by('dbtracequeue.iStatResp');
    $query=$this->db->get();
    $rtotal=$query->num_rows();
    $data=array();
    foreach ($query->result() as $key => $value) {
      $key=$value;
      $data[]=$key;
    }
    $output = array(  
                "draw"                    =>     intval($this->input->post("draw")),  
                "recordsTotal"          =>      $rtotal,  
                "recordsFiltered"     =>     $rtotal,  
                "data"                    =>     $data  
           );  
    echo json_encode($output);  
  }
}