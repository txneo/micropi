#!/bin/sh
if [ -f /tmp/restart ]
then
   rm -f /tmp/restart
   /sbin/shutdown -r now
fi

if [ -f /tmp/shutdown ]
then
   rm -f /tmp/shutdown
   /sbin/shutdown now
fi

if [ -f /tmp/wifidown ]
then
   rm -f /tmp/wifidown
   /sbin/ifconfig uap0 down
fi

if [ -f /tmp/wifiup ]
then
   rm -f /tmp/wifiup
   /sbin/ifconfig uap0 up
fi

if [ -f /tmp/avahir ]
then
    rm -f /tmp/avahir
    /bin/systemctl restart avahi-daemon
fi

if [ -f /tmp/exppart ]
then
    rm -f /tmp/exppart
    /usr/bin/raspi-config --expand_rootfs
    /sbin/reboot
fi