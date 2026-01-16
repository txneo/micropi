#!/bin/bash
cd /home/pi/www
if [ ! -d /home/pi/www/scriptureearth.org ]; then
    mkdir /home/pi/www/scriptureearth.org
    mkdir /home/pi/www/scriptureearth.org/data
else
    echo "Dir already exists nothing to do"
fi
if [ ! -d /home/pi/www/data ]; then
    ln -s /home/pi/www/scriptureearth.org/data data
fi
