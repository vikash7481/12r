<?php
namespace App\Services;

abstract class FileHandler{

abstract public function readFile($file);
abstract public function writeFile($file,$data);

}
?>