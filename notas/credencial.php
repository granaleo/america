<?php 
	  	      include('sqlconect.php');

?>

<html>
<head>
<title>Credenciales COLEGIO MONTEMAR</title>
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

<h2>&nbsp;&nbsp; Datos de Credenciales Colegio</h2>
<table width="100%"  border="0">
  <tr> 
    <td><form name="form1" method="post" action="">
        <div align="center"> 
          <select onChange="MM_jumpMenu('parent',this,0)" name=sel1>
            <?
	          $co=1;		
$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nrs=$rowin["nrosem1"];
			  
			  $sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
		      $result=mysql_db_query($base,$sSQL);
              echo '<option value=0>  Seleccione el curso</option>';
              echo '<option value=credencial.php?cte=1'; if ($cte==1) echo ' selected '; echo'>  Profesores</option>';
              echo '<option value=credencial.php?cte=2'; if ($cte==2) echo ' selected '; echo'>  Administrativos</option>';
              while ($rcur=mysql_fetch_array($result)) {
			     
	             echo '<option value=credencial.php?cte='.$rcur["coden_c"].'&cnc='.$rcur["nrocur_c"].'&cle='.$rcur["letcur_c"] ?>
            <?php  if ($cte==$rcur["coden_c"]&&$cnc==$rcur["nrocur_c"]&&$cle==$rcur["letcur_c"]) {echo "SELECTED";} echo'> '.$rcur["nom_c"].'</option>';
		      }


?>
          </select></font>
        </div>
      </form></td>
  </tr>
  <tr> 
    <td align="center" >&nbsp;    <?php  
		//echo $cte;
	if ($cte==1 || $cte==2){
          echo '<form action="datacredencial.php" name="prueba" target="_blank">';
	  	   if ($cte==1) { echo 'TODOS LOS PROFESORES'; 
			  $sqlss="SELECT * FROM profesor where tipo='1' OR tipo='0' ORDER BY appat_pr, apmat_pr, nom_pr";
		   } else {echo 'TODOS LOS ADMINISTRATIVOS';
			  $sqlss="SELECT * FROM profesor where tipo='2' ORDER BY appat_pr, apmat_pr, nom_pr";
		   }
		  $resss=mysql_db_query($base,$sqlss);
          echo '<table width="70%" border="1" cellspacing="0"> <tr> <td valign="middle"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo '</td><td><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Nro.'; 
          echo '</td><td><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Nombre de los Profesores'; 
          echo '</td></tr>'; $co=1;
          while ($ralu=mysql_fetch_array($resss)) {
                 $calu=$ralu["cod_pr"];
				 $nomalu=$ralu["appat_pr"].' '.$ralu["apmat_pr"].', '.$ralu["nom_pr"];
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
					case 31: echo '<input type=hidden name=codalu31 value='.$calu.'><input name=che31 class="radio" type="checkbox" value="1">'; break;
					case 32: echo '<input type=hidden name=codalu32 value='.$calu.'><input name=che32 class="radio" type="checkbox" value="1">'; break;
					case 33: echo '<input type=hidden name=codalu33 value='.$calu.'><input name=che33 class="radio" type="checkbox" value="1">'; break;
					case 34: echo '<input type=hidden name=codalu34 value='.$calu.'><input name=che34 class="radio" type="checkbox" value="1">'; break;
					case 35: echo '<input type=hidden name=codalu35 value='.$calu.'><input name=che35 class="radio" type="checkbox" value="1">'; break;
					case 36: echo '<input type=hidden name=codalu36 value='.$calu.'><input name=che36 class="radio" type="checkbox" value="1">'; break;
					case 37: echo '<input type=hidden name=codalu37 value='.$calu.'><input name=che37 class="radio" type="checkbox" value="1">'; break;
					case 38: echo '<input type=hidden name=codalu38 value='.$calu.'><input name=che38 class="radio" type="checkbox" value="1">'; break;
					case 39: echo '<input type=hidden name=codalu39 value='.$calu.'><input name=che39 class="radio" type="checkbox" value="1">'; break;
					case 40: echo '<input type=hidden name=codalu40 value='.$calu.'><input name=che40 class="radio" type="checkbox" value="1">'; break;
					case 41: echo '<input type=hidden name=codalu41 value='.$calu.'><input name=che41 class="radio" type="checkbox" value="1">'; break;
					case 42: echo '<input type=hidden name=codalu42 value='.$calu.'><input name=che42 class="radio" type="checkbox" value="1">'; break;
					case 43: echo '<input type=hidden name=codalu43 value='.$calu.'><input name=che43 class="radio" type="checkbox" value="1">'; break;
					case 44: echo '<input type=hidden name=codalu44 value='.$calu.'><input name=che44 class="radio" type="checkbox" value="1">'; break;
					case 45: echo '<input type=hidden name=codalu45 value='.$calu.'><input name=che45 class="radio" type="checkbox" value="1">'; break;
					case 46: echo '<input type=hidden name=codalu46 value='.$calu.'><input name=che46 class="radio" type="checkbox" value="1">'; break;
					case 47: echo '<input type=hidden name=codalu47 value='.$calu.'><input name=che47 class="radio" type="checkbox" value="1">'; break;
					case 48: echo '<input type=hidden name=codalu48 value='.$calu.'><input name=che48 class="radio" type="checkbox" value="1">'; break;
					case 49: echo '<input type=hidden name=codalu49 value='.$calu.'><input name=che49 class="radio" type="checkbox" value="1">'; break;
					case 50: echo '<input type=hidden name=codalu50 value='.$calu.'><input name=che50 class="radio" type="checkbox" value="1">'; break;
					case 51: echo '<input type=hidden name=codalu51 value='.$calu.'><input name=che51 class="radio" type="checkbox" value="1">'; break;
					case 52: echo '<input type=hidden name=codalu52 value='.$calu.'><input name=che52 class="radio" type="checkbox" value="1">'; break;
					case 53: echo '<input type=hidden name=codalu53 value='.$calu.'><input name=che53 class="radio" type="checkbox" value="1">'; break;
					case 54: echo '<input type=hidden name=codalu54 value='.$calu.'><input name=che54 class="radio" type="checkbox" value="1">'; break;
					case 55: echo '<input type=hidden name=codalu55 value='.$calu.'><input name=che55 class="radio" type="checkbox" value="1">'; break;
                  }
                 echo '</td>';
                 echo '<td><div align="center">';
                 echo '<font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                 echo $co;
                 echo '</td>';
                 echo '<td>';
                 echo '<font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                 echo $nomalu; 
                 echo '</td>';
                 echo '</tr>';
				  ++$co;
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

	
	} elseif ($cte>0) {
          echo '<form action="datacredencial.php" name="prueba" target="_blank">';
	  
	  	  $sSQL="Select * From cursos WHERE coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
		  $result=mysql_db_query($base,$sSQL);
          $rcur=mysql_fetch_array($result);
          echo '<strong>'; echo $rcur["nom_c"];
          $curs=$rcur["coden_c"].'-'.$rcur["nrocur_c"].$rcur["letcur_c"];
		  $sqlss="SELECT * FROM alumnos where codcur_al='$curs' ORDER BY nrolis_al, apell_al, apmat_al, nomb_al";
		  $resss=mysql_db_query($base,$sqlss);
          echo '<table width="70%" border="1" cellspacing="0"> <tr> <td valign="middle"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          // echo '<a href="#"><img src="images/abajo.gif" alt="Presione aqui para marcas todos" border="0" onClick="todo('.$co.')"></a> ';
          echo '</td><td><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Nro.'; 
          echo '</td><td><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Nombre del Alumnos'; 
          echo '</td></tr>';
          while ($ralu=mysql_fetch_array($resss)) {
                 $calu=$ralu["iden_al"];
				 $nomalu=$ralu["apell_al"].' '.$ralu["apmat_al"].', '.$ralu["nomb_al"];
				 $corr=$ralu["nrolis_al"];
				 if ($corr==0) {$corr=$co;}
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
					case 31: echo '<input type=hidden name=codalu31 value='.$calu.'><input name=che31 class="radio" type="checkbox" value="1">'; break;
					case 32: echo '<input type=hidden name=codalu32 value='.$calu.'><input name=che32 class="radio" type="checkbox" value="1">'; break;
					case 33: echo '<input type=hidden name=codalu33 value='.$calu.'><input name=che33 class="radio" type="checkbox" value="1">'; break;
					case 34: echo '<input type=hidden name=codalu34 value='.$calu.'><input name=che34 class="radio" type="checkbox" value="1">'; break;
					case 35: echo '<input type=hidden name=codalu35 value='.$calu.'><input name=che35 class="radio" type="checkbox" value="1">'; break;
					case 36: echo '<input type=hidden name=codalu36 value='.$calu.'><input name=che36 class="radio" type="checkbox" value="1">'; break;
					case 37: echo '<input type=hidden name=codalu37 value='.$calu.'><input name=che37 class="radio" type="checkbox" value="1">'; break;
					case 38: echo '<input type=hidden name=codalu38 value='.$calu.'><input name=che38 class="radio" type="checkbox" value="1">'; break;
					case 39: echo '<input type=hidden name=codalu39 value='.$calu.'><input name=che39 class="radio" type="checkbox" value="1">'; break;
					case 40: echo '<input type=hidden name=codalu40 value='.$calu.'><input name=che40 class="radio" type="checkbox" value="1">'; break;
					case 41: echo '<input type=hidden name=codalu41 value='.$calu.'><input name=che41 class="radio" type="checkbox" value="1">'; break;
					case 42: echo '<input type=hidden name=codalu42 value='.$calu.'><input name=che42 class="radio" type="checkbox" value="1">'; break;
					case 43: echo '<input type=hidden name=codalu43 value='.$calu.'><input name=che43 class="radio" type="checkbox" value="1">'; break;
					case 44: echo '<input type=hidden name=codalu44 value='.$calu.'><input name=che44 class="radio" type="checkbox" value="1">'; break;
					case 45: echo '<input type=hidden name=codalu45 value='.$calu.'><input name=che45 class="radio" type="checkbox" value="1">'; break;
					case 46: echo '<input type=hidden name=codalu46 value='.$calu.'><input name=che46 class="radio" type="checkbox" value="1">'; break;
					case 47: echo '<input type=hidden name=codalu47 value='.$calu.'><input name=che47 class="radio" type="checkbox" value="1">'; break;
					case 48: echo '<input type=hidden name=codalu48 value='.$calu.'><input name=che48 class="radio" type="checkbox" value="1">'; break;
					case 49: echo '<input type=hidden name=codalu49 value='.$calu.'><input name=che49 class="radio" type="checkbox" value="1">'; break;
					case 50: echo '<input type=hidden name=codalu50 value='.$calu.'><input name=che50 class="radio" type="checkbox" value="1">'; break;
					case 51: echo '<input type=hidden name=codalu51 value='.$calu.'><input name=che51 class="radio" type="checkbox" value="1">'; break;
					case 52: echo '<input type=hidden name=codalu52 value='.$calu.'><input name=che52 class="radio" type="checkbox" value="1">'; break;
					case 53: echo '<input type=hidden name=codalu53 value='.$calu.'><input name=che53 class="radio" type="checkbox" value="1">'; break;
					case 54: echo '<input type=hidden name=codalu54 value='.$calu.'><input name=che54 class="radio" type="checkbox" value="1">'; break;
					case 55: echo '<input type=hidden name=codalu55 value='.$calu.'><input name=che55 class="radio" type="checkbox" value="1">'; break;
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
