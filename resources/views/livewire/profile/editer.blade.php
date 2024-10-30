<div class="container">
    <!-- Profile Edit Form -->
    <form  wire:submit.prevent="update">
        <div class="row mb-3"  x-data="{isUploading: false, progress: 0}"
            x-on:livewire-upload-start="isUploading=true"
            x-on:livewire-upload-finish="isUploading=false"
            x-on:livewire-upload-error="isUploading=false"
            x-on:livewire-upload-progress="progress=$event.detail.progress"
        >
            {{-- <div class="col-12">
                <div x-show="isUploading">
                    <progress max="100" x-bind:value="progress"></progress><span class="text-dark small ml-1" x-text="progress+'%'"></span>
                    <div wire:loading  class="float-right"><i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Patientez...</div>
                </div>
            </div> --}}
            <label for="profileImage" class="col-md-4 col-lg-3 col-form-label">Photo de Profile</label>
            <div class="col-md-8 col-lg-9">
                <div class="pt-2">

                    <div >
                        <input wire:model="photo" style="width:60px;position:absolute;opacity:0" type="file" id="">                        
                        <button type="button" class="rounded border-0 m-0 btn-primary bn-sm" style="width:60px"><i
                            class="bi bi-upload"></i> Photo</button>
                    </div>
                    <div wire:loading  class="float-right"><i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Patientez...</div>
                        @error('photos')
                            <div class="text-alert alert-danger">
                                {{$message}}
                            </div>
                        @enderror
                        @if ($photo)
                            <div class=" col-md-6 mt-1">
                                <img style="width:100%;height:100%" class="img-thumbnail img-fluid" src="{{$photo->temporaryUrl()}}" alt="">
                            </div>
                        @endif
                    {!! Auth::user()
                        ? (Auth::user()->profile()->get()->isNotEmpty()
                            ? '<a href="#" class="btn btn-danger btn-sm" title="Remove my profile image"><i class="bi bi-trash"></i></a>'
                            : '')
                        : (Auth::guard('institution')->user()->profile()->get()->isNotEmpty()
                            ? '<img src="assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">'
                            : 'fff') !!}

                </div>
            </div>
        </div>
        @if (Auth::user())
            <div class="row mb-3">
                <label for="preName" class="col-md-4 col-lg-3 col-form-label">Prénom</label>
                <div class="col-md-8 col-lg-9">
                    <input wire:model="prenom" type="text" class="form-control" id="preName" value="Kevin Anderson">
                </div>
            </div>
        @endif
        <div class="row mb-3">
            <label for="fullName" class="col-md-4 col-lg-3 col-form-label">nom</label>
            <div class="col-md-8 col-lg-9">
                <input wire:model="name" type="text" class="form-control" id="fullName" value="Kevin Anderson">
            </div>
        </div>
        @if (Auth::user())
            <div class="row mb-3">
                <label for="about" class="col-md-4 col-lg-3 col-form-label">A-propops</label>
                <div class="col-md-8 col-lg-9">
                    <textarea wire:model="apropos" class="form-control" id="about" style="height: 100px"></textarea>
                </div>
            </div>
            <div class="row mb-3">
                <label for="interet" class="col-md-4 col-lg-3 col-form-label">Centre d'intérêt</label>
                <div class="col-md-8 col-lg-9">
                    <textarea wire:model="centreInteret" class="form-control" id="interet" style="height: 100px"></textarea>
                </div>
                <small class="offset-md-4 offset-lg-3"> Prenez soins de séparer chaque mot par une virgule <br> Ex: Biologie,Programmation mobile, histoire, littérature anglaise,football</small>
            </div>
            <div class="row mb-3">
                <div class="col-md-4 col-lg-3"><label for="sexe" class=" col-form-label">Sexe</label></div>
                <div class="col-md-8 col-lg-9">
                    <select class=" form-control" wire:model="sexe" id="sexe">
                        <option value="homme">Homme</option>
                        <option value="femme">Femme</option>
                    </select>
                </div>
            </div>
        @endif
        @if (Auth::guard('institution')->user())
            <div class="row mb-3">
                <label for="about" class="col-md-4 col-lg-3 col-form-label">Description</label>
                <div class="col-md-8 col-lg-9">
                    <textarea wire:model="description" class="form-control" id="about" style="height: 100px"></textarea>
                </div>
            </div>
        @endif
        @if (Auth::user())
            <div class="row mb-3">
                <label for="Job" class="col-md-4 col-lg-3 col-form-label">Travail</label>
                <div class="col-md-8 col-lg-9">
                    <input wire:model="travail" type="text" class="form-control" id="Job" >
                </div>
            </div>
        @endif

        <div class="row mb-3">
            <div class="col-md-4 col-lg-3">
                <label for="pays" class="col-form-label">Pays</label>
            </div>
            <div class="col-md-8 col-lg-9">
                <select id="pays" class="form-control" wire:model="pays" id="">
                    <option value="Congo Kinshasa">Congo Kinshasa</option>
                    <option value="Congo Brazza">Congo Brazza</option>
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <label for="city" class="col-md-4 col-lg-3 col-form-label">Ville</label>
            <div class="col-md-8 col-lg-9">
                <input wire:model="ville" type="text" class="form-control" id="city" >
            </div>
        </div>

        <div class="row mb-3">
            <label for="Address" class="col-md-4 col-lg-3 col-form-label">Addresse</label>
            <div class="col-md-8 col-lg-9">
                <input wire:model="addresse" type="text" class="form-control" id="Address"
                    >
            </div>
        </div>

        <div class="row mb-3">
            <label for="Phone" class="col-md-4 col-lg-3 col-form-label">Télephone</label>
            <div class="col-md-8 col-lg-9">
                <input wire:model="phone" type="text" class="form-control" id="Phone" >
            </div>
        </div>

        <div class="row mb-3">
            <label for="Email" class="col-md-4 col-lg-3 col-form-label">Email</label>
            <div class="col-md-8 col-lg-9">
                <input wire:model="email" type="email" class="form-control" id="Email" >
            </div>
        </div>

        <div class="row mb-3">
            <label for="Twitter" class="col-md-4 col-lg-3 col-form-label">Profile Twitter</label>
            <div class="col-md-8 col-lg-9">
                <input wire:model="twitter" type="text" class="form-control" id="Twitter" >
            </div>
        </div>

        <div class="row mb-3">
            <label for="Facebook" class="col-md-4 col-lg-3 col-form-label">Profile Facebook</label>
            <div class="col-md-8 col-lg-9">
                <input wire:mode="facebook" type="text" class="form-control" id="Facebook"
                    >
            </div>
        </div>

        <div class="row mb-3">
            <label for="Instagram" class="col-md-4 col-lg-3 col-form-label">Profile Instagram</label>
            <div class="col-md-8 col-lg-9">
                <input wire:mode="instagram" type="text" class="form-control" id="Instagram"
                   >
            </div>
        </div>

        <div class="row mb-3">
            <label for="Linkedin" class="col-md-4 col-lg-3 col-form-label">Profile Linkedin</label>
            <div class="col-md-8 col-lg-9">
                <input wire:mode="linkedin" type="text" class="form-control" id="Linkedin">
            </div>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-primary">Sauvegarder les changements</button>
        </div>
    </form><!-- End Profile Edit Form -->
</div>
