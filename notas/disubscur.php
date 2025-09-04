<html>
<head>
<title>Verificar subsectores</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
function cerrar(){ //v3.0
   window.close();
}

</SCRIPT>

</head>
<body>
  
<table width="100%" border="0" align="center">
  <tr> 
    <td width="44%" height="55"><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
        </font> 
        <?php 
	   include('sqlconect.php');
 	    $sqlsc="SELECT * FROM subscur where codte_sc='$uno' AND  nrocu_sc='$dos' AND letcu_sc='$tre'
		        ORDER BY codte_sc, nrocu_sc, letcu_sc";
        $ressc=mysql_db_query($base,$sqlsc);
		echo '<table width="100%" border="1" align="center">';
				  echo '<tr>'; 
		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
          echo 'Descripción del Subsector';
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '(1)';
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '(2)';
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '(3)';
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '(4)';
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
          echo '(5)';
 		  echo '</font></div></td>';

		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
          echo 'Profesor Subsector';
 		  echo '</font></div></td></tr><tr>';

        while ($rowsc=mysql_fetch_array($ressc)) {
          $cdss=$rowsc["codss_sc"];
		  $sqlsub="SELECT * FROM subsectores WHERE codsubs='$cdss'";
          $ressub=mysql_db_query($base,$sqlsub);
          $ficha=mysql_fetch_array($ressub);
          $nsub=$ficha["nomsubs"];

		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
          echo substr($nsub,0,35);
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="3" face="Geneva, Arial, Helvetica, sans-serif">';
          if ($rowsc["obliga_sc"]==1)echo '<font face="Webdings">a</font>' ; else echo '&nbsp;' ;
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="3" face="Geneva, Arial, Helvetica, sans-serif">';
          if ($rowsc["asorel_sc"]==1)echo '<font face="Webdings">a</font>'  ; else echo '&nbsp;' ;
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="3" face="Geneva, Arial, Helvetica, sans-serif">';
          if ($rowsc["numcon_sc"]==1)echo '<font face="Webdings">a</font>'  ; else echo '&nbsp;' ;
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="3" face="Geneva, Arial, Helvetica, sans-serif">';
          if ($rowsc["gendif_sc"]==1)echo '<font face="Webdings">a</font>'  ; else echo '&nbsp;' ;
 		  echo '</font></div></td>';

		  echo '<td><div align="center"><font size="3" face="Geneva, Arial, Helvetica, sans-serif">';
          if ($rowsc["infpro_sc"]==1)echo '<font face="Webdings">a</font>'  ; else echo '&nbsp;' ;
 		  echo '</font></div></td>';
		  echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
		  $prj=$rowsc["proje_sc"];
		  $sqlsub="SELECT * FROM profesor WHERE cod_pr='$prj'";
          $ressub=mysql_db_query($base,$sqlsub);
          $ficha=mysql_fetch_array($ressub);
          $npr=$ficha["appat_pr"].' '.$ficha["apmat_pr"].', '.$ficha["nom_pr"];

          echo substr($npr,0,30);
 		  echo '</font></div></td>';
		  
 		  echo '</tr>';

          }
 		  echo '</table><br>';

	?>
        <font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="back" type="button" class="marquesina"  id="back"  onClick="cerrar()"  value="Cerrar">
        </font> </div></td>
  </tr>
  <tr> 
    <td><div align="center"></div></td>
  </tr>
  <tr> 
    <td> <div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        &nbsp;&nbsp; &nbsp;&nbsp; </font></div></td>
  </tr>
</table>


<div align="center"><font color="#0000FF" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>(1)</strong></font><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"> 
  Subsector Obligatorio&nbsp;&nbsp; <strong><font color="#0000FF" size="2">(2)</font></strong>Asociado 
  a Religi&oacute;n&nbsp;&nbsp;<strong><font color="#0000FF" size="2"> (3)</font></strong>Numeros/Conceptos&nbsp;&nbsp;<strong><font color="#0000FF" size="2"> 
  (4)</font></strong>Formacion General/Diferenciada&nbsp;&nbsp;<strong><font color="#0000FF" size="2"> 
  (5)</font></strong>Influye promedio General</font></div>
</body>
</html>
