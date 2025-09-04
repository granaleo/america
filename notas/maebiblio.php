 <html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >

</head>

<body>

<h2>&nbsp;&nbsp; Edici&oacute;n Maestro de Biblioteca</h2>
<table width="75%" border="0">
  <tr> 
    <td width="11%" class="letra4">&nbsp;</td>
    <td width="89%" class="letra4"><form action="busmaeli.php" method="post" name="crea">
        <div align="left"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Creación de registros</strong></font> </div>
        <table  width="100%" cellspacing="2" cellpadding="2" border="0">
          <tr> 
            <td width="133" align="right"></td>
            <td width="137"> <input name="Ingresar" type="submit" id="Ingresar" value="Crear un Nuevo registro"></td>
            <td width="209"> <div align="left"> 
                
            </div></td>
          </tr>
        </table>  
        <div align="right"></div>
    </form></td>
  </tr>
  <tr>
    <td class="letra4">&nbsp;</td>
    <td class="letra4"><strong>Edicion de registro por descripci&oacute;n del Registro </strong>
      <table width="75%" border="0">
        <tr> 
          <td width="66%" height="26" class="acta11"> 
            <?
include('sqlconect.php');

echo '<FORM METHOD="POST" name="busca" ACTION="busmaeli.php">Titulo :';
$sSQL="Select * From libros Order By titlib";
$result=mysql_db_query($base,$sSQL);
echo '<select name="corr">';
while ($row=mysql_fetch_array($result))
{
echo '<option value='.$row["corr"].'> '.substr($row["titlib"],0,75).'('.$row["codlib"].')';
}
?>
          <div align="right"></div></td>
          <td width="34%"> <div align="center"> 
              <input name="SUBMIT" type="SUBMIT" value="Editar">
            </div></td>
			</form>
        </tr>
        <tr>
          <td height="26" class="letra4"colspan="2"><strong>Busqueda de Libros x Codigo Interno</strong><br><form name="formi"  action="busmaeli.php">
            <input name="corr" type="text"  size="12" maxlength="7">
                    <input name="barra" type="hidden" id="barra" value="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<input name="" type="submit">
          </form>
          </td>
        </tr>
        <tr>
          <td height="26"> 
            <table width="51%" border="1">
              <tr>
                <td class=celdasmenulateral id=tib 
          onMouseOver="this.className='celdasmenulateralover';" 
          o onMouseOut="this.className='celdasmenulateral';" 
          width="100%" name="tib"><div align="center"><a 
            href="base.htm" class=letraceldasmenulateral id=tdovr>Cerrar</a></div></td>
              </tr>
            </table></td>
          <td>&nbsp;</td>
        </tr>
      </table>
    
      
	    
    
     
    <p>&nbsp;</p></td>
  </tr>
</table>
<script language="JavaScript">
	    document.formi.corr.focus()    
</script>

 
<p>&nbsp; </p>
