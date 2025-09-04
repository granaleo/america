<?php session_start(); 
if (!session_is_registered('usu')) { 
   $host = $_SERVER["SERVER_NAME"]; 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="http://'.$host.'"';
   echo '</script>';
} 
?>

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

function todo(fin) {
for (a=1;a<fin;a++) {
  switch (a) {
    case 1: document.prueba.che1.click(); break;
    case 2: document.prueba.che2.click(); break;
    case 3: document.prueba.che3.click(); break;
    case 4: document.prueba.che4.click(); break;
    case 5: document.prueba.che5.click(); break;
    case 6: document.prueba.che6.click(); break;
    case 7: document.prueba.che7.click(); break;
    case 8: document.prueba.che8.click(); break;
    case 9: document.prueba.che9.click(); break;
    case 10: document.prueba.che10.click(); break;
    case 11: document.prueba.che11.click(); break;
    case 12: document.prueba.che12.click(); break;
    case 13: document.prueba.che13.click(); break;
    case 14: document.prueba.che14.click(); break;
    case 15: document.prueba.che15.click(); break;
    case 16: document.prueba.che16.click(); break;
    case 17: document.prueba.che17.click(); break;
    case 18: document.prueba.che18.click(); break;
    case 19: document.prueba.che19.click(); break;
    case 20: document.prueba.che20.click(); break;
    case 21: document.prueba.che21.click(); break;
    case 22: document.prueba.che22.click(); break;
    case 23: document.prueba.che23.click(); break;
    case 24: document.prueba.che24.click(); break;
    case 25: document.prueba.che25.click(); break;
    case 26: document.prueba.che26.click(); break;
    case 27: document.prueba.che27.click(); break; 
    case 28: document.prueba.che28.click(); break;
    case 29: document.prueba.che29.click(); break;
    case 30: document.prueba.che30.click(); break;
    case 31: document.prueba.che31.click(); break;
    case 32: document.prueba.che32.click(); break;
    case 33: document.prueba.che33.click(); break;
    case 34: document.prueba.che34.click(); break;
    case 35: document.prueba.che35.click(); break;
    case 36: document.prueba.che36.click(); break;
    case 37: document.prueba.che37.click(); break;
    case 38: document.prueba.che38.click(); break;
    case 39: document.prueba.che39.click(); break;
    case 40: document.prueba.che40.click(); break;
    case 41: document.prueba.che41.click(); break;
    case 42: document.prueba.che42.click(); break;
    case 43: document.prueba.che43.click(); break;
    case 44: document.prueba.che44.click(); break;
    case 45: document.prueba.che45.click(); break;
    case 46: document.prueba.che46.click(); break;
    case 47: document.prueba.che47.click(); break;
    case 48: document.prueba.che48.click(); break;
    case 49: document.prueba.che49.click(); break;
    case 50: document.prueba.che50.click(); break;
    case 51: document.prueba.che51.click(); break;
    case 52: document.prueba.che52.click(); break;
    case 53: document.prueba.che53.click(); break;
    case 54: document.prueba.che54.click(); break;
    case 55: document.prueba.che55.click(); break;
    case 56: document.prueba.che56.click(); break;
    case 57: document.prueba.che57.click(); break;
    case 58: document.prueba.che58.click(); break;
    case 59: document.prueba.che59.click(); break;
    case 60: document.prueba.che60.click(); break;
  }
} 

}
function nada(fin) {
 alert(fin)
}

</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Consulta Detalle de Notas x Subsector</h2>
<table width="100%"  border="0">
  <tr> 
    <td><form name="form1" method="post" action="">
        <div align="center"> 
          <select onChange="MM_jumpMenu('parent',this,0)" name=sel1>
            <?
	          $co=1;		
	  	      include('sqlconect.php');
$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nrs=$rowin["nrosem1"];
			  
$sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
$result=mysql_db_query($base,$sSQL);
echo '<option value=detnotsub.php?cte=0&cnc=0&cle=0>  Seleccione el curso</option>';
while ($rcur=mysql_fetch_array($result)) {
 	$cu=$rcur["coden_c"].'-'.$rcur["nrocur_c"].$rcur["letcur_c"];
	$sqlin = "SELECT * FROM prueba WHERE codcurp='$cu' AND codprop='$profe'"; 
	$resin=mysql_db_query($base,$sqlin);
	$rowin=mysql_fetch_array($resin); 
    if ($prf && $rowin || !$prf || $profe==$rcur["prjecu_c"]) {
        echo '<option value=detnotsub.php?cte='.$rcur["coden_c"].'&cnc='.$rcur["nrocur_c"].'&cle='.$rcur["letcur_c"].'&prf='.$prf;
        if ($cte==$rcur["coden_c"]&&$cnc==$rcur["nrocur_c"]&&$cle==$rcur["letcur_c"]) {echo " SELECTED ";} echo'> '.$rcur["nom_c"].'</option>';
	}
}


?>
          </select></font>
          </div>
      </form></td>
  </tr>
  <tr> 
    <td> <div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php  
	  if ($cte>0) {
          echo '<form action="impnotsu.php" name="prueba" target="_blank">';
	  
	  	  echo '<select  name="seme" id="seme">';
		  echo '<option value=1'; if ($semestre==1) echo ' SELECTED '; echo '>1er Trimestre</option>';
		  echo '<option value=2'; if ($semestre==2) echo ' SELECTED '; echo '>2do Trimestre</option>';
		  if ($nrs==3) {
			  echo '<option value=3'; if ($semestre==3) echo ' SELECTED '; echo '>3er Trimestre</option>';
		  }
		  echo '</select>';
		  echo '<br><br>';
	  	  $sSQL="Select * From cursos WHERE coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
		  $result=mysql_db_query($base,$sSQL);
          $rcur=mysql_fetch_array($result);
          echo '<strong>'; echo $rcur["nom_c"];
		  if ($profe==$rcur["prjecu_c"]) echo '<br>Profesor Jefe : '.$nombre;
          $curs=$rcur["coden_c"].'-'.$rcur["nrocur_c"].$rcur["letcur_c"];
		  if ($prf && $profe!=$rcur["prjecu_c"])  $sqlss="SELECT * FROM prueba where codcurp='$curs' AND codprop='$profe' ORDER BY nrosubs, codsubsp";
		  else   $sqlss="SELECT * FROM prueba where codcurp='$curs' ORDER BY nrosubs, codsubsp";
		  $resss=mysql_db_query($base,$sqlss);
          echo '<table width="60%" border="1" cellspacing="0"> <tr> <td valign="middle"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          // echo '<a href="#"><img src="images/abajo.gif" alt="Presione aqui para marcas todos" border="0" onClick="todo('.$co.')"></a> ';
          echo '</td><td><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Nro.';  
          echo '</td><td><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Descripción del Subsector'; 
          echo '</td></tr>';
          while ($ralu=mysql_fetch_array($resss)) {
                 $calu=$ralu["codsubsp"];
		  	     $ssub="Select * From subsectores WHERE codsubs='$calu'";
		  		 $resub=mysql_db_query($base,$ssub);
          		 $rsub=mysql_fetch_array($resub);				 
				 $nomalu=$rsub["nomsubs"];
				 $corr=$ralu["nrosubs"];
                 echo '<tr>';
                 echo '<td><div align="center">';
                 echo '<font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				 switch ($co) {
					case 1:  echo '<input type=hidden name=codalu1  value='.$calu.'><input name=che1 class="radio" type="checkbox" value="1">'; break;
					case 2:  echo '<input type=hidden name=codalu2  value='.$calu.'><input name=che2 class="radio" type="checkbox" value="1">'; break;
					case 3:  echo '<input type=hidden name=codalu3  value='.$calu.'><input name=che3 class="radio" type="checkbox" value="1">'; break;
					case 4:  echo '<input type=hidden name=codalu4  value='.$calu.'><input name=che4 class="radio" type="checkbox" value="1">'; break;
					case 5:  echo '<input type=hidden name=codalu5  value='.$calu.'><input name=che5 class="radio" type="checkbox" value="1">'; break;
					case 6:  echo '<input type=hidden name=codalu6  value='.$calu.'><input name=che6 class="radio" type="checkbox" value="1">'; break;
					case 7:  echo '<input type=hidden name=codalu7  value='.$calu.'><input name=che7 class="radio" type="checkbox" value="1">'; break;
					case 8:  echo '<input type=hidden name=codalu8  value='.$calu.'><input name=che8 class="radio" type="checkbox" value="1">'; break;
					case 9:  echo '<input type=hidden name=codalu9  value='.$calu.'><input name=che9 class="radio" type="checkbox" value="1">'; break;
					case 10: echo '<input type=hidden name=codalu10 value='.$calu.'><input name=che10 class="radio" type="checkbox" value="1">'; break;
					case 11: echo '<input type=hidden name=codalu11 value='.$calu.'><input name=che11 class="radio" type="checkbox" value="1">'; break;
					case 12: echo '<input type=hidden name=codalu12 value='.$calu.'><input name=che12 class="radio" type="checkbox" value="1">'; break;
					case 13: echo '<input type=hidden name=codalu13 value='.$calu.'><input name=che13 class="radio" type="checkbox" value="1">'; break;
					case 14: echo '<input type=hidden name=codalu14 value='.$calu.'><input name=che14 class="radio" type="checkbox" value="1">'; break;
					case 15: echo '<input type=hidden name=codalu15 value='.$calu.'><input name=che15 class="radio" type="checkbox" value="1">'; break;
					case 16: echo '<input type=hidden name=codalu16 value='.$calu.'><input name=che16 class="radio" type="checkbox" value="1">'; break;
					case 17: echo '<input type=hidden name=codalu17 value='.$calu.'><input name=che17 class="radio" type="checkbox" value="1">'; break;
					case 18: echo '<input type=hidden name=codalu18 value='.$calu.'><input name=che18 class="radio" type="checkbox" value="1">'; break;
					case 19: echo '<input type=hidden name=codalu19 value='.$calu.'><input name=che19 class="radio" type="checkbox" value="1">'; break;
					case 20: echo '<input type=hidden name=codalu20 value='.$calu.'><input name=che20 class="radio" type="checkbox" value="1">'; break;
					case 21: echo '<input type=hidden name=codalu21 value='.$calu.'><input name=che21 class="radio" type="checkbox" value="1">'; break;
					case 22: echo '<input type=hidden name=codalu22 value='.$calu.'><input name=che22 class="radio" type="checkbox" value="1">'; break;
					case 23: echo '<input type=hidden name=codalu23 value='.$calu.'><input name=che23 class="radio" type="checkbox" value="1">'; break;
					case 24: echo '<input type=hidden name=codalu24 value='.$calu.'><input name=che24 class="radio" type="checkbox" value="1">'; break;
					case 25: echo '<input type=hidden name=codalu25 value='.$calu.'><input name=che25 class="radio" type="checkbox" value="1">'; break;
					case 26: echo '<input type=hidden name=codalu26 value='.$calu.'><input name=che26 class="radio" type="checkbox" value="1">'; break;
					case 27: echo '<input type=hidden name=codalu27 value='.$calu.'><input name=che27 class="radio" type="checkbox" value="1">'; break;
					case 28: echo '<input type=hidden name=codalu28 value='.$calu.'><input name=che28 class="radio" type="checkbox" value="1">'; break;
					case 29: echo '<input type=hidden name=codalu29 value='.$calu.'><input name=che29 class="radio" type="checkbox" value="1">'; break;
					case 30: echo '<input type=hidden name=codalu30 value='.$calu.'><input name=che30 class="radio" type="checkbox" value="1">'; break;
                  }
				  ++$co;
                 echo '</td>';
                 echo '<td><div align="center">';
                 echo '<font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                 echo $corr;
                 echo '</td>';
                 echo '<td>';
                 echo '<font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                 echo $nomalu; 
                 echo '</td>';
                 echo '</tr>';

           }
           echo '</table>';
		   echo '<table width="70%" border="0" cellspacing="5"> <tr> <td valign="middle">';
           echo '<img src="images/abajo.gif" class="vinculo" onClick="todo('.$co.')" >';
		   echo '</td> </tr> </table>';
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
