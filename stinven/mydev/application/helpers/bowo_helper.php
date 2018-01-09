<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

//private $ci=get_instance();


function bw_dropdown($name,$table, $fld_id, $fld_desc, $where = NULL, $data_value, $null_value)
{
	$ci = get_instance();
	$ci->db->order_by($fld_id,'ASC');
	if ($where !== NULL)
		{
			$rs=  $ci->db->get_where($table,$where)->result();
		}
		else
		{
			$rs = $ci->db->get($table)->result();
		}
	
	$b_drop = "<select name='$name' id='$name' class='form-control select2' style='width:100%'>";
	$b_drop.= "<option value=''>$null_value</option>";
	foreach ($rs as $d)
	{
        $b_drop .="<option value='".html_escape($d->$fld_id)."'";
        $b_drop .= $data_value==$d->$fld_id?" selected='selected'":'';
        $b_drop .=">".  strtoupper(html_escape($d->$fld_desc))."</option>";
	}
	$b_drop .="</select>";
	return $b_drop;              
}

function bw_dropdown2($name,$table, $fld_id, $fld_desc, $where = NULL, $data_value, $null_value, $extra=null)
{
	$ci = get_instance();
	$ci->db->order_by($fld_id,'ASC');
	if ($where !== NULL)
		{
			$rs=  $ci->db->get_where($table,$where)->result();
		}
		else
		{
			$rs = $ci->db->get($table)->result();
		}
	
	$b_drop = "<select name='$name' id='$name' "._attributes_to_string($extra).">";
	$b_drop.= "<option value=''>$null_value</option>";
	foreach ($rs as $d)
	{
        $b_drop .="<option value='".html_escape($d->$fld_id)."'";
        $b_drop .= $data_value==$d->$fld_id?" selected='selected'":'';
        $b_drop .=">".  strtoupper(html_escape($d->$fld_desc))."</option>";
	}
	$b_drop .="</select>";
	return $b_drop;  
}

function bw_dateformatSQL($param){
	$date=substr($param, 0, 2);
	$month=substr($param, 3, 2);
	$year=substr($param, 6, 4);
	return $year."-".$month."-".$date;
}
function bw_dateformatDESC($param){
	$date=substr($param, 8, 2);
	$month=substr($param, 5, 2);
	$year=substr($param, 0, 4);
	return $date."-".$month."-".$year;
}