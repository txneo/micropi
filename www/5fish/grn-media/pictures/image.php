<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

/*
 * Available dimensions (5 Sept 2019):
 1024x683
 1125x750
 1620x1080
 1863x1242
 192x128
 210x140
 2160x1440
 300x200
 300x300 (not used by 5fish)
 320x213
 360x240 - MicroPi
 420x280
 480x320
 540x360
 640x480 (new since 15 Nov 2018)
 720x480 - MicroPi
 810x540
 900x560
 900x600
 960x640
 96x64
 */

//$available_widths =  array(2160, 1863, 1620, 1125, 1024, 960, 900, 900, 810, 720, 640, 540, 480, 420, 360, 320, 300, 210, 192, 96); // Order is important, note that some widths are the same for different heights
//$available_heights = array(1440, 1242, 1080,  750,  683, 640, 600, 560, 540, 480, 480, 360, 320, 280, 240, 213, 200, 140, 128, 64); // Order is important, note descending order is not guaranteed

$available_widths =  array(720, 360); // Order is important, note that some widths are the same for different heights
$available_heights = array(480, 240); // Order is important, note descending order is not guaranteed

//$fh = fopen("/home/pi/www/5fish/debug.txt","a");

// $path contains the requested image dimension (pixels) and filename (ie '/p/<width>x<height>/<filename>) (eg '/p/2160x1440/gn-00.jpg') /grn-media/pictures/366x206/audio-speech-heart.jpg 
// Extract requested dimensions
// Determine position of 'x' and '/' characters
//$dimension_delimiter_pos = strpos($path,'x', 4);
$dimension_delimiter_pos = strpos($path,'x', 4);

//$filename_delimiter_pos = strpos($path,'/', 6);
//$filename_delimiter_pos = strpos($path,'/', -14);
$filename_delimiter_pos = strpos($path,'/', 20);

//$pic_width = substr($path, 3, $dimension_delimiter_pos - 19) + 0;
$pic_width = substr($path, 20, $dimension_delimiter_pos - 20);

$pic_height = substr($path, $dimension_delimiter_pos + 1, $filename_delimiter_pos - $dimension_delimiter_pos - 1) + 0;
$filename = substr($path, $filename_delimiter_pos);

//fwrite($fh,"\nP ->".$path."\n");
//fwrite($fh,"\nDDP ->".$dimension_delimiter_pos."\n");
//fwrite($fh,"FNDP ->".$filename_delimiter_pos."\n");
//fwrite($fh,"PW ->".$pic_width ."\n");
//fwrite($fh,"PH ->".$pic_height."\n");
//fwrite($fh,"FN ->".$filename."\n");
//fclose($fh);
// Determine constraining dimension (height or width) for a 3:2 aspect ratio
if (($pic_width / $pic_height) >= (3 / 2)) { // Constraining dimension is height since the display is wider than 3:2
	// Find best match for the height
	$dimension_keys = get_keys_of_closest($pic_height, $available_heights);
    $potential_widths = sub_array($available_widths, $dimension_keys);
    // Find best match for the width
    $dimension_keys = get_keys_of_closest($pic_width, $potential_widths);
} else { // Constraining dimension is width
	// Find best match for the width
	$dimension_keys = get_keys_of_closest($pic_width, $available_widths);
	$potential_heights = sub_array($available_heights, $dimension_keys);
	// Find best match for the height
	$dimension_keys = get_keys_of_closest($pic_height, $potential_heights);
}
// all heights are unique so $dimension_keys should only contain one key
$dimension_key = $dimension_keys[0];
$closest_height = $available_heights[$dimension_key];
$closest_width = $available_widths[$dimension_key];

//$closest_height = $pic_height;
//$closest_width = $pic_width;

// Set URL to contain the path to the best image
//header('Location: https://static.globalrecordings.net/'.$closest_width.'x'.$closest_height.$filename,true,301); // Permanent redirect (301)
//header('Location: http://5fish.mobi/grn-media/pictures/'.$closest_width.'x'.$closest_height.$filename,true,301); // Permanent redirect (301)
header('Location: http://5fish.biblebox/grn-media/pics/'.$closest_width.'x'.$closest_height.$filename,true,301); // Permanent redirect (301)

exit;

/*
 * Pass in the number you're searching for as the first parameter and the array of numbers to the second
 * Modified from solution at https://stackoverflow.com/questions/5464919/find-a-matching-or-closest-value-in-an-array
 */
function get_keys_of_closest($search, $lengths) {
	$closest = null;
	$closest_keys = array();
	$number_of_values_below_search = 0;
	foreach ($lengths as $key => $length) {
		$smallest_difference = abs($search - $closest);
		$current_difference = abs($search - $length);
		if ($closest === null || $smallest_difference >= $current_difference) {
			$closest = $length;
			if ($smallest_difference == $current_difference) {
				$closest_keys[] = $key; // There might be multiple lengths the same
			} else {
				$closest_keys = array($key); // All previous dimensions are not as close as the current dimension	
			}
		}
		if (($length < $search) && ($number_of_values_below_search++ > 1)) {
			// Can quit after two values below $search
			break; // optimisation
		}
	}
	return $closest_keys;
}

/*
 * https://stackoverflow.com/questions/12543361/php-array-function-that-returns-a-subset-for-given-keys
 */
function sub_array(array $haystack, array $needle)
{
	return array_intersect_key($haystack, array_flip($needle));
}
