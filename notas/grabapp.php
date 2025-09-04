<?php
include('sqlconect.php');include('fecha.php');
$fecplapro=cambia_mysql($fecplapro); 

if ($ciepp==0) {
    if (isset($gra)){ 
    	if ($reg=="s") {
 	       $ssql = "SELECT * FROM planprog WHERE codplapro='$codplapro'"; 
   	       $rs = mysql_query($ssql,$conn); 
	       $sql = "INSERT INTO planprog (codplapro, decplapro, fecplapro, tipenspp1, tipenspp2, tipenspp3, tipenspp4, tipenspp5, 
	                              tipenspp6, tipenspp7, tipenspp8, tipenspp9, tipenspp10, detpp,
								  tipnivpp1, tipnivpp2, tipnivpp3, tipnivpp4) ";
  	       $sql .= "VALUES ('$codplapro', '$decplapro', '$fecplapro', '$tipenspp1', '$tipenspp2', '$tipenspp3', '$tipenspp4', '$tipenspp5', 
	                              '$tipenspp6', '$tipenspp7', '$tipenspp8', '$tipenspp9', '$tipenspp10', '$detpp',
								  '$tipnivpp1', '$tipnivpp2', '$tipnivpp3', '$tipnivpp4')";
	       $result = mysql_query($sql);
 	    }
  	    else {
   	        $ssql = "SELECT * FROM planprog WHERE codplapro='$codplapro'"; 
 	        $rs = mysql_query($ssql,$conn); 
	        $sql = "UPDATE planprog SET decplapro='$decplapro', fecplapro='$fecplapro',
	                            tipenspp1='$tipenspp1', tipenspp2='$tipenspp2', tipenspp3='$tipenspp3',
								tipenspp4='$tipenspp4', tipenspp5='$tipenspp5', tipenspp6='$tipenspp6',
								tipenspp7='$tipenspp7', tipenspp8='$tipenspp8', tipenspp9='$tipenspp9',
								tipenspp10='$tipenspp10', detpp='$detpp', 
								tipnivpp1='$tipnivpp1', tipnivpp2='$tipnivpp2',	tipnivpp3='$tipnivpp3',
								tipnivpp4='$tipnivpp4'
								WHERE codplapro='$codplapro'";

	        $result = mysql_query($sql);
	    }
        header ("Location: subsecplan.php?codplapro=$codplapro&nivel=0&subs=0&graba=0");
		exit;		
    }
}
header ("Location: planprog.php");
exit;		
	
?>
