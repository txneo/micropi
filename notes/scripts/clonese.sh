# Gets contents of language directory from Scripture Earth
# runs fcbhaud.sh if it finds no audio directory indicating that audio is on the FCBH site.
# Sets up SAB by editing its files to point to local audio and places a tile in the sab.html page
#
#
# clonese {Ethnologue_Code} {"Familiar Name for Language"}
# clonese zaw "Zapoteco de Mitla"
# Downloaded data will be in /home/pi/www/scriptureearth.org/data/{Ethnologue_Code}
#Portal needs to be OFF for this to run.
#
if [ $# -eq 0 ] 
then
	echo 'takes two arguments clonese.sh $1 $2
$1 = ISO code of lang 
$2 = "Quoted String for common name of Language"
clonese.sh zaw "Zapoteco de Mitla"'

exit
fi
if [ $# -gt 2 ]  
then
	echo 'takes two arguments clonese.sh $1 $2
$1 = ISO code of lang 
$2 = "Quoted String for common name of Language"
clonese.sh zaw "Zapoteco de Mitla"'
exit
fi

#If we are not running on the pi, don't bother with captive portal stuff

if [ $USER == "pi" ]
then
	#Captive portal must be off for this to work
	if ! grep -Fxq "#address=/#/192.168.50.1" /etc/dnsmasq.conf 
	then
		echo "Disable captive portal with - ~sudo portal.sh off. Don't forget to re-enable after loading."
	exit
	fi

#portal.sh off
cd /home/pi/www
fi
# builds scriptureearth.org/data/$1  - with all data from site
wget -nv -m -I data/$1 -X "*" --reject "index.htm*" http://scriptureearth.org/data/$1 2>&1 | tee -a $1_clonese.log

# make links to the files and place them in the appropriate folders in Shared
#find /home/pi/scriptureearth.org/data/$1/video -name "*.txt" -delete
#./se_dir.sh $1 "$2"

if [ -d /home/pi/www/scriptureearth.org/data/$1/audio ]
 then
 ln -s /home/pi/www/scriptureearth.org/data/$1/audio /home/pi/www/Shared/audio/"$2 - $1"
 else
# We assume that if there is no audio directory, the audio exists on FCBH. So go get the audio and fix the SAB files
 fcbhaud.sh $1 $2
fi

if [ -d "/home/pi/www/scriptureearth.org/data/$1/PDF" ]
 then
 ln -s /home/pi/www/scriptureearth.org/data/$1/PDF /home/pi/www/Shared/text/"$2 - $1"
fi
if [ -d "/home/pi/www/scriptureearth.org/data/$1/study" ]
 then
 ln -s /home/pi/www/scriptureearth.org/data/$1/study /home/pi/www/Shared/software/"$2 - $1"
fi
if [ -d "/home/pi/www/scriptureearth.org/data/$1/video" ]
 then
 ln -s /home/pi/www/scriptureearth.org/data/$1/video /home/pi/www/Shared/video/"$2 - $1"
fi

if [ -d "/home/pi/www/scriptureearth.org/data/$1/sab" ]
 then

 # Add a Home button to all of the SAB files
   sed -i -e 's|<div class="navigation-top">$|<div class="navigation-top">  <span class="button"><a href="/content/index.html" title="Inicio">I</a></span>|' ./scriptureearth.org/data/$1/sab/*.html

#if the audio comes from fcbh, fix the SAB files to point to local audio
#sed -i -e 's/http:\/\/cloud.faithcomesbyhearing.com\/mp3audiobibles2\/ZPGWBTN2DA/..\/audio/' sab/*.html 
   sed -i -e 's/http:\/\/cloud.faithcomesbyhearing.com\/mp3audiobibles2\/[A-Z]*[0-9]*[A-Z]*/..\/audio/' ./scriptureearth.org/data/$1/sab/*.html 

# Add a new tile for this Bible to the SAB page
   FF=$(exec ls data/$1/sab/*.html | head -n1)
#echo $FF
   sed -i -e 's|<div class="row 10%">\s*$|<div class="row 10%">\n										 <div class="6u"><a href="/'"$FF"'" class="button icon fa-book">'"$2"'</a></div>|' ./content/sab.html									

fi

	

# Get video
# Look for videos on youtube - make a list of URLs
#php ./getvids.php 



