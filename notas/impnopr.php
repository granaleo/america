<?php session_start();   ?>

<html>
<head>
<title>Consulta notas ingresadas x Profesor</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script type="text/javascript" language="javascript1.2">
function cerrar(){ //v3.0
   window.close();
}

function printi(){ //v3.0
    if (typeof(window.print) != 'undefined') {
        window.print();
    }
}

</SCRIPT>
<style>
.es5 {
	font-family: Geneva, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #000033;
}

</style>

</head>
<body>
  
<table width="100%" border="0" align="center">
  <tr> 
    <td width="44%" height="55"><div align="center"><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">
<?php 
include('sqlconect.php');include('fecha.php');
	
function vernota($vec,$nro,$sem) {
switch ($sem) {
  case 1: switch ($nro) {
           case 1: if (substr($vec["fecp1"],0,4)>0) $fec=cambia_normal($vec["fecp1"]); else $fec='&nbsp;'; break 2;
           case 2: if (substr($vec["fecp2"],0,4)>0) $fec=cambia_normal($vec["fecp2"]); else $fec='&nbsp;'; break 2;
           case 3: if (substr($vec["fecp3"],0,4)>0) $fec=cambia_normal($vec["fecp3"]); else $fec='&nbsp;'; break 2;
           case 4: if (substr($vec["fecp4"],0,4)>0) $fec=cambia_normal($vec["fecp4"]); else $fec='&nbsp;'; break 2;
           case 5: if (substr($vec["fecp5"],0,4)>0) $fec=cambia_normal($vec["fecp5"]); else $fec='&nbsp;'; break 2;
           case 6: if (substr($vec["fecp6"],0,4)>0) $fec=cambia_normal($vec["fecp6"]); else $fec='&nbsp;'; break 2;
           case 7: if (substr($vec["fecp7"],0,4)>0) $fec=cambia_normal($vec["fecp7"]); else $fec='&nbsp;'; break 2;
           case 8: if (substr($vec["fecp8"],0,4)>0) $fec=cambia_normal($vec["fecp8"]); else $fec='&nbsp;'; break 2;
           case 9: if (substr($vec["fecp9"],0,4)>0) $fec=cambia_normal($vec["fecp9"]); else $fec='&nbsp;'; break 2;
           case 10: if (substr($vec["fecp0"],0,4)>0) $fec=cambia_normal($vec["fecp0"]); else $fec='&nbsp;'; break 2;

  		  }
  case 2: switch ($nro) {
           case 1: if (substr($vec["fecp21"],0,4)>0) $fec=cambia_normal($vec["fecp21"]); else $fec='&nbsp;'; break 2;
           case 2: if (substr($vec["fecp22"],0,4)>0) $fec=cambia_normal($vec["fecp22"]); else $fec='&nbsp;'; break 2;
           case 3: if (substr($vec["fecp23"],0,4)>0) $fec=cambia_normal($vec["fecp23"]); else $fec='&nbsp;'; break 2;
           case 4: if (substr($vec["fecp24"],0,4)>0) $fec=cambia_normal($vec["fecp24"]); else $fec='&nbsp;'; break 2;
           case 5: if (substr($vec["fecp25"],0,4)>0) $fec=cambia_normal($vec["fecp25"]); else $fec='&nbsp;'; break 2;
           case 6: if (substr($vec["fecp26"],0,4)>0) $fec=cambia_normal($vec["fecp26"]); else $fec='&nbsp;'; break 2;
           case 7: if (substr($vec["fecp27"],0,4)>0) $fec=cambia_normal($vec["fecp27"]); else $fec='&nbsp;'; break 2;
           case 8: if (substr($vec["fecp28"],0,4)>0) $fec=cambia_normal($vec["fecp28"]); else $fec='&nbsp;'; break 2;
           case 9: if (substr($vec["fecp29"],0,4)>0) $fec=cambia_normal($vec["fecp29"]); else $fec='&nbsp;'; break 2;
           case 10: if (substr($vec["fecp20"],0,4)>0) $fec=cambia_normal($vec["fecp20"]); else $fec='&nbsp;'; break 2;
  		  }
  case 3: switch ($nro) {
           case 1: if (substr($vec["fecp31"],0,4)>0) $fec=cambia_normal($vec["fecp31"]); else $fec='&nbsp;'; break 2;
           case 2: if (substr($vec["fecp32"],0,4)>0) $fec=cambia_normal($vec["fecp32"]); else $fec='&nbsp;'; break 2;
           case 3: if (substr($vec["fecp33"],0,4)>0) $fec=cambia_normal($vec["fecp33"]); else $fec='&nbsp;'; break 2;
           case 4: if (substr($vec["fecp34"],0,4)>0) $fec=cambia_normal($vec["fecp34"]); else $fec='&nbsp;'; break 2;
           case 5: if (substr($vec["fecp35"],0,4)>0) $fec=cambia_normal($vec["fecp35"]); else $fec='&nbsp;'; break 2;
           case 6: if (substr($vec["fecp36"],0,4)>0) $fec=cambia_normal($vec["fecp36"]); else $fec='&nbsp;'; break 2;
           case 7: if (substr($vec["fecp37"],0,4)>0) $fec=cambia_normal($vec["fecp37"]); else $fec='&nbsp;'; break 2;
           case 8: if (substr($vec["fecp38"],0,4)>0) $fec=cambia_normal($vec["fecp38"]); else $fec='&nbsp;'; break 2;
           case 9: if (substr($vec["fecp39"],0,4)>0) $fec=cambia_normal($vec["fecp39"]); else $fec='&nbsp;'; break 2;
           case 10: if (substr($vec["fecp30"],0,4)>0) $fec=cambia_normal($vec["fecp30"]); else $fec='&nbsp;'; break 2;
  		  }

}
return $fec;
}
function vercierre($vec,$nro,$sem) {
switch ($sem) {
  case 1: switch ($nro) {
           case 1: if ($vec["ind1"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 2: if ($vec["ind2"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 3: if ($vec["ind3"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 4: if ($vec["ind4"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 5: if ($vec["ind5"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 6: if ($vec["ind6"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 7: if ($vec["ind7"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 8: if ($vec["ind8"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 9: if ($vec["ind9"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 10: if ($vec["ind0"]==1) $fec="Cerrado"; else $fec=''; break 2;

  		  }
  case 2: switch ($nro) {
           case 1: if ($vec["ind21"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 2: if ($vec["ind22"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 3: if ($vec["ind23"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 4: if ($vec["ind24"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 5: if ($vec["ind25"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 6: if ($vec["ind26"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 7: if ($vec["ind27"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 8: if ($vec["ind28"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 9: if ($vec["ind29"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 10: if ($vec["ind20"]==1) $fec="Cerrado"; else $fec=''; break 2;
  		  }
  case 3: switch ($nro) {
           case 1: if ($vec["ind31"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 2: if ($vec["ind32"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 3: if ($vec["ind33"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 4: if ($vec["ind34"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 5: if ($vec["ind35"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 6: if ($vec["ind36"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 7: if ($vec["ind37"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 8: if ($vec["ind38"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 9: if ($vec["ind39"]==1) $fec="Cerrado"; else $fec=''; break 2;
           case 10: if ($vec["ind30"]==1) $fec="Cerrado"; else $fec=''; break 2;
  		  }

}
return $fec;
}

 	    $prsql="SELECT * FROM profesor where cod_pr='$uno'";
        $respr=mysql_db_query($base,$prsql);
		$rpr=mysql_fetch_array($respr);
		echo 'Profesor : '.$rpr["appat_pr"].' '.$rpr["apmat_pr"].', '.$rpr["nom_pr"].'<br>';
		
 	    $prsql="SELECT * FROM prueba where codprop='$uno' ORDER BY codcurp, nrosubs";
        $respr=mysql_db_query($base,$prsql);
		$ncol=mysql_num_rows($respr); // cantidad de registros -->echo $ncol;
		switch($seme) { 
       	 case 1: echo '1er Semestre'; break;
       	 case 2: echo '2do Semestre';break;
       	 case 3: echo '3er Semestre';break;
	    }
		echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;registros '.$ncol;
		echo '<table width="98%" border="1" align="center" cellspacing="0">';
		echo '<tr><td rowspan=2"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">';
		echo 'Subsector';
	    echo '<td class="es5" align="center" colspan="10">Notas';
	    echo '<tr><td class="es5" align="center">1<br>Realizada<br>Cerrada<br>Program.';
	    echo '<td class="es5" align="center">2<br>Realizada<br>Cerrada<br>Program.';
	    echo '<td class="es5" align="center">3<br>Realizada<br>Cerrada<br>Program.';
	    echo '<td class="es5" align="center">4<br>Realizada<br>Cerrada<br>Program.';
	    echo '<td class="es5" align="center">5<br>Realizada<br>Cerrada<br>Program.';
	    echo '<td class="es5" align="center">6<br>Realizada<br>Cerrada<br>Program.';
	    echo '<td class="es5" align="center">7<br>Realizada<br>Cerrada<br>Program.';
	    echo '<td class="es5" align="center">8<br>Realizada<br>Cerrada<br>Program.';
	    echo '<td class="es5" align="center">9<br>Realizada<br>Cerrada<br>Program.';
	    echo '<td class="es5" align="center">10<br>Realizada<br>Cerrada<br>Program.';
		$pas='';
		while ($rpr=mysql_fetch_array($respr)) {
   			$curs=$rpr["codcurp"];
			$a=0;
			$q=$w=" ";
     		do {
        		$q=substr($curs,$a,1);
        		if ($q!="-"){
          		 	$w.=$q;
           			++$a;
           		}
      		} while ($q!="-");
      		$cte=$w;
      		$q=$w=" ";
      		++$a;
      		$cgr=substr($curs,$a,1);++$a;
      		$cle=substr($curs,$a,1);
	  		$cgr=trim($cgr); 
	  		$cle=trim($cle); 
				
   			$subs=$rpr["codsubsp"];
			if ($curs!=$pas) {
				echo '<tr><td class="es5" align="center">';
 	   			$sqlcur="SELECT * FROM cursos where coden_c='$cte' AND nrocur_c='$cgr' AND letcur_c='$cle'";
        		$rescur=mysql_db_query($base,$sqlcur);
				$rcur=mysql_fetch_array($rescur);
				echo $rcur["nom_c"];
				$pas=$curs;
	    		echo '<td align="center" colspan="10">&nbsp;';
			}
			echo '<tr><td class="es5">';
	   	     $ssql="SELECT * FROM subsectores where codsubs='$subs'";
          	 $ress=mysql_db_query($base,$ssql);$rss=mysql_fetch_array($ress);
			 echo $rss["nomsubs"];
			 for ($i=1;$i<11;++$i) {
			 
		  		 echo '<td class="es5" align="center">';
				 $fec=vernota($rpr,$i,$seme); echo substr($fec,0,5).'<br>'; 
				 $cie=vercierre($rpr,$i,$seme); 
				 if ($cie) {
					$sqlfp="Select * From pruefech WHERE curso='$curs' AND subs='$subs' AND nmro='$i'";
					$resfp=mysql_db_query($base,$sqlfp);
					$rfp=mysql_fetch_array($resfp); $fing=$rfp["fecha"];
					$sqlfp="Select * From pruecierre WHERE curso='$curs' AND subs='$subs' AND nmro='$i'";
					$resfp=mysql_db_query($base,$sqlfp);
					$rfp=mysql_fetch_array($resfp); $fp=substr(cambia_normal(substr($rfp["fecha"],0,10)),0,5);
					$fecp=cambia_mysql($fec);
					$sqlfp="Select * From calendario WHERE curso='$curs' AND asigna='$subs' AND fecha='$fecp'";
					$resfp=mysql_db_query($base,$sqlfp);
					$rfp=mysql_fetch_array($resfp); $fg=substr(cambia_normal($rfp["fecentre"]),0,5);
					
				 	//echo date("d",$fing).'-'.date("m",$fing).'<br>';
					echo $fp.'<br>'; 
					echo $fg.'<br>'; 
				 
				 }
			 }
		}

		echo '</table>';
	   ?>
        </font></strong></div></td>
  </tr>
  <tr> 
    <td>&nbsp; </td>
  </tr>
  <tr> 
    <td> <div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="printi" type="button" id="printi2"  onClick="printi()"  value="Imprimir">
        &nbsp;&nbsp; &nbsp;&nbsp; 
        <input name="back2" type="button" id="back2"  onClick="cerrar()"  value="Cerrar">
        </font></div></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="es5" align="center"> >a<</td>
  </tr>
</table>


<div align="center"></div>
</body>
</html>
