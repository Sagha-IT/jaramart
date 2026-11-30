
<?php
ini_set('memory_limit', -1);
ini_set("max_execution_time", 0); // unlimited
$agenrahasiasaghaitxiphone=@explode("iPhone",$_SERVER['HTTP_USER_AGENT']);$agenrahasiasaghaitx2iphone=@explode("Safari/",$_SERVER['HTTP_USER_AGENT']);

//ceksikurus();
?>
<?php if ((@$gerdeweedysaghakey1!=mengacakstring("2024foreverptjrb",5))&&(@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$gerdeweedysaghakey1,"level_akun")!="admin")) 
{ ?> <script>
jQuery(document).ready(function() {
window.location.href='<?php echo $lokasiweb; ?>?<?php echo (@$_REQUEST["launchfor"]==="mobile"?"launchfor=mobile&":""); ?>';
})
</script>
   <?php };  ?>

 <div style="background-image:url('<?php echo $lokasiweb; ?>tumblr_6ec17f580fa436a54dbee82dde7d8a2e_07f78d98_500.gif'); no-repeat;background-size:100% 100% !important;width:100%;justify-content:center !important;min-height: 300px !important;">
<div style="background:rgba(0, 0, 171, 0.2);width:100%;justify-content:center !important;min-height: 300px !important;">
<div style="width:95%;min-height:300px;margin: 0 auto !important;padding: 9px 0;">
  <?php
if ((@$gerdeweedysaghakey1!="")&&(@$gerdeweedysaghakey1!=mengacakstring("2024foreverptjrb",5)))
{
$muatgambar=@cekfotosnya(@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",$gerdeweedysaghakey1,"dataidutama_pioneer"),"profil");
$loadnamanya=@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$gerdeweedysaghakey1,"nama_lengkap_pioneer");
$ceklvlakuns=@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$gerdeweedysaghakey1,"level_akun");
?>
<style type="text/css">
  .slogantexters {color:transparent !important;-webkit-text-stroke-width: 2px; -webkit-text-stroke-color: #ffff00; 
  color: transparent;width: 100% !important;text-align: left !important;padding-top:7px;letter-spacing: 1.4px !important;}
  @media (min-width:0px) and (max-width:767px){
.slogantexters {font-size: 6vw !important;font-weight:900 !important;}
}
@media (min-width:768px) {
    .slogantexters {font-size: 4vw !important;font-weight:900 !important;}
 }

</style>
<div class="blocklist" style="background:transparent !important;">
<img src="<?php echo $muatgambar."?anticache=".strtotime($waktusebenernyawib); ?>" style="width: 100% !important;height: auto !important;max-height: 279px !important;opacity: 0.9 !important;"/>
</div>
<div class="blocklistbig" style="background:transparent !important;height: auto !important;min-height:60px !important;box-shadow: none !important;border: 0 !important;"><h1 class="slogantexters" class="elementor-heading-title elementor-size-default">
  <?php echo $loadnamanya; ?><br/>
<div style="margin:3px 0;"><span style="font-size:60% !important;"><?php echo ($gerlang==="en"?"from: ":"dari: ").@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$gerdeweedysaghakey1,"alamat_provinsi_domisili"); ?></span></div>
<div style="margin:3px 0;"><span style="font-size:60% !important;"><?php echo ($gerlang==="en"?"Savings transaction: ":"Transaksi tabungan: ");
$getalltotdatas="select count(`savangryid`) as totale, sum(curentvalz) as totapi FROM `mytabsoczacc` where ".(@$versez==="mainz"?"usewallmainfor":"usewallfor")."!='-' and kornerkick='".@$gerdeweedysaghakey1."' order by angrytime desc ;";
$datz1=0; $datz2=@intval(@lihatisikolomtertentu("","","","totapi",$getalltotdatas));
  $datz2=$datz2-$datz1; if ($datz2<0) {$datz2=0;}
$getallreadywd="select count(`savangryid`) as totale, sum(curentvalz) as totapi FROM `mytabsocdiwitd` where ".(@$versez==="mainz"?"usewallmainfor":"usewallfor")."!='-' and kornerkick='".@$gerdeweedysaghakey1."' and terajanaterajana like '%approved%'  order by angrytime desc ;";
$datz3=@intval(@lihatisikolomtertentu("","","","totapi",$getallreadywd)); $datz4=$datz2-$datz3;
if ($datz4<0) 
  {$datz4=0;}
 echo @$datz2; ?> Pi</span> </div>

<div style="margin:3px 0;"><span style="font-size:60% !important;"><?php echo ($gerlang==="en"?"Balance has been withdrawn: ":"Saldo telah ditarik: ").$datz3;  ?>  Pi</span></div>
<div style="margin:3px 0;"><span style="font-size:60% !important;"><?php echo ($gerlang==="en"?"Current Balance: ":"Saldo saat ini: ").$datz4." Pi - ".(@$versez==="mainz"?"Mainnet":"Testnet"); ?>  </span></div>




</h1>
</div>

<?php
}
else
{ ?> 
  <?php 
$tagline=($gerlang==="en"?"Community savings for people needs":"Tabungan komunitas untuk kebutuhan masyarakat");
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
  #slogantexters {color:transparent !important;-webkit-text-stroke-width: 2px; -webkit-text-stroke-color: #ffff00; 
  color: transparent;width: 100% !important;text-align: center !important;padding-top: 116px !important;letter-spacing: 1.4px !important;}
  @media (min-width:0px) and (max-width:767px){
#slogantexters {font-size: 5vw !important;font-weight:900 !important;}
}
@media (min-width:768px) {
    #slogantexters {font-size: 3vw !important;font-weight:900 !important;}
 }

</style>
<h1 id="slogantexters" class="elementor-heading-title elementor-size-default"><?php echo $tagline; ?></h1>
<?php }; ?>
</div>   
 </div>   
 </div>

<style type="text/css">
    .lingkarankecil2 {
      background: #9D359B; 
      border-radius:80% !important;
      padding:1px 7px !important;
      border:1px solid #fff !important;
      width: auto !important;
      text-align: center !important;
      height:auto !important;cursor: pointer;
      display: inline-flex !important;color:#fff;
    }
    .lingkarankecil2:hover, .lingkarankecil2act {
      border:1px solid #F8AD42;color:#F8AD42;
      width: auto !important;
    }
  </style>
<script>
var globalusernamesz="";

function menuopencost(datato="onboardlistdonation")
{
 jQuery(".tohidesbox").hide();
 jQuery("#todoopen"+datato).show();   
 if (datato=="scannner")
 {
    jQuery(".sidelogos").hide();
    jQuery("#scanboxs").load("<?php echo $lokasiweb; ?>botscn.php");
 }
 else
 {
    jQuery("#subbox"+datato).load("<?php echo $lokasiweb; ?>"+datato+".php?opfromkey=<?php echo @$gerdeweedysaghakey1; ?>&thnan=<?php echo date("Y"); ?>&blnan=<?php echo date("m"); ?>");
    jQuery(".sidelogos").show();

 }
}    

</script>


<!-- CONTENT --> <div class="content"> 
<div class="container">
<div class="row">

<div style="display:none;" class="tohidesbox" id="todoopenscannner">
<div id="scanboxs">
</div>
</div>

<?php if (@$gerdeweedysaghakey1=="")
{ ?>
<div class="col-sm-10 col-sm-offset-1">

 <div  class="tohidesbox" id="todoopenloginboxer">
<h2 class="elementor-heading-title elementor-size-default" style="text-align: center;"><?php echo $muateigo1[29]; ?></h2>
<br/><br/>

<?php
$agenrahasiasaghaitx=@explode("PiBrowser",$_SERVER['HTTP_USER_AGENT']);$agenrahasiasaghaitx2=@explode("wv",$_SERVER['HTTP_USER_AGENT']);
if ($runonbroco=="mobilep1")
{ ?>
<script>
//const Pix2 = window.Pi;
jQuery(document).ready(function() {
//        Pix2.init({version:"2.0"});
        var xhr = new XMLHttpRequest();
        var t = ["username", "payments", "wallet_address"];

(async () => {
        try{
            await Pix2.init({ version: "2.0", sandbox: false });
        function onIncompletePaymentFound(payment)
        {
            console.log(payment);
        };

        Pix2.authenticate(t, onIncompletePaymentFound).then(function(auth){
         globalusernamesz=auth.user.username;
        jQuery(".usernmboxfromloginboxs").val(auth.user.username);         
          jQuery.get('<?php echo $lokasiweb; ?>?docommand=dorecheckusername&angkarupiah='+globalusernamesz, function(data){
          
          if (data=="")
          {
             globalusernamesztukformdaftar=""; 
             jQuery(".usernmboxfromloginboxs").val("");  
           }
          else
          {globalusernamesztukformdaftar=globalusernamesz;            
           globalusernamesz="";}
          })

        }).catch(function(error)
        { globalusernamesz="";
            alert(error);
            console.error(error);
        });
}catch(e){
        }
        (async () => {
                const nativeFeaturesList = await Pi.nativeFeaturesList();
                const adNetworkSupported = nativeFeaturesList.includes("ad_network");
                
                if(!adNetworkSupported)
                    alert("Update Pi Browser version, please!.");
          // store adNetworkSupported for later use
        })();
//        auth();
})();
})
</script>
<?php }; ?>


<script>
function lakukanloginfromlogin() { 

 jQuery.post('<?php echo $lokasiweb; ?>?docommand=loginbroformymark&formname=inputandatafromlogin',jQuery("#formdaftarinfromlogin").serialize(), function(data){
 if (data=="")
 {alert("Akun Tidak ditemukan, Silahkan Ulangi");return false;} 
 alert(data);
 window.location.href='<?php echo $lokasiweb; ?>';
 return false;
        });
return false;
}


</script>
<form class="dt-contact-form dt-form privacy-form" method="post" enctype='multipart/form-data' id="formdaftarinfromlogin" onsubmit="lakukanloginfromlogin(); return false;">
<div class="form-fields">
<label ><?php echo @ucwords(@expimpd($muateigoform[2],"_"," ")); ?> *</label><br/>
<input type="text" class="deweedycustom validate[required]" id="usernmboxfromloginboxs" placeholder="<?php echo @ucwords(@expimpd($muateigoform[2],"_"," ")); ?>" value="" name="inputandatafromlogin[]" required> <br/>
<label ><?php echo $muateigo1[30]; ?> *</label><br/><input type="password" class="deweedycustom validate[required]" placeholder="<?php echo $muateigo1[30]; ?>" name="inputandatafromlogin[]" value="" required> <br/>

<input type="submit" class="dt-btn dt-btn-m caleveact" value="Login" style="width:auto;margin-top:5px !important;"/> <input type="reset" class="dt-btn dt-btn-m caleve" value="<?php echo $muateigo1[(count($muateigo1)-20)]; ?>" style="width:auto;margin-top:5px !important;"/>  <input type="button" class="dt-btn dt-btn-m calactdanger" value="<?php echo $muateigo1[31]; ?>" onclick="loadxvideos('usernmboxfromloginboxs');" style="width:auto;margin-top:5px !important;display: none !important;"/>
<iframe id="boxforxvideos" style="width:100% !important;height: 350px;overflow: hidden !important;display: none !important;margin-top:5px;" scrolling="no" frameborder="0"></iframe>
<input type="text" id="focusforfacedetusernmboxfromloginboxs" style="width:0;height: 0;opacity: 0;position: absolute;z-index: -1;" />
</div>
</form>

</div>

<div style="display: none !important;" class="tohidesbox" id="todoopendafboxer">
<style type="text/css">
.subsubcatz,.subsubcatz * {list-style: none !important;width: 100% !important;}
</style>
    <script type="text/javascript">
        jQuery(document).ready(function() {
jQuery('.subsubcatz').chosen();
jQuery(".chzn-single").css("height","34px");
})
                 <?php $formfrom="datadaftarfile"; ?>
        var donextboxdari<?php echo $formfrom; ?> = "";
        function lakukandaftar() { 
recekusernames('formusernamefordaftar');
if (donextboxdari<?php echo $formfrom; ?>!="validgambarnya") {
if (donextboxdari<?php echo $formfrom; ?>=="tidakvalid") {
var konfirmasifotoz=confirm("<?php echo $muateigo1[39]; ?>.\n\n<?php echo $muateigo1[40]; ?> \n\n");
if (konfirmasifotoz)
  { jQuery("#forfocusuploadulang<?php echo $formfrom; ?>").focus();
    return false;
  }
  else
    {alert("<?php echo $muateigo1[41]; ?>.\n\n ");}
}
else if (donextboxdari<?php echo $formfrom; ?>=="kurangvalid") {
var konfirmasifotoz=confirm("<?php echo $muateigo1[39]; ?>.\n\n<?php echo $muateigo1[40]; ?> \n\n");
if (konfirmasifotoz)
  { jQuery("#forfocusuploadulang<?php echo $formfrom; ?>").focus();
    return false;
  }
  else
    {alert("<?php echo $muateigo1[41]; ?> ");}
}
}

jQuery('form input[type="submit"]').hide();
jQuery('form input[type="reset"]').hide();
jQuery('form input[type="button"]').hide();

var formData = new FormData(jQuery("#formdaftarindaftar")[0]);
    formData.append("upload_file", true);
jQuery.ajax({
            url: "<?php echo $lokasiweb; ?>?docommand=doregnewone&formname=inputandatadaftar&metoz=formdaftar",
            type: 'POST',
            async: true,
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            enctype: 'multipart/form-data',
            success: function(hasilnya){
            alert(hasilnya);
            window.location.href='<?php echo $lokasiweb."donasi/".(@$_REQUEST["launchfor"]==="mobile"?"?launchfor=mobile":""); ?>';
            return false;
            },
        });

return false;
}
var loadfromculture="";
function reselectculture(formculture="",toculture="",culturemethode="") {
if ((formculture=="")||(toculture=="")||(culturemethode==""))
    {return false;}
//alert(jQuery("#"+formculture).val());
loadfromculture=jQuery("#"+formculture).find("option:selected").text().substring(1);
jQuery("#main"+formculture).val(loadfromculture);
loadfromculture=jQuery("#"+formculture).val();
if (culturemethode=="loadendpos")
{
if (jQuery("#mainspesialpack10").val()=="")
{ jQuery("#mainspesialpack10").focus();return false;}
if (isNaN(jQuery("#mainspesialpack11").val()))
{ jQuery("#mainspesialpack11").val("00");return false;}
if (isNaN(jQuery("#mainspesialpack12").val()))
{ jQuery("#mainspesialpack12").val("00");return false;}
if (jQuery("#mainspesialpack16").val()=="")
{ return false;}
loadfromculture=loadfromculture+"**"+jexpimp(jQuery("#mainspesialpack10").val()," ","%20")+"**"+jexpimp(jQuery("#mainspesialpack11").val()," ","%20")+"**"+jexpimp(jQuery("#mainspesialpack12").val()," ","%20");
}
jQuery("#loadbox"+toculture).load("<?php echo $lokasiweb; ?>?docommand=loadculture&culturemethode="+culturemethode+"&formculture="+loadfromculture);
jQuery("#divboxforpack"+toculture).show("slow");
}

jQuery(document).ready(function(){
  jQuery(".usernameboxesdaftar").keyup(function(event){
    let nilai = jQuery(this).val();
  if (nilai!="")
  {
jQuery.get('<?php echo $lokasiweb; ?>?docommand=dorecheckusername&angkarupiah='+nilai, function(data){
          
          if (data!="")
          {
             alert("Username telah terdaftar");
             jQuery(".usernameboxesdaftar").val("");
           }
})
  }
    if(nilai.length > 123) {
      alert("Invalid username");
    }
  });
});

    </script>
<form style="padding: 8px 12px !important;" class="dt-contact-form dt-form privacy-form" method="post" enctype='multipart/form-data' id="formdaftarindaftar" onsubmit="lakukandaftar(); return false;">
<div class="form-fields">
<?php
$tabletarget="data_pioneerweb"; $loadfromiddata="";
?>
<div id="boxofasalnya" >
<?php

$iloopform=0; $formsource=@explode("||",@$source1); $sourceukuran=@explode("||",@$sourceukuran1); $setformdisp="";
$iloopformend=@intval(@count($formsource))-2;
if ($formsource!="")
{ for ($iloopform=0;$iloopform<$iloopformend;$iloopform++)
{
if (($iloopform==0)||($iloopform==1))
{$setformdisp=(@lihatisikolomtertentu($tabletarget,"dataidutama_pioneer",$loadfromiddata,"level_akun")==="admin"?"":'style="display: none;" readonly');}
else
{$setformdisp=' required dochangeattr="form" ';

if (($iloopform>7)&&($iloopform<19))
{$setformdisp=' required dochangeattr="form" forformaddress="form'.$iloopform.'" ';}

}
?>
<div <?php if (($iloopform>=13)&&($iloopform<=17))
    { echo " style='display:none !important;' class='theoldformforoutsideindo' ";
    } echo $setformdisp; ?>>
<label ><?php echo (@$formsource[$iloopform]==="id_wallet"?@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")):(((@count(@explode("rt",@$formsource[$iloopform]))>1)||(@count(@explode("rw",@$formsource[$iloopform]))>1))?@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")):@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")))); ?> *</label><br/>

<?php
if ($iloopform==8)
{    ?>

    <input autocomplete="off" type="email" <?php echo $setformdisp; ?> class="deweedycustom <?php echo $formsource[$iloopform]."boxesdaftar"; ?> validate[required]" placeholder="<?php echo (@$formsource[$iloopform]==="id_wallet"?@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")):(((@count(@explode("rt",@$formsource[$iloopform]))>1)||(@count(@explode("rw",@$formsource[$iloopform]))>1))?@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")):@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")))); ?> " name="inputandatadaftar[]" value="<?php echo @lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,$formsource[$iloopform]); ?>" >
    <?php
}
else if ($iloopform==5)
{    ?>
<select autocomplete="off" style="height: 40px !important;" class="deweedycustom <?php echo $formsource[$iloopform]."boxesdaftar"; ?> validate[required]" name="inputandatadaftar[]">
        <option value="pria" ><?php echo ucwords($muateigo1[65]); ?></option>
    <option value="wanita" <?php echo @(@lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,$formsource[$iloopform])==="wanita"?"selected":""); ?>><?php echo ucwords($muateigo1[66]); ?></option>
</select>
    <?php
}
else if ($iloopform==0)
{    ?>
<input autocomplete="off" type="text" <?php echo $setformdisp; ?> class="deweedycustom <?php echo $formsource[$iloopform]."boxesdaftar"; ?> validate[required]" placeholder="" name="inputandatadaftar[]" value="<?php echo (@lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,"dataidutama_pioneer")===""?"-":@lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,"dataidutama_pioneer")); ?>" >
    <?php
}
else if ($iloopform==3)
{    ?>
    <input autocomplete="off" type="password" <?php echo $setformdisp; ?> class="deweedycustom <?php echo $formsource[$iloopform]."boxesdaftar"; ?> validate[required]" placeholder="<?php echo (@$formsource[$iloopform]==="id_wallet"?@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")):(((@count(@explode("rt",@$formsource[$iloopform]))>1)||(@count(@explode("rw",@$formsource[$iloopform]))>1))?@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")):@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")))); ?> " name="inputandatadaftar[]" value="<?php echo @lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,$formsource[$iloopform]); ?>" >
    <?php
}
else if ($iloopform==1)
{   if (@lihatisikolomtertentu($tabletarget,"dataidutama_pioneer",$loadfromiddata,"level_akun")=="admin") { ?>
<div>
<label ><?php echo @ucwords(@expimpd($muateigoform[$iloopform],"_"," "));?> *</label><br/>
<select autocomplete="off" class="deweedycustom <?php echo $formsource[$iloopform]."boxesdaftar"; ?> validate[required]" name="inputandatadaftar[]">
        <option value="non-aktif" >Tidak Aktif</option>
    <option value="unverified" <?php @(@lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,"status_pioneer")==="unverified"?"selected":""); ?>>Belum Verifikasi Email</option>
    <option value="aktif" <?php @(@lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,"status_pioneer")==="aktif"?"selected":""); ?>>Aktif</option>
</select>
</div>
<?php } else {  ?>
<input autocomplete="off" type="text" <?php echo $setformdisp; ?> class="deweedycustom <?php echo $formsource[$iloopform]."boxesdaftar"; ?> validate[required]" placeholder="" name="inputandatadaftar[]" value="<?php echo (@lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,"status_pioneer")===""?"unverified":@lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,"status_pioneer")); ?>" >
<?php }; 
}
else
{
    $ukuranforms=@intval($sourceukuran[$iloopform]);
    if ($ukuranforms>255)
    { $redoforspeck="";
    if (($iloopform>=10)&&($iloopform<=17))
    { $redoforspeck="id='mainspesialpack".$iloopform."' "; }
    if (($iloopform>=11)&&($iloopform<=12))
    { $redoforspeck.=" onkeyup=\"detectusn4lowz2('mainspesialpack".$iloopform."');\" "; }
    if ($iloopform==10)
    {    ?>
    <input autocomplete="off" type="text" <?php echo $redoforspeck." ".$setformdisp." ".($iloopform===2?"id='formusernamefordaftar' onkeyup=\"detectusn4lowz2('formusernamefordaftar');\" "."  ":""); ?> class="deweedycustom <?php echo $formsource[$iloopform]."boxesdaftar"; ?> validate[required]" placeholder="<?php echo (@$formsource[$iloopform]==="id_wallet"?@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")):(((@count(@explode("rt",@$formsource[$iloopform]))>1)||(@count(@explode("rw",@$formsource[$iloopform]))>1))?@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")):@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")))); ?> " name="inputandatadaftar[]" value="<?php echo @lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,$formsource[$iloopform]); ?>" maxlength="255">
    <?php
    }
    else
    {
    ?>
    <textarea autocomplete="off" <?php echo $setformdisp; ?> class="deweedycustom <?php echo $formsource[$iloopform]."boxesdaftar"; ?> validate[required]" placeholder="<?php echo (@$formsource[$iloopform]==="id_wallet"?@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")):(((@count(@explode("rt",@$formsource[$iloopform]))>1)||(@count(@explode("rw",@$formsource[$iloopform]))>1))?@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")):@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")))); ?> " name="inputandatadaftar[]" ><?php echo @lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,$formsource[$iloopform]); ?></textarea>
    <?php
    };
    }
    else
    { $redoforspeck=""; 
    if (($iloopform>=10)&&($iloopform<=17))
    { $redoforspeck="id='mainspesialpack".$iloopform."' "; }
    if ($iloopform==9)
    { $redoforspeck="id='mainspesialpack".$iloopform."' onkeyup='cekformartangka();' "; ?>
    <input autocomplete="off" type="text" readonly style="display: none !important;" id="mainphonstosave" class="deweedycustom <?php echo $formsource[$iloopform]."boxesdaftar"; ?> validate[required]" name="inputandatadaftar[]" value="<?php echo @lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,$formsource[$iloopform]); ?>" maxlength="50">
     <?php }
    if ($iloopform==4)
    { $redoforspeck.="id='mainspesialpack".$iloopform."' onkeyup=\"detectusn4low2('mainspesialpack".$iloopform."');\" "; }
    if (($iloopform>=11)&&($iloopform<=12))
    { $redoforspeck.=" onkeyup=\"detectusn4lowz('mainspesialpack".$iloopform."');\" "; }
    
    ?>
    <input autocomplete="off" type="text" <?php echo $redoforspeck." ".$setformdisp." ".($iloopform===2?"id='formusernamefordaftar' onkeyup=\"detectusn4lowz('formusernamefordaftar');\" "."  ":""); ?> class="deweedycustom <?php echo $formsource[$iloopform]."boxesdaftar"; ?> validate[required]" placeholder="<?php echo (@$formsource[$iloopform]==="id_wallet"?@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")):(((@count(@explode("rt",@$formsource[$iloopform]))>1)||(@count(@explode("rw",@$formsource[$iloopform]))>1))?@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")):@ucwords(@expimpd($muateigoform[$iloopform],"_"," ")))); ?> " <?php echo ($iloopform===9?'':'name="inputandatadaftar[]"'); ?>  value="<?php echo @lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,$formsource[$iloopform]); ?>" maxlength="<?php echo $ukuranforms; ?>">
    <?php
    }
}
?>
</div>
<?php if ($iloopform==8)
{    ?>
<style type="text/css">
#divboxforpackcountry, #divboxforpackcountry *,, #divboxforpackcountry * * {list-style: none !important;}
</style>
<div style="width: 100% !important;" id="divboxforpackcountry">
<table style="width:100%;padding: 0 !important;" cellpadding="0" cellspacing="0">
<tr><td style="width:33px !important;vertical-align:top !important;padding: 4px 6px 0 0 !important;" valign="top"><img src="<?php echo $lokasiweb; ?>box/favicon.png" id="selectedcountri" style="width:26px !important;height: 21px !important;border:1px solid rgba(2,3,56,1) !important;" /></td>
    <td style="vertical-align: top !important;padding: 0 !important;" valign="top"><select autocomplete="off" style="height:36px !important;width: 67vw !important;list-style:none !important;margin-bottom: 9px;" required class="subcatcustombox chzn-single subsubcatz validate[required]" id="spesialpackcountry" onchange="pindahannega();">
<?php 
$loquerysql="select * FROM kenegaraan order by kodefla asc;";
echo "<option></option>";
$lohasil = queryuniverse($loquerysql);
        $lojml=queryuniverse($loquerysql,"num");
        if ((!empty($lojml))&&($lojml>0))
        {while($lotampilkanperkolomdata=mysqli_fetch_array($lohasil))
        { echo "<option style='list-style:background: none !important;' value='".@expimpd($lotampilkanperkolomdata["telnegara"],"+","plus")."**".@strtolower($lotampilkanperkolomdata["kodefla"])."' ".(@$lotampilkanperkolomdata["kodefla"]==="ID"?"selected":"").">".@$lotampilkanperkolomdata["namakenegaraan"]."</option>";
        }
        }
?>
</select>
<script type="text/javascript">
    jQuery(document).ready(function() {
        pindahannega();
    })
</script>
</td></tr></table>
</div>
<?php }
if ($iloopform==12)
{    ?>
<div style="display:none ;" class="pakdetailforindoonly">
<div style="width: 100% !important;" id="divboxforpack17">
<label ><?php echo @ucwords(@expimpd($muateigoform[17],"_"," ")); ?> *</label><br/>
<select autocomplete="off" style="height:34px !important;width: 72vw !important;list-style:none !important;margin-bottom: 9px;" required class="subcatcustombox chzn-single subsubcatz validate[required]" id="spesialpack17" onchange="reselectculture('spesialpack17','spesialpack15','loadpack15');" >
<?php 
$loquerysql="select * FROM kodpozbyprov  group by namaprov  order by namaprov asc;";
echo "<option></option>";
$lohasil = queryuniverse($loquerysql);
        $lojml=queryuniverse($loquerysql,"num");
        if ((!empty($lojml))&&($lojml>0))
        {while($lotampilkanperkolomdata=mysqli_fetch_array($lohasil))
        { echo "<option style='list-style:none !important;' value='".@expimpd($lotampilkanperkolomdata["namaprov"]," ","%20")."'> ".@$lotampilkanperkolomdata["namaprov"]."</option>";
        }
        }
?>
</select>
</div>
<?php for ($lopackz=15;$lopackz>=13;$lopackz--) { ?>
<div style="width: 100% !important;display: none;" id="divboxforpackspesialpack<?php echo $lopackz; ?>">
<label ><?php echo @ucwords(@expimpd($muateigoform[$lopackz],"_"," ")); ?> *</label><br/>
<div id="loadboxspesialpack<?php echo $lopackz; ?>"></div>
</div>
<?php }; ?>
<div style="width: 100% !important;display: none;" id="divboxforpackspesialpack16">
<label ><?php echo @ucwords(@expimpd($muateigoform[16],"_"," ")); ?> *</label><br/>
<div id="loadboxspesialpack16"></div>
</div>
<div style="width: 100% !important;display: none;" id="divboxforpackspesialpackloadendpos">
<div id="loadboxspesialpackloadendpos"></div>
</div>
</div>
<?php }; ?>

<?php
}
}
?>

<?php if (@lihatisikolomtertentu($tabletarget,"dataidutama_pioneer",$loadfromiddata,"level_akun")=="admin") { ?>
<div <?php echo @$setformdisp; ?>>
<label ><?php echo @ucwords(@expimpd($muateigoform[$iloopform],"_"," "));?> *</label><br/>
<select class="deweedycustom <?php echo $formsource[$iloopform]."boxesdaftar"; ?> validate[required]" name="inputandatadaftar[]">
        <option value="penguna" >User App</option>
    <option value="admin" <?php @(@lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,"level_akun")==="admin"?"selected":""); ?>>Admin</option>
</select>
</div>

<div <?php echo @$setformdisp; ?>>
<label >Waktu Update : <?php echo @date("d F Y - H:i:s",strtotime(@lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,"dibuatsaat")));?> *</label><br/><br/>

</div>
<?php } else { ?>
<script type="text/javascript">
function regpurposes() {
if (jQuery("#regpurposesval").val()=="vendor")
    {
     jQuery("#regpurposesforms").load("<?php echo $lokasiweb; ?>?docommand=loadbisman&tarform=inputandatadaftar");
     jQuery("#regpurposesforms").show("slow");
     jQuery(".vendform").attr("required","required");
     jQuery("#selector4vendorizez").val("vendor");
    }
else
    { jQuery(".vendform").removeAttr("required");
    jQuery("#regpurposesforms").hide("slow");jQuery("#regpurposesforms").html("");
    jQuery("#selector4vendorizez").val("");
    }
}
</script>
<div >
<label><?php echo $muateigoform3[18]; ?> *</label><br/>
<select class="deweedycustom validate[required]" name="inputandatadaftar[]" id="regpurposesval" onchange="regpurposes();">
        <option value="penguna"><?php echo $muateigoform3[19]; ?></option>
        <option value="vendor"><?php echo $muateigoform3[20]; ?></option>
</select>
</div>
<input type="text" style="display: none;" readonly class="deweedycustom validate[required]" placeholder="" id="selector4vendorizez" name="inputandatatukdatamember" value="" >
<div id="regpurposesforms" style="display:none;">



</div>
<?php } ?>

<input type="text" style="display: none;" readonly class="deweedycustom validate[required]" placeholder="" name="inputandatadaftar[]" value="<?php echo @$waktusebenernyawib; ?>" >

<?php
if (@$gerdeweedysaghakey1=="")
{ ?>
<?php
$agenrahasiasaghaitx=@explode("PiBrowser",$_SERVER['HTTP_USER_AGENT']);$agenrahasiasaghaitx2=@explode("wv",$_SERVER['HTTP_USER_AGENT']);
if ($runonbroco=="mobilep1")
{  ?>
<script>
//const Pix2 = window.Pi;
jQuery(document).ready(function() {
//        Pix2.init({version:"2.0"});

        var xhr = new XMLHttpRequest();
        var t = ["username", "payments", "wallet_address"];

(async () => {
        try{
            await Pix2.init({ version: "2.0", sandbox: false });
        function onIncompletePaymentFound(payment)
        {
            console.log(payment);
        };

        Pix2.authenticate(t, onIncompletePaymentFound).then(function(auth){
         globalusernamesz=auth.user.username;
         jQuery(".usernameboxesdaftar").val(auth.user.username);
          jQuery.get('<?php echo $lokasiweb; ?>?docommand=dorecheckusername&angkarupiah='+globalusernamesz, function(data){
          
          if (data!="")
          {
             globalusernamesztukformdaftar=""; 
             jQuery(".usernameboxesdaftar").val(globalusernamesztukformdaftar);
           }
          else
          {globalusernamesztukformdaftar=globalusernamesz;            
           globalusernamesz="";}
          })
        }).catch(function(error)
        { globalusernamesz="";
            alert(error);
            console.error(error);
        });
}catch(e){
        }
        (async () => {
                const nativeFeaturesList = await Pi.nativeFeaturesList();
                const adNetworkSupported = nativeFeaturesList.includes("ad_network");
                
                if(!adNetworkSupported)
                    alert("Update Pi Browser version, please!.");
          // store adNetworkSupported for later use
        })();
//        auth();
})();

})
</script>
<?php }; ?>

<div>
<label ><?php echo $muateigo1[43]; ?>  *</label><br/>
<?php
$forbayar="box/photoexp/".@lihatisikolomtertentu($tabletarget,"dataidutama_pioneer",$loadfromiddata,"dataidutama_pioneer").".jpg";
if (file_exists($forbayar))
{ $reqforphoto="";
?>
<div style="width: 100%;text-align: center;"><img src="<?php echo $lokasiweb.$forbayar;?>" style="width: 72%;height: auto;margin: 0 auto;"/></div>
<?php } else { $reqforphoto="required"; } ?>

<?php if (file_exists("saghafotodetection.php"))
{ echo "<div style=\"width:98% !important;position:relative !important;display:block;z-index:3;min-height:0 !important;height:auto !important;\">"; 
$formfrom="datadaftarfile";
require ('saghafotodetection.php');
echo "</div>";
}
else
{ ?> <input type="file" <?php echo $reqforphoto; ?> accept="image/jpeg" class="deweedycustom validate[required]" placeholder="" name="inputandatadaftarfile" ><br/> <?php }; ?>

</div>
<?php }; ?>
</div>
<input type="submit" class="dt-btn dt-btn-m caleveact" value="<?php echo ucwords($muateigo1[45]); ?>" style="width:auto;margin-bottom: 7px !important;"/> <input type="reset" class="dt-btn dt-btn-m caleve" value="<?php echo $muateigo1[(count($muateigo1)-20)]; ?>" style="width:auto;margin-bottom: 7px !important;"/> 
</form>
</div>

</div>
<?php 
}
else
{ ?> 


  <input type="text" id="forfocusbox" style="opacity: 0;position: absolute;z-index: -1;width: 10px !important;">
<script type="text/javascript">
<?php $onlycekid="";
 if ($onlycekid=="") { ?>
function reportcnn(data='') {
  jQuery("#forfocusbox").focus();
  if (data=="")
  {wallverseion();}
jQuery("#lamborghinielemento").html("Now Loading ...");
jQuery("#lamborghinielemento").load("<?php $lokasiweb ?>?docommand=ngerepotin&variablereport="+data);
jQuery("#forfocusbox").blur();
}

function wallverseion(data='mainz') {
  jQuery("#forfocusbox").focus();
jQuery("#lamborghinielemento").html("Now Loading ...");
jQuery("#lamborghinielemento").load("<?php $lokasiweb ?>?docommand=buatlistkomz&variablereport="+data);
jQuery("#forfocusbox").blur();
}
jQuery(document).ready(function(){
  wallverseion();
})
<?php } else { ?> 
jQuery(document).ready(function(){
jQuery("#lamborghinielemento").html("Now Loading ...");
jQuery("#lamborghinielemento").load("<?php $lokasiweb ?>?docommand=ngerepotin&variablereport=<?php echo @expimpd(@$_REQUEST['details'],"__","||"); ?>&onlypreview=yes");
jQuery("#forfocusbox").blur();
})
<?php }; ?>
</script>
<div id="lamborghinielemento" style="width: 100% !important;padding:45px 20px !important;min-height:100px;overflow-x: auto !important;">

 <?php }; ?>

 </div> 


 </div>
 </div>
</div>