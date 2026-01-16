<!DOCTYPE HTML>

<?php 

include("/home/pi/www/controls/modctl.php"); 
include("/home/pi/www/controls/phpqrcode/qrlib.php"); 
$time = date('r');
$RAWTIME = time();
$SYSTIME = date("Y-m-d H:i",time());
$SYSCLK = preg_split("/[\s,]+/",$SYSTIME);
$HOSTNAME = getbbhostname();
QRcode::png("http://".$HOSTNAME.".local", "/home/pi/www/content/images/currqr.png", QR_ECLEVEL_H, 4); 
## Make a new basic prolist everytime.
#$OUT = shell_exec("mkprolist.sh");

if(isset($_GET["do_what"])){
	$COMMAND = $_GET["do_what"];
	if ($COMMAND == "kioskon"){
		$OUT = shell_exec("kstr.sh");

	}
	if ($COMMAND == "kioskoff"){
		$OUT = shell_exec("kstp.sh");

	}
	if ($COMMAND == "newprolst"){
# Make new providlist and currprovidlist files from the JSON thing
#		echo "here";
		$OUT = shell_exec("rm /home/pi/Kiosk/PromoVideos/ncurrprovidlist.txt");
		$newlist = $_GET["provid"];
		$plt = fopen("/home/pi/Kiosk/PromoVideos/ncurrprovidlist.txt", 'w');
#		fwrite($plt,$newlist.PHP_EOL);
		fwrite($plt,$newlist);
		fclose($plt);
		$OUT = shell_exec("fixprolst.sh");
	}
	if ($COMMAND == "mkprolist"){
		$OUT = shell_exec("mkprolist.sh");
	}
}

if (isset($_POST["do_what"])){
	$COMMAND = $_POST["do_what"];	
	} else  {
		$COMMAND = "";
		}

if(strcmp($COMMAND, "settext") == 0) {
	$ntext1 = $_POST["newtxt1"];
	$filename = "/home/pi/Kiosk/text1.txt";
	$fh = fopen($filename, 'w');
	fwrite($fh, $ntext1);
	fclose($fh);
}
	if ($COMMAND == "newpromolist"){
# Make new providlist and currprovidlist files from the JSON thing
		$newlist = $_POST["provid"];
		$plt = fopen("/home/pi/Kiosk/PromoVideos/ncurrprovidlist.txt", 'w');
		fwrite($plt,$newlist.PHP_EOL);
		fclose($plt);
	}

$SRCH = "";
if (isset($_POST["srchterm"])) {
	$SRCH = $_POST["srchterm"];
}
#echo $SRCH;
#$VIDCOUNT = exec("mkvidlist.sh $SRCH");
$VIDCOUNT = shell_exec("wc -l /home/pi/Kiosk/videos.txt| awk '{print $1}'");
#$VIDCOUNT = $VIDCOUNT + 0;
intval ( $VIDCOUNT ,10 );

if (isset($_POST["rndcnt"])) {
	$RNDCNT = (int)$_POST["rndcnt"];
}
$SALT = 0;
if (isset ($_POST["salt"])){
	$SALT = (int)$_POST["salt"];
}
$j = 0;
if ($SALT != 0){	#If we're salting promovids, read provids.m3u into variable
#	$OUT = shell_exec("/home/pi/Kiosk/PromoVideos/mkprolist.sh");
#	$OUT = shell_exec("mkprolist.sh");
	$provids = file('/home/pi/Kiosk/PromoVideos/currprovidlist.txt'); 
}

$TYPE = "";

if( isset($_POST["ovr"])) {
	$TYPE = $_POST["ovr"];
	$POSX = $_POST["txtposx"];
	$POSY = $_POST["txtposy"];
	$TEXTCOLOR = $_POST["textcolor"];
	$TEXTSIZE = $_POST["textsize"];
	$IPOSX = $_POST["iposx"];
	$IPOSY = $_POST["iposy"];
	$QPOSX = $_POST["qposx"];
	$QPOSY = $_POST["qposy"];
	$STRTIME = $_POST["strtime"];
	$STPTIME = $_POST["stptime"];
	$SALT = $_POST["salt"];
	$fn = "/home/pi/www/db/kioskparam.txt";

#                0fil 1strtime     2stptime      3salt     4txtsiz       5txtcolor      6txtx     7txty    8iconx    9icony     10qrx      11qry  12qrsize
	$newparm = "," . $STRTIME.",".$STPTIME.",".$SALT.",".$TEXTSIZE.",".$TEXTCOLOR.",".$POSX.",".$POSY.",".$IPOSX.",".$IPOSY.",".$QPOSX.",".$QPOSY.",2".PHP_EOL;

	$STRTIME = $_POST["strtime"];
	$fp = fopen($fn,"w");
	fwrite ($fp,$newparm);
	fclose($fp);
#echo "Type frome last page:|".$TYPE."|";
}

if(strcmp($COMMAND, "mkrand") == 0) {
	set_time_limit(3000);		# set limit of five minutes for long playlists
$STPVLC = shell_exec("rm /home/pi/www/tmp/kiosk");
#	$QPOSX = $_POST["qposx"];
#	$QPOSY = $_POST["qposy"];
#	Update Text display
		$ntext1 = $_POST["newtxt1"];
		$filename = "/home/pi/Kiosk/text1.txt";
		$fh = fopen($filename, 'w');
		fwrite($fh, $ntext1);
		fclose($fh);

	$plt = fopen("/home/pi/Kiosk/kio.sh", 'w');
##	fwrite($plt,"tvon.sh".PHP_EOL."sleep 10".PHP_EOL);
	fwrite($plt,"#!/bin/bash".PHP_EOL."while [ -f /home/pi/www/tmp/kiosk ]".PHP_EOL."do".PHP_EOL);
##	fwrite($plt,"tvon.sh".PHP_EOL."sleep 10".PHP_EOL);
#	Some options moved to ~/.config/vlc/vlcrc 
#	$cmdline = PHP_EOL."if [ -f /home/pi/www/tmp/kiosk ]".PHP_EOL. "then".PHP_EOL."     cvlc -I http --http-port 8080 --http-password 1234 --no-osd --x11-display :0 -f --play-and-exit ";
	$cmdline = PHP_EOL."if [ -f /home/pi/www/tmp/kiosk ]".PHP_EOL. "then".PHP_EOL."     cvlc -I http ";

	$cmdlinep = $cmdline;
	if ($_POST["strtime"]) {
		$STTIME = $_POST["strtime"];
		$cmdline = $cmdline."--start-time ".$STTIME." ";
	}
	if ($_POST["stptime"]) {
		$STPTIME = $_POST["stptime"];
		$cmdline = $cmdline."--stop-time ".$STPTIME." ";
	}
	# Generate random selection of videolines
	$array = range(1,$VIDCOUNT);
	shuffle($array);
	(int)$i = 1;
	if ($VIDCOUNT <= $RNDCNT ) {
		$RNDCNT = $VIDCOUNT;
	}
	while ($i <= $RNDCNT) { 	# make a shell script which plays RNDCNT videos from a random list of all videos found
		$line = 1;		#start with first line in the file
		intval ( $line ,10 );
		$fh = fopen("/home/pi/Kiosk/videos.txt", 'r');
		while (($THISVID = fgets($fh)) !== FALSE) {  # get the nth (random) line of the videos.txt file 
   			if ($line == $array[$i - 1]) {
				$THISVID = trim($THISVID, "\n\r\t");
       				break;
   			}   
			$line++;		   
		}
		fclose($fh);

		if (strcmp($TYPE, "qrcode") == 0) {
			$qrpath = "/home/pi/Kiosk/qr".$i.".png";
			$qsize = $_POST["qsize"];
#			QRcode::png("http://".$HOSTNAME.".local/dl_statistics_counter.php?DL_URL=".$THISVID, $qrpath, QR_ECLEVEL_L, $qsize); 
			QRcode::png("http://".$HOSTNAME.".local/dl.php?DL_URL=".$THISVID, $qrpath, QR_ECLEVEL_L, $qsize); 
#	Some options moved to ~/.config/vlc/vlcrc
#			$cmdterm = "--sub-source=logo --logo-file ".$qrpath." --logo-x=".$QPOSX." --logo-y=".$QPOSY." --logo-opacity 200 --logo-repeat=1 ".'"/home/pi/www'.$THISVID.'"'. PHP_EOL."else".PHP_EOL."        break".PHP_EOL."fi".PHP_EOL.PHP_EOL;			
			$cmdterm = "--sub-source=logo --logo-file ".$qrpath." --logo-x=".$QPOSX." --logo-y=".$QPOSY.' "/home/pi/www'.$THISVID.'" >/dev/null 2>&1'. PHP_EOL."else".PHP_EOL."        break".PHP_EOL."fi".PHP_EOL.PHP_EOL;			

		}

		if (strcmp($TYPE, "text") == 0) {
			$cmdterm = "--sub-source=marq --marq-file /home/pi/Kiosk/text1.txt --marq-x ".$POSX." --marq-y ".$POSY." --marq-size ".$TEXTSIZE." --marq-color ".$TEXTCOLOR." ".'"/home/pi/www'.$THISVID.'" >/dev/null 2>&1'. PHP_EOL."else".PHP_EOL."        break".PHP_EOL."fi".PHP_EOL.PHP_EOL;
		}

		if (strcmp($TYPE, "icon") == 0) {
#	Some options moved to ~/.config/vlc/vlcrc
#			$cmdterm = "--sub-source=logo --logo-file /home/pi/www/content/images/vidlogo.png --logo-x=".$IPOSX." --logo-y=".$IPOSY." --logo-opacity 185 --logo-repeat=1 ".'"/home/pi/www'.$THISVID.'"'. PHP_EOL."else".PHP_EOL."        break".PHP_EOL."fi".PHP_EOL.PHP_EOL;	
			$cmdterm = "--sub-source=logo --logo-file /home/pi/www/content/images/vidlogo.png --logo-x=".$IPOSX." --logo-y=".$IPOSY.' "/home/pi/www'.$THISVID.'" >/dev/null 2>&1'. PHP_EOL."else".PHP_EOL."        break".PHP_EOL."fi".PHP_EOL.PHP_EOL;	

		}
		fwrite($plt, $cmdline.$cmdterm);

#### Salt in promovids

		if ( ($SALT != 0 ) && ( $i % $SALT == 0 ) && (count($provids) != 0)) {

//echo "In Salt ".$i." "." ".( $i % count($provids))." ".$provids[$i % count($provids)]."<br>.";

			$THISPVID = "/home/pi/Kiosk/PromoVideos/".trim($provids[$j]);
			$proterm = '"'.$THISPVID.'"'. PHP_EOL."else".PHP_EOL."        break".PHP_EOL."fi".PHP_EOL.PHP_EOL;
			fwrite($plt, $cmdlinep.$proterm);
			$j = ++$j % count($provids); 
		}

###### End Salting

		$i++;
	}
## If not salting, Add link to promotional videos

if  ($SALT == 0 ) {
#	fwrite($plt,PHP_EOL."cvlc -I http --http-port 8080 --http-password 1234 --no-osd --x11-display :0 -f --play-and-exit ".'"/home/pi/Kiosk/PromoVideos/provids.m3u"'.PHP_EOL);
	fwrite($plt,PHP_EOL."cvlc -I http ".'"/home/pi/Kiosk/PromoVideos/provids.m3u"'.PHP_EOL);

}


fwrite($plt,PHP_EOL."done".PHP_EOL."exit 0". PHP_EOL);
fclose($plt);
# Start Kiosk Mode
$output = shell_exec ("chmod +x /home/pi/Kiosk/kio.sh");
$output = shell_exec ("touch /home/pi/www/tmp/kiosk");
$output = shell_exec ("touch /tmp/kioskst");


}

# Find out if Kiosk is running
$KIOSK = file_exists ("/home/pi/www/tmp/kiosk");

if($KIOSK == false) {
           $KIOSKRUN = "<h3 style='color:red'> Kiosk Mode - Disabled";
}
else {
          $KIOSKRUN = "<h3 style='color:green'> Kiosk Mode - Enabled";
}

# Build string for current playlist 
#$OUT = shell_exec("/home/pi/Kiosk/readkio.sh");
$OUT = shell_exec("readkio.sh"); 


?>


<html>
	<head>
		<title>&#x3BCPi Kiosk</title>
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
									<li><a href="/controls/playlist.php">Playlist</a></li>
									<li><a href="/controls/net.php" >Net </a> </li>
									<li><a href="/controls/control.php" >Control </a> </li>
									<li><a href="/controls/chpwd.php" >Change Password </a> </li>
								</ul>
							</nav>
					</header>
				</div>

			<!-- Banner -->
				<div id="banner-wrapper">
					<div id="banner" class="box container" style="padding-bottom: 0px">
						<div class="row">
							<div class="7u 12u(medium)">
									<?php echo $KIOSKRUN; ?></h3>							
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
						
							<div class="3u 12u(medium)" style="padding-top: 20px;">

								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

								<h5>Kiosk Enable</h5>
								<td><form action="<?php $_PHP_SELF ?>" method = get><button class="button icon fa-play" type="submit" name="do_what" style="margin-bottom: 8px;" value="kioskon">Kiosk On</button></form> </td>
								<td><form action="<?php $_PHP_SELF ?>" method = get><button class="button icon fa-stop" type="submit" name="do_what" style="margin-bottom: 8px;" value="kioskoff">Kiosk Off</button></form> </td>

								<td>Wait 2 min. / Espera 2 min.</td>

								</section>

							</div>

							<div class="3u 12u(medium)" style="padding-top: 20px;">
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

								<h5> Kiosk Control</h5>
								<td><form action="shutdown.php" method=get><button class="button " type="submit" name="do_what" style="margin-bottom: 8px;" value="kioskclr">ClearScreen</button></form> </td>
								<td><form action="http://<?php echo $HOSTNAME ?>.local:8080" target="blank"><button class="button " style="margin-bottom: 8px;" value="kioskclr">Video Control</button></form> </td>

								<td>Wait 2 min. / Espera 2 min.</td>

								</section>

							</div>

							<div class="3u 12u(medium)" style="padding-top: 20px;">
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

								<h5> Create Playlists</h5>
<!--								<td><form action="promolist.php" method=get><button class="button" name="do_what" style="margin-bottom: 8px;" value="mkprolist">Make PromoList A</button></form> </td> -->
								<td><form action="promolist.php" method=get><button class="button" name="do_what" style="margin-bottom: 8px;" value="mkprolista">PromoList A</button></form> </td>

<!--								<td><form action="playlist.php" method=get><button class="button" name="do_what" style="margin-bottom: 8px;" value="nothing">Make Playlist</button></form> </td>  -->

								<td><form action="playlist.php" method=get><button class="button" name="do_what" style="margin-bottom: 8px;" value="A">Playlist A</button></form> </td>
								<td><form action="promolist.php" method=get><button class="button" name="do_what" style="margin-bottom: 8px;" value="mkprolistb">PromoList B</button></form> </td>
								<td><form action="playlist.php" method=get><button class="button" name="do_what" style="margin-bottom: 8px;" value="B">Playlist B</button></form> </td>

<!--								<td><form action="kioskctl.php" method=get><button class="button" name="do_what" style="margin-bottom: 8px;" value="mkprolist">Make PromoList</button></form> </td>   -->

								</section>

							</div>

							<div class="3u 12u(medium)" style="padding-top: 20px;">

								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

								<h5>Set Times</h5>
					<!--			<div id='btime' > </div> -->
								<form action="shutdown.php" method=get>
								<!--	<input type= "date" / id= "tvodate" name="tvodate" >  -->
									<input type= "time" / id= "btime" name="btime" min="00:00" max="23:59" >
									<input type= "hidden" id= "tzf" name="tz" >
									<button class="button icon fa-clock-o" type="submit" name="do_what" value="settime" style="padding-left: 0.7em;padding-right: 0.7em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;"> TVOff</button>
								</form>													
									<form action="shutdown.php" method=get>
								<!--	<input type= "date" / id= "tvodate" name="tvodate" >  -->
									<input type= "time" / id= "btime" name="btime" >
									<input type= "hidden" id= "tzf" name="tz" >
									<button class="button icon fa-clock-o" type="submit" name="do_what" value="settime" style="padding-left: 0.7em;padding-right: 0.7em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;"> PL-A</button>
								</form>
								<form action="shutdown.php" method=get>
								<!--	<input type= "date" / id= "tvodate" name="tvodate" >  -->
									<input type= "time" / id= "btime" name="btime" >
									<input type= "hidden" id= "tzf" name="tz" >
									<button class="button icon fa-clock-o" type="submit" name="do_what" value="settime" style="padding-left: 0.7em;padding-right: 0.7em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;"> PL-B</button>
								</form>	
	
	
	
	
	
	
	
	
								<p id="tz"> . </p> 
								</section>

							</div>







							<div class="12u 12u(medium)" style="padding-top: 20px;">
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
									<h5>Current Promolist</h5>
								<?php  
									$filename = "/home/pi/Kiosk/PromoVideos/currprovidlist.txt";
									$fh = fopen($filename, 'r');
									$ln = 1;
									if ($fh) {
									    while (($line = fgets($fh)) !== false) {
									       echo $ln.". ".$line."<br>\n";
										$ln++;
									    }

									    fclose($fh);
									} else {
									    // error opening the file.
									} 
								?>	
								</section>
							</div> 


							<div class="12u 12u(medium)" style="padding-top: 20px;">
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
									<h5>Current Playlist</h5>
								<?php  
									$filename = "/home/pi/Kiosk/currkio.txt";
									$fh = fopen($filename, 'r');
									$ln = 1;
									if ($fh) {
									    while (($line = fgets($fh)) !== false) {
									       echo $ln.". ".$line."<br>\n";
										$ln++;
									    }

									    fclose($fh);
									} else {
									    // error opening the file.
									} 
?>	
								</section>
							</div> 




<!--							<div class="12u 12u(medium)" style="padding-top: 20px;">
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">


								</section>

						</div>
					</div>
				</div>   -->

			<!-- Footer -->
				<div id="footer-wrapper">
					<footer id="footer" class="container">
						<div class="row">
							<div class="12u">
								<div id="copyright">
									<ul class="menu">
										<li>µPi 2020.</li>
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
