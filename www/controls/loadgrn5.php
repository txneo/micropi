<!DOCTYPE html>

<?php 
include("/home/pi/www/controls/mkjson.php");
//loadgrn5.php reads progs2get calculates the size of the downloads.
//https://phpapis.com/php-post-form-with-multiple-input-variables-in-foreach-loop
// foreach ($_POST['entry_id'] as $key => $val) 


//if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // collect value of input field
//  $ISO = $_POST['iso'];
//  $RODLIST = $_POST['ROD[]'];

//} // else {   /// remove this for producton
//$ISO = "zaw";
//  $MPlang = $_SERVER['LNG'];
//}



$logf = "/home/pi/www/tmp/grn.log";
if ( file_exists($logf)) {
	$log=fopen($logf,"r");
	$ISO=fgets($log,4);
	$ISO=trim($ISO);
	fclose($log);
} else {
}
?>


<html>
	<head>
		<title>&#x3BCPi GRN Load 5</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta http-equiv="Expires" content="-1">
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="icon" href="/content/favicon.ico">
		<link rel="stylesheet" href="/content/assets/css/main.css" />
		<link rel="stylesheet" href="/content/assets/css/structure.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->
		<script type="text/javascript"> var logfile="/tmp/grn.log";</script>  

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


<!--					 <div class="12u 12u(medium)">
						<section class="box feature">
							<div id="shoutbox" class="shoutbox_content" style="overflow:scroll; height:350px; border:1px solid #003366; margin-bottom:0.5em; padding-bottom:3;"></div>
						</section>
					</div>   -->

					 <div class="10u 12u(medium)">
						<section class="box feature">
						<h2> GRN Load of <?php echo $ISO; ?> complete </h2>
	<!--					<form action="loadgrn4.php" method="post">  -->
						<table width="50%">
						<tr style="background-color:#d0d0d0"><td><B>ISO</td><td style="text-align: center; vertical-align: bottom;">GRN Language ID (ROD)</td><td><B>Set #</B></td><td><B>Set Name</td><td>Size</B></td></tr>
						
<?php //////////////////////////////////////////////////////////// Build links in MP structure
//$p2g = "/home/pi/www/tmp/".$ISO."/progs2get.txt";
$p2g = "/home/pi/www/tmp/".$ISO."/progs_sel.txt";
$count=0;
$progs2gets = fopen($p2g, "r");
while (($progs2get = fgetcsv($progs2gets,100,",","\"")) != false)  {
//	$output = '<td>'.$progs2get[0].'</td><td style="text-align: center; vertical-align: bottom;">'.$progs2get[1].'</td><td>'.$progs2get[2].'</td>'.'<td>'.$progs2get[3].'</td>'.'<td>'.'</td></tr>';
//	echo $output;
	if ($progs2get[2] != "") {
	  $progf = "/home/pi/www/5fish/grn-media/set/".$progs2get[2].".json";
		if (file_exists($progf)){
		  $prog = file_get_contents($progf);
			$progjson = json_decode($prog,true);	
			if ($progjson["state"] == 9 ) {
			
				$langcomm1 = $progjson["languages"][0]["value"];
				$langcomm = str_replace(", "," - ",$langcomm1);
				if ($count == 0){
					$baselang = $langcomm;
				}
				if ($langcomm == "") {    # if program json has no lang listed, we get a malformed link so try to find something
					$langcomm = $progjson["setFileBase"];
				}
	// make links in MicroPi structure too

				if (! is_link('/home/pi/www/Shared/audio/"'.$langcomm.' - '.$ISO)) {
//					$COMMAND='ln -s -T /home/pi/www/scriptureearth.org/data/'.$ISO.'/audio/"'.$langcomm.'" /home/pi/www/Shared/audio/"'.$langcomm.' - '.$ISO.'"';
					$COMMAND='ln -s -T /home/pi/www/scriptureearth.org/data/'.$ISO.'/audio/ /home/pi/www/Shared/audio/"'.$langcomm.' - '.$ISO.'"';
					exec($COMMAND);
				}
				exec("mkdir --parents /home/pi/www/scriptureearth.org/data/$ISO/video");
//				if ( is_link("/home/pi/www/Shared/video/$langcomm - $ISO") != true) 
				if (! is_link('/home/pi/www/Shared/video/"'.$langcomm.' - '.$ISO)) {
//					$COMMAND='ln -s -T /home/pi/www/scriptureearth.org/data/'.$ISO.'/video/"'.$langcomm.'" /home/pi/www/Shared/video/"'.$langcomm.' - '.$ISO.'"';
					$COMMAND='ln -s -T /home/pi/www/scriptureearth.org/data/'.$ISO.'/video/ /home/pi/www/Shared/video/"'.$langcomm.' - '.$ISO.'"';
					exec($COMMAND);
				}	
				foreach ($progjson["setFormats"] as $formats){
//"morphology": "setPath+setFileBase+affix+fileSuffix+extension",
					switch ($formats["format"]) { 
						case "mp4" :
							$file = "/home/pi/www/5fish/grn-media/Slideshow_MP4/".$progjson["setPath"].$progjson["setFileBase"].$progjson["setFileSuffix"].'.mp4';
							$link = '/home/pi/www/data/'.$ISO.'/video/'.$progjson["setFileBase"].$progjson["setFileSuffix"].'.mp4';
							$COMMAND = 'ln -s -T "'.$file.'" "'.$link.'"';
							$output = exec($COMMAND);
// add programs to correct GRN database
							$COMMAND = 'echo "'.$progs2get[0].','.$progs2get[1].','.$progs2get[2].','.$progs2get[3].'" >>/home/pi/www/5fish/grn-media/grn-progs-MP4.csv';
							$output = shell_exec($COMMAND); 
							break;
						case "3gp" :
//  no need to make links for 3GP	$ffishdir3gp = "/home/pi/www/5fish/grn-media/Slideshow_3GP/".$progjson["setPath"];
// add programs to correct GRN database
							$COMMAND = 'echo "'.$progs2get[0].','.$progs2get[1].','.$progs2get[2].','.$progs2get[3].'" >>/home/pi/www/5fish/grn-media/grn-progs-3GP.csv';
							$output = shell_exec($COMMAND); 
							break;
						case "v-mp4-low" :
							$file = "/home/pi/www/5fish/grn-media/Video_low_MP4s/".$progjson["setPath"].$progjson["setFileBase"].$progjson["setFileSuffix"].'.mp4';
							$link = '/home/pi/www/data/'.$ISO.'/video/'.$progjson["setFileBase"].$progjson["setFileSuffix"].'.mp4';
							$COMMAND = 'ln -s -T "'.$file.'" "'.$link.'"';
							$output = exec($COMMAND);
// add programs to correct GRN database
							$COMMAND = 'echo "'.$progs2get[0].','.$progs2get[1].','.$progs2get[2].','.$progs2get[3].'" >>/home/pi/www/5fish/grn-media/grn-progs-VMP4L.csv';
							$output = shell_exec($COMMAND); 
							break;
						default :
							break;
					} //switch
				} //foreach video format
// now make links for mp3s  #################################################################################################
				
//"morphology": "setPath+setFileBase+affix+fileSuffix+extension",
				foreach ($progjson["tracks"] as $track){
// Create individual progrma based directories to hold the many tracks
//						$mpdir = "/home/pi/www/data/".$ISO."/audio/".$progjson["title"]." ".$progjson["setFileSuffix"];
					$mpdir = "/home/pi/www/data/".$ISO."/audio/".$progjson["setFileBase"].$progjson["setFileSuffix"];
					if ( ! is_dir("$mpdir") ) {
						exec('mkdir --parents "'.$mpdir.'"');
					}
					$url = geturl("mp3-low"); // $url is [url0, affix1, extension2]   -- in loadgrn5 we only need this for the affix... is there another way to get it? 
					$lnk = $mpdir."/".$url[1].$track["trackFileSuffix"].'.mp3';
//					$lnk = '/home/pi/www/data/'.$ISO.'/audio/'.$progjson["setFileBase"]."/".$url[1].$track["trackFileSuffix"].'.mp3';
					$to = '/home/pi/www/5fish/grn-media/Audio_MP3_low/'.$progjson["setPath"].$progjson["setFileBase"].$url[1].$track["trackFileSuffix"].'.mp3';
					$COMMAND = 'ln -s -T "'.$to.'" "'.$lnk.'"';
					$output = exec($COMMAND);
		/// ############# Put in Links so it looks like we really have MP3
					$lnkmp3 = '/home/pi/www/5fish/grn-media/Audio_MP3/'.$progjson["setPath"].$progjson["setFileBase"].$url[1].$track["trackFileSuffix"].'.mp3';
					$COMMAND = 'ln -s -T "'.$to.'" "'.$lnkmp3.'"';
					$output = exec($COMMAND);
		///##############################################################
				} //foreach mp3 track
					$COMMAND = 'echo "'.$progs2get[0].','.$progs2get[1].','.$progs2get[2].','.$progs2get[3].'" >>/home/pi/www/5fish/grn-media/grn-progs-MP3.csv';
					$output = shell_exec($COMMAND);	
				$output = '<td>'.$progs2get[0].'</td><td style="text-align: center; vertical-align: bottom;">'.$progs2get[1].'</td><td>'.$progs2get[2].'</td>'.'<td>'.$progs2get[3].'</td>'.'<td>'.'</td></tr>';
				echo $output;	
			} // If state == 9
			else { //If not available state != 9
				$output = '<td>'.$progs2get[0].'</td><td style="text-align: center; vertical-align: bottom;">'.$progs2get[1].'</td><td style="color: #FF0000;">'.$progs2get[2].'</td>'.'<td style="color: #FF0000;"> Not loaded - Unavailable</td>'.'<td>'.'</td></tr>';
				echo $output;
				$delsjson = "rm /home/pi/www/5fish/grn-media/set/".$progs2get[2].".json"; //it wasn't available, so delete the progr json 
//				echo $delsjson;
				$output = shell_exec($delsjson);
			}		
     		} //if progs2get 
	$count = $count + 1;
	} /// if progs2get != "" 
}//while prgs2get
fclose($progs2gets);

// Add language to langlist

$COMMAND = 'echo "'.$ISO.','.$langcomm.',GRN" >> /home/pi/www/db/langlist.csv';
exec($COMMAND);
mkJSON(0);
$COMMAND = "movgrnlog.sh $ISO"; // add results to log file
$output=shell_exec($COMMAND);
if (! file_exists("/home/pi/www/tmp/debug")) {  // If we are not in debug mode, cleanup
	$COMMAND="rmdir -r /home/pi/www/tmp/".$ISO.PHP_EOL;
	exec($COMMAND);
	exec("rm /home/pi/www/tmp/pics2get.txt");
	exec("rm /home/pi/www/tmp/shellget.txt");
	exec("rm /home/pi/www/tmp/grn.log");
}

##############################################################

$repage = <<<EOD
						</table>
						</form>
						</section>
					</div>			
				</div> <!-- container -->
			</div> <!-- content -->
</div> <!-- container -->
</body>

	<script type="text/javascript" src="/content/assets/js/jquery-3.6.0.js"></script>
<!--	<script type="text/javascript" src="/content/assets/js/main_report.js"></script> -->
	<script type="text/javascript" src="/content/assets/js/bootstrap.min.js"></script>

</html>

EOD;

echo $repage;

//###########################################################################
function geturl ($sformat) {		//takes formst as argumet and returns path
	//$grnpaths = array_map('str_getcsv', file('/home/pi/www/tmp/fmatdb.csv'));
	$ffishs = file_get_contents('/home/pi/www/tmp/5fish.json');
	$ffish = json_decode($ffishs,true);
	foreach ($ffish["formats"] as $formatf) {
		if ( $sformat == $formatf["format"] ) {				
			return ([$formatf["paths"][0],$formatf["affix"],$formatf["extension"]]);
			break;
		}
	}
}







?>
