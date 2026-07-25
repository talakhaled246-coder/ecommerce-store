<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Store</title>
</head>

<body style="margin:0; font-family:Arial, sans-serif; background:#f5f5f5;">

@include('partials.navbar')
<h1 style="text-align:center; margin:25px 0;">
    E-Commerce Store
</h1>
<div style="padding:30px;">
    @yield('content')
</div>



@include('partials.footer')

</body>
</html>