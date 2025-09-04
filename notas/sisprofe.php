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

$ssql = "SELECT * FROM cursos WHERE prjecu_c='$profe'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$nmc=$row["nom_c"];
$cte=$row["coden_c"];
$cnc=$row["nrocur_c"];
$cle=$row["letcur_c"];

$ssql = "SELECT * FROM usuarios WHERE iden='$usu'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$coo=$row["coordi"];
$dh=date("d");
$mh=date("m");
$ah=date("Y");

?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!-- saved from url=(0014)about:internet -->
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title><?php echo $tit ?> </title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<LINK href="estilo.css" rel=stylesheet>

<style type="text/css">
td img {display: block;}
.Estilo2 {
	font-size: 10px;
	color: #000066;
	font-family: Verdana, Arial, sans-serif;
}

</style>
<!--Fireworks 8 Dreamweaver 8 target.  Created Wed Jun 14 09:00:16 GMT-0400 2006-->
<script language="JavaScript1.2" type="text/javascript">
<!--
function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}
function MM_swapImage() { //v3.0
  var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)
   if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}
}
function MM_swapImgRestore() { //v3.0
  var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;
}

function MM_preloadImages() { //v3.0
  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
}
function cerrar() {
  eval("location='salir.php'");
}
function notas() {
  un="ingnotapro.php?cris=1&prs=0"
  window.open(un,'stratos','scrollbars=yes,resizable=yes,width=700,height=400');
}
function clave() {
 centrico.location='chgpass.php';
}
function datasa() {
 centrico.location='misdatos.php';
}
function calendario() {
  un="<? if ($coo) echo 'calendario.php?coo='.$coo;  else echo 'calepro.php'; ?>"
  window.open(un,'stratos','scrollbars=yes,resizable=yes,width=750,height=500');
}
function anota() {
  un="inganota.php?cris=0"
  window.open(un,'stratos','scrollbars=yes,resizable=yes,width=600,height=400');
}
function conota() {
  un="detnotsub.php?prf=<? echo $profe ?>"
  window.open(un,'stratos','scrollbars=yes,resizable=yes,width=600,height=400');
}
function notacur() {
  un="detnotcur.php?prf=<? echo $profe ?>"
  window.open(un,'stratos','scrollbars=yes,resizable=yes,width=600,height=400');
}
function informativa() {
  un="detnotsem.php?prf=<? echo $profe ?>"
  window.open(un,'stratos','scrollbars=yes,resizable=yes,width=600,height=400');
}
function resumen() {
  un="notacurso.php?prf=<? echo $profe ?>"
  window.open(un,'stratos','scrollbars=yes,resizable=yes,width=600,height=400');
}
function inatra() {
  un="inasiatra.php?prf=<? echo $profe ?>&cte=<? echo $cte ?>&cnc=<? echo $cnc ?>&cle=<? echo $cle ?>&dia=<? echo $dh ?>&mm=<? echo $mh ?>&aa=<? echo $ah ?>"
  window.open(un,'stratos','scrollbars=yes,resizable=yes,width=600,height=400');
}
function formacion() {
  un="desalumno.php?prf=<? echo $profe ?>"
  window.open(un,'stratos','scrollbars=yes,resizable=yes,width=600,height=400');
}
function finoti(_levelId) {
	var thisLevel = document.getElementById( _levelId );
	thisLevel.style.display = "none";
}
	


//-->
</script>
<style type="text/css">
<!--
.Estilo1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #0000FF;
	cursor: hand;
	font-weight: bold;
}
.Estilo3 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #0066ff;
}
.Es4 {
	font-family: Geneva, Arial, Helvetica, sans-serif;
	font-size: 11px;
	color: #000066;
}
-->
</style>

</head>
<body bgcolor="#ffffff" onload="MM_preloadImages('profe/sisprofe_r7_c3_f2.gif','profe/sisprofe_r7_c6_f2.gif','profe/sisprofe_r7_c11_f2.gif','profe/sisprofe_r7_c14_f2.gif','profe/sisprofe_r7_c16_f2.gif','profe/sisprofe_r7_c19_f2.gif','profe/sisprofe_r7_c23_f2.gif','profe/sisprofe_r10_c3_f2.gif','profe/sisprofe_r10_c7_f2.gif','profe/sisprofe_r10_c9_f2.gif','profe/sisprofe_r10_c17_f2.gif','profe/sisprofe_r10_c21_f2.gif','profe/sisprofe_r10_c24_f2.gif');">
<table border="0" cellpadding="0" cellspacing="0" width="790">
<!-- fwtable fwsrc="sisprofe.png" fwbase="sisprofe.gif" fwstyle="Dreamweaver" fwdocid = "1351743706" fwnested="0" -->
  <tr>
   <td><img src="profe/spacer.gif" width="11" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="5" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="50" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="4" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="1" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="4" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="42" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="5" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="9" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="9" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="33" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="11" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="10" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="46" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="5" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="20" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="36" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="5" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="14" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="12" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="17" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="13" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="13" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="32" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="2" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="9" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="6" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="346" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="20" height="1" border="0" alt="" /></td>
   <td><img src="profe/spacer.gif" width="1" height="1" border="0" alt="" /></td>
  </tr>

  <tr>
   <td colspan="29"><img name="sisprofe_r1_c1" src="profe/sisprofe_r1_c1.gif" width="790" height="119" border="0" id="sisprofe_r1_c1" alt="" /></td>
   <td><img src="profe/spacer.gif" width="1" height="119" border="0" alt="" /></td>
  </tr>
  <tr>
   <td colspan="27"><img name="sisprofe_r2_c1" src="profe/sisprofe_r2_c1.gif" width="424" height="9" border="0" id="sisprofe_r2_c1" alt="" /></td>
   
   <td rowspan="10" align="center" valign="top"><iframe src="centro.php" name="centrico" height="365" width="346" frameborder="0"> 
    Sorry, your browser doesn't support iframes. </iframe></td>
   <td rowspan="12"><img name="sisprofe_r2_c29" src="profe/sisprofe_r2_c29.gif" width="20" height="381" border="0" id="sisprofe_r2_c29" alt="" /></td>
   <td><img src="profe/spacer.gif" width="1" height="9" border="0" alt="" /></td>
  </tr>
  <tr>
   <td rowspan="11"><img name="sisprofe_r3_c1" src="profe/sisprofe_r3_c1.gif" width="11" height="372" border="0" id="sisprofe_r3_c1" alt="" /></td>
   <td colspan="23"  background="profe/sisprofe_r3_c2.gif"><span class="Estilo2"><strong>Bienvenido(a) : &nbsp;<?php echo $nombre; 
if ($nmc) echo '<br>Profesor Jefe de '.$nmc;   
   ?></span></td>
   <td rowspan="4" colspan="3"><img name="sisprofe_r3_c25" src="profe/sisprofe_r3_c25.gif" width="17" height="244" border="0" id="sisprofe_r3_c25" alt="" /></td>
   <td><img src="profe/spacer.gif" width="1" height="39" border="0" alt="" /></td>
  </tr>
  <tr>
   <td colspan="23"><img name="sisprofe_r4_c2" src="profe/sisprofe_r4_c2.gif" width="396" height="8" border="0" id="sisprofe_r4_c2" alt="" /></td>
   <td><img src="profe/spacer.gif" width="1" height="8" border="0" alt="" /></td>
  </tr>
  <tr>
   <td colspan="23"><img src="../colegio formado.jpg" alt="colegio formado" width="396" height="183" /></td>
   <td><img src="profe/spacer.gif" width="1" height="183" border="0" alt="" /></td>
  </tr>
  <tr>
   <td colspan="23"><img name="sisprofe_r6_c2" src="profe/sisprofe_r6_c2.gif" width="396" height="14" border="0" id="sisprofe_r6_c2" alt="" /></td>
   <td><img src="profe/spacer.gif" width="1" height="14" border="0" alt="" /></td>
  </tr>
  <tr>
   <td rowspan="7"><img name="sisprofe_r7_c2" src="profe/sisprofe_r7_c2.gif" width="5" height="128" border="0" id="sisprofe_r7_c2" alt="" /></td>
   <td rowspan="2"><a href="#" onclick="notas()" onmouseout="MM_swapImgRestore();" onmouseover="MM_swapImage('sisprofe_r7_c3','','profe/sisprofe_r7_c3_f2.gif',1);"><img name="sisprofe_r7_c3" src="profe/sisprofe_r7_c3.gif" width="50" height="53" border="0" id="sisprofe_r7_c3" alt="" /></a></td>
   <td rowspan="3" colspan="2"><img name="sisprofe_r7_c4" src="profe/sisprofe_r7_c4.gif" width="5" height="62" border="0" id="sisprofe_r7_c4" alt="" /></td>
   <td rowspan="2" colspan="4"><a <? if($nmc) echo 'href="#" onclick="anota()" onmouseout="MM_swapImgRestore()" onmouseover="MM_swapImage('."'sisprofe_r7_c6','','profe/sisprofe_r7_c6_f2.gif',1);".'"'; ?>><img name="sisprofe_r7_c6" src="profe/sisprofe_r7_c6.gif" width="60" height="53" border="0" id="sisprofe_r7_c6" alt="" /></a></td>
   <td rowspan="3"><img name="sisprofe_r7_c10" src="profe/sisprofe_r7_c10.gif" width="9" height="62" border="0" id="sisprofe_r7_c10" alt="" /></td>
   <td rowspan="2" colspan="2"><a href="#" onclick="conota()" onmouseout="MM_swapImgRestore();" onmouseover="MM_swapImage('sisprofe_r7_c11','','profe/sisprofe_r7_c11_f2.gif',1);"><img name="sisprofe_r7_c11" src="profe/sisprofe_r7_c11.gif" width="44" height="53" border="0" id="sisprofe_r7_c11" alt="" /></a></td>
   <td rowspan="7"><img name="sisprofe_r7_c13" src="profe/sisprofe_r7_c13.gif" width="10" height="128" border="0" id="sisprofe_r7_c13" alt="" /></td>
   <td rowspan="2"><a <? if($nmc) echo ' href="#" onclick="notacur()" onmouseout="MM_swapImgRestore()" onmouseover="MM_swapImage('."'sisprofe_r7_c14','','profe/sisprofe_r7_c14_f2.gif',1);".'"'; ?>><img name="sisprofe_r7_c14" src="profe/sisprofe_r7_c14.gif" width="46" height="53" border="0" id="sisprofe_r7_c14" alt="" /></a></td>
   <td rowspan="7"><img name="sisprofe_r7_c15" src="profe/sisprofe_r7_c15.gif" width="5" height="128" border="0" id="sisprofe_r7_c15" alt="" /></td>
   <td colspan="2"><a <? if($nmc) echo 'href="#" onclick="informativa()" onmouseout="MM_swapImgRestore()" onmouseover="MM_swapImage('."'sisprofe_r7_c16','','profe/sisprofe_r7_c16_f2.gif',1);".'"'; ?>><img name="sisprofe_r7_c16" src="profe/sisprofe_r7_c16.gif" width="56" height="42" border="0" id="sisprofe_r7_c16" alt="" /></a></td>
   <td rowspan="3"><img name="sisprofe_r7_c18" src="profe/sisprofe_r7_c18.gif" width="5" height="62" border="0" id="sisprofe_r7_c18" alt="" /></td>
   <td rowspan="2" colspan="3"><a <? if($nmc) echo 'href="#" onclick="resumen()" onmouseout="MM_swapImgRestore()" onmouseover="MM_swapImage('."'sisprofe_r7_c19','','profe/sisprofe_r7_c19_f2.gif',1);".'"'; ?>><img name="sisprofe_r7_c19" src="profe/sisprofe_r7_c19.gif" width="43" height="53" border="0" id="sisprofe_r7_c19" alt="" /></a></td>
   <td rowspan="3"><img name="sisprofe_r7_c22" src="profe/sisprofe_r7_c22.gif" width="13" height="62" border="0" id="sisprofe_r7_c22" alt="" /></td>
   <td rowspan="2" colspan="4"><a <? if($nmc) echo 'href="#" onclick="inatra()" onmouseout="MM_swapImgRestore()" onmouseover="MM_swapImage('."'sisprofe_r7_c23','','profe/sisprofe_r7_c23_f2.gif',1);".'"'; ?>><img name="sisprofe_r7_c23" src="profe/sisprofe_r7_c23.gif" width="56" height="53" border="0" id="sisprofe_r7_c23" alt="" /></a></td>
   <td rowspan="7"><img name="sisprofe_r7_c27" src="profe/sisprofe_r7_c27.gif" width="6" height="128" border="0" id="sisprofe_r7_c27" alt="" /></td>
   <td><img src="profe/spacer.gif" width="1" height="42" border="0" alt="" /></td>
  </tr>
  <tr>
   <td rowspan="2" colspan="2"><img name="sisprofe_r8_c16" src="profe/sisprofe_r8_c16.gif" width="56" height="20" border="0" id="sisprofe_r8_c16" alt="" /></td>
   <td><img src="profe/spacer.gif" width="1" height="11" border="0" alt="" /></td>
  </tr>
  <tr>
   <td><img name="sisprofe_r9_c3" src="profe/sisprofe_r9_c3.gif" width="50" height="9" border="0" id="sisprofe_r9_c3" alt="" /></td>
   <td colspan="4"><img name="sisprofe_r9_c6" src="profe/sisprofe_r9_c6.gif" width="60" height="9" border="0" id="sisprofe_r9_c6" alt="" /></td>
   <td colspan="2"><img name="sisprofe_r9_c11" src="profe/sisprofe_r9_c11.gif" width="44" height="9" border="0" id="sisprofe_r9_c11" alt="" /></td>
   <td rowspan="5"><img name="sisprofe_r9_c14" src="profe/sisprofe_r9_c14.gif" width="46" height="75" border="0" id="sisprofe_r9_c14" alt="" /></td>
   <td colspan="3"><img name="sisprofe_r9_c19" src="profe/sisprofe_r9_c19.gif" width="43" height="9" border="0" id="sisprofe_r9_c19" alt="" /></td>
   <td colspan="4"><img name="sisprofe_r9_c23" src="profe/sisprofe_r9_c23.gif" width="56" height="9" border="0" id="sisprofe_r9_c23" alt="" /></td>
   <td><img src="profe/spacer.gif" width="1" height="9" border="0" alt="" /></td>
  </tr>
  <tr>
   <td rowspan="3" colspan="2"><a href="#" onclick="calendario()" onmouseout="MM_swapImgRestore();" onmouseover="MM_swapImage('sisprofe_r10_c3','','profe/sisprofe_r10_c3_f2.gif',1);"><img name="sisprofe_r10_c3" src="profe/sisprofe_r10_c3.gif" width="54" height="53" border="0" id="sisprofe_r10_c3" alt="" /></a></td>
   <td rowspan="4" colspan="2"><img name="sisprofe_r10_c5" src="profe/sisprofe_r10_c5.gif" width="5" height="66" border="0" id="sisprofe_r10_c5" alt="" /></td>
   
   <td rowspan="3"><a <? if($coo) echo 'href="#" onmouseout="MM_swapImgRestore()" onmouseover="MM_swapImage('."'sisprofe_r10_c7','','profe/sisprofe_r10_c7_f2.gif',1);".'"'; ?>><img name="sisprofe_r10_c7" src="profe/sisprofe_r10_c7.gif" width="42" height="53" border="0" id="sisprofe_r10_c7" alt="" /></a></td>
   <td rowspan="4"><img name="sisprofe_r10_c8" src="profe/sisprofe_r10_c8.gif" width="5" height="66" border="0" id="sisprofe_r10_c8" alt="" /></td>
   
   <td rowspan="3" colspan="3"><a <? if($nmc) echo 'onclick="formacion()" onmouseout="MM_swapImgRestore()" onmouseover="MM_swapImage('."'sisprofe_r10_c9','','profe/sisprofe_r10_c9_f2.gif',1);".'"'; ?>><img name="sisprofe_r10_c9" src="profe/sisprofe_r10_c9.gif" width="51" height="53" border="0" id="sisprofe_r10_c9" alt="" /></a></td>
   <td rowspan="4"><img name="sisprofe_r10_c12" src="profe/sisprofe_r10_c12.gif" width="11" height="66" border="0" id="sisprofe_r10_c12" alt="" /></td>
   <td rowspan="4"><img name="sisprofe_r10_c16" src="profe/sisprofe_r10_c16.gif" width="20" height="66" border="0" id="sisprofe_r10_c16" alt="" /></td>
   <td colspan="3"><a href="#" onclick="clave()" onmouseout="MM_swapImgRestore();" onmouseover="MM_swapImage('sisprofe_r10_c17','','profe/sisprofe_r10_c17_f2.gif',1);"><img name="sisprofe_r10_c17" src="profe/sisprofe_r10_c17.gif" width="55" height="42" border="0" id="sisprofe_r10_c17" alt="" /></a></td>
   <td rowspan="4"><img name="sisprofe_r10_c20" src="profe/sisprofe_r10_c20.gif" width="12" height="66" border="0" id="sisprofe_r10_c20" alt="" /></td>
   <td rowspan="3" colspan="2"><a href="#" onclick="datasa()" onmouseout="MM_swapImgRestore();" onmouseover="MM_swapImage('sisprofe_r10_c21','','profe/sisprofe_r10_c21_f2.gif',1);"><img name="sisprofe_r10_c21" src="profe/sisprofe_r10_c21.gif" width="30" height="53" border="0" id="sisprofe_r10_c21" alt="" /></a></td>
   <td rowspan="4"><img name="sisprofe_r10_c23" src="profe/sisprofe_r10_c23.gif" width="13" height="66" border="0" id="sisprofe_r10_c23" alt="" /></td>
   <td rowspan="3" colspan="2"><a href="#" onClick="cerrar()" onmouseout="MM_swapImgRestore();" onmouseover="MM_swapImage('sisprofe_r10_c24','','profe/sisprofe_r10_c24_f2.gif',1);"><img name="sisprofe_r10_c24" src="profe/sisprofe_r10_c24.gif" width="34" height="53" border="0" id="sisprofe_r10_c24" alt="" /></a></td>
   <td rowspan="4"><img name="sisprofe_r10_c26" src="profe/sisprofe_r10_c26.gif" width="9" height="66" border="0" id="sisprofe_r10_c26" alt="" /></td>
   <td><img src="profe/spacer.gif" width="1" height="42" border="0" alt="" /></td>
  </tr>
  <tr>
   <td rowspan="3" colspan="3"><img name="sisprofe_r11_c17" src="profe/sisprofe_r11_c17.gif" width="55" height="24" border="0" id="sisprofe_r11_c17" alt="" /></td>
   <td><img src="profe/spacer.gif" width="1" height="8" border="0" alt="" /></td>
  </tr>
  <tr>
   <td rowspan="2"><img name="sisprofe_r12_c28" src="profe/sisprofe_r12_c28.gif" width="346" height="16" border="0" id="sisprofe_r12_c28" alt="" /></td>
   <td><img src="profe/spacer.gif" width="1" height="3" border="0" alt="" /></td>
  </tr>
  <tr>
   <td colspan="2"><img name="sisprofe_r13_c3" src="profe/sisprofe_r13_c3.gif" width="54" height="13" border="0" id="sisprofe_r13_c3" alt="" /></td>
   <td><img name="sisprofe_r13_c7" src="profe/sisprofe_r13_c7.gif" width="42" height="13" border="0" id="sisprofe_r13_c7" alt="" /></td>
   <td colspan="3"><img name="sisprofe_r13_c9" src="profe/sisprofe_r13_c9.gif" width="51" height="13" border="0" id="sisprofe_r13_c9" alt="" /></td>
   <td colspan="2"><img name="sisprofe_r13_c21" src="profe/sisprofe_r13_c21.gif" width="30" height="13" border="0" id="sisprofe_r13_c21" alt="" /></td>
   <td colspan="2"><img name="sisprofe_r13_c24" src="profe/sisprofe_r13_c24.gif" width="34" height="13" border="0" id="sisprofe_r13_c24" alt="" /></td>
   <td><img src="profe/spacer.gif" width="1" height="13" border="0" alt="" /></td>
  </tr>
</table>
<?
$fecnot=date("Y").'-'.date("m").'-'.date("d");

//echo $fecnot;
$scal="Select * From noticias Where fechater >='$fecnot' AND profe='1' Order by corr DESC LIMIT 1";
$rescal=mysql_db_query($base,$scal);
while ($rcal=mysql_fetch_array($rescal)) {
	$corr=$rcal["corr"];
	$fec=cambia_normal($rcal["fechaini"]);
	$fet=cambia_normal($rcal["fechater"]);
	$ima=$rcal["ima"];
	$sqlnv="Select * From notivis  Where corrnot='$corr' AND usuario='$usu' AND more='1'";
	$resnv=mysql_db_query($base,$sqlnv);
	$rnv=mysql_fetch_array($resnv); 
	//echo $sqlnv;
	if (!$rnv || $rnv["more"]==0) {
		echo '<div id="avisos" style="DISPLAY: block; position:absolute; left: 30px; top: 100px; width: 700px; height: 224px;">
  <table width="100%" height="100%" border="0" align="center" cellpadding="5" cellspacing="0" bgcolor="#DFDFDF" class="borde">
  <form action="nomore.php" method="get" name="delenom" target="_blank">
  
    <tr><td height="5%"colspan="2" class="Estilo1" ><font 
            face=Webdings>4</font>'.$rcal["tit"].'&nbsp;&nbsp;&nbsp;';		
		echo '</td>
    </tr>
    <tr>
      <td width="11%" height="90%"  valign="top">';   
   if (file_exists('images/'.$ima) && $ima) echo '<img src="images/'.$ima.'">';
   else echo '<img src="images/insignia.gif" >';
      echo '</td>
      <td width="87%" valign="top" class="Estilo3" ><span class="Es4">Vigencia del Mensaje :'.$fec.' -> '.$fet.'</span><br>'.nl2br($rcal["deta"]).'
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


?>

</body>
</html>
