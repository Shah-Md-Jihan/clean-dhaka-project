@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header">Hero Banner Information</div>
                    <div class="card-body">
                        {{ $categoryInfo }}
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Banner Title</label>
                                <input type="text" name="banner_title" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Banner Subheading</label>
                                <input type="text" name="banner_subheading" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Button Label</label>
                                <input type="text" name="button_text" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nutton Url</label>
                                <input type="text" name="button_text" class="form-control">
                            </div>
                        
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
