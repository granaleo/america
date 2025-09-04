<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script> 

</script> 

</head>

<?php
include('sqlconect.php');include('fecha.php');
$ssql = "SELECT * FROM prusintesis WHERE codprsi='1'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$fecini=cambia_normal($row["feciniprsi"]);
$fecfin=cambia_normal($row["fecfinprsi"]); 


if ($row){ $reg="S"; }

?>
<form action="grabprsin.php" method="post" name="intitu">
  <h2>&nbsp;&nbsp; Habilitaci&oacute;n de Pruebas de Fin de Semestre</h2>
  <table width="97%" border="0">
    <tr> 
      <td height="21" colspan="4"><div align="center"><font color="#000066" face="Geneva, Arial, Helvetica, sans-serif">Fecha 
          de habilitaci&oacute;n</font></div></td>
    </tr>
    <tr> 
      <td height="21" colspan="4"> <p align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          Desde : 
          <input name="fecini" type="text" id="fecini" value="<?php echo $fecini ?>" size="10" maxlength="10">
          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Hasta : 
          <input name="fecfin" type="text" id="fecfin" value="<?php echo $fecfin  ?>" size="10" maxlength="10">
          </font></td>
    </tr>
    <tr> 
      <td width="224"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="reg" type="hidden" value="<?php echo $reg ?>">
        </font></td>
    </tr>
    <tr> 
      <td colspan="4"><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
          <input name="gra" type="submit" class="marquesina" id="gra" value="Grabar">
          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
          <input name="vol" type="submit" class="marquesina" id="vol2" value="Salir">
          </font> </div></td>
    </tr>
  </table>

<p>&nbsp;</p></form>