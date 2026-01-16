<?php

/******** Config File for download statistics *****/

// Everything must be inside the function, because within the dirlisting
// the globals term does not work correct :(

error_reporting(E_ALL);
ini_set('display_errors', '1');

function vc_get_config () {
	$debug = true;
	$config = array (

//	   "SQLITE_FILE" => "sqlite:/opt/piratebox/share/vc_statistics.sqlite",
	   "SQLITE_FILE" => "sqlite:/home/pi/www/db/vc_statistics.sqlite",
	   "HTML_TEMPLATE_FILE" => "vc_statistics.html.php" ,
	   "sortBy" => "day" ,
	   "sortOrder" => 'DESC' , # ASC, DESC
	   "top_max" => "5",  #Display top n on option "top"
	   "output_type" => "html" , # Display HTML per default or only JSON
	   "list_type" => "all" , #Display "all" or only "top" on default

	);
	return $config ;
}

global $config;
global $debug;

?>
