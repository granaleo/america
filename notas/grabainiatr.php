<?php

include('sqlconect.php'); include('fecha.php');

$sqlin = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$anno=$rowin["ano_par"];

$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nomin=$rowin["nomb1"];
$dirin=$rowin["dire1"];
$comin=$rowin["cmna1"];
$cdad=$rowin["cdad1"];
$fecsem=$rowin["fecsem2"];

$nmdir=$rowin["nomd1"].', '.$rowin["appatd1"].' '.$rowin["apmatd1"];
$feca=$aa.'-'.$mm.'-'.$dd;
$paso=1;
for ($a=1;$a<$co;$a++){
     switch ($a) {
        case 1:   $codalu=$alu1; $ina=$ina1; $atr=$atr1; $int=$int1;    break;
        case 2:   $codalu=$alu2; $ina=$ina2; $atr=$atr2; $int=$int2;       break;
        case 3:   $codalu=$alu3; $ina=$ina3; $atr=$atr3; $int=$int3;      break;
        case 4:   $codalu=$alu4; $ina=$ina4; $atr=$atr4; $int=$int4;      break;
        case 5:   $codalu=$alu5; $ina=$ina5; $atr=$atr5; $int=$int5;      break;
        case 6:   $codalu=$alu6; $ina=$ina6; $atr=$atr6; $int=$int6;      break;
        case 7:   $codalu=$alu7; $ina=$ina7; $atr=$atr7; $int=$int7;      break;
        case 8:   $codalu=$alu8; $ina=$ina8; $atr=$atr8; $int=$int8;      break;
        case 9:   $codalu=$alu9; $ina=$ina9; $atr=$atr9; $int=$int9;      break;
        case 10:  $codalu=$alu10; $ina=$ina10; $atr=$atr10; $int=$int10;     break;
        case 11:  $codalu=$alu11; $ina=$ina11; $atr=$atr11; $int=$int11;     break;
        case 12:  $codalu=$alu12; $ina=$ina12; $atr=$atr12; $int=$int12;     break;
        case 13:  $codalu=$alu13; $ina=$ina13; $atr=$atr13; $int=$int13;     break;
        case 14:  $codalu=$alu14; $ina=$ina14; $atr=$atr14; $int=$int14;     break;
        case 15:  $codalu=$alu15; $ina=$ina15; $atr=$atr15; $int=$int15;     break;
	    case 16:  $codalu=$alu16; $ina=$ina16; $atr=$atr16; $int=$int16;     break;
  	    case 17:  $codalu=$alu17; $ina=$ina17; $atr=$atr17; $int=$int17;     break;
	    case 18:  $codalu=$alu18; $ina=$ina18; $atr=$atr18; $int=$int18;     break;
	    case 19:  $codalu=$alu19; $ina=$ina19; $atr=$atr19; $int=$int19;     break;
	    case 20:  $codalu=$alu20; $ina=$ina20; $atr=$atr20; $int=$int20;     break;
	    case 21:  $codalu=$alu21; $ina=$ina21; $atr=$atr21; $int=$int21;     break;
	    case 22:  $codalu=$alu22; $ina=$ina22; $atr=$atr22; $int=$int22;     break;
	    case 23:  $codalu=$alu23; $ina=$ina23; $atr=$atr23; $int=$int23;     break;
	    case 24:  $codalu=$alu24; $ina=$ina24; $atr=$atr24; $int=$int24;     break;
	    case 25:  $codalu=$alu25; $ina=$ina25; $atr=$atr25; $int=$int25;     break;
	    case 26:  $codalu=$alu26; $ina=$ina26; $atr=$atr26; $int=$int26;     break;
	    case 27:  $codalu=$alu27; $ina=$ina27; $atr=$atr27; $int=$int27;     break;
	    case 28:  $codalu=$alu28; $ina=$ina28; $atr=$atr28; $int=$int28;     break;
	    case 29:  $codalu=$alu29; $ina=$ina29; $atr=$atr29; $int=$int29;     break;
	    case 30:  $codalu=$alu30; $ina=$ina30; $atr=$atr30; $int=$int30;     break;
	    case 31:  $codalu=$alu31; $ina=$ina31; $atr=$atr31; $int=$int31;     break;
	    case 32:  $codalu=$alu32; $ina=$ina32; $atr=$atr32; $int=$int32;     break;
	    case 33:  $codalu=$alu33; $ina=$ina33; $atr=$atr33; $int=$int33;     break;
	    case 34:  $codalu=$alu34; $ina=$ina34; $atr=$atr34; $int=$int34;     break;
	    case 35:  $codalu=$alu35; $ina=$ina35; $atr=$atr35; $int=$int35;     break;
	    case 36:  $codalu=$alu36; $ina=$ina36; $atr=$atr36; $int=$int36;     break;
	    case 37:  $codalu=$alu37; $ina=$ina37; $atr=$atr37; $int=$int37;     break;
	    case 38:  $codalu=$alu38; $ina=$ina38; $atr=$atr38; $int=$int38;     break;
	    case 39:  $codalu=$alu39; $ina=$ina39; $atr=$atr39; $int=$int39;     break;
	    case 40:  $codalu=$alu40; $ina=$ina40; $atr=$atr40; $int=$int40;     break;				  
	    case 41:  $codalu=$alu41; $ina=$ina41; $atr=$atr41; $int=$int41;     break;				  
	    case 42:  $codalu=$alu42; $ina=$ina42; $atr=$atr42; $int=$int42;     break;				  
	    case 43:  $codalu=$alu43; $ina=$ina43; $atr=$atr43; $int=$int43;     break;				  
	    case 44:  $codalu=$alu44; $ina=$ina44; $atr=$atr44; $int=$int44;     break;				  
	    case 45:  $codalu=$alu45; $ina=$ina45; $atr=$atr45; $int=$int45;     break;				  
	    case 46:  $codalu=$alu46; $ina=$ina46; $atr=$atr46; $int=$int46;     break;				  
	    case 47:  $codalu=$alu47; $ina=$ina47; $atr=$atr47; $int=$int47;     break;				  
	    case 48:  $codalu=$alu48; $ina=$ina48; $atr=$atr48; $int=$int48;     break;				  
	    case 49:  $codalu=$alu49; $ina=$ina49; $atr=$atr49; $int=$int49;     break;				  
	    case 50:  $codalu=$alu50; $ina=$ina50; $atr=$atr50; $int=$int50;     break;				  
	    case 51:  $codalu=$alu51; $ina=$ina51; $atr=$atr51; $int=$int51;     break;				  
	    case 52:  $codalu=$alu52; $ina=$ina52; $atr=$atr52; $int=$int52;     break;				  
	    case 53:  $codalu=$alu53; $ina=$ina53; $atr=$atr53; $int=$int53;     break;				  
	    case 54:  $codalu=$alu54; $ina=$ina54; $atr=$atr54; $int=$int54;     break;				  
	    case 55:  $codalu=$alu55; $ina=$ina55; $atr=$atr55; $int=$int55;     break;				  
     }
	 if ($ina) {	 	 
	    $scal="Select * From inasistencia WHERE aluina='$codalu' AND fecina='$feca'";
	    $rescal=mysql_db_query($base,$scal);
	    $rina=mysql_fetch_array($rescal);
	 	if (!$rina) {
			 $sql = "INSERT INTO inasistencia (aluina, fecina) VALUES ('$codalu', '$feca')";
			 $result = mysql_query($sql);		 
		}
	 } else {
		  	$sql = "DELETE FROM inasistencia WHERE aluina='$codalu' AND fecina='$feca'";
			$result = mysql_query($sql);
	 }
	 if ($atr) {	
	    $acal="Select * From atrasos WHERE aluatr='$alu' AND fecatr='$feca'";
	    $resatr=mysql_db_query($base,$acal);
	    $ratr=mysql_fetch_array($resatr);
	 	if (!$ratr) {	  	 
			$sql = "INSERT INTO atrasos (aluatr, fecatr) VALUES ('$codalu', '$feca')";
			$result = mysql_query($sql);		 
		}
	 } else {
		  	$sql = "DELETE FROM atrasos WHERE aluatr='$codalu' AND fecatr='$feca'";
			$result = mysql_query($sql);
	 }
	 if ($int) {
	     $ical="Select * From atrainter WHERE aluatr='$codalu' AND fecatr='$feca'";
	    $resint=mysql_db_query($base,$ical);
	    $rint=mysql_fetch_array($resint);
	 	if (!$rint) {	  	 
	 		 $sql = "INSERT INTO atrainter (aluatr, fecatr) VALUES ('$codalu', '$feca')";
			 $result = mysql_query($sql);	
		}	 
	 } else {
		  	$sql = "DELETE FROM atrainter WHERE aluatr='$codalu' AND fecatr='$feca'";
			$result = mysql_query($sql);
	 }
}
header ("Location: inasiatra.php?cte=$cte&cnc=$cnc&cle=$cle&dia=$dd&mm=$mm&aa=$aa");

?>
