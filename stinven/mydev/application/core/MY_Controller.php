<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

	//public $data = array();



	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->library(array('layouts','form_validation','datatables','ion_auth','session','breadcrumbs','bowoslib','excel'));
		$this->load->helper(array('bowo_helper','language','security','url','cookie','form'));
	}

}
