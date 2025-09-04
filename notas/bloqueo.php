<?php session_start(); 
if (!session_is_registered('usu')) { 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="index.php"';
   echo '</script>';
   echo '</head>';

} 
?>
<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>

function cerrar(){
location.href = "base.htm";
}
</SCRIPT>

</head>
<?php

include('sqlconect.php');
 
$ssql = "SELECT * FROM usuarios WHERE iden='1'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
?>
<body>

<h2>&nbsp;&nbsp; Bloqueo de Cuentas de Usuarios</h2>
<table width="90%" border="0">
  <tr> 
    <td width="11%" height="85"><font color="#000099" size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font></td>
    <td width="89%"><form action="bloqusuario.php" method="post">
        <font color="#000099" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Validaci&oacute;n 
        de Usuario</strong>
        <input name="blo" type="hidden" id="blo" value="<? echo $row["bloqueo"] ?>">
        <br>
        Ingrese su contraseña : 
        <input name="passwd" type="password" id="passwd" size="6" maxlength="5">
        <input name="Submit" type="submit" class="boton" value="Validar">
        </font> 
      </form></td>
  </tr>
  <tr> 
    <td><font color="#000099" size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font></td>
    <td valign="top"> <div align="left"><font color="#000099" size="2" face="Verdana, Arial, Helvetica, sans-serif">Se&ntilde;or 
        Supervisor, una vez ingresada su contrase&ntilde;a se procedera a <font color="#FF0000"> 
        <?
if ($row["bloqueo"]==0) echo "BLOQUEAR LAS CUENTAS DE LOS USUARIOS";
else echo "DESBLOQUEAR LAS CUENTAS DE LOS USUARIOS";


?>
        </font> </font></div>
      <p>&nbsp;</p></td>
  </tr>
</table>

 
<table width="80%" border="0" align="center">
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
<p>&nbsp; </p>
