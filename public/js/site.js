(function(){
 "use strict";
 var cfg = window.RAVAG || {};
 var fa=function(n){return String(n).replace(/\d/g,function(d){return "۰۱۲۳۴۵۶۷۸۹"[d];});};

 /* marquee */
 var items=(cfg.marquee&&cfg.marquee.length)?cfg.marquee:["اتاق خواب مستر","اتاق نشیمن","آشپزخانه","معماری داخلی","طراحی ویلا","بازسازی و نوسازی"];
 var mtrack=document.getElementById("mtrack");
 if(mtrack){
   var half=items.map(function(t){return "<span>"+t+" <i>✦</i></span>";}).join("");
   mtrack.innerHTML=half+half;
 }

 /* drawer */
 var burger=document.getElementById("burger"),drawer=document.getElementById("drawer");
 if(burger&&drawer){
   burger.addEventListener("click",function(){
     var open=drawer.classList.toggle("open");
     burger.setAttribute("aria-expanded",open);
     burger.textContent=open?"✕":"☰";
   });
   drawer.querySelectorAll("a").forEach(function(a){a.addEventListener("click",function(){
     drawer.classList.remove("open");burger.textContent="☰";burger.setAttribute("aria-expanded","false");
   });});
   document.addEventListener("click",function(e){
     if(!drawer.classList.contains("open"))return;
     if(drawer.contains(e.target)||burger.contains(e.target))return;
     drawer.classList.remove("open");burger.textContent="☰";burger.setAttribute("aria-expanded","false");
   });
 }

 /* goto buttons */
 document.querySelectorAll("[data-goto]").forEach(function(b){
   b.addEventListener("click",function(){
     var t=document.querySelector(b.getAttribute("data-goto"));
     if(t)t.scrollIntoView({behavior:"smooth"});
   });
 });

 /* sliders: counter, dots, prev/next */
 document.querySelectorAll("[data-slider]").forEach(function(sl){
   var nav=sl.parentElement.querySelector(".snav");
   if(!nav)return;
   function visible(){return Array.prototype.filter.call(sl.children,function(c){return !c.classList.contains("hide");});}
   function build(){
     var list=visible();
     nav.innerHTML='<button type="button" class="pv" aria-label="قبلی">→</button>'+
       '<span class="cnt"></span><span class="dots">'+
       list.map(function(c,j){return '<button type="button" data-dot="'+j+'" aria-label="رفتن به کارت '+(j+1)+'"></button>';}).join("")+
       '</span><button type="button" class="nx" aria-label="بعدی">←</button>';
     nav.querySelector(".pv").addEventListener("click",function(){step(-1);});
     nav.querySelector(".nx").addEventListener("click",function(){step(1);});
     nav.querySelectorAll("[data-dot]").forEach(function(d){
       d.addEventListener("click",function(){goTo(parseInt(d.getAttribute("data-dot"),10));});
     });
     update();
   }
   function index(){
     var list=visible(),best=0,bd=1e9,sr=sl.getBoundingClientRect(),center=sr.left+sr.width/2;
     list.forEach(function(c,i){
       var r=c.getBoundingClientRect(),d=Math.abs(r.left+r.width/2-center);
       if(d<bd){bd=d;best=i;}
     });
     return best;
   }
   function goTo(i){
     var list=visible();
     i=Math.min(list.length-1,Math.max(0,i));
     if(list[i])list[i].scrollIntoView({behavior:"smooth",inline:"start",block:"nearest"});
   }
   function step(dir){goTo(index()+dir);}
   function update(){
     var list=visible(),i=index();
     var cnt=nav.querySelector(".cnt");
     if(cnt)cnt.textContent=fa(i+1)+" از "+fa(list.length);
     nav.querySelectorAll("[data-dot]").forEach(function(d,j){d.classList.toggle("on",j===i);});
   }
   var tick=false;
   sl.addEventListener("scroll",function(){
     if(tick)return;tick=true;
     requestAnimationFrame(function(){update();tick=false;});
   },{passive:true});
   sl._rebuild=build;
   build();
 });

 /* project filter */
 var fbtns=document.querySelectorAll(".filters button");
 fbtns.forEach(function(btn){
   btn.addEventListener("click",function(){
     fbtns.forEach(function(b){b.classList.remove("on");});
     btn.classList.add("on");
     var f=btn.getAttribute("data-filter");
     document.querySelectorAll("#projGrid .proj").forEach(function(card){
       card.classList.toggle("hide",f!=="all"&&card.getAttribute("data-cat")!==f);
     });
     var grid=document.getElementById("projGrid");
     if(grid){
       grid.scrollLeft=0;
       if(grid._rebuild)grid._rebuild();
       if(grid.getAnimations){try{grid.scrollTo({left:0,behavior:"instant"});}catch(e){}}
     }
   });
 });

 /* accordion */
 document.querySelectorAll(".acc-item > button").forEach(function(btn){
   btn.addEventListener("click",function(){
     var item=btn.parentElement,was=item.classList.contains("open");
     document.querySelectorAll(".acc-item").forEach(function(it){
       it.classList.remove("open");
       it.querySelector("button").setAttribute("aria-expanded","false");
     });
     if(!was){item.classList.add("open");btn.setAttribute("aria-expanded","true");}
   });
 });

 /* voice messages: read the quote aloud */
 document.querySelectorAll(".voice").forEach(function(card){
   var wave=card.querySelector(".wave"),btn=card.querySelector(".play-voice");
   if(!wave||!btn)return;
   var heights=[10,18,26,14,22,30,16,24,12,28,20,15,26,11,21,29,17,23,13,25,19,27,14,22,10,18,24,16];
   wave.innerHTML=heights.map(function(h){return '<i style="height:'+h+'px"></i>';}).join("");
   btn.addEventListener("click",function(){
     var playing=wave.classList.contains("playing");
     document.querySelectorAll(".wave.playing").forEach(function(w){w.classList.remove("playing");});
     document.querySelectorAll(".play-voice").forEach(function(b){b.textContent="▶";});
     if(window.speechSynthesis)speechSynthesis.cancel();
     if(playing)return;
     wave.classList.add("playing");btn.textContent="❚❚";
     var text=card.querySelector("p").textContent.replace(/[«»]/g,"");
     if(window.speechSynthesis){
       var u=new SpeechSynthesisUtterance(text);
       u.lang="fa-IR";u.rate=0.98;
       var v=speechSynthesis.getVoices().filter(function(x){return x.lang&&x.lang.indexOf("fa")===0;})[0];
       if(v)u.voice=v;
       u.onend=u.onerror=function(){wave.classList.remove("playing");btn.textContent="▶";};
       speechSynthesis.speak(u);
     }else{
       setTimeout(function(){wave.classList.remove("playing");btn.textContent="▶";},4000);
     }
   });
 });

 /* catalog download (text comes from site settings) */
 var catalogBtn=document.getElementById("catalogBtn");
 if(catalogBtn){
   catalogBtn.addEventListener("click",function(){
     var txt=(cfg.catalog&&cfg.catalog.length)?cfg.catalog:"کاتالوگ استودیو رواق — معماری و طراحی داخلی";
     var a=document.createElement("a");
     a.href=URL.createObjectURL(new Blob([txt],{type:"text/plain;charset=utf-8"}));
     a.download="ravaq-studio-catalog.txt";
     document.body.appendChild(a);a.click();a.remove();
   });
 }

 /* video intro button */
 var vb=document.getElementById("videoBtn");
 if(vb){
   vb.addEventListener("click",function(){
     var hint=document.getElementById("videoHint");
     if(hint)hint.textContent=cfg.videoHint||"نسخه کامل ویدیو به‌زودی منتشر می‌شود";
     var about=document.getElementById("about");
     if(about)about.scrollIntoView({behavior:"smooth"});
   });
 }

 /* lead form -> database */
 var form=document.getElementById("leadForm"),msg=document.getElementById("formMsg");
 if(form&&msg){
   form.addEventListener("submit",function(e){
     e.preventDefault();
     var name=document.getElementById("fName").value.trim();
     var rawPhone=document.getElementById("fPhone").value;
     var phone=rawPhone.replace(/[۰-۹]/g,function(d){return "۰۱۲۳۴۵۶۷۸۹".indexOf(d);})
       .replace(/[٠-٩]/g,function(d){return "٠١٢٣٤٥٦٧٨٩".indexOf(d);})
       .replace(/[\s\-()]/g,"");
     msg.className="form-msg show";
     if(name.length<3){
       msg.classList.add("err");msg.textContent="لطفاً نام و نام خانوادگی را کامل وارد کنید.";return;
     }
     if(!/^(\+98|0)?9\d{9}$/.test(phone)&&!/^0\d{10}$/.test(phone)){
       msg.classList.add("err");msg.textContent="شماره تلفن معتبر نیست؛ شماره موبایل را با ۰۹ شروع کنید.";return;
     }
     msg.classList.remove("err");
     msg.textContent="در حال ثبت درخواست…";
     var submit=form.querySelector("button[type=submit]");
     if(submit)submit.disabled=true;
     fetch(cfg.contactUrl||"/contact",{
       method:"POST",
       headers:{
         "Content-Type":"application/json",
         "Accept":"application/json",
         "X-CSRF-TOKEN":cfg.csrf||"",
         "X-Requested-With":"XMLHttpRequest"
       },
       body:JSON.stringify({name:name,phone:rawPhone})
     }).then(function(r){
       return r.json().then(function(data){return {ok:r.ok,data:data};});
     }).then(function(res){
       if(submit)submit.disabled=false;
       if(res.ok){
         msg.classList.remove("err");
         msg.textContent=res.data.message||(name+" عزیز، درخواست مشاوره‌ی شما ثبت شد.");
         form.reset();
       }else{
         msg.classList.add("err");
         msg.textContent=res.data.message||"ارسال درخواست انجام نشد؛ لطفاً دوباره تلاش کنید.";
       }
     }).catch(function(){
       if(submit)submit.disabled=false;
       msg.classList.add("err");
       msg.textContent="ارتباط با سرور برقرار نشد؛ لطفاً دوباره تلاش کنید.";
     });
   });
 }
})();
