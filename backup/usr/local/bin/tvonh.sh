#!/bin/bash
#Turn on TV 
echo "on 0" |cec-client -s -d 1
#and make the MicroPi the active input
echo "as 0.0.0.0" |cec-client -s -d 1
touch /home/pi/www/tmp/kiosk
chmod 777 /home/pi/www/tmp/kiosk

