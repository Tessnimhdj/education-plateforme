@extends('layouts.master')

@section('content')
<!-- <div class="container">
    <h2 class="text-center mb-4">
        نموذج رفع الوصل
    </h2>
    <h2 class="text-center mb-4">
        {{$subscription->name}}
    </h2>
</div> -->

@section('content')
<div class="container text-center">
    <h2>🎉 تهانينا، لقد اشتركت بنجاح!</h2>
    <p>أنت الآن عضو في خطة <strong>{{ $subscription->name }}</strong></p>
</div>
<div class="row">
    <div class="col-sm-3 mx-auto">
        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        <form action="{{route('upload.receipt')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">
                    رفع الوصل
                </label>
                <input type="file" name="receipt" class="form-control" id="exampleInputEmail1">
                @error('receipt')
                {{$message}}
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">رفع</button>
        </form>
    </div>
</div>
@endsection

@endsection