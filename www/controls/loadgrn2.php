<!DOCTYPE html>

<?php 
// loadgrn2 - Get a list of ROD codes from an ISO or process a single ROD Code
// Get variables from url
//$ISO = $_GET["iso_code"];
//$CNAME = $_GET["name_strg"];
$GRNCODE = '';
$ISO = '';
if(isset($_GET["iso_code"])) {
	$ISO = $_GET["iso_code"];
	$ISO = strtolower($ISO); 
//	$CNAME = $_GET["name_strg"];
} 

if(isset($_GET["grn_code"])) {
	$GRNCODE = $_GET["grn_code"];
}

//echo "ISO: ".$ISO."<br>";
//echo "ROD: ".$GRNCODE;

// $GRNCODE = isset($_GET['grn_code']) ? $_GET['grn_code'] : 'default';

?>

<html>
	<head>
		<title>&#x3BCPi GRN Load</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta http-equiv="Expires" content="-1">
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="icon" href="/content/favicon.ico">
		<link rel="stylesheet" href="/content/assets/css/main.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->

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
					 <div class="9u 12u(medium)">
						<section class="box feature">
						<h2>GRN Languages indicated by: "<?php echo $ISO.$GRNCODE; ?>" </h2>

<!--						<form action="shutdown.php" method="post">  -->
						<form action="loadgrn3.php" method="post">
						<input type="hidden" id="iso_code" name="iso" value="<?php echo $ISO;?>">
						<table width="50%">
						<tr style="background-color:#d0d0d0"><td><B>GRN Language ID(ROD)</B></td><td><B>ISO</B></td><td><B>Common Name</B></td></tr>

<?php 
$MPlang = $_SERVER['LNG'];
// Get new copy of real 5fish.conf to extract version and paths
$command = 'wget -O "/home/pi/www/tmp/5fish.json" "https://5fish.org/conf.json?app=6&v=249&GL=US&i='.$MPlang.'&prettyprint"';
$out = shell_exec ( $command );
$fmatdb = "/home/pi/www/tmp/fmatdb.csv";
$fmatdbh = fopen($fmatdb,"w");
//	if (file_exists("/home/pi/www/tmp/5fish.json")){
	if (filesize("/home/pi/www/tmp/5fish.json")>100){
	
		$mastjson = file_get_contents("/home/pi/www/tmp/5fish.json");
		$fishj = json_decode($mastjson,true);
		foreach ($fishj["formats"] as $fmat ){
			$fmastr = $fmat["format"].",".$fmat["paths"][0].",".$fmat["affix"].",".$fmat["extension"].PHP_EOL;
			fwrite($fmatdbh,$fmastr);
		}
	}
fclose($fmatdbh);


// If user sent an ISO, get the list of ROD Codes related to it
// 1. 

if (strcmp($ISO,"")  != 0) {  //If we have an ISO, it comes from user
	$out=shell_exec("mkdir --parents /home/pi/www/data/$ISO");
	$out=shell_exec("mkdir --parents /home/pi/www/tmp/$ISO");
	$ISOJSONF = "/home/pi/www/tmp/$ISO/$ISO.json";

	$GJSON = "wget -O ".$ISOJSONF.' "'."https://api.globalrecordings.net/feeds/iso/".$ISO.".json?app=4&v=8&prettyprint".'"';
	$idfile = "/home/pi/www/db/".$ISO."grnids.csv";
	if (!$grnid = fopen($idfile, 'w')) {
         echo "Cannot open file ($idfile)";
         exit;
    }  // create $ISOgrnids.csv

	shell_exec($GJSON);
	if (file_exists($ISOJSONF)){
		$lang_arr = file_get_contents($ISOJSONF);
		$ISOJSON = json_decode($lang_arr,true);
		$report = "Got ISOJSON";
		$i = 0;
		foreach ($ISOJSON["grnIds"]["pair"] as $pair ){
			$comname = str_replace(", "," - ",$pair["value"]);
			$record = $ISO.','.$pair["id"].',"'.$comname.'"'.PHP_EOL;
//			echo '<tr><td><input type="checkbox" id="langs2load" name'.$i.'="'.$pair["id"].'" value="'.$pair["id"].'" name="ComName" value="'.$pair["value"].'" checked> '.$pair["id"].' </td><td>'.$pair["value"]." </td></tr>";
//			echo '<tr><td><input type="checkbox" id="langs2load" name="ROD'.$i.'" value="'.$pair["id"].'" name="ComName'.$i.'" value="'.$pair["value"].'" checked> '.$pair["id"].' </td><td>'.$ISO.'</td><td>'.$pair["value"]." </td></tr>";
			echo '<tr><td>'.$pair["id"].' </td><td>'.$ISO.'</td><td>'.$pair["value"]." </td></tr>";

			fwrite($grnid,$record);
			$i += 1;
		} //foreach
	} else {
		$report = "ISOJSON Not found";
	}
	fclose($grnid);

} //If $ISO
else {	// we got only a single a GRN code and have to get it alone
// But we need to know the ISO for it
$RODJSONF = "/home/pi/www/tmp/$GRNCODE.json";
$COMMAND = "wget -O ".$RODJSONF." https://api.s.globalrecordings.net/feeds/language/".$GRNCODE."?prettyprint";
$output = shell_exec ($COMMAND);
//$COMMAND = '"grep '"iso":' 23.json | sed -e 's|^.*"iso": "||' -e 's|",||'"';
//$ISO = shell_exec ($COMMAND);
//$COMMAND = '"grep '"name":' 23.json | sed -e 's|^.*"iso": "||' -e 's|",||'"';
	if (file_exists($RODJSONF)){
		$lang_arr = file_get_contents($RODJSONF);
		$RODJSON = json_decode($lang_arr,true);
		$report = "Got ROD JSON";
		$ISO = $RODJSON["iso"];
		exec("mkdir --parents /home/pi/www/tmp/$ISO");
		exec("mkdir --parents /home/pi/www/data/$ISO");
		$comname = str_replace(", "," - ",$RODJSON["name"]);
		$idfile = "/home/pi/www/db/".$ISO."grnids.csv";
		if (!$grnid = fopen($idfile, 'w')) {
         	 echo "Cannot open file ($idfile)";
           exit;
		}
		$record = $ISO.','.$GRNCODE.',"'.$comname.'"'.PHP_EOL;
		fwrite($grnid,$record);
		$output = shell_exec("mv /home/pi/www/tmp/$GRNCODE.json /home/pi/www/tmp/$ISO/$GRNCODE.json");
//		echo '<tr><td><input type="checkbox" id="langs2load" name="ROD0" value="'.$GRNCODE.'" name="ComName0" value="'.$comname.'" checked> '.$GRNCODE.' </td><td>'. $ISO.'<td>'.$comname." </td></tr>";
		echo '<tr><td>'.$GRNCODE.' </td><td>'. $ISO.'<td>'.$comname." </td></tr>";

	} else {
		$report = "RODJSON Not found";
	}
	fclose($grnid);
}

$repage = <<<EOD

<!--								<tr> <td> ISO: </td><td>$ISO  </td> </tr>
		 					<tr> <td> Common Name: </td><td> $comname</td> </tr>
							<tr> <td> Report:</td><td> $report </td> </tr>  -->
							
							<tr><td> </td><td> </td><td> </td></tr> <input type="hidden" id="isof" name="iso" value="$ISO"><input type="hidden" id="isof" name="grn_code" value="$GRNCODE">
							<tr> <td> </td> <td style="text-align: right; vertical-align: bottom;"> Search Programs in indicated languages. </td><td><button class="btn-default" type="submit" name="do_what" value="doit"  >Continue</button> </td> </tr>
							<tr> <td> </td> <td style="text-align: right; vertical-align: bottom;">Cancel operation.          </td><td><button class="btn-default" type="submit" name="do_what" value="cancel">Cancel</button> </td> </tr>
						</table>
						</form>
						</section>
					</div>			
				</div> <!-- container -->
			</div> <!-- content -->
</div> <!-- container -->
</body>
</html>

EOD;
	echo $repage;











?>
