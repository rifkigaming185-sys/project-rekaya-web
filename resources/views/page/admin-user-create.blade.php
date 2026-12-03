@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
@include('partials.admin-header')

<div class="admin-layout">
    @include('partials.admin-sidebar')

    <div class="admin-main">
        <main class="admin-content admin-dashboard">
            <header class="admin-topbar">
                <h1>Tambah User</h1>
            </header>

            <section class="admin-panel admin-form-panel">
                <form method="POST" action="{{ route('admin.users.store') }}" class="admin-form">
                    @csrf
                    @include('page.admin-user-form')
                </form>
            </section>
        </main>

        <footer class="admin-footer">
            <span>&copy; {{ date('Y') }} Arifki Nurkholis - 251011701011</span>
        </footer>
    </div>
</div>
@endsection
