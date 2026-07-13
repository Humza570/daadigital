@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>{{ $heading }} ({{ $users->count() }})</h4>
                    <div class="card-header-form">
                        <form>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search">
                                <div class="input-group-btn">
                                    <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th>#</th>
                                    @if($heading != 'Subscribers')
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Country</th>
                                    <th>Create At</th>
                                    <th>Status</th>
                                    @else
                                    <th>Email</th>
                                    <th>Create At</th>
                                    @endif

                                </tr>
                                @foreach ($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    @if($heading != 'Subscribers')
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->countries->name }}</td>
                                    <td>{{ $user->created_at->format('d-m-Y') }}</td>
                                    <td>
                                        @if($user->email_verified_at)
                                        <span class="text-success">Email Verified</span>
                                        @else
                                        <span class="text-danger">Email Not Verified Yet</span>
                                        @endif
                                    </td>
                                    @else
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->created_at->format('d-m-Y') }}</td>
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection