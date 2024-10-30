<header id="header" class="fixed-top">
    <div class="container d-flex align-items-center">

      <h1 class="logo me-auto"><a href="{{route('welcome')}}">AREC</a></h1>
      <!-- Uncomment below if you prefer to use an image logo -->
      {{-- <a href="index.html" class="logo me-auto"><img src='assets/img/apple-touch-icon.png' alt="" class="img-fluid"></a> --}}
        @php
            if (!isset($place)) {
                $place='';
            }
        @endphp
      <nav id="navbar" class="navbar order-last order-lg-0">
        <ul>
          <li><a class="{{$place=='acceuil'?'active':''}}" href="{{route('welcome')}}">Acceuil</a></li>
          
          <li><a class="{{$place=='formations'?'active':''}}" href="{{route('formations.index')}}">Formations</a></li>
         
          {{-- <li><a class="{{$place=='universite'?'active':''}}" href="{{route('universite.index')}}">Universités</a></li>
          <li><a class="{{$place=='bibliotheque'?'active':''}}" href="{{route('bibliotheque.index')}}">Bibliothèque</a></li>
          <li><a class="{{$place=='evenement'?'active':''}}" href="{{route('event.index')}}">Evénèments</a></li> --}}
          <li><a class="{{$place=='apropos'?'active':''}}" href="{{route('about')}}">Partenariat</a></li>
          <li><a class="{{$place=='apropos'?'active':''}}" href="{{route('about')}}">Apropos</a></li>
          <li><a class="{{$place=='contact'?'active':''}}" href="{{route("contact")}}">Contact</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

        
       
        @guest
            @if (Route::has('login'))
                {{-- <a href="{{route('login')}}" class="get-started-btn btn-success">Partenariat</a> --}}
                <a href="{{route('login')}}" class="get-started-btn">Connexion</a>
            @endif
        @else
            <li class="nav-item dropdown d-flex my-auto">
                <a id="navbarDropdown" class="nav-link dropdown-toggle get-started-btn" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                    <i class="ri-user-line" aria-hidden="true"></i> <span class=" badge bg-white text-primary">16</span>
                </a>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <div><a class="dropdown-item text-center"  href="{{route('profiles.show',Auth::user()?Auth::user()->id:Auth::guard('institution')->user()->id)}}">{{Auth::user()?Auth::user()->prenom:Auth::guard('institution')->user()->name}}</a></div>
                    <div><a class="dropdown-item"  href="#"><hr class="m-0"></a></div>
                    <div>
                        <a class="dropdown-item"  href="#">
                            <button type="button" class="btn btn-light mb-2 btn-block">
                               <i class="ri-message-line"></i> Messages <span class="badge bg-white text-primary">4</span>
                              </button>
                        </a>
                    </div>
                    <div>
                        <a class="dropdown-item"  href="#">
                            <button type="button" class="btn btn-light mb-2 btn-block">
                                <i class="ri-group-line"></i> Groupe <span class="badge bg-white text-primary">4</span>
                              </button>
                        </a>
                    </div>
                    <div>
                        <a class="dropdown-item"  href="#">
                            <button type="button" class="btn btn-light mb-2 btn-block">
                                <i class="ri-bell-line"></i> Notifications <span class="badge bg-white text-primary">4</span>
                            </button>
                        </a>
                    </div>
                    <div><a class="dropdown-item"  href="#"><hr class="m-0"></a></div>
                    <a class="dropdown-item text-center" href="{{ route('logout') }}"
                        onclick="event.preventDefault();
                                        document.getElementById('logout-form').submit();">
                        {{ __('Déconnexion') }}
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </li>
        @endguest
    </div>
  </header><!-- End Header -->