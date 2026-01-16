#!/bin/bash
SEARCH="$*"
echo $SEARCH >/home/pi/Kiosk/Search.txt
#find -L /home/pi/www/Shared | grep "\.mp4\|\.mov\|3pg\|\.mpg\|\.wmv\|\.webm$" >/home/pi/Kiosk/videos.txt
find -L /home/pi/www/data | grep "\.mkv\|\.mp4\|\.mov\|3pg\|\.mpg\|\.wmv\|\.webm$" >/home/pi/Kiosk/videos.txt
find -P /home/pi/www/Shared | grep "\.mkv\|\.mp4\|\.mov\|3pg\|\.mpg\|\.wmv\|\.webm$" >>/home/pi/Kiosk/videos.txt
grep -i "${SEARCH}" /home/pi/Kiosk/videos.txt >/home/pi/Kiosk/videosf.txt
#sed -i 's|/home/pi/www||' /home/pi/Kiosk/videos.txt
sed 's|/home/pi/www||' /home/pi/Kiosk/videosf.txt >/home/pi/Kiosk/videos.txt
wc -l /home/pi/Kiosk/videos.txt| awk '{print $1}'
exit 0

