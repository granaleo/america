<?php 
include('inicioses.php');
?><head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script> 
function valida(){
   document.ina.submit()
}
</script> 
</head>


<form action="finano.php" method="post" name="ina" >
  <h2>&nbsp;&nbsp; Cambio de A&ntilde;o</h2>
  <table width="100%" border="0">
    <tr> 
      <td width="2%"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td width="45%"><font color="#FF0000" size="3" face="Verdana, Arial, Helvetica, sans-serif"><strong> 
        <?php  include('sqlconect.php');

		$sano="SELECT * FROM parametro WHERE ano_cod='1'";
		$rano=mysql_db_query($base,$sano);
		$fano=mysql_fetch_array($rano);
		
	  	echo 'Esta activo el año '.$fano["ano_par"].'<br><br>'; $ano=$fano["ano_par"]+1;
		echo 'Se procederá a crear el año '.$ano;
	  ?>
        </strong></font></td>
      <td width="53%" rowspan="3">&nbsp;</td>
    </tr>
    <tr> 
      <td height="26">&nbsp;</td>
      <td><div align="center"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif"> 
          <input name="boton" type="button" class="boton1" onClick="valida()" value="Ejecutar Cambio de Año">
          </font></div></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font> 
        <div align="center"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif"> 
          </font></div></td>
    </tr>
  </table>

</form>