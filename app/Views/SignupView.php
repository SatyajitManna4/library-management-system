<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>
        .signup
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
    <!-- <h2></h2> -->
    <div class="signup"> 
        <form action="<?=base_url('signup-post') ?>" method="post">
    <!-- <img class="mb-4" src="/docs/5.0/assets/brand/bootstrap-logo.svg" alt="" width="72" height="57"> -->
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

     <div class="mb-3">
                <label for="role" class="form-label ">Choose Role</label>
                <select id="role" name="user_role" class="form-select <?= isset($errors['user_role']) ? 'is-invalid' : '' ?>" required>
                  <option value="reader" <?= esc(old('user_role')) === 'reader'?> selected>Reader</option>
                  <option value="librarian"  <?= esc(old('user_role')) === 'librarian'?>>Librarian</option>
                </select>
    </div>

    <h1 class="h3 mb-3 fw-normal">Create an Account</h1>

    <!-- <div class="role-tabs" role="tablist" aria-label="Account type">
        <button type="button" role="tab" aria-selected="true" data-role="admin">Librarian</button>
        <button type="button" role="tab" aria-selected="false" data-role="reader">Reader/button>
    </div> -->

     <div class="form-floating">
      <input type="text" name="user_name" class="form-control <?= isset($errors['user_name']) ? 'is-invalid' : '' ?>" value="<?= esc(old('user_name')) ?>" id="floatingInput" placeholder="enter your name" required>
      <label for="floatingInput">Enter Your Name</label>
    </div>
    <div class="form-floating">
      <input type="email" name="user-email" class="form-control <?= isset($errors['user-email']) ? 'is-invalid' : '' ?>" value="<?= esc(old('user-email')) ?>" id="floatingInput" placeholder="name@example.com" required>
      <label for="floatingInput">Email address</label>
    </div>
    <div class="form-floating">
      <input type="password" name="user_password" class="form-control <?= isset($errors['user_password']) ? 'is-invalid' : '' ?>" value="<?= esc(old('user_password')) ?>" id="floatingPassword" placeholder="Password" required> 
      <label for="floatingPassword">Password</label>
    </div>
    
    <br>
    <button class="w-100 btn btn-lg btn-primary" type="submit" id="#s1">Sign Up</button>
    <div class="form-footer">
          <p> Already have an account? <a href="signin">Login</a></p>
        </div>
    <!-- <p class="mt-5 mb-3 text-muted">© 2017–2021</p> -->
  </form>
    </div>
</body>
</html>