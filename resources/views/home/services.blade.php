<div class="services_section layout_padding">
         <div class="container mx-auto">
            <h1 class="services_taital" style="font-weight: 250px">Blog Posts</h1>
            <p class="services_text">Sharing Your Ideas, Stories, and Insights</p>
            <div class="services_section_2">

               <div class="row">

                  @foreach ($post as $post)
                      
                  <div class="col-md-5 mt-3 card card-hover my-3 mx-3" style="border-radius: 10px; box-shadow: 2px 2px 10px grey; padding-left:10px">
                     <div class="my-3"><img src="/postimage/{{ $post->image }}" class="services_img card" style="max-height:250px"></div>
                     <h2 class="text-dark" style="font-size: 20px"><b>{{ $post->title }}</b></h2>

                     <p>Posted By <b>{{ $post->name }}</b></p>
                     <div class="btn_main my-3"><a href="{{ url('post_details',$post->id) }}">Read More</a></div>
                  </div>

                  @endforeach

               </div>
            </div>
         </div>
      </div>