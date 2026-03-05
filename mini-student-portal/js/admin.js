function upload(){

let file=document.getElementById("file").files[0];

let formData=new FormData();
formData.append("file",file);

fetch("ajax/upload.php",{
method:"POST",
body:formData
})
.then(res=>res.text())
.then(data=>{
document.getElementById("msg").innerHTML=data;
});

}