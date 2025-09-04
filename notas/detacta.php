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

</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Impresi&oacute;n de Acta de fin de A&ntilde;o</h2>
<table width="100%" height="112"  border="0">
  <tr> 
    <td><form name="form1" method="post" action="">
        <div align="center"> 
          <select onChange="MM_jumpMenu('parent',this,0)" name=sel1>
            <?
	          $co=1;		
	  	      include('sqlconect.php');
			  $sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
		      $result=mysql_db_query($base,$sSQL);
              echo '<option value=detacta.php?cte=0&cnc=0&cle=0>  Seleccione el curso</option>';
              while ($rcur=mysql_fetch_array($result)) {
			     
	             echo '<option value=detacta.php?cte='.$rcur["coden_c"].'&cnc='.$rcur["nrocur_c"].'&cle='.$rcur["letcur_c"] ?>
            <?php  if ($cte==$rcur["coden_c"]&&$cnc==$rcur["nrocur_c"]&&$cle==$rcur["letcur_c"]) {echo "SELECTED";} echo'> '.$rcur["nom_c"].'</option>';
		      }


?>
          </select></font>
          </div>
      </form></td>
  </tr>
  <tr> 
    <td> <div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php  
	  if ($cte>0) {
          echo '<form action="impacta.php" name="prueba"  target="_blank">';
		  echo '<br>';
	  	  $sSQL="Select * From cursos WHERE coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
		  $result=mysql_db_query($base,$sSQL);
          $rcur=mysql_fetch_array($result);
          echo 'Curso :  <strong>'; echo $rcur["nom_c"].'</strong><br>';
		  $cprof=$rcur["prjecu_c"];
		 
  	      $prsql="SELECT * FROM profesor where cod_pr='$cprof'";
          $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
		  echo 'Profesor Jefe :  <strong>'.$profe=$rpr["nom_pr"].' '.$rpr["appat_pr"].' '.$rpr["apmat_pr"].'</strong><br>';		  
          $curs=$rcur["coden_c"].'-'.$rcur["nrocur_c"].$rcur["letcur_c"];
		   echo '<input type="hidden" name="co"  value='.$co.'> ';
		   echo '<input type="hidden" name="cte" value='.$cte.'> ';
		   echo '<input type="hidden" name="cnc" value='.$cnc.'> ';
		   echo '<input type="hidden" name="cle" value='.$cle.'> ';

		   echo '<br>';
		   echo '<div align="center"><input type="Submit" class="marquesina" name="grabar" value="Imprimir">';
		   echo '</form>';

		} 
	    ?>
        </font></div></td>
  </tr>
  <tr> 
    <td>&nbsp; </td>
  </tr>
  <tr> 
    <td>&nbsp; </td>
  </tr>
</table>

 
<p>&nbsp; </p>
