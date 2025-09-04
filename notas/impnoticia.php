<html>
<head>
<title>Envio de Noticias a los Apoderados</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<? //<LINK href="estilo.css" rel=stylesheet > ?>
 <style type="text/css">
 H1.SaltoDePagina
 {
     PAGE-BREAK-AFTER: always
 }
<!--
.Estilo1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 20px;
}
.Estilo11 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 11px;
}
.Estilo12 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 9px;
}
.Es2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
}
-->

</STYLE>
</head>


<?php
$fec2=date("d").'/'.date("m").'/'.date("Y");
$fec=date("Y").'/'.date("m").'/'.date("d");
$hor=date("H").':'.date("i").':'.date("s");
include('sqlconect.php'); include('fecha.php');

$sqlin = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$anno=$rowin["ano_par"];

$sqln = "SELECT * FROM noticias WHERE corr='$not'"; 
$resn=mysql_db_query($base,$sqln);
$rn=mysql_fetch_array($resn); 
$ttn=$rn["tiit"];
$ttn=$rn["tiit"];

$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nomin=$rowin["nomb1"];
$dirin=$rowin["dire1"];
$comin=$rowin["cmna1"];
$cdad=$rowin["cdad1"];
$nmdir=$rowin["nomd1"].', '.$rowin["appatd1"].' '.$rowin["apmatd1"];

 	     $prsql="SELECT * FROM cursos where coden_c='$cte' AND nrocur_c='$cgr' AND letcur_c='$cle'";
         $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
	 	 $nmc=$rpr["nom_c"]; $codp=$rpr["prjecu_c"];

$mes = array("01"  =>"Enero"      ,"Enero"      => "01", 
			 "02"  =>"Febrero"    ,"Febrero"    => "02", 
			 "03"  =>"Marzo"      ,"Marzo"      => "03", 
			 "04"  =>"Abril"      ,"Abril"      => "04", 
			 "05"  =>"Mayo"       ,"Mayo"       => "05", 
			 "06"  =>"Junio"      ,"Junio"      => "06", 
			 "07"  =>"Julio"      ,"Julio"      => "07", 
			 "08"  =>"Agosto"     ,"Agosto"     => "08", 
			 "09"  =>"Septiembre" ,"Septiembre" => "09", 
			 "10"  =>"Octubre"    ,"Octubre"    => "10", 
			 "11"  =>"Noviembre"  ,"Noviembre"  => "11", 
			 "12"  =>"Diciembre"  ,"Diciembre"  => "12"); 
$paso=1;
for ($a=1;$a<$co;$a++){
   switch ($a) {
     case 1:  $calu=$codalu1; $cpo=$codapo1;   $nro=$che1; $fam=$fami1; $alu=$alum1; $ema=$emai1; $pri=$prin1; break;
     case 2:  $calu=$codalu2; $cpo=$codapo2;   $nro=$che2; $fam=$fami2; $alu=$alum2; $ema=$emai2; $pri=$prin2; break;
     case 3:  $calu=$codalu3; $cpo=$codapo3;   $nro=$che3; $fam=$fami3; $alu=$alum3; $ema=$emai3; $pri=$prin3; break;
     case 4:  $calu=$codalu4; $cpo=$codapo4;   $nro=$che4; $fam=$fami4; $alu=$alum4; $ema=$emai4; $pri=$prin4; break;
     case 5:  $calu=$codalu5; $cpo=$codapo5;   $nro=$che5; $fam=$fami5; $alu=$alum5; $ema=$emai5; $pri=$prin5; break;
     case 6:  $calu=$codalu6; $cpo=$codapo6;   $nro=$che6; $fam=$fami6; $alu=$alum6; $ema=$emai6; $pri=$prin6; break;
     case 7:  $calu=$codalu7; $cpo=$codapo7;   $nro=$che7; $fam=$fami7; $alu=$alum7; $ema=$emai7; $pri=$prin7; break;
     case 8:  $calu=$codalu8; $cpo=$codapo8;   $nro=$che8; $fam=$fami8; $alu=$alum8; $ema=$emai8; $pri=$prin8; break;
     case 9:  $calu=$codalu9; $cpo=$codapo9;   $nro=$che9; $fam=$fami9; $alu=$alum9; $ema=$emai9; $pri=$prin9; break;
     case 10: $calu=$codalu10; $cpo=$codapo10; $nro=$che10;$fam=$fami10;$alu=$alum10;$ema=$emai10;$pri=$prin10;break;
     case 11: $calu=$codalu11; $cpo=$codapo11; $nro=$che11;$fam=$fami11;$alu=$alum11;$ema=$emai11;$pri=$prin11;break;
     case 12: $calu=$codalu12; $cpo=$codapo12; $nro=$che12;$fam=$fami12;$alu=$alum12;$ema=$emai12;$pri=$prin12;break;
     case 13: $calu=$codalu13; $cpo=$codapo13; $nro=$che13;$fam=$fami13;$alu=$alum13;$ema=$emai13;$pri=$prin13;break;
     case 14: $calu=$codalu14; $cpo=$codapo14; $nro=$che14;$fam=$fami14;$alu=$alum14;$ema=$emai14;$pri=$prin14;break;
     case 15: $calu=$codalu15; $cpo=$codapo15; $nro=$che15;$fam=$fami15;$alu=$alum15;$ema=$emai15;$pri=$prin15;break;
     case 16: $calu=$codalu16; $cpo=$codapo16; $nro=$che16;$fam=$fami16;$alu=$alum16;$ema=$emai16;$pri=$prin16;break;
  	 case 17: $calu=$codalu17; $cpo=$codapo17; $nro=$che17;$fam=$fami17;$alu=$alum17;$ema=$emai17;$pri=$prin17;break;
	 case 18: $calu=$codalu18; $cpo=$codapo18; $nro=$che18;$fam=$fami18;$alu=$alum18;$ema=$emai18;$pri=$prin18;break;
	 case 19: $calu=$codalu19; $cpo=$codapo19; $nro=$che19;$fam=$fami19;$alu=$alum19;$ema=$emai19;$pri=$prin19;break;
	 case 20: $calu=$codalu20; $cpo=$codapo20; $nro=$che20;$fam=$fami20;$alu=$alum20;$ema=$emai20;$pri=$prin20;break;
	 case 21: $calu=$codalu21; $cpo=$codapo21; $nro=$che21;$fam=$fami21;$alu=$alum21;$ema=$emai21;$pri=$prin21;break;
	 case 22: $calu=$codalu22; $cpo=$codapo22; $nro=$che22;$fam=$fami22;$alu=$alum22;$ema=$emai22;$pri=$prin22;break;
	 case 23: $calu=$codalu23; $cpo=$codapo23; $nro=$che23;$fam=$fami23;$alu=$alum23;$ema=$emai23;$pri=$prin23;break;
	 case 24: $calu=$codalu24; $cpo=$codapo24; $nro=$che24;$fam=$fami24;$alu=$alum24;$ema=$emai24;$pri=$prin24;break;
	 case 25: $calu=$codalu25; $cpo=$codapo25; $nro=$che25;$fam=$fami25;$alu=$alum25;$ema=$emai25;$pri=$prin25;break;
	 case 26: $calu=$codalu26; $cpo=$codapo26; $nro=$che26;$fam=$fami26;$alu=$alum26;$ema=$emai26;$pri=$prin26;break;
	 case 27: $calu=$codalu27; $cpo=$codapo27; $nro=$che27;$fam=$fami27;$alu=$alum27;$ema=$emai27;$pri=$prin27;break;
	 case 28: $calu=$codalu28; $cpo=$codapo28; $nro=$che28;$fam=$fami28;$alu=$alum28;$ema=$emai28;$pri=$prin28;break;
	 case 29: $calu=$codalu29; $cpo=$codapo29; $nro=$che29;$fam=$fami29;$alu=$alum29;$ema=$emai29;$pri=$prin29;break;
	 case 30: $calu=$codalu30; $cpo=$codapo30; $nro=$che30;$fam=$fami30;$alu=$alum30;$ema=$emai30;$pri=$prin30;break;
	 case 31: $calu=$codalu31; $cpo=$codapo31; $nro=$che31;$fam=$fami31;$alu=$alum31;$ema=$emai31;$pri=$prin31;break;
	 case 32: $calu=$codalu32; $cpo=$codapo32; $nro=$che32;$fam=$fami32;$alu=$alum32;$ema=$emai32;$pri=$prin32;break;
	 case 33: $calu=$codalu33; $cpo=$codapo33; $nro=$che33;$fam=$fami33;$alu=$alum33;$ema=$emai33;$pri=$prin33;break;
	 case 34: $calu=$codalu34; $cpo=$codapo34; $nro=$che34;$fam=$fami34;$alu=$alum34;$ema=$emai34;$pri=$prin34;break;
	 case 35: $calu=$codalu35; $cpo=$codapo35; $nro=$che35;$fam=$fami35;$alu=$alum35;$ema=$emai35;$pri=$prin35;break;
	 case 36: $calu=$codalu36; $cpo=$codapo36; $nro=$che36;$fam=$fami36;$alu=$alum36;$ema=$emai36;$pri=$prin36;break;
	 case 37: $calu=$codalu37; $cpo=$codapo37; $nro=$che37;$fam=$fami37;$alu=$alum37;$ema=$emai37;$pri=$prin37;break;
	 case 38: $calu=$codalu38; $cpo=$codapo38; $nro=$che38;$fam=$fami38;$alu=$alum38;$ema=$emai38;$pri=$prin38;break;
	 case 39: $calu=$codalu39; $cpo=$codapo39; $nro=$che39;$fam=$fami39;$alu=$alum39;$ema=$emai39;$pri=$prin39;break;
	 case 40: $calu=$codalu40; $cpo=$codapo40; $nro=$che40;$fam=$fami40;$alu=$alum40;$ema=$emai40;$pri=$prin40;break;				
	 case 41: $calu=$codalu41; $cpo=$codapo41; $nro=$che41;$fam=$fami41;$alu=$alum41;$ema=$emai41;$pri=$prin41;break;
	 case 42: $calu=$codalu42; $cpo=$codapo42; $nro=$che42;$fam=$fami42;$alu=$alum42;$ema=$emai42;$pri=$prin42;break;
	 case 43: $calu=$codalu43; $cpo=$codapo43; $nro=$che43;$fam=$fami43;$alu=$alum43;$ema=$emai43;$pri=$prin43;break;
	 case 44: $calu=$codalu44; $cpo=$codapo44; $nro=$che44;$fam=$fami44;$alu=$alum44;$ema=$emai44;$pri=$prin44;break;
	 case 45: $calu=$codalu45; $cpo=$codapo45; $nro=$che45;$fam=$fami45;$alu=$alum45;$ema=$emai45;$pri=$prin45;break;
	 case 46: $calu=$codalu46; $cpo=$codapo46; $nro=$che46;$fam=$fami46;$alu=$alum46;$ema=$emai46;$pri=$prin46;break;
	 case 47: $calu=$codalu47; $cpo=$codapo47; $nro=$che47;$fam=$fami47;$alu=$alum47;$ema=$emai47;$pri=$prin47;break;
	 case 48: $calu=$codalu48; $cpo=$codapo48; $nro=$che48;$fam=$fami48;$alu=$alum48;$ema=$emai48;$pri=$prin48;break;
	 case 49: $calu=$codalu49; $cpo=$codapo49; $nro=$che49;$fam=$fami49;$alu=$alum49;$ema=$emai49;$pri=$prin49;break;
	 case 50: $calu=$codalu50; $cpo=$codapo50; $nro=$che50;$fam=$fami50;$alu=$alum50;$ema=$emai50;$pri=$prin50;break;
	 case 51: $calu=$codalu51; $cpo=$codapo51; $nro=$che51;$fam=$fami51;$alu=$alum51;$ema=$emai51;$pri=$prin51;break;
	 case 52: $calu=$codalu52; $cpo=$codapo52; $nro=$che52;$fam=$fami52;$alu=$alum52;$ema=$emai52;$pri=$prin52;break;
	 case 53: $calu=$codalu53; $cpo=$codapo53; $nro=$che53;$fam=$fami53;$alu=$alum53;$ema=$emai53;$pri=$prin53;break;
	 case 54: $calu=$codalu54; $cpo=$codapo54; $nro=$che54;$fam=$fami54;$alu=$alum54;$ema=$emai54;$pri=$prin54;break;
	 case 55: $calu=$codalu55; $cpo=$codapo55; $nro=$che55;$fam=$fami55;$alu=$alum55;$ema=$emai55;$pri=$prin55;break;
   }
   if ($nro==1) {
		 $ususql = "SELECT * FROM usuarios WHERE iden='$cpo'"; 
		 $resusu=mysql_db_query($base,$ususql);
		 $rusu=mysql_fetch_array($resusu);
		 $mapo=$rusu["mailaca"]; 
		 $napo=$rusu["nomb"]; 
		 $nesql = "SELECT * FROM notienvio WHERE apo='$cpo' AND noti='$not'"; 
		 $resne=mysql_db_query($base,$nesql);
		 $rne=mysql_fetch_array($resne);
		 if ($rne) {
	    	 $sql = "UPDATE notienvio SET familia='$fam', alumno='$alu', email='$ema', print='$pri'
	              		WHERE apo='$cpo' AND noti='$not'";
     	     $result = mysql_query($sql);
		 
		 } else {
		     $sql = "INSERT INTO notienvio (apo, alu, noti, familia, alumno, email, print, fecha, hora) ";
    		 $sql .= "VALUES ('$cpo', '$calu', '$not', '$fam', '$alu', '$ema', '$pri', '$fec', '$hor')";
    		 $result = mysql_query($sql);
		 }
	} else {
	 		$sql = "DELETE FROM notienvio WHERE apo='$cpo' AND noti='$not'";
			$result = mysql_query($sql);

	}
	if ($nro && $pri) {	 	 
	     if ($paso>1) {echo '<H1 class=SaltoDePagina> </H1>'; }
		 ++$paso;

		 $ssql = "SELECT * FROM alumnos WHERE iden_al='$calu'"; 
		 $result=mysql_db_query($base,$ssql);
		 $row=mysql_fetch_array($result);
  	 	 $ape=$row["apell_al"].' '.$row["apmat_al"].', '.$row["nomb_al"]; 
		 $codcur=$row["codcur_al"];
		 $nomapo=$row["nomapo_al"];
		 $rutt=$row["rut_al"];
		 $rutapo=$row["rutapo_al"];
         echo '<table width="92%" align="center" border="0" cellspacing="1">';
		 echo '<tr><td ><div class="Estilo1" >'.$nomin; //<img src="images/logo.gif" width="80" height="110"> ';
		 echo '</table>';

		 if ($row["sexo_al"]=="M") $sex='Alumno : ';
		 else  $sex='Alumna : '; 
         echo '<table width="85%" align="center" border="0" cellspacing="1">';
		 echo '<tr><td  class="Estilo11">'.$sex.$ape;
		 echo '<td  class="Estilo12">Curso : '.$nmc;
		 echo '</table><br>';
		 
         echo '<table width="85%"  align="center" border="0" cellpadding="0" cellspacing="0">';
		 echo '<tr><td  class="Es2" valign="middle">'.nl2br($rn["deta"]).'<br>
		 ';
		 echo '</table><br><hr>';

		 echo '<table width="80%"border="0" align="center" cellspacing="0">';
		 echo '<tr><td><br>'; 
		 echo '<tr><td class="Es2" width="50%"><strong>Sr Profesor :<br></strong><br>

		 		He recibido conforme la circular de nombre: <br><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;- "'.$rn["tit"].'"<br>&nbsp;<br>&nbsp;'; 
		 echo '<tr>'; 
		 echo '<td class="Estilo12">&nbsp;<br>&nbsp;<br>&nbsp;<br>&nbsp;';
		 echo '<tr>'; 
		 echo '<td class="Estilo12"><div align="left">NOMBRE Y FIRMA DEL APODERADO';
		 echo '<tr><td class="Estilo12"><br>Viña del Mar, '.substr($fec2,0,2).' de '.$mes[substr($fec2,3,2)].' '.substr($fec2,6,4); 

		 echo '</table>
		 <script type="text/javascript" language="javascript1.2">
		  if (typeof(window.print) != "undefined") {
		      window.print();
		  }
 		 </script>';
		 
	}
	if ($nro && $ema) {	 	 
		 $ssql = "SELECT * FROM alumnos WHERE iden_al='$calu'"; 
		 $result=mysql_db_query($base,$ssql);
		 $row=mysql_fetch_array($result);
  	 	 $ape=$row["apell_al"].' '.$row["apmat_al"].', '.$row["nomb_al"]; 
		 $codcur=$row["codcur_al"];
		 $nomapo=$row["nomapo_al"];
		 $rutt=$row["rut_al"];
		 $rutapo=$row["rutapo_al"];
		 $msg= '<html><head>
			   <title>Envio de Noticias a los Apoderados</title>
			   <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
			   <style type="text/css">
				.Estilo1 { font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 20px;	}
				.Estilo11 {	font-family: Verdana, Arial, Helvetica, sans-serif;	font-size: 11px; }
 				.Estilo12 {	font-family: Verdana, Arial, Helvetica, sans-serif;	font-size: 9px; }
				.Es2 {	font-family: Verdana, Arial, Helvetica, sans-serif;	font-size: 12px; }
			   </STYLE>
			   </head>';		  
         $msg.= '<table width="92%" align="center" border="0" cellspacing="1">
		         <tr><td ><div class="Estilo1" >'.$nomin.'</table>';

		 if ($row["sexo_al"]=="M") $sex='Alumno : ';
		 else  $sex='Alumna : '; 
         $msg.= '<table width="85%" align="center" border="0" cellspacing="1"><tr><td  class="Estilo11">'.$sex.$ape.'
		         <td  class="Estilo12">Curso : '.$nmc.'</table><br>
				 <table width="85%"  align="center" border="0" cellpadding="0" cellspacing="0">
		         <tr><td  class="Es2" valign="middle">'.nl2br($rn["deta"]).'<br></table><br><hr>';
		 $msg.= '</table>';
		 

		 $mail =$napo.' <'.$mapo.'>,';
	     $asun='Noticia/Evento : '.$rn["tit"];;

		 $head  = "From: Dirección - Colegio Montemar <direccion@colegiomontemar.cl>\n"; 
	     $head .= "MIME-Version: 1.0\n"; 
		 $head .= "Content-type: text/html;charset=iso-8859-1\r\n"; 
		 mail($mail,$asun,$msg,$head);
	}
}
?>
