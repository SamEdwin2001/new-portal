@include('layouts.employee.header')

<div class="row"  style="margin:15px">
    <div class="col-xl-12">
        <div class="card" style="border-radius: 16px;"> 
            
 <div class="card-header d-flex justify-content-between align-items-center" style="border-radius: 16px 16px 0px 0px;">
                <h4 class="card-title">Services</h4>
            </div>
            <div class="card-body" style="overflow-x:auto;">
                <table id="vatRegistrationTable" class="table display nowrap table-bordered" style="width:100%">
                    <thead  style="background: #f8f9fa;">
                        <tr>
                            <th>Client Name</th>
                            <th>Email</th>
                            <th>Mobile No</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $services)
                            <tr>
                                <td>
                                    <a href="{{ route('employee.services.details', $services->id) }}">
                                        {{ $services->client->name ?? 'Unknown' }}
                                    </a>
                                </td>
                                <td>
                                    @php
                                        $tradeLicense = json_decode($services->trade_license, true);
                                    @endphp
                                    @if (is_array($tradeLicense))
                                    <a href="{{ route('employee.services.details', $services->id) }}">
                                        {{ $tradeLicense['text'] ?? 'N/A' }}
                                    </a>
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>

                                <td>
                                    @php
                                        $moa = json_decode($services->moa, true);
                                    @endphp
                                    @if (is_array($moa))
                                    <a href="{{ route('employee.services.details', $services->id) }}">
                                        {{ $moa['text'] ?? 'N/A' }}
                                    </a>
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div> <!-- end card-body-->
        </div> <!-- end card-->
    </div>
</div>

@include('layouts.employee.footer')

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css">

<!-- jQuery and DataTables JS -->
<!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<!--<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>-->
<!--<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>-->

<!-- DataTable Initialization Script -->
<script>
    $(document).ready(function () {
        $('#vatRegistrationTable').DataTable({
            responsive: true,
            scrollX: true,
            autoWidth: false,
            lengthChange: true,
            pageLength: 10
        });
    });
</script>

<style>
    .card-title::before {
    content: "";
    position: absolute;
    top: 0;
    bottom: 0;
    left: 0;
    right: auto;
    border-left: 2px solid #3f87fd;
    border-bottom: 0;
    margin-left: -1.25rem;
    display: none;
}

    td a{
  color:#132843
    }

</style>
