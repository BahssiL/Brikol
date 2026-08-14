@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-center fw-bold">Tableau de bord Admin</h2>

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="list-group shadow-sm">
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <span>Total utilisateurs</span>
                    <span class="badge bg-primary rounded-pill">{{ $userCount }}</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <span>Total services</span>
                    <span class="badge bg-success rounded-pill">{{ $serviceCount }}</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <span>Services en attente</span>
                    <span class="badge bg-warning text-dark rounded-pill">{{ $pendingServices }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
