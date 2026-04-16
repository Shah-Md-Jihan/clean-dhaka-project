@extends('layouts.frontend_master')

@section('content')
    <div class="container mx-auto my-[50px]">

        <h1 class="text-center font-bold text-3xl">বোর্ড অফ ক্লিন ঢাকা</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6 max-w-[1200px] mx-auto">

            <!-- CARD 1 -->
            <div class="card shadow-xl bg-base-100">
                <figure class="px-10 pt-10">
                    <img width="60px" src="{{ asset('frontend_assets/custom/volunteer.png') }}" />
                </figure>

                <div class="card-body items-center text-center pt-1">
                    <h2 class="text-2xl font-bold">৫০০০+</h2>
                    <p class="text-xl font-bold">স্বেচ্ছাসেবক</p>
                </div>
            </div>

            <!-- CARD 2 -->
            <div class="card shadow-xl bg-base-100">
                <figure class="px-10 pt-10">
                    <img width="80px" src="{{ asset('frontend_assets/custom/volunteer.png') }}" />
                </figure>

                <div class="card-body items-center text-center pt-1">
                    <h2 class="text-2xl font-bold">১২০+</h2>
                    <p class="text-xl font-bold">এলাকা পরিষ্কার</p>
                </div>
            </div>

            <!-- CARD 3 -->
            <div class="card shadow-xl bg-base-100">
                <figure class="px-10 pt-10">
                    <img width="80px" src="{{ asset('frontend_assets/custom/volunteer.png') }}" />
                </figure>

                <div class="card-body items-center text-center pt-1">
                    <h2 class="text-2xl font-bold">২০ টন</h2>
                    <p class="text-xl font-bold">স্বর্জ্য অপসারণ</p>
                </div>
            </div>

            <!-- CARD 3 -->
            <div class="card shadow-xl bg-base-100">
                <figure class="px-10 pt-10">
                    <img width="80px" src="{{ asset('frontend_assets/custom/volunteer.png') }}" />
                </figure>

                <div class="card-body items-center text-center pt-1">
                    <h2 class="text-2xl font-bold">২০ টন</h2>
                    <p class="text-xl font-bold">স্বর্জ্য অপসারণ</p>
                </div>
            </div>

            <!-- CARD 3 -->
            <div class="card shadow-xl bg-base-100">
                <figure class="px-10 pt-10">
                    <img width="80px" src="{{ asset('frontend_assets/custom/volunteer.png') }}" />
                </figure>

                <div class="card-body items-center text-center pt-1">
                    <h2 class="text-2xl font-bold">২০ টন</h2>
                    <p class="text-xl font-bold">স্বর্জ্য অপসারণ</p>
                </div>
            </div>

            <!-- CARD 3 -->
            <div class="card shadow-xl bg-base-100">
                <figure class="px-10 pt-10">
                    <img width="80px" src="{{ asset('frontend_assets/custom/volunteer.png') }}" />
                </figure>

                <div class="card-body items-center text-center pt-1">
                    <h2 class="text-2xl font-bold">২০ টন</h2>
                    <p class="text-xl font-bold">স্বর্জ্য অপসারণ</p>
                </div>
            </div>

        </div>
    </div>
@endsection
