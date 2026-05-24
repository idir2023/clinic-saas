<aside class="sidebar scrollbar-thin">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-cross"></i></div>
        <h3>Clinic<span>MS</span></h3>
    </div>
    <div class="sidebar-nav">
        <div class="sidebar-section">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-th-large"></i> Dashboard
        </a>

        <div class="sidebar-section">Management</div>
        <a href="{{ route('admin.patients.index') }}" class="nav-link {{ request()->routeIs('admin.patients*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Patients
            <span class="badge-nav">{{ App\Models\Patient::count() }}</span>
        </a>
        <a href="{{ route('admin.doctors.index') }}" class="nav-link {{ request()->routeIs('admin.doctors*') ? 'active' : '' }}">
            <i class="fas fa-user-md"></i> Doctors
            <span class="badge-nav">{{ App\Models\Doctor::count() }}</span>
        </a>
        <a href="{{ route('admin.appointments.index') }}" class="nav-link {{ request()->routeIs('admin.appointments*') ? 'active' : '' }}">
            <i class="fas fa-calendar-check"></i> Appointments
            <span class="badge-nav">{{ App\Models\Appointment::where('status','pending')->count() }}</span>
        </a>
        <a href="{{ route('admin.billing.index') }}" class="nav-link {{ request()->routeIs('admin.billing*') ? 'active' : '' }}">
            <i class="fas fa-file-invoice-dollar"></i> Billing
        </a>

        <div class="sidebar-section">Intelligence</div>
        <a href="{{ route('admin.analytics') }}" class="nav-link {{ request()->routeIs('admin.analytics*') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i> Analytics
        </a>
        <a href="{{ route('admin.activity-logs') }}" class="nav-link {{ request()->routeIs('admin.activity-logs') ? 'active' : '' }}">
            <i class="fas fa-history"></i> Activity Logs
        </a>
        <a href="{{ route('admin.waiting-list') }}" class="nav-link {{ request()->routeIs('admin.waiting-list') ? 'active' : '' }}">
            <i class="fas fa-clock"></i> Waiting List
            <span class="badge-nav">{{ App\Models\WaitingList::where('status','waiting')->count() }}</span>
        </a>

        <div class="sidebar-section">System</div>
        <a href="{{ route('admin.reports') }}" class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
            <i class="fas fa-chart-bar"></i> Reports
        </a>
        <a href="{{ route('admin.settings') }}" class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
            <i class="fas fa-cog"></i> Settings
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
