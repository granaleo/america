<?php session_start(); 
if (!session_is_registered('usu')) { 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="index.php"';
   echo '</script>';
   echo '</head>';

} 
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<SCRIPT language=JavaScript>
function salida() {
location="centro.php"
}
function valida() {
	if (document.clavi.actual.value.length<5) {
		alert('Señor usuario: Minimo y maximo de 5 caracteres');
        document.clavi.actual.select() 
        document.clavi.actual.focus()    
	} else { if (document.clavi.nueva.value.length<5) {
  		 		 alert('Señor usuario: Minimo y maximo de 5 caracteres');
		         document.clavi.nueva.select() 
		         document.clavi.nueva.focus()    
			 } else { if (document.clavi.repe.value.length<5) {
							alert('Señor usuario: Minimo y maximo de 5 caracteres');
					        document.clavi.repe.select() 
					        document.clavi.repe.focus()    
					  } else {  if (document.clavi.nueva.value == document.clavi.repe.value) {
								  document.clavi.submit();
							    } else {
									alert('Señor usuario: Las contraseñans deben coincidir');
				   	 		         document.clavi.nueva.select() 
							         document.clavi.nueva.focus()    
			  			  		    }
					          }
					}
		   }

}

</SCRIPT>
<style type="text/css">
<!--
.Estilo1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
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
    <td  bgcolor="#0066FF" class="Estilo2">&nbsp;&nbsp;Cambio de Contraseña</td>
    <td width="3%">&nbsp;</td>
  </tr>
  <tr>
    <td width="3%">&nbsp;</td>
    <td width="94%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td> <form id="clavi" name="clavi" method="post" action="cambiapass.php">
	<table width="80%" border="1" align="center" cellpadding="0" cellspacing="0" >
      <tr>
        <td align="center" class="Estilo3"><br />Contrase&ntilde;a Actual : 
          <input name="actual" type="text" id="actual" size="8" maxlength="5" /><br />
          Contrase&ntilde;a Nueva : <input name="nueva" type="text" id="nueva" size="8" maxlength="5" />
          <br />
          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Repetir Nueva : <input name="repe" type="text" id="repe" size="8" maxlength="5" />
          <br />&nbsp;<br />
         
            <input name="Submit" type="button" onClick="valida()" value="Cambiar" />
          &nbsp;&nbsp;&nbsp;
          <input name="salir" type="button" id="salir" onClick="salida()" value="Salir" /> <br />         
           		  </td>
        </tr>
      
    </table></form></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td align="center" class="Estilo1" colspan="3">
<? if ($err==1) { echo ' ERROR, clave actual no correspnode';
}

?>
	</td>
  </tr>
</table>
</body>
</html>
