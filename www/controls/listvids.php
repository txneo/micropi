<?php 
$FINDVID = shell_exec("find /home/pi/www | grep mp4");
#echo $FINDVID  

echo '<form method="post" action="/Tests/Post/">'."\n";      
echo '    <fieldset>'. "\n";
#echo '		<table>'. "\n";
	$separator = "\r\n";
	$line = strtok($FINDVID, $separator);
	$i = 0;
	while ($line !== false) {
	    # do something with $line
		$i = $i + 1;
		$onevid = strstr($line, 'video/');
		$onevid = strstr($onevid, '/');
#		echo "<tr><td>".$i.'</td> <input type="text" name="start" value="begin"></td> <td><input type="text" name="stop" value="end"></td> <td> <input type="checkbox" name="select" value=""> '.$onevid."</td></tr> \n";
		echo $i.'<input type="checkbox" name="select" value=""> <input type="number" name="start'.$i.'" value="begin"> <input type="number" name="stop'.$i.'" value="end"> '.$onevid."<br> \n";

		$line = strtok( $separator );
	}

#echo '   </table>'."\n",' </fieldset>'."\n"  ;

echo ' </fieldset>'."\n"  ;


?>
