<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Oprtracequeue extends MY_Controller {
	
	private $pageuser, $pagerole, $pactid;
	
	public function __construct()
	{
		parent::__construct();
		if (!$this->ion_auth->logged_in())
		{
			redirect('auth', '	refresh');
		}
		else
		{
            $ingrp = array(1,3,4);
            if (!$this->ion_auth->in_group($ingrp))
            {
                redirect('auth/logout','refresh');
            }
            else
            {
                $this->pageuser = $this->ion_auth->user()->row();
                $this->pagerole = $this->ion_auth->get_users_groups($this->pageuser->id)->row();                
                $this->load->model('Oprtracequeue_model','modoprtrace');
            }
		}
	}

	public function index()
	{
		// $bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";

		$this->layouts->set_title('OPR Trace Queue');
		$this->layouts->set_pagename('Operational Trace Queue');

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
                      ->add_js(ASSET_APP_PATH.'udlGZyH'.$this->config->item('min').'.js?v='.$this->config->item('appver'));					  

        $bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";
        $bread.= "<li class='active'><a href='".base_url('oprtracequeue')."'><i class='fa fa-cubes'></i> OPR Trace Queue</a></li>";

		 $data = array(
		 	'user' => $this->pageuser,
		 	'group'=> $this->pagerole,
		 	'breadcrumbs'=>$bread,
		 	);
		 //$this->layouts->set_pagedesc($user_data->first_name.$user_data->last_name);
		 $this->layouts->view('oprtracequeue/_list', $data);	
	}


	public function getlist()
	{
        $dwh=array();
        $phub  = $this->input->post('phub', TRUE);
        if ($phub)
        {
            $dwh['tracequeue.iHub']=$phub;
        }

    	header('Content-Type: application/json');
        echo $this->modoprtrace->json($dwh); 
	}


    public function edit($id)
    {
		// $bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";
  //       $bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";
  //       $bread.= "<li class='active'><a href='".base_url('cstracequeue')."'><i class='fa fa-server'></i> CS Trace Queue</a></li>";

		// $data = array(
		//  	'user' => $this->pageuser,
		//  	'group'=> $this->pagerole,
		//  	'breadcrumbs'=>$bread,
		//  	);
		 //$this->layouts->set_pagedesc($user_data->first_name.$user_data->last_name);
		  // $this->load->view('cstracequeue/_fEdits', $data);


		$row = $this->modoprtrace->get_detail($id);

		if ($row)
         {
         	$bwddattr=array();
         	$bwddattr['class']='form-control select2';
         	$bwddattr['disabled']='TRUE';
         	$bwddattr['style=']='width:100%';

        	$vardata = array(
	            'user' => $this->pageuser,
	            'group'=> $this->pagerole,
//	            'breadcrumbs'=>$bread,
	            'pID' => set_value('pID', $row->pID),
	            'sConnote' => set_value('sConnote', $row->sConnote),
	            'dDate' => set_value('dDate', $this->bowoslib->formatdateymdtodmy($row->dDate)),
	            'iSource'=> bw_dropdown2('cmbdatasource','infosource', 'iSource', 'sSource', NULL, set_value('iSource', $row->iSource),'-- Select Datasource --', $bwddattr),
	           	'sName' => set_value('sName', $row->sName),
	            'iTrigger'=> bw_dropdown2('cmbtriggerfrom','totrigger', 'iTrigger', 'sTrigger', NULL, set_value('iTrigger', $row->iTrigger),'-- Select Trigger --', $bwddattr),
	            'sAddress'=> set_value('sAddress', $row->sAddress),
	            'dInbound' => set_value('dInbound', $this->bowoslib->formatdateymdtodmy($row->dInbound)),
	            'sOrigin'=> set_value('sOrigin', $row->sOrigin),
	            'iSrv'=> bw_dropdown2('cmbservice','tosrv', 'iSrv', 'sSrv', NULL, set_value('iSrv', $row->iSrv),'-- Select Service --', $bwddattr),
	            'iWg'=> set_value('iWg', $row->iWg),
	            'iPcs'=> set_value('iPcs', $row->iPcs),
	            'iRec'=> bw_dropdown2('cmbpodstat','torec', 'iRec', 'sRec', NULL, set_value('iRec', $row->iRec),'-- Select POD Status --', $bwddattr),
	            'sRecName'=> set_value('sRecName', $row->sRecName),
	            'sContents'=> set_value('sContents', $row->sContents),
	            'sCr_ID'=> bw_dropdown2('cmbcourier','mstcourier', 'sCr_ID', 'sCr_Name', NULL, set_value('sCr_ID', $row->sCr_ID),'-- Select Courier --', $bwddattr),
	            'iHub'=> bw_dropdown2('cmbhub','toloc', 'iLoc', 'sLoc', NULL, set_value('iHub', $row->iHub),'-- Select HUB --', $bwddattr),
            );

		 // $this->layouts->view('cstracequeue/_fEdit', $vardata);
		 $this->load->view('oprtracequeue/_fEdits', $vardata);
		}	  		
    }

    public function getactionlist()
    {
    	$dwh=array();
		$pConnote  = $this->input->post('pConnote', TRUE);
		$dwh['traceaction.sConnote']= $pConnote;
		header('Content-Type: application/json');
        echo $this->modoprtrace->gaction($dwh); 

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


    private function save_create_act_rules()
    {
    	$this->form_validation->set_rules('txtinstruction', 'Instruction', 'trim|required');
    }

    public function save_create_act()
    {

		$data = array('success'=>false, 'message'=>array());
    	$this->save_create_act_rules();

    	if ($this->form_validation->run() == FALSE)
    	{
    		foreach ($_POST as $key => $value) 
    		{
    			$data['message'][$key] = form_error($key);
    		}
        } else 
        {
        	
            $fact=array(
             	'sConnote' => $this->input->post('txtactconnote',TRUE),
             	'sAction' => $this->input->post('txtinstruction',TRUE),
             	'sUser' => $this->pageuser->username,
             	// 'iGroup'=> $this->ion_auth->get_users_groups($this->pageuser->id)->row()->id,
                'iGroup'=> '3',
             	'iHub' => $this->pageuser->iLoc,
             );
            $this->pactid = $this->modoprtrace->insertaction($fact);
            // $this->db->update('dbtracequeue', array('sLastUpdate'=>$this->pageuser->username,'iGroup'=>$this->ion_auth->get_users_groups($this->pageuser->id)->row()->id), array('sConnote' => $this->input->post('txtactconnote',TRUE))); 
            $this->db->update('dbtracequeue', array('sLastUpdate'=>$this->pageuser->username,'iGroup'=>'3'), array('sConnote' => $this->input->post('txtactconnote',TRUE))); 
            $data['iactid']= $this->pactid; 
            $data['success'] = true;
        }
        echo json_encode($data);
    }


    public function upload_file()
    {

        $uplconf = array
        (
            'upload_path' => $this->config->item('file_upload_path'),
            'allowed_types' => 'gif|jpg|png|ico|wma|mp4|mp3|pdf|docx|xlsx|doc|',
            'max_size' => 0,
            'max_width' => 0,
            'max_height' => 0,
            'min_width' => 0,
            'min_height' => 0,
            'detect_mime' => TRUE,
            'overwrite'=>FALSE,
            'encrypt_name'=>TRUE,
        );

        $this->load->library('upload',$uplconf);        
        if($this->upload->do_upload('userfile')){
             $this->db->insert('dbtraceactionf',array('iActionID'=>$this->input->post('vactid'),'sFileName'=>$this->upload->data('file_name')));
        }
    }


}

/* End of file Oprtracequeue.php */
/* Location: ./application/controllers/Oprtracequeue.php */