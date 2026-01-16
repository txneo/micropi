<?php 
$RAWTIME = time();
$SYSTIME = date("Y-m-d H:i",time());
$SYSCLK = preg_split("/[\s,]+/",$SYSTIME);
#$SSID = $_GET["psph"];


$opass = $_GET["opass"];
$password = $_GET["password"];
$filename = "/home/pi/conf/etc/lighttpd/.lighttpdpassword";
$fh = fopen($filename, 'r');
#$ocreds = fread($fh,10000);
$ocreds = fgets($fh,1000);
fclose($fh);
$ocred = preg_split("/:/",$ocreds);
$ospass = trim($ocred[1]);


?>
<html>
	<head>
		<title>&#x3BCPi Change Password</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta http-equiv="Expires" content="-1">
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="icon" href="/content/favicon.ico">
		<link rel="stylesheet" href="/content/assets/css/main.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->

	</head>




<style>
    .chpwd-wrapper{
        width: 100%;
    }
    .chpwd-wrapper form{
/*        background-color: #ffc; 
        border: 1px solid #cc9;  */
        padding: 10px;
        font-family: verdana;
        width: 90%;
        font-size: 1em;
    }
    .field-wrapper{
        margin: 2px 0 2px 0;
        padding: 0;
    }
    .chpwd-wrapper label{
        float: left;
        text-align: right;
        margin: 0 5px 0 0;
        width: 30%;
    }
    .chpwd-wrapper input{
        width: 200px;
        border: 3px solid #444444;
    }
    .confirm-message{
        margin: 10;
        padding: 10;
        font-size: 1em;
    }
</style>

	<body  class="homepage">
		<div id="page-wrapper">

			<!-- Header -->
				<div id="header-wrapper" style="padding-top: 1em;padding-bottom: 0em;"">
					<header id="header" class="container" style="margin-bottom: 1em;">

						<!-- Logo -->
							<div id="logo">
								<h1><a href="control.php"><img src="/content/images/logo_uP-273x80.png" alt="MicroPi" width="273" height="80"></a></h1>
							</div>
						<!-- Nav -->
							<nav id="nav">
								<ul>
									<li class="current"><a href="/content/">Inicio</a></li>
									<li>
										<a href="#">Menu</a>
										<ul>
											<li><a href="/Shared/text/">Books</a></li>
											<li><a href="/Shared/audio/">Audio</a></li>
											<li><a href="/Shared/video/">Video</a></li>
			                					        <li><a href="/Shared/images/">Images</a></li>
											<li><a href="/Shared/software/">Apps</a></li>
											<li><a href="control.php">Controls</a></li>
											<li><a href="/content/chat.html">Chat</a></li>
											<li><a href="/content/stats.html">Statistics</a></li>
											<li><a href="/db/contact_data.csv" type="application/octet-stream">ContactData</a></li>
											<li><a href="/controls/control.php">Controls</a></li>
											<li><a href="/content/about.php">About</a></li>
										</ul>
									</li>
									<li><a href="/controls/net.php" >Net </a> </li>
								</ul>
							</nav>

					</header>
		</div>

			<!-- Banner -->
				<div id="banner-wrapper">
					<div id="banner" class="box container" style="padding-bottom: 0px">
						<div class="row">
							<div class="7u 12u(medium)">
									<h3></h3>							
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
						<div class="row" style="padding-left:0px">
							<div class="5u 12u(medium)">
							<?php   
								# echo "stored old password: |".$ospass."|<br> recieved old password: |".$opass."|  ".strcmp( $ospass, $opass ) ; 
								if ( (strcmp( $ospass, $opass )) == 0 ) {
									echo "<br>Password will be changed! <BR> Wait two minutes.<BR><a href='control.php' >Return to Control Page</a>";
									shell_exec("newpass.sh $opass $password");
									} else {
									echo "<br>Former password not correct - Password Not Changed.<BR> <a href='chpwd.php' >Try Again</a>";
									}
							?>
							</div>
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


<!--	<script src="/content/assets/js/files-top.js"></script>
	<script src="/content/assets/js/vc_tally.js"></script>  -->


































	</body>
</html>
