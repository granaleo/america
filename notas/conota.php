<?php session_start();   ?><head>
<LINK href="estilo.css" rel=stylesheet >
<script> 

function volver(){
window.history.back()
}
</script> 

<title>Ingreso de Notas</title></head>

<?php
function concepto($not) {
 	$sal=$not;
	switch ($not) {
	  case 0: $sal=""; break;
	  case 3.5: $sal="I"; break;
	  case 4.5: $sal="S"; break;
	  case 5.5: $sal="B"; break;
	  case 6.5: $sal="MB"; break;
	}
	return $sal;
}

$a=0;
$q=$w=" ";
do {
   $q=substr($codi,$a,1);
   if ($q!="."){
      $w.=$q;
      ++$a;
   }
} while ($q!=".");
$codcur=$w;
$q=$w=" ";
++$a;
do {
   $q=substr($codi,$a,1);
   if ($q!="."){
      $w.=$q;
      ++$a;
   }
} while ($q!=".");
$codss=$w;
				
$codcur=trim($codcur); 
$codss=trim($codss); 
    $a=0;
	$q=$w=" ";
	do {
	   $q=substr($codcur,$a,1);
	   if ($q!="-"){
	      $w.=$q;
	      ++$a;
	   }
	} while ($q!="-");
	$tipoe=$w; $gion=substr($codcur,$a,1); ++$a;$nmb=substr($codcur,$a,1); ++$a;
	$ltr=substr($codcur,$a,1);

include('sqlconect.php');include('fecha.php');
$ssql = "SELECT * FROM subscur WHERE codte_sc='$tipoe' AND nrocu_sc='$nmb' AND letcu_sc='$ltr' AND
                                          codss_sc='$codss'"; 
$sres=mysql_db_query($base,$ssql);
$rows=mysql_fetch_array($sres);
$numcon=$rows["numcon_sc"];

$sqlcurso = "SELECT * FROM cursos WHERE coden_c='".$tipoe."' AND nrocur_c='".$nmb."' and letcur_c='".$ltr."'"; 
$rscurso = mysql_query($sqlcurso,$conn); 
$resultcurso=mysql_db_query($base,$sqlcurso);
$rowcurso=mysql_fetch_array($resultcurso);
$nomcur=$rowcurso["nom_c"];

$sqlss = "SELECT * FROM subsectores WHERE codsubs='$codss'"; 
$ress=mysql_db_query($base,$sqlss);
$rowss=mysql_fetch_array($ress);
$nomasi=$rowss["nomsubs"];


$sqlpro = "SELECT * FROM profesor WHERE cod_pr='$codpro'"; 
$restpro = mysql_query($sqlpro,$conn); 
$respro=mysql_db_query($base,$sqlpro);
$rowpro=mysql_fetch_array($respro);
$nompro=$rowpro["appat_pr"].' '.$rowpro["apmat_pr"].', '.$rowpro["nom_pr"];
$campo=0;
$email=0;
$cacho=2;
?>

  <h2>&nbsp;&nbsp; Consulta de Notas x Subsector</h2>
  
<table width="98%" border="0">
  <tr> 
    <td> <div align="left"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Curso 
        : </font> <font size="2"><strong> <font color="#000066" face="Geneva, Arial, Helvetica, sans-serif"><?php echo $nomcur ?> 
        </font></strong></font></div>
      <div align="left"></div></td>
  </tr>
  <tr> 
    <td height="29"> <div align="left"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Asignatura 
        :</font><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php echo $nomasi ?></font><font size="2"><strong><font color="#000066" face="Geneva, Arial, Helvetica, sans-serif"> 
        </font></strong></font></strong></div></td>
  </tr>
  <tr> 
    <td height="21" colspan="3"> <div align="center"> 
        <?
//Conexion con la base
$sSQL="SELECT * FROM libro WHERE codcurl='$codcur' AND codsubsl='$codss' ORDER BY codcurl, codsubsl, nrolis, nomalul";
$result=mysql_db_query($base,$sSQL);
/*echo '<td>';*/
echo '<table width="90%" border="1">';
$i=1;
while ($row=mysql_fetch_array($result)) {
	$codalu=$row["codalul"];
    $habil =0;
	$sqalu="SELECT * FROM alumnos WHERE iden_al='$codalu'";
    $resalu=mysql_db_query($base,$sqalu);
	$ralu=mysql_fetch_array($resalu);
	if (substr($ralu["fecret_al"],6,2)==0) {$habil=0; $res="";} 
	else {$habil=2; $res="RET";}
	
	$sqexi="SELECT * FROM exime WHERE aluexi='$codalu' AND asiexi='$codss'";
    $resexi=mysql_db_query($base,$sqexi);
	$rexi=mysql_fetch_array($resexi);
	if ($habil==0) {
		if ($rexi){ $habil=3;$res="EXI";
		} else { $habil=0; }
	}

    echo '<tr>';
    echo '<td>';
    echo '<font size="1" face="Geneva, Arial, Helvetica, sans-serif"><div align="center">';
    print $row["nrolis"];
    echo '</td>';
    echo '<td>';
    echo '<font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
    print $row["nomalul"];
    echo '</td>';
    echo '<td> <div align="center">';
    echo '<font size="1" face="Geneva, Arial, Helvetica, sans-serif">';

	switch ($semestre) {
	    case 1:  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota1"]>0) { if($numcon == 1) echo $nota=$row["nota1"]; else echo $nota=concepto($row["nota1"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota2"]>0) { if($numcon == 1) echo $nota=$row["nota2"]; else echo $nota=concepto($row["nota2"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota3"]>0) { if($numcon == 1) echo $nota=$row["nota3"]; else echo $nota=concepto($row["nota3"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota4"]>0) { if($numcon == 1) echo $nota=$row["nota4"]; else echo $nota=concepto($row["nota4"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota5"]>0) { if($numcon == 1) echo $nota=$row["nota5"]; else echo $nota=concepto($row["nota5"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota6"]>0) { if($numcon == 1) echo $nota=$row["nota6"]; else echo $nota=concepto($row["nota6"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota7"]>0) { if($numcon == 1) echo $nota=$row["nota7"]; else echo $nota=concepto($row["nota7"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota8"]>0) { if($numcon == 1) echo $nota=$row["nota8"]; else echo $nota=concepto($row["nota8"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota9"]>0) { if($numcon == 1) echo $nota=$row["nota9"]; else echo $nota=concepto($row["nota9"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota0"]>0) { if($numcon == 1) echo $nota=$row["nota0"]; else echo $nota=concepto($row["nota0"]); }
				 else echo '&nbsp;';
				 break;

	    case 2:  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota21"]>0) { if($numcon == 1) echo $nota=$row["nota21"]; else echo $nota=concepto($row["nota21"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota22"]>0) { if($numcon == 1) echo $nota=$row["nota22"]; else echo $nota=concepto($row["nota22"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota23"]>0) { if($numcon == 1) echo $nota=$row["nota23"]; else echo $nota=concepto($row["nota23"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota24"]>0) { if($numcon == 1) echo $nota=$row["nota24"]; else echo $nota=concepto($row["nota24"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota25"]>0) { if($numcon == 1) echo $nota=$row["nota25"]; else echo $nota=concepto($row["nota25"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota26"]>0) { if($numcon == 1) echo $nota=$row["nota26"]; else echo $nota=concepto($row["nota26"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota27"]>0) { if($numcon == 1) echo $nota=$row["nota27"]; else echo $nota=concepto($row["nota27"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota28"]>0) { if($numcon == 1) echo $nota=$row["nota28"]; else echo $nota=concepto($row["nota28"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota29"]>0) { if($numcon == 1) echo $nota=$row["nota29"]; else echo $nota=concepto($row["nota29"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota20"]>0) { if($numcon == 1) echo $nota=$row["nota20"]; else echo $nota=concepto($row["nota20"]); }
				 else echo '&nbsp;';
				 break; 
		
	    case 3:   echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota31"]>0) { if($numcon == 1) echo $nota=$row["nota31"]; else echo $nota=concepto($row["nota31"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota32"]>0) { if($numcon == 1) echo $nota=$row["nota32"]; else echo $nota=concepto($row["nota32"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota33"]>0) { if($numcon == 1) echo $nota=$row["nota33"]; else echo $nota=concepto($row["nota33"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota34"]>0) { if($numcon == 1) echo $nota=$row["nota34"]; else echo $nota=concepto($row["nota34"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota35"]>0) { if($numcon == 1) echo $nota=$row["nota35"]; else echo $nota=concepto($row["nota35"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota36"]>0) { if($numcon == 1) echo $nota=$row["nota36"]; else echo $nota=concepto($row["nota36"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota37"]>0) { if($numcon == 1) echo $nota=$row["nota37"]; else echo $nota=concepto($row["nota37"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota38"]>0) { if($numcon == 1) echo $nota=$row["nota38"]; else echo $nota=concepto($row["nota38"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota39"]>0) { if($numcon == 1) echo $nota=$row["nota39"]; else echo $nota=concepto($row["nota39"]); }
				 else echo '&nbsp;';
				 echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
 				 if ($row["nota30"]>0) { if($numcon == 1) echo $nota=$row["nota30"]; else echo $nota=concepto($row["nota30"]); }
				 else echo '&nbsp;';
				 break;
		
	}			  
   ++$i;
    echo '</div></td>';
    echo '</tr>';
} 

echo '</table>';

?>
      </div></td>
  </tr>
  <tr> 
    <td colspan="3"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font> 
    </td>
  </tr>
  <tr> 
    <td colspan="3"> <div align="center"> 
        <input name="vol" type="button" class="marquesina" id="vol3" onClick="volver()" value="Volver">
        <font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; </font></div></td>
  </tr>
  <tr> 
    <td colspan="3">&nbsp;</td>
  </tr>
</table>
