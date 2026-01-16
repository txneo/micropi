<?php
//modctl.php - get  -
// Reads and Edits ~conf/etc/hosts, ~conf/etc/hostname, ~conf/hostpad/hostpad.conf
// These files get copied to /etc when booting
///$BASE = "/home/mxbvega/pi/";


//include('/home/pi/www/controls/phpqrcode/qrlib.php');


function getbbhostname() {
  $hostname=fopen("/home/pi/conf/etc/hostname","r") or exit("Unable to open hostname!");
  $hname = fgets($hostname);
  fclose($hostname);
  return $hname;
}


function readArmBoard() {
	$board = array();
	$lines = file("/etc/armbian-release");
	foreach ($lines as $i => $line) {
	    $line_arr = explode("=", rtrim($line,"\n"));
	    $board[$line_arr[0]] = $line_arr[1];
	}
return $board;
}


function getSystime() {
	$time = shell_exec('date +%Y\-%m\-%d\ %H\:%M\ %Z');
	return $time;
}

function getssid() {
	$bbarray = readHostapd();
	$bbssid = $bbarray["ssid"];
	return $bbssid;
}

function getchannel() {
	$bbarray = readHostapd();
	return $bbarray["channel"];
}

function getpassphr() {
	$bbarray = readHostapd();
	return $bbarray["wpa_passphrase"];
}

function readHostapd() {
	$hostpada = array();
	$lines = file("/home/pi/conf/etc/hostapd/hostapd.conf");

	foreach ($lines as $i => $line) {
	    $line_arr = explode("=", rtrim($line,"\n"));
	    if (isset($line_arr[1])) {
		$hostpada[$line_arr[0]] = $line_arr[1];
//	    	echo implode(",",$line_arr);
//	    	echo "<br>";
	    }
	}
return $hostpada;
//fclose($hostapd);
}

function getportal() {
# Find out if Captive portal is on or off 

    $tst = shell_exec("grep '#address=/#/192.168.50.1' /etc/dnsmasq.conf");
#echo $tst;
    if (strlen($tst) != 0){
#	if(strpos($olddata, $searchfor) !== false) {
        	   $CP = "Off";
	}
	else {
        	  $CP = "On";
	}

	return $CP;
}


?>
