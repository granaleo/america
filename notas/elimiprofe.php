<?
include('sqlconect.php');
		$sql = "UPDATE profesor SET imagen=''     WHERE cod_pr='$cod'";
		$result = mysql_query($sql);
		
		unlink('images/'.$fil);

		//echo $sql;
 	    echo '<script type="text/javascript" language="javascript1.2">';
	    echo 'location.href="buscapro.php?cod_pr='.$cod.'"';
	    echo '</script>';

?>
