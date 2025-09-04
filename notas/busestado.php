<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >

</head>

<?php
/* print $iden_al;*/

include('sqlconect.php');
$ssql = "SELECT * FROM estadolibro WHERE corr='$corr'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$deta=$row["deta"]; 
if (!$row) { $reg="s";
} else { $reg="n"; }
?>
<h2>&nbsp;&nbsp; Edici&oacute;n de Estado del Material deBiblioteca</h2>
<form action="grabaestado.php" method="post">
<table width="75%" border="0">
    <tr> 
      <td class="letra4"><div align="right">Descripci&oacute;n : </div></td>
      <td colspan="3" class="letra4"><input name="deta" type="text" id="deta" value="<?php echo $deta ?>" size="66" maxlength="60"> 
      </td>
    </tr>
    <tr> 
      <td class="letra4">&nbsp;</td>
      <td colspan="3" class="letra4"><input name="reg" type="hidden" value="<?php echo $reg ?>"><input name="corr" type="hidden" id="corr" value="<?php echo $corr ?>" ></td>
    </tr>
    <tr> 
      <td class="letra4">&nbsp;</td>
      <td width="13%" class="letra4"> <input name="gra" type="submit" id="gra" value="Grabar"></td>
      <td width="14%" class="letra4"><input name="eli" type="submit" id="eli" value="Eliminar"></td>
      <td width="43%" class="letra4"><input name="vol" type="submit" id="vol" value="Volver"></td>
    </tr>
  </table>

</form>