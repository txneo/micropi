#!/bin/bash
# Gets Jesus Film from link in SE
#runs from www after clonese.sh - getjf.sh iso lang

if [ -f "/home/pi/www/scriptureearth.org/data/$1/video/JESUSFilm-$1.en.txt" ]
    then 
	grep -e "^0" ./data/$1/video/JESUSFilm-$1.en.txt | sed -e s'/^.*http/https/' > tmp/$1_jfpg.txt
	wget --user-agent="Mozilla" -O "tmp/$1_jfpg.html" -i tmp/$1_jfpg.txt 
	grep -e "\"arc.gt.*Low" tmp/$1_jfpg.html | sed -e 's|^.*=\"|https://|' |sed -e 's|".*$||' > tmp/$1_jflink.txt
	#grep -e "\"arc.gt.*High" tmp/$1_jfpg.html | sed -e 's|^.*=\"|https://|' |sed -e 's|".*$||' > tmp/$1_jflink.txt
	sed -e 's|<|\n<|'g tmp/$1_jfpg.html | sed -e 's|"VideoVariantDownload","quality":"low","size":[[:digit:]]*,"url":"|\n|g' |grep "^https://arc.gt" |sed -e 's|^\(https://arc.gt/[[:alnum:]]*\)".*$|\1|' >> tmp/$1_jflink.txt
	echo "Jesus Film found - " $(cat tmp/$1_jflink.txt) >>/home/pi/www/db/$1_clonese.log
#	wget --user-agent="Mozilla" -nv -N -O "./data/$1/video/Jesus-$1.mp4" -i tmp/$1_jflink.txt 2>&1 | tee -a /home/pi/www/db/$1_clonese.log
	wget --user-agent="Mozilla" -nv -O "./data/$1/video/Jesus-$1.mp4" -i tmp/$1_jflink.txt 2>&1 | tee -a /home/pi/www/db/$1_clonese.log

	if  [ ! -f /home/pi/www/tmp/debug ] 
  	 then
		rm tmp/$1_jfpg.txt
		rm tmp/$1_jfpg.html
		rm tmp/$1_jflink.txt
		rm tmp/$1_jfpg.html
	fi
     else
	echo "Jesus Film not found" >>/home/pi/www/db/$1_clonese.log
fi
