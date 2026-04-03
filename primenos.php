<?php
   $num = 15;
      echo "Prime Nos between 1 to n";
   for($j=2;$j<=$num;$j++)  
    {
        $flag = 1;
       for($i=2;$i<$j;$i++)
       {
        if($j % $i==0)
            {
                  $flag = 0;  
                  break;
            }
        }
    if($flag == 1)
        echo "Prime no is".$j;
    }
?>