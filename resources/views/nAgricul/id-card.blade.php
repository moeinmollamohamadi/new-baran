@extends('layouts.tailwind-agricul')

@section('content')

    <x-agricul.breadcrumb title="کارت شناسایی"/>

    <br>
    <br>
    <livewire:agricul.id-card-agricul/>

    {{--    <br>--}}

    {{--    <div>--}}
    {{--        <img src="{{url('img/Cart/yellow_back.jpg')}}" width="100%" alt="">--}}
    {{--    </div>--}}
@endsection

