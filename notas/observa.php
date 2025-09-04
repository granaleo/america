<head>
<title>Observaciones Finales</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script> 

</script> 

</head>

<?php
include('sqlconect.php');include('fecha.php');

$ssql = "SELECT * FROM alumnos WHERE iden_al='$alu'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$apell_al=$row["apell_al"]; 
$apmat_al=$row["apmat_al"]; 
$nomb_al=$row["nomb_al"]; 
$sexo_al=$row["sexo_al"];

$SQLcur="Select * From cursos Where coden_c='$cte' AND  nrocur_c='$cnc' AND letcur_c='$cle'";
$rescur=mysql_db_query($base,$SQLcur);
$rowcur=mysql_fetch_array($rescur);
$nmc=$rowcur["nom_c"];
if ($opt==1) {
	if (isset($eli)) {
 	$sql = "DELETE FROM observa WHERE codalu='$alu'"; 
	$result = mysql_query($sql);$observa=' ';
	} elseif (isset($gra)) {
			if ($reg=='s') {
				$sql = "INSERT INTO observa (codalu, observa) VALUES ('$alu', '$observa')";
				$result = mysql_query($sql);
			} elseif ($reg=='n') {
					$sql = "UPDATE observa SET observa='$observa' WHERE codalu='$alu'";
					$result = mysql_query($sql);
			}
	  }
} else {
$sqlobs="Select * From observa Where codalu='$alu'";
$resobs=mysql_db_query($base,$sqlobs);
$robs=mysql_fetch_array($resobs);
if (!$robs) { $reg="s";$observa='';
} else {
	 $reg="n";
	$observa=$robs["observa"];
}
}
?>

<form action="observa.php" method="post" name="alumno">
  <table width="100%" border="0">
    <tr> 
      <td> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;Codigo 
        unico : <strong><?php echo $alu ?></strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Curso: 
        <strong><?php echo $nmc ?></strong> </font> </td>
    </tr>
    <tr> 
      <td height="21"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp; 
        <? if ($sexo_al=="M") echo "Alumno :";
	     else echo "Alumna :";
	  ?>
        <input name="nomb_al" readonly type="text"  value="<?php echo $apell_al.' '.$apmat_al.', '.$nomb_al?>" size="55" maxlength="55">
        </font></td>
    </tr>
    <tr> 
      <td height="120" valign="top"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;Observaciones 
        :<br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
        <textarea name="observa" cols="55" rows="5" id="observa"><? echo $observa ?></textarea>
        </font></td>
    </tr>
    <tr> 
      <td><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          <input name="alu" type="hidden" id="alu" value="<? echo $alu ?>">
          <input name="cte" type="hidden" id="cte" value="<? echo $cte ?>">
          <input name="cnc" type="hidden" id="cnc" value="<? echo $cnc ?>">
          <input name="cle" type="hidden" id="cle" value="<? echo $cle ?>">
          <input name="reg" type="hidden" id="cle3" value="<? echo $reg ?>">
          <input name="opt" type="hidden" id="opt" value="1">
          &nbsp;</font> 
          <input name="gra" type="submit" class="marquesina" id="gra" value="Grabar">
          &nbsp;&nbsp;&nbsp; 
          <input name="eli" type="submit" class="marquesina" id="eli" value="Eliminar">
          &nbsp;&nbsp;&nbsp; 
          <input name="vol" type="button" class="marquesina" id="vol" onClick="javascript:window.close();return false" value="Cerrar">
          &nbsp;&nbsp;&nbsp; </div></td>
    </tr>
  </table>

<p>&nbsp;</p></form>