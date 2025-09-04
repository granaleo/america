<?php

include('sqlconect.php');include('fecha.php');
  for ($a=1;$a<$co;$a++){
     switch ($a) {
        case 1:  $codalu=$codalu1; $nro=$corre1; break;
        case 2:  $codalu=$codalu2; $nro=$corre2; break;
        case 3:  $codalu=$codalu3; $nro=$corre3; break;
        case 4:  $codalu=$codalu4; $nro=$corre4; break;
        case 5:  $codalu=$codalu5; $nro=$corre5; break;
        case 6:  $codalu=$codalu6; $nro=$corre6; break;
        case 7:  $codalu=$codalu7; $nro=$corre7; break;
        case 8:  $codalu=$codalu8; $nro=$corre8; break;
        case 9:  $codalu=$codalu9; $nro=$corre9; break;
        case 10:  $codalu=$codalu10; $nro=$corre10; break;
        case 11:  $codalu=$codalu11; $nro=$corre11; break;
        case 12:  $codalu=$codalu12; $nro=$corre12; break;
        case 13:  $codalu=$codalu13; $nro=$corre13; break;
        case 14:  $codalu=$codalu14; $nro=$corre14; break;
        case 15:  $codalu=$codalu15; $nro=$corre15; break;
	    case 16:  $codalu=$codalu16; $nro=$corre16; break;
  	    case 17:  $codalu=$codalu17; $nro=$corre17; break;
	    case 18:  $codalu=$codalu18; $nro=$corre18; break;
	    case 19:  $codalu=$codalu19; $nro=$corre19; break;
	    case 20:  $codalu=$codalu20; $nro=$corre20; break;
	    case 21:  $codalu=$codalu21; $nro=$corre21; break;
	    case 22:  $codalu=$codalu22; $nro=$corre22; break;
	    case 23:  $codalu=$codalu23; $nro=$corre23; break;
	    case 24:  $codalu=$codalu24; $nro=$corre24; break;
	    case 25:  $codalu=$codalu25; $nro=$corre25; break;
	    case 26:  $codalu=$codalu26; $nro=$corre26; break;
	    case 27:  $codalu=$codalu27; $nro=$corre27; break;
	    case 28:  $codalu=$codalu28; $nro=$corre28; break;
	    case 29:  $codalu=$codalu29; $nro=$corre29; break;
	    case 30:  $codalu=$codalu30; $nro=$corre30; break;
	    case 31:  $codalu=$codalu31; $nro=$corre31; break;
	    case 32:  $codalu=$codalu32; $nro=$corre32; break;
	    case 33:  $codalu=$codalu33; $nro=$corre33; break;
	    case 34:  $codalu=$codalu34; $nro=$corre34; break;
	    case 35:  $codalu=$codalu35; $nro=$corre35; break;
	    case 36:  $codalu=$codalu36; $nro=$corre36; break;
	    case 37:  $codalu=$codalu37; $nro=$corre37; break;
	    case 38:  $codalu=$codalu38; $nro=$corre38; break;
	    case 39:  $codalu=$codalu39; $nro=$corre39; break;
	    case 40:  $codalu=$codalu40; $nro=$corre40; break;				  
	    case 41:  $codalu=$codalu41; $nro=$corre41; break;				  
	    case 42:  $codalu=$codalu42; $nro=$corre42; break;				  
	    case 43:  $codalu=$codalu43; $nro=$corre43; break;				  
	    case 44:  $codalu=$codalu44; $nro=$corre44; break;				  
	    case 45:  $codalu=$codalu45; $nro=$corre45; break;				  
	    case 46:  $codalu=$codalu46; $nro=$corre46; break;				  
	    case 47:  $codalu=$codalu47; $nro=$corre47; break;				  
	    case 48:  $codalu=$codalu48; $nro=$corre48; break;				  
	    case 49:  $codalu=$codalu49; $nro=$corre49; break;				  
	    case 50:  $codalu=$codalu50; $nro=$corre50; break;				  
	    case 51:  $codalu=$codalu51; $nro=$corre51; break;				  
	    case 52:  $codalu=$codalu52; $nro=$corre52; break;				  
	    case 53:  $codalu=$codalu53; $nro=$corre53; break;				  
	    case 54:  $codalu=$codalu54; $nro=$corre54; break;				  
	    case 55:  $codalu=$codalu55; $nro=$corre55; break;				  
     }
	 //echo $codalu.' '.$nro;
     $sql = "UPDATE alumnos SET nrolis_al='$nro' WHERE iden_al='$codalu'";  
     $result = mysql_query($sql);
	 $sql = "UPDATE libro SET nrolis='$nro' WHERE codalul='$codalu'";  
     $result = mysql_query($sql); 	 
  }

header ("Location: alumcurso.php?cte=$cte&cnc=$cnc&cle=$cle");
?>
