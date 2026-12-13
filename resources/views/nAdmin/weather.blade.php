@extends('layouts.tailwind-admin')

@section('content')

    <x-admin.breadcrumb title="مشاهده وضعیت جوی"/>

    <livewire:admin.show-weather :hole="request('hole')"/>

@endsection

