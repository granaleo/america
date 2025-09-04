<?php session_start(); 
if (!session_is_registered('usu')) { 
   $host = $_SERVER["SERVER_NAME"]; 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="http://'.$host.'"';
   echo '</script>';
} 
include('sqlconect.php');

?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<style type="text/css">
<!--
.Estilo1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 20px;
	color: #333333;
	font-weight: bold;
}
.Estilo2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 16px;
	color: #333333;
}
.Estilo3 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	font-weight: bold;
}
.Estilo4 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 13px;
	font-weight: bold;
}
.Estilo5 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	font-weight: normal;
}
.bor {
	border: 1px solid #333333;
}
.es1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #000000;
}
-->
</style>
<?
  	    $crsql="SELECT * FROM cursos where coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
        $rescu=mysql_db_query($base,$crsql);
		$rcu=mysql_fetch_array($rescu);
		$codp=$rcu["prjecu_c"];
		
 	    $prfsql="SELECT * FROM profesor where cod_pr='$codp'";
        $resprf=mysql_db_query($base,$prfsql);
		$rprf=mysql_fetch_array($resprf);
		$prj=$rprf["appat_pr"].' '.$rprf["apmat_pr"].', '.$rprf["nom_pr"];

		$ssub="Select * From subsectores WHERE codsubs='$asi'";
		$resub=mysql_db_query($base,$ssub);
        $rsub=mysql_fetch_array($resub);	
					 
		$prsub="Select * From prueba WHERE codcurp='$cur' AND codsubsp='$asi'";
		$respr=mysql_db_query($base,$prsub);
        $rpru=mysql_fetch_array($respr);				 
		$codp=$rpru["codprop"];
 	    $prfsql="SELECT * FROM profesor where cod_pr='$codp'";
        $resprf=mysql_db_query($base,$prfsql);
		$rprf=mysql_fetch_array($resprf);
		$pas=$rprf["appat_pr"].' '.$rprf["apmat_pr"].', '.$rprf["nom_pr"];


?>
</head>

<body leftmargin="0" topmargin="0" rightmargin="0" bottommargin="0" marginwidth="0" marginheight="0">
<table width="95%" border="0" align="center" cellpadding="0" cellspacing="0" bgcolor="#FFFFFF">
  <tr>
    <td width="32%"><span class="Estilo1">Colegio Montemar </span></td>
    <td width="68%">&nbsp;</td>
  </tr>
  <tr>
    <td height="49" valign="top"><span class="Estilo2">Salvador Vergara 450 <br>
    Reñaca - Viña del Mar</span>    </td>
    <td align="right" valign="bottom"><span class="Estilo3"><? echo $rcu["nom_c"]; ?>             <br>
      <? echo $prj ?> </span></td>
  </tr>
  <tr>
    <td colspan="2"><br>
      <span class="Estilo4">INFORME DE EXIMIDOS </span><BR>
      <span class="Estilo5">Asignatura :  <? echo $rsub["nomsubs"]; ?>  <br>
      Profesor : <? echo $pas; ?></span></td>
  </tr>
  <tr>
    <td colspan="2"><br><table width="90%" border="0" align="center" class="bor">
      <tr bgcolor="#666666">
        <td width="22%" align="center" class="es1">Lista</td>
        <td width="78%" class="es1">Nombre del Alumno </td>
      </tr>
<?
$sqlss="SELECT * FROM alumnos where codcur_al='$cur' AND fecret_al='0000-00-00' ORDER BY nrolis_al, apell_al, apmat_al, nomb_al";
$resss=mysql_db_query($base,$sqlss); $as=0;	$corr=0;
while ($ralu=mysql_fetch_array($resss)) {	 
	$alu=$ralu["iden_al"];

	$esql="SELECT * FROM examen where cur='$cur' AND alu='$alu' AND asi='$asi' ";
	$rese=mysql_db_query($base,$esql); 
	$re=mysql_fetch_array($rese);
	if ($re) {
		echo '<tr ';
 		if ($as==1) { echo 'bgcolor="#cccccc"'; $as=0; } else $as=1;
		echo '>
        <td width="22%" align="center" class="es1">'.$ralu["nrolis_al"].'</td>
	    <td width="78%" class="es1">'.$ralu["apell_al"].' '.$ralu["apmat_al"].', '.$ralu["nomb_al"].' </td>
        </tr>';
	}
}
?>
   </table></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
