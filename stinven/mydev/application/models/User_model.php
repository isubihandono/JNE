<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends MY_Model {
	protected $_table_name = 'users';
	protected $_primary_key = 'ID';
	protected $_order_by = 'ID';
	protected $_order_by_type='DESC';


	function json() 
    {
        $this->datatables->select("
			users.id, users.username,  CONCAT(COALESCE(dbusers.first_name,''),' ',COALESCE(dbusers.last_name,'')) as userflname, users_groups.group_id, dbgroups.name as group_name, users.active, toloc.sLoc as slocation 
     	");


        $this->datatables->from('{PRE}'.$this->_table_name);
        $this->datatables->join('users_groups', 'users.id = users_groups.user_id', 'left');
        $this->datatables->join('groups', 'users_groups.group_id = groups.id', 'left');
        $this->datatables->join('toloc', 'users.iLoc = toloc.iLoc', 'left');



        	
        $this->datatables->add_column('action',
            '<button type="button" onclick="edit_usr($1)" title ="Edit" <i class="fa fa-pencil-square-o btn btn-danger btn-sm"</i></button>'. ' '.
            '<button type="button" onclick="reset_password($1)" title ="Reset Password" <i class="fa fa-undo fa fa-lock btn btn-info btn-sm"</i></button>' 
             , 'id');
            
        return $this->datatables->generate();
    }

    function resgetdetail($id=NULL)
    {

        $this->db->select('users.id, users.username, users.first_name, users_groups.group_id, users.iLoc,');
        $this->db->join('users_groups', 'users.id = users_groups.user_id', 'left');
        if ($id)
        {
            $this->db->where('users.id', $id);
        }
        return $this->db->get('users')->row();


    }



}

