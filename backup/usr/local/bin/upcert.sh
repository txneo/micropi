#!/bin/bash
cd /home/pi/conf/etc/lighttpd/ssl
curl --user peter_wulfing_sil_org:bbox100 --output pgp.zip https://micropi.info/controls/pgp.zip
#curl --user peter_wulfing_sil_org:bbox100 https://micropi.info/controls/pgp.zip |unzip -juo -
if [ -f pgp.zip ] 
  then
    unzip -juo pgp.zip
    rm pgp.zip
    systemctl restart lighttpd
fi


