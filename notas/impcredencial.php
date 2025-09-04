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
<title>Emision de Credenciales</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<STYLE>
 H1.SaltoDePagina
 {
     PAGE-BREAK-AFTER: always
 }
.Es1 {
	font-family: Verdana, Arial, sans-serif;
	font-size: 11px;
	color: #4B4774;
}
.Es2 {
	font-family: Verdana, Arial, sans-serif;
	font-size: 10px;
	color: #4B4774;
}
.Es3 {
	font-family: Verdana, Arial, sans-serif;
	font-size: 9px;
	color: #4B4774;
	font-weight: bold;
}
.Echi {
	font-family: Verdana, Arial, sans-serif;
	font-size: 6px;
}
.borde {
	cursor: auto;
	border-top-width: 1px;
	border-right-width: 0px;
	border-bottom-width: 1px;
	border-left-width: 1px;
	border-top-style: solid;
	border-right-style: none;
	border-bottom-style: solid;
	border-left-style: solid;
	border-top-color: #000066;
	border-bottom-color: #000066;
	border-left-color: #000066;
}

.borde1 {
	border: 1px solid #000066;
	cursor: auto;
}
</STYLE>
</head>

<BODY leftMargin=0 topMargin=0 rightmargin="0" bottommargin="0" marginwidth="0" marginheight="0">

<?php
 define (__TRACE_ENABLED__, false);
 define (__DEBUG_ENABLED__, false);
								   
 require("barcode.php");		   
 require("i25object.php");
 require("c39object.php");
 require("c128aobject.php");
 require("c128bobject.php");
 require("c128cobject.php");

include('sqlconect.php');include('fecha.php');

$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nomin=$rowin["nomb1"];
$dirin=$rowin["dire1"];
$comin=$rowin["cmna1"];
$fecsem=$rowin["fecsem2"];

$paso=1;

echo '<table border="0" cellpadding="0"  cellspacing="0">';

for ($a=1;$a<$co;$a++){
     switch ($a) {
        case 1:   $codalu=$codalu1;  if (isset($che1))$nro=$che1; else $nro=0; break;
        case 2:   $codalu=$codalu2;  if (isset($che2))$nro=$che2; else $nro=0; break;
        case 3:   $codalu=$codalu3;  if (isset($che3))$nro=$che3; else $nro=0; break;
        case 4:   $codalu=$codalu4;  if (isset($che4))$nro=$che4; else $nro=0; break;
        case 5:   $codalu=$codalu5;  if (isset($che5))$nro=$che5; else $nro=0; break;
        case 6:   $codalu=$codalu6;  if (isset($che6))$nro=$che6; else $nro=0; break;
        case 7:   $codalu=$codalu7;  if (isset($che7))$nro=$che7; else $nro=0; break;
        case 8:   $codalu=$codalu8;  if (isset($che8))$nro=$che8; else $nro=0; break;
        case 9:   $codalu=$codalu9;  if (isset($che9))$nro=$che9; else $nro=0; break;
        case 10:  $codalu=$codalu10; if (isset($che10))$nro=$che10; else $nro=0; break;
        case 11:  $codalu=$codalu11; if (isset($che11))$nro=$che11; else $nro=0; break;
        case 12:  $codalu=$codalu12; if (isset($che12))$nro=$che12; else $nro=0; break;
        case 13:  $codalu=$codalu13; if (isset($che13))$nro=$che13; else $nro=0; break;
        case 14:  $codalu=$codalu14; if (isset($che14))$nro=$che14; else $nro=0; break;
        case 15:  $codalu=$codalu15; if (isset($che15))$nro=$che15; else $nro=0; break;
	    case 16:  $codalu=$codalu16; if (isset($che16))$nro=$che16; else $nro=0; break;
  	    case 17:  $codalu=$codalu17; if (isset($che17))$nro=$che17; else $nro=0; break;
	    case 18:  $codalu=$codalu18; if (isset($che18))$nro=$che18; else $nro=0; break;
	    case 19:  $codalu=$codalu19; if (isset($che19))$nro=$che19; else $nro=0; break;
	    case 20:  $codalu=$codalu20; if (isset($che20))$nro=$che20; else $nro=0; break;
	    case 21:  $codalu=$codalu21; if (isset($che21))$nro=$che21; else $nro=0; break;
	    case 22:  $codalu=$codalu22; if (isset($che22))$nro=$che22; else $nro=0; break;
	    case 23:  $codalu=$codalu23; if (isset($che23))$nro=$che23; else $nro=0; break;
	    case 24:  $codalu=$codalu24; if (isset($che24))$nro=$che24; else $nro=0; break;
	    case 25:  $codalu=$codalu25; if (isset($che25))$nro=$che25; else $nro=0; break;
	    case 26:  $codalu=$codalu26; if (isset($che26))$nro=$che26; else $nro=0; break;
	    case 27:  $codalu=$codalu27; if (isset($che27))$nro=$che27; else $nro=0; break;
	    case 28:  $codalu=$codalu28; if (isset($che28))$nro=$che28; else $nro=0; break;
	    case 29:  $codalu=$codalu29; if (isset($che29))$nro=$che29; else $nro=0; break;
	    case 30:  $codalu=$codalu30; if (isset($che30))$nro=$che30; else $nro=0; break;
	    case 31:  $codalu=$codalu31; if (isset($che31))$nro=$che31; else $nro=0; break;
	    case 32:  $codalu=$codalu32; if (isset($che32))$nro=$che32; else $nro=0; break;
	    case 33:  $codalu=$codalu33; if (isset($che33))$nro=$che33; else $nro=0; break;
	    case 34:  $codalu=$codalu34; if (isset($che34))$nro=$che34; else $nro=0; break;
	    case 35:  $codalu=$codalu35; if (isset($che35))$nro=$che35; else $nro=0; break;
	    case 36:  $codalu=$codalu36; if (isset($che36))$nro=$che36; else $nro=0; break;
	    case 37:  $codalu=$codalu37; if (isset($che37))$nro=$che37; else $nro=0; break;
	    case 38:  $codalu=$codalu38; if (isset($che38))$nro=$che38; else $nro=0; break;
	    case 39:  $codalu=$codalu39; if (isset($che39))$nro=$che39; else $nro=0; break;
	    case 40:  $codalu=$codalu40; if (isset($che40))$nro=$che40; else $nro=0; break;				  
	    case 41:  $codalu=$codalu41; if (isset($che41))$nro=$che41; else $nro=0; break;				  
	    case 42:  $codalu=$codalu42; if (isset($che42))$nro=$che42; else $nro=0; break;				  
	    case 43:  $codalu=$codalu43; if (isset($che43))$nro=$che43; else $nro=0; break;				  
	    case 44:  $codalu=$codalu44; if (isset($che44))$nro=$che44; else $nro=0; break;				  
	    case 45:  $codalu=$codalu45; if (isset($che45))$nro=$che45; else $nro=0; break;				  
	    case 46:  $codalu=$codalu46; if (isset($che46))$nro=$che46; else $nro=0; break;				  
	    case 47:  $codalu=$codalu47; if (isset($che47))$nro=$che47; else $nro=0; break;				  
	    case 48:  $codalu=$codalu48; if (isset($che48))$nro=$che48; else $nro=0; break;				  
	    case 49:  $codalu=$codalu49; if (isset($che49))$nro=$che49; else $nro=0; break;				  
	    case 50:  $codalu=$codalu50; if (isset($che50))$nro=$che50; else $nro=0; break;				  
	    case 51:  $codalu=$codalu51; if (isset($che51))$nro=$che51; else $nro=0; break;				  
	    case 52:  $codalu=$codalu52; if (isset($che52))$nro=$che52; else $nro=0; break;				  
	    case 53:  $codalu=$codalu53; if (isset($che53))$nro=$che53; else $nro=0; break;				  
	    case 54:  $codalu=$codalu54; if (isset($che54))$nro=$che54; else $nro=0; break;				  
	    case 55:  $codalu=$codalu55; if (isset($che55))$nro=$che55; else $nro=0; break;				  
     }
	 if ($nro==1) {
	 	 //echo $a.' '.$codalu.' '.'<br>';
	     if ($paso>1) {echo '<H1 class=SaltoDePagina> </H1>'; }
		 ++$paso;

		 $ssql = "SELECT * FROM alumnos WHERE iden_al='$codalu'"; 
		 $result=mysql_db_query($base,$ssql);
		 $row=mysql_fetch_array($result);

		 $rutt=$row["rut_al"];
		 //number_format($a ,2 , "," ,".")
		 $rutt=substr($rutt,0,strpos($rutt,'-')).substr($rutt,strpos($rutt,'-')+1);
		 //echo $rutt;
   	 	 $apell=$row["apell_al"].' '.$row["apmat_al"];
		 $imagen=$row["imagen"];

		 
 	     $prsql="SELECT * FROM cursos where coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
         $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
	 	 $nmc=$rpr["nom_c"]; $codp=$rpr["prjecu_c"];
		 

 	     $prsql="SELECT * FROM profesor where cod_pr='$codp'";
         $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
echo '<tr ><td class="borde" align="right" valign="top">

<table border="0" cellpadding="0" cellspacing="0" width="350">
  <tr>
   <td colspan="5"><img name="credencial1_r1_c1" src="credup/credencial1_r1_c1.gif" width="350" height="37" border="0" id="credencial1_r1_c1" alt="" /></td>
   <td><img src="credup/spacer.gif" width="1" height="37" border="0" alt="" /></td>
  </tr>
  <tr>
   <td rowspan="4"><img name="credencial1_r2_c1" src="credup/credencial1_r2_c1.gif" width="7" height="173" border="0" id="credencial1_r2_c1" alt="" /></td>
   <td  align="center" valign="top" rowspan="2"><img src="images/'.$imagen.'" width="110" height="146"/></td>
   <td colspan="3"><img name="credencial1_r2_c3" src="credup/credencial1_r2_c3.gif" width="233" height="100" border="0" id="credencial1_r2_c3" alt="" /></td>
   <td><img src="credup/spacer.gif" width="1" height="100" border="0" alt="" /></td>
  </tr>
  <tr>
   <td rowspan="3"><img name="credencial1_r3_c3" src="credup/credencial1_r3_c3.gif" width="14" height="73" border="0" id="credencial1_r3_c3" alt="" /></td>
   <td rowspan="2"  valign="top" background="credup/credencial1_r3_c4.gif"><span class="Es1">'.$row["nomb_al"].'</span><br><span class="Es2">'.$apell.'<br>';		 $rdd=$row["rut_al"];
		 //number_format($a ,2 , "," ,".")
		 echo number_format(substr($rdd,0,strpos($rdd,'-')),0 , "," ,".").substr($rdd,strpos($rdd,'-'));
echo '</span><br><span class="Es3">ALUMNO</span></td>
   <td rowspan="3"><img name="credencial1_r3_c5" src="credup/credencial1_r3_c5.gif" width="5" height="73" border="0" id="credencial1_r3_c5" alt="" /></td>
   <td><img src="credup/spacer.gif" width="1" height="46" border="0" alt="" /></td>
  </tr>
  <tr>
   <td rowspan="2"><img name="credencial1_r4_c2" src="credup/credencial1_r4_c2.gif" width="110" height="27" border="0" id="credencial1_r4_c2" alt="" /></td>
   <td><img src="credup/spacer.gif" width="1" height="4" border="0" alt="" /></td>
  </tr>
  <tr>
   <td><img name="credencial1_r5_c4" src="credup/credencial1_r5_c4.gif" width="214" height="23" border="0" id="credencial1_r5_c4" alt="" /></td>
   <td><img src="credup/spacer.gif" width="1" height="23" border="0" alt="" /></td>
  </tr>
</table>
</td>				';
		 echo '<td class="borde1"  align="left" valign="top">

<table border="0" cellpadding="0" cellspacing="0" width="350">
  <tr>
   <td colspan="3"><img name="credencial2_r1_c1" src="crededown/credencial2_r1_c1.gif" width="350" height="75" border="0" id="credencial2_r1_c1" alt="" /></td>
   <td><img src="crededown/spacer.gif" width="1" height="75" border="0" alt="" /></td>
  </tr>
  <tr>
   <td rowspan="2"><img name="credencial2_r2_c1" src="crededown/credencial2_r2_c1.gif" width="5" height="135" border="0" id="credencial2_r2_c1" alt="" /></td>
   <td align="center" valign="top" background="crededown/credencial2_r2_c2.gif"><br>';
//////
/* Default value */
$output   = "jpeg"; 
$drawtext   = "on"; 
$stretchtext   = "on"; 
$border   = "on"; 
$barcode  = $rutt; //"0123456789";
$type     = "C128A";
$width    = "220";
$height   = "100";
$xres     = "1";
$font     = "5";
/*********************************/ 
									
if (isset($barcode) && strlen($barcode)>0) {    
  $style  = BCS_ALIGN_CENTER;					       
  $style |= ($output  == "png" ) ? BCS_IMAGE_PNG  : 0; 
  $style |= ($output  == "jpeg") ? BCS_IMAGE_JPEG : 0; 
  $style |= ($border  == "on"  ) ? BCS_BORDER 	  : 0; 
  $style |= ($drawtext== "on"  ) ? BCS_DRAW_TEXT  : 0; 
  $style |= ($stretchtext== "on" ) ? BCS_STRETCH_TEXT  : 0; 
  $style |= ($negative== "on"  ) ? BCS_REVERSE_COLOR  : 0; 
  
  switch ($type)
  {
    case "I25":
			  $obj = new I25Object(250, 120, $style, $barcode);
			  break;
    case "C39":
			  $obj = new C39Object(250, 120, $style, $barcode);
			  break;
    case "C128A":
			  $obj = new C128AObject(250, 120, $style, $barcode);
			  break;
    case "C128B":
			  $obj = new C128BObject(250, 120, $style, $barcode);
			  break;
    case "C128C":
                          $obj = new C128CObject(250, 120, $style, $barcode);
			  break;
	default:
			$obj = false;
  }
  if ($obj) {
     if ($obj->DrawObject($xres)) {
         echo "<img src='image.php?code=".$barcode."&style=".$style."&type=".$type."&width=".$width."&height=".$height."&xres=".$xres."&font=".$font."'><br>".$titlib;
     } else echo ($obj->GetError());
  }
}
   echo'</td>
   <td rowspan="2"><img name="credencial2_r2_c3" src="crededown/credencial2_r2_c3.gif" width="7" height="135" border="0" id="credencial2_r2_c3" alt="" /></td>
   <td><img src="crededown/spacer.gif" width="1" height="129" border="0" alt="" /></td>
  </tr>
  <tr>
   <td><img name="credencial2_r3_c2" src="crededown/credencial2_r3_c2.gif" width="338" height="6" border="0" id="credencial2_r3_c2" alt="" /></td>
   <td><img src="crededown/spacer.gif" width="1" height="6" border="0" alt="" /></td>
  </tr>
</table>
</td>
</tr>
<tr><td class="Echi" colspan="2">&nbsp;</td></tr>

			';
	 }
}
	 echo '</td></tr></table>';

?>
<script type="text/javascript" language="javascript1.2">
<!--
// Do print the page
if (typeof(window.print) != 'undefined') {
    window.print();
}
//-->
</script>