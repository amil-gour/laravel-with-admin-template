@extends('comman/admin_comman')

@section('main')
    @include('comman/sidebar') 
    @include('comman/navbar')
    <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="page-heading">
            <div class="page-heading-copy">
              <span class="page-icon"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
              <div>
                <p class="eyebrow mb-1">Account</p>
                <h1 class="h3 mb-1">Profile</h1>
                <p class="text-muted mb-0">Manage your personal details, bio, and contact preferences.</p>
              </div>
            </div>
            
          </div>

          <section class="row g-3">
            <div class="col-12 col-xl-4">
              <div class="panel h-100 text-center profile-card">
                <div class="profile-cover">
                    
            @if (Auth::user()->image != '')
              <img src="{{ asset('profile_pic/'.Auth::user()->image) }}" alt="adminHMD dashboard preview"></div>
              <img class="avatar-img avatar-xl profile-photo" data-bs-toggle="modal" data-bs-target="#exampleModal" src="{{ asset('profile_pic/thumb/'.Auth::user()->image) }}" alt="Admin Hasan">
            @else
              <img src="../assets/images/png/dasher-ui-bootstrap-5.jpg" alt="adminHMD dashboard preview"></div>
              <img class="avatar-img avatar-xl profile-photo" data-bs-toggle="modal" data-bs-target="#exampleModal" src="{{ asset('assets/images/avatar/avatar.jpg')}}" alt="Admin Hasan">
            @endif
                
                
                <h2 class="h5 mt-3 mb-1">{{ $user->name }}</h2>
                <p class="text-muted mb-3">{{ $user->designation }}</p>
                <div class="d-flex justify-content-center gap-2"><span class="badge text-bg-primary">Admin</span><span class="badge text-bg-success">Verified</span></div>
                <div class="info-list mt-4 text-start"><div><span>Email</span><strong>{{ $user->email }}</strong></div><div><span>Department</span><strong>Product Ops</strong></div><div><span>Time Zone</span><strong>Asia/India</strong></div></div>
              </div>
            </div>
            <div class="col-12 col-xl-8">
                 @if(Session::has('success'))
                <div class="alert alert-success">
                    <p class="mb-0 pb-0">{{ Session::get('success') }}</p>
                </div>
                @endif
              <form class="panel" novalidate method="POST" action="{{ route('updateProfile') }}">
                @csrf
                <div class="panel-header">
                    <div><h2 class="h5 mb-1 section-title">
                        <i class="bi bi-person-gear" aria-hidden="true"></i>
                        <span>Profile Settings</span>
                    </h2><p class="text-muted mb-0">Update your account profile and contact details.</p>
                </div></div>
                <div class="row g-3"><div class="col-md-6">
                    <label class="form-label" for="profileName">Name</label>
                    <input class="form-control  @error('name') is-invalid @enderror" id="profileName" type="text" name="name" value="{{ $user->name }}">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div><div class="col-md-6">
                    <label class="form-label" for="profileEmail">Email</label>
                    <input class="form-control @error('name') is-invalid @enderror" id="profileEmail" type="email" name="email" value="{{ $user->email }}" >
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="profileBio">Designation</label>
                    <input class="form-control" id="profiledesignation" type="designation" name="designation" value="{{ $user->designation }}" >
                    <div class="invalid-feedback">Enter a valid email.</div>
                </div>
                <div class="col-12">
                    <label class="form-label" for="profileBio">Bio</label>
                    <textarea class="form-control" id="profileBio" name="bio" rows="5">{{ $user->bio }}</textarea>
                </div>
            </div>
                <div class="d-flex justify-content-end mt-4"><button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle" aria-hidden="true"></i> Update Profile</button></div>
              </form>
            </div>
          </section>
        </div>
      </main>

      @endsection