<?php session_start();   ?>
<html>
<head>
<title>Ingreso de Notas por Profesores</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script language="JavaScript" type="text/JavaScript">
function cerrar() {
 window.close();
}

</script>
</head>

<body>

<h2>&nbsp;&nbsp; Consulta de Notas x Subsector</h2>
<table width="99%" border="0">
  <tr> 
    <td width="11%" height="39">&nbsp;</td>
    <td width="89%" valign="top"><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><?php print "Profesor <"; print $profe; print "> :  "; print $nombre ?></font></strong></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="left"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Seleccione 
        el Subsector :</strong></font></div>
      <table width="99%" border="0">
        <tr> 
          <td height="26" align="center"> 
            <?
include('sqlconect.php');include('fecha.php');

echo '<FORM METHOD="POST" ACTION="conota.php" NAME="numeronota">';

$sqlpru="Select * From prueba WHERE codprop='$profe' Order By codcurp, nrosubs, codsubsp";
$respru=mysql_db_query($base,$sqlpru);
echo '<select name="codi">';
while ($row=mysql_fetch_array($respru)){
    $a=0;
	$q=$w=" ";
	do {
	   $q=substr($row["codcurp"],$a,1);
	   if ($q!="-"){
	      $w.=$q;
	      ++$a;
	   }
	} while ($q!="-");
	$tipoe=$w; $gion=substr($row["codcurp"],$a,1); ++$a;$nmb=substr($row["codcurp"],$a,1); ++$a;
	$ltr=substr($row["codcurp"],$a,1);
	$sqlasi="Select * From cursos WHERE coden_c='".$tipoe."' AND nrocur_c='".$nmb."' and letcur_c='".$ltr."'";
	$resasi=mysql_db_query($base,$sqlasi);
	$rowasi=mysql_fetch_array($resasi);
   	$nmc=$rowasi["nom_c"];

   $codpro=$row['codprop'];
   $coda=$row['codsubsp'];
   $sqlasi="Select * From subsectores WHERE codsubs='$coda'";
   $resasi=mysql_db_query($base,$sqlasi);
   $rowasi=mysql_fetch_array($resasi);
   $nomasi=$rowasi["nomsubs"];
   echo '<option value='.$row["codcurp"].'.'.$row["codsubsp"].'.'.'>'.$nmc.' ->  '.substr($nomasi,0,35);
}
echo '</select>';
?>
            &nbsp;&nbsp;&nbsp; 
              <input name="codpro" type="hidden" id="codpro">
            <div align="center"> </div></td>
        </tr>
        <tr> 
          <td height="26"> <div align="center">
              <input name="SUBMIT" type="submit" class="marquesina" value="Editar">
              &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
              <input name="textfield" type="button" class="marquesina" onClick="cerrar()" value="Cerrar">
              &nbsp; &nbsp; &nbsp; &nbsp; </div></td>
        </tr>
        <tr> 
          <td height="26"> <div align="center"> </div></td>
        </tr>
      </table>
      <p>&nbsp;</p></td>
  </tr>
</table>

 
<p>&nbsp; </p>
