<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>

function cerrar(){
location.href = "base.htm";
}
</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Edici&oacute;n Maestro de Profesores</h2>
<table width="75%" border="0">
  <tr> 
    <td width="11%">&nbsp;</td>
    <td width="89%"><form action="buscapro.php" method="post">
        <div align="left"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong><font color="#000066">Edici&oacute;n 
          de registros</font></strong></font> </div>
        <table  width="511" cellspacing="2" cellpadding="2" border="0">
          <tr> 
            <td width="89" align="right"><div align="left"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">C&oacute;digo 
                unico :</font></div></td>
            <td width="40"> <div align="left"> <font color="#000066">
                <input name="cod_pr" type="text" id="cod_pr" size="3" maxlength="8">
                </font></div></td>
            <td width="133"> <div align="left"> <font color="#000066">
                <input name="Ingresar" type="submit" class="marquesina" id="Ingresar" value="Editar">
                </font></div></td>
            <td width="223"></td>
          </tr>
        </table>
        <div align="right"></div>
      </form></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><div align="left"> <strong><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">Edicion 
        d</font><font color="#000066" size="2" face="Verdana, Arial, Helvetica, sans-serif">e 
        registro por nombre del profesor</font></strong> </div>
      <table width="90%" border="0">
        <tr> 
          <td height="26" colspan="2"><font color="#000066">
            <?
//Conexion con la base
include('sqlconect.php');
$ruterr=" ";
echo '<FORM METHOD="POST" ACTION="buscapro.php">Nombre :';

//Creamos la sentencia SQL y la ejecutamos
$sSQL="Select * From profesor Order By appat_pr, apmat_pr, nom_pr";
$result=mysql_db_query($base,$sSQL);

echo '<select name="cod_pr">';

//Generamos el menu desplegable
while ($row=mysql_fetch_array($result))
{
echo '<option value='.$row["cod_pr"].'>'.$row["appat_pr"].' '.$row["apmat_pr"].', '.$row["nom_pr"].'  -->  '.$row["cod_pr"];
}
echo '</select>';
?>&nbsp;&nbsp;<input name="SUBMIT" type="SUBMIT" class="marquesina" value="Editar"> </font> 
             </td>
        </tr>
        <tr> 
          <td width="66%">&nbsp;</td>
          <td width="34%">&nbsp;</td>
        </tr>
        <tr> 
          <td height="26" colspan="2"> <div align="center"> <font color="#000066"> 
              <input name="Submit" type="button" class="marquesina" onClick="cerrar()" value="Cerrar">
              </font></div></td>
        </tr>
      </table>
    
      
	    
    
     
      <p>&nbsp;</p></td>
  </tr>
</table>

 
<p>&nbsp; </p>
