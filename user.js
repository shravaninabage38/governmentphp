
// ===============================
// LIVE CLOCK
// ===============================

function updateClock(){

const now = new Date();

let h = now.getHours();
let m = now.getMinutes();
let s = now.getSeconds();

h = h < 10 ? "0"+h : h;
m = m < 10 ? "0"+m : m;
s = s < 10 ? "0"+s : s;

document.getElementById("clock").innerHTML =
h + ":" + m + ":" + s;


// Date

const months = [
"January","February","March","April",
"May","June","July","August",
"September","October","November","December"
];

const days = [
"Sunday","Monday","Tuesday",
"Wednesday","Thursday","Friday","Saturday"
];

document.getElementById("date").innerHTML =
days[now.getDay()] + ", " +
now.getDate() + " " +
months[now.getMonth()] + " " +
now.getFullYear();


// Greeting

let greeting = "Good Evening";

if(now.getHours() < 12)
greeting = "Good Morning ☀";

else if(now.getHours() < 17)
greeting = "Good Afternoon 🌤";

else
greeting = "Good Evening 🌙";


document.getElementById("greeting").innerHTML = greeting;

}

setInterval(updateClock,1000);

updateClock();


// ===============================
// CHART
// ===============================
const ctx = document.getElementById("myChart");

new Chart(ctx, {
type: "line",

data: {

labels:["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],

datasets:[

{
label:"Applied",
data:[12,19,15,22,18,30,28,35,32,40,38,45],
borderColor:"#2563eb",
backgroundColor:"rgba(37,99,235,0.1)",
fill:true,
borderWidth:3,
tension:0.4
},

{
label:"Approved",
data:[5,8,10,14,16,18,20,25,23,28,30,34],
borderColor:"#16a34a",
backgroundColor:"rgba(22,163,74,0.1)",
fill:true,
borderWidth:3,
tension:0.4
}

]

},

options:{
    responsive:true,
    maintainAspectRatio:true,
    aspectRatio:2.5,

plugins:{
legend:{
position:"bottom"
}
}
}

});

// ===============================
// SIDEBAR TOGGLE
// ===============================

const menu = document.querySelector(".menu");
const sidebar = document.querySelector(".sidebar");

menu.addEventListener("click", function(){

    sidebar.classList.toggle("active");

});
// ===============================
// SEARCH FILTER
// ===============================

const search = document.querySelector(".search input");

search.addEventListener("keyup", function(){

    let value = this.value.toLowerCase();

    let rows = document.querySelectorAll("table tr");

    rows.forEach(function(row,index){

        if(index==0) return;

        if(row.innerText.toLowerCase().indexOf(value)>-1)
            row.style.display="";
        else
            row.style.display="none";

    });

});
document.addEventListener("DOMContentLoaded", function () {

    const btn = document.getElementById("darkBtn");

    btn.addEventListener("click", function () {

        document.body.classList.toggle("dark");

    });

});
