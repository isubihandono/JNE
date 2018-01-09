<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vlocperformtest extends MY_Controller {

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
                $this->load->model('Couriers_model','modcouriers');
            }
		}
	}

	public function index()
	{
		
	}

}

/* End of file Vlocperformtest.php */
/* Location: ./application/controllers/Vlocperformtest.php */