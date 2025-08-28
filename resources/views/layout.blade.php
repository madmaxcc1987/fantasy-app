<!DOCTYPE html>
<html lang="hu">
<head>
  <meta charset="UTF-8">
  <title>Kezdölap</title>
   <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="stylesheet" href="/assets/bootstrap/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>
<body>
  <div class="keret">
    <div class="line top"></div>
    <div class="line bottom"></div>
    <div class="line left"></div>
    <div class="line right"></div>


    <div class="corner bal-felso"></div>
    <div class="corner jobb-felso"></div>
    <div class="corner bal-also"></div>
    <div class="corner jobb-also"></div>
     @yield('content')
  </div>
</body>
</html>
