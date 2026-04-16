@extends('layouts.frontend_master')


@section('content')
    <div class="max-w[800px] mx-auto py-[50px]">
        <div class="hero">
            <div class="hero-content flex-col lg:flex-row-reverse">
                <div class="card">
                    <h2 class="text-2xl font-bold px-[24px]">আমাদের সাথে যোগাযোগ করুন</h2>
                    <div class="card-body">
                        <fieldset class="max-w-[800px]">
                            
                            <label class="label mb-1">আপনার নাম</label>
                            <input type="text" class="input w-full mb-2" placeholder="আপনার নাম" />

                            <label class="label mb-1">আপনার ইমেইল</label>
                            <input type="email" class="input w-full mb-2" placeholder="আপনার ইমেইল" />

                            <label class="label mb-1">আপনার ফোন নম্বর</label>
                            <input type="text" class="input w-full mb-2" placeholder="আপনার ফোন নম্বর" />
                            
                            <label class="label mb-1">ঠিকানা</label>
                            <textarea class="textarea w-full mb-2" name="address" cols="30" rows="10" placeholder="আপনার ঠিকানা"></textarea>

                            <button class="btn btn-neutral mt-4">পাঠান</button>

                        </fieldset>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
