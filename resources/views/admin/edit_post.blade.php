<!DOCTYPE html>
<html>
  <head>
    <base href="/public">

    @include('admin.css')
  </head>
  <body>

        @include('admin.header')

    <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
        @include('admin.sidebar')

    
        <div class="container-fluid bg-dark py-4">

            {{-- Success Message --}}
            @if(session()->has('message'))

                <div class="alert alert-success">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button>

                    {{-- To Show the Message --}}
                    {{ session()->get('message') }}
                </div>

            @endif

            <!-- Header Bar -->
            <div class="bg-secondary text-white text-center py-3 mb-5 rounded shadow">
                <h1 class="mb-0 fw-bold">UPDATE POST✏️</h1>
            </div>

            <!-- Card Wrapper -->
            <div class="card mx-auto shadow-lg rounded-4">
                <div class="card-body p-4">

                    <!-- Form Section -->
                    <form action="{{ url('update_post', $post->id) }}" method="POST" enctype="multipart/form-data">

                        @csrf                      

                        {{-- Title --}}
                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold fs-5">Post Title</label>
                            <input type="text" class="form-control form-control-lg bg-white text-dark border-0 shadow-sm"
                                name="title" id="title" value="{{ $post->title }}" placeholder="Enter post title">
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold fs-5">Post Description</label>
                            <textarea class="form-control bg-white text-dark border-0 shadow-sm"
                                name="description" id="description" rows="7"
                                placeholder="Write something about your post">{{ $post->description }}</textarea>
                        </div>

                        {{-- Image Upload & Preview --}}
                        <div class="mb-4">

                            @if($post->image)
                                <div class="mt-3 mb-4 text-center">
                                    <p class="text-muted mb-3">Current Image:</p>
                                    <img src="/postimage/{{ $post->image }}" class="img-fluid rounded shadow-sm mx-auto"
                                        style="max-height: 200px; max-width: 250px" alt="Post Image">
                                </div>
                            @endif
                            
                            <label for="image" class="form-label fw-semibold fs-5">Change Current Image</label>
                            <input type="file" class="form-control border-0 shadow-sm" name="image" id="image">
                        </div>

                        {{-- Submit Button --}}
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg px-5 shadow">
                                💾 Update Post
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


        <!-- Page Footer-->
        @include('admin.footer')

    
  </body>
</html>