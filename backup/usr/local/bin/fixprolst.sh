#!/bin/bash
rm /home/pi/Kiosk/PromoVideos/provids.m3u
sed 's|,|\n|g' /home/pi/Kiosk/PromoVideos/ncurrprovidlist.txt > /home/pi/Kiosk/PromoVideos/currprovidlist.txt
rm ncurrprovidlist.txt
sed 's|^|/home/pi/Kiosk/PromoVideos/|' /home/pi/Kiosk/PromoVideos/currprovidlist.txt >/home/pi/Kiosk/PromoVideos/providlist.txt
wc -l /home/pi/Kiosk/PromoVideos/providlist.txt| awk '{print $1}'
echo "#EXTM3U" >/home/pi/Kiosk/PromoVideos/provids.m3u

while IFS= read -r line
  do
  echo "file://"$line >>/home/pi/Kiosk/PromoVideos/provids.m3u		
  done < "/home/pi/Kiosk/PromoVideos/providlist.txt"
exit 0

