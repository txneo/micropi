<!DOCTYPE HTML>

<?php 
include("/home/pi/www/controls/modctl.php");
 
//$RAWSIZE = shell_exec('df -Hl | grep root');
//$SIZE = preg_split("/[\s,]+/",$RAWSIZE); 

$RAWSIZE = shell_exec('df -Hl | grep root');
if ($RAWSIZE == "") {
	$RAWSIZE = shell_exec('df -Hl | grep mmc');
}
$SIZE = preg_split("/[\s,]+/",$RAWSIZE); 
// get second time in non-"human" mode to calculate remaining space
$RAWSIZE = shell_exec('df | grep root');
if ($RAWSIZE == "") {
	$RAWSIZE = shell_exec('df | grep mmc');
}
$CSIZE = preg_split("/[\s,]+/",$RAWSIZE);

$time = date('r');
$RAWTIME = time();
$SYSTIME = getSystime();
# Find out if Captive portal is on or off 
$CP = getportal();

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
								<h1><a href="/"><img src="/content/images/logo_uP-273x80.png" alt="µPi" width="273" height="80"></a></h1>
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
									<li><a href="/controls/control.php">Control</a></li>
									<li><a href="/controls/net.php" >Net </a> </li>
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

						<div class="row" >
		       					<div class="4u 12u(medium)"> 
								<!-- Box -->
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
									<H4><a href="https://scriptureearth.org" target="_blank">Scripture Earth</a></H4> 
									<p>Clones a language from Scripture Earth</p>	
									<form action="/loadse.php" method=get> <p>ex: <i>zaw - Zapoteco de Mitla</i></b></p> 
<!--										<form action="/loadsenew.php" method=get> <p>ex: <i>zaw - Zapoteco de Mitla</i></b></p>   -->

									<input style="width: 25%" class="code" type="ctext" name="iso_code"	placeholder="ISO_code" value="" maxlength="3"> 
									<input style="width: 65%"class="com_name" type="ctext" name="name_strg" placeholder="Common Name" value=""> <p><i></i></b>
									<input type="checkbox" id="youtube" name="youtube" value="y">
									<label for="youtube"> Get associated YouTube videos </label><br>
									<input type="checkbox" id="ilvmexico" name="ilvmexico" value="y">
									<label for="ilvmexico"> Get literacy materials from ilvmexico.org </label>
									<?php if(strpos($CP,"Off") !== false ){
											echo "<button class=\"button icon fa-cloud-download\" type=\"submit\" name=\"psph\" value=\"exppart\">Clone SE</button>";
										} else {
											echo "<h4 style='color:red'> Disable Captive Portal to enable loading.</h4>";
										}
									?>
									</form>
								</section>
							</div>

		       					<div class="4u 12u(medium)">
								<!-- Box -->
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
									<H4>Global Recordings Network</H4> 

									<p>Provide ISO Code or GRN Language (ROD) Code</p>	

									<form action="/controls/loadgrn2.php" method=get> 
										<input style="width: 25%" class="code" type="ctext" name="iso_code"	placeholder="ISO_code" value="" maxlength="3"> 
										<input style="width: 25%" class="code" type="ctext" name="grn_code"	placeholder="ROD_code" value="" maxlength="6"> 
<!--
										<input style="width: 65%"class="com_name" type="ctext" name="name_strg" placeholder="Common Name" value=""> <p><i></i></b>  -->
									<?php if(strpos($CP,"Off") !== false ){
										echo "<button class=\"button icon fa-cloud-download\" type=\"submit\" name=\"psph\" value=\"exppart\">Download GRN</button>";
									} else {
										echo "<h4 style='color:red'> Disable Captive Portal to enable loading.</h4>";
									}
									?>
<!--										<button class="button icon fa-cloud-download" type="submit" name="psph" value="exppart">Download GRN</button>  -->
									</form>
								</section>
							</div>
					       		<div class="4u 12u(medium)">
								<!-- Box -->
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
									<H4>Remove Language from device</H4> 
									<p> All files matching the entered ISO will be deleted.</p>	
<!--									<form action="rmlang.php" method=get>  <p>ex: <i>zaw - Zapoteco de Mitla</i></b></p>  -->
									<form action="rusure.php" method=get>  <p>ex: <i>zaw - Zapoteco de Mitla</i></b></p>

										<input style="width: 25%" class="code" type="ctext" name="iso_code"	placeholder="ISO_code" value=""> 	
										<input style="width: 65%"class="com_name" type="ctext" name="name_strg" placeholder="Common Name" value="">
										<button class="button icon fa-remove" style="background:red;" type="submit" name="do_what" value="rmvlang">Delete Language</button>
									</form>
								</section>
							</div>

						</div>
						<div class="row" >
		       				<div class="3u 12u(medium)">

								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
									<h4>Storage / Almacenamiento </h4>
			
										<?php
										 echo "Partition: ".$SIZE[1]."<br> Used: ".$SIZE[2]." - ".$SIZE[4]."<br>Remaining: ".$SIZE[3];   
										 if ( ($CSIZE[3] < 1000000) || ($CSIZE[4] > 90)) {
										 	echo "<br><font color='red'> Warning remaining space critical! </font>";
										 	}
										
										flush();
										?>
								<!--	<h5>Captive Portal</h5> -->
									<p> Captive Portal State:<b> 
									<?php echo $CP."</b></p>"; 
										if ($CP == "Off") {
											echo '<form action="shutdown.php" method=get><button class="button icon" type="submit" name="do_what" style="margin-bottom: 8px;" value="PortalOn">Portal On</button></form> ';
										} else {
											echo '<form action="shutdown.php" method=get><button class="button icon" type="submit" name="do_what" style="margin-bottom: 8px;" value="PortalOff">Portal Off</button></form> ';
										}
									?>
								</section>
							</div>
					       	<div class="9u 12u(medium)">
								<!-- Box -->
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
									<H4>Current Installs</H4> 
									<table>
									<tr style="background-color:#d0d0d0"><td>ISO</td><td>Language</td><td>ROD Code</td><td>Source</td><td>Size</td></tr>
									<?php 
									$row = 1;
									if (($fh = fopen("/home/pi/www/db/langlist.csv", "r")) !== FALSE ){
										while (($data = fgetcsv($fh, 1000, ",")) !== FALSE) {
	        									$num = count($data);
	        									$row++;
											$fnUC = $data[0]."_clone".$data[2].".log";
											$fn = strtolower($fnUC);
	        									echo "<tr><td><a href=\"/db/$fn\" download=\"$fn\" type=\"application/octet-stream\">".$data[0]." </td><td>".$data[1]." </a></td><td> - </td><td> ".$data[2]." </td><td> ";
											if ($data[2] == "SE" ){
					//							$duc = "du -s -B M /home/pi/www/data/".$data[0];
					//							$dur = shell_exec($duc);
					//							$siz = preg_split("/[\s,]+/",$dur);
					//							echo $siz[0]."</td></tr>"; 
					
												$COMMAND = "cat /home/pi/www/db/".$data[0]."_clonese.log |sed -e 's|\] ->.*$||' -e 's|^.* \[||' -e 's|[0-9]*/||' | awk 'BEGIN{sum=0} {sum+=$1} END {print sum/1024/1024}'";
												$output = shell_exec($COMMAND);
												echo $output." MB</td></tr>";

						}
											else {
												$COMMAND = "cat /home/pi/www/db/".$data[0]."_clonegrn.log |sed -e 's|\] ->.*$||' -e 's|^.* \[||' -e 's|[0-9]*/||' | awk 'BEGIN{sum=0} {sum+=$1} END {print sum/1024/1024}'";
												$output = number_format(floatval(shell_exec($COMMAND)),2,".",",");
												echo $output." MB</td></tr>";
											}
	    									}
	    								fclose($fh);
									}
									?>
									</table>
								</section>
							</div>

					</div> <!-- row -->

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
