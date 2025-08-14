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
      <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
      <meta name="description" content="Bitter Mobile Template">
      <meta name="keywords" content="bootstrap, mobile template, bootstrap 4, mobile, html, responsive" />
      <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet"/>
      <link href="assets/css/dataTables.bootstrap.min.css" rel="stylesheet"/>
<style>
         .btn { 
         width:264px;font-size:16px; height:44px;color:white;
         }
         .form-control{box-shadow:none; border-bottom:#ccc solid 1px; height:26px; margin-bottom:3px;}
         .form-group{margin-bottom:0px;}
         .form-group.>label {
         left: 8px;
         position: relative;
         background-color: white;
         padding: 0px 5px 0px 5px;
         font-size: 1.1em;
         transition: 0.1s;
         pointer-events: none;
         font-weight: 500 !important;
         transform-origin: bottom left;
         }
         .form-control.:focus~label{
         transform: translate(1px,-85%) scale(0.80);
         opacity: .8;
         color: #005ebf;
         }
         .form-control.:valid~label{
         transform-origin: bottom left;
         transform: translate(1px,-110%) scale(0.80);
         opacity: .8;
         }
         .appContent1{
         box-sizing: border-box;
         }
         .textarea{
         height: 40px;
         width: 300;
         color: #fff;
         outline: none;
         border: none;
         border-radius: 8px;
         font-size: 16px;
         font-weight: 400;
         margin: 8px 0;
         cursor: pointer;
         transition: all 0.4s ease;
         }
         .form-control {
         border: 2px solid #FBCCCA;
         border-radius:10px;
         }
         label{
         margin-bottom:-15px;
         color:#000;
         font-weight:400;
         font-size:15px;
         }
         .otpbtn{
         text-align: center;
         border: 0;
         border-radius: 2px;
         color: #fff;
         font-size: 14px;
         background-color: #5cba47;
         box-shadow: 0 0 4px 3px rgb(92 186 71 / 60%);
         }
         .btn-otp{
         width: 30%;
         height: 38px;
         box-shadow: 0 3px 1px -2px rgb(0 0 0 / 20%), 0 2px 2px 0 rgb(0 0 0 / 14%), 0 1px 5px 0 rgb(0 0 0 / 12%);
         padding: 0 12px;
         border-radius: 10px;
         border: 0;
         margin-top:7px;
         text-align: center;
         display: block;
         background-color: #5cba47;
         box-shadow: 0 0 4px 3px rgb(92 186 71 / 60%);
         font-size: 16px;
         color: #fff;
         }
         .btn-otp:hover{
         color: #fff;
         }
         .container{
         padding:10px;
         }
         .vcard{
         border-radius:10px;
         }
         .submitbtn{
         border-radius: 25px; height:45px; font-weight: 400; font-size: 21px;  font-size:18px;
         width: 65%;
         margin: 0 auto;
         border: 1px solid #5cba47;
         color: #fff;
         background-color: #5cba47;
         box-shadow: 0 0 4px 3px rgb(92 186 71 / 60%);
         }
         button:focus {
         outline: none;
         }
      </style>
   </head>

<body>
<?php 
include("include/connection.php");
$userid=$_SESSION['frontuserid'];?>
<!-- Page loading -->

<!-- * Page loading --> 

<!-- App Header -->
<div class="appHeader1">
         <div class="left">
            <a href="#" onClick="goBack();" class="icon goBack"> <img  src="assets/img/back.png" class="back"> </a>
         </div>
         <div class="pageTitle">Add Bank Account</div>
      </div>
<!-- searchBox --> 

<!-- * searchBox --> 
<!-- * App Header --> 

<!-- App Capsule -->
<div id="appCapsule" class="container">
         <div class="appContent1" >
            <form action="#" method="post" id="bankcardform">
               <div class="vcard">
                  <div class="mb-2"><img style="height:42px; margin-right:10px" src="images/paywallet.png"> Add Bank Account</div>
                  <div class="form-group ">
                     <label for="name">Actual Name</label>
                     <input type="text" placeholder="it is Required" class="form-control textarea " id="name" name="name" required value="">
                  </div>
                  <div class="form-group ">
                     <label for="ifsc">IFSC Code</label>
                     <input type="text" placeholder="it is Required" class="form-control textarea " id="ifsc" name="ifsc" required value="">
                  </div>
                  <div class="form-group ">
                     <label for="bank">Bank Name</label>
                     <input type="text" placeholder="it is Required" class="form-control textarea " id="bank" name="bank" required value="">
                  </div>
                  <div class="form-group ">
                     <label for="account">Bank Account</label>
                     <input type="text" placeholder="it is Required" class="form-control textarea " id="account" name="account" required value="">
                  </div>
                  <div class="form-group ">
                     <label for="mobile">Account Phone Number</label>
                     <input type="tel" class="form-control textarea " id="mobile" name="mobile" maxlength="10"  required readonly value="<?php echo user($con,'mobile',$userid);?>">
                  </div>
                     </div>
                  </div>
               </div>
<input type="hidden" name="action" value="bank">
<input type="hidden" name="userid" value="<?php echo $userid;?>">
<input type="hidden" name="editid" value="">
<div class="text-center mt-3">
        <button type="submit" class="btn submitbtn" >Add Bank Account</button>
      </div>
    </form>
  </div>
</div>
<!-- appCapsule -->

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
      <div class="item "> <a href="index.php">
    <p><img class="fotterim" src="images/fotter/home.png">  
    <span>HOME</span> </p>
    </a> </div>
    
     <div class="item "> <a href="activity.php">
    <p> <img class="fotterim" src="images/fotter/keys.png">  
    <span>ACTIVITY</span> </p>
    </a> </div>
    
     <div class="item "> <a href="promotion.php">
    <p> <img class="fotterimg" src="images/fotter/promotion.png">
        <span>PROMOTION</span> </p>
    </a> </div>
    
    <div class="item "> <a href="wallet.php">
    <p> <img class="fotterim" src="images/fotter/wallet.png">      <span>WALLET</span> </p>
    </a> </div>
    
     <div id="fuser" class="item "> <a href="myaccount.php">
    <p > <img class="fotterim" src="images/fotter/user.png">         
         <span >CENTER</span> </p>
    </a> </div>
     
    </div>
<div id="alert" class="modal fade" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-body" id="alertmessage"> </div>
      <div class="text-center pb-1">
    <a type="button" class="btn btn-sm btn-outline-warning" data-dismiss="modal">OK</a>
    </div> 
    </div>
  </div>
</div>
<!-- Jquery --> 
<script src="assets/js/lib/jquery-3.4.1.min.js"></script> 
<!-- Bootstrap--> 
<script src="assets/js/lib/popper.min.js"></script> 
<script src="assets/js/lib/bootstrap.min.js"></script> 
<!-- Owl Carousel --> 
<script src="assets/js/plugins/owl.carousel.min.js"></script> 
<!-- Main Js File --> 
<script src="assets/js/app.js"></script>
<script src="assets/js/addbankcard.js"></script>
</body>
</html>