@extends('layouts.app_nonavfooter', ['titre' => 'Connexion'])

@section('main')
    <div class="container">

        <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

                        <div class="d-flex justify-content-center py-4">
                            <a href="{{ route('welcome') }}" class="logo d-flex align-items-center w-auto">
                                <img src="assets/img/logo.jpg" alt="">
                                <h4 class="d-none d-lg-block">{{ env('APP_NAME') }}</h4>
                            </a>
                        </div><!-- End Logo -->
                        <div class="card">
                            <div class="card-body pt-3">
                                <div class="pt-4 pb-2">
                                    <h5 class="card-title text-center pb-0 fs-4">Connetez-vous</h5>
                                    <p class="text-center small">Entrez vos identifiants svp !</p>
                                </div>
                                <!-- Bordered Tabs -->
                                <ul class="nav nav-tabs nav-tabs-bordered">

                                    <li class="nav-item">
                                        <button class="nav-link @if (old('place') == null || old('place') == 'user') active @endif" data-bs-toggle="tab"
                                            data-bs-target="#profile-overview">Utilisateur</button>
                                    </li>

                                    <li class="nav-item">
                                        <button class="nav-link @if (old('place') != null && old('place') == 'institution')  active @endif" data-bs-toggle="tab"
                                            data-bs-target="#profile-edit">Institution</button>
                                    </li>
                                </ul>
                                <div class="tab-content pt-2">

                                    <div class="tab-pane fade @if (old('place') == null || old('place') == 'user') show active @endif  profile-overview"
                                        id="profile-overview">
                                        <form class="row g-3 needs-validation" novalidate method="POST"
                                            action="{{ route('login') }}">
                                            @csrf
                                            <input type="hidden" name="place" value="user">
                                            <div class="col-12">
                                                <label for="yourUsername" class="form-label">Télephone</label>
                                                <div class="input-group ">
                                                    <span class="input-group-text" id="inputGroupPrepend"><i
                                                            class="ri-phone-line" aria-hidden="true"></i></span>
                                                    <input type="text" value="{{ old('phone') }}" name="phone"
                                                        class="form-control" id="yourUsername" required>

                                                </div>
                                                @error('phone')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="col-12">
                                                <label for="yourPassword" class="form-label">Mot de passe</label>
                                                <div class="input-group ">
                                                    <span class="input-group-text" id="inputGroupPrepend"><i
                                                            class="ri-key-line" aria-hidden="true"></i></span>
                                                    <input type="password" name="password" class="form-control"
                                                        id="yourPassword" required>

                                                </div>
                                                @error('password')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="col-12">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="remember"
                                                        value="true" id="rememberMe">
                                                    <label class="form-check-label" for="rememberMe">Se souvenir de
                                                        moi</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button class="btn btn-primary w-100" type="submit">Connexion</button>
                                            </div>
                                            <div class="col-12">
                                                <p class="small mb-0">Pas de compte ? <a
                                                        href="{{ route('register') }}">Créer un compte</a></p>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="tab-pane fade profile-edit pt-3 @if (old('place') != null && old('place') == 'institution') show active @endif" id="profile-edit">

                                        <!-- Profile Edit Form -->
                                        <form class="row g-3 needs-validation " novalidate method="POST" action="{{ route('login') }}">
                                            @csrf
                                            <div class="col-12">
                                                <input type="hidden" name="place" value="institution">
                                                <label for="yourUsername" class="form-label">Adresse Email</label>
                                                <div class="input-group ">
                                                    <span class="input-group-text" id="inputGroupPrepend">
                                                        <i class="ri-mail-line"></i>
                                                    </span>
                                                    <input type="text" name="email" class="form-control"
                                                        id="yourUsername" required>

                                                </div>
                                                @error('email')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-12">
                                                <label for="inputKey" class="form-label">Mot de passe</label>
                                                <div class="input-group ">
                                                    <span class="input-group-text" id="inputKey"><i class="ri-key-line"
                                                            aria-hidden="true"></i></span>
                                                    <input type="password" name="password" class="form-control"
                                                        id="yourPassword" required>

                                                </div>
                                                @error('password')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="col-12">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="remember"
                                                        value="true" id="rememberMe">
                                                    <label class="form-check-label" for="rememberMe">Se souvenir de
                                                        moi</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button class="btn btn-primary w-100" type="submit">Connexion</button>
                                            </div>
                                            <div class="col-12">
                                                <p class="small mb-0">Pas de compte ? <a
                                                        href="{{ route('register') }}">Créer un compte</a></p>
                                            </div>
                                        </form>
                                        <!-- End Profile Edit Form -->

                                    </div>


                                </div><!-- End Bordered Tabs -->

                            </div>
                        </div>



                    </div>
                </div>
            </div>

        </section>

    </div>
    {{-- <div class="">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Login') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> --}}
@endsection
