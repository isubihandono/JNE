<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Grouplist extends MY_Controller {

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
                $this->load->model('Group_model','modgroup');
        		$this->load->model('Ion_auth_model','ionmodel');
            }
		}	
    }

	public function index()
	{
		$this->layouts->set_title('SysGroup List');
		$this->layouts->set_pagename('System Group List');

		$this->layouts->add_css(ASSET_VENDOR_PATH.'datatables/datatables.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'datatables/DataTables-1.10.16/css/dataTables.bootstrap.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'datatables/FixedHeader-3.1.3/css/fixedHeader.bootstrap.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'datatables/Responsive-2.2.0/css/responsive.bootstrap.min.css');


		$this->layouts->add_js(ASSET_VENDOR_PATH.'datatables/DataTables-1.10.16/js/jquery.dataTables.min.js')
			          ->add_js(ASSET_VENDOR_PATH.'datatables/DataTables-1.10.16/js/dataTables.bootstrap.min.js')
                      ->add_js(ASSET_VENDOR_PATH.'datatables/FixedHeader-3.1.3/js/dataTables.fixedHeader.min.js')
                      ->add_js(ASSET_VENDOR_PATH.'datatables/Responsive-2.2.0/js/dataTables.responsive.min.js')
                      ->add_js(ASSET_VENDOR_PATH.'datatables/Responsive-2.2.0/js/responsive.bootstrap.min.js')
                      ->add_js(ASSET_APP_PATH.'CYzXmcb9'.$this->config->item('min').'.js?v='.$this->config->item('appver'));					  

        $bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";
        $bread.= "<li class='active'><a href='".base_url('grouplist')."'><i class='fa fa-server'></i> Group</a></li>";

		 $data = array(
		 	'user' => $this->pageuser,
		 	'group'=> $this->pagerole,
		 	'breadcrumbs'=>$bread,
		 	);
		 //$this->layouts->set_pagedesc($user_data->first_name.$user_data->last_name);
		 $this->layouts->view('auth/grouplist', $data);
	}


	function getlist()
	{
		header('Content-Type: application/json');
        echo $this->modgroup->json(); 
	}


	function getdetail()
	{
		 
		$id = $this->input->post('pID', TRUE);
        $row = $this->modgroup->get($id, TRUE);
		header('Content-Type: application/json');
    	echo json_encode($row);
	}

	function create_action()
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
			$new_group_id = $this->ionmodel->create_group(ucwords($this->input->post('txtgrpname',TRUE)), ucwords($this->input->post('txtgrpdesc',TRUE)));
        	$data['success'] = true;
        }
        echo json_encode($data);


	}


	private function create_rules() 
    {
    	$this->form_validation->set_rules('txtgrpname','Group Name', 'trim|required|is_unique[dbgroups.name]', 
    		array(
    		'required' => 'You have not provided %s.',
    		'is_unique' => '%s already exists.'
    			)
    	);
    	$this->form_validation->set_rules('txtgrpdesc','Group Descriptions','trim|required');
		$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }


	function edit_action()
	{
		$data = array('success'=>false, 'message'=>array());
		$this->edit_rules();

    	if ($this->form_validation->run() == FALSE)
    	{
    		foreach ($_POST as $key => $value) 
    		{
    			$data['message'][$key] = form_error($key);
    		}
        } else 
        {
			$group_update = $this->ionmodel->update_group($this->input->post('pID',TRUE), $this->input->post('txtgrpname',TRUE), $this->input->post('txtgrpdesc',TRUE));
        	$data['success'] = true;
        }
        echo json_encode($data);
	}



	private function edit_rules() 
    {
    	$this->form_validation->set_rules('txtgrpname','Group Name', 'trim|required');
    	$this->form_validation->set_rules('txtgrpdesc','Group Descriptions','trim|required');
		$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }


}

/* End of file Grouplist.php */
/* Location: ./application/controllers/Grouplist.php */