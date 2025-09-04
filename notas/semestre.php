<?php
include('inicioses.php');
?><head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script> 
function valida(){
   var uno=document.ina.chec.checked;
   if (uno) {      document.ina.submit()

   } else { alert("Debe indicar su afirmación")
   }
   
}
</script> 
<style type="text/css">
<!--
.Estilo1 {color: #FF0000}
-->
</style></head>


<form action="cambiosem.php" method="post" name="ina">
  <h2>&nbsp;&nbsp; Cambio de Semestre</h2>
  <table width="100%" border="0">
    <tr> 
      <td width="15%"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td width="85%"><font color="#000066" size="3" face="Verdana, Arial, Helvetica, sans-serif"><strong> 
        <?php 
	  	echo 'Esta activo el '.$semestre.'º Trimestre';
	  ?>
        </strong></font></td>
    </tr>
    <tr> 
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr> 
      <td><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td><div align="justify"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">Esta 
        Seguro de realizar el cambio de semestre </font><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><span class="Estilo1">(Solamente los coordinadores acad&eacute;micos est&aacute;n autorizados para efectuar esta operaci&oacute;n. Recuerde bloquear los usuarios antes de proceder y avisar del cierre temporal de &eacute;ste) </span></font></div></td>
    </tr>
    <tr> 
      <td><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font> 
        <font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif"> 
        <input name="chec" type="checkbox" class="checkbox" >
        Si &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
        <input name="boton" type="button" onClick="valida()" value="Ejecutar">
        </font></td>
    </tr>
  </table>

</form>