#!/bin/sh
if [ -f /tmp/wifiup ]
then
   rm -f /tmp/wifiup
   ifconfig uap0 up
fi