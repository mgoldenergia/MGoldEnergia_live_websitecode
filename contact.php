<?php
$success_message = "";
if(isset($_POST) && !empty($_POST['name'])) { 
$subject = 'MGold Energia Contact US';

$emailBody = "";
if(isset($_POST['Name']) && !empty($_POST['Name'])) {
	$emailBody = $emailBody."Name". $_POST['Name']."\n";
}
if(isset($_POST['TelMobileNos']) && !empty($_POST['TelMobileNos'])) {
	$emailBody = $emailBody."Contact No. ". $_POST['TelMobileNos']."\n";
}
if(isset($_POST['EmailID']) && !empty($_POST['EmailID'])) {
	$emailBody = $emailBody."Email ID ". $_POST['EmailID']."\n";
}
if(isset($_POST['Subject']) && !empty($_POST['Subject'])) {
	$emailBody = $emailBody."Subject". $_POST['Subject']."\n";
}
if(isset($_POST['Message']) && !empty($_POST['Message'])) {
	$emailBody = $emailBody."Message". $_POST['Message']."\n";
}
				
$from = 'chaskarmohan@gmail.com';
$success_message = "Your data submitted successfully.";
$to = 'admin@mgoldenergia.com';

if(mail($to, $subject, $emailBody)){
    $success_message = "Your data submitted successfully.";
} else {
    $success_message = "Error !!!!!";
}
}
?>


<!DOCTYPE html>
<html lang="zxx">
<head>
	<title>MGold Energia Pvt. Ltd.</title>
	<meta charset="UTF-8">
	<meta name="description" content="Industry.INC HTML Template">
	<meta name="keywords" content="industry, html">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	
	<!-- Favicon -->
	<link href="img/mgold2.png" rel="shortcut icon"/>

	<!-- Google font -->
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i&display=swap" rel="stylesheet">

	<!-- Stylesheets -->
	<link rel="stylesheet" href="css/bootstrap.min.css"/>
	<link rel="stylesheet" href="css/font-awesome.min.css"/>
	<link rel="stylesheet" href="css/slicknav.min.css"/>
	<link rel="stylesheet" href="css/owl.carousel.min.css"/>

	<!-- Main Stylesheets -->
	<link rel="stylesheet" href="css/style.css"/>


	<!--[if lt IE 9]>
		<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
		<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->

</head>
<body>
	<!-- Page Preloder -->
	<div id="preloder">
		<div class="loader"></div>
	</div>

	<!-- Header section  -->
	<header class="header-section clearfix">
		<div class="header-top">
			<div class="container-fluid">
				<div class="row">
					<div class="col-md-6">
						<!-- <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p> -->
					</div>
					<div class="col-md-6 text-md-right">
						<!-- <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p> -->
					</div>
				</div>
			</div>
		</div>
		<div class="site-navbar">
			<!-- Logo -->
			<a href="index.html" class="site-logo">
				<img src="img/mgold2.png" alt="">
			</a>
			<div class="header-right">
				<div class="header-info-box">
					<div class="hib-icon">
						<img src="img/icons/phone.png" alt="" class="">
					</div>
					<div class="hib-text">
						<h6>Tel.:(+91)9819616699</h6>
								<h6>Email: admin@mgoldenergia.com</h6>
					</div>
				</div>
				<div class="header-info-box">
					<!-- <div class="hib-icon">
						<img src="img/icons/map-marker.png" alt="" class="">
					</div> -->
					<div class="hib-text">
						<h6></h6>
						<p></p>
					</div>
				</div>
				<!-- <button class="search-switch"><i class="fa fa-search"></i></button> -->
			</div>
			<!-- Menu -->
			<nav class="site-nav-menu">
				<ul>
					<li><a href="index.html">Home</a></li>
					<li><a href="about.html">About us</a></li>
					<li><a href="infra.html">Infrastructure</a>
						<!-- <ul class="sub-menu"> -->
							<!-- <li><a href="elements.html">Elements</a></li> -->
						<!-- </ul> -->
					</li>
					<!-- <li><a href="blog.html">Products</a></li> -->
					
					<li><a href="">Energy</a>
						<ul class="sub-menu">
							<li><a href="fueloils.html">MGold Fuel Oils</a></li>
							<li><a href="bitumen.html">Bitumen</a></li>
							<li><a href="biodiesel.html">MGold Biodiesel</a></li>
							<li><a href="coal.html">Coal Linkages</a></li>
							<li><a href="biobriquettes.html">Bio Briquettes</a></li>
							<li><a href="additives.html">MGold Fuel Additives</a></li>
							
						</ul>
					</li>
					<li><a>Healthcare</a>
						<ul class="sub-menu">
							<li><a href="hygiene.html">MGold Hygiene products</a></li>
							<li><a href="immunoboosters.html">Immuno Boosters</a></li>
								
							
						</ul>
					</li>
					<li><a>R&D / Technology</a>
						<ul class="sub-menu">
							<li><a href="energy.html">Energy</a></li>
							
							<li><a href="renewableenergy.html">Renewable Energy</a></li>
							<li><a href="btech.html">Biotechnology</a></li>
							<li><a href="vaccines.html">Vaccines</a></li>
							
						</ul>
					</li>
					<!-- <li><a href="">Services</a> -->
					<!-- <ul class="sub-menu"> -->
					<!-- <li><a href="services.html">Carbon Trade</a></li> -->
							<!-- <li><a href="consulting.html">Consulting</a></li> -->
						<!-- </ul></li> -->
					<li><a href="vision.html">Achievements & Vision</a></li>
					<li><a href="careers.html">Careers</a></li>
					
					<li class="active"><a href="contact.html">Contact</a></li>
				</ul>
			</nav>

		</div>
	</header>
	<!-- Header section end  -->
	
	<!-- Page top section  -->
	<section class="hero-section">
		<div class="hero-slider owl-carousel">
			<div class="hero-item set-bg" data-setbg="img/banner3.jpg">
				<div class="container">
					<div class="row">
						<div class="col-xl-8">
						<!-- <h1>Contact Us</h1> -->
							<!-- <h2><span>Power</span><span>& Energy</span><span>Industry</span></h2> -->
							<!-- <a href="#" class="site-btn sb-white mr-4 mb-3">Read More</a> -->
							<!-- <a href="#" class="site-btn sb-dark">our Services</a> -->
						</div>
					</div>
				</div>
			</div>
			
		</div>
	</section>
	<!-- Page top section end  -->

	<!-- Map section  -->
	
	<!-- Map section end  -->

	<!-- Contact section   -->
	<section class="contact-section spad">
		<div class="container">
			<div class="row">
				<div class="col-lg-4">
					<div class="contact-text">
						<h2>Get in Touch</h2>
						<!-- <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque orci purus, sodales in est quis, blandit sollicitudin estst quis, blandit sollicitudi. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque orci purus, sodales in est quis, blandit sollicitudin estst quis, blandit sollicitudi</p> -->
						<div class="header-info-box">
							<div class="hib-icon">
								<img src="img/icons/phone.png" alt="" class="">
							</div>
							<div class="hib-text">
								<h6>Tel.:(+91)9819616699</h6>
								<p>Email: admin@mgoldenergia.com</p>
							</div>
						</div>
						<div class="header-info-box">
							<div class="hib-icon">
								<img src="img/icons/map-marker.png" alt="" class="">
							</div>
							<div class="hib-text">
								<h6>H.O.</h6>
								<p>815, Greenler Str., Defiance, Ohio-43512, U.S.A</p>
							</div>
						</div>
						
						<div class="header-info-box">
							<div class="hib-icon">
								<img src="img/icons/map-marker.png" alt="" class="">
							</div>
							<div class="hib-text">
								<h6>Admin & Business</h6>
								<p>510, Jay’s Lane, Stafford, Texas-77477, U.S.A</p>
							</div>
						</div>
						
						<div class="header-info-box">
							<div class="hib-icon">
								<img src="img/icons/map-marker.png" alt="" class="">
							</div>
							<div class="hib-text">
								<h6>Corporate Office</h6>
								<p>906, Panchvati B wing, 
  Post Box 9007, Saki Naka, Andheri (East), Mumbai-400 072, India</p>
							</div>
						</div>
						
						<div class="header-info-box">
							<div class="hib-icon">
								<img src="img/icons/map-marker.png" alt="" class="">
							</div>
							<div class="hib-text">
								<h6>R&D</h6>
								<p>25, 5th Floor, Prachi-A wing, Baner Road,  Pune-411045,India</p>
							</div>
						</div>
						
						<!-- <div class="header-info-box">
							<div class="hib-icon">
								<img src="img/icons/map-marker.png" alt="" class="">
							</div>
							<div class="hib-text">
								<h6>Main Str, no 23</h6>
								<p>NY, New York PK 23589</p>
							</div>
						</div> -->
					</div>
				</div>
				<div class="col-lg-8">
					<?php if($success_message !=='') { ?>
                  <div style="color:green;"><?php echo $success_message; ?></div>
              <?php } ?>
              <form action="" method="POST" class="comment_form">
						<div class="row">
							<div class="col-lg-6">
								<input type="text" placeholder="Your Name">
							</div>
							<div class="col-lg-6">
								<input type="text" placeholder="Contact Number">
							</div>
							<div class="col-lg-12">
								<input type="text" placeholder="Email address">
							</div>
							<div class="col-lg-4">
							</div>
							<div class="col-lg-12">
								<input type="text" placeholder="Subject">
								<textarea class="text-msg" placeholder="Message"></textarea>
								<!--<button class="site-btn" type="submit" class= "btn btn-primary">send message</button>-->
								<button name="submit" type="submit" class="comment_button trans_200">Send Message</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>
	<!-- Contact section end  -->

	<!-- Call to action section  -->
	<section class="cta-section">
		<div class="container">
			<div class="row">
				<div class="col-lg-9 d-flex align-items-center">
					<h3><i>“Harvesting Technology for Mankind”</i></h3>
				</div>
				<!-- <div class="col-lg-3 text-lg-right" > -->
					<!-- <a href="contact.html" class="site-btn sb-dark">contact us</a> -->
				<!-- </div> -->
			</div>
		</div>
	</section>
	<!-- Call to action section end  -->

	<!-- Footer section -->
	<footer class="footer-section spad">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6">
					<div class="footer-widget about-widget">
						<img src="img/MGold Name Logo.jpg" alt="">
						<h2 class="fw-title">Contact Us</h2>
						<p>Tel.:(+91)9819616699</p>
								<p>Email: admin@mgoldenergia.com</p>
						
						<!-- <p>Providing Fuelling Products, Projects and Services enabling Energy  Conservation with Environmental Protection.</p> -->
						<div class="footer-social">
							<a href=""><i class="fa fa-facebook"></i></a>
							<a href=""><i class="fa fa-twitter"></i></a>
							<!-- <a href=""><i class="fa fa-dribbble"></i></a>
							<a href=""><i class="fa fa-behance"></i></a> -->
						</div>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-sm-6">
					<div class="footer-widget">
						<h2 class="fw-title">Quick Links</h2>
						<ul>
							<li class="active"><a href="index.html">Home</a></li>
					<li><a href="about.html">About us</a></li>
					<li><a href="infra.html">Infrastructure</a>
							<li><a href="vision.html">Achievements & Vision</a></li>
							<li><a href="careers.html">Careers</a>
					<li><a href="contact.html">Contact</a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-sm-6">
					<div class="footer-widget">
						<h2 class="fw-title">Energy</h2>
						<ul>
							<li><a href="fueloils.html">MGold Fuel Oils</a></li>
							<li><a href="bitumen.html">Bitumen</a></li>
							<li><a href="biodiesel.html">MGold Biodiesel</a></li>
							<li><a href="coal.html">Coal Linkages</a></li>
							<li><a href="biobriquettes.html">Bio Briquettes</a></li>
							<li><a href="additives.html">MGold Fuel Additives</a></li>
							
						</ul>
					</div>
				</div>
				
				<div class="col-lg-3 col-md-6 col-sm-6">
					<div class="footer-widget">
						<h2 class="fw-title">Healthcare</h2>
						<ul>
							<li><a href="hygiene.html">MGold Hygiene Products</a></li>
							<li><a href="immunoboosters.html">MGold Immuno Boosters</a></li>
							
					</div>
				</div>
				<!-- <div class="col-lg-3 col-md-12 col-sm-7"> -->
					<!-- <div class="footer-widget"> -->
						<!-- <h2 class="fw-title">Contact Us</h2> -->
						<!-- <div class="footer-info-box"> -->
							<!-- <div class="hib-icon"> -->
								<!-- <img src="img/icons/phone.png" alt="" class=""> -->
							<!-- </div><br> -->
							<!-- <div class="hib-text"> -->
								<!-- <p>Tel.:(+91)9819616699</p> -->
								<!-- <p>Email: MGoldenergy@gmail.com</p> -->
							<!-- </div> -->
						<!-- </div> -->
						<!-- <div class="header-info-box"> -->
							<!-- <div class="hib-icon"> -->
								<!-- <img src="img/icons/map-marker.png" alt="" class=""> -->
							<!-- </div> -->
							<!-- <div class="hib-text"> -->
								<!-- <p>H.O.</p> -->
								<!-- <p>815, Greenler Str., Defiance, Ohio-43512, U.S.A</p> -->
							<!-- </div> -->
						<!-- </div> -->
						
						<!-- <div class="header-info-box"> -->
							<!-- <div class="hib-icon"> -->
								<!-- <img src="img/icons/map-marker.png" alt="" class=""> -->
							<!-- </div> -->
							<!-- <div class="hib-text"> -->
								<!-- <p>Admin & Business<p> -->
								<!-- <p>510, Jay’s Lane, Stafford, Texas-77477, U.S.A</p> -->
							<!-- </div> -->
						<!-- </div> -->
						
						<!-- <div class="header-info-box"> -->
							<!-- <div class="hib-icon"> -->
								<!-- <img src="img/icons/map-marker.png" alt="" class=""> -->
							<!-- </div> -->
							<!-- <div class="hib-text"> -->
								<!-- <p>Corporate Office<p> -->
								<!-- <p>906, Panchvati B wing,  -->
  <!-- Post Box 9007, Saki Naka, Andheri (East), Mumbai-400 072, India</p> -->
							<!-- </div> -->
						<!-- </div> -->
						
						<!-- <div class="header-info-box"> -->
							<!-- <div class="hib-icon"> -->
								<!-- <img src="img/icons/map-marker.png" alt="" class=""> -->
							<!-- </div> -->
							<!-- <div class="hib-text"> -->
								<!-- <p>R & D</p> -->
								<!-- <p>25, 5th Floor, Prachi-A wing, Baner Road,  Pune-411045,India</p> -->
							<!-- </div> -->
						<!-- </div> -->
						<!-- <form class="footer-search">
							<input type="text" placeholder="Search">
							<button><i class="fa fa-search"></i></button>
						</form> -->
					</div>
				</div>
			</div>
		</div>
		<!-- <div class="footer-buttom">
			<div class="container">
			<div class="row">
				<div class="col-lg-4 order-2 order-lg-1 p-0">
					
				</div>
				<div class="col-lg-7 order-1 order-lg-2 p-0">
					<ul class="footer-menu">
						<li class="active"><a href="index.html">Home</a></li>
						<li><a href="about.html">About us</a></li>
						<li><a href="solutions.html">Solutions</a></li>
						<li><a href="blog.html">Blog</a></li>
						<li><a href="contact.html">Contact</a></li>
					</ul>
				</div>
			</div>
		</div>
		</div> -->
	</footer>
	<!-- Footer section end -->

	<!-- Search model -->
	<!-- <div class="search-model">
		<div class="h-100 d-flex align-items-center justify-content-center">
			<div class="search-close-switch">+</div>
			<form class="search-model-form">
				<input type="text" id="search-input" placeholder="Search here.....">
			</form>
		</div>
	</div> -->
	<!-- Search model end -->
	
	<!--====== Javascripts & Jquery ======-->
	<script src="js/jquery-3.2.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery.slicknav.min.js"></script>
	<script src="js/owl.carousel.min.js"></script>
	<script src="js/circle-progress.min.js"></script>
	<script src="js/jquery.magnific-popup.min.js"></script>
	<script src="js/main.js"></script>

	</body>
</html>
