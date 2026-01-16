#1/bin/bash
sleep 10
if [ -f /home/pi/www/tmp/kiosk ] 
  then
    printf '%b\n' '\033[2J\033[:H' >/dev/tty0
#    sudo -u pi  /home/pi/Kiosk/kio.sh
  touch /tmp/kioskst
fi
exit 0
