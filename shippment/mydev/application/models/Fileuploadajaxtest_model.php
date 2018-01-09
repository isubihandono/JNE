<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fileuploadajaxtest_model extends MY_Model {
	protected $_table_name = 'traceaction';
	protected $_primary_key = 'iActionID';
	protected $_order_by = 'sConnote';
	protected $_order_by_type='ASC';


	function json()
	{
        $this->datatables->select('traceaction.iActionID, traceaction.sAction, traceaction.dAction, traceaction.sUser, groups.name as iGroup, toloc.sLoc as iHub
        ');
        $this->datatables->from('{PRE}'.'traceaction');
        $this->datatables-> join('groups', 'traceaction.iGroup = groups.id','left');
        $this->datatables-> join('toloc', 'traceaction.iHub = toloc.iLoc','left');

        // if ($param)
        // {
        //     $this->datatables->where($param);
        // }


        // if table have join
        // $this->datatables-> join('groups', 'tracequeue.iGroup = groups.id','left');

         // if ($param)
         // {
         //    $this->datatables->where($param);
         // }

        $this->datatables->add_column('aFiles',
            '<button type="button" onclick="show_file($1)" title ="Files" <i class="fa fa-pencil-square-o btn btn-danger btn-sm"</i></button>' 
             , 'iActionID');
            
        return $this->datatables->generate();
	}

}

/* End of file Fileuploadajaxtest_model.php */
/* Location: ./application/models/Fileuploadajaxtest_model.php */