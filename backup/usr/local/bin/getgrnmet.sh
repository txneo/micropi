##################################################################
# Get GRN Metadata for the program sets

# getgrnmet.sh langcode

while IFS=, read -r iso grnid progno; 
do
    if [ ! -f "/home/pi/www/5fish/grn-media/set/$progno.json" ]
	then
		wget -O /home/pi/www/5fish/grn-media/set/$progno.json "https://api.globalrecordings.net/feeds/set/$progno?app=6&v=249&gl=mx&i=$1&prettyprint"
    fi
done < /home/pi/www/5fish/grn-media/grn-progs-MP3.csv

while IFS=, read -r iso grnid progno; do
    if [ ! -f "/home/pi/www/5fish/grn-media/set/$progno.json" ] # This will prevent getting one if the MP3 set already got one for this Program Set. OK? 
	then
		wget -O /home/pi/www/5fish/grn-media/set/$progno.json "https://api.globalrecordings.net/feeds/set/$progno?app=6&v=249&gl=mx&i=$1&prettyprint" 
    fi
done < /home/pi/www/5fish/grn-media/grn-progs-MP4.csv

##### Now get pictures

grep "\.jpg" /home/pi/www/5fish/grn-media/set/*.json| sed -e 's|^.*"picture": "||'g -e 's|",$||'| sort |uniq >pics2get.txt

grep '"image": "' /home/pi/www/5fish/grn-media/set/*.json |sed -e 's|/home/pi/www/5fish/grn-media/set/[0-9]*\.json:[[:space:]]*"image": "||' -e 's|"$|.jpg|' | sort |uniq >>pics2get.txt

cat pics2get.txt |sort |uniq >pics2get.tmp
mv pics2get.tmp pics2get.txt

mkdir --parents /home/pi/www/5fish/grn-media/pics/720x480
mkdir --parents /home/pi/www/5fish/grn-media/pics/360x240

while IFS= read -r pic; 
do
    if [ ! -f "/home/pi/www/5fish/grn-media/pics/720x480/$pic" ]
      then
		wget -nv -O /home/pi/www/5fish/grn-media/pics/720x480/$pic "https://static.globalrecordings.net/720x480/$pic" 2>&1 | tee -a /home/pi/www/5fish/grn-media/grnpic74.log
    fi

    if [ ! -f "/home/pi/www/5fish/grn-media/pics/360x240/$pic" ]
      then
		wget -nv -O /home/pi/www/5fish/grn-media/pics/360x240/$pic "https://static.globalrecordings.net/360x240/$pic" 2>&1 | tee -a /home/pi/www/5fish/grn-media/grnpic32.log
    fi

done < /home/pi/www/pics2get.txt

if [ ! -f "/home/pi/www/tmp/debug" ]
  then
    rm /home/pi/www/pics2get.txt
fi
## Build JSON.conf here? 

