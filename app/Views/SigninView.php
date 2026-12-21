<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        .signin
        {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 100px;
        }
        .form-control,#s1
        {
            display: inline;
            width: 100%;
            height: 50px;

        }

    </style>
</head>
<body>
      <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                <?php endif; ?>
    <div class="signin">
        <form action="<?= base_url('signin') ?>" method="post">
    <!-- <img class="mb-4" src="/docs/5.0/assets/brand/bootstrap-logo.svg" alt="" width="72" height="57"> -->
    <h1 class="h3 mb-3 fw-normal">Please sign in</h1>

    <!-- <div class="role-tabs" role="tablist" aria-label="Account type">
        <button type="button" role="tab" aria-selected="true" data-role="admin">Librarian</button>
        <button type="button" role="tab" aria-selected="false" data-role="reader">Reader/button>
    </div> -->

    <div class="form-floating">
      <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
      <label for="floatingInput">Email address</label>
    </div>
    <div class="form-floating">
      <input type="password" class="form-control" id="floatingPassword" placeholder="Password">
      <label for="floatingPassword">Password</label>
    </div>
    
    <!-- <div class="btn-group">
  <button type="button" class="btn btn-danger dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
    Action
  </button>
  <ul class="dropdown-menu">
    <li><a class="dropdown-item" href="#">librarian</a></li>
    <li><a class="dropdown-item" href="#">user</a></li>

     </ul>
</div> -->
    <br>
    <div class="checkbox mb-3">
      <label>
        <input type="checkbox" value="remember-me"> Remember me
      </label>
    </div>
    <button class="w-100 btn btn-lg btn-primary" type="submit" id="#s1">Sign in</button>
    <div class="form-footer">
          <p> Don't have an account? <a href="signup">Sign Up</a></p>
        </div>
    <!-- <p class="mt-5 mb-3 text-muted">© 2017–2021</p> -->
  </form>
    </div>
</body>
</html>