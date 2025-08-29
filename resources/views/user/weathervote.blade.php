@extends('layouts/user_front')
@section('pagetitle')
    My Weather Vote
@stop
@section('content')


    <div class="container m-auto">

        <h1 class="lg:text-2xl text-lg font-extrabold leading-none text-gray-900 tracking-tight mb-5"> My Weather Vote </h1>

        <div class="justify-center lg:space-x-10 lg:space-y-0 space-y-5">

            <div class="space-y-5 flex-shrink-0">

                <div class="myweathervotewrap">
                    <h4> Accuracy of Weather Rate </h4>
                    
                    @livewire('myvotelist')
                </div>

            </div>

        </div>

    </div>

@endsection
