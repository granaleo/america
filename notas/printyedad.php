<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<STYLE>
 H1.SaltoDePagina
 {
     PAGE-BREAK-AFTER: always
 }
</STYLE>
</head>
<body>
<?php

include('sqlconect.php'); include('fecha.php');
$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nomin=$rowin["nomb1"];
$dirin=$rowin["dire1"];
$comin=$rowin["cmna1"];
$cddin=$rowin["cdad1"];

$sqlpar = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$respar=mysql_db_query($base,$sqlpar);
$rpar=mysql_fetch_array($respar);
$codano=$rpar["ano_par"];
$lin=0;

$sqlalu = "SELECT * FROM alumnos  Order by codcur_al, nrolis_al"; 
$resalu=mysql_db_query($base,$sqlalu);
while ($row=mysql_fetch_array($resalu)) {
$uno=$row["codcur_al"];
if ($uno>2) {	
	$a=0;
	$q=$w=" ";
	do {
	    $q=substr($uno,$a,1);
	    if ($q!="-"){
	        $w.=$q;
	        ++$a;
	    }
	} while ($q!="-");
	$cte=trim($w);++$a;
	$cgr=trim(substr($uno,$a,1));++$a;
	$cle=trim(substr($uno,$a,1));
	if ($cte==110) {
		$sqlcurso = "SELECT * FROM cursos WHERE coden_c='$cte' AND nrocur_c='$cgr' and letcur_c='$cle'"; 
		$resultcurso=mysql_db_query($base,$sqlcurso);
		$rcur=mysql_fetch_array($resultcurso);

		$dip=$dia;$mep=$mes;$anp=$ano;		
		$fa=substr($row["fecnac_al"],0,4);
		$fm=substr($row["fecnac_al"],5,2);
		$fd=substr($row["fecnac_al"],8,2);
		++$lin;
		if ($lin==1) {
			echo '<span class="acta11">';
			echo '&nbsp;&nbsp;&nbsp;&nbsp;'.$nomin.'<br>';
			echo '&nbsp;&nbsp;&nbsp;&nbsp;'.$dirin.'<br>';
			echo '&nbsp;&nbsp;&nbsp;&nbsp;'.$cddin.' / '.$comin.'<br><br>';
			echo '&nbsp;&nbsp;&nbsp;&nbsp;MATRICULA CORRESPONDIENTE AL AÑO '.$codano.'<br>';
			echo '&nbsp;&nbsp;&nbsp;&nbsp;<strong>FECHA DE CORTE '.$dia.'/'.$mes.'/'.$ano.'</strong><br>';
			echo '<table width="98%" border="2" align="center" cellpadding="0" cellspacing="0" >';
			echo '<tr><td height="30" class="acta10"><div align="center">Nro.<br>Lista</td>';
			echo '<td height="30" class="acta10"><div align="center">Nombre del Alumno</td>';
			echo '<td class="acta10"><div align="center">Curso</td>';
			echo '<td class="acta10"><div align="center">Matricula</td>';
			echo '<td class="acta10"><div align="center">Sexo</td>';
			echo '<td class="acta10"><div align="center">R.U.N</td>';
			echo '<td class="acta10"><div align="center">Fecha Nac.</td>';
			echo '<td class="acta10"><div align="center">Edad al '.$dia.'/'.$mes.'/'.$ano.'</td></tr>';
		}
		if ($fd>$dip) { $dip+=30; $mep-=1;    }
		$fddc=$dip-$fd;
		if ($fm>$mep) { $mep+=12; $anp-=1;    }
		$fdmc=$mep-$fm;
		$fdac=$anp-$fa;
		echo '<tr>';
		echo '<td class="acta10" height="25" valign="top" class="acta10"><div align="center">&nbsp;'.$row["nrolis_al"].'</td>';
		echo '<td class="acta10" valign="top">&nbsp;'.$row["apell_al"].' '.$row["apmat_al"].', '.$row["nomb_al"].'</td>';
		echo '<td class="acta10" valign="top"><div align="center">&nbsp;'.$rcur["nom_c"].'</td>';
		echo '<td class="acta10" valign="top"><div align="center">&nbsp;'.$row["matr_al"].'</td>';
		echo '<td class="acta10" valign="top"><div align="center">&nbsp;'.$row["sexo_al"].'</td>';
		echo '<td class="acta10" valign="top"><div align="center">&nbsp;'.$row["rut_al"].'</td>';
		echo '<td class="acta10" valign="top"><div align="center">&nbsp;'.cambia_normal($row["fecnac_al"]).'</td>';
		echo '<td class="acta10" valign="top">&nbsp; '.$fdac.' Años con '.$fdmc.' Meses  y '.$fddc.' dias  </td>';
		echo '</tr>';
		if ($lin> 25) {
			$lin=0;
			echo '</table>';
	        echo '<H1 class=SaltoDePagina> </H1>'; 

		}
	}
}
}
?>
</body>
</html>
<script type="text/javascript" language="javascript1.2">
<!--
// Do print the page
if (typeof(window.print) != 'undefined') {
    window.print();
  

}
//-->
</script>