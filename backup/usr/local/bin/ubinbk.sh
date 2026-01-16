#!/bin/bash

rsync -av --exclude-from=/home/pi/conf/rsync/exclude.txt /usr/local/bin/ /home/pi/backup/usr/local/bin
