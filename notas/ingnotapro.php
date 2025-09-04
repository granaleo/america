<?php session_start();   
if (!session_is_registered('usu')) { 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="index.php"';
   echo '</script>';
   echo '</head>';

} 
include('sqlconect.php');include('fecha.php');

?>
<html>
<head>
<title>Ingreso de Notas por Profesores</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script language="JavaScript" type="text/JavaScript">
function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval("location='"+selObj.options[selObj.selectedIndex].value+"'");
  //eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}


function cerrar(pto) {
  if (pto==0)    eval("location='base.htm'");
  else window.close();
}

</script>
<style type="text/css">
<!--
.Es5 {
	font-family: Verdana, Arial, sans-serif;
	font-size: 10px;
	color: #666666;
	background-color: #E0E0E0;
	border: 1px solid #333333;
}
.Es6 {
	font-family: Verdana, Arial, sans-serif;
	font-size: 10px;
	color: #FFFFFF;
	background-color: #999999;
	border: 1px solid #333333;
}
-->
</style>
</head>

<body>

<h2>&nbsp;&nbsp; Edici&oacute;n de Notas x Profesor</h2>
<table width="99%" border="0">
  <tr> 
    <td width="11%" height="39">&nbsp;</td>
    <td width="89%" valign="top"><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><?php print "Profesor <"; print $profe; print "> :  "; print $nombre ?></font></strong></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="left"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<?	if ($prs) echo ' Edicion de Examenes Anuales<br> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Semestre:';
	else echo 'Edicion del Libro de Notas del';
?>
	 </strong></font><strong><font color="#000066" size="3" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php switch($semestre) { 
        case 1: print ("1er Trimestre"); break;
        case 2: print ("2do Trimestre");break;
        case 3: print ("3er Trimestre");break;

	   }
	   
$ssql = "SELECT * FROM prusintesis WHERE codprsi='1'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$fecini=$row["feciniprsi"];
$fecfin=$row["fecfinprsi"];  
$fec=date("Y").'-'.date("m").'-'.date("d");$uno=1;$dos=2;

   if ($fec>$fecini  && $fec<$fecfin || $fec==$fecini || $fec==$fecfin) {
   	   echo '<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="ingnotapro.php?prs=1&cris=1" class="vinculo"> Habilitado proceso de Ingreso de Examenes (haga click aquí)</a>';
}	   
	   //echo $cte.'-'.$cnc.'-'.$cle.'-'.$subs;
	   ?>
        </font><font color="#336699" size="3" face="Verdana, Arial, Helvetica, sans-serif"></font></strong></div>
      <table width="99%" border="0">
        <tr> 
          <td height="26" align="center"> 
		  <FORM METHOD="POST" ACTION="ingnprofe.php" NAME="numeronota">
		  <input type="hidden" name="prs" value="<? echo $prs ?>">
		  <input type="hidden" name="cris" value="<? echo $cris ?>">
		  <input type="hidden" name="cte" value="<? echo $cte ?>">
		  <input type="hidden" name="cnc" value="<? echo $cnc ?>">
		  <input type="hidden" name="cle" value="<? echo $cle ?>">
		  <input type="hidden" name="subs" value="<? echo $subs ?>">
          <select onChange="MM_jumpMenu('parent',this,0)" name=codi>
	      <option value=ingnotapro.php>Seleccione el Subsector a ingresar</option>
            <?
//Conexion con la base
	if ($prs) 	$sqlpru="Select * From prueba WHERE codprop='$profe' AND prusint > 0 Order By codcurp, nrosubs, codsubsp";
	else   $sqlpru="Select * From prueba WHERE codprop='$profe' Order By codcurp, nrosubs, codsubsp";
	$respru=mysql_db_query($base,$sqlpru);
	while ($row=mysql_fetch_array($respru))
	{
	    $a=0;
		$q=$w=" ";
		do {
		   $q=substr($row["codcurp"],$a,1);
		   if ($q!="-"){
		      $w.=$q;
		      ++$a;
		   }
		} while ($q!="-");
		$tcte=ltrim($w); $gion=substr($row["codcurp"],$a,1); ++$a;$tcnc=ltrim(substr($row["codcurp"],$a,1)); ++$a;
		$tcle=ltrim(substr($row["codcurp"],$a,1));
		$sqlasi="Select * From cursos WHERE coden_c='".$tcte."' AND nrocur_c='".$tcnc."' and letcur_c='".$tcle."'";
		$resasi=mysql_db_query($base,$sqlasi);
		$rowasi=mysql_fetch_array($resasi);
	   	$nmc=$rowasi["nom_c"];
	
	   $codpro=$row['codprop'];
	   $coda=$row['codsubsp'];
	   $codb=$row['subseme'];
	   if ($prs) 	   $sqlasi="Select * From subsectores WHERE codsubs='$codb'";
	   else  $sqlasi="Select * From subsectores WHERE codsubs='$coda'";
	   $resasi=mysql_db_query($base,$sqlasi);
	   $rowasi=mysql_fetch_array($resasi);
	   $nomasi=$rowasi["nomsubs"];
	   echo '<option value=ingnotapro.php?cte='.$tcte.'&prs='.$prs.'&cnc='.$tcnc.'&cle='.$tcle.'&subs='.$row["codsubsp"].'&sm='.$row["subseme"].'&cris='.$cris;
	   if ($cte==$tcte && $cnc==$tcnc && $cle==$tcle && $subs==$row["codsubsp"]) echo ' selected ';
	   echo    '>'.$nmc.' ->  '.substr($nomasi,0,35).'</option>';
	}
	echo '</select><br>';
	if ($cte && !$prs) {
		echo'<table width="80%" border="0" cellspacing="0" cellpadding="0">
			 <tr>
		    <td class="letracelda"><input name="prea" type="radio" class="radio" value="1" checked>Prueba NO Programada</td>
			 </tr>';

		echo '<br>';
		$cur=$cte.'-'.$cnc.$cle;
		$sqlca="Select * From calendario WHERE curso='$cur' AND asigna='$sm' AND estado=0 Order By fecha LIMIT 0 , 1";
		$rescal=mysql_db_query($base,$sqlca);
		while ($rcal=mysql_fetch_array($rescal))	{
			echo '<tr>
		    <td class="letracelda"><input name="prea" type="radio" class="radio" value="2" >Programada :'.cambia_normal($rcal["fecha"]).' - '.$rcal["contenido"].'</td> </tr>';
		}
		echo '<tr>
		    <td align="center"><br><input name="SUBMIT" type="submit" class="marquesina" value="Editar Prueba Parcial"></td>
		  </tr>
		</table> ';
	} elseif ($cte && $prs) { echo '<br><input name="SUBMIT" type="submit" class="marquesina" value="Editar Examen Anual">';
	}
?>
            </select></form>
            </td>
        </tr>
        <tr> 
          <td height="26" >
		  <table width="80%" border="0" align="center" cellpadding="0" cellspacing="3" class="borde">
  <tr>
    <td colspan="19" class="letra3">Pruebas con Notas Pendientes :&nbsp;</td>
  </tr>
  <?
  if (!$prs) {
$sqlprueba = "SELECT * FROM prueba WHERE codcurp='$cur' AND codsubsp='$subs'"; 
$restprueba = mysql_query($sqlprueba,$conn); 
$respru=mysql_db_query($base,$sqlprueba);
$rowpru=mysql_fetch_array($respru);
$codpro=$rowpru["codprop"];
switch ($semestre) {
  case 1:  if ($rowpru["ind1"]) {$nro=1;  $fec1=cambia_normal($rowpru["fecp1"]);}
	       if ($rowpru["ind2"]) {$nro=2;  $fec2=cambia_normal($rowpru["fecp2"]);}
		   if ($rowpru["ind3"]) {$nro=3;  $fec3=cambia_normal($rowpru["fecp3"]);}
 		   if ($rowpru["ind4"]) {$nro=4;  $fec4=cambia_normal($rowpru["fecp4"]);}
		   if ($rowpru["ind5"]) {$nro=5;  $fec5=cambia_normal($rowpru["fecp5"]);}
		   if ($rowpru["ind6"]) {$nro=6;  $fec6=cambia_normal($rowpru["fecp6"]);}
		   if ($rowpru["ind7"]) {$nro=7;  $fec7=cambia_normal($rowpru["fecp7"]);}
		   if ($rowpru["ind8"]) {$nro=8;  $fec8=cambia_normal($rowpru["fecp8"]);}
		   if ($rowpru["ind9"]) {$nro=9;  $fec9=cambia_normal($rowpru["fecp9"]);}
		   if ($rowpru["ind0"]) {$nro=10; $fec0=cambia_normal($rowpru["fecp0"]);} 
		   break;
		   
  case 2:  if ($rowpru["ind21"]) {$nro=1;  $fec1=cambia_normal($rowpru["fecp21"]); }
		   if ($rowpru["ind22"]) {$nro=2;  $fec2=cambia_normal($rowpru["fecp22"]); }
		   if ($rowpru["ind23"]) {$nro=3;  $fec3=cambia_normal($rowpru["fecp23"]); }
		   if ($rowpru["ind24"]) {$nro=4;  $fec4=cambia_normal($rowpru["fecp24"]); }
		   if ($rowpru["ind25"]) {$nro=5;  $fec5=cambia_normal($rowpru["fecp25"]); }
		   if ($rowpru["ind26"]) {$nro=6;  $fec6=cambia_normal($rowpru["fecp26"]); }
		   if ($rowpru["ind27"]) {$nro=7;  $fec7=cambia_normal($rowpru["fecp27"]); }
		   if ($rowpru["ind28"]) {$nro=8;  $fec8=cambia_normal($rowpru["fecp28"]); }
		   if ($rowpru["ind29"]) {$nro=9;  $fec9=cambia_normal($rowpru["fecp29"]); }
		   if ($rowpru["ind20"]) {$nro=10; $fec0=cambia_normal($rowpru["fecp20"]); }	   
		   break;
		   
  case 3: if ($rowpru["ind31"]) {$nro=1;  $fec1=cambia_normal($rowpru["fecp31"]);}
          if ($rowpru["ind32"]) {$nro=2;  $fec2=cambia_normal($rowpru["fecp32"]);}
		  if ($rowpru["ind33"]) {$nro=3;  $fec3=cambia_normal($rowpru["fecp33"]);}
		  if ($rowpru["ind34"]) {$nro=4;  $fec4=cambia_normal($rowpru["fecp34"]);}
		  if ($rowpru["ind35"]) {$nro=5;  $fec5=cambia_normal($rowpru["fecp35"]);}
		  if ($rowpru["ind36"]) {$nro=6;  $fec6=cambia_normal($rowpru["fecp36"]);}
		  if ($rowpru["ind37"]) {$nro=7;  $fec7=cambia_normal($rowpru["fecp37"]);}
		  if ($rowpru["ind38"]) {$nro=8;  $fec8=cambia_normal($rowpru["fecp38"]);}
		  if ($rowpru["ind39"]) {$nro=9;  $fec9=cambia_normal($rowpru["fecp39"]);}
		  if ($rowpru["ind30"]) {$nro=10; $fec0=cambia_normal($rowpru["fecp30"]);}
		   break;
 }
 
$sSQL="SELECT * FROM libro WHERE codcurl='$cur' AND codsubsl='$subs' ORDER BY codcurl, codsubsl, nrolis, nomalul";
$result=mysql_db_query($base,$sSQL);
$i=1;
$nts1=$ntn1=$nts2=$ntn2=$nts3=$ntn3=$nts4=$ntn4=$nts5=$ntn5=$nts6=$ntn6=$nts7=$ntn7=$nts8=$ntn8=$nts9=$ntn9=$nts0=$ntn0=0;
while ($row=mysql_fetch_array($result)) {
	$codalu=$row["codalul"];
    $habil =0;
	$sqalu="SELECT * FROM alumnos WHERE iden_al='$codalu'";
    $resalu=mysql_db_query($base,$sqalu);
	$ralu=mysql_fetch_array($resalu);
	if (substr($ralu["fecret_al"],5,2)==0) {$habil=0; $res="";} 
	else {$habil=2; $res="RET";}
	
	$sqexi="SELECT * FROM exime WHERE aluexi='$codalu' AND asiexi='$subs'";
    $resexi=mysql_db_query($base,$sqexi);
	$rexi=mysql_fetch_array($resexi);
	if ($habil==0) {
		if ($rexi){ $habil=3;$res="EXI";
		} else  $habil=0; 
	}

	switch ($semestre) {
	    case 1: if($fec1) { if ($row["nota1"]>0) ++$nts1; else ++$ntn1; }
			    if($fec2) { if ($row["nota2"]>0) ++$nts2; else ++$ntn2; }
			    if($fec3) { if ($row["nota3"]>0) ++$nts3; else ++$ntn3; }
			    if($fec4) { if ($row["nota4"]>0) ++$nts4; else ++$ntn4; }
			    if($fec5) { if ($row["nota5"]>0) ++$nts5; else ++$ntn5; }
				if($fec6) { if ($row["nota6"]>0) ++$nts6; else ++$ntn6; }
			    if($fec7) { if ($row["nota7"]>0) ++$nts7; else ++$ntn7; }
			    if($fec8) { if ($row["nota8"]>0) ++$nts8; else ++$ntn8; }
			    if($fec9) { if ($row["nota9"]>0) ++$nts9; else ++$ntn9; }
			    if($fec0) { if ($row["nota0"]>0) ++$nts0; else ++$ntn0; }
				break;			
	    case 2: if($fec1) { if ($row["nota21"]>0) ++$nts1; else ++$ntn1; }
			    if($fec2) { if ($row["nota22"]>0) ++$nts2; else ++$ntn2; }
			    if($fec3) { if ($row["nota23"]>0) ++$nts3; else ++$ntn3; }
			    if($fec4) { if ($row["nota24"]>0) ++$nts4; else ++$ntn4; }
			    if($fec5) { if ($row["nota25"]>0) ++$nts5; else ++$ntn5; }
				if($fec6) { if ($row["nota26"]>0) ++$nts6; else ++$ntn6; }
			    if($fec7) { if ($row["nota27"]>0) ++$nts7; else ++$ntn7; }
			    if($fec8) { if ($row["nota28"]>0) ++$nts8; else ++$ntn8; }
			    if($fec9) { if ($row["nota29"]>0) ++$nts9; else ++$ntn9; }
			    if($fec0) { if ($row["nota20"]>0) ++$nts0; else ++$ntn0; }
				break;		
	    case 3: if($fec1) { if ($row["nota31"]>0) ++$nts1; else ++$ntn1; }
			    if($fec2) { if ($row["nota32"]>0) ++$nts2; else ++$ntn2; }
			    if($fec3) { if ($row["nota33"]>0) ++$nts3; else ++$ntn3; }
			    if($fec4) { if ($row["nota34"]>0) ++$nts4; else ++$ntn4; }
			    if($fec5) { if ($row["nota35"]>0) ++$nts5; else ++$ntn5; }
				if($fec6) { if ($row["nota36"]>0) ++$nts6; else ++$ntn6; }
			    if($fec7) { if ($row["nota37"]>0) ++$nts7; else ++$ntn7; }
			    if($fec8) { if ($row["nota38"]>0) ++$nts8; else ++$ntn8; }
			    if($fec9) { if ($row["nota39"]>0) ++$nts9; else ++$ntn9; }
			    if($fec0) { if ($row["nota30"]>0) ++$nts0; else ++$ntn0; }
				break;		
	}			  
} 
}
?>
  <tr>
    <td width="10%" align="center" valign="top" class="Es5" 
	<? if ($ntn1) echo 'onmouseover="this.className='."'Es6'".';" onmouseout="this.className='."'Es5'".';" style="cursor: pointer;"
			onclick="location.href='."'ingpenprof.php?cte=".$cte."&cnc=".$cnc."&cle=".$cle."&cris=".$cris."&subs=".$subs."&nro=1'".'"'; ?>
	><strong>1</strong><br>
      <? echo substr($fec1,0,5); ?><br><? echo $nts1.' - '.$ntn1; ?></td>
    <td width="10%" align="center" valign="top" class="Es5"
	<? if ($ntn2) echo 'onmouseover="this.className='."'Es6'".';" onmouseout="this.className='."'Es5'".';" style="cursor: pointer;"
	        onclick="location.href='."'ingpenprof.php?cte=".$cte."&cnc=".$cnc."&cle=".$cle."&cris=".$cris."&subs=".$subs."&nro=2'".'"'; ?>><strong>2</strong><br>
      <? echo substr($fec2,0,5); ?><br><? echo $nts2.' - '.$ntn2; ?></td>
    <td width="10%" align="center" valign="top" class="Es5"
	<? if ($ntn3) echo 'onmouseover="this.className='."'Es6'".';" onmouseout="this.className='."'Es5'".';" style="cursor: pointer;"	             onclick="location.href='."'ingpenprof.php?cte=".$cte."&cnc=".$cnc."&cle=".$cle."&cris=".$cris."&subs=".$subs."&nro=3'".'"'; ?>><strong>3</strong><br>
      <? echo substr($fec3,0,5); ?><br><? echo $nts3.' - '.$ntn3; ?></td>
    <td width="10%" align="center" valign="top" class="Es5"
	<? if ($ntn4) echo 'onmouseover="this.className='."'Es6'".';" onmouseout="this.className='."'Es5'".';" style="cursor: pointer;" 	         onclick="location.href='."'ingpenprof.php?cte=".$cte."&cnc=".$cnc."&cle=".$cle."&cris=".$cris."&subs=".$subs."&nro=4'".'"'; ?>><strong>4</strong><br>
      <? echo substr($fec4,0,5); ?><br><? echo $nts4.' - '.$ntn4; ?></td>
    <td width="10%" align="center" valign="top" class="Es5"
	<? if ($ntn5) echo 'onmouseover="this.className='."'Es6'".';" onmouseout="this.className='."'Es5'".';" style="cursor: pointer;"             onclick="location.href='."'ingpenprof.php?cte=".$cte."&cnc=".$cnc."&cle=".$cle."&cris=".$cris."&subs=".$subs."&nro=5'".'"'; ?>><strong>5</strong><br>
      <? echo substr($fec5,0,5); ?><br><? echo $nts5.' - '.$ntn5; ?></td>
    <td width="10%" align="center" valign="top" class="Es5"
	<? if ($ntn6) echo 'onmouseover="this.className='."'Es6'".';" onmouseout="this.className='."'Es5'".';" style="cursor: pointer;" 			onclick="location.href='."'ingpenprof.php?cte=".$cte."&cnc=".$cnc."&cle=".$cle."&cris=".$cris."&subs=".$subs."&nro=6'".'"'; ?>><strong>6</strong><br>
      <? echo substr($fec6,0,5); ?><br><? echo $nts6.' - '.$ntn6; ?></td>
    <td width="10%" align="center" valign="top" class="Es5"
	<? if ($ntn7) echo 'onmouseover="this.className='."'Es6'".';" onmouseout="this.className='."'Es5'".';" style="cursor: pointer;" 			onclick="location.href='."'ingpenprof.php?cte=".$cte."&cnc=".$cnc."&cle=".$cle."&cris=".$cris."&subs=".$subs."&nro=7'".'"'; ?>><strong>7</strong><br>
      <? echo substr($fec7,0,5); ?><br><? echo $nts7.' - '.$ntn7; ?></td>
    <td width="10%" align="center" valign="top" class="Es5"
	<? if ($ntn8) echo 'onmouseover="this.className='."'Es6'".';" onmouseout="this.className='."'Es5'".';" style="cursor: pointer;" 			onclick="location.href='."'ingpenprof.php?cte=".$cte."&cnc=".$cnc."&cle=".$cle."&cris=".$cris."&subs=".$subs."&nro=8'".'"'; ?>><strong>8</strong><br>
      <? echo substr($fec8,0,5); ?><br><? echo $nts8.' - '.$ntn8; ?></td>
    <td width="10%" align="center" valign="top" class="Es5"
	<? if ($ntn9) echo 'onmouseover="this.className='."'Es6'".';" onmouseout="this.className='."'Es5'".';" style="cursor: pointer;" 			onclick="location.href='."'ingpenprof.php?cte=".$cte."&cnc=".$cnc."&cle=".$cle."&cris=".$cris."&subs=".$subs."&nro=9'".'"'; ?>><strong>9</strong><br>
      <? echo substr($fec9,0,5); ?><br><? echo $nts9.' - '.$ntn9; ?></td>
    <td width="10%" align="center" valign="top" class="Es5"
	<? if ($ntn0) echo 'onmouseover="this.className='."'Es6'".';" onmouseout="this.className='."'Es5'".';" style="cursor: pointer;" 			onclick="location.href='."'ingpenprof.php?cte=".$cte."&cnc=".$cnc."&cle=".$cle."&cris=".$cris."&subs=".$subs."&nro=10'".'"'; ?>><strong>10</strong><br>
      <? echo substr($fec0,0,5); ?><br><? echo $nts0.' - '.$ntn0; ?></td>
  </tr>
  <tr>
    <td colspan="10">
	</td>
  </tr>
</table>
   		  </td>
        </tr>
        <tr> 
          <td height="26"> <div align="center"> 
              <?php if ($cris==0) 
                      echo '<input name="textfield" type="button" class="marquesina" onClick="cerrar(0)" value="Cerrar">';
				   else	  
                      echo '<input name="textfield" type="button" class="marquesina" onClick="cerrar(1)" value="Cerrar">';
					  
			?>
            </div></td>
        </tr>
      </table>
      <p>&nbsp;</p></td>
  </tr>
</table>

 
<p>&nbsp; </p>
