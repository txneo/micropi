<?php 
$RAWTIME = time();
$SYSTIME = date("Y-m-d H:i",time());
$SYSCLK = preg_split("/[\s,]+/",$SYSTIME);
#$SSID = $_GET["psph"];

?>
<html>
	<head>
		<title>&#x3BCPi Change Password</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta http-equiv="Expires" content="-1">
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="icon" href="/content/favicon.ico">
		<link rel="stylesheet" href="/content/assets/css/main.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->

	</head>




<style>
    .chpwd-wrapper{
        width: 100%;
    }
    .chpwd-wrapper form{
/*        background-color: #ffc; 
        border: 1px solid #cc9;  */
        padding: 10px;
        font-family: verdana;
        width: 90%;
        font-size: 1em;
    }
    .field-wrapper{
        margin: 2px 0 2px 0;
        padding: 0;
    }
    .chpwd-wrapper label{
        float: left;
        text-align: right;
        margin: 0 5px 0 0;
        width: 30%;
    }
    .chpwd-wrapper input{
        width: 200px;
        border: 3px solid #444444;
    }
    .confirm-message{
        margin: 10;
        padding: 10;
        font-size: 1em;
    }
</style>





	<body  class="homepage">
		<div id="page-wrapper">

			<!-- Header -->
				<div id="header-wrapper" style="padding-top: 1em;padding-bottom: 0em;"">
					<header id="header" class="container" style="margin-bottom: 1em;">

						<!-- Logo -->
							<div id="logo">
								<h1><a href="control.php"><img src="/content/images/logo_uP-273x80.png" alt="MicroPi" width="273" height="80"></a></h1>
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
											<li><a href="control.php">Controls</a></li>
											<li><a href="/content/chat.html">Chat</a></li>
											<li><a href="/content/stats.html">Statistics</a></li>
											<li><a href="/db/contact_data.csv" type="application/octet-stream">ContactData</a></li>
											<li><a href="/controls/control.php">Controls</a></li>
											<li><a href="/content/about.php">About</a></li>
										</ul>
									</li>
									<li><a href="/controls/net.php" >Net </a> </li>
								</ul>
							</nav>

					</header>
		</div>

			<!-- Banner -->
				<div id="banner-wrapper">
					<div id="banner" class="box container" style="padding-bottom: 0px">
						<div class="row">
							<div class="7u 12u(medium)">
									<h3></h3>							
							</div>
							<div class="5u 12u(medium)" style="padding-top: 23px;">
			
								<?php 
									echo "Version: ".$_SERVER['VER']."<br>SysTime: ".$SYSTIME;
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
							<div class="5u 12u(medium)">
						<!-- Box large Buttons-->
							<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
							<div class="chpwd-wrapper">
								<h3>Change Password</h3>
								
								<form action="chpwd2.php" method=get>
									<h4>Old Password </h4>
									<input  style="width: 98%" type="password" id="opass2" name="opass" placeholder="Old Password" >
									<h4>New Password </h4>
									<input  style="width: 98%" type="password" id="password2" name="password" placeholder="New Password" onkeyup="checkPass();">
									<h4>Confirm Password</h4>					
									<input  style="width: 98%" type="password" id="confirm2" name="confirm" placeholder="Confirm Password" onkeyup="checkPass();">								
									<span id="confirm-message2" class="confirm-message">&nbsp; .</span>
									<h4>&nbsp; </h4>
								</form>
							</div>
							</section>
							</div>

<!--

    <form>
        <div class="field-wrapper">
            <label for="password2">Password:</label>
            <input type="password" name="password" id="password2" onkeyup="checkPass();">
        </div>
        <div class="field-wrapper">
            <label for="confirm2">Confirm Password:</label>
            <input type="password" name="confirm" id="confirm2" onkeyup="checkPass();">
            <span id="confirm-message2" class="confirm-message"></span>
        </div>
    </form>

-->


             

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


<!--	<script src="/content/assets/js/files-top.js"></script>
	<script src="/content/assets/js/vc_tally.js"></script>  -->

			<script>
				var oPW = document.getElementById("opw");
				var oPW = document.getElementById("npw");
				var oPW = document.getElementById("cpw");

			</script>









<script type="text/javascript">
function checkPass()
{
    //Store the password field objects into variables ...
    var password = document.getElementById('password2');
    var confirm  = document.getElementById('confirm2');
    //Store the Confirmation Message Object ...
    var message = document.getElementById('confirm-message2');
    //Set the colors we will be using ...
    var good_color = "#66cc66";
    var bad_color  = "#ff6666";
    //Compare the values in the password field 
    //and the confirmation field
//	        message.innerHTML             = '<img src="../content/images/publish_x.png" alt="Passwords Do Not Match!">';
    if (password.value != "") {
	    if(password.value == confirm.value){
	        //The passwords match. 
	        //Set the color to the good color and inform
	        //the user that they have entered the correct password 
	        confirm.style.backgroundColor = good_color;
	        message.style.color           = good_color;
	        message.innerHTML             = '<img src="../content/images/tick.png" alt="Passwords Match!"><BR> <button class="button icon fa-key" type="submit">Change password</button>';
	    }else{
	        //The passwords do not match.
	        //Set the color to the bad color and
	        //notify the user.
	        confirm.style.backgroundColor = bad_color;
	        message.style.color           = bad_color;
	        message.innerHTML             = '<img src="../content/images/publish_x.png" alt="Passwords Do Not Match!">';
	    }
    }
}  
</script>



































	</body>
</html>
