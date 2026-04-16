@extends('layouts.frontend_master')


@section('content')
    <div class="max-w[800px] mx-auto py-[50px]">
        <div class="hero">
            <div class="hero-content flex-col lg:flex-row-reverse">
                <div class="card">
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
                    <h2 class="text-2xl font-bold px-[24px]">স্বেচ্ছাসেবক হিসেবে যোগ দিন</h2>
                    <div class="card-body">
                        <form class="max-w-[800px]" action="{{ url('volunteer/post') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <label class="label mb-1">আপনার নাম</label>
                            <input type="text" class="input w-full mb-2" name="name" placeholder="আপনার নাম" />

                            <label class="label mb-1">আপনার ইমেইল</label>
                            <input type="email" name="email" class="input w-full mb-2" placeholder="আপনার ইমেইল" />

                            <label class="label mb-1">আপনার ফোন নম্বর</label>
                            <input type="text" name="phone" class="input w-full mb-2" placeholder="আপনার ফোন নম্বর" />

                            <label class="label mb-1">ঠিকানা</label>
                            <textarea name="address" class="textarea w-full mb-2" name="address" cols="30" rows="10"
                                placeholder="আপনার ঠিকানা"></textarea>

                            <label class="label mb-1">আপনার ছবি</label>
                            <input type="file" name="image" class="input w-full mb-2" placeholder="আপনার ছবি দিন" />

                            <button class="btn btn-neutral mt-4">পাঠান</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
