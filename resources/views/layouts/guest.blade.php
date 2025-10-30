<!-- resources/views/layouts/app.blade.php -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'موقعي')</title>
    <link rel="stylesheet" href="{{ asset('assets/adminlte/css/adminlte.rtl.min.css') }}">
        <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI="
      crossorigin="anonymous"
    />
@stack('styles')
   
</head>

  <body class="login-page bg-body-secondary">

    <main>
        @yield('content') <!-- هذا المكان سيتغير حسب الصفحة -->
    </main>

    {{-- <footer>
        <p>جميع الحقوق محفوظة &copy; {{ date('Y') }}</p>
    </footer> --}}


 
        <script src="{{ asset('assets/adminlte/js/adminlte.min.js') }}"></script>

</body>

</html>
