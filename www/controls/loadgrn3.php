<!DOCTYPE html>

<?php 

//loadgrn3.php generates a list of Prgrma Sets for a given ROD Code or list of ROD codes

//https://phpapis.com/php-post-form-with-multiple-input-variables-in-foreach-loop
// foreach ($_POST['entry_id'] as $key => $val) 


if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // collect value of input field
  $ISO = $_POST['iso'];
//  $RODLIST = $_POST['ROD[]'];
  
  $dw = $_POST['do_what'];
  if ($dw == "cancel") {
//	$al = 
	header("Location:http://".$_SERVER['HTTP_HOST']."/controls/autoload.php");
  }

}


?>


<html>
	<head>
		<title>&#x3BCPi GRN Load 3</title>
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
					 <div class="12u 12u(medium)">
						<section class="box feature">
						<h2> GRN Programs indicated by "<?php echo $ISO; ?>" </h2>

						<form action="loadgrn4.php" method="post"> <input type="hidden" id="isof" name="iso" value="<?php echo $ISO; ?>">  
						<table width="50%">
						<tr style="background-color:#d0d0d0"><td><input type="checkbox" checked name="masterck" ></td><td style="text-align: center; vertical-align: bottom;"><B>GRN Language ID (ROD)</B></td><td><B>Common Name</B></td><td><B>Prog. ID</B></td><td><B>Set Name</B></td></tr>
						
<?php 

// List program sets for a ROD Code 

$jsonsig=0;
// echo $langs2load; 
$logfile = "/home/pi/www/db/".$ISO."clonegrn.log";
//shell_exec("rm $logfile");
// look for the program set JSON or get it 
$already=shell_exec("ls /home/pi/www/5fish/grn-media/set |sed -e 's|\.json\w*|,|'");
// echo $already."<br>  ".strstr($already,", 65384,",$a=true);
shell_exec ("rm /home/pi/www/tmp/$ISO/progs2get.txt");
$countprogs=0;
$idfile = "/home/pi/www/db/".$ISO."grnids.csv";

if (!$rodfp = fopen($idfile, 'r')) {
	
         echo "Cannot open file ($idfile)" ;
         exit;
} else {
// Get list of Program sets for this ROD code from the JSON downloaded in loadgrn2
	    $progs2get=fopen("/home/pi/www/tmp/$ISO/progs2get.txt","w");
	    $idfilep = fopen($idfile,"r");
	    while (($lang = fgetcsv($idfilep, 100, ",")) !== false) {
		if (!file_exists("/home/pi/www/tmp/".$ISO."/".$lang[1].".json")) {	// if it doesn't exist, get it
      	    		$RODJSONF = "/home/pi/www/tmp/".$ISO."/".$lang[1].".json";
			$COMMAND = 'wget -O '.$RODJSONF.' "https://api.s.globalrecordings.net/feeds/language/'.$lang[1].'?gl=MX&i='.strtolower($_SERVER['LNG']).'&prettyprint"';  //gets language JSON
			$output = shell_exec ($COMMAND);
		} // if file not exists
		$RODJSONF = "/home/pi/www/tmp/".$ISO."/".$lang[1].".json";
		$lang_arr = file_get_contents($RODJSONF);
		$RODJSON = json_decode($lang_arr,true);
  		foreach ($RODJSON["programs"]["program"] as $program){
			$thisprog = sprintf('%05d', $program["id"]);  //pad with leading zeros
			if ($program["state"] == 9 ) {  // if state in !=9, the program is unavalable 
				if (strstr($already,$thisprog.',',$a=false)){
					echo '<tr><td><input type="checkbox" id="langs2load" name="progs[]" value="'.$program["id"].'" ></td><td style="text-align: center; vertical-align: bottom;">'.$RODJSON["id"].'</td><td>'.$RODJSON["name"].'</td><td style="color: #FF0000;">'.$thisprog.'</td><td>'.$program["title"].'</td></tr>';
			  	} else {
//     	<tr><td><B>GRN Language ID (ROD)</B></td><td><B>Common Name</B></td><td><B>Set #</B></td><td><B>Set Name</B></td></tr>
					echo '<tr><td><input type="checkbox" id="langs2load" name="progs[]" value="'.$program["id"].'" checked></td><td style="text-align: center; vertical-align: bottom;">'.$RODJSON["id"].'</td><td>'.$RODJSON["name"].'</td><td>'.$thisprog.'</td><td>'.$program["title"].'</td></tr>';
					$record=$ISO.','.$lang[1].','.$thisprog.',"'.$program["title"].'"';
					fwrite($progs2get,$record.PHP_EOL); // or fwrite($progs2get,$program["id"]);
					$countprogs += 1; 	     
				} //if already
			}

            	} //foreach 
	    } // while grnid 
} //else grnid file exists

fclose($progs2get);
fclose($idfilep);

if ($countprogs > 0) {
	$report = $countprogs." program sets to retrieve from GRN Server. <p style='color: #FF0000;'>Red Prog. ID indicates that program already exists in device.";
} else {
	$report ="All programs already exisiting. None to retrieve from GRN Server";
}

$repage = <<<EOD

							<tr> <td> Report:</td><td> $report </td> </tr>  
							<tr><td></td> <td></td><td style="text-align: right;"> Load Indicated program sets. </td> <td><button class="btn-default" type="submit" name="do_what" value="loadit" name="iso" value="$ISO" >Load</button> </td> </tr>
							<tr><td></td><td></td><td style="text-align: right;">Cancel operation.</td><td><button class="btn-default" type="submit" name="do_what" value="cancel">Cancel</button> </td> </tr>  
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
