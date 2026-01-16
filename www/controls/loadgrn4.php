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

  if (isset($_POST['progs'])) 
  {
    $progs = $_POST['progs'];
#    print_r($_POST['progs']); 
    shell_exec("rm /home/pi/www/tmp/$ISO/progs_sel.txt");
    foreach ($progs as $pro) {
#        echo "$pro <br>";
	   $command = "grep -e ".$pro." /home/pi/www/tmp/$ISO/progs2get.txt >> /home/pi/www/tmp/$ISO/progs_sel.txt";
#	   print_r($command);
	   shell_exec ($command);
    }
  }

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
							<div id="report"> </div>
						</section>
					</div>


<?php 
if ( $dw != "cancel" ){
	//$output = shell_exec("rm /home/pi/www/tmp/grn.log");
	$output = shell_exec("echo $ISO > /home/pi/www/tmp/grn.log");  // this communitcates the ISO to page 5
	$output = shell_exec("rm /home/pi/www/tmp/shellget.txt");
	$output = shell_exec("mkdir /home/pi/www/5fish/grn-media/set");
	$output = shell_exec("echo $ISO > /home/pi/www/tmp/report.html");
//########################### First Loop get Set JSONs

//	if ($progs2gets=fopen("/home/pi/www/tmp/$ISO/progs2get.txt","r")) {	
	if ($progs2gets=fopen("/home/pi/www/tmp/$ISO/progs_sel.txt","r")) {	
		while(!feof($progs2gets)) {
		  $progs2get = fgetcsv($progs2gets, 200, ",");
		// get the json for it
			if ($progs2get[2] != "") {
				if ( ! file_exists ('/home/pi/www/5fish/grn-media/set/'.$progs2get[2].'.json')) {
				  $COMMAND = 'wget -nv -O /home/pi/www/5fish/grn-media/set/'.$progs2get[2].'.json "https://api.globalrecordings.net/feeds/set/'.$progs2get[2].'?app=6&v=249&gl=mx&i='.$_SERVER['LNG'].'&prettyprint"' ;
#				  $COMMAND = $COMMAND." 2>&1 | sed -e 's/^.*->/<div class='message'><data class='def'>/' -e 's~$~</data></div>~' | tee -a /home/pi/www/tmp/grn.log " ;  //&?
				  $COMMAND = $COMMAND." 2>&1 | tee -a /home/pi/www/tmp/grn.log " ;  //&?

	//				echo "JSON Comm: ".$COMMAND."<BR>";
				  $output = shell_exec($COMMAND);
				} // if ! file already
			} // if progs2get
		} //while 
	} // if 
	fclose($progs2gets);
	//sleep(15);
	// ##############################Second Loop get video files#####################################################################################

	if ($progs2gets=fopen("/home/pi/www/tmp/$ISO/progs_sel.txt","r")) {   /// Get operator selected list
		$unwanted = array();
	//if (rewind ($progs2gets)) {
	// # now we have all of the set files
		$shellget = (fopen ("/home/pi/www/tmp/shellget.txt", "w"));
		while(!feof($progs2gets)) {
		  $progs2get = fgetcsv($progs2gets, 100, ",");
		// get the json for it
			if ($progs2get[2] != "") {
			  $progf = "/home/pi/www/5fish/grn-media/set/".$progs2get[2].".json";
				if (file_exists($progf)){
					$prog = file_get_contents($progf);
					$progjson = json_decode($prog,true);
					unset($prog); // recover memory

					if ($progjson["state"] == 9 ) {  // State 9 = Available

			//			var_dump($progjson);				
			// make directory in www/data for the iso
						$mkisodir = "/home/pi/www/data/$ISO/video/"; //?? Probably there will be video involved. if not this dir will be empty
						$output = shell_exec("mkdir --parents $mkisodir");
						$mkisodir = "/home/pi/www/data/$ISO/audio/"; //?? Probably there will be audio involved. if not this dir will be empty
						$output = shell_exec("mkdir --parents $mkisodir");
	
			// get programs - what formats are avaialble?
	//					$out = waitget ("4"); // if more than X wgets going, wait.
						$i=0;
						foreach ($progjson["setFormats"] as &$formats){
		//"morphology": "setPath+setFileBase+affix+fileSuffix+extension",
		//"setPath"    "18/18960/"
		//"setFileBase"           "French Gitan Words of Life "
		//												"M" 
		//													
		//"setFileSuffix": "18960"
							switch ($formats["format"]) { 	
								case "mp4" :
									$url = geturl("mp4"); // $url is [url0, affix1, extension2]
	//								$setPath = $progjson["setPath"];
	//								$setFileBase = $progjson["setFileBase"];
	//								$setFileSuffix = $progjson["setFileSuffix"];
	//								$progurl = $url[0].$setPath.$setFileBase.$url[1].$setFileSuffix.$url[2];
									$progurl = $url[0].$progjson["setPath"].$progjson["setFileBase"].$url[1].$progjson["setFileSuffix"].$url[2];
	//								$tomp4 = '/home/pi/www/data/'.$ISO.'/video/'.$progjson["setFileBase"].$progjson["setFileSuffix"].'.mp4';							
	//################## Make Directory in 5fish filesystem

									$ffishdir = "/home/pi/www/5fish/grn-media/Slideshow_MP4/".$progjson["setPath"];
									exec('mkdir --parents '.$ffishdir);
	//								$mpdir = '/home/pi/www/data/'.$ISO.'/video/';
	//								exec('mkdir --parents '.$mpdir);
	
	//################# Complete file TO name
									$to = $ffishdir.$progjson["setFileBase"].$progjson["setFileSuffix"].'.mp4';
									$COMMAND = $to.",".$progurl.PHP_EOL;
									fwrite($shellget,$COMMAND);
		// add programs to correct GRN database
									break;
								case "3gp" :
									$url = geturl("3gp"); // $url is [url0, affix1, extension2]
									$progurl = $url[0].$progjson["setPath"].$progjson["setFileBase"].$url[1].$progjson["setFileSuffix"].$url[2];
	//								$tomp4 = '/home/pi/www/data/'.$ISO.'/video/'.$progjson["setFileBase"].$progjson["setFileSuffix"].'.mp4';							
	//################## Make Directory in 5fish filesystem
									$ffishdir = "/home/pi/www/5fish/grn-media/Slideshow_3GP/".$progjson["setPath"];
									exec('mkdir --parents '.$ffishdir);
	//################# Complete file TO name
									$to = $ffishdir.$progjson["setFileBase"].$progjson["setFileSuffix"].'.3gp';
									$COMMAND = $to.",".$progurl.PHP_EOL;
									fwrite($shellget,$COMMAND);
		// add programs to correct GRN database
									break;
								case "v-mp4-low" :
									$url = geturl("v-mp4-low");
									$progurl = $url[0].$progjson["setPath"].$progjson["setFileBase"].$url[1].$progjson["setFileSuffix"].$url[2];
	//								$tomp4 = '/home/pi/www/data/'.$ISO.'/video/'.$progjson["setFileBase"].$progjson["setFileSuffix"].'.mp4';							
	//################## Make Directories in filesystems
									$ffishdir = "/home/pi/www/5fish/grn-media/Video_low_MP4s/".$progjson["setPath"];
									exec('mkdir --parents '.$ffishdir);
	//								$mpdir = '/home/pi/www/data/'.$ISO.'/video/';
	//								exec('mkdir --parents '.$mpdir);
	//################# Complete file TO name
									$to = $ffishdir.$progjson["setFileBase"].$progjson["setFileSuffix"].'.mp4';
									$COMMAND = $to.",".$progurl.PHP_EOL;
									fwrite($shellget,$COMMAND);
		// add programs to correct GRN database
									break;
								default :   // If it's not one of the above, then eliminate it. 
	//								unset($formats["format"]);
	//								$unwanted[] = $formats["format"];
									unset($progjson["setFormats"][$i]);
	//								echo "Key: ".$i."value: ".$formats["format"]."<BR>";	
									break;
							} //switch
							$i++;
						} //foreach video format	
	//       new sep 2022 to eliminate non-retreived formats from set json
						$progjson["setFormats"] = array_values($progjson["setFormats"]);
						$newsetjson = json_encode($progjson,JSON_PRETTY_PRINT);
						$setjsonname = "/home/pi/www/5fish/grn-media/set/".$progs2get[2].".json";
						$fh = fopen($setjsonname,"w");
						fwrite($fh,$newsetjson);
						fclose($fh);
	// END New Sept 2022
	


	//					unset($progjson);
	//					unset($newsetjson);
	//					$prog = file_get_contents($progf);
	//					$progjson = json_decode($prog,true);				
	//					unset($prog);

		// ######################################################### now get mp3s  #################################################################################################
	
					     $tcnt = 0;
						foreach ($progjson["tracks"] as $track){ /// Are there any? 
						 $tcnt += 1;
						}
	//					echo "Tracks ".$i."<br>";
						if ($tcnt != 0) {					
	//					if (in_array("tracks", $progjson, false)){  /// Are there any? 					
			// make sub directory in www/data/audio using program name
							$ffishdir = "/home/pi/www/5fish/grn-media/Audio_MP3_low/".$progjson["setPath"];
							exec('mkdir --parents '.$ffishdir);
							$ffishdir = "/home/pi/www/5fish/grn-media/Audio_MP3/".$progjson["setPath"];
							exec('mkdir --parents '.$ffishdir);
							$output = shell_exec($COMMAND);
							foreach ($progjson["tracks"] as $track){
			 // possibly test to see if mp3 low exists and get mp3 if not?
								$url = geturl("mp3-low"); // $url is [url0, affix1, extension2]
			//					if ( ! $url ){
			//						$url = geturl("mp3");
			//					}	
		
			//"morphology": "setPath+setFileBase+affix+fileSuffix+extension",
			//"setPath"    "18/18960/"
			//"setFileBase"           "French Gitan Words of Life "
			//"setFileSuffix": "18960"
	
								$progurl = $url[0].$progjson["setPath"].$progjson["setFileBase"].$url[1].$track["trackFileSuffix"].$url[2];
								$tomp3 = '/home/pi/www/5fish/grn-media/Audio_MP3_low/'.$progjson["setPath"].$progjson["setFileBase"].$url[1].$track["trackFileSuffix"].'.mp3';
								$COMMAND = $tomp3.",".$progurl.PHP_EOL;
								fwrite($shellget,$COMMAND); 
	//							$mpdir = '/home/pi/www/data/'.$ISO.'/audio/';
	//							exec('mkdir --parents '.$mpdir);
							} //foreach tracks
						} // if there are tracks in progjson					
					} //if file exists
				} //if state == 9
			} //if progs2get
			unset($progjson);
			unset($newsetjson);
			unset($prog);
					     } //while
			fclose($shellget);
		} //if fopen progs2gets
		fclose($progs2gets);
	//###################################
// We have built up a list of commands to execute. Set it off. The page is watching the results 
//exec("getgrnpics.sh > /dev/null &"); ## & /dev/null is the way to make it work in the background
	exec("getgrnpics.sh");

	exec("lancegrn.sh > /dev/null &");

	//exec("getgrnprog.sh > /dev/null &");
// #################################################
	

//	$COMMAND = "cat /home/pi/www/tmp/grn.log | tee -a /home/pi/www/db/".$ISO."_clonegrn.log";
//	exec ($COMMAND);
} // if not cancel 
else {   // user clicked "cancel" go back to autoload
		header("Location:http://".$_SERVER['HTTP_HOST']."/controls/autoload.php");
} 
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

function waitget ($count) {
	//How many wgets are running? If it exceeds $count, wait here
	while ($count < $hwmy = shell_exec("ps -ef |grep wget|wc -l")) {
	sleep(1);
	}
	return($hwmy);
}

?>
