<?php session_start(); 
if (!session_is_registered('usu')) { 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="index.php"';
   echo '</script>';
   echo '</head>';

} 
include('sqlconect.php');

$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$tit=$row["nomb1"].' - '.$row["cdad1"];

$ssql = "SELECT * FROM usuarios WHERE iden='$usu'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$coo=$row["coordi"];
?><html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title><?php echo $tit ?></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet>
<style type="text/css">td img {display: block;}
.Estilo2 {
	font-size: 10px;
	color: #000066;
	font-family: Verdana, Arial, sans-serif;
}
</style>
<!--Fireworks 8 Dreamweaver 8 target.  Created Thu May 11 22:31:18 GMT-0400 2006-->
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
function clave() {
 centrico.location='chgpass.php';
}
function datasa() {
 centrico.location='misdatos.php';
}
function datalum() {
  un="alumno.php?cris=1"
  window.open(un,'stratos','scrollbars=yes,resizable=yes,width=750,height=400');
}

//-->
</script>
</head>
<body bgcolor="#ffffff" onLoad="MM_preloadImages('adm/sisadm_r7_c3_f2.gif','adm/sisadm_r7_c5_f2.gif','adm/sisadm_r7_c7_f2.gif','adm/sisadm_r7_c9_f2.gif','adm/sisadm_r7_c11_f2.gif','adm/sisadm_r7_c13_f2.gif','adm/sisadm_r7_c15_f2.gif','adm/sisadm_r7_c17_f2.gif');">
<table border="0" cellpadding="0" cellspacing="0" width="790">
<!-- fwtable fwsrc="sisadm.png" fwbase="sisadm.gif" fwstyle="Dreamweaver" fwdocid = "1351743706" fwnested="0" -->
  <tr>
   <td><img src="adm/spacer.gif" width="11" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="1" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="45" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="9" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="44" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="8" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="39" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="12" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="39" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="9" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="44" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="9" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="55" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="11" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="30" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="12" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="29" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="5" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="12" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="346" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="20" height="1" border="0" alt="" /></td>
   <td><img src="adm/spacer.gif" width="1" height="1" border="0" alt="" /></td>
  </tr>

  <tr>
   <td colspan="21"><img name="sisadm_r1_c1" src="adm/sisadm_r1_c1.gif" width="790" height="119" border="0" id="sisadm_r1_c1" alt="" /></td>
   <td><img src="adm/spacer.gif" width="1" height="119" border="0" alt="" /></td>
  </tr>
  <tr>
   <td colspan="19"><img name="sisadm_r2_c1" src="adm/sisadm_r2_c1.gif" width="424" height="9" border="0" id="sisadm_r2_c1" alt="" /></td>
   <td rowspan="8"><iframe src="centro.php" name="centrico" height="365" width="346" frameborder="0"> 
    Sorry, your browser doesn't support iframes. </iframe></td>
   <td rowspan="9"><img name="sisadm_r2_c21" src="adm/sisadm_r2_c21.gif" width="20" height="381" border="0" id="sisadm_r2_c21" alt="" /></td>
   <td><img src="adm/spacer.gif" width="1" height="9" border="0" alt="" /></td>
  </tr>
  <tr>
   <td rowspan="8"><img name="sisadm_r3_c1" src="adm/sisadm_r3_c1.gif" width="11" height="372" border="0" id="sisadm_r3_c1" alt="" /></td>
   <td colspan="16" background="adm/sisadm_r3_c2.gif"><span class="Estilo2"><strong>Bienvenido(a) : &nbsp;<?php echo $nombre; 
 echo '<br>&nbsp;Administración de Registros ';   
   ?></span></td>
   <td rowspan="4" colspan="2"><img name="sisadm_r3_c18" src="adm/sisadm_r3_c18.gif" width="17" height="302" border="0" id="sisadm_r3_c18" alt="" /></td>
   <td><img src="adm/spacer.gif" width="1" height="39" border="0" alt="" /></td>
  </tr>
  <tr>
   <td colspan="16"><img name="sisadm_r4_c2" src="adm/sisadm_r4_c2.gif" width="396" height="8" border="0" id="sisadm_r4_c2" alt="" /></td>
   <td><img src="adm/spacer.gif" width="1" height="8" border="0" alt="" /></td>
  </tr>
  <tr>
   <td colspan="16"><img name="sisadm_r5_c2" src="adm/sisadm_r5_c2.gif" width="396" height="235" border="0" id="sisadm_r5_c2" alt="" /></td>
   <td><img src="adm/spacer.gif" width="1" height="235" border="0" alt="" /></td>
  </tr>
  <tr>
   <td colspan="16"><img name="sisadm_r6_c2" src="adm/sisadm_r6_c2.gif" width="396" height="20" border="0" id="sisadm_r6_c2" alt="" /></td>
   <td><img src="adm/spacer.gif" width="1" height="20" border="0" alt="" /></td>
  </tr>
  <tr>
   <td rowspan="4"><img name="sisadm_r7_c2" src="adm/sisadm_r7_c2.gif" width="1" height="70" border="0" id="sisadm_r7_c2" alt="" /></td>
   <td rowspan="2"><a href="#" onclick="datalum()" onMouseOut="MM_swapImgRestore();" onMouseOver="MM_swapImage('sisadm_r7_c3','','adm/sisadm_r7_c3_f2.gif',1);"><img name="sisadm_r7_c3" src="adm/sisadm_r7_c3.gif" width="45" height="53" border="0" id="sisadm_r7_c3" alt="" /></a></td>
   <td rowspan="4"><img name="sisadm_r7_c4" src="adm/sisadm_r7_c4.gif" width="9" height="70" border="0" id="sisadm_r7_c4" alt="" /></td>
   <td rowspan="2"><a href="javascript:;" onMouseOut="MM_swapImgRestore();" onMouseOver="MM_swapImage('sisadm_r7_c5','','adm/sisadm_r7_c5_f2.gif',1);"><img name="sisadm_r7_c5" src="adm/sisadm_r7_c5.gif" width="44" height="53" border="0" id="sisadm_r7_c5" alt="" /></a></td>
   <td rowspan="4"><img name="sisadm_r7_c6" src="adm/sisadm_r7_c6.gif" width="8" height="70" border="0" id="sisadm_r7_c6" alt="" /></td>
   <td rowspan="2"><a href="javascript:;" onMouseOut="MM_swapImgRestore();" onMouseOver="MM_swapImage('sisadm_r7_c7','','adm/sisadm_r7_c7_f2.gif',1);"><img name="sisadm_r7_c7" src="adm/sisadm_r7_c7.gif" width="39" height="53" border="0" id="sisadm_r7_c7" alt="" /></a></td>
   <td rowspan="4"><img name="sisadm_r7_c8" src="adm/sisadm_r7_c8.gif" width="12" height="70" border="0" id="sisadm_r7_c8" alt="" /></td>
   <td rowspan="2"><a href="javascript:;" onMouseOut="MM_swapImgRestore();" onMouseOver="MM_swapImage('sisadm_r7_c9','','adm/sisadm_r7_c9_f2.gif',1);"><img name="sisadm_r7_c9" src="adm/sisadm_r7_c9.gif" width="39" height="53" border="0" id="sisadm_r7_c9" alt="" /></a></td>
   <td rowspan="4"><img name="sisadm_r7_c10" src="adm/sisadm_r7_c10.gif" width="9" height="70" border="0" id="sisadm_r7_c10" alt="" /></td>
   <td rowspan="2"><a href="javascript:;" onMouseOut="MM_swapImgRestore();" onMouseOver="MM_swapImage('sisadm_r7_c11','','adm/sisadm_r7_c11_f2.gif',1);"><img name="sisadm_r7_c11" src="adm/sisadm_r7_c11.gif" width="44" height="53" border="0" id="sisadm_r7_c11" alt="" /></a></td>
   <td rowspan="4"><img name="sisadm_r7_c12" src="adm/sisadm_r7_c12.gif" width="9" height="70" border="0" id="sisadm_r7_c12" alt="" /></td>
   <td><a href="#" onclick="clave()" onMouseOut="MM_swapImgRestore();" onMouseOver="MM_swapImage('sisadm_r7_c13','','adm/sisadm_r7_c13_f2.gif',1);"><img name="sisadm_r7_c13" src="adm/sisadm_r7_c13.gif" width="55" height="42" border="0" id="sisadm_r7_c13" alt="" /></a></td>
   <td rowspan="4"><img name="sisadm_r7_c14" src="adm/sisadm_r7_c14.gif" width="11" height="70" border="0" id="sisadm_r7_c14" alt="" /></td>
   <td rowspan="2"><a href="#" onclick="datasa()"  onMouseOut="MM_swapImgRestore();" onMouseOver="MM_swapImage('sisadm_r7_c15','','adm/sisadm_r7_c15_f2.gif',1);"><img name="sisadm_r7_c15" src="adm/sisadm_r7_c15.gif" width="30" height="53" border="0" id="sisadm_r7_c15" alt="" /></a></td>
   <td rowspan="4"><img name="sisadm_r7_c16" src="adm/sisadm_r7_c16.gif" width="12" height="70" border="0" id="sisadm_r7_c16" alt="" /></td>
   <td rowspan="2" colspan="2"><a href="#" onClick="cerrar()" onMouseOut="MM_swapImgRestore();" onMouseOver="MM_swapImage('sisadm_r7_c17','','adm/sisadm_r7_c17_f2.gif',1);"><img name="sisadm_r7_c17" src="adm/sisadm_r7_c17.gif" width="34" height="53" border="0" id="sisadm_r7_c17" alt="" /></a></td>
   <td rowspan="4"><img name="sisadm_r7_c19" src="adm/sisadm_r7_c19.gif" width="12" height="70" border="0" id="sisadm_r7_c19" alt="" /></td>
   <td><img src="adm/spacer.gif" width="1" height="42" border="0" alt="" /></td>
  </tr>
  <tr>
   <td rowspan="3"><img name="sisadm_r8_c13" src="adm/sisadm_r8_c13.gif" width="55" height="28" border="0" id="sisadm_r8_c13" alt="" /></td>
   <td><img src="adm/spacer.gif" width="1" height="11" border="0" alt="" /></td>
  </tr>
  <tr>
   <td rowspan="2"><img name="sisadm_r9_c3" src="adm/sisadm_r9_c3.gif" width="45" height="17" border="0" id="sisadm_r9_c3" alt="" /></td>
   <td rowspan="2"><img name="sisadm_r9_c5" src="adm/sisadm_r9_c5.gif" width="44" height="17" border="0" id="sisadm_r9_c5" alt="" /></td>
   <td rowspan="2"><img name="sisadm_r9_c7" src="adm/sisadm_r9_c7.gif" width="39" height="17" border="0" id="sisadm_r9_c7" alt="" /></td>
   <td rowspan="2"><img name="sisadm_r9_c9" src="adm/sisadm_r9_c9.gif" width="39" height="17" border="0" id="sisadm_r9_c9" alt="" /></td>
   <td rowspan="2"><img name="sisadm_r9_c11" src="adm/sisadm_r9_c11.gif" width="44" height="17" border="0" id="sisadm_r9_c11" alt="" /></td>
   <td rowspan="2"><img name="sisadm_r9_c15" src="adm/sisadm_r9_c15.gif" width="30" height="17" border="0" id="sisadm_r9_c15" alt="" /></td>
   <td rowspan="2" colspan="2"><img name="sisadm_r9_c17" src="adm/sisadm_r9_c17.gif" width="34" height="17" border="0" id="sisadm_r9_c17" alt="" /></td>
   <td><img src="adm/spacer.gif" width="1" height="1" border="0" alt="" /></td>
  </tr>
  <tr>
   <td><img name="sisadm_r10_c20" src="adm/sisadm_r10_c20.gif" width="346" height="16" border="0" id="sisadm_r10_c20" alt="" /></td>
   <td><img src="adm/spacer.gif" width="1" height="16" border="0" alt="" /></td>
  </tr>
</table>
</body>
</html>
