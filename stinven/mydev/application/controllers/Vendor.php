<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor extends MY_Controller {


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
            $ingrp = array(1,4);
            if (!$this->ion_auth->in_group($ingrp))
            {
                redirect('auth/logout','refresh');
            }
            else
            {
                $this->pageuser = $this->ion_auth->user()->row();
                $this->pagerole = $this->ion_auth->get_users_groups($this->pageuser->id)->row();                
                $this->load->model('Vendor_model','modvendor');
            }
		}


	}

	public function index()
	{
        $this->layouts->set_title('Vendor');
        $this->layouts->set_pagename('Vendor List');

        $this->layouts->add_css(ASSET_VENDOR_PATH.'datatables/dataTables.bootstrap.css')
                      ->add_css(ASSET_VENDOR_PATH.'select2/select2.min.css');

        $this->layouts->add_js(ASSET_VENDOR_PATH.'datatables/jquery.dataTables.js')
                      ->add_js(ASSET_VENDOR_PATH.'datatables/dataTables.bootstrap.min.js')
                      ->add_js(ASSET_VENDOR_PATH.'select2/select2.full.min.js')
                      ->add_js(ASSET_APP_PATH.'f4eafc27'.$this->config->item('min').'.js?v='.$this->config->item('appver'));                      

        $bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";
        $bread.= "<li class='active'><a href='".base_url('vendor')."'><i class='fa fa-server'></i> Vendor</a></li>";

         $data = array(
            'user' => $this->pageuser,
            'group'=> $this->pagerole,
            'breadcrumbs'=>$bread,
            );
         //$this->layouts->set_pagedesc($user_data->first_name.$user_data->last_name);
         $this->layouts->view('vendor/_list', $data);
	}

	public function getlist()
	{
		header('Content-Type: application/json');
        echo $this->modvendor->json(); 
	}


    public function getdetail()
    {
        $sVenID = $this->input->post('sVenID', TRUE);
        $row = $this->modvendor->get($sVenID, TRUE);
        header('Content-Type: application/json');
        echo json_encode($row);
    }


    private function create_rules() 
    {

        $this->form_validation->set_rules('txtcompany','Company', 'trim|required');	
        $this->form_validation->set_rules('txtvendoradd','Alamat','trim|required');
        $this->form_validation->set_rules('txtvendorphone','Phone','trim|required');
        $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

    public function create_action()
    {
    	$data = array('success'=>false, 'message'=>array());
        $this->create_rules();

        if ($this->form_validation->run() == FALSE)
        {
            foreach ($_POST as $key => $value){
                $data['message'][$key] = form_error($key);
            }
        }else{
            $aField=array(
                'sCompany' => strtoupper($this->input->post('txtcompany',TRUE)),
                'sAddr' => strtoupper($this->input->post('txtvendoradd',TRUE)),
                'sPhone' => $this->input->post('txtvendorphone',TRUE)
            );
            $this->modvendor->insert($aField, FALSE);
            $data['success'] = true;
        }
        echo json_encode($data);
    }

    private function edit_rules() 
    {
        $this->form_validation->set_rules('txtcompany','Company','trim|required');
        $this->form_validation->set_rules('txtvendoradd','Alamat','trim|required');                
        $this->form_validation->set_rules('txtvendorphone','Phone','trim|required');
        $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

    function edit_action()
    {
        $data = array('success'=>false, 'message'=>array());
        $this->edit_rules();

        if ($this->form_validation->run() == FALSE){
            foreach ($_POST as $key => $value) 
            {
                $data['message'][$key] = form_error($key);
            }
        } else {

            $aField = array(
                'sCompany' => strtoupper($this->input->post('txtcompany',TRUE)),
                'sAddr' => $this->input->post('txtvendoradd',TRUE),
                'sPhone' => $this->input->post('txtvendorphone',TRUE)
            );
            $this->modvendor->update($aField, array('sVenID' => $this->input->post('sVenID',TRUE)));
            $data['success'] = true;
        }
        echo json_encode($data);
    }





}

