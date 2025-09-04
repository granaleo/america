<?php
include('sqlconect.php'); include('fecha.php');
$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nom=$rowin["nomb1"];
$dir=$rowin["dire1"];
$cda=$rowin["cdad1"];
$semestre=$rowin["seme1"];
$sem1=$rowin["fecsem2"];
$sem2=$rowin["fecsem3"];
$cur=$cte.'-'.$cnc.$cle;
$sSQL="Select * From cursos Where coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle' ";
$result=mysql_db_query($base,$sSQL);
$rcur=mysql_fetch_array($result);
$ncur=$rcur["nom_c"];
$prj=$rcur["prjecu_c"];

$sSQL="Select * From profesor Where cod_pr='$prj' ";
$result=mysql_db_query($base,$sSQL);
$rcur=mysql_fetch_array($result);
$npj=$rcur["nom_pr"].', '.$rcur["appat_pr"].' '.$rcur["apmat_pr"];

$sSQL="Select * From parametro Where ano_cod='1' ";
$result=mysql_db_query($base,$sSQL);
$rcur=mysql_fetch_array($result);
$ano=$rcur["ano_par"];
switch ($semestre) {
	case 1:	$ht3='1º Trimestre '; $fini='2010/03/01'; $ffin=$sem1; break;
	case 2:	$ht3='2º Trimestre '; $fini=$sem1; $ffin=$sem2;break;
	case 3:	$ht3='3º Trimestre '; $fini=$sem2; $ffin='2010/12/31';break;
}
 
 
 
define('FPDF_FONTPATH','font/');
require('fpdf.php');

class PDF extends FPDF
{
var $B;
var $I;
var $U;
var $HREF;

function PDF($orientation='P',$unit='mm',$format='Letter')
{
    //Llama al constructor de la clase padre
    $this->FPDF($orientation,$unit,$format);
    //Iniciación de variables
    $this->B=0;
    $this->I=0;
    $this->U=0;
    $this->HREF='';
}

function WriteHTML($html)
{
    //Intérprete de HTML
    $html=str_replace("\n",' ',$html);
    $a=preg_split('/<(.*)>/U',$html,-1,PREG_SPLIT_DELIM_CAPTURE);
    foreach($a as $i=>$e)
    {
        if($i%2==0)
        {
            //Text
            if($this->HREF)
                $this->PutLink($this->HREF,$e);
            else
                $this->Write(5,$e);
        }
        else
        {
            //Etiqueta
            if($e{0}=='/')
                $this->CloseTag(strtoupper(substr($e,1)));
            else
            {
                //Extraer atributos
                $a2=explode(' ',$e);
                $tag=strtoupper(array_shift($a2));
                $attr=array();
                foreach($a2 as $v)
                    if(ereg('^([^=]*)=["\']?([^"\']*)["\']?$',$v,$a3))
                        $attr[strtoupper($a3[1])]=$a3[2];
                $this->OpenTag($tag,$attr);
            }
        }
    }
}

function OpenTag($tag,$attr)
{
    //Etiqueta de apertura
    if($tag=='B' or $tag=='I' or $tag=='U')
        $this->SetStyle($tag,true);
    if($tag=='A')
        $this->HREF=$attr['HREF'];
    if($tag=='BR')
        $this->Ln(5);
}

function CloseTag($tag)
{
    //Etiqueta de cierre
    if($tag=='B' or $tag=='I' or $tag=='U')
        $this->SetStyle($tag,false);
    if($tag=='A')
        $this->HREF='';
}

function SetStyle($tag,$enable)
{
    //Modificar estilo y escoger la fuente correspondiente
    $this->$tag+=($enable ? 1 : -1);
    $style='';
    foreach(array('B','I','U') as $s)
        if($this->$s>0)
            $style.=$s;
    $this->SetFont('',$style);
}

function PutLink($URL,$txt)
{
    //Escribir un hiper-enlace
    $this->SetTextColor(0,0,255);
    $this->SetStyle('U',true);
    $this->Write(5,$txt,$URL);
    $this->SetStyle('U',false);
    $this->SetTextColor(0);
}
function FancyTable($header,$data,$ini,$fin,$cda)
{
	$ld=array('Dom','Lun','Mar','Mie','Jue','Vie','Sab');
    //Colores, ancho de línea y fuente en negrita
	$this->SetLeftMargin(5);
	$this->SetFontSize(7);

    $this->SetFillColor(0,0,255);
    $this->SetTextColor(255);
    $this->SetDrawColor(0,0,160);
    $this->SetLineWidth(.2);
   // $this->SetFont('','B');
    //Cabecera
    $w=array(18,69,21,90,9);
	$this->Cell(-40);

    for($i=0;$i<count($header);$i++)
        $this->Cell($w[$i],5,$header[$i],1,0,'C',1);
    $this->Ln();
    //Restauración de colores y fuentes
    $this->SetFillColor(213,227,255);
    $this->SetTextColor(0);
    $this->SetFont('');
    //Datos
    $fill=0;
    for($i=1;$i<$cda+1;$i++)
    {
		$car=$fill;
		if ($data[6][$i]==1) {     $this->SetFillColor(133,133,133); $fill=1;
			
		} else { $this->SetFillColor(213,227,255);  }
		
		$ano=substr($data[1][$i],0,4);
		$mes=substr($data[1][$i],5,2);
		$dia=substr($data[1][$i],8,2);
		$vtm=mktime(09,09,09,$mes,$dia,$ano);
		$crr=date("w",$vtm);	
		$val=$ld[$crr].' '.$dia.'/'.$mes.'/'.$ano;
        $this->Cell($w[0],4,$val,'LR',0,'C',$fill);
        $this->Cell($w[1],4,$data[2][$i],'LR',0,'L',$fill);
        $this->Cell($w[2],4,$data[3][$i],'LR',0,'L',$fill);
        $this->Cell($w[3],4,$data[4][$i],'LR',0,'L',$fill); 
        $this->Cell($w[4],4,$data[5][$i],'LR',0,'L',$fill); 
        $this->Ln();
		$fill=$car;
        $fill=!$fill;
    }
    $this->Cell(array_sum($w),0,'','T');
}

}

$html=$nom.'<br>';
$html_1=$dir.'<br>'.$cda;
$html_2='<br><br><b>CALENDARIO DE PRUEBAS '.$ht3.' '.$ano.'</b> <BR>Curso :'.$ncur.'<br>Profesor Jefe : '.$npj.'<br><br>';
$pdf=new PDF();
//Segunda página
$pdf->AddPage();
$pdf->SetFont('Arial','',20);
//$pdf->SetLink($link);
$pdf->Image('insi.jpg',5,5,38,0,'','http://www.colegiomontemar.cl');
$pdf->SetLeftMargin(45);
$pdf->SetFontSize(18);
$pdf->WriteHTML($html);
$pdf->SetFontSize(14);
$pdf->WriteHTML($html_1);
$pdf->SetFontSize(11);
$pdf->WriteHTML($html_2);
$pdf->SetFontSize(11);
$pdf->WriteHTML($html3);
$vector=array();
$sSQL="Select * From calendario  Where curso='$cur' AND fecha>'$fini' AND fecha <'$ffin' Order By fecha ";
$result=mysql_db_query($base,$sSQL);
$cda=0;
while ($rcur=mysql_fetch_array($result)) {
	$asi=$rcur["asigna"];
	$subsSQL="Select * From subsectores Where codsubs='$asi' ";
	$resubs=mysql_db_query($base,$subsSQL);
	$rsubs=mysql_fetch_array($resubs);
	$subs=substr($rsubs["nomsubs"],0,45);
	switch ($rcur["tipo"]) {
		case 1: $tt='Objetiva '; break;
		case 2: $tt='Desarrollo '; break;
		case 3: $tt='Disertaciones '; break;
		case 4: $tt='Trabajo de Invest.'; break;
		case 5: $tt='Exposición Oral '; break;
		case 6: $tt='Laboratorio '; break;
		case 7: $tt='Demostración '; break;
	 
	}

	++$cda;
	$vector[1][$cda]=$rcur["fecha"];
	$vector[2][$cda]=$subs;
	$vector[3][$cda]=$tt;
	$vector[4][$cda]=$rcur["contenido"];
	$vector[5][$cda]=substr(cambia_normal($rcur["fecentre"]),0,5);
	$vector[6][$cda]=$rcur["estado"];
}
$header=array('Fecha','Asignaturas','Tipo Evaluación','Contenido','Entrega');
$pdf->FancyTable($header,$vector,$fini,$ffin,$cda);

$pdf->Output();

?> 