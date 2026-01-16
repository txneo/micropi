<?php

/*********************************

  Simple script, which counts downloads of a specific file
  based on the download URL

  Matthias Strubel  - matthias.strubel@aod-rpg.de
  (C) 2013 - GPL3

  call by: 
  "/dl_statistics_counter.php?DL_URL=/$path"

**********************************/  


include "dl_statistics.func.php"; 
#$SQLITE_FILE = "sqlite:/opt/piratebox/share/dl_statistics.sqlite";
#SQLITE_FILE = "sqlite:/home/bbox/www/share/dl_statistics.sqlite";

$redirect_url = $_GET['DL_URL'] ;

$fullpath="/home/pi/www/" . $redirect_url ;


#$fullpath="/home/pi/www/Shared/" . $redirect_url ;

if ( is_file($fullpath) ) {	 		#If it is a directory, skip it don't count it - 

	$db=__do_db_connect();

	$sel_sth = $db->prepare ("SELECT url, counter FROM dl_statistics WHERE url = :url ");
	
	if  ( ! $sel_sth->execute( array ( ':url' => $redirect_url ) )) {
		 die ( "Error getting stat. line: ". $sel_sthi->errorInfo () );
	}

	$up_sth = "";
	$cnt    = 0;
	if ( $row = $sel_sth->fetch(PDO::FETCH_ASSOC)  ) {
		$cnt = $row['counter'] +1 ;
		$up_sth = $db->prepare ( "UPDATE dl_statistics SET counter = :cnt WHERE url = :url");
	} else {
		// Seems no hit, so we try to insert it.
		$cnt = 1;
	 	$up_sth = $db->prepare ( "INSERT INTO dl_statistics ( url , counter ) VALUES ( :url , :cnt ) ");

	}

	if ( ! $up_sth->execute ( array ( ':url' => $redirect_url , ':cnt' =>  $cnt  )) ) {
		die ( "Error updating table with counter $cnt ". $up_sth->errorInfo ());
	}


// $myfile = fopen("dl_stat_err.txt", "a") or die("Unable to open file!");
// $txt = $_SERVER['HTTP_USER_AGENT'];
// fwrite($myfile, $txt);
// fwrite($myfile, "\n");
// fclose($myfile);

	if ( strpos( $_SERVER['HTTP_USER_AGENT'], "like Mac OS X") ) {	// iOS treats things differently and won't even open the files
	 	// was for all, but now for directories
		header( 'Cache-Control: no-store, no-cache, must-revalidate' ); 
		header( 'Cache-Control: post-check=0, pre-check=0', false ); 
		header( 'Pragma: no-cache' ); 
		// 307 Temporary Redirect
		header("Location: $redirect_url",TRUE,307);
		//end was 
	}
	else {  // for non-iOS browsers, forces download
		header('Content-Description: File Transfer');
		header('Content-Type: application/octet-stream');
		header('Content-Transfer-Encoding: binary');
		header('Expires: 0');
		header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
		header('Pragma: public');
		ob_clean();
		flush();
		header( "Content-Disposition: attachment; filename=\"" .basename($redirect_url) . '"' );
        	header( "X-LIGHTTPD-send-file: " . "$fullpath");
	}

    exit;

}		//end if file




// was for all, but now only for directories
header( 'Cache-Control: no-store, no-cache, must-revalidate' ); 
header( 'Cache-Control: post-check=0, pre-check=0', false ); 
header( 'Pragma: no-cache' ); 
// 307 Temporary Redirect
header("Location: $redirect_url",TRUE,307);
//end was

?>
