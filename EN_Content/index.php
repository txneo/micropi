<!DOCTYPE HTML>
<html>
	<head>
		<title>Home</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="stylesheet" href="assets/css/main.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->

		<style>
		span.ETICap{
				color: #CEE8FA;
				padding:0;		
		}


		}
		span.ETILc{
				padding:0;	
				color: #2D527C;					
		}
		</style>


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
									<li class="current"><a href="/">Home</a></li>
									<li>
										<a href="#">Files</a>
										<ul>
											<li><a href="video.html">Video</a></li>
											<li><a href="audio.html">Audio</a></li>
											<li><a href="text.html">Text</a></li>
											<li><a href="images.html">Images</a></li>
   											<li><a href="software.html">Software</a></li>
   											<li><a href="/forms/EN_form.php">Contact</a></li>

										</ul>
									</li>
									<li><a href="about.php">About</a></li>
								</ul>
							</nav>

					</header>
				</div>

			<!-- Banner -->
			<div id="banner-wrapper">
					<div id="banner" class="box container">
						<div class="row">
							<div class="12u 12u(small)">
<!--								<p><span class="ETILc">You are connected to </span><span class="ETICap">M</span><span class="ETILc">icro</span><span class="ETICap">P</span><span class="ETILc">i</span>.</p>     -->
								<p style="text-align:center">You are connected to <img style="vertical-align:sub" height="80" width="273" src="images/logo.png"/> </p>
								<h3 style="text-align:center">Explore the categories below to discover free content.</h3>
							</div>

						</div>
						<div class="12u 12u(small)">
							
								<a href="about.php" style="text-align:center" class="button small icon fa-info-circle">About</a>
							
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
							echo '			<a href="langue.php" title="Flies sorted by language" class="image featured"><img src="images/language.png" alt="por idiomas" /></a>  ';
							echo '		</section>  ';
							echo ' </div>';
							}

							if ($_SERVER['VIDTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '			<a href="video.html" title="Video files" class="image featured"><img src="images/but-vid.png" alt="Video files" /></a> ';
							echo '		</section>  ';
							echo ' </div>';
							}

							if ($_SERVER['AUDTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '			<a href="audio.html" title="Audio files" class="image featured"><img src="images/but-aud.png" alt="Audio files" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}

							if ($_SERVER['TXTTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '			<a href="text.html" title="Text files" class="image featured"><img src="images/but-tex.png" alt="Text files" /></a>';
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
							echo '			<a href="software.html" title="Software & Apps" class="image featured"><img src="images/but-apps.png" alt="Software apps" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}

							if ($_SERVER['CONTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '			<a href="/forms/EN_form.php" title="Leave contact info & messages for operator" class="image featured"><img src="images/but-cont_en.png" alt="Contact Form" /></a>';
							echo '		</section>  ';
							echo ' </div>';
							}


							if ($_SERVER['SYNTILE'] == "Y") {
							echo '<div class="3u 12u(small)">';
							echo '		<section class="box feature"> ';
							echo '			<a href="sab.php" title="Synchronized text & audio" class="image featured"><img src="images/but-sync.png" alt="Synchronized text & audio" /></a>';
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
										<li>µPi | free since 2018</li>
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
