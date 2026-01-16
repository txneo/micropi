#!/bin/bash
rm /home/pi/Kiosk/PromoVideos/provids.m3u
#find -L /home/pi/Kiosk/PromoVideos | grep "mp4\|mov\|3pg\|mpg\|wmv\|webm\|m4v" >/home/pi/Kiosk/PromoVideos/providlist.txt
find -L /home/pi/Kiosk/PromoVideos | grep "\.mp4\|\.mov\|\.mpg\|\.wmv\|\.webm$" | grep -v "/\." >/home/pi/Kiosk/PromoVideos/providlist.txt
#sed -i 's|/home/pi/www||' /home/pi/Kiosk/vidlist.txt
wc -l /home/pi/Kiosk/PromoVideos/providlist.txt| awk '{print $1}'
echo "#EXTM3U" >/home/pi/Kiosk/PromoVideos/provids.m3u

while IFS= read -r line
  do
  echo "file://"$line >>/home/pi/Kiosk/PromoVideos/provids.m3u
  done < "/home/pi/Kiosk/PromoVideos/providlist.txt"
sed -e 's|/home/pi/Kiosk/PromoVideos/||' /home/pi/Kiosk/PromoVideos/providlist.txt > /home/pi/Kiosk/PromoVideos/currprovidlist.txt 
#cat providlist.txt >>provids.m3u
exit 0

