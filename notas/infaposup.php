<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script>
function validaclick(){ 
    if (document.form1.si.checked) {
	    var indice = document.form1.sel1.selectedIndex 
        var valor = document.form1.sel1.options[indice].value 
	    if (valor==0)  alert("Debe seleccionar un curso") 
        else     document.form1.submit() 
		} else 
	    alert("Debe indicar si desea proceder, de lo contrario presione el boton Cerrar") 
} 
function cerrar(){
location.href = "base.htm";
}

</script>
</head>

<body>

<h2>&nbsp;&nbsp; Impresi&oacute;n Alumnos con Apoderados/Suplentes</h2>
<table width="70%" border="0">
  <tr> 
    <td width="11%">&nbsp;</td>
    <td width="89%">
      <form action="printaposup.php" method="post" name="form1" target="_blank">
        <table width="100%" border="0">
          <tr> 
            <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
              Elija el orden del informe</font></td>
          </tr>
          <tr> 
            <td colspan="2"> <div align="left"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
                <select name="sel1">
                  <?
	  	      include('sqlconect.php');
			  $sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
		      $result=mysql_db_query($base,$sSQL);
              echo '<option value=0>  Seleccione el curso</option>';
              while ($rcur=mysql_fetch_array($result)) {
			     
	             echo '<option value='.$rcur["coden_c"].'-'.$rcur["nrocur_c"].$rcur["letcur_c"].'> '.$rcur["nom_c"].'</option>';
		      }


?>
                </select>
                </font></div></td>
          </tr>
          <tr> 
            <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Orden 
              : 
              <input name="orden" type="radio" class="radio" value="1" checked>
              N&uacute;mero de Lista 
              <input name="orden" type="radio" class="radio" value="2">
              Por Nombre del Alumno</font></td>
          </tr>
          <tr> 
            <td width="16%"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
              <input name="si" type="checkbox" class="radio" >
              Si </font></td>
            <td width="84%"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
              <input name="buttom" type="button" class="marquesina" onClick="validaclick()" value="Imprimir">
              </font></td>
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

 
