<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cstracequeue_model extends MY_Model {
	protected $_table_name = 'tracequeue';
	protected $_primary_key = 'pID';
	protected $_order_by = 'pID';
	protected $_order_by_type='DESC';

    
	function json($param=null) 
    {
        $this->datatables->select('tracequeue.pID,
			tracequeue.sConnote, tracequeue.dDate, DATEDIFF(now(),dbtracequeue.dDate) as aging, infosource.sSource, tracequeue.sName,
			totrigger.sTrigger, tracequeue.dInbound, torec.sRec, tracequeue.sRecName, tracequeue.sOrigin,
			tosrv.sSrv, tracequeue.iWg, tracequeue.iPcs, tracequeue.sContents, mstcourier.sCr_Name, toloc.sLoc,
			tracequeue.iCase, tracequeue.sLastUpdate, groups.name as sGroupName            
     	');

        $this->datatables->from('{PRE}'.$this->_table_name);
        $this->datatables-> join('infosource', 'tracequeue.iSource = infosource.iSource', 'inner');
        $this->datatables-> join('totrigger', 'tracequeue.iTrigger = totrigger.iTrigger', 'inner');
        $this->datatables-> join('torec', 'tracequeue.iRec = torec.iRec', 'inner');
        $this->datatables-> join('tosrv', 'tracequeue.iSrv = tosrv.iSrv', 'inner');
        $this->datatables-> join('toloc', 'tracequeue.iHub = toloc.iLoc','inner');
        $this->datatables-> join('groups', 'tracequeue.iGroup = groups.id','inner');
        $this->datatables-> join('mstcourier', 'tracequeue.sCr_ID = mstcourier.sCr_ID','inner');


        $this->datatables->where(array('tracequeue.iTrStat'=>'1'));

         if ($param)
         {
            $this->datatables->where($param);
         }


        // $this->datatables->unset_column('sConnote');
        // $this->datatables->add_column('sConnote',
        // 	'<a href="'.base_url('cstracequeue/edit/$1').'" target="_blank">$1</a>'
        // 	,'sConnote');
        // $atts = array(
        //         'scrollbars'  => 'yes',
        //         'status'      => 'yes',
        //         'resizable'   => 'yes',
        //         'fullscreen' => 'yes',
        //         'window_name' => '_blank',
        // );

        // $this->datatables->add_column('sConnote',
        //     anchor_popup(base_url('cstracequeue/edit/$1'), '$1', $atts)
        //     ,'sConnote');
        $this->datatables->unset_column('iCase');
        $this->datatables->add_column('iCase','CU');

        // $this->datatables->add_column('action',
   
        //     '<button type="button" onclick="edit_data($1)" title ="Edit" <i class="fa fa-pencil-square-o btn btn-danger btn-sm"</i></button>' 

        //      , 'pID');
            
        return $this->datatables->generate();
    }

    function get_detail($Connote)
    {
        $this->db->where('tracequeue.sConnote', $Connote);
        return $this->db->get('tracequeue')->row();
    }

    function gaction($param=null)
    {
        $this->datatables->select('traceaction.iActionID, traceaction.sAction, traceaction.dAction, traceaction.sUser, groups.name as iGroup, toloc.sLoc as iHub
        ');
        $this->datatables->from('{PRE}'.'traceaction');
        $this->datatables-> join('groups', 'traceaction.iGroup = groups.id','left');
        $this->datatables-> join('toloc', 'traceaction.iHub = toloc.iLoc','left');

        if ($param)
        {
            $this->datatables->where($param);
        }

            $this->datatables->add_column('files',
            '<button type="button" onclick="show_mdlfiles($1)" title ="Show Files" <i class="fa fa-file-archive-o btn btn-danger btn-sm"</i></button>'
             , 'iActionID');


        return $this->datatables->generate();
    } 


    function testing($Connotes)
    {
    	return '<a href="/cstracequeue/edit/'.$Connotes.'">'.$Connotes.'</a>"';
    }

    function insertaction($data)
    {
        $this->db->set($data);
        $this->db->insert('{PRE}traceaction');
        $id = $this->db->insert_id();
        return $id;
    }
	

}

/* End of file Cstracequeue_model.php */
/* Location: ./application/models/Cstracequeue_model.php */