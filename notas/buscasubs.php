<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >

</head>

<?php
if (!$codsubs) {
    require('subsector.php');
	exit;
}


include('sqlconect.php');
$ssql = "SELECT * FROM subsesta WHERE codsubs='$codsubs'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$nomsubs=$row["nomsubs"]; 
;
if (!$row)
{
 include('subsector.php');
 exit;
 }
 else
 {
 $reg="n";
 }
?>
<form action="grabasubs.php" method="post">
  <h2>&nbsp;&nbsp; Edici&oacute;n Maestro de Subsectores</h2>
  <table width="75%" border="0">
    <tr> 
      <td width="30%"><div align="right"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Codigo 
          unico : </font></div></td>
      <td colspan="2"> <div align="left"> <font color="#000099"><strong><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><?php echo $codsubs ?> 
          <input name="codsubs" type="hidden" id="codsubs" value="<?php echo $codsubs ?>">
          </font></strong></font></div></td>
    </tr>
    <tr> 
      <td height="21"> <p align="right"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Detalle 
          : </font></p></td>
      <td colspan="2"><strong><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"><?php echo $nomsubs ?> 
        <input name="nomsubs" type="hidden" id="nomsubs" value="<?php echo $nomsubs ?>">
        </font></strong></td>
    </tr>
    <tr> 
      <td><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="2"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="reg" type="hidden" value="<?php echo $reg ?>">
        </font></td>
    </tr>
    <tr> 
      <td>&nbsp;</td>
      <td width="13%">&nbsp; </td>
      <td> <input name="vol" type="submit" id="vol" value="Volver"></td>
    </tr>
  </table>

</form>