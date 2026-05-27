<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="dark" data-topbar-color="light">

<head>
    <meta charset="utf-8" />
    <title>Register & Signup | Drezoc - Responsive Bootstrap 5 Admin Dashboard</title>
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
                        <div class="w-100 ">
                            <div class="row justify-content-center">

                                <div class="col-lg-4 d-block card shadow-lg rounded my-5 overflow-hidden">
                                    <div class="p-5">
                                        <div class="text-center w-75 mx-auto auth-logo mb-4">
                                            <a href="index.html" class="logo-dark">
                                                <span><img src="{{ asset('public/assets/images/logo.webp') }}" alt=""  style="width: 100%;"></span>
                                            </a>

                                            <a href="index.html" class="logo-light">
                                                <span><img src="{{ asset('public/assets/images/logo.webp') }}" alt="" height="32"></span>
                                            </a>
                                        </div>

                                        <h1 class="h5 mb-1">Create an Account!</h1>

                                        <p class="text-muted mb-4">Don't have an account? Create your own account, it
                                            takes less than a minute</p>

                                        <!--<form action="#">

                                            <div class="form-group mb-3">
                                                <label class="form-label" for="name">Name</label>
                                                <input class="form-control" type="text" id="name" required=""
                                                    placeholder="Enter your Name">
                                            </div>

                                            <div class="form-group mb-3">
                                                <label class="form-label" for="emailaddress">Email address</label>
                                                <input class="form-control" type="email" id="emailaddress" required=""
                                                    placeholder="Enter your email">
                                            </div>

                                            <div class="form-group mb-3">
                                                <a href="pages-recoverpw.html"
                                                    class="text-muted float-end"><small></small></a>
                                                <label class="form-label" for="password">Password</label>
                                                <input class="form-control" type="password" required="" id="password"
                                                    placeholder="Enter your password">
                                            </div>

                                            <div class="form-group mb-3">
                                                <div class="">
                                                    <input class="form-check-input" type="checkbox" id="checkbox-signin"
                                                        checked>
                                                    <label class="form-check-label ms-2" for="checkbox-signin">I accept
                                                        <a href="#">Terms and Conditions</a></label>
                                                </div>
                                            </div>

                                            <div class="form-group mb-0 text-center">
                                                <button class="btn btn-primary w-100" type="submit" style="border: #FEDF06; background-color: #FEDF06; color: #000;"> Sign Up </button>
                                            </div>
                                        </form>-->
                                        
                                        
                                        <form action="{{ route('register') }}" method="POST">
                                            @csrf
                                        
                                            @if ($errors->any())
                                                <div class="alert alert-danger">
                                                    <ul class="mb-0">
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                        
                                            <div class="form-group mb-3">
                                                <label class="form-label" for="name">Name</label>
                                                <input class="form-control" type="text" id="name" name="name" required placeholder="Enter your Name">
                                                @error('name')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        
                                            <div class="form-group mb-3">
                                                <label class="form-label" for="emailaddress">Email address</label>
                                                <input class="form-control" type="email" id="emailaddress" name="email" required placeholder="Enter your email">
                                                @error('email')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        
                                            <div class="form-group mb-3">
                                                <label class="form-label" for="phone">Phone number</label>
                                                <input class="form-control" type="text" id="phone" name="phone" required placeholder="Enter your phone number">
                                                @error('phone')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        
                                            <div class="form-group mb-3">
                                                <label class="form-label" for="password">Password</label>
                                                <input class="form-control" type="password" id="password" name="password" required placeholder="Enter your password"><br/>
                                                <input type="checkbox" class="form-check-input" onclick="myFunction()" style="border-color: #fedf06;"> Show Password
                                                @error('password')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        
                                            <div class="form-group mb-0 text-center">
                                                <button class="btn btn-primary w-100" type="submit" style="border: #FEDF06; background-color: #FEDF06; color: #000;">Sign Up</button>
                                            </div>
                                        </form>



                                        <div class="row mt-4">
                                            <div class="col-12 text-center">
                                                <p class="text-muted mb-0">Already have account?
                                                    <a class="text-muted font-weight-medium ms-1" href="{{ route('login') }}">
                                                        <b>Sign In</b>
                                                    </a>
                                                </p>
                                            </div> <!-- end col -->
                                        </div>
                                        <!-- end row -->
                                    </div> <!-- end .padding-5 -->
                                </div> <!-- end col -->
                            </div> <!-- end row -->
                        </div> <!-- end .w-100 -->
                    </div> <!-- end .d-flex -->
                </div> <!-- end col-->
            </div> <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    <!-- end page -->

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