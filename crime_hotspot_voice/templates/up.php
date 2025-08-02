<?php
extract($_REQUEST);


$fp=fopen("bc.txt","w");
fwrite($fp,$bc);
fclose($fp);


$fp=fopen("mob.txt","w");
fwrite($fp,$mob);
fclose($fp);

?>