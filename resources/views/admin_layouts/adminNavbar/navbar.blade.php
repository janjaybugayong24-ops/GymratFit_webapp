<nav class="navbar  navbar-expand-lg">

 <div class="container-fluid">

    <a class="navbar-brand" href="#">Admin GymratFit</a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      
      @guest('admins')
      <ul class="navbar-nav ms-auto">

      <li  class="nav-item"><a class="nav-link" href="{{route('admin.register')}}">register</a></li>

      <li class="nav-item"><a  class="nav-link"  href="{{route('admin.login')}}">Login</a></li>

      </ul>
      
      @endguest
       
      @auth('admins')
       <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="">Orders</a>
        </li>

        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="">Customers</a>
        </li>

   
    <li class="nav-item dropdown ">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        {{  Auth::guard('admins')->user()->admin_name }}
    </a>

    <ul class="dropdown-menu dropdown-menu-end">
         
        <li>
          <a class="dropdown-item" href="">Categories</a>
        </li>

        <li>
          <a class="dropdown-item" href="">Create Brands</a>
        </li>

         <li>
          <a class="dropdown-item" href="">Brands</a>
        </li>
        
        <li>
          <a class="dropdown-item" href="">Products</a>
        </li>

        <li>
          <a class="dropdown-item" href="">Create Products</a>
        </li>

    </ul>
</li>

</ul>

@endauth

    </div>

  </div>

  </nav>

