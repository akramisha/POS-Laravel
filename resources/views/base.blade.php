<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Tailwind CSS CDN -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.3/dist/tailwind.min.css" rel="stylesheet">

    <title>Inventory & Billing System
</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{asset('css/cart.css')}}">

     @yield('styles')
</head>
<body>
    
    <header>
        <nav>
            <ul>
                <li><a href="/" style="font-size: 20px; font-weight:bold">POS</a></li>
            </ul>
           <ul class="nav-list ms-auto">

    @if(session('user_id'))
        {{-- If user is logged in --}}
        @if(session('user_role') === 'admin')
            <li class="nav-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="nav-item"><a href="{{ route('admin.sales.index') }}">Sales History</a></li> 
    <li class="nav-item"><a href="{{ route('admin.users.index') }}">Users</a></li>
    {{-- <li class="nav-item"><a href="/">Inventory</a></li> --}}
    {{-- <li class="nav-item"><a href="{{ route('admin.invoices.index') }}">Invoices</a></li> --}}
    <li class="nav-item"><a href="{{ route('products.index') }}">Products</a></li>


        @else
           <li class="nav-item"><a href="{{ route('cashier.pos') }}">Cart Page</a></li>
            <li class="nav-item"><a href="{{ route('cashier.sales.index') }}">Sales History</a></li>


        @endif

        <li class="nav-item"><a href="{{ route('profile.show') }}">Profile</a></li>
        <li class="nav-item">
            <form action="/logout" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-link" style="text-decoration:none;">Logout</button>
            </form>
        </li>

    @else
        {{-- If user not logged in --}}
        <li class="nav-item"><a href="/admin">Admin</a></li>
        <li class="nav-item"><a href="/helo">Cashier</a></li>
        <li class="nav-item"><a href="/hello">Register</a></li>
    @endif
</ul>

        </nav>
    </header>

    <main>
        @yield('content') 
    </main>

</body>
</html>