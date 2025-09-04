<?php
include('inicioses.php');
?><head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script> 

</script> 
</head>

  

<h2>&nbsp;&nbsp; Cambio de Semestre</h2>
  
<table width="100%" border="0" cellspacing="3">
  <tr> 
    <td height="21" colspan="2"><div align="center"><font color="#000066" size="1" face="Verdana, Arial, Helvetica, sans-serif">Este 
        Proceso de calculo de Cierre de Semestre se realiza por Curso<br>Haga click en los cursos a calcular <br></font></div></td>
  </tr>
  <tr> 
    <td height="21" colspan="2"> <div align="center"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">
        <?
include('sqlconect.php');

$sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c";
$result=mysql_db_query($base,$sSQL);
echo '<table width="80%" border="0" cellspacing="3">';

while ($row=mysql_fetch_array($result)){
	$ce=$row["coden_c"];
	$nc=$row["nrocur_c"];
	$lc=$row["letcur_c"];
	if ($ce!= '10') {
	    echo '<tr><td class="borde"><div align="center"><font color="#000066" size="1" face="Verdana, Arial, Helvetica, sans-serif">';
		echo '<a href="chgseme.php?uno='.$ce.'&dos='.$nc.'&tre='.$lc.'" class="vinculochi">'.$row["nom_c"];
		$curo=$ce.'-'.$nc.$lc;
		echo '</a>';
		echo '<td><div align="center"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">';
		$sqlct = "SELECT * FROM cambiosem WHERE codicur='$curo'"; 
		$resct=mysql_db_query($base,$sqlct);
		$rct=mysql_fetch_array($resct);
		if ($rct) {
		     $fecha=$rct["fechcur"];
			 echo $fecm=date("d",$fecha).'/'.date("m",$fecha).'/'.date("Y",$fecha).' a '.date("H",$fecha).':'.date("i",$fecha).':'.date("s",$fecha);
			
		} else {
		     echo 'No hay registro';
		}
	}

}
echo '</table><br>';
/* $sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$rsin = mysql_query($sqlin,$conn); 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin);
$semestre=$rowin["seme1"];
$semestre+=1;
$sqlfi = "UPDATE intitu SET  seme1='$semestre' WHERE unico1='1'";
$resfi = mysql_query($sqlfi);

//session_destroy();
//	$host = $_SERVER["SERVER_NAME"]; 
*/

?>
        </font></div></td>
  </tr>
  <tr> 
    <td height="21" colspan="2"><div align="center"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><br>
        <input name="salir" type="button" onClick="javascript:top.location.href='fincambio.php';return false" value="Haga click aqui para terminar">
        </font> </div></td>
  </tr>
  <tr>
    <td height="21" colspan="2">&nbsp; </td>
  </tr>
</table>

