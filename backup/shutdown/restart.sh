#!/bin/sh
if [ -f /tmp/restart ]
then
   rm -f /tmp/restart
   /sbin/shutdown -r now
fi
