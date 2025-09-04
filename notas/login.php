
<html>
<head>
<title>login.gif</title>
<meta http-equiv="Content-Type" content="text/html;">
<meta name="description" content="FW MX DW MX HTML">
<LINK href="estilo.css" rel=stylesheet>
<script language="JavaScript">
function nuestra() {
location.href = "nuestra.htm";

}
function ingresar() {

	if (document.logon.usuario.value =='') {
		alert ('Debe ingresar Codigo de Usuario')
	    document.logon.usuario.select() 
	    document.logon.usuario.focus()    
	} else { if (document.logon.contrasena.value =='') {
				alert ('Debe ingresar la contraseña del Usuario')
	    		document.logon.contrasena.select() 
		        document.logon.contrasena.focus()    
			  } else{
			        	
					document.logon.submit() 
					 }
			}
}

//-->
</script>
<style type="text/css">
<!--
.Estilo3 {color: #000066}
.Estilo4 {color: #660000}
.Estilo5 {color: #FFFF00; font-weight: bold; }
.Estilo8 {
	font-size: 18px;
	font-style: italic;
	color: #660000;
}
.Estilo10 {color: #000033}
.Estilo11 {color: #FFFFFF}
.Estilo12 {font-size: 14}
.Estilo13 {color: #FFFF00}
-->
</style>
</head>
<body>
<table width="96%" height="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td width="10%" height="98">
    
    <td align="center" valign="top"><p class="titulofond Estilo10">&nbsp;</p>
      <p class="titulofond Estilo10 Estilo12">Bienvenidos al sistema de gesti&oacute;n acad&eacute;mica del Colegio Montemar A&ntilde;o 2010 </p>
      <p class="titulofond Estilo4  Estilo8">&nbsp;</p>    </td>
    <td width="26%" rowspan="2" align="center" valign="top">&nbsp;
      <table width="96%" border="0" cellpadding="0" cellspacing="0" class="borde2">
      <tr bgcolor="#8B9DF3">
        <td align="center" class="Estilo5" >Calendario de Pruebas </td>
      </tr>
		<?php
	include('sqlconect.php');

	$sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
	$result=mysql_db_query($base,$sSQL);
    while ($rcur=mysql_fetch_array($result)) {
		 $curs=$rcur["coden_c"].'-'.$rcur["nrocur_c"].$rcur["letcur_c"];
		$sqlcal="Select * From calendario Where curso='$curs'";
		$rescal=mysql_db_query($base,$sqlcal);
	    $rcal=mysql_fetch_array($rescal);
		if ($rcal) {
			echo '<tr>
    	    <td ><a href="calcursopdf.php?cte='.$rcur["coden_c"].'&cnc='.$rcur["nrocur_c"].'&cle='.$rcur["letcur_c"].'" class="vinculo" target="_blank" ><font color="#000066" face="Webdings">4</font>'.$rcur["nom_c"].'</a></td></tr>';
		}
	}	
		?>
          <tr bgcolor="#8B9DF3">
        <td align="center" class="Estilo11 letra1" ><span class="Estilo13"><strong>Archivos PDF</strong></span></td>
      </tr>
</table></td>
  </tr>
  <tr> 
    <td>
    <td width="64%" align="center" valign="top" bgcolor="#EEEEF5">
	<form action="control.php"  name="logon" AUTOCOMPLETE="OFF" >
	<table width="301" border="0" cellpadding="0" cellspacing="0" class="borde2">
  <tr>
    <td height="46" colspan="2" background="titin.jpg" class="titulofond">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="Estilo13">Colegio Montemar</span> </td>
  </tr>
  <tr>
    <td width="119" height="28" align="right" class="letra2"><span class="Estilo10"><strong>Usuario</strong></span> : </td>
    <td width="180"><input name="usuario" type="password" size="10" maxlength="8"></td>
  </tr>
  <tr>
    <td height="28" align="right" class="letra2"><span class="Estilo10"><strong>Contrase&ntilde;a</strong></span> : </td>
    <td><input name="contrasena" type="password" size="10" maxlength="5"></td>
  </tr>
  <tr>
    <td height="32" colspan="2" align="center"><label>
      <input name="Submit" type="button" class="boton" onClick="ingresar()" value="Ingresar">
    </label></td>
    </tr>
  <tr>
    <td colspan="2" align="left" class="letra1"><a href="#">&iquest;No recuerda su Contrase&ntilde;a</a>? </td>
  </tr>
</table>
	</form></td>
  </tr>
  
  
  <tr> 
    <td height="48" colspan="3"> <div align="center">
      <p align="center" class="letraceldasmenulateralCopia"><font size="1" face="Verdana, Arial, Helvetica, sans-serif"><span class="Estilo3">Colegio Montemar - Reñaca  - Viña del Mar - </span></font><font color="#000066" size="1" face="Verdana, Arial, Helvetica, sans-serif">Fonos 2838972 - 2839820 <a href="mailto:secretaria@colegiomontemar.cl" class="vinculochi">secretaria@colegiomontemar.cl</a></font></p>
      </div></td>
  </tr>
</table>
</body>
</html>
<script language="JavaScript">
	    document.logon.usuario.focus()    

//-->
</script>
