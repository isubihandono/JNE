<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends MY_Model {
	// protected $_table_name = 'tosvoutman';
	// protected $_primary_key = 'pSvOutID';
	// protected $_order_by = 'sSvOutDesc';
	// protected $_order_by_type='ASC';

 //    function getlist($paramdate,$paramloc){
 //        $this->datatables->select("dbtosvoutman.sSvOutDesc, IF(ScnOut.cScanOut IS NULL,0,ScnOut.cScanOut) as cScanOut, IF(ScnRec.cScanRec IS NULL,0,ScnRec.cScanRec) as cScanRec");
 //        $this->datatables->from('{PRE}'.$this->_table_name);
 //        $this->datatables->join("(select dbbaging.pSvOutID, count(dbbaging.sBarcode) as cScanOut  from dbbaging inner join dbtodlvarea on dbbaging.iDlvArea = dbtodlvarea.iDlvArea where (dbbaging.dScan='".$paramdate."') and (dbbaging.sUsrScanOut is not null) and (dbtodlvarea.iLoc =".$paramloc.") group by dbbaging.pSvOutID) ScnOut","dbtosvoutman.pSvOutID = ScnOut.pSvOutID","left");
 //        $this->datatables->join("(select dbbaging.pSvOutID, count(dbbaging.sBarcode) as cScanRec  from dbbaging inner join dbtodlvarea on dbbaging.iDlvArea = dbtodlvarea.iDlvArea where (dbbaging.dScan='".$paramdate."') and (dbbaging.dScanRec is not null) and (dbtodlvarea.iLoc = ".$paramloc.") group by dbbaging.pSvOutID) ScnRec","dbtosvoutman.pSvOutID = ScnRec.pSvOutID","left");
 //        return $this->datatables->generate();
 //    }
}