<!DOCTYPE HTML>

<?php 
include("/home/pi/www/controls/phpqrcode/qrlib.php"); 
include("/home/pi/www/controls/modctl.php");
$COMMAND = "";

if (isset($_POST["do_what"])){
	$COMMAND = $_POST["do_what"];
} else {
	echo "<script> show1();</script>"; 
}

$SRCH = "";
if (isset($_POST["srchterm"])) {
	$SRCH = $_POST["srchterm"];
}

$VIDCOUNT = exec("mkvidlist.sh $SRCH");
#echo $SRCH;
intval ( $VIDCOUNT ,10 );

if (isset ($_POST["rndcnt"])) {
	$RNDCNT = $_POST["rndcnt"];
}

$TYPE = "";
$fn = "/home/pi/www/db/kioskparam.txt";
#$fp = fopen($fn,"r");
#if ($fp != 0){
#	while (!feof($fp)){
#		$line[]=fgetcsv($fp, 300, ",");
#		}
#fclose($fp);
#}

#var_dump($line);
#echo "<BR>";
if (isset($_POST["ovr"])) {
	$TYPE = $_POST["ovr"];
	$POSX = $_POST["txtposx"];
	$POSY = $_POST["txtposy"];
	$TEXTCOLOR = $_POST["textcolor"];
	$TEXTSIZE = $_POST["textsize"];
	$IPOSX = $_POST["txtposx"];
	$IPOSY = $_POST["txtposy"];
	$QPOSX = $_POST["qposx"];
	$QPOSY = $_POST["qposy"];
	$STRTIME = $_POST["strtime"];
	$STPTIME = $_POST["stptime"];
	$SALT = $_POST["salt"];

#                0fil 1strtime     2stptime      3salt     4txtsiz       5txtcolor      6txtx     7txty    8iconx    9icony     10qrx      11qry  12qrsize
	$newparm = "," . $STRTIME.",".$STPTIME.",".$SALT.",".$TEXTSIZE.",".$TEXTCOLOR.",".$POSX.",".$POSY.",".$IPOSX.",".$IPOSY.",".$QPOSX.",".$QPOSY.",2".PHP_EOL;
	$STRTIME = $_POST["strtime"];

	$fp = fopen($fn,"w");
	fwrite (fp,$newparm);
	fclose($fp);
}
$fp = fopen($fn,"r");
if ($fp != 0){
	while (!feof($fp)){
		$line[]=fgetcsv($fp, 300, ",");
		}
fclose($fp);
}

### filter,srttime,stoptime,salt,txtsiz,txtcolor,txtx,txty,iconx,icony,qrx,qry,qrsize

#var_dump($line);
#echo "<BR>";
########             set text file
if(strcmp($COMMAND, "settext") == 0) {
	$ntext1 = $_POST["newtxt1"];
#echo $ntext1;
	$filename = "/home/pi/Kiosk/text1.txt";
	$fh = fopen($filename, 'w');
#echo $fh;
	fwrite($fh, $ntext1);
	fclose($fh);
}
flush();

##################### Update Search Function

##############################
#### Copy logo to local logofile
$look = "logo";
if(substr_compare($COMMAND, "logo" ,0,4) == 0) {
	$chk = substr_compare($COMMAND, "logo" ,0,4);
#	echo $COMMAND." ".$chk;
	$output = shell_exec("cp /home/pi/www/content/images/$COMMAND /home/pi/www/content/images/vidlogo.png");
}

#  
$time = date('r');
$RAWTIME = time();
#$SYSTIME = date("Y-m-d H:i",time());
$SYSTIME = getSystime();
#$SYSCLK = preg_split("/[\s,]+/",$SYSTIME);
# Find out if Kiosk is running
$KIOSK = file_exists ("/home/pi/www/tmp/kiosk");

if($KIOSK == false) {
           $KISOKRUN = "<font-color #FF0000> Off </color>";
}
else {
          $KISOKRUN = "On";
}

$OVERLAY = "";
$filename = "/home/pi/Kiosk/text1.txt";
$fh = fopen($filename, 'r');
$TEXT1 = fread($fh, 512);
# $sp = strpos($olddata, $searchfor);

fclose($fh);

?>


<html>
	<head>
		<title>&#x3BCPi Kiosk Playlist</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta http-equiv="Expires" content="-1">
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="icon" href="/content/favicon.ico">
		<link rel="stylesheet" href="/content/assets/css/main.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->

	</head>
<!--	<body class="homepage" onload="show1()" > -->



	<body class="homepage" >

<?php 

$showtext ="";
$showicon ="";
$showqr ="";

if ($COMMAND == ""){
	echo '<body class="homepage" onload="show1()" >';
	$showtext = "checked"; 
}

if ($COMMAND == "settext" || $COMMAND == "filter" ){

	echo '<body class="homepage" onload="show1()" >';
	$showtext = "checked"; 
}
if(substr_compare($COMMAND, "logo" ,0,4) == 0){
	$showicon ="checked";
	echo '<body class="homepage" onload="show2()" >'; 
}

if ($COMMAND == "never"){

	if (strcmp($TYPE, "icon") == 0){
	echo '<body class="homepage" onload="show2()" >';
	$showicon ="checked";	 
	} 
	if (strcmp($TYPE, "text") == 0){
	$showtext = "checked"; 
	echo '<body class="homepage" onload="show1()" >'; 
	} 
	if (strcmp($TYPE, "qrcode") == 0){
	$showqr = "checked"; 
	echo '<body class="homepage" onload="show3()" >'; 
	} 
}

?>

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
									<li><a href="/controls/kioskctl.php">Kiosk Ctl</a></li>
									<li><a href="/controls/net.php" >Net </a> </li>
									<li><a href="/controls/control.php" >Control </a> </li>
									<li><a href="/controls/chpwd.php" >Change Password </a> </li>
								</ul>
							</nav>
					</header>
				</div>

			<!-- Banner -->
				<div id="banner-wrapper">
					<div id="banner" class="box container" style="padding-bottom: 0px">
						<div class="row">
							<div class="7u 12u(medium)">
									<h3>Kiosk Playlist </h3>							
							</div>
							<div class="5u 12u(medium)" style="padding-top: 23px;">
			
								<?php 
									echo "Version: ".$_SERVER['VER']."<br>SysTime: ".$SYSTIME."<br>";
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

							<div class="4u 12u(medium)" style="padding-top: 20px;">
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
										
									<H4>Random Playlist from <?php echo $VIDCOUNT; ?> discovered videos</H4>
									<form action="playlist.php" method = "POST">  
										<label for="srchterm" display="inline" >Search Term(s) for selection<br>To search for multiple terms: 'term1\|term2\|term3'</label>
										<input style="width: 50%" id="srchterm" type="ctext" name="srchterm" placeholder="<?php echo $SRCH; ?>" value="<?php echo $SRCH; ?>" >
										<button class="button" type="submit" name="do_what" value="filter" style="padding-left: 0.7em;padding-right: 0.7em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;">Filter Search</button>
									</form>
						<form action="kioskctl.php" method = "POST">
										<input type="hidden" name="srchterm" value="<?php echo $SRCH; ?>"  >
										<label for="rndcnt" display="inline" >Count of videos in playlist</label>
										<input style="width: 30%" id="rndcnt" type="ctext" name="rndcnt" placeholder=<?php echo $VIDCOUNT; ?> value="<?php echo $VIDCOUNT; ?>"><br>
										<label for="strtime" display="inline" >Start Time (sec):</label>
										<input style="width: 20%" id="strtime" type="ctext" name="strtime" value=<?php echo '"'.$line[0][1].'" placeholder="'.$line[0][1].'">'; ?><br>
										<label for="stptime" display="inline" >Stop Time (sec):</label>
										<input style="width: 20%" id="stptime" type="ctext" name="stptime" value=<?php echo '"'.$line[0][2].'" placeholder="'.$line[0][2].'">'; ?><br>
										<label for="salt" display="inline" >Salt Promos (off if 0)</label>
										<input style="width: 20%" id="salt" type="ctext" name="salt" value=<?php echo '"'.$line[0][3].'" placeholder="'.$line[0][3].'">'; ?>

											<h5>Icon, Text or QR Code Overlay?</h5>
											<input type="radio" name="ovr" value="text" onclick="show1();" <?php echo $showtext; ?> /> Text
											<input type="radio" name="ovr" value="icon" onclick="show2();" <?php echo $showicon; ?>/> Icon
											<input type="radio" name="ovr" value="qrcode" onclick="show3()"<?php echo $showqr; ?>/> QR Code
										<br><button class="button icon" type="submit" name="do_what" value="mkrand" style="padding-top: 0.6em;padding-left: 0.6em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;">Build Playlist</button>


								</section>

							</div>

							<div id="overlaytxt" class="6u 12u(medium)" style="padding-top: 20px;">


								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
									<h5>Overlay Text</h5>
									
									<div class="form-group">
				<!--					<form action="playlist.php" method=post>  -->
										<label for="textsize">Size</label>
										<input style="width: 10%" id="textsize" type="ctext" name="textsize" value=<?php echo '"'.$line[0][4].'" placeholder="'.$line[0][4].'">'; ?>  
										<label for="textcolor">Color</label>
										<input style="width: 15%" id="textcolor" type="ctext" name="textcolor" value=<?php echo '"'.$line[0][5].'" placeholder="'.$line[0][5].'">'; ?>
										<label for="posx">X Pos</label>
										<input style="width: 10%" id="posx" type="ctext" name="txtposx" value=<?php echo '"'.$line[0][6].'" placeholder="'.$line[0][6].'">'; ?>
										<label for="posx">Y Pos</label>
										<input style="width: 10%" id="posy" type="ctext" name="txtposy" value=<?php echo '"'.$line[0][7].'" placeholder="'.$line[0][7].'">'; ?> 
										<br>

										<label for="newtxt1">Text </label>
      										<textarea style="width: 80%" name="newtxt1" maxlength="512" class="form-control" placeholder="Text to overlay"><?php echo $TEXT1; ?></textarea><br>
<!--										<button class="button" type="submit" name="do_what" onclick="setxt" value="settext" style="padding-left: 0.7em;padding-right: 0.7em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;">Save</button> -->
										<button class="button" type="submit" name="do_what" value="settext" style="padding-left: 0.7em;padding-right: 0.7em;padding-right: 0.6em;margin-top:0.3em;margin-left:0.3em;">Save</button> 


								</section>

							</div>

							<div id="qrcode" class="6u 12u(medium)" style="padding-top: 20px;">

							


								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
									<h5>QR Code</h5>
									
<!--										<label for="strtime" display="inline" >Start Time (msec):</label>
										<input style="width: 10%" id="strtime" type="ctext" name="strtime"	placeholder="0" value="">  -->
										<label for="iconx">X pos from left of screen</label>
										<input style="width: 15%" id="qposx" type="ctext" name="qposx" value=<?php echo '"'.$line[0][10].'" placeholder="'.$line[0][10].'">' ; ?> <br>

<!--										<label for="stptime" display="inline" >Stop Time (msec):</label>
										<input style="width: 10%" id="stptime" type="ctext" name="stptime"	placeholder="0">  -->
					      					<label for="icony">Y pos from top of screen</label>
										<input style="width: 15%" id="qposy" type="ctext" name="qposy" value=<?php echo '"'.$line[0][11].'" placeholder="'.$line[0][11].'">' ; ?> <br>
					      					<label for="qsize">QR Size</label>
										<input style="width: 10%" id="qsize" type="ctext" name="qsize" value=<?php echo '"'.$line[0][12].'" placeholder="'.$line[0][12].'">' ; ?> <br>



								</section>

							</div>

							<div id="icon" class="5u 12u(medium)" style="padding-top: 20px;">


								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px; none">

								<h5>Set Overlay Icon</h5>

								<label for="iconx">X pos from left of screen</label>
								<input style="width: 15%" id="iconx" type="ctext" name="iposx" value=<?php echo '"'.$line[0][8].'" placeholder="'.$line[0][8].'">' ; ?> <br>
			      					<label for="icony">Y pos from top of screen</label>
								<input style="width: 15%" id="icony" type="ctext" name="iposy" value=<?php echo '"'.$line[0][9].'" placeholder="'.$line[0][9].'">' ; ?><br> 
											Present Logo <img style="border:1px solid black; border-radius:5px;" src="/content/images/vidlogo.png?<?php echo filemtime('/home/pi/www/content/images/vidlogo.png') ?>"><br>
						</form>			
								<form action="playlist.php" method=post><button type="submit" name="do_what" value="logo_uP-273x80.png">1</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_uP-273x80.png" width="273" height="80">	</form>					
								<form action="playlist.php" method=post><button type="submit" name="do_what" value="logo_BB-273x80.png">2</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_BB-273x80.png" width="273" height="80">	</form>						
								<form action="playlist.php" method=post><button type="submit" name="do_what" value="logo_microPi-273x80.png">3</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_microPi-273x80.png" width="273" height="80"> </form>						
								<form action="playlist.php" method=post><button type="submit" name="do_what" value="logo_BNouvelles-273x80.png">4</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_BNouvelles-273x80.png" width="273" height="80"> </form>				
								<form action="playlist.php" method=post><button type="submit" name="do_what" value="logo_eti-320x69.png">5</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_eti-320x69.png" width="320" height="69">	</form>							
								<form action="playlist.php" method=post><button type="submit" name="do_what" value="logo_pv-273x80.png">6</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_pv-273x80.png" width="273" height="80">	</form>	
								<form action="playlist.php" method=post><button type="submit" name="do_what" value="logo_palvid-273x80.png">7</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_palvid-273x80.png" width="273" height="80">	</form>	
								<form action="playlist.php" method=post><button type="submit" name="do_what" value="logo_triredS.png">8</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_triredS.png" >	</form>	
								<form action="playlist.php" method=post><button type="submit" name="do_what" value="logo_etiga_80.png">9</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_etiga_80.png" width="273" height="80">	</form>	
								<form action="playlist.php" method=post><button type="submit" name="do_what" value="logo_etigna_80.png">10</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_etigna_80.png" >	</form>							
								<form action="playlist.php" method=post><button type="submit" name="do_what" value="logo_etigna_40.png">10</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_etigna_40.png" >	</form>							
								<form action="playlist.php" method=post><button type="submit" name="do_what" value="logo_ILVCutoutBL.png">11</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_ILVCutoutBL.png" >	</form>							
								<form action="playlist.php" method=post><button type="submit" name="do_what" value="logo_SE_Icon.png">12</button> <img style="border:1px solid black; border-radius:5px;" src="/content/images/logo_SE_Icon.png" >	</form>							
			      							 
								</section>

							</div>


						</div>
					</div>
				</div>

<style>
body {

.hide {
  display: none;
}

}
</style>
<script>


function show1(){
  document.getElementById('overlaytxt').style.display ='block';
  document.getElementById('icon').style.display ='none';
  document.getElementById('qrcode').style.display ='none';
}
function show2(){
  document.getElementById('icon').style.display = 'block';
  document.getElementById('overlaytxt').style.display ='none';
  document.getElementById('qrcode').style.display ='none';
}
function show3(){
  document.getElementById('icon').style.display = 'none';
  document.getElementById('overlaytxt').style.display ='none';
  document.getElementById('qrcode').style.display ='block';
}

function setxt(){
$filename = "/home/pi/Kiosk/text1.txt";
$fh = fopen($filename, 'w');
fwrite($fh, $newtext1);

fclose($fh);
}
</script>

			<!-- Footer -->
				<div id="footer-wrapper">
					<footer id="footer" class="container">
						<div class="row">
							<div class="12u">
								<div id="copyright">
									<ul class="menu">
										<li>©MicroPi 2021<a href="chpwd.php">.</a></li>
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


	<script src="/content/assets/js/files-top.js"></script>
	<script src="/content/assets/js/vc_tally.js"></script>





	</body>
</html>
