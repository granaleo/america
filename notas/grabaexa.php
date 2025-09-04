<?php

include('sqlconect.php'); include('fecha.php');


$paso=1;
  for ($a=1;$a<$co+1;$a++){
     switch ($a) {
        case 1:   $codalu=$codalu1;  $nro=$che1; $exa=$exa1; break;
        case 2:   $codalu=$codalu2;  $nro=$che2; $exa=$exa2; break;
        case 3:   $codalu=$codalu3;  $nro=$che3; $exa=$exa3; break;
        case 4:   $codalu=$codalu4;  $nro=$che4; $exa=$exa4; break;
        case 5:   $codalu=$codalu5;  $nro=$che5; $exa=$exa5; break;
        case 6:   $codalu=$codalu6;  $nro=$che6; $exa=$exa6; break;
        case 7:   $codalu=$codalu7;  $nro=$che7; $exa=$exa7; break;
        case 8:   $codalu=$codalu8;  $nro=$che8; $exa=$exa8; break;
        case 9:   $codalu=$codalu9;  $nro=$che9; $exa=$exa9; break;
        case 10:  $codalu=$codalu10; $nro=$che10; $exa=$exa10; break;
        case 11:  $codalu=$codalu11; $nro=$che11; $exa=$exa11; break;
        case 12:  $codalu=$codalu12; $nro=$che12; $exa=$exa12; break;
        case 13:  $codalu=$codalu13; $nro=$che13; $exa=$exa13; break;
        case 14:  $codalu=$codalu14; $nro=$che14; $exa=$exa14; break;
        case 15:  $codalu=$codalu15; $nro=$che15; $exa=$exa15; break;
	    case 16:  $codalu=$codalu16; $nro=$che16; $exa=$exa16; break;
  	    case 17:  $codalu=$codalu17; $nro=$che17; $exa=$exa17; break;
	    case 18:  $codalu=$codalu18; $nro=$che18; $exa=$exa18; break;
	    case 19:  $codalu=$codalu19; $nro=$che19; $exa=$exa19; break;
	    case 20:  $codalu=$codalu20; $nro=$che20; $exa=$exa20; break;
	    case 21:  $codalu=$codalu21; $nro=$che21; $exa=$exa21; break;
	    case 22:  $codalu=$codalu22; $nro=$che22; $exa=$exa22; break;
	    case 23:  $codalu=$codalu23; $nro=$che23; $exa=$exa23; break;
	    case 24:  $codalu=$codalu24; $nro=$che24; $exa=$exa24; break;
	    case 25:  $codalu=$codalu25; $nro=$che25; $exa=$exa25; break;
	    case 26:  $codalu=$codalu26; $nro=$che26; $exa=$exa26; break;
	    case 27:  $codalu=$codalu27; $nro=$che27; $exa=$exa27; break;
	    case 28:  $codalu=$codalu28; $nro=$che28; $exa=$exa28; break;
	    case 29:  $codalu=$codalu29; $nro=$che29; $exa=$exa29; break;
	    case 30:  $codalu=$codalu30; $nro=$che30; $exa=$exa30; break;
	    case 31:  $codalu=$codalu31; $nro=$che31; $exa=$exa31; break;
	    case 32:  $codalu=$codalu32; $nro=$che32; $exa=$exa32; break;
	    case 33:  $codalu=$codalu33; $nro=$che33; $exa=$exa33; break;
	    case 34:  $codalu=$codalu34; $nro=$che34; $exa=$exa34; break;
	    case 35:  $codalu=$codalu35; $nro=$che35; $exa=$exa35; break;
	    case 36:  $codalu=$codalu36; $nro=$che36; $exa=$exa36; break;
	    case 37:  $codalu=$codalu37; $nro=$che37; $exa=$exa37; break;
	    case 38:  $codalu=$codalu38; $nro=$che38; $exa=$exa38; break;
	    case 39:  $codalu=$codalu39; $nro=$che39; $exa=$exa39; break;
	    case 40:  $codalu=$codalu40; $nro=$che40; $exa=$exa40; break;				  
	    case 41:  $codalu=$codalu41; $nro=$che41; $exa=$exa41; break;				  
	    case 42:  $codalu=$codalu42; $nro=$che42; $exa=$exa42; break;				  
	    case 43:  $codalu=$codalu43; $nro=$che43; $exa=$exa43; break;				  
	    case 44:  $codalu=$codalu44; $nro=$che44; $exa=$exa44; break;				  
	    case 45:  $codalu=$codalu45; $nro=$che45; $exa=$exa45; break;				  
	    case 46:  $codalu=$codalu46; $nro=$che46; $exa=$exa46; break;				  
	    case 47:  $codalu=$codalu47; $nro=$che47; $exa=$exa47; break;				  
	    case 48:  $codalu=$codalu48; $nro=$che48; $exa=$exa48; break;				  
	    case 49:  $codalu=$codalu49; $nro=$che49; $exa=$exa49; break;				  
	    case 50:  $codalu=$codalu50; $nro=$che50; $exa=$exa50; break;				  
	    case 51:  $codalu=$codalu51; $nro=$che51; $exa=$exa51; break;				  
	    case 52:  $codalu=$codalu52; $nro=$che52; $exa=$exa52; break;				  
	    case 53:  $codalu=$codalu53; $nro=$che53; $exa=$exa53; break;				  
	    case 54:  $codalu=$codalu54; $nro=$che54; $exa=$exa54; break;				  
	    case 55:  $codalu=$codalu55; $nro=$che55; $exa=$exa55; break;				  
     }
	 if ($nro==1) {
	    $scal="Select * From examen WHERE corr='$exa'";
	    $rescal=mysql_db_query($base,$scal);
	    $rina=mysql_fetch_array($rescal);
	 	if (!$rina) {
			 $sql = "INSERT INTO examen (alu, cur, asi) VALUES ('$codalu', '$cur', '$asi')";
			 $result = mysql_query($sql);		 
		}
	 } else {
		 	$sql = "DELETE FROM examen WHERE corr='$exa'";
			$result = mysql_query($sql);
			}
  }
header ("Location: eximir.php?cte=$ct&cnc=$cn&cle=$cl");
?>
