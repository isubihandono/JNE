<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

/**
* 
*/
class Regulartables
{
	private $tabhead;
	private $tabfooter;


    public function __construct()
    {
      $this->ci =& get_instance();
    }

    public function column($columnname, $hasfooter=FALSE)
    {
    	$this->tabhead = $columnname;
    	$this->tabfooter = (!$hasfooter) ? '' : $columnname;
    }

    public function generated()
    {
    	$tabreturn = '';
    }




}









