<?php

/********************************

    HTML Generation function for PHP-Download-Counter Statistics

    will be called by dl_statistics_display.php with an 

	
$result = array  (
		array ( 'url' => "/Shared/......" , "counter" => 4 ),
		array ( 'url' => "/Shared/......" , "counter" => 5 ),
		)


(optional) $arguments   =   array  (
		....
		);

   The HTML is separated in that file, to enable easy exchangable looks

   *******************************/


function  print_header () {


echo <<<EOD

	<html> 
	<head><title>Download-Statistics</title></head>

		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta http-equiv="Expires" content="-1">
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="icon" href="/content/favicon.ico">
		<link rel="stylesheet" href="/content/assets/css/main.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->

	<body class="homepage">
		<div id="page-wrapper">

			<!-- Header -->
				<div id="header-wrapper" style="padding-top: 1em;padding-bottom: 0em;"">
					<header id="header" class="container" style="margin-bottom: 1em;">

						<!-- Logo -->
							<div id="logo">
								<h1><a href="/content/"><img src="/content/images/logo_uP-273x80.png" alt="BibleBox" width="273" height="80"></a></h1>
							</div>

						<!-- Nav -->
							<nav id="nav">
								<ul>
									<li class="current"><a href="/content/">Inicio</a></li>
									<li>
										<a href="#">Menu</a>
										<ul>
											<li><a href="/content/chat.html">Chat</a></li>
											<li><a href="/content/stats.html">Statistics</a></li>
											<li><a href="/db/contact_data.csv" type="application/octet-stream">ContactData</a></li>
											<li><a href="/content/about.php">About</a></li>
										</ul>
									</li>
									<li><a href="/controls/control.php">Controls</a></li>
									<li><a href="/controls/net.php" >Net </a> </li>
									<li><a href="/vc_display.php" >Visitor Count </a> </li>
								</ul>
							</nav>
					</header>
				</div>

			<!-- Banner -->
				<div id="banner-wrapper">
					<div id="banner" class="box container" style="padding-bottom: 0px">
		



	
EOD;


}



function print_table_head() {


#$dlp=fopen("/db/downloads.csv","r");



echo <<<EOD
	<H3>Download Statistics</H3>
	<table>
	<tr><th></th><th align="left"><a href="dl_statistics_display.php?sortBy=url"><B>Filename</B></a></th><th align="center"><a href="dl_statistics_display.php?sortBy=counter&sortOrder=DESC"><B> # of Downloads</B></th></tr>
EOD;
}

function print_table_line($no , $filename = "" , $count = 0) {

echo <<<EOD
	<tr><td></td><td><a href="$filename">$filename</a></td><td align="center">$count</td></tr>
EOD;

}

function print_footer() {

echo <<<EOD
	</table>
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
EOD;

}

function  output_html   ( $result = array () , $arguments = array ()  ) {

	print_header();
	print_table_head();


	foreach ( $result as $no => $line ) {
		print_table_line ( $no, $line['url'], $line['counter'] );

	}

	print_footer();
}
/*	print_header();
	print_table_head();


	foreach ( $result as $no => $line ) {
		print_table_line ( $no, $line['url'], $line['counter'] );

	}

	print_footer();
*/
