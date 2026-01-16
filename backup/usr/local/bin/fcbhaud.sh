#!/bin/bash
#runs from www
#called by clonese.sh
#fcbhaud.sh [eth_code] "Common Name"
#extracts FCBH audio URLs from sab files
#there is a list of audio files

rm /home/pi/www/tmp/$1_fcbhaud.txt
rm /home/pi/www/tmp/$1_fcbhaud1.txt 
# then
 cd data/$1
# Make an audio directory if there isn't one  
	mkdir -p audio
#	for d in data/$1/sab/*; do
#		c=$(echo $d | sed -e 's|data/'$1'/sab/||')
#		echo "sab/".$c."/*";
#		grep -R 'source id="audio' sab/* | sed -e 's|^.*<source id="audio1" src="//|https://|' -e 's|^.*<source id="audio" src="||' -e 's|" />||' >>/home/pi/www/tmp/$1_fcbhaud1.txt
#		grep -R 'source id="audio' sab/* | sed -e 's|^.*source id="audio1" src="||' -e 's|^.*<source id="audio" src="||' -e 's|" />||' >>/home/pi/www/tmp/$1_fcbhaud1.txt
#		grep -R -e 'source id="audio.*http' sab/* | sed -e 's|^.*source id="audio1" src="||' -e 's|^.*<source id="audio" src="||' -e 's|" />||' >>/home/pi/www/tmp/$1_fcbhaud1.txt
		grep -R 'source id="audio' sab/* |grep -v -i "scriptureearth" | sed -e 's%^.*source id="audio1" src=".*//%https://%' -e 's|^.*<source id="audio" src="||' -e 's|" />||' >> /home/pi/www/tmp/$1_fcbhaud.txt

#	done
#    Remove any references to audio which exists on SE (this has already been downloaded)
#	grep -v -i 'scriptureearth.org' /home/pi/www/tmp/$1_fcbhaud1.txt > /home/pi/www/tmp/$1_fcbhaud2.txt
#	grep 'http' /home/pi/www/tmp/$1_fcbhaud2.txt > /home/pi/www/tmp/$1_fcbhaud.txt	
	cd ./audio
#cat /tmp/$1_getlist1.txt
#echo "Stop in FCHBAUD"
#read stp
	if [ -f "/home/pi/www/tmp/$1_fcbhaud.txt" ]
	  then
#	     wget -nv -c -i /home/pi/www/tmp/$1_fcbhaud.txt 2>&1 | tee /home/pi/www/db/$1_clonese.log
	     wget -nv -c -i /home/pi/www/tmp/$1_fcbhaud.txt  2>&1 | tee -a /home/pi/www/db/$1_clonese.log

	fi
#	cat /home/pi/www/db/$1_fcbhaud.log >>/home/pi/www/db/$1_clonese.log
	if [ ! -f "/home/pi/www/tmp/debug" ]
	  then
		rm /home/pi/www/tmp/$1_fcbhaud*.txt
#		rm /home/pi/www/tmp/$1_fcbhaud1.txt
#		rm /home/pi/www/db/$1_fcbhaud.log
	fi
#fi
echo "fcbhaud End" >> /home/pi/www/db/$1_clonese.log
