@extends('admin.layouts.app')

@section('content')
    <div class="offset-4 col-4">
        <div class="row  mt-2">
            <div>
                <a href="{{ route('admin#category') }}" class="btn bg-dark text-white form-control">Back</a>
            </div>
            <div class="col-12">
                <form action="{{ route('category#update', $category->category_id) }}" method="POST">
                    @csrf
                    <div class="div">

                        Title: <input type="text" name="title" value="{{ old('title', $category->title) }}"
                            class="form-control @error('title') is-invalid @enderror">
                        @error('title')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror

                        Description
                        <textarea name="description" value="" class="form-control  @error('description') is-invalid @enderror"
                            cols="30" rows="5" id="">{{ $category->description }}</textarea>
                        @error('description')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror

                        <input type="submit" value="Update" class="btn btn-primary mt-2">
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection
