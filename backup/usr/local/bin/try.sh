#!/bin/bash
HOST=$(/usr/bin/cat /etc/hostname)
IPADD=$(/usr/sbin/ifconfig wlan0 |grep inet)
IPADD="${IPADD# *inet}"
IPADD="${IPADD% netmask*}"
echo www.$HOST.local $IPADD
/usr/bin/avahi-publish -a -R www.$HOST.local $IPADD &
/usr/bin/avahi-publish -a -R 5fish.local $IPADD &

