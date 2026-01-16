	<head>
		<title>QR Gen</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="stylesheet" href="/content/assets/css/main.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->
	</head>
	<body class="homepage">
		<div id="page-wrapper">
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
<!--									<li>
										<a href="#">Menu</a>
										<ul>
											<li><a href="/content/chat.html">Chat</a></li>
											<li><a href="/content/stats.html">Statistics</a></li>
											<li><a href="/db/contact_data.csv" type="application/octet-stream">ContactData</a></li>
											<li><a href="/content/about.php">About</a></li>
										</ul> -->
							<!--		<li><a href="/controls/bakup.php">Backup/Restore</a></li>  -->
									<li><a href="/controls/control.php">Control</a></li>
									<li><a href="/controls/net.php" >Net </a> </li>
									<li><a href="/controls/autoload.php" >Autoload </a> </li>
									<li><a href="/controls/kioskctl.php?do_what=nothing" >Kiosk Mode </a> </li>
								</ul>
							</nav>

					</header>
				</div>
				<div id="banner-wrapper">
					<div id="banner" class="box container">
						<div class="10u 12u(medium) important(small)" style="padding-top: 20px;">
								<!-- Content -->
							<div id="content">
								<h3>QR Code Generator</h3>
									This page can be used to create a QR Code from any arbitrary data. The code can then be copied into any presentation or video desired. <br>


<?php    
/*
 * PHP QR Code encoder
 *
 * Exemplatory usage
 *
 * PHP QR Code is distributed under LGPL 3
 * Copyright (C) 2010 Dominik Dzienia <deltalab at poczta dot fm>
 *
 * This library is free software; you can redistribute it and/or
 * modify it under the terms of the GNU Lesser General Public
 * License as published by the Free Software Foundation; either
 * version 3 of the License, or any later version.
 *
 * This library is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU
 * Lesser General Public License for more details.
 *
 * You should have received a copy of the GNU Lesser General Public
 * License along with this library; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA 02110-1301 USA
 */







 //   echo "<h1>PHP QR Code</h1><hr/>";
    
    //set it to writable location, a place for temp generated PNG files
    $PNG_TEMP_DIR = dirname(__FILE__).DIRECTORY_SEPARATOR.'temp'.DIRECTORY_SEPARATOR;
    
    //html PNG location prefix
    $PNG_WEB_DIR = 'temp/';

    include "qrlib.php";    
    
    //ofcourse we need rights to create temp dir
    if (!file_exists($PNG_TEMP_DIR))
        mkdir($PNG_TEMP_DIR);
    
    
    $filename = $PNG_TEMP_DIR.'test.png';
    
    //processing form input
    //remember to sanitize user input in real-life solution !!!
    $errorCorrectionLevel = 'L';
    if (isset($_REQUEST['level']) && in_array($_REQUEST['level'], array('L','M','Q','H')))
        $errorCorrectionLevel = $_REQUEST['level'];    

    $matrixPointSize = 4;
    if (isset($_REQUEST['size']))
        $matrixPointSize = min(max((int)$_REQUEST['size'], 1), 10);


    if (isset($_REQUEST['data'])) { 
    
        //it's very important!
        if (trim($_REQUEST['data']) == '')
            die('data cannot be empty! <a href="?">back</a>');
            
        // user data
        $filename = $PNG_TEMP_DIR.'test'.md5($_REQUEST['data'].'|'.$errorCorrectionLevel.'|'.$matrixPointSize).'.png';
        QRcode::png($_REQUEST['data'], $filename, $errorCorrectionLevel, $matrixPointSize, 2);    
        
    } else {    
    
        //default data
        echo 'You can provide data in GET parameter: <a href="?data=like_that">like that</a><hr/>';    
//        QRcode::png('PHP QR Code', $filename, $errorCorrectionLevel, $matrixPointSize, 2);    
          QRcode::png('Enter data to be encoded here.', $filename, $errorCorrectionLevel, $matrixPointSize, 2);    
        
    }    
   echo '  			</section>
				</div>
			</div>
	</div>';

    //display generated file
    echo '<div id="banner" class="container">
			<div class="6u 12u(medium) important(small)" style="padding-top: 20px;">
				<div id="content">
					<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
    						<img style="center" src="'.$PNG_WEB_DIR.basename($filename).'" /><hr/>';
   echo '  			</section>
				</div>
			</div>
	</div>';

    //config form
    echo '
    				<div id="features-wrapper" style="padding-top:0em">
					<div class="container">
						<div class="row" style="padding-left:0px">
							<div class="12u 12u(medium) important(small)" style="padding-top: 20px;">
								<div id="content">
				    					<form action="index.php" method="post">
        									Data:&nbsp;<input name="data" style="width: 100%" value="'.(isset($_REQUEST['data'])?htmlspecialchars($_REQUEST['data']):'Enter data to be encoded here.').'" /> <br>
        									ECC:&nbsp;<select style="width:20%"  name="level">
            									<option value="L"'.(($errorCorrectionLevel=='L')?' selected':'').'>L - smallest</option>
            									<option value="M"'.(($errorCorrectionLevel=='M')?' selected':'').'>M</option>
            									<option value="Q"'.(($errorCorrectionLevel=='Q')?' selected':'').'>Q</option>
            									<option value="H"'.(($errorCorrectionLevel=='H')?' selected':'').'>H - best</option>
        									</select>
        									Size:<select style="width:20%"  name="size">
	';
    											for($i=1;$i<=10;$i++)
        										echo '<option value="'.$i.'"'.(($matrixPointSize==$i)?' selected':'').'>'.$i.'</option>';
     echo '								</select>

        									<button style="width:15%" class="button icon fa-qrcode" type="submit" value="GENERATE">Generate</button>
        								</form><hr/>
        ';

	echo '  
							</div>
						</div>
					</div>	
				</div>
			</div>
    			<div id="features-wrapper" style="padding-top:0em">
				<div class="container">
					<div class="row" style="padding-left:0px">
						<div class="4u 12u(medium) important(small)" style="padding-top: 20px;">
							<div id="content">
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
	
	';
    // benchmark
									QRtools::timeBenchmark();
	echo '  
							</div>
						</div>
					</div>	
				</div>
			</div>
	';
    
    
    
?>
	</body>
</html>
