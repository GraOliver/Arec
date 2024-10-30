@extends('layouts.app',["titre"=>"Bienvenue !",'place'=>'acceuil'])

@section('hero')
<div class="pagetitle">
    <h1>Profile</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item">Users</li>
        <li class="breadcrumb-item active">Profile</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section profile">
    <div class="row">
      <div class="col-xl-4">

        <div class="card">
          <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

            @livewire('images.photo-profile')
            <h2>{{Auth::user()?Auth::user()->prenom.' '. Auth::user()->name:Auth::guard('institution')->user()->name}}</h2>
            <h3>{{Auth::user()?(Auth::user()->job!=null?Auth::user()->job:Auth::user()->phone):Auth::guard('institution')->user()->email}}</h3>
            <div class="social-links mt-2">
              <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
              <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
              <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
              <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
            </div>
          </div>
        </div>

      </div>

      <div class="col-xl-8">

        <div class="card">
          <div class="card-body pt-3">
            <!-- Bordered Tabs -->
            <ul class="nav nav-tabs nav-tabs-bordered">

              <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Aperçu</button>
              </li>
              <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Editer</button>
              </li>
              <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-settings">Paramettre</button>
              </li>

              <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-change-password">Mot de passe</button>
              </li>

            </ul>
            <div class="tab-content pt-2">

              <div class="tab-pane fade show active profile-overview" id="profile-overview">
                <h5 class="card-title">A-propos</h5>
                <p class="small fst-italic">{{Auth::user()?(Auth::user()->apropos==null?'Non renseigné ':Auth::user()->apropos):Auth::guard('institution')->user()->description}}</p>
                @if (Auth::user())
                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Centre d'intérêt</div>
                    <div class="col-lg-9 col-md-8">{{Auth::user()->centre_interet==null?'Non renseigné ':Auth::user()->centre_interet}}</div>
                  </div>
                @endif
                <h5 class="card-title">Profile Details</h5>

                <div class="row">
                  <div class="col-lg-3 col-md-4 label ">{{Auth::user()?'Noms':'Dénomination'}}</div>
                  <div class="col-lg-9 col-md-8">{{Auth::user()?Auth::user()->prenom.' '. Auth::user()->name:Auth::guard('institution')->user()->name}}</div>
                </div>
                @if (Auth::user())
                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Sexe</div>
                    <div class="col-lg-9 col-md-8">{{Auth::user()->sexe}}</div>
                  </div>
                @endif

                
                <div class="row">
                  <div class="col-lg-3 col-md-4 label">{{Auth::user()?'Travail':'Sigle'}}</div>
                  <div class="col-lg-9 col-md-8">{{Auth::user()?(Auth::user()->apropos==null?'Non renseigné ':Auth::user()->job):Auth::guard('institution')->user()->sigle}}</div>
                </div>

                <div class="row">
                  <div class="col-lg-3 col-md-4 label">Pays</div>
                  <div class="col-lg-9 col-md-8">{{Auth::user()?(Auth::user()->pays==null?'Non renseigné ':Auth::user()->pays):(Auth::guard('institution')->user()->pays==null?'Non renseigné':Auth::guard('institution')->user()->pays)}}</div>
                </div>

                <div class="row">
                  <div class="col-lg-3 col-md-4 label">Address</div>
                  <div class="col-lg-9 col-md-8">{{Auth::user()?Auth::user()->adresse:Auth::guard('institution')->user()->adresse}}</div>
                </div>

                <div class="row">
                  <div class="col-lg-3 col-md-4 label">Téléphone</div>
                  <div class="col-lg-9 col-md-8">{{Auth::user()?Auth::user()->phone:Auth::guard('institution')->user()->phone}}</div>
                </div>
                <div class="row">
                  <div class="col-lg-3 col-md-4 label">Ville</div>
                  <div class="col-lg-9 col-md-8">{{Auth::user()?(Auth::user()->ville==null?'Non renseigné ':Auth::user()->ville):(Auth::guard('institution')->user()->ville==null?'Non reseigné':Auth::guard('institution')->user()->ville)}}</div>
                </div>
                <div class="row">
                  <div class="col-lg-3 col-md-4 label">Email</div>
                  <div class="col-lg-9 col-md-8">{{Auth::user()?(Auth::user()->email==null?'Non renseigné ':Auth::user()->email):Auth::guard('institution')->user()->email}}</div>
                </div>

              </div>

              <div class="tab-pane fade profile-edit pt-3" id="profile-edit">
                @livewire('profile.editer')

              </div>

              <div class="tab-pane fade pt-3" id="profile-settings">

                <!-- Settings Form -->
                <form>

                  <div class="row mb-3">
                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Email Notifications</label>
                    <div class="col-md-8 col-lg-9">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="changesMade" checked>
                        <label class="form-check-label" for="changesMade">
                          Changes made to your account
                        </label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="newProducts" checked>
                        <label class="form-check-label" for="newProducts">
                          Information on new products and services
                        </label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="proOffers">
                        <label class="form-check-label" for="proOffers">
                          Marketing and promo offers
                        </label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="securityNotify" checked disabled>
                        <label class="form-check-label" for="securityNotify">
                          Security alerts
                        </label>
                      </div>
                    </div>
                  </div>

                  <div class="text-center">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                  </div>
                </form><!-- End settings Form -->

              </div>

              <div class="tab-pane fade pt-3" id="profile-change-password">
                <!-- Change Password Form -->
                <form>

                  <div class="row mb-3">
                    <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Current Password</label>
                    <div class="col-md-8 col-lg-9">
                      <input name="password" type="password" class="form-control" id="currentPassword">
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">New Password</label>
                    <div class="col-md-8 col-lg-9">
                      <input name="newpassword" type="password" class="form-control" id="newPassword">
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label for="renewPassword" class="col-md-4 col-lg-3 col-form-label">Re-enter New Password</label>
                    <div class="col-md-8 col-lg-9">
                      <input name="renewpassword" type="password" class="form-control" id="renewPassword">
                    </div>
                  </div>

                  <div class="text-center">
                    <button type="submit" class="btn btn-primary">Change Password</button>
                  </div>
                </form><!-- End Change Password Form -->

              </div>

            </div><!-- End Bordered Tabs -->

          </div>
        </div>

      </div>
    </div>
  </section>
@endsection()
