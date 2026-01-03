<!-- resources/views/login.blade.php -->

@extends('header.master')

@section('container')
    <!-- style css -->
    <style>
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
            margin-bottom: 10px;
            border-top-left-radius: 0;
            border-top-right-radius: 0;
        }

        .responsive-size {
            width: 40vw;
            /* lebar 40% dari viewport */
            height: auto;
            /* tinggi otomatis */
            min-width: 300px;
            /* lebar minimum 300px */
            max-width: 500px;
            /* lebar maksimum 500px */
        }
    </style>

    <!-- HTML form  -->
    <center>

        <div class="d-flex justify-content-center">
            <div class="row justify-content-center mt-3 mx-2 mx-sm-0 bg-light-subtle shadow rounded responsive-size"
                style="width: 40%; position: absolute;">
                <main class="form-signin w-100 m-auto">
                    {{-- Alert Messages --}}
                    @if (session()->has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session()->has('loginError'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('loginError') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Form Login --}}
                    <img src="/image/RPA.png" alt="">
                    <h1 class="h3 mt-5 fw-normal text-center">Login</h1>

                    <form action="/login" method="post">
                        @csrf
                        <div class="form-floating">
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                id="email" placeholder="name@example.com" autofocus required
                                value="{{ old('email') }}">
                            <label for="email">Email address</label>
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-floating">
                            <input type="password" name="password" class="form-control" id="password"
                                placeholder="Password" required>
                            <label for="password">Password</label>
                        </div>

                        {{-- Link to Register --}}
                        {{-- <small class="d-block text-center mt-4">Check User Login? <a href="/register">Check</a></small> --}}

                        {{-- Button Login --}}
                        <button class="btn btn-primary w-100 py-2 mt-3" type="submit">Login</button>
                    </form>
                </main>
            </div>
        </div>
    </center>
@endsection
