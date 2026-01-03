@extends('layouts.main')

@section('container')
    <!-- style css -->
    <style>
        .form-registration {

            padding: 1rem;
        }

        .form-registration .form-floating:focus-within {
            z-index: 2;
        }

        .form-registration input[type="email"] {
            margin-bottom: -1px;
            border-bottom-right-radius: 0;
            border-bottom-left-radius: 0;
        }

        .form-registration input[type="password"] {
            margin-bottom: 10px;
            border-top-left-radius: 0;
            border-top-right-radius: 0;
        }

        .form-registration input {
            border-radius: 0;
            margin-bottom: -1px;
        }
    </style>

    <!-- HTML form  -->
    <div class="d-flex justify-content-center">
    <div class="card col-12 col-md-8 mt-5">

            <div class="card-body text-centertable-responsive"
                style=" overflow-x: auto; overflow-y: auto; overflow-y: auto; font-size:12.5px;">
                <div class="row justify-content-center mt-5">
                    <div class="col-md-5">
                        <main class="form-registration w-100 m-auto">
                            <h1 class="h3 mb-3 fw-normal text-center">Tambah Akun</h1>
                            <form action="/register" method="post">
                                @csrf
                                <div class="form-floating">
                                    <input type="text" name="name"
                                        class="form-control rounded-top @error('name') is-invalid @enderror" id="name"
                                        placeholder="name" required value="{{ old('name') }}">
                                    <label for="name">Name</label>
                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-floating">
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror" id="email"
                                        placeholder="name@example.com" required value="{{ old('username') }}">
                                    <label for="name">Email address</label>
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-floating">
                                    <input type="password" name="password"
                                        class="form-control rounded-bottom @error('password') is-invalid @enderror"
                                        id="Password" placeholder="Password" required>
                                    <label for="floatingPassword">Password</label>
                                    @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-text text-center" id="basic-addon4">*Password Gunakan 8 karakter dan
                                    terdapat angka</div>
                                <button class="btn btn-outline-primary w-100 py-2 mt-3" type="submit">Tambah</button>
                            </form>
                            {{-- <small class="d-block text-center mt-4">Check User Login? <a href="user/userlogin">Check</a></small> --}}
                            {{-- <p class="mt-5 text-body-secondary text-center ">&copy; 2024</p> --}}
                        </main>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
