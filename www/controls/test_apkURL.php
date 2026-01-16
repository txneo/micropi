<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Find apk URL</title>
</head>
<body>
<?php
if (isset($_GET['ISO'])) {
   $ISO = $_GET['ISO'];
   $test = preg_match('/^[a-z]{3}/', $ISO, $match);
   if ($test === 0)  {
       die("<br />$ISO wasn’t found.</body></html>");
   }
   $ISO = $match[0];
}
else {
   die ("<br />HACK!</body></html>");
}
if (isset($_GET['ROD'])) {
   $ROD = $_GET['ROD'];
   $test = preg_match('/^[A-Za-z0-9]{1,5}/', $ROD, $match);
   if ($test === 0)  {
       die("<br />$ROD wasn’t found.</body></html>");
   }
   $ROD = $match[0];
}
else {
   $ROD = '00000';
}
if (isset($_GET['Variant'])) {
   $Variant = $_GET['Variant'];
   $test = preg_match('/^[a-z]?/', $Variant, $match);
   if ($test === 0)  {
       die("<br />$Variant wasn’t found.</body></html>");
   }
   $Variant = $match[0];
}
else {
   $Variant = '';
}

$file = fopen("https://www.scriptureearth.org/data/findapkURL.php?ISO=$ISO&ROD=$ROD&Variant=$Variant", "r");
if (!$file) {
    echo "<p>Unable to open remote file.</p></body></html>";
    exit;
}
while (!feof ($file)) {
    $line = fgets ($file, 1024);
    /* This only works if the title and its tags are on one line */
    if (preg_match ('@\<p\>(.*)\</p\>@i', $line, $out)) {
    	echo $out[1];
    }
}
fclose($file);
?>
</body>
</html>