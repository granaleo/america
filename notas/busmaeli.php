 <head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<style type="text/css">
<!--
.Estilo1 {font-size: 8px}
.Estilo2 {
	font-family: Verdana, Arial, sans-serif;
	font-size: 9px;
	color: #804000;
	border: 1px solid #FF0000;
}
-->
</style>
</head>

<?php
/* print $iden_al;*/

include('sqlconect.php');include('fecha.php');
if ($barra)
$ssql = "SELECT * FROM libros WHERE codlib='$corr'"; 
else 
$ssql = "SELECT * FROM libros WHERE corr='$corr'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$codlib=$row["codlib"]; 
$titlib=$row["titlib"]; 
$autlib=$row["autlib"]; 
$editlib=$row["editlib"]; 
$tipolibro=$row["tipolibro"]; 
$ubilibro=$row["ubilibro"]; 
$curso=$row["curso"]; 
$deslib=$row["deslib"]; 
$diapre=$row["diapre"]; 

$temlib=$row["temlib"]; 

$estado=$row["estado"]; 
$fecing=cambia_normal($row["fecing"]); 

if (!$row) { $reg="s";
} else { $reg="n"; }
?>
<form action="gramaeli.php" method="post">
  <h2>&nbsp;&nbsp; Edici&oacute;n Maestro de Biblioteca</h2>
  <table width="98%" border="0">
    <tr>
      <td width="15%" align="right" class="letra4">Codigo</td>
      <td colspan="2" class="acta12"><input name="codlib" type="text" id="codlib" value="<?php echo $codlib  ?>" size="12" maxlength="10" />
      </td>
      <td width="35%" rowspan="7" align="center" valign="top" class="Estilo2">Codigo de Barra<br /><? 
 define (__TRACE_ENABLED__, false);
 define (__DEBUG_ENABLED__, false);
								   
 require("barcode.php");		   
 require("i25object.php");
 require("c39object.php");
 require("c128aobject.php");
 require("c128bobject.php");
 require("c128cobject.php");
 						  
/* Default value */
if (!isset($output))  $output   = "jpeg"; 
if (!isset($drawtext))  $drawtext   = "on"; 
if (!isset($barcode)) $barcode  = $codlib; //"0123456789";
if (!isset($type))    $type     = "C128A";
if (!isset($width))   $width    = "220";
if (!isset($height))  $height   = "60";
if (!isset($xres))    $xres     = "1";
if (!isset($font))    $font     = "5";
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
?>
      </td>
    </tr>
    <tr>
      <td align="right" class="letra4">Titulo </td>
      <td colspan="2" class="acta12"><input name="titlib" type="text" id="titlib2" value="<?php echo $titlib ?>" size="70" maxlength="180" />
      </td>
    </tr>
    <tr>
      <td align="right" class="letra4">Autor : </td>
      <td colspan="2" class="acta12"><input name="autlib" type="text" id="autlib" value="<?php echo $autlib  ?>" size="60" maxlength="100" />
      </td>
    </tr>
    <tr>
      <td align="right" class="letra4">Editorial : </td>
      <td colspan="2" class="acta12"><input name="editlib" type="text" id="editlib" value="<?php echo $editlib  ?>" size="60" maxlength="100" />
      </td>
    </tr>
    <tr>
      <td align="right" class="letra4">Tipo : </td>
      <td colspan="2" class="acta12"><select name="tipolibro">
          <?
        $SQLcur="Select * From tipolibro Order By deta";
        $rescat=mysql_db_query($base,$SQLcur);
        echo '<option value=0>Seleccione tipo de Material</option>';
        while ($rcat=mysql_fetch_array($rescat)) {
          $dettp=$rcat["deta"];$codtp=$rcat["corr"];
          echo '<option value='.$codtp; if ($tipolibro==$codtp) {echo " SELECTED ";} echo'>'.$dettp.'</option>';
          }
        ?>
        </select>
      </td>
    </tr>
    <tr>
      <td align="right" class="letra4">Ubicaci&oacute;n : </td>
      <td colspan="2" class="acta12"><select name="ubilibro">
          <?
        $SQLcur="Select * From ubicalibro Order By deta";
        $rescat=mysql_db_query($base,$SQLcur);
        echo '<option value=0>Seleccione Ubicaci&oacute;n</option>';
        while ($rcat=mysql_fetch_array($rescat)) {
          $detul=$rcat["deta"];$codul=$rcat["corr"];
          echo '<option value='.$codul; if ($ubilibro==$codul) {echo " SELECTED ";} echo'>'.$detul.'</option>';
          }
        ?>
        </select>
      </td>
    </tr>
    <tr>
      <td align="right" class="letra4">Curso : </td>
      <td colspan="2" class="acta12"><select name="curso">
          <?
        $SQLcur="Select * From cursos Order By coden_c, nrocur_c, letcur_c";
        $rescat=mysql_db_query($base,$SQLcur);
        echo '<option value=0>Seleccione el Curso recomendado</option>';
        while ($rcat=mysql_fetch_array($rescat)) {
          $detcur=$rcat["nom_c"];$codcu=$rcat["coden_c"].'-'.$rcat["nrocur_c"].$rcat["letcur_c"];
          echo '<option value='.$codcu; if ($curso==$codcu) {echo " SELECTED ";} echo'>'.$detcur.'</option>';
          }
        ?>
        </select>
      </td>
    </tr>
    <tr>
      <td align="right" class="letra4">Estado : </td>
      <td colspan="2" class="acta12"><select name="estado">
          <?
        $SQLcur="Select * From estadolibro Order By deta";
        $rescat=mysql_db_query($base,$SQLcur);
        echo '<option value=0>Seleccione el estado del Material</option>';
        while ($rcat=mysql_fetch_array($rescat)) {
          $detel=$rcat["deta"];$codel=$rcat["corr"];
          echo '<option value='.$codel; if ($estado==$codel) {echo " SELECTED ";} echo'>'.$detel.'</option>';
          }
        ?>
        </select>
      </td>
      <td align="center" class="letra4">Fecha Ingreso : <span class="acta12">
        <input name="fecing" type="text" id="fecing" value="<?php echo $fecing   ?>" size="10" maxlength="10" />
      </span></td>
    </tr>
    <tr>
      <td align="right" class="letra4">Dias de Prestamo : </td>
      <td width="16%" class="letra4"><select name="diapre">
          <option value="1" <?php if ($diapre==1) echo " selected "; ?>>1</option>
          <option value="2" <?php if ($diapre==2) echo " selected "; ?>>2</option>
          <option value="3" <?php if ($diapre==3) echo " selected "; ?>>3</option>
          <option value="4" <?php if ($diapre==4) echo " selected "; ?>>4</option>
          <option value="5" <?php if ($diapre==5) echo " selected "; ?>>5</option>
          <option value="10" <?php if ($diapre==10) echo " selected "; ?>>10</option>
          <option value="14" <?php if ($diapre==14) echo " selected "; ?>>14</option>
          <option value="15" <?php if ($diapre==15) echo " selected "; ?>>15</option>
          <option value="30" <?php if ($diapre==30) echo " selected "; ?>>30</option>
          <option value="45" <?php if ($diapre==45) echo " selected "; ?>>45</option>
          <option value="60" <?php if ($diapre==60) echo " selected "; ?>>60</option>
          <option value="75" <?php if ($diapre==75) echo " selected "; ?>>75</option>
          <option value="90" <?php if ($diapre==90) echo " selected "; ?>>90</option>
      </select></td>
      <td width="34%" align="center" class="letra4">&nbsp;</td>
      <td align="center" class="letra4">&nbsp;</td>
    </tr>
    <tr>
      <td colspan="4" align="center" class="Estilo1">&nbsp;</td>
    </tr>
    <tr>
      <td colspan="4" align="center" class="letra4">Tema 
        :
        <select name="temlib">
          <?
        $SQLcur="Select * From temalibro Order By destem";
        $restem=mysql_db_query($base,$SQLcur);
	    echo '<option value=0>Sin Tema definido</option>';

        while ($rtem=mysql_fetch_array($restem)) {
          $dtem=$rtem["destem"];$ctem=$rtem["codtem"];
          echo '<option value='.$ctem ?>
          <?php if ($temlib==$ctem) {echo "SELECTED";} ?>
          <?php echo'>'.$dtem.'</option>';
          }
        ?>
      </select></td>
    </tr>
    <tr>
      <td colspan="4" align="center" class="Estilo1">&nbsp;</td>
    </tr>
    <tr>
      <td align="right" valign="top" class="letra4">Descripci&oacute;n : </td>
      <td colspan="3" valign="top" class="letra4"><textarea name="deslib" cols="70" rows="5" id="deslib"><? echo $deslib ?></textarea></td>
    </tr>
    <tr>
      <td class="acta12"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="3" class="acta12"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">
        <input name="reg" type="hidden" value="<?php echo $reg ?>" />
        <input name="corr" type="hidden" id="corr" value="<?php echo $corr ?>" />
      </font></td>
    </tr>
    <tr>
      <td colspan="4" align="center" class="acta12"><input name="gra" type="submit" id="gra" value="Grabar" />
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <input name="eli" type="submit" id="eli" value="Eliminar" />
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <input name="vol" type="submit" id="vol" value="Volver" /></td>
    </tr>
    <tr>
      <td colspan="4" align="center" class="acta12">&nbsp;</td>
    </tr>
    <?
if ($row) {
	echo '<tr> 
      <td height="32" colspan="4" class="acta12"> 
        <div align="center">Fecha 
          de : 
          <input name="fecmov" type="text" id="fecmov" value="'.cambia_normal($fecmov).'" size="11" maxlength="10">
          a las 
          <input name="horamov" type="text" id="horamov" value="'.$horamov.'" size="8" maxlength="8">
          hasta el 
          <input name="fecdev" type="text" id="fecdev" value="'.cambia_normal($fecdev).'" size="11" maxlength="10">
          </font></div></td>
    </tr>
    <tr> 
      <td class="acta12"><div align="right">Usuario :</div></td>
      <td colspan="3" class="acta12">
        <input name="codusu" type="text" id="codusu" value="'.$codusu.'" size="12" maxlength="10">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
        <select name="tipusu">
          <option value="1" '; if ($tipusu==1) {echo " SELECTED ";}  echo '>Alumno</option>
          <option value="2" '; if ($tipusu==2) {echo " SELECTED ";} echo '>Profesor</option>
        </select>
        </font></td>
    </tr>
    <tr> 
      <td class="acta12"><div align="right"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Nombre:</font></div></td>
      <td colspan="3" class="acta12"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
    </tr>';
}
?>
  </table>
</form>