#!/bin/bash


if [ $# -eq 0 ]
  then
    echo "bup.sh [backup desitination]"
    echo "bup.sh /home/backup"
fi


if [ ! -d $1 ]  
 then
	mkdir $1
fi

#rsync -arlvdt --noatime --delete --progress --modify-window=3 --update --times --files-from=/home/pi/conf/rsync/bk_include.txt / $1 >>/home/pi/www/db/backup.txt

rsync -arlvdt --noatime --delete --progress --modify-window=3 --update --times --exclude-from=/home/pi/conf/rsync/up_exclude.txt /home/pi $1 >>/home/pi/www/db/backup.txt


# restore rsync -lvrt /media/usb/mpbackup/home /
