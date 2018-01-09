<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cstracequeue extends MY_Controller {

	private $pageuser, $pagerole, $pactid;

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
            $ingrp = array(1,2,4);
            if (!$this->ion_auth->in_group($ingrp))
            {
                redirect('auth/logout','refresh');
            }
            else
            {
                $this->pageuser = $this->ion_auth->user()->row();
                $this->pagerole = $this->ion_auth->get_users_groups($this->pageuser->id)->row();                
                $this->load->model('Cstracequeue_model','modcstrace');
            }
		}
	}

	public function index()
	{
		$bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";

		$this->layouts->set_title('CS Trace Queue');
		$this->layouts->set_pagename('Customer Service Trace Queue');

		$this->layouts->add_css(ASSET_VENDOR_PATH.'datatables/dataTables.bootstrap.css')
					  ->add_css(ASSET_VENDOR_PATH.'datatables/extensions/Scroller/css/dataTables.scroller.min.css')
					  ->add_css(ASSET_VENDOR_PATH.'select2/select2.min.css')
					  ->add_css(ASSET_VENDOR_PATH.'bootstrap-datepicker/css/bootstrap-datepicker.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'dropzone/min/dropzone.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'dropzone/min/basic.min.css');

		$this->layouts->add_js(ASSET_VENDOR_PATH.'datatables/jquery.dataTables.js')
			          ->add_js(ASSET_VENDOR_PATH.'datatables/dataTables.bootstrap.min.js')
			          ->add_js(ASSET_VENDOR_PATH.'datatables/extensions/Scroller/js/dataTables.scroller.min.js')
			          ->add_js(ASSET_VENDOR_PATH.'select2/select2.full.min.js')
			          ->add_js(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.js')
			          ->add_js(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.date.extensions.js')
			          ->add_js(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.extensions.js')
			          ->add_js(ASSET_VENDOR_PATH.'bootstrap-datepicker/js/bootstrap-datepicker.min.js')
			          ->add_js(ASSET_VENDOR_PATH.'moment/min/moment.min.js')
                      ->add_js(ASSET_VENDOR_PATH.'dropzone/min/dropzone.min.js')
                      ->add_js(ASSET_APP_PATH.'mEIBk1A1B'.$this->config->item('min').'.js?v='.$this->config->item('appver'));					  

        $bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";
        $bread.= "<li class='active'><a href='".base_url('cstracequeue')."'><i class='fa fa-tty'></i> CS Trace Queue</a></li>";

		 $data = array(
		 	'user' => $this->pageuser,
		 	'group'=> $this->pagerole,
		 	'breadcrumbs'=>$bread,
		 	);
		 //$this->layouts->set_pagedesc($user_data->first_name.$user_data->last_name);
		 $this->layouts->view('cstracequeue/_list', $data);

	}

	public function getlist()
	{
        $dwh=array();
        $puser  = $this->input->post('puser', TRUE);
        if ($puser)
        {
            $dwh['tracequeue.sCreated']=$puser;
        }

    	header('Content-Type: application/json');
        echo $this->modcstrace->json($dwh); 
	}


	public function create_action()
	{
		$data = array('success'=>false, 'message'=>array());
    	$this->create_rules();

    	if ($this->form_validation->run() == FALSE)
    	{
    		foreach ($_POST as $key => $value) 
    		{
    			$data['message'][$key] = form_error($key);
    		}
        } else 
        {
        	
        	$aField = array(
        		'sConnote' => $this->input->post('txtconnote',TRUE),
                'dDate' => $this->bowoslib->formatdatedmytoymd($this->input->post('txtdateclaim', TRUE)),
                'iSource' => $this->input->post('cmbdatasource',TRUE),
                'sName' => $this->input->post('txttriggername',TRUE),
                'iTrigger' => $this->input->post('cmbtriggerfrom',TRUE),
                'sAddress'=> $this->input->post('txtaddress',TRUE),
                'dInbound' => $this->bowoslib->formatdatedmytoymd($this->input->post('txtinbdate', TRUE)),
                'iRec' => $this->input->post('cmbpodstat',TRUE),
                'sRecName' => $this->input->post('txtrecname',TRUE),
                'sOrigin' => $this->input->post('txtorigin',TRUE),
                'iSrv' => $this->input->post('cmbservice',TRUE),
                'iWg' => $this->input->post('txtwg',TRUE),
                'iPcs' => $this->input->post('txtqty',TRUE),
                'sContents' => $this->input->post('txtcontens',TRUE),
                'sCr_ID' => $this->input->post('cmbcourier',TRUE),
                'iHub' => $this->input->post('cmbhub',TRUE),
                'iCase' => '1',
                'sCreated' => $this->pageuser->username,
                'sLastUpdate' => $this->pageuser->username,
                // 'iGroup' => $this->ion_auth->get_users_groups($this->pageuser->id)->row()->id,
                'iGroup' => '2',
            );
             $this->modcstrace->insert($aField);
             $fact=array(
             	'sConnote' => $this->input->post('txtconnote',TRUE),
             	'sAction' => $this->input->post('txtinstruction',TRUE),
             	'sUser' => $this->pageuser->username,
             	// 'iGroup'=> $this->ion_auth->get_users_groups($this->pageuser->id)->row()->id,
                'iGroup'=> '2',
             	'iHub' => $this->pageuser->iLoc,
             );
             $this->pactid = $this->modcstrace->insertaction($fact);
             
        	$data['success'] = true;
            $data['iactid']= $this->pactid; 
        }
        echo json_encode($data);
	}

	private function create_rules() 
    {
    	$this->form_validation->set_rules('txtconnote','Connote', 'trim|required|is_unique[dbtracequeue.sConnote]', 
    		array(
    		'required' => 'You have not provided %s.',
    		'is_unique' => '%s already exists.'
    			)
    	);
    	$this->form_validation->set_rules('txtdateclaim','Date Claim','trim|required');
		$this->form_validation->set_rules('cmbdatasource', 'Data Source', 'trim|required');
		$this->form_validation->set_rules('txttriggername', 'Trigger Name', 'trim|required');
		$this->form_validation->set_rules('cmbtriggerfrom', 'Trigger From', 'trim|required');
		$this->form_validation->set_rules('txtinbdate', 'Inbound Date', 'trim|required');
		$this->form_validation->set_rules('txtorigin', 'Origin', 'trim|required');
		$this->form_validation->set_rules('cmbservice', 'Service', 'trim|required');
		$this->form_validation->set_rules('txtwg', 'Weight', 'trim|required|numeric');
		$this->form_validation->set_rules('txtqty', 'Qty', 'trim|required|numeric');
		$this->form_validation->set_rules('cmbpodstat', 'POD Status', 'trim|required');
		$this->form_validation->set_rules('txtrecname', 'Receiver Name', 'trim|required');
		$this->form_validation->set_rules('cmbcourier', 'Courier', 'trim|required');
		$this->form_validation->set_rules('cmbhub', 'Hub', 'trim|required');
		$this->form_validation->set_rules('txtinstruction', 'Instruction', 'trim|required');
		$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }


    private function edit_rules() 
    {
    	$this->form_validation->set_rules('txtdateclaim','Date Claim','trim|required');
		$this->form_validation->set_rules('cmbdatasource', 'Data Source', 'trim|required');
		$this->form_validation->set_rules('txttriggername', 'Trigger Name', 'trim|required');
		$this->form_validation->set_rules('cmbtriggerfrom', 'Trigger From', 'trim|required');
		$this->form_validation->set_rules('txtinbdate', 'Inbound Date', 'trim|required');
		$this->form_validation->set_rules('txtorigin', 'Origin', 'trim|required');
		$this->form_validation->set_rules('cmbservice', 'Service', 'trim|required');
		$this->form_validation->set_rules('txtwg', 'Weight', 'trim|required|numeric');
		$this->form_validation->set_rules('txtqty', 'Qty', 'trim|required|numeric');
		$this->form_validation->set_rules('cmbpodstat', 'POD Status', 'trim|required');
		$this->form_validation->set_rules('txtrecname', 'Receiver Name', 'trim|required');
		$this->form_validation->set_rules('cmbcourier', 'Courier', 'trim|required');
		$this->form_validation->set_rules('cmbhub', 'Hub', 'trim|required');
		$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

    private function save_create_act_rules()
    {
    	$this->form_validation->set_rules('txtinstruction', 'Instruction', 'trim|required');
    }



    public function edit($id)
    {
		// $bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";

		// $this->layouts->set_title('CS Trace Queue | Detail of '.$id);
		// $this->layouts->set_pagename('Detail Of '.$id);

		// $this->layouts->add_css(ASSET_VENDOR_PATH.'datatables/dataTables.bootstrap.css')
		// 			  ->add_css(ASSET_VENDOR_PATH.'datatables/extensions/Scroller/css/dataTables.scroller.min.css')
		// 			  ->add_css(ASSET_VENDOR_PATH.'select2/select2.min.css')					  
		// 			  ->add_css(ASSET_VENDOR_PATH.'bootstrap-datepicker/css/bootstrap-datepicker.min.css');

	

		// $this->layouts->add_js(ASSET_VENDOR_PATH.'datatables/jquery.dataTables.js')
		// 	          ->add_js(ASSET_VENDOR_PATH.'datatables/dataTables.bootstrap.min.js')
		// 	          ->add_js(ASSET_VENDOR_PATH.'datatables/extensions/Scroller/js/dataTables.scroller.min.js')
		// 			  ->add_js(ASSET_VENDOR_PATH.'select2/select2.full.min.js')
		// 	          ->add_js(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.js')
		// 	          ->add_js(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.date.extensions.js')
		// 	          ->add_js(ASSET_VENDOR_PATH.'adminlte/plugins/input-mask/jquery.inputmask.extensions.js')
		// 	          ->add_js(ASSET_VENDOR_PATH.'bootstrap-datepicker/js/bootstrap-datepicker.min.js')
		// 	          ->add_js(ASSET_VENDOR_PATH.'moment/min/moment.min.js')
  //                     ->add_js(ASSET_APP_PATH.'mAIFk3B1C'.$this->config->item('min').'.js?v='.$this->config->item('appver'));					  

  //       $bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";
  //       $bread.= "<li class='active'><a href='".base_url('cstracequeue')."'><i class='fa fa-server'></i> CS Trace Queue</a></li>";

		// $data = array(
		//  	'user' => $this->pageuser,
		//  	'group'=> $this->pagerole,
		//  	'breadcrumbs'=>$bread,
		//  	);
		 //$this->layouts->set_pagedesc($user_data->first_name.$user_data->last_name);
		  // $this->load->view('cstracequeue/_fEdits', $data);


		$row = $this->modcstrace->get_detail($id);

		if ($row)
         {
        	$vardata = array(
	            'user' => $this->pageuser,
	            'group'=> $this->pagerole,
	            //'breadcrumbs'=>$bread,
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
                // 'sCourier'=> set_value('sCourier', $row->sCourier),
	            'sCr_ID'=> bw_dropdown2('cmbcourier','mstcourier', 'sCr_ID', 'sCr_Name', NULL, set_value('sCr_ID', $row->sCr_ID),'-- Select Courier --', array('class'=>'form-control select2', 'style' => 'width:100%')),
	            'iHub'=> bw_dropdown('cmbhub','toloc', 'iLoc', 'sLoc', NULL, set_value('iHub', $row->iHub),'-- Select HUB --'),
            );

		 // $this->layouts->view('cstracequeue/_fEdit', $vardata);
		 $this->load->view('cstracequeue/_fEdits', $vardata);
		}	  

		
    }


    public function edit_action()
    {
    	$data = array('success'=>false, 'message'=>array());
    	$this-> edit_rules();

    	if ($this->form_validation->run() == FALSE)
    	{
    		foreach ($_POST as $key => $value) 
    		{
    			$data['message'][$key] = form_error($key);
    		}
        } else 
        {

        	$aField = array(
                'dDate' => $this->bowoslib->formatdatedmytoymd($this->input->post('txtdateclaim', TRUE)),
                'iSource' => $this->input->post('cmbdatasource',TRUE),
                'sName' => $this->input->post('txttriggername',TRUE),
                'iTrigger' => $this->input->post('cmbtriggerfrom',TRUE),
                'sAddress'=> $this->input->post('txtaddress',TRUE),
                'dInbound' => $this->bowoslib->formatdatedmytoymd($this->input->post('txtinbdate', TRUE)),
                'iRec' => $this->input->post('cmbpodstat',TRUE),
                'sRecName' => $this->input->post('txtrecname',TRUE),
                'sOrigin' => $this->input->post('txtorigin',TRUE),
                'iSrv' => $this->input->post('cmbservice',TRUE),
                'iWg' => $this->input->post('txtwg',TRUE),
                'iPcs' => $this->input->post('txtqty',TRUE),
                'sContents' => $this->input->post('txtcontens',TRUE),
                'sCr_ID' => $this->input->post('cmbcourier',TRUE),
                'iHub' => $this->input->post('cmbhub',TRUE),
                'sLastUpdate' => $this->pageuser->username,
                // 'iGroup' => $this->ion_auth->get_users_groups($this->pageuser->id)->row()->id,
                 'iGroup' => '2',
            );

            $this->modcstrace->update($aField, array('pID' => $this->input->post('txtid')));

        	$data['success'] = true;
        }
        echo json_encode($data);
    }

    public function getactionlist()
    {
    	$dwh=array();
		$pConnote  = $this->input->post('pConnote', TRUE);
		$dwh['traceaction.sConnote']= $pConnote;
		header('Content-Type: application/json');
        echo $this->modcstrace->gaction($dwh); 

    }

    public function testfun()
    {
    	// echo  $this->bowoslib->formatdateymdtodmy('1978-12-05') + ' ' + 
         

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
                'iGroup'=> '2',
             	'iHub' => $this->pageuser->iLoc,
             );
            $this->pactid = $this->modcstrace->insertaction($fact);
            // $this->db->update('dbtracequeue', array('sLastUpdate'=>$this->pageuser->username,'iGroup'=>$this->ion_auth->get_users_groups($this->pageuser->id)->row()->id), array('sConnote' => $this->input->post('txtactconnote',TRUE))); 
            $this->db->update('dbtracequeue', array('sLastUpdate'=>$this->pageuser->username,'iGroup'=>'2'), array('sConnote' => $this->input->post('txtactconnote',TRUE))); 
            $data['iactid']= $this->pactid; 
            $data['success'] = true;
        }
        echo json_encode($data);
    }


    private function svclosing_rules()
    {
        $this->form_validation->set_rules('cmb_problem', 'Problem', 'trim|required');
    }


    public function svclosing_case()
    {
        $data = array('success'=>false, 'message'=>array());
        $this->svclosing_rules();

        if ($this->form_validation->run() == FALSE)
        {
            foreach ($_POST as $key => $value) 
            {
                $data['message'][$key] = form_error($key);
            }
        } else 
        {
            $aField = array(
                'iTrStat' => '0',
                'iStatResp' => $this->input->post('cmb_problem',TRUE),
                'sRespNotice' => $this->input->post('txtclosingnotes',TRUE),
                'sLastUpdate' => $this->pageuser->username,
                'iGroup' => $this->ion_auth->get_users_groups($this->pageuser->id)->row()->id,
                'dClosing'=> $this->bowoslib->getserverdate(),            
            );

            $this->modcstrace->update($aField, array('sConnote' => $this->input->post('txtconnoteclose')));

            $fact=array(
                'sConnote' => $this->input->post('txtconnoteclose',TRUE),
                'sAction' => 'Closing case'. '==>'. $this->input->post('txtclosingnotes',TRUE),
                'sUser' => $this->pageuser->username,
                'iGroup'=> $this->ion_auth->get_users_groups($this->pageuser->id)->row()->id,
                'iHub' => $this->pageuser->iLoc,
             );
            $this->modcstrace->insertaction($fact);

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


    public function getcmbcourier()
    {
        $parloc = $this->input->post('iLoc',TRUE);
        if ($parloc)
        {
            // $varPar['iDivision']=$parloc;
            $parloc=array('iLoc'=>$parloc);
        }
        echo bw_dropdown('cmbcourier','dbmstcourier', 'sCr_ID', 'sCr_Name', $parloc ? $parloc:NULL, NULL,'-- Select Courier --',array('class'=>'form-control', 'style'=>'width:100%'));
        // echo bw_dropdown2('cmbcourier','dbmstcourier', 'sCr_ID', 'sCr_Name', $parloc ? $parloc:NULL, NULL,'--Select Courier--',array('class'=>'form-control select2', 'style' => 'width:100%;'));
    }

    public function getyourproblem(){
        $param=$this->input->post('param',true);
        // $query=$this->db->query("select iStatResp, sStatResp from dbstatresp where iCategory='$param'")->result_array();
        // echo json_encode($query);
        echo bw_dropdown2('cmb_problem','statresp','iStatResp','sStatResp', array('iCategory'=>$param),NULL,'-- Select Problem --',array('class'=>'form-control select2', 'style'=>'width:100%'));
    }

}

/* End of file Cstracequeue.php */
/* Location: ./application/controllers/Cstracequeue.php */