<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<LINK href="estilo.css" rel=stylesheet>
<style type="text/css">
.Estilo1 {color: #FFFFFF}
.Estilo2 {color: #FF0000}
</style>
<title>Revision de Pruebas</title>
</head>
<?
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

include('sqlconect.php'); include('fecha.php');
$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$rsin = mysql_query($sqlin,$conn); 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin);
$nrs=$rowin["nrosem1"];
$semestre=$rowin["seme1"];

$codcur=ltrim($te).'-'.$cn.$le;
$ssql = "SELECT * FROM usuarios WHERE iden='$usu' AND pasw='$contra' "; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
if ($row) {
	$coo=$row["coordi"];
	$nmu=$row["nomb"];
	if($coo==1) $cor='Coordinador de Basica (1º a 6º Básico)';
	elseif($coo==2) $cor='Coordinador de Media (7º y 8º Básico - I a IV Medio)';

} else {
    echo '<script type="text/javascript" language="javascript1.2">';
	echo 'top.location.href = "http://www.zkuadrachile.cl/montemar/logcoordi.php?usu='.$usu.'&te='.$te.'&cn='.$cn.'&le='.$le.'&cs='.$cs.'&nr='.$nr.'&err=1"';
	echo '</script>';

}
$sqlcurso = "SELECT * FROM cursos WHERE coden_c='".$te."' AND nrocur_c='".$cn."' and letcur_c='".$le."'"; 
$resultcurso=mysql_db_query($base,$sqlcurso);
$rowcurso=mysql_fetch_array($resultcurso);

$sqlprueba = "SELECT * FROM prueba WHERE codcurp='$codcur' AND codsubsp='$cs'"; 
$restprueba = mysql_query($sqlprueba,$conn); 
$respru=mysql_db_query($base,$sqlprueba);
$rowpru=mysql_fetch_array($respru);
$codpro=$rowpru["codprop"];

$sqlss = "SELECT * FROM subsectores WHERE codsubs='$cs'"; 
$ress=mysql_db_query($base,$sqlss);
$rowss=mysql_fetch_array($ress);

$sqlpro = "SELECT * FROM profesor WHERE cod_pr='$codpro'"; 
$respro=mysql_db_query($base,$sqlpro);
$rowpro=mysql_fetch_array($respro);

$ususql = "SELECT * FROM usuarios WHERE codpro='$codpro'"; 
$resusu=mysql_db_query($base,$ususql);
$rusu=mysql_fetch_array($resusu);

switch ($semestre) {
  case 1:   switch ($nr) {
               case 1: $fecpru=cambia_normal($rowpru["fecp1"]); if ($rowpru["ind1"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des11"];
                       break 2;
               case 2: $fecpru=cambia_normal($rowpru["fecp2"]); if ($rowpru["ind2"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des12"];
                       break 2;
               case 3: $fecpru=cambia_normal($rowpru["fecp3"]); if ($rowpru["ind3"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des13"];
                       break 2;    
               case 4: $fecpru=cambia_normal($rowpru["fecp4"]); if ($rowpru["ind4"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des14"];
                       break 2;
               case 5: $fecpru=cambia_normal($rowpru["fecp5"]); if ($rowpru["ind5"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des15"];
                       break 2;
               case 6: $fecpru=cambia_normal($rowpru["fecp6"]); if ($rowpru["ind6"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des16"];
                       break 2;
               case 7: $fecpru=cambia_normal($rowpru["fecp7"]); if ($rowpru["ind7"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des17"];
                       break 2;    
               case 8: $fecpru=cambia_normal($rowpru["fecp8"]); if ($rowpru["ind8"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des18"];
                       break 2;
               case 9: $fecpru=cambia_normal($rowpru["fecp9"]); if ($rowpru["ind9"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des19"];
                       break 2;  
               case 10: $fecpru=cambia_normal($rowpru["fecp0"]); if ($rowpru["ind0"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des10"];
                        break 2;
			}
  case 2:   switch ($nro) {
               case 1: $fecpru=cambia_normal($rowpru["fecp21"]); if ($rowpru["ind21"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des21"];
                       break 2;
               case 2: $fecpru=cambia_normal($rowpru["fecp22"]); if ($rowpru["ind22"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des22"];
                       break 2;
               case 3: $fecpru=cambia_normal($rowpru["fecp23"]); if ($rowpru["ind23"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des23"];
                       break 2;    
               case 4: $fecpru=cambia_normal($rowpru["fecp24"]); if ($rowpru["ind24"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des24"];
                       break 2;
               case 5: $fecpru=cambia_normal($rowpru["fecp25"]); if ($rowpru["ind25"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des25"];
                       break 2;
               case 6: $fecpru=cambia_normal($rowpru["fecp26"]); if ($rowpru["ind26"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des26"];
                       break 2;
               case 7: $fecpru=cambia_normal($rowpru["fecp27"]); if ($rowpru["ind27"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des27"];
                       break 2;    
               case 8: $fecpru=cambia_normal($rowpru["fecp28"]); if ($rowpru["ind28"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des28"];
                       break 2;
               case 9: $fecpru=cambia_normal($rowpru["fecp29"]); if ($rowpru["ind29"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des29"];
                       break 2;  
               case 10: $fecpru=cambia_normal($rowpru["fecp20"]); if ($rowpru["ind20"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des20"];
                        break 2;
			}
  case 3:   switch ($nro) {
               case 1: $fecpru=cambia_normal($rowpru["fecp31"]); if ($rowpru["ind31"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des31"];
                       break 2;
               case 2: $fecpru=cambia_normal($rowpru["fecp32"]); if ($rowpru["ind32"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des32"];
                       break 2;
               case 3: $fecpru=cambia_normal($rowpru["fecp33"]); if ($rowpru["ind33"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des33"];
                       break 2;    
               case 4: $fecpru=cambia_normal($rowpru["fecp34"]); if ($rowpru["ind34"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des34"];
                       break 2;
               case 5: $fecpru=cambia_normal($rowpru["fecp35"]); if ($rowpru["ind35"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des35"];
                       break 2;
               case 6: $fecpru=cambia_normal($rowpru["fecp36"]); if ($rowpru["ind36"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des36"];
                       break 2;
               case 7: $fecpru=cambia_normal($rowpru["fecp37"]); if ($rowpru["ind37"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des37"];
                       break 2;    
               case 8: $fecpru=cambia_normal($rowpru["fecp38"]); if ($rowpru["ind38"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des38"];
                       break 2;
               case 9: $fecpru=cambia_normal($rowpru["fecp39"]); if ($rowpru["ind39"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des39"];
                       break 2;  
               case 10: $fecpru=cambia_normal($rowpru["fecp30"]); if ($rowpru["ind30"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des30"];
                        break 2;
			}


 
 }

?>

<body>
<table width="96%" border="0" align="center" cellpadding="0" cellspacing="2" bgcolor="#FFFFFF" class="borde2">
   <tr>
    <td height="36" colspan="3" valign="bottom"><span class="titulofond">Sistema Revisi&oacute;n de Pruebas </span></td>
  </tr>
   <tr>
    <td height="32" colspan="3" valign="top"><span class="titulobusc">Usuario : <? echo $nmu.' - '.$cor; ?></span></td>
  </tr>
 <tr>
    <td width="28%" rowspan="10" valign="top"><table width="100%" class="borde"  border="1" cellspacing="0" cellpadding="1">
          <? 
//Conexion con la base
$sSQL="SELECT * FROM libro WHERE codcurl='$codcur' AND codsubsl='$cs' ORDER BY  nrolis";
$result=mysql_db_query($base,$sSQL);
while ($rlib=mysql_fetch_array($result)) {
    $codalu=$rlib["codalul"];
    $habil =0;
	$sqalu="SELECT * FROM alumnos WHERE iden_al='$codalu'";
    $resalu=mysql_db_query($base,$sqalu);
	$ralu=mysql_fetch_array($resalu);
	if (substr($ralu["fecret_al"],5,2)==0) {$habil=0; $res="";} 
	else {$habil=2; $res="RET";}
	
	$sqexi="SELECT * FROM exime WHERE aluexi='$codalu' AND asiexi='$cs'";
    $resexi=mysql_db_query($base,$sqexi);
	$rexi=mysql_fetch_array($resexi);
	if ($habil==0) {
		if ($rexi){ $habil=3;$res="EXI"; } else { $habil=0; }
	}

    echo '<tr>';
    echo '<td class="subtitulofond" >';
    echo substr($rlib["nomalul"],0,30);
    echo '</td>';
    echo '<td class="subtitulofond" align="center">';

	switch ($semestre) {
	    case 1:    switch ($nr) {
                      case 1: if($numcon == 1) $nota=$rlib["nota1"]; else $nota=$rlib["nota1"];  break 2;			
                      case 2: if($numcon == 1) $nota=$rlib["nota2"]; else $nota=$rlib["nota2"];  break 2;
                      case 3: if($numcon == 1) $nota=$rlib["nota3"]; else $nota=$rlib["nota3"];  break 2;
                      case 4: if($numcon == 1) $nota=$rlib["nota4"]; else $nota=$rlib["nota4"];  break 2;
                      case 5: if($numcon == 1) $nota=$rlib["nota5"]; else $nota=$rlib["nota5"];  break 2;
                      case 6: if($numcon == 1) $nota=$rlib["nota6"]; else $nota=$rlib["nota6"];  break 2;
                      case 7: if($numcon == 1) $nota=$rlib["nota7"]; else $nota=$rlib["nota7"];  break 2;
                      case 8: if($numcon == 1) $nota=$rlib["nota8"]; else $nota=$rlib["nota8"];  break 2;
                      case 9: if($numcon == 1) $nota=$rlib["nota9"]; else $nota=$rlib["nota9"];  break 2;
                     case 10: if($numcon == 1) $nota=$rlib["nota0"]; else $nota=$rlib["nota0"];  break 2; 
                  }
	    case 2:    switch ($nro) {
                      case 1: if($numcon == 1) $nota=$rlib["nota21"]; else $nota=$rlib["nota21"]; break 2;			
                      case 2: if($numcon == 1) $nota=$rlib["nota22"]; else $nota=$rlib["nota22"]; break 2;
                      case 3: if($numcon == 1) $nota=$rlib["nota23"]; else $nota=$rlib["nota23"]; break 2;
                      case 4: if($numcon == 1) $nota=$rlib["nota24"]; else $nota=$rlib["nota24"]; break 2;
                      case 5: if($numcon == 1) $nota=$rlib["nota25"]; else $nota=$rlib["nota25"]; break 2;
                      case 6: if($numcon == 1) $nota=$rlib["nota26"]; else $nota=$rlib["nota26"]; break 2;
                      case 7: if($numcon == 1) $nota=$rlib["nota27"]; else $nota=$rlib["nota27"]; break 2;
                      case 8: if($numcon == 1) $nota=$rlib["nota28"]; else $nota=$rlib["nota28"]; break 2;
                      case 9: if($numcon == 1) $nota=$rlib["nota29"]; else $nota=$rlib["nota29"]; break 2;
                     case 10: if($numcon == 1) $nota=$rlib["nota20"]; else $nota=$rlib["nota30"]; break 2; 
                  }
	    case 3:    switch ($nro) {
                      case 1: if($numcon == 1) $nota=$rlib["nota31"]; else $nota=$rlib["nota31"]; break 2;			
                      case 2: if($numcon == 1) $nota=$rlib["nota32"]; else $nota=$rlib["nota32"]; break 2;
                      case 3: if($numcon == 1) $nota=$rlib["nota33"]; else $nota=$rlib["nota33"]; break 2;
                      case 4: if($numcon == 1) $nota=$rlib["nota34"]; else $nota=$rlib["nota34"]; break 2;
                      case 5: if($numcon == 1) $nota=$rlib["nota35"]; else $nota=$rlib["nota35"]; break 2;
                      case 6: if($numcon == 1) $nota=$rlib["nota36"]; else $nota=$rlib["nota36"]; break 2;
                      case 7: if($numcon == 1) $nota=$rlib["nota37"]; else $nota=$rlib["nota37"]; break 2;
                      case 8: if($numcon == 1) $nota=$rlib["nota38"]; else $nota=$rlib["nota38"]; break 2;
                      case 9: if($numcon == 1) $nota=$rlib["nota39"]; else $nota=$rlib["nota39"]; break 2;
                     case 10: if($numcon == 1) $nota=$rlib["nota30"]; else $nota=$rlib["nota40"]; break 2; 
                  }
	}		  
	echo $nota;
    echo '</td></tr>';
} 
?>	
    </table></td>
    <td width="13%" align="right" class="titulofond">Curso :  </td>
    <td width="59%" class="titulofond"><? echo $rowcurso["nom_c"]; ?></td>
 </tr>
  <tr>
    <td align="right" class="letra2">Asignaturas : </td>
    <td class="letra2"><? echo $rowss["nomsubs"]; ?></td>
  </tr>
  <tr>
    <td align="right" class="letra2">Profesor : </td>
    <td class="letra2"><? echo $rowpro["appat_pr"].' '.$rowpro["apmat_pr"].', '.$rowpro["nom_pr"]; ?></td>
  </tr>
  <tr>
    <td align="right" class="letra2">&nbsp;</td>
    <td class="letra2">
<?
if ($rusu["mailaca"]) echo 'email Profesor : '.$rusu["mailaca"];
else echo '<span class="Estilo2">Lo sentimos mucho....<br>pero para terminar el proceso el Profesor debe registrar email</span>';
?>	</td>
  </tr>
  <tr>
    <td align="right" class="letra2">Fecha Prueba : </td>
    <td class="letra2"><? echo $fecpru; ?></td>
  </tr>
  <tr>
    <td align="right" class="letra2">Descripcii&oacute;n : </td>
    <td class="letra2"><? echo $desc; ?></td>
  </tr>
  <tr>
    <td class="letra2">&nbsp;</td>
    <td class="letra2">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="30" colspan="2" align="center" valign="middle"><a class="vinculo" href="revinota.php">Haga click aqu&iacute; para solicitar una revisi&oacute;n </a></td>
  </tr>
  <tr>
    <td height="29" colspan="2" align="center" valign="middle"><a class="vinculo" href="revinota.php">Haga click aqu&iacute; cerrar esta aplicaci&oacute;n</a></td>
  </tr>
     <tr>
    <td height="36" colspan="3" valign="top" class="vinculo">Este proceso abre la nota para su revisi&oacute;n, ademas envia un email al profesor, solicitando una revisi&oacute;n de la prueba. Este email se envia con copia a direcci&oacute;n. </td>
  </tr>
</table>
</body>
</html>
