<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') | Full Clinic</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>

        body{
            margin:0;
            background:#f5f6fa;
        }

        .sidebar{
            width:260px;
            min-height:100vh;
            background:#0d6efd;
        }

        .content{
            flex:1;
        }

        .sidebar .logo{
            color:#fff;
            font-size:24px;
            font-weight:bold;
            padding:20px;
            text-align:center;
            border-bottom:1px solid rgba(255,255,255,.2);
        }

        .sidebar .nav-link{
            color:#fff;
            padding:12px 20px;
        }

        .sidebar .nav-link:hover{
            background:rgba(255,255,255,.15);
        }

        .topbar{
            background:#fff;
            padding:15px 25px;
            box-shadow:0 2px 8px rgba(0,0,0,.08);
        }

        .sidebar .active{
    background:#ffffff;
    color:#0d6efd !important;
    font-weight:bold;
    border-radius:8px;
}

    </style>

</head>

<body>

<div class="d-flex">

    @include('layouts.sidebar')

    <div class="content">

        @include('layouts.navbar')

        <div class="container-fluid p-4">

            @yield('content')

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>