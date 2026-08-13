   <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
    <a class="navbar-brand" href="#"><strong>GymratFit</strong></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">  
  @guest
         <li  class="nav-item"><a class="nav-link active " href="{{route('show.register')}}">register</a></li>

        <li class="nav-item"><a class="nav-link active"  href="{{route('login')}}">Login</a></li>
  @endguest

  @auth
      <li class="nav-item">
        <a class="nav-link active text-white btn btn-success" href="{{route('get.started')}}">Get started</a>
      </li>

  @endauth
      </ul>
    </div>
  </div>

</nav>