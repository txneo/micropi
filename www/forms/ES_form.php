<!DOCTYPE HTML>
<html>
	<head>
		<title>Formulario de Contacto</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="icon" href="favicon.ico">
		<link rel="stylesheet" href="/content/assets/css/main.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->
		<style> .text-success{color:#3c763d}a.text-success:focus,a.text-success:hover{color:#2b542c}.text-danger{color:#a94442}a.text-danger:focus,a.text-danger:hover{color:#843534} </style>

	</head>
	<body class="homepage">
		<div id="page-wrapper">

			<!-- Header -->
				<div id="header-wrapper">
					<header id="header" class="container">

						<!-- Logo -->
							<div id="logo">
								<h1><a href="/content/"><img src="/content/images/logo.png" width="273" height="80" alt="MicroPi"></a></h1>
							</div>

						<!-- Nav -->
							<nav id="nav">
								<ul>
									<li class="current"><a href="/content/">Inicio</a></li>
									<li>
										<a href="#">Archivos</a>
										<ul>
											<li><a href="/content/video.html">Video</a></li>
											<li><a href="/content/audio.html">Audio</a></li>
											<li><a href="/content/text.html">Libros</a></li>
                                            						<li><a href="/content/images.html">Imagenes</a></li>
   											<li><a href="/content/software.html">Aplicaciones</a></li>
										</ul>
									</li>
									<li><a href="/content/about.html">Acerca de</a></li>
								</ul>
							</nav>

					</header>
				</div>

                
           <!-- iFrame view of folders - recommend h5ai view -->     
         		<div id="banner-wrapper">
     	 			<div id="banner" class="box container">
                    			<div class="row">
<?php
//index.php

$error = '';
$name = '';
$email = '';
$tele = '';
$message = '';

function clean_text($string)
{
 $string = trim($string);
 $string = stripslashes($string);
 $string = htmlspecialchars($string);
 return $string;
}

if(isset($_POST["submit"]))
{
 if(empty($_POST["name"]))
 {
  $error .= '<p><label class="text-danger">Se requiere un nombre</label></p>';
 }
 else
 {
  $name = clean_text($_POST["name"]);
  if(!preg_match("/^[a-zA-Z ]*$/",$name))
  {
   $error .= '<p><label class="text-danger">Solo letras y espacios</label></p>';
  }
 }
 if(!empty($_POST["email"]))
 {
  $email = clean_text($_POST["email"]);
  if(!filter_var($email, FILTER_VALIDATE_EMAIL))
  {
   $error .= '<p><label class="text-danger">dirección de correo mal formatada</label></p>';
  }
 }
 if(!empty($_POST["tele"]))
 {
  $tele = clean_text($_POST["tele"]);
 }

if(empty($_POST["message"]))
{
$error .= '<p><label class="text-danger">¿No quiere dejar un mensaje?</label></p>';
}
 else
 {
  $message = clean_text($_POST["message"]);
 }

 if($error == '')
 {
  $file_open = fopen("/home/pi/www/db/contact_data.csv", "a");
  $no_rows = count(file("/home/pi/www/db/contact_data.csv"));
  if($no_rows > 1)
  {
   $no_rows = ($no_rows - 1) + 1;
  }
  $form_data = array(
   'sr_no'  => $no_rows,
   'nombre'  => $name,
   'correo'  => $email,
   'número' => $tele,
   'message' => $message,
   'timedate' => date("Y-m-d H:i",time())
  );
  fputcsv($file_open, $form_data);
  $error = '<label class="text-success"><p>Gracias por contactarnos.</p></label>';
  $name = '';
  $email = '';
  $tele = '';
  $message = '';
 }
}

?>


  <div class="container">

	<h3 align="center">Para contactar el operador de este sitio...</h3>
		<p> deja tus datos y un comentario.</p>

   <div class="12u" style="margin:0 auto; float:none;">
    <form method="post">

     <br />
     <?php echo $error; ?>
     <div class="form-group">
      <label>nombre</label>
      <input type="text" name="name" maxlength="50" placeholder="Nombre obligatorio" class="form-control" value="<?php echo $name; ?>" />
     </div>
     <div class="form-group">
      <label>direcci&oacute;n de correo</label>
      <input type="text" name="email" maxlength="25" class="form-control" placeholder="Correo" value="<?php echo $email; ?>" />
     </div>
     <div class="form-group">
      <label>numero de teléfono</label>
      <input type="text" name="tele" maxlength="15" class="form-control" placeholder="Número" value="<?php echo $tele; ?>" />
     </div>
     <div class="form-group">
      <label>mensaje</label>
      <textarea name="message" maxlength="512" class="form-control" placeholder="Mensaje obligatorio"><?php echo $message; ?></textarea>
     </div>
     <div class="form-group" align="center">
      <input type="submit" name="submit" class="btn btn-info" value="Enviar" />
     </div>
    </form>
   </div>
  </div>
 </body>
</html>

  		 			</div>
  	   			</div>
    			</div>
                
                
                                           
			<!-- Features --><!-- Main --><!-- Footer -->
				<div id="footer-wrapper">
					<footer id="footer" class="container">
						<div class="row">
							<div class="12u">
								<div id="copyright">
									<ul class="menu">
										<li>Gratis desde 2018</li>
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
			<!--[if lte IE 8]><script src="/content/assets/js/ie/respond.min.js"></script><![endif]-->
			<script src="/content/assets/js/main.js"></script>

	</body>
</html>
