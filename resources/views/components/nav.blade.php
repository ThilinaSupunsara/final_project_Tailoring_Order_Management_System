<nav style="background-color: #000000" class="navbar navbar-expand-lg">
    <img src="{{ asset('uploads/images/LOGO.png') }}" alt="Logo" width="80" height="67">
        <div class="container-fluid">
          <a class="navbar-brand" href="/" style="color: #ffffff">
            <link class="d-inline-block align-text-top">
            𝓔𝓐𝓢𝓨𝓛𝓘𝓕𝓔 𝓢𝓞𝓛𝓤𝓣𝓘𝓞𝓝
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            @if (Route::has('login'))
            <ul class="nav navbar-nav navbar-right">

                @auth
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-dark" ><span class="glyphicon glyphicon-log-in" style="color: #ffffff"></span> Log Out</button>
                    </form>
                </li>
            @else
                <li>
                    <a
                        href="{{ route('login') }}"
                        style="color: #ffffff"><span class="glyphicon glyphicon-log-in"></span>
                        Login
                    </a>
                </li>

                @if (Route::has('register'))
                    <li>
                        <a
                            href="{{ route('register') }}"
                            style="color: #ffffff"><span class="glyphicon glyphicon-user"></span>
                            Register
                        </a>
                    </li>
                @endif
            @endauth
              </ul>
              @endif
          </div>
        </div>
      </nav>

<style>

    .navbar-nav > li > a:hover {
        background-color: #333333; 
        }
    .navbar{
        margin-bottom:0%;
    }

</style>

