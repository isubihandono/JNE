<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Viewtransmon extends MY_Controller {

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
            $ingrp = array(1,2,3,4);
            if (!$this->ion_auth->in_group($ingrp))
            {
                redirect('auth/logout','refresh');
            }
            else
            {
                $this->pageuser = $this->ion_auth->user()->row();
                $this->pagerole = $this->ion_auth->get_users_groups($this->pageuser->id)->row();                
                $this->load->model('Viewtransmon_model','modtransmon');
            }
		}
	}

	public function index(){
		$bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";

		$this->layouts->set_title('View Transaction');
		$this->layouts->set_pagename('View Transaction Monitor');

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
                ->add_js(ASSET_APP_PATH.'Udn123BA'.$this->config->item('min').'.js?v='.$this->config->item('appver'));					  

        $bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";
        $bread.= "<li class='active'><a href='".base_url('viewtransmon')."'><i class='fa fa-eye'></i> CS Transaction Monitor</a></li>";

		 $data = array(
		 	'user' => $this->pageuser,
		 	'group'=> $this->pagerole,
		 	'breadcrumbs'=>$bread,
		 	);
		 //$this->layouts->set_pagedesc($user_data->first_name.$user_data->last_name);
		 $this->layouts->view('viewtransmon/_list', $data);
	}

	public function getlist()
	{
    $status = $this->input->post('cmbstatus',TRUE);
    $daterange = str_replace('/','-',str_replace('-', 'AND', $this->input->post('mydaterange',TRUE)));
    if (!empty($daterange))
      {
        if(!empty($status) || $status=="0"){
          $dwh="(tracequeue.dDate BETWEEN '".date('Y-m-d', strtotime(substr($daterange,0,10)))."' AND '".date('Y-m-d', strtotime(substr($daterange,15,10)))."' and tracequeue.iTrStat='".$status."')";
        }else{
          $dwh="(tracequeue.dDate BETWEEN '".date('Y-m-d', strtotime(substr($daterange,0,10)))."' AND '".date('Y-m-d', strtotime(substr($daterange,15,10)))."')";
        }
      }else{
        $dwh="";
      }
    	header('Content-Type: application/json');
      echo $this->modtransmon->json($dwh);
	}

  public function getexcel()
  {
    // $status = $this->input->post('cmbstatus',TRUE);
    $status = $this->uri->segment('4');
    // $daterange = str_replace('/','-',str_replace('-', 'AND', $this->input->post('mydaterange',TRUE)));
    $daterange = str_replace('AND',' AND ',$this->uri->segment('3'));
    if (!empty($daterange))
      {
        if(!empty($status) || $status=="0"){
          $dwh="tracequeue.dDate BETWEEN '".date('Y-m-d', strtotime(substr($daterange,0,10)))."' AND '".date('Y-m-d', strtotime(substr($daterange,15,10)))."' and tracequeue.iTrStat='".$status."'";
        }else{
          $dwh="tracequeue.dDate BETWEEN '".date('Y-m-d', strtotime(substr($daterange,0,10)))."' AND '".date('Y-m-d', strtotime(substr($daterange,15,10)))."'";
        }
      }else{
        $dwh="";
      }
      $this->modtransmon->getexcel($dwh);
      echo '<script>setTimeout(function(){ww.close();}, 5000);</script>';
  }

  public function view($id)
  {
    $bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";

    $this->layouts->set_title('CS Trace Queue | Detail of '.$id);
    $this->layouts->set_pagename('Detail Of '.$id);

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
                      ->add_js(ASSET_APP_PATH.'mAIFk3B1C'.$this->config->item('min').'.js?v='.$this->config->item('appver'));           

        $bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";
        $bread.= "<li class='active'><a href='".base_url('cstracequeue')."'><i class='fa fa-server'></i> CS Trace Queue</a></li>";

    $data = array(
      'user' => $this->pageuser,
      'group'=> $this->pagerole,
      'breadcrumbs'=>$bread,
      );
     //$this->layouts->set_pagedesc($user_data->first_name.$user_data->last_name);
      // $this->load->view('cstracequeue/_fEdits', $data);


    $row = $this->modtransmon->get_detail($id);

    if ($row)
    {
          $vardata = array(
              'user' => $this->pageuser,
              'group'=> $this->pagerole,
              'breadcrumbs'=>$bread,
              'action'=>site_url('Cstracequeue/edit_action'),
              'pID' => set_value('pID', $row->pID),
              'sConnote' => set_value('sConnote', $row->sConnote),
              'dDate' => set_value('dDate', $this->bowoslib->formatdateymdtodmy($row->dDate)),
              'iSource'=> bw_dropdown('cmbdatasource','infosource', 'iSource', 'sSource', NULL, set_value('iSource', $row->iSource),'-- Select Datasource --'),
              'sName' => set_value('sName', $row->sName),
              'iTrigger'=> bw_dropdown('cmbtriggerfrom','totrigger', 'iTrigger', 'sTrigger', NULL, set_value('iTrigger', $row->iTrigger),'-- Select Trigger --'),
              'sAddress'=> set_value('sAddress', $row->sAddress),
              'dInbound' => set_value('dInbound', $this->bowoslib->formatdateymdtodmy($row->dInbound)),
              'sOrigin'=> set_value('sOrigin', $row->sOrigin),
              'iSrv'=> bw_dropdown('cmbservice','tosrv', 'iSrv', 'sSrv', NULL, set_value('iSrv', $row->iSrv),'-- Select Service --'),
              'iWg'=> set_value('iWg', $row->iWg),
              'iPcs'=> set_value('iPcs', $row->iPcs),
              'iRec'=> bw_dropdown('cmbpodstat','torec', 'iRec', 'sRec', NULL, set_value('iRec', $row->iRec),'-- Select POD Status --'),
              'sRecName'=> set_value('sRecName', $row->sRecName),
              'sContents'=> set_value('sContents', $row->sContents),
              'sCr_ID'=> bw_dropdown2('cmbcourier','mstcourier', 'sCr_ID', 'sCr_Name', NULL, set_value('sCr_ID', $row->sCr_ID),'-- Select Courier --',array('class'=>'form-group select2','disabled'=>'disabled')),
              'iHub'=> bw_dropdown('cmbhub','toloc', 'iLoc', 'sLoc', NULL, set_value('iHub', $row->iHub),'-- Select HUB --'),
            );

     // $this->layouts->view('cstracequeue/_fEdit', $vardata);
     $this->load->view('viewtransmon/_view', $vardata);
    }   
  }
  public function getactionlist()
  {
    $dwh=array();
    $pConnote  = $this->input->post('pConnote', TRUE);
    $dwh['traceaction.sConnote']= $pConnote;
    header('Content-Type: application/json');
        echo $this->modtransmon->gaction($dwh); 
  }


    public function getactionfilelist()
    {
        $iact = $this->input->post('iact',TRUE);
        $arow= $this->db->get_where('dbtraceactionf', array('iActionID'=>$iact));

        if($arow->num_rows())
        {
            $aPages = '
                <div class="table-responsive">
                    <table class="table no-margin">
                      <thead>
                      <tr>
                        <th>Images</th>
                      </tr>
                      </thead>
                      <tbody>';

                      foreach ($arow->result() as $row) {
                        // $aPages.='<tr><td>'..'</td></tr>';
                        $aPages.='<tr><td align="center"><img src="'.base_url('images/upload').'/'.$row->sFileName.'" alt="..." class="img-rounded"></td></tr>';                      
                      }

            $aPages.='

                      </tbody>
                    </table>
                  </div>
            ';            
        }
        else
        {
            $aPages = '<h1> No File Available</h1>';
        }


        echo $aPages;
    }

  
}