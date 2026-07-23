function updateTime(){

let now=new Date();

document.getElementById("time").innerHTML=
now.toLocaleTimeString();

document.getElementById("date").innerHTML=
now.toDateString();

}

setInterval(updateTime,1000);

updateTime();
/* Line Chart */

const ctx=document.getElementById("lineChart");

new Chart(ctx,{

type:"line",

data:{

labels:["Jan","Feb","Mar","Apr","May","Jun"],

datasets:[{

label:"Applications",

data:[150,280,230,400,370,500],

borderColor:"#2563eb",

backgroundColor:"rgba(37,99,235,.15)",

fill:true,

tension:.4

}]

},

options:{

responsive:true,

plugins:{

legend:{

display:false

}

}

}

});

/* Pie Chart */

const pie=document.getElementById("pieChart");

new Chart(pie,{

type:"doughnut",

data:{

labels:["Approved","Pending","Rejected"],

datasets:[{

data:[65,25,10],

backgroundColor:[

"#16a34a",

"#f59e0b",

"#ef4444"

]

}]

},

options:{

responsive:true

}

});
const theme=document.querySelector(".theme-toggle");
const icon=document.getElementById("themeicon");

if(localStorage.getItem("theme")=="dark")
{
document.body.classList.add("dark");
icon.className="fa-solid fa-sun";
}

theme.onclick=function(){

document.body.classList.toggle("dark");

if(document.body.classList.contains("dark"))
{
icon.className="fa-solid fa-sun";
localStorage.setItem("theme","dark");
}
else
{
icon.className="fa-solid fa-moon";
localStorage.setItem("theme","light");
}

}
const search=document.getElementById("search");

if(search)
{

search.addEventListener("keyup",function(){

window.location="manageusers.php?search="+this.value;

});

}