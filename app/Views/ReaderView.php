<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reader Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Library Portal | Reader</a>
            <div class="navbar-nav ms-auto align-items-center gap-2">
                <!-- <a class="nav-link active" aria-current="page" href="<?= site_url('reader-form') ?>">Suggestion Form</a> -->
                <!-- <a class="nav-link" href="#">Status Check</a> -->
                <a class="btn btn-outline-light btn-sm ms-2" href="<?= site_url('logout') ?>">Log Out</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">

        <?php if (session()->getFlashdata('status')): ?>
    <div style="padding: 12px 16px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <span><?= esc(session()->getFlashdata('status')) ?></span>
        <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; font-size: 20px; font-weight: bold; cursor: pointer; color: inherit;">
            &times;
        </button>
    </div>
<?php endif; ?>


        
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark">My Book Suggestions</h5>
                <a href="<?= site_url('reader-form') ?>" class="btn btn-primary btn-sm">+ New Suggestion</a>
            </div>

            <div class="card-body p-0">
                <?php if (! empty($suggestions)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="ps-4">Book ID</th>
                                    <th scope="col">Book Name</th>
                                    <th scope="col">Publisher</th>
                                    <th scope="col">Language</th>
                                    <th scope="col">Author</th>
                                    <th scope="col">Suggestion</th>
                                    <th scope="col">Status</th>
                                    <th scope="col" class="pe-4">Submitted At</th>
                                    <th scope="col">Reason</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($suggestions as $row): ?>
                                    <tr>
                                        <th scope="row" class="ps-4 text-muted">#<?= esc($row['book_id']) ?></th>
                                        <td class="fw-semibold"><?= esc($row['book_name']) ?></td>
                                        <td><?= esc($row['book_publisher']) ?></td>
                                        <td><?= esc($row['book_language']) ?></td>
                                        <td><?= esc($row['book_author']) ?></td>
                                        <td><?= esc($row['book_suggestion']) ?></td>
                                        <td>
                                            <?php
                                                $status = strtolower($row['book_status']);
                                                $badgeClass = 'bg-secondary';
                                                if ($status === 'approved') {
                                                    $badgeClass = 'bg-success';
                                                } elseif ($status === 'pending') {
                                                    $badgeClass = 'bg-warning text-dark';
                                                } elseif ($status === 'rejected') {
                                                    $badgeClass = 'bg-danger';
                                                }
                                            ?>
                                            <span class="badge rounded-pill <?= $badgeClass ?>">
                                                <?= esc(ucfirst($row['book_status'])) ?>
                                            </span>
                                        </td>
                                        <td class="pe-4 text-muted small"><?= esc($row['created_at']) ?></td>
                                        <td><?= esc($row['reason']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 px-3">
                        <p class="text-muted mb-3">No book suggestions submitted yet.</p>
                        <a href="<?= site_url('reader-form') ?>" class="btn btn-primary btn-sm">Add Your First Suggestion</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

</body>
</html>
