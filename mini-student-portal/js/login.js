// function login(){

// let name=document.getElementById("name").value;
// let dob=document.getElementById("dob").value;

// fetch("ajax/login.php",{
// method:"POST",
// headers:{
// "Content-Type":"application/x-www-form-urlencoded"
// },
// body:`name=${name}&dob=${dob}`
// })
// .then(res=>res.json())
// .then(data=>{

// if(data.status=="success"){
// window.location="dashboard.html";
// }else{
// document.getElementById("msg").innerHTML="Invalid Login";
// }

// });

// }

function login(){

let name = document.getElementById("name").value;
let dob = document.getElementById("dob").value;

let formData = new FormData();
formData.append("name", name);
formData.append("dob", dob);

fetch("ajax/login.php", {
method: "POST",
body: formData
})
.then(res => res.json())
.then(data => {

if(data.status == "success"){
window.location = "dashboard.html";
}else{
document.getElementById("msg").innerHTML = "Invalid Login";
}

});

}