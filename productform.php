<?php
$success_message = "";
if(isset($_POST) && !empty($_POST['name'])) { 
$subject = 'pioneersam Contact US';

$emailBody = "";
if(isset($_POST['NameofCompanyFirm']) && !empty($_POST['NameofCompanyFirm'])) {
	$emailBody = $emailBody."Name of Company / Firm : ". $_POST['NameofCompanyFirm']."\n";
}
if(isset($_POST['PromotersAuthorizedPersons']) && !empty($_POST['PromotersAuthorizedPersons'])) {
	$emailBody = $emailBody."Promoters / Authorized Persons ". $_POST['PromotersAuthorizedPersons']."\n";
}
if(isset($_POST['AddressofBusinessDelivery']) && !empty($_POST['AddressofBusinessDelivery'])) {
	$emailBody = $emailBody."Address of Business / Delivery ". $_POST['AddressofBusinessDelivery']."\n";
}
if(isset($_POST['TelMobileNos']) && !empty($_POST['TelMobileNos'])) {
	$emailBody = $emailBody."Tel./ Mobile Nos. ". $_POST['TelMobileNos']."\n";
}
if(isset($_POST['EmailID']) && !empty($_POST['EmailID'])) {
	$emailBody = $emailBody."Email ID ". $_POST['EmailID']."\n";
}
if(isset($_POST['CurrentbusinessProductionTradingServices']) && !empty($_POST['CurrentbusinessProductionTradingServices'])) {
	$emailBody = $emailBody."Current business:(Production / Trading / Services) ". $_POST['CurrentbusinessProductionTradingServices']."\n";
}
if(isset($_POST['Utilities']) && !empty($_POST['Utilities'])) {
	$emailBody = $emailBody."Utilities". $_POST['Utilities']."\n";
}
if(isset($_POST['Transporters']) && !empty($_POST['Transporters'])) {
	$emailBody = $emailBody."Transporters ". $_POST['Transporters']."\n";
}
if(isset($_POST['Shipping']) && !empty($_POST['Shipping'])) {
	$emailBody = $emailBody."Shipping ". $_POST['Shipping']."\n";
}
if(isset($_POST['ProductofInterest']) && !empty($_POST['ProductofInterest'])) {
	$emailBody = $emailBody."Product of Interest ". $_POST['ProductofInterest']."\n";
}
if(isset($_POST['Quantity']) && !empty($_POST['Quantity'])) {
	$emailBody = $emailBody."Quantity Required per month ". $_POST['Quantity']."\n";
}
if(isset($_POST['ProductInterest']) && !empty($_POST['ProductInterest'])) {
	$emailBody = $emailBody."Product Interest ". $_POST['ProductInterest']."\n";
}
if(isset($_POST['Storagefacilities']) && !empty($_POST['Storagefacilities'])) {
	$emailBody = $emailBody."Storage facilities ". $_POST['Storagefacilities']."\n";
}
if(isset($_POST['Location']) && !empty($_POST['Location'])) {
	$emailBody = $emailBody."Location ". $_POST['Location']."\n";
}
if(isset($_POST['CurrentSuppliers']) && !empty($_POST['CurrentSuppliers'])) {
	$emailBody = $emailBody."Current Suppliers ". $_POST['CurrentSuppliers']."\n";
}
if(isset($_POST['additionalinformation']) && !empty($_POST['additionalinformation'])) {
	$emailBody = $emailBody."Any additional information Remarks Suggestions ". $_POST['additionalinformation']."\n";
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
					<li class="active"><a>R&D / Technology</a>
						<ul class="sub-menu">
							<li><a href="energy.html">Energy</a></li>
							
							<li><a href="renewableenergy.html">Renewable Energy</a></li>
							<li><a href="btech.html">Biotechnology</a></li>
							
						</ul>
					</li>
					<!-- <li><a href="">Services</a> -->
					<!-- <ul class="sub-menu"> -->
					<!-- <li><a href="services.html">Carbon Trade</a></li> -->
							<!-- <li><a href="consulting.html">Consulting</a></li> -->
						<!-- </ul></li> -->
						<li><a href="vision.html">Achievements & Vision</a></li>
					<li><a href="careers.html">Careers</a></li>
					
					<li><a href="contact.html">Contact</a></li>
				</ul>
			</nav>

		</div>
	</header>
	<!-- Header section end  -->
	
	<!-- Page top section  -->
	<section class="page-top-section set-bg" data-setbg="img/page-top-bg/4.jpg">
		<div class="container">
			<div class="row">
				<div class="col-lg-7">
					<h2>PRODUCT ENQUIRY FORM</h2>
<!-- 					<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque orci purus, sodales in est quis, blandit sollicitudin est. Nam ornare ipsum ac accumsan auctor. </p>
 -->					<!-- <a href="" class="site-btn">Say hello</a> -->
				</div>
			</div>
		</div>
	</section>
	<!-- Page top section end  -->

	<!-- Map section  -->
	
	<!-- Map section end  -->

	<!-- Contact section   -->
	
	<!-- Contact section end  -->
<section class="ftco-section bg-light">
    	<div class="container">
    		<div class="row justify-content-center">
					<div class="col-md-12">
						<div class="wrapper">
							<div class="row no-gutters">
								<div class="col-lg-8 col-md-7 order-md-last d-flex align-items-stretch">
									<div class="contact-wrap w-100 p-md-5 p-4">
										<h3 class="mb-4">PRODUCT ENQUIRY FORM</h3>
										<div id="form-message-warning" class="mb-4"></div> 
					      		<!-- <div id="form-message-success" class="mb-4">
					            Your message was sent, thank you!
					      		</div> -->
										<?php if($success_message !=='') { ?>
                  <div style="color:green;"><?php echo $success_message; ?></div>
              <?php } ?>
              <form action="" method="POST" class="comment_form">
			  
											<div class="row">
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="subject">Name of  Company / Firm</label>
														<input type="text" class="form-control" name="NameofCompanyFirm" id="" placeholder="">
													</div>
												</div>
												<div class="col-md-12"> 
													<div class="form-group">
														<label class="label" for="subject">Promoters / Authorized Persons</label>
														<input type="text" class="form-control" name="" id="" placeholder="">
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="subject">Address of Business / Delivery</label>
														<input type="text" class="form-control" name="" id="" placeholder="">
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="subject">Tel./ Mobile Nos.</label>
														<input type="text" class="form-control" name="" id="" placeholder="">
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="subject">Email ID</label>
														<input type="text" class="form-control" name="" id="" placeholder="">
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="subject">Current business:(Production / Trading / Services)
</label>
														<input type="text" class="form-control" name="" id="" placeholder="">
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="subject">Utilities:   Boiler Capacity(Unit),   D.G.Set Capacity(Unit),   Power Plant Capacity (Unit)</label>
														<input type="text" class="form-control" name="" id="" placeholder="">
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group"> 
														<label class="label" for="subject">Transporters  (Please specify:   No. of Truck,   No. of Tempos,   No. of Buses, No. of Cars)      
</label>
														<input type="text" class="form-control" name="" id="" placeholder="">
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="subject">Shipping: (Pl Specify Ship / Barge Size & No. of Vessels)                                                           
</label>
														<input type="text" class="form-control" name="" id="" placeholder="">
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="subject">Product of Interest                                                                                                  
</label>
														<input type="text" class="form-control" name="" id="" placeholder="">
													</div>
												</div>
												
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="subject">Quantity Required per month (Unit)</label>
														<input type="text" class="form-control" name="" id="" placeholder="">
													</div>
												</div>
												
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="subject">Product Interest: (Please Specify whether for Own Consumption / Trading) 
</label>
														<input type="text" class="form-control" name="" id="" placeholder="">
													</div>
												</div>
												
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="subject">Storage facilities (if available in Litres):</label>
														<input type="text" class="form-control" name="" id="" placeholder="">
													</div>
												</div>
												
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="subject">Location:</label>
														<input type="text" class="form-control" name="" id="" placeholder="">
													</div>
												</div>
												
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="subject">Current Suppliers (if any)</label>
														<input type="text" class="form-control" name="" id="" placeholder="">
													</div>
												</div>
												
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="subject">Any additional information / Remarks / Suggestions</label>
														<input type="text" class="form-control" name="" id="" placeholder="">
													</div>
												</div>
												
												<!-- <div class="col-md-12"> -->
													<!-- <div class="form-group"> -->
														<!-- <label class="label" for="subject">Marketing arrangement (Required / Not required) </label> -->
														<!-- <input type="text" class="form-control" name="" id="" placeholder=""> -->
													<!-- </div> -->
												<!-- </div> -->
												
												<!-- <div class="col-md-12"> -->
													<!-- <div class="form-group"> -->
														<!-- <label class="label" for="subject">Client’s Additional Information / Requisition</label> -->
														<!-- <input type="text" class="form-control" name="" id="" placeholder=""> -->
													<!-- </div> -->
												<!-- </div> -->
												
												<!-- <p> -->
												<!-- Non Circumvention Non Disclosure (NCND):<br> -->
<!-- In  view  of    receipt  of  Technical  information, Co-ordinates/Contact information  and  guidance  from  MGold, I/We agree to sign and be bounded by MGold’s standard NCND terms.<br><br> -->


<!-- Undertaking:<br> -->
<!-- We are interested to set up the above said Project based upon the above data and request   you to send us your offer for the same.<br>        -->
<!-- The above information is true to the best of my/our knowledge. <br><br></p> -->



												<!-- <div class="col-md-12">
													<div class="form-group">
														<label class="label" for="#">Message</label>
														<textarea name="message" class="form-control" id="message" cols="30" rows="4" placeholder="Message"></textarea>
													</div>
												</div> -->
												<div class="col-md-12">
													<div class="form-group">
														<!-- <input type="submit" value="Send Message" class="btn btn-primary"> -->
														<button name="submit" type="submit" class="btn btn-primary">Submit Form</button>
														<div class="submitting"></div>
													</div>
												</div>
											</div>
										</form>
									</div>
								</div>
								<div class="col-lg-4 col-md-5 d-flex align-items-stretch">
									<div class="info-wrap bg-primary w-100 p-md-5 p-4">
										<h3></h3>
										<p class="mb-4"></p>
					        	
				          </div>
								</div>
							</div>
						</div>
					</div>
				</div>
    	</div>
    </section>
	<!-- Call to action section  -->
	<section class="cta-section">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 d-flex align-items-center">
					<h3><i>MGold - A Company founded by Qualified Technocrats and professionally organized to render Energy services, Products and Projects.</i></h3>
				</div>
				<!-- <div class="col-lg-3 text-lg-right" >
					<a href="#" class="site-btn sb-dark">contact us</a>
				</div> -->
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
