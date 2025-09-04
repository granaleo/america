<?php session_start(); 
if (!session_is_registered('usu')) { 
   $host = $_SERVER["SERVER_NAME"]; 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="http://'.$host.'"';
   echo '</script>';
} 
	  	      include('sqlconect.php');include('fecha.php');

$ssql = "SELECT * FROM cursos WHERE prjecu_c='$prf'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$nmc=$row["nom_c"];
if ($prf) {
	$cte=$row["coden_c"];
	$cnc=$row["nrocur_c"];
	$cle=$row["letcur_c"];
}

?>

<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
<!--
function MM_jumpMenu(selObj,restore){ //v3.0
  eval("location='"+selObj.options[selObj.selectedIndex].value+"'");
  //eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
function valda(fam,alu,ema,pri){ 
	var thisfam = document.getElementById(fam);
	if (thisfam.disabled) 	thisfam.disabled=false;
	else thisfam.disabled=true;

	var thisalu = document.getElementById(alu);
	if (thisalu.disabled) 	thisalu.disabled=false;
	else thisalu.disabled=true;

	var thisema = document.getElementById(ema);
	if (thisema.disabled) 	thisema.disabled=false;
	else thisema.disabled=true;

	var thispri = document.getElementById(pri);
	if (thispri.disabled) 	thispri.disabled=false;
	else thispri.disabled=true;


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

<h2>&nbsp;&nbsp; Envio de Noticias/Eventos </h2>
<table width="100%" height="112"  border="0">
  <tr> 
    <td align="center"><select onChange="MM_jumpMenu(this,0)" name=sel1>
            <?
			$fec2=date("d").'/'.date("m").'/'.date("Y"); 

	          $co=1;		

			  $sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
		      $result=mysql_db_query($base,$sSQL);
              echo '<option value=envionoti.php>  Seleccione el curso</option>';
              while ($rcur=mysql_fetch_array($result)) {
			     
	             echo '<option value=envionoti.php?cte='.$rcur["coden_c"].'&cnc='.$rcur["nrocur_c"].'&cle='.$rcur["letcur_c"];
				  if ($cte==$rcur["coden_c"]&&$cnc==$rcur["nrocur_c"]&&$cle==$rcur["letcur_c"]) {echo " SELECTED ";} 
				  echo' > '.$rcur["nom_c"].'</option>';
		      }


?>
      </select></td>
  </tr>
  <tr>
    <td align="center">
      <?
	  	if ($cte) {
	  		echo '<select onChange="MM_jumpMenu(this,0)" name=select>';
			$fec2=date("d").'/'.date("m").'/'.date("Y"); 

	          $co=1;		

			  $sSQL="Select * From noticias Where ema='1' Order By corr DESC ";
		      $result=mysql_db_query($base,$sSQL);
              echo '<option value=envionoti.php>  Seleccione Noticia / Evento   </option>';
              while ($rcur=mysql_fetch_array($result)) {
			     
	             echo '<option value=envionoti.php?not='.$rcur["corr"].'&cte='.$cte.'&cnc='.$cnc.'&cle='.$cle;
				  if ($not==$rcur["corr"]) {echo " SELECTED ";} 
				  echo' > '.$rcur["tit"].'</option>';
		      }

		echo '</select>';
	}
?>
    </td>
  </tr>
  <tr> 
    <td align="center" class="letra7"> 
        
        <?php  
	  if ($not) {
          echo '<form action="impnoticia.php" name="prueba" target="_blank">';
		  
	  	  $sSQL="Select * From cursos WHERE coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
		  $result=mysql_db_query($base,$sSQL);
          $rcur=mysql_fetch_array($result);
          echo '<strong>'; echo $rcur["nom_c"];
          $curs=$rcur["coden_c"].'-'.$rcur["nrocur_c"].$rcur["letcur_c"];
		  $sqlss="SELECT * FROM alumnos where codcur_al='$curs' ORDER BY nrolis_al, apell_al, apmat_al, nomb_al";
		  $resss=mysql_db_query($base,$sqlss);
          echo '<table width="90%" border="1" cellspacing="0"> <tr> <td valign="middle"><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><strong>Activar';
          // echo '<a href="#"><img src="images/abajo.gif" alt="Presione aqui para marcas todos" border="0" onClick="todo('.$co.')"></a> ';
          echo '</td><td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Familia'; 
          echo '</td><td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Alumno'; 
          echo '</td><td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'email'; 
          echo '</td><td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Print'; 
          echo '</td><td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Enviar <br>Fecha'; 
          echo '</td><td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'email'; 
          echo '</td><td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Usuario'; 
          echo '</td><td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Nombre del Alumnos'; 
          echo '</td><td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Total <br>Hnos.'; 
          echo '</td></tr>'; $co=1;
          while ($ralu=mysql_fetch_array($resss)) {
                 $calu=$ralu["iden_al"];
				 $nomalu=$ralu["apell_al"].' '.$ralu["apmat_al"].', '.$ralu["nomb_al"];
				 $corr=$ralu["nrolis_al"];
				 $rutapo=$ralu["rutapo_al"]; $fd=$hd=$codu='';
			     if ($rutapo && $rutapo!=0) {
			  	   $uSQL="Select * From usuarios WHERE rutusu='$rutapo'";
				   $resu=mysql_db_query($base,$uSQL);
	        	   $ru=mysql_fetch_array($resu);
				   $codu=$ru["iden"];
				   $emai=$ru["mailaca"];

			  	   $neSQL="Select * From notienvio WHERE apo='$codu' AND noti='$not'";
				   $resne=mysql_db_query($base,$neSQL);
	        	   $rne=mysql_fetch_array($resne);
				   
				   $fne=cambia_normal($rne["fecha"]);
				   $hne=$rne["hora"];
				   $fam=$rne["familia"];
				   $alu=$rne["alumno"];
				   $ema=$rne["email"];
				   $pri=$rne["print"];
				   $web=$rne["web"];
				 }
				 if ($corr==0) {$corr=$co;}
                 echo '<tr>';
                 echo '<td><div align="center">';
				 if ($rutapo!=0) {
					 echo '<input type=hidden name=codalu'.$co.'  value='.$calu.'>
					 	   <input type=hidden name=codapo'.$co.'  value='.$codu.'>
					      <input name=che'.$co.' class="radio" onclick="valda('."'fami".$co."','alum".$co."','emai".$co."','prin".$co."'".')" type="checkbox" ';
						  if ($rne) echo ' checked '; 
						  echo 'value="1">';
				  } else echo '&nbsp;';
                 echo '</td>';
                 echo '<td><div align="center">';
				 if ($codu) {
					 echo '<input name=fami'.$co; if (!$rne) echo ' disabled ';  if ($fam) echo ' checked ';  
					 echo ' class="radio" type="checkbox" value="1">';
				  } else echo '&nbsp;';
                 echo '</td>';
                 echo '<td><div align="center">';
				 if ($codu) {
					 echo '<input name=alum'.$co; if (!$rne) echo ' disabled '; if ($alu) echo ' checked ';  
					  echo ' class="radio" type="checkbox" value="1">';
				  } else echo '&nbsp;';
                 echo '</td>';
                 echo '<td><div align="center">';
				 if ($codu) {
			    	 echo '<input name=emai'.$co; if (!$rne) echo ' disabled ';  if ($ema) echo ' checked ';  
					 echo ' class="radio" type="checkbox" value="1">';
				  } else echo '&nbsp;';
                 echo '</td>';
                 echo '<td><div align="center">';
				 if ($rutapo!=0) {
					 echo '<input name=prin'.$co; if (!$rne) echo ' disabled ';  if ($pri) echo ' checked ';  
					 echo ' class="radio" type="checkbox" value="1">';
				  } else echo '&nbsp;';
                 echo '</td>';
                 echo '<td><div align="center">';
                 echo '<font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;';
				 if ($rne)  {  echo $fne.'<br>'.$hne;
				 } else echo '&nbsp;';
                 echo '</td>';
                 echo '<td><div align="center">';
                 echo '<font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;';
                 echo $emai;
                 echo '</td>';
                 echo '<td><div align="center">';
                 echo '<font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;';
                 echo $codu;
                 echo '</td>';
                 echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;';
                 echo $nomalu; 
				 $rus=0;
				 if ($rutapo!=0) {
			  	   $aSQL="Select * From alumnos WHERE rutapo_al='$rutapo'";
				   $resa=mysql_db_query($base,$aSQL);
	        	   $rus=mysql_num_rows($resa);
				  }
                 echo '</td>';
                 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                 echo $rus; 
				 
                 echo '</td>';
                 echo '</tr>';
				  ++$co;

           }
           echo '</table>';
		   echo '<input type="hidden" name="co"  value='.$co.'> ';
		   echo '<input type="hidden" name="cte" value='.$cte.'> ';
		   echo '<input type="hidden" name="cgr" value='.$cnc.'> ';
		   echo '<input type="hidden" name="cle" value='.$cle.'> ';
		   echo '<input type="hidden" name="not" value='.$not.'> ';

		   echo '<br>';
		   echo '<div align="center"><input type="Submit" class="marquesina" name="grabar" value=" Generar ">';
		   echo '</form>';

		} 
	    ?>        </td>
  </tr>
  <tr> 
    <td>&nbsp; </td>
  </tr>
  <tr> 
    <td>&nbsp; </td>
  </tr>
</table>

 
<p>&nbsp; </p>
