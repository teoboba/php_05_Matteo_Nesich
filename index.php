
<?php 


   $numbers = [2,6,7,8,11,12,14,15,17,];

   $somma = 0;
   $numPari = 0;

   foreach ($numbers as $number){
    if($number % 2 === 0){
      $somma += $number;
      $numPari++;
    }
   }

   if($numPari > 0){
$media = $somma / $numPari;
echo "La media dei numeri pari è: $media";
   }else{
    echo "Non sono stati trovati numeri pari nell'array";
   }
