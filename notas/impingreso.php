<?php session_start();   ?>

<html>
<head>
<title>Informe Detallado de Notas del Curso</title>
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

$paso=0;
	     if ($paso>1) {echo '<H1 class=SaltoDePagina> </H1>'; }
		 ++$paso;
	    echo '<div align="left"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Colegio :'.$nomin.'</strong><br>';
	    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Dirección :'.$dirin.'</strong><br>';
	    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Ciudad :'.$comin.'</strong><br>';
	    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Director :'.$rowin["appatd1"].' '.$rowin["apmatd1"].', '.$rowin["nomd1"].'</strong><br>';

	    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Sostenedor :'.$nomsos.'</strong><br>';
	    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Representante Legal :'.$nomrep.'</strong><br>&nbsp;<br>&nbsp;';

	    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif">Altas correspondiente a :  '.$mmi["$sele"-1].' de '.$codano_es.'<br>';
        $enseSQL="SELECT * FROM ense WHERE cod_e='$sele2'";
        $resense=mysql_db_query($base,$enseSQL);
        $rowense=mysql_fetch_array($resense);
	    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif">'.$rowense["det_e"];

		echo '<table border="1" cellpadding="0" cellspacing="0">';
		echo '<tr><td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">Matr.';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">Nombre del Alumno';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">R.U.N';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">Grado<br>Letra';

		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">Fecha Nac.';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">Fecha Ing.';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">Dia <br>Ingreso';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">Sexo';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">Origen';
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">Dirección';

 	 	$prsql="SELECT * FROM alumnos ORDER BY  fecret_al, matr_al";
       	$respr=mysql_db_query($base,$prsql); 
		while ($rpr=mysql_fetch_array($respr)) {
		 $dat=cambia_normal($rpr["fecing_al"]); $cur=$rpr["codcur_al"];
		 if($cur!='10-1A') {
			$nrr=strpos($rpr["codcur_al"],"-"); if (substr($dat,0,2)<4 && substr($dat,3,2)==3) $cur=0;
			//echo $rpr["matr_al"].'--'.substr($dat,3,2).'-'.substr($cur,0,$nrr).'<br>';
			if (substr($dat,3,2)==$sele && substr($cur,0,$nrr)==$sele2) {
				echo '<tr valign="middle">';
		   		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"> ';
				echo $rpr["matr_al"];
	   			echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				echo $rpr["apell_al"].' '.$rpr["apmat_al"].', '.$rpr["nomb_al"];
		   		echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				echo $rpr["rut_al"];
		   		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				echo substr($rpr["codcur_al"],$nrr+1,2);
	   			echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				echo cambia_normal($rpr["fecnac_al"]);
	   			echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				echo cambia_normal($rpr["fecing_al"]);
	   			echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				echo substr($dat,0,2);
		   		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				echo $rpr["sexo_al"];
		   		echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				echo $rpr["origen_al"];
	   			echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				echo $rpr["dire_al"];
			}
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