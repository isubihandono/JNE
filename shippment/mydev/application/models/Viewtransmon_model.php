<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Viewtransmon_model extends MY_Model {
	protected $_table_name = 'tracequeue';
	protected $_primary_key = 'pID';
	protected $_order_by = 'tracequeue.pID';
	protected $_order_by_type='ASC';

	function json($myparam) 
    {
        $this->datatables->select('tracequeue.pID,
			tracequeue.sConnote, tracequeue.dDate, 
            CASE WHEN dbtracequeue.iTrStat = 1 THEN DATEDIFF(now(),dbtracequeue.dDate) 
            WHEN dbtracequeue.iTrStat = 0 THEN DATEDIFF(dbtracequeue.dClosing,dbtracequeue.dDate) 
            END as aging, infosource.sSource, tracequeue.sName,
			totrigger.sTrigger, tracequeue.dInbound, torec.sRec, tracequeue.sRecName, tracequeue.sOrigin,
			tosrv.sSrv, tracequeue.iWg, tracequeue.iPcs, tracequeue.sContents, mstcourier.sCr_Name as sCourier, toloc.sLoc,
			tracequeue.iCase, tracequeue.sLastUpdate, groups.name as iGroup, tracestat.sTrStat, statresp.sStatResp,
            dbtracequeue.dClosing           
     	');

        $this->datatables->from('{PRE}'.$this->_table_name);
        $this->datatables-> join('infosource', 'tracequeue.iSource = infosource.iSource', 'left');
        $this->datatables-> join('totrigger', 'tracequeue.iTrigger = totrigger.iTrigger', 'left');
        $this->datatables-> join('torec', 'tracequeue.iRec = torec.iRec', 'left');
        $this->datatables-> join('tosrv', 'tracequeue.iSrv = tosrv.iSrv', 'left');
        $this->datatables-> join('toloc', 'tracequeue.iHub = toloc.iLoc','left');
        $this->datatables-> join('groups', 'tracequeue.iGroup = groups.id','left');
        $this->datatables-> join('tracestat', 'tracequeue.iTrStat = tracestat.iTrStat','left');
        $this->datatables-> join('statresp', 'tracequeue.iStatResp = statresp.iStatResp','left');
        $this->datatables-> join('mstcourier', 'tracequeue.sCr_ID = mstcourier.sCr_ID','left');




        if(!empty($myparam)){
            $this->datatables->where($myparam);    
        }else{
            $this->datatables->where("tracequeue.dDate='1000-01-01'");    
        }
        
        $atts = array(

                'scrollbars'  => 'yes',
                'status'      => 'yes',
                'resizable'   => 'yes',
                'fullscreen' => 'yes',
                'window_name' => '_blank',
        );
        // $this->datatables->unset_column('sConnote');
        // $this->datatables->add_column('sConnote',anchor_popup(base_url('viewtransmon/view/$1'), '$1', $atts),'sConnote');
        // $this->datatables->unset_column('iCase');
        // $this->datatables->add_column('iCase','CU');
            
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
        '<button type="button" onclick="show_mdlfiles($1)" title ="Show Files" <i class="fa fa-file-image-o btn btn-danger btn-sm"</i></button>'
         , 'iActionID');

        return $this->datatables->generate();
    }

    function getexcel($myparam) 
    {
        $this->db->select('tracequeue.pID,
            tracequeue.sConnote, tracequeue.dDate, 
            CASE WHEN dbtracequeue.iTrStat = 1 THEN DATEDIFF(now(),dbtracequeue.dDate) 
            WHEN dbtracequeue.iTrStat = 0 THEN DATEDIFF(dbtracequeue.dClosing,dbtracequeue.dDate) 
            END as aging, infosource.sSource, tracequeue.sName,
            totrigger.sTrigger, tracequeue.dInbound, torec.sRec, tracequeue.sRecName, tracequeue.sOrigin,
            tosrv.sSrv, tracequeue.iWg, tracequeue.iPcs, tracequeue.sContents, mstcourier.sCr_Name as sCourier, toloc.sLoc,
            tracequeue.iCase, tracequeue.sLastUpdate, groups.name as iGroup, tracestat.sTrStat, statresp.sStatResp,
            dbtracequeue.dClosing           
        ');

        $this->db->from('{PRE}'.$this->_table_name);
        $this->db-> join('infosource', 'tracequeue.iSource = infosource.iSource', 'left');
        $this->db-> join('totrigger', 'tracequeue.iTrigger = totrigger.iTrigger', 'left');
        $this->db-> join('torec', 'tracequeue.iRec = torec.iRec', 'left');
        $this->db-> join('tosrv', 'tracequeue.iSrv = tosrv.iSrv', 'left');
        $this->db-> join('toloc', 'tracequeue.iHub = toloc.iLoc','left');
        $this->db-> join('groups', 'tracequeue.iGroup = groups.id','left');
        $this->db-> join('tracestat', 'tracequeue.iTrStat = tracestat.iTrStat','left');
        $this->db-> join('statresp', 'tracequeue.iStatResp = statresp.iStatResp','left');
        $this->db-> join('mstcourier', 'tracequeue.sCr_ID = mstcourier.sCr_ID','left');
        if(!empty($myparam)){
            $this->db->where($myparam);    
        }else{
            $this->db->where("tracequeue.dDate='1000-01-01'");    
        }
        $q=$this->db->get();
        //activate worksheet number 1
        $this->excel->setActiveSheetIndex(0);
        //name the worksheet
        $this->excel->getActiveSheet()->setTitle('Shipment Case');
        // column header
        $this->excel->getActiveSheet()->setCellValue('A1', 'No');
        $this->excel->getActiveSheet()->setCellValue('B1', 'Connote');
        $this->excel->getActiveSheet()->setCellValue('C1', 'Date Claim');
        $this->excel->getActiveSheet()->setCellValue('D1', 'Days');
        $this->excel->getActiveSheet()->setCellValue('E1', 'Data Source');
        $this->excel->getActiveSheet()->setCellValue('F1', 'Name');
        $this->excel->getActiveSheet()->setCellValue('G1', 'Trigger From');
        $this->excel->getActiveSheet()->setCellValue('H1', 'Date Inbound');
        $this->excel->getActiveSheet()->setCellValue('I1', 'POD Status');
        $this->excel->getActiveSheet()->setCellValue('J1', 'Rec.Name');
        $this->excel->getActiveSheet()->setCellValue('K1', 'Origin');
        $this->excel->getActiveSheet()->setCellValue('L1', 'Services');
        $this->excel->getActiveSheet()->setCellValue('M1', 'Weight');
        $this->excel->getActiveSheet()->setCellValue('N1', 'Qty');
        $this->excel->getActiveSheet()->setCellValue('O1', 'Contents');
        $this->excel->getActiveSheet()->setCellValue('P1', 'Courier');
        $this->excel->getActiveSheet()->setCellValue('Q1', 'HUB');
        $this->excel->getActiveSheet()->setCellValue('R1', 'CASE');
        $this->excel->getActiveSheet()->setCellValue('S1', 'Last Update');
        $this->excel->getActiveSheet()->setCellValue('T1', 'Member Of');
        $this->excel->getActiveSheet()->setCellValue('U1', 'Status');
        $this->excel->getActiveSheet()->setCellValue('V1', 'Closing Date');
        $this->excel->getActiveSheet()->setCellValue('W1', 'Problem');
        $NO=1;
        $LINE=2;
        foreach ($q->result() as $key => $value) {
            $this->excel->getActiveSheet()->setCellValue('A'.$LINE, $NO);
            $this->excel->getActiveSheet()->setCellValue('B'.$LINE, $value->sConnote);
            $this->excel->getActiveSheet()->setCellValue('C'.$LINE, $value->dDate);
            $this->excel->getActiveSheet()->setCellValue('D'.$LINE, $value->aging);
            $this->excel->getActiveSheet()->setCellValue('E'.$LINE, $value->sSource);
            $this->excel->getActiveSheet()->setCellValue('F'.$LINE, $value->sName);
            $this->excel->getActiveSheet()->setCellValue('G'.$LINE, $value->sTrigger);
            $this->excel->getActiveSheet()->setCellValue('H'.$LINE, $value->dInbound);
            $this->excel->getActiveSheet()->setCellValue('I'.$LINE, $value->sRec);
            $this->excel->getActiveSheet()->setCellValue('J'.$LINE, $value->sRecName);
            $this->excel->getActiveSheet()->setCellValue('K'.$LINE, $value->sOrigin);
            $this->excel->getActiveSheet()->setCellValue('L'.$LINE, $value->sSrv);
            $this->excel->getActiveSheet()->setCellValue('M'.$LINE, $value->iWg);
            $this->excel->getActiveSheet()->setCellValue('N'.$LINE, $value->iPcs);
            $this->excel->getActiveSheet()->setCellValue('O'.$LINE, $value->sContents);
            $this->excel->getActiveSheet()->setCellValue('P'.$LINE, $value->sCourier);
            $this->excel->getActiveSheet()->setCellValue('Q'.$LINE, $value->sLoc);
            $this->excel->getActiveSheet()->setCellValue('R'.$LINE, $value->iCase);
            $this->excel->getActiveSheet()->setCellValue('S'.$LINE, $value->sLastUpdate);
            $this->excel->getActiveSheet()->setCellValue('T'.$LINE, $value->iGroup);
            $this->excel->getActiveSheet()->setCellValue('U'.$LINE, $value->sTrStat);
            $this->excel->getActiveSheet()->setCellValue('V'.$LINE, $value->sStatResp);
            $this->excel->getActiveSheet()->setCellValue('W'.$LINE, $value->dClosing);
            $LINE ++;
            $NO ++;
        }
        //change the font size
        // $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(20);
        //make the font become bold
        // $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
        //merge cell A1 until D1
        // $this->excel->getActiveSheet()->mergeCells('A1:D1');
        //set aligment to center for that merged cell (A1 to D1)
        // $this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        date_default_timezone_set('Asia/Jakarta');
        $filename=date("dmYHis").'.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
                     
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

}