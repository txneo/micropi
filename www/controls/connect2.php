<?php 
$RAWTIME = time();
$SYSTIME = date("Y-m-d H:i",time());
$SYSCLK = preg_split("/[\s,]+/",$SYSTIME);
$SSID = $_GET["psph"];

?>
<html>
	<head>
		<title>&#x3BCPi Connect</title>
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
								<h1><a href="/"><img src="/content/images/logo_uP-273x80.png" alt="BibleBox" width="273" height="60"></a></h1>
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
									<h3>&#x3BCPi Connect to WiFi Signal </h3>							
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
							<div class="6u 12u(medium)">
						<!-- Box large Buttons-->
							<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

							<h4>Network parameters   </h4>
								
								<?php $ssid = $_GET["SSID"]; $passph = $_GET["PASSPH"];
									# cut off freq indication on ssid string
//									$ssid = substr_replace($ssid ,"",-5); # Cut the last five characters (2GHz or 5GHz Freq band) off of the SSID string 
									$slen = strlen($ssid);
									$ghz = strpos($ssid, "GHz"); # Where does the GHz occur?
									$chan = trim(substr($ssid,$ghz + 3));
									$ssid = substr($ssid,0,$ghz - 2);
									$newwf = fopen("/tmp/newwifi", "w") or die ("Unable to open /tmp/newwifi");

#############################################################################################################################################################################################################

if ( $passph != "" ) {
$newwifi = <<<EOD

  wpa-ssid "$ssid"
  wpa-psk "$passph"
EOD;
} else {
$newwifi = <<<EOD

wireless-essid $ssid
EOD;
}
################################################################################################################################################################################################################E
									echo "|".$newwifi."|" ;
									fwrite($newwf, $newwifi);
									fclose($newwf);

# Here it is possible to change the channel specified in hostapd
$sedprg = <<<EOD
s|channel=.*$|channel=$chan|
EOD;

									$newhost = fopen("/tmp/newhosta", "w") or die ("Unable to open /tmp/newhosta");
									fwrite($newhost, $sedprg);
									fclose($newhost);

									shell_exec('mknewwifi.sh');
								?>
								

							</section>
							</div>
							<div class="3u 12u(medium)" style="padding-top: 20px;">

								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

								<h5>Click to connect</h5>
<!--								<td><form action="shutdown.php" method=get><button class="button icon" type="submit" name="do_what" style="margin-bottom: 8px;" value="restart">Reboot</button></form> </td>
-->								<td><form action="shutdown.php" method=get><button class="button icon" type="submit" name="do_what" style="margin-bottom: 8px;" value="renet">Connect</button></form> </td>

								<td>Wait 2 min. / Espera 2 min.</td>

								</section>

							</div>			<!-- Footer -->
				<div id="footer-wrapper">
					<footer id="footer" class="container">
						<div class="row">
							<div class="12u">
								<div id="copyright">
									<ul class="menu">
										<li>µPi 2018</li>
									</ul>
								</div>
							</div>
						</div>
					</footer>
				</div>
			</div>

		<!-- Scripts -->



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
