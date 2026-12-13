@extends('layouts.tailwind-api')

@section('content')


    <livewire:api.show-hole :hole="request('hole')"/>

@endsection

