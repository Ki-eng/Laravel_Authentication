<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-6 mb-3">
                <h1>Inner Page</h1>
                {{-- {{ Auth::user()}} --}}
            </div>
        </div>
        <div class="row">
            <div class="col-6">
                <a href=" {{ route('dashboard') }} " class="btn btn-primary">Go Back To Dashboard Page</a>
                <a href=" {{ route('logout') }} " class="btn btn-danger">Logout</a>
            </div>
            <div class="col-6">
                {{-- it checks if user is login or not --}}
                @if (auth()->check())   

                {{ Auth::user()->name }}                    
                @endif
            </div>
        </div>
    </div>
</body>
</html>