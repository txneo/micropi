
<?php 
// Build new conf.json for 5fish setting #disp to anything but 0 causes a printout of the json
function mkJSON($disp) {


// get MP3 list

	$fn = "/home/pi/www/5fish/grn-media/grn-progs-MP3.csv";
	$MPdb = fopen($fn,"r");
	if ($MPdb === false) {
		die('mkJSON Cannot open ' . $fn);
	}
	$mparra3 = [];
	while (($rec = fgetcsv($MPdb)) !== false) {
		$mparra3[] = $rec[2];
	}
	fclose($MPdb);
	$MP3Set = json_encode($mparra3,JSON_PRETTY_PRINT);
//	unset ($mparr);

// Now get MP4 list

	$fn = "/home/pi/www/5fish/grn-media/grn-progs-MP4.csv";
	$MPdb = fopen($fn,"r");
	if ($MPdb === false) {
		die('mkJSON Cannot open ' . $fn);
	}
	$mparrv4 = [];
	while (($rec = fgetcsv($MPdb)) !== false) {
		$mparrv4[] = $rec[2];
	}
	fclose($MPdb);
	$MP4Set = json_encode($mparrv4,JSON_PRETTY_PRINT);

// Now get 3GP list

	$fn = "/home/pi/www/5fish/grn-media/grn-progs-3GP.csv";
	$MPdb = fopen($fn,"r");
	if ($MPdb === false) {
		die('mkJSON Cannot open ' . $fn);
	}
	$mparrv3 = [];
	while (($rec = fgetcsv($MPdb)) !== false) {
		$mparrv3[] = $rec[2];
	}
	fclose($MPdb);
	$gpSet = json_encode($mparrv3,JSON_PRETTY_PRINT);

// Now get v-MP45-low list

	$fn = "/home/pi/www/5fish/grn-media/grn-progs-VMP4L.csv";
	$MPdb = fopen($fn,"r");
	if ($MPdb === false) {
		die('mkJSON Cannot open ' . $fn);
	}
	$mparrv4l = [];
	while (($rec = fgetcsv($MPdb)) !== false) {
		$mparrv4l[] = $rec[2];
	}
	fclose($MPdb);
	$vmp4lowset = json_encode($mparrv4l,JSON_PRETTY_PRINT);
//	unset ($mparr);
// Now get the version from the real site

	$json = '/home/pi/www/tmp/5fish.json';
	if (file_exists($json)) {
		$fn = fopen($json ,"r");
	     while (!feof($fn)) {
		       $line = fgets($fn);
		  if ( strpos($line, 'ersion')) {
		    $verline = preg_split("/[\s,]+/",$line);
              $VERSION = $verline[2];
	         break;
	 	  } //if strpos
		} //while
		fclose($fn);
	} else {
           $VERSION = "250";
    }

// get and format the new date
//             "date": "20211222083319+0000"
//             "date": "2021 12 22 08 33 19+0000"

//	$jsondate = date("YmdHis"."+0000");
	$jsondate = "20220101163527+0000";
	$jsonhand = fopen("/home/pi/www/5fish/conf.json", "w");

$template = <<<EOD
{
    "feeds": [
        "http:\/\/5fish.biblebox\/grn-media\/"
    ],
    "refresh_interval": 20,
    "pictures": [
        "http:\/\/5fish.biblebox\/grn-media\/pictures\/"
    ],
    "pic_black": [
    ],
    "samples": [
    ],
    "youtube": [
    ],
    "jf_black": [
    ],
    "expire": [
        {
            "type": "language",
            "key": "all",
            "date": "$jsondate"
        }
    ],
    "morphology": "setPath+setFileBase+affix+fileSuffix+extension",
    "formats": [
        {
            "format": "mp3-low",
            "paths": [
                "http:\/\/5fish.biblebox\/grn-media\/Audio_MP3_low\/"
            ],
            "affix": "M",
            "extension": ".mp3",
            "sets": $MP3Set
        },
        {
            "format": "3gp",
            "paths": [
                "http:\/\/5fish.biblebox\/grn-media\/Slideshow_3GP\/"
            ],
            "affix": "",
            "extension": ".3gp",
            "sets": $gpSet
        },
        {
            "format": "mp4",
            "paths": [
                "http:\/\/5fish.biblebox\/grn-media\/Slideshow_MP4\/"
            ],
            "affix": "",
            "extension": ".mp4",
            "sets": $MP4Set
        },
        {
            "format": "v-mp4-low",
            "paths": [
                "http:\/\/5fish.biblebox\/grn-media\/Video_low_MP4s\/"
            ],
            "affix": "",
            "extension": ".mp4",
            "sets": $vmp4lowset
        }
    ],
    "version": $VERSION
}
EOD;

	fwrite($jsonhand, $template);
	fclose($jsonhand);
	if ($disp != 0) {
		echo nl2br($template);
	}
}
?>







