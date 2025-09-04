<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
<!--
function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval("location='"+selObj.options[selObj.selectedIndex].value+"'");
  //eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
function cerrar(){
location.href = "base.htm";
}

//-->
</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Informe de alumnos con datos incompletos</h2>
<table width="100%"  border="0" cellpadding="0" cellspacing="0">
  <tr> 
    <td colspan="2"><form name="form1" method="post" action="">
        <div align="center"> 
          <select onChange="MM_jumpMenu('parent',this,0)" name=sel1>
            <?
	  	      include('sqlconect.php');
			  $sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
		      $result=mysql_db_query($base,$sSQL);
              echo '<option value=incompleto.php?cte=0&cnc=0&cle=0>  Seleccione el curso</option>';
              while ($rcur=mysql_fetch_array($result)) {
			     
	             echo '<option value=incompleto.php?cte='.$rcur["coden_c"].'&cnc='.$rcur["nrocur_c"].'&cle='.$rcur["letcur_c"] ?>
            <?php  if ($cte==$rcur["coden_c"]&&$cnc==$rcur["nrocur_c"]&&$cle==$rcur["letcur_c"]) {echo "SELECTED";} echo'> '.$rcur["nom_c"].'</option>';
		      }


?>
          </select>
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
          echo '<form action="impaluin.php" name="prueba" target="_blank">';
	  
	  	  $sSQL="Select * From cursos WHERE coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
		  $result=mysql_db_query($base,$sSQL);
          $rcur=mysql_fetch_array($result);
          echo '<strong>'; echo $rcur["nom_c"]; $proj=$rcur["prjecu_c"];
	  	  $sqlpro="Select * From profesor WHERE cod_pr='$proj'";
		  $respro=mysql_db_query($base,$sqlpro);
          $regpro=mysql_fetch_array($respro);
		  echo '<br>'.'Prof. Jefe :'.$regpro["appat_pr"].' '.$regpro["apmat_pr"].', '.$regpro["nom_pr"].'<br>';
          $curs=$rcur["coden_c"].'-'.$rcur["nrocur_c"].$rcur["letcur_c"];
		  
		  $sqlss="SELECT * FROM prueba where codcurp='$curs' ORDER BY nrosubs, codsubsp";
		  $resss=mysql_db_query($base,$sqlss);
          echo '<table width="60%" border="1" cellpadding="0" cellspacing="0">';
		  echo '<tr> <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '<input name="uno" readonly type="text" value=" 01" size="2" maxlength="2">&nbsp;'; 
          echo '<input name="proce" type="checkbox" class="checkbox">&nbsp;&nbsp;&nbsp;'; 
          echo 'Origen/Procedencia del Alumno'; 
		  echo '<tr> <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '<input name="dos" readonly type="text" value=" 02" size="2" maxlength="2">&nbsp;'; 
          echo '<input name="fecna" type="checkbox" class="checkbox">&nbsp;&nbsp;&nbsp;'; 
          echo 'Fecha de Nacimiento del Alumno'; 
		  echo '<tr> <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '<input name="tre" readonly type="text" value=" 03" size="2" maxlength="2">&nbsp;'; 
          echo '<input name="direal" type="checkbox" class="checkbox">&nbsp;&nbsp;&nbsp;'; 
          echo 'Dirección donde vive el Alumno'; 
		  echo '<tr> <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '<input name="cua" readonly type="text" value=" 04" size="2" maxlength="2">&nbsp;'; 
          echo '<input name="fonoal" type="checkbox" class="checkbox">&nbsp;&nbsp;&nbsp;'; 
          echo 'Telefono donde vive el Alumno'; 
		  echo '<tr> <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '<input name="cin" readonly type="text" value=" 05" size="2" maxlength="2">&nbsp;'; 
          echo '<input name="secal" type="checkbox" class="checkbox">&nbsp;&nbsp;&nbsp;'; 
          echo 'Sector de residencia del Alumno'; 
		  echo '<tr> <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '<input name="sei" readonly type="text" value=" 06" size="2" maxlength="2">&nbsp;'; 		  
          echo '<input name="nompa" type="checkbox" class="checkbox">&nbsp;&nbsp;&nbsp;'; 
          echo 'Nombre del Padre'; 
		  echo '<tr> <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '<input name="sie" readonly type="text" value=" 07" size="2" maxlength="2">&nbsp;'; 
          echo '<input name="nomma" type="checkbox" class="checkbox">&nbsp;&nbsp;&nbsp;'; 
          echo 'Nombre de la Madre'; 
		  echo '<tr> <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '<input name="och" readonly type="text" value=" 08" size="2" maxlength="2">&nbsp;'; 
          echo '<input name="nomap" type="checkbox" class="checkbox">&nbsp;&nbsp;&nbsp;'; 
          echo 'Nombre del Apoderado'; 
		  echo '<tr> <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '<input name="nue" readonly type="text" value=" 09" size="2" maxlength="2">&nbsp;'; 
          echo '<input name="maila" type="checkbox" class="checkbox">&nbsp;&nbsp;&nbsp;'; 
          echo 'Dirección Electrónica del Apoderado'; 
		  echo '<tr> <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '<input name="die" readonly type="text" value=" 10" size="2" maxlength="2">&nbsp;'; 
          echo '<input name="feci" type="checkbox" class="checkbox">&nbsp;&nbsp;&nbsp;'; 
          echo 'Fecha de ingreso'; 
		  echo '<tr> <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '<input name="onc" readonly type="text" value=" 11" size="2" maxlength="2">&nbsp;'; 
          echo '<input name="nroli" type="checkbox" class="checkbox">&nbsp;&nbsp;&nbsp;'; 
          echo 'Número de lista del Curso'; 

          echo '</td></tr>';
           echo '</table>';
		   echo '<input type="hidden" name="cte" value='.$cte.'> ';
		   echo '<input type="hidden" name="cnc" value='.$cnc.'> ';
		   echo '<input type="hidden" name="cle" value='.$cle.'> ';
		   echo '<br>';
		   echo '<input type="Submit" class="marquesina" name="grabar" value="Imprimir">&nbsp;&nbsp;&nbsp;<input type="button" class="marquesina" name="grabar" value="Salir" Onclick="cerrar()">';
		   echo '</form>';

		} 
	    ?>
        </font></div></div></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="center"> &nbsp; </div></td>
  </tr>
</table>

 
<p>&nbsp; </p>
