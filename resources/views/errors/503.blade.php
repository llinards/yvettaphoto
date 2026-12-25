{{-- Shown while the site is being updated, so it uses neither the database nor the built styles. --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name') }}</title>
  <style>
    body { display: grid; min-height: 100svh; margin: 0; place-content: center; justify-items: center; gap: 2rem; padding: 1.5rem; box-sizing: border-box; color: #231f20; font: 300 1.125rem/1.6 ui-sans-serif, system-ui, sans-serif; text-align: center; }
    img { width: 11rem; height: auto; }
    p { margin: 0; }
  </style>
</head>
<body>
  <img src="/img/logo-black.png" width="1007" height="578" alt="Yvetta Photo">
  <p>The site is being updated. Please come back in a few minutes.</p>
</body>
</html>
