<!--sidebar-->
<div class="sidebar" data-background-color="dark">
  <div class="sidebar-logo">
    <!--header section-->
    <div class="logo-header" data-background-color="dark">
      <a href="{{ url('admin/dashboard') }}" class="logo">
        <img src="{{ asset('public/admin/images/Final-Logo-BMS 2 (1) - Copy.png') }}" alt="navbar brand" class="navbar-brand" height="20"/>
      </a>
      <div class="nav-toggle">
        <button class="btn btn-toggle toggle-sidebar">
          <i class="gg-menu-right"></i>
        </button>
        <button class="btn btn-toggle sidenav-toggler">
          <i class="gg-menu-left"></i>
        </button>
      </div>
      <button class="topbar-toggler more">
        <i class="gg-more-vertical-alt"></i>
      </button>
    </div>
  </div>
  <div class="sidebar-wrapper scrollbar scrollbar-inner">
    <div class="sidebar-content">
      <ul class="nav nav-secondary">
        <!--dashboard section-->
        <li class="nav-item {{ Request::is('admin/dashboard') ? 'active' : '' }}">
            <a href="{{ url('admin/dashboard') }}">
              <i class="fas fa-home"></i>
              <p>Dashboard</p>
            </a>
        </li>
       @php 
          $isEventsActive = Request::is('organizer/events','organizer/event-create','organizer/edit-event/*','organizer/event/*');
        @endphp
         <li class="nav-item {{ $isEventsActive ? 'active' : '' }}">
          <a data-bs-toggle="collapse" href="#eventsMenu" aria-expanded="{{ $isEventsActive ? 'true' : 'false' }}">
            <i class="fas fa-file-alt"></i>
              <p>Events</p>
            <span class="caret"></span>
          </a>
          <div class="collapse {{ $isEventsActive ? 'show' : '' }}" id="eventsMenu">
            <ul class="nav nav-collapse">
              <li class="{{ Request::is('organizer/event') || Request::is('organizer/event-create') || Request::is('organizer/edit-event/*') || Request::is('organizer/event/*') ? 'active' : '' }}">
                <a href="{{ url('organizer/events') }}">
                  <span class="sub-item">All Events</span>
                </a>
              </li>
            </ul>
          </div>
        </li>


        <!--logout section-->
        <li class="nav-item">
          <a href="{{ route('logout') }}" class="nav-link"  onclick="event.preventDefault();
            document.getElementById('logout-form').submit();">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>
              Logout
            </p>
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
          </form>
        </li>
      </ul>
    </div>
  </div>
</div>
