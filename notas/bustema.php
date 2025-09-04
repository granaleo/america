<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >

</head>

<?php 
/* print $iden_al;*/

include('sqlconect.php');
$ssql = "SELECT * FROM temalibro WHERE codtem='$codtem'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$destem=$row["destem"]; 
if (!$row) { $reg="s";
} else { $reg="n"; }
?>
<form action="grabatema.php" method="post">
  <h2>&nbsp;&nbsp; Edici&oacute;n temas de Biblioteca</h2>
  <table width="75%" border="0">
    <tr> 
      <td width="30%"><div align="right">Codigo : </div></td>
      <td colspan="3"> <div align="left"> 
          <input name="codtem" type="text" id="codtem" value="<?php echo $codtem  ?>" size="2" maxlength="2">
        </div></td>
    </tr>
    <tr> 
      <td><div align="right">Descripci&oacute;n : </div></td>
      <td colspan="3"><input name="destem" type="text" id="destem" value="<?php echo $destem ?>" size="42" maxlength="40"> 
      </td>
    </tr>
    <tr> 
      <td>&nbsp;</td>
      <td colspan="3"><input name="reg" type="hidden" value="<?php echo $reg ?>"></td>
    </tr>
    <tr> 
      <td>&nbsp;</td>
      <td width="13%"> <input name="gra" type="submit" id="gra" value="Grabar"></td>
      <td width="14%"><input name="eli" type="submit" id="eli" value="Eliminar"></td>
      <td width="43%"><input name="vol" type="submit" id="vol" value="Volver"></td>
    </tr>
  </table>

</form>