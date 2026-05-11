@extends('layouts.admin')
@section('header')
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
    Dashboard
</h2>
@endsection
@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-3 gap-3">
            <div class=" bg-white p-6 rounded-xl shadow">
                <h4>Total Users</h4>
                <p class="text-[30px] text-blue-500 text-semibold">{{$totalUsers}}</p>
            </div>
            <div class=" bg-white p-6 rounded-xl shadow">
                <h4>Total no. of transaction</h4>
                <p class="text-[30px] text-blue-500 text-semibold">{{$totalTransaction}}</p>
            </div>
            <div class=" bg-white p-6 rounded-xl shadow">
                <h4>Total Transaction</h4>
                <p class="text-[30px] text-blue-500 text-semibold">{{$totalSumTransaction}}</p>
            </div>
        </div>
    </div>
</div>
@endsection