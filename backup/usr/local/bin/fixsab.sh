#Fix sab.sh

	FF=$(exec ls data/$1/sab/$1/*.html |grep "...-[0-9]\{2\}-" | head -n1)
	sed -i -e 's|<div class="row 10%">\s*$|<div class="row 10%">\n										 <div class="6u"><a href="/'"$FF"'" class="button icon fa-book">'"$2"'</a></div>|' ./content/sab.html									

