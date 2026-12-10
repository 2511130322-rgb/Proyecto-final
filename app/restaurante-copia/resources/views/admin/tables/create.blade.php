@extends('layouts.app')
@section('title', 'Nueva mesa')
@section('page_title', 'Nueva mesa')
@section('content')
    <div class="admin-card p-4 p-lg-5">
        <div class="mb-4">
            <p class="section-eyebrow mb-2">Mesas</p>
            <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Crear mesa</h2>
            <p class="text-muted-soft mb-0">Registra una nueva mesa para el salón.</p>
        </div>
        <form method="POST" action="{{ route('admin.tables.store') }}">
            @include('admin.tables._form', ['submitLabel' => 'Crear mesa'])
        </form>
    </div>
@endsection
