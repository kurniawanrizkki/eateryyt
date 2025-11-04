<div class="sidebar">
    <!-- Logo Section -->
    <a href="/" class="logo-eatery">
        <div class="logo-container">
            <img src="{{asset('assets/img/Screenshot_2024-05-24_092823-removebg-preview 2.png')}}" alt="Eatery Logo">
        </div>
        <span class="logo-text">EATERY UM</span>
    </a>

    <hr class="sidebar-divider">

    <!-- Navigasi Utama -->
    <h6 class="sidebar-heading">NAVIGASI UTAMA</h6>

    <ul class="sidebar-nav">
        <!-- Beranda -->
        <li class="nav-item">
            <a href="{{Route('dashboardIndex')}}"
               class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                <span class="nav-text">Beranda</span>
            </a>
        </li>

        <!-- Profil -->
        <li class="nav-item">
            <a href="{{Route('profilIndex')}}"
               class="nav-link {{ request()->is('profil') ? 'active' : '' }}">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                </svg>
                <span class="nav-text">Profil</span>
            </a>
        </li>

<li class="nav-item">
    <a href="{{Route('bagikanIndex')}}"
        class="nav-link {{ request()->is('bagikan') ? 'active' : '' }}">
        <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
            {{-- IKON PANAH BAGIKAN (SHARE) --}}
            <path fill-rule="evenodd" d="M15.75 4.5a3 3 0 11-6 0 3 3 0 016 0zm-6 9a3 3 0 11-6 0 3 3 0 016 0zm11.45-2.28a.75.75 0 01.29 1.05l-4.25 7a.75.75 0 01-1.39-.02l-1.42-3.83-4.32 4.32a.75.75 0 11-1.06-1.06l4.75-4.75-.82-2.22a.75.75 0 01.37-.87l4.5-2a.75.75 0 01.83.21z" clip-rule="evenodd" />
        </svg>
        <span class="nav-text">Bagikan</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{Route('scanqrIndex')}}"
        class="nav-link {{ request()->is('scanqr') ? 'active' : '' }}">
        <svg class="nav-icon" fill="currentColor" viewBox="0 0 20 20">
            {{-- IKON QR CODE KOTAK --}}
            <path fill-rule="evenodd" d="M3 3h4V1H3a2 2 0 00-2 2v4h2V3zm14 0h-4V1h4a2 2 0 012 2v4h-2V3zm-4 16h4v-2h-4v2zm-6 0h4V1h-4v18zm-2 0H3v-4h2v4zM15 9h2V7h-2v2z" clip-rule="evenodd" />
        </svg>
        <span class="nav-text">Scanqr</span>
    </a>
</li>
   </ul>

    <hr class="sidebar-divider">

    <!-- Aksi dan Informasi -->
    <h6 class="sidebar-heading">AKSI & INFORMASI</h6>

    <ul class="sidebar-nav">
        <!-- Notifikasi -->
        <li class="nav-item">
            <a href="#"
               class="nav-link"
               data-bs-toggle="modal"
               data-bs-target="#exampleModal">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                </svg>
                <span class="nav-text">Notifikasi</span>
                <span class="notification-badge"></span>
            </a>
        </li>
    </ul>

    <hr class="sidebar-divider">

    <!-- Keluar Section -->
    <div class="sidebar-logout">
        <h6 class="sidebar-heading">KELUAR</h6>
        <a href="{{ Route('logout') }}">
            <button class="logout-btn">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd"/>
                </svg>
                <span class="nav-text">Logout</span>
            </button>
        </a>
    </div>
</div>

<!-- Modal Notifikasi -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-notification">
            <!-- Modal Header -->
            <div class="modal-header-custom">
                <div class="modal-header-content">
                    <div class="modal-icon">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                        </svg>
                    </div>
                    <h1 class="modal-title-custom">Notifikasi</h1>
                </div>
                <button type="button" class="modal-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body-custom">
                <div class="notification-list">
                    <!-- Notification Item Example -->
                    <div class="notification-item">
                        <div class="notification-icon-wrapper">
                            <svg fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                            </svg>
                        </div>
                        <div class="notification-content">
                            <h3 class="notification-title">Notifikasi Baru</h3>
                            <p class="notification-text">Anda memiliki makanan gratis yang siap diklaim!</p>
                            <span class="notification-time">2 jam yang lalu</span>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div class="empty-state">
                        <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                        <p class="empty-title">Tidak ada notifikasi baru</p>
                        <p class="empty-subtitle">Notifikasi Anda akan muncul di sini</p>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer-custom">
                <button type="button" class="modal-btn-close" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Sidebar Styles */
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    height: 100vh;
    background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%);
    box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
    padding: 1rem;
    z-index: 1000;
    transition: width 0.3s ease;
    overflow-x: hidden;
    overflow-y: auto;
}

/* Scrollbar styling */
.sidebar::-webkit-scrollbar {
    width: 4px;
}

.sidebar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
}

.sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.3);
    border-radius: 10px;
}

/* Logo Section */
.logo-eatery {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.5rem;
    text-decoration: none;
    gap: 0.75rem;
}

.logo-container {
    background: white;
    border-radius: 0.75rem;
    padding: 0.75rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.logo-container:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.logo-container img {
    width: 3rem;
    height: 3rem;
    object-fit: contain;
}

.logo-text {
    color: white;
    font-weight: 700;
    font-size: 1.25rem;
    white-space: nowrap;
}

/* Divider */
.sidebar-divider {
    border: none;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
    margin: 1rem 0;
}

/* Section Heading */
.sidebar-heading {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.65rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 0.75rem;
    padding: 0 0.5rem;
}

/* Navigation */
.sidebar-nav {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.nav-item {
    width: 100%;
}

.nav-link {
    display: flex;
    align-items: center;
    padding: 0.75rem 1rem;
    border-radius: 0.75rem;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
    gap: 0.75rem;
}

.nav-link:hover {
    background: rgba(59, 130, 246, 0.5);
    transform: translateX(2px);
}

.nav-link.active {
    background: white;
    color: #2563eb;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.nav-icon {
    width: 1.5rem;
    height: 1.5rem;
    flex-shrink: 0;
}

.nav-text {
    font-weight: 600;
    white-space: nowrap;
}

/* Notification Badge */
.notification-badge {
    position: absolute;
    top: 0.5rem;
    right: 0.5rem;
    width: 0.5rem;
    height: 0.5rem;
    background: #ef4444;
    border-radius: 50%;
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Logout Section */
.sidebar-logout {
    margin-top: auto;
    padding-top: 1rem;
}

.logout-btn {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    background: white;
    color: #2563eb;
    border: none;
    border-radius: 0.75rem;
    font-weight: 600;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    cursor: pointer;
    transition: all 0.3s ease;
}

.logout-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

/* Modal Styles */
.modal-notification {
    border-radius: 1.5rem;
    border: 2px solid #bfdbfe;
    overflow: hidden;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
}

.modal-header-custom {
    background: linear-gradient(90deg, #3b82f6 0%, #2563eb 100%);
    padding: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header-content {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.modal-icon {
    width: 2.5rem;
    height: 2.5rem;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-icon svg {
    width: 1.5rem;
    height: 1.5rem;
    color: #2563eb;
}

.modal-title-custom {
    font-size: 1.25rem;
    font-weight: 700;
    color: white;
    margin: 0;
}

.modal-close {
    background: none;
    border: none;
    color: white;
    cursor: pointer;
    padding: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.modal-close:hover {
    opacity: 0.7;
}

.modal-close svg {
    width: 1.5rem;
    height: 1.5rem;
}

.modal-body-custom {
    background: white;
    padding: 1.5rem;
}

.notification-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1rem;
    background: #eff6ff;
    border-radius: 0.75rem;
    transition: all 0.2s ease;
    cursor: pointer;
}

.notification-item:hover {
    background: #dbeafe;
}

.notification-icon-wrapper {
    width: 2.5rem;
    height: 2.5rem;
    background: #3b82f6;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.notification-icon-wrapper svg {
    width: 1.25rem;
    height: 1.25rem;
    color: white;
}

.notification-content {
    flex: 1;
}

.notification-title {
    font-weight: 600;
    color: #1f2937;
    margin: 0 0 0.25rem 0;
    font-size: 0.95rem;
}

.notification-text {
    color: #6b7280;
    margin: 0;
    font-size: 0.875rem;
}

.notification-time {
    color: #3b82f6;
    font-size: 0.75rem;
    margin-top: 0.5rem;
    display: inline-block;
}

.empty-state {
    text-align: center;
    padding: 2rem 1rem;
}

.empty-icon {
    width: 5rem;
    height: 5rem;
    color: #d1d5db;
    margin: 0 auto 1rem;
}

.empty-title {
    color: #6b7280;
    font-weight: 500;
    margin: 0 0 0.25rem 0;
}

.empty-subtitle {
    color: #9ca3af;
    font-size: 0.875rem;
    margin: 0;
}

.modal-footer-custom {
    background: #f9fafb;
    padding: 1rem 1.5rem;
    display: flex;
    justify-content: flex-end;
}

.modal-btn-close {
    padding: 0.5rem 1.5rem;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 0.5rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.modal-btn-close:hover {
    background: #2563eb;
}

/* Responsive Styles */
@media (max-width: 1023px) {
    .sidebar {
        width: 5rem;
    }

    .logo-text,
    .nav-text,
    .sidebar-heading {
        display: none;
    }

    .logo-eatery {
        justify-content: center;
    }

    .nav-link {
        justify-content: center;
        padding: 0.75rem;
    }

    .notification-badge {
        right: 1rem;
    }
}

@media (min-width: 1024px) {
    .sidebar {
        width: 16rem;
    }

    .logo-text,
    .nav-text,
    .sidebar-heading {
        display: block;
    }

    .logo-eatery {
        justify-content: flex-start;
    }

    .nav-link {
        justify-content: flex-start;
    }
}

/* Animation */
@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}
</style>
