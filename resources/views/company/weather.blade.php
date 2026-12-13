@extends('layouts.tailwind-api')

@section('content')

    <x-api.breadcrumb title="مشاهده وضعیت جوی"/>

    <livewire:api.show-weather :hole="request('hole')"/>

@endsection

