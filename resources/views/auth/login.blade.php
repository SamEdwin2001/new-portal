<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="dark" data-topbar-color="light">

<head>
    <meta charset="utf-8" />
    <title>Log In </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Drezoc - Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="MyraStudio" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('public/assets/images/favicon.png') }}">

    <!-- App css -->
    <link href="{{ asset('public/assets/css/style.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('public/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">
    <script src="{{ asset('public/assets/js/config.js') }}"></script>
</head>

<body>
  
  <div>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="d-flex align-items-center min-vh-100">
                        <div class="w-100 d-block ">
                            <div class="row justify-content-center">
                                
                                <div class="col-lg-4 card shadow-lg rounded my-5 overflow-hidden">
                                    <div class="p-5">
                                        <div class="text-center w-75 mx-auto auth-logo mb-4">
                                            <a href="#" class="logo-dark">
                                                <span><img src="{{ asset('public/assets/images/logo.webp') }}" alt=""  style="width: 100%;"></span>
                                            </a>

                                            <a href="#" class="logo-light">
                                                <span><img src="{{ asset('public/assets/images/logo.webp') }}" alt="" height="32"></span>
                                            </a>
                                        </div>

                                        <form action="{{ url('/login') }}" method="POST">
                                            @csrf
                                            
                                            @if ($errors->any())
                                                <div class="alert alert-danger mt-2">
                                                    @foreach ($errors->all() as $error)
                                                        <div>{{ $error }}</div>
                                                    @endforeach
                                                </div>
                                            @endif

                                            
                                            <div class="form-group mb-3">
                                                <label class="form-label" for="emailaddress">Email or Phone</label>
                                                <input class="form-control" type="text" id="emailaddress" name="email" required placeholder="Enter your email">
                                            </div>
                                    
                                            <div class="form-group mb-3">
                                                <label class="form-label" for="password">Password</label>
                                                <input class="form-control" type="password" name="password" required id="password" placeholder="Enter your password"><br/>
                                                <input type="checkbox" class="form-check-input" onclick="myFunction()" style="border-color: #fedf06;"> Show Password
                                            </div>
                                    
                                            <div class="form-group mb-0 text-center">
                                                <button class="btn btn-primary w-100" type="submit" style="border: #FEDF06; background-color: #FEDF06; color: #000;"> Log In </button>
                                            </div>
                                        </form>

                                        <div class="row mt-4">
                                            <div class="col-12 text-center">
                                                <p class="text-muted mb-2">
                                                    <a class="text-muted font-weight-medium ms-1" href="#">Forgot your password?</a>
                                                </p>
                                                <p class="text-muted mb-0">Don't have an account?
                                                    <a class="text-muted font-weight-medium ms-1"  href="{{ route('register') }}">
                                                        <b>Sign Up</b>
                                                    </a>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- App js -->
    <script src="{{ asset('public/assets/js/vendor.min.js') }}"></script>
    <script src="{{ asset('public/assets/js/app.js') }}"></script>
    <script>
        function myFunction() {
         var x = document.getElementById("password");
         // var x = document.getElementsByClassName("showpassword");
          if (x.type === "password") {
            x.type = "text";
          } else {
            x.type = "password";
          }
        }
    </script>

</body>

</html>