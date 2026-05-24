<aside class="sidebar scrollbar-thin">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-cross"></i></div>
        <h3>Clinic<span>MS</span></h3>
    </div>
    <div class="sidebar-nav">
        <div class="sidebar-section">Main</div>
        <a href="{{ route('doctor.dashboard') }}" class="nav-link {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}">
            <i class="fas fa-th-large"></i> Dashboard
        </a>

        <div class="sidebar-section">My Work</div>
        <a href="{{ route('doctor.appointments') }}" class="nav-link {{ request()->routeIs('doctor.appointments*') ? 'active' : '' }}">
            <i class="fas fa-calendar-check"></i> Appointments
            <span class="badge-nav">{{ App\Models\Appointment::where('doctor_id', auth()->user()->doctor?->id)->where('status','pending')->count() }}</span>
        </a>
        <a href="{{ route('doctor.patients') }}" class="nav-link {{ request()->routeIs('doctor.patients*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> My Patients
        </a>
        <a href="{{ route('doctor.waiting-list') }}" class="nav-link {{ request()->routeIs('doctor.waiting-list') ? 'active' : '' }}">
            <i class="fas fa-clock"></i> Waiting List
            <span class="badge-nav">{{ App\Models\WaitingList::where('doctor_id', auth()->user()->doctor?->id)->where('status','waiting')->count() }}</span>
        </a>

        <div class="sidebar-section">Settings</div>
        <a href="{{ route('doctor.schedule') }}" class="nav-link {{ request()->routeIs('doctor.schedule') ? 'active' : '' }}">
            <i class="fas fa-clock"></i> My Schedule
        </a>
        <a href="{{ route('doctor.profile') }}" class="nav-link {{ request()->routeIs('doctor.profile') ? 'active' : '' }}">
            <i class="fas fa-user-md"></i> My Profile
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
