<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
<!--
function MM_jumpMenu(selObj,restore){ 
//function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval("location='"+selObj.options[selObj.selectedIndex].value+"'");
  //eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}

function cerrar(){
location.href = "base.htm";
}
function enviar(){
location.href = "base.htm";
}

</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Areas de Desarrollo x Curso</h2>
<table width="100%"  border="0">
  <tr> 
    <td colspan="2"><form name="form1" method="post" action="">
        <div align="center"> 
          <select onChange="MM_jumpMenu(this,0)" name=sel1>
            <?
	  	      include('sqlconect.php');
			  $sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
		      $result=mysql_db_query($base,$sSQL);
              echo '<option value=desacurso.php?cte=0&cnc=0&cle=0>  Seleccione el curso</option>';
              while ($rcur=mysql_fetch_array($result)) {
			     
	             echo '<option value=desacurso.php?cte='.$rcur["coden_c"].'&cnc='.$rcur["nrocur_c"].'&cle='.$rcur["letcur_c"] ?>
            <?php  if ($cte==$rcur["coden_c"]&&$cnc==$rcur["nrocur_c"]&&$cle==$rcur["letcur_c"]) {echo "SELECTED";} echo'> '.$rcur["nom_c"].'</option>';
		      }


?>
          </select></font>
          </div>
      </form></td>
  </tr>
  <tr> 
    <td width="11%">&nbsp;</td>
    <td width="89%"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
      &nbsp; </font></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="center"> <div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
<?php  
if ($cte>0) {
	$sSQL="Select * From cursos WHERE coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
	$result=mysql_db_query($base,$sSQL);
	$rcur=mysql_fetch_array($result);
	echo '<strong>'; echo $rcur["nom_c"];

    echo '<form action="gradescu.php" name="prueba">';
	echo '<select name=sel2>';
    echo '<option value=0>  Seleccione el Area de Desarrollo </option>';
	
	$sqlss="SELECT * FROM desasoci ORDER BY deta_ds";
	$resss=mysql_db_query($base,$sqlss); $calso=$capto=0;
    while ($ralu=mysql_fetch_array($resss)) {
		$cds=$ralu["cod_ds"];
		$sdcur="Select * From desacur WHERE codens_dc='$cte' AND nrocur_dc='$cnc' AND letcur_dc='$cle' AND coddes_dc='$cds'";
		$resdc=mysql_db_query($base,$sdcur);
		$rdc=mysql_fetch_array($resdc);
		if ($rdc)  $val=1; else $val=0; if ($calso==0 && $val==1) $capto=$calso=1;
			     
	    echo '<option value="'.$ralu["cod_ds"].'"' ?>
            <?php  if ($val==1) {echo "SELECTED";} echo'> '.$ralu["deta_ds"].'</option>';
    }
    echo '</select>';
	echo '<input type="hidden" name="cte" value='.$cte.'> ';
	echo '<input type="hidden" name="cnc" value='.$cnc.'> ';
	echo '<input type="hidden" name="cle" value='.$cle.'> ';
	echo '<input type="hidden" name="reg" value='.$calso.'> ';

	echo '<br>&nbsp; <br>&nbsp; ';
	echo '<input type="Submit" name="gra" id="gra" class="marquesina" value="Grabar">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="Submit" name="eli" id="eli" class="marquesina" value="Borrar">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" class="marquesina" value="Salir" Onclick="cerrar()">';
	echo '</form>';

} 
?>
        </font></div></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="center">
      </div></td>
  </tr>
</table>

 
<p>&nbsp; </p>
