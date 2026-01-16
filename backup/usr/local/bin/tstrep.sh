#!/bin/bash
#not used in prod only for test
logf="/home/pi/www/tmp/grn.log"
getf="/home/pi/www/tmp/shellget.txt"
got=$(wc -l /home/pi/www/tmp/grn.log)
toget=$(wc -l /home/pi/www/tmp/shellget.txt)
got1=${got/$logf} # trim the strings
toget1=${toget/$getf} # trim off the path
#     per=$((((got1 * 100)) / ((toget1 * 100))))
#	per=$((per * 100)) 
echo Recieved $got1 of $toget1 files. >/home/pi/www/tmp/report1.html  
cat /home/pi/www/tmp/report1.html 
