@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <h1 class="display-4 mb-4"> Welcome to Laravel CRUD Application</h1>
                <p class="lead mb-5"> A simple and powerful Product Management System built with Laravel 12</p>

                <div class="row g-4 justify-content-center">
                    <div class="col-md-4">
                        <div class="card h-100 border-primary">
                            <div class="card-body">
                                <h5 class="card-title"> View Products</h5>
                                <p class="card-text">Browse and manage all your products in one place</p>
                                <a href="{{ route('products.index') }}" class="btn btn-primary">Go to Products</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-success">
                            <div class="card-body">
                                <h5 class="card-title"> ➕ Add Product</h5>
                                <p class="card-text">Browse and manage all your products in one place</p>
                                <a href="{{ route('products.create') }}" class="btn btn-success">Add New Product</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
</div>

@endsection
