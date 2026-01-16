<?php 
// /usr/local/bin/restart.sh is running in root crontab
// it looks for a file named /tmp/restart. When it finds it, it executes shutdown -r now
//$cmd = "touch /tmp/restart";
$output = shell_exec ( "touch /tmp/restart" );
echo $output;
echo "\n Restart Semaphore Sent";
?>
