@extends('maker.layouts.app')

@section('title', 'Suppliers by Category')

@section('content')
<div class="content-wrapper">
    <div class="container-fluid">
        <!-- Profile Section -->
        <div class="row">
            <div class="col-md-12">
                <div class="profile-header">
                    <h3>Welcome, {{ auth()->guard('student')->user()->name }}!</h3>
                    <p class="text-muted">Suppliers by Category</p>
                </div>
            </div>
        </div>

        <!-- Category Details -->
        @if(isset($category))
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">{{ $category->name }}</h3>
                    <a href="{{ url('/suppliers') }}" class="btn btn-default pull-right">
                        <i class="fa fa-arrow-left"></i> Back to Categories
                    </a>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-12">
                            @if(isset($suppliers) && $suppliers->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Category</th>
                                                <th>Contact</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($suppliers as $supplier)
                                                <tr>
                                                    <td>{{ $supplier->name }}</td>
                                                    <td>{{ $supplier->category ? $supplier->category->name : 'N/A' }}</td>
                                                    <td>{{ $supplier->contact_person ?: 'N/A' }}</td>
                                                    <td>{{ $supplier->email ?: 'N/A' }}</td>
                                                    <td>{{ $supplier->phone ?: 'N/A' }}</td>
                                                    <td>
                                                        <a href="{{ url('/suppliers/' . $supplier->id . '/edit') }}" class="btn btn-sm btn-info">
                                                            <i class="fa fa-edit"></i> Edit
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    No suppliers found in this category.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-warning">
                Category not found.
            </div>
        @endif
    </div>
</div>

<style>
    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px;
        border-radius: 10px;
        margin-bottom: 30px;
        text-align: center;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .table th {
        background-color: #f5f5f5;
        font-weight: 600;
    }

    .alert {
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid transparent;
        border-radius: 4px;
    }

    .alert-info {
        background-color: #d9edf7;
        border-color: #bce8f1;
        color: #31708f;
    }

    .alert-warning {
        background-color: #fcf8e3;
        border-color: #faebcc;
        color: #8a6d3b;
    }
</style>
@endsection
