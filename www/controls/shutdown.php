<?php 
// /usr/local/bin/shutdown.sh is running in root crontab
// it looks for a file named /tmp/shutdown. When it finds it, it executes shutdown now

$COMMAND = $_GET["do_what"];
$RETURN2 = $_SERVER['HTTP_REFERER'];
$INSTRUCTIONS = "Please Wait";
//$cmd = "touch /tmp/shutdown";
#echo $COMMAND;
$output = " ";
switch ($COMMAND) {
	case "shutdown":
		$output = shell_exec ( "touch /tmp/shutdown" );
		break;
	case "restart":
		$output = shell_exec ( "touch /tmp/restart" );
		break;
	case "exppart":
		$output = shell_exec ( "touch /tmp/exppart" );
		echo "Do not power down until system has rebooted";
		break;
	case "rst_con":
		$output = shell_exec ( "rm /home/pi/www/db/contact_data.csv" );
		$output = shell_exec ( "touch /home/pi/www/db/contact_data.csv" );
		break;
	case "newcert":
		$output = shell_exec ( "touch /tmp/newcert" );
		break;
	case "rst_chat":
		$output = rchat();
		break;
	case "rst_stat":
		$output = shell_exec ( "rm /home/pi/www/db/*.sqlite" );
		break;
	case "PortalOn":
		$output = shell_exec ( "touch /tmp/portalon" );
		break;
	case "PortalOff":
		$output = shell_exec ( "touch /tmp/portaloff" );
		break;
	case "fixper":
		$output = shell_exec ( "touch /tmp/fixper" );
		break;
	case "settime":
		$DATESTR = $_GET["bdate"];
		$TIMESTR = $_GET["btime"];  //date -s "19 APR 2012 11:14:00"//
		$TZ = $_GET["tz"];
		$output = "date -s '".$DATESTR." ".$TIMESTR.":30'\n";
		$datp = fopen("/tmp/bdate", "w");
		$res = date_default_timezone_set("$TZ");
#		echo "RES: ".$res. date_default_timezone_get();
#		fwrite($datp, $output);
#		$output = $output . "timedatectl set-timezone ".$TZ."\n";
		$output = $output . "ln -sf /usr/share/zoneinfo/".$TZ . " /etc/localtime\n";
		fwrite($datp, $output); 
		fclose($datp);
		shell_exec ( "chmod +x /tmp/bdate" ); 
		break;
	case "eng":
			// copy English files to content folder
		$output = shell_exec ( "cp /home/pi/EN_Content/*.* /home/pi/www/content" );
			// make sure that environment variable corresponds to the langauge
		fixenv( "EN" );
		break;
	case "esp":
		$output = shell_exec ( "cp /home/pi/ES_Content/*.* /home/pi/www/content" );
		fixenv( "ES" );
		break;
	case "fra":
		$output = shell_exec ( "cp /home/pi/FR_Content/*.* /home/pi/www/content" );
		fixenv( "FR" );
		break;
	case "bnesp":
		$output = shell_exec ( "cp /home/pi/BN_Content/*.* /home/pi/www/content" );
		fixenv( "ES" );
		break;
	case "wifidis":
		$RETURN2="/controls/net.php";
		$INSTRUCTIONS="<b>Device remains connected until restarted.</b>";
		$output = shell_exec ( "discwifi.sh" );
		break;
	case "logo1":
		$output = shell_exec ( "cp /home/pi/www/content/images/logo_uP-273x80.png /home/pi/www/content/images/logo.png" );
		header('Location: /controls/control.php');
		break;
	case "logo2":
		$output = shell_exec ( "cp /home/pi/www/content/images/logo_BB-273x80.png /home/pi/www/content/images/logo.png" );
		header('Location: /controls/control.php');
		break;
	case "logo3":
		$output = shell_exec ( "cp /home/pi/www/content/images/logo_microPi-273x80.png /home/pi/www/content/images/logo.png" );
		header('Location: /controls/control.php');
		break;
	case "logo4":
		$output = shell_exec ( "cp /home/pi/www/content/images/logo_BNouvelles-273x80.png /home/pi/www/content/images/logo.png  2>&1" );
		header('Location: /controls/control.php');
		break;
	case "logo5":
		$output = shell_exec ( "cp /home/pi/www/content/images/logo_eti-320x69.png /home/pi/www/content/images/logo.png" );
		header('Location: /controls/control.php');
		break;
	case "logo6":
		$output = shell_exec ( "cp /home/pi/www/content/images/logo_pv-273x80.png /home/pi/www/content/images/logo.png" );
		header('Location: /controls/control.php');
		break;
	case "logo7":
		$output = shell_exec ( "cp /home/pi/www/content/images/logo_palvid-273x80.png /home/pi/www/content/images/logo.png" );
		header('Location: /controls/control.php');
		break;
	case "logo8":
		$output = shell_exec ( "cp /home/pi/www/content/images/logo_etiga_80.png /home/pi/www/content/images/logo.png" );
		header('Location: /controls/control.php');
		break;
	case "logo9":
		$output = shell_exec ( "cp /home/pi/www/content/images/logo_etigna_80.png /home/pi/www/content/images/logo.png" );
		header('Location: /controls/control.php');
		break;
	case "logo10":
		$output = shell_exec ( "cp /home/pi/www/content/images/logo_EngageBox-545-160.png /home/pi/www/content/images/logo.png" );
		header('Location: /controls/control.php');
		break;
	case "logo11":
		$output = shell_exec ( "cp /home/pi/www/content/images/logo_EngageBoxB-545-160.png /home/pi/www/content/images/logo.png" );
		header('Location: /controls/control.php');
		break;
	case "wifidown":
		$output = shell_exec ( "touch /tmp/wifidown" );
		break;
	case "wifihi":
		$output = shell_exec ("echo hi >/home/pi/www/tmp/txpower");
		$output = shell_exec ( "setpwr.sh" );
		break;
	case "wifimed":
		$output = shell_exec ("echo med >/home/pi/www/tmp/txpower");
		$output = shell_exec ( "setpwr.sh" );
		break;
	case "wifilo":
		$output = shell_exec ("echo lo >/home/pi/www/tmp/txpower");
		$output = shell_exec ( "setpwr.sh" );
		break;
	case "kioskon":
		$output = shell_exec ("touch /home/pi/www/tmp/kiosk");
		$output = shell_exec ("touch /tmp/kioskst");
		$output = 	exec ("tvon.sh");

#        $output = shell_exec ("touch /tmp/kiosk");
#		$output = shell_exec ( "sudo /home/pi/Kiosk/kio.sh &>/home/pi/www/tmp/vlc" );
#        exec("cvlc --no-osd -f --play-and-exit --sub-source=marq --marq-file /home/pi/Kiosk/text.txt --marq-timeout 0 --marq-x 20 --marq-y 10 --marq-size 16 --marq-color 0xFFFF00 /home/pi/Kiosk/playlist3.m3u");
		break;
	case "kioskoff":
		$output = shell_exec ("rm /home/pi/www/tmp/kiosk");
#		$output = shell_exec ("ps -ef|grep vlc");
#	        $kioproc = preg_split("/[\s,]+/",$output);
#		$output = shell_exec ("kill -n 9 $kioproc[1]");
#		$output = shell_exec ("sudo -u pi killall 9 vlc");
#		$output = shell_exec ("ps -ef|grep vlc");
#	        $kioproc = preg_split("/[\s,]+/",$output);
#		$output = shell_exec ("kill -n 9 $kioproc[1]");
		$output = shell_exec ("touch /tmp/kioskclr");
		break;

	case "kioskclr":
		$output = shell_exec ("touch /tmp/kioskclr");
		break;
	case "rst_cont":
//		$output = shell_exec ("borrar.sh");
		$RETURN2 = "/controls/control.php";
		$output = shell_exec ("touch /tmp/borrar");
		break;
	case "backup":
		$output = shell_exec ("bkup.sh");
		break;
	case "restore":
		$output = shell_exec ("restore.sh");
		break;
	case "format":
		$output = shell_exec ("format.sh");
		header("Location: /controls/backup.php");
		break;
	case "cancel":
		header("Location: /controls/autoload.php");
		break;
	case "getgrn":
		header("Location: /controls/loadgrn3.php");
		break; 
	case "debug_off":
		$output = shell_exec ("rm /home/pi/www/tmp/debug");
		header('Location: /controls/control.php');
		break;
	case "debug_on":
		$output = shell_exec ("touch /home/pi/www/tmp/debug");
		header('Location: /controls/control.php');
		break;
	case "rmvlang":
		header('Location: /controls/rmlang.php?iso_code='.$_GET["iso_code"]."&name_strg=".$_GET["name_strg"]);
		break;
	case "renet":
		$output = shell_exec ("touch /tmp/renet");
		$RETURN2 = "/controls/net.php";
		break;
}
// reset chat box 
function rchat() {
//	$lang = getenv('LNG');
	$lang = $_SERVER['LNG'];
//	console_log($lang);

	switch ($lang) {
		case "ES":
			$output = shell_exec ( "cp /home/pi/ES_Content/reset/* /home/pi/www" );
			break;
		case "EN":
			$output = shell_exec ( "cp /home/pi/EN_Content/reset/* /home/pi/www" );
			break;	
		case "FR":
			$output = shell_exec ( "cp /home/pi/FR_Content/reset/* /home/pi/www" );
			break;
		case "IL":
			$output = shell_exec ( "cp /home/pi/IL_Content/reset/* /home/pi/www" );
			break;	
		return $output;
	}

}

function console_log( $data ){
  echo '<script>';
  echo 'console.log('. json_encode( $data ) .')';
  echo '</script>';
}
// Sets the environment accoring to the chosen language also makes tiles in the new content/sab.html
function fixenv( $LANG ){
	$VER = $_SERVER['VER'];
	$renvp = fopen("/home/pi/conf/etc/lighttpd/env", "w");
	$renv = <<<EOV
setenv.add-environment = ( 
	"VER" => "$VER", 
	"LNG" => "$LANG", 
	"PYTHONPATH" => "/home/pi/www/cgi-bin:/home/pi/www/cgi-bin", 
	"SHOUTBOX_GEN_HTMLFILE" => "/home/pi/www/chat_content.html" , 
	"SHOUTBOX_CHATFILE" => "/home/pi/www/data.pso"
 ) 
EOV;

	fwrite($renvp, $renv);
	fclose($renvp);
	$out = shell_exec ( "mksab.sh" );	#place tiles in new sab.html page
	$output = shell_exec ( "touch /tmp/fixper" ); 
}

?>
<head>
	<head>
		<title>&#x3BCPi </title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
<!--		<meta http-equiv="refresh" content="20;url=/controls/" />  -->
		<meta http-equiv="refresh" content="30;url=<?php echo $RETURN2;?>" />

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
								<h1><a href="/"><img src="/content/images/logo_uP-273x80.png" alt="µPi" width="273" height="80"></a></h1>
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
									<li><a href="/controls/kioskctl.php" >Kiosk Mode </a> </li>
								</ul>
							</nav>
					</header>
				</div>

<div class="container">
	<div class="lb-content">
		<section id="content">
		Current Language <b><?php echo $_SERVER['LNG']; ?> </b><br> 
		<?php 

			echo " <b>".$COMMAND."</b> semaphore sent. Back to: ".$RETURN2;
			echo "<br>".$INSTRUCTIONS."<br>";
			echo "<br>Shell output:-> ".$output."<br> ";

//			echo " ".$DATESTR." ".$TIMESTR;
		?>
		</section>
	</div>
</div>




				<div id="footer-wrapper">
					<footer id="footer" class="container">
						<div class="row">
							<div class="12u">
								<div id="copyright">
									<ul class="menu">
										<li>µPi 2020</li>
									</ul>
								</div>
							</div>
						</div>
					</footer>
				</div>
			</div>


