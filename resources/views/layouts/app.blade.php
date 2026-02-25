<!DOCTYPE html>
<html>

<head>
    <title>Mini Blog Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="admin-wrapper">

        <div class="sidebar">
            <h2 class="logo"></h2>

            <ul>
                <li>
                    <a href="{{ route('categories.index') }}">
                        Categories
                    </a>
                </li>
                <li>
                    <a href="{{ route('posts.index') }}">
                        Posts
                    </a>
                </li>
            </ul>
        </div>
        <div class="main-content">

            <div class="topbar">
                <h1>Blog Admin Panel</h1>
            </div>

            <div class="content-area">

                @if (session('success'))
                    <div class="alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')

            </div>

        </div>

    </div>

</body>

</html>
