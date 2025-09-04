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
<title>Consulta notas del Curso</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style>

.Es0 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 8px;
}
.Es1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
}
.Es2 {
	font-family: Geneva, Arial, Helvetica, sans-serif;
	font-size: 11px;
}
</style>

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

</head>
<body>
  
<table width="100%" border="0" align="center">
  <tr> 
    <td width="44%" height="55"><div align="center"><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
        </font> 
<?php 
function concepto($not) {
 	$sal=$not;
	if ($not==0) $sal="";
	elseif ($not>0 && $not<4.5) $sal="I";
	elseif ($not>3.9 && $not<5.1) $sal="S";
	elseif ($not>5.0 && $not<6.1) $sal="B";
	elseif ($not>6.0) $sal="MB";
	
	return $sal;
}

function vernota($vec,$sem,$nco) {
global $vcha, $ncha;

  switch ($sem) {
  	case 1: 
		  $corn=0;
		  $nota=$vec["nota1"]+$vec["nota2"]+$vec["nota3"]+$vec["nota4"]+$vec["nota5"]+
                $vec["nota6"]+$vec["nota7"]+$vec["nota8"]+$vec["nota9"]+$vec["nota0"]; 
		  $vcha+=$nota;				
				
	      if ($vec["nota1"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota2"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota3"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota4"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota5"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota6"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota7"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota8"]>0) {++$corn; ++$ncha;   }
          if ($vec["nota9"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota0"]>0) {++$corn; ++$ncha;   }
		  
		  if ($corn>0) $nota=round($nota/$corn,1); else $nota=0.0;
  
          if ($nco==1) { $nota=sprintf("%1.1f",$nota);
		  } else $nota=concepto($nota); 
		  break;		  
  	case 2: 
		  $corn=0;
		  $nota=$vec["nota21"]+$vec["nota22"]+$vec["nota23"]+$vec["nota24"]+$vec["nota25"]+
                $vec["nota26"]+$vec["nota27"]+$vec["nota28"]+$vec["nota29"]+$vec["nota20"]; 
		  $vcha+=$nota;				

	      if ($vec["nota21"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota22"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota23"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota24"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota25"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota26"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota27"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota28"]>0) {++$corn; ++$ncha;   }
          if ($vec["nota29"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota20"]>0) {++$corn; ++$ncha;   }
		  if ($corn>0) $nota=round($nota/$corn,1); else $nota=0.0;
  
          if ($nco==1){ $nota=sprintf("%1.1f", $nota); 
		  }else $nota=concepto($nota); 
		  break;		  
  	case 3: 
		  $corn=0;
		  $nota=$vec["nota31"]+$vec["nota32"]+$vec["nota33"]+$vec["nota34"]+$vec["nota35"]+
                $vec["nota36"]+$vec["nota37"]+$vec["nota38"]+$vec["nota39"]+$vec["nota30"]; 
		  $vcha+=$nota;				
				
	      if ($vec["nota31"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota32"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota33"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota34"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota35"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota36"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota37"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota38"]>0) {++$corn; ++$ncha;   }
          if ($vec["nota39"]>0) {++$corn; ++$ncha;   }
		  if ($vec["nota30"]>0) {++$corn; ++$ncha;   }
		  if ($corn>0) $nota=round($nota/$corn,1); else $nota=0.0;
  
          if ($nco==1){ $nota=sprintf("%1.1f", $nota);  
		  }else $nota=concepto($nota); 
		  break;		  

  }
  return $nota;
}
	 $a=0;
     $q=$w=" ";
     do {
        $q=substr($uno,$a,1);
        if ($q!="-"){
           $w.=$q;
           ++$a;
           }
      } while ($q!="-");
      $cte=$w;
      $q=$w=" ";
      ++$a;
      $cgr=substr($uno,$a,1);++$a;
      $cle=substr($uno,$a,1);
	  $cgr=trim($cgr); 
	  $cle=trim($cle); 
       //echo $uno.'<br>';echo $cte.'<br>';echo $cgr.'<br>';echo $cle.'<br>';
	   include('sqlconect.php');
 	    $prsql="SELECT * FROM cursos where coden_c='$cte' AND nrocur_c='$cgr' AND letcur_c='$cle'";
        $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
		echo $rpr["nom_c"].'<br>'; $codp=$rpr["prjecu_c"];
 	    $prsql="SELECT * FROM profesor where cod_pr='$codp'";
        $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
		echo 'Profesor : '.$rpr["appat_pr"].' '.$rpr["apmat_pr"].', '.$rpr["nom_pr"].'<br>';
		
 	    $prsql="SELECT * FROM prueba where codcurp='$uno' ORDER BY nrosubs";
        $respr=mysql_db_query($base,$prsql);
		$rpr=mysql_fetch_array($respr);
		$ncol=mysql_num_rows($respr); // cantidad de registros -->echo $ncol;
		
		switch($seme) { 
       	 case 1: echo '1er Trimestre'; break;
       	 case 2: echo '2do Trimestre';break;
       	 case 3: echo '3er Trimestre';break;

	    }
		echo '<table width="100%" border="1" align="center" cellspacing="0">';
		echo '<tr>'; $ip=1;
	    echo '<td class="Es2"><div align="center"> ';
		echo 'Nr';
		echo '</td>';		  
	    echo '<td class="Es2"><div align="center"> ';
		echo 'Nombre del Alumno';
		echo '</td>';	$porc=$nrop=0;
		do  {
			$porc+=$rpr["porsubs"]; ++$nrop;
	    	echo '<td class="Es2"><div align="center">';
			echo  $ip; //$rpr["codsubsp"];
			$subs[$ip]=$rpr["codsubsp"];
			$asis[$ip]=$rpr["subseme"];
			$pors[$ip]=$rpr["porsubs"];
	    	echo '</td>';		
			++$ip;  
			if ($porc>95 && $nrop>1) {			
		    	echo '<td class="Es2"><div align="center"><strong>';
				echo  $ip; //$rpr["codsubsp"];
				$subs[$ip]=$rpr["subseme"];
				$asis[$ip]=$rpr["subseme"];
				$pors[$ip]=0;
		    	echo '</td>';		
				++$ip;  $porc=$nrop=0;				
			} elseif ($porc==100 && $nrop=1)  $porc=$nrop=0;	
		} while ($rpr=mysql_fetch_array($respr));
		$ncol=$ip-1;
		echo '</td>';		  
	    echo '<td class="Es2"><div align="center"> ';
		echo 'Promedio';
		echo '</tr>';
		$vcha=$ncha=0;
		$vgen=$ngen=0;
  	 	$prsql="SELECT * FROM libro where codcurl='$uno' ORDER BY  nrolis, nrosubl";
       	$respr=mysql_db_query($base,$prsql);$bb=1; $pasalu="";$cor=$nt=0;
		while ($rpr=mysql_fetch_array($respr)) {
   			$cal=$rpr["codalul"];	
   			$asi=$rpr["codsubsl"];	
   			$cos=$rpr["subsemel"];	
   			$psb=$rpr["porsubl"];	
	 		if ($pasalu!=$cal) { 
				$akr=0;
				if ($vgen>0) { $akr=round($vgen/$ngen,1); 	$akr=sprintf("%1.1f", $akr);
					$totgen+=$akr;	++$nrogen;
					echo '<td class="Es1"><strong>'.$akr.'&nbsp;&nbsp;&nbsp;('.$vgen.'-'.$ngen.')</strong>';
				}
				echo '<tr>'; $vcha=$ncha=$vgen=$ngen=0; $pasalu=$cal; $bb=1;
			}
			if ($bb==1) {
 				echo '<td align="center" class="Es1">';
            	echo $rpr["nrolis"];
				echo '<td class="Es1"> ';
            	echo $rpr["nomalul"];
			} 
			if ($asis[$bb]!=$cos && $subs[$bb]==$asis[$bb] && $pors[$bb]==0){
				if ($vcha>0) { $nopr=round($vcha/$ncha,1); $vgen+=$nopr;++$ngen;
						$acunota[$bb]+=$nopr; ++$nronota[$bb];
				} else $nopr=0.0;	
				$nopr=sprintf("%1.1f", $nopr);	
				$vcha=$ncha=0;
				echo '<td align="center" class="Es1"><strong>'.$nopr.'</strong>';
				++$bb;
			} 
			
			//echo $asi.'-'.$subs[$bb];
			if ($asi!=$subs[$bb]  && $asi==$cos ) {
				do {   echo '<td>&nbsp;'; //.$subs[$bb].')';
					   ++$bb; //echo '-('.$subs[$bb].')';
				} while ($asi!=$subs[$bb]);
			}			
	  		$ssql = "SELECT * FROM subscur WHERE codte_sc='$cte' AND nrocu_sc='$cgr' AND letcu_sc='$cle' AND
                       			                            codss_sc='$asi'"; 
			$sres=mysql_db_query($base,$ssql);
		  	$rows=mysql_fetch_array($sres);
			$numcon=$rows["numcon_sc"];
			$infpro=$rows["infpro_sc"];
			 
			$sqexi="SELECT * FROM exime WHERE aluexi='$cal' AND asiexi='$asi'";
  			$resexi=mysql_db_query($base,$sqexi);
			$rexi=mysql_fetch_array($resexi);
			if ($rexi){ $habil=1;
			 } else { $habil=0; }
				 
			echo '<td class="Es1"><div align="center">';
			if ($habil==1) echo 'EXI';
			else {
				  $nota1=vernota($rpr,$seme,$numcon); 
				  if ($numcon==1) { 
				  	  if ($nota1>0) {
				  	      echo $nota1; 
						  $acunota[$bb]+=$nota1; ++$nronota[$bb];
						  if ($psb=100 && $asi == $cos) {	  $vgen+=$nota1;++$ngen;  }
						  
					  } else{ echo '&nbsp;';}
				  } else {echo $nota1; } 
			 }
			 ++$bb;
		}
		if ($vgen>0) { $akr=round($vgen/$ngen,1); 	$akr=sprintf("%1.1f", $akr);			
			echo '<td class="Es1"><strong>'.$akr.'&nbsp;&nbsp;('.$vgen.'-'.$ngen.')</strong>';
		}
		echo '<tr>';
		echo '<td align="right" colspan="2" class="Es1">&nbsp; Promedios ......&nbsp;&nbsp;&nbsp;&nbsp;';
		for ($i=1; $i<$ip; ++$i) {
			if ($nronota[$i]>0) {
				$nopr=round($acunota[$i]/$nronota[$i],1); $nopr=sprintf("%1.1f", $nopr);	
			} else $nopr='&nbsp;';
			echo '<td align="center" class="Es1"><strong>'.$nopr.'</strong>';
		}
		$nopr=round($totgen/$nrogen,1);	$nopr=sprintf("%1.1f", $nopr);	
		echo '<td align="center" class="Es1"><strong>'.$nopr.'</strong>';
		
		echo '</table>';
	   ?>
        </strong></div></td>
  </tr>
  <tr> 
    <td> 
      <?php 
	echo '<table width="90%" border="1" align="center">';
	echo '<tr>';
	echo '<td align="center" class="Es0">';
    echo 'Nro';
	echo '<td class="Es0"> ';
    echo 'Detalle del Subsector';
	echo '<td align="center" class="Es0">';
    echo 'Nro';
	echo '<td class="Es0"> ';
    echo 'Detalle del Subsector';
	echo '</tr>';

	for ($i=1;$i<=$ncol;$i++) {
		echo '<tr><td width="10%" align="center" class="Es0"> ';
		$cs=$subs[$i];
		$ssql = "SELECT * FROM subsesta WHERE codsubs='$cs'"; 
		$result=mysql_db_query($base,$ssql);
		$row=mysql_fetch_array($result);
	    echo $i.'<td width="40%"class="Es0">'.$row["nomsubs"];
		++$i;
		echo '<td align="center" width="10%"class="Es0"> ';
		$cs=$subs[$i];
		$ssql = "SELECT * FROM subsesta WHERE codsubs='$cs'"; 
		$result=mysql_db_query($base,$ssql);
		$row=mysql_fetch_array($result);
	    echo $i.'<td width="40%" class="Es0">'.$row["nomsubs"];
	   //echo '</td></tr>';
	}
	echo '</table>';		  
	?>
    </td>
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
</table>
</body>
</html>
