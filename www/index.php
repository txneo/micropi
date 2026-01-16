<!DOCTYPE html>
<html>
<head><title>Redirect</title>
<!-- <meta http-equiv="refresh" content="0;url=http://mpi.local/content/" /> -->
<?php echo '<meta http-equiv="refresh" content="0;url='.$_SERVER['REQUEST_SCHEME'].'://'.$_SERVER['SERVER_NAME'].'/content/'.'"'; ?> 
<meta http-equiv='cache-control' content='no-cache, no-store, must-revalidate' />
<meta http-equiv='pragma' content='no-cache' />
<meta http-equiv='expires' content='0' />

</head>	
<body>
<?php 
// echo '<!-- <meta http-equiv="refresh" content="0;url='.$_SERVER['REQUEST_SCHEME'].'://'.$_SERVER['SERVER_NAME'].'/content/'.'" -->';
// echo "SEVER_NAME ".$_SERVER['SERVER_NAME'];
// echo "<br>SERVER_REQUEST_SCHEME ".$_SERVER['REQUEST_SCHEME']."<br>";

?>

</body>
</html>
