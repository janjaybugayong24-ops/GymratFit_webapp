 <div class="row" id="rowData">

        @foreach($users as $user)

        <div class="col-lg-4 col-md-6 mb-4">

            <div class="card shadow border-0 rounded-4">

                <div class="card-body text-center">

                    <h4 class="fw-bold">
                       {{$user->name}}
                    </h4>

                    <p>
                        {{$user->email}}
                    </p>

                        <span class="badge bg-success px-3 py-2">
                            Verified
                        </span>
                 

                    <hr>

                    <div class="row">

                        <div class="col-6">
                            <p class="d-block">
                                User ID
                            </p>

                            <strong>
                                {{$user->id}}
                            </strong>
                        </div>

                        <div class="col-6">
                            <small class="text-muted d-block">
                                Joined
                            </small>

                            <strong>
                                {{$user->created_at->format('F j, Y g:i A')}}
                            </strong>
                        </div>

                    </div>

                    <div class="d-grid mt-4 gap-2">

                            <a href="{{route('redirect_information',$user->id)}}" class="btn btn-primary" id="user_information">View Profile
                            </a>
                            <input type="hidden" id="user_id" value="{{$user->id}}">

                    
                        <form class="deleteUser">  
                            <input type="hidden" value="{{$user->id}}" name="id" id="id">
                             <button class="btn btn-outline-danger">
                            Delete
                             </button></form>
                  

                    </div>

                </div>

            </div>

        </div>

        @endforeach

    </div>
