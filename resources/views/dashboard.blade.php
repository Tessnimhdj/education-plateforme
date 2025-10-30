@extends('layouts.master')
@section('content')


<!-- جزء يظهر فقط للمستخدمين العاديين -->
@if(auth()->user() && !auth()->user()->hasRole('admin'))
<div class="flex-grow-1 p-4">
    <h1>مرحبًا بك في لوحة التحكم user</h1>
    <p>هنا يمكنك إدارة دوراتك وتعديل الإعدادات.</p>
</div>
<div class="container">
    <h2 class="text-center mb-4">اختر نوع الاشتراك</h2>
    <div class="row justify-content-center">
        @foreach($subscriptions as $subscription)
            <div class="col-md-4">
                <div class="card text-center shadow-lg p-3 rounded">
                    <div class="card-body">
                        <h3 class="card-title">{{ $subscription->name }}</h3>
                        <p class="card-text">
                            السعر: <strong>{{ $subscription->price }} دج</strong> <br>
                            المدة: <strong>{{ $subscription->duration }} يوم</strong> <br>
                            {{ $subscription->features }}
                        </p>
                        <a href="{{ route('subscribe', $subscription->id) }}" class="btn btn-primary">اشترك الآن</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- جزء يظهر فقط للأدمن -->
@if(auth()->user() && auth()->user()->hasRole('admin'))
<div class="flex-grow-1 p-4">
    <h1> admin مرحبًا بك في لوحة التحكم</h1>
    <p>هنا يمكنك إدارة users وتعديل الإعدادات.</p>
</div>


@endif

<!-- جزء مشترك بين الجميع -->
@endsection