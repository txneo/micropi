#!/usr/bin/php
<?php
$filename = $argv[1];
$handle = fopen($argv[1], "r");

if ($handle) {

$input1 = fgets($handle);

var_dump( explode( '          Cell  ', $input1 ) );

}
?>
