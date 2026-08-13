@extends("admin_layouts.admin_layouts")

@section("title", "Admin Dashbord")

@section("content")

<div class="container py-4">
    
    @include('admins.PartialPartsData.user_data')
    
</div>

@endsection