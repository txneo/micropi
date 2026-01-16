<!DOCTYPE HTML>

<?php 

include("/home/pi/www/controls/modctl.php"); 

$RAWSIZE = shell_exec('df -Hl | grep root');
$SIZE = preg_split("/[\s,]+/",$RAWSIZE); 
#$RAWUSBADD = shell_exec('ifconfig usb0');
#$USBADD = preg_split("/[\s,]+/",$RAWUSBADD);
#$RAWLANADD = shell_exec('ifconfig wlan0');
#$WLANADD = preg_split("/[\s,]+/",$RAWLANADD);
#$RAWAPADD = shell_exec('ifconfig uap0');
#$WAPADD = preg_split("/[\s,]+/",$RAWAPADD);
#$RAWFMLNS = shell_exec('wc -l /home/pi/www/db/contact_data.csv');
#$FMLNS = preg_split("/[\s,]+/",$RAWFMLNS);
#$YOURADD = $_SERVER['REMOTE_ADDR'];
$RAWTIME = time();
$SYSTIME = date("Y-m-d H:i",time());
$SYSCLK = preg_split("/[\s,]+/",$SYSTIME);

#$COMMAND = $_GET["do_what"];
$COMMAND = "Fred";
#$text = $COMMAND;
?>


<html>
	<head>
		<title>&#x3BCPi Backup</title>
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
								<h1><a href="/"><img src="/content/images/logo_uP-273x80.png" alt="BibleBox" width="273" height="80"></a></h1>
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
									<li><a href="/content/stats.html">Statistics</a></li>

									</li>
									<li><a href="/controls/net.php" >Net </a> </li>
									<li><a href="/controls/control.php" >Control </a> </li>
								</ul>
							</nav>
					</header>
				</div>

			<!-- Banner -->
				<div id="banner-wrapper">
					<div id="banner" class="box container" style="padding-bottom: 0px">
						<div class="row">
							<div class="7u 12u(medium)">
									<h3>Backup / Restore USB Flash</h3>							
							</div>
							
						</div>
					</div>
				</div>
                			<!-- Features -->
		

				<div id="features-wrapper" style="padding-top:0em">
					<div class="container">
						<div class="row" style="padding-left:0px">
							<div class="4u 12u(medium)" style="padding-top: 23px;">
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

									<?php 
										if ($usbsizraw = shell_exec("df |grep 'usb'") == NULL) {
//											$mnt = shell_exec("mount -t ntfs /dev/sda1 /media/usb");
											$mnt = shell_exec("sudo mount /dev/sda1 /media/usb ");
										
									//		echo "Not Mounted".$mnt;
										}
										if ($usbsizraw = shell_exec("df |grep 'usb'") == NULL) {
											echo "Error - no USB Drive detected. Attempt to mount returns: ".$mnt; // If there is no USB detected
										} else {             
											flush();
											$usbsizraw = shell_exec("df |grep 'usb'");
											$usbsiz =preg_split("/[\s,]+/",$usbsizraw);
											$usbavail = $usbsiz[3];
											echo "USB has: ".number_format(intval($usbavail)/1024,0) ." MB free<br>";
											flush();
											$rsfull=shell_exec("calcback.sh /home/pi/dummy");	// test a dummy backup to determine the size required																														flush();
											echo "Full Backup needs ".number_format(intval($rsfull)/1024,0)." MB.<br>";
											flush();
											if ( !file_exists( "/media/usb/mpbackup" ) && !is_dir( "/media/usb/mpbackup" ) ) {       // Is there already a backup on this drive? 
												echo "No existing MicroPi backup found on this memory.<br>";
												$rsyncthis = $rsfull;
											} else {
												$langcntr = shell_exec("wc -l /media/usb/mpbackup/home/pi/www/db/langlist.csv");
												$langcnt = preg_split("/[\s,]+/",$langcntr);
												$rsyncyar=shell_exec("du -s /media/usb/mpbackup");
												$rsyncya =preg_split("/[\s,]+/",$rsyncyar);
												echo "This USB holds a backup of ".number_format(intval($rsyncya[0])/1024,0). " MB.<br>";
												$rsyncthis = shell_exec("calcback.sh /media/usb/mpbackup");		
											}
											flush();

											if (intval($usbavail) > intval($rsyncthis)) { 
												echo "<p style='color: black;'>This Backup will use an additional  ".number_format(intval($rsyncthis)/1024,0). " MB.<br></p>";
												flush();
											} else {
												echo "<p style='color: red;'>This backup exceeds the available space.<BR> It requires an additional ".number_format( (intval($rsyncthis) - intval($usbavail))/1024 ,0). " MB.<br></p>";
											}
										}  // Forget the whole thing
									
									?>
								 
								</section>

							</div>

					       		<div class="8u 12u(medium)">
								<!-- Box -->
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
									<H4> Backup/Restore Function </H4>
									"Backup" - Add contents of device to any exisiting material on the USB. <br> 
									"Restore All" - Overwrite everything on the device with USB contents, deleting ALL existing material. <br> 
									"Restore Sel" - ADD languages selected by check marks to existing material.
								</section>
							</div>
					</div> <!-- row -->
						<div class="row" style="padding-left:0px">
					       		<div class="8u 12u(medium)">
								<!-- Box -->
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
									<H4><?php echo $langcnt[0]; ?> Languages found on this USB backup</H4> 
							<!--			<button class="button icon fa-check" onclick='selects()' value="Sel_All">Sel All </button>
										<button class="button icon fa-times" onclick='deSelect()' value="Clr_All">Clr All </button>  -->
						
									<form action="bakupexec.php" method="post">
										<button class="button icon fa-Restore" type="submit" name="do_what" value="restore_sel" >Restore Sel</button>
										<button class="button icon fa-Restore" type="submit" name="do_what" value="restore_all" >Restore All</button>
									<table>
									<tr style="background-color:#d0d0d0"><td> <input type="checkbox" onclick='toggle()' id="lang" name="all" value="set"> </td><td>ISO</td><td>Language</td><td>Source</td><td>Size</td></tr>
<!--									<tr style="background-color:#d0d0d0"><td><input type="checkbox" id="lang" name="all" value="all"></td><td>ISO</td><td>Language</td><td>Source</td><td>Size</td></tr>  -->
									<?php 
									$row = 1;
									if (($fh = fopen("/media/usb/mpbackup/home/pi/www/db/langlist.csv", "r")) !== FALSE ){
											$num = 0;										
											while (($data = fgetcsv($fh, 1000, ",")) !== FALSE) {
	        									$num = count($data);
//     	   									$row++;
											$fnUC = $data[0]."_clone".$data[2].".log";
											$fn = strtolower($fnUC);
 //    	   									echo "<tr><td>".'<input type="checkbox" id="lang" name="'.$data[0].'" value="'.$data[0].'"> </td><td>'.$data[0]." </td><td><a href=\"/db/$fn\" download=\"$fn\" type=\"application/octet-stream\">".$data[1]." </a></td><td> ".$data[2]." </td><td> ";
     	   									echo "<tr><td>".'<input type="checkbox" name="lang[]" value="'.$data[0].'"> </td><td>'.$data[0]." </td><td><a href=\"/media/usb/mpbackup/home/pi/www/db/$fn\" download=\"$fn\" type=\"application/octet-stream\">".$data[1]." </a></td><td> ".$data[2]." </td><td> ";
     	   									$row++;

											if ($data[2] == "SE" ){
												$duc = "du -s -B M /media/usb/mpbackup/home/pi/www/scriptureearth.org/data/".$data[0];
												$dur = shell_exec($duc);
												$siz = preg_split("/[\s,]+/",$dur);
												echo $siz[0]."</td></tr>"; 
											}
											else {
												$duca = "du /media/usb/mpbackup/home/pi/www/scriptureearth.org/data/".$data[0]."/audio";
												$dura = shell_exec($duca);
												$siza = preg_split("/[\s,]+/",$dura);
												# $siz = preg_grep("/Words of Life",$dut);
												#echo var_dump($siz);
												#echo $siz[0]."</td></tr>";											
												$ducv = "du /media/usb/mpbackup/home/pi/www/scriptureearth.org/data/".$data[0]."/audio";
												$durv = shell_exec($ducv);
												$sizv = preg_split("/[\s,]+/",$durv);
												echo  round((($siza[0] + $sizv[0])/1024),0) ."M</td></tr>";

											}
    										}  //while
    									fclose($fh);
									}  // if found csv
									?>
									</table>
									</form>
								</section>
							</div>





							<div class="3u 12u(medium)">
						<!-- Box large Buttons-->
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

									<h4> </h4>
										<form action="rusure.php" method="get"><button class="button icon fa-Backup" type="submit" name="do_what" value="backup" >Backup</button></form>
										<form action="rusure.php" method="get"><button class="button icon fa-Backup" type="submit" name="do_what" value="format" >Format</button></form>

										<form action="control.php" method="get" id="stats"><button class="button icon fa-thumbs-down" type="submit" name="sortOrder" value="DESC" name="sortBy" value="counter">Cancel </button></form> 
	

								</section>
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

	       <script type="text/javascript">  
            function selects(){  
                var ele=document.getElementsByName('lang[]');  
                for(var i=0; i<ele.length; i++){  
                    if(ele[i].type=='checkbox')  
                        ele[i].checked=true;  
                }  
            }  
            function deSelect(){  
                var ele=document.getElementsByName('lang[]');  
                for(var i=0; i<ele.length; i++){  
                    if(ele[i].type=='checkbox')  
                        ele[i].checked=false;  
                      
                }  
            }

            function toggle(){  
                var ele=document.getElementsByName('lang[]');  
                for(var i=0; i<ele.length; i++){  
                    if(ele[i].type=='checkbox')
				  if (ele[i].checked == true) {  
                        ele[i].checked=false; 
				   } else {
                        ele[i].checked=true; 
			        }
                      
                }  
            }      
         
        </script>  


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
