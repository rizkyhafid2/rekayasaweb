<?php

# tugas 1 (Variabel Array)

$fruit = array("avocado", "orange", "watermelon");
echo json_encode($fruit);



# tugas 2 (variabel Json)

$jsonobj = '{"tiger":2,"crocodile":5,"giraffe":8}';
$obj = json_decode($jsonobj);

echo$obj->tiger;
echo$obj->crocodile;
echo$obj->giraffe;
?>
