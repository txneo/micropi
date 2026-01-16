<!DOCTYPE HTML>

<?php 

include("/home/pi/www/controls/modctl.php"); 

$BBHOSTNAME = getbbhostname();
$BBSSID = getssid();
$BBCHANNEL = getchannel();
$CP = getportal();
$PASSPHRASE = getpassphr();

$RAWSIZE = shell_exec('df -Hl | grep root');
$SIZE = preg_split("/[\s,]+/",$RAWSIZE); 
$RAWUAPEXT = shell_exec('ifconfig |grep uap0');
#$UAPADD = preg_split("/[\s,]+/",$RAWUAPEXT);
$RAWUSBADD = shell_exec('ifconfig usb0');
$USBADD = preg_split("/[\s,]+/",$RAWUSBADD);
$RAWETHADD = shell_exec('ifconfig eth0');
$ETHADD = preg_split("/[\s,]+/",$RAWETHADD);
$RAWLANADD = shell_exec('ifconfig wlan0');
$ESSID = shell_exec('iwgetid |sed -e "s/wlan0     E//"');
$WLANADD = preg_split("/[\s,]+/",$RAWLANADD);
$RAWQUAL = shell_exec('iwconfig wlan0');
$WLANQUAL = preg_split("/[\s,]+/",$RAWQUAL);
$RAWAPADD = shell_exec('ifconfig uap0');
$WAPADD = preg_split("/[\s,]+/",$RAWAPADD);
$RAWPOWER = shell_exec('iwconfig uap0');
$APPOWER = preg_split("/[\s,]+/",$RAWPOWER);
$YOURADD = $_SERVER['REMOTE_ADDR'];
//$SYSTIME = date("Y-m-d H:i ",time());
//$SYSTIME = $SYSTIME.date_default_timezone_get();
$SYSTIME = getSystime();
//$SYSCLK = preg_split("/[\s,]+/",$SYSTIME);
//$RAWCOUNT = shell_exec('wc -l /var/lib/misc/dnsmasq.leases');
$RAWCOUNT = shell_exec('wc -l /home/pi/www/tmp/dnsmasq.leases');
$CONCNT = preg_split("/[\s,]+/",$RAWCOUNT);


# get wifi sigs
$scantrig = shell_exec('/usr/local/bin/wifiscan.sh');
#do it twice to get a good scan
#$scantrig = shell_exec('/usr/local/bin/wifiscan.sh');
$ws = fopen("/home/pi/www/tmp/wifiscan.txt", 'r') or die("Unble to open the file ");
#$ws = fopen("/home/pi/www/tmp/wifiscan1.txt", 'r') or die("Unble to open the file ");

#$i = 0;

# wifiscan has for each signal:
# frequency
# signal strength
# SSID
# Channel no. 

$ssids = array();
while (!feof($ws)) {

	while (stripos($freq = fgets($ws),"req: " ) == 1) {	
		$freq = substr($freq,6,1);	#frequency
		$sigs = substr(fgets($ws),7);		#Sig str
		if ( substr ($ssid = fgets($ws),0,5) != "SSID:" ) {
			break;
		}
		$ssid = substr($ssid,5);
		if ( strlen($ssid) < 3) {
			break;
		}
		$chan = substr(fgets($ws),8);		#Channel #
		$ssid = str_replace(PHP_EOL, " ".$freq."GHz ".$chan, $ssid);
		if ($sigs != "0") {
		$ssids[$sigs] = $ssid;
		}
	}
}
fclose($ws);
#sort array for signal strength, best signal first
ksort( $ssids, SORT_NUMERIC );
$ssids1 = array_reverse( $ssids, true );
#var_dump($ssids1);
?>


<html>
	<head>
		<title>&#x3BCPi Net/Réseau/Red</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta http-equiv="Expires" content="-1">
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="icon" href="/content/favicon.ico">
		<link rel="stylesheet" href="/content/assets/css/main.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->

	</head>
	<body class="homepage">
		<div id="page-wrapper">
			<!-- Header -->
			<div id="header-wrapper" style="padding-top: 1em;padding-bottom: 0em;"">
				<header id="header" class="container" style="margin-bottom: 1em;">
						<!-- Logo -->
					<div id="logo">
						<h1><a href="/"><img src="/content/images/logo_uP-273x80.png" alt="BibleBox" width="273" height="80"></a></h1>
					</div>

						<!-- Nav -->
							<nav id="nav">
								<ul>
									<li class="current"><a href="/">Inicio</a></li>
<!--									<li>
										<a href="#">Menu</a>
										<ul>
											<li><a href="/content/chat.html">Chat</a></li>
											<li><a href="/content/stats.html">Statistics</a></li>
											<li><a href="/db/contact_data.csv" type="application/octet-stream">ContactData</a></li>
											<li><a href="/content/about.php">About</a></li>
										</ul> -->
							<!--		<li><a href="/controls/bakup.php">Backup/Restore</a></li>  -->
									<li><a href="/controls/control.php">Control</a></li>
									<li><a href="/controls/net.php" >Net </a> </li>
									<li><a href="/controls/autoload.php" >Autoload </a> </li>
									<li><a href="/controls/kioskctl.php?do_what=nothing" >Kiosk Mode </a> </li>
									<li><a href="/controls/phpqrcode/index.php" >QR Gen </a> </li>

								</ul>
							</nav>
				</header>
			</div>

			<!-- Banner -->
			<div id="banner-wrapper">
				<div id="banner" class="box container" style="padding-bottom: 0px">
					<div class="row">
						<div class="7u 12u(medium)">
							<h3>Network - Réseau - Red</h3>							
						</div>
						<div class="5u 12u(medium)" style="padding-top: 23px;">
							<?php 
								echo "Version: ".$_SERVER['VER']."<br>SysTime: ".$SYSTIME;
								flush();
							?>	 
						</div>  
					</div>
				</div>
			</div>
                			<!-- Features -->
			<div id="features-wrapper" style="padding-top:0em">
				<div class="container">
					<div class="row" style="padding-left:0px">
						<div class="4u 12u(medium)">
							<!-- Box -->
							<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
								<h4>Network / Red / Réseau </h4>
								<?php 
//									if(strpos($USBADD[1], "UP") !== false){ 
//										echo $USBADD[0]." ".$USBADD[8]."<BR>";
//									} else {
//										echo "usb0: Not Connected<BR>";
//									}
									if(strpos($WLANADD[3], "RUNNING") !== false){ 
										echo "<B>".$WLANADD[0]."</B>  ".$ESSID." ".$WLANADD[8]."<BR>";
										echo $WLANQUAL[10].$WLANQUAL[11].$WLANQUAL[12]." - ".$WLANQUAL[24].$WLANQUAL[25] . "<BR>";
										$INTCON = true;
									} else {
										echo "<B>wlan0:</B> Not Connected<BR>";
										$INTCON = false;
									}
//									echo $WLANADD[0]." ".$WLANADD[1]."  ".$WLANADD[2]."  ".$WLANADD[4]."<BR>";
									echo "<B>Remote IP:</B> ".$YOURADD."<BR>";
									echo "<B>".$WAPADD[0]."</B> ".$WAPADD[8]." - SSID:<b>' ". $BBSSID." ' </b><BR>";
									if ($RAWUAPEXT == "" ){
										echo " WiFi Off"; 
									} else {
										if (trim($APPOWER[4],"Tx-Power=") > 30 ){
											echo " &nbsp; ".$APPOWER[4].$APPOWER[5]." - Hi Power</h4>";
										} elseif (trim($APPOWER[4],"Tx-Power=") > 9 ) {
											echo " &nbsp; <font color='#CCCC00'>".$APPOWER[4].$APPOWER[5]." - Med. Power</font></h4>";				
		 								}else {								
											echo " &nbsp; <font color='#FF0000'>".$APPOWER[4].$APPOWER[5]." - Lo Power</font></h4>";				
										}
									}
									flush();
								?> 
								<form action="shutdown.php" method=get style="padding:0;">
								<button class="button icon" type="submit" style="padding-top: 0.6em;padding-left: 0.6em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;" name="do_what" value="wifihi">Hi</button> 
								<button class="button icon" type="submit" style="padding-top: 0.6em;padding-left: 0.6em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;" name="do_what" value="wifimed">Med</button>
								<button class="button icon" type="submit" style="padding-top: 0.6em;padding-left: 0.6em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;" name="do_what" value="wifilo">Lo</button> 
								<button class="button icon" type="submit" style="padding-top: 0.6em;padding-left: 0.6em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;" name="do_what" value="wifidown">Off</button>
								</form> 
								WiFi resumes at re-start.
								<h4><?php echo "<b>". $CONCNT[0]."</b> Station(s) connected to SSID <b>".$BBSSID."</b>";?></h4>
							</section>
						</div>

<!--						<div class="4u 12u(medium)">
							<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
								
							</section>
						</div>
-->
						<div class="4u 12u(medium)">
							<!-- Box -->
							<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
								<form action="modctlchg.php" method=get>
									<H4>Hostname / Nombre</H4>
									<input style="width: 75%" class="hostname" type="ctext" name="dev_host"	placeholder="currhost" value="<?php echo $BBHOSTNAME ?>"><b>.local</b>
									<H4>SSID</H4>		
									<input class="ssid" style="width: 98%" type="ctext" maxlength="32" name="wifissid" placeholder="currentssid" value="<?php echo $BBSSID ?>">
									<H4>WiFi Channel /Canal</H4> Setting invalid when WLAN0 connected.
									<select id="channel" name="channel" type="ctext" size="1" style="width: 25%">
	  									<option value= "1">1</option>
	  									<option value= "2">2</option>
	  									<option value= "3">3</option>
	  									<option value= "4">4</option>
	  									<option value= "5">5</option>
	  									<option value= "6">6</option>
	  									<option value= "7">7</option>
	  									<option value= "8">8</option>
	  									<option value= "9">9</option>
	  									<option value= "10">10</option>
	  									<option value= "11">11</option>
									</select>
									<H4>WPA2 Passphrase</H4>
									<input class="passphrase" style="width: 98%" type="ctext" maxlength="64" name="passphrase" placeholder="open network" value="<?php echo $PASSPHRASE ?>">
									<H4>leave blank for no security OR min. of 7 chars</H4>
									<button class="button icon" type="submit" name="do_what" style="padding-top: 0.6em;padding-left: 0.6em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;">Change</button>
								</form>
								<button class="button icon" onClick="window.location.reload();" style="padding-left: 0.7em;padding-right: 0.7em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;">Cancel</button>
							</section>
						</div>
						<div class="4u 12u(medium)" >
							<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
								<p><B>Captive Portal State: 
									<?php echo $CP."</b></p>"; 
										if ($CP == "Off") {
											echo '<div> <form action="shutdown.php" method=get><button class="button icon" type="submit" name="do_what" style="margin-bottom: 8px;" value="PortalOn">Portal On</button></form> </div> ';
										} else {
											echo '<div> <form action="shutdown.php" method=get><button class="button icon" type="submit" name="do_what" style="margin-bottom: 8px;" value="PortalOff">Portal Off</button></form> </div>';
										}
									?>
								<p>Wait 2 min / Espera 2 min / Attendez 2 min</p>
							</section>
						</div>

						<div class="4u 12u(medium)" >
							<section class="box feature" style="padding-left: 25px; margin-bottom: 0; padding-right: 25px;">
								<p><B>Restart Networking: 
									<form action="shutdown.php" method=get><button class="button icon" type="submit" name="do_what" style="margin-bottom: 8px;" value="renet">Reset</button></form>
									
								<p>Wait 2 min / Espera 2 min / Attendez 2 min</p>
							</section>
						</div>
					</div>
					<div class="row">
						<div class="8u 12u(medium)">
							<!-- Box -->
							<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
								<h4>Connect to external WiFi</h4>
								<?php 
									foreach($ssids1 as $sigs => $ssid) { 
										$ss = "  ";
										switch (TRUE) {
											case ( $sigs > -65.00 ):
												$ss = " ≣ ";
												break;
											case ( $sigs > -75.00 ):
												$ss = " ≡ ";
												break;
											case ( $sigs > -85.00 ):
												$ss = " = ";
												break;
											case ( $sigs > -90.00 ):
												$ss = " _ ";
												break;
										}		  
										echo '<form action="connect.php" method=get><button class="button icon" style="margin-bottom: 8px;" type="submit" name="SSID" value="'.trim($ssid).'">'.$ss.$ssid.'</button></form> ';
									}
								?>
								<form action="shutdown.php" method=get>
									<button class="button icon" type="submit" style="margin-bottom: 8px; background:red;" name="do_what" value="wifidis">Disconnect</button>
								</form>
							</section>
						</div>
						
						
						<div class="4u 12u(medium)">
							<!-- Box -->
							<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
								<h4>SSL Certificate Status</h4>
								<?php
//									$output = shell_exec('openssl x509 -text -in /home/pi/conf/lighttpd/ssl/combcert.pem -noout |grep "Not\|Subject: CN"');
									$output = shell_exec('openssl x509 -dates -subject -noout -in /etc/letsencrypt/live/micropi.info/combcert.pem');
									echo nl2br($output);							
									if ($INTCON || ($CP == "Off")) {
										echo '<form action="shutdown.php" method="get">';
										echo '<button class="button icon" type="submit" style="margin-bottom: 8px; " name="do_what" value="newcert">Renew</button> </form>';
									} else {
										echo 'Connect to internet and disable Captive Portal to renew SSL Certificate';
									}
								?>




							</section>
						</div>

					</div> 
				</div>

			<!-- Footer -->
				<div id="footer-wrapper">
					<footer id="footer" class="container">
						<div class="row">
							<div class="12u">
								<div id="copyright">
									<ul class="menu">
										<li></li>
									</ul>
								</div>
							</div>
						</div>
					</footer>
				</div>
			</div>

		<!-- Scripts -->

	<script>    
		var str = " <?php echo $BBCHANNEL ?> ";
		val = parseInt(str,10);
		function setSelectedIndex(s, i) {
			s.options[i-1].selected = true;
			return;
		}
		setSelectedIndex(document.getElementById("channel"),val);
	</script>
		<script src="/content/assets/js/jquery.min.js"></script>
		<script src="/content/assets/js/jquery.dropotron.min.js"></script>
		<script src="/content/assets/js/skel.min.js"></script>
		<script src="/content/assets/js/util.js"></script>
		<!--[if lte IE 8]><script src="assets/js/ie/respond.min.js"></script><![endif]-->
		<script src="/content/assets/js/main.js"></script>
		<script src="/content/assets/js/files-top.js"></script>
		<script src="/content/assets/js/vc_tally.js"></script>
	</body>
</html>
