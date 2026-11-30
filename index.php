<?php 
ini_set('memory_limit', -1);
ini_set("max_execution_time", 0); // unlimited
$agenrahasiasaghaitxiphone=@explode("iPhone",$_SERVER['HTTP_USER_AGENT']);$agenrahasiasaghaitx2iphone=@explode("Safari/",$_SERVER['HTTP_USER_AGENT']);

if (!(session_start()))
{session_start();};
if (file_exists("systemfunction.php"))
{require ('systemfunction.php');

}
$sekarangdimana="beranda";
if (!empty($_REQUEST["page"]))
{$sekarangdimana=$_REQUEST["page"];}
?>
<?php
$pathzp = "box/fotoprofiles/";
if (is_dir($pathzp))
{ $isi_dirzp = @opendir($pathzp);
if (!($isi_dirzp))
{die("Ada Bagian Folder Sistem yang tidak ada, harap hati-hati");}
while ($filezp = readdir($isi_dirzp)) {
$gettodelete=substr($filezp, 0, 2);
if (($filezp=="index.php")||($filezp=="..")||($filezp==".")||($filezp==".DS_Store")||($gettodelete=="._"))
{continue;};
if (lihatisikolomtertentu("tbl_siswa","gambar",$filezp,"gambar")=="")
{ if (lihatisikolomtertentu("tbl_guru","gambar",$filezp,"gambar")=="")
{ if (lihatisikolomtertentu("tbl_adm","foto",$filezp,"foto")=="")
{unlink($pathzp.$filezp);}
}
}
}
closedir($isi_dirzp); }

$walink="https://".$webwa."/send?phone=".$notelwa."&text=Halo%20".@expimpd($namapt," ","%20")."%20Saya%20mau%20tanya%20...%0A%0A%0A";
//echo @mengacakstring("321",5);
?>

<!DOCTYPE html><html lang="id" class="no-js"> <head> 
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"> 
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta content="id" http-equiv="Content-Language"> 
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1"> <title><?php echo $judulweb; ?></title> 
<link rel="icon" href="<?php echo $lokasiweb; ?>box/favicon.png"> 
<meta name="msapplication-TileColor" content="#ffffff"> 
<meta name="msapplication-TileImage" content="<?php echo $lokasiweb; ?>box/favicon.png"> 
<meta name="theme-color" content="#ffffff"> 
<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800" rel="stylesheet"> 
<link rel="stylesheet" href="<?php echo $lokasiweb; ?>plugins/fa.css"> 
<link rel="stylesheet" type="text/css" href="<?php echo $lokasiweb; ?>plugins/bootstrap.css" media="screen"> 
<link rel="stylesheet" type="text/css" href="<?php echo $lokasiweb; ?>plugins/style.css" media="screen"> 
<link rel="stylesheet" type="text/css" href="<?php echo $lokasiweb; ?>plugins/themes.css" media="screen"> 
<link rel="stylesheet" type="text/css" href="<?php echo $lokasiweb; ?>plugins/custom.css" media="screen">
<script type="text/javascript" src="<?php echo $lokasiweb; ?>plugins/jquery-2.1.1.min.js.download"></script> <script type="text/javascript" src="<?php echo $lokasiweb; ?>plugins/bootstrap.min.js.download"></script> <script type="text/javascript" src="<?php echo $lokasiweb; ?>plugins/jquery.plugins.js.download"></script> 
<script type='text/javascript' src='<?php echo $lokasiweb; ?>plugins/ajax_captcha-strap.js'></script>
<script type='text/javascript'>
  <?php
  if (file_exists('plugins/deweedyeditor.php'))
    {include('plugins/deweedyeditor.php');}
  ?>
</script>
<style>
* {word-wrap: break-word !important;}
#kotakformlogin{min-height: 10px;background:#fff;text-align:left;display: none;padding:5px !important;
box-shadow: 0 0 8px 2px #ccc;
}
@media (min-width:0px) and (max-width:600px){#kotakformlogin{width:99% !important;margin-top:0px !important;position: relative !important;} #kotakformlogin img{display: none !important;} .white-caret {opacity: 0 !important;}
}
@media (min-width:601px) {#kotakformlogin{width:200px !important;margin-top:-7px !important;position: absolute !important;}  #kotakformlogin img{display: block !important;}  .white-caret {opacity: 1 !important;}
 }
.judulberanimasiwhite {  background: -moz-linear-gradient(left, #fff, 0.4, #fff, 0.5, #4288c8, 0.6, #fff, #fff); 
  background: -webkit-gradient(linear,left top,right top,color-stop(0, #fff),color-stop(0.4, #fff),color-stop(0.5, #4288c8),color-stop(0.6, #fff),color-stop(1, #fff)); 
color:#fff;  
  -moz-background-clip: text;
  -webkit-background-clip: text;
  
  -moz-text-fill-color: transparent;
  -webkit-text-fill-color: transparent;
  -webkit-transition:all 2.5s ease-in-out ;-moz-transition:all 3.5s ease-in-out ;
  
  font-size:162%;
  font-weight: bolder;
  text-shadow: none;
  padding: 0;
  width: auto;
  -webkit-animation:slidetounlock 7s infinite;
  -webkit-text-size-adjust: none;}

.judulberanimasi {  background: -moz-linear-gradient(left, #ff0000, 0.4, #ff0000, 0.5, #4288c8, 0.6, #ff0000, #ff0000); 
  background: -webkit-gradient(linear,left top,right top,color-stop(0, #ff0000),color-stop(0.4, #ff0000),color-stop(0.5, #4288c8),color-stop(0.6, #ff0000),color-stop(1, #ff0000)); 
color:#ff0000;  
  -moz-background-clip: text;
  -webkit-background-clip: text;
  
  -moz-text-fill-color: transparent;
  -webkit-text-fill-color: transparent;
  -webkit-transition:all 2.5s ease-in-out ;-moz-transition:all 3.5s ease-in-out ;
  
  font-size:162%;
  font-weight: bolder;
  text-shadow: none;
  padding: 0;
  width: 100%;
  -webkit-animation:slidetounlock 7s infinite;
  -webkit-text-size-adjust: none;border-bottom:1px solid #ff0000;}

@-webkit-keyframes slidetounlock {
  0% {
    background-position: -720px 0;
  }
  100%{
    background-position: 720px 0;
  }
}
.bigtaber {width:95%;height:auto;padding:7px;margin:0 auto 20px auto;border-radius:7px;-webkit-transition:all .5s ease-in-out ;-moz-transition:all .5s ease-in-out ;box-shadow:0 0 13px 1px #eee;}
.bigtaber:last-child {margin-bottom: 0;}
.bigtaber .tabhead {font-size: 123%;font-weight: bolder;letter-spacing: 1.1;cursor: pointer;}
.bigtaber .tabhead span {float:right;font-size:81%;}
.bigtaber .tabcontent {min-height: 50px;background:#fff;color:#000;display: none;padding:5px 5px 18px 5px;border:1px solid #0078a5;border-top:0;margin: 9px 0px 1px 0;border-radius:0 0 7px 7px;}
.btnpager {padding:5px !important;line-height:0px !important;height:30px !important;font-size:90% !important;}
.calact {background: -moz-linear-gradient(top, #00adee 0%, #0078a5 100%) !important;
background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#00adee), color-stop(100%,#0078a5)) !important;
background: -webkit-linear-gradient(top, #00adee 0%,#0078a5 100%) !important;
background: -o-linear-gradient(top, #00adee 0%,#0078a5 100%) !important;
background: -ms-linear-gradient(top, #00adee 0%,#0078a5 100%) !important;
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#00adee', endColorstr='#0078a5',GradientType=0 ) !important;
background: linear-gradient(top, #00adee 0%,#0078a5 100%) !important;
color:#fff !important;}
.calact:hover,.calactnow {background: -moz-linear-gradient(top, #2693bc 0%, #0f84b0 100%) !important;
background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#2693bc), color-stop(100%,#0f84b0)) !important;
background: -webkit-linear-gradient(top, #2693bc 0%,#0f84b0 100%) !important;
background: -o-linear-gradient(top, #2693bc 0%,#0f84b0 100%) !important;
background: -ms-linear-gradient(top, #2693bc 0%,#0f84b0 100%) !important;
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#2693bc', endColorstr='#0f84b0',GradientType=0 ) !important;
background: linear-gradient(top, #2693bc 0%,#0f84b0 100%) !important;
color:#fff !important;}
.caleveact {background: -moz-linear-gradient(top, #60C480 0%, #3A7650 100%) !important;
background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#60C480), color-stop(100%,#3A7650)) !important;
background: -webkit-linear-gradient(top, #60C480 0%,#3A7650 100%) !important;
background: -o-linear-gradient(top, #60C480 0%,#3A7650 100%) !important;
background: -ms-linear-gradient(top, #60C480 0%,#3A7650 100%) !important;
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#60C480', endColorstr='#3A7650',GradientType=0 ) !important;
background: linear-gradient(top, #60C480 0%,#3A7650 100%) !important;
color:#fff !important;cursor: pointer;}
.caleve {background: -webkit-gradient(linear, left top, left bottom, from(#dfe12b), to(#b8b92c)) !important;background: -moz-linear-gradient(top, #dfe12b, #b8b92c) !important;filter: 'progid:DXImageTransform.Microsoft.gradient(startColorstr=#dfe12b, endColorstr=#b8b92c)' !important;-ms-filter: 'progid:DXImageTransform.Microsoft.gradient(startColorstr=#dfe12b, endColorstr=#b8b92c)' !important;background-image: -o-linear-gradient(270deg,rgb(255,255,0),rgb(218,220,29)) !important;color:#fff !important;cursor: pointer;}
.caleveact:hover {background: -moz-linear-gradient(top, #00b342 0%, #009737 100%) !important;
background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#00b342), color-stop(100%,#009737)) !important;
background: -webkit-linear-gradient(top, #00b342 0%,#009737 100%) !important;
background: -o-linear-gradient(top, #00b342 0%,#009737 100%) !important;
background: -ms-linear-gradient(top, #00b342 0%,#009737 100%) !important;
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#00b342', endColorstr='#009737',GradientType=0 ) !important;
background: linear-gradient(top, #00b342 0%,#009737 100%) !important;
color:#fff !important;cursor: pointer;}
.caleve:hover {background: -webkit-gradient(linear, left top, left bottom, from(#dadb49), to(#c9cb00)) !important;background: -moz-linear-gradient(top, #dadb49, #c9cb00) !important;filter: 'progid:DXImageTransform.Microsoft.gradient(startColorstr=#dadb49, endColorstr=#c9cb00)' !important;-ms-filter: 'progid:DXImageTransform.Microsoft.gradient(startColorstr=#dadb49, endColorstr=#c9cb00)' !important;background-image: -o-linear-gradient(270deg,rgb(255,255,0),rgb(218,220,29)) !important;color:#fff !important;cursor: pointer;}
.calactdanger {background: -moz-linear-gradient(top, #ee0000 0%, #a5002f 100%) !important;
background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#ee0000), color-stop(100%,#a5002f)) !important;
background: -webkit-linear-gradient(top, #ee0000 0%,#a5002f 100%) !important;
background: -o-linear-gradient(top, #ee0000 0%,#a5002f 100%) !important;
background: -ms-linear-gradient(top, #ee0000 0%,#a5002f 100%) !important;
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#ee0000', endColorstr='#a5002f',GradientType=0 ) !important;
background: linear-gradient(top, #ee0000 0%,#a5002f 100%) !important;
color:#fff !important;}
.calactdanger:hover {background: -moz-linear-gradient(top, #bc2634 0%, #b00f31 100%) !important;
background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#bc2634), color-stop(100%,#b00f31)) !important;
background: -webkit-linear-gradient(top, #bc2634 0%,#b00f31 100%) !important;
background: -o-linear-gradient(top, #bc2634 0%,#b00f31 100%) !important;
background: -ms-linear-gradient(top, #bc2634 0%,#b00f31 100%) !important;
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#bc2634', endColorstr='#b00f31',GradientType=0 ) !important;
background: linear-gradient(top, #bc2634 0%,#b00f31 100%) !important;
color:#fff !important;}
.pigoldbutton {background: -moz-linear-gradient(top, #fcb34c 0%, #df8301 100%) !important;
background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#fcb34c), color-stop(100%,#df8301)) !important;
background: -webkit-linear-gradient(top, #fcb34c 0%,#df8301 100%) !important;
background: -o-linear-gradient(top, #fcb34c 0%,#df8301 100%) !important;
background: -ms-linear-gradient(top, #fcb34c 0%,#df8301 100%) !important;
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#fcb34c', endColorstr='#df8301',GradientType=0 ) !important;
background: linear-gradient(top, #fcb34c 0%,#df8301 100%) !important;
color:#fff !important;cursor: pointer;}
.pigoldbutton:hover {background: -moz-linear-gradient(top, #df8301 0%, #df8301 100%) !important;
background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#df8301), color-stop(100%,#df8301)) !important;
background: -webkit-linear-gradient(top, #df8301 0%,#df8301 100%) !important;
background: -o-linear-gradient(top, #df8301 0%,#df8301 100%) !important;
background: -ms-linear-gradient(top, #df8301 0%,#df8301 100%) !important;
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#df8301', endColorstr='#df8301',GradientType=0 ) !important;
background: linear-gradient(top, #df8301 0%,#df8301 100%) !important;
color:#fff !important;cursor: pointer;}

.caleve .harian-number {color:#000;}
.calact .harian-number,.caleve .harian-number,.caleveact .harian-number {background:transparent;}
.table-stripped th,.table-stripped thead th, .table-stripped thead td, .table-stripped td {border:1px solid #dadada !important;padding:5px 7px 5px 5px !important;vertical-align: top !important;}
.boxbuatan h5 {margin-bottom: 4px;font-weight: bolder;}
@media (min-width: 975px) {
.colbuatan2 {padding-left:23px;}
.colbuatan {padding:0 !important;}
.colbuatan select {width:100% !important;}
.colbuatan2 select,.colbuatan2 input[type="text"] {width:105% !important;}
.boxbuatan {margin-top: 0 !important;} .boxbr {display: block !important;}
.boxbr2 {display: none !important;}
}
@media (min-width: 0px) and (max-width: 974px) {
.boxbuatan {margin-top: 45px !important;}
.colbuatan2,.colbuatan {padding:0 !important;}
.colbuatan select,.colbuatan2 select,.colbuatan2 input[type="text"] {width:100% !important;}
 .boxbr {display: none !important;}
}
.tablejudul td {width:45px !important;border:0 !important;text-align: left !important;padding: 2px 5px !important;}
.deweedycustom {margin:4px 0 13px 0 !important;width:100% !important;} 

.tableuntukdicetak {width: 100%;}
.tableuntukdicetak th,.tableuntukdicetak td  {vertical-align: top;padding:15px 9px;border-left:1px solid #000;color:#000;background: #fff;border-top: 1px solid #000;}
.tableuntukdicetak th:last-child,.tableuntukdicetak td:last-child  {border-right: 1px solid #000;width: 75%;}
.tableuntukdicetak tr:last-child td {border-bottom: 1px solid #000; }

.blocklist {display: inline-flex;width: 28.5%;min-height: 198px; padding: 4px 9px;margin: 12px 10px 20px 9px;border: 1px solid #eaeaea;
vertical-align: top;box-shadow: 0 0 12px 0 rgba(234, 234, 234, 0.5);background: #fff !important;}
.blocklistbig {width:63%;display: inline-flex;min-height: 198px; padding: 4px 9px;margin: 12px 10px 20px 9px;border: 1px solid #eaeaea;
vertical-align: top;box-shadow: 0 0 12px 0 rgba(234, 234, 234, 0.5);background: #fff !important;}
.blocklist *:not(canvas),.blocklist * *:not(canvas) {position: relative;width: 100%;display: block;font-size: 100%;}
.blocklist style,.blocklist script {position: absolute !important;width: 100%;display: none !important;font-size: 100%;}
.blocklist table {font-size: 93%;padding: 6px 7px 6px 9px;width: 99% !important;border:0;position: relative;}
.blocklist table td {border:0;width: 100% !important;}
table.forformdata {width: 100% !important;}
table.forformdata td {border: 0 !important;}
.blocklist img {width: 100px !important;}
.blocklist h2 {text-align: center;}
.blocklist h3 {text-align: center;border-bottom: 1px solid #eaeaea;padding: 6px 7px 11px 7px;width: 96%;margin-bottom: 5px;}
.boxforpay {width:104% !important;text-align: left;border-top: 1px solid #eaeaea;padding: 11px 7px 6px 7px;width: 96%;margin: 5px 0 0 -10px;}
.blocklist .readmore, .postfoot {margin: 13px 0 7px 0px;font-size: 69%;} .postfoot {border-top: 1px solid #eaeaea;padding: 8px 1px 4px 7px;text-align: right;position: absolute;} .postfoot span { margin-right: 9px; } .postfoot i {margin-right: 4px;}
        @media (min-width: 1110px) {
            .blocklist {width: 30% !important;} .blocklistbig {width:63%;}
        }

        @media (min-width: 790px) and (max-width: 1110px) {
            .blocklist {width: 44.4% !important;} .contentboxsforall .blocklist {width: 30% !important;} .blocklistbig {width:63%;}
        }

        @media (min-width: 0px) and (max-width: 790px) {
            .blocklist,.blocklistbig {width: 97% !important;} 
        }



@media print{ .kotakisian2 {margin:4px 0 9px 0px;width:auto !important;height:30px;padding:5px;background: #fff;color:#000;border:0;}
p:last-child {border-bottom:0px !important;}
ul,ol {margin:0 !important;}
.cetakankotak {border-bottom:1px solid #000;margin:0 auto 18px auto;padding-bottom:13px;width:96%;}
.cetakankotaklast {border:0;}
label {text-transform: capitalize;}

@page 
        {
            size: auto;   /* auto is the current printer page size */
            margin: 0mm;  /* this affects the margin in the printer settings */
        }
body {margin: 0px;}
}
.page-header h2 {background: #F8F8F8 !important;}
.judulberanimasibluez {  background: -moz-linear-gradient(left, #1234ff, 0.4, #1234ff, 0.5, #ff0000, 0.6, #1234ff, #1234ff); 
  background: -webkit-gradient(linear,left top,right top,color-stop(0, #1234ff),color-stop(0.4, #1234ff),color-stop(0.5, #ff0000),color-stop(0.6, #1234ff),color-stop(1, #1234ff)); 
color:#1234ff;  
  -moz-background-clip: text;
  -webkit-background-clip: text;
  
  -moz-text-fill-color: transparent;
  -webkit-text-fill-color: transparent;
  -webkit-transition:all 2.5s ease-in-out ;-moz-transition:all 3.5s ease-in-out ;
  
  font-size:162%;
  font-weight: bolder;
  text-shadow: none;
  padding: 0;
  width: auto;
  -webkit-animation:slidetounlock 7s infinite;
  -webkit-text-size-adjust: none;}
  .judulberanimasiblue2 {  background: -moz-linear-gradient(left, #ffffff, 0.4, #ffffff, 0.5, #1234ff, 0.6, #ffffff, #ffffff); 
  background: -webkit-gradient(linear,left top,right top,color-stop(0, #ffffff),color-stop(0.4, #ffffff),color-stop(0.5, #1234ff),color-stop(0.6, #ffffff),color-stop(1, #ffffff)); 
color:#ffffff;  
  -moz-background-clip: text;
  -webkit-background-clip: text;
  
  -moz-text-fill-color: transparent;
  -webkit-text-fill-color: transparent;
  -webkit-transition:all 2.5s ease-in-out ;-moz-transition:all 3.5s ease-in-out ;
  
  font-size:162%;
  font-weight: bolder;
  text-shadow: none;
  padding: 0;
  width: auto;
  -webkit-animation:slidetounlock 7s infinite;
  -webkit-text-size-adjust: none;}
<?php
if (@$runonmobile=="desk") 
  { ?>
::-webkit-scrollbar{height:16px;overflow:visible;width:16px}::-webkit-scrollbar-button{height:0;width:0}::-webkit-scrollbar-track{background-clip:padding-box;border:solid transparent;border-width:0 0 0 1px}::-webkit-scrollbar-track:horizontal{border-width:4px 0 0}::-webkit-scrollbar-track:hover{background-color:rgba(10,10,151,.05);box-shadow:inset 1px 0 0 rgba(10,10,151,.1)}::-webkit-scrollbar-track:horizontal:hover{box-shadow:inset 0 1px 0 rgba(10,10,151,.1)}::-webkit-scrollbar-track:active{background-color:rgba(0,151,222,.05);box-shadow:inset 1px 0 0 rgba(10,10,151,.14),inset -1px 0 0 rgba(10,10,151,.07)}::-webkit-scrollbar-track:horizontal:active{box-shadow:inset 0 1px 0 rgba(10,10,151,.14),inset 0 -1px 0 rgba(10,10,151,.07)}.jfk-scrollbar-dark::-webkit-scrollbar-track:hover{background-color:rgba(0,151,222,.1);box-shadow:inset 1px 0 0 rgba(0,151,222,.2)}.jfk-scrollbar-dark::-webkit-scrollbar-track:horizontal:hover{box-shadow:inset 0 1px 0 rgba(0,151,222,.2)}.jfk-scrollbar-dark::-webkit-scrollbar-track:active{background-color:rgba(0,151,222,.1);box-shadow:inset 1px 0 0 rgba(0,151,222,.25),inset -1px 0 0 rgba(0,151,222,.15)}.jfk-scrollbar-dark::-webkit-scrollbar-track:horizontal:active{box-shadow:inset 0 1px 0 rgba(0,151,222,.25),inset 0 -1px 0 rgba(0,151,222,.15)}::-webkit-scrollbar-thumb{background-color:rgba(10,10,151,.2);background-clip:padding-box;border:solid transparent;border-width:1px 1px 1px 1px;min-height:28px;padding:100px 0 0;box-shadow:inset 1px 1px 0 rgba(10,10,151,.1),inset 0 -1px 0 rgba(10,10,151,.07)}::-webkit-scrollbar-thumb:horizontal{border-width:6px 1px 1px;padding:0 0 0 100px;box-shadow:inset 1px 1px 0 rgba(10,10,151,.1),inset -1px 0 0 rgba(10,10,151,.07)}::-webkit-scrollbar-thumb:hover{background-color:rgba(10,10,151,.4);box-shadow:inset 1px 1px 1px rgba(10,10,151,.25)}::-webkit-scrollbar-thumb:active{background-color:rgba(0,151,222,.5);box-shadow:inset 1px 1px 3px rgba(10,10,151,.35)}.jfk-scrollbar-dark::-webkit-scrollbar-thumb{background-color:rgba(0,151,222,.3);box-shadow:inset 1px 1px 0 rgba(0,151,222,.15),inset 0 -1px 0 rgba(0,151,222,.1)}.jfk-scrollbar-dark::-webkit-scrollbar-thumb:horizontal{box-shadow:inset 1px 1px 0 rgba(0,151,222,.15),inset -1px 0 0 rgba(0,151,222,.1)}.jfk-scrollbar-dark::-webkit-scrollbar-thumb:hover{background-color:rgba(0,151,222,.6);box-shadow:inset 1px 1px 1px rgba(0,151,222,.37)}.jfk-scrollbar-dark::-webkit-scrollbar-thumb:active{background-color:rgba(0,151,222,.75);box-shadow:inset 1px 1px 3px rgba(0,151,222,.5)}.jfk-scrollbar-borderless::-webkit-scrollbar-track{border-width:0 1px 0 1px}.jfk-scrollbar-borderless::-webkit-scrollbar-track:horizontal{border-width:6px 0 1px}.jfk-scrollbar-borderless::-webkit-scrollbar-track:hover{background-color:rgba(10,10,151,.035);box-shadow:inset 1px 1px 0 rgba(10,10,151,.14),inset -1px -1px 0 rgba(10,10,151,.07)}.jfk-scrollbar-borderless.jfk-scrollbar-dark::-webkit-scrollbar-track:hover{background-color:rgba(0,151,222,.07);box-shadow:inset 1px 1px 0 rgba(0,151,222,.25),inset -1px -1px 0 rgba(0,151,222,.15)}.jfk-scrollbar-borderless::-webkit-scrollbar-thumb{border-width:0 1px 0 6px}.jfk-scrollbar-borderless::-webkit-scrollbar-thumb:horizontal{border-width:6px 0 1px}::-webkit-scrollbar-corner{background:transparent}body::-webkit-scrollbar-track-piece{background-clip:padding-box;background-color:#f5f5f5;border:solid #fff;border-width:0 0 0 1px;box-shadow:inset 1px 0 0 rgba(10,10,151,.14),inset -1px 0 0 rgba(10,10,151,.07)}body::-webkit-scrollbar-track-piece:horizontal{border-width:3px 0 0;box-shadow:inset 0 1px 0 rgba(10,10,151,.14),inset 0 -1px 0 rgba(10,10,151,.07)}body::-webkit-scrollbar-thumb{border-width:1px 1px 1px 1px}body::-webkit-scrollbar-thumb:horizontal{border-width:5px 1px 1px}body::-webkit-scrollbar-corner{background-clip:padding-box;background-color:#f5f5f5;border:solid #fff;border-width:3px 0 0 1px;box-shadow:inset 1px 1px 0 rgba(10,10,151,.14)}.jfk-scrollbar::-webkit-scrollbar{height:16px;overflow:visible;width:16px}.jfk-scrollbar::-webkit-scrollbar-button{height:0;width:0}.jfk-scrollbar::-webkit-scrollbar-track{background-clip:padding-box;border:solid transparent;border-width:0 0 0 1px}.jfk-scrollbar::-webkit-scrollbar-track:horizontal{border-width:4px 0 0}.jfk-scrollbar::-webkit-scrollbar-track:hover{background-color:rgba(10,10,151,.05);box-shadow:inset 1px 0 0 rgba(10,10,151,.1)}.jfk-scrollbar::-webkit-scrollbar-track:horizontal:hover{box-shadow:inset 0 1px 0 rgba(10,10,151,.1)}.jfk-scrollbar::-webkit-scrollbar-track:active{background-color:rgba(0,151,222,.05);box-shadow:inset 1px 0 0 rgba(10,10,151,.14),inset -1px 0 0 rgba(10,10,151,.07)}.jfk-scrollbar::-webkit-scrollbar-track:horizontal:active{box-shadow:inset 0 1px 0 rgba(10,10,151,.14),inset 0 -1px 0 rgba(10,10,151,.07)}.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-track:hover{background-color:rgba(0,151,222,.1);box-shadow:inset 1px 0 0 rgba(0,151,222,.2)}.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-track:horizontal:hover{box-shadow:inset 0 1px 0 rgba(0,151,222,.2)}.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-track:active{background-color:rgba(0,151,222,.1);box-shadow:inset 1px 0 0 rgba(0,151,222,.25),inset -1px 0 0 rgba(0,151,222,.15)}.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-track:horizontal:active{box-shadow:inset 0 1px 0 rgba(0,151,222,.25),inset 0 -1px 0 rgba(0,151,222,.15)}.jfk-scrollbar::-webkit-scrollbar-thumb{background-color:rgba(10,10,151,.2);background-clip:padding-box;border:solid transparent;border-width:1px 1px 1px 6px;min-height:28px;padding:100px 0 0;box-shadow:inset 1px 1px 0 rgba(10,10,151,.1),inset 0 -1px 0 rgba(10,10,151,.07)}.jfk-scrollbar::-webkit-scrollbar-thumb:horizontal{border-width:6px 1px 1px;padding:0 0 0 100px;box-shadow:inset 1px 1px 0 rgba(10,10,151,.1),inset -1px 0 0 rgba(10,10,151,.07)}.jfk-scrollbar::-webkit-scrollbar-thumb:hover{background-color:rgba(10,10,151,.4);box-shadow:inset 1px 1px 1px rgba(10,10,151,.25)}.jfk-scrollbar::-webkit-scrollbar-thumb:active{background-color:rgba(0,151,222,.5);box-shadow:inset 1px 1px 3px rgba(10,10,151,.35)}.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-thumb{background-color:rgba(0,151,222,.3);box-shadow:inset 1px 1px 0 rgba(0,151,222,.15),inset 0 -1px 0 rgba(0,151,222,.1)}.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-thumb:horizontal{box-shadow:inset 1px 1px 0 rgba(0,151,222,.15),inset -1px 0 0 rgba(0,151,222,.1)}.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-thumb:hover{background-color:rgba(0,151,222,.6);box-shadow:inset 1px 1px 1px rgba(0,151,222,.37)}.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-thumb:active{background-color:rgba(0,151,222,.75);box-shadow:inset 1px 1px 3px rgba(0,151,222,.5)}.jfk-scrollbar-borderless.jfk-scrollbar::-webkit-scrollbar-track{border-width:0 1px 0 1px}.jfk-scrollbar-borderless.jfk-scrollbar::-webkit-scrollbar-track:horizontal{border-width:6px 0 1px}.jfk-scrollbar-borderless.jfk-scrollbar::-webkit-scrollbar-track:hover{background-color:rgba(10,10,151,.035);box-shadow:inset 1px 1px 0 rgba(10,10,151,.14),inset -1px -1px 0 rgba(10,10,151,.07)}.jfk-scrollbar-borderless.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-track:hover{background-color:rgba(0,151,222,.07);box-shadow:inset 1px 1px 0 rgba(0,151,222,.25),inset -1px -1px 0 rgba(0,151,222,.15)}.jfk-scrollbar-borderless.jfk-scrollbar::-webkit-scrollbar-thumb{border-width:0 1px 0 1px}.jfk-scrollbar-borderless.jfk-scrollbar::-webkit-scrollbar-thumb:horizontal{border-width:6px 0 1px}.jfk-scrollbar::-webkit-scrollbar-corner{background:transparent}body.jfk-scrollbar::-webkit-scrollbar-track-piece{background-clip:padding-box;background-color:#f5f5f5;border:solid #fff;border-width:0 0 0 1px;box-shadow:inset 1px 0 0 rgba(10,10,151,.14),inset -1px 0 0 rgba(10,10,151,.07)}body.jfk-scrollbar::-webkit-scrollbar-track-piece:horizontal{border-width:3px 0 0;box-shadow:inset 0 1px 0 rgba(10,10,151,.14),inset 0 -1px 0 rgba(10,10,151,.07)}body.jfk-scrollbar::-webkit-scrollbar-thumb{border-width:1px 1px 1px 1px}body.jfk-scrollbar::-webkit-scrollbar-thumb:horizontal{border-width:5px 1px 1px}body.jfk-scrollbar::-webkit-scrollbar-corner{background-clip:padding-box;background-color:#f5f5f5;border:solid #fff;border-width:3px 0 0 1px;box-shadow:inset 1px 1px 0 rgba(10,10,151,.14)}.goog-palette{outline:none;cursor:default}
<?php }; ?>
</style>

<?php
if ((!empty($_REQUEST["loginstatus"]))&&($_REQUEST["loginstatus"]=="sukses"))
{ ?>
<script>
jQuery(document).ready(function(){
window.location = "<?php echo $lokasiweb; ?>member-area/";
})
</script>
<?php
}
?>
<script>
var lakukanlooping=0;
function jexpimp(data1,exps,imps="",indexin="deweedy")
{ if (data1=="")
{return "";}
var doextract=data1;doextract=doextract.split(exps);
if (indexin=="array")
{return doextract;}
if (indexin!="deweedy")
{indexin=parseFloat(indexin);indexin=Math.round(indexin);
 if (doextract[indexin]!="")
{ return doextract[indexin]; }
else
{ return "";}; }
else
{doextract=doextract.join(imps);
return doextract;}
}
function reverseString(str="") {
if (str=="")
  {return "";}
    // Step 1. Use the split() method to return a new array
    var splitString = str.split(""); // var splitString = "hello".split("");
    // ["h", "e", "l", "l", "o"]
 
    // Step 2. Use the reverse() method to reverse the new created array
    var reverseArray = splitString.reverse(); // var reverseArray = ["h", "e", "l", "l", "o"].reverse();
    // ["o", "l", "l", "e", "h"]
 
    // Step 3. Use the join() method to join all elements of the array into a string
    var joinArray = reverseArray.join(""); // var joinArray = ["o", "l", "l", "e", "h"].join("");
    // "olleh"
    
    //Step 4. Return the reversed string
    return joinArray; // "olleh"
}
function getdetectforinvalidsymb(datatodo)
{ if (datatodo=="")
{return "";}
var dofilters="!|-|'|-|`|-|&|-|%|-|$|-|#|-|=|-|+|-|~|-|^|-| |-|:|-|/|-|;|-|?|-|"+'"'+"|-|\\"+"|-|<|-|>";
var dofilters2="";
var dofilindx=0; var doresultz=datatodo;
dofilters=jexpimp(dofilters,"|-|","","array");
for(dofilindx=0;dofilindx<dofilters.length;dofilindx++)
{dofilters2=dofilters[dofilindx];
doresultz=jexpimp(doresultz,dofilters[dofilindx],"");}
return doresultz;
}
function getdetectforinvalidsymb2(datatodo)
{ if (datatodo=="")
{return "";}
var dofilters="!|-|'|-|`|-|&|-|%|-|$|-|#|-|=|-|+|-|~|-|^|-| |-|,|-|:|-|/|-|;|-|?|-|"+'"|-|'+'|'+"|-|\\"+"|-|<|-|>";
var dofilters2="";
var dofilindx=0; var doresultz=datatodo;
dofilters=jexpimp(dofilters,"|-|","","array");
for(dofilindx=0;dofilindx<dofilters.length;dofilindx++)
{dofilters2=dofilters[dofilindx];
doresultz=jexpimp(doresultz,dofilters[dofilindx],"");}
return doresultz;
}
function getdetectforinvalidsymb3(datatodo)
{ if (datatodo=="")
{return "";}
var dofilters="!|-|'|-|`|-|&|-|%|-|$|-|#|-|=|-|+|-|~|-|^|-| |-|.|-|,|-|:|-|/|-|;|-|?|-|@|-|"+'"|-|'+'|'+"|-|\\"+"|-|<|-|>";
var dofilters2="";
var dofilindx=0; var doresultz=datatodo;
dofilters=jexpimp(dofilters,"|-|","","array");
for(dofilindx=0;dofilindx<dofilters.length;dofilindx++)
{dofilters2=dofilters[dofilindx];
doresultz=jexpimp(doresultz,dofilters[dofilindx],"");}
return doresultz;
}
function getdetectforinvalidsymb4(datatodo)
{ if (datatodo=="")
{return "";}
var dofilters="!|-|'|-|`|-|&|-|%|-|$|-|#|-|=|-|+|-|~|-|^|-|:|-|/|-|;|-|?|-|@|-|"+'"|-|'+'|'+"|-|\\"+"|-|<|-|>";
var dofilters2="";
var dofilindx=0; var doresultz=datatodo;
dofilters=jexpimp(dofilters,"|-|","","array");
for(dofilindx=0;dofilindx<dofilters.length;dofilindx++)
{dofilters2=dofilters[dofilindx];
doresultz=jexpimp(doresultz,dofilters[dofilindx],"");}
return doresultz;
}
function getdetectforinvalidsymb5(datatodo)
{ if (datatodo=="")
{return "";}
var dofilters="!|-|'|-|`|-|&|-|%|-|$|-|#|-|=|-|+|-|~|-|^|-|.|-|,|-|:|-|/|-|;|-|?|-|@|-|"+'"|-|'+'|'+"|-|\\"+"|-|<|-|>";
var dofilters2="";
var dofilindx=0; var doresultz=datatodo;
dofilters=jexpimp(dofilters,"|-|","","array");
for(dofilindx=0;dofilindx<dofilters.length;dofilindx++)
{dofilters2=dofilters[dofilindx];
doresultz=jexpimp(doresultz,dofilters[dofilindx],"");}
return doresultz;
}
function periksaform(variablenya,namakotaknya) {
if ((variablenya=="")||(namakotaknya==""))
{return "lewati";}
var dapatkanisiformnya=jQuery("#"+namakotaknya).val();
 if (jexpimp(variablenya,"^","","1")=="isnan")
{ if (dapatkanisiformnya=="")
  {return "hanyafokus";}
  else
  if (isNaN(dapatkanisiformnya))
  {return "kosongkanisiform";}
  else
  if (dapatkanisiformnya<1)
  {return "kosongkanisiform";}
  else
  {return "lewati";}
}
else
if (jexpimp(variablenya,"^","","1")=="mails")
{ if (dapatkanisiformnya=="")
{return "hanyafokus";}
else
{cekemail(dapatkanisiformnya);
if (emvalid==false)
{emvalid=true;return "kosongkanisiform";}
else
{emvalid=true;return "lewati";};}; }
else
if (jexpimp(variablenya,"^","","1")=="none")
{ if (dapatkanisiformnya=="")
{return "hanyafokus";}
else 
{return "lewati";}
}
else
{return "lewati";}
}
function aturulangtinggiiframe(idiframe,tinggitujuan) {
if ((idiframe=="")||(tinggitujuan==""))
{return false;}
jQuery("#"+idiframe).attr("height",(parseFloat(tinggitujuan)+9)+"px");
}
function formatRupiah(angka="", target="", prefix) {
  if (angka=="")
  {return "";}
  var number_string = angka.replace(/[^,\d]/g, "").toString(),
    split = number_string.split(","),
    sisa = split[0].length % 3,
    rupiah = split[0].substr(0, sisa),
    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

  // tambahkan titik jika yang di input sudah menjadi angka ribuan
  if (ribuan) {
    separator = sisa ? "." : "";
    rupiah += separator + ribuan.join(".");
  }

  rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
  if (target=="")
  {return prefix == undefined ? rupiah : rupiah ? "Rp. " + rupiah : "";}
  else
  {jQuery("#"+target).val(prefix == undefined ? rupiah : rupiah ? prefix + rupiah : "");
  return false;}
}
</script>
<script type="text/javascript" src="<?php echo $lokasiweb; ?>plugins/jquery.PrintArea.js"></script>
<?php
$agenrahasiasaghaitx=@explode("PiBrowser",$_SERVER['HTTP_USER_AGENT']);$agenrahasiasaghaitx2=@explode("wv",$_SERVER['HTTP_USER_AGENT']);
if ($runonbroco=="mobilep1")
{ ?> <link rel=preconnect href="sdk.minepi.com"crossorigin>
 <script src="https://sdk.minepi.com/pi-sdk.js"></script> <?php }; ?>


<link rel="stylesheet" href="<?php echo $lokasiweb; ?>plugins/dataTables/css/jquery.dataTables.min.css" type="text/css" media="all">
<script type="text/javascript" src="<?php echo $lokasiweb; ?>plugins/dataTables/js/jquery.dataTables.min.js"></script>

<link rel="stylesheet" href="<?php echo $lokasiweb; ?>plugins/dropdowncostum/chosen.css" type="text/css" media="all">
<script type="text/javascript" src="<?php echo $lokasiweb; ?>plugins/dropdowncostum/chosen.jquery.min.js"></script>

<script src="<?php echo $lokasiweb; ?>plugins/md5.min.js"></script>
<style>
.dt-btn {border:0 !important;padding:3px 6px !important;width: auto !important;}
</style>
<script type="text/javascript">

function fildusern(datatarget="") {
var getusernametodoold="";
var getusernametodo="";
if (datatarget=="")
{return false;}
getusernametodo=jQuery("#"+datatarget).val();
if (getusernametodo=="")
    {return false;}
getusernametodo=getdetectforinvalidsymb3(getusernametodo);
jQuery("#"+datatarget).val(getusernametodo);
return false;
}

  
  function recekusernames(datatarget="") {
var getusernametodoold="";
var getusernametodo="";
if (datatarget=="")
{return false;}
getusernametodo=jQuery("#"+datatarget).val();
if (getusernametodo=="")
    {return false;}
getusernametodo=getdetectforinvalidsymb3(getusernametodo);
jQuery("#"+datatarget).val(getusernametodo);
getusernametodoold=jQuery("#"+datatarget+"old").val();

if (getusernametodo!=getusernametodoold)
    {
            jQuery.get('<?php echo $lokasiweb; ?>?docommand=dorecheckusername&angkarupiah='+getusernametodo, function(data){
                if (data!="")
                {alert(data);jQuery("#"+datatarget).val("");jQuery("#"+datatarget).focus();}
            
            return false;
        });
}
return false;
}
var rpsebelumoog=0;
var pisebelumoog=0;

function perbaikitotalpi(angkane="") {
  jQuery.get('<?php echo $lokasiweb; ?>?docommand=chekongkirgk&dihitunglagipitotal=gk&angkarupiah='+(parseFloat(angkane)), function(hasilnyaxongs){
    
    pisebelumoog=parseFloat(hasilnyaxongs);
  })
}

</script>
<link rel="stylesheet" id="elementor-icons-fa-solid-css" href="<?php echo $lokasiweb; ?>/webfonts/solid.min.css" type="text/css" media="all">
<link rel="stylesheet" id="elementor-icons-shared-0-css" href="<?php echo $lokasiweb; ?>/webfonts/fontawesome.min.css" type="text/css" media="all">

<style>
.saghacordion{ -webkit-transition:all .5s ease-in-out !important;-moz-transition:all .5s ease-in-out  !important;cursor:pointer !important; }
.motomobiblocker h3 {text-align: left !important;padding-left:18px !important;}
.catmobieicon {display: block !important;position: absolute !important;margin:2px 0 9px -18px !important;}
.hideonmobileload {display: none !important;}
</style>
<script type="text/javascript">

function doopenpile(datapile="") {

jQuery(".saghacordion .catmobieicon").removeClass("fa-minus");
jQuery(".saghacordion .catmobieicon").addClass("fa-plus");
jQuery(".saghacordion .markernya").addClass("hideonmobileload");
jQuery(".saghacordion .boxuntuktombollihat").removeClass("hideonmobileload");

if (datapile!="") {
jQuery(".boxpileof"+datapile+" .boxuntuktombollihat").addClass("hideonmobileload");
jQuery(".boxpileof"+datapile+" .markernya").removeClass("hideonmobileload");
jQuery(".boxpileof"+datapile+" .catmobieicon").addClass("fa-minus");
jQuery(".boxpileof"+datapile+" .catmobieicon").removeClass("fa-plus");
}

}
</script>

</head>
 <body class="skin-green" style="background:#fff url('<?php echo $lokasiweb."japanesestore.gif" ?>') no-repeat !important;background-attachment: fixed !important;background-size: 100% 100% !important;"  onoffline="klooff();" ononline="kloonlagi();" oncontextmenu="return false;">
<div style="opacity: 0 !important;position: absolute !important;z-index: -1;">
<?php echo $judulweb; ?> is marketplace using SDK (software development kit) of Pi-Network and registered legally at Pi-Network Ecosystem
</div>
  <style type="text/css">
    :root {
        <?php for ($iloop=2;$iloop<=9;$iloop++)
        {echo "--purpletrans".$iloop."0:rgba(86,42,121,0.".$iloop.");";};
        ?>
    }

</style>

<div id="tempconsole2" style="display:none;position:absolute;z-index: -1;"></div>
<script type="text/javascript">
    jQuery(document).ready(function(){
<?php
if ($runonmobile!="mobile") { ?>
    document.body.addEventListener("keydown", function(event) {
  if (event.code == "F12") {
    document.location='<?php echo $lokasiweb; ?>protection.php';
    event.preventDefault();
  }
  if (event.getModifierState("Control")  && event.code == "KeyU") {
    document.location='<?php echo $lokasiweb; ?>protection.php';
    event.preventDefault();
  }
  if (event.getModifierState("Control") && event.getModifierState("Shift") && event.code == "KeyI") {
    document.location='<?php echo $lokasiweb; ?>protection.php';
    event.preventDefault();
  }
});
   jQuery(document).bind("contextmenu",function(e) {
     e.preventDefault();
});
 <?php }; ?>
//        Pi.init({ version: "2.0", sandbox: true });
//        alert("This Website is still under construction");
    })
</script>

<script>
function klooff() {
jQuery("#globalbigbox").hide();
jQuery("#untukoffaja").show("slow");
}
function kloonlagi() {
jQuery("#untukoffaja").hide();
jQuery("#globalbigbox").show();
}
</script>
<div id="untukoffaja" style="display:none;margin:0 !important;padding:0 !important;clear:both;"><h1 style="width:100%;padding-top:13vh;text-align:center;-webkit-text-stroke-width: 2px; -webkit-text-stroke-color: #ffff00; text-shadow: 0 0 10px #fff;">Koneksi Internet Anda terputus atau sedang tidak stabil</h1></div>


<div id="globalbigbox" style="margin:0 !important;padding:0 !important;clear:both;">  
<script type="text/javascript">
var globalusernamesz="";
var globalusernamesdonz="";
var globalusernamesztukformdaftar="";

var latz="<?php echo @expimpd(@lihatisikolomtertentu("nowilovemiyaryona","newloveer",@$deweedysaghakey1,"iwannakissher"),"**","","0x"); ?>"; 
var longz="<?php echo @expimpd(@lihatisikolomtertentu("nowilovemiyaryona","newloveer",@$deweedysaghakey1,"iwannakissher"),"**","","1x"); ?>";
var kodezpecahan="";
var kitishippecahan="";

var latzforkurir=""; 
var longzforkurir="";


function aturulangkodepos(boxofkodepos="",boxofcityname="") {
if ((boxofkodepos=="")||(boxofcityname==""))
{return false;}
if (latz!="") {
jQuery(boxofkodepos).val(kodezpecahan);
jQuery(boxofcityname).val(kitishippecahan);
}
}
function magicinmybones(bonlat="",bonlong="") {
if ((bonlat=="")||(bonlong==""))
{
latz=""; 
longz="";
kodezpecahan="";
kitishippecahan="";
return false;}
//jQuery("#justmeusos").attr("src","<?php echo $lokasiweb; ?>testmaps.php?dimanatuh=" + bonez.coords.latitude + "||" + bonez.coords.longitude);
jQuery.ajax({
  headers: { 'x-my-custom-header': 'localhost' },
crossDomain: true,
   dataType: 'jsonp',
              type: "GET",
              url: "https://api.opencagedata.com/geocode/v1/json?q="+bonlat+"+"+bonlong+"&key=f11c1de36cce45d98936c83757a325dd&no_annotations=1&language=en", 
              
              success: function(data){
                  if (data.status.code==200)
                  {
                      if (data.total_results>=1)
                      {
//                          jQuery("#addr").html(data.results[0].formatted);
                          kodezpecahan=data.results[0].formatted; kodezpecahan=kodezpecahan.split(","); kodezpecahan=kodezpecahan[(parseFloat(kodezpecahan.length)-3)];
                          kitishippecahan=kodezpecahan.split(" "); kitishippecahan=kitishippecahan[(parseFloat(kitishippecahan.length)-1)];
                          kitishippecahan=kodezpecahan.split(kitishippecahan); kitishippecahan=kitishippecahan.join("");
                          kodezpecahan=kodezpecahan.split(kitishippecahan); kodezpecahan=kodezpecahan.join("");

                     if (isNaN(kodezpecahan)) {
                          kodezpecahan=data.results[0].formatted;
                           kodezpecahan=kodezpecahan.split(","); kodezpecahan=kodezpecahan[(parseFloat(kodezpecahan.length)-2)];
                          kitishippecahan=kodezpecahan.split(" "); kitishippecahan=kitishippecahan[(parseFloat(kitishippecahan.length)-1)];
                          kitishippecahan=kodezpecahan.split(kitishippecahan); kitishippecahan=kitishippecahan.join("");
                          kodezpecahan=kodezpecahan.split(kitishippecahan); kodezpecahan=kodezpecahan.join("");    
                      }


  //                        jQuery("#addr").html(jQuery("#addr").html()+"<br/>"+kodezpecahan+" "+kitishippecahan);
                      }
                      else
                      {
latz=""; 
longz="";
kodezpecahan="";
kitishippecahan="";
//alert("Terjadi Kegagalan Mendeteksi Lokasi Anda");
  //                        jQuery("#addr").html("Alamat tidak diketahui");
                      }
                  }
                  else
                  {
latz=""; 
longz="";
kodezpecahan="";
kitishippecahan="";
//alert("Terjadi Kegagalan Mendeteksi Lokasi Anda");
    //                  jQuery("#addr").html("Alamat tidak diketahui");
                  }
              },
              error: function(xhr, err){
latz=""; 
longz="";
kodezpecahan="";
kitishippecahan="";
//alert("Terjadi Kegagalan Mendeteksi Lokasi Anda, saat ini fitur ini sedang diperbaiki");
//                  jQuery("#addr").html("Masih Error");
              }
          });
}
function alamatgkjalannih(bonlat="",bonlong="",boxtujuan="") {
if ((bonlat=="")||(bonlong=="")||(boxtujuan==""))
{return false;}
jQuery.ajax({
  headers: { 'x-my-custom-header': 'localhost' },
crossDomain: true,
   dataType: 'jsonp',
              type: "GET",
              url: "https://api.opencagedata.com/geocode/v1/json?q="+bonlat+"+"+bonlong+"&key=2526aa664d3744aba23700a5b41d59ab&no_annotations=1&language=en", 
              
              success: function(data){
                  if (data.status.code==200)
                  {
                      if (data.total_results>=1)
                      {
                          jQuery("#"+boxtujuan).html(data.results[0].formatted);
                          kodezpecahan=data.results[0].formatted; kodezpecahan=kodezpecahan.split(","); kodezpecahan=kodezpecahan[(parseFloat(kodezpecahan.length)-3)];
                          kitishippecahan=kodezpecahan.split(" "); kitishippecahan=kitishippecahan[(parseFloat(kitishippecahan.length)-1)];
                          kitishippecahan=kodezpecahan.split(kitishippecahan); kitishippecahan=kitishippecahan.join("");
                          kodezpecahan=kodezpecahan.split(kitishippecahan); kodezpecahan=kodezpecahan.join("");

                     if (isNaN(kodezpecahan)) {
                          kodezpecahan=data.results[0].formatted;
                           kodezpecahan=kodezpecahan.split(","); kodezpecahan=kodezpecahan[(parseFloat(kodezpecahan.length)-2)];
                          kitishippecahan=kodezpecahan.split(" "); kitishippecahan=kitishippecahan[(parseFloat(kitishippecahan.length)-1)];
                          kitishippecahan=kodezpecahan.split(kitishippecahan); kitishippecahan=kitishippecahan.join("");
                          kodezpecahan=kodezpecahan.split(kitishippecahan); kodezpecahan=kodezpecahan.join("");    
                      }
//                        jQuery("#"+boxtujuan).html(jQuery("#"+boxtujuan).html()+"<br/>"+kodezpecahan+" "+kitishippecahan);
                      }
                      else
                      {
                          jQuery("#"+boxtujuan).html("Alamat tidak diketahui");
                      }
                  }
                  else
                  {
                  jQuery("#"+boxtujuan).html("Alamat tidak diketahui");
                  }
              },
              error: function(xhr, err){
                  jQuery("#"+boxtujuan).html("Alamat tidak diketahui");
              }
          });
}
function dapetinnihlokz() {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(tamp1ilinlokz);
setTimeout("dapetinnihlokz()", 1000);
  } else { 
alert("<?php echo $resident[4]; ?>");
return false;
  }

}
function tamp1ilinlokz(bonez) {
if (latz==bonez.coords.latitude)
{return false;}
latz=bonez.coords.latitude; 
longz=bonez.coords.longitude;
jQuery("#tempconsole2").load("<?php echo $lokasiweb; ?>?docommand=simpemetaanlokasikurir&dataindexer="+ latz + "**" + longz);
//magicinmybones(latz,longz);
//jQuery("#justmeusos").attr("src","<?php echo $lokasiweb; ?>testmaps.php?dimanatuh=" + bonez.coords.latitude + "||" + bonez.coords.longitude);
}

jQuery(document).ready(function(){
dapetinnihlokz();
// alert(MD5.generate("Example string")); untuk generate md5 di javascript
})
function detectusn4low(boxtobox="") {
var tampungzuser="";
if (boxtobox=="")
{return false;}

if (jQuery("#"+boxtobox).val()=="")
{return false;}
tampungzuser=getdetectforinvalidsymb3(jQuery("#"+boxtobox).val());
jQuery("#"+boxtobox).val(tampungzuser);
}
function detectusn4low2(boxtobox="") {
var tampungzuser="";
if (boxtobox=="")
{return false;}

if (jQuery("#"+boxtobox).val()=="")
{return false;}
tampungzuser=getdetectforinvalidsymb5(jQuery("#"+boxtobox).val());
jQuery("#"+boxtobox).val(tampungzuser);
}
function detectusn4lowz(boxtobox="") {
var tampungzuser="";
if (boxtobox=="")
{return false;}

if (jQuery("#"+boxtobox).val()=="")
{return false;}
tampungzuser=getdetectforinvalidsymb3(jQuery("#"+boxtobox).val());
jQuery("#"+boxtobox).val(tampungzuser);
reselectculture('spesialpack16','spesialpackloadendpos','loadendpos');
}
function detectusn4lowz2(boxtobox="") {
var tampungzuser="";
if (boxtobox=="")
{return false;}

if (jQuery("#"+boxtobox).val()=="")
{return false;}
tampungzuser=getdetectforinvalidsymb4(jQuery("#"+boxtobox).val());
jQuery("#"+boxtobox).val(tampungzuser);
reselectculture('spesialpack16','spesialpackloadendpos','loadendpos');
}
var getallforsbhow=""; var getallforsbhow1="";  var getallforsbhow2=""; var getallforsbhow3="";
function pindahannega(packx="") {
getallforsbhow=jQuery("#spesialpackcountry"+packx).val();
jQuery("#selectedcountri"+packx).attr("src","<?php echo $lokasiweb."box/fla1x1/"; ?>"+jexpimp(getallforsbhow,"**","","1x")+".svg");
getallforsbhow1=jexpimp(getallforsbhow,"**","","0x");
if (getallforsbhow1=="plus62") { jQuery(".theoldformforoutsideindo"+packx).hide();
jQuery(".pakdetailforindoonly"+packx+" * * ").attr("required","required"); jQuery(".pakdetailforindoonly"+packx+" select").attr("required","required");
jQuery(".pakdetailforindoonly"+packx).show();
if (packx=="vendor")
{ <?php for ($ivendor=13;$ivendor<=17;$ivendor++) { ?> jQuery("#mainvendorspesialpack<?php echo $ivendor; ?>").attr("readonly","readonly");  <?php }; ?>
}
} else {jQuery(".pakdetailforindoonly"+packx+" * * ").removeAttr("required");jQuery(".pakdetailforindoonly"+packx+" select").removeAttr("required"); jQuery(".pakdetailforindoonly"+packx).hide(); jQuery(".theoldformforoutsideindo"+packx).show();
if (packx=="vendor")
{ <?php for ($ivendor=13;$ivendor<=17;$ivendor++) { ?> jQuery("#mainvendorspesialpack<?php echo $ivendor; ?>").removeAttr("readonly");<?php }; ?>
}
 }
getallforsbhow1=jexpimp(getallforsbhow1,"lus","","1x");
//jQuery(".pakdetailforindoonly"+packx+" * * ").attr("style","opacity:0 !important;");
jQuery(".pakdetailforindoonly"+packx+" * * ").removeAttr("required");jQuery(".pakdetailforindoonly"+packx+" select").removeAttr("required");
}
function cekformartangka() {
if (isNaN(jQuery("#mainspesialpack9").val())) {
    jQuery("#mainspesialpack9").val("");
}
getallforsbhow=jQuery("#spesialpackcountry").val();
getallforsbhow1=jexpimp(getallforsbhow,"**","","0x");
getallforsbhow1=jexpimp(getallforsbhow1,"lus","","1x");
getallforsbhow2=jQuery("#mainspesialpack9").val(); getallforsbhow3 = getallforsbhow2.substring(0, 1);
if (getallforsbhow3==0) {
getallforsbhow3 = getallforsbhow2.substring(1,getallforsbhow2.length);
 jQuery("#mainspesialpack9").val(getallforsbhow3);
}
getallforsbhow2=jQuery("#mainspesialpack9").val(); getallforsbhow3 = getallforsbhow2.substring(0, getallforsbhow1.length);
if (getallforsbhow3==getallforsbhow1) {
getallforsbhow3 = getallforsbhow2.substring(getallforsbhow1.length,getallforsbhow2.length);
 jQuery("#mainspesialpack9").val(getallforsbhow3);   
}
getallforsbhow2=jexpimp(getallforsbhow,"**","","0x");
getallforsbhow3="+"+jexpimp(getallforsbhow2,"lus","","1x")+jQuery("#mainspesialpack9").val();
jQuery("#mainphonstosave").val(getallforsbhow3);
}

<?php
if (empty($gerdeweedysaghakey1))
{ ?>

function loadxvideos(boxtobox="") {
var tampungzuser="";
if (boxtobox=="")
{return false;}
if (boxtobox=="parentreloadedbecauseitslogin")
{
window.location.href='<?php echo $lokasiweb; ?>memberarea/?<?php echo (@$_REQUEST["launchfor"]==="mobile"?"launchfor=mobile&":""); ?>';
return false;    
}
if (jQuery("#"+boxtobox).val()=="")
{ alert("Masukkan username terlebih dahulu"); jQuery("#"+boxtobox).focus();
return false;}
tampungzuser=getdetectforinvalidsymb3(jQuery("#"+boxtobox).val());
jQuery("#boxforxvideos").attr("src","<?php echo $lokasiweb; ?>saghatracez.php?outofbox="+tampungzuser);
jQuery("#boxforxvideos").show();
jQuery("#focusforfacedet"+boxtobox).focus();
jQuery("#"+boxtobox).val(tampungzuser);
//jQuery("#imgfrontdesk").hide();
}

<?php }; ?>

<?php $agenrahasiasaghaitx=@explode("PiBrowser",$_SERVER['HTTP_USER_AGENT']);$agenrahasiasaghaitx2=@explode("wv",$_SERVER['HTTP_USER_AGENT']);
if ($runonbroco=="mobilep1")
{ ?>const Pi = window.Pi; <?php }; ?>
  

</script>

  <!-- Preloader -->
<div id="preloader">
<div id="status">&nbsp;</div> </div> <!-- WRAPPER -->
<div class="wrapper"> <!-- HEADER --> <header style="border-color:#108de6; background:<?php echo (@$gerdeweedysaghakey1===""?"transparent":"rgba(250, 250, 250, 0.2)"); ?> !important;" class="header sides header-simple">
<div style="">
<div class="hbottom right-pos">
<div class="container">
<div class="col-md-4 col-sm-3 logo not-sticky"> 
<?php 
$tagline="Jara mart Store";
//$tagline=substr($namapt,3);
 ?>
  <script>
function tb10_makeArray(n){
 this.length = n;
 return this.length;
}

tb10_messages = new tb10_makeArray(1);
tb10_messages[0] = "<?php echo $tagline; ?>";
tb10_rptType = 'infinite';
tb10_rptNbr = 5;
tb10_speed = 100;
tb10_delay = 1500;
var tb10_wiper
var tb10_space=" "
var tb10_currMsg=0;
var tb10_counter=1;
var tb10_index=0

function tb10_main()
{
jQuery("#slogantexters").html(tb10_messages[tb10_currMsg].substring(0,tb10_index));
tb10_index++
if(tb10_index==(tb10_messages[tb10_currMsg].length+4)){setTimeout('tb10_reset_clear()',tb10_delay);}
else{setTimeout('tb10_main()',tb10_speed)}
}
function tb10_reset_clear()
{
tb10_index=0
tb10_wiper=""
for(var a=0;a<tb10_messages[tb10_currMsg].length;a++){tb10_wiper+=tb10_space}
tb10_clearem()
}
function tb10_clearem()
{
jQuery("#slogantexters").html(tb10_wiper.substring(0,tb10_index) + "" + tb10_messages[tb10_currMsg].substring(tb10_index+2,tb10_messages[tb10_currMsg].length))
tb10_index++
if(tb10_index==(tb10_messages[tb10_currMsg].length+4)){
if (tb10_currMsg == tb10_messages.length-1){
if ((tb10_rptType == 'finite') && (tb10_counter==tb10_rptNbr)){
jQuery("#slogantexters").html("");
return; 
} 
tb10_counter++;
tb10_currMsg = 0;
}
else tb10_currMsg++;
tb10_index=0
tb10_main()
}
 else{setTimeout('tb10_clearem()',250)}
}
jQuery(document).ready(function(){
tb10_main();

})
/*var shortc = document.createElement("link");
shortc.rel = "SHORTCUT ICON";
shortc.href = "Componentnya/Keren.jpg";
document.getElementsByTagName("head")[0].appendChild(shortc); */
</script>
<style type="text/css">
  #slogantexters {color:#0000fe !important;-webkit-text-stroke-width: 2px; -webkit-text-stroke-color: #ffff00; text-shadow: 0 0 10px #fff;
  color: transparent;width: 70vw !important;position:absolute !important;text-align: left !important;margin: 18px 0 0 72px !important;letter-spacing: 1.4px !important;}
  @media (min-width:0px) and (max-width:767px){
#slogantexters {font-size: 5vw !important;font-weight:900 !important;}
}
@media (min-width:768px) {
    #slogantexters {font-size: 3vw !important;font-weight:900 !important;}
 }
#lamborghinielemento {background:rgba(250, 250, 250, 0.7);padding:8px;border-radius:10px;letter-spacing: 1.2px !important;}
    .customboxfordataz * {color:rgba(255, 255, 0, 1.0) !important;} .customboxfordataz td, .customboxfordataz input {color:#000 !important;}
</style>
<h1 id="slogantexters" class="elementor-heading-title elementor-size-default" style=""><?php echo $tagline; ?></h1>
  <a href="<?php echo $lokasiweb; ?>"><img style="height: 54px !important;width: auto !important;border-radius: 50% !important;box-shadow: 0 0 10px 1px #fff !important;margin-top: 7px !important;" src="<?php echo $lokasiweb; ?>box/logo_header.png" alt="<?php echo $judulweb; ?>"></a> </div>
<div class="col-md-4 contact-info"> <a href="<?php echo $walink; ?>" target="_blank"><span class="phone">WA: <?php echo $notel; ?> </span></a> <a class="a-email" href="mailto:<?php echo $alamatemail; ?>"><?php echo $alamatemail; ?></a> </div>
<style>
.icon-bar {background:#fff !important;}
</style>
<script type="text/javascript">
  function changeburger() {
    if (jQuery(".custody").css("display")=="none")
      { jQuery("#tombolizasin").attr("style","color:#fff;font-size: 22px;");
        jQuery("#tombolizasin").removeClass("fa-language");
        jQuery("#tombolizasin").addClass("fa-chevron-up");
       }
    else
      { jQuery("#tombolizasin").attr("style","color:#fff;font-size: 36px;");
        jQuery("#tombolizasin").removeClass("fa-chevron-up");
        jQuery("#tombolizasin").addClass("fa-language");
      }
  }
</script>
<div class="col-md-8 col-sm-10 mainmenu" onclick="changeburger();"> <button type="button" style="z-index:1;" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-collapse"> <span id="tombolizasin" style="color:#fff;font-size: 36px;" class="fa fa-language"></span> </button>
<style>
.navbar-nav li a {color:#fff !important;}
.navbar-nav li a:hover, .menuonactcure {color:#F8EF09 !important;} .menuonactcurex {color:#0790F1 !important;}
.whiledesk {font-size: 25px !important;margin-top:23px !important;}
  
@media (min-width:0px) and (max-width:767px){
.custody .caret {display: none !important;}

.whiledesk {display: none !important;} .whilehp {display: block;}
}
@media (min-width:768px) {
    .custody { right:0 !important;position:absolute !important; }
    .custody .dropdown-menu {    margin-top:-30px !important;}
.whiledesk {display: block !important;}  .whilehp {display: none;}
 }

</style>
<div class="collapse custody navbar-collapse" id="navbar-collapse"> <nav> <ul class="nav navbar-nav text-center">
<script>
function kuranglangsing(siapa="en") {

  jQuery("#siapakuranglangsing").load("<?php echo $lokasiweb; ?>?docommand=bahasapanih&langsungpaham="+siapa);
window.location.href='<?php echo $lokasiweb; ?><?php echo ($sekarangdimana==="beranda"?"":$sekarangdimana."/"); ?><?php echo (@$_REQUEST["launchfor"]==="mobile"?"?launchfor=mobile&":""); ?>';
}
</script>
<div id="siapakuranglangsing" style="display:none;"></div>
<?php 
$pathzp = "nihongo/";
if (is_dir($pathzp))
{ $isi_dirzp = @opendir($pathzp);
if (!($isi_dirzp))
{die("Ada Bagian Folder Sistem yang tidak ada, harap hati-hati");}
$loopscans=$loopnumber=0;
while ($filezp = readdir($isi_dirzp)) {
$scanallfile = scandir($pathzp);
$filezpx=$scanallfile[$loopnumber];
$gettodelete=substr($filezpx, 0, 2);
$loopnumber=$loopnumber+1;
if (($filezpx=="index.php")||($filezpx=="..")||($filezpx==".")||($filezpx==".DS_Store")||($gettodelete=="._"))
{continue;};

if (is_dir($pathzp.$filezpx))
{
$namafiledatabasedefaultx="nihongo/".$filezpx."/detailnya.txt";
if (file_exists($namafiledatabasedefaultx)) // lakukan fungsi upload database
{ $datafilex = fopen($namafiledatabasedefaultx,"r+"); 
$bacafilenyax = fread($datafilex, filesize($namafiledatabasedefaultx));

?> 
<li><a href="#" onclick="kuranglangsing('<?php echo $filezpx; ?>');"><img src="<?php echo $lokasiweb."nihongo/".$filezpx."/susubendera.png"; ?>" style="width:auto !important;height:26px !important;" class='whiledesk'><span class="whilehp"><?php echo $bacafilenyax; ?></span></a></a> </li>

<?php 


}
}

}
closedir($isi_dirzp);
 }
?>

 </ul> </nav> </div> </div> </div> </div>

<style>
.sidemenubuts {right:0;padding:5px 6px 5px 9px;font-size: 117% !important;position: absolute !important;color:#fff !important;
text-decoration:none;-webkit-transition:all .5s ease-in-out ;-moz-transition:all .5s ease-in-out ;cursor:pointer;z-index: 1;
}
.sidemenubuts .mainicon,.sidemenubuts .mainicon2 {font-size: 135% !important;}
.sidemenubuts .mainicon2 {font-size: 135% !important;float:right;margin:-28px;display: none;}
.sidemenubuts .avengersquad {display: none;font-weight: bold !important;}
.sidemenubuts .avengersquad div {padding:7px 7px 7px 3px !important;}
.sidemenubuts .avengersquad * {color:#fff !important;}
.sidemenubuts .avengersquad *:hover,.sidemenubuts .menuonactcurex {color:#ffff00 !important;}
</style>
<script>
  var sidemenubutspos="xxx";
  function onsidemenusopen() {
      jQuery(".sidemenubuts").attr("style","background:rgba(1, 159, 255, 0.8) url('<?php echo $lokasiweb; ?>tthewall.png') repeat !important;padding:30px 34px 5px 9px;height:88vh;border-left: 2px solid rgba(123, 123, 123, 0.7);overflow-x:hidden !important;overflow-y:auto !important;");
      jQuery(".avengersquad").show();
      jQuery(".mainicon2").show("slow");
      jQuery(".mainicon").hide();
  }

  function onsidemenusclose() {
          jQuery(".avengersquad").hide();
      jQuery(".sidemenubuts").removeAttr("style");
      jQuery(".mainicon").show("slow");
      jQuery(".mainicon2").hide();
  }
</script>



</div>

</div>
  </header> <!-- /.header -->
 <style type="text/css">
.kelaskeranjang {
width:27px !important;height: 27px !important;position:fixed !important;z-index:999 !important;right:0;margin:15% 7px !important;cursor: pointer;
}
 </style>
 <script type="text/javascript">
var buatsusunan="";
var buatsusunan2="";
var buatsusunanlama="";
var xlop=0; var kuranginstoks=0; var jumlahbaru=0; var jumlaholddetect=0;  var detectedindex=0;

function matreload() {
  jQuery("#keranjangzforpro").html("now loading...");
    jQuery("#keranjangzforpro").load('<?php echo $lokasiweb; ?>?docommand=reloadmybasketcase');
}

jQuery(document).ready(function(){
matreload();
})
function rearranges(newworld="") {
if ((newworld!="")&&(buatsusunanlama!=""))
{
buatsusunan="";
buatsusunan2=buatsusunanlama.split("|*-*|");
for(xlop=0;xlop<=buatsusunan2.length;xlop++)
{
  if ((buatsusunan2[xlop]==undefined)||(buatsusunan2[xlop]==""))
    {continue;}
  if (buatsusunan2[xlop]!=newworld)
  {buatsusunan=buatsusunan+"|*-*|"+buatsusunan2[xlop];}
}

if ((buatsusunan.substring(0,5)=="|*-*|")||(buatsusunan=="|*-*|"))
{buatsusunan=buatsusunan.substring(5);}
}
}

function hapusinfromlistx(newworld="") {
rearranges(newworld);
if (buatsusunan=="")
{buatsusunan="kosong";}
jQuery("#keranjangzforpro").load('<?php echo $lokasiweb; ?>?docommand=dostorekeranjang&isian='+buatsusunan);
}
function doqty(newworld="",newworld2="") {
if ((newworld!="")&&(newworld2!="")&&(buatsusunanlama!=""))
{
rearranges(newworld2);
jumlahbaru=parseFloat(jexpimp(newworld2,"**","","1x"));

if (newworld=="down")
{
if (jumlahbaru<=1)
{ jumlahbaru=1;}
else
{ jumlahbaru=jumlahbaru-1;}
}
else
{jumlahbaru=jumlahbaru+1;}
buatsusunan=buatsusunan+"|*-*|"+jexpimp(newworld2,"**","","0x")+"**"+jumlahbaru+"**"+jexpimp(newworld2,"**","","2x");
}
jQuery("#keranjangzforpro").load('<?php echo $lokasiweb; ?>?docommand=dostorekeranjang&isian='+buatsusunan);

}

function doaddtocart(newworld="",newworld2=0,newworld3=0) {
if ((newworld!="")&&(newworld2>0)&&(newworld3>0))
{buatsusunan=buatsusunanlama+"|*-*|"+newworld+"**"+newworld2+"**"+newworld3;
}
jQuery("#keranjangzforpro").load('<?php echo $lokasiweb; ?>?docommand=dostorekeranjang&isian='+buatsusunan);

}

   function closeopenbigbox() {
    if (jQuery(".bigboxes").css("display")=="none")
      { 

        jQuery(".bigboxes").show("slow");}
    else
      {jQuery(".bigboxes").hide("slow");
      }

   }

 </script>

<style>
.bigboxes {width: 100% !important;background:rgba(7, 144, 241, 0.8) !important;min-height: 108vh;margin:0px;padding:36px 0 0 0 !important;overflow-x:hidden !important;overflow-y:auto !important;position: fixed;display:none;z-index: 999;}
.bigboxes .onbox {width: 91% !important;min-height: 27px;padding:0 8px 5px 8px;margin: 0 0 0 4vw !important;position: absolute !important;}
#keranjangzforpro { width: 91% !important;padding:3px 7px;min-height: 10px;margin:10px auto;background:rgba(255,255,255,0.85);box-shadow: 0 0 10px 1px rgba(254,182,74,0.8); }
#keranjangzforpro .isi {padding: 4px 5px 4px 2px;border-bottom:1px dashed #000;min-height: 43px; }
#keranjangzforpro .isi:last-child {border-bottom: 0;} #keranjangzforpro .isi img.small {margin-right:6px;height: 36px;width: auto;float:left;}
#keranjangzforpro .isi img.small2 {margin:5px 0px 0 0;height: 16px;width: auto;float:right;cursor: pointer;}
#keranjangzforpro .isi span.small {float:right;margin-right: 6px;margin-left: 9px;font-size:80% !important; }
#keranjangzforpro .isi span.small3 {margin: 6px;font-size:70% !important; }
.cartsbuttons {border-radius:49% !important;position: fixed !important;right: 0;padding:1px 6px !important;cursor: pointer !important;font-size: 90% !important;}
</style>
<div class="bigboxes">
<div class="cartsbuttons" style="padding-top:2px !important;margin: 3px 65px 5px 5px !important;" >
  <a href="#" id="cartpayall"><img style="height: 29px !important; width: auto !important;" src='<?php echo $lokasiweb; ?>pi-coin.png'/></a></div>
<div class="caleveact cartsbuttons" style="margin: 5px 38px 5px 5px !important;" onclick="matreload();"><i class="fas fa-circle-notch"></i></div>
<div class="calactdanger cartsbuttons" style="margin: 5px !important;" onclick="closeopenbigbox();"><i class="fas fa-power-off"></i></div>
<h2 style="width:100%;text-align: center;padding-top: 13px !important;"><?php echo $muateigo1[3]; ?></h2><br/>
<div id="keranjangzforpro">
</div>
</div>


<?php
if ((file_exists("dasirrul/".$sekarangdimana.".php"))&&($sekarangdimana!="index"))
{require ("dasirrul/".$sekarangdimana.".php");}
else
{echo "<div style=\"padding:4% 8%;width:92%;color:#ffff00\"><h2 style='color:#ffff00 !important;'>".$muateigo1[(count($muateigo1)-2)]." ".$namasekolah."</h2>".$muateigo1[(count($muateigo1)-1)]."</div>";}
?>
<style type="text/css">
footer {text-align: center !important;padding:8px 0px !important;}
footer * {color:#fff !important;} footer *:hover {color:#0f8ee8 !important;} footer img {width: 25px !important;height: 25px !important;margin-right: 6px !important;cursor: pointer !important;}
</style>

<br/><br/><br/><br/><br/>
<footer style="background:rgba(159, 159, 159, 0.7)  repeat !important;z-index:1;bottom: 0 !important;position:fixed !important;width: 100% !important;" class="footer"> <!-- CONTAINER -->
<a href="<?php echo $lokasiweb; ?>" ><img src="<?php echo $lokasiweb; ?>box/favicon.png" style="width:30px !important;height: 30px !important ;" /></a>
<img class="iconkhususpibro" src="<?php echo $lokasiweb; ?>/scannerbutton.png" style="width:91%;height: auto;" onclick="menuopencost('scannner');" />
<?php
if (@$gerdeweedysaghakey1!="")
{ if (@$sekarangdimana=="beranda")
{?><img class="iconkhususpibro" src="<?php echo $lokasiweb; ?>Notebook.ICO" style="width:100%;height: auto;display: none !important;" onclick="menuopencost('onboardlistshop');" />
<?php
if (@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$gerdeweedysaghakey1,"level_akun")=="kasir")
{ if ($runonmobile=="desk")
    { $parttok=@lihatisikolomtertentu("","","","kodekeagenan","select * from addforusa where liszkasnerr like '%".$gerdeweedysaghakey1."%' "); 
    $parttok2=@lihatisikolomtertentu("","","","dataidutama_pioneer","select * from addforusa where liszkasnerr like '%".$gerdeweedysaghakey1."%' ");
    if ($parttok!="")
    { ?>
    <a href="<?php echo $lokasiweb; ?>kasinomode.php?bukakas=<?php echo $parttok2; ?>||<?php echo $parttok; ?>" ><img src="<?php echo $lokasiweb; ?>box/pi-coin.png" style="width:97%;height: auto;margin: 4px 0 3px 3px;" title="buka mode kasir"/></a>
    <a href="<?php echo $lokasiweb; ?>upsidedown.php?openmarket=<?php echo $parttok2; ?>||<?php echo $parttok; ?>" ><img src="<?php echo $lokasiweb; ?>box/smd_logo.png" style="width:98%;height: auto;margin: 4px 0 3px 3px;" title="buka kelola barang-barang di outlet"/></a>

    <?php }
}
}
else
{
if ((@$gerdeweedysaghakey1==mengacakstring("2024foreverptjrb",5))||(@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$gerdeweedysaghakey1,"level_akun")=="admin")||(@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$gerdeweedysaghakey1,"level_akun")=="outlet")||(@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$gerdeweedysaghakey1,"level_akun")=="kasir"))
{
 ?><img src="<?php echo $lokasiweb; ?>Notebook.ICO" style="width:98%;height: auto;" onclick="menuopencost('onboardprodigy');" />
 
<?php }; 
}
};
if ((@$gerdeweedysaghakey1==mengacakstring("2024foreverptjrb",5))||(@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$gerdeweedysaghakey1,"level_akun")=="admin")||(@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$gerdeweedysaghakey1,"level_akun")=="vendor")) {
?> <a href="<?php echo $lokasiweb; ?>radioactive/?directslinks=dapur"><img class="iconkhususpibro" src="<?php echo $lokasiweb; ?>Myedit.ICO" style="width:100%;height: auto;" onclick="menuopencost('onboardlistshop');" /></a> <?php
}
 ?>
<img src="<?php echo $lokasiweb; ?>logoAI.png" style="width:98%;height: auto;margin: 4px 0 3px 3px;display: none !important;" onclick="menuopencost('onboardmarket');" title="Buka outlet"/>
<a href="<?php echo $lokasiweb; ?>tokoonline/"><img class="iconkhususpibro" src="<?php echo $lokasiweb; ?>box/keranjangbelanjaanbg.png" style="width:100%;height: auto;" /></a>
 <a href="<?php echo $lokasiweb; ?>savinghistory/"><img style="height: 30px;width: auto ;border:3px solid #0a0602;border-radius: 50% !important;box-shadow: 0 0 1px 1px #fff777;" src="<?php echo $lokasiweb; ?>box/savinghistory.png" alt="<?php echo $judulweb; ?>"></a>

 <?php if ((@$gerdeweedysaghakey1==mengacakstring("2024foreverptjrb",5))||(@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$gerdeweedysaghakey1,"level_akun")=="admin")) { if (@$gerdeweedysaghakey1==mengacakstring("2024foreverptjrb",5)) { ?><a href="<?php echo $lokasiweb; ?>setan/" ><img src="<?php echo $lokasiweb; ?>/Gear.ico" style="width:auto;height: 30px;" /></a> <?php }; ?>
<?php };  ?>
 <a href="<?php echo $lokasiweb; ?>?metode=logoutmarketplaces" ><img src="<?php echo $lokasiweb; ?>/logout-button.png" style="width:92%;height: auto;" /></a>
<?php 
}
else
{ 
 ?><img src="<?php echo $lokasiweb; ?>/login-button.png" style="width:92%;height: auto;margin: 4px 0 4px 4px;" onclick="menuopencost('loginboxer');" />

<img src="<?php echo $lokasiweb; ?>/regis-button.png" style="display:none !important;width:92%;height: auto;margin: 4px 0 4px 4px;" onclick="menuopencost('dafboxer');" />

<?php } ?>


 <!-- /.container --> </footer>

<!-- /.footer --> <a href="#" class="scrolltop"> <i class="custom-icon custom-icon-scrolltop"></i> </a> 
 <script type="text/javascript" src="<?php echo $lokasiweb; ?>plugins/template-script.js.download"></script>

</div>

</body> </html>