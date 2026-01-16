<!DOCTYPE HTML>
<html>
	<head>
		<title>Accueil</title>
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
									<li class="current"><a href="/">Accueil</a></li>
									<li>
										<a href="#">Contenu</a>
										<ul>
											<li><a href="video.html">Video</a></li>
											<li><a href="audio.html">Audio</a></li>
											<li><a href="text.html">Texte</a></li>
											<li><a href="images.html">Images</a></li>
   											<li><a href="software.html">Logiciels</a></li>
   											<li><a href="/forms/FR_form.php">Contact</a></li>

										</ul>
									</li>
									<li><a href="about.php">&Agrave; propos</a></li>
								</ul>
							</nav>

					</header>
				</div>

			<!-- Banner -->
				<div id="banner-wrapper">
					<div id="banner" class="box container">
						<div class="row">
							<div class="12u 12u(small)">
								<p style="text-align:center">Vous êtes connecté au dispositif <img style="vertical-align:sub" height="80" width="273" src="images/logo.png"/> </p>
		
								<h3 style="text-align:center"> T&eacute;l&eacute;charger gratuitement des fichiers de video, audio, texte et logiciels.</h3> 
							</div>
							<div class="12u 12u(small)">
								<ul>
									<li><a href="about.php" style="text-align:center" class="button small icon fa-info-circle">&Agrave; propos</a></li>
								</ul>
							</div>  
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
							echo '			<a href="langue.php" title="fichiers classés par langue" class="image featured"><img src="images/lang-texe.png" alt="classés par langue" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}

							if ($_SERVER['VIDTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '			<a href="video.html" title="fichiers Video" class="image featured"><img src="images/but-vid.png" alt="fichiers Video" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}

							if ($_SERVER['AUDTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '			<a href="audio.html" title="fichiers Audio" class="image featured"><img src="images/but-aud.png" alt="fichiers Audio" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}

							if ($_SERVER['TXTTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '			<a href="text.html" title="fichiers Texte" class="image featured"><img src="images/but-texe.png" alt="fichiers Texte" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}

							if ($_SERVER['IMGTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '			<a href="images.html" title="Images" class="image featured"><img src="images/but-ima.png" alt="Images" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}

							if ($_SERVER['APPTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '		<a href="software.html" title="Fichiers logiciels - applications" class="image featured"><img src="images/but-apps.png" alt="logiciels - apps" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}

							if ($_SERVER['CONTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '		<a href="/forms/FR_form.php" title="Formulaire de Contact" class="image featured"><img src="images/but-cont_en.png" alt="Formulaire de Contact" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}


							if ($_SERVER['SYNTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '		<a href="sab.php" title="Audio et texte synchronisés" class="image featured"><img src="images/but-sync.png" alt="achives texte" /></a>';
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
										<li>Gratuit depuis 2018.</li>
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
