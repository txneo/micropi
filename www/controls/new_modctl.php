<?php
//modctl.php - get  -
// Reads and Edits ~conf/etc/hosts, ~conf/etc/hostname, ~conf/hostpad/hostpad.conf
// These files get copied to /etc when booting
///$BASE = "/home/pi/";

function getbbhostname() {
  $hostname=fopen("/home/pi/conf/etc/hostname","r") or exit("Unable to open hostname!");
  $hname = fgets($hostname);
  fclose($hostname);
  return $hname;
}

function getbblang() {
  $bblangp=fopen("/home/pi/conf/lang","r") or exit("Unable to open lang file!");
  $bblang = fgets($bblangp);
  fclose($bblangp);
  return $bblang;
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

function readHostapd() {
	$hostpada = array();
	$lines = file("/home/pi/conf/hostapd/hostapd.conf");
	foreach ($lines as $i => $line) {
	    $line_arr = explode("=", rtrim($line,"\n"));
	    $hostpada[$line_arr[0]] = $line_arr[1];
	}
return $hostpada;
//fclose($hostapd);
}

?>
