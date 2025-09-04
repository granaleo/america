<?
	echo $DOCUMENT_ROOT.'<br>';
	echo $_SERVER["SERVER_NAME"].'<br>'; 
	
	$rot= realpath( preg_replace( "/www./", "", $DOCUMENT_ROOT ) ) ;
	echo '-'.$rot.'-';


?>
	