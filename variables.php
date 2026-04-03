<?php
function print_primes(){
   $num = 15;
   $flag = 1;
   echo "Prime Nos between 1 to n";
   for($j=2;$j<$num;$j++)  
    {
   for($i=2;$i<=$j;$i++)
    {
        if($j % $i==0)
            {
                  $flag = 0;  
            }
    }
    if($flag == 1)
        echo "Prime no is".$j;
    }

}



?>