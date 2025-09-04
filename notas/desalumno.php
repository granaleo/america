<?php session_start();   
include('sqlconect.php');include('fecha.php');


$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$fecse1=cambia_normal($row["fecsem2"]);
$fecse2=cambia_normal($row["fecsem3"]);
$fecse3='30/12/2006';

$fecin1=cambia_normal($row["fecin1"]);
$fecin2=cambia_normal($row["fecin2"]);
$fecin3=cambia_normal($row["fecin3"]);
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

function cerrar(){
<? if ($prf) echo 'window.close()';
else echo 'location.href = "base.htm";';
?>
}
function enviar(){
location.href = "base.htm";
}

function comprueba(nume){ 
 nrovalido="";	
 if (nume == '' || nume == ' ') { nrovalido="1" 
 } else {
 		 nume=nume.toUpperCase();
		 if (nume=="A" || nume=="B" || nume=="C" || nume=="D" ) nrovalido="1"; 
 }
 return (nrovalido)
} 
function ver111(){
   nrovalido=comprueba(document.desa.c111.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c111.select();
         document.desa.c111.focus();  
   } 
}
function ver112(){
   nrovalido=comprueba(document.desa.c112.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c112.select();
         document.desa.c112.focus();  
   } 
}
function ver113(){
   nrovalido=comprueba(document.desa.c113.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c113.select();
         document.desa.c113.focus();  
   } 
}
function ver114(){
   nrovalido=comprueba(document.desa.c114.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c114.select();
         document.desa.c114.focus();  
   } 
}
function ver115(){
   nrovalido=comprueba(document.desa.c115.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c115.select();
         document.desa.c115.focus();  
   } 
}
function ver116(){
   nrovalido=comprueba(document.desa.c116.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c116.select();
         document.desa.c116.focus();  
   } 
}
function ver211(){
   nrovalido=comprueba(document.desa.c211.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c211.select();
         document.desa.c211.focus();  
   } 
}
function ver212(){
   nrovalido=comprueba(document.desa.c212.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c212.select();
         document.desa.c212.focus();  
   } 
}
function ver213(){
   nrovalido=comprueba(document.desa.c213.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c213.select();
         document.desa.c213.focus();  
   } 
}
function ver214(){
   nrovalido=comprueba(document.desa.c214.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c214.select();
         document.desa.c214.focus();  
   } 
}
function ver215(){
   nrovalido=comprueba(document.desa.c215.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (S) (F) (P) (O) (N)");
         document.desa.c215.select();
         document.desa.c215.focus();  
   } 
}
function ver216(){
   nrovalido=comprueba(document.desa.c216.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c216.select();
         document.desa.c216.focus();  
   } 
}
/////////////2do trimestre
function ver121(){
   nrovalido=comprueba(document.desa.c121.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c121.select();
         document.desa.c121.focus();  
   } 
}
function ver122(){
   nrovalido=comprueba(document.desa.c122.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c122.select();
         document.desa.c122.focus();  
   } 
}
function ver123(){
   nrovalido=comprueba(document.desa.c123.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c123.select();
         document.desa.c123.focus();  
   } 
}
function ver124(){
   nrovalido=comprueba(document.desa.c124.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c124.select();
         document.desa.c124.focus();  
   } 
}
function ver125(){
   nrovalido=comprueba(document.desa.c125.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c125.select();
         document.desa.c125.focus();  
   } 
}
function ver126(){
   nrovalido=comprueba(document.desa.c126.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c126.select();
         document.desa.c126.focus();  
   } 
}
function ver221(){
   nrovalido=comprueba(document.desa.c221.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c221.select();
         document.desa.c221.focus();  
   } 
}
function ver222(){
   nrovalido=comprueba(document.desa.c222.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c222.select();
         document.desa.c222.focus();  
   } 
}
function ver223(){
   nrovalido=comprueba(document.desa.c223.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c223.select();
         document.desa.c223.focus();  
   } 
}
function ver224(){
   nrovalido=comprueba(document.desa.c224.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c224.select();
         document.desa.c224.focus();  
   } 
}
function ver225(){
   nrovalido=comprueba(document.desa.c225.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (S) (F) (P) (O) (N)");
         document.desa.c225.select();
         document.desa.c225.focus();  
   } 
}
function ver226(){
   nrovalido=comprueba(document.desa.c226.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c226.select();
         document.desa.c226.focus();  
   } 
}
/////////////3er trimestre
function ver131(){
   nrovalido=comprueba(document.desa.c131.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c131.select();
         document.desa.c131.focus();  
   } 
}
function ver132(){
   nrovalido=comprueba(document.desa.c132.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c132.select();
         document.desa.c132.focus();  
   } 
}
function ver133(){
   nrovalido=comprueba(document.desa.c133.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c133.select();
         document.desa.c133.focus();  
   } 
}
function ver134(){
   nrovalido=comprueba(document.desa.c134.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c134.select();
         document.desa.c134.focus();  
   } 
}
function ver135(){
   nrovalido=comprueba(document.desa.c135.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c135.select();
         document.desa.c135.focus();  
   } 
}
function ver136(){
   nrovalido=comprueba(document.desa.c136.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c136.select();
         document.desa.c136.focus();  
   } 
}
function ver231(){
   nrovalido=comprueba(document.desa.c231.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c231.select();
         document.desa.c231.focus();  
   } 
}
function ver232(){
   nrovalido=comprueba(document.desa.c232.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c232.select();
         document.desa.c232.focus();  
   } 
}
function ver233(){
   nrovalido=comprueba(document.desa.c233.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c233.select();
         document.desa.c233.focus();  
   } 
}
function ver234(){
   nrovalido=comprueba(document.desa.c234.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c234.select();
         document.desa.c234.focus();  
   } 
}
function ver235(){
   nrovalido=comprueba(document.desa.c235.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (S) (F) (P) (O) (N)");
         document.desa.c235.select();
         document.desa.c235.focus();  
   } 
}
function ver236(){
   nrovalido=comprueba(document.desa.c236.value)
   if (!nrovalido){ 
		 alert ("El Concepto debe ser (A) (B) (C) (D)");
         document.desa.c236.select();
         document.desa.c236.focus();  
   } 
}

</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Editar Desarrollo Personal y Social</h2>
<table width="100%"  border="0">
  <tr> 
    <td width="100%"><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> <strong>
        <form name="form1" method="post" action="">
          <?php		echo $semestre.'º Trimestre';  ?>
          <br>
          <select onChange="MM_jumpMenu(this,0)" name=sel1>
            <?php
			  if ($prf) $sSQL="Select * From cursos WHERE prjecu_c='$prf'";
			  else $sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
			
		      $result=mysql_db_query($base,$sSQL);
              echo '<option value=desalumno.php?prf='.$prf.'&cte=0&cnc=0&cle=0>  Seleccione el curso</option>';
              while ($rcur=mysql_fetch_array($result)) {
			     
	             echo '<option value=desalumno.php?cte='.$rcur["coden_c"].'&cnc='.$rcur["nrocur_c"].'&cle='.$rcur["letcur_c"].'&prf='.$prf ?>
            <?php  if ($cte==$rcur["coden_c"]&&$cnc==$rcur["nrocur_c"]&&$cle==$rcur["letcur_c"]) {echo "SELECTED";} echo'> '.$rcur["nom_c"].'</option>';
		      }
			?>
          </select>
        </form>
      </strong></div></td>
  </tr>
  <tr> 
    <td><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php  
	  if ($cte>0) {
  	  	  $sSQL="Select * From cursos WHERE coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
		  $result=mysql_db_query($base,$sSQL);
          $rcur=mysql_fetch_array($result);
          $curs=$rcur["coden_c"].'-'.$rcur["nrocur_c"].$rcur["letcur_c"];

          echo '<form  name="prueba">';	  
		  $sqlss="SELECT * FROM alumnos where codcur_al='$curs' ORDER BY nrolis_al";
		  $resss=mysql_db_query($base,$sqlss);
		  echo '<select onChange="MM_jumpMenu(this,0)" name=sel2>';
          echo '<option value=desalumno.php?cte=0&cnc=0&cle=0>  Seleccione el alumno</option>';

          while ($ralu=mysql_fetch_array($resss)) {
                 $calu=$ralu["iden_al"];
                 $matr=$ralu["matr_al"];
				 $nomalu=$ralu["apell_al"].' '.$ralu["apmat_al"].', '.$ralu["nomb_al"];
	             echo '<option value=desalumno.php?cte='.$cte.'&cnc='.$cnc.'&cle='.$cle.'&prf='.$prf.'&alu='.$calu ?>
        <?php  if ($alu==$calu) {echo "SELECTED";} echo'> '.$nomalu.'</option>';

           }
           echo '</select>';
		   echo '</form>';

		} 
	    ?>
        </font></div></td>
  </tr>
  <tr> 
    <td><div align="center"> 
<?php
if ($cte>0 && $alu!=0){ 

	$sda="Select * From desacur WHERE codens_dc='$cte' AND nrocur_dc='$cnc' AND letcur_dc='$cle'";
	$resda=mysql_db_query($base,$sda);
    $rda=mysql_fetch_array($resda);
    $cd=$rda["coddes_dc"];
		  
  	$sdalu="Select * From desalum WHERE codalu_da='$alu' AND semes_da='1'";
	$resdalu=mysql_db_query($base,$sdalu);
    $ralu=mysql_fetch_array($resdalu);
	if ($semestre==1) {
		if ($ralu) $reg="S"; else $reg="N";
	}
    $c111=$ralu["campo11_da"];  
	$c112=$ralu["campo12_da"]; 
	$c113=$ralu["campo13_da"];
	$c114=$ralu["campo14_da"]; 
	$c115=$ralu["campo15_da"];
	$c116=$ralu["campo16_da"];
	
    $c211=$ralu["campo21_da"];  
	$c212=$ralu["campo22_da"]; 
	$c213=$ralu["campo23_da"]; 
	$c214=$ralu["campo24_da"];
    $c215=$ralu["campo25_da"];  
	$c216=$ralu["campo26_da"];

  	$sdalu="Select * From desalum WHERE codalu_da='$alu' AND semes_da='2'";
	$resdalu=mysql_db_query($base,$sdalu);
    $ralu=mysql_fetch_array($resdalu);
	if ($semestre==2) {
		if ($ralu) $reg="S"; else $reg="N";
	}
    $c121=$ralu["campo11_da"];  
	$c122=$ralu["campo12_da"]; 
	$c123=$ralu["campo13_da"]; 
	$c124=$ralu["campo14_da"]; 
	$c125=$ralu["campo15_da"];  
	$c126=$ralu["campo16_da"];
	
    $c221=$ralu["campo21_da"];  
	$c222=$ralu["campo22_da"]; 
	$c223=$ralu["campo23_da"]; 
	$c224=$ralu["campo24_da"];
    $c225=$ralu["campo25_da"];  
	$c226=$ralu["campo26_da"];

  	$sdalu="Select * From desalum WHERE codalu_da='$alu' AND semes_da='3'";
	$resdalu=mysql_db_query($base,$sdalu);
    $ralu=mysql_fetch_array($resdalu);
	if ($semestre==3) {
		if ($ralu) $reg="S"; else $reg="N";
	}
    $c131=$ralu["campo11_da"];  
	$c132=$ralu["campo12_da"]; 
	$c133=$ralu["campo13_da"]; 
	$c134=$ralu["campo14_da"]; 
	$c135=$ralu["campo15_da"];  
	$c136=$ralu["campo16_da"];
	
    $c231=$ralu["campo21_da"];  
	$c232=$ralu["campo22_da"]; 
	$c233=$ralu["campo23_da"]; 
	$c234=$ralu["campo24_da"];
    $c235=$ralu["campo25_da"];  
	$c236=$ralu["campo26_da"];

  	$sda="Select * From desasoci WHERE cod_ds='$cd'";
	$resda=mysql_db_query($base,$sda);
    $rda=mysql_fetch_array($resda);
		  
	echo '<form  action="gradealum.php" name="desa">';	  
	echo '<table width="98%"  align="center"border="1">';
	echo '<tr><td rowspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;<strong>'.$rda["area1_ds"].'</strong>';
	echo '<td colspan="2" width="20%" align="center"class="letra4">1º Trimestre';
	echo '<td colspan="2" width="20%" align="center"class="letra4">2º Trimestre';
	echo '<td colspan="2" width="20%" align="center"class="letra4">3º Trimestre';
	echo '<tr>';
	echo '<td width="10%" align="center"class="letra5">'.$fecin1;
	echo '<td width="10%" align="center"class="letra5">'.$fecse1;
	echo '<td width="10%" align="center"class="letra5">'.$fecin2;
	echo '<td width="10%" align="center"class="letra5">'.$fecse2;
	echo '<td width="10%" align="center"class="letra5">'.$fecin3;
	echo '<td width="10%" align="center"class="letra5">'.$fecse3;
	
	echo '<tr><td ><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;a) '.$rda["campo11_ds"];				
	echo '<td width="10%" align="center">';
	if($semestre==1) echo'<input name="c111" value="'.$c111.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver111()" >'; else echo '&nbsp;'.$c111;
	echo '<td width="10%" align="center">';
	if($semestre==1) echo'<input name="c211" value="'.$c211.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver211()" >'; else echo '&nbsp;'.$c211;
	echo '<td width="10%" align="center">';
	if($semestre==2) echo'<input name="c121" value="'.$c121.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver121()" >'; else echo '&nbsp;'.$c121;
	echo '<td width="10%" align="center">';
	if($semestre==2) echo'<input name="c221" value="'.$c221.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver221()" >'; else echo '&nbsp;'.$c221;
	echo '<td width="10%" align="center">';
	if($semestre==3) echo'<input name="c131" value="'.$c131.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver131()" >'; else echo '&nbsp;'.$c131;
	echo '<td width="10%" align="center">';
	if($semestre==3) echo'<input name="c231" value="'.$c231.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver231()" >'; else echo '&nbsp;'.$c231;
	
	echo '<tr><td ><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;b) '.$rda["campo12_ds"];				
	echo '<td width="10%" align="center">';
	if($semestre==1) echo'<input name="c112" value="'.$c112.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver112()" >'; else echo '&nbsp;'.$c112;
	echo '<td width="10%" align="center">';
	if($semestre==1) echo'<input name="c212" value="'.$c212.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver212()" >'; else echo '&nbsp;'.$c212;
	echo '<td width="10%" align="center">';
	if($semestre==2) echo'<input name="c122" value="'.$c122.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver122()" >'; else echo '&nbsp;'.$c122;
	echo '<td width="10%" align="center">';
	if($semestre==2) echo'<input name="c222" value="'.$c222.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver222()" >'; else echo '&nbsp;'.$c222;
	echo '<td width="10%" align="center">';
	if($semestre==3) echo'<input name="c132" value="'.$c132.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver132()" >'; else echo '&nbsp;'.$c132;
	echo '<td width="10%" align="center">';
	if($semestre==3) echo'<input name="c232" value="'.$c232.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver232()" >'; else echo '&nbsp;'.$c232;
	
	echo '<tr><td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;c) '.$rda["campo13_ds"];				
	echo '<td width="10%"><div align="center">';
	if($semestre==1) echo'<input name="c113" value="'.$c113.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver113()" >'; else echo '&nbsp;'.$c113;
	echo '<td width="10%"><div align="center">';
	if($semestre==1) echo'<input name="c213" value="'.$c213.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver213()" >'; else echo '&nbsp;'.$c213;
	echo '<td width="10%"><div align="center">';
	if($semestre==2) echo'<input name="c123" value="'.$c123.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver123()" >'; else echo '&nbsp;'.$c123;
	echo '<td width="10%"><div align="center">';
	if($semestre==2) echo'<input name="c223" value="'.$c223.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver223()" >'; else echo '&nbsp;'.$c223;
	echo '<td width="10%"><div align="center">';
	if($semestre==3) echo'<input name="c133" value="'.$c133.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver133()" >'; else echo '&nbsp;'.$c133;
	echo '<td width="10%"><div align="center">';
	if($semestre==3) echo'<input name="c233" value="'.$c233.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver233()" >'; else echo '&nbsp;'.$c233;

	echo '<tr><td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;d) '.$rda["campo14_ds"];				
	echo '<td width="10%"><div align="center">';
	if($semestre==1) echo'<input name="c114" value="'.$c114.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver114()" >'; else echo '&nbsp;'.$c114;
	echo '<td width="10%"><div align="center">';
	if($semestre==1) echo'<input name="c214" value="'.$c214.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver214()" >'; else echo '&nbsp;'.$c214;
	echo '<td width="10%"><div align="center">';
	if($semestre==2) echo'<input name="c124" value="'.$c124.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver124()" >'; else echo '&nbsp;'.$c124;
	echo '<td width="10%"><div align="center">';
	if($semestre==2) echo'<input name="c224" value="'.$c224.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver224()" >'; else echo '&nbsp;'.$c224;
	echo '<td width="10%"><div align="center">';
	if($semestre==3) echo'<input name="c134" value="'.$c134.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver134()" >'; else echo '&nbsp;'.$c134;
	echo '<td width="10%"><div align="center">';
	if($semestre==3) echo'<input name="c234" value="'.$c234.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver234()" >'; else echo '&nbsp;'.$c234;

	echo '<tr><td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;e) '.$rda["campo15_ds"];				
	echo '<td width="10%"><div align="center">';
	if($semestre==1) echo'<input name="c115" value="'.$c115.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver115()" >'; else echo '&nbsp;'.$c115;
	echo '<td width="10%"><div align="center">';
	if($semestre==1) echo'<input name="c215" value="'.$c215.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver215()" >'; else echo '&nbsp;'.$c215;
	echo '<td width="10%"><div align="center">';
	if($semestre==2) echo'<input name="c125" value="'.$c125.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver125()" >'; else echo '&nbsp;'.$c125;
	echo '<td width="10%"><div align="center">';
	if($semestre==2) echo'<input name="c225" value="'.$c225.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver225()" >'; else echo '&nbsp;'.$c225;
	echo '<td width="10%"><div align="center">';
	if($semestre==3) echo'<input name="c135" value="'.$c135.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver135()" >'; else echo '&nbsp;'.$c135;
	echo '<td width="10%"><div align="center">';
	if($semestre==3) echo'<input name="c235" value="'.$c235.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver235()" >'; else echo '&nbsp;'.$c235;

   echo '<tr><td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;f) '.$rda["campo16_ds"];				
	echo '<td width="10%"><div align="center">';
	if($semestre==1) echo'<input name="c116" value="'.$c116.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver116()" >'; else echo '&nbsp;'.$c116;
	echo '<td width="10%"><div align="center">';
	if($semestre==1) echo'<input name="c216" value="'.$c216.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver216()" >'; else echo '&nbsp;'.$c216;
	echo '<td width="10%"><div align="center">';
	if($semestre==2) echo'<input name="c126" value="'.$c126.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver126()" >'; else echo '&nbsp;'.$c126;
	echo '<td width="10%"><div align="center">';
	if($semestre==2) echo'<input name="c226" value="'.$c226.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver226()" >'; else echo '&nbsp;'.$c226;
	echo '<td width="10%"><div align="center">';
	if($semestre==3) echo'<input name="c136" value="'.$c136.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver136()" >'; else echo '&nbsp;'.$c136;
	echo '<td width="10%"><div align="center">';
	if($semestre==3) echo'<input name="c236" value="'.$c236.'" class="celdastabla3" type="text" size="1" maxlength="1" onBlur="ver236()" >'; else echo '&nbsp;'.$c236;

	echo '</table>';
	echo '<input type="hidden" name="cte" value='.$cte.'> ';
	echo '<input type="hidden" name="cnc" value='.$cnc.'> ';
	echo '<input type="hidden" name="cle" value='.$cle.'> ';
	echo '<input type="hidden" name="reg" value='.$reg.'> ';
	echo '<input type="hidden" name="alu" value='.$alu.'> ';
	echo '<input type="hidden" name="prf" value='.$prf.'> ';
			  
	echo '<br><input type="Submit" class="marquesina" value="Grabar">&nbsp;&nbsp;&nbsp;<input type="button" class="marquesina" value="Salir" Onclick="cerrar()">';
	echo '</form>';
}
	
	?>
      </div></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="letra1">&nbsp;</td>
  </tr>
</table>

 
<p>&nbsp; </p>
