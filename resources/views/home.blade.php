<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Foto</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>
        function toggleModal(id) {
            const modal = document.getElementById(id);
            if (modal.style.display === 'flex') {
                modal.style.display = 'none';
                modal.classList.remove('active');
            } else {
                modal.style.display = 'flex';
                modal.classList.add('active');
            }
        }
    </script>
</head>
<body>
    <div class="app-container">
        <!-- Header: Fixed Top -->
        <header class="app-header">
            <div class="header-brand">
                <span>Galeri Foto</span>
            </div>
            
            <div class="header-actions">
                @auth
                    <span class="user-text hidden-mobile">Hi, <b>{{ Auth::user()->username }}</b></span>
                    
                    <button onclick="toggleModal('modal-album')" class="btn btn-secondary btn-sm" title="Buat Album Baru">+ Album</button>
                    <button onclick="toggleModal('modal-foto')" class="btn btn-primary btn-sm" title="Upload Foto Baru">+ Foto</button>
                    
                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm" title="Logout">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-secondary btn-sm">Register</a>
                @endauth
            </div>
        </header>

        <!-- Main Content: Scrollable Area -->
        <main class="app-main">
            @if(session('success'))
                <div style="background-color: #ecfdf5; color: #065f46; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem; border: 1px solid #d1fae5; font-size: 0.875rem; display: flex; justify-content: space-between; align-items: center;">
                    {{ session('success') }}
                    <span onclick="this.parentElement.style.display='none'" style="cursor:pointer;">&times;</span>
                </div>
            @endif

            @if($fotos->isEmpty())
                <div class="empty-state">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">📷</div>
                    <h3>Belum ada foto</h3>
                    <p>Mulai dengan membuat album dan mengupload foto pertama kamu!</p>
                </div>
            @else
                <div class="gallery-grid">
                    @foreach($fotos as $foto)
                        <div class="photo-card">
                            <a href="{{ route('foto.show', $foto->id) }}">
                                <img src="{{ asset('storage/' . $foto->LokasiFile) }}" alt="{{ $foto->JudulFoto }}" loading="lazy">
                            </a>
                            <div class="photo-content">
                                <a href="{{ route('foto.show', $foto->id) }}" class="photo-title">{{ $foto->JudulFoto }}</a>
                                <div class="photo-meta">
                                    {{ $foto->user->username ?? 'Unknown' }} • {{ $foto->TanggalUnggah ? \Carbon\Carbon::parse($foto->TanggalUnggah)->isoFormat('D MMM Y') : '-' }}
                                </div>
                                <div class="photo-actions-bar">
                                    <span title="Likes">❤️ {{ $foto->likes->count() }}</span>
                                    <span title="Comments">💬 {{ $foto->comments->count() }}</span>
                                    @auth
                                        @if(Auth::check() && Auth::user()->role == 'admin')
                                            <form action="{{ route('foto.destroy', $foto->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="background:none; border:none; color:var(--danger-color); cursor:pointer; font-size:0.75rem;" title="Hapus">🗑️</button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </main>
    </div>

    <!-- Modals -->
    @auth
        <!-- Modal Buat Album -->
        <div id="modal-album" class="modal-overlay" onclick="if(event.target === this) toggleModal('modal-album')">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">Buat Album Baru</h3>
                    <button class="btn-close" onclick="toggleModal('modal-album')">&times;</button>
                </div>
                <form action="{{ route('album.store') }}" method="POST">
                    @csrf
                    <label>Nama Album</label>
                    <input type="text" name="NamaAlbum" required placeholder="Contoh: Liburan 2024">
                    
                    <label>Deskripsi Album</label>
                    <textarea name="Deskripsi" required placeholder="Deskripsi singkat album..." rows="3"></textarea>
                    
                    <div class="flex-end">
                        <button type="button" class="btn btn-secondary" onclick="toggleModal('modal-album')" style="margin-right:0.5rem;">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan Album</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Upload Foto -->
        <div id="modal-foto" class="modal-overlay" onclick="if(event.target === this) toggleModal('modal-foto')">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">Upload Foto Baru</h3>
                    <button class="btn-close" onclick="toggleModal('modal-foto')">&times;</button>
                </div>
                @if($albums->isEmpty())
                    <div style="text-align: center; color: var(--danger-color); padding: 1rem;">
                        <p><strong>Belum ada album!</strong></p>
                        <p class="text-sm">Silakan buat album terlebih dahulu.</p>
                        <button onclick="toggleModal('modal-foto'); toggleModal('modal-album')" class="btn btn-primary btn-sm mt-4">Buat Album Sekarang</button>
                    </div>
                @else
                    <form action="{{ route('foto.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label>Judul Foto</label>
                        <input type="text" name="JudulFoto" required placeholder="Judul foto...">
                        
                        <label>Deskripsi Foto</label>
                        <textarea name="DeskripsiFoto" required placeholder="Cerita di balik foto..." rows="3"></textarea>
                        
                        <label>Pilih Album</label>
                        <select name="AlbumID" required>
                            <option value="" disabled selected>-- Pilih Album --</option>
                            @foreach($albums as $album)
                                <option value="{{ $album->id }}">{{ $album->NamaAlbum }}</option>
                            @endforeach
                        </select>
                        
                        <label>File Foto</label>
                        <input type="file" name="LokasiFile" required>
                        
                        <div class="flex-end">
                            <button type="button" class="btn btn-secondary" onclick="toggleModal('modal-foto')" style="margin-right:0.5rem;">Batal</button>
                            <button type="submit" class="btn btn-primary">Upload Foto</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endauth

</body>
</html>
