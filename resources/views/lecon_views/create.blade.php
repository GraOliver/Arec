@extends('layouts.admin_app', ['titre' => 'Bienvenue !', 'place' => 'lecon','sous_place'=>'ajouter'])
@section('main')
<style>
  .uploader {position:relative; overflow:hidden; width:300px; height:350px; background:#f3f3f3; border:2px dashed #e8e8e8;}

#filePhoto{
    /* position:absolute; */
    /* width:300px;
    height:400px;
    top:-50px; */
    left:0;
    z-index:2;
    /* opacity:0; */
    cursor:pointer;
}

.uploader img,.uploader video{
    position:absolute;
    /* width:50px; */
    /* height:352px; */
    top:-1px;
    left:-1px;
    z-index:1;
    border:none;
    object-fit:cover;
}
</style>
<div class="pagetitle">
    <h1>Nouvelle leçon</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Admin</a></li>
        <li class="breadcrumb-item">Leçon</li>
        <li class="breadcrumb-item active">Ajouter</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section">
    <form class="row">
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Informations de la leçon</h5>

            <!-- Floating Labels Form -->
            <div class="row g-3">
              <div class="col-md-12">
                <div class="form-floating">
                  <input type="text" class="form-control" id="floatingName" placeholder="Your Name">
                  <label for="floatingName">Titre</label>
                </div>
              </div>
              <div class="col-12">
                <div class="form-floating">
                  <textarea class="form-control" placeholder="Address" id="floatingTextarea" style="height: 100px;"></textarea>
                  <label for="floatingTextarea">Resumé</label>
                </div>
              </div>
              
              <div class="col-12">
                <div class="form-floating">
                  <textarea class="form-control" placeholder="Address" id="floatingTextarea" style="height: 100px;"></textarea>
                  <label for="floatingTextarea">Objectif de la leçon</label>
                </div>
              </div>
            </div><!-- End floating Labels Form -->

          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Vidéo resumée</h5>

            <!-- Floating Labels Form -->
            <div class="row ">
              <div class="uploader col">
                click here or drag here your images for preview and set userprofile_picture data
                <img  class="img-fluid" src="{{asset('asset_admin/img/upload.webp')}}"/>
                <video class="img-fluid"></video>
                <input type="file" name="userprofile_picture"  id="filePhoto" />
            </div>
            <button type="button"  onclick="document.querySelector('#filePhoto').click()" class="btn btn-info">
              Upload video
            </button>






              <div class="text-center">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
              </div>
            </div><!-- End floating Labels Form -->
          </div>
        </div>

      
      </div>
    </form>
  </section>
  

@endsection