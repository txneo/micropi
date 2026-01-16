<!DOCTYPE HTML>

<?php 

#include("/home/pi/www/controls/modctl.php"); 

#$BBHOSTNAME = getbbhostname();
#$BBSSID = getssid();
#$BBCHANNEL = getchannel();
$RAWSIZE = shell_exec('df -Hl | grep root');
$time = date('r');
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
# Find out if Captive portal is on or off 
#$filename = "/etc/dnsmasq.conf";
#$searchfor = '#address=/#/192.168.50.1';
#$fh = fopen($filename, 'r');
#$olddata = fread($fh, filesize($filename));
# $sp = strpos($olddata, $searchfor);
#if(strpos($olddata, $searchfor) != false) {
#           $CP = "Off";
#}
#else {
#          $CP = "On";
#}
#fclose($fh);
?>


<html>
			<!-- Banner -->

                			<!-- Features -->
				<div id="features-wrapper" style="padding-top:0em">
					<div class="container">
						<div class="row" style="padding-left:0px">
							<div class="3u 12u(medium)">
						<!-- Box large Buttons-->
								<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">

									<h4>Storage / Almacenamiento </h4>
			
										<?php 	echo "Partition: ".$SIZE[1]."<br> Used: ".$SIZE[2]." - ".$SIZE[4]."<br>Remaining: ".$SIZE[3];   
										flush();
										?>
								</section>
							</div>





		       <div class="12u 12u(medium)">
<?php 
			sleep(5);
			$fn = "/home/pi/www/db/" . $iso . "_clonese.log";
			$fh = fopen($fn, 'r');
			echo fread($fh,1000000);			

?>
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


	<script src="/content/assets/js/files-top.js"></script>
	<script src="/content/assets/js/vc_tally.js"></script>


	</body>
</html>
