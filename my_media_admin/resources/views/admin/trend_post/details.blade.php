@extends('admin.layouts.app')

@section('content')
    <div class="col-6 offset-3 mt-5">
        <div class="card">
            <a href="{{ route('admin#trendPost') }}" class="btn btn-dark col-2 m-3">Back</a>
            <div class="card-header">
                <img class="rounded shadow-sm offset-2 col-8"
                    src="{{ $post->image == null ? asset('defaultImage/default_image.webp') : asset('postImage/' . $post->image) }}"
                    alt="">
            </div>
            <div class="card-body">
                <h4 class="text-justify">{{ $post->title }}</h4> <br>
                <p class="text-justify">{{ $post->description }}</p>
            </div>
        </div>
    </div>
@endsection
