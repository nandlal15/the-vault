<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Delete Request</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
    <link rel="stylesheet" href="{{ asset('assets/common/css/contact-us.css') }}" type="text/css" media="screen">

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <div class="container">
        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session()->get('message') }}
            </div>
        @endif
        <div class="main-container">
            <div class="box-one">
                <form class="contact100-form" action="{{ route('submitDeleteRequest') }}" method="POST">
                    @csrf
                    <span class="contact100-form-title">Send Account Delete Request</span>
                    <div class="wrap-input100 validate-input" data-validate="Please enter your name">
                        <input class="input100" type="text" name="name" placeholder="Full Name" value="{{ old('name') }}"/>
                        <span class="focus-input100"></span>
                    </div>
                    <div style="margin-top:5px; margin-bottom:5px;" class="form-group">
                        <span id="title_error" class="text-danger alert-danger" role="alert">
                            @error('name')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>


                    <div class="wrap-input100 validate-input" data-validate="Please enter your email: e@a.x">
                        <input class="input100" type="email" name="email" placeholder="E-mail" value="{{ old('email') }}"/>
                        <span class="focus-input100"></span>
                    </div>
                    <div style="margin-top:5px; margin-bottom:5px;" class="form-group">
                        <span id="title_error" class="text-danger alert-danger" role="alert">
                            @error('email')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>                  

                    <div class="wrap-input100 validate-input" data-validate="Please enter your message">
                        <textarea class="input100" name="message" placeholder="Your Message">{{ old('message') }}</textarea>
                        <span class="focus-input100"></span>
                    </div>
                    <div style="margin-top:5px; margin-bottom:5px;" class="form-group">
                        <span id="title_error" class="text-danger alert-danger" role="alert">
                            @error('message')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <div class="container-contact100-form-btn">
                        <button type="submit" name="submit" class="contact100-form-btn">
                            <span>
                                <i class="fa fa-paper-plane-o m-r-6" aria-hidden="true"></i>
                                Send
                            </span>
                        </button>
                    </div>
                </form>
            </div>
            <div class="box-two">
                <img class="supportImage" src="{{ asset('uploads/support_bg.png') }}" />
            </div>
        </div>

        <div class="footer">          
        </div>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
