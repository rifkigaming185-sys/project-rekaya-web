@extends('layouts.app')

@section('title', 'Data Users')

@section('content')
@include('partials.admin-header')

<div class="admin-layout">
    @include('partials.admin-sidebar')

    <div class="admin-main">
        <main class="admin-content admin-dashboard">
            <header class="admin-topbar">
                <h1>Data Users</h1>
                <div class="admin-topbar__actions">
                    <a href="{{ route('admin.users.create') }}" class="btn admin-btn-primary">Tambah User</a>
                </div>
            </header>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <section class="admin-panel">
                <form class="admin-table-tools" method="GET" action="{{ route('admin.users.index') }}">
                    <label class="admin-entries-control" for="user-per-page">
                        Show
                        <select id="user-per-page" name="per_page" onchange="this.form.submit()">
                            @foreach ([10, 25, 50, 100] as $pageSize)
                                <option value="{{ $pageSize }}" @selected($perPage === $pageSize)>{{ $pageSize }}</option>
                            @endforeach
                        </select>
                        entries
                    </label>

                    <div class="admin-search-wrap">
                        <label for="user-search">Search:</label>
                        <input id="user-search" name="search" type="search" value="{{ $search }}">
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>{{ $users->firstItem() + $loop->index }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone ?: '—' }}</td>
                                    <td>{{ $user->address ?: '—' }}</td>
                                    <td>{{ $user->role }}</td>
                                    <td class="action-cell">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-table btn-table--view">Edit</a>
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-table btn-table--danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty-state">Belum ada user.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="admin-pagination">
                    {{ $users->links('pagination::bootstrap-5') }}
                </div>
            </section>
        </main>

        <footer class="admin-footer">
            <span>&copy; {{ date('Y') }} Arifki Nurkholis - 251011701011</span>
        </footer>
    </div>
</div>

<style>
    .admin-layout .admin-topbar { margin-bottom: 18px; }
    .admin-layout .admin-content { padding-top: 22px; }
    .admin-layout .admin-panel { padding: 12px 12px 8px; }
    .admin-layout .admin-table-tools { display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; }
    .admin-layout .admin-entries-control, .admin-layout .admin-search-wrap { display:flex; align-items:center; gap:6px; color:#495057; font-size:.82rem; }
    .admin-layout .admin-entries-control select, .admin-layout .admin-search-wrap input { height:30px; border:1px solid #ced4da; border-radius:3px; background:#fff; }
    .admin-layout .admin-search-wrap input { width:200px; padding:4px 8px; }
    .admin-layout .admin-table { width:100%; border-collapse:collapse; }
    .admin-layout .admin-table th, .admin-layout .admin-table td { border:1px solid #dee2e6; padding:12px 10px; text-align:left; vertical-align:middle; }
    .admin-layout .admin-table th { background:#fff !important; font-size:.82rem; }
    .admin-layout .action-cell { display:flex; gap:6px; align-items:center; }
    .admin-layout .action-cell form { margin:0; }
    .admin-layout .btn-table { border:0; border-radius:3px; padding:6px 10px; font-size:.75rem; }
    .admin-layout .btn-table--view { background:#ffc107; color:#212529; }
    .admin-layout .btn-table--danger { background:#dc3545; color:#fff; }
    .admin-layout .empty-state { text-align:center; color:#6c757d; }
    .admin-layout .admin-pagination { display:flex; justify-content:flex-end; padding-top:10px; }
    @media (max-width:767.98px) {
        .admin-layout .admin-topbar { align-items:flex-start; }
        .admin-layout .admin-table-tools { align-items:flex-start; gap:10px; }
        .admin-layout .admin-search-wrap input { width:140px; }
    }
</style>
@endsection
