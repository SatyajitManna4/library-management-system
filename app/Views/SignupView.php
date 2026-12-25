<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Library System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-light d-flex align-items-center min-vh-100 py-4">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
                
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4 p-md-5">
                        
                        <div class="text-center mb-4">
                            <h1 class="h3 fw-bold mb-1">Create an Account</h1>
                            <p class="text-muted small mb-0">Sign up to access the library portal</p>
                        </div>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger py-2 small" role="alert">
                                <?= esc(session()->getFlashdata('error')) ?>
                            </div>
                        <?php endif; ?>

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

                        <form action="<?= base_url('signup-post') ?>" method="post">
                            <?= csrf_field() ?>

                            <div class="form-floating mb-3">
                                <input type="text" 
                                       name="user_name" 
                                       class="form-control <?= isset($errors['user_name']) ? 'is-invalid' : '' ?>" 
                                       value="<?= esc(old('user_name')) ?>" 
                                       id="floatingName" 
                                       placeholder="Enter your name" 
                                       required>
                                <label for="floatingName">Full Name</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="email" 
                                       name="user_email" 
                                       class="form-control <?= isset($errors['user_email']) ? 'is-invalid' : '' ?>" 
                                       value="<?= esc(old('user_email')) ?>" 
                                       id="floatingEmail" 
                                       placeholder="name@example.com" 
                                       required>
                                <label for="floatingEmail">Email address</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="password" 
                                       name="user_password" 
                                       value="<?= esc(old('user_password')) ?>"
                                       class="form-control <?= isset($errors['user_password']) ? 'is-invalid' : '' ?>" 
                                       id="floatingPassword" 
                                       placeholder="Password" 
                                       required>
                                <label for="floatingPassword">Password</label>
                            </div>

                             <div class="form-floating mb-3">
                                <input type="password" 
                                       name="confirm_password"
                                       value="<?= esc(old('confirm_password')) ?>" 
                                       class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>" 
                                       id="floatingPassword" 
                                       placeholder="Password" 
                                       required>
                                <label for="floatingPassword">Confirm Password</label>
                            </div>

                            <div class="form-floating mb-4">
                                <select id="floatingRole" 
                                        name="user_role" 
                                        class="form-select <?= isset($errors['user_role']) ? 'is-invalid' : '' ?>" 
                                        required>
                                    <option value="reader" <?= old('user_role', 'reader') === 'reader' ? 'selected' : '' ?>>Reader</option>
                                    <option value="librarian" <?= old('user_role') === 'librarian' ? 'selected' : '' ?>>Librarian</option>
                                </select>
                                <label for="floatingRole">Choose Role</label>
                            </div>

                            <button class="w-100 btn btn-lg btn-primary fw-semibold mb-3" type="submit" id="s1">
                                Sign Up
                            </button>

                            <div class="text-center">
                                <p class="text-muted small mb-0">
                                    Already have an account? 
                                    <a href="<?= base_url('signin') ?>" class="text-decoration-none fw-semibold">Login</a>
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
