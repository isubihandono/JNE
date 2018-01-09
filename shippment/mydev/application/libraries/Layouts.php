<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 


class Layouts{

	private $CI;

	private $mytitle;

	private $title_sparator = ' | ';

	private $box_title;

	private $page_name;

	private $page_desc;

	private $includes = array();

	private $mycsss = array();

	private $myjss = array(); 

	public function __construct()
	{
		$this->CI =& get_instance();
	}

	public function set_title($title)
	{
		$this->mytitle = $title;
	}

	public function set_boxtitle($title)
	{
		$this->box_title = $title;
	}

	public function set_pagename($pagename)
	{
		$this->page_name = $pagename;
	}

	public function set_pagedesc($pagedesc)
	{
		$this->page_desc = $pagedesc;
	}

	public function view($view_name, $params = array(), $layout = 'default')
	{
		$rendered_view = $this->CI->load->view($view_name, $params, TRUE);

		if ($this->mytitle !== NULL)
		{
			$this->mytitle = $this->title_sparator . $this->mytitle;
		}

		$this->CI->load->view('layouts/' . $layout, array(
			'mycontent' => $rendered_view,
			'mytitle' => $this->mytitle,
			'box_title'=> $this->box_title,
			'page_name' => $this->page_name,
			'page_desc' => $this->page_desc
			));


	}

	public function add_include($path, $prepend_base_url = TRUE)
	{
		if ($prepend_base_url)
		{
			$this->CI->load->helper('url');
			$this->includes[] = base_url($path);
		}
		else
		{
			$this->includes[] = $path;
		}

		return $this;
	}


	public function print_includes()
	{
		$final_includes = '';
		foreach ($this->includes as $include) 
		{
			if (preg_match('/js$/', $include))
			{
				$final_includes .= '<script type="text/javascript" src="' . $include . '"></script>';
			}
			elseif (preg_match('/css$/', $include))
			{
				$final_includes .= '<link href="' . $include . '" rel="stylesheet" type="text/css" />';
			}			
		}
		return $final_includes;
	}



	public function add_css($path, $prepend_base_url = TRUE)
	{
		if ($prepend_base_url)
		{
			$this->CI->load->helper('url');
			$this->mycsss[] = base_url($path);
		}
		else
		{
			$this->mycsss[] = $path;
		}

		return $this;
	}

	public function print_css()
	{
		$final_css = '';
		foreach ($this->mycsss as $mycss) 
		{
			$final_css .= '<link href="' . $mycss . '" rel="stylesheet" type="text/css" />';		
		}
		return $final_css;
	}


	public function add_js($path, $prepend_base_url = TRUE)
	{
		if ($prepend_base_url)
		{
			$this->CI->load->helper('url');
			$this->myjss[] = base_url($path);
		}
		else
		{
			$this->myjss[] = $path;
		}

		return $this;
	}

	public function print_js()
	{
		$final_js = '';
		foreach ($this->myjss as $myjs) 
		{
			$final_js .= '<script type="text/javascript" src="' . $myjs . '"></script>';		
		}
		return $final_js;
	}

}