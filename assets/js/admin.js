// ==========================================
// PSFP ADMIN DASHBOARD
// ==========================================

console.log("PSFP Dashboard Loaded Successfully");
// ============================
// Passport Preview
// ============================

const passport = document.getElementById("passport");

if(passport){

passport.addEventListener("change",function(e){

const file=e.target.files[0];

if(file){

document.getElementById("preview").src=URL.createObjectURL(file);

}

});

}

// ============================
// Auto Age Calculator
// ============================

const dob=document.getElementById("dob");

if(dob){

dob.addEventListener("change",function(){

let birth=new Date(this.value);

let today=new Date();

let age=today.getFullYear()-birth.getFullYear();

let month=today.getMonth()-birth.getMonth();

if(month<0 || (month===0 && today.getDate()<birth.getDate())){

age--;

}

document.getElementById("age").value=age;

});

}