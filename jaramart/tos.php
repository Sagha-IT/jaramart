<?php
if (empty($judulweb))
{header ("location:../");exit;};
$muateigo2=@explode("||",muateigo("about"));
$muateigo2x=@explode("||",muateigo("privacy"));
$muateigo2x2=@explode("||",muateigo("terms"));
?>

<div class="content">

<div class="highlight">

<style>
.container {width:90% !important;}
</style>

<div class="container text-center">
<div class="row">
<div class="page-header col-sm-8 col-sm-offset-2"> <h2><?php echo $resident[24]; ?></h2> </div></div>
<div class="row" style="text-align:justify !important;">
<p><?php echo $muateigo2x[1]; ?></p>
</div> </div> <!-- CONTAINER -->

<div class="container text-center">
<div class="row">
<div class="page-header col-sm-8 col-sm-offset-2"> <h2><?php echo $muateigo1[8]; ?></h2> </div></div>
<div class="row" style="text-align:justify !important;">
    <?php echo @$muateigo2x2[0]; ?>
    </div> </div> <!-- CONTAINER -->

<div class="container ">
<div class="row">
<div class="page-header col-sm-8 col-sm-offset-2"> <h2><?php echo @$muateigo2x2[1]; ?></h2></a> </div></div>
<div class="row" style="text-align:justify !important;font-weight: bolder !important;">
<?php echo @$muateigo2x2[2]; ?>
    </div> </div> <!-- CONTAINER -->

<div class="container text-center">
<div class="row">
<div class="page-header col-sm-8 col-sm-offset-2"> <h2><?php echo $muateigo2[7]; ?></h2> </div></div>
<div class="row" >
<h4>Kp. Pondok bahar rt.005/002 no.37, Kec. Karang Tengah, Kota Tangerang, Banten 15159</h4><br/>
Email: info@jayarayajara.com | Telp : 0895365268270 - 085719496835<br/><br/><br/>
    </div> </div> <!-- CONTAINER -->




 <!-- CONTAINER: Pendaftaran -->

<div style="width:100%;margin-bottom:-50px !important;">


</div>

 <!-- /.container --> </div> <!-- /.content --> </div> <!-- /.wrapper --> <!-- FOOTER --> 
