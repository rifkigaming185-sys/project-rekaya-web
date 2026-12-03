@extends('layouts.app')

@section('title', 'Project')

@section('content')
@include('partials.admin-header')

<div class="admin-layout">
    @include('partials.admin-sidebar')

    <div class="admin-main">
        <main class="admin-content admin-dashboard admin-projects">
            <header class="admin-topbar">
                <div class="admin-projects__heading">
                    <p class="admin-topbar__eyebrow">Admin Menu</p>
                    <h1>Portofolio Project</h1>
                    <p class="admin-projects__subtitle">Daftar project yang dikerjakan oleh mahasiswa</p>
                </div>

                <div class="admin-topbar__actions">
                    <a href="{{ route('project.create') }}" class="btn admin-btn-primary">Tambah Project</a>
                    <a href="{{ route('project.pdf') }}" class="btn admin-btn-pdf" target="_blank" rel="noopener">Cetak PDF</a>
                </div>
            </header>

            <section class="project-catalog" aria-label="Daftar project">
                <form class="project-filter-bar" method="GET" action="{{ route('project.index') }}">
                    <label class="admin-entries-control" for="project-per-page">
                        Show
                        <select id="project-per-page" name="per_page" onchange="this.form.submit()">
                            @foreach ([6, 10, 25, 50, 100] as $pageSize)
                                <option value="{{ $pageSize }}" @selected($perPage === $pageSize)>{{ $pageSize }}</option>
                            @endforeach
                        </select>
                        entries
                    </label>

                    <div class="project-search">
                        <label class="visually-hidden" for="project-search">Cari project</label>
                        <input
                            id="project-search"
                            name="search"
                            type="search"
                            value="{{ $search }}"
                            placeholder="Cari berdasarkan Title, Description dan Teknologi"
                        >
                        <button type="submit" class="btn admin-btn-secondary">Cari</button>
                    </div>
                </form>

                <div class="project-card-grid">
                    @forelse ($projects as $project)
                        @php
                            $statusClass = match (strtolower($project->status ?? 'active')) {
                                'active' => 'status-active',
                                'archived' => 'status-archived',
                                'draft' => 'status-draft',
                                default => 'status-active',
                            };
                        @endphp
                        <article class="project-card">
                            <div class="project-card__image">
                                @if ($project->image)
                                    <img src="{{ asset('images/' . $project->image) }}" alt="Gambar {{ $project->title }}">
                                @else
                                    <span class="project-card__image-empty">Tidak ada gambar</span>
                                @endif
                            </div>

                            <div class="project-card__body">
                                <span class="project-card__number">No. {{ $projects->firstItem() + $loop->index }}</span>
                                <h2 class="project-card__title">{{ $project->title }}</h2>
                                @if ($project->status)
                                    <span class="status-badge {{ $statusClass }}">{{ ucfirst($project->status) }}</span>
                                @endif
                                @if ($project->description)
                                    <p class="project-card__description">{{ Str::limit($project->description, 110) }}</p>
                                @endif
                                @if ($project->teknologi)
                                    <p class="project-card__technology"><strong>Tech:</strong> {{ $project->teknologi }}</p>
                                @endif

                                <div class="project-card__actions">
                                    @if ($project->exists)
                                        <a href="{{ route('project.show', $project->id) }}" class="btn project-card__detail">Detail Project</a>
                                        <button type="button" class="btn project-card__delete">Hapus</button>
                                    @else
                                        <a href="{{ route('project.image', ['number' => $project->gallery_number]) }}" class="btn project-card__detail">
                                            Detail Project
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @empty
                        <p class="project-empty-state">Belum ada project.</p>
                    @endforelse
                </div>

                <div class="project-pagination">
                    {{ $projects->links('pagination::bootstrap-5') }}
                </div>
            </section>
        </main>

        <footer class="admin-footer">
            <span>&copy; {{ date('Y') }} Arifki Nurkholis - 251011701011</span>
        </footer>
    </div>
</div>

@endsection