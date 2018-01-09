<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_model extends MY_Model {
	protected $_table_name = 'dbvendor';
	protected $_primary_key = 'sVenID';
	protected $_order_by = 'sVenID';
	protected $_order_by_type='ASC';

	function json()
	{
		$this->datatables->select("
			dbvendor.sVenID,
			dbvendor.sCompany,
			dbvendor.sAddr,
			dbvendor.sPhone")
		;
		$this->datatables->from('{PRE}'.$this->_table_name);
		$this->datatables->add_column('action',
            '<button type="button" onclick="edit_vendor($1)" title ="Edit" <i class="fa fa-pencil-square-o btn btn-danger btn-sm"</i></button>'
             , 'sVenID');
            
        return $this->datatables->generate();
    }

}