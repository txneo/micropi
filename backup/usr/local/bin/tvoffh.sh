#!/bin/bash
#Turn off TV 
rm /home/pi/www/tmp/kiosk
echo "standby 0.0.0.0" |cec-client -s -d 1
