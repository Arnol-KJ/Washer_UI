@extends('components.layout')
@section('title', $Name)
@section('headNav', $Name)
@section('id', $id)
@section('content')
    <div class="relative overflow-x-auto bg-neutral-primary-soft">
        <div class="flex flex-col gap-2 p-4">
            @foreach ($Status as $items)
                <div class="flex p-4 border border-slate-700 rounded-lg text-center">
                    @if ($items->esp_status == 'offline' || $items->esp_status == 'onfix')
                        <a href="#" class="w-full">
                            <p>Name : {{ $items->name }}</p>
                            <p>Type : {{ $items->type }}</p>
                            <p>Status : <span class="text-sm 
                                {{$items->esp_status == 'offline' ? 'text-red-500 bg-gray-600' : ''}}
                                {{$items->esp_status == 'onfix' ? 'text-yellow-500 bg-gray-600' : ''}}">{{$items->esp_status}}</span></p>
                        </a>
                    @elseif ($items->esp_status == 'online')
                        <a href="/store/{{ $items->store_id }}/machineSession/{{ $items->espid }}" class="w-full">
                            <p>Name : {{ $items->name }}</p>
                            <p>Type : {{ $items->type }}</p>
                            <p>Status :
                                <span class="text-green-500">{{ $items->esp_status }}</span>
                            </p>

                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endsection



