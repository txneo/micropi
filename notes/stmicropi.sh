#!/bin/bash
#make links into /home/pi/conf
#dnsmasq set to no portal

rm /etc/hostapd/hostapd.conf 
ln -s /home/pi/conf/hostapd/hostapd.conf /etc/hostapd/hostapd.conf

rm /etc/hostname
ln -s /home/pi/conf/etc/hostname /etc/hostname

rm /etc/hosts
ln -s /home/pi/conf/etc/hosts /etc/hosts

rm /etc/lighttpd/lighttpd.conf
ln -s /home/pi/conf/lighttpd/lighttpd.conf /etc/lighttpd/lighttpd.conf

rm /etc/dnsmasq.conf
ln -s /home/pi/conf/etc/dnsmasq_noport.conf /etc/dnsmasq.conf 

rm /etc//avahi/avahi-daemon.conf
ln -s /home/pi/conf/avahi/avahi-daemon.conf /etc/avahi/avahi-daemon.conf

rm /etc/network/interfaces
ln -s /home/pi/conf/etc/interfaces /etc/network/interfaces

rm /etc/minidlna.conf
ln -s /home/pi/conf/etc/minidlna.conf /etc/minidlna.conf

cp /home/pi/backup/usr/local/bin/* /usr/local/bin
chmod -R +x /usr/local/bin

chown -R www-data:www-data /home/pi/www
chown -R www-data:www-data /home/pi/errlog

usermod -a -G www-data pi
usermod -a -G www-data minidlna

#/etc/dhcpcd.conf
#interface uap0

# insert the following line into /etc/rc.local before the exit 0

# /bin/bash /usr/local/bin/hostapdstart

echo "/bin/bash /usr/local/bin/hostapdstart" >> /etc/rc.local
echo "/bin/bash /usr/local/bin/setpwr.sh" >> /etc/rc.local
echo "/bin/bash /usr/local/bin/bootstvid.sh" >> /etc/rc.local






