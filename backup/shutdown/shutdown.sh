#!/bin/sh
if [ -f /tmp/shutdown ]
then
   rm -f /tmp/shutdown
   /sbin/shutdown now
fi
