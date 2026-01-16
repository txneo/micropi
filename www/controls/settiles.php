<!DOCTYPE HTML>

<?php 

include("/home/pi/www/controls/modctl.php"); 

$BBHOSTNAME = getbbhostname();
$BBSSID = getssid();
$BBCHANNEL = getchannel();
$RAWSIZE = shell_exec('df -Hl | grep root');
$time = date('r');
$SIZE = preg_split("/[\s,]+/",$RAWSIZE); 
$RAWUSBADD = shell_exec('ifconfig usb0');
$USBADD = preg_split("/[\s,]+/",$RAWUSBADD);
$RAWLANADD = shell_exec('ifconfig wlan0');
$WLANADD = preg_split("/[\s,]+/",$RAWLANADD);
$RAWAPADD = shell_exec('ifconfig uap0');
$WAPADD = preg_split("/[\s,]+/",$RAWAPADD);
$RAWFMLNS = shell_exec('wc -l /home/pi/www/db/contact_data.csv');
$FMLNS = preg_split("/[\s,]+/",$RAWFMLNS);
$YOURADD = $_SERVER['REMOTE_ADDR'];
$RAWTIME = time();
$SYSTIME = date("Y-m-d H:i",time());
$SYSCLK = preg_split("/[\s,]+/",$SYSTIME);

$COMMAND = $_GET["do_what"];
$text = $COMMAND;
?>


<html>
	<head>
		<title>&#x3BCPi Controls</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta http-equiv="refresh" content="30;url=/controls/" />  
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
								<h1><a href="/content/"><img src="/content/images/logo_uP-273x80.png" alt="BibleBox" width="273" height="80"></a></h1>
							</div>

						<!-- Nav -->
							<nav id="nav">
								<ul>
									<li class="current"><a href="/content/">Inicio</a></li>
									<li>
										<a href="#">Menu</a>
										<ul>
											<li><a href="/content/chat.html">Chat</a></li>
											<li><a href="/content/stats.html">Statistics</a></li>
											<li><a href="/db/contact_data.csv" type="application/octet-stream">ContactData</a></li>
											<li><a href="/content/about.php">About</a></li>
										</ul>
									<li><a href="/content/stats.html">Statistics</a></li>

									</li>
									<li><a href="/controls/net.php" >Net </a> </li>
									<li><a href="/controls/control.php" >Control </a> </li>
								</ul>
							</nav>
					</header>
				</div>

				<div id="banner-wrapper">
					<div id="banner" class="box container" style="padding-bottom: 0px">
						<div class="row">
							<div class="7u 12u(medium)">
									<h3>Returns to control page in 30 sec.</h3>							
							</div>
							<div class="5u 12u(medium)" style="padding-top: 23px;">
			
								<?php 
									echo "Version: " . $_SERVER['VER']."<br>" . $CPUMOD;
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
						<!-- Box large Buttons     "LANGTILE" => "N"    -->
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

									<h4>Set Tiles </h4>
			
										<?php 	
											$langtile = "N";
											$vidtile = "N";
											$audtile = "N";
											$txttile = "N";
											$imgtile = "N";
											$apptile = "N";
											$contile = "N";
											$syntile = "N";
										
											if ($_SERVER["REQUEST_METHOD"] == "POST") {
												if ( $_POST['langtile'] ) {
													$langtile="Y";
												}
												if ( $_POST['vidtile'] ) {
													$vidtile="Y";
												}
												if ( $_POST['audtile'] ) {
													$audtile="Y";
												}
												if ( $_POST['txttile'] ) {
													$txttile="Y";
												}
												if ( $_POST['imgtile'] ) {
													$imgtile="Y";
												}
												if ( $_POST['apptile'] ) {
													$apptile="Y";
												}
												if ( $_POST['contile'] ) {
													$contile="Y";
												}
												if ( $_POST['syntile'] ) {
													$syntile="Y";
												}
											}
$setenv = <<<EOD
setenv.add-environment += ( 
	"LANGTILE" => "$langtile",
	"VIDTILE" => "$vidtile",
	"AUDTILE" => "$audtile",
	"TXTTILE" => "$txttile",
	"IMGTILE" => "$imgtile",
	"APPTILE" => "$apptile",
	"CONTILE" => "$contile",
	"SYNTILE" => "$syntile"
)
EOD;
											$envf = fopen ("/home/pi/conf/etc/lighttpd/settiles_env","w");
											fwrite($envf, $setenv);
											fclose($envf);
											$output = shell_exec("touch /tmp/fixper");
//											while (is_file("/tmp/fixper")){  # wait for this to be serviced
//												sleep(1);
//											}
//												sleep(5);
//												header("Location: http://mpi.local/controls/");
//												die();


										?>
	

								</section>
							</div>

			</div>

			<!-- Footer -->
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
