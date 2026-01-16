// get browser time 

function currentTime() {
  const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone;
  let offset = new Date().getTimezoneOffset();
  let daten = new Date();

  let timens = daten.toTimeString();
  var hourns = timens.substring(0,2);
  let minns = timens.substring(3,5);
  let times = hourns + ":" + minns;

  let datens = daten.toLocaleDateString();
  let brdate = daten.getFullYear() + "-" + addLeadingNumberZeros(daten.getMonth()+1,2)+ "-" + addLeadingNumberZeros(daten.getDate(),2);

  document.getElementById('btime').value = times;     // hh:mm
  document.getElementById('bdate').value = brdate;    //yyyy-mm-dd
  document.getElementById('tz').innerHTML = "Fields set to local browser time with Time Zone <B> " + timezone +"</B>.";
  document.getElementById('tzf').value = timezone; // pass timezone to device

  let t = setTimeout(function(){ currentTime() }, 30000);
}

function addLeadingNumberZeros(number, totalLength) {
  return String(number).padStart(totalLength, '0');
}

 
currentTime();
