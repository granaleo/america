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

<h2>&nbsp;&nbsp; Impresi&oacute;n Maestro de Alumnos</h2>
<table width="70%" border="0">
  <tr> 
    <td width="11%" height="212">&nbsp;</td>
    <td width="89%">
      <form action="printalumno.php" method="post" name="form1" target="_blank">
        <table width="100%" border="0">
          <tr> 
            <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
              Elija el orden del informe</font></td>
          </tr>
          <tr> 
            <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
              <select name="opcion">
                <option value="1">Orden x Codigo del Alumno</option>
                <option value="2">Orden x Apellido y Nombre del Alumno</option>
                <option value="3">Orden x Rut de los Alumnos</option>
                <option value="4">Orden x Nro Matricula</option>
              </select>
              </font></td>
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

 
