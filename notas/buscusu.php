<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >

</head>

<?php
if (!$iden){
    require('usuario.php');
	exit;
}
include('sqlconect.php');
$ssql = "SELECT * FROM usuarios WHERE iden='$iden'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$nomb=$row["nomb"]; 
$pasw=$row["pasw"];
$tipo=$row["tipo"];
$codpro=$row["codpro"];
$rutusu=$row["rutusu"];
$caraca=$row["caraca"];
$mailaca=$row["mailaca"];



if (!$row){    $reg="s";  }
?>
<form action="grabusu.php" method="post">
  <h2>&nbsp;&nbsp; Edici&oacute;n de Usuarios</h2>
  <table width="75%" border="0">
    <tr> 
      <td width="30%"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Codigo 
          unico : </font></div></td>
      <td colspan="3"> <div align="left"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><?php echo $iden ?> 
          <input name="iden" type="hidden" value="<?php echo $iden ?>">
          </font></div></td>
    </tr>
    <tr> 
      <td height="21"> <p align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nombre 
          :</font></p></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nomb" type="text" id="nomb" value="<?php echo $nomb ?>" size="37" maxlength="35">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Password 
          : </font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="pasw" type="text" id="pasw" value="<?php echo $pasw ?>" size="5" maxlength="5">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Tipo 
          : </font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <select name="tipo">
          <option value="0" >Seleccione el tipo de Usuario</option>
          <option value="1" <? if ($tipo==1) echo ' selected ' ?>>Supervisor</option>
          <option value="2" <? if ($tipo==2) echo ' selected ' ?>>Administrativo</option>
          <option value="3" <? if ($tipo==3) echo ' selected ' ?>>Profesor</option>
          <option value="4" <? if ($tipo==4) echo ' selected ' ?>>Apoderados</option>
          <option value="5" <? if ($tipo==5) echo ' selected ' ?>>Alumnos</option>
          <option value="7" <? if ($tipo==7) echo ' selected ' ?>>Consultas</option>
          <option value="8" <? if ($tipo==8) echo ' selected ' ?>>Inspectoria</option>
        </select>
      </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Codigo 
          Profe : </font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
<? $sSQL="Select * From profesor Order by appat_pr, apmat_pr, nom_pr";
$result=mysql_db_query($base,$sSQL);
echo '<select name="codpro">';
while ($row=mysql_fetch_array($result))
{
echo '<option value='.$row["cod_pr"];
if ($codpro==$row["cod_pr"]) echo ' selected ';
echo '>'.$row["appat_pr"].' '.$row["apmat_pr"].', '.$row["nom_pr"].' '.' </option>';
}
echo '</select>';
?>		
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Rut 
          Apoderado/Alumno :</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="rutusu" type="text" id="rutusu" value="<?php echo $rutusu ?>" size="11" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Cargo 
          Academico :</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="caraca" type="text" id="caraca" value="<?php echo $caraca ?>" size="37" maxlength="35">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">e-m@il 
          Acad&eacute;mico :</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="mailaca" type="text" id="mailaca" value="<?php echo $mailaca ?>" size="42" maxlength="40">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="reg" type="hidden" value="<?php echo $reg ?>">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td width="13%"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="gra" type="submit" class="marquesina" id="gra" value="Grabar">
        </font></td>
      <td width="14%"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="eli" type="submit" class="marquesina" id="eli" value="Eliminar">
        </font></td>
      <td width="43%"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="vol" type="submit" class="marquesina" id="vol" value="Volver">
        </font></td>
    </tr>
  </table>

</form>