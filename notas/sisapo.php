<?php session_start(); 
if (!session_is_registered('usu')) { 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="index.php"';
   echo '</script>';
   echo '</head>';

} 
include('sqlconect.php');include('fecha.php');

$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$tit=$row["nomb1"].' - '.$row["cdad1"];

$ssql = "SELECT * FROM usuarios WHERE iden='$usu'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$coo=$row["coordi"];

function vernota($vec,$nro,$sem,$nco) {
switch ($sem) {
  case 1: switch ($nro) {
           case 1: if ($nco==1) $nota=$vec["nota1"]; else $nota=concepto($vec["nota1"]); break 2;
           case 2: if ($nco==1) $nota=$vec["nota2"]; else $nota=concepto($vec["nota2"]); break 2;
           case 3: if ($nco==1) $nota=$vec["nota3"]; else $nota=concepto($vec["nota3"]); break 2;
           case 4: if ($nco==1) $nota=$vec["nota4"]; else $nota=concepto($vec["nota4"]); break 2;
           case 5: if ($nco==1) $nota=$vec["nota5"]; else $nota=concepto($vec["nota5"]); break 2;
           case 6: if ($nco==1) $nota=$vec["nota6"]; else $nota=concepto($vec["nota6"]); break 2;
           case 7: if ($nco==1) $nota=$vec["nota7"]; else $nota=concepto($vec["nota7"]); break 2;
           case 8: if ($nco==1) $nota=$vec["nota8"]; else $nota=concepto($vec["nota8"]); break 2;
           case 9: if ($nco==1) $nota=$vec["nota9"]; else $nota=concepto($vec["nota9"]); break 2;
           case 10: if ($nco==1) $nota=$vec["nota0"]; else $nota=concepto($vec["nota0"]); break 2;
  		  }
  case 2: switch ($nro) {
           case 1: if ($nco==1) $nota=$vec["nota21"]; else $nota=concepto($vec["nota21"]); break 2;
           case 2: if ($nco==1) $nota=$vec["nota22"]; else $nota=concepto($vec["nota22"]); break 2;
           case 3: if ($nco==1) $nota=$vec["nota23"]; else $nota=concepto($vec["nota23"]); break 2;
           case 4: if ($nco==1) $nota=$vec["nota24"]; else $nota=concepto($vec["nota24"]); break 2;
           case 5: if ($nco==1) $nota=$vec["nota25"]; else $nota=concepto($vec["nota25"]); break 2;
           case 6: if ($nco==1) $nota=$vec["nota26"]; else $nota=concepto($vec["nota26"]); break 2;
           case 7: if ($nco==1) $nota=$vec["nota27"]; else $nota=concepto($vec["nota27"]); break 2;
           case 8: if ($nco==1) $nota=$vec["nota28"]; else $nota=concepto($vec["nota28"]); break 2;
           case 9: if ($nco==1) $nota=$vec["nota29"]; else $nota=concepto($vec["nota29"]); break 2;
           case 10: if ($nco==1) $nota=$vec["nota20"]; else $nota=concepto($vec["nota20"]); break 2;
  		  }
  case 3: switch ($nro) {
           case 1: if ($nco==1) $nota=$vec["nota31"]; else $nota=concepto($vec["nota31"]); break 2;
           case 2: if ($nco==1) $nota=$vec["nota32"]; else $nota=concepto($vec["nota32"]); break 2;
           case 3: if ($nco==1) $nota=$vec["nota33"]; else $nota=concepto($vec["nota33"]); break 2;
           case 4: if ($nco==1) $nota=$vec["nota34"]; else $nota=concepto($vec["nota34"]); break 2;
           case 5: if ($nco==1) $nota=$vec["nota35"]; else $nota=concepto($vec["nota35"]); break 2;
           case 6: if ($nco==1) $nota=$vec["nota36"]; else $nota=concepto($vec["nota36"]); break 2;
           case 7: if ($nco==1) $nota=$vec["nota37"]; else $nota=concepto($vec["nota37"]); break 2;
           case 8: if ($nco==1) $nota=$vec["nota38"]; else $nota=concepto($vec["nota38"]); break 2;
           case 9: if ($nco==1) $nota=$vec["nota39"]; else $nota=concepto($vec["nota39"]); break 2;
           case 10: if ($nco==1) $nota=$vec["nota30"]; else $nota=concepto($vec["nota30"]); break 2;
  		  }

}
return $nota;
}

?>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title><?php echo $tit ?></title>
<style >
BODY { 
	SCROLLBAR-FACE-COLOR: #818f9a; MARGIN: 1px; SCROLLBAR-HIGHLIGHT-COLOR: #818f9a; SCROLLBAR-SHADOW-COLOR: #818f9a; SCROLLBAR-3DLIGHT-COLOR: #666666; SCROLLBAR-ARROW-COLOR: #ffffff; SCROLLBAR-TRACK-COLOR: #a0a0a0; SCROLLBAR-DARKSHADOW-COLOR: #666666; BACKGROUND-COLOR: #ffffff;
}
.borde {
	border: 1px solid #000066;
	cursor: auto;
}
.borde1 {
	cursor: auto;
	border-top-width: 1px;
	border-right-width: 1px;
	border-bottom-width: 1px;
	border-left-width: 1px;
	border-top-style: solid;
	border-right-style: solid;
	border-bottom-style: none;
	border-left-style: solid;
	border-top-color: #923e4d;
	border-right-color: #923e4d;
	border-left-color: #923e4d;
}

.Estilo2 {
	font-size: 10px;
	color: #000066;
	font-family: Verdana, Arial, sans-serif;
}
.Es1 {
	font-size: 11px;
	color: #ffffff;
	font-family: Arial, Helvetica, sans-serif;
	text-decoration: none;
	text-transform: capitalize;
	border-right-width: 1px;
	border-right-style: solid;
	border-right-color: #923e4d;
	border-bottom-width: 1px;
	border-bottom-style: solid;
	border-bottom-color: #923e4d;

}
.Es2 {
	font-size: 11px;
	color: #46436D;
	font-family: Arial, Helvetica, sans-serif;
	text-decoration: none;
	border-bottom-style: none;
	text-transform: capitalize;
	background-color: #BCB9D7;
		border-right-width: 1px;
	border-right-style: solid;
	border-right-color: #923e4d;

}
.es3 {
	font-size: 10px;
	color: #46436D;
	font-family: Arial, Helvetica, sans-serif;
	text-decoration: none;
	text-transform: capitalize;
}
.es4 {
	font-size: 11px;
	color: #46436D;
	font-family: Arial, Helvetica, sans-serif;
	text-decoration: none;
	text-transform: capitalize;
}
.es5 {
	font-size: 11px;
	color: #46436D;
	font-family: Arial, Helvetica, sans-serif;
	text-decoration: none;
	text-transform: capitalize;
	background-color: #D5D2E6;
}
.borde2 {
		font-size: 11px;
	color: #46436D;
	font-family: Arial, Helvetica, sans-serif;
	text-decoration: none;
	border-bottom-style: none;
	text-transform: capitalize;
	background-color: #BCB9D7;

	cursor: auto;
	border-top-width: 1px;
	border-right-width: 1px;
	border-bottom-width: 1px;
	border-left-width: 1px;
	border-top-style: none;
	border-right-style: solid;
	border-bottom-style: solid;
	border-left-style: solid;
	border-right-color: #923e4d;
	border-bottom-color: #923e4d;
	border-left-color: #923e4d;
}
</style>
<script language="JavaScript" type="text/JavaScript">
var UNOImg = new Image();
	UNOImg.src = "uno.gif";
var DOSImg = new Image();
	DOSImg.src = "dos.gif";
	
function showLevel( _levelId, _imgId )
{
    var thisLevel = document.getElementById( _levelId );
    var thisImg = document.getElementById( _imgId );
    
    if (thisLevel.style.display == "none") 
    {
	thisLevel.style.display = "block";
	thisImg.src = DOSImg.src;	
   }
    else 
    {
	hideLevel( _levelId, _imgId);
    }
}
function hideLevel( _levelId, _imgId ) {
	var thisLevel = document.getElementById( _levelId );
	var thisImg = document.getElementById( _imgId );
	thisLevel.style.display = "none";
	thisImg.src = UNOImg.src;
}
function hideLevel2( _levelId) {
	var thisLevel = document.getElementById( _levelId );
	thisLevel.style.display = "none";
}
	
function showLevel2( _levelId)
{
    var thisLevel = document.getElementById( _levelId );
    if (thisLevel.style.display == "none") 
    {
	thisLevel.style.display = "block";
    }
    else 
    {   
	hideLevel2( _levelId);
    }
}
	

</script>

</head>

<body>
<table width="790" border="0" align="center" cellpadding="0" cellspacing="0" class="borde">
  <tr>
    <td><img src="sisup.jpg" width="790" height="130"></td>
  </tr>
  <tr bgcolor="#C6E3E1">
    <td height="34" class="Estilo2">&nbsp;&nbsp;&nbsp;&nbsp;Sr. : <? echo $nombre ?></td>
  </tr>
  <tr bgcolor="#C6E3E1">
    <td><table width="98%" border="0" align="center" cellpadding="0" cellspacing="0" bgcolor="#7A75AC" class="borde1">
      <tr>
<?
$sSQL="Select * From alumnos Where rutapo_al='$rutusu' Order By codcur_al ";
$result=mysql_db_query($base,$sSQL);
$cal=1;
while ($row=mysql_fetch_array($result)){
	if ($cal==1) { $esti='Es2'; $aluini=$row["iden_al"]; } else $esti='Es1';
	echo '<td width="20%" align="center" class="'.$esti.'">'.strtolower($row["nomb_al"]).'</td>'; ++$cal;
}
for ($aa=$cal; $aa<6; ++$aa) {
	echo '<td width="20%" align="center" class="Es1">&nbsp;</td>';
}
   
?>  
    </table></td>
  </tr>
  <tr bgcolor="#C6E3E1">
    <td><? 
$ssql = "SELECT * FROM alumnos WHERE iden_al='$aluini'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$nalu=$row["nomb_al"].' '.$row["apell_al"].' '.$row["apmat_al"]; 
$rut=$row["rut_al"];
$fecnac=cambia_normal($row["fecnac_al"]);
$fecing=cambia_normal($row["fecing_al"]);
$cur=$row["codcur_al"];
$cte=substr($cur,0,strpos($cur,'-'));
$cnc=substr($cur,strpos($cur,'-')+1,1);
$cle=substr($cur,strpos($cur,'-')+2,1);
if ($row["sexo_al"]=='M') $sex='Masculino'; else $sex='Femenino';
$mai=$row["mailalu"];
$mat=$row["matr_lu"];
$comu=$row["com_al"];
$com2=$row["comaca_al"];
$cursql = "SELECT * FROM cursos WHERE coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'"; 
$rescur=mysql_db_query($base,$cursql);
$rcur=mysql_fetch_array($rescur);
$nmc=$rcur["nom_c"];
$prj=$rcur["prjecu_c"];

$SQLcom="Select * From profesor WHERE cod_pr='$prj'";
$rescom=mysql_db_query($base,$SQLcom);
$rowcom=mysql_fetch_array($rescom);
$nprj=$rowcom["nom_pr"].' '.$rowcom["appat_pr"].' '.$rowcom["apmat_pr"];

$SQLcom="Select * From comunas WHERE recod='$comu'";
$rescom=mysql_db_query($base,$SQLcom);
$rowcom=mysql_fetch_array($rescom);
$comu=$rowcom["regcomc"];
$SQLcom="Select * From comunas WHERE recod='$com2'";
$rescom=mysql_db_query($base,$SQLcom);
$rowcom=mysql_fetch_array($rescom);
$com2=$rowcom["regcomc"];

	?>
	<table width="98%" border="0" align="center" cellpadding="2" cellspacing="0"  class="borde2">
      <tr  valign="top">
        <td width="50%">Nombre  : <strong><? echo strtolower($nalu); ?></strong><br>
		Profesor Jefe : <strong><? echo strtolower($nprj); ?></strong>
		</td>
        <td >Curso :  <strong><? echo $nmc ?></strong></td>
        <td rowspan="2" align="right" valign="top"><?
		if (file_exists('images/'.$imagen)&& $imagen) echo '<img src="images/'.$imagen.'" borde=0>';
		else echo '<img src="images/insignia.gif" borde=0>';
		?> </td>
      </tr>
      <tr valign="top">
        <td valign="top" colspan="2" class="es4" ><strong>Datos Personales del Alumno</strong>
		<table width="98%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td class="es3">RUT : <strong><? echo $rut; ?></strong></td>
            <td class="es3">F. Nacimiento : <strong><? echo $fecnac; ?></strong></td>
            <td class="es3">Sexo : <strong><? echo $sex; ?></strong> </td>
          </tr>
          <tr>
            <td class="es3">email :  <strong><? echo $mai; ?></strong></td>
            <td class="es3">Matricula :  <strong><? echo $mat ?></strong></td>
            <td class="es3">F. ingreso : <strong><? echo $fecing ?></strong></td>
          </tr>
          <tr>
            <td class="es3">Dirección :  <strong><? echo strtolower($row["diraca_al"]); ?></strong></td>
            <td class="es3">Sector :  <strong><? echo $com2; ?></strong></td>
            <td class="es3">Fono : <strong><? echo $row["fono_al"]; ?></strong></td>
          </tr>
          <tr>
            <td colspan="3" class="es4"><strong>Datos del Papá </strong></td>
          </tr>
          <tr>
            <td class="es3"><strong><? echo strtolower($row["nompad_al"]); ?></strong></td>
            <td class="es3"><strong><? echo $row["rutpad_al"]; ?></strong></td>
            <td class="es3"> </td>
          </tr>
          <tr>
            <td colspan="3" class="es4"><strong>Datos de la Mamá </strong></td>
          </tr>
          <tr>
            <td class="es3"><strong><? echo strtolower($row["nommad_al"]); ?></strong></td>
            <td class="es3"><strong><? echo $row["rutmad_al"]; ?></strong></td>
            <td class="es3"></td>
          </tr>
        </table>		</td>
      </tr>
      <tr valign="top">
        <td valign="top" colspan="3" class="es4" >
<? 
$codcur=$cte.'-'.$cnc.$cle;
$cgr=$cnc;
$seme=$semestre;
$codalu=$aluini;
include "nominapo.php";		
?>

		</td>
      </tr>
      <tr valign="top">
        <td valign="top" colspan="3" class="es4" >&nbsp;</td>
      </tr>
    </table></td>
  </tr>
  <tr bgcolor="#C6E3E1">
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
