@extends('layouts.frontend_master')


@section('content')

    {{-- hero section --}}
    <section class="relative min-h-screen w-full overflow-hidden">

        <!-- Background Video -->
        <video autoplay muted loop playsinline class="absolute top-0 left-0 w-full h-full object-cover">
            <source src="{{ asset('frontend_assets/video/top_video.mp4') }}" type="video/mp4">
        </video>

        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/60"></div>

        <!-- Content -->
        <div class="relative z-10 flex items-center justify-center min-h-screen text-center text-white px-4">

            <div class="max-w-2xl">

                <h1 class="text-4xl md:text-6xl font-bold mb-5">
                    ঢাকা শহর ময়লায় ডুবে যাচ্ছে
                </h1>

                <p class="mb-6 text-gray-200">
                    চলুন আমরা সবাই মিলে আমাদের শহর পরিষ্কার করি এবং সচেতনতা তৈরি করি।
                </p>

                <a href="{{ url('volunteer/add') }}" class="bg-[#10662c] hover:bg-green-600 px-6 py-3 rounded-sm font-semibold">
                    স্বেচ্ছাসেবক হিসেবে যোগ দিন
                </a>

            </div>

        </div>

    </section>
    {{-- hero section end --}}


    {{-- stats section --}}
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

    </div>

    {{-- stats section end --}}


    {{-- about preview --}}
    <section class="max-w-[1200px] mx-auto py-[100px]">
        <div class="hero">
            <div class="hero-content flex-col lg:flex-row-reverse">
                <img src="{{ asset('frontend_assets/img/about-banner.jpg') }}" class="max-w-sm rounded-lg shadow-2xl" />
                <div>
                    <h1 class="text-5xl font-bold">আমাদের সম্পর্কে</h1>
                    <p class="py-6">
                        Clean Dhaka Movement একটি সচেতনতামূলক সামাজিক উদ্যোগ, যার লক্ষ্য ঢাকা শহরকে একটি পরিচ্ছন্ন,
                        স্বাস্থ্যকর এবং বাসযোগ্য নগরীতে রূপান্তর করা। আমরা বিশ্বাস করি, একটি সুন্দর শহর গড়ে ওঠে
                        নাগরিকদের
                        ছোট ছোট দায়িত্বশীল আচরণের মাধ্যমে।

                        এই উদ্যোগের মাধ্যমে আমরা বর্জ্য ব্যবস্থাপনা, প্লাস্টিক দূষণ, এবং পরিবেশ সংরক্ষণ বিষয়ে জনসচেতনতা
                        বৃদ্ধি করি। পাশাপাশি, মানুষকে সক্রিয়ভাবে অংশগ্রহণ করতে উৎসাহিত করি—নিজের এলাকা পরিষ্কার রাখা,
                        সচেতনতা ছড়িয়ে দেওয়া এবং কমিউনিটি ভিত্তিক কার্যক্রমে যুক্ত হওয়ার মাধ্যমে।

                        আমাদের লক্ষ্য শুধু পরিষ্কার শহর নয়, বরং একটি সচেতন ও দায়িত্বশীল সমাজ গড়ে তোলা।
                    </p>
                    <a href="{{ url('about') }}" class="btn btn-primary">আরও জানুন</a>
                </div>
            </div>
        </div>
    </section>

    {{-- about preview end --}}



    {{-- campaign --}}

    <section class="bg-[#f9f9f9] py-[50px]">
        <h2 class="text-3xl font-bold text-center">ক্যাম্পেইনস</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6 max-w-[1200px] mx-auto">

            <!-- CARD 1 -->
            <div class="card bg-base-100 w-96 shadow-sm">

                <div class="card-body">
                    <h2 class="text-center text-2xl font-bold border-b-1">
                        প্লাস্টিক কমানোর প্রচারণা
                    </h2>
                    <p>প্লাস্টিক ব্যবহার কমানোর প্রচারণা হলো এমন একটি উদ্যোগ যার উদ্দেশ্য মানুষকে প্লাস্টিকের ব্যবহার
                        কমাতে উৎসাহিত করা। আমরা সবাইকে একবার ব্যবহারযোগ্য প্লাস্টিকের পরিবর্তে পরিবেশবান্ধব ব্যাগ, বোতল
                        ও প্যাকেজিং ব্যবহার করতে উদ্বুদ্ধ করি। প্লাস্টিক কম ব্যবহার করলে পরিবেশ দূষণ কমে, নদী-নালা
                        পরিষ্কার থাকে এবং জীববৈচিত্র্য রক্ষা পায়। তাই আমাদের উচিত সচেতন হয়ে প্লাস্টিকের ব্যবহার যতটা
                        সম্ভব কমিয়ে একটি সুন্দর ও সবুজ পৃথিবী গড়ে তোলা।</p>
                </div>
                <figure class="p-[24px]">
                    <iframe width="560" height="315"
                        src="https://www.youtube.com/embed/iTwwOUxeoME?si=zC86qArHs1ByNoK5" title="YouTube video player"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </figure>
            </div>


            <!-- CARD 2 -->
            <div class="card bg-base-100 w-96 shadow-sm">

                <div class="card-body">
                    <h2 class="text-center text-2xl font-bold border-b-1">
                        নিজের এলাকা পরিষ্কার রাখো
                    </h2>
                    <p>নিজের এলাকা পরিষ্কার রাখো হলো একটি সচেতনতামূলক উদ্যোগ যার মাধ্যমে মানুষকে নিজের চারপাশ
                        পরিষ্কার-পরিচ্ছন্ন রাখতে উৎসাহিত করা হয়। আমরা সবাইকে ময়লা আবর্জনা নির্দিষ্ট স্থানে ফেলা,
                        রাস্তাঘাট পরিষ্কার রাখা এবং পরিবেশ রক্ষায় দায়িত্বশীল হতে উদ্বুদ্ধ করি। এলাকা পরিষ্কার থাকলে
                        রোগবালাই কমে, স্বাস্থ্য ভালো থাকে এবং একটি সুন্দর ও বাসযোগ্য পরিবেশ গড়ে ওঠে। তাই আমাদের সবার
                        উচিত নিজের এলাকা পরিষ্কার রাখা এবং অন্যদেরও এ বিষয়ে সচেতন করা।</p>
                </div>
                <figure class="p-[24px]">
                    <iframe width="560" height="315"
                        src="https://www.youtube.com/embed/4VJfZXju8ww?si=IZF0umqQ0KBHG0z4" title="YouTube video player"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </figure>
            </div>


            <!-- CARD 3 -->
            <div class="card bg-base-100 w-96 shadow-sm">

                <div class="card-body">
                    <h2 class="text-center text-2xl font-bold border-b-1">
                        স্কুলে সচেতনতা
                    </h2>
                    <p>স্কুলে সচেতনতা হলো একটি গুরুত্বপূর্ণ উদ্যোগ যার মাধ্যমে শিক্ষার্থীদের স্বাস্থ্য, পরিবেশ ও সামাজিক
                        দায়িত্ব সম্পর্কে সচেতন করা হয়। স্কুলে বিভিন্ন কর্মসূচি, আলোচনা ও প্রচারণার মাধ্যমে
                        শিক্ষার্থীদের পরিষ্কার-পরিচ্ছন্নতা, নিয়ম-শৃঙ্খলা এবং পরিবেশ রক্ষার গুরুত্ব বোঝানো হয়। এর
                        মাধ্যমে তারা ভালো অভ্যাস গড়ে তোলে এবং সমাজে ইতিবাচক পরিবর্তন আনতে শেখে। স্কুলে সচেতনতা তৈরি হলে
                        শিক্ষার্থীরা ভবিষ্যতে দায়িত্বশীল নাগরিক হিসেবে গড়ে ওঠে।</p>
                </div>
                <figure class="p-[24px]">
                    <iframe width="560" height="315"
                        src="https://www.youtube.com/embed/jcsAaseu92o?si=CEXQjDZ2XT4yivBy"
                        title="YouTube video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </figure>
            </div>
        </div>
        <div class='flex justify-center'>
            <a href="{{ url('volunteer/add') }}" class="btn btn-success text-white">🤝 স্বেচ্ছাসেবক হিসেবে যোগ দিন</a>
        </div>
    </section>

    {{-- campaign end --}}


    {{-- Roport section --}}
    <section class="py-[50px]">
        <div class="flex justify-between max-w-[1200px] mx-auto gap-[50px] items-center">
            <div class="w-[50%]">
                @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                <h3 class="text-2xl font-bold">দূষণ রিপোর্ট করুন</h3>
                <form action={{ url('polution/report/post') }} class="fieldset" enctype="multipart/form-data" method="POST">
                    @csrf
                    <label class="label">নাম</label>
                    <input type="text" name="name" class="input w-full" placeholder="নাম" />

                    <label class="label">ঠিকানা</label>
                    <input type="text" name="location" class="input w-full" placeholder="ঠিকানা" />

                    <label class="label">বিবরণ</label>
                    {{-- <input type="" name="descriptions" class="input" placeholder="বিবরণ" /> --}}
                    <textarea name="descriptions" cols="30" rows="10" class="w-full" placeholder="বিবরণ"></textarea>

                    <label class="label">একটি ছবি আপলোড করুন</label>
                    <input type="file" name="image" class="input w-full" placeholder="একটি ছবি আপলোড করুন" />


                    <button class="btn btn-neutral mt-4">পাঠান</button>
                </form>
            </div>

            <div class="w-[50%]">
                <h1 class="text-3xl font-bold">আপনার এলাকায় কোথাও <br>ময়লা দেখলে আমাদের জানান</h1>
                <p class="py-6">
                    আপনার আশেপাশে কোথাও ময়লা বা আবর্জনা দেখতে পেলে দয়া করে আমাদের জানান। আপনার দেওয়া তথ্যের মাধ্যমে
                    আমরা দ্রুত ব্যবস্থা নিতে পারবো এবং সেই এলাকাকে পরিষ্কার রাখতে কাজ করতে পারবো। একটি ছোট উদ্যোগই বড়
                    পরিবর্তন আনতে পারে—আপনার সচেতনতা অন্যদেরও অনুপ্রাণিত করবে। আসুন, সবাই মিলে আমাদের শহরকে পরিষ্কার,
                    সুন্দর ও বাসযোগ্য করে তুলি।
                </p>
            </div>
        </div>
    </section>
    {{-- Roport section end --}}

@endsection