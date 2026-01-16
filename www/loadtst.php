<!DOCTYPE HTML>

<html>
	<head>
		<title>&#x3BCPi Autoload Results</title>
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
									<li><a href="/controls/autoload.php" >Autoload </a> </li>

								</ul>
							</nav>
					</header>
				</div>

			<!-- Banner -->
								<?php 	$iso = $_GET["iso_code"]; 
									$iso = trim($iso);
									$name = $_GET["name_strg"];
									$name = trim($name);
									$cname = '"'.$name.'"';

									$RAWSIZE = shell_exec('df -Hl | grep root');
									$SIZE = preg_split("/[\s,]+/",$RAWSIZE); 
									$SYSTIME = date("Y-m-d H:i",time());
									$SYSCLK = preg_split("/[\s,]+/",$SYSTIME);
									// shell_exec("/usr/bin/nohup clonese.sh $iso $cname >/dev/null 2>&1 &");
//								?>															

	<!--		</div> -->

<!-- <a href="/db/" . $iso . "_clonese.log"  type="application/octet-stream" class="button icon " style="margin-bottom: 8px;">Download</a>  -->

				<div id="banner-wrapper">
					<div id="banner" class="box container" style="padding-bottom: 0px">
						<div class="row">
							<div class="7u 12u(medium)">
									<h3>&#x3BCPi Autoload Results </h3>							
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
		<!--					<div class="3u 12u(medium)">	
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

									<h4>Storage / Almacenamiento </h4>
			
										<?php 	echo "Partition: ".$SIZE[1]."<br> Used: ".$SIZE[2]." - ".$SIZE[4]."<br>Remaining: ".$SIZE[3];   
										flush();
										?>
								</section>
							</div>  -->



		       <div class="12u 12u(medium)">
								<!-- Box -->
				<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
					<H4>Autoload Results for <?php echo $iso . " -- " . $name;?></H4>	
					<textarea id="log" cols="120" rows="20"  > 
					
					<?php

									
					if(isset($_GET["youtube"])){
						$yt = $_GET["youtube"];
					} else { 
						$yt = "n"; 
					}
					if(isset($_GET["ilvmexico"])){
						$ilv = $_GET["ilvmexico"];
					} else { 
						$ilv = "n"; 
					}
					
//					$out = shell_exec ("clonesef.sh $iso $cname $yt");
//					$out = system ("clonesef.sh $iso $cname $yt $ilv &");

					$a = popen("ping -c 50 192.168.0.1", "r");  // & not required, popen forks command by default
					while($b = fgets($a, 2048)) {
						echo $b."\n";
//						ob_flush();flush();
						ob_flush();
						flush();
					} 
					pclose($a);

//					passthru ("clonesef.sh $iso $cname $yt");
//					echo nl2br($out);
//					$fn = $iso . '_clonese.log';
//					echo $out;
//					$NoFiles = shell_exec("grep Downloaded /home/pi/www/db/$fn |sed -e 's*B/s)*B/s)<br>*g'");
//					echo "<p>" . $NoFiles . "</p>" ;
					?>


					</textarea>  	
<!--					<iframe src="/db/<?php echo $fn ?>" frameborder="0" style="overflow:hidden;width:100%" width="100%" frameborder="0" scrolling="no" onload="resizeIframe(this)"></iframe>  -->
					<a href="/db/<?php echo $fn ; ?>" download="<?php echo $fn ; ?>" type="application/octet-stream" class="button icon " style="margin-bottom: 8px;">Download logfile</a>'
				
				</section>								
			</div>


		<!-- Scripts -->

<!--			<script src="/content/assets/js/sholog.js"></script> -->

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
