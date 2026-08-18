@extends('comman/admin_comman')

@section('main')
    @include('comman/sidebar') 
    @include('comman/navbar')

 <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="page-heading">
            <div class="page-heading-copy">
              <span class="page-icon"><i class="bi bi-ui-checks-grid" aria-hidden="true"></i></span>
              <div>
                <h1 class="h3 mb-1">Edit Job</h1>
              </div>
            </div>
            <div class="heading-actions">
                <a class="btn btn-primary btn-sm" href="{{ route('myJob') }}">
                    <i class="bi bi-person-plus" aria-hidden="true"></i>Add New Job</a>
            </div>
          </div>

          <section class="row g-3">
            <div class="col-12 col-xl-12">
              <form class="panel" novalidate id="createJobForm">
                <div class="panel-header"><div>
                    
                </div>
            </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="formName">Title</label>
                        <input class="form-control" id="title" name="title" value="{{ $job->title }}">
                        <p></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="formEmail">Category</label>
                        <select class="form-select" id="category" name="category">
                            <option value="">Choose category</option>
                           @if ($categories->isNotEmpty())
                            @foreach ($categories as $item)
                                <option {{ ($item->id==$job->category_id)?'selected':'' }} value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                            @endif
                        </select>
                        <p></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="formPlan">Job Type</label>
                        <select class="form-select" id="jobType" name="jobType">
                            <option value="">Choose type</option>
                            @if($jobtype->isNotEmpty())
                            @foreach ($jobtype as $item)
                             <option {{ ($item->id==$job->job_type_id)?'selected':'' }} value="{{ $item->id }}">{{ $item->name }}</option>   
                            @endforeach
                            @endif
                        </select>
                        <p></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="formBudget">Vacancy</label>
                        <input class="form-control" value="{{ $job->vacancy }}" id="vacancy" type="number" min="1" name="vacancy">
                        <p></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="formName">Location</label>
                        <input class="form-control" value="{{ $job->location }}" id="location" name="location">
                        <p></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="formName">Experience</label>
                        <input class="form-control" value="{{ $job->experience }}" id="experience" name="experience">
                        <p></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="formName">Keywords</label>
                        <input class="form-control" value="{{ $job->keywords }}" id="keywords" name="keywords">
                        <p></p>
                    </div>
                     <div class="col-md-6">
                        <label class="form-label" for="formName">Salary</label>
                        <input class="form-control" value="{{ $job->salary }}" id="salary" name="salary">
                        <p></p>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="formMessage">Description</label>
                        <textarea class="form-control" id="description" rows="5" name="description">{{ $job->description }}</textarea>
                        <p></p>
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-send" aria-hidden="true"></i> Update Job</button>
                    </div>
              </form>
            </div>
           </section>
        </div>
      </main>

@endsection
@section('customJs')
<script type="text/javascript">
$("#createJobForm").submit(function(e){ 
    e.preventDefault();
    $("button[type='submit']").prop('disabled',true);

    $.ajax({
        url: '{{ route("updateJob",Crypt::encryptString($job->id)) }}',
        type: 'POST',
        dataType: 'json',
        data: $("#createJobForm").serializeArray(),
        success: function(response) {  
            $("button[type='submit']").prop('disabled',false);

            if(response.status == true) {

                $("#title").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')

                $("#category").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')

                $("#jobType").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')

                $("#vacancy").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')

                $("#location").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')


                $("#description").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')

               window.location.href="{{ route('myJob') }}";

            } else {
                var errors = response.errors;

                if (errors.title) {
                    $("#title").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.title)
                } else {
                    $("#title").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

                if (errors.category) {
                    $("#category").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.category)
                } else {
                    $("#category").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

                if (errors.jobType) {
                    $("#jobType").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.jobType)
                } else {
                    $("#jobType").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

                if (errors.vacancy) {
                    $("#vacancy").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.vacancy)
                } else {
                    $("#vacancy").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

                if (errors.location) {
                    $("#location").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.location)
                } else {
                    $("#location").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

                if (errors.description) {
                    $("#description").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.description)
                } else {
                    $("#description").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }
               if (errors.keywords) {
                    $("#keywords").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.keywords)
                } else {
                    $("#keywords").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

                if (errors.experience) {
                    $("#experience").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.experience)
                } else {
                    $("#experience").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }
               if (errors.salary) {
                    $("#salary").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.salary)
                } else {
                    $("#salary").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }
            }

        }
    });
});
</script>
@endsection

