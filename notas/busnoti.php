<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<style type="text/css">
<!--
.Estilo1 {color: #FFFFFF}
-->
</style>
</head>

<?php
include('sqlconect.php');include('fecha.php');$fecnot=cambia_mysql($fecn);
$ssql = "SELECT * FROM noticias WHERE corr='$corr'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
if ($row){    
	$tit=$row["tit"]; 
	$deta=$row["deta"]; 
	$ima=$row["ima"]; 
	$fac=cambia_normal($row["fechaini"]);  
	$fte=cambia_normal($row["fechater"]);  
	$fep=cambia_normal(substr($row["fecha"],0,10));  
	$hep=substr($row["fecha"],11,8);  
	$apod=$row["apod"]; $profe=$row["profe"]; 
	$pagi=$row["pagi"]; $ema=$row["ema"]; 
	$dini=substr($fep,0,2);  
	$mini=substr($fep,3,2);  
	$aini=substr($fep,6,4);  
} else {    $reg="s";  }
?>
  <h2>&nbsp;&nbsp;Noticias/Eventos para el portal de Apoderador/Profesores</h2>
<form action="grabnoti.php" method="post">
  <table width="98%" border="0" align="center" cellpadding="0" cellspacing="0">
    <tr> 
      <td colspan="2" class="letra4">Titulo :  <input name="tit" type="text" id="tit" value="<? echo $tit ?>" size="100" maxlength="200" /></td>
    </tr>
    <tr> 
      <td  colspan="2" class="letra4">Detalle 
          de la noticia <br>
          <textarea name="deta" cols="90" rows="16" id="deta"><?php echo $deta ?></textarea>      </td>
    </tr>
    <tr>
      <td  align="right" class="letra4">Fecha de muestra : </td>
      <td class="letra4"><input name="fechaini" type="text" id="fechaini" value="<? echo $fac; ?>" size="11" maxlength="10" />      </td>
    </tr>
    <tr>
      <td  align="right" class="letra4">Fecha de Termino :</td>
      <td class="letra4"><input name="fechater" type="text" id="fechater" value="<? echo $fte; ?>" size="11" maxlength="10" /></td>
    </tr>
    <tr>
      <td  align="right" class="letra4">Fecha de Ingreso : </td>
      <td class="letra4"><? echo $fep.' - '.$hep; ?></td>
    </tr>
    <tr>
      <td height="29" align="right" class="letra4">Tipo de envio : </td>
      <td class="letra4">
	  <input name="pagi" type="checkbox" class="radio" id="pagi" value="1" <? if ($pagi==1) echo ' checked'; ?>>
      Por p&aacute;gina &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <input name="ema" type="checkbox" class="radio" id="ema" value="1" <? if ($ema==1) echo ' checked'; ?>>
      Por Seleccioin (Familia, Alumno, email/Impresi&oacute;n) </td>
    </tr>
    <tr>
      <td height="29" align="right" class="letra4">Destino : </td>
      <td class="letra4">
	  <input name="apod" type="checkbox" class="radio" id="apod" value="1" <? if ($apod==1) echo ' checked'; ?> />
        Apoderados &nbsp;&nbsp;&nbsp;&nbsp;
      <input name="profe" type="checkbox" class="radio" id="profe" value="1"<? if ($profe==1) echo ' checked'; ?> />
        Profesores</td>
    </tr>
    <tr> 
      <td width="23%">&nbsp;</td>
      <td width="77%"> <input name="reg" type="hidden" value="<?php echo $reg ?>" />
      <input name="corr" type="hidden" id="corr" value="<?php echo $corr ?>" /></td>
    </tr>
    <tr> 
      <td colspan="2" align="center" >
        <input name="gra" type="submit" class="marquesina" id="gra" value="Grabar">
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <input name="eli" type="submit" class="marquesina" id="eli" value="Eliminar">
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
      <input name="vol" type="submit" class="marquesina" id="vol" value="Volver"></td>
    </tr>
  </table>
</form>
<span class="titulobusc"><strong>&nbsp;&nbsp;&nbsp;&nbsp;Estadisticas de Visita:</strong></span>
<table width="95%" border="0" align="center" cellpadding="0" cellspacing="2" bgcolor="#CCCCCC" class="borde">
  <tr>
    <td width="12%" height="30" align="center" valign="middle" class="letra4"><strong>Dias</strong></td>
<?
if (!$reg) {
	$mes = array("0"  =>"Dom", 
				 "1"  =>"Lun",
				 "2"  =>"Mar",
				 "3"  =>"Mie",
				 "4"  =>"Jue",
				 "5"  =>"Vie",
				 "6"  =>"Sab" ); 
$aap=$aini; $mmp=$mini; $ddp=$dini;
for ($a=1;$a<31;++$a) {
	$val=mktime(09,09,09,$mini,$dini,$aini);
	$crr=date("w",$val);
	
	echo '<td width="3%" align="center" class="letra7">'.$dini.'<br>'.$mes[$crr].'</td>';
	++$dini;
	if (!checkdate($mini,$dini,$aini)) { 
	    $dini=1; ++$mini;
	}
}


?>	
  </tr>
  <tr>
    <td height="24" align="right"><span class="letra4"><strong> &nbsp;  Apoderados :</strong></span></td>
    <?
$aini=$aap; $mini=$mmp; $dini=$ddp;

for ($a=1;$a<31;++$a) {
	$val=mktime(09,09,09,$mini,$dini,$aini);
	$crr=date("w",$val);
	$fs=$aini.'-'.$mini.'-'.$dini;
	
	$ssql = "SELECT * FROM notivis WHERE corrnot='$corr' AND fecha='$fs' AND tipo='4'"; 
	$result=mysql_db_query($base,$ssql);
	$row=mysql_fetch_array($result);
	$num=mysql_num_rows($result);
	
	echo '<td align="center" valign="middle" bgcolor="#666666" class="letra7 Estilo1">'.$num.'</td>';
	++$dini;
	if (!checkdate($mini,$dini,$aini)) { 
	    $dini=1; ++$mini;
	}
}
?>	
  </tr>
  <tr>
    <td height="24" align="right"><span class="letra4"><strong>&nbsp; Profesores :</strong></span></td>
<?
$aini=$aap; $mini=$mmp; $dini=$ddp;

for ($a=1;$a<31;++$a) {
	$val=mktime(09,09,09,$mini,$dini,$aini);
	$crr=date("w",$val);
	$fs=$aini.'-'.$mini.'-'.$dini;
	
	$ssql = "SELECT * FROM notivis WHERE corrnot='$corr' AND fecha='$fs' AND tipo='3'"; 
	$result=mysql_db_query($base,$ssql);
	$row=mysql_fetch_array($result);
	$num=mysql_num_rows($result);
	
	echo '<td align="center" valign="middle" bgcolor="#666666" class="letra7 Estilo1">'.$num.'</td>';
	++$dini;
	if (!checkdate($mini,$dini,$aini)) { 
	    $dini=1; ++$mini;
	}
}
}
?>	
  </tr>
</table>
<br />
<br />

