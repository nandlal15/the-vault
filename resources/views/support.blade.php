<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/common/images/android-chrome-512x512.png') }}">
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
                <form class="contact100-form" action="{{ route('submit_support-form') }}" method="POST">
                    @csrf
                    <span class="contact100-form-title"> Send Us A Message</span>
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

                    {{--
                    <div class="wrap-input100 validate-input" data-validate="Please enter your phone with country code">
                        <input class="input100" type="text" name="phone" placeholder="Phone" value="{{ old('phone') }}"/>
                        <span class="focus-input100"></span>
                    </div>
                    <div style="margin-top:5px; margin-bottom:5px;" class="form-group">
                        <span id="title_error" class="text-danger alert-danger" role="alert">
                            @error('phone')
                                {{ $message }}
                            @enderror
                        </span>
                    </div> --}}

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
                    {{-- @if (Session::has('error'))
                        <center>
                            <div class="form-group">
                                <span class="text-danger" role="alert">
                                    <strong>{{ session()->get('error') }}</strong>
                                </span>
                            </div>
                        </center>
                    @endif --}}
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
            {{-- <div class="button-container right">
                <a href="">
                    <div class="button round">
                        <i class="fa fa-envelope" aria-hidden="true"></i>
                    </div>
                </a>
            </div> --}}
            {{-- <h4 class="support-title">Support Business Hours:</h4>
            <h4 class="support-body">Monday to Friday 10 AM EST to 06 PM EST</h4> --}}
        </div>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
