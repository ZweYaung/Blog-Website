@extends('admin.layouts.app')

@section('content')
    <div class="col">
        <div class="row">
            <div class="col-4 ">
                <form action="{{ route('post#create') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="div">
                        Title: <input type="text" name="postTitle" value="{{ old('postTitle') }}"
                            placeholder="Enter post title" class="form-control @error('postTitle') is-invalid @enderror"
                            id="">
                        @error('postTitle')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror

                        <img src="" alt="">
                        <input type="file" name="postImage" class="form-control">

                        <select name="postCategory" id=""
                            class="form-control mt-2 @error('postCategory') is-invalid @enderror">
                            <option value="">Choose Category</option>
                            @foreach ($category as $item)
                                <option value="{{ $item->category_id }}">{{ $item->title }}</option>
                            @endforeach
                        </select>
                        @error('postCategory')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror

                        Description
                        <textarea name="postDescription" value="" placeholder="Enter post description"
                            class="form-control @error('postDescription') is-invalid @enderror" cols="30" rows="5" id="">{{ old('postDescription') }}</textarea>
                        @error('postDescription')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror

                        <input type="submit" value="Create Post" class="btn btn-primary mt-2">
                    </div>
                </form>
            </div>
            <div class="col-lg-8 col-md-6 mt-2">
                {{-- Alert start --}}
                <div class="col-5">
                    @if (Session::has('deleteSuccess'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ Session::get('deleteSuccess') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                </div>
                {{-- Alert ends --}}

                {{-- Alert start --}}
                <div class="col-5">
                    @if (Session::has('updateSuccess'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ Session::get('updateSuccess') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                </div>
                {{-- Alert ends --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Post Table</h3>

                        <div class="card-tools">
                            <form action="" method="">
                                @csrf
                                <div class="input-group input-group-sm" style="width: 150px;">
                                    <input type="text" name="categorySearch" class="form-control float-right"
                                        placeholder="Search by Title">

                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover text-nowrap text-center">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Image</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>


                                @foreach ($post as $item)
                                    <tr>
                                        <td>{{ $item->post_id }}</td>
                                        <td>{{ $item->title }}</td>
                                        <td>
                                            <img class="rounded shadow-sm" width="125px"
                                                src="{{ $item->image == null ? asset('defaultImage/default_image.webp') : asset('postImage/' . $item->image) }}"
                                                alt="">
                                        </td>
                                        <td>
                                            <a href="{{ route('post#updatePage', $item->post_id) }}"
                                                class="btn btn-sm bg-dark text-white"><i class="fas fa-edit"></i></a>
                                            <a href="{{ route('post#delete', $item->post_id) }}"
                                                class="btn btn-sm bg-danger text-white"><i class="fas fa-trash-alt"></i></a>
                                        </td>
                                    </tr>
                                @endforeach



                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>
    </div>
@endsection
