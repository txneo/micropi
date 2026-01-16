# gets youtube videos from txt list found on SE site
# 
# getytvids.sh [eth_code] 
#runs in www after clonese.sh runs
cd /home/pi/www
#make a list of all yt videos

#grep -h "youtube.com/watch" ./scriptureearth.org/data/$1/video/*.es.txt | sed -e s'/^.*http/http/' >$1_ytvids.txt > db/$1_getytlist.txt
#grep -h "youtube.com/watch" ./scriptureearth.org/data/$1/video/LukeVideo-$1.txt | sed -e s'/^.*http/http/' >>$1_ytvids.txt >> db/$1_getytlist.txt

grep -h "^0.*youtu" ./scriptureearth.org/data/$1/video/LukeVideo-$1.txt | sed -e s'/^.*http/http/' > ./db/$1_getytlist.txt
#grep -h "youtu" ./scriptureearth.org/data/$1/video/LukeVideo-$1.txt | sed -e s'/^[1-9].*http/http/' > ./db/$1_getytlist.txt
grep -h "youtu" ./scriptureearth.org/data/$1/video/$1-ScriptureAnim-640.txt | sed -e s'/^.*http/http/' >> ./db/$1_getytlist.txt
grep -h "youtu" ./scriptureearth.org/data/$1/video/$1-scripture-videos.txt | sed -e s'/^.*http/http/' >> ./db/$1_getytlist.txt
grep -h "youtu" ./scriptureearth.org/data/$1/video/$1GFMARK.txt | sed -e s'/^.*http/http/' >> ./db/$1_getytlist.txt
grep -h "youtu" ./scriptureearth.org/data/$1/video/$1GFMAT.txt | sed -e s'/^.*http/http/' >> ./db/$1_getytlist.txt

# We probably have these John videos already
#grep -h "^0.*youtu" ./scriptureearth.org/data/$1/video/$1-johnvids.txt | sed -e s'/^.*http/http/' >> ./db/$1_getytlist.txt

#grep "Playlist" <$1_ytvids.txt | sed -e s"/0\s*Playlist\s\w*\.\w*\s*//" > $1_getytlist.txt
#cat ./db/$1_getytlist.txt
#echo "Waiting"
#read G
# now go get the videos - titles in English
while read LINE
#	do youtube-dl -i -c -f mp4 -o "./scriptureearth.org/data/$1/video/$1-%(title)s.%(ext)s" "$LINE" 2>&1 | tee -a /home/pi/www/db/$1_ytvids.log
#	do yt-dlp --no-progress -q -i -c -f mp4 -o "./scriptureearth.org/data/$1/video/$1-%(title)s.%(ext)s" "$LINE" 2>&1 | tee -a /home/pi/www/db/$1_ytvids.log
# Chage -f to -t according to yt-dlp output
	do yt-dlp --no-progress -q -i -c -t mp4 -o "./scriptureearth.org/data/$1/video/$1-%(title)s.%(ext)s" "$LINE" 2>&1 | tee -a /home/pi/www/db/$1_ytvids.log

done < ./db/$1_getytlist.txt
grep "Destination" /home/pi/www/db/$1_ytvids.log >>/home/pi/www/db/$1_clonese.log
#clean up
	if  [ ! -f /home/pi/www/tmp/debug ] 
  	 then
		rm ./db/$1_getytlist.txt
		rm ./db/$1_ytvids.log
	fi
DT=$(exec date)
echo $DT - "getytvids.sh complete" >>/home/pi/www/db/$1_clonese.log

