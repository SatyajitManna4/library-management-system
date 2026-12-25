<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | Library Management Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-light d-flex align-items-center min-vh-100 py-4">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
                
                <!-- Portal Header -->
                <div class="text-center mb-4">
                    <h1 class="h4 fw-bold text-dark mb-1">Library Management Portal</h1>
                    <p class="text-muted small mb-0">Sign in to access your library account</p>
                </div>

                <!-- Sign In Card -->
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4 p-sm-5">
                        
                        <h2 class="h5 fw-normal text-center mb-4">Please sign in</h2>

                        <!-- Single Flash Error -->
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger py-2 small" role="alert">
                                <?= esc(session()->getFlashdata('error')) ?>
                            </div>
                        <?php endif; ?>

                        <!-- Validation Errors List -->
                        <?php $errors = session()->getFlashdata('errors') ?? []; ?>
                        <?php if (! empty($errors)): ?>
                            <div class="alert alert-danger py-2 small" role="alert">
                                <ul class="mb-0 ps-3">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?= esc($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('signin') ?>" method="post">
                            <?= csrf_field() ?>

                            <!-- Email Input -->
                            <div class="form-floating mb-3">
                                <input type="email" 
                                       name="user_email" 
                                       class="form-control <?= isset($errors['user_email']) ? 'is-invalid' : '' ?>" 
                                       value="<?= esc(old('user_email')) ?>" 
                                       id="floatingInput" 
                                       placeholder="name@example.com">
                                <label for="floatingInput">Email address</label>
                                <?php if (isset($errors['user_email'])): ?>
                                    <div class="invalid-feedback">
                                        <?= esc($errors['user_email']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Password Input -->
                            <div class="form-floating mb-3">
                                <input type="password" 
                                       name="user_password" 
                                       class="form-control <?= isset($errors['user_password']) ? 'is-invalid' : '' ?>" 
                                       id="floatingPassword" 
                                       placeholder="Password">
                                <label for="floatingPassword">Password</label>
                                <?php if (isset($errors['user_password'])): ?>
                                    <div class="invalid-feedback">
                                        <?= esc($errors['user_password']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Remember Me -->
                            <!-- <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" value="remember-me" id="rememberMe">
                                <label class="form-check-label text-muted small" for="rememberMe">
                                    Remember me
                                </label>
                            </div> -->

                            <!-- Submit Button -->
                            <button class="w-100 btn btn-primary btn-lg fs-6 fw-medium mb-3" type="submit" id="s1">
                                Sign in
                            </button>

                            <!-- Footer Link -->
                            <div class="text-center">
                                <p class="text-muted small mb-0">
                                    Don't have an account? 
                                    <a href="<?= base_url('signup') ?>" class="text-decoration-none fw-medium">Sign Up</a>
                                </p>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
