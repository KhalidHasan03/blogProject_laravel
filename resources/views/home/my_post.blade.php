<!DOCTYPE html>
<html lang="en">
   <head>
      @include('home.homecss')
   </head>
   <body>
      <!-- header section start -->
        <div class="header_section">
        @include('home.header')

        </div>

        {{-- Alert message --}} 
        <div class="container-fluid py-4 banner_section">

            @if(session()->has('message'))
            <div class="alert alert-danger border border-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button>
                {{ session()->get('message') }}
            </div>
            @endif

        </div>

        @include('sweetalert::alert')

        <!-- User Posts Page -->
        <section class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <h1 class="my-5" style="text-align: center; font-size:30px; font-weight:bold">My All Created Posts</h1>

                    @if($data->isEmpty())
                        <p class="text-center" style="font-size: 20px; color: grey;">You have not created any posts yet.</p>
                    @endif
                    
            <!-- User Posts Loop -->
                    @foreach($data as $data)
                    <div class="card my-4 border-0" style="border-radius: 10px; box-shadow: 2px 2px 10px grey; padding-left:10px; padding-right:10px">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="postimage/{{ $data->image }}" class="img-fluid p-2 my-2 card rounded-start w-100" style="height: 200px; object-fit: cover;">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold" style="font-size: 22px; font-weight: 600;">
                                        <a href="{{ url('post-details', $data->id) }}" class="text-dark text-decoration-none">{{ $data->title }}</a>
                                    </h5>
                                    <p class="card-text text-muted mb-2">Created On: 
                                        <i class="bi bi-calendar-event"></i> {{ $data->created_at->format('d M, Y') }}
                                    </p>
                                    <p class="card-text text-muted small mb-2">
                                        <i class="bi bi-calendar-event"></i> {{ $data->post_status }}
                                    </p>
                                    <p class="card-text" style="font-size: 17px">{{ Str::limit($data->description, 120, '...') }}</p>
                                    
                                    <div class="row">
                                        <a href="{{ url('post_details',$data->id) }}" class="btn btn-info mx-2 mt-3 my-2">Read More</a>

                                        <a href="{{ url('post_update_data', $data->id) }}" class="btn btn-success my-2 mt-3 mx-2">Update</a>

                                        <a href="{{ url('my_post_delete', $data->id) }}" onclick="return confirm('Are you Sure you want to Delete this ?')" class="btn btn-danger mt-3 my-2">Delete</a>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                @endforeach

                </div>
            </div>
        </section>


      @include('home.footer')

      
   </body>
</html>