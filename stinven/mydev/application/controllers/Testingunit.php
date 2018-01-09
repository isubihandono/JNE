<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Testingunit extends MY_Controller {

	private $pageuser, $pagerole;

	public function __construct()
	{
		parent::__construct();

	}

	public function index()
	{
			$this->pageuser = $this->ion_auth->user()->row();
			$this->pagerole = $this->ion_auth->get_users_groups($this->pageuser->id)->row();
			//print_r($this->pageuser);

			print_r($this->pagerole);
			echo '<br></br>';
			echo $this->bowoslib->get_randomtoken();
			echo '<br></br>';
			echo base_url("image");
			echo '<br></br>';
			echo $this->config->item('file_upload_path'); 
			echo '<br></br>';
			echo $this->bowoslib->getserverdate();


			
	}

}

/* End of file Testingunit.php */
/* Location: ./application/controllers/Testingunit.php */