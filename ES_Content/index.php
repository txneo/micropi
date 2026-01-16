<!DOCTYPE HTML>
<html>
	<head>
		<title>Inicio</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="icon" href="favicon.ico">
		<link rel="stylesheet" href="assets/css/main.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->

<!--    For Chat?       
	<link rel="stylesheet" href="css/bootstrap.css">
	<link rel="stylesheet" href="css/bootstrap-theme.css">
	<link rel="stylesheet" href="css/font.css">
	<link rel="stylesheet" href="css/structure.css">
-->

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
				<div id="banner-wrapper">
					<div id="banner" class="box container">
						<div class="row">
							<div class="12u 12u(small)">
								<h2>¡Bienvenido!</h2>
								<p style="text-align:center">Est&aacute;s conectado a <img style="vertical-align:sub" height="80" width="273" src="images/logo.png"/> </p>
							
								<h3 style="text-align:center"> Descarga archivos de video, audio, texto y aplicaciones gratis.</h3> 
							
							</div>
						</div>
							<div class="12u 12u(small)">
								<ul>
									<li><a href="about.php" style="text-align:center" class="button small icon fa-info-circle">Acerca de</a></li>
								</ul>
							</div>  



					</div>
				</div>
 
 
 
 
 
 
 
 
 
 
 
 
 			<!-- Features -->
				<div id="features-wrapper">
					<div class="container">
						<div class="row"> <!-- Box large Buttons-->
						<?php
							if ($_SERVER['LANGTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '			<a href="langue.php" title="archivos clasificados por idioma" class="image featured"><img src="images/idioma.png" alt="por idiomas" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}

							if ($_SERVER['VIDTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '			<a href="video.html" title="Archivos Video" class="image featured"><img src="images/but-vid.png" alt="Archivos Videos" /></a> ';
							echo '		</section>  ';
							echo ' </div>';
							}

							if ($_SERVER['AUDTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '			<a href="audio.html" title="Archivos audio" class="image featured"><img src="images/but-aud.png" alt="Archivos audios" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}

							if ($_SERVER['TXTTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '			<a href="text.html" title="Archivos texto" class="image featured"><img src="images/but-texto.png" alt="Archivos textos" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}

							if ($_SERVER['IMGTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '			<a href="images.html" title="Imagenes" class="image featured"><img src="images/but-ima_es.png" alt="Imagenes" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}

							if ($_SERVER['APPTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '			<a href="software.html" title="archivos de programas y apps" class="image featured"><img src="images/but-apps.png" alt="Software apps" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}

							if ($_SERVER['CONTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '			<a href="/forms/ES_form.php" title="formulario de contacto" class="image featured"><img src="images/but-cont_es.png" alt="Deja tus contactos" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}


							if ($_SERVER['SYNTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '		<a href="sab.php" title="Audio y texto sincronizados" class="image featured"><img src="images/but-sync.png" alt="Archivos textos" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}

							?>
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
										<li>Gratuito desede 2018.</li>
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


	<script src="assets/js/files-top.js"></script>
	<script src="assets/js/vc_tally.js"></script>


	</body>
</html>
