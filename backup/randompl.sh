#!/bin/bash
find -L /Shared | grep "mp4\|mov" >videos.txt
vidcount=$(wc -l videos.txt| awk '{print $1}')
rm kio2.sh
for i in 1 2 3 4 5
do
pick=$((1 + $RANDOM % $vidcount))
file=$(sed "${pick}q;d" videos.txt)
echo "cvlc -I http --http-port 8080 --http-password 1234 --no-osd --x11-display :0 -f --play-and-exit /home/pi/www/"$file  >>kio2.sh
#.local/bin/qr "http://mpi.local/$file" >qr$i.png

done
echo "exit 0" >>kio2.sh
chmod +x kio2.sh
exit 0

