#!/bin/bash

rsync -av --exclude-from=/home/pi/conf/rsync/exclude.txt /home/pi/backup/usr/local/bin/ /usr/local/bin
chmod +x /usr/local/bin/*

