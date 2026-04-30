@extends('components.layout')
@section('title', "$Name-Payment")
@section('headNav', $Name)
@section('id', $id)
@section('content')
    {{-- <h1>
        Test Id: {{$id}}
        esp Id : {{$espId}}
    </h1> --}}
    <form action="/api/paymentApi" class="max-w-sm mx-auto" method="post" enctype="multipart/form-data">
        <div class="mb-5">
            <label for="userName" class="block mb-2.5 text-sm font-medium text-heading">User Name</label>
            <input type="text" id="userName" name='userName'
                value=""
                class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                placeholder="Tester" required />
        </div>
        <div class="mb-5">
            <label for="email" class="block mb-2.5 text-sm font-medium text-heading">Your email</label>
            <input type="email" id="email" name="email"
                class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                placeholder="name@flowbite.com" required />
        </div>
        <div class="mb-5">
            <label for="amount" class="block mb-2.5 text-sm font-medium text-heading">Amount</label>
            <input type="amount" id="amount" 
                class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                value="30" disabled />
                <input type="hidden" name="amount" value="30">
        </div>
        <input type="hidden" name="detail" value={{$espId}}>
        <input type="hidden" name="store_id" value={{$id}}>
        <button type="submit"
            class="text-white bg-blue-500 box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Pay</button>
    </form>
@endsection
