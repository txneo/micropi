<!DOCTYPE HTML>
<?php
include("/home/pi/www/controls/modctl.php"); 
include('/home/pi/www/controls/phpqrcode/qrlib.php');
$RAWLANADD = shell_exec('ifconfig wlan0');
$ESSID = shell_exec('iwgetid |sed -e "s/wlan0     E//"');
$WLANADD = preg_split("/[\s,]+/",$RAWLANADD);
$MPSSID = getssid();     
$HOSTNAME = getbbhostname();
$PASSPHRASE = getpassphr();

QRcode::png("http://".$HOSTNAME.".local", "/home/pi/www/content/images/currqrb.png", QR_ECLEVEL_H, 7);  
$err = shell_exec('convert /home/pi/www/content/images/currqrb.png +level-colors "#cc0000", /home/pi/www/content/images/currqr.png');

//WIFI:S:SSID_NAME;H:true;T:WPA;P:PASSWORD;;

//QRcode::png("WIFI:T:nopass;S:".$MPSSID.";;;", "/home/pi/www/content/images/wifiqrb.png", QR_ECLEVEL_H, 7);
if ($PASSPHRASE == "") {
	QRcode::png("WIFI:S:".$MPSSID.";T:nopass;;;", "/home/pi/www/content/images/wifiqrb.png", QR_ECLEVEL_H, 7);
} 
else {
	QRcode::png("WIFI:S:".$MPSSID.";T:WPA;P:$PASSPHRASE;;", "/home/pi/www/content/images/wifiqrb.png", QR_ECLEVEL_H, 7);
}

$err = shell_exec('convert /home/pi/www/content/images/wifiqrb.png +level-colors "#004c99", /home/pi/www/content/images/wifiqr.png');
# Only update ipqr.png if connnected to WLAN
if(strpos($WLANADD[3], "RUNNING") !== false){
	QRcode::png("http://".$WLANADD[8]."/", "/home/pi/www/content/images/ipqr.png", QR_ECLEVEL_H, 7);
}

?>

<html>
	<head>
		<title>About</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="stylesheet" href="assets/css/main.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->
	</head>
	<body class="homepage">
		<div id="page-wrapper">

			<!-- Header -->
				<div id="header-wrapper">
					<header id="header" class="container">

						<!-- Logo -->
							<div id="logo">
								<h1><a href="/"><img src="/content/images/logo.png" width="273" height="80" alt="MicroPi"></a></h1>
							</div>

						<!-- Nav -->
							<nav id="nav">
								<ul>
									<li class="current"><a href="/">Home</a></li>
									<li>
										<a href="#">Files</a>
										<ul>
											<li><a href="video.html">Video</a></li>
											<li><a href="audio.html">Audio</a></li>
											<li><a href="text.html">Text</a></li>
											<li><a href="images.html">Images</a></li>
   											<li><a href="software.html">Apps</a></li>
   											<li><a href="/forms/EN_form.php">Contact</a></li>

										</ul>
									</li>
									<li><a href="about.php">About</a></li>
								</ul>
							</nav>

					</header>
				</div>

			<!-- Banner -->
				<div id="banner-wrapper">
					<div id="banner" class="box container">
						<div class="row">  <!-- was class="row"  -->
							<div class="12u 12u(medium) important(small)">
								<h3>You are currently connected to a MicroPi WiFi Server.</h3>
								The MicroPi makes shared files available to your wifi device using your web browser. Simply browse the files and download as you normally would when on the web.
							</div>
					</div>
				</div>
				<div id="banner-wrapper">
					<div id="banner" class="box container">
							<div class="12u 12u(medium) important(small)">
								<!-- Content -->
									<div id="content">

										<h3>So what's a MicroPi?</h3>
										The MicroPi is a device used to share digital files. Simply connect your device to the WiFi signal, then browse the available folders and files. <br> To download them to your device, do a long tap on the icons and select "Download". Checking the boxes will create a .ZIP file. Android UnZip apps are avaialable in the Software folder.
										<br>You are anonymous to this device. It can see that a device is connected but no personal data is transferred or retained unless you choose to leave contact data.</p>	
									</div>	
							</div>

					</div>
				</div>


				<div id="banner-wrapper">
					<div class="box container">
						<div class="row">
							<div class="6u 12u(medium) important(small)">
								<div id="content">
									<h2>Tips</h2>
									<h1>Trouble Connecting?</h1>
										<ul style="list-style-type: circle;">
											<li> First: Scan the blue QR code or connect to the <b><?php echo $MPSSID?></b> Wifi signal.</li> 
											<li> Then: Scan the red QR code to connect to "<b>http://<?php echo $HOSTNAME?>.local</b>" and open the website. </li>
											<li> If you are connected to the <b><?php echo $ESSID?></b>WiFi, scan the black code. </li>
											
											<li> Turn off mobile data to access this local WiFi device.</li>
										</ul>
								</div>
							</div>

							<div class="3u 12u(medium) important(small)">
								<div id="content">
								<?php 
									echo '1. Connect WiFi to "'. $MPSSID.'":<img src="/content/images/wifiqr.png" />';
								?>
								</div>						
							</div>
							
							<div class="3u 12u(medium) important(small)">
								<div id="content">
								<?php echo "2. Then go to: <b> http://".$HOSTNAME.".local </b>"?> 
								<img src="/content/images/currqr.png" />
								</div>
							</div>
							<?php if(strpos($WLANADD[3], "RUNNING") !== false){
											
							echo '<div class="3u 12u(medium) important(small)">';
							echo '	<div id="content">';
							echo '		Use this only if connected to '. $ESSID.':<img src="/content/images/ipqr.png" />';
							echo '	</div>';						
							}
							?>


						</div> <!-- class row -->
						<div class="row">					

							<div class="6u 12u(medium) important(small)">
								<div id="content">
									<h1>Browse Categories - Preview Files</h1>
										<ul style="list-style-type: circle;">
											<li> Single click (light touch on mobile) to preview Audio/Video files.</li>
											<li style="list-style-type: square; margin-left: 2em;">To download the file directly, touch the "Download" icon - <img src="/_h5ai/public/images/ui/download.svg" > at lower right.</li>
										</ul>
								</div>
							</div>
							<div class="6u 12u(medium) important(small)">
								<div id="content">

									<h1>Download Archives</h1>
										<ul style="list-style-type: circle;">
											<li> Directories and/or collections of files can be downloaded to a single .ZIP file. </li>
											<li style="list-style-type: square; margin-left: 2em;">Select files by touching/clicking the checkbox.</li>
											<li style="list-style-type: square; margin-left: 2em;">Touching/clicking the "Download" icon - <img src="/_h5ai/public/images/ui/download.svg" > at upper left downloads the files as a single ZIP.</li>
											<li style="list-style-type: square; margin-left: 2em;">An Android ZIP/UNZIP app is avaialble in the App category.</li>
										</ul>
								</div>

							</div>
						</div> <!-- class row -->
					</div> <!-- Box Container -->
				</div> <!-- banner wrapper -->
				<div id="banner-wrapper">
					<div class="box container">

						<div class="row">
							<div class="12u 12u(small)" style="padding-top: 23px;">
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
								<h3 style="margin-bottom: 0em;" >Version </h3>
									<?php 
										$SYSTIME = getSystime();
										$CPUMOD = shell_exec('cat /proc/cpuinfo |grep "Model"');
										echo "Firmware Version: " . $_SERVER['VER']."<br> " . $CPUMOD. "<br> SysTime: " . $SYSTIME;
									?>
								</section> 
							</div>  
						
						</div> <!-- class row -->


					</div> <!-- Box Container -->


				</div> <!-- banner wrapper -->
				</div>








						</div>
					</div>
				</div>
			<!-- Features --><!-- Main --><!-- Footer -->
				<div id="footer-wrapper">
					<footer id="footer" class="container">
						<div class="row">
							<div class="12u">
								<div id="copyright">
									<ul class="menu">
										<li>This software is licensed under GPLv2, see http://www.gnu.org/licenses/gpl-2.0. for license details<a href="/controls/">.</a></li>
										<li>The project borrows from the antecedents: BibleBox - biblebox.org | LibraryBox - librarybox.us | PirateBox - piratebox.cc. </li>
										<li>Many thanks to the author of h5ai (MIT License) https://larsjung.de/h5ai/#. </li>
									</ul>
								</div>
							</div>
						</div>
					</footer>
				</div>
			</div>

		<!-- Scripts -->

			<script src="assets/js/jquery.min.js"></script>
			<script src="assets/js/jquery.dropotron.min.js"></script>
			<script src="assets/js/skel.min.js"></script>
			<script src="assets/js/util.js"></script>
			<!--[if lte IE 8]><script src="assets/js/ie/respond.min.js"></script><![endif]-->
			<script src="assets/js/main.js"></script>

	</body>
</html>
