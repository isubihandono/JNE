<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Group_model extends MY_Model {
	protected $_table_name = 'groups';
	protected $_primary_key = 'id';
	protected $_order_by = 'id';
	protected $_order_by_type='ASC';



	function json($param=null) 
    {
        $this->datatables->select('groups.id,
			groups.name, groups.description            
     	');

        $this->datatables->from('{PRE}'.$this->_table_name);

        // if table have join
        // $this->datatables-> join('groups', 'tracequeue.iGroup = groups.id','left');

         if ($param)
         {
            $this->datatables->where($param);
         }

        $this->datatables->add_column('action',
            '<button type="button" onclick="edit_grp($1)" title ="Edit" <i class="fa fa-pencil-square-o btn btn-danger btn-sm"</i></button>' 
             , 'id');
            
        return $this->datatables->generate();
    }
	

}

/* End of file modelName.php */
/* Location: ./application/models/modelName.php */