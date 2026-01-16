#!/bin/bash

# Is there something at SAB? If so, process this to get possible FCBH audio and make it a local site for the MicroPi
#if [ -d "/home/pi/www/scriptureearth.org/data/$1/sab" ]
if [ -d "/home/pi/www/scriptureearth.org/data/$1/sab/$1_micropi" ]

 then
#	Now that the sab files are there, get the audio

#	procsab.sh $1 $2
#	for d in data/$1/sab/*; do
	for d in data/$1/sab/*_micropi; do
		c=$(echo $d | sed -e 's|data/'$1'/sab/||')
#		echo $d								# data/zaw/sab/zaw
#		echo $c								# zaw
#read stp
# Avoid duplication of sab fonts -n is "no clobber" so may leave some fonts in the origianl directory
		mkdir --parents /home/pi/www/content/assets/sabfonts/
		mv -n /home/pi/www/scriptureearth.org/$d/fonts/* /home/pi/www/content/assets/sabfonts/
		rm -r /home/pi/www/scriptureearth.org/$d/fonts/
# fix fonts to be fetched from common place

		sed -i -e 's|../fonts|/content/assets/sabfonts|' ./scriptureearth.org/$d/css/*.css
# Add a Home button to all of the SAB files
#	sed -i -e 's|<div class="navigation-top">\s*$|<div class="navigation-top">  <span class="button"><a href="/content/sab.html" title="Inicio"><b>⌂</b></a></span>|' ./scriptureearth.org/data/$1/sab/$1/*.html
		sed -i -e 's|<div class="navigation-top">\s*$|<div class="navigation-top">  <span class="button"><a href="/content/sab.php" title="Inicio"><b>⌂</b></a></span>|' ./scriptureearth.org/$d/*.html
                       
#if the audio comes from fcbh, fix the SAB files to point to local audio. All PWA files point to internet audio, so fix them
#		sed -i -e 's/src="\/\/cloud.faithcomesbyhearing.com\/mp3audiobibles2\/[A-Z]*[0-9]*[A-Z]*/ type="audio\/mpeg" src="..\/..\/audio/gi' -i -e 's|src=".\{7,12\}scriptureearth.org\/data| type="audio\/mpeg" src="\/data|gI' ./scriptureearth.org/$d/*.html 
		sed -i -e 's/src="\/\/cloud.faithcomesbyhearing.com\/mp3audiobibles2\/[A-Z 0-9]*/ type="audio\/mpeg" src="..\/..\/audio/gi' -i -e 's|src=".\{7,12\}scriptureearth.org\/data| type="audio\/mpeg" src="\/data|gI' ./scriptureearth.org/$d/*.html 

		sed -i -e 's/src="https\?:\/\/cloud.faithcomesbyhearing.com\/mp3audiobibles2\/[A-Z]*[0-9]*[A-Z]*/ type="audio\/mpeg" src="..\/..\/audio/gi' -i -e 's|src=".\{7,12\}scriptureearth.org\/data| type="audio\/mpeg" src="\/data|gI' ./scriptureearth.org/$d/*.html 

# Add a new tile for this Bible to the SAB page
#		FF=$(exec ls $d/*.html |grep "...-[0-9]\{2\}-" | head -n1)
#		sed -i -e 's|<div class="row 10%">\s*$|<div class="row 10%">\n										 <div class="6u"><a href="/'"$FF"'" class="button icon fa-book">'"$2 $c"'</a></div>|' ./content/sab.html									
	done
fi

echo "procSAB End" >> db/$1_clonese.log
