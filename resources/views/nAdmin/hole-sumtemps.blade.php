@extends('layouts.tailwind-admin')

@section('content')

    <x-admin.breadcrumb title="مجموع دما ایستگاه"/>

    <livewire:admin.forms.edit-hole-sum-temps :hole="request('hole')"/>

@endsection
