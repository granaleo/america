<?php 
include('sqlconect.php');include('fecha.php');
?><html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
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
<style type="text/css">
<!--
.Estilo1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #006699;
	cursor: hand;
}
.Estilo2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #ffffff;
	cursor: hand;
	border: 1px solid #000066;
}
.Estilo3 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #0066ff;
}
.Es4 {
	font-family: Geneva, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #000066;
}
-->
</style>
</head>

<body leftmargin="0" topmargin="0" rightmargin="0" bottommargin="0" marginwidth="0" marginheight="0">
<table width="99%" border="0" cellspacing="0" cellpadding="0">
  <tr onClick="javascript:showLevel('menu1','img1')">
    <td width="2%" align="center" valign="middle" ><img src="uno.gif" id=img1></td>
    <td width="98%" valign="middle" class="Estilo1">Ayuda On line		
	</td>
  </tr>
  <tr>
    <td colspan="2">
		<div id=menu1 style="DISPLAY: none">
		<table  cellspacing=1 cellpadding=0 width="100%" border=0>	
    	<tr onClick="javascript:showLevel2('opc10')">
		<td bgcolor="#0066CC" class="Estilo2"><font color="#ffffff" face="Webdings">4</font>Consideraciones Generales de los datos y contraseñas</td></tr>
		</table>
		<div id=opc10 style="DISPLAY: none"> 
	    <table  cellspacing=0 cellpadding=0 width="99%" border=0>	
    	<tr><td valign="middle"class="Estilo3">
		    <font color="#000066" face="Webdings">4</font>No se olvide que debe actualizar sus datos al recibir su login y contraseña.<br />
		    <font color="#000066" face="Webdings">4</font>Las contraseñas por seguridad deben ser cambiadas cada 2 meses.<br />
			<font color="#000066" face="Webdings">4</font>Si por algun motivo olvida su contraseña, en la pantalla inicial de bienvenida existe un link que lo llevara a un proceso para enviarle via email la ultima contraseña activa, por lo tanto, el correo electronico debe estar bien ingresado <strong>(reviselo)</strong>. Ademas que toda la informacion navega a traves de los correos electronicos,  es definitvamente necesario que este bien ingresado.<br />
            </td></tr>
		</table>
		</div>
	    <table  cellspacing=1 cellpadding=0 width="100%" border=0>	
    	<tr onClick="javascript:showLevel2('opc11')">
		<td bgcolor="#0066CC" class="Estilo2"><font color="#ffffff" face="Webdings">4</font>Niveles de Usuario </td></tr>
		</table>
		<div id=opc11 style="DISPLAY: none"> 
	    <table  cellspacing=0 cellpadding=0 width="100%" border=0>	
    	<tr><td valign="middle"class="Estilo3">
		    <font color="#000066" face="Webdings">4</font>Los profesores de Asignaturas solamente pueden ingresar notas y ver las notas ingresadas en sus subsectores, ademas de poder cambiar sus contraseñas de ingreso y modificar sus email, por donde llegara toda la información y notas ingresadas.<br>
            <font color="#000066" face="Webdings">4</font>Los profesores Jefes de Curso, ademas de poder ingresar sus notas y poder visualizarlas, ellos pueden ingresar anotaciones, ver la realdiad general del curso, ver el estado por cada asignaturas y la situació de cada alumno, y las opciones generales de poder cambiar sus contraseñas de ingreso y modificar sus email, por donde llegara toda la información y notas ingresadas. <br>
            <font color="#000066" face="Webdings">4</font>Los coordinarores de Básica y Media fuera de tener las opciones de profesores de asignatura, de jefes de Curso si corresponde y de editar sus datos, ademas pueden crear el calendario de pruebas por semestre y ver las pruebas que solicito una revision. </td></tr>
		</table>
		</div>
		<table  cellspacing=1 cellpadding=0 width="100%" border=0>	
    	<tr onClick="javascript:showLevel2('opc12')">
		<td bgcolor="#0066CC" class="Estilo2"><font color="#ffffff" face="Webdings">4</font>Consideraciones para Ingresar Notas </td></tr>
		</table>
		<div id=opc12 style="DISPLAY: none"> 
	    <table  cellspacing=0 cellpadding=0 width="100%" border=0>	
    	<tr><td valign="middle"class="Estilo3">
		    <font color="#000066" face="Webdings">4</font>Luego de hacer click sobre el boton de &laquo;Ingreso de Notas&raquo;, se abre una ventana en donde el usuario debe seleccionar el Curso y el Subsector, si tiene pruebas programadas aparecera un mensaje, indicando que tiene una prueba programada a una fecha determinada, debe elejir el tipo de prueba (NO programada o Programada), luego de seleccionar la que corresponda, presione el boton &laquo;Editar Prueba Parcial&raquo;.<br />
			<font color="#000066" face="Webdings">4</font>Si la prueba es programada, le fecha y la descripcion de la prueba estaran por defecto y no podran cambiar estos datos, si no esta programada debe indicar la <strong>FECHA DE LA PRUEBA</strong> y la descripcion de esta.<br />
			<font color="#000066" face="Webdings">4</font>El concepto de <strong>Cerrar Nota</strong> se refiere a que, si esta colocando la 1º nota debe cerrar esa nota para poder colocar la 2º, este proceso de cerrar habiiltia para que sea vista en el portal de los alumnos y Apoderados, luego de ser enviada al Coordinador respectivo y a direccion como email.<br />
			<font color="#000066" face="Webdings">4</font>Para colocar una nota <strong>COEFICIENTE 2</strong>, debe habilitar el casillero al momnento de cerrar la nota respectiva, si la nota no se cierra se anula el proceso de coeficiente 2, osea de duplicar la nota en la hoja de los alumnos.<br /> 
            </td></tr>
		</table>
		</div>

		</div>
	</td>
  </tr>
  <tr  onClick="javascript:showLevel('menu2','img2')">
    <td width="2%" align="center" valign="middle"><img src="dos.gif" id=img2></td>
    <td width="98%" valign="middle" class="Estilo1">Noticias / Eventos</td>
  </tr>
  <tr>
    <td colspan="2">
<div id=menu2 style="DISPLAY: block">			  
<table width="100%" border="0" align="center" cellpadding="0" cellspacing="1" class="borde2">
<?		
$scal="Select * From noticias Where profe='1' Order by corr DESC";
$rescal=mysql_db_query($base,$scal);
while ($rcal=mysql_fetch_array($rescal)) {
	$corr=$rcal["corr"];
	$fec=cambia_normal($rcal["fechaini"]);
	$fet=cambia_normal($rcal["fechater"]);
		echo '<tr><td bgcolor="#0066CC" class="Estilo2" onClick="javascript:showLevel2('."'noti".$corr."'".')" 
		      style="cursor: pointer;" ><font face=Webdings>4</font>'.$rcal["tit"].'
		   		<div id="noti'.$corr.'" style="DISPLAY: none">	
				<table width="99%" border="0" align="center" cellpadding="0" cellspacing="0" bgcolor="#DFDFDF">
				 <tr><td valign="top" class="Estilo3" ><span class="Es4">Vigencia del Mensaje :'.$fec.' -> '.$fet.'</span><br>'.
				      nl2br($rcal["deta"]).'</td></tr>
  		 		</table>
	 			</div>
			  </td></tr>';
 }
?>						
</table>
	</div><br>
	
	</td>
  </tr>
  <tr>
    <td colspan="2">&nbsp;</td>
  </tr>
</table>

</body>
</html>
