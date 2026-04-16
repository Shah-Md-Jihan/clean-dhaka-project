@extends('layouts.frontend_master')

@section('content')
    <div class="container mx-auto my-[50px]">

        <h1 class="text-center font-bold text-3xl mb-3">বোর্ড অফ ক্লিন ঢাকা</h1>
        <p class="mb-4 text-center">পরিচ্ছন্ন ঢাকার জন্য নিবেদিত আমাদের টিম সদস্যরা</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6 max-w-[1200px] mx-auto">

            @foreach ($volunteers as $volunteer)
                <!-- CARD 1 -->
                <div class="card shadow-xl bg-base-100">
                    <figure class="px-10">
                        <img width="120px" class="rounded-full border-2 border-green-800"
                            src="{{ asset('storage/'.$volunteer->image) }}" />
                    </figure>

                    <div class="card-body items-center text-center pt-1">
                        <h2 class="text-xl font-bold">{{ $volunteer->name }}</h2>
                        <p class="font-bold">{{ $volunteer->address }}</p>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
@endsection
