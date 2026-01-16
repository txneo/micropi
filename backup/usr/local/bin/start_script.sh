#!/bin/bash
/usr/local/bin/setpwr.sh
sleep 45
#echo "here" >> /home/pi/www/tmp/trace
#printf '%b\n' '\033[2J\033[:H' >/dev/tty0
#printf '%b\n' '\033[2J\033[:H' >/dev/tty1
#sudo -u pi /home/pi/Kiosk/kio.sh
/usr/local/bin/clearscr.sh
if [ -f /home/pi/www/tmp/kiosk ]; then
    touch /tmp/kioskst
fi
exit 0
