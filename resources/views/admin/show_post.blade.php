<!DOCTYPE html>
<html>
  <head> 

    {{-- Sweet Alert CDN --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    @include('admin.css')

  </head>
  <body>

        @include('admin.header')

    <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
        @include('admin.sidebar')

      
    <div class="container-fluid bg-dark py-5">
        
            @if(session()->has('message'))

                <div class="alert alert-success">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button>

                    {{-- To Show the Message --}}
                    {{ session()->get('message') }}
                </div>

            @endif

        <!-- Header Bar -->
        <div class="bg-secondary text-dark text-center py-3 mb-5" style="  box-shadow: 2px 2px 10px grey; border-radius:10px">

            <h1 class="mb-0 fw-bold"><b>ALL POSTS</b></h1>
        </div>

        <div class="container table-responsive">
                    
            <table class="table mb-5 table-bordered table-striped table-hover text-center" style="  box-shadow: 2px 2px 10px grey; border-radius:10px">
                <thead class="thead-dark">
                  <tr>
                    <th scope="col">Post Title</th>
                    <th scope="col">Description</th>
                    <th>Post By</th>
                    <th>UserType</th>
                    <th scope="col">Image</th>
                    <th>Post Status</th>
                    <th colspan="2" class="text-center">Action</th>     <!-- Covers Edit + Delete -->
                    <th colspan="2" class="text-center">Post Requests</th>   <!-- Covers Accept + Reject -->
                  </tr>
                  <tr>
                    <th colspan="6"></th> <!-- Empty cells to align with above -->
                    
                  </tr>
                </thead>
                <tbody>

                    @foreach ($posts as $post)
                  <tr>
                    <td>{{ $post->title }}</td>
                    <td>{{ $post->description }}</td>
                    <td>{{ $post->name }}</td>
                    <td>{{ $post->userType }}</td>
                    <td>
                        <img src="postimage/{{ $post->image }}" height="60" width="80"  alt="">
                    </td>
                    <td>{{ $post->post_status }}</td>
                    <td>
                        <a href="{{ url('edit_post',$post->id) }}" class="btn btn-success">Edit</a>
                    </td>
                    <td>
                        <a href="{{ url('delete_post',$post->id) }}" class="btn btn-danger" onclick="confirmation(event)">Delete</a>
                    </td>
                    <td>
                      <a onclick="return confirm('Are you Sure you want to Accept this post ?')" href="{{ url('accept_post',$post->id) }}" class="btn btn-outline-secondary">Accept</a>
                    </td>

                    <td>
                      <a onclick="return confirm('Are you Sure you want to Reject this post ?')" href="{{ url('reject_post',$post->id) }}" class="btn btn-primary">Reject</a>
                    </td>
                  </tr>
                  @endforeach

                </tbody>
              </table>
        </div>
    </div>

        <!-- Page Footer-->
        @include('admin.footer')
  

{{-- Applying Sweet Alert --}}
    <script type="text/javascript">

        function confirmation(ev)
        {
            ev.preventDefault();
            var urlToRedirect = ev.currentTarget.getAttribute('href');

            console.log(urlToRedirect);

            // verify if this is working or not
            swal({
                title: "Are you sure to Delete this Post?",
                text: "If you delete this, it will be gone forever.",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })

            .then((willCancel)=>
            {
                if(willCancel)
                {
                    window.location.href = urlToRedirect;
                }
            });
        }

    </script>
        
  </body>
</html>