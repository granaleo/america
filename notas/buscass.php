<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >

</head>

<?php
if (!$codsubs) {
    require('subsestab.php');
	exit;
}


include('sqlconect.php');

$ssql = "SELECT * FROM subsesta WHERE codsubs='$codsubs'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$nomss=$row["nomsubs"]; 

$sqlss = "SELECT * FROM subsectores WHERE codsubs='$codsubs'"; 
$ress=mysql_db_query($base,$sqlss);
$fss=mysql_fetch_array($ress);
$nomsubs=$nomss; 
$ctt=1;
if (!$row) $ctt=0;
if (!$fss)
{
 $reg="s";
 }
 else
 {
 $reg="n";
 }

?>
<form action="grabass.php" method="post">
  <h2>&nbsp;&nbsp; Edici&oacute;n Subsectores del Establecimiento</h2>
  <table width="75%" border="0">
    <tr> 
      <td width="30%"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Codigo 
          unico : </font></div></td>
      <td colspan="3"> <div align="left"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          <input name="codsubs" type="text" id="codsubs" value="<?php echo $codsubs ?>" size="6" maxlength="6">
          </font></div></td>
    </tr>
    <tr> 
      <td height="21"> <p align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Detalle 
          : </font></p></td>
      <td colspan="3"><font color="#000066"><strong><font size="2" face="Geneva, Arial, Helvetica, sans-serif">
        <input name="nomsubs" type="text" value="<?php echo $nomsubs ?>" size="80" maxlength="200" />
        </font></strong></font></td>
    </tr>
    <tr> 
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="reg" type="hidden" value="<?php echo $reg ?>">
        <input name="ctt" type="hidden" value="<?php echo $ctt ?>" />
      </font></td>
    </tr>
    <tr> 
      <td><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td width="13%"> <font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="gra" type="submit" class="marquesina" id="gra" value="Grabar">
        </font></td>
      <td width="14%"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="eli" type="submit" class="marquesina" id="eli" value="Eliminar">
        </font></td>
      <td width="43%"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="vol" type="submit" class="marquesina" id="vol" value="Volver">
        </font></td>
    </tr>
  </table>

</form>