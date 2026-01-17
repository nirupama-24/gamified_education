const rhymes = [
 {q:"Cat – Hat – ___", options:["Bat","Dog","Sun"], a:"Bat"},
 {q:"Ball – Tall – ___", options:["Small","Wall","Cup"], a:"Wall"}
];
let i=0;

function load(){
 document.getElementById("question").innerText = rhymes[i].q;
 const box=document.getElementById("choices");
 box.innerHTML="";
 rhymes[i].options.forEach(o=>{
   const b=document.createElement("button");
   b.innerText=o;
   b.onclick=()=>check(o);
   box.appendChild(b);
 });
}
function check(x){
 document.getElementById("feedback").innerText =
  x===rhymes[i].a ? "✅ Correct!" : "❌ Try again";
}
function next(){ i=(i+1)%rhymes.length; load(); }
load();
