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


<form action="camsem.php" method="post" name="ina" >
  <h2>&nbsp;&nbsp; Cambio de Semestre</h2>
  <table width="100%" border="0">
    <tr> 
      <td width="2%"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td width="37%"><font color="#FF0000" size="3" face="Verdana, Arial, Helvetica, sans-serif"><strong> 
        <?php 
	  	echo 'Esta activo el '.$semestre.'º Trimestre<br><br>'; $seme=$semestre+1;
		echo 'Se calcularan los promedios y se traspasara al '.$seme.'º Trimestre';
	  ?>
        </strong></font></td>
      <td width="61%" rowspan="3"><table width="97%" border="1" align="center" cellpadding="3" cellspacing="2" bgcolor="#C0C0C0">
          <tr> 
            <td><font color="#000066" size="3" face="Verdana, Arial, Helvetica, sans-serif">Una 
              vez realizado el cambio de semestre, se cerrara el sistema y debera 
              volver a ingresar, con su respectiva contrase&ntilde;a.<br>
              <br>
              <strong>S</strong>i desea volver al <strong>semestre anterior</strong>, 
              primero que nada debe bloquear el ingreso al resto de los usuarios, 
              en el Menu Inicial para evitar cambios en los registros (solo tienen 
              acceso los usuarios supervisores).<br>
              Luego haga 
              <?php if($semestre>1) echo '<a href="volver.php">click aca</a>'; else echo 'click aca'; ?>
              y se cerrar&aacute; el sistema, para activar el cambio al semestre 
              anterior.<br>
              <strong>N</a>o se olvide de activar el acceso a los usuarios.</strong></font></td>
          </tr>
        </table></td>
    </tr>
    <tr> 
      <td height="26">&nbsp;</td>
      <td><div align="center"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif"> 
          <input name="boton" type="button" class="boton1" onClick="valida()" value="Ejecutar Cambio de Semestre">
          </font></div></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font> 
        <div align="center"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif"> 
          </font></div></td>
    </tr>
  </table>

</form>