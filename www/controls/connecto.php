<?php 
$RAWTIME = time();
$SYSTIME = date("Y-m-d H:i",time());
$SYSCLK = preg_split("/[\s,]+/",$SYSTIME);
$SSID = $_GET["SSID"];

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
								<h1><a href="/"><img src="/content/images/logo_BB-273x80.png" alt="BibleBox" width="273" height="60"></a></h1>
							</div>
							<div id="logo">
								
								<h1><a href="/"><img src="/content/images/eti_logo-640x138.png" alt="EnTuIdioma" width="280" height="60"></a></h1>
							</div>
							<div id="logo">
								
								<h1><a href="/"><img src="/content/images/logo_BNouvelles-273x80.png" alt="BonneNouvelles" width="280" height="60"></a></h1>
							</div>

						<!-- Nav -->
							<nav id="nav">
								<ul>
									<li class="current"><a href="/content/">Inicio</a></li>
									<li>
										<a href="#">Menu</a>
										<ul>
											<li><a href="/Shared/text/">Books</a></li>
											<li><a href="/Shared/audio/">Audio</a></li>
											<li><a href="/Shared/video/">Video</a></li>
			                					        <li><a href="/Shared/images/">Images</a></li>
											<li><a href="/Shared/software/">Apps</a></li>
											<li><a href="control.php">Controls</a></li>
											<li><a href="/content/chat.html">Chat</a></li>
											<li><a href="/content/stats.html">Statistics</a></li>
											<li><a href="/db/contact_data.csv" type="application/octet-stream">ContactData</a></li>
											<li><a href="/controls/net.php">Net</a></li>
											<li><a href="/content/about.php">About</a></li>
										</ul>
									</li>
									<li><a href="/controls/net.php" >Net </a> </li>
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
							<div class="3u 12u(medium)">
						<!-- Box large Buttons-->
							<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

							<h4>Enter Passphrase for <?php $ssid = $_GET["SSID"]; echo "<i>".$ssid."</i>"; ?></h4>
								<input class="pssphr" style="width: 98%" type="ctext" name="wifipass" placeholder="passphrase" value="passphrase">
								<form action="connect2.php" method=get><button class="button icon fa-unlock" type="submit" name="psph" value="exppart">Connect</button></form>

							</section>
							</div>
             


			<!-- Footer -->
				<div id="footer-wrapper">
					<footer id="footer" class="container">
						<div class="row">
							<div class="12u">
								<div id="copyright">
									<ul class="menu">
										<li>ILV A.C.</li>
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
