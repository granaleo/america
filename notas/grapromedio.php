<?php
session_start(); include('fecha.php');
function concepto($not) {
	switch ($not) {
	  case "":   $sal=0; break;
	  case "I":  $sal=3.5; break;
	  case "S":  $sal=4.5; break;
	  case "B":  $sal=5.5; break;
	  case "MB": $sal=6.5; break;
	  default: $sal=0; break;

	}
	return $sal;
}

include('sqlconect.php');

  for ($a=1;$a<$i;$a++){
     switch ($a) {
        case 1:  $codalu=$codalu1; if ($nrocon==1) $nota=$gota1; else $nota=concepto($gota1); break;
        case 2:  $codalu=$codalu2; if ($nrocon==1) $nota=$gota2; else $nota=concepto($gota2); break;
        case 3:  $codalu=$codalu3; if ($nrocon==1) $nota=$gota3; else $nota=concepto($gota3); break;
        case 4:  $codalu=$codalu4; if ($nrocon==1) $nota=$gota4; else $nota=concepto($gota4); break;
        case 5:  $codalu=$codalu5; if ($nrocon==1) $nota=$gota5; else $nota=concepto($gota5); break;
        case 6:  $codalu=$codalu6; if ($nrocon==1) $nota=$gota6; else $nota=concepto($gota6); break;
        case 7:  $codalu=$codalu7; if ($nrocon==1) $nota=$gota7; else $nota=concepto($gota7); break;
        case 8:  $codalu=$codalu8; if ($nrocon==1) $nota=$gota8; else $nota=concepto($gota8); break;
        case 9:  $codalu=$codalu9; if ($nrocon==1) $nota=$gota9; else $nota=concepto($gota9); break;
        case 10:  $codalu=$codalu10; if ($nrocon==1) $nota=$gota10; else $nota=concepto($gota10); break;
        case 11:  $codalu=$codalu11; if ($nrocon==1) $nota=$gota11; else $nota=concepto($gota11); break;
        case 12:  $codalu=$codalu12; if ($nrocon==1) $nota=$gota12; else $nota=concepto($gota12); break;
        case 13:  $codalu=$codalu13; if ($nrocon==1) $nota=$gota13; else $nota=concepto($gota13); break;
        case 14:  $codalu=$codalu14; if ($nrocon==1) $nota=$gota14; else $nota=concepto($gota14); break;
        case 15:  $codalu=$codalu15; if ($nrocon==1) $nota=$gota15; else $nota=concepto($gota15); break;
	    case 16:  $codalu=$codalu16; if ($nrocon==1) $nota=$gota16; else $nota=concepto($gota16); break;
  	    case 17:  $codalu=$codalu17; if ($nrocon==1) $nota=$gota17; else $nota=concepto($gota17); break;
	    case 18:  $codalu=$codalu18; if ($nrocon==1) $nota=$gota18; else $nota=concepto($gota18); break;
	    case 19:  $codalu=$codalu19; if ($nrocon==1) $nota=$gota19; else $nota=concepto($gota19); break;
	    case 20:  $codalu=$codalu20; if ($nrocon==1) $nota=$gota20; else $nota=concepto($gota20); break;
	    case 21:  $codalu=$codalu21; if ($nrocon==1) $nota=$gota21; else $nota=concepto($gota21); break;
	    case 22:  $codalu=$codalu22; if ($nrocon==1) $nota=$gota22; else $nota=concepto($gota22); break;
	    case 23:  $codalu=$codalu23; if ($nrocon==1) $nota=$gota23; else $nota=concepto($gota23); break;
	    case 24:  $codalu=$codalu24; if ($nrocon==1) $nota=$gota24; else $nota=concepto($gota24); break;
	    case 25:  $codalu=$codalu25; if ($nrocon==1) $nota=$gota25; else $nota=concepto($gota25); break;
	    case 26:  $codalu=$codalu26; if ($nrocon==1) $nota=$gota26; else $nota=concepto($gota26); break;
	    case 27:  $codalu=$codalu27; if ($nrocon==1) $nota=$gota27; else $nota=concepto($gota27); break;
	    case 28:  $codalu=$codalu28; if ($nrocon==1) $nota=$gota28; else $nota=concepto($gota28); break;
	    case 29:  $codalu=$codalu29; if ($nrocon==1) $nota=$gota29; else $nota=concepto($gota29); break;
	    case 30:  $codalu=$codalu30; if ($nrocon==1) $nota=$gota30; else $nota=concepto($gota30); break;
	    case 31:  $codalu=$codalu31; if ($nrocon==1) $nota=$gota31; else $nota=concepto($gota31); break;
	    case 32:  $codalu=$codalu32; if ($nrocon==1) $nota=$gota32; else $nota=concepto($gota32); break;
	    case 33:  $codalu=$codalu33; if ($nrocon==1) $nota=$gota33; else $nota=concepto($gota33); break;
	    case 34:  $codalu=$codalu34; if ($nrocon==1) $nota=$gota34; else $nota=concepto($gota34); break;
	    case 35:  $codalu=$codalu35; if ($nrocon==1) $nota=$gota35; else $nota=concepto($gota35); break;
	    case 36:  $codalu=$codalu36; if ($nrocon==1) $nota=$gota36; else $nota=concepto($gota36); break;
	    case 37:  $codalu=$codalu37; if ($nrocon==1) $nota=$gota37; else $nota=concepto($gota37); break;
	    case 38:  $codalu=$codalu38; if ($nrocon==1) $nota=$gota38; else $nota=concepto($gota38); break;
	    case 39:  $codalu=$codalu39; if ($nrocon==1) $nota=$gota39; else $nota=concepto($gota39); break;
	    case 40:  $codalu=$codalu40; if ($nrocon==1) $nota=$gota40; else $nota=concepto($gota40); break;				  
	    case 41:  $codalu=$codalu41; if ($nrocon==1) $nota=$gota41; else $nota=concepto($gota41); break;				  
	    case 42:  $codalu=$codalu42; if ($nrocon==1) $nota=$gota42; else $nota=concepto($gota42); break;				  
	    case 43:  $codalu=$codalu43; if ($nrocon==1) $nota=$gota43; else $nota=concepto($gota43); break;				  
	    case 44:  $codalu=$codalu44; if ($nrocon==1) $nota=$gota44; else $nota=concepto($gota44); break;				  
	    case 45:  $codalu=$codalu45; if ($nrocon==1) $nota=$gota45; else $nota=concepto($gota45); break;				  
	    case 46:  $codalu=$codalu46; if ($nrocon==1) $nota=$gota46; else $nota=concepto($gota46); break;				  
	    case 47:  $codalu=$codalu47; if ($nrocon==1) $nota=$gota47; else $nota=concepto($gota47); break;				  
	    case 48:  $codalu=$codalu48; if ($nrocon==1) $nota=$gota48; else $nota=concepto($gota48); break;				  
	    case 49:  $codalu=$codalu49; if ($nrocon==1) $nota=$gota49; else $nota=concepto($gota49); break;				  
	    case 50:  $codalu=$codalu50; if ($nrocon==1) $nota=$gota50; else $nota=concepto($gota50); break;				  
		
     }
     switch ($seme) { 
      case 1: $sql = "UPDATE libro SET prm1='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break;
      case 2: $sql = "UPDATE libro SET prm2='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break;
      case 3: $sql = "UPDATE libro SET prm3='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break;
      case 4: $sql = "UPDATE libro SET pran='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break;
     }
     $result = mysql_query($sql);
  }
header ("Location: ingprocon.php");
?>
