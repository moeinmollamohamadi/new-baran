@props(['title'])
<h3 class="text-gray-700 font-medium p-2"><a class="text-blue-500" href="{{ route('nAdmin.dashboard') }}">
        <x-icons.home class="inline w-5 h-5"/>
        پنل ادمین</a><span class="px-2">»</span><a href="#" class="text-blue-500">{{ $title }}</a></h3>
