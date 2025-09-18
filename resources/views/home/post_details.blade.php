<!DOCTYPE html>
<html lang="en">
   <head>
    <base href="/public">
      @include('home.homecss')
   </head>
   <body>
      <!-- header section start -->
      <div class="header_section">
        @include('home.header')
      </div>


        <!-- Details Page -->
        <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

            <!-- Post Image -->
            <div class="mb-4 mt-3">
                <img src="postimage/{{ $post->image }}" class="img-fluid rounded w-100" style="max-height: 450px" alt="Post Image">
            </div>

            <!-- Post Title -->
            <h1 class="fw-bold mb-3" style="font-size: 30px">{{ $post->title }}</h1>

            <!-- Post Meta -->
            <div class="text-muted mb-4">
                <span class="me-3"><i class="bi bi-person"></i>Posted By <b>{{ $post->name }}</b> ({{ $post->userType }}) On <b>{{ $post->created_at->format('d-M-Y') }}</b></span>
            </div>

            <!-- Post Content -->
            <p class="lead">{{ $post->description }}</p>
            <p></p>

            <!-- Tags -->
            <div class="mt-4">
                <span class="badge bg-light text-dark border me-2">#tag1</span>
                <span class="badge bg-light text-dark border me-2">#tag2</span>
                <span class="badge bg-light text-dark border">#tag3</span>
            </div>

            <!-- Comment Section -->
            <div class="mt-5">
                <h5 class="mb-3">Leave a Comment</h5>
                <form>
                <div class="mb-3">
                    <textarea class="form-control" rows="3" placeholder="Write your comment..."></textarea>
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" placeholder="Your Name">
                </div>
                <button class="btn btn-primary">Post Comment</button>
                </form>
            </div>

            </div>
        </div>
        </section>



      <!-- footer section start -->
      @include('home.footer')

      
   </body>
</html>