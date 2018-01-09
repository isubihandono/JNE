<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');  
require_once ASSET_VENDOR_PATH."PHPExcel-1.8/Classes/PHPExcel/IOFactory.php";
require_once ASSET_VENDOR_PATH."PHPExcel-1.8/Classes/PHPExcel.php";
class Excel extends PHPExcel {
    public function __construct() {
        parent::__construct();
    }
}