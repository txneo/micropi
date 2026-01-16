//logfile needs to be defined to fill the shoutbox with content
//where2 is a url which gets called when ###END### is found in the data
//local host represents the TLD of the device

var $j = jQuery.noConflict();
var notend;

$j(document).ready(function() {

	// toggle nav on-click	
//	$j('#menu-icon').click(function () {
//		$j('#top-nav ul').slideToggle(500);
//		console.log('clicked menu icon');
//	});

	// get forban
//	$j.get('/forban_link.html', function(data) {
//        $j('div#forban_link').html(data);
//    });
	
	// get station counter
//	$j.get('/station_cnt.txt', function(data) {
//        $j('div#station').html(data);
//    });
   	
   	// tells you there is a ShoutBox error
   	$j('div#shoutbox').ajaxError(function() {
        $(this).text( "Triggered ajaxError handler on shoutbox" );
    });
	
	// submits new text to ShoutBox
//	$j("#sb_form").submit(function(event) {

//        event.preventDefault();
//	    post_shoutbox();
//    });


    function setend(){
	   notend = true;
	};
	setend();
//	nextwindow = "http://"+localhost+where2;
//	notend = true;
    display_shoutbox();
//    $j('div#report').html("DONE");
//	window.location.href = nextwindow;  //these variables are passed by the calling page 
});

//	nextwindow = "http://"+localhost+where2;
//	window.location.href = nextwindow;  //these variables are passed by the calling page 



function display_shoutbox() {
//	var showfile=logfile;
	if (notend == true ) {
		refresh_shoutbox();
		refresh_time_sb();
	} else {
	window.location.href = "http://"+localhost+where2;
     }
}

function refresh_shoutbox () {
    $j.get(logfile, function(data) {
   		$j('div#report').html(data);
		tsts = data.includes("###END###");
		if ( tsts > 0 ){
//		if ( data.search("test" ) > 0 ){
			notend = false;
		}
   	});
}


//function refresh_time_sb (cfile) {
function refresh_time_sb () {

    // Refresh rate in milli seconds

    mytime=setTimeout('display_shoutbox()', 5000);   // normally 5000
}



