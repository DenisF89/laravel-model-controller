<header>

    {{-- Navbar di bootstrap --}}
    <nav class="navbar navbar-expand-lg bg-body-tertiary mt-2">
        <div class="container">
         <a class="nav-link active" aria-current="page" href="{{ Route("home") }}">Home</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0"></ul>

           {{--  Filtro cerca --}}
            <form class="d-flex" role="search" action="{{ route('home') }}" method="GET">
              <input class="form-control me-2" type="search" name="search" aria-label="Search">
              <button class="btn btn-outline-success" type="submit">Search</button>
            </form>


</form>

          </div>
        </div>
      </nav>

</header>
