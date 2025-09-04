<?php session_start();   ?>

<html>
<head>
<title>Informe de Datos Incompletos de Alumnos x Curso</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<STYLE>
 H1.SaltoDePagina
 {
     PAGE-BREAK-AFTER: always
 }
</STYLE>
</head>


<?php

$mmi = array("Enero", "Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"); 

include('sqlconect.php');include('fecha.php');
$ano_cod=1;
$ssql = "SELECT * FROM parametro WHERE ano_cod='$ano_cod'"; 
$result=mysql_db_query($base,$ssql);
$rowpar=mysql_fetch_array($result);
$codano_es=$rowpar["ano_par"];

$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nomin=$rowin["nomb1"];
$dirin=$rowin["dire1"];
$comin=$rowin["cmna1"];
$nomsos=$rowin["nomsos"];
$nomrep=$rowin["parsos"].' '.$rowin["marsos"].', '.$rowin["norsos"];

 	     $prsql="SELECT * FROM cursos where coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
         $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
	 	 $nmc=$rpr["nom_c"];

$paso=0;
	     if ($paso>1) {echo '<H1 class=SaltoDePagina> </H1>'; }
		 ++$paso;
	    echo '<div align="left"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>'.$nomin.'</strong><br>';
	    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>'.$dirin.'</strong><br>';
	    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>'.$comin.'</strong><br>';

	    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif">Informe de registros incompletos de Alumnos de : '.$nmc.'<br>';

		echo '<table border="1" cellpadding="0" cellspacing="0">';
		echo '<tr><td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">Cod.';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">Nombre del Alumno';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">01';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">02';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">03';

		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">04';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">05';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">06';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">07';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">08';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">09';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">10';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">11';
		$cur=$cte.'-'.$cnc.$cle; 
 	 	$prsql="SELECT * FROM alumnos where codcur_al='$cur' ORDER BY  nrolis_al, apell_al, apmat_al, nomb_al";
       	$respr=mysql_db_query($base,$prsql); 
		while ($rpr=mysql_fetch_array($respr)) {
		    $ini=0;
			if (isset($proce) && $rpr["origen_al"]=="") { $uno1="S"; ++$ini; } else $uno1="&nbsp;";
			if (isset($fecna) && $rpr["fecnac_al"]=="0000/00/00") { $dos2="S"; ++$ini; } else $dos2="&nbsp;";
			if (isset($direal) && $rpr["dire_al"]=="") { $tre3="S"; ++$ini;} else $tre3="&nbsp;";
			if (isset($fonoal) && $rpr["fono_al"]=="") { $cua4="S"; ++$ini;} else $cua4="&nbsp;";
			if (isset($secal) && $rpr["sector_al"]=="") { $cin5="S"; ++$ini;} else $cin5="&nbsp;";
			if (isset($nompa) && $rpr["nompad_al"]=="") { $sei6="S"; ++$ini;} else $sei6="&nbsp;";
			if (isset($nomma) && $rpr["nommad_al"]=="") { $sie7="S"; ++$ini;} else $sie7="&nbsp;";
			if (isset($nomap) && $rpr["nomapo_al"]=="") { $och8="S"; ++$ini;} else $och8="&nbsp;";
			if (isset($maila) && $rpr["mailapo_al"]=="") { $nue9="S"; ++$ini;} else $nue9="&nbsp;";
			if (isset($feci)  && $rpr["fecing_al"]=="0000/00/00") { $die10="S"; ++$ini;} else $die10="&nbsp;";
			if (isset($nroli) && $rpr["nrolis_al"]==0) { $onc11="S"; ++$ini;} else $onc11="&nbsp;";
			if ($ini>0) {
				echo '<tr valign="middle">';
		   		echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"> ';
				echo $rpr["iden_al"];
		   		echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"> ';
				echo $rpr["apell_al"].' '.$rpr["apmat_al"].', '.$rpr["nomb_al"];
				
		   		echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"> ';
				if ($uno1=="S") echo 'S'; else echo $uno1;
	   			echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				if ($dos2=="S") echo 'S'; else echo $dos2;
		   		echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				if ($tre3=="S") echo 'S'; else echo $tre3;
		   		echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				if ($cua4=="S") echo 'S'; else echo $cua4;
	   			echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				if ($cin5=="S") echo 'S'; else echo $cin5;
	   			echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				if ($sei6=="S") echo 'S'; else echo $sei6;
	   			echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				if ($sie7=="S") echo 'S'; else echo $sie7;
		   		echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				if ($och8=="S") echo 'S'; else echo $och8;
		   		echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				if ($nue9=="S") echo 'S'; else echo $nue9;
	   			echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				if ($die10=="S") echo 'S'; else echo $die10;
	   			echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				if ($onc11=="S") echo 'S'; else echo $onc11;

			}

		}
		echo '</table>';
		echo '<div align="left">';
		echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
		$dias = array("Monday"    => "Lunes"     ,"Lunes"     => "Monday", 
				  "Tuesday"   => "Martes"    ,"Martes"    => "Tuesday", 
				  "Wednesday" => "Miercoles" ,"Miercoles" => "Wednesday", 
				  "Thursday"  => "Jueves"    ,"Jueves"    => "Thursday", 
				  "Friday"    => "Viernes"   ,"Viernes"   => "Friday", 
				  "Saturday"  => "Sabado"    ,"Sabado"    => "Saturday", 
				  "Sunday"    => "Domingo"   ,"Domingo"   => "Sunday" ); 

		$mes = array("January"   =>"Enero"      ,"Enero"      => "January", 
				 "February"  =>"Febrero"    ,"Febrero"    => "February", 
				 "March"     =>"Marzo"      ,"Marzo"      => "March", 
				 "April"     =>"Abril"      ,"Abril"      => "April", 
				 "May"       =>"Mayo"       ,"Mayo"       => "May", 
				 "June"      =>"Junio"      ,"Junio"      => "June", 
				 "July"      =>"Julio"      ,"Julio"      => "July", 
				 "August"    =>"Agosto"     ,"Agosto"     => "August", 
				 "September" =>"Septiembre" ,"Septiembre" => "September", 
				 "October"   =>"Octubre"    ,"Octubre"    => "October", 
				 "November"  =>"Noviembre"  ,"Noviembre"  => "November", 
				 "December"  =>"Diciembre"  ,"Diciembre"  => "December"); 
		$fecha = $dias[date("l")] . ", " .date("d"). " de ". $mes[date("F")]. " ".date("Y"); echo '<font size="1" face="Geneva, Arial, Helvetica, sans-serif">Impreso el '.$fecha.' a las '.date("h:i:s A");
		echo '<br>';
?>
<script type="text/javascript" language="javascript1.2">
<!--
// Do print the page
if (typeof(window.print) != 'undefined') {
    window.print();
}
//-->
</script>