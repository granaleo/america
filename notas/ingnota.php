<?php
include('inicioses.php');
?><head>
<LINK href="estilo.css" rel=stylesheet >
<script> 
function compruebanro(nume){ 
   if (document.prueba.nrocon.value==1) {
	   nrovalido="1" 
	   if (nume == "" ) {    nrovalido=""  
	   } else { if (isNaN(nume) || nume  > 7.0) {  nrovalido=""  }
	   } 
	   return (nrovalido)
	} else {
			 nrovalido="";	
			 if (nume == "" ) {     nrovalido="1" 
			 } else {
				 switch (nume) {
				  case "I": nrovalido="1"; break;
				  case "S": nrovalido="1"; break;
				  case "B": nrovalido="1"; break;
			  	  case "MB": nrovalido="1"; break;
			 	 }
			}
	   		return (nrovalido)
	
	}
} 
function vernota1(){
   nrovalido=compruebanro(document.prueba.gota1.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1) {   alert ("La nota debe ser entre 0.0 y 7.0"); 
		 } else {alert ("La nota debe ser 'I', 'S', 'B' o 'MB'"); }
         document.prueba.gota1.select() 
         document.prueba.gota1.focus()    
   } 
}
function vernota2(){
   nrovalido=compruebanro(document.prueba.gota2.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota2.select() 
         document.prueba.gota2.focus()    
   } 
}
function vernota3(){
   nrovalido=compruebanro(document.prueba.gota3.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota3.select() 
         document.prueba.gota3.focus()    
   } 
}
function vernota4(){
   nrovalido=compruebanro(document.prueba.gota4.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota4.select() 
         document.prueba.gota4.focus()    
   } 
}
function vernota5(){
   nrovalido=compruebanro(document.prueba.gota5.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota5.select() 
         document.prueba.gota5.focus()    
   } 
}
function vernota6(){
   nrovalido=compruebanro(document.prueba.gota6.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota6.select() 
         document.prueba.gota6.focus()    
   } 
}
function vernota7(){
   nrovalido=compruebanro(document.prueba.gota7.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota7.select() 
         document.prueba.gota7.focus()    
   } 
}
function vernota8(){
   nrovalido=compruebanro(document.prueba.gota8.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota8.select() 
         document.prueba.gota8.focus()    
   } 
}
function vernota9(){
   nrovalido=compruebanro(document.prueba.gota9.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota9.select() 
         document.prueba.gota9.focus()    
   } 
}
function vernota10(){
   nrovalido=compruebanro(document.prueba.gota10.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota10.select() 
         document.prueba.gota10.focus()    
   } 
}
function vernota11(){
   nrovalido=compruebanro(document.prueba.gota11.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota11.select() 
         document.prueba.gota11.focus()    
   } 
}
function vernota12(){
   nrovalido=compruebanro(document.prueba.gota12.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota12.select() 
         document.prueba.gota12.focus()    
   } 
}
function vernota13(){
   nrovalido=compruebanro(document.prueba.gota13.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota13.select() 
         document.prueba.gota13.focus()    
   } 
}
function vernota14(){
   nrovalido=compruebanro(document.prueba.gota14.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota14.select() 
         document.prueba.gota14.focus()    
   } 
}
function vernota15(){
   nrovalido=compruebanro(document.prueba.gota15.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota15.select() 
         document.prueba.gota15.focus()    
   } 
}
function vernota16(){
   nrovalido=compruebanro(document.prueba.gota16.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota16.select() 
         document.prueba.gota16.focus()    
   } 
}
function vernota17(){
   nrovalido=compruebanro(document.prueba.gota17.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota17.select() 
         document.prueba.gota17.focus()    
   } 
}
function vernota18(){
   nrovalido=compruebanro(document.prueba.gota18.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota18.select() 
         document.prueba.gota18.focus()    
   } 
}
function vernota19(){
   nrovalido=compruebanro(document.prueba.gota19.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota19.select() 
         document.prueba.gota19.focus()    
   } 
}
function vernota20(){
   nrovalido=compruebanro(document.prueba.gota20.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota20.select() 
         document.prueba.gota20.focus()    
   } 
}
function vernota21(){
   nrovalido=compruebanro(document.prueba.gota21.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota21.select() 
         document.prueba.gota21.focus()    
   } 
}
function vernota22(){
   nrovalido=compruebanro(document.prueba.gota22.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota22.select() 
         document.prueba.gota22.focus()    
   } 
}
function vernota23(){
   nrovalido=compruebanro(document.prueba.gota23.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota23.select() 
         document.prueba.gota23.focus()    
   } 
}
function vernota24(){
   nrovalido=compruebanro(document.prueba.gota24.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota24.select() 
         document.prueba.gota24.focus()    
   } 
}
function vernota25(){
   nrovalido=compruebanro(document.prueba.gota25.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota25.select() 
         document.prueba.gota25.focus()    
   } 
}
function vernota26(){
   nrovalido=compruebanro(document.prueba.gota26.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota26.select() 
         document.prueba.gota26.focus()    
   } 
}
function vernota27(){
   nrovalido=compruebanro(document.prueba.gota27.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota27.select() 
         document.prueba.gota27.focus()    
   } 
}
function vernota28(){
   nrovalido=compruebanro(document.prueba.gota28.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota28.select() 
         document.prueba.gota28.focus()    
   } 
}
function vernota29(){
   nrovalido=compruebanro(document.prueba.gota29.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota29.select() 
         document.prueba.gota29.focus()    
   } 
}
function vernota30(){
   nrovalido=compruebanro(document.prueba.gota30.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota30.select() 
         document.prueba.gota30.focus()    
   } 
}
function vernota31(){
   nrovalido=compruebanro(document.prueba.gota31.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota31.select() 
         document.prueba.gota31.focus()    
   } 
}
function vernota32(){
   nrovalido=compruebanro(document.prueba.gota32.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota32.select() 
         document.prueba.gota32.focus()    
   } 
}
function vernota33(){
   nrovalido=compruebanro(document.prueba.gota33.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota33.select() 
         document.prueba.gota33.focus()    
   } 
}
function vernota34(){
   nrovalido=compruebanro(document.prueba.gota34.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota34.select() 
         document.prueba.gota34.focus()    
   } 
}
function vernota35(){
   nrovalido=compruebanro(document.prueba.gota35.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota35.select() 
         document.prueba.gota35.focus()    
   } 
}
function vernota36(){
   nrovalido=compruebanro(document.prueba.gota36.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota36.select() 
         document.prueba.gota36.focus()    
   } 
}
function vernota37(){
   nrovalido=compruebanro(document.prueba.gota37.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota37.select() 
         document.prueba.gota37.focus()    
   } 
}
function vernota38(){
   nrovalido=compruebanro(document.prueba.gota38.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota38.select() 
         document.prueba.gota38.focus()    
   } 
}
function vernota39(){
   nrovalido=compruebanro(document.prueba.gota39.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota39.select() 
         document.prueba.gota39.focus()    
   } 
}
function vernota40(){
   nrovalido=compruebanro(document.prueba.gota40.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota40.select() 
         document.prueba.gota40.focus()    
   } 
}
function vernota41(){
   nrovalido=compruebanro(document.prueba.gota41.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota41.select() 
         document.prueba.gota41.focus()    
   } 
}
function vernota42(){
   nrovalido=compruebanro(document.prueba.gota42.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota42.select() 
         document.prueba.gota42.focus()    
   } 
}
function vernota43(){
   nrovalido=compruebanro(document.prueba.gota43.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota43.select() 
         document.prueba.gota43.focus()    
   } 
}
function vernota44(){
   nrovalido=compruebanro(document.prueba.gota44.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota44.select() 
         document.prueba.gota44.focus()    
   } 
}
function vernota45(){
   nrovalido=compruebanro(document.prueba.gota45.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota45.select() 
         document.prueba.gota45.focus()    
   } 
}
function vernota46(){
   nrovalido=compruebanro(document.prueba.gota46.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota46.select() 
         document.prueba.gota46.focus()    
   } 
}
function vernota47(){
   nrovalido=compruebanro(document.prueba.gota47.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota47.select() 
         document.prueba.gota47.focus()    
   } 
}
function vernota48(){
   nrovalido=compruebanro(document.prueba.gota48.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota48.select() 
         document.prueba.gota48.focus()    
   } 
}
function vernota49(){
   nrovalido=compruebanro(document.prueba.gota49.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota49.select() 
         document.prueba.gota49.focus()    
   } 
}
function vernota50(){
   nrovalido=compruebanro(document.prueba.gota50.value)
   if (!nrovalido){ 
         if (document.prueba.nrocon.value==1)    alert ("La nota debe ser entre 0.0 y 7.0") 
		 else alert ("La nota debe ser 'I', 'S', 'B' o 'MB'") 
         document.prueba.gota50.select() 
         document.prueba.gota50.focus()    
   } 
}

function fechacom(fecha){ 
   nrovalido="1" 
   if (fecha == "" ) 
      nrovalido="" 
   else{ 
        dia =" "
		for (i=0; i<2; i++) {
          uno = fecha.charAt(i) 
          if (isNaN(uno)){ 
		     nrovalido=""
			 break;
		  }
  		  dia+=uno
		}
		++i	
		if (dia<1 || dia> 31) nrovalido="" 
		mes=" "
		for (i=3; i<5; i++) {
          uno = fecha.charAt(i) 
          if (isNaN(uno)){ 
		     nrovalido=""
			 break;
		  }
 		  mes+=uno
		}	
		++i	
		if (mes<1 || mes>12) nrovalido="" 
		ano=" "
		for (i=6; i<10; i++) {
          uno = fecha.charAt(i) 
          if (isNaN(uno)){ 
		     nrovalido=""
			 break;
		  }
		  ano+=uno
		}	
		if (ano<2005 || ano> 2010) nrovalido="" 
		
   } 
   return (nrovalido)
} 

function verfecha(){
   nrovalido=fechacom(document.prueba.fecpru.value)
   if (!nrovalido){ 
         alert ("La fecha es de formato dd/mm/aaaa") 
         document.prueba.fecpru.select() 
         document.prueba.fecpru.focus()    
   } 
   return (nrovalido)
}
function verbox(){
   var uno=document.prueba.box2.checked
   if (uno)   document.prueba.campo.value = 1
   else       document.prueba.campo.value = 0
}
function verenvio(){
   var uno=document.prueba.email.checked
   if (uno)   document.prueba.envio.value = 1
   else       document.prueba.envio.value = 0
}

function grabar(){
   verbox()
   vali=verfecha()
   if (vali==1)   document.prueba.submit() 
  
}

function volver(){
window.history.back()
}
</script> 

</head>

<?php
/* Multi read
/*SELECT * FROM marcelo, chile WHERE marcelo.id_marcelo = chile.id_persona*/
function concepto($not) {
 	$sal=$not;
	switch ($not) {
	  case 0: $sal=""; break;
	  case 3.5: $sal="I"; break;
	  case 4.5: $sal="S"; break;
	  case 5.5: $sal="B"; break;
	  case 6.5: $sal="MB"; break;
	}
	return $sal;
}

if (!$nro) {
   require ('ingnotasup.php');
   exit;
}
//* ----------*/
$a=0;
$q=$w=" ";
do {
   $q=substr($codi,$a,1);
   if ($q!="."){
      $w.=$q;
      ++$a;
   }
} while ($q!=".");
$codcur=$w;
$q=$w=" ";
++$a;
do {
   $q=substr($codi,$a,1);
   if ($q!="."){
      $w.=$q;
      ++$a;
   }
} while ($q!=".");
$codss=$w;
		
		
$codcur=trim($codcur); 
$codss=trim($codss); 
    $a=0;
	$q=$w=" ";
	do {
	   $q=substr($codcur,$a,1);
	   if ($q!="-"){
	      $w.=$q;
	      ++$a;
	   }
	} while ($q!="-");
	$tipoe=$w; $gion=substr($codcur,$a,1); ++$a;$nmb=substr($codcur,$a,1); ++$a;
	$ltr=substr($codcur,$a,1);


/*  --------------------------------------*/
include('sqlconect.php');include('fecha.php');

$ssql = "SELECT * FROM subscur WHERE codte_sc='$tipoe' AND nrocu_sc='$nmb' AND letcu_sc='$ltr' AND
                                          codss_sc='$codss'"; 
$sres=mysql_db_query($base,$ssql);
$rows=mysql_fetch_array($sres);
$numcon=$rows["numcon_sc"];

$sqlcurso = "SELECT * FROM cursos WHERE coden_c='".$tipoe."' AND nrocur_c='".$nmb."' and letcur_c='".$ltr."'"; 
$rscurso = mysql_query($sqlcurso,$conn); 
$resultcurso=mysql_db_query($base,$sqlcurso);
$rowcurso=mysql_fetch_array($resultcurso);
$nomcur=$rowcurso["nom_c"];

$sqlss = "SELECT * FROM subsectores WHERE codsubs='$codss'"; 
$ress=mysql_db_query($base,$sqlss);
$rowss=mysql_fetch_array($ress);
$nomasi=$rowss["nomsubs"];

$sqlprueba = "SELECT * FROM prueba WHERE codcurp='$codcur' AND codsubsp='$codss'"; 
$restprueba = mysql_query($sqlprueba,$conn); 
$respru=mysql_db_query($base,$sqlprueba);
$rowpru=mysql_fetch_array($respru);
$codpro=$rowpru["codprop"];
$cierre=0;
/*print $semestre;
print $nro; */


switch ($semestre) {
  case 1:   switch ($nro) {
               case 1: $fecpru=cambia_normal($rowpru["fecp1"]); if ($rowpru["ind1"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des11"];
                       break 2;
               case 2: $fecpru=cambia_normal($rowpru["fecp2"]); if ($rowpru["ind2"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des12"];
                       break 2;
               case 3: $fecpru=cambia_normal($rowpru["fecp3"]); if ($rowpru["ind3"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des13"];
                       break 2;    
               case 4: $fecpru=cambia_normal($rowpru["fecp4"]); if ($rowpru["ind4"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des14"];
                       break 2;
               case 5: $fecpru=cambia_normal($rowpru["fecp5"]); if ($rowpru["ind5"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des15"];
                       break 2;
               case 6: $fecpru=cambia_normal($rowpru["fecp6"]); if ($rowpru["ind6"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des16"];
                       break 2;
               case 7: $fecpru=cambia_normal($rowpru["fecp7"]); if ($rowpru["ind7"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des17"];
                       break 2;    
               case 8: $fecpru=cambia_normal($rowpru["fecp8"]); if ($rowpru["ind8"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des18"];
                       break 2;
               case 9: $fecpru=cambia_normal($rowpru["fecp9"]); if ($rowpru["ind9"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des19"];
                       break 2;  
               case 10: $fecpru=cambia_normal($rowpru["fecp0"]); if ($rowpru["ind0"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des10"];
                        break 2;
			}
  case 2:   switch ($nro) {
               case 1: $fecpru=cambia_normal($rowpru["fecp21"]); if ($rowpru["ind21"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des21"];
                       break 2;
               case 2: $fecpru=cambia_normal($rowpru["fecp22"]); if ($rowpru["ind22"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des22"];
                       break 2;
               case 3: $fecpru=cambia_normal($rowpru["fecp23"]); if ($rowpru["ind23"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des23"];
                       break 2;    
               case 4: $fecpru=cambia_normal($rowpru["fecp24"]); if ($rowpru["ind24"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des24"];
                       break 2;
               case 5: $fecpru=cambia_normal($rowpru["fecp25"]); if ($rowpru["ind25"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des25"];
                       break 2;
               case 6: $fecpru=cambia_normal($rowpru["fecp26"]); if ($rowpru["ind26"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des26"];
                       break 2;
               case 7: $fecpru=cambia_normal($rowpru["fecp27"]); if ($rowpru["ind27"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des27"];
                       break 2;    
               case 8: $fecpru=cambia_normal($rowpru["fecp28"]); if ($rowpru["ind28"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des28"];
                       break 2;
               case 9: $fecpru=cambia_normal($rowpru["fecp29"]); if ($rowpru["ind29"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des29"];
                       break 2;  
               case 10: $fecpru=cambia_normal($rowpru["fecp20"]); if ($rowpru["ind20"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des20"];
                        break 2;
			}
  case 3:   switch ($nro) {
               case 1: $fecpru=cambia_normal($rowpru["fecp31"]); if ($rowpru["ind31"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des31"];
                       break 2;
               case 2: $fecpru=cambia_normal($rowpru["fecp32"]); if ($rowpru["ind32"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des32"];
                       break 2;
               case 3: $fecpru=cambia_normal($rowpru["fecp33"]); if ($rowpru["ind33"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des33"];
                       break 2;    
               case 4: $fecpru=cambia_normal($rowpru["fecp34"]); if ($rowpru["ind34"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des34"];
                       break 2;
               case 5: $fecpru=cambia_normal($rowpru["fecp35"]); if ($rowpru["ind35"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des35"];
                       break 2;
               case 6: $fecpru=cambia_normal($rowpru["fecp36"]); if ($rowpru["ind36"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des36"];
                       break 2;
               case 7: $fecpru=cambia_normal($rowpru["fecp37"]); if ($rowpru["ind37"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des37"];
                       break 2;    
               case 8: $fecpru=cambia_normal($rowpru["fecp38"]); if ($rowpru["ind38"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des38"];
                       break 2;
               case 9: $fecpru=cambia_normal($rowpru["fecp39"]); if ($rowpru["ind39"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des39"];
                       break 2;  
               case 10: $fecpru=cambia_normal($rowpru["fecp30"]); if ($rowpru["ind30"]) $cierre=1; else $cierre=0; 
					   $desc=$rowpru["des30"];
                        break 2;
			}


 
 }

$sqlpro = "SELECT * FROM profesor WHERE cod_pr='$codpro'"; 
$restpro = mysql_query($sqlpro,$conn); 
$respro=mysql_db_query($base,$sqlpro);
$rowpro=mysql_fetch_array($respro);
$nompro=$rowpro["appat_pr"].' '.$rowpro["apmat_pr"].', '.$rowpro["nom_pr"];
$campo=0;
$email=0;
$cacho=1;
?>



<form action="graprueba.php" method="post" name="prueba">
  <h2>&nbsp;&nbsp; Edici&oacute;n de Notas x Supervisor</h2>
  <table width="100%" border="0" align="center">
    <tr> 
      <td><div align="right"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">Curso 
          : </font></div></td>
      <td> <div align="left"> <strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          <?php echo $nomcur ?> 
          <input type="hidden" name="codcur" value="<?php echo $codcur ?>">
          <input type="hidden" name="tipoe" value="<?php echo $tipoe ?>">
          <input type="hidden" name="nmb" value="<?php echo $nmb ?>">
          <input type="hidden" name="ltr" value="<?php echo $ltr ?>">

          </font></strong></div></td>
      <td width="7%"><div align="right"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">Profesor 
          :</font></div></td>
      <td colspan="2"><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&lt;<?php echo $codpro ?>&gt; 
        <?php echo $nompro ?> 
        <input type="hidden" name="nompro" value="<?php echo $nompro ?>">
        </font></strong></td>
    </tr>
    <tr> 
      <td height="21"><div align="right"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">Asignatura 
          :</font></div>
        <div align="right"></div></td>
      <td height="21"><strong><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><font color="#000066" size="2"> 
        <?php echo $nomasi ?> 
        <input type="hidden" name="codss" value="<?php echo $codss ?>">
        </font></font></strong></td>
      <td height="21"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nota 
        n&uacute;mero :<strong> &nbsp;<?php echo $nro ?> 
        <input type="hidden" name="nro" value="<?php echo $nro ?>">
        </strong></font></td>
    </tr>
    <tr> 
      <td height="21"> <div align="right"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">Fecha 
          :</font></div>
        <div align="right"></div></td>
      <td><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="fecpru" type="text" id="fecpru3" onBlur="verfecha()" onClick="verfecha()" value="<?php echo $fecpru ?>" size="10" maxlength="10">
        </font></strong></td>
      <td><div align="right"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">Cerrar 
          nota: </font></div></td>
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="box2" type="checkbox" readonly class="radio" id="box2" onClick="verbox()" value="1" <?php if (!(strcmp($cierre,1))) {echo "checked";} ?>>
        &nbsp; 
        <input type="hidden" name="campo" value="<?php echo $campo ?>">
        &nbsp; </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">Trimestre 
          :</font></div></td>
      <td><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php switch($semestre) { 
        case 1: print ("1er Semestre"); break;
        case 2: print ("2do Semestre");break;
        case 3: print ("3er Semestre");break;
	   }
	   ?>
        </font></strong></td>
      <td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">Descripci&oacute;n:</font></td>
      <td colspan="2"><input name="desc" type="text" id="desc" value="<?php echo $desc ?>" size="50" maxlength="70" />
        <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input type="hidden" name="nrocon" value="<?php echo $numcon ?>">
      </font></td>
    </tr>
    <tr> 
      <td colspan="3"><div align="center"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Lista 
          &nbsp;&nbsp;&nbsp; Nombres de los Alumnos</strong></font><strong></strong></strong></div></td>
      <td width="17%"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
        </font><font size="2"><strong><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input type="hidden" name="cierre" value="<?php echo $cierre ?>">
        </font></font></td>
      <td width="28%"><div align="right"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>NOTA&nbsp;</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</font></div></td>
      <td>&nbsp;</td>
    </tr>
    <tr> 
      <td colspan="6"> <div align="center"> 
          <?
//Conexion con la base
$sSQL="SELECT * FROM libro WHERE codcurl='$codcur' AND codsubsl='$codss' ORDER BY codcurl, codsubsl, nrolis";
$result=mysql_db_query($base,$sSQL);
/*echo '<td>';*/
echo '<table width="82%" border="1" align="center">';
$i=1;
while ($row=mysql_fetch_array($result)) {
    $codalu=$row["codalul"];
    $habil =0;
	$sqalu="SELECT * FROM alumnos WHERE iden_al='$codalu'";
    $resalu=mysql_db_query($base,$sqalu);
	$ralu=mysql_fetch_array($resalu);
	if (substr($ralu["fecret_al"],5,2)==0) {$habil=0; $res="";} 
	else {$habil=2; $res="RET";}
	
	$sqexi="SELECT * FROM exime WHERE aluexi='$codalu' AND asiexi='$codss'";
    $resexi=mysql_db_query($base,$sqexi);
	$rexi=mysql_fetch_array($resexi);
	if ($habil==0) {
		if ($rexi){ $habil=3;$res="EXI";
		} else { $habil=0; }
	}

    echo '<tr>';
    echo '<td>';
    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif"><div align="center">';
    echo $row["nrolis"];
	echo '</td>';
    echo '<td width="100%"> <div align="center">';
    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif">';
	
    print $row["nomalul"];
    echo '</td>';
    echo '<td width="100%"> <div align="center">';
    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif">';

	switch ($semestre) {
	    case 1:    switch ($nro) {
                      case 1: if($numcon == 1) $nota=$row["nota1"]; else $nota=concepto($row["nota1"]);  break 2;			
                      case 2: if($numcon == 1) $nota=$row["nota2"]; else $nota=concepto($row["nota2"]);  break 2;
                      case 3: if($numcon == 1) $nota=$row["nota3"]; else $nota=concepto($row["nota3"]);  break 2;
                      case 4: if($numcon == 1) $nota=$row["nota4"]; else $nota=concepto($row["nota4"]);  break 2;
                      case 5: if($numcon == 1) $nota=$row["nota5"]; else $nota=concepto($row["nota5"]);  break 2;
                      case 6: if($numcon == 1) $nota=$row["nota6"]; else $nota=concepto($row["nota6"]);  break 2;
                      case 7: if($numcon == 1) $nota=$row["nota7"]; else $nota=concepto($row["nota7"]);  break 2;
                      case 8: if($numcon == 1) $nota=$row["nota8"]; else $nota=concepto($row["nota8"]);  break 2;
                      case 9: if($numcon == 1) $nota=$row["nota9"]; else $nota=concepto($row["nota9"]);  break 2;
                     case 10: if($numcon == 1) $nota=$row["nota0"]; else $nota=concepto($row["nota0"]);  break 2; 
                  }
	    case 2:    switch ($nro) {
                      case 1: if($numcon == 1) $nota=$row["nota21"]; else $nota=concepto($row["nota21"]); break 2;			
                      case 2: if($numcon == 1) $nota=$row["nota22"]; else $nota=concepto($row["nota22"]); break 2;
                      case 3: if($numcon == 1) $nota=$row["nota23"]; else $nota=concepto($row["nota23"]); break 2;
                      case 4: if($numcon == 1) $nota=$row["nota24"]; else $nota=concepto($row["nota24"]); break 2;
                      case 5: if($numcon == 1) $nota=$row["nota25"]; else $nota=concepto($row["nota25"]); break 2;
                      case 6: if($numcon == 1) $nota=$row["nota26"]; else $nota=concepto($row["nota26"]); break 2;
                      case 7: if($numcon == 1) $nota=$row["nota27"]; else $nota=concepto($row["nota27"]); break 2;
                      case 8: if($numcon == 1) $nota=$row["nota28"]; else $nota=concepto($row["nota28"]); break 2;
                      case 9: if($numcon == 1) $nota=$row["nota29"]; else $nota=concepto($row["nota29"]); break 2;
                     case 10: if($numcon == 1) $nota=$row["nota20"]; else $nota=concepto($row["nota30"]); break 2; 
                  }
	    case 3:    switch ($nro) {
                      case 1: if($numcon == 1) $nota=$row["nota31"]; else $nota=concepto($row["nota31"]); break 2;			
                      case 2: if($numcon == 1) $nota=$row["nota32"]; else $nota=concepto($row["nota32"]); break 2;
                      case 3: if($numcon == 1) $nota=$row["nota33"]; else $nota=concepto($row["nota33"]); break 2;
                      case 4: if($numcon == 1) $nota=$row["nota34"]; else $nota=concepto($row["nota34"]); break 2;
                      case 5: if($numcon == 1) $nota=$row["nota35"]; else $nota=concepto($row["nota35"]); break 2;
                      case 6: if($numcon == 1) $nota=$row["nota36"]; else $nota=concepto($row["nota36"]); break 2;
                      case 7: if($numcon == 1) $nota=$row["nota37"]; else $nota=concepto($row["nota37"]); break 2;
                      case 8: if($numcon == 1) $nota=$row["nota38"]; else $nota=concepto($row["nota38"]); break 2;
                      case 9: if($numcon == 1) $nota=$row["nota39"]; else $nota=concepto($row["nota39"]); break 2;
                     case 10: if($numcon == 1) $nota=$row["nota30"]; else $nota=concepto($row["nota40"]); break 2; 
                  }
	}		  
	switch ($i) {
	case  1: echo '<input type=hidden name=codalu1 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota1 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota1()" >'; else { echo '<input type=hidden name=gota1 value="0">'.$res; } break;
	case  2: echo '<input type=hidden name=codalu2 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota2 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota2()" >'; else { echo '<input type=hidden name=gota2 value="0">'.$res; } break;
	case  3: echo '<input type=hidden name=codalu3 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota3 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota3()" >'; else { echo '<input type=hidden name=gota3 value="0">'.$res; } break;		
	case  4: echo '<input type=hidden name=codalu4 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota4 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota4()" >'; else { echo '<input type=hidden name=gota4 value="0">'.$res; } break;
	case  5: echo '<input type=hidden name=codalu5 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota5 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota5()" >'; else { echo '<input type=hidden name=gota5 value="0">'.$res; } break;	
	case  6: echo '<input type=hidden name=codalu6 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota6 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota6()" >'; else { echo '<input type=hidden name=gota6 value="0">'.$res; } break;	
	case  7: echo '<input type=hidden name=codalu7 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota7 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota7()" >'; else { echo '<input type=hidden name=gota7 value="0">'.$res; } break;	
	case  8: echo '<input type=hidden name=codalu8 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota8 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota8()" >'; else { echo '<input type=hidden name=gota8 value="0">'.$res; } break;	
	case  9: echo '<input type=hidden name=codalu9 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota9 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota9()" >'; else { echo '<input type=hidden name=gota9 value="0">'.$res; } break;	
	case 10: echo '<input type=hidden name=codalu10 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota10 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota10()" >'; else { echo '<input type=hidden name=gota10 value="0">'.$res; } break;	
	case 11: echo '<input type=hidden name=codalu11 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota11 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota11()" >'; else { echo '<input type=hidden name=gota11 value="0">'.$res; } break;	
	case 12: echo '<input type=hidden name=codalu12 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota12 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota12()" >'; else { echo '<input type=hidden name=gota12 value="0">'.$res; } break;	
    case 13: echo '<input type=hidden name=codalu13 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota13 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota13()" >'; else { echo '<input type=hidden name=gota13 value="0">'.$res; } break;
	case 14: echo '<input type=hidden name=codalu14 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota14 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota14()" >'; else { echo '<input type=hidden name=gota14 value="0">'.$res; } break;	
	case 15: echo '<input type=hidden name=codalu15 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota15 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota15()" >'; else { echo '<input type=hidden name=gota15 value="0">'.$res;  }break;	
	case 16: echo '<input type=hidden name=codalu16 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota16 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota16()" >'; else { echo '<input type=hidden name=gota16 value="0">'.$res; } break;	
	case 17: echo '<input type=hidden name=codalu17 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota17 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota17()" >'; else { echo '<input type=hidden name=gota17 value="0">'.$res; } break;	
	case 18: echo '<input type=hidden name=codalu18 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota18 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota18()" >'; else { echo '<input type=hidden name=gota18 value="0">'.$res; } break;	
	case 19: echo '<input type=hidden name=codalu19 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota19 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota19()" >'; else { echo '<input type=hidden name=gota19 value="0">'.$res; } break;	
	case 20: echo '<input type=hidden name=codalu20 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota20 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota20()" >'; else { echo '<input type=hidden name=gota20 value="0">'.$res; } break;	
	case 21: echo '<input type=hidden name=codalu21 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota21 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota21()" >'; else { echo '<input type=hidden name=gota21 value="0">'.$res; } break;	
	case 22: echo '<input type=hidden name=codalu22 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota22 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota22()" >'; else { echo '<input type=hidden name=gota22 value="0">'.$res; } break;	
	case 23: echo '<input type=hidden name=codalu23 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota23 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota23()" >'; else { echo '<input type=hidden name=gota23 value="0">'.$res; } break;	
	case 24: echo '<input type=hidden name=codalu24 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota24 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota24()" >'; else { echo '<input type=hidden name=gota24 value="0">'.$res; } break;	
	case 25: echo '<input type=hidden name=codalu25 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota25 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota25()" >'; else { echo '<input type=hidden name=gota25 value="0">'.$res; } break;	
	case 26: echo '<input type=hidden name=codalu26 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota26 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota26()" >'; else { echo '<input type=hidden name=gota26 value="0">'.$res; } break;	
	case 27: echo '<input type=hidden name=codalu27 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota27 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota27()" >'; else { echo '<input type=hidden name=gota27 value="0">'.$res; } break;	
	case 28: echo '<input type=hidden name=codalu28 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota28 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota28()" >'; else { echo '<input type=hidden name=gota28 value="0">'.$res; } break;	
	case 29: echo '<input type=hidden name=codalu29 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota29 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota29()" >'; else { echo '<input type=hidden name=gota29 value="0">'.$res; } break;	
	case 30: echo '<input type=hidden name=codalu30 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota30 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota30()" >'; else { echo '<input type=hidden name=gota30 value="0">'.$res; } break;	
	case 31: echo '<input type=hidden name=codalu31 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota31 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota31()" >'; else { echo '<input type=hidden name=gota31 value="0">'.$res; } break;	
	case 32: echo '<input type=hidden name=codalu32 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota32 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota32()" >'; else { echo '<input type=hidden name=gota32 value="0">'.$res; } break;	
	case 33: echo '<input type=hidden name=codalu33 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota33 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota33()" >'; else { echo '<input type=hidden name=gota33 value="0">'.$res; } break;	
	case 34: echo '<input type=hidden name=codalu34 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota34 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota34()" >'; else { echo '<input type=hidden name=gota34 value="0">'.$res; } break;	
	case 35: echo '<input type=hidden name=codalu35 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota35 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota35()" >'; else { echo '<input type=hidden name=gota35 value="0">'.$res; } break;	
	case 36: echo '<input type=hidden name=codalu36 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota36 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota36()" >'; else { echo '<input type=hidden name=gota36 value="0">'.$res; } break;	
	case 37: echo '<input type=hidden name=codalu37 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota37 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota37()" >'; else { echo '<input type=hidden name=gota37 value="0">'.$res; } break;	
	case 38: echo '<input type=hidden name=codalu38 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota38 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota38()" >'; else { echo '<input type=hidden name=gota38 value="0">'.$res; } break;	
	case 39: echo '<input type=hidden name=codalu39 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota39 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota39()" >'; else { echo '<input type=hidden name=gota39 value="0">'.$res; } break;	
	case 40: echo '<input type=hidden name=codalu40 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota40 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota40()" >'; else { echo '<input type=hidden name=gota40 value="0">'.$res; } break;	
	case 41: echo '<input type=hidden name=codalu41 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota41 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota41()" >'; else { echo '<input type=hidden name=gota41 value="0">'.$res; } break;	
	case 42: echo '<input type=hidden name=codalu42 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota42 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota42()" >'; else { echo '<input type=hidden name=gota42 value="0">'.$res; } break;	
	case 43: echo '<input type=hidden name=codalu43 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota43 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota43()" >'; else { echo '<input type=hidden name=gota43 value="0">'.$res; } break;	
	case 44: echo '<input type=hidden name=codalu44 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota44 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota44()" >'; else { echo '<input type=hidden name=gota44 value="0">'.$res; } break;	
	case 45: echo '<input type=hidden name=codalu45 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota45 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota45()" >'; else { echo '<input type=hidden name=gota45 value="0">'.$res; } break;	
	case 46: echo '<input type=hidden name=codalu46 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota46 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota46()" >'; else { echo '<input type=hidden name=gota46 value="0">'.$res; } break;	
	case 47: echo '<input type=hidden name=codalu47 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota47 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota47()" >'; else { echo '<input type=hidden name=gota47 value="0">'.$res; } break;	
	case 48: echo '<input type=hidden name=codalu48 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota48 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota48()" >'; else { echo '<input type=hidden name=gota48 value="0">'.$res; } break;	
	case 49: echo '<input type=hidden name=codalu49 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota49 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota49()" >'; else { echo '<input type=hidden name=gota49 value="0">'.$res; } break;	
	case 50: echo '<input type=hidden name=codalu50 value="'.$codalu.'">'; if ($habil==0) echo '<input name=gota50 value ="'.$nota.'" type=text size="4" maxlength="3" onBlur="vernota50()" >'; else { echo '<input type=hidden name=gota50 value="0">'.$res; } break;	

	}
   ++$i;
    echo '</div></td>';
    echo '</tr>';
} 

echo '</table>';

?>
        </div></td>
    </tr>
    <tr> 
      <td colspan="6"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font> 
      </td>
    </tr>
    <tr> 
      <td colspan="6"><input type="hidden" name="cacho" value="<?php echo $cacho ?>">
        <input type="hidden" name="i" value="<?php echo $i ?>"> 
        <div align="center"> 
          <input name="gra" type="button"  class="marquesina"  id="gra"  onClick="grabar()"  value="Grabar" size="12">
          &nbsp;&nbsp;&nbsp; 
          <input name="vol" type="button"  class="marquesina" id="vol3" onClick="volver()" value="  Volver" size="10">
        </div>
        <div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
          </font></div></td>
    </tr>
  </table>
</form>