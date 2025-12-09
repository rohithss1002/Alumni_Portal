<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','App')</title>
</head>
<body>
  <header style="padding:10px;background:#f3f3f3;">
    <a href="/">Home</a> | <a href="/superadmin/dashboard">Dashboard</a>
  </header>
  <main style="padding:20px;">
    @yield('content')
  </main>
</body>
</html>
