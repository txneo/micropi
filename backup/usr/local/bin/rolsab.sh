if [ ! -f ../www/db/langsab_proc.txt]
  then
   echo "iso;common_name" >db/langsab_proc.txt;

fi

#  echo "iso;simp_name" >langsts_proc.txt
while IFS=";" read -r iso simp_name more_names country;
 do 
#  doneq= `grep -q $iso langsts_proc.txt`;
#echo $doneq;
#  if [ ! -d "/media/pi/SE-MXB/SE/scriptureearth.org/data/$iso" ]
  if ! grep -Fq "$iso;" db/langsab_proc.txt
    then
      echo ISO: $iso - '"'$simp_name'"'; 
      fixasb.sh $iso "$simp_name";
      echo "$iso;$simp_name;SE" >>db/langsts_proc.txt;
    else
      echo "Skipping $iso;$simp_name" ;
  fi
done < SE_ESa.csv
