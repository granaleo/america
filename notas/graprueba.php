<?php session_start(); 
if (!session_is_registered('usu')) { 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="index.php"';
   echo '</script>';
   echo '</head>';

} 

include('fecha.php');

function concepto($not) {
	switch ($not) {
	  case "":   $sal=0; break;
	  case "I":  $sal=3.5; break;
	  case "S":  $sal=4.5; break;
	  case "B":  $sal=5.5; break;
	  case "MB": $sal=6.5; break;
	}
	return $sal;
}
function concepto_al($not) {
	switch ($not) {
	  case 0:    $sal="&nbsp;"; break;
	  case 3.5:  $sal="I"; break;
	  case 4.5:  $sal="S"; break;
	  case 5.5:  $sal="B"; break;
	  case 6.5:  $sal="MB"; break;
	}
	return $sal;
}

include('sqlconect.php');
$fecpru=cambia_mysql($fecpru);
$tipoe=ltrim($tipoe);
$sqlcurso = "SELECT * FROM cursos WHERE coden_c='".$tipoe."' AND nrocur_c='".$nmb."' and letcur_c='".$ltr."'"; 
$rscurso = mysql_query($sqlcurso,$conn); 
$resultcurso=mysql_db_query($base,$sqlcurso);
$rowcurso=mysql_fetch_array($resultcurso);
$nomc=$rowcurso["nom_c"];

$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nomin=$rowin["nomb1"];

$sqlss = "SELECT * FROM subsectores WHERE codsubs='$codss'"; 
$ress=mysql_db_query($base,$sqlss);
$rowss=mysql_fetch_array($ress);
$subse=$rowss["nomsubs"];

$sqlfp="Select * From pruefech WHERE curso='$codcur' AND subs='$codss' AND nmro='$nro' AND sem='$semestre'";
$resfp=mysql_db_query($base,$sqlfp);
$rfp=mysql_fetch_array($resfp);
if (!$rfp) {
	 $fh=time();
   	 $sql = "INSERT INTO pruefech (curso, subs, nmro, fecha, sem) ";
	 $sql .= "VALUES ('$codcur', '$codss', '$nro', '$fh', '$semestre')";
	 $result = mysql_query($sql);
}
if ($campo==1) {
	$sqlfp="Select * From pruecierre WHERE curso='$codcur' AND subs='$codss' AND nmro='$nro' AND sem='$semestre'";
	$resfp=mysql_db_query($base,$sqlfp);
	$rfp=mysql_fetch_array($resfp);
	if (!$rfp) {
		$fh=date("Y").'-'.date("m").'-'.date("d").' '.date("H").':'.date("i").':'.date("s");
	   	 $sql = "INSERT INTO pruecierre (curso, subs, nmro, fecpru, fecha, coe2, sem) ";
		 $sql .= "VALUES ('$codcur', '$codss', '$nro', '$fecpru', '$fh', '$coe2', '$semestre')";
		 $result = mysql_query($sql);	
	}
} else {
	$sql = "DELETE FROM pruecierre WHERE curso='$codcur' AND subs='$codss' AND nmro='$nro' AND sem='$semestre'";
	$result = mysql_query($sql);

}	

if ($tipoe==110 && $nmb < 7) $coordina='rocanete@hotmail.com';
else  $coordina='mbobadillar@colegiomontemar.cl';

$usql = "SELECT * FROM usuarios WHERE mailaca='$coordina'"; 
$resuu=mysql_db_query($base,$usql);
$rusur=mysql_fetch_array($resuu);
$cdu=$rusur["iden"];


$ssql = "SELECT * FROM subscur WHERE codte_sc='$tipoe' AND nrocu_sc='$nmb' AND letcu_sc='$ltr' AND
                                          codss_sc='$codss'"; 
$sres=mysql_db_query($base,$ssql);
$rows=mysql_fetch_array($sres);
$nrocon=$rows["numcon_sc"];

if ($coe2 && $campo==1) $parte=2; else $parte=1;

for ($ula=0;$ula<$parte;++$ula) {
	//echo $coe2.'-'.$ula;
	if ($coe2 && $ula==1 && $campo==1) ++$nro; 

  $sqlprueba = "SELECT * FROM prueba WHERE codcurp='$codcur' AND codsubsp='$codss'"; 
  $respru=mysql_db_query($base,$sqlprueba);
  $rowpru=mysql_fetch_array($respru);
  $csu=$rowpru["subseme"];
  if ($prea==2) {  
	  $sql = "UPDATE calendario SET estado='$campo' WHERE curso='$codcur' AND asigna='$csu' AND  fecha='$fecpru' AND estado=0"; 
	  $result = mysql_query($sql);
  }
  switch ($semestre) {
    case 1: switch ($nro) {
             case 1: $sql = "UPDATE prueba SET ind1='$campo', fecp1='$fecpru', des11='$desc' WHERE codcurp='$codcur' AND codsubsp='$codss'";  break 2;
             case 2: $sql = "UPDATE prueba SET ind2='$campo', fecp2='$fecpru', des12='$desc' WHERE codcurp='$codcur' AND codsubsp='$codss'";  break 2;
             case 3: $sql = "UPDATE prueba SET ind3='$campo', fecp3='$fecpru', des13='$desc' WHERE codcurp='$codcur' AND codsubsp='$codss'";  break 2;
             case 4: $sql = "UPDATE prueba SET ind4='$campo', fecp4='$fecpru', des14='$desc' WHERE codcurp='$codcur' AND codsubsp='$codss'";  break 2;
             case 5: $sql = "UPDATE prueba SET ind5='$campo', fecp5='$fecpru', des15='$desc' WHERE codcurp='$codcur' AND codsubsp='$codss'";  break 2;
             case 6: $sql = "UPDATE prueba SET ind6='$campo', fecp6='$fecpru', des16='$desc' WHERE codcurp='$codcur' AND codsubsp='$codss'";  break 2;
             case 7: $sql = "UPDATE prueba SET ind7='$campo', fecp7='$fecpru', des17='$desc' WHERE codcurp='$codcur' AND codsubsp='$codss'";  break 2;
             case 8: $sql = "UPDATE prueba SET ind8='$campo', fecp8='$fecpru', des18='$desc' WHERE codcurp='$codcur' AND codsubsp='$codss'";  break 2;
             case 9: $sql = "UPDATE prueba SET ind9='$campo', fecp9='$fecpru', des19='$desc' WHERE codcurp='$codcur' AND codsubsp='$codss'";  break 2;
            case 10: $sql = "UPDATE prueba SET ind0='$campo', fecp0='$fecpru', des10='$desc' WHERE codcurp='$codcur' AND codsubsp='$codss'";  break 2;
            case 11: $sql = "UPDATE prueba SET fecp1s='$fecpru' WHERE codcurp='$codcur' AND codsubsp='$codss'";  break 2;

            }
    case 2: switch ($nro) {
             case 1: $sql = "UPDATE prueba SET ind21='$campo', fecp21='$fecpru', des21='$desc' WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
             case 2: $sql = "UPDATE prueba SET ind22='$campo', fecp22='$fecpru', des22='$desc'	WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
             case 3: $sql = "UPDATE prueba SET ind23='$campo', fecp23='$fecpru', des23='$desc'	WHERE codcurp='$codcur' AND codsubsp='$codss'";	  break 2;
             case 4: $sql = "UPDATE prueba SET ind24='$campo', fecp24='$fecpru', des24='$desc'	WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
             case 5: $sql = "UPDATE prueba SET ind25='$campo', fecp25='$fecpru', des25='$desc'	WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
             case 6: $sql = "UPDATE prueba SET ind26='$campo', fecp26='$fecpru', des26='$desc' WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
             case 7: $sql = "UPDATE prueba SET ind27='$campo', fecp27='$fecpru', des27='$desc'	WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
             case 8: $sql = "UPDATE prueba SET ind28='$campo', fecp28='$fecpru', des28='$desc'	WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
             case 9: $sql = "UPDATE prueba SET ind29='$campo', fecp29='$fecpru', des29='$desc'	WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
            case 10: $sql = "UPDATE prueba SET ind20='$campo', fecp20='$fecpru', des20='$desc' WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
            case 11: $sql = "UPDATE prueba SET fecp2s='$fecpru' WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;

            }
    case 3: switch ($nro) {
             case 1: $sql = "UPDATE prueba SET ind31='$campo', fecp31='$fecpru', des31='$desc' WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
             case 2: $sql = "UPDATE prueba SET ind32='$campo', fecp32='$fecpru', des32='$desc'	WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
             case 3: $sql = "UPDATE prueba SET ind33='$campo', fecp33='$fecpru', des33='$desc'	WHERE codcurp='$codcur' AND codsubsp='$codss'";	  break 2;
             case 4: $sql = "UPDATE prueba SET ind34='$campo', fecp34='$fecpru', des34='$desc'	WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
             case 5: $sql = "UPDATE prueba SET ind35='$campo', fecp35='$fecpru', des35='$desc'	WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
             case 6: $sql = "UPDATE prueba SET ind36='$campo', fecp36='$fecpru', des36='$desc' WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
             case 7: $sql = "UPDATE prueba SET ind37='$campo', fecp37='$fecpru', des37='$desc'	WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
             case 8: $sql = "UPDATE prueba SET ind38='$campo', fecp38='$fecpru', des38='$desc'	WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
             case 9: $sql = "UPDATE prueba SET ind39='$campo', fecp39='$fecpru', des39='$desc'	WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
            case 10: $sql = "UPDATE prueba SET ind30='$campo', fecp30='$fecpru', des30='$desc' WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;
            case 11: $sql = "UPDATE prueba SET fecp3s='$fecpru' WHERE codcurp='$codcur' AND codsubsp='$codss'";   break 2;

            }
  }			
  $result = mysql_query($sql);

/*  echo $campo; echo '<br>';
  echo $cierre; echo '<br>';
  print $nro; echo '<br>';
  print $fecpru; echo '<br>';
  print $i; echo '<br>';*/
$conte='
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<SCRIPT language=JavaScript>
function abrir(){ //v3.0
  window.open(un,"stratos","scrollbars=yes,width=700,height=600");
}
</SCRIPT>
</head>

<body>
<table width="80%" border="0" cellspacing="0" cellpadding="0">
  <tr> 
    <td width="80%"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>'.$nomin.'</strong><br>
      <strong>Recepcion de notas Ingresadas</strong><br>
      Curso : '.$nomc.'<br>
      Subsector : '.$subse.'<br>
      Profesor : '.$nompro.'<br>
      Fecha: '.cambia_normal($fecpru).'<br>
      Numero de Nota: '.$nro;
	  if ($coe2 && $campo==1) $conte.= ' &nbsp;&nbsp;&nbsp;<< PRUEBA COEFICIENTE 2 >>';
	  $conte.= '<br>
      Descripción: '.$desc.'<br>
      Trimestre: '.$semestre.'<br>
      Usuario: '.$nombre.'<br>

      </font></td>
	  <td ><img name="insigni" src="http://www.zkuadrachile.cl/montemar/insi.gif" border="0">	  </td>
  </tr>
  <tr> 
	<table width="80%" border="2" align="center" cellspacing="0" cellpadding="0">
	<tr> 
    <td width="9%"><div align="center"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>&nbsp;Nro 
        Lista </strong></font></div></td>
    <td width="82%"><div align="left"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>&nbsp;Nombre 
        del Alumno</strong></font></div></td>
    <td width="9%"><div align="center"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>&nbsp;Nota</strong></font></div></td>
    </tr>
';
  for ($a=1;$a<$i;$a++){
     switch ($a) {
        case 1:  $codalu=$codalu1; if ($nrocon==1) $nota=$gota1; else $nota=concepto($gota1); break;
        case 2:  $codalu=$codalu2; if ($nrocon==1) $nota=$gota2; else $nota=concepto($gota2); break;
        case 3:  $codalu=$codalu3; if ($nrocon==1) $nota=$gota3; else $nota=concepto($gota3); break;
        case 4:  $codalu=$codalu4; if ($nrocon==1) $nota=$gota4; else $nota=concepto($gota4); break;
        case 5:  $codalu=$codalu5; if ($nrocon==1) $nota=$gota5; else $nota=concepto($gota5); break;
        case 6:  $codalu=$codalu6; if ($nrocon==1) $nota=$gota6; else $nota=concepto($gota6); break;
        case 7:  $codalu=$codalu7; if ($nrocon==1) $nota=$gota7; else $nota=concepto($gota7); break;
        case 8:  $codalu=$codalu8; if ($nrocon==1) $nota=$gota8; else $nota=concepto($gota8); break;
        case 9:  $codalu=$codalu9; if ($nrocon==1) $nota=$gota9; else $nota=concepto($gota9); break;
        case 10:  $codalu=$codalu10; if ($nrocon==1) $nota=$gota10; else $nota=concepto($gota10); break;
        case 11:  $codalu=$codalu11; if ($nrocon==1) $nota=$gota11; else $nota=concepto($gota11); break;
        case 12:  $codalu=$codalu12; if ($nrocon==1) $nota=$gota12; else $nota=concepto($gota12); break;
        case 13:  $codalu=$codalu13; if ($nrocon==1) $nota=$gota13; else $nota=concepto($gota13); break;
        case 14:  $codalu=$codalu14; if ($nrocon==1) $nota=$gota14; else $nota=concepto($gota14); break;
        case 15:  $codalu=$codalu15; if ($nrocon==1) $nota=$gota15; else $nota=concepto($gota15); break;
	    case 16:  $codalu=$codalu16; if ($nrocon==1) $nota=$gota16; else $nota=concepto($gota16); break;
  	    case 17:  $codalu=$codalu17; if ($nrocon==1) $nota=$gota17; else $nota=concepto($gota17); break;
	    case 18:  $codalu=$codalu18; if ($nrocon==1) $nota=$gota18; else $nota=concepto($gota18); break;
	    case 19:  $codalu=$codalu19; if ($nrocon==1) $nota=$gota19; else $nota=concepto($gota19); break;
	    case 20:  $codalu=$codalu20; if ($nrocon==1) $nota=$gota20; else $nota=concepto($gota20); break;
	    case 21:  $codalu=$codalu21; if ($nrocon==1) $nota=$gota21; else $nota=concepto($gota21); break;
	    case 22:  $codalu=$codalu22; if ($nrocon==1) $nota=$gota22; else $nota=concepto($gota22); break;
	    case 23:  $codalu=$codalu23; if ($nrocon==1) $nota=$gota23; else $nota=concepto($gota23); break;
	    case 24:  $codalu=$codalu24; if ($nrocon==1) $nota=$gota24; else $nota=concepto($gota24); break;
	    case 25:  $codalu=$codalu25; if ($nrocon==1) $nota=$gota25; else $nota=concepto($gota25); break;
	    case 26:  $codalu=$codalu26; if ($nrocon==1) $nota=$gota26; else $nota=concepto($gota26); break;
	    case 27:  $codalu=$codalu27; if ($nrocon==1) $nota=$gota27; else $nota=concepto($gota27); break;
	    case 28:  $codalu=$codalu28; if ($nrocon==1) $nota=$gota28; else $nota=concepto($gota28); break;
	    case 29:  $codalu=$codalu29; if ($nrocon==1) $nota=$gota29; else $nota=concepto($gota29); break;
	    case 30:  $codalu=$codalu30; if ($nrocon==1) $nota=$gota30; else $nota=concepto($gota30); break;
	    case 31:  $codalu=$codalu31; if ($nrocon==1) $nota=$gota31; else $nota=concepto($gota31); break;
	    case 32:  $codalu=$codalu32; if ($nrocon==1) $nota=$gota32; else $nota=concepto($gota32); break;
	    case 33:  $codalu=$codalu33; if ($nrocon==1) $nota=$gota33; else $nota=concepto($gota33); break;
	    case 34:  $codalu=$codalu34; if ($nrocon==1) $nota=$gota34; else $nota=concepto($gota34); break;
	    case 35:  $codalu=$codalu35; if ($nrocon==1) $nota=$gota35; else $nota=concepto($gota35); break;
	    case 36:  $codalu=$codalu36; if ($nrocon==1) $nota=$gota36; else $nota=concepto($gota36); break;
	    case 37:  $codalu=$codalu37; if ($nrocon==1) $nota=$gota37; else $nota=concepto($gota37); break;
	    case 38:  $codalu=$codalu38; if ($nrocon==1) $nota=$gota38; else $nota=concepto($gota38); break;
	    case 39:  $codalu=$codalu39; if ($nrocon==1) $nota=$gota39; else $nota=concepto($gota39); break;
	    case 40:  $codalu=$codalu40; if ($nrocon==1) $nota=$gota40; else $nota=concepto($gota40); break;				  
	    case 41:  $codalu=$codalu41; if ($nrocon==1) $nota=$gota41; else $nota=concepto($gota41); break;				  
	    case 42:  $codalu=$codalu42; if ($nrocon==1) $nota=$gota42; else $nota=concepto($gota42); break;				  
	    case 43:  $codalu=$codalu43; if ($nrocon==1) $nota=$gota43; else $nota=concepto($gota43); break;				  
	    case 44:  $codalu=$codalu44; if ($nrocon==1) $nota=$gota44; else $nota=concepto($gota44); break;				  
	    case 45:  $codalu=$codalu45; if ($nrocon==1) $nota=$gota45; else $nota=concepto($gota45); break;				  
	    case 46:  $codalu=$codalu46; if ($nrocon==1) $nota=$gota46; else $nota=concepto($gota46); break;				  
	    case 47:  $codalu=$codalu47; if ($nrocon==1) $nota=$gota47; else $nota=concepto($gota47); break;				  
	    case 48:  $codalu=$codalu48; if ($nrocon==1) $nota=$gota48; else $nota=concepto($gota48); break;				  
	    case 49:  $codalu=$codalu49; if ($nrocon==1) $nota=$gota49; else $nota=concepto($gota49); break;				  
	    case 50:  $codalu=$codalu50; if ($nrocon==1) $nota=$gota50; else $nota=concepto($gota50); break;				  
		
     }
 	  $sqlalu = "SELECT * FROM alumnos WHERE iden_al='$codalu'"; 
	  $ralu=mysql_db_query($base,$sqlalu);
	  $falu=mysql_fetch_array($ralu);
	  $lista=$falu["nrolis_al"];
	  $alum=$falu["apell_al"].' '.$falu["apmat_al"].', '.$falu["nomb_al"];

	  $conte .='
    <tr> 	  
    <td><div align="center"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">'.$lista.'</font></div></td>
    <td><div align="left"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;&nbsp;'.$alum.'</font></div></td>
    <td><div align="center"><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">';
	if ($nrocon==1) $conte.=sprintf("%1.1f",$nota);
	else $conte.=concepto_al($nota);
	$conte.='</font></div></td> </tr>  ';	  
     switch ($semestre) { 
      case 1:  switch ($nro) {
                 case 1: $sql = "UPDATE libro SET nota1='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 2: $sql = "UPDATE libro SET nota2='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 3: $sql = "UPDATE libro SET nota3='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 4: $sql = "UPDATE libro SET nota4='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 5: $sql = "UPDATE libro SET nota5='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 6: $sql = "UPDATE libro SET nota6='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 7: $sql = "UPDATE libro SET nota7='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 8: $sql = "UPDATE libro SET nota8='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 9: $sql = "UPDATE libro SET nota9='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                case 10: $sql = "UPDATE libro SET nota0='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                case 11: $sql = "UPDATE libro SET nota1s='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;

			   }
      case 2:  switch ($nro) {
                 case 1: $sql = "UPDATE libro SET nota21='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 2: $sql = "UPDATE libro SET nota22='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 3: $sql = "UPDATE libro SET nota23='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 4: $sql = "UPDATE libro SET nota24='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 5: $sql = "UPDATE libro SET nota25='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 6: $sql = "UPDATE libro SET nota26='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 7: $sql = "UPDATE libro SET nota27='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 8: $sql = "UPDATE libro SET nota28='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 9: $sql = "UPDATE libro SET nota29='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                case 10: $sql = "UPDATE libro SET nota20='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                case 11: $sql = "UPDATE libro SET nota2s='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;

			   }
      case 3:  switch ($nro) {
                 case 1: $sql = "UPDATE libro SET nota31='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 2: $sql = "UPDATE libro SET nota32='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 3: $sql = "UPDATE libro SET nota33='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 4: $sql = "UPDATE libro SET nota34='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 5: $sql = "UPDATE libro SET nota35='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 6: $sql = "UPDATE libro SET nota36='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 7: $sql = "UPDATE libro SET nota37='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 8: $sql = "UPDATE libro SET nota38='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                 case 9: $sql = "UPDATE libro SET nota39='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                case 10: $sql = "UPDATE libro SET nota30='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;
                case 11: $sql = "UPDATE libro SET nota3s='$nota' WHERE codcurl='$codcur' AND codsubsl='$codss' AND codalul='$codalu'";  break 2;

			   }
     }
     $result = mysql_query($sql);
  }
  $conte.='</table></tr>
	<tr> 
	<br><table width="70%" border="1" align="center" cellspacing="0" cellpadding="0">
	<tr> 
    <td ><div align="center"><font color="#000066" size="1" face="Verdana, Arial, Helvetica, sans-serif">
	Señor Coordinador : Esta prueba y sus notas se encuentras cerradas, para solicitar un revisión  de esta Prueba haga click en el siguiente link
	<br><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><a href="http://www.zkuadrachile.cl/montemar/logcoordi.php?usu='.$cdu.'&te='.$tipoe.'&cn='.$nmb.'&le='.$ltr.'&cs='.$codss.'&nr='.$nro.'">
	Solicito una revision de la Prueba</a></font><br>&nbsp;<br>
	</table></tr>
		<tr> 
    <td >&nbsp;
		<tr> 
    <td >&nbsp;

  </table></body></html>';  
} // fin de coef2
$host = $_SERVER["SERVER_NAME"]; 
$info='info@'.substr($host,4);

$mail1 ='Colegio Montemar - Reñaca<'.$mailaca.'>,';
$mail2 ='Colegio Montemar - Reñaca<'.$coordina.'>';
$mail3 ='Sub-director Colegio Montemar <cparraencina@terra.cl>';

$asun='Notas - '.$nomc.' :'.substr($subse,0,35).'  --> Nota ['.$nro.']';

$head  = "From: Colegio Montemar - Reñaca <&nbsp;>\n"; 
$head .= "MIME-Version: 1.0\n"; 
$head .= "Content-type: text/html;charset=iso-8859-1\r\n"; 

mail($mail1,$asun,$conte,$head);

if ($campo) { 
	mail($mail2,$asun,$conte,$head); 
	mail($mail3,$asun,$conte,$head); 
}

if ($cacho==1)  header ("Location: ingnotasup.php");
else if ($cris==0) header ("Location: ingnotapro.php?cris=0&prs=$prs");
     else header ("Location: ingnotapro.php?cris=1&prs=$prs");
	 
?>
