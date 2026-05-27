<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="dark" data-topbar-color="light">

<head>
    <meta charset="utf-8" />
    <title>Log In</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Drezoc - Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="MyraStudio" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <link rel="shortcut icon" href="{{ asset('public/assets/images/favicon.png') }}">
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
                        <div class="w-100 d-block">
                            <div class="row justify-content-center">
                                <div class="col-lg-4 card shadow-lg rounded my-5 overflow-hidden">
                                    <div class="p-5">
                                        <div class="text-center w-75 mx-auto auth-logo mb-4">
                                            <a href="#" class="logo-dark">
                                                <span><img src="{{ asset('public/assets/images/logo.webp') }}" alt="" style="width: 100%;"></span>
                                            </a>
                                        </div>

                                        <div class="container">
                                            <h4 class="text-center mb-3">Enter OTP</h4>

                                            {{-- Display error --}}
                                            @if ($errors->any())
                                                <div class="alert alert-danger">
                                                    <ul class="mb-0">
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif

                                            
                                            @php
                                                $otpExpiry = session('otp_expires_at');
                                                $serverTime = now()->timestamp;
                                                $remainingSeconds = $otpExpiry ? max(0, $otpExpiry - $serverTime) : 0;
                                            @endphp


                                            <form method="POST" action="{{ route('otp.verify') }}">
                                                @csrf
                                                <div class="mb-3">
                                                    <label>OTP Code</label>
                                                    <input type="text" name="otp" class="form-control" required>
                                                </div>

                                                <div class="mb-3">
                                                    <small class="text-muted">
                                                        OTP will expire in <span id="countdown">5:00</span> minutes.
                                                    </small>
                                                </div>

                                                <button type="submit" class="btn btn-primary w-100">Verify OTP</button>
                                            </form>
                                            
                                            <?php
                                            /*
                                            @if ($remainingSeconds <= 0)
                                                <div class="alert alert-warning mt-3">Your OTP has expired. Please login again.</div>
                                            @endif
                                            */
                                            ?>

                                        </div>
                                    </div>
                                </div> <!-- end col -->
                            </div> <!-- end row -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('public/assets/js/vendor.min.js') }}"></script>
    <script src="{{ asset('public/assets/js/app.js') }}"></script>

    <!-- Countdown Timer Script -->
    <script>
        let countdownElement = document.getElementById('countdown');
        let timeLeft = {{ $remainingSeconds }}; //️ Set from backend
    
        const updateCountdown = () => {
            let minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;
            countdownElement.innerText = `${minutes}:${seconds.toString().padStart(2, '0')}`;
            if (timeLeft > 0) {
                timeLeft--;
                setTimeout(updateCountdown, 1000);
            } else {
                countdownElement.innerText = "Expired";
            }
        };
        updateCountdown();
    </script>


</body>
</html>
