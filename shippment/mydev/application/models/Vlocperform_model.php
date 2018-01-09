<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vlocperform_model extends MY_Model {
	protected $_table_name = 'toloc';
	protected $_primary_key = 'iLoc';
	protected $_order_by = 'sLoc';
	protected $_order_by_type='DESC';

	function json($myparam=null,$myparam2=null) 
    {
        if(!empty($myparam)||!empty($myparam2)){
            $this->datatables->select(
                "dbtoloc.iLoc, dbtoloc.sLoc, IFNULL(dbhubperformresult.zOpen,0) as Opencase, 
IFNULL(dbhubperformresult.zInternal,0) as InternalCase,
IFNULL(dbhubperformresult.zExternal,0) as ExternalCase,
IFNULL(dbhubperformresult.zTotalbyHub,0) as TotalByHub");
        $this->datatables->from('{PRE}'.$this->_table_name);
        $this->datatables->join(
            "(Select dbhperform.iHub, sum(dbhperform.iOpenCase) as zOpen, sum(dbhperform.iInterPro) as zInternal, sum(dbhperform.iExtPro) as zExternal, 
sum(dbhperform.iOpenCase) + sum(dbhperform.iInterPro) + sum(dbhperform.iExtPro) as zTotalbyHub
From(select  dbtracequeue.iHub, if(dbtracequeue.iTrStat = 1,1,0) as iOpenCase, if(dbstatresp.iCategory = 1,1,0) as iInterPro, if(dbstatresp.iCategory = 0,1,0) as iExtPro from dbtracequeue
left join dbstatresp on dbtracequeue.iStatResp = dbstatresp.iStatResp where dbtracequeue.dDate between '$myparam' and '$myparam2'
) dbhperform Group by dbhperform.iHub) dbhubperformresult","dbtoloc.iLoc = dbhubperformresult.iHub","LEFT"
        );
        return $this->datatables->generate();
        }
    }
    
    function get_detail($hub)
    {
        $this->db->where('toloc.sLoc', $hub);
        return $this->db->get('toloc')->row();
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
        return $this->datatables->generate();
    }
    function getviewopencase($param=null){
        $this->datatables->select('dbtracequeue.sConnote, dbtracequeue.sCr_ID, dbmstcourier.sCr_Name');
        $this->datatables->from('{PRE}'.'tracequeue');
        $this->datatables->join("dbmstcourier", "dbtracequeue.sCr_ID = dbmstcourier.sCr_ID", "left");
        if($param)
            $this->datatables->where($param);
        else
            $this->datatables->where(array('tracequeue.iHub'=>'0'));
        return $this->datatables->generate();
    }

    function getproblem($param=null){
       $this->datatables->select('dbtracequeue.sConnote, dbtracequeue.sCr_ID, dbmstcourier.sCr_Name');
       $this->datatables->from('{PRE}'.'tracequeue');
       $this->datatables->join('dbmstcourier','dbtracequeue.sCr_ID = dbmstcourier.sCr_ID','left');
       if($param){
        $this->datatables->where($param);
       }else{
        $this->datatables->where("(dbtracequeue.dDate ='0000-00-00') AND (dbtracequeue.iStatResp = '100000') AND (dbtracequeue.iHub = '1000000000')");
       }
       return $this->datatables->generate();
    }

    function getexcel($myparam) 
    {
        $this->db->select("dbtoloc.iLoc, dbtoloc.sLoc, IFNULL(dbhubperformresult.zOpen,0) as Opencase, IFNULL(dbhubperformresult.zInternal,0) as InternalCase, IFNULL(dbhubperformresult.zExternal,0) as ExternalCase, IFNULL(dbhubperformresult.zTotalbyHub,0) as TotalByHub");
        $this->db->from('{PRE}'.$this->_table_name);
        $this->db->join("(Select dbhperform.iHub, sum(dbhperform.iOpenCase) as zOpen, sum(dbhperform.iInterPro) as zInternal, sum(dbhperform.iExtPro) as zExternal, sum(dbhperform.iOpenCase) + sum(dbhperform.iInterPro) + sum(dbhperform.iExtPro) as zTotalbyHub From(select  dbtracequeue.iHub, if(dbtracequeue.iTrStat = 1,1,0) as iOpenCase, if(dbstatresp.iCategory = 1,1,0) as iInterPro, if(dbstatresp.iCategory = 0,1,0) as iExtPro from dbtracequeue left join dbstatresp on dbtracequeue.iStatResp = dbstatresp.iStatResp where ".$myparam.") dbhperform Group by dbhperform.iHub) dbhubperformresult","dbtoloc.iLoc = dbhubperformresult.iHub","LEFT");
        $q=$this->db->get();
        $this->excel->setActiveSheetIndex(0);
        $this->excel->getActiveSheet()->setTitle('Location Performance');
        $this->excel->getActiveSheet()->setCellValue('A1', 'No');
        $this->excel->getActiveSheet()->setCellValue('B1', 'Location');
        $this->excel->getActiveSheet()->setCellValue('C1', 'Open Case');
        $this->excel->getActiveSheet()->setCellValue('D1', 'Internal');
        $this->excel->getActiveSheet()->setCellValue('E1', 'External');
        $this->excel->getActiveSheet()->setCellValue('F1', 'Total');
        $NO=1;
        $LINE=2;
        foreach ($q->result() as $key => $value) {
            $this->excel->getActiveSheet()->setCellValue('A'.$LINE, $NO);
            $this->excel->getActiveSheet()->setCellValue('B'.$LINE, $value->sLoc);
            $this->excel->getActiveSheet()->setCellValue('C'.$LINE, $value->Opencase);
            $this->excel->getActiveSheet()->setCellValue('D'.$LINE, $value->InternalCase);
            $this->excel->getActiveSheet()->setCellValue('E'.$LINE, $value->ExternalCase);
            $this->excel->getActiveSheet()->setCellValue('F'.$LINE, $value->TotalByHub);
            $LINE ++;
            $NO ++;
        }
        date_default_timezone_set('Asia/Jakarta');
        $filename=date("dmYHis").'.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
        $objWriter->save('php://output');
    }

    function getexcel2($param=null){
        $this->db->select('dbtracequeue.sConnote, dbtracequeue.sCr_ID, dbmstcourier.sCr_Name');
        $this->db->from('{PRE}'.'tracequeue');
        $this->db->join("dbmstcourier", "dbtracequeue.sCr_ID = dbmstcourier.sCr_ID", "left");
        if($param)
            $this->db->where($param);
        else
            $this->db->where(array('tracequeue.iHub'=>'0'));
        $q=$this->db->get();
        $this->excel->setActiveSheetIndex(0);
        $this->excel->getActiveSheet()->setTitle('Location Performance Open case');
        $this->excel->getActiveSheet()->setCellValue('A1', 'No');
        $this->excel->getActiveSheet()->setCellValue('B1', 'Connote');
        $this->excel->getActiveSheet()->setCellValue('C1', 'Courier Id');
        $this->excel->getActiveSheet()->setCellValue('D1', 'Courier Name');
        $NO=1;
        $LINE=2;
        foreach ($q->result() as $key => $value) {
            $this->excel->getActiveSheet()->setCellValue('A'.$LINE, $NO);
            $this->excel->getActiveSheet()->setCellValue('B'.$LINE, $value->sConnote);
            $this->excel->getActiveSheet()->setCellValue('C'.$LINE, $value->sCr_ID);
            $this->excel->getActiveSheet()->setCellValue('D'.$LINE, $value->sCr_Name);
            $LINE ++;
            $NO ++;
        }
        date_default_timezone_set('Asia/Jakarta');
        $filename=date("dmYHis").'.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
        $objWriter->save('php://output');
    }
}