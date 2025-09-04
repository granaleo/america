<?php    
		  include("fecha.php");				  
		  include("sqlconect.php");				  
$mmi = array("Ene", "Feb","Mar","Abr","May","Jun","Jul","Ago","Sept","Oct","Nov","Dic"); 
$ssql = "SELECT * FROM noticias where corr='5'"; 
$result=mysql_db_query($base,$ssql);
$rnot=mysql_fetch_array($result);
$fec=cambia_normal($rnot["fechaini"]);
$ima=$rnot["ima"];

	  ?><html>
<head>
<title>Noticias de Zkuadra Chile Ltda.</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet>
</head>
            
<body>
<div id="c1" style="position:absolute; left: 49px; top: 67px; width: 681px; height: 224px;">
  <table width="100%" height="100%" border="0" align="center" cellpadding="5" cellspacing="0" bgcolor="#DFDFDF" class="borde">
    <tr><td height="10%"colspan="3" class="letraceldasmenulateralCopia" ><font 
            face=Webdings>4</font><?php  echo $rnot["tit"];  ?>  </td>
    </tr>
    <tr>
      <td width="11%" height="90%"  valign="top"><?   
   if (file_exists('images/'.$ima) && $ima) echo '<img src="images/'.$ima.'">';
   else echo '<img src="images/insignia.gif" >';
?>      </td>
      <td width="2%" valign="top" class="letra4" >&nbsp;</td>
      <td width="87%" valign="top" class="letra4" ><?php 
	echo $fec.'<br>'.nl2br($rnot["deta"]);
	?></td>
    </tr>
    <tr><td height="10%"colspan="3" align="center"  ><input name="radiobutton" type="checkbox" class="radio" value="radiobutton">
      No volver a mostrar<br><br>
      <input name="Submit" type="submit" class="boton" value="Cerrar esta ventana"></td>
    </tr>
	
  </table>
</div>
</br>
</body>
</html>
