/* ============================= */
/* TAB SWITCH */
/* ============================= */

document.querySelectorAll(".tab-btn").forEach(btn=>{

btn.addEventListener("click",()=>{

document.querySelectorAll(".tab-btn").forEach(b=>b.classList.remove("active"));
document.querySelectorAll(".tab-content").forEach(c=>c.classList.remove("active"));

btn.classList.add("active");

document.getElementById(btn.dataset.tab).classList.add("active");

});

});


/* ============================= */
/* SCROLL PROGRESS BAR */
/* ============================= */

document.querySelectorAll(".scroll-box").forEach(box=>{

const progressBar = box.parentElement.querySelector(".bar");

function updateProgress(){

const maxScroll = box.scrollHeight - box.clientHeight;

const percent = (box.scrollTop / maxScroll) * 100;

progressBar.style.height = percent + "%";

}

box.addEventListener("scroll",updateProgress);

});

/* ACCORDION FUNCTION */

document.querySelectorAll(".acc-header").forEach(header => {

header.addEventListener("click", () => {

const item = header.parentElement;
const accordion = item.parentElement;
const content = item.querySelector(".acc-content");

/* close other tabs */

accordion.querySelectorAll(".acc-item").forEach(tab => {

const c = tab.querySelector(".acc-content");

if(tab !== item){
tab.classList.remove("active");
c.style.height = "0px";
}

});


/* toggle current tab */

if(item.classList.contains("active")){

item.classList.remove("active");
content.style.height = "0px";

}else{

item.classList.add("active");
content.style.height = content.scrollHeight + "px";

}

});

});


/* OPEN FIRST TAB PROPERLY */

window.addEventListener("load", () => {

document.querySelectorAll(".acc-item.active .acc-content").forEach(content => {

content.style.height = content.scrollHeight + "px";

});

});