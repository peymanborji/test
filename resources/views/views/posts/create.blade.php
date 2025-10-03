@extends('layouts.app')

@section('content')

    <!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فرم ارسال مطلب</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
            direction: rtl;
            text-align: right;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

    <div class="container">
        <h2 class="text-center">ارسال مطلب جدید</h2>

        @if ($errors->any())
            <div class="alert alert-warning">
                @foreach ($errors->all() as $error)
                    {{$error}} <br/>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/posts" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">عنوان مطلب:</label>
                <input type="text" name="title" id="title" class="form-control" placeholder="عنوان مطلب را وارد کنید">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">توضیحات مطلب:</label>
                <textarea type="text" name="description" id="description" class="form-control" placeholder="توضیحات مطلب را وارد کنید"></textarea>
            </div>

            <div class="mb-3">
                <label for="file" class="form-label">عکس اصلی:</label>
                <input type="file" name="file" id="file" class="form-control">
            </div>

            <div class="text-center">
                <button type="submit" name="submit" class="btn btn-primary">ذخیره مطلب</button>
            </div>
        </form>
    </div>

</body>
</html>

@endsection
