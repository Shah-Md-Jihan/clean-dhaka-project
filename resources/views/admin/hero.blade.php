@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">Hero Banner Information</div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Banner Title</th>
                                    <th scope="col">Banner Subheading</th>
                                    <th scope="col">Button Label</th>
                                    <th scope="col">Button URL</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($heroBannerInfo as $info)
                                    <tr>
                                        <td scope="row">{{ $info->banner_title }}</td>
                                        <td scope="row">{{ $info->banner_subheading }}</td>
                                        <td scope="row">{{ $info->button_text }}</td>
                                        <td scope="row">{{ $info->button_url }}</td>
                                        <td scope="row">
                                            <a href="{{ url('hero/update') }}/{{ $info->id }}" class="btn btn-info btn-sm">Edit Info</a>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
