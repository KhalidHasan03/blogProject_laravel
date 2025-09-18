<nav id="sidebar">
        <!-- Sidebar Header-->
        <div class="sidebar-header d-flex align-items-center">
          <div class="avatar"><img src="admincss/img/avatar-6.jpg" alt="..." class="img-fluid rounded-circle"></div>
          <div class="title">
            <h1 class="h5">Mark Stephen</h1>
            <p>Web Designer</p>
          </div>
        </div>
        <!-- Sidebar Navidation Menus--><span class="heading">Main</span>
        <ul class="list-unstyled">
                <li class="active"><a href="{{ url('admin') }}"> <i class="icon-home"></i>Home </a></li>
                <li><a href="{{ url('post_page') }}"> <i class="icon-padnote"></i>Add Post </a></li>
                <li><a href="{{ url('show_post') }}"> <i class="icon-grid"></i>Show Posts </a></li>
                <li><a href="forms.html"> <i class="fa fa-bar-chart"></i>Forms </a></li>
                <li><a href="{{ url('/') }}"> <i class="icon-windows"></i>Go to Website </a></li>
                <li><a href="#"> <i class="icon-logout"></i>Recicle Bin</a></li>
        </ul><span class="heading">Extras</span>
        <ul class="list-unstyled">
          <li> <a href="#"> <i class="icon-settings"></i>Demo Pages</a></li>
          <li> <a href="#"> <i class="icon-writing-whiteboard"></i>Demo Pages</a></li>
          <li> <a href="#"> <i class="icon-chart"></i>Demo Pages</a></li>
        </ul>
      </nav>