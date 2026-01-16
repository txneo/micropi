#!/bin/bash

if [ ! -d "/media/usb/mpbackup" ]  
 then
	mkdir /media/usb/mpbackup
fi

rsync -arlvdt --noatime --delete --progress --modify-window=3 --update --times --files-from=/home/pi/conf/rsync/bk_include.txt / /media/usb/mpbackup >>/home/pi/www/db/backup.txt
# restore rsync -lvrt /media/usb/mpbackup/home /
