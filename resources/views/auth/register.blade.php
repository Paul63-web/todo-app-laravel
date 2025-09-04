@extends("layouts.auth")
@section('style')
    <style>
        html,
        body {
        height: 100%;
        }

        .form-signin {
        max-width: 330px;
        padding: 1rem;
        }

        .form-signin .form-floating:focus-within {
        z-index: 2;
        }

        .form-signin input[type="email"] {
        margin-bottom: -1px;
        border-bottom-right-radius: 0;
        border-bottom-left-radius: 0;
        }

        .form-signin input[type="password"] {
        border-top-left-radius: 0;
        border-top-right-radius: 0;
        }
    </style>
@endsection
@section('content')
    <main class="form-signin w-100 m-auto"> 
        <form method="POST" action="{{route("register.post")}}">
            @csrf
            <div style="display: block; margin: auto;" align=center>
                <img class="mb-2" src="{{asset('images/task.png')}}" alt="" width="40" height="40">
                <p class="h6 mb-3 fw-semibold">REBORN TODO</p>
                <p class="h5 fw-bold mb-1">Sign Up</p>
                <p class="h6 mb-3 fw-normal">Enter your details</p> 
            </div>
            <div class="form-floating"> 
                <input name="fullname" type="text" class="form-control" id="floatingInput" placeholder="Enter your name"> 
                <label for="floatingInput">Fullname</label> 
                @error('fullname')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div> 
            <div class="form-floating my-3"> 
                <input name="email" type="email" class="form-control" id="floatingInput" placeholder="name@example.com"> 
                <label for="floatingInput">Email address</label> 
                 @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div> 
        
            <div class="form-floating my-3" style="margin-bottom: 10px;"> 
                <input name="password" type="password" class="form-control" id="floatingPassword" placeholder="Password"> 
                <label for="floatingPassword">Password</label> 
                 @error('password')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>  
            @if (session()->has("success"))
                <div class="alert alert-success">
                    {{session()->get("success")}}
                </div>
            @endif

            @if (session("error"))
                <div class="alert alert-danger">
                    {{session("error")}}
                </div>
            @endif
            <button class="btn btn-primary w-100 py-2" type="submit">Sign Up</button> 
            <p align=center class="mt-2 mb-3 text-body-secondary">&copy; Reborn 2025</p> 
        </form> 
    </main>
@endsection