<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script>
function validaclick(){ 
    if (document.form1.sele.value ==0)
	    alert("Debe seleccionar el mes que desea listar, de lo contrario presione el boton Cerrar") 
	else {	
	    if (document.form1.si.checked) 
	        document.form1.submit() 
		else 
	    alert("Debe indicar si desea proceder, de lo contrario presione el boton Cerrar") 
	}
} 
function cerrar(){
location.href = "base.htm";
}

</script>
</head>

<body>

<h2>&nbsp;&nbsp; Impresi&oacute;n de Altas x Mes</h2>
<table width="90%" border="0" cellpadding="0" cellspacing="0">
  <tr> 
    <td width="11%">&nbsp;</td>
    <td width="89%">
      <form action="impingreso.php" method="post" name="form1" target="_blank">
        <table width="100%" border="0">
          <tr> 
            <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
              </font></td>
          </tr>
          <tr> 
            <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Elija 
              el mes a informar : 
              <select name="sele" id="sele">
                <option value="0">Seleccione el Mes</option>
                <option value="1">Enero</option>
                <option value="2">Febrero</option>
                <option value="3">Marzo</option>
                <option value="4">Abril</option>
                <option value="5">Mayo</option>
                <option value="6">Junio</option>
                <option value="7">Julio</option>
                <option value="8">Agosto</option>
                <option value="9">Septiembre</option>
                <option value="10">Octubre</option>
                <option value="11">Noviembre</option>
                <option value="12">Diciembre</option>
              </select>
              </font></td>
          </tr>
          <tr> 
            <td colspan="2"> <div align="left"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Tipo 
                de Ense&ntilde;anza&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; : 
                <select  name="sele2">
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
          echo '<option value=0> Seleccione Tipo de Enseñanza</option>';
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
             $tpm=$rowense["tipmen"];
               
             echo '<option value="'.$llave.'"> '.$rowense["det_e"].'</option>';
			 ++$activo;
	    }			  


?>
                </select>
                </font></div></td>
          </tr>
          <tr> 
            <td width="16%"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
              <input name="si" type="checkbox" class="radio" >
              Si </font></td>
            <td width="84%"><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
                <input name="buttom" type="button" class="marquesina" onClick="validaclick()" value="Imprimir">
                </font></div></td>
          </tr>
          <tr> 
            <td colspan="2"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">(Para 
              proceder debe hacer click en Si)</font></td>
          </tr>
        </table>
      </form>
      <p>&nbsp;</p>
      <table width="75%" border="0">
        <tr> 
          <td height="26"> <div align="center">
              <input name="Submit" type="button" class="marquesina" onClick="cerrar()" value="Cerrar">
            </div>
            <div align="center"></div></td>
        </tr>
      </table>
      <p>&nbsp;</p></td>
  </tr>
</table>
</body>

 
