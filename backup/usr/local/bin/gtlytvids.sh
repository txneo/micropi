#!/bin/bash

#Get Playlists off of Youtube from lists on SE idx pages

# gtytvids.sh iso

rm /home/pi/www/db/*_ytlinks.txt
rm /home/pi/www/db/$1_ytvids.log
#read kbd
#echo $1
echo $LNG # Eventually we want to exchange this for the Micropi language in question. This will affect the next URL 
wget https://scriptureearth.org/00spa.php?iso=$1 -O /home/pi/www/tmp/$1_stage1.php

# Maybe stage 1 is close enough, in this case, grep "(Index" mbx_stage1.php | sed -e 's|^.*;||' -e 's|)<.*$||' returns the SE index code of the language which we need to call the right page

indxs1=($(grep "(Index" /home/pi/www/tmp/$1_stage1.php | sed -e 's|^.*;||' -e 's|)<.*$|\n|'))

if [ -z $indxs1 ];  #if you don't get anything searching for Index, maybe it's in Spanish and the word is Índice 
then
	indxs1=($(grep "(Índice" /home/pi/www/tmp/$1_stage1.php | sed -e 's|^.*;||' -e 's|)<.*$|\n|'))
fi
echo "Stage1 " $indxs1 
#read kbd

if [ -z $indxs1 ];
then 
# if not maybe it's a page distinguishing two variants
# In this case this line will get a list of them:
## cat  $1_stage1.php |sed -e 's|window.open(|\n|g' |grep "idx=" |sed -e 's|^.*idx=||' -e 's|", ".*$||' |uniq
	indxs2=($(cat  /home/pi/www/tmp/$1_stage1.php |sed -e 's|window.open(|\n|g' |grep "idx=" |sed -e 's|^.*idx=||' -e 's|", ".*$||' |uniq))
	echo $indx2 >> /home/pi/www/tmp/indxs2.txt
#	read kbd
# echo ${#indxs[@]}
	for x in ${indxs2[@]}; do 
		echo "Stage2 " $x;
		wget "https://scriptureearth.org/00spa.php?idx="$x -O /home/pi/www/tmp/$x"_stage1.php"
		grep "youtube" /home/pi/www/tmp/$x"_stage1.php" |sed -e 's|("|\n|' |grep "^https" |sed -e 's|").*$||' >>/home/pi/www/db/$1a_ytlinks.txt
	done
#	cat /home/pi/www/db/$1a_ytlinks.txt |uniq >/home/pi/www/db/$1_ytlinks.txt
else 
	wget https://scriptureearth.org/00spa.php?idx=$indxs1 -O /home/pi/www/tmp/$indxs1"_stage1.php"
	grep "youtube" /home/pi/www/tmp/$1_stage1.php |sed -e 's|("|\n|' |grep "^https" |sed -e 's|").*$| |' >>/home/pi/www/db/$1a_ytlinks.txt
fi
cat /home/pi/www/db/$1a_ytlinks.txt | uniq >/home/pi/www/db/$1_ytlinks.txt
cat /home/pi/www/db/$1_ytlinks.txt 
#read kbd
if [ -f /home/pi/www/db/$1_ytlinks.txt ]; then
	while IFS= read -r url; do
		#yt-dlp --no-flat-playlist $url
		#yt-dlp --write-subs -q --restrict-filenames --progress-template "download-title:%(info.id)s-%(progress.eta)s" --progress-delta 10 -i -c -f mp4 -o "./scriptureearth.org/data/$1/video/$1-%(title)s.%(ext)s" "$url" 2>&1 | tee -a /home/pi/www/db/$1_ytvids.log
		yt-dlp --write-subs -q --restrict-filenames --progress-template "download-title:%(info.id)s-%(progress.eta)s" --progress-delta 10 -i -c -t mp4 -o "./scriptureearth.org/data/$1/video/$1-%(title)s.%(ext)s" "$url" 2>&1 | tee -a /home/pi/www/db/$1_ytvids.log

		#yt-dlp --write-subs $url
	done </home/pi/www/db/$1_ytlinks.txt 
fi

if [ ! -f /home/pi/www/tmp/debug ]; then
	rm /home/pi/www/tmp/*_stage1.php
	rm /home/pi/www/db/*.ytlinks.txt
fi
DT=$(exec date)
echo $DT - "gtlytvids.sh complete" >>/home/pi/www/db/$1_clonese.log
