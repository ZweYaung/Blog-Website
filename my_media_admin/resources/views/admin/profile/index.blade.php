@extends('admin.layouts.app')

@section('content')
    <div class="col-8 offset-3 mt-5">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header p-2">
                    <legend class="text-center">User Profile</legend>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="active tab-pane" id="activity">
                            {{-- Alert start --}}
                            @if (Session::has('updateSuccess'))
                                <div class="alert alert-info alert-dismissible fade show" role="alert">
                                    {{ Session::get('updateSuccess') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif
                            {{-- Alert ends --}}
                            <form class="form-horizontal" action="{{ route('admin#update') }}" method="POST">
                                @csrf
                                <div class="form-group row">
                                    <label for="name" class="col-sm-2 col-form-label">Name</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control @error('adminName') is-invalid @enderror"
                                            name="adminName"
                                            value="{{ old('adminName', $userInfo->name) }}"placeholder="Name">
                                        @error('adminName')
                                            <small class="invalid-feedback">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="email" class="col-sm-2 col-form-label">Email</label>
                                    <div class="col-sm-10">
                                        <input type="email" class="form-control @error('adminEmail') is-invalid @enderror"
                                            name="adminEmail" value="{{ old('adminEmail', $userInfo->email) }}"
                                            placeholder="Email">
                                        @error('adminEmail')
                                            <small class="invalid-feedback">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="phone" class="col-sm-2 col-form-label">Phone</label>
                                    <div class="col-sm-10">
                                        <input type="number" class="form-control" name="adminPhone"
                                            value="{{ $userInfo->phone }}" placeholder="Phone...">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="address" class="col-sm-2 col-form-label">Address</label>
                                    <div class="col-sm-10">
                                        <textarea class="form-control" name="adminAddress" value="" rows="5" cols="30" placeholder="Address..">{{ $userInfo->address }}</textarea>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="phone" class="col-sm-2 col-form-label">Gender</label>
                                    <div class="col-sm-10">
                                        <select name="adminGender" class="form-control">
                                            @if ($userInfo->gender == 'male')
                                                <option value="empty">
                                                    Choose option
                                                </option>
                                                <option value="male" selected>
                                                    Male
                                                </option>
                                                <option value="female">
                                                    Female
                                                </option>
                                            @elseif($userInfo->gender == 'female')
                                                <option value="empty">
                                                    Choose option
                                                </option>
                                                <option value="male">
                                                    Male
                                                </option>
                                                <option value="female" selected>
                                                    Female
                                                </option>
                                            @else
                                                <option value="empty" selected>
                                                    Choose option
                                                </option>
                                                <option value="male">
                                                    Male
                                                </option>
                                                <option value="female">
                                                    Female
                                                </option>
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="offset-sm-2 col-sm-10">
                                        <button type="submit" class="btn bg-dark text-white">Edit Profile</button>
                                    </div>
                                </div>
                            </form>
                            <div class="form-group row">
                                <div class="offset-sm-2 col-sm-10">
                                    <a href="{{ route('admin#changePasswordPage') }}">Change Password</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
