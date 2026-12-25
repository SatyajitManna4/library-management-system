<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

</head>
<body>
    <?php
        
        // $isProcessed = in_array($status, ['approved', 'denied'], true);
    ?>
    <nav class="navbar navbar-expand navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Library Portal | Librarian</a>
            <div class="navbar-nav ms-auto align-items-center gap-2">
                <!-- <a class="nav-link active" aria-current="page" href="<?= site_url('reader-form') ?>">Action</a> -->
                <!-- <a class="nav-link" href="#">Status Check</a> -->
                <a class="btn btn-outline-light btn-sm ms-2" href="<?= site_url('logout') ?>">Log Out</a>
            </div>
        </div>
    </nav>
     <?php if (session()->getFlashdata('status')): ?>
    <div style="padding: 12px 16px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <span><?= esc(session()->getFlashdata('status')) ?></span>
        <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; font-size: 20px; font-weight: bold; cursor: pointer; color: inherit;">
            &times;
        </button>
    </div>
<?php endif; ?>

     <?php if (session()->getFlashdata('error')): ?>
    <div style="padding: 12px 16px; background: #d4edda; color: #BB2124; border: 1px solid #c3e6cb; border-radius: 4px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <span><?= esc(session()->getFlashdata('error')) ?></span>
        <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; font-size: 20px; font-weight: bold; cursor: pointer; color: inherit;">
            &times;
        </button>
    </div>
<?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>



   
    
    <div>
        <table class="table">
  <thead>
    <tr>
      <th scope="col">User Name</th>
      <th scope="col">Book Name</th>
      <th scope="col">Publisher</th>
      <th scope="col">Language</th>
      <th scope="col">Author</th>
      <th scope="col">Suggestion</th>
      <th scope="col">Status</th>
      <th scope="col">Reason</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php if(!empty($suggestions)): ?>
    <?php foreach ($suggestions as $row): 
        $status = strtolower($row['book_status'] ?? 'pending'); //used for disabled the button after approve or deny
        $isProcessed = ($status!== 'pending'); 
    ?>
    <tr>
      <td><?= esc($userName[$row['user_id']] ?? 'unknown user') ?></td>
      <td><?= esc($row['book_name']) ?></td>
      <td><?= esc($row['book_publisher']) ?></td>
      <td><?= esc($row['book_language']) ?></td>
      <td><?= esc($row['book_author']) ?></td>
      <td><?= esc($row['book_suggestion']) ?></td>
      <td><?= esc($row['book_status']) ?></td>
      <td><?= esc($row['reason'] ?? '') ?></td>
      <td>
        <div class="d-flex gap-1">
            <form action="<?= site_url('librarian-update/'.$row['book_id']) ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" name="book_status" value="approved" class="btn btn-success btn-sm" <?= $isProcessed ? 'disabled' : '' ?>>Approve</button>
            </form>

            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#denyModal" data-book-id="<?= esc($row['book_id']) ?>" data-book-name="<?= esc($row['book_name']) ?>" <?= $isProcessed ? 'disabled' : '' ?>>
                Deny
            </button>
        </div>
      </td>
    </tr>
  <?php endforeach; ?>
<?php endif; ?>
  </tbody>

</table>

<div class="modal fade" id="denyModal" tabindex="-1" aria-labelledby="denyModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="denyForm" action="<?= base_url('librarian') ?>" method="post" class="modal-content">
            <?= csrf_field() ?>
            <input type="hidden" name="book_status" value="denied">

            <div class="modal-header">
                <h5 class="modal-title" id="denyModalLabel">Deny Book Suggestion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <p class="mb-2">Book: <strong id="modalBookName"></strong></p>
                <div class="mb-3">
                    <label for="denyReason" class="form-label">Reason for Denial</label>
                    <textarea class="form-control" id="denyReason" name="reason" rows="3" placeholder="Enter reason..." required></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Submit Denial</button>
            </div>
        </form>
    </div>
</div>
    </div>

   

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script>
    (function () {
        const denyModal = document.getElementById('denyModal');
        const denyForm = document.getElementById('denyForm');
        const modalBookName = document.getElementById('modalBookName');
        const denyReason = document.getElementById('denyReason');
        const updateUrlBase = <?= json_encode(rtrim(site_url('librarian-update'), '/') . '/') ?>;

        denyModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) {
                return;
            }
            const bookId = button.getAttribute('data-book-id');
            const bookName = button.getAttribute('data-book-name');

            denyForm.action = updateUrlBase + encodeURIComponent(bookId);
            modalBookName.textContent = bookName || '';
            denyReason.value = '';
        });
    })();
</script>
</body>
</html>