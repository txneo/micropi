<!DOCTYPE HTML>
<html>
	<head>
		<title>Syncro</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="icon" href="favicon.ico">
		<link rel="stylesheet" href="assets/css/main.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->
		<style>
		span.ETICap{color: #2D527C;}
		span.ETILc{color: #0098D2;}

		</style>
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


			<!-- Banner -->
<!--				<div id="banner-wrapper">
					<div id="banner" class="box container">
						<div class="row">
							<div class="7u 12u(small)">
								<h2>Está conectado a <BR><span class="ETICap">E</span><span class="ETILc">n </span><span class="ETICap">T</span><span class="ETILc">u </span><span class="ETICap">I</span><span class="ETILc">dioma</span></h2>   
								Este sitio proporciona archivos videos, audios, textos, y aplicaciones gratis. Explore los archivos y carguelos a su dispositivo.
							</div>
							<div class="5u 12u(small)">
								<ul>
									<li><a href="about.php" class="button big icon fa-info-circle">Acerca de</a></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
-->                
				<div id="banner-wrapper">
					<div class="box container">
						<div class="row">
							<div class="12u 12u(small)">
								<div id="row">
									<section class="widget thumbnails">
										<h3>Biblia con audio syncronizado </h3>
										<div class="grid">
										<div class="row 10%">										
										<?php 
										// Look for SAB directories and if they exist, provide a link button to the first file in the directory
										$llist = array();
										$db = fopen("/home/pi/www/db/langlist.csv","r"); 
										while (($dp = fgetcsv($db, 0, ",")) !== FALSE) {
											$dircont = scandir("/home/pi/www/data/".$dp[0]);
											if ((in_array("sab",$dircont)) && ($dp[2] == "SE") ){
												$sabcont = scandir("/home/pi/www/data/".$dp[0]."/sab/".$dp[0]."/");
												echo '<div class="6u"><a href="/data/'.$dp[0].'/sab/'.$dp[0].'/" class="button icon fa-book">'.$dp[1].'</a></div>';
//												foreach( $sabcont as $chap ) {
//													$ref = substr($chap,4,1);
//													if ((strpos($chap,$dp[0]) !== FALSE) && (preg_match('/[4-6]/',$ref))) {
//														echo '<div class="6u"><a href="/data/'.$dp[0].'/sab/'.$dp[0].'/'.$chap.'" class="button icon fa-book">'.$dp[1].'</a></div>';
//														break;
//													}
//												}
											}
										}
										fclose($db);
										?>
										</div>
									</section>
								</div>
							</div>

<!--							<div class="8u 12u(medium) important(small)">
								
								<div id="content">
									<section class="last">
										<h2>¿<span>Que es</span> <span class="ETICap">E</span><span class="ETILc">n</span><span class="ETICap">T</span><span class="ETILc">u</span><span class="ETICap">I</span><span class="ETILc">dioma</span>?</h2>
										<p>  es un dispositivo que se utiliza para compartir archivos digitales. Conecte su dispositivo a la red wifi, luego navegue las carpetas y archivos disponibles. Puede transmitir audio y video, o descargar los archivos usando su navegador web. En iOS, pruebe el navegador MediaTap, que facilita la descarga de archivos. </p>
										<p> Eres anónimo para este dispositivo. Puede ver que un dispositivo está conectado pero no se transfieren ni retienen datos personales a menos que quiere dejar tus datos de contacto. </p>
									</section>
								</div>
							</div>
-->
						</div>
					</div>
				</div>                            
			<!-- Features --><!-- Main --><!-- Footer -->
				<div id="footer-wrapper">
					<footer id="footer" class="container">
						<div class="row">
							<div class="12u">
								<div id="copyright">
									<ul class="menu">
										<li>El Software Proyecto EnTuIdioma está licenciado bajo GPLv2, ver http://www.gnu.org/licenses/gpl-2.0.html para detalles de la licencia.</li>
										<li>el proyecto toma prestado de los antecendentes BibleBox - http://biblebox.org - LibraryBox - http://librarybox.us/ y PirateBox - https://piratebox.cc/.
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
