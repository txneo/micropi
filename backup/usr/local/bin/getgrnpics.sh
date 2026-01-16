## Get GRN Pictures 

grep "\.jpg" /home/pi/www/5fish/grn-media/set/*.json| sed -e 's|^.*"picture": "||'g -e 's|",$||'| sort |uniq >/home/pi/www/tmp/pics2get.txt

grep '"image": "' /home/pi/www/5fish/grn-media/set/*.json |sed -e 's|^.*[[:space:]]*"image": "||' -e 's|"$|.jpg|' | sort |uniq >>/home/pi/www/tmp/pics2get.txt

cat /home/pi/www/tmp/pics2get.txt |sort |uniq >/home/pi/www/tmp/pics2get.tmp
mv /home/pi/www/tmp/pics2get.tmp /home/pi/www/tmp/pics2get.txt

mkdir --parents /home/pi/www/5fish/grn-media/pics/720x480
mkdir --parents /home/pi/www/5fish/grn-media/pics/360x240

while IFS= read -r pic; 
do
    if [ ! -f "/home/pi/www/5fish/grn-media/pics/720x480/$pic" ]
      then
#		wget -nv -O /home/pi/www/5fish/grn-media/pics/720x480/$pic "https://static.globalrecordings.net/720x480/$pic" 2>&1 | tee -a /home/pi/www/5fish/grn-media/grnpic74.log
#		echo "/home/pi/www/5fish/grn-media/pics/720x480/$pic, https://static.globalrecordings.net/720x480/$pic >>/home/pi/www/tmp/shellgetp.txt"
		echo "/home/pi/www/5fish/grn-media/pics/720x480/$pic,https://static.globalrecordings.net/720x480/$pic" >>/home/pi/www/tmp/shellget.txt
    fi

    if [ ! -f "/home/pi/www/5fish/grn-media/pics/360x240/$pic" ]
      then
#		wget -nv -O /home/pi/www/5fish/grn-media/pics/360x240/$pic "https://static.globalrecordings.net/360x240/$pic" 2>&1 | tee -a /home/pi/www/5fish/grn-media/grnpic32.log
#		echo "/home/pi/www/5fish/grn-media/pics/360x240/$pic, https://static.globalrecordings.net/360x240/$pic >>/home/pi/www/tmp/shellgetp.txt"
		echo "/home/pi/www/5fish/grn-media/pics/360x240/$pic,https://static.globalrecordings.net/360x240/$pic" >>/home/pi/www/tmp/shellget.txt
    fi

done < /home/pi/www/tmp/pics2get.txt

if [ ! -f "/home/pi/www/tmp/debug" ]
  then
    rm /home/pi/www/tmp/pics2get.txt
fi
