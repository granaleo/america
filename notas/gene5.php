<?php
include('sqlconect.php');include('fecha.php');
set_time_limit(0); 

//****************************

function concepto($not) {
 	$sal=$not;
	if ($not==0) $sal="";
	elseif ($not>0 && $not<4) $sal="I";
	      elseif ($not>3.9 && $not<5) $sal="S";
		      elseif ($not>4.9 && $not<6) $sal="B";
			      elseif ($not>5.9 ) $sal="MB";			
	return $sal;
}


function vernota($vec,$nro,$sem,$nco) {
$nota=0;
switch ($sem) {
  case 1: switch ($nro) {
           case 1: $nota=$vec["nota1"]; break 2;
           case 2: $nota=$vec["nota2"]; break 2;
           case 3: $nota=$vec["nota3"]; break 2;
           case 4: $nota=$vec["nota4"]; break 2;
           case 5: $nota=$vec["nota5"]; break 2;
           case 6: $nota=$vec["nota6"]; break 2;
           case 7: $nota=$vec["nota7"]; break 2;
           case 8: $nota=$vec["nota8"]; break 2;
           case 9: $nota=$vec["nota9"]; break 2;
           case 10: $nota=$vec["nota0"]; break 2;
  		  }		 
  case 2: switch ($nro) {
           case 1: $nota=$vec["nota21"]; break 2;
           case 2: $nota=$vec["nota22"]; break 2;
           case 3: $nota=$vec["nota23"]; break 2;
           case 4: $nota=$vec["nota24"]; break 2;
           case 5: $nota=$vec["nota25"]; break 2;
           case 6: $nota=$vec["nota26"]; break 2;
           case 7: $nota=$vec["nota27"]; break 2;
           case 8: $nota=$vec["nota28"]; break 2;
           case 9: $nota=$vec["nota29"]; break 2;
           case 10: $nota=$vec["nota20"]; break 2;
  		  }
  case 3: switch ($nro) {
           case 1: $nota=$vec["nota31"]; break 2;
           case 2: $nota=$vec["nota32"]; break 2;
           case 3: $nota=$vec["nota33"]; break 2;
           case 4: $nota=$vec["nota34"]; break 2;
           case 5: $nota=$vec["nota35"]; break 2;
           case 6: $nota=$vec["nota36"]; break 2;
           case 7: $nota=$vec["nota37"]; break 2;
           case 8: $nota=$vec["nota38"]; break 2;
           case 9: $nota=$vec["nota39"]; break 2;
           case 10: $nota=$vec["nota30"]; break 2;
           case 11: $nota=$vec["nota3s"];  break 2;
  		  }

}
return $nota;
}
//*****************************************************
$fecm=time();
$sqlct = "SELECT * FROM creatxt WHERE codtxt='5'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
    	 $sql = "UPDATE creatxt SET fectxt='$fecm' WHERE codtxt='5'";
    	 $result = mysql_query($sql);
} else {
	     $sql = "INSERT INTO creatxt (codtxt, fectxt) ";
    	 $sql .= "VALUES ('5', '$fecm')";
    	 $result = mysql_query($sql);
}
$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$rbd=$row["rbd"]; 
$drbd=$row["drbd"]; $fecsem=$row["fecsem2"];
$fini1=$row["fecsem1"]; $finf1=$row["fecfin1"]; $ffor1=$row["fecin1"];
$fini2=$row["fecsem2"]; $finf2=$row["fecfin2"]; $ffor2=$row["fecin2"];
$fini3=$row["fecsem3"]; $finf3=$row["fecfin3"]; $ffor3=$row["fecin3"];

$t=chr(9); 
$cr=chr(12); 

$ssql = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$ano=$row["ano_par"]; 

$file='a'.$rbd.'_5.txt';
header("Content-Type: application/octet-stream"); 
header("Content-Disposition: attachment; filename=".$file.""); 

$ssql = "SELECT * FROM cursos where emite_c='0' order by coden_c, nrocur_c, letcur_c "; 
$result=mysql_db_query($base,$ssql);
while ($row=mysql_fetch_array($result)){
	    //echo $row["nom_c"]."\r\n";
		$decpla=$row["decpla_c"];
		 $trb1=$row["trab1_c"];
		 $trb2=$row["trab2_c"];
		 $trb3=$row["trab3_c"];

		$cte=$row["coden_c"]; $cnc=$row["nrocur_c"]; $cle=$row["letcur_c"];
		$codcur=$row["coden_c"].'-'.$row["nrocur_c"].$row["letcur_c"];
		
		$sqlalu = "SELECT * FROM alumnos WHERE codcur_al='$codcur' ORDER BY nrolis_al"; 
		$sqlalu = "SELECT * FROM alumnos WHERE codcur_al='$codcur' AND fecret_al>'2006-04-30' OR 
									codcur_al='$codcur' AND fecret_al='0000-00-00' OR
									codcur_al='$codcur' AND fecret_al='2000-00-00' 
					ORDER BY apell_al, apmat_al, nomb_al"; 

		$resalu=mysql_db_query($base,$sqlalu); 
		while ($ralu=mysql_fetch_array($resalu)) {
				$codalu=$ralu["iden_al"]; $rut=$ralu["rut_al"];
				$rut1=substr($rut,0,strpos($rut, "-")); 
				$rut2=substr($rut,strpos($rut, "-")+1,strlen($rut));
		  		$cadena='5'.$t.$rbd.$t.$drbd.$t.$cte.$t.$cnc.$t.$cle.$t.$ano.$t.$rut1.$t.$rut2.$t;
//****************************************************************************************************************	 
		 $retiro=substr($ralu["fecret_al"],8,2); $ina=$ralu["inasis_al"]; $atr=$ralu["atraso_al"]; $salfo=1;
         $lsql="SELECT * FROM libro where codcurl='$codcur' AND codalul='$codalu' ORDER BY  nrosubl";
       	 $resl=mysql_db_query($base,$lsql); $gcor=$gprm=$sprm=$porsub=$prha=$rpm=$nt=$prf=$cor=0.0; $capo=$paco=0;$capto=$rojo=$critica=$pot=0;
		 								    $gcor2=$gprm2=$sprm2=$porsub2=$prha2=$rpm2=$n2t=$prf2=$cor2=0.0; $acug=$ccg=$capo2=$paco2=0;$capto2=0;
		 while ($rpr=mysql_fetch_array($resl)) {
		if ($rpr["codsubsl"]==13 && substr($rpr["codcurl"],0,3)==110) {
		}else {
		 if ($retiro==0) {
						 $nots=$corr1=$ntprom1=$corr2=$ntprom2=$corr3=$ntprom3=$aprm=$acor0;
						 $prf1=$prf2=$prf3=$nt1=$nt2=$nt3=$fin=0;
			 ++$capto;
		     ++$paco;$nots=$corr=0; $ntprom=0;
			 $prss=$rpr["porsubl"];
			 $sint=$rpr["prusintl"];
			 $pran=$rpr["pran"];
			 $subsemel=$rpr["subsemel"];
			 $cdtt=$rpr["subsemel"];

			 $cor=$nt=$prf=0;
   			 $cdss=$rpr["codsubsl"];
	 		 $ssql = "SELECT * FROM subscur WHERE codte_sc='$cte' AND nrocu_sc='$cnc' AND letcu_sc='$cle' AND
                                          codss_sc='$cdss'"; 
			 $sres=mysql_db_query($base,$ssql);
			 $rows=mysql_fetch_array($sres);
			 $numcon=$rows["numcon_sc"];
			 $infpro=$rows["infpro_sc"];
			 $gendif=$rows["gendif_sc"];
			 
		 	 $sqexi="SELECT * FROM exime WHERE aluexi='$codalu' AND asiexi='$cdss'";
  			 $resexi=mysql_db_query($base,$sqexi);
			 $rexi=mysql_fetch_array($resexi);
			 if ($rexi){ $habil=1;
			 } else { $habil=0; }
			 if ($sint>0) {
				 $examsql="SELECT * FROM examen where cur='$codcur' AND alu='$codalu' AND asi='$cdtt' ";
				 $resexam=mysql_db_query($base,$examsql); 
				 $rexam=mysql_fetch_array($resexam);
				 $porexa=$sint; //echo $codcur.'-'.$codalu.'-'.$cdtt;
			 }	
			 if ($habil==1) {
				 ++$salfo; $nt=$prf=0;
			 } else {
				for ($ica=1;$ica<11;$ica++) {
					 $nota1=vernota($rpr,$ica,1,$numcon);
					 if ($nota1>0) { $ntprom1+=$nota1; ++$corr1;}

					 $nota2=vernota($rpr,$ica,2,$numcon);
					 if ($nota2>0) { $ntprom2+=$nota2; ++$corr2;}
	
					 $nota3=vernota($rpr,$ica,3,$numcon);
					 if ($nota3>0) { $ntprom3+=$nota3; ++$corr3;}
	
				}
///////////////////////////////////////////////////				
				if ($sint>0) {
					 $notexa=vernota($rpr,11,3,$numcon); $notexa=sprintf("%1.1f", $notexa);
				}
 
				if ($corr1>0) { 
					$nt1=sprintf("%1.1f", round($ntprom1/$corr1,1));
				} else $nt1=0;
				if ($corr2>0) { 
					$nt2=sprintf("%1.1f", round($ntprom2/$corr2,1));
				} else $nt2=0;
				if ($corr3>0) { 
					$nt3=sprintf("%1.1f", round($ntprom3/$corr3,1));
				} else $nt3=0;
				if ($prss==100) { 
					if ($nt1>0)  $prf1=$nt1;
					if ($nt2>0)  $prf2=$nt2; 
					if ($nt3>0)  $prf3=$nt3; 
						
					if ($prf1>0) {
					    if ($infpro==1) { $gprm1+=$prf1; ++$gcor1;	  }
							$aprm+=$prf1; ++$acor;	
					} 
					if ($prf2>0) {
					    if ($infpro==1) { $gprm2+=$prf2; ++$gcor2;	  }
						$aprm+=$prf2; ++$acor;	
					} 
					if ($prf3>0) {
					    if ($infpro==1) { $gprm3+=$prf3; ++$gcor3;	  }
						$aprm+=$prf3; ++$acor;	
					} 
					if ($acor>0) {
					    $anu=round ($aprm/$acor,1);	$anu=sprintf("%1.1f", $anu);
						$pran=$anu;
						if ($anu>0) {
							$ganu+=$anu; ++$gcan;
						}
					} 
					$aprm=$acor=0;					    						
						//echo '<td align="center" class="Es2">';
					if ($sint>0) {
							/*if ($rexam) echo 'Exim.';
							else echo $notexa;*/
						$porexa=0;
					} 
		//			echo '<td width="12%" align="center" class="Es2">';
					if ($sint>0 && !$rexam) {
						$pro1=round(((($anu*(100-$sint))/100)),2);						
						$pro2=round((($notexa*$sint)/100),2);						
						$fin=sprintf("%1.1f",round(($pro1+$pro2),1));
					} else  $fin=$anu;
		//			echo '<td width="23%" class="Es2">';
						
					if ($cdss==13 || $cdss==2673) {
						$re1=$prf1;
						$re2=$prf2;
						$re3=$prf3;
						$rea=$anu;
					}
					
				} else {
							$aprom1+=$ntprom1; $acorr1+=$corr1;
							$aprom2+=$ntprom2; $acorr2+=$corr2;
							$aprom3+=$ntprom3; $acorr3+=$corr3;
							$porsub +=$prss; 
							$prha+=$pps;
		   					if ($porsub> 95) {
								$porsub=0;							
							//	$sbs_a=$rpr["subsemel"];
		  	     			//	$sbs_sql="SELECT * FROM subsectores where codsubs='$sbs_a'";
          	 				//	$ressbs=mysql_db_query($base,$sbs_sql);$rsbs=mysql_fetch_array($ressbs);
							//	echo '<tr><td class="Es2">';echo '&nbsp;&nbsp;&nbsp;&nbsp;SECTOR - ';
							//	echo $rsbs["nomsubs"];
								 ++$capto;

								//echo '<td align="center" class="Es2" >';		
								if ($acorr1>0) {
									$prf1=round($aprom1/$acorr1,1);
								    $prf1=sprintf("%1.1f",$prf1); //echo $aprom1.' - '.$acorr1; 
								} 
								//echo '<td align="center" class="Es2" >';		
								if ($acorr2>0) {
									$prf2=round($aprom2/$acorr2,1);
								    $prf2=sprintf("%1.1f",$prf2); //echo $aprom2.' - '.$acorr2; 
								} 
								//echo '<td align="center" class="Es2" >';		
								if ($acorr3>0) {
									$prf3=round($aprom3/$acorr3,1);
								    $prf3=sprintf("%1.1f",$prf3); //echo $aprom3.' - '.$acorr3; 
								}
								$aprom1=$acorr1=$aprom2=$acorr2=$aprom3=$acorr3=$porsub=$prha=0;
								if ($prf1>0) {
								    if ($infpro==1) { $gprm1+=$prf1; ++$gcor1;	  }
									$aprm+=$prf1; ++$acor;	
								} 
								if ($prf2>0) {
								    if ($infpro==1) { $gprm2+=$prf2; ++$gcor2;	  }
									$aprm+=$prf2; ++$acor;	
								} 
								if ($prf3>0) {
								    if ($infpro==1) { $gprm3+=$prf3; ++$gcor3;	  }
									$aprm+=$prf3; ++$acor;	
								} 
								$nt1=$nt2=$nt3=$prf1=$prf2=$prf3=0;
								//echo '<td align="center" class="Es2">';
								if ($acor>0) {
									//echo '---'.$aprm.'-'.$acor.'---';

								    $anu=round ($aprm/$acor,1);	$anu=sprintf("%1.1f", $anu);
									//echo '***'.$anu.'***';
									if ($anu>0) {
										$ganu+=$anu; ++$gcan;
									}
								} 
								$aprm=$acor=0;					    						
								//echo '<td align="center" class="Es2">';
					//			echo '<td align="center" class="Es2">';
								if ($porexa>0 && !$rexam) {
									$pro1=round(((($anu*(100-$porexa))/100)),2);						
									$pro2=round((($notexa*$porexa)/100),2);	
									//echo $pro1.'-'.$pro2.'-';					
									$fin=sprintf("%1.1f",round(($pro1+$pro2),1)); $porexa=0;
									//echo '---'.$pro1.'-'.$pro2.'---';

								} else  $fin=sprintf("%1.1f", $anu);
					//			echo '<td width="40%" class="Es2">';
								
								if ($fin) {
									$gfin+=$fin; ++$cfin;
									
								}
								$porexa=0;
								
							} 
				}
//******************************************************
 			// echo '<td class="acta7b"><div align="center" >';
		 		if ($fin) { //echo $prf.'-'.$prf2;
					$pgen=$fin;
							//elseif (substr($pgen,2,1)==9) { $pgen+=0.1; } 
					$pgen=sprintf("%1.1f",$pgen); 
					if ($pgen<4) { ++$rojo; 
						if ($cdss==14 || $cdss==15 || $cdss==27) ++$critica;
					}			
							$acug+=$pgen; $ccg+=1;
			   } 
			     
//////////////////////////////////////////////////
			 }
		 } 
		 }
		 }
		 if ($ccg>0) {
			$ppgg=sprintf("%1.1f", round($acug/$ccg,1));
		 }	 else  $ppgg='';
		 $rep=0;
		 if ($cte==110) {
		    if ($rojo==1 && $ppgg<4.5) $rep=1;
			elseif ($rojo==2 && $ppgg<5) $rep=1;
				elseif ($rojo>2) $rep=1;
		 } elseif ($cte==310 || $cte==410) {
		 		   if ($cnc<3) {
					    if ($rojo==1 && $ppgg<4.5) $rep=1;
						elseif ($rojo==2 && $ppgg<5) $rep=1;
							elseif ($rojo>2) $rep=1;				   
				   } else {
				   		    if ($rojo==1 && $ppgg<4.5) $rep=1;
							elseif ($rojo==2 && $critica==0 && $ppgg<5) $rep=1;
								 elseif ($rojo==2 && $critica==1 && $ppgg<5.5) $rep=1;
									 elseif ($rojo==2 && $critica==2 && $ppgg<5.5) $rep=1;								 	
										elseif ($rojo>2) $rep=1;
				   }				 
		 		}
		$rep2=0;				
         $asisql="SELECT * FROM inasistencia where aluina='$codalu'
     		       ORDER BY  fecina";
       	 $resasi=mysql_db_query($base,$asisql);  $ina1=$ina2=$ina3=$atras1=$atras2=0;		 
		 while ($rasi=mysql_fetch_array($resasi)) {
			 if ($rasi["fecina"]>=$fini1 && $rasi["fecina"]<=$finf1) ++$ina1;
			 if ($rasi["fecina"]>=$fini2 && $rasi["fecina"]<=$finf2) ++$ina2;
			 if ($rasi["fecina"]>=$fini3 && $rasi["fecina"]<=$finf3) ++$ina3;
		 }	
		 $uni=$trb1+$trb2+$trb3;
		 if ($uni)
		 	$porasg=sprintf("%3.0f",((($trb1+$trb2+$trb3)-($ina1+$ina2+$ina3))*100)/($trb1+$trb2+$trb3));
		else $porasg='ERR';
	
		 if ($retiro!=0) {$promo='Y'; $porasg=0;
		 	if ($sex=="M") --$m4m; else --$m4f;
			if (substr($row["fecret_al"],5,2)>4) { if ($sex=="M") ++$m3m; else ++$m3f; }		           
		 } elseif ($rep==1 || $rep2==1) { $promo="R";
		 					if ($sex=="M" && $rep==1 || $rep2==1) ++$m8m; else ++$m8f;
		  	  		 		if ($rep2==0 && $rep==1) { if ($sex=="M") ++$m7m; else ++$m7f;	} 
							else{ if ($sex=="M") ++$m6m; else ++$m6f;	}
			   		      } else { $promo='P';if ($sex=="M") ++$m5m; else ++$m5f;   }



		 if ($retiro!=0) $obs=cambia_normal($ralu["fecret_al"]);
   		 else $obs='';
		 if (strpos($rut, "-"))
		 echo $cadena.$ppgg.$t.$porasg.$t.$obs.$t.$promo.$t.'1'."\r\n";
		 
		 
		$sqp= "UPDATE alumnos SET promo_al='$promo' WHERE iden_al='$codalu'";
		$respe = mysql_query($sqp);

			  

//****************************************************************************************************************	
		}  //2
}
?>
