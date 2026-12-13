@props(['title'])
<h3 class="text-gray-700 p-2"><a class="text-blue-500" href="{{ route('nOwner.dashboard') }}">
        <x-icons.home class="inline w-5 h-5"/>
        پنل کشاورز</a><span class="px-2">»</span><a href="#" class="text-blue-500">{{ $title }}</a></h3>
