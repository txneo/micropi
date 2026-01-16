#!/bin/bash
# Gets Jesus Film from link in SE
#runs from www after clonese.sh - getjf.sh iso lang

# sed -e s'|{|\n{|g' <zapoteco-mitla.html |grep "https://api-media-core" |sed -e "s|^{.*http|http|g" | sed -e 's|"}.*$||'




if [ -f "/home/pi/www/scriptureearth.org/data/$1/video/JESUSFilm-$1.en.txt" ]
    then 
	grep -e "^0" ./data/$1/video/JESUSFilm-$1.en.txt | sed -e s'/^.*http/https/' > tmp/$1_jfpg.txt  #get the whole Jesus film, not all of the clips
	
	wget --user-agent="Mozilla" -O "tmp/$1_jfpg.html" -i tmp/$1_jfpg.txt 

#	grep -e "\"arc.gt.*Low" tmp/$1_jfpg.html | sed -e 's|^.*=\"|https://|' |sed -e 's|".*$||' > tmp/$1_jflink.txt
	#grep -e "\"arc.gt.*High" tmp/$1_jfpg.html | sed -e 's|^.*=\"|https://|' |sed -e 's|".*$||' > tmp/$1_jflink.txt
	sed -e s'|{|\n{|g' <tmp/$1_jfpg.html |grep "https://api-media-core" |sed -e "s|^{.*http|http|g" | sed -e 's|"}.*$||'  >tmp/$1_jflinks.txt  # this file has links for all resolutions
	grep "low.mp4" tmp/$1_jflinks.txt  >tmp/$1_jflink.txt  #this might have more than one line
	line=$(head -n 1 tmp/$1_jflink.txt) #take only the first line
	echo $line >tmp/$1_jflink.txt
	echo "Jesus Film found - " $(cat tmp/$1_jflink.txt) >>/home/pi/www/db/$1_clonese.log
#	wget --user-agent="Mozilla" -nv tmp-N -O "./data/$1/video/Jesus-$1.mp4" -i tmp/$1_jflink.txt 2>&1 | tee -a /home/pi/www/db/$1_clonese.log
	wget --user-agent="Mozilla" -nv -O "./data/$1/video/Jesus-$1.mp4" -i tmp/$1_jflink.txt 2>&1 | tee -a /home/pi/www/db/$1_clonese.log

	if  [ ! -f /home/pi/www/tmp/debug ] 
  	 then
		rm tmp/$1_jfpg.txt
		rm tmp/$1_jfpg.html
		rm tmp/$1_jflink.txt
		rm tmp/$1_jflinks.txt
		rm tmp/$1_jfpg.html
	fi
     else
	echo "Jesus Film not found" >>/home/pi/www/db/$1_clonese.log
fi
