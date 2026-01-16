#!/bin/bash
#Make a button on the sab page for each file in the langauge database.
cd /home/pi/www
while IFS=, read -r eth expstr src
do
#open lnglist and get first entry
# Add a new tile for this Bible to the SAB page
#echo $eth , $expstr, $src
	if [ -d "/home/pi/www/scriptureearth.org/data/$eth/sab/$eth" ]
	 then
	   FF=$(exec ls data/$eth/sab/$eth/*.html |grep "...-[0-9]\{2\}-" | head -n1)
		TST=" SE"
		if [[ "$src" == *"SE"* ]] 
			then
#			   sed -i -e 's|<div class="row 10%">\s*$|<div class="row 10%">\n										 <div class="6u"><a href="/'"$FF"'" class="button icon fa-book">'"$expstr"'</a></div>|' ./content/sab.html									
			   sed -i -e 's|<div class="row 10%">\s*$|<div class="row 10%">\n										 <div class="6u"><a href="/'"$FF"'" class="button icon fa-book">'"$expstr"'</a></div>|' ./content/sab.html									


#			   sed -i -e 's|src="..\/audio|src="..\/..\/audio|' -i -e 's|https\?:\/\/www.ScriptureEarth.org\/data|\/data|gi' data/$eth/sab/$eth/*.html
		fi
	fi
#echo $FF , $src
done < ./db/langlist.csv
