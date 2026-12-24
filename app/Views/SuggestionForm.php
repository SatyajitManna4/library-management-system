<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Suggestion Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-primary text-white text-center py-3 rounded-top">
                        <h4 class="mb-0">Book Suggestion Form</h4>
                        <small class="text-white-50">Recommend a book you would like to see in the library</small>
                    </div>

                    <div class="card-body p-4 p-md-5 bg-white">
                        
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

                        <form class="row g-3" action="<?= site_url('reader-form-submit') ?>" method="post">
                            <?= csrf_field() ?>

                            <div class="col-md-6">
                                <label for="inputBook" class="form-label fw-semibold">Book Name <span class="text-danger">*</span></label>
                                <input name="book_name" type="text" class="form-control <?= isset($errors['book_name']) ? 'is-invalid' : '' ?>" id="inputBook" placeholder="e.g. Clean Code" value="<?= esc(old('book_name')) ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label for="inputAuthor" class="form-label fw-semibold">Author <span class="text-danger">*</span></label>
                                <input name="book_author" type="text" class="form-control <?= isset($errors['book_author']) ? 'is-invalid' : '' ?>" id="inputAuthor" placeholder="e.g. Robert C. Martin" value="<?= esc(old('book_author')) ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label for="inputPublisher" class="form-label fw-semibold">Publisher <span class="text-danger">*</span></label>
                                <input name="book_publisher" type="text" class="form-control <?= isset($errors['book_publisher']) ? 'is-invalid' : '' ?>" id="inputPublisher" placeholder="e.g. Prentice Hall" value="<?= esc(old('book_publisher')) ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label for="inputLang" class="form-label fw-semibold">Language <span class="text-danger">*</span></label>
                                <input name="book_language" type="text" class="form-control <?= isset($errors['book_language']) ? 'is-invalid' : '' ?>" id="inputLang" placeholder="e.g. English" value="<?= esc(old('book_language')) ?>" required>
                            </div>

                            <div class="col-12">
                                <label for="inputSuggestion" class="form-label fw-semibold">Why do you recommend this book?</label>
                                <textarea name="book_suggestion" rows="3" class="form-control <?= isset($errors['book_suggestion']) ? 'is-invalid' : '' ?>" id="inputSuggestion" placeholder="Share any additional details or notes..."><?= esc(old('book_suggestion')) ?></textarea>
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="gridCheck" required>
                                    <label class="form-check-label text-muted small" for="gridCheck">
                                        I confirm the book details provided above are accurate.
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">Submit Suggestion</button>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
