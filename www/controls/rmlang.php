<!DOCTYPE HTML>

<?php 

# Build new 5fish JSON
include("/home/pi/www/controls/mkjson.php");


//$RAWSIZE = shell_exec('df -Hl | grep root');
//$SIZE = preg_split("/[\s,]+/",$RAWSIZE); 

$RAWSIZE = shell_exec('df -Hl | grep root');
if ($RAWSIZE == "") {
	$RAWSIZE = shell_exec('df -Hl | grep mmc');
}
$SIZE = preg_split("/[\s,]+/",$RAWSIZE); 

$time = date('r');
$RAWTIME = time();
$SYSTIME = date("Y-m-d H:i",time());
$SYSCLK = preg_split("/[\s,]+/",$SYSTIME);


?>


<html>
	<head>
		<title>&#x3BCPi Autoload</title>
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
									<li><a href="/controls/autoload.php" >Autoload </a> </li>
								</ul>
							</nav>
					</header>
				</div>

			<!-- Banner -->
				<div id="banner-wrapper">
					<div id="banner" class="box container" style="padding-bottom: 0px">
						<div class="row">
							<div class="7u 12u(medium)">
									<h3>&#x3BCPi Autoload Content</h3>							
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
							<div class="3u 12u(medium)">
						<!-- Box large Buttons-->
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

									<h4>Storage / Almacenamiento </h4>
			
										<?php 	echo "Partition: ".$SIZE[1]."<br> Used: ".$SIZE[2]." - ".$SIZE[4]."<br>Remaining: ".$SIZE[3];   
										flush();
										?>
								</section>
							</div>



		       <div class="12u 12u(medium)">
								<!-- Box -->
						<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
								<?php 	$iso = $_GET["iso_code"]; 
									$name = $_GET["name_strg"];
									$cname = '"'.$name.'"';
#									passthru ("rmlang.sh $iso $cname");
									// shell_exec("/usr/bin/nohup rmlang.sh $iso $cname >/dev/null 2>&1 &");
									$rmout = shell_exec ("rmlang.sh $iso $cname");
									echo $rmout ;
									mkJSON(0);
								?>															
						</section>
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
