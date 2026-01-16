#!/bin/bash
# Gets contents of language directory from Scripture Earth
# runs fcbhaud.sh if it finds no audio directory indicating that audio is on the FCBH site.
# Sets up SAB by editing its files to point to local audio and places a tile in the sab.html page
#
#
# clonese {Ethnologue_Code} {"Familiar Name for Language"}
# clonese zaw "Zapoteco de Mitla"
# Downloaded data will be in /media/pi/www/scriptureearth.org/data/{Ethnologue_Code}
#Portal needs to be OFF for this to run.
#
if [ $# -ne 2 ] 
then
	echo 'ERROR: Takes two arguments clonese.sh $1 $2
$1 = ISO code of lang 
$2 = "Quoted String for common name of Language"
clonese.sh zaw "Zapoteco de Mitla"'

exit
fi

#If we are not running on the pi, don't bother with captive portal stuff

#f [ $USER == "pi" ]
#then
	#Captive portal must be off for this to work
#	if ! grep -Fxq "#address=/#/192.168.50.1" /etc/dnsmasq.conf 
#	then
#		echo "Disable captive portal with - ~sudo portal.sh off. Don't forget to re-enable after loading."
#	exit
#	fi

#portal.sh off
#cd /media/pi/www
cd /media/pi/www
#fi

# echo $2 $1 >> db/langlist
# keep track of languages loaded on device
echo "$1,$2,SE" >> /media/pi/www/db/langlist.csv
# builds scriptureearth.org/data/$1  - with all data from site
#wget -nv -N -m -I data/$1 -X "*" --reject "index.htm*" http://scriptureearth.org/data/$1/ 2>&1 | tee -a db/$1_clonese.log
wget -nv -m -I data/$1 -X "*" --reject "index.htm*" -X /data/$1/sab https://scriptureearth.org/data/$1/ 2>&1 | tee -a db/$1_clonese.log
#wget -r -m -nv --directory-prefix=/media/pi/www --reject "index.htm*" -c --ftp-user=anonymous@scriptureearth.org --passive-ftp ftp://scriptureearth.org/$1/ 2>&1 | tee -a /media/pi/www/db/$1_clonese.log
#mv /media/pi/www/scriptureearth.org/$1 /media/pi/www/scriptureearth.org/data/$1
#rsync -r se@scriptureearth.org:/home/se/public_html/data/$1/ ./data/$1 2>&1 | tee -a db/$1_clonese.log
# Now get SAB
#wget -r -m -nv --directory-prefix=/media/pi/www/scriptureearth.org/data/$1/sab/$1 --reject "index.htm*" -c --ftp-user=anonymous@scriptureearth.org --passive-ftp ftp://scriptureearth.org/$1/sab/$1/* 2>&1 | tee -a /media/pi/www/db/$1_clonese.log
echo "WGET SAB Folder" >>/media/pi/www/db/$1_clonese.log
echo "WGET SAB Folder"
wget -r -m -nv -nH --directory-prefix data/ -c --ftp-user=anonymous@scriptureearth.org --passive-ftp ftp://scriptureearth.org/$1/sab/* 2>&1 | tee -a /media/pi/www/db/$1_clonese.log
#mv /media/pi/www/scriptureearth.org/$1 /media/pi/www/scriptureearth.org/data/$1
#mv -f scriptureearth.org/$1/sab/$1 /media/pi/www/scriptureearth.org/data/$1/sab/
#rm -r scriptureearth.org/$1
#
echo "WGET complete" >> /media/pi/www/db/$1_clonese.log
echo "WGET complete"
# Is there something at SAB?

if [ -d "/media/pi/www/scriptureearth.org/data/$1/sab" ]
 then
#	Is there a PWA
#	if [ -d "/media/pi/www/scriptureearth.org/data/$1/sab" ]
#	  then    #PWA so we need to get the index file so it can be moved to the user's device
#		wget --directory-prefix=/media/pi/www/scriptureearth.org/data/$1/sab/$1 --ftp-user=anonymous@scriptureearth.org --passive-ftp ftp://scriptureearth.org/$1/sab/$1/index.html 2>&1 | tee -a /media/pi/www/db/$1_clonese.log

#		Put the sab files back where they need to be for 
#		if [ -d /media/pi/www/tmp/$1 ]
#		  then
#			rm -r /media/pi/www/tmp/$1
#		fi
#		mv --target-directory=/media/pi/www/tmp /media/pi/www/scriptureearth.org/data/$1/sab/$1
#		mv /media/pi/www/tmp/$1/* /media/pi/www/scriptureearth.org/data/$1/sab/
#	fi

#	Now that the sab files are there, get the audio

	./fcbhaud.sh $1 $2

 # Add a Home button to all of the SAB files
	sed -i -e 's|<div class="navigation-top">\s*$|<div class="navigation-top">  <span class="button"><a href="/content/sab.html" title="Inicio"><b>⌂</b></a></span>|' ./scriptureearth.org/data/$1/sab/$1/*.html

#if the audio comes from fcbh, fix the SAB files to point to local audio. If it doesn't this line will not do anything.
#sed -i -e 's/http:\/\/cloud.faithcomesbyhearing.com\/mp3audiobibles2\/ZPGWBTN2DA/..\/audio/' sab/*.html 
	sed -i -e 's/https\?:\/\/cloud.faithcomesbyhearing.com\/mp3audiobibles2\/[A-Z]*[0-9]*[A-Z]*/..\/audio/' ./scriptureearth.org/data/$1/sab/$1/*.html 

# Add a new tile for this Bible to the SAB page
	FF=$(exec ls data/$1/sab/$1/*.html |grep "...-[0-9]\{2\}-" | head -n1)
	sed -i -e 's|<div class="row 10%">\s*$|<div class="row 10%">\n										 <div class="6u"><a href="/'"$FF"'" class="button icon fa-book">'"$2"'</a></div>|' ./content/sab.html									
fi



#
# Build links if they don't already exist
#
if [ -d "/media/pi/www/scriptureearth.org/data/$1/audio" ]  
 then
   if [ ! -L /media/pi/www/Shared/audio/"$2 - $1" ]
     then
       ln -s /home/pi/www/scriptureearth.org/data/$1/audio /media/pi/www/Shared/audio/"$2 - $1"
   fi
fi

if [ -d "/media/pi/www/scriptureearth.org/data/$1/video" ]  
 then
   if [ ! -L /media/pi/www/Shared/video/"$2 - $1" ]
     then
       ln -s /home/pi/www/scriptureearth.org/data/$1/video /media/pi/www/Shared/video/"$2 - $1"
   fi
fi

if [ -d "/media/pi/www/scriptureearth.org/data/$1/PDF" ]  
 then
   if [ ! -L /media/pi/www/Shared/text/"$2 - $1" ]
     then
       ln -s /home/pi/www/scriptureearth.org/data/$1/PDF /media/pi/www/Shared/text/"$2 - $1"
   fi
fi

if [ -d "/media/pi/www/scriptureearth.org/data/$1/study" ]  
 then
   if [ ! -L /media/pi/www/Shared/software/"$2 - $1" ]
     then
       ln -s /home/pi/www/scriptureearth.org/data/$1/study /media/pi/www/Shared/software/"$2 - $1"
   fi
fi

#
# Get Apps from Scritptoria
# https://scriptureearth.org/data/findapkURL.php?ISO=iso
#
wget -nv -O $1apps1.txt https://scriptureearth.org/data/findapkURL.php?ISO=$1 
sed -e 's|https|\nhttps|g' $1apps1.txt | sed -e 's|</b.*||g' |grep "https" >$1apps.txt
rm $1apps1.txt
# Are there any apps avaialbel like this? 
if test  '$(wc -l '$1apps.txt') -ne 0' 
 then   # Yes, go get them

	if [ ! -d ./scriptureearth.org/data/$1/study ]; then
		mkdir -p ./scriptureearth.org/data/$1/study
	fi
	cd ./scriptureearth.org/data/$1/study
	while read p; do
		#wget -nv -O ./scriptureearth.org/data/$1/study/$1 $p 2>&1 | tee -a db/$1_clonese.log
		wget -nv --content-disposition $p 2>&1 | tee -a /media/pi/www/db/$1_clonese.log
	done </media/pi/www/$1apps.txt
	cd /media/pi/www
fi
rm $1apps.txt

# Get videos off of youtube
#./getytvids.sh $1

# Jesus Film?
./getjf.sh $1





