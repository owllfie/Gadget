<html>

<head>
    <title></title>
    <link rel="stylesheet" href="{{ asset('css/general.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pagination.css') }}">
    <link rel="stylesheet" href="{{ asset('css/report.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-role" content="{{ session('role') }}">
    <meta name="user-permissions" content="{{ json_encode(session('permissions', [])) }}">
</head>

<body>
