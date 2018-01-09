<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Couriers_model extends MY_Model {

	protected $_table_name = 'mstcourier';
    protected $_primary_key = 'pID';
    protected $_order_by = 'sCr_ID';
    protected $_order_by_type='ASC';

	function json() 
    {
        $this->datatables->select("mstcourier.pID, mstcourier.sCr_ID, mstcourier.sCr_Name, toloc.sLoc, mstcourier.iAct");
        $this->datatables->from('{PRE}'.$this->_table_name);
        $this->datatables->join('toloc', 'mstcourier.iLoc = toloc.iLoc', 'inner');
        // $this->datatables->join('groups', 'users_groups.group_id = groups.id', 'left');
        // $this->datatables->join('toloc', 'users.iLoc = toloc.iLoc', 'left');
            
        $this->datatables->add_column('action',
            '<button type="button" onclick="edit_courier($1)" title ="Edit" <i class="fa fa-pencil-square-o btn btn-danger btn-sm"</i></button>'
             , 'pID');
            
        return $this->datatables->generate();
    }
 

}

/* End of file Couriers_model.php */
/* Location: ./application/models/Couriers_model.php */