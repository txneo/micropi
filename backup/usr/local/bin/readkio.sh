#!/bin/bash
grep "cvlc" /home/pi/Kiosk/kio.sh |sed -f /usr/local/bin/readkio.sed >/home/pi/Kiosk/currkio.txt 
