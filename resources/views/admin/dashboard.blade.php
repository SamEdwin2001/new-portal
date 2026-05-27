@include('layouts.admin.header')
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
                        <div class="col-12 col-md-8 py-3">
    <h2>Welcome, Guru👋</h2>
    <p>
        We're glad to see you again! Here’s a quick overview of your dashboard —  
        track your progress, manage tasks, and stay updated with the latest activities.  
        Let’s make today productive.
    </p>
</div>

                        <div class="col-12 col-md-4 mt-4 mt-md-0">
                            <img src="{{ asset('public/assets/images/businesswoman.png') }}" alt="Congratulations"
                                class="congrats-image mx-auto d-block" />
                        </div>
                    </div>
          <div class="card">
            <h5 class="mb-2" style="font-size: 1.09375rem;padding:10px;">Registration</h6>
            <div class="table-responsive">
                
<!--<table class="table align-middle">-->
<!--  <thead class="table-light">-->
<!--    <tr>-->
<!--      <th>Team Leader</th>-->
<!--      <th>Team Member</th>-->
<!--      <th>Lead</th>-->
<!--      <th>Profile</th>-->
<!--      <th>Actions</th>-->
<!--    </tr>-->
<!--  </thead>-->
<!--  <tbody>-->
<!--    <tr>-->
<!--      <td>Guru<br><small class="text-muted">Sales Manager</small></td>-->
<!--      <td>3</td>-->
<!--      <td>10</td>-->
<!--      <td>-->
<!--        <div id="tdpic">-->
<!--          <span style="position: relative;left: 73px;">-->
<!--            <img src="{{ asset('public/assets/images/tabler-1.jpg') }}" width="30" alt="">-->
<!--          </span>-->
<!--        </div>-->
<!--      </td>-->
<!--      <td style="font-size:26px;cursor:pointer">⋮</td>-->
<!--    </tr>-->

<!--    <tr>-->
<!--      <td>Karthi<br><small class="text-muted">Sales Manager</small></td>-->
<!--      <td>7</td>-->
<!--      <td>12</td>-->
<!--      <td>-->
<!--        <div id="tdpic">-->
<!--          <span style="position: relative;left: 73px;">-->
<!--            <img src="{{ asset('public/assets/images/tabler-1.jpg') }}" width="30" alt="">-->
<!--          </span>-->
<!--        </div>-->
<!--      </td>-->
<!--      <td style="font-size:26px;cursor:pointer">⋮</td>-->
<!--    </tr>-->

<!--    <tr>-->
<!--      <td>Vikram<br><small class="text-muted">Tech Lead</small></td>-->
<!--      <td>5</td>-->
<!--      <td>8</td>-->
<!--      <td>-->
<!--        <div id="tdpic">-->
<!--          <span style="position: relative;left: 73px;">-->
<!--            <img src="{{ asset('public/assets/images/tabler-1.jpg') }}" width="30" alt="">-->
<!--          </span>-->
<!--        </div>-->
<!--      </td>-->
<!--      <td style="font-size:26px;cursor:pointer">⋮</td>-->
<!--    </tr>-->

<!--    <tr>-->
<!--      <td>Saranya<br><small class="text-muted">Project Manager</small></td>-->
<!--      <td>7</td>-->
<!--      <td>15</td>-->
<!--      <td>-->
<!--        <div id="tdpic">-->
<!--          <span style="position: relative;left: 73px;">-->
<!--            <img src="{{ asset('public/assets/images/tabler-1.jpg') }}" width="30" alt="">-->
<!--          </span>-->
<!--        </div>-->
<!--      </td>-->
<!--      <td style="font-size:26px;cursor:pointer">⋮</td>-->
<!--    </tr>-->

<!--    <tr>-->
<!--      <td>Praveen<br><small class="text-muted">Operations Head</small></td>-->
<!--      <td>18</td>-->
<!--      <td>20</td>-->
<!--      <td>-->
<!--        <div id="tdpic">-->
<!--          <span style="position: relative;left: 73px;">-->
<!--            <img src="{{ asset('public/assets/images/tabler-1.jpg') }}" width="30" alt="">-->
<!--          </span>-->
<!--        </div>-->
<!--      </td>-->
<!--      <td style="font-size:26px;cursor:pointer">⋮</td>-->
<!--    </tr>-->
<!--  </tbody>-->
<!--</table>-->


<table class="table align-middle small">
  <thead class="table-light">
    <tr>
      <th>Team Leader</th>
      <th>Team Members</th>
      <th>Yearly Conversion</th>
      <th>This Month Conversion</th>
      <th>Yesterday Conversion</th>
      <th>Today Conversion</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td style="white-space: nowrap;">
        <!-- ✅ Make Guru clickable -->
        <span style="cursor:pointer; color:#0d6efd; font-weight:600;"
              data-bs-toggle="modal" data-bs-target="#guruModal">
          Guru
        </span><br>
        <small class="text-muted">(Sales Manager)</small>
      </td>
      <td>12</td>
      <td>320</td>
      <td>76</td>
      <td>10</td>
      <td>3</td>
      <td>
        <!-- ✅ Dropdown Action -->
        <div class="dropdown">
  <span style="font-size:22px;cursor:pointer" 
        data-bs-toggle="dropdown" aria-expanded="false">⋮</span>
  <ul class="dropdown-menu">
    <li>
      <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#sourceModal">
        View
      </a>
    </li>
    <li><a class="dropdown-item" href="#">Edit</a></li>
    <li><a class="dropdown-item text-danger" href="#">Delete</a></li>
  </ul>
</div>

      </td>
    </tr>

    <tr>
      <td style="white-space: nowrap;">
        <span>Karthi</span><br>
        <small class="text-muted">(Sales Manager)</small>
      </td>
      <td>9</td>
      <td>280</td>
      <td>48</td>
      <td>12</td>
      <td>7</td>
      <td style="font-size:22px;cursor:pointer">⋮</td>
    </tr>

    <tr>
      <td style="white-space: nowrap;">
        <span>Vikram</span><br>
        <small class="text-muted">(Tech Lead)</small>
      </td>
      <td>6</td>
      <td>210</td>
      <td>31</td>
      <td>8</td>
      <td>5</td>
      <td style="font-size:22px;cursor:pointer">⋮</td>
    </tr>

    <tr>
      <td style="white-space: nowrap;">
        <span>Saranya</span><br>
        <small class="text-muted">(Project Manager)</small>
      </td>
      <td>8</td>
      <td>260</td>
      <td>45</td>
      <td>15</td>
      <td>7</td>
      <td style="font-size:22px;cursor:pointer">⋮</td>
    </tr>

    <tr>
      <td style="white-space: nowrap;">
        <span>Praveen</span><br>
        <small class="text-muted">(Operations Head)</small>
      </td>
      <td>15</td>
      <td>300</td>
      <td>21</td>
      <td>20</td>
      <td>18</td>
      <td style="font-size:22px;cursor:pointer">⋮</td>
    </tr>
  </tbody>
</table>

<div class="modal fade" id="sourceModal" tabindex="-1" aria-labelledby="sourceModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="sourceModalLabel">Source Conversions</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <!-- Chart Container -->
        <canvas id="sourceChart" height="120"></canvas>

        <!-- Table Below Chart -->
        <table class="table table-bordered mt-4">
          <thead class="table-light">
            <tr>
              <th>Source</th>
              <th>Conversions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>WhatsApp</td>
              <td id="whatsappCount">120</td>
            </tr>
            <tr>
              <td>Facebook</td>
              <td id="facebookCount">90</td>
            </tr>
            <tr>
              <td>Instagram</td>
              <td id="instagramCount">60</td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  // Sample data
  const whatsapp = 120;
  const facebook = 90;
  const instagram = 60;

  // Update table counts
  document.getElementById("whatsappCount").textContent = whatsapp;
  document.getElementById("facebookCount").textContent = facebook;
  document.getElementById("instagramCount").textContent = instagram;

  // Bar Chart
  const ctx = document.getElementById("sourceChart").getContext("2d");
  new Chart(ctx, {
    type: "bar",
    data: {
      labels: ["WhatsApp", "Facebook", "Instagram"],
      datasets: [{
        label: "Conversions",
        data: [whatsapp, facebook, instagram],
        backgroundColor: ["#25D366", "#1877F2", "#E4405F"]
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false }
      },
      scales: {
        y: { beginAtZero: true }
      }
    }
  });
});
</script>

<!-- Guru Modal -->
<div class="modal fade" id="guruModal" tabindex="-1" aria-labelledby="guruModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="guruModalLabel">Team Members - Guru (Sales Manager)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <!-- Inner Table -->
        <table class="table table-bordered">
          <thead class="table-light">
            <tr>
              <th>Member Name</th>
              <th>Yearly Conversion</th>
              <th>This Month</th>
              <th>Yesterday</th>
              <th>Today</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Arun</td>
              <td>30</td>
              <td>8</td>
              <td>1</td>
              <td>0</td>
            </tr>
            <tr>
              <td>Priya</td>
              <td>25</td>
              <td>6</td>
              <td>2</td>
              <td>1</td>
            </tr>
            <tr>
              <td>Ramesh</td>
              <td>22</td>
              <td>5</td>
              <td>1</td>
              <td>0</td>
            </tr>
            <tr>
              <td>Ram</td>
              <td>12</td>
              <td>5</td>
              <td>1</td>
              <td>2</td>
            </tr>
            <tr>
              <td>Rajesh</td>
              <td>32</td>
              <td>7</td>
              <td>18</td>
              <td>8</td>
            </tr>
            <tr>
              <td>Vijay</td>
              <td>45</td>
              <td>17</td>
              <td>9</td>
              <td>2</td>
            </tr>
            <tr>
              <td>Satheesh</td>
              <td>39</td>
              <td>9</td>
              <td>11</td>
              <td>12</td>
            </tr>
            <tr>
              <td>Jude</td>
              <td>21</td>
              <td>5</td>
              <td>1</td>
              <td>3</td>
            </tr>
            <tr>
              <td>Hari</td>
              <td>22</td>
              <td>6</td>
              <td>1</td>
              <td>1</td>
            </tr>
            <tr>
              <td>Ajay</td>
              <td>9</td>
              <td>3</td>
              <td>1</td>
              <td>0</td>
            </tr>
            <tr>
              <td>John</td>
              <td>32</td>
              <td>5</td>
              <td>3</td>
              <td>1</td>
            </tr>
            <tr>
              <td>Ramesh</td>
              <td>22</td>
              <td>5</td>
              <td>1</td>
              <td>0</td>
            </tr>
            <!-- add more members -->
          </tbody>
        </table>

      </div>
    </div>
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
                                           <p class="mb-1">Registration Counts</p>
                                            <span class="h3 mb-0"> 52 </span>
<!--                                            <span class="text-success d-flex align-center gap-1 text-sm pt-2"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-up" viewBox="0 0 16 16" style=" height: 18px;">-->
<!--  <path fill-rule="evenodd" d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5"/>-->
<!--</svg>76%</span>-->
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
                                           <p class="mb-1">VAT Filling Counts</p>
                                            <span class="h3 mb-0"> 43 </span>
<!--                                            <span class="text-success d-flex align-center gap-1 text-sm pt-2"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-up" viewBox="0 0 16 16" style=" height: 18px;">-->
<!--  <path fill-rule="evenodd" d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5"/>-->
<!--</svg>34%</span>-->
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
                                           <p class="mb-1">CT Filling Counts</p>
                                            <span class="h3 mb-0"> 89 </span>
<!--                                            <span class="text-success d-flex align-center gap-1 text-sm pt-2"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-up" viewBox="0 0 16 16" style=" height: 18px;">-->
<!--  <path fill-rule="evenodd" d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5"/>-->
<!--</svg>87%</span>-->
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
                                           <p class="mb-1">Accounting & Book Keeping</p>
                                            <span class="h3 mb-0"> 23 </span>
<!--                                            <span class="text-success d-flex align-center gap-1 text-sm pt-2"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-up" viewBox="0 0 16 16" style=" height: 18px;">-->
<!--  <path fill-rule="evenodd" d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5"/>-->
<!--</svg>76%</span>-->
                                        </div>
                                    </div> <!-- end row -->

                                    
                                </div> 
                            </div> 
                        </div>
                        
                        <div class="col-lg-6 col-xl-6">
    <div class="card" style="background:linear-gradient(320deg, #e6f7ff 0%, #ffffff 70%);">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col">
                   <div class="d-flex justify-content-between align-items-center pb-3">
                       <img src="{{ asset('public/assets/images/m-logo-2.png') }}" alt="Business Setup" width="42"/>
                       <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" 
                            class="bi bi-three-dots-vertical" viewBox="0 0 16 16" 
                            style="font-size: 24px; height: 24px; width: 24px;">
                          <path d="M9.5 13a1.5 1.5 0 1 1-3 0 
                                   1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 
                                   1.5 1.5 0 0 1 3 0m0-5a1.5 1.5 0 1 1-3 0 
                                   1.5 1.5 0 0 1 3 0"/>
                       </svg>
                   </div>
                   <p class="mb-1">Business Setup</p>
                   <span class="h3 mb-0"> 42 </span>
                   <!--<span class="text-success d-flex align-center gap-1 text-sm pt-2">
                       <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" 
                            class="bi bi-arrow-up" viewBox="0 0 16 16" style="height: 18px;">
                          <path fill-rule="evenodd" 
                                d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 
                                   3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 
                                   0 0 0-.708 0l-4 4a.5.5 0 1 0 
                                   .708.708L7.5 2.707V14.5a.5.5 
                                   0 0 0 .5.5"/>
                       </svg>75%</span>-->
                </div>
            </div> <!-- end row -->
        </div> <!-- end card-body-->
    </div> <!-- end card-->
</div> <!-- end col-->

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
    
    <div class="card p-3 mb-4">
  <h5 class="mb-3">Task Progress</h5>

  <div class="row g-2" style="background:rgb(248, 249, 250);padding:10px;">
    <div class="col-12">
      <table class="table table-sm align-middle mb-0">
        <thead class="table-light small">
          <tr>
            <th>Team Leader</th>
            <th>Team Member</th>
            <th>Lead</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Guru<br><small class="text-muted">(Sales Manager)</small></td>
            <td>3</td>
            <td>10</td>
            <td style="font-size:20px;cursor:pointer">⋮</td>
          </tr>
          <tr>
            <td>Karthi<br><small class="text-muted">(Sales Manager)</small></td>
            <td>7</td>
            <td>12</td>
            <td style="font-size:20px;cursor:pointer">⋮</td>
          </tr>
          <tr>
            <td>Vikram<br><small class="text-muted">(Tech Lead)</small></td>
            <td>8</td>
            <td>8</td>
            <td style="font-size:20px;cursor:pointer">⋮</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>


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

         
@include('layouts.admin.footer')
