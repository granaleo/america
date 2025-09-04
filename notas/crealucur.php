<html>
<head>
<title>Confeccionar Cursos</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
function cerrar(){ //v3.0
   window.close();
}
function graba(uno,dos,tre,cua,cin,sei){ 
  var altp=uno+"+"+dos+"+"+tre+"+"+cua+"+"+cin+"+"+sei
  eval("location='crealucur.php?uno="+uno+"&dos="+dos+"&tre="+tre+"&cua="+cua+"&cin="+cin+"&sei="+sei+"'");
}
function borra(uno,dos,tre,cua,cin,sei){ 
 var respuesta=confirm("Esta seguro de borrar, se eliminaran el(los) registros seleccionados\n                            del Libro de Clases\n ");
 var altp=uno+"+"+dos+"+"+tre+"+"+cua+"+"+cin+"+"+sei
 if (respuesta==true) eval("location='crealucur.php?uno="+uno+"&dos="+dos+"&tre="+tre+"&cua="+cua+"&cin="+cin+"&sei="+sei+"'");
}
function MM_jumpMenu(selObj,restore){ //v3.0
  eval("location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
</SCRIPT>

</head>
<body>
<?php
include('sqlconect.php');
/*
echo $uno; echo '<br>';
echo $dos; echo '<br>';
echo $tre; echo '<br>';
echo $cua; echo '<br>';
echo $cin; echo '<br>';*/
if ($cin>0) {
    if ($sei==1) {
		$qbs="SELECT * FROM subscur where codte_sc='$uno' AND  nrocu_sc='$dos' AND letcu_sc='$tre' AND codss_sc='$cua'";
		$qsbs=mysql_db_query($base,$qbs);
		$qsbs=mysql_fetch_array($qsbs);
		$cpro=$qsbs["proje_sc"];
	    if ($cin==1) { 
	    	$cur=$uno.'-'.$dos.$tre;
		    $slib="SELECT * FROM prueba WHERE codcurp='".$cur."' AND codsubsp='".$cua."'" ;
		    $rlib=mysql_db_query($base,$slib);
		    $flib=mysql_fetch_array($rlib);
			if (!$flib) {
			     $inslib = "INSERT INTO prueba (codcurp, codsubsp, codprop) ";
				 $inslib .= "VALUES ('".$cur."', '".$cua."', '".$cpro."')";
			 	 $result = mysql_query($inslib);
			} else {
	 			$nasql = "UPDATE prueba SET codprop='$cpro' WHERE codcurp='$cur' AND codsubsp='$cua'";
				$result = mysql_query($nasql);
			}
		    $sqlss="SELECT * FROM alumnos where codcur_al='".$cur."' ORDER BY nrolis_al";
	    	$resss=mysql_db_query($base,$sqlss);
		    while ($row=mysql_fetch_array($resss)) {
			    
			   $ca=$row["iden_al"]; //echo $ca.' --> ';
			   $nmal=$row["apell_al"].' '.$row["apmat_al"].', '.$row["nomb_al"]; 
			   $slib="SELECT * FROM libro WHERE codcurl='".$cur."' AND codalul='".$ca."' AND codsubsl='".$cua."'" ;
			   $rlib=mysql_db_query($base,$slib);
			   $flib=mysql_fetch_array($rlib);
			   //echo $flib;
			   if (!$flib) { //echo 'entra'; echo $cur.'-'.$ca.'-'.$cua.'-'.$cpro.'-'.$nmal;
			     $inslib = "INSERT INTO libro (codcurl, codalul, codsubsl, codprol, nomalul) ";
				 $inslib .= "VALUES ('$cur', '$ca', '$cua', '$cpro', '$nmal')";
			 	 $result = mysql_query($inslib); // echo $inslib;
			   } else {
	 			$nasql = "UPDATE libro SET codprol='$cpro' WHERE codcurl='$cur' AND codsubsl='$cua'";
				$result = mysql_query($nasql);
				}
			   // echo '<br>';
			}

		} else {
		    	$cur=$uno.'-'.$dos.$tre;
			    $slib="SELECT * FROM prueba WHERE codcurp='".$cur."' AND codsubsp='".$cua."'" ;
			    $rlib=mysql_db_query($base,$slib);
			    $flib=mysql_fetch_array($rlib);
				if (!$flib) {
				     $inslib = "INSERT INTO prueba (codcurp, codsubsp, codprop) ";
					 $inslib .= "VALUES ('".$cur."', '".$cua."', '".$cpro."')";
				 	 $result = mysql_query($inslib);
				} else {
	 				$nasql = "UPDATE prueba SET codprop='$cpro' WHERE codcurp='$cur' AND codsubsp='$cua'";
					$result = mysql_query($nasql);
			    }
			    $sqlss="SELECT * FROM alumnos where iden_al='".$cin."'";
	    		$resss=mysql_db_query($base,$sqlss);
		    	$row=mysql_fetch_array($resss);
			    $ca=$row["iden_al"]; 
			    $nmal=$row["apell_al"].' '.$row["apmat_al"].', '.$row["nomb_al"]; 
			    $slib="SELECT * FROM libro WHERE codcurl='".$cur."' AND codalul='".$cin."' AND codsubsl='".$cua."'" ;
			    $rlib=mysql_db_query($base,$slib);
			    $flib=mysql_fetch_array($rlib);
			    if (!$flib) {
			      $inslib = "INSERT INTO libro (codcurl, codalul, codsubsl, codprol, nomalul) ";
			 	  $inslib .= "VALUES ('".$cur."', '".$ca."', '".$cua."', '".$cpro."', '".$nmal."')";
			  	  $result = mysql_query($inslib);
			    }else {
	 			$nasql = "UPDATE libro SET codprol='$cpro' WHERE codcurl='$cur' AND codsubsl='$cua'";
				$result = mysql_query($nasql);
				}
		}
	} else
	 { if ($sei==2) {
	    if ($cin==1) { 
	    	$cur=$uno.'-'.$dos.$tre;
 			$sql = "DELETE FROM libro WHERE codcurl='".$cur."' AND codsubsl='".$cua."'" ;
			$result = mysql_query($sql); 
 			$sql = "DELETE FROM prueba WHERE codcurp='".$cur."' AND codsubsp='".$cua."'" ;
			$result = mysql_query($sql);

		} else {
	   	       $cur=$uno.'-'.$dos.$tre;
	 		   $sql = "DELETE FROM libro WHERE codcurl='".$cur."' AND codalul='".$cin."' AND codsubsl='".$cua."'" ;
			   $result = mysql_query($sql); $a=mysql_affected_rows();
			   $slib="SELECT * FROM libro WHERE codcurl='".$cur."' AND codsubsl='".$cua."'" ;
			   $rlib=mysql_db_query($base,$slib);
			   $flib=mysql_fetch_array($rlib);
               if (!$flib) {
		 		   $sql = "DELETE FROM prueba WHERE codcurp='".$cur."' AND codsubsp='".$cua."'" ;
				   $result = mysql_query($sql);			  			   
			   }
			   
		}
	   }
	 }
}

?>

<table width="100%" border="0" align="center">
  <tr> 
    <td width="50%" valign="top"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
      </font> 
      <form name="form1" method="post" action="">
        <div align="center"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          <select name=sel1  onChange="MM_jumpMenu(this,0)">
            <?php 
$sbs="SELECT * FROM subscur where codte_sc='$uno' AND  nrocu_sc='$dos' AND letcu_sc='$tre'";
$rsbs=mysql_db_query($base,$sbs);
echo '<option value=crealucur.php?uno='.$uno.'&dos='.$dos.'&tre='.$tre.'&cua=0&cin=0> Seleccione Subsector </option>';
 while ($rowsbs=mysql_fetch_array($rsbs)) {
   $css=$rowsbs["codss_sc"];
   $ssub="SELECT * FROM subsectores WHERE codsubs='$css'";
   $rsub=mysql_db_query($base,$ssub);
   $fsub=mysql_fetch_array($rsub);
   $ksub=substr($fsub["nomsubs"],0,35); 

   echo '<option value=crealucur.php?uno='.$uno.'&dos='.$dos.'&tre='.$tre.'&cua='.$css.'&cin=0'; ?>
            <?php  if ($cua==$css) {echo "SELECTED";} echo '>'. $ksub.' </option>';
  }
 ?>
          </select>
          </font></div>
      </form>
      <p><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php
if ($cua>0) {
    $sqlss="SELECT * FROM subscur where codte_sc='$uno' AND  nrocu_sc='$dos' AND letcu_sc='$tre' AND codss_sc='$cua'";
    $ress=mysql_db_query($base,$sqlss);
    $rowss=mysql_fetch_array($ress);
    if ($rowss["obliga_sc"]==1) {
	    echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Este subsector tiene caracter obligatorio<br><br>';
		$cin=1;
	} else {
    	$cur=$uno.'-'.$dos.$tre;
        $sqlss="SELECT * FROM alumnos where codcur_al='".$cur."' ORDER BY apell_al, apmat_al, nomb_al";
    	$resss=mysql_db_query($base,$sqlss);
		echo '<form name=alumno  method="post" action="">';
		echo '<select onChange="MM_jumpMenu(this,0)" name=sel2>';
	    echo '<option value=crealucur.php?uno='.$uno.'&dos='.$dos.'&tre='.$tre.'&cua='.$cua.'&cin=0&sei=0> Seleccione Alumnos para el Subsector </option>';
	    while ($row=mysql_fetch_array($resss)) {
			$ca=$row["iden_al"];
			$na=$row["apell_al"].' '.$row["apmat_al"].', '.$row["nomb_al"];	
	 	    echo '<option value=crealucur.php?uno='.$uno.'&dos='.$dos.'&tre='.$tre.'&cua='.$cua.'&cin='.$ca.'&sei=0' ; ?>
        <?php  if ($cin==$ca) {echo "SELECTED";} echo '>'. $na.' </option>';
	    }
		echo '</select >';
		echo '</form>'; 
	}
}
if ($cin>0) {
    echo '<div align="center">';
	echo '<input name="grabar" type="text" class="boton" onClick="graba('.$uno.','.$dos.',' ?>
        <?php echo "'".$tre."',".$cua.','.$cin.',1)" value="       Crear" size="15">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
    echo '<input name="borrar" type="text" class="boton" onClick="borra('.$uno.','.$dos.',' ?> 
        <?php echo "'".$tre."',".$cua.','.$cin.',2)" value="      Borrar" size="15">';
    echo '</div>';
}
?> </font></p>
      <p><div align="center">
        <input name="borrar" type="button" class="marquesina" onClick="cerrar()" value="Cerrar">
	  </div></p></td>
    <td width="50%"> 
	   <?php
	   if ($cua==0) {
	    echo '<div align="center"><font color="#FF0000" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>AVISO 
        </strong></font><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"><BR>
        Este proceso crea el Libro de clases, si existe informacion, esta sera 
        reemplazada</font></div>';
		}
		?>
      <div align="center"><font color="#000099" size="1" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php
if ($cua>0) {
    $cur=$uno.'-'.$dos.$tre;
    $sprb="SELECT * FROM prueba where codcurp='".$cur."' AND codsubsp='".$cua."'";
    $rprb=mysql_db_query($base,$sprb);
	$fprv=mysql_fetch_array($rprb);
	if ($fprv) {
    	echo '<font color="#FF0000" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
	    echo '<br>REGISTRO DE NOTAS CREADO';
		echo '</strong></font>';
	}
	echo '<table width="90%" border="1" align="center">';
    echo '<tr>'; 
	echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
    echo 'Nombre del Alumno';
    echo '</font></div></td></tr><tr>';	
    $sqlss="SELECT * FROM libro where codcurl='".$cur."' AND codsubsl='".$cua."' ORDER BY nomalul";
    $resss=mysql_db_query($base,$sqlss);

    while ($row=mysql_fetch_array($resss)) {
	   echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
	   echo substr($row["nomalul"],0,35);
       echo '</font></div></td></tr>';
	}
	echo '</table>';
}
?>
        </font></div></td>
  </tr>
</table>
</body>
</html>
