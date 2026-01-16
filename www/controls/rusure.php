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

			<!-- Banner -->
				<div id="banner-wrapper">
					<div id="banner" class="box container" style="padding-bottom: 0px">
						<div class="row">
							<div class="7u 12u(medium)">
									<h3>Are you sure?</h3>							
							</div>
							<div class="5u 12u(medium)" style="padding-top: 23px;">
			
								<?php switch ($COMMAND) {
									case "shutdown":
										$text = "Shutdown Device??";
										break;
									case "restart":
										$text = "Reboot Device?";
										break;
									case "rst_con":
										$text = "Reset Contact Data?";
										break;
									case "rst_stat":
										$text = "Reset Statistics?";
										break;
									case "kioskon":
										$text = "Start Kiosk Mode?";
										break;
									case "kioskoff":
										$text = "Stop Kiosk Display?";
										break;
									case "rst_cont":
										$text = "Delete ALL Content - Reset Device - This cannot be undone.";
										break;
									case "backup":
										$text = "Backup to USB?";
										break;
									case "restore":
										$text = "Restore from USB?";
										break;
									case "format":
										$text = "Reformat USB? - All files will be erased. This cannot be undone.";
										break;
									case "rmvlang":
										$iso = $_GET["iso_code"];
										$name = $_GET["name_strg"];
										$text = "Delete Language - All files related to ISO Code <span style='text-transform: uppercase; font-weight: bold; color: #FF0000;'>".$iso."</span> will be deleted. <br>This cannot be undone.";
										break;

									}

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

									<h4><?php echo $text ?> </h4>
			
										<?php 	
										?>
										<form action="shutdown.php" method=get><button class="button icon fa-thumbs-up" type="submit" name="do_what" value=<?php echo "$COMMAND" ?> >Yes</button>
										<input type="hidden" id="iso_code" name="iso_code" value="<?php echo $iso;?>">
										<input type="hidden" id="name_strg" name="name_strg" value="<?php echo $name;?>">
										</form>
										<form action="control.php" method=get id="stats"><button class="button icon fa-thumbs-down" type="submit" name="sortOrder" value="DESC" name="sortBy" value="counter">No </button></form> 
	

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
