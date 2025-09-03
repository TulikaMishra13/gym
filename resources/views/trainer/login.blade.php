<!doctype html>
<html lang="en">


<head>
	
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Login and Register Form HTML Template - developed by 'ceosdesigns' - sold exclusively on 'themeforest.net'">
	<meta name="author" content="ceosdesigns.sk">
    <title>Trainer Login</title>	
	<link href="images/favicon.png" rel="icon">
	
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600&amp;display=swap" rel="stylesheet">	
	
	<link href="{{asset('../../../use.fontawesome.com/releases/v5.15.1/css/all.css')}}" integrity="sha384-vp86vTRFVJgpjF9jiIGPEEqYqlDwgyBgEF109VFjmqGmIY/Y4HV4d3Gp2irVfcrp" crossorigin="anonymous" rel="stylesheet">
	
	<link href="{{ asset('assets/staff/bootstrap.min.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/staff/styles.css') }}" rel="stylesheet">
	<style>
    img, svg {
      vertical-align: middle;
      margin-bottom: 500px;
      position: absolute;
  }
  @media (max-width: 576px) {
    img, svg{
      margin-bottom: 575px;
    }
    img {
      height: 150px;
      width:150px;
    }
  }
  .btn-primary{
	color: white !important;
	background-color: black !important;
	border-color: black !important;
  }
  </style>
</head>
<body>
	 
	<div id="nm-preloader" class="nm-aic nm-vh-md-100">
        
		<div class="nm-ripple">
			<div></div>
			<div></div>
		</div>
	</div>

	<main id="page-content" class="d-flex nm-aic nm-vh-md-100" style="position: relative;" >
    
		<div class="overlay"></div> 
    <!-- <img src="{{ asset('assets/images/new_logo2.png') }}" height="100" width="100" alt=""><br> -->
		<div class="nm-tm-wr">  
			<div class="container">   
				 <form action="{{ url('trainer/login') }}" method="post">    
				<!--<form method="post">-->
                     <h5 class="text-center"><b>Trainer Login</b></h5>
					<div class="input-group nm-gp">
						<span class="nm-gp-pp"><i class="fas fa-user"></i></span>
						<input type="text" name="email" class="form-control" id="inputUsername" tabindex="1" placeholder="Username">
            
					</div>
					<!-- @error('email') -->
                        <span style="color:red;">
							<!-- {{ $message }} -->

						</span>
                    <!-- @enderror
					 -->
					<div class="input-group nm-gp">
						<span class="nm-gp-pp"><i class="fas fa-lock"></i></span>
						<input type="password" name="password" class="form-control" id="inputPassword" tabindex="2" placeholder="Password" >
                    
					</div>
					 <!-- @error('password') -->
                        <span style="color:red;">
							<!-- {{ $message }} -->
						</span>
                    <!-- @enderror -->
	
					<div class="input-group nm-gp">
						<div class="form-check">
							<input type="checkbox" class="form-check-input" id="rememberMe">
							<label class="form-check-label nm-check" for="rememberMe">Keep me logged in</label>      
						</div>
					</div>
					

					<div class="row nm-aic nm-mb-1"> 
						<div class="col-sm-12 nm-mb-1 nm-mb-sm-2"> 
							 <!-- <button type="submit" class="btn btn-primary w-100 nm-hvr nm-btn-2">Log In</button>  -->
							<a href="{{ url('trainer/dashboard') }}" class="btn btn-primary w-100 nm-hvr nm-btn-2">Log In</a>
						</div>
						
						
						<div class="col-sm-6 nm-sm-tr">
							<a class="nm-fs-1 nm-fw-bd" href="recover.html">Forgot Password?</a>
						</div>
					</div>

					<!-- <footer style="text-align: center; margin-top: 2rem; font-size: 0.75rem; color: #97a4af; font-weight: 400;">Don't have an account? <a class="nm-fs-1 nm-fw-bd" style="font-size: 0.75rem;" href="signup.html">Signup</a></footer> -->
				</form>
			</div>
		</div>
	</main>
	 

	<script src="{{ asset('assets/staff/jquery-3.6.0.min.js') }}"></script> 
	<script src="{{ asset('assets/staff/bootstrap.bundle.min.js') }}"></script>  

	<script src="{{ asset('assets/staff/script.js') }}"></script>
	
	<!-- <div id="settings" style="position: fixed; top: 20%; right: 0%; width: 40px; height: 40px; background-color: #000; color: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer;">
		<i class="fas fa-cog"></i>
		<div id="colors" style="position: absolute; top: 40px; left: 40px; width: 40px; height: 240px; background-color: #000;">
			<a id="blue" href="#" style="display: block; width: 40px; height: 40px; background-color: #007bff;"></a>
			<a id="beige" href="#" style="display: block; width: 40px; height: 40px; background-color: #eab8a9;"></a>
			<a id="burgundy" href="#" style="display: block; width: 40px; height: 40px; background-color: #af102e;"></a>
			<a id="fuchsia" href="#" style="display: block; width: 40px; height: 40px; background-color: #600da8;"></a>
			<a id="turquoise" href="#" style="display: block; width: 40px; height: 40px; background-color: #50c8cc;"></a>
			<a href="https://nimoy.ceosdesigns.sk/index.html" style="display: block; width: 40px; height: 40px; background-color: #000; color: #fff; display: flex; align-items: center; justify-content: center;"><i class="fas fa-home"></i></a>
		</div>
	</div> -->

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
const Toast = Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.onmouseenter = Swal.stopTimer;
        toast.onmouseleave = Swal.resumeTimer;
    }
});
</script>

<script>
    @if (session('success'))
        Toast.fire({
            icon: 'success',
            title: @json(session('success'))   
        });
    @endif
    @if (session('error'))
        Toast.fire({
            icon: 'error',
            title: @json(session('error'))
        });
    @endif
</script>

	<script>
		let tmpLocation = window.location.href;
		let tmpEndLocation = tmpLocation.split("https://nimoy.ceosdesigns.sk/");
		let targetLocation = tmpEndLocation[tmpEndLocation.length-1];
		targetLocation = targetLocation.replace(".html","").replace("#", "");
		let targetLocationArray = [];

		if(targetLocation.includes("_")){
			targetLocationArray = targetLocation.split("_");
			targetLocationArray[1] = "_" + targetLocationArray[1];
		}
		else {
			targetLocationArray[0] = targetLocation;
			targetLocationArray[1] = "";
		}

		let l = document.links;
		for(let i=0; i<l.length; i++) {
			let tmp = l[i].attributes.href.nodeValue;
			l[i].attributes.href.nodeValue = tmp.replace("recover","recover" + targetLocationArray[1]).replace("login","login" + targetLocationArray[1]).replace("signup","signup" + targetLocationArray[1]);
		}

		document.getElementById("blue").setAttribute('href',"./" + targetLocationArray[0] + ".html");
		document.getElementById("beige").setAttribute('href',"./" + targetLocationArray[0] + "_1.html");
		document.getElementById("burgundy").setAttribute('href',"./" + targetLocationArray[0] + "_2.html");
		document.getElementById("fuchsia").setAttribute('href',"./" + targetLocationArray[0] + "_3.html");
		document.getElementById("turquoise").setAttribute('href',"./" + targetLocationArray[0] + "_4.html");

		document.getElementById("colors").style.transition = 'all 0.2s';
		document.getElementById("settings").addEventListener("click", () =>{
			let leftPosition = document.getElementById("colors").style.left;

			if(leftPosition == '40px'){
				document.getElementById("colors").style.left = '0px';
			}
			else {
				document.getElementById("colors").style.left = '40px';
			}
		});
	</script>

</body>

</html>