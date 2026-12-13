@extends('layouts.tailwind-owner')

@section('content')

    <x-owner.breadcrumb title="درخواست ها"/>



    <br>
    <br>

    <livewire:owner.show-requests/>

@endsection

