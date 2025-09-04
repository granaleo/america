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
$rbds=$rowin["rbd"].'-'.$rowin["drbd"];
$nomin=$rowin["nomb1"];
$dirin=$rowin["dire1"];
$comin=$rowin["cmna1"];
$fecsem=$rowin["fecsem2"];$encac=$rowin["encac"];
$rege=$rowin["region1"]-1;
$nmdir=$rowin["nomd1"].' '.$rowin["appatd1"].' '.$rowin["apmatd1"];

$sqlpar = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$respar=mysql_db_query($base,$sqlpar);
$rpar=mysql_fetch_array($respar);
$ano=$rpar["ano_par"];
$lin=0;
             $enseSQL="SELECT * FROM ense WHERE cod_e='$tpen'";
             $resense=mysql_db_query($base,$enseSQL);
             $rowense=mysql_fetch_array($resense);
             $nte=$rowense["det_e"];

$sqlalu = "SELECT * FROM alumnos  Order by codcur_al, nrolis_al"; 
$resalu=mysql_db_query($base,$sqlalu);
while ($row=mysql_fetch_array($resalu)) {
$fiano=substr($row["fecing_al"],0,4); $fimes=substr($row["fecing_al"],5,2); $fidia=substr($row["fecing_al"],8,2);

$uno=$row["codcur_al"];
if ($uno>2) {

if ($fiano<$ano || $fiano==$ano) {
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
	if ($cte==$tpen  && $tpen != 10 || $tpen==$cte && $tpp==$cgr) {
		$sqlcurso = "SELECT * FROM cursos WHERE coden_c='$cte' AND nrocur_c='$cgr' and letcur_c='$cle'"; 
		$resultcurso=mysql_db_query($base,$sqlcurso);
		$rowcurso=mysql_fetch_array($resultcurso);
		
		++$lin;
		if ($lin==1) {
			echo '<span class="acta11">';
			echo $nomin.'<br>';
			echo 'DECRETO COOPERADOR FUNCION EDUCACIONAL DEL ESTADO '.$rowin["resnom1"].'/'.substr($rowin["fecrnom1"],0,4).'<br>';	
			echo 'DIRECTOR :'.$nmdir.' - R.U.T. '.$rowin["rutdir1"].'<br>';
			echo 'SOSTENEDOR :'.$rowin["nomsos"].' - R.U.T. '.$rowin["rutsos"].'<br>';
			echo 'REP. LEGAL :'.$rowin["norsos"].' '.$rowin["parsos"].' '.$rowin["marsos"].' - R.U.T. '.$rowin["rursos"].'<br><br>';
			echo 'MATRICULA CORRESPONDIENTE AL AÑO '.$ano.'<br>';
			echo 'NIVEL  "'.$nte.'"'.'</span>';
			echo '<table width="100%" class="borde" border="2" align="center" cellpadding="0" cellspacing="0" >';
			echo '<tr><td height="30"class="acta10"><div align="center">Matricula</td>';
			echo '<td class="acta10"><div align="center">Nombre del Alumno</td>';
			echo '<td class="acta10"><div align="center">Sexo</td>';
			echo '<td class="acta10"><div align="center">R.U.N</td>';
			echo '<td class="acta10"><div align="center">Fecha Nac.</td>';
			echo '<td class="acta10"><div align="center">Apoderado</td>';
			echo '<td class="acta10"><div align="center">Curso</td>';
			echo '<td class="acta10"><div align="center">Dirección</td>';
			echo '<td class="acta10"><div align="center">Parentesco</td>';
			echo '</tr>';
			echo '<tr  class="bordeabajo">
			      <td height="30"class="acta10aba"><div align="center">Repitente</td>
			      <td class="acta10aba"><div align="center">Origen</td>
				  <td class="acta10aba"><div align="center">Fecha Ing.</td>';
			echo '<td class="acta10aba"><div align="center">Causa Ingreso Tardio<br>Causa Retiro</td>';
			echo '<td class="acta10aba"><div align="center">Profesion<br>Apoderado</td>';
			echo '<td class="acta10aba"><div align="center">Escolaridad<br>Padre</td>';
			echo '<td class="acta10aba"><div align="center">Escolaridad<br>Madre</td>';
			echo '<td class="acta10aba"><div align="center">Telefono<br>Emergencia</td>';
			echo '<td class="acta10aba"><div align="center">Observaciones</td>';
			echo '</tr>';

		}
		echo '<tr><td height="25" valign="top" class="acta10"><div align="center">'.$row["matr_al"].'</td>';
		echo '<td valign="top" class="acta10">&nbsp;'.$row["nomb_al"].' '.$row["apell_al"].' '.$row["apmat_al"].'</td>';
		echo '<td valign="top" class="acta10"><div align="center">&nbsp;'.$row["sexo_al"].'</td>';
		echo '<td valign="top" class="acta10"><div align="center">&nbsp;'.$row["rut_al"].'</td>';
		echo '<td valign="top" class="acta10"><div align="center">&nbsp;'.cambia_normal($row["fecnac_al"]).'</td>';
		echo '<td valign="top" class="acta10">&nbsp;'.$row["nomapo_al"].'</td>';
		echo '<td valign="top" class="acta10">&nbsp;'.$rowcurso["nom_c"].'</td>';
		echo '<td valign="top" class="acta10"><div align="center">&nbsp;'.$row["dire_al"].'</td>';
		echo '<td valign="top" class="acta10"><div align="center">&nbsp;'.$row["parapo_al"].'</td>';
		echo '</tr>';
		echo '<tr><td height="25" valign="top" class="acta10aba"><div align="center">&nbsp;'; if ($row["alurepite_al"]=="1") echo "SI"; else echo "&nbsp;"; echo'</td>
			  <td valign="top" class="acta10aba"><div align="center">&nbsp;'.$row["origen_al"].'</td>';
		echo '<td valign="top" class="acta10aba"><div align="center">&nbsp;'.cambia_normal($row["fecing_al"]).'</td>';
		echo '<td valign="top" class="acta10aba">&nbsp;</td>';
		echo '<td valign="top" class="acta10aba"><div align="center">&nbsp;'.substr($row["ocuapo_al"],0,15).'</td>';
		echo '<td valign="top" class="acta10aba"><div align="center">&nbsp;'.substr($row["escpad_al"],0,15).'</td>';
		echo '<td valign="top" class="acta10aba"><div align="center">&nbsp;'.substr($row["escmad_al"],0,15).'</td>';
		echo '<td valign="top" class="acta10aba"><div align="center">&nbsp;'.$row["fono_al"].'</td>';
		echo '<td valign="top" class="acta10aba">&nbsp;</td>';
		echo '</tr>';
		//if ($row["matr_al"]==69) $lin=14;
		if ($lin> 13) {
			$lin=0;
			echo '</table>';
	        echo '<H1 class=SaltoDePagina> </H1>'; 

		}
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