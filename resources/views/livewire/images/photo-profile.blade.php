<span>
    <style>
        .bg-profil{
            background-color: #e0dada;
        }
    </style>
    {!!Auth::user()?(Auth::user()->profile()->get()->isNotEmpty()?'<img src="assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">':'<i class="ri-user-line rounded-circle bg-profil p-2 ri-4x"></i>'):(Auth::guard('institution')->user()->profile()->get()->isNotEmpty()?'<img src="assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">':'fff')!!}

</span>
