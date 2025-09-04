<?php

//////////////////////////////////////////////////// 
//Convierte fecha de mysql a normal 
//////////////////////////////////////////////////// 
function cambia_normal($fecha){ 
    ereg( "([0-9]{2,4})-([0-9]{1,2})-([0-9]{1,2})", $fecha, $mifecha); 
	if ($mifecha[1]>0)   $lafecha=$mifecha[3]."/".$mifecha[2]."/".$mifecha[1]; 
	else $lafecha="00/00/0000";
    return $lafecha; 
} 


//////////////////////////////////////////////////// 
//Convierte fecha de normal a mysql 
//////////////////////////////////////////////////// 

function cambia_mysql($fecha){ 
    ereg( "([0-9]{1,2})/([0-9]{1,2})/([0-9]{2,4})", $fecha, $mifecha); 
    if ($mifecha[1]>0)  $lafecha=$mifecha[3]."-".$mifecha[2]."-".$mifecha[1]; 
	else $lafecha="00/00/0000";

    return $lafecha; 
} 

?>