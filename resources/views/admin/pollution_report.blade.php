@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header">Pollution Report List</div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Name</th>
                                    <th scope="col">First</th>
                                    <th scope="col">Last</th>
                                    <th scope="col">Handle</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pollutionReports as $pollutionReport)
                                <tr>
                                    <th scope="row">{{ $pollutionReport->name }}</th>
                                    <td>{{ $pollutionReport->location }}</td>
                                    <td>{{ $pollutionReport->descriptions }}</td>
                                    <td>
                                        <img width="100px" src="{{ asset('storage/'.$pollutionReport->image) }}" alt="">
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
