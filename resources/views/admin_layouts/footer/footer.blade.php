   <!--<script src="https://kit.fontawesome.com/yourcode.js"></script>   -->
     
    <!--JQUERY CDN LINK-->
     <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

     <!--JAVASCRIPT CDN LINKS FOR OWL CAROUSEL LIBRARIES-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script src="{{asset('frontend/js/validation.js')}}"></script>
    <script src="{{asset('frontend/js/fetch_data.js')}}"></script>
    <script src="{{asset('frontend/js/admin_validation.js')}}"></script>
    <script src="{{asset('frontend/js/admins.js')}}"></script>

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     
     <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

     <script src="https://code.jquery.com/ui/1.14.2/jquery-ui.js"></script>

</main>

  <footer>

    </footer>

     @if(session('status'))
      <script>
         Swal.fire({
        title: 'Failed',
        text: "{{ session('status') }}",
        icon: 'warning',
        confirmButtonText: 'OK'
    });
      </script>
     @endif

@yield('scripts')
</body>
</html>

