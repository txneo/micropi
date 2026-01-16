#!/bin/bash
if [ -f /tmp/restart ]
then
   rm -f /tmp/restart
   /sbin/shutdown -r now
fi

if [ -f /tmp/shutdown ]
then
   rm -f /tmp/shutdown
   /sbin/shutdown -P now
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

if [ -f /tmp/borrar ]
then
    rm -f /tmp/borrar
    /usr/local/bin/deploy.sh
fi

if [ -f /tmp/exppart ]
then
    rm -f /tmp/exppart
    /usr/local/bin/exppart.sh
    /sbin/reboot
fi

if [ -f /tmp/portalon ]
then
    rm -f /tmp/portalon
#    service dnsmasq stop
    cd /etc
    ln -s -f /home/pi/conf/etc/dnsmasq_port.conf /etc/dnsmasq.conf
    /usr/sbin/service dnsmasq restart
#    /usr/local/bin/portal.sh on
#    /sbin/reboot
fi
if [ -f /tmp/portaloff ]
then
    rm -f /tmp/portaloff
#    service dnsmasq stop
    cd /etc
    ln -s -f /home/pi/conf/etc/dnsmasq_noport.conf dnsmasq.conf
    /usr/sbin/service dnsmasq restart
#    /usr/local/bin/portal.sh off
#    /sbin/reboot
fi

if [ -f /tmp/bdate ]
then
    /tmp/bdate
    rm -f /tmp/bdate
fi
if [ -f /tmp/fixper ]
then
    rm -f /tmp/fixper
    /usr/local/bin/fixper.sh
    /usr/sbin/service lighttpd restart
fi
systemctl is-active --quiet avahi-daemon
if [ $? -ne 0 ];
then
  systemctl restart avahi-daemon
  date >>/tmp/avahitst
fi
if [ -f /tmp/pipass ]
then
# whoami > /tmp/was
#   cat /tmp/pipass |chpasswd   
   /usr/sbin/chpasswd < /tmp/pipass
   rm /tmp/pipass
fi
if [ -f /tmp/kioskst ]
then
   rm /tmp/kioskst
#sudo -u pi killall -9 vlc
killall -9 vlc
printf '%b\n' '\033[2J\033[:H' >/dev/tty0
sudo -u pi /usr/local/bin/tvon.sh
#sudo -u pi sh /home/pi/Kiosk/kio.sh  >/dev/null 2>&1 &
    /bin/systemctl start kiosk.service
fi
if [ -f /tmp/kioskclr ]
then
   rm /tmp/kioskclr
#killall -9 vlc
#printf '%b\n' '\033[2J\033[:H' >/dev/tty0
    rm /home/pi/www/tmp/kiosk
    /bin/systemctl stop kiosk.service
fi

if [ -f /tmp/newcert ]
then
   rm /tmp/newcert
   getnewcert.sh
fi
if [ -f /tmp/ldse.sh ]
then
	chmod +x /tmp/ldse.sh
	/bin/sudo -u www-data "/tmp/ldse.sh"
	rm /tmp/ldse.sh
fi
if [ -f /tmp/renet ]
 then
    rm /tmp/renet
    systemctl restart networking
fi
if [ -f /tmp/rstphone ]
then
    rm -f /tmp/rstphone
    /bin/systemctl restart dialphone.service
fi
