@extends('layouts.app_nonavfooter',["titre"=>"Enregistrement"])

@section('main')
<div class="container">

    <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

            <div class="d-flex justify-content-center py-4">
              <a href="{{route('welcome')}}" class="logo d-flex align-items-center w-auto">
                <img src="assets/img/logo.png" alt="">
                <h4 class="d-none d-lg-block">{{env('APP_NAME')}}</h4>
              </a>
            </div><!-- End Logo -->

            <div class="card mb-3">

              <div class="card-body">
                <div class="pt-4 pb-2">
                  <h5 class="card-title text-center pb-0 fs-4">Créer un compte</h5>
                </div>
                <ul class="nav nav-tabs nav-tabs-bordered">
                  
                  <li class="nav-item">
                   
                    <button class="nav-link @if (old('place')==null||old('place')=='user') active @endif" data-bs-toggle="tab" data-bs-target="#profile-overview">Utilisateur</button>
                  </li>
    
                  <li class="nav-item">
                    <button class="nav-link  @if (old('place')=='institution') active @endif" data-bs-toggle="tab" data-bs-target="#profile-edit">Institution</button>
                  </li>
                </ul>
                <div class="tab-content pt-2">
                  <div class="tab-pane fade show  @if (old('place')==null||old('place')=='user') active @endif profile-overview" id="profile-overview">
                    <form class="row g-3 needs-validation" novalidate method="POST" action="{{ route('register') }}">
                      @csrf
                      <input type="hidden" name="place" value="user">
                      <div class="col-12">
                        <label for="yourName" class="form-label">Votre prénom</label>
                        <input type="text" value="{{old('prenom')}}" name="prenom" class="form-control" id="yourName" required>
                        @error('prenom')
                          <small class="text-danger">{{$message}}</small>
                        @enderror
                      </div>
                      <div class="col-12">
                        <label for="yourName" class="form-label">Votre nom</label>
                        <input type="text" value="{{old('name')}}" name="name" class="form-control" id="yourName" required>
                        @error('name')
                          <small class="text-danger">{{$message}}</small>
                        @enderror
                      </div>
                      <div class="col-12">
                        <label for="yourSexe" class="form-label">Sexe</label>
                        <select name="sexe" id="" class="select-custom form-control">
                          <option selected value="homme">Homme</option>
                          <option  value="femme">Femme</option>
                        </select>
                      </div>
                      <div class="col-12">
                        <label for="yourPays" class="form-label">Votre pays</label>
                        <select name="pays" id="yourPays" class="select-custom form-control">
                          <option selected value="Congo Kinshasa">Congo Kinshasa</option>
                          <option  value="Congo Brazza">Congo Brazza</option>
                        </select>
                      </div>
                      <div class="col-12">
                        <label for="youradresse" class="form-label">Adresse physique</label>
                        <input type="text" value="{{old('adresse')}}" name="adresse" class="form-control" id="youradresse" required>
                        @error('adresse')
                          <small class="text-danger">{{$message}}</small>
                        @enderror
                      </div>
                      <div class="col-12">
                        <label for="yourUsername" class="form-label">Télephone</label>
                        <div class="input-group has-validation">
                          <span class="input-group-text" id="inputGroupPrepend">+243</span>
                          <input type="text" value="{{old('phone')}}" name="phone" class="form-control" id="yourUsername" required>
                          
                        </div>
                        @error('phone')
                          <small class="text-danger">{{$message}}</small>
                        @enderror
                      </div>
                      <div class="col-12">
                        <label for="yourEmail" class="form-label">Adresse email</label>
                        <input placeholder="Pas obligaotire" type="email" value="{{old('email')}}" name="email" class="form-control" id="yourEmail" required>
                        @error('email')
                          <small class="text-danger">{{$message}}</small>
                        @enderror
                      </div>
                      <div class="col-12">
                        <label for="yourEmail" class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" id="yourEmail" required>
                        @error('password')
                          <small class="text-danger">{{$message}}</small>
                        @enderror
                      </div>
    
                      <div class="col-12">
                        <label for="yourPassword" class="form-label">Confirmation mot de passe</label>
                        <input type="password" name="password_confirmation" required class="form-control" id="yourPassword" required>
                        </div>
    
                      <div class="col-12">
                        <div class="form-check">
                          <input class="form-check-input" name="terms" type="checkbox" value="" id="acceptTerms" required>
                          <label class="form-check-label" for="acceptTerms">J'accepte les <a href="#"> termes et conditions</a></label>
                          <div class="invalid-feedback">You must agree before submitting.</div>
                        </div>
                      </div>
                      <div class="col-12">
                        <button class="btn btn-primary w-100" type="submit">S'enregistrer</button>
                      </div>
                      <div class="col-12">
                        <p class="small mb-0">Déjà un compte ? <a href="{{route('login')}}">Connexion</a></p>
                      </div>
                    </form>
                  </div>
                  <div class="tab-pane fade profile-edit pt-3  @if (old('place')=='institution') show  active @endif" id="profile-edit">
                    <form class="row g-3 needs-validation" novalidate method="POST" action="{{ route('register') }}">
                      @csrf
                      <input type="hidden" name="place" value="institution">
                      <div class="col-12">
                        <label for="yourName" class="form-label">Nom de l'institution</label>
                        <input type="text" value="{{old('name')}}" name="name" class="form-control" id="yourName" required>
                        @error('name')
                          <small class="text-danger">{{$message}}</small>
                        @enderror
                      </div>
                      <div class="col-12">
                        <label for="yourEmail" class="form-label">Votre sigle</label>
                        <input type="text" value="{{old('sigle')}}" name="sigle" class="form-control"  required>
                        @error('sigle')
                          <small class="text-danger">{{$message}}</small>
                        @enderror
                      </div>
                      <div class="col-12">
                        <label for="yourEmail" class="form-label">Date de création</label>
                        <input type="text" value="{{old('date_creation')}}" name="date_creation" class="form-control" required>
                        @error('date_creation')
                          <small class="text-danger">{{$message}}</small>
                        @enderror
                      </div>
                      <div class="col-12">
                        <label for="yourPays" class="form-label">Pays</label>
                        <select name="pays" id="yourPays" class="select-custom form-control">
                          <option selected value="homme">Congo Kinshasa</option>
                          <option selected value="homme">Congo Brazza</option>
                        </select>
                      </div>
                      <div class="col-12">
                        <label for="youradresse" class="form-label">Adresse physique</label>
                        <input type="text" value="{{old('adresse')}}" name="adresse" class="form-control" id="youradresse" required>
                        @error('adresse')
                          <small class="text-danger">{{$message}}</small>
                        @enderror
                      </div>
                      <div class="col-12">
                        <label for="yourEmail" class="form-label">Type</label>
                        <select name="type" id="" class="select-custom form-control">
                          @foreach ($types as $type)
                              <option @if ($type==old('type')) selected @endif value="{{$type}}">{{$type}}</option>
                          @endforeach
                        </select>
                      </div>
                      <div class="col-12">
                        <label for="yourEmail" class="form-label">Description</label>
                        <textarea  name="description" id=""  class="form-control">
                          {{old('description')}}
                        </textarea>
                      </div>
                      <div class="col-12">
                        <label for="yourEmail" class="form-label">Ville de l'implentation</label>
                        <input type="text" value="{{old('ville')}}" name="ville" class="form-control"  required>
                        @error('ville')
                          <small class="text-danger">{{$message}}</small>
                        @enderror
                      </div>
                      <div class="col-12">
                        <label for="yourEmail" class="form-label">Votre Email</label>
                        <input type="email" value="{{old('email')}}" name="email" class="form-control" id="yourEmail" required>
                        @error('email')
                          <small class="text-danger">{{$message}}</small>
                        @enderror
                      </div>
    
                      <div class="col-12">
                        <label for="yourUsername" class="form-label">Téléphone</label>
                        <div class="input-group has-validation">
                          <span class="input-group-text" id="inputGroupPrepend">+243</span>
                          <input type="text" value="{{old('phone')}}" name="phone" class="form-control" id="yourUsername" required>
                          
                        </div>
                        @error('phone')
                          <small class="text-danger">{{$message}}</small>
                        @enderror
                      </div>
                      <div class="col-12">
                        <label for="yourPassword" class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" id="yourPassword" required>
                        @error('password')
                          <small class="text-danger">{{$message}}</small>
                        @enderror
                      </div>
                      <div class="col-12">
                        <label for="yourPassword" class="form-label">Confirmation mot de passe</label>
                        <input type="password" name="password_confirmation" class="form-control" id="yourPassword" required>
                       
                      </div>
    
                      <div class="col-12">
                        <div class="form-check">
                          <input class="form-check-input" name="terms" type="checkbox" value="" id="acceptTerms" required>
                          <label class="form-check-label" for="acceptTerms">J'accepte les <a href="#"> termes et conditions</a></label>
                          <div class="invalid-feedback">You must agree before submitting.</div>
                        </div>
                      </div>
                      <div class="col-12">
                        <button class="btn btn-primary w-100" type="submit">S'enregistrer</button>
                      </div>
                      <div class="col-12">
                        <p class="small mb-0">Déjà un compte ? <a href="{{route('login')}}">Connexion</a></p>
                      </div>
                    </form>
                  </div>
                </div>
                

              </div>
            </div>
          </div>
        </div>
      </div>

    </section>

  </div>
{{-- <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Register') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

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
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> --}}
@endsection
