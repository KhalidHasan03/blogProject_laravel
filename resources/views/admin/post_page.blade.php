<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')

    
  </head>
  <body>

        @include('admin.header')

    <div class="d-flex align-items-stretch">

        @include('admin.sidebar')
      

        {{-- Page Contents --}}
        <div class="container-fluid bg-dark py-4">
            
                @if(session()->has('message'))

                    <div class="alert alert-success">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button>

                        {{-- To Show the Message --}}
                        {{ session()->get('message') }}
                        
                    </div>
                @endif

            <!-- Header Bar -->
            <div class="bg-secondary text-dark text-center py-3 mb-5" style="box-shadow: 2px 2px 10px grey; border-radius:10px">

                <h1 class="mb-0 fw-bold"><b>ADD POST</b></h1>
            </div>

            <!-- Form Section -->
            <form action="{{ url('add_post') }}" method="POST" enctype="multipart/form-data" class="px-0 py-3" style="  box-shadow: 2px 2px 10px grey; border-radius:10px">
                @csrf

                {{-- Title --}}
                <div class="mb-4 px-3">
                    <label for="title" class="form-label fw-semibold fs-5 text-white">Post Title</label>
                    <input type="text" class="form-control form-control-lg bg-white text-dark border-0" name="title" id="title" placeholder="Enter post title">
                </div>

                {{-- Description --}}
                <div class="mb-4 px-3">
                    <label for="description" class="form-label fw-semibold fs-5 text-white">Post Description</label>
                    <textarea class="form-control bg-white text-dark border-0" name="description" id="description" rows="7" placeholder="Write something about your post"></textarea>
                </div>

                {{-- Image --}}
                <div class="mb-4 px-3">
                    <label for="image" class="form-label fw-semibold fs-5 text-white">Post Image</label>
                    <input type="file" class="form-control text-light border-0" name="image" id="image">
                </div>

                {{-- Submit Button --}}
                <div class="text-center pb-3" >
                    <button type="submit" class="btn btn-light btn-lg px-5 shadow-sm">
                        ➕ Add Post
                    </button>
                </div>
            </form>
        </div>

    </div>

        <!-- Page Footer-->
        @include('admin.footer')

    
  </body>
</html>