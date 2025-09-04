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
function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval("location='"+selObj.options[selObj.selectedIndex].value+"'");
  //eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}

function nada(fin) {
 alert(fin)
}
function imprimir() {
   var uno=document.form2.cte.value
   var dos=document.form2.seme.value
  un="impnopr.php?uno="+uno+'&seme='+dos 
  window.open(un,'stratos','scrollbars=yes,width=700,height=600');
  
}
</SCRIPT>

</head>

<body>
<h2>&nbsp;&nbsp; Informe de Notas ingresadas x Profesor</h2>
<table width="100%"  border="0">
  <tr> 
    <td><form name="form1" method="post" action="">
        <div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          Seleccione el Profesor :<br>
          <select onChange="MM_jumpMenu('parent',this,0)" name=sel1>
            <?
	          $co=1;		
	  	      include('sqlconect.php');
			  $sSQL="Select * From profesor Order By appat_pr, apmat_pr ";
		      $result=mysql_db_query($base,$sSQL);
              echo '<option value=notaprofe.php?cte=0>  Seleccione el Profesor</option>';
              while ($rcur=mysql_fetch_array($result)) {
			     $pro=$rcur["cod_pr"];
	             echo '<option value=notaprofe.php?cte='.$rcur["cod_pr"] ?>
            <?php  if ($cte==$rcur["cod_pr"]) {echo "SELECTED";} echo'> '.$rcur["appat_pr"].' '.$rcur["apmat_pr"].', '.$rcur["nom_pr"].'</option>';
		      }


?>
          </select></font>
          </font></div>
      </form></td>
  </tr>
  <tr> 
    <td> <div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php  
	  if ($cte>0) {
	  		echo '<form name="form2" method="post" action="">';
	  	  echo '<select  name="seme" id="seme">';
		  echo '<option value=1'; if ($semestre==1) echo ' SELECTED '; echo '>1er Trimestre</option>';
		  echo '<option value=2'; if ($semestre==2) echo ' SELECTED '; echo '>2do Trimestre</option>';
		  echo '<option value=3'; if ($semestre==3) echo ' SELECTED '; echo '>3er Trimestre</option>';
		  echo '</select>';
		  echo '<br><br>';
			
		   echo '<input type="hidden" name="cte" value='.$cte.'> ';
		   echo '<div align="center"><input type="button" class="marquesina" name="grabar" OnClick="imprimir()" value="Haga click aqui para Imprimir">';
			echo '</form>';
		} 
	    ?>
        </font></div></td>
  </tr>
  <tr> 
    <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font> 
    </td>
  </tr>
  <tr> 
    <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
  </tr>
</table>

 
<p>&nbsp; </p>
