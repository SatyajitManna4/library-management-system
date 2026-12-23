<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>
        .suggestion
        {
            height:300px;
            width: 65%;
            /* text-align: center; */
            background-color: aliceblue;
            /* display: flex;
            flex-direction: column;
            justify-content: center; */
            align-items: center;
            margin-top: 50px;
            position: relative;
            top: 5rem;
            left: 10%;
        }
        *{
            /* background-color: aliceblue; */
        }
        h2{
          text-align: center
        }
    </style>
</head>
<body>
    <h2>Suggestion Form</h2>
    <div class="suggestion">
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
    <label for="inputBook" class="form-label">Book Name</label>
    <input name="book_name" type="text" class="form-control <?= isset($errors['book_name']) ? 'is-invalid' : '' ?>" id="inputBook" value="<?= esc(old('book_name')) ?>" required>
  </div>
  <div class="col-md-6">
    <label for="inputPublisher" class="form-label">Publisher</label>
    <input name="book_publisher" type="text" class="form-control <?= isset($errors['book_publisher']) ? 'is-invalid' : '' ?>" id="inputPublisher" value="<?= esc(old('book_publisher')) ?>" required>
  </div>
  <div class="col-12">
    <label for="inputLang" class="form-label">Language</label>
    <input name="book_language" type="text" class="form-control <?= isset($errors['book_language']) ? 'is-invalid' : '' ?>" id="inputLang" placeholder="Language" value="<?= esc(old('book_language')) ?>" required>
  </div>
  <div class="col-12">
    <label for="inputAuthor" class="form-label">Author</label>
    <input name="book_author" type="text" class="form-control <?= isset($errors['book_author']) ? 'is-invalid' : '' ?>" id="inputAuthor" placeholder="Author name" value="<?= esc(old('book_author')) ?>" required>
  </div>
  <div class="col-12">
    <label for="inputSuggestion" class="form-label">Suggestion</label>
    <!-- <input type="text" class="form-control" id="inputSuggestion"> -->
    <textarea name="book_suggestion" class="form-control <?= isset($errors['book_suggestion']) ? 'is-invalid' : '' ?>" id="inputSuggestion"><?= esc(old('book_suggestion')) ?></textarea>
  </div>
  
 
  <div class="col-12">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" id="gridCheck">
      <label class="form-check-label" for="gridCheck">
        Check me out
      </label>
    </div>
  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-primary">Submit Form</button>
  </div>
</form>
</div>
</body>
</html>