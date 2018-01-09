<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Userlist extends MY_Controller {

	public function __construct()
	{
		parent::__construct();

        if (!$this->ion_auth->logged_in())
        {
            // redirect them to the login page
            redirect('auth', '  refresh');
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
                $this->load->model('User_model','moduser');
                $this->load->model('Ion_auth_model','ionmodel');
            }
        }   	
	}

	public function index()
	{
		$this->layouts->set_title('User List');
		$this->layouts->set_pagename('User List');

        $this->layouts->add_css(ASSET_VENDOR_PATH.'datatables/datatables.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'datatables/DataTables-1.10.16/css/dataTables.bootstrap.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'datatables/FixedHeader-3.1.3/css/fixedHeader.bootstrap.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'datatables/Responsive-2.2.0/css/responsive.bootstrap.min.css')
                      ->add_css(ASSET_VENDOR_PATH.'select2/select2.min.css');


        $this->layouts->add_js(ASSET_VENDOR_PATH.'datatables/DataTables-1.10.16/js/jquery.dataTables.min.js')
                      ->add_js(ASSET_VENDOR_PATH.'datatables/DataTables-1.10.16/js/dataTables.bootstrap.min.js')
                      ->add_js(ASSET_VENDOR_PATH.'datatables/FixedHeader-3.1.3/js/dataTables.fixedHeader.min.js')
                      ->add_js(ASSET_VENDOR_PATH.'datatables/Responsive-2.2.0/js/dataTables.responsive.min.js')
                      ->add_js(ASSET_VENDOR_PATH.'datatables/Responsive-2.2.0/js/responsive.bootstrap.min.js')
			          ->add_js(ASSET_VENDOR_PATH.'select2/select2.full.min.js')
                      ->add_js(ASSET_APP_PATH.'WOm5FhrT'.$this->config->item('min').'.js?v='.$this->config->item('appver'));					  

        $bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";
        $bread.= "<li class='active'><a href='".base_url('userlist')."'><i class='fa fa-server'></i> Users</a></li>";

		 $data = array(
		 	'user' => $this->pageuser,
		 	'group'=> $this->pagerole,
		 	'breadcrumbs'=>$bread,
		 	);
		 //$this->layouts->set_pagedesc($user_data->first_name.$user_data->last_name);
		 $this->layouts->view('auth/userlist', $data);
	}


	public function getlist()
	{
		header('Content-Type: application/json');
        echo $this->moduser->json(); 
	}

	public function getdetail()
	{
		$id = $this->input->post('pID', TRUE);
        $row = $this->moduser->resgetdetail($id);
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
        	$identity = $this->input->post('txtusrid',TRUE);
        	$password = strtoupper($this->input->post('txtusrid',TRUE));
        	$email = $identity.'@jneshipctrl.com';
        	$additional_data = array(
                'first_name' => $this->input->post('txtusrname',TRUE),
                'iLoc' => $this->input->post('cmbloc',TRUE),
            );

            $group=array($this->input->post('cmbgrp',TRUE));

            $this->ion_auth->register($identity, $password, $email, $additional_data, $group);

        	

        	$data['success'] = true;
        }
        echo json_encode($data);


	}


	private function create_rules() 
    {
    	$this->form_validation->set_rules('txtusrid','User ID', 'trim|required|is_unique[dbusers.username]', 
    		array(
    		'required' => 'You have not provided %s.',
    		'is_unique' => '%s already exists.'
    			)
    	);
    	$this->form_validation->set_rules('txtusrname','User Name','trim|required');    	
    	$this->form_validation->set_rules('cmbgrp','Group','trim|required');
    	$this->form_validation->set_rules('cmbloc','Working Location','trim|required');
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

			$id = $this->input->post('pID',TRUE);
			$data = array(
                	'first_name' => $this->input->post('txtusrname',TRUE),
                	'iLoc' => $this->input->post('cmbloc',TRUE),
						 );
			$this->ion_auth->update($id, $data);
			$this->ion_auth->remove_from_group(NULL, $id);
			$this->ion_auth->add_to_group($this->input->post('cmbgrp',TRUE), $id);


        	$data['success'] = true;
        }
        echo json_encode($data);
	}



	private function edit_rules() 
    {
    	$this->form_validation->set_rules('txtusrname','User Name','trim|required');    	
    	$this->form_validation->set_rules('cmbgrp','Group','trim|required');
    	$this->form_validation->set_rules('cmbloc','Working Location','trim|required');
		$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }


    public function pas_res()
    {
        $data = array('success'=>false, 'message'=>array());


            $id = $this->input->post('iuserid',TRUE);
            $name = $this->input->post('susername',TRUE);
            $this->ion_auth->reset_password($name, strtoupper($name));
            $data['success'] = true;
        
        echo json_encode($data);
    }


}

/* End of file Userlist.php */
/* Location: ./application/controllers/Userlist.php */