<!doctype html>
<html lang="en">

<head>
    <title>Webleb</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v2.1.9/css/unicons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('csslogin/login.css') }}">
</head>

<body>
    <div class="section">
        <div class="container">
            <div class="row full-height justify-content-center">
                <div class="col-12 text-center align-self-center py-5">
                    <div class="section pb-5 pt-5 pt-sm-2 text-center">
                        <h6 class="mb-0 pb-3"></h6>
                        <label for="reg-log"></label>
                        <div class="card-3d-wrap mx-auto">
                            <div class="card-3d-wrapper">

                                <!-- Formulaire Log In -->
                                <div class="card-front">
                                    <div class="center-wrap">
                                        <div class="section text-center">
                                            <h4 class="mb-4 pb-3">Definissez vos acces</h4>
                                            <form action="{{route('submitDefineAccess', $email)}}" method="post">
                                                @csrf
                                                @method('POST')
                                                @if (Session::get('error_msg'))
                                                    <b>{{Session::get('error_msg')}}</b>
                                                @endif
                                                <div class="form-group">
                                                    <input type="email" name="email" class="form-style"
                                                        placeholder="Email" value="{{$email}}" readonly>
                                                    <i class="input-icon uil uil-at"></i>
                                                </div>
                                                 <div class="form-group">
                                                    <input type="number" name="code" class="form-style"
                                                        placeholder="Code" value="{{old('code')}}">
                                                    <i class="input-icon uil uil-at"></i>
                                                    @error('code')
                                                        <span class="text-danger" >{{$message}} </span>
                                                    @enderror
                                                </div>
                                                <div class="form-group">
                                                    <input type="password" name="password" class="form-style"
                                                        placeholder="Mot de passe" >
                                                    <i class="input-icon uil uil-at"></i>
                                                      @error('password')
                                                        <span class="text-danger" >{{$message}} </span>
                                                    @enderror
                                                </div>
                                                <div class="form-group mt-2">
                                                    <input type="password" name="confirm_password" class="form-style"
                                                        placeholder="Mot de passe de confirmation" >
                                                         @error('confirm_password')
                                                        <span class="text-danger" >{{$message}} </span>
                                                    @enderror
                                                    <i class="input-icon uil uil-lock-alt"></i>  
                                                </div>
                                                <button type="submit" class="btn mt-4">Valider</button>
                                                <p class="mb-0 mt-4 text-center">
                                                    <a href="https://www.web-leb.com/code" class="link">Forgot your
                                                        password?</a>
                                                </p>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>