<?php
try{

if($_FILES['file']['type']!="application/json"){
throw new Exception("Only JSON file allowed");
}

move_uploaded_file(
$_FILES['file']['tmp_name'],
"../data/students.json"
);

echo "Upload successful";

}catch(Exception $e){
echo $e->getMessage();
}
?>