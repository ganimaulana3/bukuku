

<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if ($errors = session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger">
        <?php if (is_array($errors)) : ?>
            <?= implode(', ', $errors) ?>
        <?php else : ?>
            <?= $errors ?>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('warning')) : ?>
    <div class="alert alert-warning">
        <?= session()->getFlashdata('warning') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('info')) : ?>
    <div class="alert alert-info">
        <?= session()->getFlashdata('info') ?>
    </div>
<?php endif; ?>


            <?php if (session()->getFlashdata('alert') === 'tambah_sukses'): ?>
              <script>
              Swal.fire({
                title: 'Data berhasil ditambahkan!',
                icon: 'success',
                confirmButtonText: 'Oke',
              });
              </script>
              <?php elseif (session()->getFlashdata('alert') === 'update_sukses'): ?>
              <script>
              Swal.fire({
                title: 'Data berhasil diupdate!',
                icon: 'success',
                confirmButtonText: 'Oke',
              });
              </script>
            <?php elseif (session()->getFlashdata('alert') === 'hapus_sukses'): ?>
              <script>
              Swal.fire({
                title: 'Data berhasil dihapus!',
                icon: 'success',
                confirmButtonText: 'Oke',
              });
              </script>
            <?php endif; ?>