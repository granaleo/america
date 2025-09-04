<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<style type="text/css">
 H1.SaltoDePagina
 {
     PAGE-BREAK-AFTER: always
 }

<!--
.Estilo1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 11px;
	color: #333333;
}
.Estilo2 {	font-family: Verdana, Arial, sans-serif;
	font-size: 8px;
	color: #333333;
	border: 1px solid #F4F4F4;
}
.Estilo3 {	font-family: Verdana, Arial, sans-serif;
	font-size: 6px;
	color: #333333;
}
-->
</style>
</head>

<body leftmargin="0" topmargin="0" rightmargin="0" bottommargin="0" marginwidth="0" marginheight="0">

	            <?
				
				// 6,35                   6,35
				// 14,78				   11,70 
				
				
				
				
 define (__TRACE_ENABLED__, false);
 define (__DEBUG_ENABLED__, false);
								   
 require("barcode.php");		   
 require("i25object.php");
 require("c39object.php");
 require("c128aobject.php");
 require("c128bobject.php");
 require("c128cobject.php");
				
include('sqlconect.php');

$sSQL="Select * From libros Order By codlib LIMIT $ca1, $ca2";
//echo $sSQL;
$result=mysql_db_query($base,$sSQL);
$nro=0; $pag=$lin=1;
while ($row=mysql_fetch_array($result)) {
	++$nro;
	if ($nro>3) { $nro=1; ++$pag; ++$lin;}
	$barcode=$row["codlib"];;
	$corr=$row["corr"];;
	$tit=$row["titlib"];;

	if($lin>10) { $pag=1; $lin=1; echo '</table>'; echo '<H1 class=SaltoDePagina> </H1>';}
	if ($nro==1) { 
		if ($pag==1) echo '<table width="100%" border="0" align="center" cellpadding="0" cellspacing="8"  >';
		echo '<tr>';
	}
	echo '<td width="33%" align="center" ><span class="Estilo1">COLEGIO MONTEMAR</span><BR>';
 						  
	/* Default value */
	if (!isset($output))  $output   = "jpeg"; 
	if (!isset($drawtext))  $drawtext   = "on"; 
	if (!isset($barcode)) $barcode  = $codlib; //"0123456789";
	if (!isset($type))    $type     = "C128A";
	if (!isset($width))   $width    = "220";
	$height   = "73";
	if (!isset($xres))    $xres     = "1";
	if (!isset($font))    $font     = "4";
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
	  //if ($lin==9) $height   = "68";
	  if ($lin==10) $height   = "68";
	  if ($obj) {
	     if ($obj->DrawObject($xres)) {
	         echo "<img src='image.php?code=".$barcode."&style=".$style."&type=".$type."&width=".$width."&height=".$height."&xres=".$xres."&font=".$font."'>";
	     } else echo ($obj->GetError());
	  }
	}
	echo '</td>';
}
if ($nro>1){
for ($nro;$nro<4;++$nro) 
	echo '<td  align="center"  width="170" class="Estilo2">&nbsp;</td>';
}
?>

</table>
</body>
</html>
