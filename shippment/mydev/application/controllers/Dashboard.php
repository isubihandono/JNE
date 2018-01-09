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
	}

	public function index()
	{
		$bread = "<li><a href='".base_url('dashboard')."'><i class='fa fa-dashboard'></i> Dashboard</a></li>";

		 $this->layouts->set_title('Dashboard');
		 $this->layouts->set_pagename('Welcome');
		 $user=$this->ion_auth->user()->row();
		 $role=$this->ion_auth->get_users_groups($user->id)->row();
		 $data = array(
		 	'user' => $user,
		 	'group'=> $role,
		 	'breadcrumbs'=>$bread,
		 	);
		 //$this->layouts->set_pagedesc($user_data->first_name.$user_data->last_name);
		 $this->layouts->view('dashboard/dashboard', $data);
			
	}


	public function applogout()
	{
		redirect('auth/logout','refresh');
	}

}

/* End of file Dashboard.php */
/* Location: ./application/controllers/Dashboard.php */