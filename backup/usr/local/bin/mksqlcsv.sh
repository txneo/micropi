#!/bin/bash
rm /home/pi/www/db/downloads.csv
sqlite3 -header -csv /home/pi/www/db/dl_statistics.sqlite "select * from dl_statistics;" >/home/pi/www/db/downloads.csv
rm /home/pi/www/db/visitors.csv
sqlite3 -header -csv /home/pi/www/db/vc_statistics.sqlite "select * from vc_statistics;" >/home/pi/www/db/visitors.csv
exit 0
