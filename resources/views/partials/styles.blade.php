@if(request()->is("/") || request()->is("bagikan") || request()->is("scanqr"))
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
@endif

@if (request()->is("profil"))
<link rel="stylesheet" href="{{ asset('assets/css/profil.css') }}">

@endif
<link rel="stylesheet" href="{{ asset('assets/css/sidebar.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link href='https://fonts.googleapis.com/css?family=Rammetto One' rel='stylesheet'>
<link href='https://fonts.googleapis.com/css?family=Jua' rel='stylesheet'>
<link href='https://fonts.googleapis.com/css?family=Roboto Slab' rel='stylesheet'>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.0/css/font-awesome.css" integrity="sha512-72McA95q/YhjwmWFMGe8RI3aZIMCTJWPBbV8iQY3jy1z9+bi6+jHnERuNrDPo/WGYEzzNs4WdHNyyEr/yXJ9pA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
