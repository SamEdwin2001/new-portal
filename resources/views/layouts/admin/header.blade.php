<!DOCTYPE html>
<html lang="en" data-menu-color="light" data-topbar-color="light">

<head>
    <meta charset="utf-8" />
    <title> Tvc Customer Portal </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Drezoc - Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="MyraStudio" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('public/assets/images/favicon.png') }}">



    <link href="{{ asset('public/assets/libs/morris.js/morris.css') }}" rel="stylesheet" type="text/css" />

    <!-- App css -->
    <link href="{{ asset('public/assets/css/style.min.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('public/assets/css/vatstyle.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('public/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">
    <script src="{{ asset('public/assets/js/config.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Choices-js/Choices Multiple Select Box -->
    <link href="https://choices-js.github.io/Choices/assets/styles/choices.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/choices.js/9.1.0/choices.min.js"></script>
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>
<script>
/*
  (function(d,t) {
    var BASE_URL="https://poaconnect.com";
    var g=d.createElement(t),s=d.getElementsByTagName(t)[0];
    g.src=BASE_URL+"/packs/js/sdk.js";
    g.async = true;
    s.parentNode.insertBefore(g,s);
    g.onload=function(){
      window.chatwootSDK.run({
        websiteToken: 'HDhT344W25uQH1npfWB14gDX',
        baseUrl: BASE_URL
      })
    }
  })(document,"script");
*/
</script>


<script>
  (function(d,t) {
    var BASE_URL="https://app.chatwoot.com";
    var g=d.createElement(t),s=d.getElementsByTagName(t)[0];
    g.src=BASE_URL+"/packs/js/sdk.js";
    g.async = true;
    s.parentNode.insertBefore(g,s);
    g.onload=function(){
      window.chatwootSDK.run({
        websiteToken: 'vZZRdxWatMeNQmKEWeaYXQH8',
        baseUrl: BASE_URL
      })
    }
  })(document,"script");
</script>


    <!-- Begin page -->
    <div class="layout-wrapper">

        <!-- ========== Left Sidebar ========== -->
        <div class="main-menu">
            <!-- Brand Logo -->
            <div class="logo-box">
                <!-- Brand Logo Light -->
                <a href="{{ route('admin.dashboard') }}" class="logo-light">
                    <img src="{{ asset('public/assets/images/logo-1.webp') }}" alt="logo" class="logo-lg" style=" width: 159px; height: auto;">
                    <img src="{{ asset('public/assets/images/logo-1.webp') }}" alt="small logo" class="logo-sm" height="24">
                </a>

                <!-- Brand Logo Dark -->
                <a href="{{ route('admin.dashboard') }}" class="logo-dark">
                    <img src="{{ asset('public/assets/images/logo-1.webp') }}" alt="dark logo1" class="logo-lg" height="18" style=" width: 159px; height: auto;">
                    <img src="{{ asset('public/assets/images/logo-1.webp') }}" alt="small logo" class="logo-sm" height="24">
                </a>
            </div>

            <!--- Menu -->
            <div data-simplebar>
                <ul class="app-menu">

                    <!-- <li class="menu-title">Menu</li> -->
                    <li class="menu-item">
                        <a href="{{ route('admin.dashboard') }}" class="menu-link waves-effect"
                           style="{{ request()->routeIs('admin.dashboard') ? 'background-color: #fff5cc; color: #343a40;' : '' }}">
                            <span class="menu-icon"><img src="{{ asset('public/assets/images/dashboard.png') }}" alt="logo" class="logo-lg" height="20"></span>
                            <span class="menu-text">Dashboards</span>
                        </a>
                    </li>
                    
                    @php
                    
                        $isErpSaasActive = request()->routeIs([
                            'erpsaas',
                        ]);
                        
                        $isMenuActive = request()->routeIs([
                            'admin.employees',
                            'admin.employees.create',
                            'admin.employees.edit',
                        ]);
                        
                        $isRoleActive = request()->routeIs([
                            'admin.roles.index',
                            'admin.roles.create',
                            'admin.roles.edit',
                        ]);
                        
                        $isClientMenuActive = request()->routeIs([
                            'admin.client',
                            'admin.client.edit',
                        ]);
                        
                        $isRegistrationActive = request()->routeIs([
                            'admin.vatregistration',
                            'admin.vatregistration.details',
                            'admin.corporatetaxregistration',
                            'admin.corporatetaxregistration.details',
                            'admin.customregistration',
                            'admin.customregistration.details',
                            'admin.goamlregistration',
                            'admin.goamlregistration.details',
                        ]);
                        
                        $isVatFilingActive = request()->routeIs([
                            'admin.vatreturnfiling',
                            'admin.vatreturnfiling.details',
                        ]);
                        
                        $isAuditActive = request()->routeIs([
                            'admin.audit',
                            'admin.audit.details',
                        ]);
                        
                        $isCorporateTaxActive = request()->routeIs([
                            'admin.ctreturnfiling',
                            'admin.ctreturnfiling.details',
                        ]);
                        
                        
                        
                    @endphp
                    
                    <li class="menu-item">
                        <a href="{{ route('erpsaas') }}"
                           class="menu-link waves-effect"
                           style="{{ $isErpSaasActive ? 'background-color: #fff5cc; color: #343a40;' : '' }}">
                              <span class="menu-icon"><img src="{{ asset('public/assets/images/public-relation.png') }}" alt="logo" class="logo-lg" height="20"></span>
                            <span class="menu-text">ERPSAAS</span>
                        </a>
                    </li>
                    
                    <li class="menu-item">
                        <a href="{{ route('admin.roles.index') }}" class="menu-link waves-effect"
                           style="{{ $isRoleActive ? 'background-color: #fff5cc; color: #343a40;' : '' }}">
                            <span class="menu-icon"><img src="{{ asset('public/assets/images/businessman.png') }}" alt="logo" class="logo-lg" height="20"></span>
                            <span class="menu-text">Role</span>
                        </a>
                    </li>
                    
                    <li class="menu-item">
                        <a href="{{ route('admin.employees') }}"
                           class="menu-link waves-effect"
                           style="{{ $isMenuActive ? 'background-color: #fff5cc; color: #343a40;' : '' }}">
                               <span class="menu-icon"><img src="{{ asset('public/assets/images/user.png') }}" alt="logo" class="logo-lg" height="20"></span>
                            <span class="menu-text">Employee</span>
                        </a>
                    </li>
                    
                    <li class="menu-item">
                        <a href="{{ route('admin.client') }}"
                           class="menu-link waves-effect"
                           style="{{ $isClientMenuActive ? 'background-color: #fff5cc; color: #343a40;' : '' }}">
                              <span class="menu-icon"><img src="{{ asset('public/assets/images/public-relation.png') }}" alt="logo" class="logo-lg" height="20"></span>
                            <span class="menu-text">Client</span>
                        </a>
                    </li>
                    
                   
                    <li class="menu-item">
                        <a href="#menuRegistrationExpages" data-bs-toggle="collapse"
                           class="menu-link waves-effect"
                           style="{{ $isRegistrationActive ? 'background-color: #fff5cc; color: #343a40;' : '' }}">
                            <span class="menu-icon"><img src="{{ asset('public/assets/images/registration.png') }}" alt="logo" class="logo-lg" height="20"></span>
                            <span class="menu-text">Registration</span>
                            <span class="menu-arrow"></span>
                        </a>
                    
                        <div class="collapse {{ $isRegistrationActive ? 'show' : '' }}" id="menuRegistrationExpages">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="{{ route('admin.vatregistration') }}"
                                       class="menu-link submenu-link {{ request()->routeIs('admin.vatregistration') ? 'active' : '' }}">
                                        <span class="menu-text">VAT Registration</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{ route('admin.corporatetaxregistration') }}"
                                       class="menu-link submenu-link {{ request()->routeIs('admin.corporatetaxregistration') ? 'active' : '' }}">
                                        <span class="menu-text">CorporateTax Registration</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{ route('admin.customregistration') }}"
                                       class="menu-link submenu-link {{ request()->routeIs('admin.customregistration') ? 'active' : '' }}">
                                        <span class="menu-text">Custom Registration</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{ route('admin.goamlregistration') }}"
                                       class="menu-link submenu-link {{ request()->routeIs('admin.goamlregistration') ? 'active' : '' }}">
                                        <span class="menu-text">GoAml Registration</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    
                    <li class="menu-item">
                        <a href="#menuVatReturnExpages" data-bs-toggle="collapse"
                           class="menu-link waves-effect"
                           style="{{ $isVatFilingActive ? 'background-color: #fff5cc; color: #343a40;' : '' }}">
                             <span class="menu-icon"><img src="{{ asset('public/assets/images/cabinet.png') }}" alt="logo" class="logo-lg" height="20"></span>
                            <span class="menu-text">VAT Filing</span>
                            <span class="menu-arrow"></span>
                        </a>
                    
                        <div class="collapse {{ $isVatFilingActive ? 'show' : '' }}" id="menuVatReturnExpages">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="{{ route('admin.vatreturnfiling') }}"
                                       class="menu-link submenu-link {{ request()->routeIs('admin.vatreturnfiling') ? 'active' : '' }}">
                                        <span class="menu-text">VAT Return Filing</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="menu-item">
                        <a href="{{ route('admin.audit') }}" class="menu-link waves-effect" style="{{ $isAuditActive ? 'background-color: #fff5cc; color: #343a40;' : '' }}">
                                 <span class="menu-icon"><img src="{{ asset('public/assets/images/audit.png') }}" alt="logo" class="logo-lg" height="20"></span>
                            <span class="menu-text">Audit</span>
                        </a>
                    </li>
                    
                    <li class="menu-item">
                        <a href="#menuCorporateTaxExpages" data-bs-toggle="collapse"
                           class="menu-link waves-effect"
                           style="{{ $isCorporateTaxActive ? 'background-color: #fff5cc; color: #343a40;' : '' }}">
                          <span class="menu-icon"><img src="{{ asset('public/assets/images/tax.png') }}" alt="logo" class="logo-lg" height="20"></span>
                            <span class="menu-text">Corporate Tax</span>
                            <span class="menu-arrow"></span>
                        </a>
                    
                        <div class="collapse {{ $isCorporateTaxActive ? 'show' : '' }}" id="menuCorporateTaxExpages">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="{{ route('admin.ctreturnfiling') }}"
                                       class="menu-link submenu-link {{ request()->routeIs('admin.ctreturnfiling') ? 'active' : '' }}">
                                        <span class="menu-text">CT Return Filing</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    
                       </ul>
            </div>
        </div>

        <div class="page-content">
            <div class="navbar-custom">
                <div class="topbar">
                    
                   
                    <div class="topbar-menu d-flex align-items-center gap-lg-2 gap-1">


                        <div class="logo-box">
                            <!-- Brand Logo Light -->
                            <a href="{{ route('admin.dashboard') }}" class="logo-light">
                                <!--<img src="{{ asset('public/assets/images/logo-light.png') }}" alt="logo" class="logo-lg" height="20">-->
                                <!--<img src="{{ asset('public/assets/images/logo-sm.png') }}" alt="small logo" class="logo-sm" height="20">-->
                            </a>

                            <!-- Brand Logo Dark -->
                            <a href="{{ route('admin.dashboard') }}" class="logo-dark">
                                <img src="{{ asset('public/assets/images/logo-1.webp') }}" alt="dark logo" class="logo-lg" height="20">
                                <img src="{{ asset('public/assets/images/logo-sm.png') }}" alt="small logo" class="logo-sm" height="20">
                            </a>
                        </div>

                        <!-- Sidebar Menu Toggle Button -->
                        <button class="button-toggle-menu waves-effect waves-dark rounded-circle">
                            <i class="mdi mdi-menu"></i>
                        </button>
                    </div>

                    <ul class="topbar-menu d-flex align-items-center gap-2">

                        <li class="d-none d-md-inline-block">
                            <a class="nav-link waves-effect waves-dark" href="#" data-bs-toggle="fullscreen">
                                <i class="mdi mdi-fullscreen font-size-24"></i>
                            </a>
                        </li>

                        <li class="dropdown d-none">
                            <a class="nav-link dropdown-toggle waves-effect waves-dark arrow-none"
                                data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false"
                                aria-expanded="false">
                                <i class="mdi mdi-magnify font-size-24"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-animated dropdown-menu-end dropdown-lg p-0">
                                <form class="input-group p-3">
                                    <input type="text" class="form-control" placeholder="Search ..."
                                        aria-label="Recipient's username">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary rounded-start-0" type="submit"><i
                                                class="mdi mdi-magnify"></i></button>
                                    </div>
                                </form>
                            </div>
                        </li>



                        <li class="dropdown notification-list d-none">
                            <a class="nav-link dropdown-toggle waves-effect waves-dark arrow-none"
                                data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false"
                                aria-expanded="false">
                                <i class="mdi mdi-bell font-size-24"></i>
                                <span class="badge bg-danger rounded-circle noti-icon-badge">9</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated dropdown-lg py-0">
                                <div class="p-2 border-top-0 border-start-0 border-end-0 border-dashed border">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="m-0 font-size-16 fw-semibold"> Notification</h6>
                                        </div>
                                        <div class="col-auto">
                                            <a href="javascript: void(0);" class="text-dark text-decoration-underline">
                                                <small>Clear All</small>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="px-1" style="max-height: 300px;" data-simplebar>

                                    <h5 class="text-muted font-size-13 fw-normal mt-2">Today</h5>
                                    <!-- item-->

                                    <a href="javascript:void(0);"
                                        class="dropdown-item p-0 notify-item card unread-noti shadow-none mb-1">
                                        <div class="card-body">
                                            <span class="float-end noti-close-btn text-muted"><i
                                                    class="mdi mdi-close"></i></span>
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="notify-icon bg-primary">
                                                        <i class="mdi mdi-comment-account-outline"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 text-truncate ms-2">
                                                    <h5 class="noti-item-title fw-semibold font-size-14">Datacorp <small
                                                            class="fw-normal text-muted ms-1">1 min ago</small></h5>
                                                    <small class="noti-item-subtitle text-muted">Caleb Flakelar
                                                        commented on
                                                        Admin</small>
                                                </div>
                                            </div>
                                        </div>
                                    </a>

                                    <!-- item-->
                                    <a href="javascript:void(0);"
                                        class="dropdown-item p-0 notify-item card read-noti shadow-none mb-1">
                                        <div class="card-body">
                                            <span class="float-end noti-close-btn text-muted"><i
                                                    class="mdi mdi-close"></i></span>
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="notify-icon bg-info">
                                                        <i class="mdi mdi-account-plus"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 text-truncate ms-2">
                                                    <h5 class="noti-item-title fw-semibold font-size-14">Admin <small
                                                            class="fw-normal text-muted ms-1">1 hours ago</small></h5>
                                                    <small class="noti-item-subtitle text-muted">New user
                                                        registered</small>
                                                </div>
                                            </div>
                                        </div>
                                    </a>

                                    <h5 class="text-muted font-size-13 fw-normal mt-0">Yesterday</h5>

                                    <!-- item-->
                                    <a href="javascript:void(0);"
                                        class="dropdown-item p-0 notify-item card read-noti shadow-none mb-1">
                                        <div class="card-body">
                                            <span class="float-end noti-close-btn text-muted"><i
                                                    class="mdi mdi-close"></i></span>
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="notify-icon">
                                                        <img src="{{ asset('public/assets/images/users/avatar-2.jpg') }}"
                                                            class="img-fluid rounded-circle" alt="" />
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 text-truncate ms-2">
                                                    <h5 class="noti-item-title fw-semibold font-size-14">Cristina Pride
                                                        <small class="fw-normal text-muted ms-1">1 day ago</small></h5>
                                                    <small class="noti-item-subtitle text-muted">Hi, How are you? What
                                                        about our
                                                        next meeting</small>
                                                </div>
                                            </div>
                                        </div>
                                    </a>

                                    <h5 class="text-muted font-size-13 fw-normal mt-0">30 Dec 2021</h5>

                                    <!-- item-->
                                    <a href="javascript:void(0);"
                                        class="dropdown-item p-0 notify-item card read-noti shadow-none mb-1">
                                        <div class="card-body">
                                            <span class="float-end noti-close-btn text-muted"><i
                                                    class="mdi mdi-close"></i></span>
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="notify-icon bg-primary">
                                                        <i class="mdi mdi-comment-account-outline"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 text-truncate ms-2">
                                                    <h5 class="noti-item-title fw-semibold font-size-14">Datacorp</h5>
                                                    <small class="noti-item-subtitle text-muted">Caleb Flakelar
                                                        commented on
                                                        Admin</small>
                                                </div>
                                            </div>
                                        </div>
                                    </a>

                                    <!-- item-->
                                    <a href="javascript:void(0);"
                                        class="dropdown-item p-0 notify-item card read-noti shadow-none mb-1">
                                        <div class="card-body">
                                            <span class="float-end noti-close-btn text-muted"><i
                                                    class="mdi mdi-close"></i></span>
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="notify-icon">
                                                        <img src="{{ asset('public/assets/images/users/avatar-4.jpg') }}"
                                                            class="img-fluid rounded-circle" alt="" />
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 text-truncate ms-2">
                                                    <h5 class="noti-item-title fw-semibold font-size-14">Karen Robinson
                                                    </h5>
                                                    <small class="noti-item-subtitle text-muted">Wow ! this admin looks
                                                        good and
                                                        awesome design</small>
                                                </div>
                                            </div>
                                        </div>
                                    </a>

                                    <div class="text-center">
                                        <i class="mdi mdi-dots-circle mdi-spin text-muted h3 mt-0"></i>
                                    </div>
                                </div>

                                <!-- All-->
                                <a href="javascript:void(0);"
                                    class="dropdown-item text-center text-primary notify-item border-top border-light py-2">
                                    View All
                                </a>

                            </div>
                        </li>

                        <li class="dropdown">
                            <a class="nav-link dropdown-toggle nav-user me-0 "
                                data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false"
                                aria-expanded="false">
                                <img src="{{ asset('public/assets/images/users/avatar-1.jpg') }}" alt="user-image" class="rounded-circle">
                                
                                @php
                                    $admin = auth()->guard('admin')->user();
                                @endphp
                                
                                <span class="ms-1 d-none d-md-inline-block">
                                    {{ $admin->name ?? '' }} (Admin)
                                    <i class="mdi mdi-chevron-down"></i>
                                </span>
                                
                            </a>

                            <div class="dropdown-menu dropdown-menu-end profile-dropdown ">
                                <!-- item-->
                                <div class="dropdown-header noti-title">
                                    <h6 class="text-overflow m-0">Welcome !</h6>
                                </div>

                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item notify-item">
                                    <i data-lucide="user" class="font-size-16 me-2"></i>
                                    <span>My Account</span>
                                </a>

                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item notify-item">
                                    <i data-lucide="settings" class="font-size-16 me-2"></i>
                                    <span>Settings</span>
                                </a>

                                <!-- item-->
                                <a href="pages-lock-screen.html" class="dropdown-item notify-item d-none">
                                    <i data-lucide="lock" class="font-size-16 me-2"></i>
                                    <span>Lock Screen</span>
                                </a>

                                <div class="dropdown-divider"></div>
                                
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                                
                                <a href="javascript:void(0)" class="dropdown-item notify-item"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i data-lucide="log-out" class="font-size-16 me-2"></i>
                                    <span>Logout</span>
                                </a>


                            </div>
                        </li>

                    </ul>
                    
                    
                    
                    <!-- Success and Error Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    <script>
                        window.onload = function() {
                            const successMessage = document.querySelector('.alert-success');
                            const errorMessage = document.querySelector('.alert-danger');
                            
                            if (successMessage) {
                                setTimeout(function() {
                                    successMessage.style.display = 'none';
                                }, 5000); // Hide after 5 seconds
                            }
                
                            if (errorMessage) {
                                setTimeout(function() {
                                    errorMessage.style.display = 'none';
                                }, 5000); // Hide after 5 seconds
                            }
                        };
                    </script>
                    
                    
                    
                </div>
            </div>
            
            
            
            <style>
            
.app-menu .menu-item .menu-link:hover {
                    color: #343a40 !important;
                }
                .menu-link {
                    color: #343a40 !important;
                }
                .menu-item .menu-link[aria-expanded=true] {
                    color: #343a40 !important;
                }
                .menu-item a span:hover{
                    color:#343a40 !important;
                    }
                    
                      .navbar-custom .topbar li .nav-link.show {
    color:#495057 !important;
     background: transparent;
}

    .navbar-custom .topbar li .nav-link.show:hover{s
    color:#495057 !important;
     background: transparent;
}
.navbar-custom .topbar .nav-link:hover {
    color:#495057 !important;
    background: transparent;
}
.navbar-custom .topbar .nav-link:focus {
    color:#495057 !important;
    background: transparent;
}

.navbar-custom .topbar .nav-link:active {
    color:#495057 !important;
    background: transparent;
}

.main-menu,.navbar-custom,.navbar-custom .topbar {
    background-image: url({{ asset('public/assets/images/dashbg-2.png') }}) !important;
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
    

}


      </style>
            