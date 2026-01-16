<?php

/// Get root language of  ROD Code

function getrootlang($progset) {
	a:
	$langjsons = "/home/pi/www/tmp/".$progset."json"; 
	while( $langjsonp = fopen($langjsons) ) {
		$langjsonj = file_get_contents($langjsonp);
		$langjson = json_decode($langjsonj,true);
			while ($parent = $langjson["parent"] != null) {
				$x = getrootlang($parent); 
			}
			return($langjson["id"]);
	}
     $RODJSONF = "/home/pi/www/tmp/".$ISO."/".$progset.".json";
	$COMMAND = 'wget -O '.$RODJSONF.' "https://api.s.globalrecordings.net/feeds/language/'.$progset.'?gl=MX&i='.strtolower($_SERVER['LNG']).'&prettyprint"';  //gets language JSON
	$output = shell_exec ($COMMAND);
	goto a;
}


?>
