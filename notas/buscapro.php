<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script> 

function compruebarut(){ 
   nrut = document.profe.rut_pr.value
   var texto 
   RUTValido=true 
   if (nrut == "") 
      RUTValido=false 
   else{ 
      i=11
      do {
	      --i
         actual = nrut.charAt(i) 
	  } while (actual=="")
	  veri=actual
	  --i
	  guion = nrut.charAt(i) 
      if (guion != "-") {
	      RUTValido=false 
	  } else {
	   a=2
	   car=mar=0
	   dig=""
	   while (i!=0){
	        --i
            val = (nrut.charAt(i))
    		if (isNaN(val)) {
			   RUTValido=false 
			   break;
			}
			car+=(val*a)
			++a
			if (a>7) {
			   a=2
			}
       }
       mar=parseInt(car/11)
	   mar*=11
	   mar=car-mar
	   mar=11-mar
	   dig=mar
	   if (mar==10) dig="K"
	   if (mar==11) dig="0"
       if (dig!=veri)  RUTValido=false 
	  }
   } 
   if (!RUTValido){ 
         alert ("el rut no es valido") 
         document.profe.rut_pr.select() 
         document.profe.rut_pr.focus()    
   } 
} 
</script> 

</head>

<?php

if (!$cod_pr) {
    include('profesor.php');
	exit;
}
include('sqlconect.php');

$ssql = "SELECT * FROM profesor WHERE cod_pr='$cod_pr'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$nom_pr=$row["nom_pr"]; 
$appat_pr=$row["appat_pr"]; 
$apmat_pr=$row["apmat_pr"]; 
$tit_pr=$row["tit_pr"]; 
$rut_pr=$row["rut_pr"];
$tipo=$row["tipo"];
$imagen=$row["imagen"];

if (!$row)
{ $reg="s"; }
 else {
 $reg="n";
 }
?>
  <h2>&nbsp;&nbsp; Edici&oacute;n Maestro de Profesores/Administrativos</h2>
  <table width="98%" border="0">
    <tr>
      <td></td>
      <td colspan="3"></td>
      <td rowspan="9" align="center" valign="top"><table width="98%" border="1" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td align="center" class="boton"><?
		  if ($row) {
			 echo '<form name="envio" action="subepro.php" method="post" enctype="multipart/form-data">';
			 if (file_exists('images/'.$imagen)&& $imagen) echo '<img src="images/'.$imagen.'" class="borde">';
	         echo '<br><input name="codigo" type="hidden" id="codigo" value="'.$cod_pr.'">   
				  <a href="elimiprofe.php?cod='.$cod_pr.'&fil='.$imagen.'"><img src="cruz.gif" alt="Haga click aqui para eliminar esta imagen" width="13" height="13" border="0"></a>   
			       Subir Imagen<br> <input name="userfile" type="file" size="10" maxlength="10"><br>
			       <input type="submit" value="Enviar">
                   </form>';
			}


?>          </td>
        </tr>
      </table></td>
    </tr>
<form name=profe action="grabapro.php" method="post">
	
    <tr> 
      <td width="20%"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Codigo 
      unico : </font></div></td>
      <td colspan="3"> <div align="left"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><?php echo $cod_pr ?> 
          <input name="cod_pr" type="hidden" value="<?php echo $cod_pr ?>">
          </font></div></td>
    </tr>
    <tr> 
      <td height="21"> <p align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">R.U.N. 
          :</font></p></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="rut_pr" type="text" id="rut_pr2" value="<?php echo $rut_pr ?>" size="12" maxlength="10" onBlur="compruebarut()">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nombres 
          : </font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nom_pr" type="text" value="<?php echo $nom_pr ?>" size="42" maxlength="40">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Apellido 
          Paterno :</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="appat_pr" type="text" id="appat_pr" value="<?php echo $appat_pr ?>" size="26" maxlength="25">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Apellido 
          Materno :</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="apmat_pr" type="text" id="apmat_pr" value="<?php echo $apmat_pr ?>" size="26">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Titulado/Habilitado 
          :</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="tit_pr" type="text" id="tit_pr" value="<?php echo $tit_pr ?>" size="42" maxlength="40">
        </font></td>
    </tr>
    <tr>
      <td align="right" class="acta12">Tipo </td>
      <td colspan="3"><select name="tipo">
        <option value="0" >Seleccione ....</option>
        <option value="1" <? if ($tipo==1) echo ' selected '; ?>>Profesor</option>
        <option value="2" <? if ($tipo==2) echo ' selected '; ?>>Administrativo</option>
      </select>
      </td>
    </tr>
    <tr> 
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="reg" type="hidden" value="<?php echo $reg ?>">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td width="10%"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="gra" type="submit" class="marquesina" id="gra" value="Grabar">
      </font></td>
      <td width="7%"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="eli" type="submit" class="marquesina" id="eli" value="Eliminar">
      </font></td>
      <td width="30%"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="vol" type="submit" class="marquesina" id="vol" value="Volver">
      </font></td>
      <td width="33%">&nbsp;</td>
    </tr>
</form>
  </table>

