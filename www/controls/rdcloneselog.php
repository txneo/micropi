<?php
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');

$iso = "ts1";
$cname = '"Test Language1"';
//$pid = exec ("clonesef.sh $iso $cname & ");
//$command =  "clonesef.sh" . $iso ." ". $cname . ' > /dev/null 2>&1 & echo $!; ';
//echo $command;
// $pid = exec($command, $output);
sleep (5);
##************ Note following line is for debug
##$filename = "/home/pi/www/db/".$iso."_clonese.log";
flush();
$filename = "/home/pi/www/db/ts1_clonese.log";
$stream = fopen($filename, "r");
if ($stream != FALSE){
do  { 
	$line = fgets($stream);
	echo $line . "<br>"; 
//	print "Here". $line . "<br>"; 
	flush();
//	sleep(10);
} while ($line !== "WGET1 complete\n");
} else { die; }

//} while (strcmp($line,"WGET1 complete\n") != 0);

fclose($stream);
?>
