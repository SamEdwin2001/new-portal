@include('layouts.header')
<style>
    :root{ --bg:#f7f9fc; --card-radius:16px; --shadow:0 2px 10px rgba(0,0,0,.05); }
    body{background:var(--bg);} .app{min-height:100vh; display:flex;}

    /* SIDEBAR */
    .sidebar{ width:265px; flex:0 0 265px; background:#fff; border-right:1px solid #edf2f7;
      position:sticky; top:0; height:100vh; padding:16px 14px; box-shadow:var(--shadow); }
    .brand{display:flex; align-items:center; gap:.65rem; font-weight:800; font-size:20px;}
    .brand .logo{width:36px;height:36px;border-radius:10px;background:#10b981;display:inline-flex;align-items:center;justify-content:center;color:#fff}
    .menu h6{color:#64748b; font-size:12px; margin:18px 10px 6px}
    .nav-link{ border-radius:12px; padding:.55rem .8rem; color:#0f172a; display:flex; align-items:center; gap:.6rem; font-weight:600; }
    .nav-link:hover{background:#f1f5f9} .nav-link.active{background:#e8fff4; color:#059669} .nav .bi{font-size:18px}
    @media (max-width: 991.98px){ .sidebar{position:fixed; left:0; top:0; transform:translateX(-100%); z-index:1045; height:100%; transition:transform .25s} .sidebar.show{transform:translateX(0)} }

    /* MAIN */
    .main{flex:1; min-width:0;}
    .topbar{ background:#fff; border-bottom:1px solid #edf2f7; position:sticky; top:0; z-index:1020; padding:10px 16px; }
    .card{ border-radius:var(--card-radius); box-shadow:var(--shadow); border:0; }
    .status{padding:4px 10px;border-radius:4px;font-size:12px;font-weight:700;color:#fff}
    .ontrack{background:#3f87fd}.delayed{background:#ef4444}.atrisk{background:#f59e0b}
    .progress{height:4px;border-radius:6px}
    .task-box{border-radius:15px;padding:20px;text-align:center;background:white}
    .task-box span{font-size:20px;font-weight:800;display:block}
    .blue div{background:white;color:#0284c7}.green{background:white;color:#16a34a}.red{background:white;color:#dc2626}

    /* Teams */
    .team-row{display:flex;align-items:center;gap:.75rem;padding:14px 6px;border-bottom:1px solid #eef2f6}
    .team-row:last-child{border-bottom:0}
    .avatar{width:40px;height:40px;border-radius:50%;object-fit:cover}
    .avatar-initial{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:#fff;background:#b78100}
    .team-name{font-weight:700}.team-role{font-size:12px;color:#6b7280}.team-tasks{margin-left:auto;color:#64748b;font-size:14px}

    /* AI + Budget */
    .ai-card{background:linear-gradient(320deg, #fde2e4 0%, #cbcaf4 70%); color:#fff; border-radius:16px}
    .ai-btn{background:#fff;border:0;color:#0f172a;font-weight:700;padding:8px 14px;border-radius:10px}
    .budget h2{font-size:38px;font-weight:800}
    .btn-soft{background-color: #fff5cc;color:#000;border:1px solid #d2f0da}
    .btn-outline-soft{border:1px solid #e5e7eb;background:#fff}
    .btn:hover {
    color: #000;
    background-color: #fff5cc;
    border-color: var(--bs-btn-hover-border-color);
    }
}






#cardtask{border-radius:16px;border:0;box-shadow:0 2px 10px rgba(0,0,0,.05)}
    .task-wrap{max-height:320px;overflow:auto;padding-right:6px}
    .task-item{padding:16px 6px;border-bottom:1px dashed #e5e7eb}
    .task-item:last-child{border-bottom:0}
    .badge-soft{
      font-weight:700;border-radius:8px;padding:.25rem .5rem;font-size:.75rem;
    }
    .badge-medium{background:#fde68a;color:#8a6d00;}
    .badge-low{background:#dcfce7;color:#097a34;}
    .badge-critical{background:#fed7aa;color:#b45309;}
    .btn-ghost{
      border:0;background:transparent;color:#64748b
    }
    .btn-ghost:hover{color:#0f172a}
    /* small screens */
    @media (max-width:576px){
      .task-item{padding:14px 0}
    }


    
    
    
    #cardtable{border-radius:16px;box-shadow:0 2px 10px rgba(0,0,0,.05);border:0}
 
    /* timeline */
    .timeline {position: relative; margin-left: 20px;}
    .timeline::before{
      content:""; position:absolute; left:0px; top:0; bottom:0;
      width:2px; background:#e5e7eb;   /* soft divider */
    }
    .tl-item{position:relative; padding-left:24px; margin-bottom:18px}
    .tl-dot{
      width:10px;height:10px;border-radius:50%;
      position:absolute; left:-4px; top:6px;
    }
    .tl-dot.success{background:#16a34a}
    .tl-dot.warning{background:#f59e0b}
    .tl-dot.danger{background:#ef4444}
    .tl-title{font-weight:600}
    .tl-time{font-size:12px;color:#6b7280}
 
    @media (max-width: 576px){
      .tl-title{font-size:14px}
    }
    #map .card{
        height:180px;
       border-radius: 15px;
    }
    
    .card-wrap{border-radius:16px;border:0;box-shadow:0 2px 10px rgba(0,0,0,.05)}
  .inner-card{
    border:1px solid #e9eef4;border-radius:16px;padding:18px;
    background:#fff;
  }
  .arrow-btn{
    width:34px;height:34px;border-radius:50%; border:0;
    background:#eef2f6; color:#6b7280; display:inline-flex;align-items:center;justify-content:center;
  }
  .join-btn{background-color: #fff5cc;border:0}
  .join-btn:hover{background-color: #fff5cc;}

.avatar-sm
Specificity: (0,1,0)
 {
    width: 2rem;
    height: 2rem;
}

 span img{
    border-radius: 50%;
    
  }

   span:hover{
   z-index: 2000;
    
  }
  
 td #tdpic{
     position: relative;
    right: 66px;
  }
  
    .status {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    color: #fff;
  }
  .ontrack { background-color: #28a745; }   /* Green */
  .delayed { background-color: #dc3545; }   /* Red */
  .atrisk { background-color: #fd7e14; }    /* Orange */
  .completed { background-color: #007bff; } /* Blue */

.card-gradient-1 {
    background: linear-gradient(320deg, #e8f5e9 0%, #ffffff 70%);
  }
  .card-gradient-2 {
    background: linear-gradient(320deg, #e0f7fa 0%, #ffffff 70%);
  }
  .card-gradient-3 {
    background: linear-gradient(320deg, #ffe6f0 0%, #ffffff 70%);
  }
  .card-gradient-4 {
    background: linear-gradient(320deg, #ede7f6 0%, #ffffff 70%);
  }
  </style>
</head>
<body>

<div class="app">
  <!-- ============ SIDEBAR (Dashboard only) ============ -->
 

  <!-- ============ MAIN ============ -->
  <main class="main">
    <!-- Topbar -->
    

    <div class="container-fluid py-4">
      <!-- Top Cards -->
    
                    
      

      <div class="row g-4">
        <!-- Active Projects + Teams -->
        <div class="col-lg-8">
             <div class="row align-items-center congrats-card"
                        style=" background: linear-gradient(320deg, #fff5cc 0%, #ffffff 70%);;  padding: 0px 15px; margin: 0px; margin-bottom: 25px;     box-shadow: 0 0.75rem 1.5rem rgba(18, 38, 63, 0.03);border-radius:16px;">
                        <div class="col-12 col-md-8 py-3 ">
    <h2>Congratulations Vijay!</h2>
    <p>
        We are delighted to celebrate your achievement. Your dedication, hard work, and perseverance 
        have truly paid off, setting a remarkable example for everyone around you. Wishing you continued 
        success and many more milestones ahead!
    </p>
</div>

                        <div class="col-12 col-md-4 mt-4 mt-md-0">
                            <img src="{{ asset('public/assets/images/businesswoman.png') }}" alt="Congratulations"
                                class="congrats-image mx-auto d-block" />
                        </div>
                    </div>
          <div class="card">
            <h5 class="" style="font-size: 1.09375rem;padding:10px;">Active Projects</h6>
            <div class="table-responsive">
              

<div class="container">
  <div class="row g-4">
    <!-- Card 1 -->
    <div class="col-md-6">
      <div class="card shadow-sm h-100 card-gradient-1">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <img src="{{ asset('public/assets/images/m-logo-1.png') }}" alt="Logo" width="42"/>
            <div class="ms-2">
              <div style="font-weight: bold;">Vijay Kumar</div>
              <div style="font-size: 0.85rem; color: gray;">(Tech Solutions Pvt Ltd)</div>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                 class="bi bi-three-dots-vertical" viewBox="0 0 16 16" style="font-size: 24px;">
              <path d="M9.5 13a1.5 1.5 0 1 1-3 0 
                       1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 
                       1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 
                       1.5 1.5 0 0 1 3 0"/> 
            </svg>
          </div>

          <div class="mb-2 p-2 border rounded"><i class="bi bi-telephone me-2"></i><strong>Calling:</strong> +91 96546 78654</div>
          <div class="mb-2 p-2 border rounded"><i class="bi bi-whatsapp me-2 text-success"></i><strong>WhatsApp:</strong> +91 98765 43210</div>
          <div class="mb-2 p-2 border rounded"><i class="bi bi-envelope me-2 text-primary"></i><strong>Client Mail:</strong> vijay@example.com</div>
          <div class="mb-2 p-2 border rounded"><i class="bi bi-buildings me-2 text-secondary"></i><strong>Company:</strong> Tech Solutions Pvt Ltd</div>

          <!-- New Fields -->
          <div class="mb-2 p-2 border rounded"><i class="bi bi-file-earmark-text me-2 text-warning"></i><strong>Client Document:</strong> Passport.pdf</div>
          <div class="mb-2 p-2 border rounded">
            <i class="bi bi-person-check me-2 text-info"></i>
            <strong>Lead From:</strong>
            <div class="form-check form-check-inline ms-2">
              <input class="form-check-input" type="checkbox" id="leadClient1" checked>
              <label class="form-check-label" for="leadClient1">Client</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="checkbox" id="leadTeam1">
              <label class="form-check-label" for="leadTeam1">Customer</label>
            </div>
          </div>
        </div>
      </div>
    </div>

     <!--Card 2 -->
    <!--<div class="col-md-6">-->
    <!--  <div class="card shadow-sm h-100 card-gradient-2">-->
    <!--    <div class="card-body">-->
    <!--      <div class="d-flex justify-content-between align-items-center mb-3">-->
    <!--        <img src="{{ asset('public/assets/images/m-logo-2.png') }}" alt="Logo" width="42"/>-->
    <!--        <div class="ms-2">-->
    <!--          <div style="font-weight: bold;">Priya Sharma</div>-->
    <!--          <div style="font-size: 0.85rem; color: gray;">(Creative Marketing Co.)</div>-->
    <!--        </div>-->
    <!--        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"-->
    <!--             class="bi bi-three-dots-vertical" viewBox="0 0 16 16" style="font-size: 24px;">-->
    <!--          <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0"/> -->
    <!--        </svg>-->
    <!--      </div>-->

    <!--      <div class="mb-2 p-2 border rounded"><i class="bi bi-telephone me-2"></i><strong>Calling:</strong> +91 87667 89076</div>-->
    <!--      <div class="mb-2 p-2 border rounded"><i class="bi bi-whatsapp me-2 text-success"></i><strong>WhatsApp:</strong> +91 91234 56789</div>-->
    <!--      <div class="mb-2 p-2 border rounded"><i class="bi bi-envelope me-2 text-primary"></i><strong>Client Mail:</strong> priya@example.com</div>-->
    <!--      <div class="mb-2 p-2 border rounded"><i class="bi bi-buildings me-2 text-secondary"></i><strong>Company:</strong> Creative Marketing Co.</div>-->

    <!--       New Fields -->
    <!--      <div class="mb-2 p-2 border rounded"><i class="bi bi-file-earmark-text me-2 text-warning"></i><strong>Client Document:</strong> PAN.pdf</div>-->
    <!--      <div class="mb-2 p-2 border rounded">-->
    <!--        <i class="bi bi-person-check me-2 text-info"></i>-->
    <!--        <strong>Lead From:</strong>-->
    <!--        <div class="form-check form-check-inline ms-2">-->
    <!--          <input class="form-check-input" type="checkbox" id="leadClient2">-->
    <!--          <label class="form-check-label" for="leadClient2">Client</label>-->
    <!--        </div>-->
    <!--        <div class="form-check form-check-inline">-->
    <!--          <input class="form-check-input" type="checkbox" id="leadTeam2" checked>-->
    <!--          <label class="form-check-label" for="leadTeam2">Customer</label>-->
    <!--        </div>-->
    <!--      </div>-->
    <!--    </div>-->
    <!--  </div>-->
    <!--</div>-->

     <!--Card 3 -->
    <!--<div class="col-md-6">-->
    <!--  <div class="card shadow-sm h-100 card-gradient-3">-->
    <!--    <div class="card-body">-->
    <!--      <div class="d-flex justify-content-between align-items-center mb-3">-->
    <!--        <img src="{{ asset('public/assets/images/m-logo-3.png') }}" alt="Logo" width="42"/>-->
    <!--        <div class="ms-2">-->
    <!--          <div style="font-weight: bold;">Arun Raj</div>-->
    <!--          <div style="font-size: 0.85rem; color: gray;">(Mobile Apps Ltd)</div>-->
    <!--        </div>-->
    <!--        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"-->
    <!--             class="bi bi-three-dots-vertical" viewBox="0 0 16 16" style="font-size: 24px;">-->
    <!--          <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0"/> -->
    <!--        </svg>-->
    <!--      </div>-->

    <!--      <div class="mb-2 p-2 border rounded"><i class="bi bi-telephone me-2"></i><strong>Calling:</strong> +91 90678 12543</div>-->
    <!--      <div class="mb-2 p-2 border rounded"><i class="bi bi-whatsapp me-2 text-success"></i><strong>WhatsApp:</strong> +91 90012 34567</div>-->
    <!--      <div class="mb-2 p-2 border rounded"><i class="bi bi-envelope me-2 text-primary"></i><strong>Client Mail:</strong> arun@example.com</div>-->
    <!--      <div class="mb-2 p-2 border rounded"><i class="bi bi-buildings me-2 text-secondary"></i><strong>Company:</strong> Mobile Apps Ltd</div>-->

    <!--       New Fields -->
    <!--      <div class="mb-2 p-2 border rounded"><i class="bi bi-file-earmark-text me-2 text-warning"></i><strong>Client Document:</strong> Aadhar.pdf</div>-->
    <!--      <div class="mb-2 p-2 border rounded">-->
    <!--        <i class="bi bi-person-check me-2 text-info"></i>-->
    <!--        <strong>Lead From:</strong>-->
    <!--        <div class="form-check form-check-inline ms-2">-->
    <!--          <input class="form-check-input" type="checkbox" id="leadClient3" checked>-->
    <!--          <label class="form-check-label" for="leadClient3">Client</label>-->
    <!--        </div>-->
    <!--        <div class="form-check form-check-inline">-->
    <!--          <input class="form-check-input" type="checkbox" id="leadTeam3">-->
    <!--          <label class="form-check-label" for="leadTeam3">Customer</label>-->
    <!--        </div>-->
    <!--      </div>-->
    <!--    </div>-->
    <!--  </div>-->
    <!--</div>-->

     <!--Card 4 -->
    <!--<div class="col-md-6">-->
    <!--  <div class="card shadow-sm h-100 card-gradient-4">-->
    <!--    <div class="card-body">-->
    <!--      <div class="d-flex justify-content-between align-items-center mb-3">-->
    <!--        <img src="{{ asset('public/assets/images/m-logo-4.png') }}" alt="Logo" width="42"/>-->
    <!--        <div class="ms-2">-->
    <!--          <div style="font-weight: bold;">Sneha Patel</div>-->
    <!--          <div style="font-size: 0.85rem; color: gray;">(Customer Care Pvt Ltd)</div>-->
    <!--        </div>-->
    <!--        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"-->
    <!--             class="bi bi-three-dots-vertical" viewBox="0 0 16 16" style="font-size: 24px;">-->
    <!--          <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0"/> -->
    <!--        </svg>-->
    <!--      </div>-->

    <!--      <div class="mb-2 p-2 border rounded"><i class="bi bi-telephone me-2"></i><strong>Calling:</strong> +91 89076 45879</div>-->
    <!--      <div class="mb-2 p-2 border rounded"><i class="bi bi-whatsapp me-2 text-success"></i><strong>WhatsApp:</strong> +91 93456 78901</div>-->
    <!--      <div class="mb-2 p-2 border rounded"><i class="bi bi-envelope me-2 text-primary"></i><strong>Client Mail:</strong> sneha@example.com</div>-->
    <!--      <div class="mb-2 p-2 border rounded"><i class="bi bi-buildings me-2 text-secondary"></i><strong>Company:</strong> Customer Care Pvt Ltd</div>-->

    <!--       New Fields -->
    <!--      <div class="mb-2 p-2 border rounded"><i class="bi bi-file-earmark-text me-2 text-warning"></i><strong>Client Document:</strong> License.pdf</div>-->
    <!--      <div class="mb-2 p-2 border rounded">-->
    <!--        <i class="bi bi-person-check me-2 text-info"></i>-->
    <!--        <strong>Lead From:</strong>-->
    <!--        <div class="form-check form-check-inline ms-2">-->
    <!--          <input class="form-check-input" type="checkbox" id="leadClient4">-->
    <!--          <label class="form-check-label" for="leadClient4">Client</label>-->
    <!--        </div>-->
    <!--        <div class="form-check form-check-inline">-->
    <!--          <input class="form-check-input" type="checkbox" id="leadTeam4" checked>-->
    <!--          <label class="form-check-label" for="leadTeam4">Customer</label>-->
    <!--        </div>-->
    <!--      </div>-->
    <!--    </div>-->
    <!--  </div>-->
    <!--</div>-->
    
    <table class="table align-middle">
        <thead class="table-light">
            <tr>
                <th>Customer Name</th>
                <th>Calling</th>
                <th>WhatsApp</th>
                <th>Client Mail ID</th>
                <th>Client Company Name</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Vijay Kumar</td>
                <td>+91 98765 43210</td>
                <td>+91 98765 43210</td>
                <td>vijay.kumar@example.com</td>
                <td style="font-size:16px;">TechSoft Solutions</td>
            </tr>
            <tr>
                <td>Satheesh</td>
                <td>+91 91234 56780</td>
                <td>+91 91234 56780</td>
                <td>anita.sharma@example.com</td>
                <td style="font-size:16px;">Creative Minds Pvt. Ltd.</td>
            </tr>
            <tr>
                <td>Judedishon</td>
                <td>+91 99887 76655</td>
                <td>+91 99887 76655</td>
                <td>rahul.mehta@example.com</td>
                <td style="font-size:16px;">NextGen Innovations</td>
            </tr>
            <tr>
                <td>Karthick</td>
                <td>+91 90909 80808</td>
                <td>+91 90909 80808</td>
                <td>pooja.nair@example.com</td>
                <td style="font-size:16px;">Bright Future Ltd.</td>
            </tr>
            <tr>
                <td>Singaravel</td>
                <td>+91 90123 45678</td>
                <td>+91 90123 45678</td>
                <td>arun.verma@example.com</td>
                <td style="font-size:16px;">Global Tech Corp</td>
            </tr>
        </tbody>
    </table>

  </div>
</div>







            </div>
            <div class="text-center p-3" ><a href="#" class="link-success fw-semibold ">View All Projects</a></div>
          </div>

          <!-- Teams -->
          <!--<div class="card p-3 mt-4">-->
          <!--  <h4 class="mb-2 p-2">Teams</h4>-->
          <!--  <div class="team-row">-->
          <!--    <img class="avatar" src="https://i.pravatar.cc/100?img=12" alt="">-->
          <!--    <div><div class="team-name">John Doe</div><div class="team-role">Project Manager</div></div>-->
          <!--    <div class="team-tasks">Tasks: 2 Assigned</div>-->
          <!--  </div>-->
          <!--  <div class="team-row">-->
          <!--    <div class="avatar-initial">DU</div>-->
          <!--    <div><div class="team-name">Jane Smith</div><div class="team-role">Developer</div></div>-->
          <!--    <div class="team-tasks">Tasks: 2 Assigned</div>-->
          <!--  </div>-->
          <!--  <div class="team-row">-->
          <!--    <img class="avatar" src="https://i.pravatar.cc/100?img=32" alt="">-->
          <!--    <div><div class="team-name">Emily Johnson</div><div class="team-role">Designer</div></div>-->
          <!--    <div class="team-tasks">Tasks: 3 Assigned</div>-->
          <!--  </div>-->
          <!--  <div class="team-row">-->
          <!--    <img class="avatar" src="https://i.pravatar.cc/100?img=5" alt="">-->
          <!--    <div><div class="team-name">Jitu Chauhan</div><div class="team-role">Designer</div></div>-->
          <!--    <div class="team-tasks">Tasks: 8 Assigned</div>-->
          <!--  </div>-->
          <!--  <div class="team-row">-->
          <!--    <img class="avatar" src="https://i.pravatar.cc/100?img=47" alt="">-->
          <!--    <div><div class="team-name">Anita Parmar</div><div class="team-role">Front End Developer</div></div>-->
          <!--    <div class="team-tasks">Tasks: 7 Assigned</div>-->
          <!--  </div>-->
          <!--      <div class="text-left p-3"><button  style="background-color: #fff5cc;" class="btn border">View All Projects</button></div>-->
          <!--</div>-->
          
          
          
          
          
  <!--        <div class="card p-3 p-sm-4" id="cardtable">-->
  <!--  <h5 class="mb-3 p-2">Activity Log</h5>-->
 
  <!--  <div class="timeline">-->
  <!--    <div class="tl-item">-->
  <!--      <span class="tl-dot success"></span>-->
  <!--      <div class="tl-title">Design phase completed by Alice.</div>-->
  <!--      <div class="tl-time">Jan 20, 2025 · 10:30 AM</div>-->
  <!--    </div>-->
 
  <!--    <div class="tl-item">-->
  <!--      <span class="tl-dot warning"></span>-->
  <!--      <div class="tl-title">Initial client presentation delivered by Bob.</div>-->
  <!--      <div class="tl-time">Jan 19, 2025 · 3:45 PM</div>-->
  <!--    </div>-->
 
  <!--    <div class="tl-item">-->
  <!--      <span class="tl-dot success"></span>-->
  <!--      <div class="tl-title">Resource allocation updated by Charlie.</div>-->
  <!--      <div class="tl-time">Jan 18, 2025 · 3:45 PM</div>-->
  <!--    </div>-->
 
  <!--    <div class="tl-item">-->
  <!--      <span class="tl-dot danger"></span>-->
  <!--      <div class="tl-title">Risk assessment review completed by Dana.</div>-->
  <!--      <div class="tl-time">Jan 17, 2025 · 3:45 PM</div>-->
  <!--    </div>-->
 
  <!--    <div class="tl-item">-->
  <!--      <span class="tl-dot success"></span>-->
  <!--      <div class="tl-title">New milestone added by Eve.</div>-->
  <!--      <div class="tl-time">Jan 16, 2025 · 3:45 PM</div>-->
  <!--    </div>-->
 
  <!--    <div class="tl-item">-->
  <!--      <span class="tl-dot warning"></span>-->
  <!--      <div class="tl-title">New milestone added by Eve.</div>-->
  <!--      <div class="tl-time">Jan 15, 2025 · 3:45 PM</div>-->
  <!--    </div>-->
  <!--  </div>-->
 
  <!--  <div class="mt-3">-->
  <!--    <a href="#" class="btn btn-light border"  style="background-color: #fff5cc;">View Full Log</a>-->
  <!--  </div>-->
    
  <!--</div>-->
  
  
  <!--<div class="card p-3 p-sm-4" id="cardtask">-->
  <!--  <h5 class="mb-3 p-2">My Task</h5>-->
 
  <!--  <div class="task-wrap">-->
      <!-- Task 1 -->
  <!--    <div class="task-item d-flex align-items-start gap-2">-->
  <!--      <input class="form-check-input mt-1" type="checkbox" aria-label="Create project plan">-->
  <!--      <div class="flex-grow-1">-->
  <!--        <div class="d-flex align-items-center gap-2 flex-wrap">-->
  <!--          <span>Create project plan</span>-->
  <!--          <span class="badge-soft badge-medium">Medium</span>-->
  <!--        </div>-->
  <!--      </div>-->
  <!--      <button class="btn-ghost" aria-label="More"><span class="fs-5">⋮</span></button>-->
  <!--    </div>-->
 
      <!-- Task 2 -->
  <!--    <div class="task-item d-flex align-items-start gap-2">-->
  <!--      <input class="form-check-input mt-1" type="checkbox" aria-label="Update team assignments">-->
  <!--      <div class="flex-grow-1">-->
  <!--        <div class="d-flex align-items-center gap-2 flex-wrap">-->
  <!--          <span>Update team assignments</span>-->
  <!--          <span class="badge-soft badge-low">Low</span>-->
  <!--        </div>-->
  <!--      </div>-->
  <!--      <button class="btn-ghost" aria-label="More"><span class="fs-5">⋮</span></button>-->
  <!--    </div>-->
 
      <!-- Task 3 -->
  <!--    <div class="task-item d-flex align-items-start gap-2">-->
  <!--      <input class="form-check-input mt-1" type="checkbox" aria-label="Prepare project budget">-->
  <!--      <div class="flex-grow-1">-->
  <!--        <div class="d-flex align-items-center gap-2 flex-wrap">-->
  <!--          <span>Prepare project budget</span>-->
  <!--          <span class="badge-soft badge-critical">Critical</span>-->
  <!--        </div>-->
  <!--      </div>-->
  <!--      <button class="btn-ghost" aria-label="More"><span class="fs-5">⋮</span></button>-->
  <!--    </div>-->
 
      <!-- Task 4 -->
  <!--    <div class="task-item d-flex align-items-start gap-2">-->
  <!--      <input class="form-check-input mt-1" type="checkbox" aria-label="Dasher UI Figma Design">-->
  <!--      <div class="flex-grow-1">-->
  <!--        <div class="d-flex align-items-center gap-2 flex-wrap">-->
  <!--          <span>Dasher UI Figma Design</span>-->
  <!--          <span class="badge-soft badge-low">Low</span>-->
  <!--        </div>-->
  <!--      </div>-->
  <!--      <button class="btn-ghost" aria-label="More"><span class="fs-5">⋮</span></button>-->
  <!--    </div>-->
 
      <!-- Task 5 -->
  <!--    <div class="task-item d-flex align-items-start gap-2">-->
  <!--      <input class="form-check-input mt-1" type="checkbox" aria-label="Dasher UI Bootstrap Development">-->
  <!--      <div class="flex-grow-1">-->
  <!--        <div class="d-flex align-items-center gap-2 flex-wrap">-->
  <!--          <span>Dasher UI Bootstrap Development</span>-->
  <!--          <span class="badge-soft badge-low">Low</span>-->
  <!--        </div>-->
  <!--      </div>-->
  <!--      <button class="btn-ghost" aria-label="More"><span class="fs-5">⋮</span></button>-->
  <!--    </div>-->
     
  <!--    <div class="task-item d-flex align-items-start gap-2">-->
  <!--      <input class="form-check-input mt-1" type="checkbox" aria-label="Dasher UI Bootstrap Development">-->
  <!--      <div class="flex-grow-1">-->
  <!--        <div class="d-flex align-items-center gap-2 flex-wrap">-->
  <!--          <span>Dasher UI Bootstrap Development</span>-->
  <!--          <span class="badge-soft badge-low">Low</span>-->
  <!--        </div>-->
  <!--      </div>-->
  <!--      <button class="btn-ghost" aria-label="More"><span class="fs-5">⋮</span></button>-->
  <!--    </div>-->
 
  <!--    <div class="task-item d-flex align-items-start gap-2">-->
  <!--      <input class="form-check-input mt-1" type="checkbox" aria-label="Dasher UI Bootstrap Development">-->
  <!--      <div class="flex-grow-1">-->
  <!--        <div class="d-flex align-items-center gap-2 flex-wrap">-->
  <!--          <span>Dasher UI Bootstrap Development</span>-->
  <!--          <span class="badge-soft badge-low">Low</span>-->
  <!--        </div>-->
  <!--      </div>-->
  <!--      <button class="btn-ghost" aria-label="More"><span class="fs-5">⋮</span></button>-->
  <!--    </div>-->
  <!--  </div>-->
 
  <!--  <div class="pt-2" >-->
  <!--    <a href="#" class="btn btn-light border"  style="background-color: #fff5cc;">View Full Log</a>-->
  <!--  </div>-->
  <!--</div>-->
  
        </div>

        <!-- Right column -->
        <div class="col-lg-4">
            
            
            
            
            
            
            
            
          
      <div class="row">
                        <div class="col-lg-6 col-xl-6" id="map">
                            <div class="card" style="background:linear-gradient(320deg, #e8f5e9 0%, #ffffff 70%);">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                           <div class="d-flex justify-content-between  align-items-center pb-3">
                                               <img src="{{ asset('public/assets/images/m-logo-1.png') }}" alt="Congratulations" width="42"/>
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16" style="font-size: 24px; height: 24px; width: 24px;">
  <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0"/> 
</svg>
                                                  
                                           </div>
                                           <p class="mb-1">Profit</p>
                                            <span class="h3 mb-0"> $12,628 </span>
                                            <span class="text-success d-flex align-center gap-1 text-sm pt-2"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-up" viewBox="0 0 16 16" style=" height: 18px;">
  <path fill-rule="evenodd" d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5"/>
</svg>76%</span>
                                        </div>
                                        <!--<div class="col-auto">-->
                                        <!--    <span class="badge badge-soft-success">+7.5%</span>-->
                                        <!--</div>-->
                                    </div> <!-- end row -->

                                    <!--<div id="sparkline1" class="mt-3"></div>-->
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col-->

                        <div class="col-lg-6 col-xl-6" id="map">
                            <div class="card" style="background:linear-gradient(320deg, #e0f7fa 0%, #ffffff 70%);">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                           <div class="d-flex justify-content-between  align-items-center pb-3">
                                               <img src="{{ asset('public/assets/images/m-logo-2.png') }}" alt="Congratulations" width="42"/>
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16" style="font-size: 24px; height: 24px; width: 24px;">
  <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0"/> 
</svg>
                                                  
                                           </div>
                                           <p class="mb-1">Sales</p>
                                            <span class="h3 mb-0"> $4,679</span>
                                            <span class="text-success d-flex align-center gap-1 text-sm pt-2"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-up" viewBox="0 0 16 16" style=" height: 18px;">
  <path fill-rule="evenodd" d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5"/>
</svg>34%</span>
                                        </div>
                                        <!--<div class="col-auto">-->
                                        <!--    <span class="badge badge-soft-danger">-24.5%</span>-->
                                        <!--</div>-->
                                    </div> <!-- end row -->

                                    <!--<div id="sparkline2" class="mt-3"></div>-->
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col-->

                        <div class="col-lg-6 col-xl-6" id="map">
                            <div class="card" style="background:linear-gradient(320deg, #ffe6f0 0%, #ffffff 70%);">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                           <div class="d-flex justify-content-between  align-items-center pb-3">
                                               <img src="{{ asset('public/assets/images/m-logo-3.png') }}" alt="Congratulations" width="42"/>
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16" style="font-size: 24px; height: 24px; width: 24px;">
  <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0"/> 
</svg>
                                                  
                                           </div>
                                           <p class="mb-1">Payments</p>
                                            <span class="h3 mb-0">$7,679 </span>
                                            <span class="text-success d-flex align-center gap-1 text-sm pt-2"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-up" viewBox="0 0 16 16" style=" height: 18px;">
  <path fill-rule="evenodd" d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5"/>
</svg>87%</span>
                                        </div>
                                        <!--<div class="col-auto">-->
                                        <!--    <span class="badge badge-soft-success">+3.5%</span>-->
                                        <!--</div>-->
                                    </div> <!-- end row -->

                                    <!--<div id="sparkline3" class="mt-3"></div>-->
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col-->

                        <div class="col-lg-6 col-xl-6" id="map">
                            <div class="card" style="background:linear-gradient(320deg, #ede7f6 0%, #ffffff 70%);">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                           <div class="d-flex justify-content-between  align-items-center pb-3">
                                               <img src="{{ asset('public/assets/images/m-logo-4.png') }}" alt="Congratulations" width="42"/>
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16" style="font-size: 24px; height: 24px; width: 24px;">
  <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0"/> 
</svg>
                                                  
                                           </div>
                                           <p class="mb-1">Transactions</p>
                                            <span class="h3 mb-0"> $2,876 </span>
                                            <span class="text-success d-flex align-center gap-1 text-sm pt-2"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-up" viewBox="0 0 16 16" style=" height: 18px;">
  <path fill-rule="evenodd" d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5"/>
</svg>76%</span>
                                        </div>
                                    </div> <!-- end row -->

                                    
                                </div> 
                            </div> 
                        </div> 
                    </div>
      
      
      
      
      
      
      
      
      
      
      
      
          <!-- Task Progress -->
    <!--      <div class="card p-3 mb-4">-->
    <!--        <h5>Task Progress</h5>-->
    <!--        <h2>64%</h2>-->
    <!--        <div class="progress mb-1">-->
    <!--          <div class="progress-bar bg-info" style="width:24%"></div>-->
    <!--          <div class="progress-bar bg-success" style="width:35%"></div>-->
    <!--          <div class="progress-bar bg-danger" style="width:41%"></div>-->
    <!--        </div>-->
    <!--        <div class="d-flex justify-content-between text-muted small mb-3">-->
    <!--          <span>24%</span><span>35%</span><span>41%</span>-->
    <!--        </div>-->
    <!--        <div class="row g-2 " style="background:rgb(248, 249, 250);padding: 10px;">-->
    <!--          <div class="col-4"><div class="task-box blue"><div style="background: #cafdf5; border-radius: 50%;-->
    <!--padding: 14px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle" viewBox="0 0 16 16"> <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/> <path d="m10.97 4.97-.02.022-3.473 4.425-2.093-2.094a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05"/> </svg></div><span>8</span><p style="font-size:10px;margin:0">Completed</p></div></div>-->
              
    <!--           <div class="col-4"><div class="task-box blue"><div style="background: #d3fcd2; border-radius: 50%;-->
    <!--padding: 14px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle" viewBox="0 0 16 16"> <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/> <path d="m10.97 4.97-.02.022-3.473 4.425-2.093-2.094a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05"/> </svg></div><span>8</span><p style="font-size:10px;margin:0">Completed</p></div></div>-->
              
    <!--          <div class="col-4"><div class="task-box blue"><div style="background: #ffe9d5; border-radius: 50%;-->
    <!--padding: 14px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle" viewBox="0 0 16 16"> <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/> <path d="m10.97 4.97-.02.022-3.473 4.425-2.093-2.094a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05"/> </svg></div><span>8</span><p style="font-size:10px;margin:0">Completed</p></div></div>-->
    <!--        </div>-->
    <!--      </div>-->

          <!-- AI card -->
    <!--      <div class="ai-card p-4 mb-4 d-flex flex-column gap-3">-->
              
    <!--          <div class="d-flex align-items-center justify-content-between">-->
    <!--        <div><h5 style="font-size:22px;margin-bottom: 12px;">How AI assist<br>will<br>help you ?</h5>-->
    <!--        <button class="ai-btn align-self-start">Start AI</button></div>-->
             
             
    <!--         <div><img src="{{ asset('public/assets/images/dasher-ai .png') }} " width="120"   height="120px"-->
    <!--style="object-fit: cover;" alt="Congratulations"></div>-->
    <!--         </div>-->
            
    <!--      </div>-->

          <!-- Budget -->
          <!--<div class="card p-3 budget">-->
          <!--  <h5>Project Budget</h5>-->
          <!--  <div class="text-muted small mb-2">Budget Allocation Overview:</div>-->
          <!--  <h3 style="font-size:28px">$50,000</h3>-->
          <!--  <div class="d-flex justify-content-between my-2">-->
          <!--    <span class="text-muted">Spent:</span><strong>$35,000</strong>-->
          <!--  </div>-->
          <!--  <div class="d-flex justify-content-between mb-3">-->
          <!--    <span class="text-muted">Remaining:</span><strong>$15,000</strong>-->
          <!--  </div>-->
          <!--  <div class="d-flex gap-2">-->
          <!--    <button class="btn btn-soft w-50">Add Budget</button>-->
          <!--    <button class="btn btn-outline-soft w-50"  style="background-color: #fff5cc;">View Details</button>-->
          <!--  </div>-->
          <!--</div>-->
          
  <!--        <div class="card card-wrap p-3 p-sm-4">-->
  <!--  <div class="d-flex align-items-center justify-content-between mb-3">-->
  <!--    <h5 class="mb-0">Upcoming Meetings</h5>-->
  <!--    <div class="d-flex gap-2">-->
  <!--      <button class="arrow-btn" aria-label="Previous"><i class="bi bi-chevron-left"></i></button>-->
  <!--      <button class="arrow-btn" aria-label="Next"><i class="bi bi-chevron-right"></i></button>-->
  <!--    </div>-->
  <!--  </div>-->
 
    <!-- Meeting card -->
  <!--  <div class="inner-card">-->
  <!--    <h4 class="mb-2" style="font-size:21px">Project Kickoff</h4>-->
  <!--    <div class="text-muted mb-3 small">-->
  <!--      <span>Jan 25, 2025</span>-->
  <!--      <span class="mx-2">•</span>-->
  <!--      <span>10:00 AM</span>-->
  <!--    </div>-->
 
  <!--    <div class="d-flex align-items-center gap-2 mb-4">-->
  <!--      <span class="text-white bg-primary" style="padding-left:5px;padding-right:5px;border-radius:50%"><i class="bi bi-camera-video-fill "></i></span>-->
  <!--      <span class="fw-medium">Zoom</span>-->
  <!--    </div>-->
 
  <!--    <button class="btn join-btn w-100 text-dark fw-semibold">Join</button>-->
  <!--  </div>-->
  <!--</div>-->
        </div>
      </div>

    </div> <!-- /container -->
  </main>
</div>

         
@include('layouts.footer')
