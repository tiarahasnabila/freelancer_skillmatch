{{-- 
    Halaman Profil Saya
    Menampilkan profil user yang sedang login dan modal untuk mengubah foto, nama, email, bio, dan skill (freelancer).
--}}
@extends('layouts.app')

@section('page-title', 'Profile')

@section('navigation')
    <a href="{{ route('client.dashboard') }}" class="nav-item {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
        <div class="nav-icon">
            <iconify-icon icon="material-symbols:dashboard"></iconify-icon>
        </div>
        <span class="nav-text">Dashboard</span>
    </a>
    <a href="{{ route('client.chat') }}" class="nav-item {{ request()->routeIs('client.chat') ? 'active' : '' }}">
        <div class="nav-icon">
            <iconify-icon icon="material-symbols:chat"></iconify-icon>
        </div>
        <span class="nav-text">Chat</span>
        <span class="nav-badge" id="chat-badge" style="{{ ($unreadChatCount ?? 0) > 0 ? '' : 'display: none;' }}">{{ $unreadChatCount ?? 0 }}</span>
    </a>
    <a href="{{ route('client.order') }}" class="nav-item {{ request()->routeIs('client.order*') ? 'active' : '' }}">
        <div class="nav-icon">
            <iconify-icon icon="material-symbols:list-alt"></iconify-icon>
        </div>
        <span class="nav-text">Orders</span>
    </a>
@endsection

@push('styles')
<style>
.back-button {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    color: var(--text-secondary);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 1.25rem;
    padding: 0.45rem 0.9rem 0.45rem 0.55rem;
    border-radius: 999px;
    background: var(--bg-primary);
    border: 1px solid var(--border-color);
    transition: all 0.2s ease;
}
.back-button:hover {
    color: var(--primary-color);
    border-color: var(--primary-color);
    transform: translateX(-2px);
    text-decoration: none;
}

.profile-container {
    max-width: 920px;
    margin: 0 auto;
}

/* ===== Hero card ===== */
.profile-hero {
    background: var(--bg-primary);
    border: 1px solid var(--border-light);
    border-radius: 22px;
    box-shadow: var(--shadow-md);
    overflow: hidden;
    margin-bottom: 1.5rem;
}
.profile-cover {
    height: 150px;
    background: linear-gradient(135deg, #38C1B9 0%, #2a9d95 50%, #4f46e5 125%);
    position: relative;
}
.profile-cover::after {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 15% 130%, rgba(255,255,255,.28), transparent 50%),
        radial-gradient(circle at 92% -30%, rgba(255,255,255,.22), transparent 45%);
}
.profile-hero-body {
    padding: 0 2rem 2rem;
    display: flex;
    gap: 1.5rem;
    align-items: flex-end;
    flex-wrap: wrap;
}
.profile-image {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    object-fit: cover;
    margin-top: -70px;
    border: 6px solid var(--bg-primary);
    box-shadow: var(--shadow-lg);
    background: var(--bg-muted);
    position: relative;
    flex-shrink: 0;
}
.profile-heading {
    flex: 1;
    min-width: 220px;
    padding-top: 0.9rem;
}
.profile-name {
    font-size: 1.9rem;
    font-weight: 800;
    color: var(--text-primary);
    line-height: 1.2;
    margin-bottom: 0.5rem;
    word-break: break-word;
}
.profile-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}
.meta-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.8rem;
    font-weight: 600;
    padding: 0.35rem 0.8rem;
    border-radius: 999px;
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    color: var(--text-secondary);
}
.meta-chip iconify-icon { color: var(--primary-color); font-size: 1rem; }
.meta-chip.role {
    background: rgba(56, 193, 185, 0.12);
    border-color: rgba(56, 193, 185, 0.3);
    color: var(--primary-color);
    text-transform: capitalize;
}

.edit-profile-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: linear-gradient(135deg, #38C1B9, #2a9d95);
    color: white;
    border: none;
    padding: 0.7rem 1.5rem;
    border-radius: 12px;
    font-weight: 700;
    cursor: pointer;
    font-size: 0.9rem;
    transition: all 0.2s ease;
    box-shadow: 0 4px 14px rgba(56, 193, 185, 0.35);
    margin-bottom: 0.2rem;
}
.edit-profile-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(56, 193, 185, 0.45);
}

/* ===== Detail cards ===== */
.profile-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
}
.info-card {
    background: var(--bg-primary);
    border: 1px solid var(--border-light);
    border-radius: 18px;
    padding: 1.5rem;
    box-shadow: var(--shadow-sm);
}
.info-card.full { grid-column: 1 / -1; }
.info-card-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.78rem;
    font-weight: 800;
    letter-spacing: .07em;
    text-transform: uppercase;
    color: var(--text-secondary);
    margin-bottom: 0.9rem;
}
.info-card-title iconify-icon { color: var(--primary-color); font-size: 1.2rem; }

.profile-bio {
    color: var(--text-secondary);
    line-height: 1.75;
    font-size: 0.95rem;
    white-space: pre-line;
}
.profile-bio.empty { font-style: italic; opacity: .75; }

.detail-row {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.65rem 0;
    border-bottom: 1px solid var(--border-light);
}
.detail-row:last-child { border-bottom: none; padding-bottom: 0; }
.detail-row:first-of-type { padding-top: 0; }
.detail-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: rgba(56, 193, 185, 0.12);
    color: var(--primary-color);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}
.detail-label {
    font-size: 0.72rem;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: .05em;
    font-weight: 600;
}
.detail-value {
    font-size: 0.92rem;
    color: var(--text-primary);
    font-weight: 600;
    word-break: break-all;
}

.skill-list { display: flex; flex-wrap: wrap; gap: 0.5rem; }
.skill-tag {
    background: rgba(56, 193, 185, 0.12);
    color: var(--primary-color);
    border: 1px solid rgba(56, 193, 185, 0.3);
    padding: 0.35rem 0.9rem;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 600;
}
.achievement-box {
    display: flex;
    gap: 0.75rem;
    background: linear-gradient(135deg, rgba(245,158,11,.1), rgba(245,158,11,.04));
    border: 1px solid rgba(245,158,11,.3);
    border-radius: 12px;
    padding: 1rem;
    font-size: 0.9rem;
    line-height: 1.6;
    color: var(--text-secondary);
}
.achievement-box iconify-icon { color: #f59e0b; font-size: 1.5rem; flex-shrink: 0; }

.success-message {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    background: rgba(34, 197, 94, 0.12);
    color: #16a34a;
    padding: 1rem 1.25rem;
    border-radius: 12px;
    margin-bottom: 1.25rem;
    border: 1px solid rgba(34, 197, 94, 0.35);
    font-weight: 600;
    transition: opacity .3s ease;
}

/* ===== Modal ===== */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.6);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    backdrop-filter: blur(8px);
}
.modal-overlay.show { display: flex; animation: fadeIn 0.25s ease; }

.modal-content {
    background: var(--bg-primary);
    border-radius: 20px;
    padding: 2rem;
    width: 92%;
    max-width: 540px;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
    box-shadow: var(--shadow-lg);
    animation: slideUp 0.3s ease;
}
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}
.modal-title { font-size: 1.5rem; font-weight: 800; color: var(--text-primary); }
.modal-close {
    background: var(--bg-muted);
    border: none;
    font-size: 1.5rem;
    color: var(--text-secondary);
    cursor: pointer;
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.2s ease;
}
.modal-close:hover { background: var(--border-color); color: var(--text-primary); transform: rotate(90deg); }

.avatar-edit {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.avatar-edit img {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--primary-color);
    background: var(--bg-muted);
    flex-shrink: 0;
}
.avatar-edit .form-input { flex: 1; }

.form-group { margin-bottom: 1.25rem; }
.form-label {
    display: block;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}
.form-input {
    width: 100%;
    padding: 0.85rem 1rem;
    border: 2px solid var(--border-color);
    border-radius: 12px;
    font-size: 0.92rem;
    transition: all 0.2s ease;
    background: var(--bg-secondary);
    color: var(--text-primary);
}
.form-input:focus {
    outline: none;
    border-color: var(--primary-color);
    background: var(--bg-primary);
    box-shadow: 0 0 0 4px rgba(56, 193, 185, 0.12);
}
.form-textarea { min-height: 120px; resize: vertical; font-family: inherit; }
.form-hint { color: var(--text-muted); font-size: 0.8rem; margin-top: 0.35rem; display: block; }

.modal-buttons { display: flex; gap: 0.75rem; margin-top: 1.75rem; }
.btn-cancel {
    flex: 1;
    background: var(--bg-secondary);
    color: var(--text-secondary);
    border: 2px solid var(--border-color);
    padding: 0.85rem;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}
.btn-cancel:hover { background: var(--bg-muted); color: var(--text-primary); }
.btn-save {
    flex: 1;
    background: linear-gradient(135deg, #38C1B9, #2a9d95);
    color: white;
    border: none;
    padding: 0.85rem;
    border-radius: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 4px 14px rgba(56, 193, 185, 0.35);
}
.btn-save:hover { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(56, 193, 185, 0.45); }

.error-message { color: var(--danger-color); font-size: 0.85rem; margin-top: 0.4rem; font-weight: 500; }

@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

@media (max-width: 768px) {
    .profile-grid { grid-template-columns: 1fr; }
    .profile-hero-body { flex-direction: column; align-items: center; text-align: center; padding: 0 1.25rem 1.5rem; }
    .profile-heading { padding-top: 0; }
    .profile-meta { justify-content: center; }
    .profile-name { font-size: 1.5rem; }
    .edit-profile-btn { width: 100%; justify-content: center; }
    .modal-content { padding: 1.5rem; }
}
</style>
@endpush

@section('content')
    @php
        $dashboardRoute = match(auth()->user()->role) {
            'client' => route('client.dashboard'),
            'freelancer' => route('freelancer.dashboard'),
            'admin' => route('admin.dashboard'),
            default => route('dashboard'),
        };

        $isFreelancer = $user->role === 'freelancer';
        $bio = trim((string) ($user->profile->bio ?? ''));
        $achievement = trim((string) ($user->profile->achievement ?? ''));
        $rawSkills = $user->profile->skills ?? '';
        $skills = is_array($rawSkills)
            ? $rawSkills
            : array_values(array_filter(array_map('trim', explode(',', (string) $rawSkills))));
        $avatar = $user->profile->avatar_url ?: 'https://ui-avatars.com/api/?size=300&background=38C1B9&color=fff&bold=true&name=' . urlencode($user->name ?? 'User');
    @endphp

    <div class="profile-container">
        <a href="{{ $dashboardRoute }}" class="back-button">
            <iconify-icon icon="material-symbols:chevron-left" style="font-size:1.2rem"></iconify-icon>
            Back
        </a>

        @if (session('status') === 'profile-updated' || session('success'))
            <div class="success-message">
                <iconify-icon icon="material-symbols:check-circle" style="font-size:1.3rem"></iconify-icon>
                {{ session('success') ?? 'Profile updated successfully!' }}
            </div>
        @endif

        <!-- Hero -->
        <div class="profile-hero">
            <div class="profile-cover"></div>
            <div class="profile-hero-body">
                <img src="{{ $avatar }}"
                     alt="Profile Picture"
                     class="profile-image"
                     onerror="this.onerror=null; this.src='https://placehold.co/300x300/f3f4f6/9ca3af?text=Profile'">

                <div class="profile-heading">
                    <h1 class="profile-name">{{ $user->name ?? 'User Name' }}</h1>
                    <div class="profile-meta">
                        <span class="meta-chip role">
                            <iconify-icon icon="material-symbols:verified"></iconify-icon>
                            {{ $user->role }}
                        </span>
                        <span class="meta-chip">
                            <iconify-icon icon="material-symbols:mail"></iconify-icon>
                            {{ $user->email ?? 'user@example.com' }}
                        </span>
                        @if($user->created_at)
                            <span class="meta-chip">
                                <iconify-icon icon="material-symbols:calendar-month"></iconify-icon>
                                Bergabung {{ $user->created_at->translatedFormat('M Y') }}
                            </span>
                        @endif
                    </div>
                </div>

                <button class="edit-profile-btn" onclick="openEditModal()">
                    <iconify-icon icon="material-symbols:edit"></iconify-icon>
                    Edit
                </button>
            </div>
        </div>

        <!-- Details -->
        <div class="profile-grid">
            <div class="info-card full">
                <div class="info-card-title">
                    <iconify-icon icon="material-symbols:person"></iconify-icon>
                    Tentang Saya
                </div>
                @if($bio !== '')
                    <p class="profile-bio">{{ $bio }}</p>
                @else
                    <p class="profile-bio empty">Belum ada bio. Klik "Edit" untuk menambahkan cerita singkat tentang Anda.</p>
                @endif
            </div>

            <div class="info-card">
                <div class="info-card-title">
                    <iconify-icon icon="material-symbols:contact-page"></iconify-icon>
                    Informasi Akun
                </div>
                <div class="detail-row">
                    <div class="detail-icon"><iconify-icon icon="material-symbols:badge"></iconify-icon></div>
                    <div>
                        <div class="detail-label">Nama</div>
                        <div class="detail-value">{{ $user->name }}</div>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-icon"><iconify-icon icon="material-symbols:alternate-email"></iconify-icon></div>
                    <div>
                        <div class="detail-label">Email</div>
                        <div class="detail-value">{{ $user->email }}</div>
                    </div>
                </div>
            </div>

            @if($isFreelancer)
                <div class="info-card">
                    <div class="info-card-title">
                        <iconify-icon icon="material-symbols:star"></iconify-icon>
                        Skills
                    </div>
                    @if(count($skills))
                        <div class="skill-list">
                            @foreach($skills as $skill)
                                <span class="skill-tag">{{ $skill }}</span>
                            @endforeach
                        </div>
                    @else
                        <p class="profile-bio empty">Belum ada skill. Tambahkan lewat tombol Edit.</p>
                    @endif

                    @if($achievement !== '')
                        <div class="achievement-box" style="margin-top:1.1rem">
                            <iconify-icon icon="material-symbols:emoji-events"></iconify-icon>
                            <span>{{ $achievement }}</span>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal-overlay" id="editProfileModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Edit Profile</h2>
                <button type="button" class="modal-close" onclick="closeEditModal()">×</button>
            </div>

            <form id="editProfileForm" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"> {{-- Form update profil --}}
                @csrf
                @method('patch')

                <div class="form-group">
                    <label class="form-label" for="avatar_url">Foto Profil (URL)</label>
                    <div class="avatar-edit">
                        <img src="{{ $avatar }}" alt="Preview" id="avatarPreview"
                             onerror="this.onerror=null; this.src='https://placehold.co/100x100/f3f4f6/9ca3af?text=?'">
                        <input type="text"
                               id="avatar_url"
                               name="avatar_url"
                               class="form-input"
                               placeholder="https://..."
                               value="{{ old('avatar_url', $user->profile->avatar_url ?? '') }}">
                    </div>
                    @error('avatar_url')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-input" name="name" value="{{ old('name', $user->name ?? '') }}" required>
                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" class="form-input" name="email" value="{{ old('email', $user->email ?? '') }}" required>
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Bio</label>
                    <textarea class="form-input form-textarea" name="bio" rows="5" placeholder="Tell us about yourself...">{{ old('bio', $user->profile->bio ?? '') }}</textarea>
                    @error('bio')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                @if ($isFreelancer)
                    <div class="form-group">
                        <label for="skills" class="form-label">Skills</label>
                        <input type="text"
                               id="skills"
                               name="skills"
                               class="form-input @error('skills') border-red-500 @enderror"
                               value="{{ old('skills', is_array($rawSkills) ? implode(', ', $rawSkills) : $rawSkills) }}"
                               placeholder="Example: PHP, Laravel, JavaScript"
                               autocomplete="off">
                        <small class="form-hint">Separate skills with commas (,)</small>
                        @error('skills')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Achievement</label>
                        <textarea class="form-input form-textarea" name="achievement" rows="3" placeholder="Prestasi atau pencapaian Anda...">{{ old('achievement', $user->profile->achievement ?? '') }}</textarea>
                    </div>
                @endif

                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">Cancel</button>
                    <button type="submit" class="btn-save">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function openEditModal() { // Membuka modal edit profil
    const modal = document.getElementById('editProfileModal');
    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

function closeEditModal() {
    const modal = document.getElementById('editProfileModal');
    if (modal) {
        modal.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Live preview foto profil dari URL
    const avatarInput = document.getElementById('avatar_url');
    const avatarPreview = document.getElementById('avatarPreview');
    if (avatarInput && avatarPreview) {
        const original = avatarPreview.src;
        avatarInput.addEventListener('input', function() {
            avatarPreview.src = this.value.trim() || original;
        });
    }

    // Buka modal otomatis jika ada error validasi
    @if ($errors->any())
        openEditModal();
    @endif

    // Close modal when clicking outside
    const editModal = document.getElementById('editProfileModal');
    if (editModal) {
        editModal.addEventListener('click', function(e) {
            if (e.target === this) closeEditModal();
        });
    }

    // Auto-hide success message after 5 seconds
    const successMessage = document.querySelector('.success-message');
    if (successMessage) {
        setTimeout(() => {
            successMessage.style.opacity = '0';
            setTimeout(() => successMessage.remove(), 300);
        }, 5000);
    }
});

// Escape key to close modal
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeEditModal();
});
</script>
@endpush
