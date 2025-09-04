<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
<!--
function MM_jumpMenu(selObj,restore){ //v3.0
  eval("location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
function llama(uno,dos,trie,cua){ //v3.0
var cin=0
  un="unecurso.php?uno="+uno+"&dos="+dos+"&tre="+trie+"&cua="+cua+"&cin="+cin
  /*  Window.open("http://www.terra.com.ar", "Nueva","toolbar=no,location=no,directories<
=no,status=no,menubar=no,scrollbars=no,resizable=no,width=800,height=600")*/
   window.open(un,'stratos','scrollbars=yes,width=800,height=500');
}
function verificar(cam1,cam2,cam3){ //v3.0
  var cam4=cam1+"+"+cam2+"+"+cam3
  un="disubscur.php?uno="+cam1+"&dos="+cam2+"&tre="+cam3
  window.open(un,'stratos','scrollbars=yes,width=650, height=500');
}
function crear(cam1,cam2,cam3){ //v3.0
  var cam4=cam1+"+"+cam2+"+"+cam3
  un="crealucur.php?uno="+cam1+"&dos="+cam2+"&tre="+cam3+"&cua=0&cin=0"
  window.open(un,'stratos','scrollbars=yes,width=600, height=500');
}

function llamada(){ //v3.0
/* var cap=prim+segu+terc+cuar*/
var indice = document.fsubs.subsec.selectedIndex 
var valor = document.fsubs.subsec.options[indice].value 
var unos = document.fsubs.prim.value 
var doss = document.fsubs.segu.value
var tres = document.fsubs.terc.value 
var capo=unos+"+"+doss+"+"+tres+"+"+valor
llama(unos,doss,tres,valor)
}

//-->
</SCRIPT>

</head>

<body>
<?php   /*echo $cat; echo $col;*/
$casa=0;
?>
<input name="casa" type="hidden" id="casa" value="<?php echo $casa ?>">
<p class="radio">&nbsp;</p>
<h2>&nbsp;&nbsp; Confecci&oacute;n de Cursos</h2>
<table width="100%"  border="0">
  <tr> 
    <td colspan="2"><form name="form1" method="post" action="">
        <div align="center"> 
          <select onChange="MM_jumpMenu(this,0)" name=sel1>
            <?
	  	      include('sqlconect.php');
$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$tipense1=$row["tipense1"];
$tipense2=$row["tipense2"];
$tipense3=$row["tipense3"];
$tipense4=$row["tipense4"];
$tipense5=$row["tipense5"];
$tipense6=$row["tipense6"];
$tipense7=$row["tipense7"];
$tipense8=$row["tipense8"];


		  $activo=1;
		  $llave=0;
          //echo '<option value="0"> Seleccione Tipo de Enseñanza </option>';
          echo '<option value=confcurso.php?cat=0&col=0&nro=0> Seleccione Tipo de Enseñanza</option>';
		  while ($activo!=0) {
		     switch ($activo) {
			       case 1: if (!$tipense1) { $activo=0; break 2;}
				           else { $llave=$tipense1;
						   break; }
			       case 2: if (!$tipense2) { $activo=0; break 2;}
				           else { $llave=$tipense2;
						   break; }						  				             
			       case 3: if (!$tipense3) { $activo=0; break 2;}
				           else { $llave=$tipense3;
						   break; }						  				             
			       case 4: if (!$tipense4) { $activo=0; break 2;}
				           else { $llave=$tipense4;
						   break; }						  				             
			       case 5: if (!$tipense5) { $activo=0; break 2;}
				           else{  $llave=$tipense5;
						   break; }						  				             
			       case 6: if (!$tipense6) { $activo=0; break 2;}
				           else { $llave=$tipense6;
						   break; }						  				             
			       case 7: if (!$tipense7) { $activo=0; break 2;}
				           else { $llave=$tipense7;
						   break; }						  				             
			       case 8: if (!$tipense8) { $activo=0; break 2;}
				           else { $llave=$tipense8;
						   break; }						  				             
			 }
             $enseSQL="SELECT * FROM ense WHERE cod_e='$llave'";
             $resense=mysql_db_query($base,$enseSQL);

             $rowense=mysql_fetch_array($resense);
             $cde=$rowense["cod_e"];
             
             echo '<option value=confcurso.php?cat='.$cde.'&col=0&nro=0&let=0' ?>
            <?php  if ($cat==$cde) {echo "SELECTED";} echo'> '.$rowense["det_e"].'</option>';
			  ++$activo;
	    }			  


?>
          </select></font>
          </div>
      </form></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="center"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
      <?php  if ($cat>0) {
              	   echo '<form name="form2" method="post" action="">';
                   echo '<select onChange="MM_jumpMenu(this,0)" name=sel2>';
                   echo '<option value=confcurso.php?cat='.$cat.'&col=0&nro=0 > Seleccione el Curso </option>';
				   $sqlss="SELECT * FROM cursos where coden_c=$cat ORDER BY coden_c, nrocur_c, letcur_c";
				   $resss=mysql_db_query($base,$sqlss);
                   while ($rowsts=mysql_fetch_array($resss)) {
				         $cdc=$rowsts["coden_c"];
				         $nrc=$rowsts["nrocur_c"];
                         $ndp=$rowsts["decpla_c"];
						 $letc=$rowsts["letcur_c"];
                         echo '<option value=confcurso.php?cat='.$cat.'&col='.$cdc.'&nro='.$nrc.'&decp='.$ndp.'&let='.$letc ?>
      <?php if ($col==$cdc && $nro==$nrc && $let==$letc) {echo "SELECTED";} echo'> '.$rowsts["nom_c"].'</option>';
                   }
                   echo '</select>';
                   echo '</form>';
				 } else {
				    echo '<font color="#FF0000"><strong>¡ADVERTENCIA!</strong> <br>';
					echo 'Este proceso se ejecuta solamente al inicio de año<br>';
					echo 'si se vuelve  a ejecutar, se inician  los maestros<br>';
					echo 'perdiendo la información antes ingresada.<br>';
					echo '</font>';
				 } 
	    ?>
      </font></td>
  </tr>
  <tr> 
    <td width="46%" height="20"> <div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php  if ($col>0) {
		           /*echo $decp;echo '<br>';echo $nro;echo $let;*/
				   $sqlss="SELECT * FROM niveles where cod_nivel=$cat and grado=$nro";
				   $resss=mysql_db_query($base,$sqlss);
                   $rowsts=mysql_fetch_array($resss);
				   $nniv=$rowsts["nivel"];
				   $sqlss="SELECT * FROM subsecplan where codpp=$decp and codnivel=$nniv ORDER BY codpp, codnivel, corord";
				   $resss=mysql_db_query($base,$sqlss);
				   $corr=1;
				   echo '<table width="97%" border="2">';
				   echo '<tr><td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				   echo 'Haga click sobre el subsector a editar';
				   echo '</font></div></td></tr>';
                   while ($rowsts=mysql_fetch_array($resss)) {
				         $cdc=$rowsts["codss"];
                         $obli=$rowsts["subsobli"];
				         $sqlsubs = "SELECT * FROM subsectores WHERE codsubs='$cdc'"; 
                         $resubs=mysql_db_query($base,$sqlsubs);
                         $rowsubs=mysql_fetch_array($resubs);
				         $nss=$rowsubs["nomsubs"];
						 $curs=$nro.$let;
						 echo '<tr><td class="vinculo" onClick="llama('.$cat.','.$nro.','?>
        <?php echo "'".$let."'".','.$cdc.')"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                         if ($obli==1) echo '&nbsp;*&nbsp;';
						 else echo '&nbsp;&nbsp;&nbsp;';
						 echo $nss.' ('.$cdc.') '; 
						 echo '</font></td></tr>';
			       }
				   echo '</table>';
			   }
			?> </font></div></td>
    <td> <div align="center"> <font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php 
	if ($col>0) {
	    echo 'Verifique antes de poblar con alumnos<br>';
		echo '<input name="eli" type="button" class="marquesina"  id="eli" value="Verificar" size="13" onClick="verificar('.$cat.','.$nro.',' ?>
        <?php echo "'".$let."'".')"  >';
		echo '<br><br>Luego de verificar los subsectores x Curso<br>';
		echo 'Haga click en el boton de Crear Libro de Clases<br>';
		echo '<input name="crear" type="buton" class="marquesina"  id="crear" value="Crear Libro de Clases" size="25" onClick="crear('.$cat.','.$nro.',' ?>
        <?php echo "'".$let."'".')"  >';

	}
	?> </font></div></td>
  </tr>
  <tr> 
    <td> <font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"> 
      <?php 
	if ($col>0) {
    	$ssubs="Select * From subsectores Order By nomsubs";
        $resubs=mysql_db_query($base,$ssubs);
 	    echo '<form  name=fsubs>';		
 	    echo '<select onChange="llamada()" name=subsec>';
		echo '<option value=0> Seleccione subsector para agregar</option>';
		while ($rsubs=mysql_fetch_array($resubs)) {
			echo '<option value='.$rsubs["codsubs"].'>'.substr($rsubs["nomsubs"],0,60).' </option>';
        }
		echo '</select>';
		echo '<input name="prim" type="hidden" id="prim" value="'.$cat.'">';
		echo '<input name="segu" type="hidden" id="segu" value="'.$nro.'">';
		echo '<input name="terc" type="hidden" id="terc" value="'.$let.'">';

		echo '</form>';

	}
	?>
      </font></td>
    <td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font> 
      </div></td>
  </tr>
</table>

