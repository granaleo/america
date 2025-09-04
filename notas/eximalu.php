<?php session_start(); 
if (!session_is_registered('usu')) { 
   $host = $_SERVER["SERVER_NAME"]; 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="http://'.$host.'"';
   echo '</script>';
} 
	  	      include('sqlconect.php');
function vernota($vec,$nro,$sem) {
$nota=0;
switch ($sem) {
  case 1: switch ($nro) {
           case 1: $nota=$vec["nota1"]; break 2;
           case 2: $nota=$vec["nota2"]; break 2;
           case 3: $nota=$vec["nota3"]; break 2;
           case 4: $nota=$vec["nota4"]; break 2;
           case 5: $nota=$vec["nota5"]; break 2;
           case 6: $nota=$vec["nota6"]; break 2;
           case 7: $nota=$vec["nota7"]; break 2;
           case 8: $nota=$vec["nota8"]; break 2;
           case 9: $nota=$vec["nota9"]; break 2;
           case 10: $nota=$vec["nota0"]; break 2;
           case 11: $nota=$vec["prm1"];  break 2;
  		  }		 
  case 2: switch ($nro) {
           case 1: $nota=$vec["nota21"]; break 2;
           case 2: $nota=$vec["nota22"]; break 2;
           case 3: $nota=$vec["nota23"]; break 2;
           case 4: $nota=$vec["nota24"]; break 2;
           case 5: $nota=$vec["nota25"]; break 2;
           case 6: $nota=$vec["nota26"]; break 2;
           case 7: $nota=$vec["nota27"]; break 2;
           case 8: $nota=$vec["nota28"]; break 2;
           case 9: $nota=$vec["nota29"]; break 2;
           case 10: $nota=$vec["nota20"]; break 2;
           case 11: $nota=$vec["prm2"];  break 2;
  		  }
  case 3: switch ($nro) {
           case 1: $nota=$vec["nota31"]; break 2;
           case 2: $nota=$vec["nota32"]; break 2;
           case 3: $nota=$vec["nota33"]; break 2;
           case 4: $nota=$vec["nota34"]; break 2;
           case 5: $nota=$vec["nota35"]; break 2;
           case 6: $nota=$vec["nota36"]; break 2;
           case 7: $nota=$vec["nota37"]; break 2;
           case 8: $nota=$vec["nota38"]; break 2;
           case 9: $nota=$vec["nota39"]; break 2;
           case 10: $nota=$vec["nota30"]; break 2;
           case 11: $nota=$vec["prm3"];  break 2;
  		  }

}
return $nota;
}
?>

<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
<!--
<!--

function nada(fin) {
 alert(fin)
}//-->
</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Eximisiones de Examen Anual </h2>
<table width="100%"  border="0">
  <tr> 
    <td height="83" class="titulofond">&nbsp;<?
	  	  $sSQL="Select * From cursos WHERE coden_c='$ct' AND nrocur_c='$cn' AND letcur_c='$cl'";
		  $result=mysql_db_query($base,$sSQL);
          $rcur=mysql_fetch_array($result);
          echo '<strong>'; echo $rcur["nom_c"].'<br>&nbsp;';

		  	     $ssub="Select * From subsectores WHERE codsubs='$subs'";
		  		 $resub=mysql_db_query($base,$ssub);
          		 $rsub=mysql_fetch_array($resub);				 
				 echo $rsub["nomsubs"];

?><form action="grabaexa.php" method="get">
      <table width="95%" border="0" align="center" cellpadding="3" cellspacing="0" class="borde">
      <tr bgcolor="#CCCCCC" class="borde">
        <td width="50%" height="30" class="letra2"><strong>Nombre de los Alumnos</strong></td>
        <td width="9%" align="center" class="letra2"><strong>1&ordm; Trim </strong></td>
        <td width="9%" align="center" class="letra2"><strong>2&ordm; Trim</strong> </td>
        <td width="9%" align="center" class="letra2"><strong>3&ordm; Trim</strong> </td>
        <td width="9%" align="center" class="letra2"><strong>Anual</strong></td>
        <td width="9%" align="center" class="letra2"><strong>Exim</strong></td>
      </tr>
<?

$sqlss="SELECT * FROM alumnos where codcur_al='$cur' AND fecret_al='0000-00-00' ORDER BY nrolis_al, apell_al, apmat_al, nomb_al";
$resss=mysql_db_query($base,$sqlss); $as=0;	$corr=0;

while ($ralu=mysql_fetch_array($resss)) {
	$alu=$ralu["iden_al"];
	$esql="SELECT * FROM examen where cur='$cur' AND alu='$alu' AND asi='$subs' ";
	$rese=mysql_db_query($base,$esql); 
	$re=mysql_fetch_array($rese);

	$lsql="SELECT * FROM libro where codcurl='$cur' AND codalul='$alu' AND subsemel='$subs' ORDER BY  nrosubl";
	$resl=mysql_db_query($base,$lsql); $acu1=$nt1=$acu2=$nt2=$acu3=$nt3=0;
	while ($rpr=mysql_fetch_array($resl)) {
		
		for ($ica=1;$ica<11;$ica++) {
			 $nota1=vernota($rpr,$ica,1);
			 if ($nota1>0) { $nt1+=$nota1; ++$acu1;}
			 $nota1=vernota($rpr,$ica,2);
			 if ($nota1>0) { $nt2+=$nota1; ++$acu2;}
			 $nota1=vernota($rpr,$ica,3);
			 if ($nota1>0) { $nt3+=$nota1; ++$acu3;}

		}
	}
	$acum=$nota=0;
	if ($acu1) { $nota1=round ($nt1/$acu1,1); ++$acum; } else $nota1=0; $nota1=sprintf("%1.1f", $nota1);
	if ($acu2) { $nota2=round ($nt2/$acu2,1); ++$acum; } else $nota2=0; $nota2=sprintf("%1.1f", $nota2);
	if ($acu3) { $nota3=round ($nt3/$acu3,1); ++$acum; } else $nota3=0; $nota3=sprintf("%1.1f", $nota3);
	$nota=$nota1+$nota2+$nota3;
	if ($acum) 	$ntg=round ($nota/$acum,1); else $ntg=0; $ntg=sprintf("%1.1f", $ntg);
	++$corr;
	echo '<tr '; if ($as==0) { echo ' bgcolor="#D9D9FF" ';  $as=1; } else $as=0;
	echo '>
        <td width="50%" height="25" class="letra2">
		<input name="exa'.$corr.'" type="hidden" value="'.$re["corr"].'">
		<input name="codalu'.$corr.'" type="hidden" value="'.$alu.'">
		'.substr($ralu["apell_al"].' '.$ralu["apmat_al"].', '.$ralu["nomb_al"],0,40).'</td>
        <td width="9%" align="center" class="letra2"> '; if ($nota1<4) echo '<font color="#FF0000">'; echo $nota1.' </td>
        <td width="9%" align="center" class="letra2"> '; if ($nota2<4) echo '<font color="#FF0000">'; echo $nota2.' </td>
        <td width="9%" align="center" class="letra2"> '; if ($nota3<4) echo '<font color="#FF0000">'; echo $nota3.' </td>
        <td width="9%" align="center" class="letra2"><strong>'.$ntg.'</strong> </td>
        <td width="9%" align="center" class="letra2"><input name="che'.$corr.'" ';
		if ($re) echo ' checked ';
		echo 'class="checkbox" type="checkbox" value="1"></td>
      </tr>
	';
}



?>	  <tr  class="borde">
        <td height="30" colspan="6" align="center" class="letra2">
		<input name="cur" type="hidden" value="<? echo $cur ?>">
		<input name="asi" type="hidden" value="<? echo $subs ?>">
		<input name="ct" type="hidden" value="<? echo $ct ?>">
		<input name="cn" type="hidden" value="<? echo $cn ?>">
		<input name="cl" type="hidden" value="<? echo $cl ?>">
		<input name="co" type="hidden" value="<? echo $corr ?>">
		<input name="gra" type="submit" class="boton1" value="Grabar">
        &nbsp;&nbsp;<input name="vol" type="button" onclick="location.href='eximir.php?cte=<? echo $ct ?>&cnc=<? echo $cn ?>&cle=<? echo $cl ?>'" class="boton1" value="Volver"></td>
      </tr>
    </table></form></td>
  </tr>
  <tr> 
    <td >&nbsp; </td>
  </tr>
</table>

 
<p>&nbsp; </p>
