#!/bin/sh
if [ -f /tmp/wifidown ]
then
   rm -f /tmp/wifidown
   ifconfig uap0 down
fi