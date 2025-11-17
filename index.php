<?php
error_reporting(0);
$cookie_name = "user";
$cookie_value = "wawa";
setcookie($cookie_name, $cookie_value, time() + (3600 * 240), "/");
?>
<!DOCTYPE html PUBLIC "-//WAPFORUM//DTD XHTML Mobile 1.1//EN">
<html><head><title>Online Qr KOde Scanner</title>
<meta http-equiv="Content-Type" content="application/vnd.wap.xhtml+xml; charset=utf-8" />
<meta name="description" content="Layanan gratis QR Kode Scanner + QR Kode Generator. Tanpo kudu  masang aplikasi, sik penting duwe browser sik kompatibel, karo iso gunakne internet" />
<meta property="article:author" content="https://www.facebook.com/nanda.nanda1996" />
<meta name="author" content="maz Anto" />
<meta name="keywords" content="QR code Scanner, Membaca kode QR, Generator QR Kode" />
<meta property="og:image" content="https://xn--tmz.xn--6frz82g/%F0%9F%86%80%F0%9F%86%81%20%F0%9F%85%B2%F0%9F%85%BE%F0%9F%85%B3%F0%9F%85%B4/logo.png" />
<meta property="og:title" content="Free Online Qr Kode Scanner + QR Kode Generator"/>
<meta property="og:description" content="Layanan gratis QR Kode Scanner + QR Kode Generator. Tanpo kudu  masang aplikasi, sik penting duwe browser sik kompatibel, karo iso gunakne internet" />
<meta property="og:type" content="video" />
<meta property="og:video" content="https://xn--tmz.xn--6frz82g/%F0%9F%86%80%F0%9F%86%81%20%F0%9F%85%B2%F0%9F%85%BE%F0%9F%85%B3%F0%9F%85%B4/camcanvas.swf" />
<meta property="og:video:type" content="application/x-shockwave-flash" />
<meta property="og:video:width" content="1280" />
<meta property="og:video:height" content="720" />
<meta property="og:url" content="https://xn--tmz.xn--6frz82g/%F0%9F%86%80%F0%9F%86%81%20%F0%9F%85%B2%F0%9F%85%BE%F0%9F%85%B3%F0%9F%85%B4/index.php" />
<meta property="og:site_name" content="Satu lagi layanan gratis dari Mayora. QR KODE SCANNER + QR CODE GENERATOR" />
<link async href="https://fonts.googleapis.com/css?family=Orbitron:700,900" rel="stylesheet" type="text/css"/>
<link async href="https://fonts.googleapis.com/css?family=Play&effect=neon" rel="stylesheet" type="text/css"/>
<link async href="https://xn--tmz.xn--6frz82g/%F0%9F%86%80%F0%9F%86%81%20%F0%9F%85%B2%F0%9F%85%BE%F0%9F%85%B3%F0%9F%85%B4/hana.css" rel="stylesheet" type="text/css"/>
<LINK REL="SHORTCUT ICON" HREF="https://xn--tmz.xn--6frz82g/%F0%9F%86%80%F0%9F%86%81%20%F0%9F%85%B2%F0%9F%85%BE%F0%9F%85%B3%F0%9F%85%B4/ikon.png"></link>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nanum+Pen+Script&display=swap" rel="stylesheet">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.4/jquery.min.js"></script>
   <script src="https://kit.fontawesome.com/9e8e2e1845.js" crossorigin="anonymous"></script>
</head>
<body background="https://xn--tmz.xn--6frz82g/%F0%9F%86%80%F0%9F%86%81%20%F0%9F%85%B2%F0%9F%85%BE%F0%9F%85%B3%F0%9F%85%B4/qrbg.jpg" onload="setimg()" bgproperties="fixed">
<div style="background-image:url(https://xn--tmz.xn--6frz82g/%F0%9F%86%80%F0%9F%86%81%20%F0%9F%85%B2%F0%9F%85%BE%F0%9F%85%B3%F0%9F%85%B4/sp.png);">
<div style="background-image:url(https://xn--tmz.xn--6frz82g/%F0%9F%86%80%F0%9F%86%81%20%F0%9F%85%B2%F0%9F%85%BE%F0%9F%85%B3%F0%9F%85%B4/sp.png);margin:0 auto; max-width:600px;">
<div style="margin:0 auto; max-width:320px;">
<script src='https://ajax.googleapis.com/ajax/libs/jquery/2.1.4/jquery.min.js'></script>
<script src="js/jscolor.js"></script>
<script src="js/ion.sound.js"></script>
<script>
$(document).ready(function(){
        ion.sound({
            sounds: [{name: "bip"}],
            path: "sound/",
            preload: true,
            volume: 1.0
        });
    });
var gCtx = null;
var gCanvas = null;
var c=0;
var stype=0;
var gUM=false;
var webkit=false;
var moz=false;
var v=null;

var gawekodeqr='<style contenteditable>#outdiv{position:relative;height:auto}</style><div id="qrfile">'+
        '<div id="areateks" onmouseover="cetho(this)" onmouseout="bruwet(this)">'+
        '<b>Tulis ukoro sik arep digawe kode QR ning kotak ngisor iki.</b>'+
	'<hr>'+
	'<form name="myText"><textarea id="inputtext" style="width:90%;border-radius:8px;height:120px;overflow:hidden" onkeyup="tulisData();" placeholder="Tulis opo wae ning kene !"></textarea></form></div><button onclick="document.getElementById(\'warna-balok\').jscolor.show();" onblur="hapus()" onfocus="muncul()" id="pilih-warna-balok" class="warna-balok">Warna Balok</button><button onclick="reset()" id="reset">Reset Warna</button><button onclick="document.getElementById(\'warna-latar\').jscolor.show()" onblur="hapus2()" onfocus="muncul2()" id="pilih-warna-latar">Warna Latar</button>'+
        '</div>';
var imghtml='<style contenteditable>#outdiv{position:relative;height:auto}</style><svg class="overlay fullscreen"></svg><img id="imgfile">'+
        '<div id="imghelp" onmouseover="cetho(this)" onmouseout="bruwet(this)"><br>'+
        '<b>- Seret/tempelke QR Kode ing kene<br>'+
	'- Utowo milih QR Kode seko Galeri<br><br><hr></b>'+
	'<input id="berkas" style="overflow:hidden;width:95%;border:none" type="file" accept="image/*" onchange="handleFiles(this)"/>'+
	'</div>';


var vidhtml = '<style contenteditable>#outdiv{position:relative;height:auto}</style><svg class="overlay fullscreen"></svg><video id="v" playsinline="playsinline" webkit-playsinline></video>'+
                       '<div class="preloader-scan">'+
                         '<div class="scan-area">'+
                           '<div class="diode">'+
                             '<div class="laser"></div>'+
                           '</div>'+
                         '</div>'+
                       '</div>';
var sekourl='<style contenteditable>#outdiv{position:relative;height:auto}</style><svg class="overlay fullscreen"></svg><img id="imgfile">'+
        '<div id="imghelp" onmouseover="cetho(this)" onmouseout="bruwet(this)"><br><b>'+
        'Tulisen alamate url QR Code<br>terus klik <u>ENTER</u><br><br><hr></b>'+
	'<input id="berkas" name="alamat" type="text" style="width:95%;" onchange="mlebu()" value=" https://www.conto.kom/gambar-qr.png" onfocus="this.value = \'\'" onblur="if (this.value == \'\') {this.value = \' https://www.conto.kom/gambar-qr.png\';}"/></b>'+
	'</div>';

function gaweqr() {
    var hasil = document.getElementById("ukoro").value;
    var hasil1 = encodeURI(hasil);
    var hasil2 = '<div style="width:320px;height:320px;border-radius:10px;background:url(https://chart.apis.google.com/chart?cht=qr&chs=300&choe=UTF-8&chld=H|0&chl=' + hasil1 + ') no-repeat center;"><center><a id="syarat" style="border-radius:8px;color:#fff;position:relative;top:150px;background-color:#0033ff;box-shadow: 0 0 10px rgba(255, 255, 255, 1), 0 0 20px rgba(255, 255, 255, 1);" href="hasile-qrkode.php?jenenge=' + hasil1 + '">&nbsp;<b>Unduh QR KODE iki</b>&nbsp;</a></center></div>';
    
}

function isValidHttpUrl(string) {
  try {
    const newUrl = new URL(string);
    return newUrl.protocol === 'http:' || newUrl.protocol === 'https:';
  } catch (err) {
    return false;
  }
}


function mlebu(){ 
var val = document.getElementById("berkas").value;
if(isValidHttpUrl(val)){
$("#outdiv").append("<div class='box'></div>");
$(".box").css({"background":"url(img.php?url="+encodeURIComponent(val),"background-position":"center top","background-size":"contain","background-repeat":"no-repeat"});
var xhr = new XMLHttpRequest();
  xhr.onloadend = function() {
  var reader = new FileReader();
  reader.onload = function(e) {
$(".box").remove();
var mime=reader.result.substring(reader.result.indexOf(":") + 1,reader.result.lastIndexOf(";"));
if(mime.match("image")){
var barcodeDetector = new BarcodeDetector({formats: ["qr_code","code_39","codabar","ean_13","ean_8","code_128","code_93","aztec","data_matrix","upc_a","upc_e","pdf417","itf"] });
        var img = document.createElement("img");
        img.src = reader.result;
        img.onload = async function() {
updateSvg(img.width, img.height);
            var barcodes = await barcodeDetector.detect(img);
  if (barcodes.length > 0) {
$("#imgfile").attr("src",reader.result);
$("#imgfile").css({"width":"320px","height":"auto"});
drawOverlay(barcodes);         
var hasil=barcodes.map(barcode => '<tr><td>'+barcode.format.replace('qr_code','<img class="icons" src="img/qrcode.png">').replace('aztec','<img class="icons" src="img/astec.png">').replace('data_matrix','<img class="icons" src="img/datamatrix.png">').replace(barcode.format,'<img class="icons" src="img/barcode.png">')+'</td><td>'+barcode.rawValue+'<i class="fas fa-copy" onclick="kopi(this)"></i></td></tr>').join('');
read('<table class="rounded-corners">'+hasil+'</table>');
        }else{
updateSvg(0,0);
$("#imgfile").attr("src",reader.result);
$("#imgfile").css({"width":"320px","height":"auto"});
read("Ora ditemokné Data Qr kode utowo Barcode seko gambar iki. Mungkin format file ora ndukung. Coba gambar liyane.");
}}
    }else{
$(".box").remove();
updateSvg(0,0);
$("#imgfile").attr("src","no-qr.png");
$("#imgfile").css({"width":"320px","height":"auto"});
read("Ora ditemokné berkas gambar seko link "+val+" iki. Coba alamat link liyane.");
}
}
    reader.readAsDataURL(xhr.response);
};

xhr.open('GET', "img.php?url="+encodeURIComponent(val));
  xhr.responseType = 'blob';
  xhr.send();
}else{
alert('Alamat URL "'+val+'" meniko mboten valid! Ginakaken parameter standar, contonè https://bla-bla-bla.kom');
}
}

function dragenter(e) {
  e.stopPropagation();
  e.preventDefault();
}

function dragover(e) {
  e.stopPropagation();
  e.preventDefault();
}
function drop(e) {
  e.stopPropagation();
  e.preventDefault();

  var dt = e.dataTransfer;
  var files = dt.files;
  if(files.length>0)
  {
	handleFiles(files);
  }
  else
  if(dt.getData('URL'))
  {
	qrcode.decode(dt.getData('URL'));
  }
}

function handleFiles(event)
{
	  var file = event.files[0];
   var type = event.files[0].type;
   var name = event.files[0].name;
if(type.match("image")){
    var reader = new FileReader();
     reader.onload = function(e) {
var barcodeDetector = new BarcodeDetector({formats: ["qr_code","code_39","codabar","ean_13","ean_8","code_128","code_93","aztec","data_matrix","upc_a","upc_e","pdf417","itf"] });
        var img = document.createElement("img");
        img.src = e.target.result;
        img.onload = async function() {
updateSvg(img.width, img.height);
            var barcodes = await barcodeDetector.detect(img);
  if (barcodes.length > 0) {
$("#imgfile").attr("src",e.target.result);
$("#imgfile").css({"width":"320px","height":"auto"});
drawOverlay(barcodes);         
var hasil=barcodes.map(barcode => '<tr><td>'+barcode.format.replace('qr_code','<img class="icons" src="img/qrcode.png">').replace('aztec','<img class="icons" src="img/astec.png">').replace('data_matrix','<img class="icons" src="img/datamatrix.png">').replace(barcode.format,'<img class="icons" src="img/barcode.png">')+'</td><td>'+barcode.rawValue+'<i class="fas fa-copy" onclick="kopi(this)"></i></td></tr>').join('');
read('<table class="rounded-corners">'+hasil+'</table>');
        }else{
updateSvg(0,0);
$("#imgfile").attr("src",e.target.result);
$("#imgfile").css({"width":"320px","height":"auto"});
read("Ora ditemokné Data Qr kode utowo Barcode seko gambar iki. Mungkin format file ora ndukung. Coba gambar liyane.");
}
    }
    };

    reader.onerror = function() {
        alert('oops, something went wrong.');
    };
 
    reader.readAsDataURL(file);
}else{
updateSvg(0,0);
$("#imgfile").attr("src","no-qr.png");
$("#imgfile").css({"width":"320px","height":"auto"});
read("Berkas sik mbok pilih iki berkas jenis "+name.split('.').pop().toUpperCase()+". Coba pilih berkas liyane sik jinise gambar(png,jpg,svg..lsp)");
}
}

function initCanvas(w,h)
{
    gCanvas = document.getElementById("qr-canvas");
    gCanvas.style.width = w + "px";
    gCanvas.style.height = h + "px";
    gCanvas.width = w;
    gCanvas.height = h;
    gCtx = gCanvas.getContext("2d");
    gCtx.clearRect(0, 0, w, h);
}


function link(text) {
var urlRegex = /(https?:\/\/[^\s|\<)]+)/g;
return text.replace(urlRegex, '$1<i class="fas fa-external-link-alt" onclick="window.open(\'$1\')"></i>');
}

function read(a)
{
    var html="<div style='padding:20px 5px 5px 5px;text-align:center;'><font color='white' style='font-size:18px;'>HASIL SCANNER</font><br><br>";
 html+=link(a)+"</div>";
    document.getElementById("result").innerHTML=html;
createtooltip2();
}	

function isCanvasSupported(){
  var elem = document.createElement('canvas');
  return !!(elem.getContext && elem.getContext('2d'));
}


const constraints = {
    video: {
      width: 640,
        height: 640
    },
  };

let kameraDepan = false;
let senter = false;
let videoStream = null;
var newValue=1;
var interval;
function StopKamera() {
clearInterval(interval);
senter=false;
newValue=1;
    if (videoStream) {
      videoStream.getTracks().forEach((track) => {
        track.stop();
      });
    }
  }
     
function gantiKamera() {
kameraDepan = !kameraDepan;
if(kameraDepan){
$("#torch").addClass("senterDisabled");
}else{
$("#torch").removeClass("senterDisabled");
senter=false;
}
initializeCamera();
}

function senterHidup(){
$("#torch").addClass("senterHidup");
if(videoStream){
      videoStream.getTracks().forEach((track) => {
        track.applyConstraints({
            advanced: [{torch: true}]
          });
      });
    }
}
function senterMati(){
$("#torch").removeClass("senterHidup");
if(videoStream){
      videoStream.getTracks().forEach((track) => {
        track.applyConstraints({
            advanced: [{torch: false}]
          });
      });
    }
}

function zoomOut(){
var values = newValue;
if(videoStream){
var videoTrack = videoStream.getVideoTracks()[0];
const capabilities=videoTrack.getCapabilities();
var minimal = capabilities.zoom.min;
var maximal = capabilities.zoom.max;
var step= capabilities.zoom.step;
val = step*maximal;
newValue=Math.max(minimal,values-val);
videoTrack.applyConstraints({
            advanced: [{zoom: newValue}]
          });
}
}

function zoomIn(){
var values = newValue;
if(videoStream){
var videoTrack = videoStream.getVideoTracks()[0];
const capabilities=videoTrack.getCapabilities();
var minimal = capabilities.zoom.min;
var maximal = capabilities.zoom.max;
var step= capabilities.zoom.step;
val = step*maximal;
newValue=Math.min(maximal,values+val);
videoTrack.applyConstraints({
            advanced: [{zoom: newValue}]
          });
}
}
function createtooltip(){
		var tooltip = document.createElement('span');
		tooltip.style.cssText = 
'background:transparent;position:absolute;left:50%;top:-160px;transform:translateX(-50%); color:white;width:40px;height:40px; padding:20px;z-index:10000;border-radius:50%;border:2px #fff solid; font-size:28px;font-family: Play, Open Sans; box-shadow: 0 0 2px rgba(0, 0, 0, 1), 0 0 4px rgba(0, 0, 0, 1);opacity:0;text-shadow: 0 0 3px #000000, 0 0 5px #000000;transition:opacity 0.3s';
		this.tooltipobj = tooltip;		document.getElementById('rotate').appendChild(tooltip);
	}
function showtooltip(e){
		var evt = e;
		clearTimeout(this.hidetooltiptimer)
		
		this.tooltipobj.style.opacity = 1;
  this.tooltipobj.innerHTML = Math.floor(newValue)+'x';
		this.tooltipobj.hidetooltiptimer = setTimeout(function(){
			this.tooltipobj.style.opacity = 0
		}, 700) // time in milliseconds before tooltip disappears
	}


function hidupkanSenter(){
senter = !senter;
if(senter){
senterHidup();}else{senterMati();}
} 

async function initializeCamera() {
    senterMati();
    StopKamera();
    constraints.video.facingMode = kameraDepan ? "user" : "environment";

    try {
      videoStream = await navigator.mediaDevices.getUserMedia(constraints);
sukses(videoStream);
    } catch (err) {
      error(err);
    }
  }

function sukses(stream){v.srcObject = stream;
v.play();
var videoTrack = stream.getVideoTracks()[0];
const capabilities=videoTrack.getCapabilities();
   if (!capabilities.zoom) {
newValue=5;
$("#zoomOut").addClass("zoomDisabled");
$("#zoomOut").click(function(){alert("Nyuwun ngapunten browsermu ora ndukung fitur zoom.capabilities, coba browser liyane!");});
$("#zoomIn").addClass("zoomDisabled");
$("#zoomIn").click(function(){alert("Nyuwun ngapunten browsermu ora ndukung fitur zoom.capabilities, coba browser liyane!");});
    }
gUM=true;
document.getElementById("result").innerHTML="<div style='padding:5px;text-align:center;'><p id='loading' class='loading'>Scanning</p>Arahk&eacute; kamera-mu ning objek QR Kode/Barkode. Kamera kudu Fokus.</div>";
     let barcodeDetector = new BarcodeDetector({formats: ["qr_code","code_39","codabar","ean_13","ean_8","code_128","code_93","aztec","data_matrix","upc_a","upc_e","pdf417","itf"] });

     v.addEventListener('loadedmetadata', async function(){
updateSvg(v.videoWidth,v.videoHeight);
        let canvas = document.createElement('canvas');
        canvas.width = v.videoWidth;
        canvas.height = v.videoHeight;
        let context = canvas.getContext('2d');

       let checkForQrCode = async function(){
            context.drawImage(v, 0, 0, canvas.width, canvas.height);
            let barcodes = await barcodeDetector.detect(canvas);
                        
            if (barcodes.length > 0) {
var hasil=barcodes.map(barcode => '<tr><td>'+barcode.format.replace('qr_code','<img class="icons" src="img/qrcode.png">').replace('aztec','<img class="icons" src="img/astec.png">').replace('data_matrix','<img class="icons" src="img/datamatrix.png">').replace(barcode.format,'<img class="icons" src="img/barcode.png">')+'</td><td>'+barcode.rawValue+'<i class="fas fa-copy" onclick="kopi(this)"></i></td></tr>').join('');

drawOverlay(barcodes);
setTimeout(function(){
read('<table class="rounded-corners">'+hasil+'</table>');
skrinsot(barcodes);ion.sound.play("bip");}, 2000);
};          
        };
interval = setInterval(checkForQrCode, 5);
    });
}

function updateSvg(a,b){
  var svg = document.getElementsByTagName("svg")[0];
  svg.setAttribute("viewBox","0 0 "+a+" "+b);
}

function drawOverlay(barcodes){
  var svg = document.getElementsByTagName("svg")[0];
  svg.innerHTML = "";
  for (var i=0;i<barcodes.length;i++) {
    var barcode = barcodes[i];
    console.log(barcode);
    var lr = {};
    lr.x1 = barcode.cornerPoints[0].x;
    lr.x2 = barcode.cornerPoints[1].x;
    lr.x3 = barcode.cornerPoints[2].x;
    lr.x4 = barcode.cornerPoints[3].x;
    lr.y1 = barcode.cornerPoints[0].y;
    lr.y2 = barcode.cornerPoints[1].y;
    lr.y3 = barcode.cornerPoints[2].y;
    lr.y4 = barcode.cornerPoints[3].y;
    var points = getPointsData(lr);
    var polygon = document.createElementNS("http://www.w3.org/2000/svg","polygon");
    polygon.setAttribute("points",points);
    polygon.setAttribute("class","barcode-polygon");
    var text = document.createElementNS("http://www.w3.org/2000/svg","text");
    text.innerHTML = barcode.rawValue;
    text.setAttribute("x",lr.x1);
    text.setAttribute("y",lr.y1);
    text.setAttribute("font-family","Play");
    text.setAttribute("fill","white");
    text.setAttribute("class","strok");
    svg.append(polygon);
    svg.append(text);
  }
}

function getPointsData(lr) {
    var pointsData = lr.x1 + "," + lr.y1 + " ";
    pointsData = pointsData + lr.x2 + "," + lr.y2 + " ";
    pointsData = pointsData + lr.x3 + "," + lr.y3 + " ";
    pointsData = pointsData + lr.x4 + "," + lr.y4;
    return pointsData;
}
		
function error(error){
$("#rotate").css("display","none");
gUM=false;
document.getElementById("result").innerHTML="<div style='padding:5px;text-align:center;'>BROWSER MBOTEN COCOK !<br>Sampeyan ngagem browser ingkang mboten kompatibel kalih fitur akses kamera.</div>";
document.getElementById("outdiv").innerHTML="<style contenteditable>#outdiv{position:relative;height:auto}</style><img style='width:320px;height:320px' src='no-kamera.png'/>";
    return;
}

function fixed(e,status){
e.src="no-qr.png";
}
function load()
{
	if(isCanvasSupported() && window.File && window.FileReader){
initCanvas(800, 600);
}else{
document.getElementById("mainbody").style.display="inline";
document.getElementById("mainbody").innerHTML='<p id="mp1">QR Kode scanner kanggo Browser HTML5</p><br>'+
        '<br><p id="mp2">Nyuwun ngapunten Browsermu mboten supprot HTML5</p><br><br>'+
        '<p id="mp1">Browser ingkang cocok <a href="https://www.mozilla.com/firefox"><img src="firefox.png"/></a> , <a href="https://chrome.google.com"><img src="chrome_logo.gif"/></a> utawi <a href="https://www.opera.com"><img src="Opera-logo.png"/></a></p>';
	}
}



function setwebcam()
{document.getElementById("donlod").style.display="none";
$("body,html").animate({ scrollTop: $(document).height() }, "slow");	document.getElementById("frame").style.display="none";   document.getElementById("result").innerHTML="<div style='padding:5px;text-align:center;'><img src='tunggoni-sik.gif'><br>&nbsp;&nbsp;Lagi nunggu ijin nganggo kamera-mu...</div>";
document.getElementById("rotate").style.display="block";   
document.getElementById("format").style.display="block";    
document.getElementById("outdiv").innerHTML = vidhtml;
v=document.getElementById("v");
document.getElementById("url").style.opacity=0.5;
document.getElementById("kamera").style.opacity=1.0;
document.getElementById("galeri").style.opacity=0.5;
document.getElementById("nggawekodeqr").style.opacity=0.5;
    stype=1;
initializeCamera();
createtooltip();
}
function setimg()
{
StopKamera();	document.getElementById("result").innerHTML="";
    if(stype==2)
        return;
    document.getElementById("donlod").style.display="none";
    document.getElementById("frame").style.display="none";
    document.getElementById("rotate").style.display="none";
document.getElementById("format").style.display="block";    document.getElementById("outdiv").innerHTML = imghtml;
    document.getElementById("url").style.opacity=0.5;
    document.getElementById("kamera").style.opacity=0.5;
    document.getElementById("galeri").style.opacity=1.0;
    document.getElementById("nggawekodeqr").style.opacity=0.5;


    var qrfile = document.getElementById("imgfile");
    qrfile.addEventListener("dragenter", dragenter, false);  
    qrfile.addEventListener("dragover", dragover, false);  
    qrfile.addEventListener("drop", drop, false);
    stype=2;
}
function sekointernet()
{
StopKamera();	document.getElementById("result").innerHTML="";
            if(stype==3)
        return;
document.getElementById("donlod").style.display="none";
document.getElementById("frame").style.display="none";
document.getElementById("rotate").style.display="none";    
document.getElementById("format").style.display="block";    document.getElementById("outdiv").innerHTML = sekourl;
    document.getElementById("url").style.opacity=1.0;
    document.getElementById("kamera").style.opacity=0.5;
    document.getElementById("galeri").style.opacity=0.5;
    document.getElementById("nggawekodeqr").style.opacity=0.5;
    stype=3;

}
function nggaweqr(){
StopKamera();
document.getElementById("result").innerHTML = '<div style="display:block;width:320px;height:270px;background:#fff;border-radius: 10px;"></div>';

            if(stype==4)
        return;
    document.getElementById("donlod").style.display="block";
    document.getElementById("frame").style.display="block";
    document.getElementById("rotate").style.display="none";
document.getElementById("format").style.display="none";    document.getElementById("outdiv").innerHTML = gawekodeqr;
    document.getElementById("nggawekodeqr").style.opacity=1.0;
    document.getElementById("url").style.opacity=0.5;
    document.getElementById("kamera").style.opacity=0.5;
    document.getElementById("galeri").style.opacity=0.5;
    stype=4;

}
function skrinsot(barcode){
const pideo = document.getElementById("v");
const imgContainer = document.getElementById("outdiv");
const kanpas = document.getElementById("kanpas");
const gambar = document.createElement("img");
kanpas.width = 320;
kanpas.height = 320;
kanpas.getContext("2d").drawImage(pideo, 0, 0, pideo.videoWidth, pideo.videoHeight, 0, 0, 320, 320);
gambar.src = kanpas.toDataURL("image/png");
document.getElementById("rotate").style.display="none";
imgContainer.innerHTML="<style contenteditable>#outdiv{position:relative;height:auto}#imgresult{margin-bottom:-4px}</style><svg class='overlay fullscreen'></svg><img id='imgresult' src='"+gambar.src+"'><div id='berhasil'>Proses scan wes rampung<br><span id='konfirm' style='display:none'>Mbal&eacute;ni Scan ?<br><br><button onclick='setwebcam()'>&nbsp; OK &nbsp;</button></span></div>";
updateSvg(pideo.videoWidth,pideo.videoHeight);
drawOverlay(barcode);
navigator.vibrate(200);
StopKamera();
setTimeout(function(){$("#konfirm").fadeIn(400);},2000);
}

</script>
<script>
function cetho(iki) {
    iki.style.opacity = "1.0";
}

function bruwet(iki) {
    iki.style.opacity = "0.9";
}
function invertColor(color) {
      return '#' + ("000000" + (0xFFFFFF ^ parseInt(color.substring(1),16)).toString(16)).slice(-6);
  }
</script>
<style>
.barcode-polygon {
  fill:rgba(85,240,40,0.5);          
  stroke:green;
  stroke-width:1;
}
.fullscreen {
width:320px;
  position:absolute;top:0px;left:0px;
}

.overlay {
  z-index:80;
}
#loading{ font:16px/normal "Orbitron", Helvetica, sans-serif;text-shadow: 0 0 3px #000000, 0 0 5px #000000;font-weight:700;color:#fff; text-align: center;padding-bottom:3px}
.loading:after { content: ' .'; -webkit-animation: dots 1s steps(5, end) infinite; animation: dots 1s steps(5, end) infinite;}
@-webkit-keyframes dots { 0%, 20% { color: rgba(0,0,0,0); text-shadow: .25em 0 0 rgba(0,0,0,0), .5em 0 0 rgba(0,0,0,0);} 40% { color: white; text-shadow: .25em 0 0 rgba(0,0,0,0), .5em 0 0 rgba(0,0,0,0);} 60% { text-shadow: .25em 0 0 white, .5em 0 0 rgba(0,0,0,0);} 80%, 100% { text-shadow: .25em 0 0 white, .5em 0 0 white;}}
@keyframes dots { 0%, 20% { color: rgba(0,0,0,0); text-shadow: .25em 0 0 rgba(0,0,0,0), .5em 0 0 rgba(0,0,0,0);} 40% { color: white; text-shadow: .25em 0 0 rgba(0,0,0,0), .5em 0 0 rgba(0,0,0,0);} 60% { text-shadow: .25em 0 0 white, .5em 0 0 rgba(0,0,0,0);} 80%, 100% { text-shadow: .25em 0 0 white, .5em 0 0 white;}}

.preloader-scan { position: absolute; top:0px;width: 320px; height:320px;display: block; margin: 0 auto; text-align: center;border:1px #000 solid;z-index:90;}
.preloader-scan .scan-area { width: 320px; height:320px; display: block; vertical-align: middle; text-align: center;}
.preloader-scan .laser { width: 300px; margin-left: 10px; background-color: #00FFFF; height: 1.5px; position: absolute; top: 10px; z-index: 2; box-shadow: 0 0 10px rgba(255, 255, 255, 1), 0 0 15px rgba(255, 255, 255, 1), 0 0 20px rgba(255, 255, 255, 1);
-webkit-animation: scanning 3s infinite; animation: scanning 3s infinite;}
.preloader-scan .diode { -webkit-animation: beam .01s infinite; animation: beam .01s infinite;}
@-webkit-keyframes beam { 50% { opacity: 0; }}
@keyframes beam { 50% { opacity: 0; }}
@-webkit-keyframes scanning { 50% { -webkit-transform: translateY(300px); transform: translateY(300px); }}
@keyframes scanning { 50% { -webkit-transform: translateY(300px); transform: translateY(300px); }}
#info{font: normal 14px/italic "Play", Helvetica, sans-serif;color:#D5FFB6}
#out, #out2{display:none;color:#fff;font-size:12px;position:absolute;top:980px;width:320px;left:0px;right:0px;margin-left: auto; margin-right: auto; }
#donlod{display:none;color:#fff;position:absolute;top:990px;width:320px;left:0px;right:0px;margin-left: auto; margin-right: auto;font: normal 16px/normal "Play", Helvetica, sans-serif;}
#QR{position:absolute;top:85px;z-index:100;left:0px;right:0px}
#frame{position:relative;top:-365px;z-index:100;width: 320px;height:250px;display:none;}
.flip-container { 	perspective: 32px; position:relative;top:0px;}
.putar .flipper{ 		transform: rotateY(180deg); 	}
.flip-container, .front, .back { 	width: 32px; 	height: 32px; }
.flipper { 	transition: 0.6s; 	transform-style: preserve-3d; 	position: relative; }
.front, .back { 	backface-visibility: hidden; 	position: absolute; 	top: 0; 	left: 0; }
.front { 	z-index: 2;
transform: rotateY(0deg); } 
.back { 	transform: rotateY(180deg); }
A:link {text-decoration: none; color: #00adef;} 
A:visited {text-decoration: none; color: aqua;} 
A:active {text-decoration: none; color: pink;} 
#pilih-warna-balok{border-radius:5px;border:1px #000 solid;padding:4px 2px 4px 2px;text-align: center;font-size: 11px;font-weight:bold;display:inline-block;position:absolute;top:202px;left:46px;z-index:200;background:#000;color:#fff;width:22%}
#pilih-warna-latar{border-radius:5px;border:1px #000 solid;padding:4px 2px 4px 2px;text-align: center;font-size: 11px;font-weight:bold;display:inline-block;position:absolute;top:202px;right:46px;z-index:200;background:#fff;color:#000;width:22%}
#reset{border-radius:5px;border:1px #000 solid;padding:4px 2px 4px 2px;text-align: center;font-size: 11px;font-weight:bold;display:inline-block;position:absolute;top:202px;left:50%;transform:translateX(-50%);z-index:200;background:#fff;color:#000;width:22%}

#pilih-warna-balok:active{border-radius:5px;border:1px #000 solid;padding:4px 2px 4px 2px;text-align: center;font-size: 11px;font-weight:bold;display:inline-block;position:absolute;top:202px;left:46px;z-index:200;background:#fff!important;color:#000!important;width:22%}
#pilih-warna-latar:active{border-radius:5px;border:1px #000 solid;padding:4px 2px 4px 2px;text-align: center;font-size: 11px;font-weight:bold;display:inline-block;position:absolute;top:202px;right:46px;z-index:200;background:#000!important;color:#fff!important;width:22%}
#reset:active{border-radius:5px;border:1px #000 solid;padding:4px 2px 4px 2px;text-align: center;font-size: 11px;font-weight:bold;display:inline-block;position:absolute;top:202px;left:50%;transform:translateX(-50%);z-index:200;background:#000;color:#fff;width:22%}

#berhasil{width: 320px;font:14px/normal "Orbitron", Helvetica, sans-serif;text-shadow: 0 0 3px #000000, 0 0 5px #000000;font-weight:700;color:#fff;z-index:1000;position:absolute;
    top:70%;
    left:50%;
    transform:translateX(-50%);}
.font-effect-neon {  
  display: inline-block;
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
  padding: 10px;
  border: none;
  font: normal 36px/normal "Play", Helvetica, sans-serif;  
color: rgba(255,255,255,1);
  text-decoration: normal;
  -o-text-overflow: clip;
  text-overflow: clip;
  white-space: pre;
  -webkit-transition: all 200ms cubic-bezier(0.42, 0, 0.58, 1);
  -moz-transition: all 200ms cubic-bezier(0.42, 0, 0.58, 1);
  -o-transition: all 200ms cubic-bezier(0.42, 0, 0.58, 1);
  transition: all 200ms cubic-bezier(0.42, 0, 0.58, 1);
  -webkit-transform: rotateX(1.1459155902616465deg) rotateY(360.96341093241864deg)   ;
  transform: rotateX(1.1459155902616465deg) rotateY(360.96341093241864deg)   ;
}
.font-effect-neon:hover {
font: normal 36px/normal "Electrolize", Helvetica, sans-serif;
font-color:#fff;
  -webkit-transform: none;
  transform: none;
}
.tombol{outline: none;
  display: inline-block;
  -webkit-box-sizing: content-box;
  -moz-box-sizing: content-box;
  box-sizing: content-box;
  width:88%;
  padding: 10px 20px;
  border: 1px solid #b7b7b7;
  -webkit-border-radius: 3px;
  border-radius: 10px;
  font: normal 16px/normal "Orbitron", Helvetica, sans-serif;
  color: #ffff00;
  text-align: center;
  -o-text-overflow: clip;
  text-overflow: clip;
  background: #996030;
  -webkit-box-shadow: 4px 4px 4px 0 rgba(0,0,0,0.2) inset;
  box-shadow: 4px 4px 4px 0 rgba(0,0,0,0.2) inset;
  -webkit-transition: all 200ms cubic-bezier(0.42, 0, 0.58, 1);
  -moz-transition: all 200ms cubic-bezier(0.42, 0, 0.58, 1);
  -o-transition: all 200ms cubic-bezier(0.42, 0, 0.58, 1);
  transition: all 200ms cubic-bezier(0.42, 0, 0.58, 1);
}


#main{
    margin: 15px auto;
    background:white;
    overflow: auto;
	width: 100%;
}
#header{
    background:white;
    margin-bottom:15px;
}
#mainbody{
    background: white;
    width:100%;
	display:none;
}
#footer{
    background:white;
}
#v{
    border-radius: 10px;
width:320px;aspect-ratio: 4/4;
margin-bottom:-4px;
}
#imgfile{width:320px;height:240px;
border-radius:10px;margin-bottom:-4px}

#tombol{
    width:320px;
}

#out-canvas{position:absolute;
    border-radius: 10px;
    width:320px;
height:240px;
}

#qr-canvas{
    display:none;
}
#qrfile{
    border-radius: 10px;
    width:320px;height:240px;
}

#mp1{
    text-align:center;
    font-size:35px;
}
#imghelp{
	border:1px #000 solid;
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    width:280px;
    z-index:100;
    font:14px arial,sans-serif;
    background:#f0f0f0;
	border-radius:10px;
}
#imghelp *{margin-top:0px;margin-bottom:10px}
#areateks{
    position:absolute;
    height:200px;
    left:0px;
    top:10px;
    z-index:100;
    font:14px arial,sans-serif;
    background:#f0f0f0;
	margin-left:35px;
	margin-right:35px;
	padding-top:10px;
	padding-bottom:10px;
	border-radius:10px;
}

#berkas{
border: 1px #000000;
border-style:solid;
    background:#ff0;
	margin-left:0px;
	margin-right:0px;
	padding-top:3px;
	padding-bottom:3px;
	border-radius:30px;
}
#inputtext{
border: 1px #000000;
border-style:solid;
    background:#ffff00;
	margin-left:0px;
	margin-right:0px;
	padding-top:3px;
	padding-bottom:3px;
	border-radius:30px;
}

.selector{
    margin:0;
    padding:0;
    cursor:pointer;
    margin-bottom:-5px;
}
#outdiv{
    overflow:hidden;
    background:#5b92b7;
    border-radius: 10px;
    width: 320px;
    height:240px;
    border:#fff solid;
    border-width: 1px 1px 1px 1px;
}

#result{  color:yellow;  
  font: normal 16px/normal "Electrolize", Helvetica, sans-serif;word-wrap:break-word;
}
ul{text-align:left;margin-left:-15px;}
ul li{list-style-type: none;}
ul>li>i{color:#fff;padding-right:10px;}
#hasil{
    width: 320px;

}
.tsel{
    padding:0;
}
#syarat{  

  font: normal 16px/normal "Electrolize", Helvetica, sans-serif;
  -webkit-transform: none;
  transform: none;
}
#syarat2{  

  font: normal 16px/normal "Hanacaraka", Electrolize, sans-serif;
  -webkit-transform: none;
  transform: none;
}

th, td {
  padding: 4px;
  text-align: left;word-wrap:break-word;
}
td:first-child { width:6.5%;padding-left:6px;vertical-align:top;color:#fff}

table.rounded-corners {table-layout: fixed;
width: 100%;
 border-spacing: 0;
 border-collapse: separate;
 border-radius: 5px;
 border: 1px solid green;
}

table.rounded-corners th:not(:last-child),
table.rounded-corners td:not(:last-child) {
 border-right: 1px solid green;
}

table.rounded-corners>thead>tr:not(:last-child)>th,
table.rounded-corners>thead>tr:not(:last-child)>td,
table.rounded-corners>tbody>tr:not(:last-child)>th,
table.rounded-corners>tbody>tr:not(:last-child)>td,
table.rounded-corners>tfoot>tr:not(:last-child)>th,
table.rounded-corners>tfoot>tr:not(:last-child)>td,
table.rounded-corners>tr:not(:last-child)>td,
table.rounded-corners>tr:not(:last-child)>th,
table.rounded-corners>thead:not(:last-child),
table.rounded-corners>tbody:not(:last-child),
table.rounded-corners>tfoot:not(:last-child) {
 border-bottom: 1px solid green;
}
.strok{font-size:20px;text-shadow: 0 0 3px #000000, 0 0 5px #000000;font-weight:bold;}
#about{font-family: "Play", Electrolize, sans-serif;padding-bottom:5px}
#author{color:orange;font-family: "Nanum Pen Script", cursive;font-size:24px;font-weight:600;position:relative;top:4px; text-decoration:none}
.box {
  width:320px;
  height:320px;
  outline:1px solid;
  outline-offset:5px;
  position:absolute;top:0px;left:0px;z-index:900;
}
.box::before {
  content:"";
  position:absolute;
  bottom:0;
  right:0;
  left:0;
  height:2px;
  background:#fff;
  box-shadow:0 0 70px 20px #fff;
  border:1px solid;
  clip-path:inset(0);
  animation:
    x 0.7s ease-in-out infinite alternate,
    y 1.4s   ease-in-out infinite;
}

@keyframes x {
  to {
    transform:translateY(-100%);
    bottom:100%;
  }
}

@keyframes y {
   33% {
     clip-path:inset(0 0 -100% 0);    
   }
   50% {
     clip-path:inset(0 0 0 0);    
   }
   83%{
     clip-path:inset(-100% 0 0 0); 
   }
}
.fa-copy,.fa-external-link-alt{font-size:13px;font-weight:900;color:white;position:relative;top:-2px;margin-left:5px}
.fa-copy:active,.fa-external-link-alt:active{font-size:13px;font-weight:900;color:green;position:relative;top:-1.5px;margin-left:5.5px}
.format{font-family:Play;font-size:12px;margin:0 auto;color:#00ff80}
.format a{color:#d6b5e3;text-decoration:none}
.format a i{color:yelow;font-size:9px;padding-left:3px;position:relative;top:-1px}
.icons{width:18px;height:18px;margin-top:4px}
.jscolor-picker-wrap{width:250px!important}
.jscolor-btn-close{background:#fff!important;border:1px #000 solid!important;border-radius:3px!important}
.senterHidup{background:#fff;border:none;box-shadow: 0 0px 8px rgba(255, 255, 255, 1);border-radius:50%}
.senterDisabled{pointer-events: none;filter: grayscale(100%);}
.vl{border-left: 2px solid #fff;
  height: 38px;
  position: absolute;
  left: 50%;margin-left:-1px;
  top: 0;
  box-shadow: 0 0px 8px rgba(255, 255, 255, 1);}
#zoomIn:active,#zoomOut:active{background:#fff;border:none;box-shadow: 0 0px 8px rgba(255, 255, 255, 1);border-radius:50%}
.zoomDisabled{filter: grayscale(100%);}
</style>
<center><div class="font-effect-neon"><a href="https://xn--tmz.xn--6frz82g/"><font style="font-size:20px;color:#ff0;">Layanan Online Pranti Community</font><br><font style="color:#fff;"><b>QR Code Scanner</b></font></a></div></center>

<br><br>
<div id="hasil">
</div>
<center><div id="tombol">
<input type="submit" id="galeri" class="tombol" value="QR KODE SEKO GALERI" onclick="setimg()"><br><br>
<input type="submit" id="kamera" class="tombol" value="QR KODE SEKO KAMERA" onclick="setwebcam();window.location.href='#outdiv';"><br><br>
<input type="submit" id="url" class="tombol" value="QR KODE SEKO URL" onclick="sekointernet()"><br><br>
<input type="submit" id="nggawekodeqr" class="tombol" value="GAWE KODE QR" onclick="nggaweqr();window.location.href='#outdiv';document.myText.inputtext.focus();"><br><br><br>
</div>
</center>
<center><div id="outdiv">
</div><div id="rotate" style="display:none;width:144px;height:36px;position:absolute;top:680px;left:50%;transform:translateX(-50%);z-index:200;border:2px #fff solid;border-radius:20px">

<span style="display:inline-block;width:32px;height:32px;position:absolute;top:0px;right:0px;z-index:1000;padding:2px" id="gantiKamera">
<div class="flip-container" id="flipKamera" onclick="this.classList.toggle('putar');gantiKamera()">
<div class="flipper">
<div class="front">
<img src="kamera_icon1.png" style="width:32px;height:32px" id="frontCamera">
</div>
<div class="back">
<img src="kamera_icon2.png" style="width:32px;height:32px" id="backCamera">
</div>
</div>
</div>
</span>
<span style="display:inline-block;width:32px;height:32px;position:absolute;top:0px;right:34px;z-index:1000;padding:2px;" id="senter">
<img src="flash_light.png" style="width:31.5px;height:31.5px" onclick="hidupkanSenter()" id="torch">
</span>
<span class="vl"></span>
<span style="display:inline-block;width:32px;height:32px;position:absolute;top:0px;left:0px;z-index:1000;padding:2px;">
<img src="zoomOut.png" style="width:31.5px;height:31.5px" onclick="zoomOut();showtooltip(this)" id="zoomOut">
</span>

<span style="display:inline-block;width:32px;height:32px;position:absolute;top:0px;left:34px;z-index:1000;padding:2px;">
<img src="zoomIn.png" style="width:31.5px;height:31.5px" onclick="zoomIn();showtooltip(this)" id="zoomIn">
</span>
</div></center><br><br>

<div id="result" style="width:320px;border-radius: 10px;word-wrap: break-word;border:1px #fff solid;box-shadow: 0 0 10px rgba(255, 255, 255, 1)"></div><br>
<center id="frame"><div style="width:80%; height:16px;font:14px arial,sans-serif;margin-left:0px;margin-right:0px;">

<span id="warna-balok" data-jscolor="{value:'#000000',onInput:'update(this)',closeButton:'true',closeText:'Terapne kanggo warna balok!',buttonColor:'#000',backgroundColor:'#D2FFC2'}" style="float:left;position:relative;top:24px;left:4px;"></span>
<span id="warna-latar" data-jscolor="{value:'#FFFFFF',onInput:'update2(this)',closeButton:'true',closeText:'Terapne kanggo warna latar !',buttonColor:'#000',backgroundColor:'#ff00ff'}" style="float:left;position:relative;top:24px;left:4px;"></span>

</div><br>
<div id="QR"><img id="hasilQR"></div></center>
 <pre id="out"></pre>
<pre id="out2"></pre>
<div id="donlod"><center><span onclick="donlod()" style="border:1px #fff solid; background-color:#039; border-radius:20px; padding:6px;"><img style="width:24px;height:24px;position:relative;top:6px;" src="https://xn--tmz.xn--6frz82g/%F0%9F%86%80%F0%9F%86%81%20%F0%9F%85%B2%F0%9F%85%BE%F0%9F%85%B3%F0%9F%85%B4/donlod.png"/>&nbsp;<font color="white"><b>Download QR Kode&nbsp;</b></font></span></center><br><br>
<p id="info">*) NB: Nek sampeyan gagal download hasil QR kemungkinan kuwi masalahe Browser modern versi anyar disetting default fungsi Blokir Download Otomatis di Aktifke. Ben iso download sampeyan kudu Nonaktike setelan Blokir Download Otomatis Browsermu. Nek iseh ono masalah, monggo <a href="https://api.whatsapp.com/send/?phone=%2B6281227579732&text=Hallo%20Boss..!%0ASaya%20mau%20tanya%20sesuatu:%0A1. .......%0A2. .......%0A3. .......%0A4. ......."><font color="white">wawancara</font></a> kaleh kulo.</p></div>

<script type="text/javascript" src="js/qr_gen.js"></script>
<script>
var qr = window.qr = new QRious({
     element: document.getElementById("hasilQR"),
     size: 250, value: ' '});
qr.background="#000000";
qr.foreground="#ffffff";
qr.level = "H";
qr.size = "250";
qr.padding = "20";
function tulisData(){
var datatext = document.getElementById("inputtext").value;
qr.value = datatext;
}
</script>
<script>
function reset(){
qr.foreground="#000000";
qr.background="#ffffff";
$('#pilih-warna-balok').css({'background':'#000000','color':'#ffffff'});
$('#pilih-warna-latar').css({'background':'#ffffff','color':'#000000'});
}
function donlod(){
var tulis=document.getElementById("inputtext").value;
if(tulis==''){
alert('Sampeyan durung nulis text !');
document.myText.inputtext.focus();
}else{
var dataQR=document.getElementById("hasilQR").src;
var a = document.createElement('a');
a.href = dataQR;
a.target = '_blank';
a.download = 'Hasil-QRcode.png';
a.click();}}
function hapus(){document.getElementById('out').style.display="none";
document.getElementById('donlod').style.display="block";
}
function muncul(){document.getElementById('out').style.display="block";
document.getElementById('donlod').style.display="none";
}

function update(picker) {
$('#pilih-warna-balok').css({'background':picker.toString(),'color':invertColor(picker.toString())});
qr.foreground=picker.toString();
    document.getElementById('out').innerHTML = '<b>Hasil Variabel String Value Warna Balok:<br><br>'+[
        'ing String() = ' + picker.toString(),
        'ing HEXString() = ' + picker.toHEXString(),
        'ing RGBString() = ' + picker.toRGBString(),
        'ing RGBAString() = ' + picker.toRGBAString(),
        'RED = ' + picker.channel('R'),
        'GREEN = ' + picker.channel('G'),
        'BLUE = ' + picker.channel('B'),
        'HUE = ' + picker.channel('H'),
        'SATURASI = ' + picker.channel('S'),
        'KECERAHAN = ' + picker.channel('V'),
        'ALPHA = ' + picker.channel('A'),
    ].join('\n')+'</b>';
}
jscolor.trigger('input');
</script>
<script>
function hapus2(){document.getElementById('out2').style.display="none";
document.getElementById('donlod').style.display="block";}
function muncul2(){document.getElementById('out2').style.display="block";
document.getElementById('donlod').style.display="none";}

function update2(picker) {
$('#pilih-warna-latar').css({'background':picker.toString(),'color':invertColor(picker.toString())});
qr.background=picker.toString();
    document.getElementById('out2').innerHTML = '<b>Hasil Variabel String Value Warna Background:<br><br>'+[
        'ing String() = ' + picker.toString(),
        'ing HEXString() = ' + picker.toHEXString(),
        'ing RGBString() = ' + picker.toRGBString(),
        'ing RGBAString() = ' + picker.toRGBAString(),
        'RED = ' + picker.channel('R'),
        'GREEN = ' + picker.channel('G'),
        'BLUE = ' + picker.channel('B'),
        'HUE = ' + picker.channel('H'),
        'SATURASI = ' + picker.channel('S'),
        'KECERAHAN = ' + picker.channel('V'),
        'ALPHA = ' + picker.channel('A'),
    ].join('\n')+'</b>';
}
jscolor.trigger('input');
</script>
<center id="format"><span class="format">Format sik di dhukung: <a href="https://en.m.wikipedia.org/wiki/QR_code" target="_blank">QRcode<i class="fas fa-external-link-alt"></i></a>, <a href="https://en.m.wikipedia.org/wiki/Code_39" target="_blank">Code 39<i class="fas fa-external-link-alt"></i></a>, <a href="https://en.m.wikipedia.org/wiki/Codabar" target="_blank">Codabar<i class="fas fa-external-link-alt"></i></a>, <a href="https://en.m.wikipedia.org/wiki/International_Article_Number" target="_blank">Ean 13<i class="fas fa-external-link-alt"></i></a>, <a href="https://en.m.wikipedia.org/wiki/EAN-8" target="_blank">Ean 8<i class="fas fa-external-link-alt"></i></a>, <a href="https://en.m.wikipedia.org/wiki/Code_128" target="_blank">Code 128<i class="fas fa-external-link-alt"></i></a>, <a href="https://en.m.wikipedia.org/wiki/Code_93" target="_blank">Code 93<i class="fas fa-external-link-alt"></i></a>, <a href="https://en.m.wikipedia.org/wiki/Aztec_Code" target="_blank">Aztec<i class="fas fa-external-link-alt"></i></a>, <a href="https://en.m.wikipedia.org/wiki/Data_Matrix" target="_blank">Data Matrix<i class="fas fa-external-link-alt"></i></a>, <a href="https://en.m.wikipedia.org/wiki/Universal_Product_Code" target="_blank">UPC-A<i class="fas fa-external-link-alt"></i></a>, <a href="https://en.m.wikipedia.org/wiki/Universal_Product_Code#UPC-E" target="_blank">UPC-E<i class="fas fa-external-link-alt"></i></a>, <a href="https://en.m.wikipedia.org/wiki/PDF417" target="_blank">PDF417<i class="fas fa-external-link-alt"></i></a>, <a href="https://en.m.wikipedia.org/wiki/Interleaved_2_of_5" target="_blank">ITF-14<i class="fas fa-external-link-alt"></i></a></span></center><br><hr style="border:#fff 1px solid;box-shadow: 0 0 10px rgba(255, 255, 255, 1)">
<center id="about"><font style="color:#d6b5e3;font-size:12px">Developed by </font><a id="author" href="https://xn--tmz.xn--6frz82g/">wawa</a><font style="color:white;font-size:12px">&trade; Group</font>
</center>
</div></div></div>
<canvas id="qr-canvas" width="320" height="240"></canvas>
<canvas id="kanpas" style="display:none !important"></canvas>
<script>
function fallbackCopyTextToClipboard(e) {
 var $temp = $("<input style=position:absolute;top:-2600px>");
  $("body").append($temp);
  $temp.val($(e).parent().text()).select();
  document.execCommand("copy");
  $temp.remove();showtooltip2(e);
    }

    function kopi(e) {
        if (!navigator.clipboard) {
            fallbackCopyTextToClipboard(e);
            return;
        }
        navigator.clipboard.writeText(e.parentElement.innerText);
        showtooltip2(e);
    }


function createtooltip2(){
		var tooltips = document.createElement('div')
		tooltips.style.cssText = 
			'position:absolute;background:white;color:black;padding:4px;'
			+ 'border-radius:3px; font-size:12px;font-family: Play, Open Sans; box-shadow:3px 3px 3px rgba(0,0,0,.4);'
			+ 'opacity:0;transition:opacity 0.3s'
		tooltips.innerHTML = '\x44\x61\x74\x61\x20\x77\x69\x73\x20\x6b\x61\x73\x69\x6c\x20\x64\x69\x73\x61\x6c\x69\x6e\x20\x21';
		this.tooltipobjs = tooltips
document.getElementById("result").appendChild(tooltips)
	}
function showtooltip2(e){
		var evt = e || event;
		clearTimeout(this.hidetooltiptimers);
		this.tooltipobjs.style.left = evt.offsetLeft - 130 +'px';
		this.tooltipobjs.style.top = evt.offsetTop - 4 +'px';
this.tooltipobjs.style.opacity = 1;
this.tooltipobjs.style.zIndex = 10000;
this.tooltipobjs.hidetooltiptimers = setTimeout(function(){
this.tooltipobjs.style.opacity = 0;
this.tooltipobjs.style.zIndex = -100;
}, 700); // time in milliseconds before tooltip disappears
	}

</script>
<script type="text/javascript">load();</script>
</body>
</html>