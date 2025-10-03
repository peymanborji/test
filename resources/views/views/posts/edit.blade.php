@extends('layouts.app')

@section('content')

    <form method="post" action="/posts/{{$post->id}}">
        @csrf
        <input type="hidden" name="_method" value="PATCH">
        <input type="text" name="title" id="text1" placeholder="عنوان مطلب" value="{{$post->name}}"><br>
        <textarea type="text" name="description" id="text1" placeholder="عنوان مطلب" value="{{$post->pass}}"></textarea><br>
        <input type="file" name="file" id="file" class="form-control" value="{{$post->path}}">
        <button type="submit" name="submit">بروزرسانی</button>
    </form><br>

    <form method="post" action="/posts/{{$post->id}}">
        @csrf
        <input type="hidden" name="_method" value="DELETE">
        <button type="submit" name="submit">حذف</button>
    </form>

@endsection
