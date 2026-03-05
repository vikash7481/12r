<?php
namespace App\Services;

trait LoggerTrait{

public function log($msg){

file_put_contents(
"log.txt",
date("Y-m-d H:i:s")." : ".$msg."\n",
FILE_APPEND
);

}

}
?>