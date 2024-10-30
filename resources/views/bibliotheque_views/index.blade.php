@extends('layouts.app', ['titre' => 'Bibliotheque | Liste', 'place' => 'bibliotheque'])

@section('main')
    {{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDFDrive Design</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"> --}}
    {{-- <style>
        .sidebar .side{
          
            background: #f6f9ff;
            padding: 1rem;
        }
        .livres{
          background: #ffffff;
          transition: transform 0.3 ease;
        }
        .livres:hover{
          /* border: #4153bb 0.5px solid; */
          transform: translateX(3px);
          box-shadow: 0 4px 8px #4153bb   
        }

       

        .sidebar .list-group-item {
            border: none;
            display: flex;
            align-items: center;
            font-size: 13px
        }

        .sidebar .list-group-item img {
            width: 40px;
            height: 40px;
            margin-right: 10px;
            border-radius: 50%;
            
             border: #d6d7dd 2px solid;

            /* Making the image rounded */
        }

        .book-item {
            display: flex;
            align-items: center;
        }

        .book-item img {
            width: 60px;
            height: 100px;
            display: flex;
        }
    </style> --}}
    </head>

    <body>

        {{-- <div class="container">
            <h1 class="my-4">PDFDrive – PDF Drive is the world's largest Book database!</h1>

            <div class="row">
                <!-- Main Content -->
                <div class="col-md-7">
                    <h2>Most popular</h2>
                    <div class="card m-0 p-0 mb-3">
                      <div class="card-body m-0 p-0">
                        <a href="#" class="list-group-item list-group-item-action livres">
                          <div class="book-item">
                              <img class="img-fluid" src="assets/img/course-1.jpg" alt="Haunting Adeline">
                              <div class="p-4">
                                  <div class=" d-flex w-100 justify-content-between">
                                      <h5 class="mb-1">Haunting Adeline</h5>
                                  </div>
                                  <small class="text-success">H. D. Carlton · 2021 · 3.65 MB</small>
                              </div>
                          </div>
                      </a>
                      </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-md-5">
                    <div class="sidebar">
                        <button class="btn btn-primary btn-block mb-3">Upgrade Premium</button>
                        <p class="text-muted">Most books are stored in the elastic cloud where traffic is expensive. For
                            this reason, we have a limit on daily download.</p>
                        <div class="list-group">

                            <div class="row mb-2">
                                <div class="col-6 ">
                                    <a href="#" class="side list-group-item list-group-item-action">
                                        <img src="assets/img/course-1.jpg" alt="Recently Published"
                                            class="img-fluid rounded-circle">
                                        Recently Published
                                    </a>

                                </div>
                                <div class="col-6">
                                     <a href="#" class="side list-group-item list-group-item-action">
                                        <img src="assets/img/course-1.jpg" alt="Recently Published"
                                            class="img-fluid rounded-circle">
                                        Recently Published
                                    </a>

                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-6 ">
                                    <a href="#" class="side list-group-item list-group-item-action">
                                        <img src="assets/img/course-1.jpg" alt="Recently Published"
                                            class="img-fluid rounded-circle">
                                        Recently Published
                                    </a>

                                </div>
                                <div class="col-6">
                                     <a href="#" class="side list-group-item list-group-item-action">
                                        <img src="assets/img/course-1.jpg" alt="Recently Published"
                                            class="img-fluid rounded-circle">
                                        Recently Published
                                    </a>

                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-6 ">
                                    <a href="#" class="side list-group-item list-group-item-action">
                                        <img src="assets/img/course-1.jpg" alt="Recently Published"
                                            class="img-fluid rounded-circle">
                                        Recently Published
                                    </a>

                                </div>
                                <div class="col-6">
                                     <a href="#" class="side list-group-item list-group-item-action">
                                        <img src="assets/img/course-1.jpg" alt="Recently Published"
                                            class="img-fluid rounded-circle">
                                        Recently Published
                                    </a>

                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

        {{-- <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html> --}}

        <!-- ======= Breadcrumbs ======= -->
        <div class="breadcrumbs">
      <div class="container">
          <div class="row counters justify-content-center">
              <div class="col-6 text-center">
                <h2>+ <span data-purecounter-start="0" data-purecounter-end="22" data-purecounter-duration="1" class="purecounter"></span> Bibliothèque</h2>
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
  </div> 
        <!-- End Breadcrumbs -->

       <!-- ======= Courses Section ======= -->
      <section id="courses" class="courses">
        <div class="container" data-aos="fade-up">
          <p class="text-secondary">Plus populaire <i class="bx bx-angle"></i> </p>
          <div class="row" data-aos="zoom-in" data-aos-delay="100">
  
            <div class="col-lg-3 col-md-6  align-items-stretch">
              <div class="course-item">
                <img src="assets/img/course-1.jpg" class="img-fluid" alt="...">
                <div class="course-content">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4>{!! Illuminate\Support\Str::of('The quick brown fox jumps over the lazy dog')->limit(20, '...') !!}</h4>
                    
                    <p class="price">$169</p>
                  </div>
  
                  <h3><a href="{{route('bibliotheque.show','web-design')}}">Website Design</a></h3>
                  <p>Et architecto provident deleniti facere repellat nobis iste. Id facere quia quae dolores dolorem tempore.</p>
                  <div class="trainer d-flex justify-content-between align-items-center">
                    <div class="trainer-profile d-flex align-items-center">
                      <img src="assets/img/trainers/trainer-1.jpg" class="img-fluid" alt="">
                      <span>Antonio</span>
                    </div>
                    <div class="trainer-rank d-flex align-items-center">
                      <i class="bx bx-user"></i>&nbsp;50
                      &nbsp;&nbsp;
                      <i class="bx bx-heart"></i>&nbsp;65
                    </div>
                  </div>
                </div>
              </div>
            </div> <!-- End Course Item-->
  
            <div class="col-lg-3 col-md-6  align-items-stretch mt-4 mt-md-0">
              <div class="course-item">
                <img src="assets/img/course-2.jpg" class="img-fluid" alt="...">
                <div class="course-content">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4>Marketing</h4>
                    <p class="price">$250</p>
                  </div>
  
                  <h3><a href="{{route('bibliotheque.show','web-design')}}">Search Engine Optimization</a></h3>
                  <p>Et architecto provident deleniti facere repellat nobis iste. Id facere quia quae dolores dolorem tempore.</p>
                  <div class="trainer d-flex justify-content-between align-items-center">
                    <div class="trainer-profile d-flex align-items-center">
                      <img src="assets/img/trainers/trainer-2.jpg" class="img-fluid" alt="">
                      <span>Lana</span>
                    </div>
                    <div class="trainer-rank d-flex align-items-center">
                      <i class="bx bx-user"></i>&nbsp;35
                      &nbsp;&nbsp;
                      <i class="bx bx-heart"></i>&nbsp;42
                    </div>
                  </div>
                </div>
              </div>
            </div> <!-- End Course Item-->
  
            <div class="col-lg-3 col-md-6  align-items-stretch mt-4 mt-lg-0">
              <div class="course-item">
                <img src="assets/img/course-3.jpg" class="img-fluid" alt="...">
                <div class="course-content">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4>Content</h4>
                    <p class="price">$180</p>
                  </div>
  
                  <h3><a href="{{route('bibliotheque.show','web-design')}}">Copywriting</a></h3>
                  <p>Et architecto provident deleniti facere repellat nobis iste. Id facere quia quae dolores dolorem tempore.</p>
                  <div class="trainer d-flex justify-content-between align-items-center">
                    <div class="trainer-profile d-flex align-items-center">
                      <img src="assets/img/trainers/trainer-3.jpg" class="img-fluid" alt="">
                      <span>Brandon</span>
                    </div>
                    <div class="trainer-rank d-flex align-items-center">
                      <i class="bx bx-user"></i>&nbsp;20
                      &nbsp;&nbsp;
                      <i class="bx bx-heart"></i>&nbsp;85
                    </div>
                  </div>
                </div>
              </div>
            </div> <!-- End Course Item-->
  
          </div>
  
        </div>
      </section><!-- End Courses Section -->
    @endsection
