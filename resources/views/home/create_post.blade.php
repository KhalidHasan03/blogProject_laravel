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
        
    {{-- Page Contents --}} 
        <div class="container-fluid py-4 banner_section">

            @if(session()->has('message'))
                <div class="alert alert-success border border-success">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button>
                    {{ session()->get('message') }}
                </div>
            @endif

            @include('sweetalert::alert')



            <!-- Form Section -->
            <form action="{{ url('user_post') }}" method="POST" enctype="multipart/form-data" class="px-0 bg-dark p-4 rounded">

                @csrf

                {{-- Title --}}
                <div class="mb-4 px-3">
                    <label for="title" class="form-label text-white fw-semibold fs-5">Post Title</label>
                    <input type="text" class="form-control form-control-lg border-0 shadow-none" name="title" id="title" placeholder="Enter post title">
                </div>

                {{-- Description --}}
                <div class="mb-4 px-3">
                    <label for="description" class="form-label text-white fw-semibold fs-5">Post Description</label>
                    <textarea class="form-control border-0 shadow-none" name="description" id="description" rows="7" placeholder="Write something about your post"></textarea>
                </div>

                {{-- Image --}}
                <div class="mb-4 px-3">
                    <label for="image" class="form-label text-white fw-semibold fs-5">Post Image</label>
                    <input type="file" class="form-control text-white border-0 shadow-none" name="image" id="image">
                </div>

                {{-- Submit Button --}}
                <div class="text-center">
                    <button type="submit" class="btn btn-dark btn-lg px-5 shadow-sm">
                        ➕ Add Post
                    </button>
                </div>
            </form>
        </div>


      <!-- footer section start -->
      @include('home.footer')
      
   </body>
</html>