<html>
<head>
<title>Revision de Pruebas</title>
<meta http-equiv="Content-Type" content="text/html;">
<meta name="description" content="FW MX DW MX HTML">
<LINK href="estilo.css" rel=stylesheet>
<script language="JavaScript">

//-->
</script>
<style type="text/css">
.Estilo1 {color: #FFFFFF}
.Estilo2 {color: #FF0000}
</style>
</head>
<?
include('sqlconect.php'); include('fecha.php');
$csql = "SELECT * FROM cursos WHERE coden_c='$te' AND nrocur_c='$cn' AND letcur_c='$le'"; 
$rescur=mysql_db_query($base,$csql);
$rcur=mysql_fetch_array($rescur);

$sqlss = "SELECT * FROM subsectores WHERE codsubs='$cs'"; 
$ress=mysql_db_query($base,$sqlss);
$rowss=mysql_fetch_array($ress);

$ssql = "SELECT * FROM usuarios WHERE iden='$usu'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
if ($row) {
	$coo=$row["coordi"];
	$nmu=$row["nomb"];
	if($coo==1) $cor='Coordinador de Basica (1º a 6º Básico)';
	elseif($coo==2) $cor='Coordinador de Media (7º y 8º Básico - I a IV Medio)';
/*		else {
	    	  session_start();
		      session_destroy();
			  $host = $_SERVER["SERVER_NAME"]; 
			  echo '<script type="text/javascript" language="javascript1.2">';
			  echo 'top.location.href = "http://'.$host.'/montemar";';
		 	  echo '</script>';
			}
*/			
	
} else {
      session_destroy();
	  $host = $_SERVER["SERVER_NAME"]; 
    echo '<script type="text/javascript" language="javascript1.2">';
	echo 'top.location.href = "http://'.$host.'/montemar";';
	echo '</script>';

}
?>
<body>
<table width="96%" height="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td>  
    <td align="center" valign="top">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr> 
    <td> 
    <td width="58%" align="center" valign="top">
	<form action="conrevisa.php"  name="logon" AUTOCOMPLETE="OFF" >
	<table width="300" border="0" cellpadding="0" cellspacing="2" class="borde2">
  <tr>
    <td height="46" colspan="2" background="titin.jpg" class="titulofond">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="Estilo1">Colegio Montemar</span> </td>
  </tr>
  <tr>
    <td height="28" colspan="2" align="center" class="mensaje"><strong>Sistema de Revision de Pruebas </strong><br>
      <span class="letra1">Debe ingresar su contraseña de usuario para poder ingresar</span></td>
    </tr>
  <tr>
    <td height="65" colspan="2" class="letra2">&nbsp;&nbsp;Usuario :<? echo $nmu.'<br><span class="letra1">&nbsp;&nbsp;'.$cor.'</span>'; ?></td>
    </tr>
  <tr>
    <td width="142" height="30" align="right" class="letra2">Contrase&ntilde;a : </td>
    <td width="242"><input name="contra" type="password" size="10" maxlength="5"></td>
  </tr>
  <tr>
    <td height="32" colspan="2" align="center"><label>
      <input name="Submit" type="submit" class="boton" value="Ingresar">
    </label>
<?
if ($err) {
	echo '<br><span class="Estilo2">Error en Contraseña Ingresada!!!!</span>';
}
?>	
	</td>
    </tr>
  <tr>
    <td colspan="2" align="left" class="vinculo">Se solicita la revision de:
	<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&#8226; <? echo $rcur["nom_c"]; ?>
	<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&#8226; <? echo $rowss["nomsubs"]; ?>
	<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&#8226; Nota Numero <? echo $nr; ?>
	<input name="usu" type="hidden" id="usu" value="<? echo $usu ?>">
	<input name="te" type="hidden" id="te" value="<? echo $te ?>">
	<input name="cn" type="hidden" id="cn" value="<? echo $cn ?>">
	<input name="le" type="hidden" id="le" value="<? echo $le ?>">
	<input name="cs" type="hidden" id="cs" value="<? echo $cs ?>">
	<input name="nr" type="hidden" id="nr" value="<? echo $nr ?>"></td>
  </tr>
</table>
	</form></td>
    <td width="17%">&nbsp;</td>
  </tr>
  
  
  <tr> 
    <td height="48" colspan="3"> <div align="center"></div></td>
  </tr>
</table>
</body>
</html>
