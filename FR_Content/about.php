<!DOCTYPE HTML>
<?php
include("/home/pi/www/controls/modctl.php"); 
include('/home/pi/www/controls/phpqrcode/qrlib.php');
$RAWLANADD = shell_exec('ifconfig wlan0');
$ESSID = shell_exec('iwgetid |sed -e "s/wlan0     E//"');
$WLANADD = preg_split("/[\s,]+/",$RAWLANADD);
$MPSSID = getssid();     
$HOSTNAME = getbbhostname();
$PASSPHRASE = getpassphr();

QRcode::png("http://".$HOSTNAME.".local", "/home/pi/www/content/images/currqrb.png", QR_ECLEVEL_H, 7);  
$err = shell_exec('convert /home/pi/www/content/images/currqrb.png +level-colors "#cc0000", /home/pi/www/content/images/currqr.png');

//WIFI:S:SSID_NAME;H:true;T:WPA;P:PASSWORD;;

//QRcode::png("WIFI:T:nopass;S:".$MPSSID.";;;", "/home/pi/www/content/images/wifiqrb.png", QR_ECLEVEL_H, 7);
if ($PASSPHRASE == "") {
	QRcode::png("WIFI:S:".$MPSSID.";T:nopass;;;", "/home/pi/www/content/images/wifiqrb.png", QR_ECLEVEL_H, 7);
} 
else {
	QRcode::png("WIFI:S:".$MPSSID.";T:WPA;P:$PASSPHRASE;;", "/home/pi/www/content/images/wifiqrb.png", QR_ECLEVEL_H, 7);
}

$err = shell_exec('convert /home/pi/www/content/images/wifiqrb.png +level-colors "#004c99", /home/pi/www/content/images/wifiqr.png');
# Only update ipqr.png if connnected to WLAN
if(strpos($WLANADD[3], "RUNNING") !== false){
	QRcode::png("http://".$WLANADD[8]."/", "/home/pi/www/content/images/ipqr.png", QR_ECLEVEL_H, 7);
}

?>
<html>
	<head>
		<title>A propos</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="stylesheet" href="assets/css/main.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->
	</head>
	<body class="homepage">
		<div id="page-wrapper">

			<!-- Header -->
				<div id="header-wrapper">
					<header id="header" class="container">

						<!-- Logo -->
							<div id="logo">
								<h1><a href="/"><img src="/content/images/logo.png" width="273" height="80" alt="MicroPi"></a></h1>
							</div>

						<!-- Nav -->
							<nav id="nav">
								<ul>
									<li class="current"><a href="/content/">Accueil</a></li>
									<li>
										<a href="#">Contenu</a>
										<ul>
											<li><a href="video.html">Video</a></li>
											<li><a href="audio.html">Audio</a></li>
											<li><a href="text.html">Texte</a></li>
											<li><a href="images.html">Images</a></li>
   											<li><a href="software.html">Logiciel</a></li>
   											<li><a href="/forms/FR_form.php">Contact</a></li>

										</ul>
									</li>
									<li><a href="about.php">A propos</a></li>
								</ul>
							</nav>

					</header>
				</div>

			<!-- Banner -->
				<div id="banner-wrapper">
					<div id="banner" class="box container">
							<div class="7u 12u(medium) important(small)">
								<h3>Vous &ecirc;tes connect&eacute; au MicroPi.</h3>
								L'appereil MicroPi rend les ressources numériques disponibles via un navigateur de Web.
							</div>
							
						</div>
					</div>
				</div>
                
				<div id="banner-wrapper">
					<div class="box container">
						<div class="row">
							<div class="12u 12u(medium) important(small)">
								<!-- Content -->
									<div id="content">
										
											<h2>Qu'est ce que c'est?</h2>
											Le dispositif MicroPi est un site de web portable qui peut être alimenté sur une pile ou sur secteur. Quand vous &ecirc;tes connect&eacute;, vous avez acc&egrave;s aux toutes sortes de fichiers numeriques.
											<p>Vous &ecirc;tes anonynme &agrave; cet appareil. Vous pouvez laisser vos donn&eacute;es au formulaire de contact. Mais cet site ne conserve aucune informations personelles. </p> 
									</div>

							</div>
						</div>
					</div>
				</div>
				<div id="banner-wrapper">
					<div class="box container">
						<div class="row">
							<div class="6u 12u(medium) important(small)">
								<div id="content">
									<h2>Astuces et conseils</h2>
									<h1>Difficult&eacute; a vous connectez?</h1>
										<ul style="list-style-type: circle;">
											<li> &Eacute;tiendre les donn&eacute;s mobiles sur votre téléphone.</li>											
											<li> Connect&eacute; au WiFi.</li>
											<li> Utilizez l'addresse compl&egrave;te "<b>http://<?php echo $HOSTNAME?>.local</b>" ou scannez le code QR sur cette page. </li>

										</ul>
								</div>
							</div>
<!--						</div>
					</div>
				</div>
				<div id="banner-wrapper">
					<div class="box container">
						<div class="row">  -->
							<div class="3u 12u(medium) important(small)">
								<div id="content">
								<?php 
									echo '1. Scannez pour se connecter à WiFi "'. $MPSSID.'":<img src="/content/images/wifiqr.png" />';
								?>
								</div>							
							</div>
							<div class="3u 12u(medium) important(small)">
								<div id="content">
									2. Ouvre la page:<b> http://<?php echo $HOSTNAME ?>.local</b> 
									<img src="/content/images/currqr.png" />
								</div>
							</div>
											
							<?php if(strpos($WLANADD[3], "RUNNING") !== false){
											
							echo '<div class="3u 12u(medium) important(small)">';
							echo '	<div id="content">';
							echo '		Si le téléphone est connecté à WLAN: '. $ESSID.':<img src="/content/images/ipqr.png" />';
							echo '	</div>';						
							}
							?>

								</div>
							</div>
						</div>
					</div>
				</div>

				<div id="banner-wrapper">
					<div class="box container">
						<div class="row">
							<div class="6u 12u(medium) important(small)">
								<div id="content">

										<h1> Parcourir et previsualisez/pre-écoutez les fichiers multimédia . </h1>
										<ul style="list-style-type: circle;">
											<li> Cliquer sur l'icone du fichier (touche rapide en mobile) </li>
											<li>Cliquez avec la droite sur l'icone: <img src="/_h5ai/public/images/ui/download.svg"/> "Téléchargez"  </li>
											<li>Selecctionez "télécharger".</li>
										</ul>
								</div>
							</div>

							<div class="6u 12u(medium) important(small)">
								<div id="content">



										<h1> Télécharger plusieurs fichiers tout à la fois   </h1>
										<ul style="list-style-type: circle;">
											<li> Cochez le(s) dossier(s). </li>
											<li>Cliquez sur l'icone: <img src="/_h5ai/public/images/ui/download.svg"/> "Téléchargez"  </li>
											<li> Les dossiers se telechargent dans un fichier ZIP. </li>
										</ul>
								</div>
							</div>

						</div>
					</div>
				</div>                            
				<div id="banner-wrapper">
					<div class="box container">

						<div class="row">
							<div class="12u 12u(small)" style="padding-top: 23px;">
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
								<h3 style="margin-bottom: 0em;" >Version </h3>
									<?php 
										$SYSTIME = getSystime();
										$CPUMOD = shell_exec('cat /proc/cpuinfo |grep "Model"');
										echo "Firmware Version: " . $_SERVER['VER']."<br> " . $CPUMOD. "<br> SysTime: " . $SYSTIME;
									?>
								</section> 
							</div>  
						
						</div> <!-- class row -->


					</div> <!-- Box Container -->


				</div> <!-- banner wrapper -->

			<!-- Features --><!-- Main --><!-- Footer -->
				<div id="footer-wrapper">
					<footer id="footer" class="container">
						<div class="row">
							<div class="12u">
								<div id="copyright">
									<ul class="menu">
										<li>Le logiciel de projet MicroPi est sous licence GPLv2, voir http://www.gnu.org/licenses/gpl-2.0.html pour plus de détails<a href="/controls/">.</a></li>
										<li>Ce projet emprunte aux ant&eacute;c&eacute;dents, BibleBox - biblebox.org - LibraryBox - librarybox.us - PirateBox - piratebox.cc.
									</ul>
								</div>
							</div>
						</div>
					</footer>
				</div>
			</div>

		<!-- Scripts -->

			<script src="assets/js/jquery.min.js"></script>
			<script src="assets/js/jquery.dropotron.min.js"></script>
			<script src="assets/js/skel.min.js"></script>
			<script src="assets/js/util.js"></script>
			<!--[if lte IE 8]><script src="assets/js/ie/respond.min.js"></script><![endif]-->
			<script src="assets/js/main.js"></script>

	</body>
</html>
