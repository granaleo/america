<?
include('sqlconect.php');
		$sql = "UPDATE alumnos SET imagen=''     WHERE iden_al='$cod'";
		$result = mysql_query($sql);
		
		unlink('images/'.$fil);

		//echo $sql;
 	    echo '<script type="text/javascript" language="javascript1.2">';
	    echo 'location.href="buscalu.php?iden_al='.$cod.'"';
	    echo '</script>';

?>
