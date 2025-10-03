@extends('layouts.app')
@section('content')

    <ul>
        @foreach ($posts as $post)
            <div class="image-container  col-sm-1">
                <img class="img-responsive" src="{{$post->path}}" alt="php">
            </div>
            <li><a href="{{route('posts.show',$post->id)}}">{{$post->name}}<a></li>
        @endforeach
    </ul>

@endsection
