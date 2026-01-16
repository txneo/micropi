#!/bin/bash
if [ ! -f "/home/pi/www/tmp/txpower" ]; then 
   echo "hi" > /home/pi/www/tmp/txpower
fi
pwr=$(cat /home/pi/www/tmp/txpower) 
case $pwr in
  "hi")
   sudo /sbin/iw uap0 set txpower fixed 10000
    ;;
  "med")
   sudo /sbin/iw uap0 set txpower fixed 1000
    ;;
  "lo")
   sudo /sbin/iw uap0 set txpower fixed 0
    ;;
   *)
esac
/sbin/iwconfig wlan0 power off
#$output = shell_exec ( "touch /tmp/wifiup" );
