##################################################################
# Restore from USB backup GRN Metadata for the program sets

# getgrnmet.sh langcode

while IFS=, read -r iso grnid progno; 
do
    if [ ! -f "/home/pi/www/5fish/grn-media/set/$progno.json" ]
then
#	wget -O /home/pi/www/5fish/grn-media/set/$progno.json "https://api.globalrecordings.net/feeds/set/$progno?app=6&v=249&gl=mx&i=$1&prettyprint"
	cp /media/usb/mpbackup/home/pi/www/5fish/grn-media/set/$progno.json /home/pi/www/5fish/grn-media/set
    fi
#done < /home/pi/www/5fish/grn-media/grn-progs-MP3.csv
done < /home/pi/www/db/restgrnMP3.csv

while IFS=, read -r iso grnid progno; do
    if [ ! -f "/home/pi/www/5fish/grn-media/set/$progno.json" ] # This will prevent getting one if the MP3 set already got one for this Program Set. OK? 
then
#	wget -O /home/pi/www/5fish/grn-media/set/$progno.json "https://api.globalrecordings.net/feeds/set/$progno?app=6&v=249&gl=mx&i=$1&prettyprint" 
	cp /media/usb/mpbackup/home/pi/www/5fish/grn-media/set/$progno.json /home/pi/www/5fish/grn-media/set
    fi

#done < /home/pi/www/5fish/grn-media/grn-progs-MP4.csv
done < /home/pi/www/db/restgrnMP4.csv


##### Now get pictures





grep "\.jpg" /home/pi/www/5fish/grn-media/set/*.json| sed -e 's|^.*"picture": "||'g -e 's|",$||'| sort |uniq >pics2get.txt

while IFS= read -r pic; 
do
    if [ ! -f "/home/pi/www/5fish/grn-media/pics/720x480/$pic" ]
      then
         if [ ! -d "/home/pi/www/5fish/grn-media/pics/720x480" ]
          then
            mkdir /home/pi/www/5fish/grn-media/pics/720x480
         fi
#	wget -nv -O /home/pi/www/5fish/grn-media/pics/720x480/$pic "https://static.globalrecordings.net/720x480/$pic" 2>&1 | tee -a /home/pi/www/5fish/grn-media/grnpic74.log
    fi

    if [ ! -f "/home/pi/www/5fish/grn-media/pics/360x240/$pic" ]
      then
         if [ ! -d "/home/pi/www/5fish/grn-media/pics/360x240" ]
          then
            mkdir /home/pi/www/5fish/grn-media/pics/360x240
         fi
#	wget -nv -O /home/pi/www/5fish/grn-media/pics/360x240/$pic "https://static.globalrecordings.net/360x240/$pic" 2>&1 | tee -a /home/pi/www/5fish/grn-media/grnpic32.log
    fi

done < /home/pi/www/pics2get.txt
rm /home/pi/www/pics2get.txt
## Build JSON.conf here? 

