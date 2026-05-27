@include('layouts.employee.header')

            <div class="px-3">
                <!-- Start Content-->
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="py-3 py-lg-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <h4 class="page-title mb-0">Dashboard</h4>
                            </div>
                            <div class="col-lg-6">
                                <div class="d-none d-lg-block">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row">
                        <div class="col-lg-6 col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="text-uppercase font-size-12 text-muted mb-3"> Vat Registration
                                            </h6>
                                            <span class="h3 mb-0"> 0 </span>
                                        </div>
                                        <div class="col-auto">
                                            <span class="badge badge-soft-success">+7.5%</span>
                                        </div>
                                    </div> <!-- end row -->

                                    <div id="sparkline1" class="mt-3"></div>
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col-->

                        <div class="col-lg-6 col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="text-uppercase font-size-12 text-muted mb-3"> Vat Registration
                                            </h6>
                                            <span class="h3 mb-0"> 0 </span>
                                        </div>
                                        <div class="col-auto">
                                            <span class="badge badge-soft-danger">-24.5%</span>
                                        </div>
                                    </div> <!-- end row -->

                                    <div id="sparkline2" class="mt-3"></div>
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col-->

                        <div class="col-lg-6 col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="text-uppercase font-size-12 text-muted mb-3">Vat Registration
                                            </h6>
                                            <span class="h3 mb-0"> 0 </span>
                                        </div>
                                        <div class="col-auto">
                                            <span class="badge badge-soft-success">+3.5%</span>
                                        </div>
                                    </div> <!-- end row -->

                                    <div id="sparkline3" class="mt-3"></div>
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col-->

                        <div class="col-lg-6 col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="text-uppercase font-size-12 text-muted mb-3"> Vat Registration
                                            </h6>
                                            <span class="h3 mb-0"> 0 </span>
                                        </div>
                                        <div class="col-auto">
                                            <span class="badge badge-soft-success">+53.5%</span>
                                        </div>
                                    </div> <!-- end row -->

                                    <div id="sparkline4" class="mt-3"></div>
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col-->
                    </div>

                    <div class="row align-items-center congrats-card"
                        style=" background: #fff;  padding: 0px 15px; margin: 0px; margin-bottom: 25px;     box-shadow: 0 0.75rem 1.5rem rgba(18, 38, 63, 0.03);">
                        <div class="col-12 col-md-8 py-3 ">
                            <h2>Congratulations Username!</h2>
                            <p>
                                Lorem ipsum dolor sit amet consectetur. Sagittis leo diam diam sociis sit volutpat id.
                                Amet placerat aliquam id rhoncus pellentesque non vitae tortor.
                            </p>
                        </div>
                        <div class="col-12 col-md-4 mt-4 mt-md-0">
                            <img src="{{ asset('public/assets/images/businesswoman.png') }}" alt="Congratulations"
                                class="congrats-image mx-auto d-block" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-4 col-lg-5">
                            <div class="card" style="    height: 95%;">
                                <div class="chart-container">
                                    <canvas id="myDoughnutChart"></canvas>
                                    <div class="chart-center-text" id="centerText">
                                        <h2>Vat Registration </h2>
                                        <p>30</p>
                                    </div>
                                </div>
                            </div> <!-- end card-->
                        </div>
                        <div class="col-xl-8">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">View Status</h4>

                                </div>
                                <div class="card-ody">
                                    <div class="table-responsive">
                                        <table class="table table-centered table-striped table-nowrap mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Files</th>
                                                    <th>Staff Name</th>
                                                    <th>Due date</th>
                                                    <th>Status</th>
                                                    <th>Progress</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="table-user">
                                                        <a class="text-body font-weight-semibold">Trade license</a>
                                                    </td>
                                                    <td>
                                                        Staff Name
                                                    </td>
                                                    <td>
                                                        May 25, 2023
                                                    </td>
                                                    <td>
                                                        <span class="sucess"> Completed </span>
                                                    </td>
                                                    <td>
                                                        100
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="table-user">
                                                        <a class="text-body font-weight-semibold">Trade license</a>
                                                    </td>
                                                    <td>
                                                        Staff Name
                                                    </td>
                                                    <td>
                                                        May 25, 2023
                                                    </td>
                                                    <td>
                                                        Completed
                                                    </td>
                                                    <td>
                                                        100
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="table-user">
                                                        <a class="text-body font-weight-semibold">Trade license</a>
                                                    </td>
                                                    <td>
                                                        Staff Name
                                                    </td>
                                                    <td>
                                                        May 25, 2023
                                                    </td>
                                                    <td>
                                                        Completed
                                                    </td>
                                                    <td>
                                                        100
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="table-user">
                                                        <a class="text-body font-weight-semibold">Trade license</a>
                                                    </td>
                                                    <td>
                                                        Staff Name
                                                    </td>
                                                    <td>
                                                        May 25, 2023
                                                    </td>
                                                    <td>
                                                        Completed
                                                    </td>
                                                    <td>
                                                        100
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="table-user">
                                                        <a class="text-body font-weight-semibold">Trade license</a>
                                                    </td>
                                                    <td>
                                                        Staff Name
                                                    </td>
                                                    <td>
                                                        May 25, 2023
                                                    </td>
                                                    <td>
                                                        Completed
                                                    </td>
                                                    <td>
                                                        100
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="table-user">
                                                        <a class="text-body font-weight-semibold">Trade license</a>
                                                    </td>
                                                    <td>
                                                        Staff Name
                                                    </td>
                                                    <td>
                                                        May 25, 2023
                                                    </td>
                                                    <td>
                                                        Completed
                                                    </td>
                                                    <td>
                                                        100
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="table-user">
                                                        <a class="text-body font-weight-semibold">Trade license</a>
                                                    </td>
                                                    <td>
                                                        Staff Name
                                                    </td>
                                                    <td>
                                                        May 25, 2023
                                                    </td>
                                                    <td>
                                                        Completed
                                                    </td>
                                                    <td>
                                                        100
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div>

                    </div>

                </div> <!-- container -->

            </div> <!-- content -->
@include('layouts.employee.footer')
