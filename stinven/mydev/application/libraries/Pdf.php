<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');  
require_once ASSET_VENDOR_PATH.'/TCPDF-master/tcpdf.php';

class Pdf extends TCPDF {
    public function __construct() {
        parent::__construct();
    }
    //Page header
    public function Header() {
        // Logo
        $image_file = ASSET_VENDOR_PATH.'images/jne.png';
		// Image($file, $x='', $y='', $w=0, $h=0, $type='', $link='', $align='', $resize=false, $dpi=300, $palign='', $ismask=false, $imgmask=false, $border=0, $fitbox=false, $hidden=false, $fitonpage=false)

        $this->Image($image_file, 10,  5, 45, 20, 'PNG', '', '', true);
        // $this->Image($image_file, 20, 10, 20, '', 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);
        // Set font
        $this->SetFont('helvetica', 'B', 24);
        // Title
        // $this->Cell(0, 15, 'CARGO CHECKLIST', 0, false, 'C', 0, '', 0, true, 'M', 'M');
		$this->Cell(0, 15, 'CARGO CHECKLIST', 0, $ln=0, 'C', 0, '', 0, false, 'T', 'B');
	}




    // Page footer
    public function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
}