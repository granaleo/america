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
function enviar(){
location.href = "base.htm";
}
</SCRIPT>

</head>
<h2>&nbsp;&nbsp; Consulta de Alumnos x Curso</h2>

<body>


<table width="100%"  border="0">
  <tr> 
    <td colspan="2"><form name="form1" method="post" action="">
        <div align="center"> 
          <select onChange="MM_jumpMenu('parent',this,0)" name=sel1>
            <?
	  	      include('sqlconect.php');include('fecha.php');
			  $sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
		      $result=mysql_db_query($base,$sSQL);
              echo '<option value=alumcurso.php?cte=0&cnc=0&cle=0>  Seleccione el curso</option>';
              while ($rcur=mysql_fetch_array($result)) {
			     
	             echo '<option value=alumcurso.php?cte='.$rcur["coden_c"].'&cnc='.$rcur["nrocur_c"].'&cle='.$rcur["letcur_c"] ?>
            <?php  if ($cte==$rcur["coden_c"]&&$cnc==$rcur["nrocur_c"]&&$cle==$rcur["letcur_c"]) {echo "SELECTED";} echo'> '.$rcur["nom_c"].'</option>';
		      }


?>
          </select></font>
          </div>
      </form></td>
  </tr>
  <tr> 
    <td width="11%">&nbsp;</td>
    <td width="89%"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
       </font></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php  
	  if ($cte>0) {
          echo '<form action="granomina.php" name="prueba">';	  
	  	  $sSQL="Select * From cursos WHERE coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
		  $result=mysql_db_query($base,$sSQL);
          $rcur=mysql_fetch_array($result);
          echo '<strong>'; echo $rcur["nom_c"]; $vaca=$rcur["vaca_c"];
          $curs=$rcur["coden_c"].'-'.$rcur["nrocur_c"].$rcur["letcur_c"];
		  $sqlss="SELECT * FROM alumnos where codcur_al='$curs' ORDER BY nrolis_al, apell_al, apmat_al, nomb_al";
		  $resss=mysql_db_query($base,$sqlss);
          echo '<table width="70%" border="1"> <tr> <td><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Nro.';
          echo '</td><td><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Matricula'; 
          echo '</td><td><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Nombre del Alumnos'; 
          echo '</td><td><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'RUT'; 
          echo '</td><td><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Fecha<br> Ingreso'; 
          echo '</td><td><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Fecha <br>Egreso'; 
          echo '</td></tr>';

          $co=1;
          while ($ralu=mysql_fetch_array($resss)) {
                 $calu=$ralu["iden_al"];
                 $rut=$ralu["rut_al"];
                 $matr=$ralu["matr_al"];
				 $nomalu=$ralu["apell_al"].' '.$ralu["apmat_al"].', '.$ralu["nomb_al"];
				 $corr=$ralu["nrolis_al"];
				 if ($corr==0) {$corr=$co;}
				 if ($co==$cap=($vaca+1))  {
	                 echo '<tr>';
	                 echo '<td>&nbsp;</td>';
	                 echo '<td>&nbsp;</td>';
	                 echo '<td>&nbsp;</td>';
	                 echo '<td>&nbsp;</td>';
	                 echo '</tr>';
				 }
                 echo '<tr>';
                 echo '<td><div align="center">';
                 echo '<font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				 
				 switch ($co) {
					case 1: echo '<input type=hidden name=codalu1 value='.$calu.'><input name=corre1 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 2: echo '<input type=hidden name=codalu2 value='.$calu.'><input name=corre2 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 3: echo '<input type=hidden name=codalu3 value='.$calu.'><input name=corre3 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 4: echo '<input type=hidden name=codalu4 value='.$calu.'><input name=corre4 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 5: echo '<input type=hidden name=codalu5 value='.$calu.'><input name=corre5 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 6: echo '<input type=hidden name=codalu6 value='.$calu.'><input name=corre6 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 7: echo '<input type=hidden name=codalu7 value='.$calu.'><input name=corre7 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 8: echo '<input type=hidden name=codalu8 value='.$calu.'><input name=corre8 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 9: echo '<input type=hidden name=codalu9 value='.$calu.'><input name=corre9 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 10: echo '<input type=hidden name=codalu10 value='.$calu.'><input name=corre10 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 11: echo '<input type=hidden name=codalu11 value='.$calu.'><input name=corre11 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 12: echo '<input type=hidden name=codalu12 value='.$calu.'><input name=corre12 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 13: echo '<input type=hidden name=codalu13 value='.$calu.'><input name=corre13 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 14: echo '<input type=hidden name=codalu14 value='.$calu.'><input name=corre14 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 15: echo '<input type=hidden name=codalu15 value='.$calu.'><input name=corre15 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 16: echo '<input type=hidden name=codalu16 value='.$calu.'><input name=corre16 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 17: echo '<input type=hidden name=codalu17 value='.$calu.'><input name=corre17 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 18: echo '<input type=hidden name=codalu18 value='.$calu.'><input name=corre18 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 19: echo '<input type=hidden name=codalu19 value='.$calu.'><input name=corre19 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 20: echo '<input type=hidden name=codalu20 value='.$calu.'><input name=corre20 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 21: echo '<input type=hidden name=codalu21 value='.$calu.'><input name=corre21 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 22: echo '<input type=hidden name=codalu22 value='.$calu.'><input name=corre22 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 23: echo '<input type=hidden name=codalu23 value='.$calu.'><input name=corre23 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 24: echo '<input type=hidden name=codalu24 value='.$calu.'><input name=corre24 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 25: echo '<input type=hidden name=codalu25 value='.$calu.'><input name=corre25 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 26: echo '<input type=hidden name=codalu26 value='.$calu.'><input name=corre26 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 27: echo '<input type=hidden name=codalu27 value='.$calu.'><input name=corre27 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 28: echo '<input type=hidden name=codalu28 value='.$calu.'><input name=corre28 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 29: echo '<input type=hidden name=codalu29 value='.$calu.'><input name=corre29 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 30: echo '<input type=hidden name=codalu30 value='.$calu.'><input name=corre30 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 31: echo '<input type=hidden name=codalu31 value='.$calu.'><input name=corre31 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 32: echo '<input type=hidden name=codalu32 value='.$calu.'><input name=corre32 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 33: echo '<input type=hidden name=codalu33 value='.$calu.'><input name=corre33 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 34: echo '<input type=hidden name=codalu34 value='.$calu.'><input name=corre34 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 35: echo '<input type=hidden name=codalu35 value='.$calu.'><input name=corre35 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 36: echo '<input type=hidden name=codalu36 value='.$calu.'><input name=corre36 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 37: echo '<input type=hidden name=codalu37 value='.$calu.'><input name=corre37 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 38: echo '<input type=hidden name=codalu38 value='.$calu.'><input name=corre38 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 39: echo '<input type=hidden name=codalu39 value='.$calu.'><input name=corre39 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 40: echo '<input type=hidden name=codalu40 value='.$calu.'><input name=corre40 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 41: echo '<input type=hidden name=codalu41 value='.$calu.'><input name=corre41 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 42: echo '<input type=hidden name=codalu42 value='.$calu.'><input name=corre42 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 43: echo '<input type=hidden name=codalu43 value='.$calu.'><input name=corre43 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 44: echo '<input type=hidden name=codalu44 value='.$calu.'><input name=corre44 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 45: echo '<input type=hidden name=codalu45 value='.$calu.'><input name=corre45 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 46: echo '<input type=hidden name=codalu46 value='.$calu.'><input name=corre46 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 47: echo '<input type=hidden name=codalu47 value='.$calu.'><input name=corre47 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 48: echo '<input type=hidden name=codalu48 value='.$calu.'><input name=corre48 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 49: echo '<input type=hidden name=codalu49 value='.$calu.'><input name=corre49 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 50: echo '<input type=hidden name=codalu50 value='.$calu.'><input name=corre50 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 51: echo '<input type=hidden name=codalu51 value='.$calu.'><input name=corre51 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 52: echo '<input type=hidden name=codalu52 value='.$calu.'><input name=corre52 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 53: echo '<input type=hidden name=codalu53 value='.$calu.'><input name=corre53 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 54: echo '<input type=hidden name=codalu54 value='.$calu.'><input name=corre54 value ='.$corr.' type=text size="2" maxlength="2">'; break;
					case 55: echo '<input type=hidden name=codalu55 value='.$calu.'><input name=corre55 value ='.$corr.' type=text size="2" maxlength="2">'; break;
                  }
				  ++$co;
                 echo '</td>';
                 echo '<td><div align="center">';
                 echo '<font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                 echo $matr;
                 //echo '&nbsp;';
                 echo '</td>';
                 echo '<td>';
                 echo '<font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                 echo $nomalu; 
                 echo '</td>';
                 echo '<td><div align="center">';
                 echo '<font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                 echo $rut; 
                 //echo $calu; 
                 echo '</td>';
                 echo '<td><div align="center">';
                 echo '<font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                 echo cambia_normal($ralu["fecing_al"]);
                 echo '</td>';
                 echo '<td><div align="center">';
                 echo '<font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				 if (substr($ralu["fecret_al"],5,2)==0) echo '&nbsp;';
				 else	 echo cambia_normal($ralu["fecret_al"]);
                 echo '</td>';

                 echo '</tr>';

           }
           echo '</table>';
		   echo '<input type="hidden" name="co" value='.$co.'> ';
		   echo '<input type="hidden" name="cte" value='.$cte.'> ';
		   echo '<input type="hidden" name="cnc" value='.$cnc.'> ';
		   echo '<input type="hidden" name="cle" value='.$cle.'> ';

		   echo '<br>';
		   echo '<input type="Submit" class="marquesina" value="Grabar">&nbsp;&nbsp;&nbsp;<input type="button" class="marquesina" value="Salir" Onclick="cerrar()">';
		   echo '</form>';

		} 
	    ?>
        </font></div></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="center"> </div></td>
  </tr>
</table>

 
<p>&nbsp; </p>
