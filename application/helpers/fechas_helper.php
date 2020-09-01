<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

	function fecha_larga()
    { 
        setlocale(LC_TIME,'spanish');
        return strftime("%A, %d de %B de %Y");
	}   
