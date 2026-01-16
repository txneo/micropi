#!/bin/bash

###  Calculate the size of backup from bk_include.txt
# calcback.sh [directory to backup to]


#TOTAL_FILES=$((FILES_ETC+FILES_VAR)
rm /home/pi/www/tmp/rsyncfin.txt
#rsync -rlvdn --noatime --delete --progress --modify-window=3 --update --times --files-from=conf/rsync/bk_include.txt / $1 | grep "^home" | grep -v "/$" >/tmp/rsyncpre.txt

rsync -rlvdnt --noatime --delete --progress --modify-window=3 --update --times --files-from=/home/pi/conf/rsync/bk_include.txt / $1 | grep "^home" | grep -v "/$" >/home/pi/www/tmp/rsyncpre.txt
#rsync -rlvdn --noatime --progress --modify-window=3 --update --times --files-from=/home/pi/conf/rsync/bk_include.txt / $1 | grep "^home" | grep -v "/$" >/tmp/rsyncpre.txt


while IFS= read str 
do
	du -s -P "/$str"  2>/dev/null >>/home/pi/www/tmp/rsyncfin.txt

done < /home/pi/www/tmp/rsyncpre.txt
awk 'BEGIN { sum=0 } { sum+=$1 } END {print sum }' /home/pi/www/tmp/rsyncfin.txt
#OUT=$(awk 'BEGIN { sum=0 } { sum+=$1 } END {print sum }' /tmp/rsyncfin.txt)
#echo "$OUT"

#rm /home/pi/www/tmp/rsyncpre.txt
#rm /home/pi/www/tmp/rsyncfin.txt

