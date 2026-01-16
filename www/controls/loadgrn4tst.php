<!DOCTYPE html>

<?php 

//loadgrn4.php reads progs2get and downloads GRN program sets mp3, 3gp and either mp4 or v-mp4-low with MP3s in separated driectories accoring to their names.
//https://phpapis.com/php-post-form-with-multiple-input-variables-in-foreach-loop
// foreach ($_POST['entry_id'] as $key => $val) 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // collect value of input field
  $ISO = $_POST['iso'];
//  $RODLIST = $_POST['ROD[]'];
  $dw = $_POST['do_what'];
///  if ($dw == "cancel") {

//	header("Location:http://".$_SERVER['HTTP_HOST']."/controls/autoload.php");
//  }
}
	$al = $_SERVER['HTTP_HOST'];
?>


<html>
	<head>
		<title>&#x3BCPi GRN Load 4</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta http-equiv="Expires" content="-1">
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="icon" href="/content/favicon.ico">
		<link rel="stylesheet" href="/content/assets/css/main.css" />
		<link rel="stylesheet" href="/content/assets/css/structure.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->
		<script type="text/javascript"> var logfile="/tmp/report.html"; var where2 ="/controls/loadgrn5.php";var localhost ="<?php echo $al;?>";</script>  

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
									<li class="current"><a href="/content/">Inicio</a></li>
									<li>
										<a href="#">Menu</a>
										<ul>
											<li><a href="/Shared/text/">Books</a></li>
											<li><a href="/Shared/audio/">Audio</a></li>
											<li><a href="/Shared/video/">Video</a></li>
			                					        <li><a href="/Shared/images/">Images</a></li>
											<li><a href="/Shared/software/">Apps</a></li>
											<li><a href="net.php">Net</a></li>
											<li><a href="/content/chat.html">Chat</a></li>
											<li><a href="/content/stats.html">Statistics</a></li>
											<li><a href="/db/contact_data.csv" type="application/octet-stream">ContactData</a></li>
											<li><a href="/content/about.php">About</a></li>
										</ul>
									</li>
									<li><a href="/controls/autoload.php" >Autoload </a> </li>
									<li><a href="/controls/control.php" >Control </a> </li>
									<li><a href="/controls/net.php" >Net </a> </li>
								</ul>
							</nav>

					</header>
		</div>

<div class="container">
	<div class="lb-content">
		<section id="content">
	<!-- visitor counter -->
			<div id="welcome">
				<div class="container">

					 <div class="12u 12u(medium)">
						
						<section class="box feature">
							<h2> Fetching Programs </h2>
							<br>
							<div id="report"> 
<!--							<div id="shoutbox" class="shoutbox_content" style="overflow:scroll; height:550px; border:1px solid #003366; margin-bottom:0.5em; padding-bottom:3;"></div> 
							<div id="shoutbox" class="shoutbox_content" style="overflow:scroll; height:550px; border:1px solid #003366; margin-bottom:0.5em; padding-bottom:3;"></div> -->

						</section>
					</div>


<?php 








$repage = <<<EOD

				</div> <!-- container -->
			</div> <!-- content -->
</div> <!-- container -->
</body>

	<script type="text/javascript" src="/content/assets/js/jquery-3.6.0.js"></script>
	<script type="text/javascript" src="/content/assets/js/main_report.js"></script> 
	<script type="text/javascript" src="/content/assets/js/bootstrap.min.js"></script>



</html>

EOD;
echo $repage;


?>
