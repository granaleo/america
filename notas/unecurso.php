<html>
<head>
<title>Confeccionar Cursos</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
function cerrar(){ //v3.0
   window.close();
}
function grabar(){ //v3.0
   var uno=document.form1.obl.checked
   if (uno)   document.form1.oblsc.value = 1
   else       document.form1.oblsc.value = 0
   var uno=document.form1.inf.checked
   if (uno)   document.form1.infsc.value = 1
   else       document.form1.infsc.value = 0
   var uno=document.form1.rel.checked
   if (uno)   document.form1.relsc.value = 1
   else       document.form1.relsc.value = 0
   var uno=document.form1.num.checked
   if (uno)   document.form1.nrosc.value = 1
   else       document.form1.nrosc.value = 0
   var uno=document.form1.gen.checked
   if (uno)   document.form1.gensc.value = 1
   else       document.form1.gensc.value = 0
   document.form1.cin.value = 1
   document.form1.submit() 

}
function borrar(){ //v3.0
   document.form1.cin.value = 2
   document.form1.submit() 

}
function activa(esto){
esto.checked = 1;
}

</SCRIPT>

</head>
<body>
<form name="form1" action="unecurso.php?uno=$uno&dos=$dos&tre=$tre&cua=$cua&cin=$cin">
<table width="100%" border="0" align="center">
  <tr> 
    <td width="44%" height="55"> <div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php 
include('sqlconect.php');
if ($cin>0) {
/*   echo $cua; echo '<br>';
   echo $oblsc; echo '<br>';
   echo $infsc; echo '<br>';
   echo $relsc; echo '<br>';
   echo $nrosc; echo '<br>';
   echo $gensc; echo '<br>';
   echo $prjsc; echo '<br>';*/
    if ($cin==2) { 
	 	$sql = "DELETE FROM subscur WHERE codte_sc='$uno' AND  nrocu_sc='$dos' AND letcu_sc='$tre' AND codss_sc='$cua'";
		$result = mysql_query($sql);

	} else { 
		$ssc="SELECT * FROM subscur where codte_sc='$uno' AND  nrocu_sc='$dos' AND letcu_sc='$tre' AND codss_sc='$cua'";
		$rssc=mysql_db_query($base,$ssc);
		$fichasc=mysql_fetch_array($rssc);
    	if (!$fichasc) {
			 $sql = "INSERT INTO subscur (codte_sc, nrocu_sc, letcu_sc, codss_sc, obliga_sc,
		                              infpro_sc, asorel_sc, numcon_sc, gendif_sc, proje_sc) ";
			 $sql .= "VALUES ('$uno', '$dos', '$tre', '$cua', '$oblsc', '$infsc', '$relsc', '$nrosc', '$gensc', '$prjsc')";
			 $result = mysql_query($sql);
		} else {
			 $sql = "UPDATE subscur SET obliga_sc='$oblsc', infpro_sc='$infsc', 
		           asorel_sc='$relsc', numcon_sc='$nrosc', gendif_sc='$gensc', proje_sc='$prjsc'
		           WHERE codte_sc='$uno' AND  nrocu_sc='$dos' AND letcu_sc='$tre' AND codss_sc='$cua'";
	 		 $result = mysql_query($sql);

		}	 
	}
    $cin=0;

}	
$ssc="SELECT * FROM subscur where codte_sc='$uno' AND  nrocu_sc='$dos' AND letcu_sc='$tre' AND codss_sc='$cua'";
$rssc=mysql_db_query($base,$ssc);
$fichasc=mysql_fetch_array($rssc);
$oblsc=$fichasc["obliga_sc"]; 
$infsc=$fichasc["infpro_sc"]; 	
$relsc=$fichasc["asorel_sc"]; 
$nrosc=$fichasc["numcon_sc"]; 
$gensc=$fichasc["gendif_sc"]; 
$prjsc=$fichasc["proje_sc"]; 
echo '<br>';
$sense="SELECT * FROM ense WHERE cod_e='$uno'";
$rense=mysql_db_query($base,$sense);
$fense=mysql_fetch_array($rense);
$kense=$fense["det_e"]; echo $kense;echo '<br>';

$scur="SELECT * FROM cursos WHERE coden_c='$uno' AND nrocur_c='$dos' and letcur_c='$tre'";
$rcur=mysql_db_query($base,$scur);
$fcur=mysql_fetch_array($rcur);
$kcur=$fcur["nom_c"]; $knro=$fcur["nrocur_c"];$kdpp=$fcur["decpla_c"];echo $kcur;echo '<br>';

$sqlss="SELECT * FROM niveles where cod_nivel=$uno and grado=$knro";
$resss=mysql_db_query($base,$sqlss);
$rowsts=mysql_fetch_array($resss);
$nniv=$rowsts["nivel"];

$sqlssp="SELECT * FROM subsecplan where codpp=$kdpp and codnivel=$nniv AND codss='$cua'";
$resssp=mysql_db_query($base,$sqlssp);
$rowssp=mysql_fetch_array($resssp);
$ssobli=$rowssp["subsobli"]; if ($ssobli==1) $oblsc=1;
$ssinfl=$rowssp["subsinpro"]; if ($ssinfl==1) $infsc=1;
$ssreli=$rowssp["subsasorel"]; if ($ssreli==1) $relsc=1;
$ssnume=$rowssp["subsnumcon"]; if ($ssnume==1) $nrosc=1;
$ssgene=$rowssp["subsgerdif"]; if ($ssgene==1) $gensc=1;

$ssub="SELECT * FROM subsectores WHERE codsubs='$cua'";
$rsub=mysql_db_query($base,$ssub);
$fsub=mysql_fetch_array($rsub);
$ksub=$fsub["nomsubs"]; echo '<strong>';echo $ksub;echo '</strong><br>';

/*echo $uno;echo $dos;echo $tre;echo $cua;*/
?>
        </font></div></td>
    <td width="56%" rowspan="13"> <div align="center"> 
        <?php 
 	    $sqlsc="SELECT * FROM subscur where codte_sc='$uno' AND  nrocu_sc='$dos' AND letcu_sc='$tre'
		        ORDER BY codte_sc, nrocu_sc, letcu_sc";
        $ressc=mysql_db_query($base,$sqlsc);
		echo '<table width="100%" border="1" align="center">';
				  echo '<tr>'; 
		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
          echo 'Descripción del Subsector';
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '(1)';
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '(2)';
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '(3)';
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '(4)';
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '(5)';
 		  echo '</font></div></td>';

		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
          echo 'Profesor Subsector';
 		  echo '</font></div></td></tr><tr>';

        while ($rowsc=mysql_fetch_array($ressc)) {
          $cdss=$rowsc["codss_sc"];
		  $sqlsub="SELECT * FROM subsectores WHERE codsubs='$cdss'";
          $ressub=mysql_db_query($base,$sqlsub);
          $ficha=mysql_fetch_array($ressub);
          $nsub=$ficha["nomsubs"];

		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
          echo substr($nsub,0,25);
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="3" face="Geneva, Arial, Helvetica, sans-serif">';
          if ($rowsc["obliga_sc"]==1)echo '<font face="Webdings">a</font>' ; else echo '&nbsp;' ;
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="3" face="Geneva, Arial, Helvetica, sans-serif">';
          if ($rowsc["asorel_sc"]==1)echo '<font face="Webdings">a</font>'  ; else echo '&nbsp;' ;
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="3" face="Geneva, Arial, Helvetica, sans-serif">';
          if ($rowsc["numcon_sc"]==1)echo '<font face="Webdings">a</font>'  ; else echo '&nbsp;' ;
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="3" face="Geneva, Arial, Helvetica, sans-serif">';
          if ($rowsc["gendif_sc"]==1)echo '<font face="Webdings">a</font>'  ; else echo '&nbsp;' ;
 		  echo '</font></div></td>';

		  echo '<td><div align="center"><font size="3" face="Geneva, Arial, Helvetica, sans-serif">';
          if ($rowsc["infpro_sc"]==1)echo '<font face="Webdings">a</font>'  ; else echo '&nbsp;' ;
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
		  $prj=$rowsc["proje_sc"];
		  $sqlsub="SELECT * FROM profesor WHERE cod_pr='$prj'";
          $ressub=mysql_db_query($base,$sqlsub);
          $ficha=mysql_fetch_array($ressub);
          $npr=$ficha["appat_pr"].' '.$ficha["apmat_pr"].', '.$ficha["nom_pr"];

          echo substr($npr,0,22);
 		  echo '</font></div></td>';
		  
 		  echo '</tr>';

          }
 		  echo '</table>';

	?>
      </div></td>
  </tr>
  <tr> 
    <td><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          <input name="uno" type="hidden" id="uno" value="<?php echo $uno  ?>">
          <input name="dos" type="hidden" id="dos" value="<?php echo $dos  ?>">
          <input name="tre" type="hidden" id="tre" value="<?php echo $tre  ?>">
          <input name="cua" type="hidden" id="cua" value="<?php echo $cua  ?>">
          </font></div></td>
  </tr>
  <tr> 
    <td><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Subsector 
          Obligatorio : 
          <input name="obl" type="checkbox" class="radio" id="obl" value="checkbox" <?php if (!(strcmp("$oblsc",1))) {echo "checked";} ?> <?php if ($ssobli==1) {echo 'OnChange="javascript:activa(this)"'; }  ?>>
          <input name="oblsc" type="hidden" id="oblsc" value="<?php echo $oblsc  ?>">
          </font></div></td>
  </tr>
  <tr> 
    <td> <div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
          Asociado a Religion : 
          <input name="rel" type="checkbox" class="radio" id="rel" value="checkbox" <?php if (!(strcmp("$relsc",1))) {echo "checked";} ?>  <?php if ($ssreli==1) {echo 'OnChange="javascript:activa(this)"'; }  ?>>
          <input name="relsc" type="hidden" id="relsc" value="<?php echo $relsc  ?>">
          </font></div></td>
  </tr>
  <tr> 
    <td><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Numeros(on)/Conceptos(off) 
          : 
          <input name="num" type="checkbox" class="radio" id="num" value="checkbox" <?php if (!(strcmp("$nrosc",1))) {echo "checked";} ?>  <?php if ($ssnume==1) {echo 'OnChange="javascript:activa(this)"'; }  ?>>
          <input name="nrosc" type="hidden" id="nrosc" value="<?php echo $nrosc  ?>">
          </font></div></td>
  </tr>
  <tr> 
    <td> <div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Formaci&oacute;n 
          General(on)/Diferenciada(off) : 
          <input name="gen" type="checkbox" class="radio" id="gen" value="checkbox" <?php if (!(strcmp("$gensc",1))) {echo "checked";} ?>  <?php if ($ssgene==1) {echo 'OnChange="javascript:activa(this)"'; }  ?>>
          <input name="gensc" type="hidden" id="gensc" value="<?php echo $gensc  ?>">
          </font></div></td>
  </tr>
  <tr> 
    <td><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Influye 
          Promedios : 
          <input name="inf" type="checkbox" class="radio" id="inf" value="checkbox" <?php if (!(strcmp("$infsc",1))) {echo "checked";} ?>  <?php if ($ssinfl==1) {echo 'OnChange="javascript:activa(this)"'; }  ?>>
          <input name="infsc" type="hidden" id="infsc" value="<?php echo $infsc  ?>">
          </font></div></td>
  </tr>
  <tr> 
    <td><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
          <input name="cin" type="hidden" id="cin" value="<?php echo $cin  ?>">
          </font></div></td>
  </tr>
  <tr> 
    <td><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Profesor 
        Subsector : 
        <select name="prjsc">
          <?
        $SQLpro="Select * From profesor Order By appat_pr";
        $respro=mysql_db_query($base,$SQLpro);
        while ($rowpro=mysql_fetch_array($respro)) {
          $profe=$rowpro["cod_pr"];
          $nompro=$rowpro["appat_pr"].' '.$rowpro["apmat_pr"].', '.$rowpro["nom_pr"];
          echo '<option value='.$profe ?>
          <?php  if ($prjsc==$profe) {echo "SELECTED";} echo'> '.$nompro.'</option>';
          }
        ?>
        </select>
        </font></div></td>
  </tr>
  <tr> 
    <td height="19"> <div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></div></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr> 
    <td><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></div></td>
  </tr>
  <tr> 
    <td> <div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          <input name="gra" type="button" class="marquesina"  id="gra"  onClick="grabar()"  value="Grabar">
        &nbsp;&nbsp; 
          <input name="eli" type="button" class="marquesina"  id="eli"  onClick="borrar()"  value="Borrar">
        &nbsp;&nbsp; 
          <input name="back" type="button" class="marquesina"  id="back"  onClick="cerrar()"  value="Cerrar">
        </font></div></td>
  </tr>
</table>
</form>


<div align="center"><font color="#0000FF" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>(1)</strong></font><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"> 
  Subsector Obligatorio&nbsp;&nbsp; <strong><font color="#0000FF" size="2">(2)</font></strong>Asociado 
  a Religi&oacute;n&nbsp;&nbsp;<strong><font color="#0000FF" size="2"> (3)</font></strong>Numeros/Conceptos&nbsp;&nbsp;<strong><font color="#0000FF" size="2"> 
  (4)</font></strong>Formacion General/Diferenciada&nbsp;&nbsp;<strong><font color="#0000FF" size="2"> 
  (5)</font></strong>Influye en el promedio General</font></div>
</body>
</html>
