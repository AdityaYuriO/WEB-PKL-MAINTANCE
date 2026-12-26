@extends('layout.main')

@section('content')
<style>
    .ldm-wrap {
        max-width: 1080px;
        margin: 0 auto;
        padding: 1.25rem 0 2rem;
    }

    .ldm-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .ldm-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #18181b;
        margin: 0 0 0.25rem;
        letter-spacing: -0.015em;
    }

    .ldm-subtitle {
        font-size: 0.9rem;
        color: #71717a;
        margin: 0;
    }

    .ldm-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1rem;
    }

    .ldm-item {
        background: #ffffff;
        border: 1px solid #e4e4e7;
        border-radius: 10px;
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }

    .ldm-item-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
    }

    .ldm-item-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #18181b;
        margin: 0;
    }

    .ldm-slug {
        display: inline-block;
        font-size: 0.78rem;
        color: #52525b;
        background: #f4f4f5;
        border: 1px solid #e4e4e7;
        border-radius: 6px;
        padding: 0.15rem 0.5rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        margin-top: 0.35rem;
    }

    .ldm-badge {
        display: inline-flex;
        align-items: center;
        font-size: 0.75rem;
        font-weight: 500;
        color: #166534;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 999px;
        padding: 0.18rem 0.6rem;
        white-space: nowrap;
    }

    .ldm-meta {
        font-size: 0.83rem;
        color: #52525b;
        line-height: 1.5;
        border-top: 1px solid #f4f4f5;
        padding-top: 0.75rem;
    }

    .ldm-meta div + div {
        margin-top: 0.25rem;
    }

    .ldm-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: auto;
        padding-top: 0.25rem;
    }

    .ldm-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.48rem 0.9rem;
        font-size: 0.85rem;
        font-weight: 500;
        border-radius: 7px;
        text-decoration: none;
        border: 1px solid transparent;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .ldm-btn-primary {
        background: #18181b;
        color: #ffffff;
    }

    .ldm-btn-primary:hover {
        background: #27272a;
        color: #ffffff;
    }

    .ldm-btn-outline {
        background: #ffffff;
        color: #18181b;
        border-color: #d4d4d8;
    }

    .ldm-btn-outline:hover {
        background: #f4f4f5;
        color: #18181b;
    }

    html.dark-style .ldm-title,
    html.dark-style .ldm-item-title,
    body.dark-mode .ldm-title,
    body.dark-mode .ldm-item-title {
        color: #f4f4f5;
    }

    html.dark-style .ldm-item,
    body.dark-mode .ldm-item {
        background: #232333;
        border-color: #3f3f52;
    }

    html.dark-style .ldm-meta,
    body.dark-mode .ldm-meta {
        color: #b4b4c6;
        border-top-color: #323244;
    }

    html.dark-style .ldm-slug,
    body.dark-mode .ldm-slug {
        background: #2b2c40;
        border-color: #3f3f52;
        color: #d4d4e0;
    }

    html.dark-style .ldm-btn-outline,
    body.dark-mode .ldm-btn-outline {
        background: transparent;
        color: #f4f4f5;
        border-color: #4f4f66;
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="ldm-wrap">
        <div class="ldm-header">
            <div>
                <h1 class="ldm-title">Dokumen Legal</h1>
                <p class="ldm-subtitle">Kelola isi halaman publik Ketentuan Layanan dan Kebijakan Privasi TATA RIKSA K-ONE (WEBPKL).</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="ldm-grid">
            @foreach ($documents as $doc)
                @php
                    $publicUrl = $doc->slug === \App\Models\LegalDocument::SLUG_TERMS
                        ? route('legal.terms')
                        : route('legal.privacy');
                    $updatedAt = $doc->published_at ?? $doc->updated_at;
                @endphp
                <section class="ldm-item">
                    <div class="ldm-item-head">
                        <div>
                            <h2 class="ldm-item-title">{{ $doc->title }}</h2>
                            <span class="ldm-slug">/{{ $doc->slug }}</span>
                        </div>
                        <span class="ldm-badge">Terbit</span>
                    </div>

                    <div class="ldm-meta">
                        <div>
                            <strong>Terakhir diperbarui:</strong>
                            {{ $updatedAt ? $updatedAt->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
                        </div>
                        <div>
                            <strong>Diperbarui oleh:</strong>
                            {{ $doc->updater?->name ?? 'Inisialisasi Sistem' }}
                        </div>
                    </div>

                    <div class="ldm-actions">
                        <a href="{{ route($routePrefix . 'edit', ['slug' => $doc->slug]) }}" class="ldm-btn ldm-btn-primary">
                            <i class="bx bx-edit-alt"></i>
                            Edit Dokumen
                        </a>
                        <a href="{{ $publicUrl }}" target="_blank" rel="noopener noreferrer" class="ldm-btn ldm-btn-outline">
                            <i class="bx bx-link-external"></i>
                            Lihat Halaman Publik
                        </a>
                    </div>
                </section>
            @endforeach
        </div>
    </div>
</div>
@endsection
