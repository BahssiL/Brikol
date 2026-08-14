@extends('layouts.app')

@section('content')
<style>
    .user-card {
        background: #ffffff;
        border-left: 5px solid #0d6efd;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: 0.3s;
    }

    .user-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .badge-role {
        font-size: 0.85rem;
        padding: 5px 10px;
        border-radius: 20px;
    }

    .badge-client {
        background-color: #cfe2ff;
        color: #084298;
    }

    .badge-worker {
        background-color: #d1e7dd;
        color: #0f5132;
    }

    .badge-admin {
        background-color: #fde2e2;
        color: #842029;
    }
</style>

<div class="container py-4">
    <h2 class="mb-4 text-primary">Gestion des utilisateurs</h2>

    @foreach($users as $user)
        <div class="user-card mb-3">
            <div class="d-flex justify-content-between flex-wrap">
                <div>
                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                    <p class="mb-1"><i class="bi bi-envelope"></i> {{ $user->email }}</p>
                    <p class="mb-1"><i class="bi bi-calendar"></i> Inscrit le : {{ $user->created_at->format('d/m/Y') }}</p>
                    <span class="badge-role 
                        {{ $user->role === 'admin' ? 'badge-admin' : ($user->role === 'worker' ? 'badge-worker' : 'badge-client') }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>

                <div class="text-end mt-3 mt-md-0">
                    <form action="{{ url('/admin/users/' . $user->id) }}" method="POST" onsubmit="return confirm('Supprimer cet utilisateur ?')" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash3"></i> Supprimer
                        </button>
                    </form>

                    @if($user->role !== 'admin')
                        <form action="{{ url('/admin/make-admin/' . $user->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-person-gear"></i> Promouvoir admin
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
