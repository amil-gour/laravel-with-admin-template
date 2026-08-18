@extends('comman/admin_comman')

@section('main')
    @include('comman/sidebar') 
    @include('comman/navbar')
    <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="page-heading">
            <div class="page-heading-copy">
              <span class="page-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
              <div>
               <h1 class="h3 mb-1">Jobs List</h1>
              </div>
            </div>
            <div class="heading-actions">
                <a class="btn btn-primary btn-sm" href="{{ route('cteateJob') }}">
                    <i class="bi bi-person-plus" aria-hidden="true"></i> Add New Job</a>
            </div>
          </div>
           @include('comman/error-message')

          <section class="panel">
            <div class="panel-header"><div>
                <h2 class="h5 mb-1 section-title">
                    <i class="bi bi-list" aria-hidden="true"></i>
                    <span>Job List</span>
                </h2>
                <p class="text-muted mb-0"></p>
            </div>
            <input class="form-control form-control-sm table-search" type="search" placeholder="Search orders" data-table-search="ordersTable" aria-label="Search orders"></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0" id="ordersTable" data-searchable-table>
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Job Type</th>
                            <th>Salary</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
            @if($jobList->isNotEmpty())
            @foreach ($jobList as $i => $item)

        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $item->title }}</td>
            <td>{{ $item->category->name ?? '' }}</td>
            <td>{{ $item->jobType->name ?? '' }}</td>
            <td>{{ $item->salary }}</td>
            <td>{{ $item->created_at->format('d M, Y') }}</td>
            <td>
                <span class="badge  {{ $item->status==1?'text-bg-success':'text-bg-danger' }}">
                    {{ $item->status==1?'Active':'Inactive' }}
                </span>
            </td>
            <td>
                <a href="{{ route('editJob',Crypt::encryptString($item->id)) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                <button class="btn btn-danger btn-sm" onclick="deleteJob({{ $item->id }}, {{ $item->status }})"><i class="bi bi-trash" aria-hidden="true"></i></button>   
            </td>
        </tr>

    @endforeach

@endif
            </tbody></table>
            <div style="margin-top: 12px;">
       {{ $jobList->links() }} 
       </div>
        </div>
          </section>
        </div>
      </main>

 @endsection   

 @section('customJs')
<script type="text/javascript">   
function deleteJob(jobId,status) {

    if (confirm("Are you sure you want to delete?")) {
        $.ajax({
            url : '{{ route("deleteJob") }}',
            type: 'post',
            data: {jobId: jobId,status: status},
            dataType: 'json',
            success: function(response) { 
                window.location.href='{{ route("myJob") }}';
            }
        });
    } 
}
</script>
@endsection