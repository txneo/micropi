#!/bin/bash
SEARCH="$*"
#find -L /home/pi/www/Shared | grep "mp4\|mov" >/home/pi/Kiosk/videos.txt
grep "${SEARCH}" /home/pi/Kiosk/videos.txt >/home/pi/Kiosk/videosf.txt
#sed -i 's|/home/pi/www||' /home/pi/Kiosk/videos.txt
sed 's|/home/pi/www||' /home/pi/Kiosk/videosf.txt > /home/pi/Kiosk/videos.txt
wc -l /home/pi/Kiosk/videos.txt| awk '{print $1}'
exit 0

