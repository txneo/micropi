#call_grncd2zip.sh iso "Common Name"

if [ -d /home/pi/www/db/$1grnids.csv ]
  then {

while IFS=, read -r iso grncode localname; do

grncd2zip.sh $1 $2

done</home/pi/www/db/$1grnids.csv
  } else {
    echo "/home/pi/www/db/$1grnids.csv not found"
}
fi



