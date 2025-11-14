@extends('admin.includes.app')
@section('content')
    <div class="page-wrapper">
        <div class="page-content">
            <div class="container">
                <h4>Inquery Details</h1>
                <div class="card">
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-3">Name:</dt>
                            <dd class="col-sm-9">{{ $data->name }}</dd>

                            <dt class="col-sm-3">Email:</dt>
                            <dd class="col-sm-9">{{ $data->email }}</dd>

                            <dt class="col-sm-3">Contact:</dt>
                            <dd class="col-sm-9">{{ $data->phone}}</dd>

                            <dt class="col-sm-3">Service</dt>
                            <dd class="col-sm-9">{{ $data->service }}</dd>

                        
                            <dt class="col-sm-3">Date:</dt>
                            <dd class="col-sm-9">{{ $data->created_at->format('dM- Y') }}</dd>
                        </dl>
                        <a href="{{ route('inquiry.list')}}" class="btn btn-primary">Back to List</a>


                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
