#!/bin/bash
#while IFS="," read -r mppath grnpath
logf="/home/pi/www/tmp/grn.log"
getf="/home/pi/www/tmp/shellget.txt"
#rm /home/pi/www/tmp/shellgot.txt
while IFS="," read -r mppath grnpath
 do
#wget -nv -O "$mppath" "$grnpath" 2>&1 | sed -e 's/^/<div class='message'><data class='def'>/' -e 's~$~</data></div>~' >> /home/pi/www/tmp/grn.log &
 #if [ ${grep "$grnpath" /home/pi/www/tmp/shellgot.txt} != 0 ]
#  then  ## did we already get it? 
    wget -nv -O "$mppath" "$grnpath" 2>&1 | tee -a /home/pi/www/tmp/grn.log &
  	while [ $(ps -ef | grep "wget" | wc -l) -gt 4 ]
	  do
		sleep 2
	  done
	got=$(wc -l /home/pi/www/tmp/grn.log)
	toget=$(wc -l /home/pi/www/tmp/shellget.txt)
# The followning lines trim the path off of the wc command output	
	got1=${got/$logf}
	toget1=${toget/$getf}
#	toget2=(( $toget1+4 ))
	echo Received $got1 of $toget1 files. >>/home/pi/www/tmp/reportlog.html 
	echo Received $got1 of $toget1 files. >/home/pi/www/tmp/report.html  
 #    echo "$mppath","$grnpath" >> /home/pi/www/tmp/shellgot.txt
 #fi
  done <"/home/pi/www/tmp/shellget.txt"

## Don't indicate DONE until we are really done

	while [ $(ps -ef | grep "wget" | wc -l) -gt 1 ]  ## the grep command finds itself, so if there is only one process all the others have finished and we're done.
	  do
		sleep 1
	  done
#	sleep 5
#	while [ $(ps -ef | grep "wget" | wc -l) -gt 1 ]  ## the grep command finds itself, so if there is only one process all the others have finished and we're done.
#	  do
#		sleep 1
#	  done
echo "###END###" >> /home/pi/www/tmp/grn.log
echo "###END###" >> /home/pi/www/tmp/report.html
