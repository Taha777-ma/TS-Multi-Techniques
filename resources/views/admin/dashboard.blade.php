@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')

@php
    $statCards = [
        [
            'label' => 'Projets',
            'value' => $stats['projects'],
            'icon' => 'fa-seedling',
            'href' => route('admin.projects.index'),
            'action' => 'Gérer',
        ],
        [
            'label' => 'Services',
            'value' => $stats['services'],
            'icon' => 'fa-toolbox',
            'href' => route('admin.services.index'),
            'action' => 'Gérer',
        ],
        [
            'label' => 'Articles',
            'value' => $stats['posts'],
            'icon' => 'fa-newspaper',
            'href' => route('admin.posts.index'),
            'action' => 'Gérer',
        ],
        [
            'label' => 'Messages non lus',
            'value' => $stats['unread'],
            'icon' => 'fa-envelope',
            'href' => route('admin.contacts.index'),
            'action' => 'Voir',
            'alert' => $stats['unread'] > 0,
        ],
        [
            'label' => 'Témoignages',
            'value' => $stats['testimonials'],
            'icon' => 'fa-star',
            'href' => route('admin.testimonials.index'),
            'action' => 'Gérer',
            'alert' => ($stats['pending_testimonials'] ?? 0) > 0,
        ],
    ];

    $quickActions = [
        ['label' => 'Nouveau projet', 'icon' => 'fa-plus', 'href' => route('admin.projects.create'), 'primary' => true],
        ['label' => 'Nouvel article', 'icon' => 'fa-pen', 'href' => route('admin.posts.create')],
        ['label' => 'Témoignage', 'icon' => 'fa-star', 'href' => route('admin.testimonials.create')],
        ['label' => 'Paramètres', 'icon' => 'fa-gear', 'href' => route('admin.settings.index')],
    ];
@endphp

<div class="admin-dashboard space-y-7">
    <section class="dashboard-hero">
        <div>
            <p class="dashboard-eyebrow">Vue d’ensemble</p>
            <h2 class="dashboard-title">Bienvenue, {{ auth()->user()->name }}</h2>
            <p class="dashboard-subtitle">
                Pilotez les projets, contenus et messages TS Multi-Technique depuis un espace clair et concentré.
            </p>
        </div>
        <div class="dashboard-date">
            <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
            <span>{{ now()->translatedFormat('d M Y') }}</span>
        </div>
    </section>

    {{-- ANALYTICS --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        {{-- Visiteurs --}}
        <div class="dashboard-stat-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="dashboard-stat-label">Visiteurs</p>
                    @if(is_null($analytics['visitors']))
                    <p class="dashboard-stat-value" style="color: var(--admin-muted); margin-top: 1rem; font-size: 1rem; font-weight: 500; font-family: 'Plus Jakarta Sans', sans-serif; line-height: 1.4; max-width: 12rem;">
                            Google Analytics non connecté
                        </p>
                    @else
                        <p class="dashboard-stat-value">{{ $analytics['visitors'] }}</p>
                    @endif
                </div>
                <span class="dashboard-stat-icon flex-shrink-0">
                    <i class="fa-solid fa-users" aria-hidden="true"></i>
                </span>
            </div>
        </div>

        {{-- Pages vues --}}
        <div class="dashboard-stat-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="dashboard-stat-label">Pages vues</p>
                    @if(is_null($analytics['pageviews']))
                    <p class="dashboard-stat-value" style="color: var(--admin-muted); margin-top: 1rem; font-size: 1rem; font-weight: 500; font-family: 'Plus Jakarta Sans', sans-serif; line-height: 1.4; max-width: 12rem;">
                            Aucune donnée disponible
                        </p>
                    @else
                        <p class="dashboard-stat-value">{{ $analytics['pageviews'] }}</p>
                    @endif
                </div>
                <span class="dashboard-stat-icon flex-shrink-0">
                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                </span>
            </div>
        </div>

        {{-- Demandes de devis --}}
        <div class="dashboard-stat-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="dashboard-stat-label">Demandes de devis</p>
                    @if(is_null($analytics['quotes']))
                        <p class="dashboard-stat-value text-base font-medium" style="color: var(--admin-muted); margin-top: 1rem;">
                            Aucune donnée disponible
                        </p>
                    @else
                        <p class="dashboard-stat-value">{{ $analytics['quotes'] }}</p>
                    @endif
                </div>
                <span class="dashboard-stat-icon">
                    <i class="fa-solid fa-file-invoice" aria-hidden="true"></i>
                </span>
            </div>
        </div>

        {{-- Messages --}}
        <div class="dashboard-stat-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="dashboard-stat-label">Messages</p>
                    <p class="dashboard-stat-value">{{ $analytics['messages'] }}</p>
                </div>
                <span class="dashboard-stat-icon">
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                </span>
            </div>
        </div>

    </section>

    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
        @foreach($statCards as $card)
        <a href="{{ $card['href'] }}" class="dashboard-stat-card group">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="dashboard-stat-label">{{ $card['label'] }}</p>
                    <p class="dashboard-stat-value {{ !empty($card['alert']) ? 'dashboard-stat-value--alert' : '' }}">
                        {{ $card['value'] }}
                    </p>
                </div>
                <span class="dashboard-stat-icon {{ !empty($card['alert']) ? 'dashboard-stat-icon--alert' : '' }}">
                    <i class="fa-solid {{ $card['icon'] }}" aria-hidden="true"></i>
                </span>
            </div>
            <span class="dashboard-stat-action">
                {{ $card['action'] }}
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </span>
        </a>
        @endforeach
    </section>

    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">
        @foreach($quickActions as $action)
        <a href="{{ $action['href'] }}" class="dashboard-action {{ !empty($action['primary']) ? 'dashboard-action--primary' : '' }}">
            <i class="fa-solid {{ $action['icon'] }}" aria-hidden="true"></i>
            <span>{{ $action['label'] }}</span>
        </a>
        @endforeach
    </section>

    <section class="grid grid-cols-1 xl:grid-cols-2 gap-5">
        <article class="dashboard-panel">
            <div class="dashboard-panel__header">
                <div>
                    <p class="dashboard-panel__eyebrow">Inbox</p>
                    <h3>Derniers messages</h3>
                </div>
                <a href="{{ route('admin.contacts.index') }}">Voir tout</a>
            </div>

            <div class="dashboard-list">
                @forelse($latest_contacts as $contact)
                <a href="{{ route('admin.contacts.show', $contact) }}" class="dashboard-list-item">
                    <span class="dashboard-avatar">{{ strtoupper(substr($contact->name, 0, 1)) }}</span>
                    <span class="min-w-0 flex-1">
                        <span class="dashboard-list-title">{{ $contact->name }}</span>
                        <span class="dashboard-list-meta">{{ $contact->email }} · {{ $contact->created_at->diffForHumans() }}</span>
                    </span>
                    @if($contact->status === 'unread')
                        <span class="dashboard-badge dashboard-badge--alert">Non lu</span>
                    @else
                        <span class="dashboard-badge">Lu</span>
                    @endif
                </a>
                @empty
                <div class="dashboard-empty">
                    <i class="fa-solid fa-inbox" aria-hidden="true"></i>
                    <p>Aucun message pour l’instant.</p>
                </div>
                @endforelse
            </div>
        </article>

        <article class="dashboard-panel">
            <div class="dashboard-panel__header">
                <div>
                    <p class="dashboard-panel__eyebrow">Portfolio</p>
                    <h3>Derniers projets</h3>
                </div>
                <a href="{{ route('admin.projects.index') }}">Voir tout</a>
            </div>

            <div class="dashboard-list">
                @forelse($latest_projects as $project)
                <a href="{{ route('admin.projects.edit', $project) }}" class="dashboard-list-item">
                    <span class="dashboard-avatar dashboard-avatar--project">
                        <i class="fa-solid fa-seedling" aria-hidden="true"></i>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="dashboard-list-title">{{ $project->title }}</span>
                        <span class="dashboard-list-meta">{{ $project->location ?? '—' }} · {{ $project->created_at->diffForHumans() }}</span>
                    </span>
                    @if($project->status === 'published')
                        <span class="dashboard-badge dashboard-badge--published">Publié</span>
                    @else
                        <span class="dashboard-badge dashboard-badge--draft">Brouillon</span>
                    @endif
                </a>
                @empty
                <div class="dashboard-empty">
                    <i class="fa-solid fa-folder-open" aria-hidden="true"></i>
                    <p>Aucun projet pour l’instant.</p>
                    <a href="{{ route('admin.projects.create') }}">Créer le premier projet</a>
                </div>
                @endforelse
            </div>
        </article>
    </section>
</div>

<style>
    .dashboard-hero,
    .dashboard-stat-card,
    .dashboard-panel,
    .dashboard-action {
        background: var(--admin-surface);
        border: 1px solid var(--admin-border);
        color: var(--admin-text);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
    }

    .dashboard-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1.5rem;
        padding: 1.5rem;
        border-radius: 1.5rem;
    }

    .dashboard-hero::after {
        content: "";
        position: absolute;
        right: -8rem;
        top: -8rem;
        width: 20rem;
        height: 20rem;
        border-radius: 9999px;
        background: rgba(122, 127, 93, 0.16);
        filter: blur(42px);
        pointer-events: none;
    }

    .dashboard-eyebrow,
    .dashboard-panel__eyebrow,
    .dashboard-stat-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.16em;
        color: var(--admin-muted);
        font-weight: 600;
    }

    .dashboard-title {
        margin-top: 0.5rem;
        font-family: "Syne", sans-serif;
        font-size: clamp(1.75rem, 3vw, 2.8rem);
        line-height: 1;
        letter-spacing: -0.04em;
        font-weight: 600;
        color: var(--admin-text);
    }

    .dashboard-subtitle {
        margin-top: 0.75rem;
        max-width: 42rem;
        color: var(--admin-muted);
        line-height: 1.7;
        font-size: 0.95rem;
    }

    .dashboard-date {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        white-space: nowrap;
        color: var(--admin-muted);
        background: var(--admin-soft);
        border: 1px solid var(--admin-border);
        border-radius: 9999px;
        padding: 0.65rem 0.9rem;
        font-size: 0.8rem;
    }

    .dashboard-stat-card {
        display: block;
        min-height: 10.75rem;
        border-radius: 1.35rem;
        padding: 1.35rem;
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .dashboard-stat-card:hover {
        transform: translateY(-3px);
        border-color: color-mix(in srgb, var(--admin-accent) 36%, transparent);
        box-shadow: 0 18px 46px rgba(30, 30, 28, 0.1);
    }

    .dashboard-stat-value {
        margin-top: 1.2rem;
        font-family: "Syne", sans-serif;
        font-size: 2.4rem;
        line-height: 1;
        font-weight: 650;
        color: var(--admin-text);
    }

    .dashboard-stat-value--alert {
        color: #DC2626;
    }

    .dashboard-stat-icon {
        width: 2.8rem;
        height: 2.8rem;
        border-radius: 1rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--admin-soft);
        color: var(--admin-accent);
    }

    .dashboard-stat-icon--alert {
        background: rgba(220, 38, 38, 0.11);
        color: #DC2626;
    }

    .dashboard-stat-action {
        margin-top: 1.4rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        color: var(--admin-accent);
        font-size: 0.82rem;
        font-weight: 600;
    }

    .dashboard-action {
        min-height: 3.35rem;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        font-size: 0.9rem;
        font-weight: 600;
        transition: transform 0.25s ease, background-color 0.25s ease, border-color 0.25s ease;
    }

    .dashboard-action:hover {
        transform: translateY(-2px);
        border-color: color-mix(in srgb, var(--admin-accent) 36%, transparent);
    }

    .dashboard-action--primary {
        background: var(--admin-accent);
        color: #ffffff;
        border-color: transparent;
    }

    .dashboard-action--primary:hover {
        background: var(--admin-accent-dark);
    }

    .dashboard-panel {
        overflow: hidden;
        border-radius: 1.35rem;
        min-height: 22rem;
    }

    .dashboard-panel__header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.25rem 1.35rem;
        border-bottom: 1px solid var(--admin-border);
    }

    .dashboard-panel__header h3 {
        margin-top: 0.25rem;
        font-family: "Syne", sans-serif;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--admin-text);
    }

    .dashboard-panel__header a,
    .dashboard-empty a {
        color: var(--admin-accent);
        font-size: 0.82rem;
        font-weight: 600;
    }

    .dashboard-list {
        display: flex;
        flex-direction: column;
    }

    .dashboard-list-item {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        padding: 1rem 1.35rem;
        border-bottom: 1px solid var(--admin-border);
        color: var(--admin-text);
        transition: background-color 0.25s ease;
    }

    .dashboard-list-item:hover {
        background: var(--admin-soft);
    }

    .dashboard-avatar {
        width: 2.4rem;
        height: 2.4rem;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 2.4rem;
        background: var(--admin-soft);
        color: var(--admin-accent);
        font-weight: 700;
        font-size: 0.85rem;
    }

    .dashboard-avatar--project {
        border-radius: 0.9rem;
    }

    .dashboard-list-title,
    .dashboard-list-meta {
        display: block;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .dashboard-list-title {
        color: var(--admin-text);
        font-size: 0.92rem;
        font-weight: 600;
    }

    .dashboard-list-meta {
        margin-top: 0.15rem;
        color: var(--admin-muted);
        font-size: 0.78rem;
    }

    .dashboard-badge {
        flex: 0 0 auto;
        border-radius: 9999px;
        padding: 0.35rem 0.7rem;
        background: var(--admin-soft);
        color: var(--admin-muted);
        font-size: 0.72rem;
        font-weight: 600;
    }

    .dashboard-badge--alert {
        background: rgba(220, 38, 38, 0.12);
        color: #DC2626;
    }

    .dashboard-badge--published {
        background: rgba(122, 127, 93, 0.16);
        color: var(--admin-accent);
    }

    .dashboard-badge--draft {
        background: rgba(217, 119, 6, 0.12);
        color: #D97706;
    }

    .dashboard-empty {
        min-height: 13rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
        padding: 2rem;
        text-align: center;
        color: var(--admin-muted);
    }

    .dashboard-empty i {
        font-size: 1.5rem;
        color: var(--admin-accent);
    }

    @media (max-width: 640px) {
        .dashboard-hero {
            flex-direction: column;
        }

        .dashboard-date {
            width: 100%;
            justify-content: center;
        }
    }
</style>

@endsection
