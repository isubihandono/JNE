<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vcourierperform_model extends MY_Model {
	protected $_table_name = 'mstcourier';
	protected $_primary_key = 'sCr_ID';
	protected $_order_by = 'sCr_Name';
	protected $_order_by_type='DESC';


	function json($myparam=null,$myparam2=null, $iloc=null) 
    {
        if(!empty($myparam)&&!empty($myparam2)){
          $this->datatables->select("dbmstcourier.sCr_ID, dbmstcourier.sCr_Name, IFNULL(dbcrperformresult.zOpen,0) as Opencase, IFNULL(dbcrperformresult.zInternal,0) as InternalCase, IFNULL(dbcrperformresult.zExternal,0) as ExternalCase, IFNULL(dbcrperformresult.zTotalbyHub,0) as TotalByHub");
          $this->datatables->from('{PRE}'.$this->_table_name);
          $this->datatables->join(
            "(Select dbcrperform.sCr_ID, sum(dbcrperform.iOpenCase) as zOpen, sum(dbcrperform.iInterPro) as zInternal, sum(dbcrperform.iExtPro) as zExternal, sum(dbcrperform.iOpenCase) + sum(dbcrperform.iInterPro) + sum(dbcrperform.iExtPro) as zTotalbyHub From(select dbtracequeue.sCr_ID, if(dbtracequeue.iTrStat = 1,1,0) as iOpenCase, if(dbstatresp.iCategory = 1,1,0) as iInterPro, if(dbstatresp.iCategory = 0,1,0) as iExtPro from dbtracequeue left join dbstatresp on dbtracequeue.iStatResp = dbstatresp.iStatResp where (dbtracequeue.dDate between '$myparam' and '$myparam2'))dbcrperform Group by dbcrperform.sCr_ID) dbcrperformresult","dbmstcourier.sCr_ID = dbcrperformresult.sCr_ID", "left");
          if ($iloc)
            $this->datatables->where('dbmstcourier.iLoc', $iloc);
          return $this->datatables->generate();
        }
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

    function getexcel($myparam, $iloc=null)
    {
        $this->db->select("dbmstcourier.sCr_ID, dbmstcourier.sCr_Name, IFNULL(dbcrperformresult.zOpen,0) as Opencase, IFNULL(dbcrperformresult.zInternal,0) as InternalCase, IFNULL(dbcrperformresult.zExternal,0) as ExternalCase, IFNULL(dbcrperformresult.zTotalbyHub,0) as TotalByHub");
        $this->db->from('{PRE}'.$this->_table_name);
        $this->db->join(
            "(Select dbcrperform.sCr_ID, sum(dbcrperform.iOpenCase) as zOpen, sum(dbcrperform.iInterPro) as zInternal, sum(dbcrperform.iExtPro) as zExternal, sum(dbcrperform.iOpenCase) + sum(dbcrperform.iInterPro) + sum(dbcrperform.iExtPro) as zTotalbyHub From(select dbtracequeue.sCr_ID, if(dbtracequeue.iTrStat = 1,1,0) as iOpenCase, if(dbstatresp.iCategory = 1,1,0) as iInterPro, if(dbstatresp.iCategory = 0,1,0) as iExtPro from dbtracequeue left join dbstatresp on dbtracequeue.iStatResp = dbstatresp.iStatResp where (".$myparam."))dbcrperform Group by dbcrperform.sCr_ID) dbcrperformresult","dbmstcourier.sCr_ID = dbcrperformresult.sCr_ID", "left");
          if ($iloc)
            $this->db->where('dbmstcourier.iLoc', $iloc);
        $q=$this->db->get();
        $this->excel->setActiveSheetIndex(0);
        $this->excel->getActiveSheet()->setTitle('Location Performance');
        $this->excel->getActiveSheet()->setCellValue('A1', 'No#');
        $this->excel->getActiveSheet()->setCellValue('B1', 'Courier ID');
        $this->excel->getActiveSheet()->setCellValue('C1', 'Courier Name');
        $this->excel->getActiveSheet()->setCellValue('D1', 'Open Case');
        $this->excel->getActiveSheet()->setCellValue('E1', 'Internal');
        $this->excel->getActiveSheet()->setCellValue('F1', 'External');
        $this->excel->getActiveSheet()->setCellValue('G1', 'Total');
        $NO=1;
        $LINE=2;
        foreach ($q->result() as $key => $value) {
            $this->excel->getActiveSheet()->setCellValue('A'.$LINE, $NO);
            $this->excel->getActiveSheet()->setCellValue('B'.$LINE, $value->sCr_ID);
            $this->excel->getActiveSheet()->setCellValue('C'.$LINE, $value->sCr_Name);
            $this->excel->getActiveSheet()->setCellValue('D'.$LINE, $value->Opencase);
            $this->excel->getActiveSheet()->setCellValue('E'.$LINE, $value->InternalCase);
            $this->excel->getActiveSheet()->setCellValue('F'.$LINE, $value->ExternalCase);
            $this->excel->getActiveSheet()->setCellValue('G'.$LINE, $value->TotalByHub);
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

    function getexcel2($myparam)
    {

        $this->db->select('dbtracequeue.sConnote, dbtracequeue.sCr_ID, dbmstcourier.sCr_Name');
        $this->db->from('{PRE}'.'tracequeue');
        $this->db->join("dbmstcourier", "dbtracequeue.sCr_ID = dbmstcourier.sCr_ID", "left");
        if($param)
            $this->db->where($param);
        else
            $this->db->where(array('tracequeue.iHub'=>'0'));
        $q=$this->db->get();
        $this->excel->setActiveSheetIndex(0);
        $this->excel->getActiveSheet()->setTitle('Courier Performance Open Case');
        $this->excel->getActiveSheet()->setCellValue('A1', 'No#');
        $this->excel->getActiveSheet()->setCellValue('B1', 'Connote');
        $NO=1;
        $LINE=2;
        foreach ($q->result() as $key => $value) {
            $this->excel->getActiveSheet()->setCellValue('A'.$LINE, $NO);
            $this->excel->getActiveSheet()->setCellValue('B'.$LINE, $value->sConnote);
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