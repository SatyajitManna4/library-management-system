<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <h2>Reader</h2>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link active" aria-current="page" href="<?= site_url('reader-form') ?>">Suggestion Form</a>
        <a class="nav-link" href="#">Status Check</a>
        <a class="nav-link" href="logout">LogOut</a>
        <!-- <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a> -->
      </div>
    </div>
  </div>
</nav>
            <?php
                if (session()->getFlashdata('status')) {
                    echo "<h2 style='color : green'>" . esc(session()->getFlashdata('status')) . "</h2>";
                }
            ?>

    <div class="container mt-4">
        <h3>My Book Suggestions</h3>
        <?php if (! empty($suggestions)): ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">Book ID</th>
                            <th scope="col">Book Name</th>
                            <th scope="col">Publisher</th>
                            <th scope="col">Language</th>
                            <th scope="col">Author</th>
                            <th scope="col">Suggestion</th>
                            <th scope="col">Status</th>
                            <th scope="col">Submitted At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($suggestions as $row): ?>
                            <tr>
                                <th scope="row"><?= esc($row['book_id']) ?></th>
                                <td><?= esc($row['book_name']) ?></td>
                                <td><?= esc($row['book_publisher']) ?></td>
                                <td><?= esc($row['book_language']) ?></td>
                                <td><?= esc($row['book_author']) ?></td>
                                <td><?= esc($row['book_suggestion']) ?></td>
                                <td><?= esc(ucfirst($row['book_status'])) ?></td>
                                <td><?= esc($row['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted">No book suggestions submitted yet. <a href="<?= site_url('reader-form') ?>">Add one here</a>.</p>
        <?php endif; ?>
    </div>
</body>
</html>