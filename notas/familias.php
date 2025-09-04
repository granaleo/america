<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script>
function validaclick(){ 
if (document.form1.si.checked) 
        document.form1.submit() 
else 
    alert("Debe indicar si desea proceder, de lo contrario presione el boton Cerrar") 
} 
function cerrar(){
location.href = "base.htm";
}
</script>
</head>

<body>

<h2>&nbsp;&nbsp; Impresi&oacute;n de Familias </h2>
<table width="70%" border="0">
  <tr> 
    <td width="11%" height="212">&nbsp;</td>
    <td width="89%">
      <form action="prinfami.php" method="post" name="form1" target="_blank">
        <table width="100%" border="0">
          <tr> 
            <td colspan="2"><select name="opcion" id="opcion">
                <option value="1">Agrupado por el Apoderado</option>
                <option value="2">Agrupado por el Padre</option>
                <option value="3">Agrupado por la Madre</option>
                <option value="4">Agrupado por el Dependiente Económico</option>
              </select></td>
          </tr>
          <tr> 
            <td width="16%"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
              <input name="si" type="checkbox" class="radio" >
              Si </font></td>
            <td width="84%"> <div align="left"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                <input name="" type="button" class="marquesina" onClick="validaclick()" value="Imprimir">
                </font></div></td>
          </tr>
          <tr> 
            <td colspan="2"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">(Para 
              proceder debe hacer click en Si)</font></td>
          </tr>
        </table>
      </form>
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

 
