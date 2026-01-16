<!DOCTYPE HTML>

<?php 

include("/home/pi/www/controls/modctl.php"); 

$RAWSIZE = shell_exec('df -Hl | grep root');
$SIZE = preg_split("/[\s,]+/",$RAWSIZE); 
#$RAWUSBADD = shell_exec('ifconfig usb0');
#$USBADD = preg_split("/[\s,]+/",$RAWUSBADD);
#$RAWLANADD = shell_exec('ifconfig wlan0');
#$WLANADD = preg_split("/[\s,]+/",$RAWLANADD);
#$RAWAPADD = shell_exec('ifconfig uap0');
#$WAPADD = preg_split("/[\s,]+/",$RAWAPADD);
#$RAWFMLNS = shell_exec('wc -l /home/pi/www/db/contact_data.csv');
#$FMLNS = preg_split("/[\s,]+/",$RAWFMLNS);
#$YOURADD = $_SERVER['REMOTE_ADDR'];
$RAWTIME = time();
$SYSTIME = date("Y-m-d H:i",time());
$SYSCLK = preg_split("/[\s,]+/",$SYSTIME);


if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
	// collect value of input field

	if(isset($_POST["do_what"]))
	{
		$COMMAND = $_POST["do_what"];
		if (empty($COMMAND)) 
		{
			    echo "Name is empty";
		} else 
		{
    			echo $COMMAND . "<br>";
			if ($COMMAND == "restore_sel")
			{
	    			$langs = $_POST['lang'];  ///then there are some selected languages
		  		if(empty($langs))
	  			{
	    				echo("You didn't select any languages.");  //or not???
		  		} else 
				{
					$i = count($langs);		//build a restore file
					shell_exec("rm /home/pi/www/db/restdb.csv");
					shell_exec("rm /home/pi/www/db/restgrnMP3.csv");
					shell_exec("rm /home/pi/www/db/restgrnMP4.csv");

//					echo("You selected $i box(es): <br>");
					for($j = 0; $j < $i; $j++) 
					{
//						echo $langs[$j] . "<br>";
						$getlang = "grep ".'"'.$langs[$j].'"'." /media/usb/mpbackup/home/pi/www/db/langlist.csv >> /home/pi/www/db/restdb.csv";
						shell_exec($getlang);
						// Prepare to restore GRN languages
						$getlanggrn = "grep ".'"'.$langs[$j].'.*GRN"'." /media/usb/mpbackup/home/pi/www/5fish/grn-media/grn-progs.MP3 >> /home/pi/www/db/restgrnMP3.csv";
						shell_exec($getlanggrn);
						$getlanggrn = "grep ".'"'.$langs[$j].'.*GRN"'." /media/usb/mpbackup/home/pi/www/5fish/grn-media/grn-progs.MP4 >> /home/pi/www/db/restgrnMP4.csv";
						shell_exec($getlang);
					} // for
				} // if empty $langs else
			} //COMMAND is restore_sel
		} // if empty COMMAND else
	}  //if isset POST
} //if Req_METH

// Prepare to restore GRN languages











?>


<html>
	<head>
		<title>&#x3BCPi Backup</title>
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
									<h3>Backup all content files to USB Memory</h3>							
							</div>
							
						</div>
					</div>
				</div>
                			<!-- Features -->
		
				<div id="features-wrapper" style="padding-top:0em">
					<div class="container">
						<div class="row" style="padding-left:0px">
							<div class="12u 12u(medium)" style="padding-top: 23px;">


								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
								<?php

									if ($COMMAND == "backup"){
									//	$OUT = shell_exec("bkup.sh");
									} else if ($COMMAND == "restore_sel"){
									//	$OUT = shell_exec("restore.sh");
									} else {
										$OUT = "\nNo command found.\n";
										echo nl2br($OUT);
									}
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


