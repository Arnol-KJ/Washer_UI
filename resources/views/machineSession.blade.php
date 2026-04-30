@extends('components.layout')
@section('title', "$Name -session")
@section('headNav', $Name)
@section('id', $id)
@section('content')
    @php
        $state = 'None';
    @endphp
    <div class="relative overflow-x-auto bg-neutral-primary-soft">
        <div class="flex flex-col gap-2 p-4">
            @foreach ($machineName as $itemss)
                <div class="flex p-4 border border-slate-700 rounded-lg text-center shadow-lg">
                    <div class="w-full">
                        <p>Name : {{ $itemss->name }} </p>
                        <p>Type : {{ $itemss->type }}</p>
                        @foreach ($machineSession as $machineS)
                            <p>Start At : <span class="text-3xl text-blue-500">{{ $machineS->started_at }}</span></p>
                            <p>Ended At : <span class="text-3xl text-red-500">{{ $machineS->ended_at }}</span></p>
                            <p>Status : <span id = 'session'
                                    class="text-3xl 
                                {{ $machineS->status == 'running' ? 'text-red-500 bg-gray-700' : '' }}
                                 {{ $machineS->status == 'finished' ? 'text-green-500 bg-gray-700' : '' }}">
                                    {{ $machineS->status }}</span>
                            </p>
                            @if ($machineS->status == 'running')
                                @php
                                    $state = 'running';
                                @endphp
                            @elseif ($machineS->status == 'finished')
                                @php
                                    $state = 'finished';
                                @endphp
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach
            @push('script')
                <script>
                    ws.addEventListener("open", function() {
                        sendData(@json($statusMachine), @json($espId));
                    });
                </script>
            @endpush
            <script>
                let value = document.getElementById('session').innerText;
                setInterval(() => {
                    fetch('/api/session/{{ $id }}/{{ $espId }}')
                        .then(res => res.json())
                        .then(data => {

                            if (data.session != value) {
                                value = data.session;

                                document.getElementById('session').innerText = data.session;

                                console.log("Session Updated!");
                            }
                        });
                }, 3000);
            </script>

            @if ($state == 'None')
                <div class="text-3xl mt-7 bg-gray-500 border border-black rounded-lg text-center">Need first start</div>
            @elseif ($state == 'running')
                <div class="text-3xl mt-7 bg-gray-500 border border-black rounded-lg text-center">In Use</div>
            @else
                <a href="/store/{{ $id }}/machineSession/{{ $espId }}/payment"
                    class="text-3xl mt-7 text-white bg-green-700 border border-black rounded-lg text-center shadow-lg">
                    Use {{ $Name }}
                </a>
            @endif

        </div>
    </div>
@endsection
