<aside class="sidebar scrollbar-thin">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-cross"></i></div>
        <h3>Clinic<span>MS</span></h3>
    </div>
    <div class="sidebar-nav">
        <div class="sidebar-section">Main</div>
        <a href="{{ route('patient.dashboard') }}" class="nav-link {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}">
            <i class="fas fa-th-large"></i> Dashboard
        </a>

        <div class="sidebar-section">Medical</div>
        <a href="{{ route('patient.appointments') }}" class="nav-link {{ request()->routeIs('patient.appointments*') ? 'active' : '' }}">
            <i class="fas fa-calendar-check"></i> Appointments
        </a>
        <a href="{{ route('patient.timeline') }}" class="nav-link {{ request()->routeIs('patient.timeline') ? 'active' : '' }}">
            <i class="fas fa-timeline"></i> Medical Timeline
        </a>
        <a href="{{ route('patient.medical-records') }}" class="nav-link {{ request()->routeIs('patient.medical-records') ? 'active' : '' }}">
            <i class="fas fa-notes-medical"></i> Medical Records
        </a>
        <a href="{{ route('patient.prescriptions') }}" class="nav-link {{ request()->routeIs('patient.prescriptions') ? 'active' : '' }}">
            <i class="fas fa-prescription"></i> Prescriptions
        </a>

        <div class="sidebar-section">Billing</div>
        <a href="{{ route('patient.billing') }}" class="nav-link {{ request()->routeIs('patient.billing*') ? 'active' : '' }}">
            <i class="fas fa-file-invoice-dollar"></i> My Invoices
        </a>

        <div class="sidebar-section">Account</div>
        <a href="{{ route('patient.profile') }}" class="nav-link {{ request()->routeIs('patient.profile') ? 'active' : '' }}">
            <i class="fas fa-user"></i> My Profile
        </a>
    </div>
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>
</aside>
