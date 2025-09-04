<?php session_start(); 
if (!session_is_registered('usu')) { 
   $host = $_SERVER["SERVER_NAME"]; 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="http://'.$host.'"';
   echo '</script>';
} 
?>


<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
<!--
function MM_jumpMenu(uno,restore){ //v3.0
  //eval("location='"+selObj.options[selObj.selectedIndex].value+"'");
  //eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  dos=document.form1.seme.value
  //alert(dos)
  un="vernotacur.php?uno="+uno.options[uno.selectedIndex].value+"&seme="+dos
  window.open(un,'stratos','resizable=yes, scrollbars=yes,width=700,height=600');
}

//-->
</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Consulta de Notas x Curso</h2>
<table width="100%"  border="0">
  <tr> 
    <td colspan="2"><form name="form1" method="post">
        <div align="center"> 
          <select onChange="MM_jumpMenu(this,0)" name=sel1>
            <?
	  	      include('sqlconect.php');
			  if ($prf) $sSQL="Select * From cursos WHERE prjecu_c='$prf'";
			  else $sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
		      $result=mysql_db_query($base,$sSQL);
              echo '<option value=0>  Seleccione el curso</option>';
              while ($rcur=mysql_fetch_array($result)) {
			     $cur=$rcur["coden_c"].'-'.$rcur["nrocur_c"].$rcur["letcur_c"];
	             echo '<option value='.$cur ?>
            <?php  if ($cte==$rcur["coden_c"]&&$cnc==$rcur["nrocur_c"]&&$cle==$rcur["letcur_c"]) {echo "SELECTED";} echo'> '.$rcur["nom_c"].'</option>';
		      }


?>
          </select><br><br>
		  <?php 
		  echo '<select  name="seme" id="seme">';
		  echo '<option value="1"'?> <?php if ($semestre==1) echo ' SELECTED '; echo '>1er Trimestre</option>';
		  echo '<option value="2"'?> <?php if ($semestre==2) echo ' SELECTED '; echo '>2do Trimestre</option>';
		  echo '<option value="3"'?> <?php if ($semestre==3) echo ' SELECTED '; echo '>3er Trimestre</option>';
		  echo '</select>';

		  ?></font>
          </div>
      </form></td>
  </tr>
  <tr> 
    <td width="11%">&nbsp;</td>
    <td width="89%"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
       </font></td>
  </tr>
  <tr> 
    <td colspan="2">
      <div align="center"></div></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="center"></div></td>
  </tr>
</table>

 
<p>&nbsp; </p>
