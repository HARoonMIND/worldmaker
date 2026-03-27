@extends('layouts.app')

@section('title', 'Suppliers')

@section('content')
    <section style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%); color: white; padding: 60px 0; text-align: center;">
        <div class="container">
            <h1 style="font-size: 42px; font-weight: 700;">Material Suppliers</h1>
            <p>Connect with 28+ categories of construction material suppliers</p>
        </div>
    </section>

    <section style="padding: 60px 0;">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="card text-center p-3">
                        <i class="fas fa-cube fa-2x mb-2" style="color: #368ba2;"></i>
                        <h6>Cement</h6>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card text-center p-3">
                        <i class="fas fa-hammer fa-2x mb-2" style="color: #00b19e;"></i>
                        <h6>Tiles</h6>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card text-center p-3">
                        <i class="fas fa-layer-group fa-2x mb-2" style="color: #368ba2;"></i>
                        <h6>Bricks</h6>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card text-center p-3">
                        <i class="fas fa-paint-roller fa-2x mb-2" style="color: #00b19e;"></i>
                        <h6>Paints</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
