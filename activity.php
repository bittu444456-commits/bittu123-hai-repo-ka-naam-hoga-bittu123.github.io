<?php 
ob_start();
session_start();
if($_SESSION['frontuserid']=="")
{header("location:login.php");exit();}?>
<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <?php include'head.php' ?>
<link rel="shortcut icon" href="/images/favicon.ico" type="image/x-icon">
      <link rel="stylesheet" href="assets/css/style1.css">
      <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet"/>
      <link href="assets/css/dataTables.bootstrap.min.css" rel="stylesheet"/>
      <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
      <style>
         .tz_close{
         display: flex;
         justify-content: flex-end;
         padding: 8px 5px 8px 15px;
         box-sizing: border-box;
         }
         .tz_close button {
         color: #ED0707;
         font-size: 14px;
         padding: 5px 10px;
         border: 0;
         background: transparent;
         margin-left: 10px;
         }
         .tz_title{
         font-size: 24px;
         padding: 15px;
         font-weight:400;
         color:#000;
         }
         .signinInfo .signinfo{
         padding: 10px 0 10px 20px;
         }
       
     
         .container {
         display: flex;
         flex-direction: column;
         justify-content: space-between;
         align-items: stretch;
         margin: 20px auto;
         max-width: 1200px;
         margin:80px 0;
         }
         .box {
         display: flex;
         flex-direction: column;
         justify-content: flex-start;
         align-items: stretch;
         margin-bottom: 40px;
         position: relative;
         }
         .box .boxhead {
         padding:10px;
         background-color: #fff;
         width: 100%;
         max-width: 400px;
         margin: 0;padding:;
         position: absolute;
         top: 0;
         left: 0;
         border-left:4px solid red;
         }
         .box .boxhead h2 {
         margin: 0;
         font-size: 18px;
         }
         .box img {
         width: 100%;
         height: auto;
         max-width: 400px;
         margin-top:10px;
         }
         @media screen and (max-width: 992px) {
         .box .boxhead {
         max-width: 100%;
         }
         .box img {
         max-width: 100%;
         max-height: 200px;
         }
         }
      </style>
   </head>
   <body style="background:#F9FAFB">
       <?php
include("include/connection.php");
$userid=$_SESSION['frontuserid'];
?>
            <div id="header" class="appHeader1">
         <div class="pageTitle">Activity</div>
         <div class="right ">
            <a href="helpcenter.php" class="icon goBack"> <img  src="images/icons/headphone.png" class="back"> </a>
         </div>
      </div>
      <div class="container">
         <div onclick="#sign" data-toggle="modal" data-target="#signin" aria-haspopup="true" aria-expanded="false" class="box">
            <div class="boxhead">
               <h2>💰 Recharge and Get Daily Check-in Bonus💰</h2>
            </div>
            <img src="images/act/1.png">
         </div>
         <div onclick="document.location='/activites.php'" class="box">
            <div class="boxhead">
               <h2>⭐️Member Activities Winning Streak⭐️</h2>
            </div>
            <img src="images/act/2.png">
         </div>
         <div onclick="document.location='/luck.php'" class="box">
            <div class="boxhead">
               <h2>Lucky "10" Days Of Interest</h2>
            </div>
            <img src="images/act/3.png">
         </div>
         <div onclick="document.location='/youtube.php'" class="box">
            <div class="boxhead">
               <h2>Youtube Creative Video</h2>
            </div>
            <img src="images/act/4.png">
         </div>
      </div>
            <div id="signin" class="modal  " role="dialog">
         <div class="modal-dialog modal-sm p-5" role="document">
            <div class="modal-content ">
               <div class="modal-body" id="alertmessage">
                  <div class="">
                     <h5 class="tz_title">Sign In</h5>
                     <div class="signinInfo">
                        <php class="signinfo">
                     You Need To Complete 
                     Betting of Amount ₹500 For Signin!
                           Status: Signin Now  </p>
                        <!---->
                     </div>
                     <input type="hidden" name="userid" value="<?php echo user($con,'owncode',$userid);?>" id="signinform">
                  </div>
                  <div class="text-center pb-1">
                     <div class="tz_close"><button   style="color: rgb(136, 136, 136);" data-dismiss="modal">CANCEL</button>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <style>
    .appBottomMenu {
	min-height:56px;
	position:fixed;
	z-index:9999;
	bottom:0;
	left:0;
	right:0;
	background:#FFF;
	display:-webkit-box;
	display:flex;
	-webkit-box-align:center;
	align-items:center;
	-webkit-box-pack:center;
	justify-content:center;
	padding-bottom:env(safe-area-inset-bottom);
	-webkit-box-shadow: 0 3px 14px 2px rgba(0, 0, 0, .12);
	box-shadow: 0 3px 14px 2px rgba(0, 0, 0, .12);
}
.appBottomMenu .item {
	width:35%;
	text-align:center;
	height:56px;
	display:-webkit-box;
	display:flex;
	-webkit-box-align:center;
	align-items:center;
	-webkit-box-pack:center;
	justify-content:center
}
.appBottomMenu .item>a {
	width:100%;
	height:56px;
	display:-webkit-box;
	display:flex;
	-webkit-box-align:center;
	align-items:center;
	padding:0;
	-webkit-box-pack:center;
	justify-content:center;
	color:#696969 !important;
	position:relative
}
.appBottomMenu .item p {
	margin:0
}
.appBottomMenu .item i {
	font-size:26px;
	line-height:0;
	margin-bottom:17px;
	display:block
}
.appBottomMenu .item span {
	display:block;
	font-size:14px;
	font-size:400;
	position:absolute;
	left:0;
	bottom:2px;
	right:0
}
.appBottomMenu .item.active {
	position:relative
}
/*.appBottomMenu .item.active:after {
	content:'';
	height:2px;
	border-radius:0 0 10px 10px;
	display:block;
	background:#C00203;
	position:absolute;
	left:0;
	top:0;
	right:0
}*/
.appBottomMenu .item.active>a {
	color:#C00203 !important
}
.appBottomMenu.iconed .item i {
	margin-bottom:0
}
.appBottomMenu.color-light {
	border-top:0
}
.appBottomMenu.color-light .item>a {
	color:rgba(255, 255, 255, 0.7) !important
}
.appBottomMenu.color-light .item.active:after {
	background:transparent
}
.appBottomMenu.color-light .item.active>a {
	color:#FFF !important
}
.fotterimg{
    height:55px;
    margin-top:-40px;
    border-radius:30px;
    background:white;
    border:5px solid white;
}
.fotterim{
    height:26px;
    margin-top:-15px;
}

</style>

<div class="appBottomMenu">
      <div class="item "> <a href="game.php">
    <p><img class="fotterim" src="images/fotter/home.png">  
    <span>HOME</span> </p>
    </a> </div>
    
     <div class="item active"> <a href="activity.php">
    <p>  <img class="fotterim" src="images/fotter/redkeys.png" > 
    <span>ACTIVITY</span> </p>
    </a> </div>
    
     <div class="item "> <a href="promotion.php">
    <p> <img class="fotterimg" src="images/fotter/promotion.png">
        <span>PROMOTION</span> </p>
    </a> </div>
    
    <div class="item "> <a href="wallet.php">
    <p> <img class="fotterim" src="images/fotter/wallet.png">      <span>WALLET</span> </p>
    </a> </div>
    
     <div id="fuser" class="item "> <a href="main.php">
    <p > <img class="fotterim" src="images/fotter/user.png">         
         <span >CENTER</span> </p>
    </a> </div>
     
    </div>

<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
<!-- Jquery --> 
<script src="assets/js/lib/jquery-3.4.1.min.js"></script> 
<!-- Bootstrap--> 
<script src="assets/js/lib/popper.min.js"></script> 
<script src="assets/js/lib/bootstrap.min.js"></script> 
<!-- Owl Carousel --> 
<script src="assets/js/plugins/owl.carousel.min.js"></script> 
<!-- Main Js File --> 
<script src="assets/js/app.js"></script>
<script src="assets/js/jquery.validate.min.js"></script>
<script src="assets/js/bonus.js"></script>

<!-- QR Code --> 
<script src=
    "https://code.jquery.com/jquery-3.5.1.js">
  </script>
  
  <script>
    // Function to HTML encode the text
    // This creates a new hidden element,
    // inserts the given text into it 
    // and outputs it out as HTML
    function htmlEncode(value) {
      return $('<div/>').text(value)
        .html();
    }
  
    $(function () {
  
      // Specify an onclick function
      // for the generate button
      $('#generate').click(function () {
  
        // Generate the link that would be
        // used to generate the QR Code
        // with the given data 
        let finalURL =
'https://chart.googleapis.com/chart?cht=qr&chl=' +
          htmlEncode($('#content').val()) +
          '&chs=160x160&chld=L|0'
  
        // Replace the src of the image with
        // the QR code image
        $('.qr-code').attr('src', finalURL);
      });
    });
  </script>


</body>
</html>