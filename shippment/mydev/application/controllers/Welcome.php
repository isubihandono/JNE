<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends MY_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */

	public function __construct()
	{
		parent::__construct();
		// $this->load->model('User_model','usermod');

	}

	public function index()
	{
		// if (!$this->ion_auth->logged_in())
		// {
		 	$this->load->view('welcome_message');	
		// }
		// else
		// {
		// 	echo "anda sudah login";
		// 	//$this->layouts->view('divisions/_list', $vardata);	
		// }

  //       	$data = array(
  //       		'sUserID' =>'cupulagi',
  //               'sUserName' => 'Dasar CUPU LOE',
  //               'iLvl' => '1'
  //           );

  //           //$this->User_model->insert($aField, FALSE);


		// //print_r($data);
		// $this->usermod->insert($data, FALSE);

		
	}
}
