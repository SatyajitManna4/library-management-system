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

    <div class="signin">
        <form action="<?= base_url('signin') ?>" method="post">
          <?= csrf_field() ?>
    <!-- <img class="mb-4" src="/docs/5.0/assets/brand/bootstrap-logo.svg" alt="" width="72" height="57"> -->
    <h1 class="h3 mb-3 fw-normal">Please sign in</h1>

      <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger" role="alert">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
                <?php if (! empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

    <div class="form-floating">
      <input type="email" name="user-email" class="form-control <?= isset($errors['user-email']) ? 'is-invalid' : '' ?>" value="<?= esc(old('user-email')) ?>" id="floatingInput" placeholder="name@example.com">
      <?php if (isset($errors['user-email'])): ?>
                        <small class="text-danger"><?= esc($errors['user-email']) ?></small>
                    <?php endif; ?>
      <label for="floatingInput">Email address</label>
    </div>

    <div class="form-floating">
      <input type="password" name="user_password" class="form-control <?= isset($errors['user_password']) ? 'is-invalid' : '' ?>" value="<?= esc(old('user_password')) ?>" id="floatingPassword" placeholder="Password">
      <?php if (isset($errors['user_password'])): ?>
                        <small class="text-danger"><?= esc($errors['user_password']) ?></small>
                    <?php endif; ?>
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