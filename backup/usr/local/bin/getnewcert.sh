#!/bin/bash
systemctl stop lighttpd.service
cd /tmp
wget --user "micropi" --password "bbox100bbox100" https://micropi.info/controls/pgp.zip
if [ -f /tmp/pgp.zip ]
 then
   mv /etc/letsencrypt/live/micropi.info/fullchain.pem /etc/letsencrypt/live/micropi.info/fullchain$(date -I).pem 
   mv /etc/letsencrypt/live/micropi.info/combcert.pem /etc/letsencrypt/live/micropi.info/combcert$(date -I).pem 
   unzip -o pgp.zip -d /
   rm /tmp/pgp.zip
 else
   echo "certificate file not found"
fi
systemctl start lighttpd.service

