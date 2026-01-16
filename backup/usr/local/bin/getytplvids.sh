# gets youtube videos from es.txt list found on SE site
# uses only playlists 
# getytvids.sh [eth_code] "Text String describing language"
#runs in www
cd /home/pi/www
grep -h "youtube.com" ./scriptureearth.org/data/$1/video/*.es.txt > $1_ytvids.txt
grep "Playlist" <$1_ytvids.txt | sed -e s"/0\s*Playlist\s\w*\.\w*\s*//" > db/$1_getytlist.txt
rm $1_ytvids.txt
while read LINE
	do youtube-dl -c -f mp4 -o "./scriptureearth.org/data/$1/video/$1-%(title)s-%(id)s.%(ext)s" "$LINE" 
done < db/$1_getytlist.txt

