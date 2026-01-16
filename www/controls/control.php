<!DOCTYPE HTML>

<?php 
## Modifeid for operation on T95 or Raspberry Pi
include("/home/pi/www/controls/modctl.php"); 

$BBHOSTNAME = getbbhostname();
#$BBSSID = getssid();
#$BBCHANNEL = getchannel();
$RAWSIZE = shell_exec('df -Hl | grep root');
if ($RAWSIZE == "") {
	$RAWSIZE = shell_exec('df -Hl | grep mmc');
}
$SIZE = preg_split("/[\s,]+/",$RAWSIZE); 



$time = date('r');

#$RAWUSBADD = shell_exec('ifconfig usb0');
#$USBADD = preg_split("/[\s,]+/",$RAWUSBADD);
#$RAWLANADD = shell_exec('ifconfig wlan0');
#$WLANADD = preg_split("/[\s,]+/",$RAWLANADD);
#$RAWAPADD = shell_exec('ifconfig uap0');
#$WAPADD = preg_split("/[\s,]+/",$RAWAPADD);
$RAWFMLNS = shell_exec('wc -l /home/pi/www/db/contact_data.csv');
$FMLNS = preg_split("/[\s,]+/",$RAWFMLNS);
#$YOURADD = $_SERVER['REMOTE_ADDR'];
#$RAWTIME = time();
#$SYSTIME = date("Y-m-d H:i",time());
$SYSTIME = getSystime();
$SYSCLK = preg_split("/[\s,]+/",$SYSTIME);
#$MPTZ = shell_exec("timedatectl |grep 'zone' |sed -e 's|.*Time zone: ||'");
$MPTZ = shell_exec("date +%Z");
#$MPTZ = date_default_timezone_get();


# Check for external media
$RAWLSBLK = shell_exec('lsblk -r|grep "part"|grep -e "sd[a-d][1-5]"');
#echo "|".$RAWLSBLK."|";
$CPUMOD = shell_exec('cat /proc/cpuinfo |grep "Model"');
$LINVER = shell_exec('cat /etc/os-release |grep "PRETTY" |sed -e "s|PRETTY_NAME=||" |sed -e "s|\"||g"');
if($CPUMOD == "") {
	$CPUMOD = shell_exec("cat /etc/armbian-release |grep 'BOARD_NAME' |sed -e 's|BOARD_NAME=|Model : |' -e 's|\"||g'");

}

# Find out if Captive portal is on or off 
$filename = "/etc/dnsmasq.conf";
$searchfor = '#address=/#/192.168.50.1';
$fh = fopen($filename, 'r');
$olddata = fread($fh, filesize($filename));
# $sp = strpos($olddata, $searchfor);
if(strpos($olddata, $searchfor) != false) {
           $CP = "Off";
}
else {
          $CP = "On";
}
fclose($fh);

# Build Statistics CSV files
$CSVW = shell_exec('mksqlcsv.sh');
#echo $CSVW;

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
								<h1><a href="/"><img src="/content/images/logo_uP-273x80.png" alt="MicroPi" width="273" height="80"></a></h1>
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
									<li><a href="/content/stats.html">Statistics</a></li>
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
									<h3>Status & Controls / Estatus y Controles</h3>							
							</div>
							<div class="5u 12u(medium)" style="padding-top: 23px;">
			
								<?php 
									echo "Version: " . $_SERVER['VER']."<br>" . $CPUMOD. "<br> OS: " . $LINVER ;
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
						<!-- Box large Buttons-->
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

									<h4>Storage / Almacenamiento </h4>
			
										<?php 	echo "Partition: ".$SIZE[1]."<br> Used: ".$SIZE[2]." - ".$SIZE[4]."<br>Remaining: ".$SIZE[3];   
										flush();
										?>
										<form action="shutdown.php" method=get><button class="button icon fa-arrows-h" type="submit" name="do_what" value="exppart">Expand Root</button></form>
<!--									<h4>External Storage </h4>
									<?php echo $RAWLSBLK ?>
										<form action="shutdown.php" method=get><button class="button icon fa-usb" type="submit" name="do_what" value="mntext">Mount Ext. Part.</button></form>
										<form action="shutdown.php" method=get><button class="button icon fab fa-usb" type="submit" name="do_what" value="umntext">Unmount Ext. Part.</button></form>
-->
								</section>
							</div>


							<div class="6u 12u(medium)" style="padding-top: 20px;">

								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

								<h5>Set System Time</h5>
					<!--				<?php echo "Current Sys Time: ".$SYSTIME. " ".$MPTZ; ?> 
					<			<div id='btime' > </div> -->
									<?php echo "Current Sys Time: ".$SYSTIME ?> 

								<form action="shutdown.php" method=get>
									<input type= "date" / id= "bdate" name="bdate" >
									<input type= "time" / id= "btime" name="btime" >
									<input type= "hidden" id= "tzf" name="tz" >
									<button class="button icon fa-clock-o" type="submit" name="do_what" value="settime" style="padding-left: 0.7em;padding-right: 0.7em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;">Set</button>
								</form>													
								<p id="tz"> . </p> 
								</section>

							</div>
                            
		
							<div class="3u 12u(medium)" style="padding-top: 20px;">

								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

								<h5>Shutdown / Apagar</h5>
								<td><form action="rusure.php" method=get><button class="button icon fa-power-off" type="submit" name="do_what" style="margin-bottom: 8px;" value="shutdown">Shutdown</button></form> </td>
								<td><form action="rusure.php" method=get><button class="button icon fa-sync-alt" type="submit" name="do_what" style="margin-bottom: 8px;" value="restart">Reboot</button></form> </td>
								<td>Wait 2 min. / Espera 2 min.</td>

								</section>

							</div>

  							<div class="4u 12u(medium)" style="padding-top: 20px;">

								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

								<h5>Statistics / Estadisticas </h5>
								<form action="/dl_statistics_display.php" method=get id="stats"><button class="button icon fa-desktop" style="margin-bottom: 10px; type="submit" name="sortOrder" value="DESC" name="sortBy" value="counter">Display</button></form> 
								<a href="/db/downloads.csv" type="application/octet-stream" class="button icon fa-download" style="margin-bottom: 10px;">Download Stats</a>
								<a href="/db/visitors.csv" type="application/octet-stream" class="button icon fa-download" style="margin-bottom: 10px;">Visitor Stats</a>
								<form action="rusure.php" method=get><button class="button icon" type="submit" name="do_what" value="rst_stat">Reset </button></form> 
								</section>
								
							</div>

							<div class="3u 12u(medium)" style="padding-top: 20px;">

								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

								<h5>Contacts / Contactos</h5>
									<?php echo "Form Contacts: ".$FMLNS[0]; ?> 
								<a href="/db/contact_data.csv" type="application/octet-stream" class="button icon fa-download" style="margin-bottom: 8px;">Download</a>
								<form action="rusure.php" method=get><button class="button icon fa-remove-format" type="submit" name="do_what" value="rst_con">Reset</button></form>								
								</section>

							</div>

 				                          <div class="5u 12u(medium)" style="padding-top: 20px;">
								<!-- Box -->
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
								<h4>Language / Idioma</h4>
								Current / Actual: <b><?php echo " ". $_SERVER['LNG'] ?> </b> 
								<form action="shutdown.php" method=get>
									<button class="button icon" type="submit" style="padding-left: 0.7em;padding-right: 0.7em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;" name="do_what" value="eng">English</button>
									<button class="button icon" type="submit" style="padding-left: 0.7em;padding-right: 0.7em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;" name="do_what" value="esp">español</button>
									<button class="button icon" type="submit" style="padding-left: 0.7em;padding-right: 0.7em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;" name="do_what" value="fra">français</button>
									<button class="button icon" type="submit" style="padding-left: 0.7em;padding-right: 0.7em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;" name="do_what" value="bnesp">Buenas Nuevas</button>

								</form> 
								</section>
							</div>


							<div class="3u 12u(medium)" style="padding-top: 20px;">
								
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;" >
								<h5>Change Password </h5>
									<form action="/controls/chpwd.php" method=get>
									<button class="button icon" type="submit" style="padding-left: 0.7em;padding-right: 0.5em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em; " name="do_what" value="ch_pwd">Change Password</button>
									</form>
								</section>
							</div>


							<div class="3u 12u(medium)" style="padding-top: 20px;">

								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

								<h5>Fix Permissions</h5>
								<form action="shutdown.php" method=get><button class="button icon" type="submit" name="do_what" value="fixper">FixPerms</button></form>								
								</section>

							</div>

							<div class="3u 12u(medium)" style="padding-top: 20px;">

								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

								<h5>DLNA Stats</h5>
								<a href="http://<?php echo $_SERVER['SERVER_ADDR'] ?>:8200 " target="_blank" class="button icon fa-desktop" >Display</a>								
								</section>

							</div>


							<div class="3u 12u(medium)" style="padding-top: 20px;">
								
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;" >
								<h5>Reset Device / Borrar todo </h5>
									<form action="rusure.php" method=get>
									<button class="button icon" type="submit" style="padding-left: 0.7em;padding-right: 0.5em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em; background:red;" name="do_what" value="rst_cont">DeleteAll</button>
									</form>
								</section>
							</div>


<!--
							<div class="3u 12u(medium)" style="padding-top: 20px;">

								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

								<h5>Update MicroPi</h5>
								<a href="http://<?php echo $_SERVER['SERVER_NAME'] ?>/controls/update.php" target="_blank" class="button icon fa-level-up" >Update</a>								
								</section>

							</div>

-->


							<div class="3u 12u(medium)" style="padding-top: 20px;">
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
									<h5>Set Debug Mode</h5>
										Debug Mode is: 
										<?php 									
										if (file_exists("/home/pi/www/tmp/debug")) {
											echo ' <b>ON </b><br> <form action="shutdown.php" method=get><button type="application/octet-stream" class="button icon fa-power" type="submit" name="do_what" value="debug_off" style="margin-bottom: 8px;">Disable</a></form>';
										} else {
											echo ' OFF <br> <form action="shutdown.php" method=get><button type="application/octet-stream" class="button icon fa-power" type="submit" name="do_what" value="debug_on" style="margin-bottom: 8px;">Enable</form>';
										}
										 ?> 
								</section>
							</div>


							<div class="3u 12u(medium)" style="padding-top: 20px;">
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

									<form action="settiles.php" method=post>
										<fieldset>
										    <legend>Choose which tiles display:</legend>
										    <div>	
										      <input type="checkbox" id="langtile" name="langtile" value="Y" <?php if ($_SERVER['LANGTILE'] == "Y") {echo "checked"; } ?> >
										      <label for="langtile">Language Tile</label>
										    </div>

										    <div>
										      <input type="checkbox" id="vidtile" name="vidtile" value="Y" <?php if ($_SERVER['VIDTILE'] == "Y") {echo "checked"; } ?> >
										      <label for="langtile">Video Tile</label>
										    </div>

										    <div>
										      <input type="checkbox" id="audtile" name="audtile" value="Y" <?php if ($_SERVER['AUDTILE'] == "Y") {echo "checked"; } ?> >
										      <label for="langtile">Audio Tile</label>
										    </div>
	
										    <div>
										      <input type="checkbox" id="txttile" name="txttile" value="Y" <?php if ($_SERVER['TXTTILE']== "Y") {echo "checked"; } ?> >
										      <label for="langtile">Text Tile</label>
										    </div>

										    <div>
										      <input type="checkbox" id="imgtile" name="imgtile" value="Y" <?php if ($_SERVER['IMGTILE'] == "Y") {echo "checked"; } ?> >
										      <label for="langtile">Images Tile</label>
										    </div>

										    <div>
										      <input type="checkbox" id="apptile" name="apptile" value="Y" <?php if ($_SERVER['APPTILE'] == "Y") {echo "checked"; } ?> >
										      <label for="langtile">Apps Tile</label>
										    </div>

										    <div>
										      <input type="checkbox" id="contile" name="contile" value="Y" <?php if ($_SERVER['CONTILE'] == "Y") {echo "checked"; } ?> >
										      <label for="langtile">Contact Tile</label>
										    </div>

										    <div>
										      <input type="checkbox" id="syntile" name="syntile" value="Y" <?php if ($_SERVER['SYNTILE'] == "Y") {echo "checked"; } ?> >
										      <label for="langtile">Synchro Tile</label>
										    </div>


									</fieldset>
										<button type="submit" name="do_what" value="settiles">Set Tiles</button>
									</form>
								</section>
							</div>









							<div class="5u 12u(medium)" style="padding-top: 20px;">

								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

								<h5>Change Logo</h5>
									
								<form action="shutdown.php" method=get><button type="submitc" name="do_what" value="logo1">1</button> <img style="border:1px solid black; border-radius:5px;"  src="/content/images/logo_uP-273x80.png" width="273" height="80">	</form>					
								<form action="shutdown.php" method=get><button type="submitc" name="do_what" value="logo2">2</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_BB-273x80.png" width="273" height="80">	</form>						
								<form action="shutdown.php" method=get><button type="submitc" name="do_what" value="logo3">3</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_microPi-273x80.png" width="273" height="80"> </form>						
								<form action="shutdown.php" method=get><button type="submitc" name="do_what" value="logo4">4</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_BNouvelles-273x80.png" width="273" height="80"> </form>				
								<form action="shutdown.php" method=get><button type="submitc" name="do_what" value="logo5">5</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_eti-320x69.png" width="320" height="69">	</form>							
								<form action="shutdown.php" method=get><button type="submitc" name="do_what" value="logo6">6</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_pv-273x80.png" width="273" height="80">	</form>	
								<form action="shutdown.php" method=get><button type="submitc" name="do_what" value="logo7">7</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_palvid-273x80.png" width="273" height="80">	</form>	
								<form action="shutdown.php" method=get><button type="submitc" name="do_what" value="logo8">8</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_etiga_80.png" width="273" height="80">	</form>	
								<form action="shutdown.php" method=get><button type="submitc" name="do_what" value="logo9">9</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_etigna_80.png" width="273" height="80">	</form>	
								<form action="shutdown.php" method=get><button type="submitc" name="do_what" value="logo10">10</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_EngageBox-545-160.png" width="273" height="80">	</form>	
								<form action="shutdown.php" method=get><button type="submitc" name="do_what" value="logo11">11</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_EngageBoxB-545-160.png" width="273" height="80">	</form>	

							<!--	<form action="" method=get><input type = "datetime"/><button class="button icon" type="submit" name="do_what" value="settime">Set</button></form>			-->					
						
								</section>

							</div>



<!--							<div class="3u 12u(medium)" style="padding-top: 20px;">
								
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;" >
								<h5>USB Backup / Respaldar USB </h5>
									<form action="bakup.php" method=get>
									<button class="button icon" type="submit" style="padding-left: 0.7em;padding-right: 0.5em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;" name="do_what" value="backup">Backup</button>
									</form>
								</section>
							</div>

-->

						</div>
					</div>
				</div>

			<!-- Footer -->
				<div id="footer-wrapper">
					<footer id="footer" class="container">
						<div class="row">
							<div class="12u">
								<div id="copyright">
									<ul class="menu">
										<li>Rom. 15:21 - µPi ©2018<a href="phpinfo.php"  target="_blank">.</a></li>
									</ul>
								</div>
							</div>
						</div>
					</footer>
				</div>
			</div>

		<!-- Scripts -->



			<script src="/content/assets/js/gettime.js"></script>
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
