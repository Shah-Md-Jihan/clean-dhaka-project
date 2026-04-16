<!doctype html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    {{-- daisy ui + tailwind css --}}
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    {{-- header --}}
    <header>
        <div class="navbar bg-base-100 shadow-sm">
            <div class="navbar-start">
                <div class="dropdown">
                    <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h8m-8 6h16" />
                        </svg>
                    </div>
                    <ul tabindex="-1"
                        class="menu menu-sm dropdown-content bg-base-100 rounded-box z-1 mt-3 w-52 p-2 shadow">
                        <li><a href="{{ url('/') }}">হোম</a></li>
                        <li><a>আমাদের সম্পর্কে</a></li>
                        <li><a>সদস্যরা</a></li>
                        <li><a>ইভেন্ট</a></li>
                        <li><a>মিডিয়া</a></li>
                        <li><a>যোগাযোগ</a></li>
                    </ul>
                </div>
                <img width="80px" src="{{ asset('frontend_assets/custom/logo.png') }}" alt="">
            </div>
            <div class="navbar-center hidden lg:flex">
                <ul class="menu menu-horizontal px-1">
                    <li><a href="{{ url('/') }}">হোম</a></li>
                    <li><a>আমাদের সম্পর্কে</a></li>
                    <li><a>সদস্যরা</a></li>
                    <li><a>ইভেন্ট</a></li>
                    <li><a>মিডিয়া</a></li>
                    <li><a>যোগাযোগ</a></li>
                </ul>
            </div>
            <div class="navbar-end">
                <a class="btn bg-[#10662c] text-white font-semibold">এখনই যোগ দিন</a>
            </div>
        </div>
    </header>
    {{-- header end --}}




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

                <button class="bg-[#10662c] hover:bg-green-600 px-6 py-3 rounded-sm font-semibold">
                    স্বেচ্ছাসেবক হিসেবে যোগ দিন
                </button>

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
    <section class="max-w-[1200px] mx-auto">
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
                    <button class="btn btn-primary">আরও জানুন</button>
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
            <button class="btn btn-success text-white">🤝 স্বেচ্ছাসেবক হিসেবে যোগ দিন</button>
        </div>
    </section>

    {{-- campaign end --}}


    {{-- Roport section --}}
    <section class="py-[50px]">
        <div class="flex justify-between max-w-[1200px] mx-auto gap-[50px] items-center">
            <div class="w-[50%]">
                <h3 class="text-2xl font-bold">দূষণ রিপোর্ট করুন</h3>
                <fieldset class="fieldset">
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
                </fieldset>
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


    {{-- galler section --}}
    
    {{-- galler section end --}}

    {{-- footer section --}}
    <footer class="footer footer-horizontal footer-center bg-[#10662c] text-base-content text-white rounded p-10">
        <nav class="grid grid-flow-col gap-4">
            <a href="{{ url('/') }}">হোম</a>
            <a>আমাদের সম্পর্কে</a>
            <a>সদস্যরা</a>
            <a>ইভেন্ট</a>
            <a>মিডিয়া</a>
            <a>যোগাযোগ</a>
        </nav>
        <nav>
            <div class="grid grid-flow-col gap-4">
                <a>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        class="fill-current">
                        <path
                            d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z">
                        </path>
                    </svg>
                </a>
                <a>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        class="fill-current">
                        <path
                            d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z">
                        </path>
                    </svg>
                </a>
                <a>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        class="fill-current">
                        <path
                            d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z">
                        </path>
                    </svg>
                </a>
            </div>
        </nav>
        <aside>
            <p>Copyright © 2026 - All right reserved by Clean Dhaka Movement</p>
        </aside>
    </footer>
    {{-- footer section end --}}

</body>

</html>
