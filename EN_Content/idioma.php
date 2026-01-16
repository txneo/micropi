<!DOCTYPE HTML>
<html>
	<head>
		<?php $str = $_GET["string"]; 
		      $lng = $_GET["lang"];?>
		<title><?php echo $lng; ?></title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="icon" href="favicon.ico">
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
								<h1><a href="langue.php"><img src="/content/images/logo.png" width="273" height="80" alt="MicroPi"></a></h1>
							</div>
							<div id="logo">
								<h2 style="margin: auto; text-align: center;"> <?php echo $str; ?> </h2>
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
											<li><a href="text.html">Books</a></li>
			<!--								<li><a href="images.html">Imagenes</a></li>  -->
   											<li><a href="software.html">Applications</a></li>
											<li><a href="/forms/ES_form.php">Contact</a></li>
										</ul>
									</li>
									<li><a href="about.php">About</a></li>
								</ul>
							</nav>

					</header>
				</div>
                
           <!-- iFrame view of folders - recommend h5ai view -->     
         		<div id="banner-wrapper">
     	 			<div id="banner" class="box container">
                    	<div class="row">
            				<iframe width="100%" height="800" src="/data/<?php echo $lng; ?>"></iframe>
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
										<li>©µPi - Your Free File Distribution Solution since 2018.</li>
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
