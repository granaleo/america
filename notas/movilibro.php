<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
<!--
function MM_jumpMenu(selObj,restore){ //v3.0
  eval("location='"+selObj.options[selObj.selectedIndex].value+"'");
  //eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
function graba() {
document.form1.que.value = 1
document.form1.submit() 
}
function borra() {
document.form1.que.value = 2
document.form1.submit() 
}
function llamapres(lib,alu) {
location='movilibro.php?codi='+alu+'&libro='+lib;
}

//-->
</SCRIPT>

</head>

<?php
include('sqlconect.php');include('fecha.php');
if ($codi) {
	echo $codi;
	$sqla="Select * From libros where codlib='$codi'";
	$resa=mysql_db_query($base,$sqla);
    $ral=mysql_fetch_array($resa);
	if ($ral) {
		$libro=$codi;
		$codi=$ral["codusu"];
		$sqla="Select * From alumnos where iden_al='$codi'";
		$resa=mysql_db_query($base,$sqla);
	    $ral=mysql_fetch_array($resa);
		$alu=$ral["iden_al"];
		$cur=$ral["codcur_al"];
	
	} else {
		$tar=substr($codi,0,strlen($codi)-1).'-'.substr($codi,strlen($codi)-1,1);
//		echo $tar;
		$alp=1;
		$sqla="Select * From alumnos where rut_al='$tar'";
		$resa=mysql_db_query($base,$sqla);
	    $ral=mysql_fetch_array($resa);
		if (!$ral) {
			$sqla="Select * From alumnos where rut_al='$codi'";
			$resa=mysql_db_query($base,$sqla);
		    $ral=mysql_fetch_array($resa);
			if (!$ral) {
				$sqpr="Select * From profesor where rut_pr='$tar'";
				$respr=mysql_db_query($base,$sqpr);
			    $rpr=mysql_fetch_array($respr);
				if ($rpr) { $alp=0; $alu=$tar;
				}
			}
		}
		if ($alp==1) {
			$alu=$ral["iden_al"];
			$cur=$ral["codcur_al"];
		}
	}
	if ($ral) {
	    $a=0;
		$q=$w=" ";
		do {
		   $q=substr($cur,$a,1);
		   if ($q!="-"){
		      $w.=$q;
		      ++$a;
		   }
		} while ($q!="-");
		$cte=ltrim($w); $gion=substr($cur,$a,1); ++$a;$cnc=substr($cur,$a,1); ++$a;
		$cle=substr($cur,$a,1);
	}
}
//echo $cte.'-'.$cnc.$cle.'<br>';
//echo $alu.'<br>';
//echo $subs;
?>
<body>

<h2>&nbsp;&nbsp; Movimiento de Libros de Biblioteca </h2>
<table width="100%"  border="0" >
  <tr> <form action="" method="get" name="porrut">
    <td width="50%" class="acta12"> Codigo :	
      <input name="codi" type="text" size="20" maxlength="20">	</td></form>	
    <td width="50%" align="right" class="acta12"> Busqueda de Alumnos
      <select onChange="MM_jumpMenu(this,0)" name=sel1>
        <?
			  
			  $sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
		      $result=mysql_db_query($base,$sSQL);
              echo '<option value=movilibro.php>  Seleccione el curso</option>';
              echo '<option value=movilibro.php '; if ($alp==0) echo ' selected '; echo '>  Profesores/Administrativos</option>';
              while ($rcur=mysql_fetch_array($result)) {			     
	             echo '<option value=movilibro.php?cte='.$rcur["coden_c"].'&cnc='.$rcur["nrocur_c"].'&cle='.$rcur["letcur_c"]; 
				 if ($cte==$rcur["coden_c"]&&$cnc==$rcur["nrocur_c"]&&$cle==$rcur["letcur_c"]) {echo " SELECTED ";} echo'> '.$rcur["nom_c"].'</option>';
		      }


?>
      </select>    </td>
  </tr>
  <tr> 
    <td> </td>
    <td align="right">
<?php  
if ($cte>0 ) {
	$cursi=$cte.'-'.$cnc.$cle; 
	$sqlalu="Select * From alumnos where codcur_al='$cursi' Order By nrolis_al, apell_al, apmat_al, nomb_al ";
	$resalu=mysql_db_query($base,$sqlalu);
	echo '<select onChange="MM_jumpMenu(this,0)" name=sel2>';
    echo '<option value=movilibro.php?cte=0&cnc=0&cle=0>  Seleccione el alumno</option>';
    while ($ralu=mysql_fetch_array($resalu)) {
	     $cdalu=$ralu["iden_al"];
		echo '<option value=movilibro.php?cte='.$cte.'&cnc='.$cnc.'&cle='.$cle.'&alu='.$cdalu;
        if ($alu==$cdalu) {echo " SELECTED ";} echo'> '.$ralu["apell_al"].' '.$ralu["apmat_al"].', '.$ralu["nomb_al"].'</option>';
	}

} 
?>	</td>
  </tr>
<?
if ($alu) {  
	if ($alp==1) {
		$sqlalu="Select * From alumnos where iden_al='$alu'";
		$resalu=mysql_db_query($base,$sqlalu);
	    $ralu=mysql_fetch_array($resalu);
	    $sSQL="Select * From cursos Where coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
	    $result=mysql_db_query($base,$sSQL);
	    $rcur=mysql_fetch_array($result);
	 	$grut=$ralu["rut_al"];		  
		if  ($ralu["extran_al"]==0) $tar=substr($grut,0,strlen($grut)-2).substr($grut,strlen($grut)-1,1);
		else $tar=$grut;
		echo '<tr><td colspan="2">
			  <table bgcolor="#9F9FFF" width="98%" border="0" align="center" cellpadding="0" cellspacing="0" class="borde">
		      <tr>
    	       <td class="acta12">&nbsp;&nbsp;Nombre :<strong>'.$ralu["apell_al"].' '.$ralu["apmat_al"].', '.$ralu["nomb_al"].'('.$alu.')</strong></td>
	           <td class="acta12"><strong>'.$rcur["nom_c"].'</strong></td>
	         </tr>
	         <tr>
	          <td class="acta12">&nbsp;&nbsp;R.U.N : <strong>'.$ralu["rut_al"].'</strong></td>
	          <td class="acta12">Fecha Nac.: '.cambia_normal($ralu["fecnac_al"]).'</td>
	         </tr>
	        </table>
			</td></tr>';
	} else {
		$sqlalu="Select * From profesor where rut_pr='$alu'";
		$resalu=mysql_db_query($base,$sqlalu);
	    $ralu=mysql_fetch_array($resalu);
	 	$grut=$ralu["rut_pr"];		   
	 	$tar=substr($grut,0,strlen($grut)-2).substr($grut,strlen($grut)-1,1);
		echo '<tr><td colspan="2">
			  <table bgcolor="#9F9FFF" width="98%" border="0" align="center" cellpadding="0" cellspacing="0" class="borde">
		      <tr>
    	       <td height="30" width="60%" class="acta12">&nbsp;&nbsp;Nombre : <strong>'.$ralu["appat_pr"].' '.$ralu["apmat_pr"].', '.$ralu["nom_pr"].'</strong></td>
	          <td class="acta12">&nbsp;&nbsp;R.U.N : <strong>'.$ralu["rut_pr"].'</strong></td>
	         </tr>
	        </table>
			</td></tr>';

	}	
	echo '<tr class="acta13"><td colspan="2">&nbsp;&nbsp;&nbsp;&nbsp;<strong>Pedido / Devolucion de Libros</strong><table width="98%" border="0" align="center" cellpadding="0" cellspacing="0" class="borde">
	      <tr> <form action="" method="get" name="porlibro">
           <td width="50%"class="acta12">&nbsp;&nbsp;Libro : <input name="libro" type="text" size="20" maxlength="20"></td>
		   <input name="codi" type="hidden" value="'.$tar.'"></form>
           <td class="acta12"></td>
         </tr>';
	if ($libro) {		 
		$sqlib="Select * From libros where codlib='$libro'";
		$reslib=mysql_db_query($base,$sqlib);
	    $rlib=mysql_fetch_array($reslib); $di=$rlib["dias"];$cl=$rlib["codlib"];
		$loc=time();
		
		 if ($rlib["codusu"]==0) {
			$loc+=((($di*24)*60)*60);
			if (date("w",$loc)==6) $loc+=(86400*2); elseif (date("w",$loc)==0) $loc+=86400;
			$fd=date("d",$loc).'/'.date("m",$loc).'/'.date("Y",$loc); 
		 } else  {
		 		$fd=cambia_normal($rlib["fecdev"]);
		 		}
     	echo '<form action="grabaprestamo.php" method="get" name="porlibro">
		 <tr>
          <td class="acta12">&nbsp;&nbsp;&nbsp;Titulo : <strong>'.$rlib["titlib"].'</td>
          <td class="acta12">Autor :  <strong>'.$rlib["autlib"].'</td>
         </tr>
		 <tr>
          <td class="acta12">&nbsp;&nbsp;&nbsp;Fecha Devolucion : <input name="fecdev" type="text" size="10" maxlength="10" readonly  value="'.$fd.'"></td>
          <td class="acta12">Observaciones : </td>
         </tr>';
		 if ($rlib["codusu"]==0) {
     		echo ' <tr>
          <td align="center" colspan="2" class="acta12">Dias de prestamo : <select name="dias">
  <option value="1" '; if ($di==1) echo ' selected '; echo '>1</option>
  <option value="2" '; if ($di==2) echo ' selected '; echo '>2</option>
  <option value="3" '; if ($di==3) echo ' selected '; echo '>3</option>
  <option value="4" '; if ($di==4) echo ' selected '; echo '>4</option>
  <option value="5" '; if ($di==5) echo ' selected '; echo '>5</option>
  <option value="6" '; if ($di==6) echo ' selected '; echo '>6</option>
  <option value="7" '; if ($di==7) echo ' selected '; echo '>7</option>
  <option value="8" '; if ($di==8) echo ' selected '; echo '>8</option>
  <option value="9" '; if ($di==9) echo ' selected '; echo '>9</option>
  <option value="10" '; if ($di==10) echo ' selected '; echo '>10</option>
</select>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<input name="alu" type="hidden" value="'.$alu.'">
<input name="codlib" type="hidden" value="'.$cl.'">
<input name="graba" type="submit" value="Grabar">
</td>
         </tr>
		 </form>';
		 } else {
//	devolver libros
				echo '<tr>
          <td align="center" colspan="2" class="acta12">
		  <input name="alu" type="hidden" value="'.$alu.'">
					  <input name="codlib" type="hidden" value="'.$cl.'">
					  <input name="corr" type="text" value="'.$rlib["corr"].'">
				      <input name="devol" type="submit" value="Devolver">
		  </td>
          </tr>
 		 </form>';
						 
		 
		 		}
	}
     echo'<tr>
          <td colspan="2" class="acta12">&nbsp;</td>
         </tr>
</table>
		</td></tr>';
echo '<tr class="acta13"><td colspan="2"><br>&nbsp;&nbsp;&nbsp;&nbsp;<strong>Libros pedidos por el Alumno :</strong><table bgcolor="#9F9FF0" width="98%" border="0" align="center" cellpadding="0" cellspacing="0" class="borde">';

  $sSQL="Select * From libros Where codusu='$alu' Order By fecmov, horamov";
  $result=mysql_db_query($base,$sSQL);
  echo '<tr class="acta12"><td><strong>Titulo del Libro</td><td ><strong>Fecha Prestamo</td><td ><strong>Hora Prestamo</td><td ><strong>Fecha Devolucion</td> </tr>'; 
  while ($rcur=mysql_fetch_array($result)) {	
  
        echo '<tr style="cursor: pointer;" Onclick="llamapres('.$rcur["codlib"].",'".$tar."'".')" class="acta12"><td >'.$rcur["titlib"].' ('.$rcur["codlib"].')</td><td >'.cambia_normal($rcur["fecmov"]).'</td><td >'.$rcur["horamov"].'</td><td >'.cambia_normal($rcur["fecdev"]).'</td> </tr>'; 
  }
  echo '<tr><td class="acta12">&nbsp;</td> </tr>';
  echo '</table>';
		
}
?>  
  <tr>
    <td height="29"></td>
    <td align="right">&nbsp;</td>
  </tr>

</table>
<? 
if (!$alu) {
	echo '<script language="JavaScript">
	    document.porrut.codi.focus()    
	</script>';

}
 
 
 ?>
<p>&nbsp; </p>
