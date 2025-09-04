<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
<!--
function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval("location='"+selObj.options[selObj.selectedIndex].value+"'");
  //eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
function volver(){
location.href = "base.htm";
}


//-->
</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Impresion del Registro de Matr&iacute;cula</h2>
<form action="printregistro.php" method="post" name="form1" target="_blank">

<table width="100%"  border="0">
  <tr> 
    <td width="11%">&nbsp;</td>
    <td>
        <div align="center"> 
          <select onChange="MM_jumpMenu('parent',this,0)" name=sel1>
            <?
	  	      include('sqlconect.php');include('fecha.php');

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
          echo '<option value=regmatricula.php?cat=0&tpp=0> Seleccione Tipo de Enseñanza</option>';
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
			 $tpl=0;
			 if ($llave ==10) {
				 $tpl=2;
	             $enseSQL="SELECT * FROM ense WHERE cod_e='$llave'";
	             $resense=mysql_db_query($base,$enseSQL);
	             $rowense=mysql_fetch_array($resense);
	             $cde=$rowense["cod_e"];
	             echo '<option value=regmatricula.php?cat='.$cde.'&tpp=1'; ?>
	            <?php  if ($cat==$cde && $tpp==1) {echo " SELECTED";} echo' > '.$rowense["det_e"].' PreKinder </option>';
				
		     } 		 
             $enseSQL="SELECT * FROM ense WHERE cod_e='$llave'";
             $resense=mysql_db_query($base,$enseSQL);
             $rowense=mysql_fetch_array($resense);
             $cde=$rowense["cod_e"];
             echo '<option value=regmatricula.php?cat='.$cde.'&tpp='.$tpl; ?>
            <?php  if ($cat==$cde && $tpp==0 || $cde==10 && $tpp==2) {echo " SELECTED";} echo' > '.$rowense["det_e"]; if ($llave==10) echo ' Kinder '; echo '</option>';
			 ++$activo;
	    }			  


?>
          </select></font>
          </div>
      </td>
  </tr>
  <tr valign="bottom"> 
    <td height="20" colspan="2"><br><br> <div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php  if ($cat>0) {echo $cat;
              	   echo '<input name="gra" type="submit" class="marquesina" id="gra"  value="imprimir" size="12"><input type="hidden" name="tpen" value="'.$cat.'"><input type="hidden" name="tpp" value="'.$tpp.'">';
                   echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
                   echo '<input name="vol" type="button" class="marquesina" id="vol3" onClick="volver() " value="Volver" size="12">';
                   echo '</form>';
                }				   
	    ?>
        </font></div></td>
  </tr>
  <tr> 
    <td colspan="2"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </td>
  </tr>
</table>
  
</form>

 