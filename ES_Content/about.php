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
		<title>Acerca de</title>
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
								<h1><a href="/content/"><img src="/content/images/logo.png" width="273" height="80" alt="MicroPi"></a></h1>
							</div>

						<!-- Nav -->
							<nav id="nav">
								<ul>
									<li class="current"><a href="/">Inicio</a></li>
									<li>
										<a href="#">Archivos</a>
										<ul>
											<li><a href="video.html">Video</a></li>
											<li><a href="audio.html">Audio</a></li>
											<li><a href="text.html">Libros</a></li>
                                            						<li><a href="images.html">Imagenes</a></li>
     											<li><a href="software.html">Aplicaciones</a></li>
                                            						<li><a href="/forms/ES_form.php">Contacto</a></li>

										</ul>
									</li>
									<li><a href="about.php">Acerca de</a></li>
								</ul>
							</nav>

					</header>
				</div>
				</div>

			<!-- Banner -->
				<div id="banner-wrapper">
					<div id="banner" class="box container">
						<div class="row">  <!-- was class="row"  -->
							<div class="12u 12u(medium) important(small)">
								<div id="content">
									<h3>Estás conectado a un servidor "MicroPi". </h3>
									
								</div>								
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
											<h2>¿Que es MicroPi?</h2>
										<P>Es un dispositivo que se utiliza para compartir archivos digitales. Conecta tu dispositivo a la red wifi, luego navega en las carpetas y archivos disponibles. Micro Pi puede transmitir audio y video o descargar los archivos, para esto se usa tu navegador web. En iOS, prueba el navegador MediaTap, que facilita la descarga de archivos.</p> 
										<p>Eres anónimo para este dispositivo. Puedes ver que un dispositivo está conectado pero no se transfieren ni retienen datos personales a menos que quieras dejar tus datos de contacto.</p>
									</div>

							</div>
						</div>
					</div>
				</div>
				<div id="banner-wrapper">
					<div class="box container">

						<div class="row">	
							<div class="12u 12u(medium) important(small)"> 	
								<div id="content">
									<h2>Consejos de ayuda</h2>
									<h1>¿Problemas para conectarte?</h1>
										<ul style="list-style-type: circle;">
											<li> Asegúrate de usar la URL completa: "<b>http://<?php echo $HOSTNAME?>.local</b>" o escanea el código QR en esta página. </li>
											<li> Apaga los datos móviles de tu celular para acceder a este dispositivo WiFi local.</li>
										</ul>
								</div>
							</div>
							<div class="3u 12u(medium) important(small)">
								<div id="content" class="a">
								<?php 
									echo '1. Conectate a WiFi <br><b>'. $MPSSID.'</b><img src="/content/images/wifiqr.png" />';
								?>
								</div>							
							</div>
							<div class="3u 12u(medium) important(small)">
								<div id="content" class="b"> 2. Entonces, navigue a <br> <b>http://<?php echo $HOSTNAME ?>.local </b>: 
									<img src="/content/images/currqr.png" />
								</div>
							</div>
											
							<?php if(strpos($WLANADD[3], "RUNNING") !== false){
											
							echo '<div class="3u 12u(medium) important(small)">';
							echo '	<div id="content" class="a">';
							echo '		Si el teléfono está conectado a: '. $ESSID.':<img src="/content/images/ipqr.png" />';
							echo '	</div>';
							echo '</div>';
							}
							?>

								
						</div>
						<div class="row">	
							<div class="6u 12u(medium) important(small)"> 	
								<div id="content">
									<h1>Descargar grupos de archivos a la vez</h1> 
										<ul style="list-style-type: circle;">
											<li> Se pueden descargar directorios completos a un solo archivo .ZIP.  </li>
											<li style="list-style-type: circle; margin-left: 2em;"> Toca la palomita azul en la parte superior izquierda hasta que el directorio se vuelva azul. Puedes hacer lo mismo con todos los archivos que desees descargar. </li>
											<li style="list-style-type: circle; margin-left: 2em;">Luego haz clic en el símbolo "Descargar" (Una flecha hacia abajo).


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
										<li>El Software Proyecto EnTuIdioma está licenciado bajo GPLv2, ver http://www.gnu.org/licenses/gpl-2.0.html para detalles de la licencia<a href="/controls/control.php">.</a></li>
										<li>el proyecto toma prestado de los antecendentes BibleBox - http://biblebox.org - LibraryBox - http://librarybox.us/ y PirateBox - https://piratebox.cc/ - Explorador de archivos h5ai https://larsjung.de/h5ai/. 
<div>Iconos por <a href="https://www.flaticon.com/authors/google" title="Google">Google</a> from <a href="https://www.flaticon.com/" title="Flaticon">www.flaticon.com</a></div>									
									</ul>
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
