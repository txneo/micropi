#/bin/bash

# Only download file if it is stale
logg="/home/pi/www/db/logg.txt"  # check file date
# Get today's date in YYYY-MM-DD format
today=$(date +"%Y-%m-%d")
#echo $today

# Get the modification date of the file if it exists
if [ -f $logg ]; then
	mod_date=$(stat -c %y "$logg" | cut -d ' ' -f 1)
#	echo $mod_date "-" $today
else
	mod_date="1970-01-01"
fi
if [ "$mod_date" == "$today" ]; then
	echo "The FCBH link file was modified today." 
else
	echo "The FCBH link file was not modified today. So, downloading " 
	wget -O /home/pi/www/db/FCBH_gospel.csv -o /home/pi/www/db/logg.txt 'https://docs.google.com/spreadsheets/d/1PWf151xa2RSvSxJJTkJO5EEdCiQVCWS-8pNyRt9Quqk/export?format=csv&gid=0' #Gospel Films
fi

#grep -e "^$1" "FCBH Youtube Playlists - Gospel Films.csv" |sed -e "s|,|\n|g" |grep "https" >$1_fcbhfilms.txt
grep -e "^$1" /home/pi/www/db/FCBH_gospel.csv |sed -e "s|,|\n|g" |grep "https" > /home/pi/www/db/$1_fcbhfilms.txt

if [ ! -d /home/pi/www/scriptureearth.org/data/$1/video ]; then
	mkdir -p /home/pi/www/scriptureearth.org/data/$1/video
	ln -s /home/pi/www/scriptureearth.org/data/$1/video /home/pi/www/Shared/video/"$2 - $1"
fi
	
#cat $1_fcbhfilms.txt

if [ ! -s "/home/pi/www/db/$1_fcbhfilms.txt" ]; then
    echo "No FCBH films listed for $1" 
else
	while read URL; do
		yt-dlp --write-subs  -S "height:360" -P /home/pi/www/scriptureearth.org/data/$1/video -o "%(title)s.%(ext)s" -o "subtitle:%(title)s.%(srt)s" $URL 2>&1 | grep "download"
#>>/home/pi/www/db/$1_fcbhf.log
	done</home/pi/www/db/$1_fcbhfilms.txt
fi

if [ ! -f /home/pi/www/tmp/debug ]; then
	rm /home/pi/www/db/$1_fcbhfilms.txt
fi
