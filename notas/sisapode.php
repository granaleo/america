<?php session_start(); 
if (!session_is_registered('usu')) { 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="index.php"';
   echo '</script>';
   echo '</head>';

} 
include('sqlconect.php');include('fecha.php');

if ($seme) $semestre=$seme;
if ($ema) {
		 $sql = "UPDATE usuarios SET mailaca='$ema'	WHERE iden='$usu'";
		 $result = mysql_query($sql);

}
if ($pass) {
		 $sql = "UPDATE usuarios SET pasw='$pass'	WHERE iden='$usu'";
		 $result = mysql_query($sql);

}
$fech=date("Y").'-'.date("m").'-'.date("d");
$fdia=date("Y").'/'.date("m").'/'.date("d");
$mes[1]="Enero";
$mes[2]="Febrero";
$mes[3]="Marzo";
$mes[4]="Abril";
$mes[5]="Mayo";
$mes[6]="Junio";
$mes[7]="Julio";
$mes[8]="Agosto";
$mes[9]="Septiembre";
$mes[10]="Octubre";
$mes[11]="Noviembre";
$mes[12]="Diciembre";
$mmp = array("01"  =>"Enero"      ,"Enero"      => "01", 
			 "02"  =>"Febrero"    ,"Febrero"    => "02", 
			 "03"  =>"Marzo"      ,"Marzo"      => "03", 
			 "04"  =>"Abril"      ,"Abril"      => "04", 
			 "05"  =>"Mayo"       ,"Mayo"       => "05", 
			 "06"  =>"Junio"      ,"Junio"      => "06", 
			 "07"  =>"Julio"      ,"Julio"      => "07", 
			 "08"  =>"Agosto"     ,"Agosto"     => "08", 
			 "09"  =>"Septiembre" ,"Septiembre" => "09", 
			 "10"  =>"Octubre"    ,"Octubre"    => "10", 
			 "11"  =>"Noviembre"  ,"Noviembre"  => "11", 
			 "12"  =>"Diciembre"  ,"Diciembre"  => "12"); 


$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$tit=$row["nomb1"].' - '.$row["cdad1"];
$fec2=$row["fecsem2"];
$fec3=$row["fecsem3"];

$fini1=cambia_normal($row["fecin1"]);
$fini2=cambia_normal($row["fecin2"]);
$fini3=cambia_normal($row["fecin3"]);

$ffin1=cambia_normal($row["fecfin1"]);
$ffin2=cambia_normal($row["fecfin2"]);
$ffin3=cambia_normal($row["fecfin3"]);

$ssql = "SELECT * FROM usuarios WHERE iden='$usu'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$coo=$row["coordi"];
$mailaca=$row["mailaca"];
$fh=cambia_normal($row["fecha"]).' &nbsp; - &nbsp; '.$row["hora"];

$sSQL="Select * From alumnos Where rutapo_al='$rutusu' Order By codcur_al ";
$result=mysql_db_query($base,$sSQL);
$nreg=mysql_num_rows($result);

function sumadia($fecha,$dias){		
	  $ndias=$dias;
      if (preg_match("/[0-9]{1,2}\/[0-9]{1,2}\/([0-9][0-9]){1,2}/",$fecha))
              list($dia,$mes,$año)=split("/", $fecha);
      if (preg_match("/[0-9]{1,2}-[0-9]{1,2}-([0-9][0-9]){1,2}/",$fecha))
              list($dia,$mes,$año)=split("-",$fecha);
        $nueva = mktime(0,0,0, $mes,$dia,$año) + $ndias * 24 * 60 * 60;
        $nuevafecha=date("d/m/Y",$nueva);
      return ($nuevafecha);  
}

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

?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<script language="JavaScript" type="text/JavaScript">
<?
if (!$mailaca) {
	echo 'vari="Estimada(o) : '.$nombre.'\rPara poder continuar debe ingresar su email, esta operación se realiza en '."'Mis Datos'".', además no olvide modificar su contraseña";';
	echo "alert(vari);";

}

?>


var UNOImg = new Image();
	UNOImg.src = "abajo.gif";
var DOSImg = new Image();
	DOSImg.src = "arriba.gif";
	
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
//////////////////////////////

///////////////////////////////////////
		function getObject(id) {
				return document.getElementById(id);
		}

		function showTabName(tab) { getObject(tab).className="tabContainer"; }
		function hideTabName() { 
			for (uno=1;uno< <? echo $nreg+1 ?>;++uno) {
				_levelId=uno;
    			var thisLevel = document.getElementById( _levelId );
				var ver=thisLevel.className
				thisLevel.className = "tabContainerOff";

			}
		}
		function showContent(tab) { 
			_levelId='Info'+tab;
		    var thisLevel = document.getElementById( _levelId );
			thisLevel.style.display = "block";
		 }
		function hideContent() {
			for (uno=1;uno< <? echo $nreg+1 ?>;++uno) {
				_levelId='Info'+uno;
    			var thisLevel = document.getElementById( _levelId );
				thisLevel.style.display = "none";
			}
		}
		function setShowTab(tabName) {
			hideContent();
			showContent(tabName);
			hideTabName();
			showTabName(tabName);
			//showLoading(container);
			return false; 
		}
function valida() {
	ok=0;
	if (document.data.pass.value != <? echo $pas ?> && document.data.pass.value) {
		if (document.data.pass.value.length<5) {
			alert('Señor usuario: Minimo y maximo de 5 caracteres');
	        document.data.pass.select() 
	        document.data.pass.focus()  
			ok=1;  
		} else  {
			 var res=confirm("Esta cambiando su clave ");
			 if (res==false){ ok=1; document.data.pass.value=' '}  else ok=9
			 
		}
		
	}
	if (document.data.ema.value != '<? echo $mailaca ?>' && document.data.ema.value) {
		 var res=confirm("Esta cambiando su email de contacto ");
		 if (res==false){ ok=1; document.data.ema.value=' '}  else ok=9
	}
	
	if (ok==9)
	document.data.submit();

}
function finoti(cin) {
showLevel2(cin)


}

function setLyr(obj,lyr)
{
	var newX = findPosX(obj);
	var newY = findPosY(obj);
	newY -= 50;
	newX -= 310;
	var x = new getObj(lyr);
	x.style.top = newY + 'px';
	x.style.left = newX + 'px';
    var thisLevel = document.getElementById( lyr );
	thisLevel.style.display = "block";
	
}
function outer(obj,lyr)
{
	var thisLevel = document.getElementById( lyr );
	thisLevel.style.display = "none";
}

function findPosX(obj)
{
	var curleft = 0;
	if (obj.offsetParent)
	{
		while (obj.offsetParent)
		{
			curleft += obj.offsetLeft
			obj = obj.offsetParent;
		}
	}
	else if (obj.x)
		curleft += obj.x;
	return curleft;
}

function findPosY(obj)
{
	var curtop = 0;
	var printstring = '';
	if (obj.offsetParent)
	{
		while (obj.offsetParent)
		{
			//printstring += ' element ' + obj.tagName + ' has ' + obj.offsetTop;
			curtop += obj.offsetTop
			obj = obj.offsetParent;
		}
	}
	else if (obj.y)
		curtop += obj.y;
	//window.status = printstring;
	return curtop;
}


function getObj(name)
{
 if (document.getElementById)
 {
	   this.obj = document.getElementById(name);
	   this.style = document.getElementById(name).style;
 }
 else if (document.all)
 {
	   this.obj = document.all[name];
	   this.style = document.all[name].style;
 }
 else if (document.layers)
 {
	   if (document.layers[name])
	   {
	   	this.obj = document.layers[name];
	   	this.style = document.layers[name];
	   }
	   else
	   {
	    this.obj = document.layers.testP.layers[name];
	    this.style = document.layers.testP.layers[name];
	   }
 }
}


</script>

<style >
.testlayer {
	position: absolute;
	color: #FFFFFF;
	top: 20px;
	z-index: 3;
	background-color: #9792BC;
	height: 70px;
	width: 300px;
	border-top-width: 2px;
	border-right-width: 2px;
	border-bottom-width: 2px;
	border-left-width: 2px;
	border-top-style: solid;
	border-top-color: #413F61;
	border-right-color: #413F61;
	border-bottom-color: #413F61;
	border-left-color: #413F61;
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 9px;
	text-decoration: none;
}

.testP {
	position: absolute;
	top: 200px;
	z-index: 10;
	background-color: #ffffff;
	visibility: hidden;
	z-index: 2;
}

BODY { 
	SCROLLBAR-FACE-COLOR: #818f9a; MARGIN: 1px; SCROLLBAR-HIGHLIGHT-COLOR: #818f9a; SCROLLBAR-SHADOW-COLOR: #818f9a; SCROLLBAR-3DLIGHT-COLOR: #666666; SCROLLBAR-ARROW-COLOR: #ffffff; SCROLLBAR-TRACK-COLOR: #a0a0a0; SCROLLBAR-DARKSHADOW-COLOR: #666666; BACKGROUND-COLOR: #ffffff;
}
.borde {
	border: 1px solid #000066;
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
.Es1 {
	font-size: 10px;
	color: #CCCCCC;
	font-family: Verdana, Arial, Helvetica, sans-serif;
	text-decoration: none;
	text-transform: capitalize;
	border-right-width: 0px;
	border-right-style: none;
	border-bottom-width: 1px;
	border-bottom-style: solid;
	background-color: #f8f8f8;
	border-top-width: 1px;
	border-top-style: solid;
	border-top-color: #c7c7c7;
	border-bottom-color: #C7C7C7;
		height: 20px;

}
.Es2 {
	font-size: 11px;
	color: #CCCCCC;
	font-family: Arial, Helvetica, sans-serif;
	text-decoration: none;
	text-transform: capitalize;
	border-right-width: 0px;
	border-right-style: none;
	border-bottom-width: 1px;
	border-bottom-style: solid;
	background-color: #f5f5f5;
	border-top-width: 0px;
	border-top-style: none;
	border-bottom-color: #C7C7C7;
}
.Es11 {
	font-size: 11px;
	color: #999999;
	font-family: Verdana, Arial, Helvetica, sans-serif;
	text-decoration: none;
	text-transform: capitalize;
	border-right-width: 0px;
	border-right-style: none;
	border-bottom-width: 0px;
	border-bottom-style: none;
	background-color: #FFFFFF;
	border-top-width: 1px;
	border-top-style: solid;
	border-top-color: #c7c7c7;
	height: 20px;
}
.borde2 {
	border: 1px dotted #8D91FE;
}
.letra {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #999999;
	text-decoration: none;
	line-height: 15px;
}
.borde3 {
	border-top-width: 0px;
	border-right-width: 1px;
	border-bottom-width: 1px;
	border-left-width: 1px;
	border-top-style: none;
	border-right-style: solid;
	border-bottom-style: solid;
	border-left-style: solid;
	border-right-color: #999999;
	border-bottom-color: #999999;
	border-left-color: #999999;
}
.Es3 {
	  PADDING-BOTTOM: 19px; 

	border-bottom-width: 1px;
	border-bottom-style: solid;
	border-bottom-color: #999999;
}
#contentArea #mainContentMaster .tabBackground .tabBar {
	PADDING-RIGHT: 0px; PADDING-LEFT: 0px; BACKGROUND: url(/images/grey_border.png) repeat-x 50% bottom; PADDING-BOTTOM: 5px; MARGIN: 0px; PADDING-TOP: 0px
}
.tabBar DIV.tabContainer {
	PADDING-RIGHT: 10px;
	BACKGROUND: url(images/tabs_selected_right.png) no-repeat right top;
	FLOAT: left;
	PADDING-BOTTOM: 0px;
	color: #44417E;
	font-weight: bold;
}
.tabBar .tabContainer DIV.tabText {
	PADDING-RIGHT: 0px;
	PADDING-LEFT: 10px;
	FONT-SIZE: 1.1em;
	BACKGROUND: url(images/tabs_selected_left.png) no-repeat left top;
	PADDING-BOTTOM: 12px;
	PADDING-TOP: 8px;
	bottom: 5px;
}
.tabBar DIV.tabContainerOff {
	PADDING-RIGHT: 10px;
	BACKGROUND: url(images/tabs_off_right.png) no-repeat right top;
	FLOAT: left;
	border-bottom-width: 0px;
	border-bottom-style: solid;
	border-bottom-color: #999999;
	color: #999999;
}
.tabBar .tabContainerOff DIV.tabText {
	PADDING-RIGHT: 0px; PADDING-LEFT: 10px; FONT-SIZE: 1em; BACKGROUND: url(images/tabs_off_left.png) no-repeat left top; PADDING-BOTTOM: 11px; COLOR: #999999; PADDING-TOP: 8px
}
.Es4 {
	  PADDING-BOTTOM: 19px;
}
.Estilo3 {
	font-size: 5px;
	color: #999999;
	font-family: Verdana, Arial, sans-serif;
}
.letra1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #000066;
	text-decoration: none;
	line-height: 15px;
	text-transform: capitalize;
}
.letra2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #333333;
	text-decoration: none;
	line-height: 15px;
	text-transform: capitalize;
}
.letraB {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #000066;
	text-decoration: none;
	line-height: 15px;
	font-weight: bold;
	cursor: hand;
}
.letraC {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #999999;
	text-decoration: none;
	line-height: 15px;
}
.lea {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #000066;
	text-decoration: none;
	text-transform: none;
}
.leb {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 11px;
	color: #000033;
	text-decoration: none;
	line-height: normal;
	font-weight: bold;
}

.letra3 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #000066;
	text-decoration: none;
	line-height: normal;
	text-transform: none;
}
.letraK {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 9px;
	color: #000066;
	text-decoration: none;
	line-height: normal;
	text-transform: none;
}
.letra4 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 14px;
	color: #000066;
	text-decoration: none;
	line-height: normal;
	text-transform: none;
}
.letra5 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #666666;
}
</style>

<title><?php echo $tit ?></title>
</head>

<body>
<table width="790" border="0" align="center" cellpadding="0" cellspacing="0" class="borde">
  <tr>
    <td colspan="2"><img src="sisup.jpg" width="790" height="130" /></td>
  </tr>
  <tr>
    <td colspan="2"><table width="99%" border="0" align="center" cellpadding="4" cellspacing="0" class="borde2">
      <tr>
        <td class="letra1"><table width="300" border="0" align="right" cellpadding="5" cellspacing="0">
                               <tr>
                                 <td class="letraK" align="right">Vi&ntilde;a del Mar, <?
echo date("d").' de '.$mmp[date("m")].' de '.date("Y");
							 
								 
								 ?> </td>
                               </tr>
                             </table> Estimada Familia <br />
							 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Atte.: <? echo $nombre?>
							 
							 <br />
		 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		 <div class="tabBar">
<?
$sSQL="Select * From alumnos Where rutapo_al='$rutusu' Order By codcur_al ";
$result=mysql_db_query($base,$sSQL);
$cal=0;
while ($row=mysql_fetch_array($result)){
	if ($cal==0) $esti='tabContainer';  else $esti='tabContainerOff';
	++$cal;
	echo '<div id="'.$cal.'" class="'.$esti.'" 	style="cursor: pointer;" 
		  onclick="setShowTab(this.id)" >
					<div class="tabText">'.strtolower($row["nomb_al"]).'</div>
		  </div>';
}
?>		
<?
/*		
				<div id="blogTab" class="tabContainer" 	style="cursor: pointer;">
					<div class="tabText">Nombre Alumno 1</div>
				</div>
				
				<div 	
					id="profileTab" 
					class="tabContainerOff" 
					onclick="setToggleTab('Info', 'profileTab');"
					style="cursor: pointer;"
				>
					<div class="tabText">Nombre Alumno 1</div>
				</div>
				
				<div 	
					id="creativeNetworkTab" 
					class="tabContainerOff" 
					onclick="setShowTab('Info', 'creativeNetworkTab', 'eJxVkNFOwzAMRX8F+QvaDrHWeaMVEtJUpjF4Rc5mRES7oCRbQaj/vrhLNXj09bn2tZ+wQgikNe+1/QbMM/z1eIfQv7XUMyiPeaxqxxTMiW9aDoN1n6LfCvTYTEiJsEtIIrakpVMJ1PA7HbsAqhV28j0cD7tg7GFeUhQIjfFfHf3U/wdN86u/nroj72dj3Pzi2b0aHuawV3JNjnoPijBPZwl7yRyLRbUsswLUGH2F+J4/7NDS6Z5cyrq4PEKUlelNOqEUdcOdpT0ojdksXdfFL47jGS+LcI0=');"
					style="cursor: pointer;"
				>
					<div class="tabText">Nombre  1</div>
				</div>
				
				<div 	
					id="questionPeriodTab" 
					class="tabContainerOff" 
					onclick="setShowTab('Info', 'questionPeriodTab', 'eJxVkNkOgkAMRX/F9AsAF6C8KTExMbj7ajo6xkmAUQZcYvh3KUvUx96e2952gT5CTkLIk9BPQNvCt8ERQnKIKJEQGLSHCKtCmlzptLeUmdInlgfMzMKacBFuLdEAWxLc8JkJ5ZmKOIcgYrS2TYv0yHC3wrERQmWuMb1Wf3Pq6f6vZRKTMZ3PQ9gZme2VfNTk6JdcUkaJgYDQbm9itklcFX3f9SwHgrLyOezbXPQjovuYsjZqv/kCK3OVqPYCj9W1jDVV6QRanfRdV72wLD+zR29k');"
					style="cursor: pointer;"
				>
					<div class="tabText">Nombre Alumno 1</div>
				</div>
*/
?>				
				<div class="Es3">&nbsp;</div>
			</div>
<?
$sSQL="Select * From alumnos Where rutapo_al='$rutusu' Order By codcur_al";
$result=mysql_db_query($base,$sSQL);
$cal=0;
while ($row=mysql_fetch_array($result)){
++$cal;
$alu=$row["iden_al"];
$image=$row["imagen"];
$nalu=$row["nomb_al"].' '.$row["apell_al"].' '.$row["apmat_al"]; 
$rut=$row["rut_al"];
$fecnac=cambia_normal($row["fecnac_al"]);
$cur=$row["codcur_al"];
$cte=substr($cur,0,strpos($cur,'-'));
$cnc=substr($cur,strpos($cur,'-')+1,1);
$cle=substr($cur,strpos($cur,'-')+2,1);
$mai=$row["mailalu"];
$msn=$row["msn"];
$comu=$row["com_al"];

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
if ($cal==1) $stu='block'; else  $stu='none';
?>			
<div id=Info<? echo $cal ?>  style="DISPLAY: <? echo $stu?>"> 
          <table width="100%" border="0" cellspacing="0" cellpadding="0" class="borde3">
            <tr>
              <td>&nbsp;&nbsp;<img src="abajo.gif" id=img1<? echo $cal ?>> 
			   <span onClick="javascript:showLevel('menu1<? echo $cal ?>','img1<? echo $cal ?>')" class="lea" onmouseover="this.className='leb';" onmouseout="this.className='lea';" style="cursor: pointer;" >		DATOS PERSONALES DEL ALUMNO :</span>
			  
			  <div id=menu1<? echo $cal ?> style="DISPLAY: none">
			  <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                <tr>
                  <td width="78%" height="136" valign="top" class="letra" >&nbsp;&nbsp;Nombre : <span class="letra1"><? echo $nalu; ?></span><br />
                    &nbsp;&nbsp;Curso : <span class="letra1"><? echo $nmc; ?></span><br />
                    &nbsp;&nbsp;Profesor Jefe : <span class="letra1"><? echo $nprj; ?></span>
                    <table width="98%" border="0" align="center" cellpadding="4" cellspacing="0" class="borde2">
                      <tr>
                        <td class="letra" >  R.U.N. : <span class="letra1"><? echo $rut; ?> </span>  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Fecha Nacimiento :						  <span class="letra1"><? echo $fecnac; ?></span><br />
                          Direcci&oacute;n : <span class="letra1"><? echo strtolower($row["diraca_al"]); ?> </span>       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sector : <span class="letra1"><? echo $comu; ?>  </span><br />
                          Tel&eacute;fono : <span class="letra1"><? echo $row["fono_al"]; ?></span><br />
                          email :          <span class="letra1"><? echo $mai; ?></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;msn : <? echo $msn; ?></span><br />
                          <br />
                          Nombre Pap&aacute; : <span class="letra1"><? echo strtolower($row["nompad_al"]); ?></span><br />
                          Nombre Mam&aacute; : <span class="letra1"><? echo strtolower($row["nommad_al"]); ?></span><br />                        </td>
                      </tr>
                    </table></td>
                  <td width="22%" >
				  <table border="0" cellpadding="0" cellspacing="0" width="166">
  <tr>
   <td colspan="3"><img name="foto_r1_c1" src="foto_r1_c1.jpg" width="166" height="16" border="0" id="foto_r1_c1" alt="" /></td>
   <td><img src="spacer.gif" width="1" height="16" border="0" alt="" /></td>
  </tr>
  <tr>
   <td rowspan="2"><img name="foto_r2_c1" src="foto_r2_c1.jpg" width="27" height="174" border="0" id="foto_r2_c1" alt="" /></td>
   <td><?			
			echo '<img src="images/'.$image.'" width="100" height="134" border="0">';
?></td>
   <td rowspan="2"><img name="foto_r2_c3" src="foto_r2_c3.jpg" width="30" height="174" border="0" id="foto_r2_c3" alt="" /></td>
   <td><img src="spacer.gif" width="1" height="138" border="0" alt="" /></td>
  </tr>
  <tr>
   <td><img name="foto_r3_c2" src="foto_r3_c2.jpg" width="109" height="36" border="0" id="foto_r3_c2" alt="" /></td>
   <td><img src="spacer.gif" width="1" height="36" border="0" alt="" /></td>
  </tr>
</table>                  </td>
                </tr>
              </table>
			  </div></td>
            </tr>
            <tr>
              <td >&nbsp;&nbsp;<img src="abajo.gif" id=img2<? echo $cal ?>> 
			  <span onClick="javascript:showLevel('menu2<? echo $cal ?>','img2<? echo $cal ?>')" class="lea" onmouseover="this.className='leb';" onmouseout="this.className='lea';" style="cursor: pointer;" >NOTAS DEL TRIMESTRE :</span>
		        <div id=menu2<? echo $cal ?> style="DISPLAY: none">	  
			  <? 
$codcur=$cur;
$cgr=$cnc;
$seme=$semestre;
$codalu=$alu;
$kar=0;
$dij=8;
if ($semestre==1) { 
	$finf=$fii=cambia_mysql($fini1);
	$fti=cambia_mysql($ffin1);
	$fif=sumadia($fini1,$dij);
	$ftf=sumadia($ffin1,$dij);
		
} elseif ($semestre==2) {
	$finf=$fii=cambia_mysql($fini2);
	$fti=cambia_mysql($ffin2);
	$fif=cambia_mysql(sumadia($fini2,$dij));
	$ftf=cambia_mysql(sumadia($ffin2,$dij));
} elseif ($semestre==3) { 
	$finf=$fii=cambia_mysql($fini3);
	$fti=cambia_mysql($ffin3);
	$fif=sumadia($fini3,$dij);
	$ftf=sumadia($ffin3,$dij);
}
//echo $fii.' / '.$fif.' ** '.$fti.' / '.$ftf.' = '.$fech;
if ($fech>=$fii && $fech<=$fif || $fech>=$fti && $fech<=$ftf) {
	include "iniforma.php";		
} else {
		include "nominapo.php";		
}
?>
	</div>			  </td>
            </tr>
            <tr>
              <td >&nbsp;&nbsp;<img src="abajo.gif" id=img3<? echo $cal ?>> 
			  <span onClick="javascript:showLevel('menu3<? echo $cal ?>','img3<? echo $cal ?>')" class="lea" onmouseover="this.className='leb';" onmouseout="this.className='lea';" style="cursor: pointer;" >INASISTENCIAS / ATRASOS:</span>
	            <div id=menu3<? echo $cal ?> style="DISPLAY: none">			  
                <table width="98%" border="0" align="center" cellpadding="0" cellspacing="0" class="borde2">
                  <tr>
                    <td width="33%" align="center" valign="top" class="Es4">Inasistencias del Trimestre
					<table width="90%" class="borde" border="0" align="center" cellpadding="0" cellspacing="0">
<?		
$lsql="SELECT * FROM inasistencia where aluina='$alu' ORDER BY  fecina";
$resl=mysql_db_query($base,$lsql);  
while ($rpr=mysql_fetch_array($resl)) {
	  	$ina=0;
	  	switch ($semestre) {
			case 1: if ($rpr["fecina"]<$fec2) $ina=1; break;
			case 2: if ($rpr["fecina"]>=$fec2 && $rpr["fecina"]<=$fec3) $ina=1; break;
			case 3: if ($rpr["fecina"]>=$fec3 ) $ina=1; break;
		}
		if ($ina==1) { echo '<tr><td >&nbsp;'.cambia_normal($rpr["fecina"]).'</td></tr>';
		}
}
?>					
			</table></td>
                    <td width="33%" align="center" valign="top" class="Es4">Atrasos del Trimestre
<table width="90%" class="borde" border="0" align="center" cellpadding="0" cellspacing="0">
<?		
$lsql="SELECT * FROM atrasos where aluatr='$alu' ORDER BY  fecatr";
$resl=mysql_db_query($base,$lsql);  
while ($rpr=mysql_fetch_array($resl)) {
	  	$ina=0;
	  	switch ($semestre) {
			case 1: if ($rpr["fecatr"]<$fec2) $ina=1; break;
			case 2: if ($rpr["fecatr"]>=$fec2 && $rpr["fecina"]<=$fec3) $ina=1; break;
			case 3: if ($rpr["fecatr"]>=$fec3 ) $ina=1; break;
		}
		if ($ina==1) { echo '<tr><td >&nbsp;'.cambia_normal($rpr["fecatr"]).'</td></tr>';
		}
}
?>					
			</table>					</td>
                    <td width="33%" align="center" valign="top" class="Es4">Atrasos Interclases del Trimestre
<table width="90%" class="borde" border="0" align="center" cellpadding="0" cellspacing="0">
<?		
$lsql="SELECT * FROM atrainter where aluatr='$alu' ORDER BY  fecatr";
$resl=mysql_db_query($base,$lsql);  
while ($rpr=mysql_fetch_array($resl)) {
	  	$ina=0;
	  	switch ($semestre) {
			case 1: if ($rpr["fecatr"]<$fec2) $ina=1; break;
			case 2: if ($rpr["fecatr"]>=$fec2 && $rpr["fecina"]<=$fec3) $ina=1; break;
			case 3: if ($rpr["fecatr"]>=$fec3 ) $ina=1; break;
		}
		if ($ina==1) { echo '<tr><td >&nbsp;'.cambia_normal($rpr["fecatr"]).'</td></tr>';
		}
}
?>					
			</table>					</td>
                  </tr>
                </table>
	</div>				</td>
            </tr>
            <tr>
              <td>&nbsp;&nbsp;<img src="abajo.gif" id=img4<? echo $cal ?>> 
			  <span onClick="javascript:showLevel('menu4<? echo $cal ?>','img4<? echo $cal ?>')" class="lea" onmouseover="this.className='leb';" onmouseout="this.className='lea';" style="cursor: pointer;" >OBSERVACIONES :</span>
                <div id=menu4<? echo $cal ?> style="DISPLAY: none">			  
                <table width="98%" border="0" align="center" cellpadding="0" cellspacing="0" class="borde2">
                  <tr>
                    <td width="33%" align="center" valign="top" class="Es4">
					<table width="90%" class="borde" border="0" align="center" cellpadding="0" cellspacing="0">
<?		
$lsql="SELECT * FROM anotacion where aluano='$alu' ORDER BY  fecano";
$resl=mysql_db_query($base,$lsql);  
while ($rpr=mysql_fetch_array($resl)) {
	echo '<tr><td >'.cambia_normal($rpr["fecano"]).'</td><td >'.$rpr["reano"].'</td><td >'.$rpr["detano"].'</td></tr>';
}
?>								</table></td>  </tr>
                </table>
	</div>				  			  </td>
            </tr>
            <tr>
              <td>&nbsp;&nbsp;<img src="abajo.gif" id=img5<? echo $cal ?>> 
			  <span onClick="javascript:showLevel('menu5<? echo $cal ?>','img5<? echo $cal ?>')" class="lea" onmouseover="this.className='leb';" onmouseout="this.className='lea';" style="cursor: pointer;" >PRUEBAS CALENDARIZADAS :</span>
                <div id=menu5<? echo $cal ?> style="DISPLAY: none">			  
                <table width="98%" border="0" align="center" cellpadding="0" cellspacing="0" class="borde2">
<?		
$scal="Select * From calendario WHERE curso='$cur' AND fecha>='$fech' Order by fecha";
$rescal=mysql_db_query($base,$scal);
while ($rcal=mysql_fetch_array($rescal)) {
	$coda=$rcal['asigna'];$corr=$rcal['corr'];
	$sqlasi="Select * From subsectores WHERE codsubs='$coda'";
	$resasi=mysql_db_query($base,$sqlasi);
	$rowasi=mysql_fetch_array($resasi);
	echo '<tr><td class="letra1">&nbsp;&nbsp;&nbsp;'.cambia_normal($rcal["fecha"]).'</td><td class="letra1"align="left">'.substr($rowasi["nomsubs"],0,38).'</td><td  class="letra1"align="left">'.$rcal["contenido"].'</td></tr>';
 }
?>	
                </table>
	</div>			  </td>
            </tr>
            <tr>
              <td>&nbsp;&nbsp;<img src="abajo.gif" id=img6<? echo $cal ?>> 
			  <span  onClick="javascript:showLevel('menu6<? echo $cal ?>','img6<? echo $cal ?>')" class="lea" onmouseover="this.className='leb';" onmouseout="this.className='lea';" style="cursor: pointer;" >SITUACION DE BIBLIOTECA :</span>
                <div id=menu6<? echo $cal ?> style="DISPLAY: none">			  
                <table width="98%" border="0" align="center" cellpadding="0" cellspacing="0" class="borde2">
                  <tr>
                    <td  align="center" valign="top" class="Es4">
					<br />Muy pronto esta sección estará disponible para su conocimiento</td></tr>
                </table>
	</div>			  </td>
            </tr>
            <tr>
              <td >&nbsp;&nbsp;<img src="abajo.gif" id=img7<? echo $cal ?>> 
			  <span onClick="javascript:showLevel('menu7<? echo $cal ?>','img7<? echo $cal ?>')" class="lea" onmouseover="this.className='leb';" onmouseout="this.className='lea';" style="cursor: pointer;" >NOTICIAS / EVENTOS :</span>

<div id=menu7<? echo $cal ?> style="DISPLAY: none">			  
<table width="98%" border="0" align="center" cellpadding="0" cellspacing="6" class="borde2">
<?		
$scal="Select * From noticias Where apod='1' AND pagi='1' OR ema='1' Order by corr DESC";
$rescal=mysql_db_query($base,$scal);
while ($rcal=mysql_fetch_array($rescal)) {
	$corr=$rcal["corr"];
	$fec=cambia_normal($rcal["fechaini"]);
	$fet=cambia_normal($rcal["fechater"]);
	$ima=$rcal["ima"];
	if ($rcal["ema"]==1) {
		$sqlne="Select * From notienvio  Where noti='$corr' AND alu='$alu'";
		$resne=mysql_db_query($base,$sqlne);
		$rne=mysql_fetch_array($resne); 
	}
	 if ($rcal["pagi"]==1 || $rcal["ema"]==1 && $rne) {
		echo '<tr><td >
	<span onClick="javascript:showLevel2('."'noti".$corr."'".')" class="lea" onmouseover="this.className='."'leb'".';" onmouseout="this.className='."'lea'".';" style="cursor: pointer;" ><font face=Webdings>4</font>'.$rcal["tit"];
		if ($rne["familia"]) echo ' &nbsp;<strong> - &nbsp;NOTICIA/EVENTO  PARA LA FAMILIAR</strong>';
		if ($rne["alumno"])  echo ' &nbsp;<strong> - &nbsp; NOTICIA/EVENTO PARA EL ALUMNO</strong>';
		echo '</span>
	<div id="noti'.$corr.'" style="DISPLAY: none">	
	<table width="98%" border="0" align="center" cellpadding="3" cellspacing="0" bgcolor="#DFDFDF" class="borde">
	 <tr><td width="11%" valign="top">';
	   if (file_exists('images/'.$ima) && $ima) echo '<img src="images/'.$ima.'">';
      else echo '<img src="images/insignia.gif" >';
    echo '</td><td width="1%" valign="top" class="letra2" >&nbsp;</td>
   		  <td width="87%" valign="top" class="letra3" ><span class="letraK">Vigencia del Mensaje :'.$fec.' -> '.$fet.'</span><br>'.nl2br($rcal["deta"]).'</td></tr>
		  </table>	</div>
	</td></tr>';
	}
 }
?>						
</table>
	</div><br>
	
	</td>
            </tr>
          </table>
		  </div>
<?
}
?>		  </td>
      </tr>
    </table>	</td>
  </tr>
  <tr>
    <td width="50%" valign="top" class="letra" onclick="javascript:showLevel2('datas')"
		onmouseover="this.className='letraB';" onmouseout="this.className='letra';">     &nbsp;&nbsp;Mis Datos</td>
    <td width="50%" valign="top" class="letra" onclick="javascript:showLevel2('trimestre')"
		onmouseover="this.className='letraB';" onmouseout="this.className='letra';">Seleccion de Trimestre (<font size="2" ><strong>
      <?
	switch ($semestre) {
		case 1: echo '1&ordm; Trimestre'; break;
		case 2: echo '2&ordm; Trimestre'; break;
		case 3: echo '3&ordm; Trimestre'; break;
	}
	?>
      </font>)      </td>
  </tr>
  <tr>
    <td valign="top" class="letra"> 	
	  <div id=datas style="DISPLAY: <? if (!$mailaca) echo 'block'; else echo 'none'; ?>">	
	    <form name="data" method="post" action="">		  
	      <table width="98%" border="0" align="center" cellpadding="0" cellspacing="0" class="borde2">
	        <tr>
	          <td width="19%" align="right"  class="letra">Nombre : </td>
      <td width="81%"  class="letra"><? echo $nombre; ?> </td>
      </tr>
	        <tr>
	          <td width="19%" align="right"  class="letra">email :</td>
      <td width="81%"  class="letra"><input name="ema" type="text"  id="ema"  size="45" maxlength="120" value ="<? echo $mailaca; ?>"/></td>
      </tr>
	        <tr>
	          <td width="19%" height="32" align="right"  class="letra">Clave  :</td>
      <td width="81%"  class="letra"><input name="pass" type="text"  size="7" maxlength="5" /> </td>
      </tr>
	        <tr>
	          <td class="Estilo3">&nbsp;</td>
        </tr>
	        <tr>
	          <td height="32" colspan="2" align="center"  class="letra">
              <input name="Submit" type="button" class="letraB" onClick="valida()" value="Cambiar contrase&ntilde;a" />      </td>
        </tr>
          </table>
	      <table width="98%" border="0" align="center" cellpadding="0" cellspacing="0" >
	        <tr>
	          <td  align="center"  class="letra">Creado :<? echo $fh; ?> </td>
      </tr>
        </table></form>
	    </div></td>
    <td width="55%" valign="top" class="letra" >
	
		<div id=trimestre style="DISPLAY: none">			  
                <table width="98%" border="0" align="center" cellpadding="0" cellspacing="0" class="borde2">
                  <tr>
                    <td  align="center" valign="top" class="letra">
<br><? if($semestre==1) echo '<span class="letraB">';  
       else echo '<span  style="cursor: pointer;" onclick="javascript:location.href='."'sisapode.php?seme=1'".';">'; echo '1º Trimestre'; echo '</span>';?>
<br><? if($semestre==2) echo '<span class="letraB">'; 
       else echo '<span style="cursor: pointer;"  onclick="javascript:location.href='."'sisapode.php?seme=2'".';">'; echo '2º Trimestre'; echo '</span>';?>
<br><? if($semestre==3) echo '<span class="letraB">'; 
       else echo '<span style="cursor: pointer;" onclick="javascript:location.href='."'sisapode.php?seme=3'".';">'; echo '3º Trimestre'; echo '</span>';?></td></tr>
                </table>
	</div></td>
  </tr>
  <tr>
    <td colspan="2" class="Estilo3">&nbsp;</td>
  </tr>
  <tr>
    <td class="letraC">&nbsp;Zkuadra v3.0&reg;</td>
    <td align="right" class="letraC">info@zkuadrachile.cl&nbsp;</td>
  </tr>
</table>
<?
$fecnot=date("Y").'-'.date("m").'-'.date("d");

//echo $fecnot;
$scal="Select * From noticias Where fechater >='$fecnot' AND apod='1' AND pagi='1' OR
									fechater >='$fecnot' AND apod='1' AND ema='1' 
	   Order by corr DESC LIMIT 1";
$rescal=mysql_db_query($base,$scal);
while ($rcal=mysql_fetch_array($rescal)) {
	$corr=$rcal["corr"];
	$fec=cambia_normal($rcal["fechaini"]);
	$fet=cambia_normal($rcal["fechater"]);
	$ima=$rcal["ima"];
	if ($rcal["ema"]) {
		$sqlne="Select * From notienvio  Where noti='$corr' AND apo='$usu'";
		$resne=mysql_db_query($base,$sqlne);
		$rne=mysql_fetch_array($resne); 
		if ($rne && $rne["alumno"]) {
			$cal=$rne["alu"];
			$sqlal="Select * From alumnos  Where iden_al='$cal'";
			$resal=mysql_db_query($base,$sqlal);
			$ral=mysql_fetch_array($resal); 
		}
	}
	$sqlnv="Select * From notivis  Where corrnot='$corr' AND usuario='$usu' AND more='1'";
	$resnv=mysql_db_query($base,$sqlnv);
	$rnv=mysql_fetch_array($resnv); 
	//echo $sqlnv;
	if ($rcal["pagi"] || $rcal["ema"] && $rne["alumno"] || $rcal["ema"] && $rne["familia"] ) {
	if (!$rnv || $rnv["more"]==0) {
		echo '<div id="avisos" style="DISPLAY: block; position:absolute; left: 149px; top: 80px; width: 700px; height: 224px;">
  <table width="100%" height="100%" border="0" align="center" cellpadding="5" cellspacing="0" bgcolor="#DFDFDF" class="borde">
  <form action="nomore.php" method="get" name="delenom" target="_blank">
  
    <tr><td height="5%"colspan="2" class="letraB" ><font 
            face=Webdings>4</font>'.$rcal["tit"].'&nbsp;&nbsp;&nbsp;';
	if ($rne["alumno"]) {
		echo '<br> <span class="letra5" >&nbsp;&nbsp;&nbsp;Noticia/Evento para el Alumno : '.$ral["nomb_al"].', '.$ral["apell_al"].' '.$ral["apmat_al"].'</span>';
	}
	if ($rne["familia"]) {
		echo '<br> <span class="letra5" >&nbsp;&nbsp;&nbsp;Noticia/Evento para la  Familia</span>';
	}
			
		echo '</td>
    </tr>
    <tr>
      <td width="11%" height="90%"  valign="top">';   
   if (file_exists('images/'.$ima) && $ima) echo '<img src="images/'.$ima.'">';
   else echo '<img src="images/insignia.gif" >';
      echo '</td>
      <td width="87%" valign="top" class="letra3" ><span class="letraK">Vigencia del Mensaje :'.$fec.' -> '.$fet.'</span><br>'.nl2br($rcal["deta"]).'
	</td>
    </tr>
    <tr><td height="5%"colspan="2" align="center"   class="letra4"><input name="more" type="checkbox" class="radio" value="1">
      No volver a mostrar<br><br><input name="noti" type="hidden" value="'.$corr.'">
	  							<input name="usuario" type="hidden" value="'.$usu.'">
								<input name="tipo" type="hidden" value="'.$tipon.'">
      <input name="Submit" type="submit" class="boton" onclick="finoti('."'avisos'".')"value="Cerrar esta ventana"></td>
    </tr>
	</form>
  </table>
</div>';
	
	}
	}
}


?>
</body>
</html>
