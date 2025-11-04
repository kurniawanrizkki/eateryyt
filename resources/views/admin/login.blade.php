<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link rel="icon" href="./img/logo.png" type="SN Keramik">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
<form enctype="multipart/form-data" method="POST" action="{{Route("login_admin")}}">
    @csrf
    @method("post")
<section class="vh-100">
  <div class="container py-5 h-100">
    <div class="row d-flex align-items-center justify-content-center h-100">
      <div class="col-md-8 col-lg-7 col-xl-6">
        <img src="{{asset('assets/img/foto login.jpg')}}"
          class="img-fluid" alt="Phone image">
      </div>
      <div class="col-md-7 col-lg-5 col-xl-5 offset-xl-1">
        <h1><center>Login Admin</center></h1>
        <form method="post" action="">
          <div data-mdb-input-init class="form-outline mb-4">
            <label class="form-label" for="form1Example13">Email</label>
            <input type="email" placeholder="email" id="form1Example13" class="form-control form-control-lg" name="email"/>
          </div>

          <div data-mdb-input-init class="form-outline mb-4">
            <label class="form-label" for="form1Example23">Password</label>
            <input type="text" placeholder="passowrd" id="form1Example23" class="form-control form-control-lg" name="password" />
          </div>

          <div class="d-flex justify-content-around align-items-center mb-4">
          <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg btn-block" name="login">Login as Admin</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
</form>
</body>
</html>