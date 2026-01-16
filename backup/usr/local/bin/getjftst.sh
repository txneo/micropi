#!/bin/bash
# Gets Jesus Film from link in SE
#runs from www after clonese.sh - getjf.sh iso lang



if [ -f "/home/pi/www/scriptureearth.org/data/$1/video/JESUSFilm-$1.en.txt" ]
    then 
	grep -e "^0" ./data/$1/video/JESUSFilm-$1.en.txt | sed -e s'/^.*http/https/' >jfpg$1.txt
	wget --user-agent="Mozilla" -O "jfpg1$1.html" -i jfpg$1.txt 
	grep -e "\"arc.gt.*Low" jfpg1$1.html | sed -e 's|^.*=\"|https://|' |sed -e 's|".*$||' >jflink$1.txt
	#grep -e "\"arc.gt.*High" jfpg1$1.html | sed -e 's|^.*=\"|https://|' |sed -e 's|".*$||' >jflink$1.txt
#	echo "Jesus Film found - " $(cat jflink$1.txt) >>/home/pi/www/db/$1_clonese.log
#	wget --user-agent="Mozilla" -nv -N -O "./data/$1/video/Jesus-$1.mp4" -i jflink$1.txt 2>&1 | tee -a /home/pi/www/db/$1_clonese.log
#	if  [ ! -f /home/pi/www/tmp/debug ] 
#  	 then
#		rm jfpg$1.txt
#		rm jfpg1$1.html
#		rm jflink$1.txt
#	fi
     else
	echo "Jesus Film list not found" 
fi
