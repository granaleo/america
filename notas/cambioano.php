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


<form action="cambiodeano.php" method="post" name="ina">
  <h2>&nbsp;&nbsp; Cambio de A&ntilde;o</h2>
  <table width="100%" border="0">
    <tr> 
      <td width="15%"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td width="85%"><font color="#000066" size="3" face="Verdana, Arial, Helvetica, sans-serif"><strong> 
        <?php include('sqlconect.php');

		$sano="SELECT * FROM parametro WHERE ano_cod='1'";
		$rano=mysql_db_query($base,$sano);
		$fano=mysql_fetch_array($rano);

	  	echo 'Esta activo el año '.$fano["ano_par"];
	  ?>
        </strong></font></td>
    </tr>
    <tr> 
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr> 
      <td><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">Esta 
        Seguro de realizar al cambio de A&Ntilde;O </font><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><span class="Estilo1">SOLAMENTE EL SUBDIRECTOR ACAD&Eacute;MICO EST&Aacute; AUTORIZADO PARA REALIZAR ESTA OPERACI&Oacute;N. </span></font></td>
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