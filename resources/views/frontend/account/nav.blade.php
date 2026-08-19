<div class="col-lg-3">
    <div class="account-sidebar rounded-4 p-4">
        <div class="text-center mb-4">
            <div class="avatar-ring mx-auto mb-3">
                <img src="{{ media(auth('web')->user()->avatar, 'assets/img/testimonial/01.jpg') }}" alt="{{ auth('web')->user()->name }}">
            </div>
            <h6 class="mb-0 fw-bold user-name">{{ auth('web')->user()->name }}</h6>
            <p class="small user-email mb-0">{{ auth('web')->user()->email }}</p>
        </div>
        <ul class="list-unstyled account-nav">
            <li class="{{ request()->routeIs('account.dashboard') ? 'active' : '' }}">
                <a href="{{ route('account.dashboard') }}"><i class="far fa-gauge"></i>Dashboard</a>
            </li>
            <li class="{{ request()->routeIs('account.bookings*') ? 'active' : '' }}">
                <a href="{{ route('account.bookings') }}"><i class="far fa-suitcase-rolling"></i>My Bookings</a>
            </li>
            <li class="{{ request()->routeIs('account.wishlist') ? 'active' : '' }}">
                <a href="{{ route('account.wishlist') }}"><i class="far fa-heart"></i>Wishlist</a>
            </li>
            <li class="{{ request()->routeIs('account.profile') ? 'active' : '' }}">
                <a href="{{ route('account.profile') }}"><i class="far fa-user"></i>Profile</a>
            </li>
            <li class="logout-item">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"><i class="far fa-arrow-right-from-bracket"></i>Logout</button>
                </form>
            </li>
        </ul>
    </div>
</div>

{{--
    Shared stylesheet for the entire "My Account" section (dashboard, bookings,
    booking-show, wishlist, profile). Pushed once here since nav.blade.php is
    included on every account page — avoids repeating a <style> block six times.
    Requires @stack('styles') in frontend.layouts.app's <head>.
--}}
@once
@push('styles')
<style>
/* ===== Layout ===== */
.account-page{ background:var(--theme-bg-light); }
.account-card{
    background:var(--color-white);
    border:1px solid var(--border-info-color2);
    box-shadow:var(--box-shadow3);
    border-radius:1rem;
}

/* ===== Page header ===== */
.account-page-header{ margin-bottom:1.75rem; }
.account-page-header h4{ color:var(--theme-color2); font-weight:700; margin-bottom:2px; }
.account-page-header p{ color:var(--body-text-color); font-size:.9rem; margin-bottom:0; }

/* ===== Sidebar ===== */
.account-sidebar{
    background:var(--color-white);
    border:1px solid var(--border-info-color2);
    box-shadow:var(--box-shadow);
    border-radius:1rem;
    position:sticky;
    top:24px;
}
.avatar-ring{
    width:84px;height:84px;padding:3px;border-radius:50%;
    background:linear-gradient(135deg,var(--theme-color),var(--theme-color3));
    display:flex;align-items:center;justify-content:center;
}
.avatar-ring img{
    width:100%;height:100%;border-radius:50%;object-fit:cover;
    border:3px solid var(--color-white);
}
.user-name{ color:var(--color-dark); }
.user-email{ color:var(--body-text-color); font-size:.8rem; word-break:break-all; }

.account-nav li{ margin-bottom:4px; }
.account-nav a,
.account-nav button{
    display:flex;align-items:center;gap:10px;width:100%;
    padding:10px 14px;border-radius:8px;text-decoration:none;
    font-weight:500;font-size:.9rem;color:var(--color-dark);
    background:transparent;border:1px solid transparent;
    transition:var(--transition2);
}
.account-nav a i,
.account-nav button i{ color:var(--body-text-color); width:16px; text-align:center; font-size:.9rem; }
.account-nav a:hover{ background:var(--theme-bg-light2); }
.account-nav li.active a{ background:var(--theme-color2); color:var(--color-white); }
.account-nav li.active a i{ color:var(--theme-color); }
.logout-item{ margin-top:8px; padding-top:12px; border-top:1px solid var(--border-info-color2); }
.logout-item button{ background:none; border:none; color:var(--color-red) !important; cursor:pointer; }
.logout-item button i{ color:var(--color-red) !important; }
.logout-item button:hover{ background:rgba(220,38,38,.06); }

/* ===== Welcome banner (dashboard) ===== */
.welcome-banner{
    background:linear-gradient(135deg,var(--theme-color2) 0%,#1E293B 100%);
    border-radius:1rem;
    position:relative;
    overflow:hidden;
}
.welcome-banner::after{
    content:'';position:absolute;top:0;right:0;width:220px;height:100%;
    background:linear-gradient(135deg,transparent,rgba(212,175,55,.10));
}
.welcome-eyebrow{
    display:block;color:var(--theme-accent);font-size:.75rem;
    text-transform:uppercase;letter-spacing:.08em;font-weight:600;margin-bottom:4px;
}
.welcome-icon{
    width:46px;height:46px;flex-shrink:0;border-radius:10px;
    display:flex;align-items:center;justify-content:center;
    background:rgba(212,175,55,.15); color:var(--theme-color); font-size:1.05rem;
}
.welcome-name{ color:var(--color-white); font-weight:700; font-size:1.15rem; line-height:1.3; }
.btn-outline-luxury{
    display:inline-flex;align-items:center;padding:10px 20px;border-radius:8px;
    border:1px solid var(--theme-color);color:var(--theme-accent);
    font-weight:600;font-size:.85rem;text-decoration:none;
    transition:var(--transition2);position:relative;z-index:1;
    background:transparent;
}
.btn-outline-luxury:hover{ background:var(--theme-color); color:var(--theme-color2); }

/* ===== Stat cards ===== */
.stat-card{
    background:var(--color-white); border:1px solid var(--border-info-color2);
    box-shadow:var(--box-shadow3); border-radius:1rem; padding:20px; transition:var(--transition2);
}
.stat-card:hover{ box-shadow:var(--box-shadow2); border-color:rgba(212,175,55,.25); }
.stat-icon{
    width:46px;height:46px;flex-shrink:0;border-radius:10px;
    display:flex;align-items:center;justify-content:center;
    background:var(--theme-bg-light2); color:var(--theme-color3); font-size:1.05rem;
}
.stat-card h3{ color:var(--theme-color2); }
.stat-label{ color:var(--body-text-color); }

/* ===== Section heading (reused across cards) ===== */
.section-heading{ color:var(--theme-color2); font-weight:700; }
.section-subtext{ color:var(--body-text-color); font-size:.83rem; }
.view-all{ color:var(--theme-color3); font-size:.85rem; font-weight:600; text-decoration:none; }
.view-all:hover{ color:var(--theme-color); }

/* ===== Tables ===== */
.premium-table thead tr{ border-bottom:2px solid var(--theme-color2); }
.premium-table thead th{
    color:var(--theme-color2); text-transform:uppercase; font-size:.7rem;
    letter-spacing:.05em; font-weight:700; padding-bottom:12px; border:none; white-space:nowrap;
}
.premium-table tbody tr{ border-bottom:1px solid var(--border-info-color2); }
.premium-table tbody tr:last-child{ border-bottom:none; }
.premium-table tbody tr:hover{ background:var(--theme-bg-light2); }
.premium-table td{ color:var(--body-text-color); padding:14px 8px; font-size:.9rem; vertical-align:middle; }
.booking-code{ color:var(--theme-color3); font-weight:700; text-decoration:none; }
.booking-code:hover{ color:var(--theme-color); text-decoration:underline; }
.amount-cell{ color:var(--theme-color2); font-weight:600; }

/* ===== Status badges ===== */
.status-badge{
    padding:5px 14px; border-radius:6px; font-size:.7rem; font-weight:600;
    text-transform:uppercase; letter-spacing:.02em; white-space:nowrap;
}
.status-confirmed{ background:rgba(34,197,94,.1); color:var(--color-green); }
.status-pending{ background:rgba(212,175,55,.15); color:var(--theme-color3); }
.status-cancelled{ background:rgba(220,38,38,.08); color:var(--color-red); }
.status-completed{ background:rgba(30,64,175,.08); color:var(--color-blue); }

/* ===== Empty state ===== */
.empty-state{ color:var(--body-text-color); }
.empty-state i{ font-size:2rem; color:var(--theme-accent); display:block; }

/* ===== Booking detail page ===== */
.detail-table th{
    width:35%; background:var(--theme-bg-light2); color:var(--theme-color2);
    font-weight:600; font-size:.85rem; border-color:var(--border-info-color2);
}
.detail-table td{ color:var(--body-text-color); border-color:var(--border-info-color2); }
.btn-invoice{
    display:inline-flex; align-items:center; padding:11px 24px; border-radius:8px;
    border:1px solid var(--theme-color2); color:var(--theme-color2);
    font-weight:600; font-size:.88rem; text-decoration:none; transition:var(--transition2);
}
.btn-invoice:hover{ background:var(--theme-color2); color:var(--color-white); }

/* ===== Wishlist ===== */
.wishlist-empty{
    background:var(--theme-bg-light2); border:1px dashed var(--border-info-color);
    color:var(--body-text-color); border-radius:1rem; padding:48px; text-align:center;
}
.wishlist-empty i{ font-size:2.2rem; color:var(--theme-color3); display:block; margin-bottom:10px; }
.btn-remove{
    padding:7px 16px; border-radius:20px; font-size:.78rem; font-weight:600;
    border:1px solid var(--color-red); color:var(--color-red); background:transparent;
    transition:var(--transition2);
}
.btn-remove:hover{ background:var(--color-red); color:var(--color-white); }

/* ===== Profile form ===== */
.form-section-title{
    color:var(--theme-color2); font-weight:700; font-size:.95rem;
    text-transform:uppercase; letter-spacing:.04em; margin-bottom:16px;
    padding-bottom:8px; border-bottom:1px solid var(--border-info-color2);
}
.account-form .form-label{ color:var(--theme-color2); font-size:.85rem; font-weight:600; margin-bottom:6px; }
.account-form .form-control,
.account-form .form-select{
    border:1px solid var(--border-info-color); border-radius:8px; padding:10px 14px;
    font-size:.9rem; color:var(--color-dark); background:var(--color-white);
    transition:var(--transition2);
}
.account-form .form-control:focus,
.account-form .form-select:focus{
    border-color:var(--theme-color); box-shadow:0 0 0 3px rgba(212,175,55,.12); outline:none;
}
.account-form .form-hint{ color:var(--body-text-color); font-size:.78rem; }
.btn-save{
    display:inline-flex; align-items:center; padding:12px 32px; border-radius:8px;
    border:none; background:var(--theme-color2); color:var(--color-white);
    font-weight:600; font-size:.9rem; transition:var(--transition2);
}
.btn-save:hover{ background:var(--theme-color3); }

/* ===== Pagination ===== */
.account-page .pagination{ margin-top:1.5rem; }
.account-page .page-link{ color:var(--theme-color2); border-color:var(--border-info-color2); }
.account-page .page-item.active .page-link{
    background:var(--theme-color2); border-color:var(--theme-color2); color:var(--color-white);
}
</style>
@endpush
@endonce
