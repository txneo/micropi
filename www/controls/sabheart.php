	<?php 
function sabheart() {
	// Look for SAB directories and if they exist, provide a link button to the first file in the directory
	$llist = array();
	$db = fopen("/home/pi/www/db/langlist.csv","r"); 
	while (($dp = fgetcsv($db, 0, ",")) !== FALSE) {
		$dircont = scandir("/home/pi/www/data/".$dp[0]);
		if ((in_array("sab",$dircont)) && ($dp[2] == "SE") ){
//			$sabcont = scandir("/home/pi/www/data/".$dp[0]."/sab/".$dp[0]."/");
//			echo '<div class="6u"><a href="/data/'.$dp[0].'/sab/'.$dp[0].'/" class="button icon fa-book">'.$dp[1].'</a></div>';
			$sabcont = scandir("/home/pi/www/data/".$dp[0]."/sab/");
				foreach ($sabcont as $folder ) {
					if ( strpos($folder,".") !== 0 ){ 
						echo '<div class="6u"><a href="/data/'.$dp[0].'/sab/'.$folder.'/" class="button icon fa-book">'.$dp[1].' - '.$folder.'</a></div>';
					}
				}

//			foreach( $sabcont as $chap ) {
//				$ref = substr($chap,4,1);
//				if ((strpos($chap,$dp[0]) !== FALSE) && (preg_match('/[4-6]/',$ref))) {
//					echo '<div class="6u"><a href="/data/'.$dp[0].'/sab/'.$dp[0].'/'.$chap.'" class="button icon fa-book">'.$dp[1].'</a></div>';
//					break;
//				}
//			}
		}
	}
	fclose($db);
}	
	?>
