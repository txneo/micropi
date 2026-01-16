#!/bin/bash
chmod -R 775 /home/pi/www/* 
chmod +x /usr/local/bin/*
chown -R www-data:www-data /home/pi/www/*
chown -R www-data:www-data /home/pi/errlog/*
chown -R www-data:www-data /home/pi/conf/*
chown -R www-data:www-data /home/pi/Kiosk/*
chmod -R 775 /home/pi/conf/*
#chown www-data:www-data /home/pi/conf/lighttpd/env
chown root:root /usr/local/bin/semaphore.sh
sudo systemctl restart lighttpd.service

