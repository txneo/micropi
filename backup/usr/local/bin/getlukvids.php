#!/usr/bin/php
<?php
# Better than the shell script getytvids.sh because the titles are avaialble from the list instead of in English
# getvids.php file.ln.txt {ethnologue_code}
# getvids.php JESUSFilm-zaw.es.txt zaw
if ( sizeof($argv) != 3 ) {
	echo "getvids needs two arguments: [filename of list of video files] [three letter ethnologue code for language]\n";
	echo "getvids.php zaw-scripture-videos.es.txt zaw\n";
	exit;
}

$filename = "data/".$argv[2]."/video/".$argv[1];
$i = 0;
$handle = fopen($filename, "r");
if ($handle) {
    while (($line = fgets($handle)) !== false) {
	$i++ ;
		if ( $i > 1 ) {  # Skip the title line and the Playlist line
			$linet = explode("\t" , $line);
			$url = str_replace("\n", "", $linet[3]);
#			print $url . "\n" . strpos($url, 'http') . "\n";
			if (strpos($url, 'http') !== false) { # If it points to something online, go get it (avoids trying to get local files)
				$command = "youtube-dl -f mp4 -o \"data/" .$argv[2]."/video/". $argv[2]."-Lucas-" . $linet[1] .".%(ext)s\" " . $url . "\n";
#				print $command;
				print shell_exec ($command) . "\n" ; 
			}
		} 
    }

    fclose($handle);
} else {
    echo "Cannot open " . $filename ."\n";
} 

?>
