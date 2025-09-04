<?php session_start(); 
if (!session_is_registered('usu')) { 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="index.php"';
   echo '</script>';
   echo '</head>';

} 
include('sqlconect.php');

  $sSQL="Select * From usuarios Where iden='$usu'";
  $result=mysql_db_query($base,$sSQL);
  $rcur=mysql_fetch_array($result);
   $nom=$rcur["nomb"];$rut=$rcur["rutusu"]; $ema=$rcur["mailaca"];
   $cot=$rcur["coordi"];
  if ($cot==1) $nco='Coordinador de Basico ( 1º a 6º Basico)';
  elseif ($cot==2) $nco='Coordinador de Media ( 7º y 8º Basico - I a IV Medio)';

?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo </title>
<SCRIPT language=JavaScript>
function salida() {
location="centro.php"
}

</SCRIPT>
<style type="text/css">
<!--
.Estilo1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 9px;
	color: #ff0000;
}
.Estilo2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #ffffff;
	
}
.Estilo3 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #0066ff;
}
-->
</style>

</head>

<body leftmargin="0" topmargin="0" rightmargin="0" bottommargin="0" marginwidth="0" marginheight="0">
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
    <td >&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td width="3%">&nbsp;</td>
    <td  bgcolor="#0066FF" class="Estilo2">&nbsp;&nbsp;Mis datos personales </td>
    <td width="3%">&nbsp;</td>
  </tr>
  <tr>
    <td width="3%">&nbsp;</td>
    <td width="94%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td> <form id="clavi" name="clavi" method="post" action="cambiamis.php">
	<table width="90%" border="1" align="center" cellpadding="0" cellspacing="0" >
      <tr>
        <td align="center" class="Estilo3"><br />
          Nombres : <br />
            <input name="nm"type="text" class="Estilo3" id="nm" value="<? echo $nom ?>" size="40" maxlength="40" />
            <br />
          Rut : <br />
          <input name="ru" type="text" class="Estilo3" id="ru" value="<? echo $rut ?>" size="30" maxlength="10" />
          <br />
          Correo : <br />
          <input name="em"type="text" class="Estilo3" id="em" value="<? echo $ema ?>" size="30" maxlength="50" />
          <br />&nbsp;<br />
<?
if ($cot==1 || $cot==2) echo 'Coordinador : <br>'.$nco.'<br>';

?>    <br />&nbsp;
            <input name="Submit" type="submit" o value="Cambiar" />
          &nbsp;&nbsp;&nbsp;
          <input name="salir" type="button" id="salir" onClick="salida()" value="Salir" /> <br />         
           		  </td>
        </tr>
      
    </table></form></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td align="center" class="Estilo1" colspan="3">
	Tenga el favor de actualiziar sus datos,  estos campos pueden ser editados
	</td>
  </tr>
</table>
</body>
</html>
