@extends('layouts.app',["titre"=>"Evènements | Liste",'place'=>'evenement'])
@section('main')
    
<!-- ======= Breadcrumbs ======= -->
<div class="breadcrumbs">
    <div class="container">
        <div class="row counters justify-content-center">
            <div class="col-6 text-center">
            <h2>+ <span data-purecounter-start="0" data-purecounter-end="22" data-purecounter-duration="1" class="purecounter"></span> Evenèments en cours</h2>
            </div>
        </div>
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <div class="input-group input-group-append">
                
                <input type="text" class="form-control" placeholder="Chercher ici">
                <button class="input-group-button btn btn-secondary" ><i class="ri-search-line" aria-hidden="true"></i></button>
                
            </div>
        </div>
    </div>
    </div>
</div><!-- End Breadcrumbs -->
 <!-- ======= Services Section ======= -->
 <section id="services" class="services">
    <div class="container">

      <div class="row">
        <div class="col-md-6">
          <div class="card">
            <div class="card-body">
                <div class="icon-box p-0 m-0">
                    <h4 class="ms-0"><a href="{{route('event.show',['event'=>'barbecue'])}}">Lorem Ipsum</a></h4>
                    <div class="row justify-content-center mt-0">
                        <div class="col-4 my-auto">
                         <img class="img-fluid" src="{{asset('assets/img/about.jpg')}}" alt="">
                        </div>
                        <div class="col my-auto">
                            <p class="ms-0">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident</p>
                            <button class="badge btn btn-primary btn-sm ">Intégrer</button>
                        
                        </div>
                    </div>
                  </div>
                </div>
          </div>
        </div>
        <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                  <div class="icon-box p-0 m-0">
                      <h4 class="ms-0"><a href="{{route('event.show',['event'=>'barbecue'])}}">Lorem Ipsum</a></h4>
                      <div class="row justify-content-center mt-0">
                          <div class="col-4 my-auto">
                           <img class="img-fluid" src="{{asset('assets/img/about.jpg')}}" alt="">
                          </div>
                          <div class="col my-auto">
                              <p class="ms-0">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident</p>
                              <button class="badge btn btn-primary btn-sm ">Intégrer</button>
                          
                          </div>
                      </div>
                    </div>
                  </div>
            </div>
          </div>

      </div>

    </div>
  </section><!-- End Services Section -->


  @endsection