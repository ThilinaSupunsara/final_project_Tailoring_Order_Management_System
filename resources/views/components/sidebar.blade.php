<button id="toggle-btn" class="btn"><span class="glyphicon glyphicon-align-justify"></span></button>


<div class="d-flex flex-column flex-md-row">
    @auth
  <nav id="sidebar" class="bg-black d-md-block">
    <div class="p-4">
      <h4 class="text-white">MENU</h4>
      <ul class="nav flex-column">
        @if (Auth::user()->ProfileType == 'Admin')
        <li class="nav-item">
          <a class="nav-link" href="{{ route('admin.dashboard') }}">Home</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('users.profile') }}">Profile</a>
          </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('admin.UserAccountManagement') }}">User Account Management</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('customer.HireTailor') }}">View Tailors</a>
          </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('admin.HelpCenter') }}">Support Request</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('admin.ManageFAQs') }}">Manage FAQs</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('AdminCustomization.index') }}">Add Customization</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="{{ route('Customization.index') }}">Customization</a>
          </li>
           <li class="nav-item">
            <a class="nav-link" href="{{ route('home') }}">Virtual Try-On</a>
        </li>

        @endif
        @if (Auth::user()->ProfileType == 'Tailor')
        <li class="nav-item">
            <a class="nav-link" href="{{ route('tailor.dashboard') }}">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('users.profile') }}">Profile</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('TailorAppointment.index') }}">Appointment</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('TailorOrder.index', Auth::user()->id) }}">Order</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('chat.index', Auth::user()->id) }}">Message</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('Customization.index') }}">Customization</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('Tailor.AppointmentAvailability') }}">Appointment Availability</a>
          </li>
           <li class="nav-item">
            <a class="nav-link" href="{{ route('home') }}">Virtual Try-On</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('users.HelpCenter') }}">Support and Help Center</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('users.FAQs') }}">FAQs</a>
          </li>


        @endif
        @if (Auth::user()->ProfileType == 'Customer')
        <li class="nav-item">
            <a class="nav-link" href="{{ route('customer.dashboard') }}">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('users.profile') }}">Profile</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('Customization.index') }}">Customization</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('CustomerAppointment.index') }}">Appointment</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('Order.index', Auth::user()->id) }}">Order</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('chat.index', Auth::user()->id) }}">Message</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('users.MeasurementProfile') }}">Measurements</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('home') }}">Virtual Try-On</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('users.HelpCenter') }}">Support and Help Center</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('users.FAQs') }}">FAQs</a>
          </li>
        @endif
      </ul>
    </div>
  </nav>
  @endauth


  <div id="content" class="flex-grow-1">
    @yield('content')
  </div>
</div>


<style>

  #sidebar {
    min-height: 90vh;
    width: 250px;
    background-color: #151618;
    color: #fff;
    transition: width 0.3s ease;
  }

  #sidebar.collapsed {
    width: 0;
    transition: width 0.3s ease;
    overflow: hidden;
  }

  #sidebar .nav-link {
    color: #adb5bd;
    margin-top: 2rem;
  }

  #sidebar .nav-link:hover {
    color: #fff;
  }

  #content {
    transition: margin-left 0.3s ease;
  }

  #content.collapsed {
    margin-left: 0;
    transition: margin-left 0.3s ease;
  }

  @media (max-width: 768px) {
    #sidebar {
      width: 0;
      transition: width 0.3s ease;
    }

    #content {
      margin-left: 0;
    }

    #sidebar.collapsed {
      width: 250px;
    }
  }


  .nav > li > a:hover {
    background-color: #333333;
  }
</style>


<script>
  const toggleButton = document.getElementById('toggle-btn');
  const sidebar = document.getElementById('sidebar');
  const content = document.getElementById('content');

  toggleButton.addEventListener('click', function() {
    sidebar.classList.toggle('collapsed');
    content.classList.toggle('collapsed');
  });
</script>
