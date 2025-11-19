@extends('admin.layouts.app')

@section('content')
    <div class="offset-4 col-4">
        <div class="row  mt-2">
            <div>
                <a href="{{ route('admin#post') }}" class="btn bg-dark text-white form-control">Back</a>
            </div>
            <div class="col-12">
                <form action="{{ route('post#update', $postDetails->post_id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="div">
                        Title: <input type="text" name="postTitle" value="{{ old('postTitle', $postDetails->title) }}"
                            placeholder="Enter post title" class="form-control @error('postTitle') is-invalid @enderror"
                            id="">
                        @error('postTitle')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror

                        Image:
                        <div class="row">
                            <img class="offset-2 mb-2" width="150px"
                                src="{{ $postDetails->image != null ? asset('postImage/' . $postDetails->image) : asset('defaultImage/default_image.webp') }}"
                                alt="">
                        </div>
                        <input type="file" name="postImage" class="form-control">

                        <select name="postCategory" id=""
                            class="form-control mt-2 @error('postCategory') is-invalid @enderror">
                            <option value="">Choose Category</option>
                            @foreach ($category as $item)
                                <option value="{{ $item->category_id }}" @if ($item->category_id == $postDetails->category_id) selected @endif>
                                    {{ $item->title }}</option>
                            @endforeach
                        </select>
                        @error('postCategory')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror

                        Description
                        <textarea name="postDescription" value="" placeholder="Enter post description"
                            class="form-control @error('postDescription') is-invalid @enderror" cols="30" rows="5" id="">{{ old('postDescription', $postDetails->description) }}</textarea>
                        @error('postDescription')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror

                        <input type="submit" value="Update Post" class="btn btn-primary mt-2">
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection
