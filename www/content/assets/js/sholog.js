
var end = false;
var isoele = document.getElementById("iso");
   actiso = isoele.innerHTML; 

logfile = "/db/" + actiso + "_clonese.log";


function fetchLogContent() {
  fetch(logfile)
    .then(response => response.text())
    .then(data => {
      const logContentElement = document.getElementById('logContent');
      logContentElement.textContent = data;
	 logContentElement.scrollTop = logContentElement.scrollHeight;
       end = data.includes("clonese.sh complete");
	  if ( end == false ) {
	 	logContentElement.scrollTop = logContentElement.scrollHeight;
	  }
    })
    .catch(error => {
      console.error('Error fetching log content:', error);
    });
}

// Fetch log content every 1 seconds
if ( end == false ) {
    setInterval(fetchLogContent, 1000);
}





//if(typeof(EventSource) !== "undefined") {
	//create an object, passing it the name and location of the server side script
//	var eSource = new EventSource("/loadse.php");
//	eSource.onopen = function() {
//	    document.getElementById("iso").innerHTML = "<H4>Autoload in progress: for $iso -- $name</H4>";
//	 };
//
//  	eSource.onmessage = function(event) {
//    		document.getElementById("clonelog").innerHTML = event.data + "<br>";
//document.getElementById("clonelog").innerHTML "Schnorty!! <br>";
//	    document.getElementById("restit").innerHTML = "<H4>Autoload1 in progress: for $iso -- $name</H4>";
//	};

	//detect message receipt
//	eSource.addEventListener("message", function(event) {
		//write the received data to the page
//		document.getElementById("clonelog").innerHTML += event.data + "<br>";
//	});

//}else {
//	document.getElementById("clonelog").innerHTML="Whoops! Your browser doesn't receive server-sent events.";
//}
					


