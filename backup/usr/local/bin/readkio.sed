s|cvlc -I http ||
s|--sub-source=logo ||
s|--logo-file ||
s|/home/pi/Kiosk/qr[0-9]*.png| QR |
s|--start-time|start|
s|--stop-time|stop|
s|--logo-x=[0-9]* --logo-y=[0-9]*||
s|"||g
s|/home/pi/www/Shared||
s| /home/pi/www/data||
s|/video||
s|/home/pi/Kiosk/||
s|PromoVideos/|PromoVideos - |
s|/ext||
s|/\W*/||
s|--sub-source=marq --marq-file /home/pi/Kiosk/text[0-9]*.txt --marq-x [0-9]* --marq-y [0-9]* --marq-size [0-9]* --marq-color 0x[0-9a-fA-F]*| Text |
s|/home/pi/www/content/images/vidlogo.png| Icon |
s|/home/pi/Kiosk/PromoVideos/provids.m3u| Promotional Videos |
s|>/dev/null 2>&1||
