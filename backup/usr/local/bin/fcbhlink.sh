#
#Runs in www
#fcbhlink.sh [eth_code]
#find ./ -exec 
sed -i -e 's|<div class="navigation-top">$|<div class="navigation-top">  <span class="button"><a href="/content/index.html" title="Inicio">I</a></span>|' ./scriptureearth.org/data/$1/sab/*.html
#sed -i -e 's/http:\/\/cloud.faithcomesbyhearing.com\/mp3audiobibles2\/ZPGWBTN2DA/..\/audio/' sab/*.html 
sed -i -e 's/http:\/\/cloud.faithcomesbyhearing.com\/mp3audiobibles2\/[A-Z]*[0-9]*[A-Z]*/..\/audio/' ./scriptureearth.org/data/$1/sab/*.html 
