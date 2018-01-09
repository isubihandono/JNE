<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 


class Bowoslib
{
	public function __construct()
	{
		$this->CI =& get_instance();
	}

	public function formatdatedmytoymd($pdate)
	{
		$resdate  = str_replace('/', '-', $pdate);
		$resdate = date('Y-m-d', strtotime($resdate));
		return $resdate;
	}

	public function formatdateymdtodmy($pdate)
	{
		$vdate = new DateTime($pdate);
		return $vdate->format('d/m/Y');

	}


	public function get_randomtoken()
	{
		return bin2hex(random_bytes(50));
	}

	public function getserverdate($format="Y-m-d H:i:s")
	{
		date_default_timezone_set('Asia/Jakarta');
		return date($format);
	}





}