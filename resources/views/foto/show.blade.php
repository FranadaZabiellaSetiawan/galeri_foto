<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $foto->JudulFoto }} - Detail Foto</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app-container">
        <!-- Persistent Header -->
        <header class="app-header">
            <div class="header-brand">
                <a href="{{ route('home') }}" class="btn btn-secondary btn-sm" style="text-decoration:none; display:flex; align-items:center; gap:0.5rem;">
                    &larr; Kembali
                </a>
                <span class="user-text" style="font-weight: 500; margin-left:1rem;">Galeri Foto</span>
            </div>
            
            <div class="header-actions">
                @auth
                    <span class="user-text hidden-mobile">Hi, <b>{{ Auth::user()->username }}</b></span>
                @endauth
            </div>
        </header>

        <!-- Main Content -->
        <main class="app-main">
            <div class="web-container">
                
                <!-- Page Header: Title and Breadcrumb -->
                <div class="web-header-section">
                    <h1 class="web-title">{{ $foto->JudulFoto }}</h1>
                    <div class="web-breadcrumb">
                        <span>{{ $foto->album->NamaAlbum ?? 'Uncategorized' }}</span>
                        <span class="separator">•</span>
                        <span>{{ \Carbon\Carbon::parse($foto->TanggalUnggah)->isoFormat('D MMMM Y') }}</span>
                    </div>
                </div>

                <!-- Two Column Layout: Main Content & Sidebar -->
                <div class="web-layout-grid">
                    
                    <!-- LEFT COLUMN: Image & Description -->
                    <div class="web-main-col">
                        <div class="web-image-container">
                            <img src="{{ asset('storage/' . $foto->LokasiFile) }}" alt="{{ $foto->JudulFoto }}" class="web-image">
                        </div>

                        <div class="web-description">
                            {{ $foto->DeskripsiFoto }}
                        </div>

                        <!-- Comments Section -->
                        <div class="web-comments-area">
                            <h3 style="margin-top:0; margin-bottom:1.5rem; font-size:1.5rem; font-weight:700; color:#111827;">
                                Diskusi {{ $foto->comments->count() > 0 ? "({$foto->comments->count()})" : "" }}
                            </h3>
                            
                            @if(session('success'))
                                <div style="background:#d1fae5; color:#065f46; padding:0.75rem; border-radius:4px; margin-bottom:1.5rem;">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @auth
                                <form action="{{ route('foto.comment', $foto->id) }}" method="POST" style="margin-bottom:2rem;">
                                    @csrf
                                    <textarea name="IsiKomentar" rows="3" class="w-full" required placeholder="Tuliskan pendapat Anda tentang foto ini..." style="resize:vertical; font-size:1rem; padding:1rem;"></textarea>
                                    <div class="flex-end">
                                        <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1.5rem;">Kirim Komentar</button>
                                    </div>
                                </form>
                            @else
                                <div style="background:#f8fafc; padding:1.5rem; border:1px solid var(--border-color); border-radius:8px; margin-bottom:2rem; text-align:center;">
                                    <p style="margin-bottom:1rem;">Masuk untuk berpartisipasi dalam diskusi.</p>
                                    <a href="{{ route('login') }}" class="btn btn-primary">Login / Register</a>
                                </div>
                            @endauth

                            <div class="web-comment-list">
                                @forelse($foto->comments as $comment)
                                    <div class="web-comment">
                                        <div class="web-comment-meta" style="display:flex; justify-content:space-between; align-items:flex-start;">
                                            <div>
                                                <span class="web-comment-author">{{ $comment->user->username }}</span>
                                                <span>•</span>
                                                <span>{{ \Carbon\Carbon::parse($comment->TanggalKomentar)->isoFormat('D MMM Y') }}</span>
                                            </div>
                                            
                                            <!-- Logic: Hanya admin yang bisa hapus -->
                                            @if(Auth::check() && Auth::user()->role == 'admin')
                                                <form action="{{ route('comment.delete', $comment->id) }}" method="POST" onsubmit="return confirm('Hapus komentar ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" style="background:none; border:none; color:#ef4444; font-size:0.8rem; cursor:pointer; font-weight:600;">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                        <div class="web-comment-text">
                                            {{ $comment->IsiKomentar }}
                                        </div>
                                    </div>
                                @empty
                                    <div style="text-align:center; padding:2rem; background:#f8fafc; border-radius:8px;">
                                        <p style="color:var(--text-secondary); margin:0;">Belum ada diskusi. Jadilah yang pertama!</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: Sidebar Info -->
                    <aside class="web-sidebar">
                        
                        <!-- Metadata Box -->
                        <div class="web-info-box">
                            <h3 style="margin-top:0; font-size:1rem; margin-bottom:1.25rem; border-bottom:1px solid #e2e8f0; padding-bottom:0.75rem; color:var(--text-primary);">
                                Detail Informasi
                            </h3>
                            
                            <div class="web-info-row">
                                <span class="web-label">Fotografer</span>
                                <span class="web-value" style="display:flex; align-items:center; gap:0.5rem;">
                                    <div style="width:24px; height:24px; background:var(--primary-color); border-radius:50%; color:white; display:flex; justify-content:center; align-items:center; font-size:0.7rem;">
                                        {{ substr($foto->user->username, 0, 1) }}
                                    </div>
                                    {{ $foto->user->username }}
                                </span>
                            </div>
                            
                            <div class="web-info-row">
                                <span class="web-label">Tanggal Upload</span>
                                <span class="web-value">{{ \Carbon\Carbon::parse($foto->TanggalUnggah)->isoFormat('D MMMM Y') }}</span>
                            </div>

                            <div class="web-info-row">
                                <span class="web-label">Album</span>
                                <span class="web-value">{{ $foto->album->NamaAlbum ?? 'Uncategorized' }}</span>
                            </div>
                        </div>

                        <!-- Action Box -->
                        <div class="web-info-box">
                            @auth
                                <form action="{{ route('foto.like', $foto->id) }}" method="POST">
                                    @csrf
                                    @if($foto->likes->contains('UserID', Auth::id()))
                                        <!-- Liked State -->
                                        <button type="submit" class="btn btn-primary w-full" style="display:flex; justify-content:center; gap:0.5rem; background:#fee2e2; color:#dc2626; border-color:#fca5a5;">
                                            ❤️ Disukai
                                        </button>
                                        <p style="text-align:center; margin:0.5rem 0 0; font-size:0.8rem; color:var(--text-secondary);">
                                            Anda dan {{ $foto->likes->count() - 1 }} orang lainnya menyukai ini
                                        </p>
                                    @else
                                        <!-- Normal State -->
                                        <button type="submit" class="btn btn-secondary w-full" style="display:flex; justify-content:center; gap:0.5rem;">
                                            🤍 Sukai Foto Ini
                                        </button>
                                        <p style="text-align:center; margin:0.5rem 0 0; font-size:0.8rem; color:var(--text-secondary);">
                                            {{ $foto->likes->count() }} orang menyukai ini
                                        </p>
                                    @endif
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-secondary w-full" style="display:flex; justify-content:center;">
                                    Login untuk Like
                                </a>
                                <p style="text-align:center; margin:0.5rem 0 0; font-size:0.8rem; color:var(--text-secondary);">
                                    {{ $foto->likes->count() }} Suka
                                </p>
                            @endauth
                        </div>

                        @if(Auth::check() && Auth::user()->role == 'admin')
                            <div style="margin-top:1rem; border-top:1px solid var(--border-color); padding-top:1rem;">
                                <form action="{{ route('foto.destroy', $foto->id) }}" method="POST" onsubmit="return confirm('Hapus Permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger w-full">Hapus Foto (Admin)</button>
                                </form>
                            </div>
                        @endif

                    </aside>

                </div>
            </div>
        </main>
    </div>
</body>
</html>