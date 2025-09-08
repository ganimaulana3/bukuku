<?= $this->extend('admin/admin_layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="my-4"><?= $title; ?></h1>
    <div class="row">
        <?= $this->include('flashalert') ?>
        <div class="col-lg-12">
            <a href="#" class="btn btn-primary my-3" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
            <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                <form action="<?= base_url('admin/add_user')?>" method="POST">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addModalLabel">Tambah User</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="nama">Nama Lengkap</label>
                                    <input type="text" class="form-control" name="nama" required>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                                <div class="form-group">
                                    <label for="nohp">No HP</label>
                                    <input type="text" class="form-control" name="nohp" required>
                                </div>
                                <div class="form-group">
                                    <label for="alamat">Alamat Lengkap</label>
                                    <textarea name="alamat" class="form-control" cols="10" id=""></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="role">Role</label>
                                    <select class="form-control col-3" name="role" >
                                        <option value="admin">Admin</option>
                                        <option value="user">User</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control col-3" name="status" >
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="card mb-4">
                <div class="card-body">
                    <table id="datatables" class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Role</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($userlist as $value){?>
                                <tr>
                                    <td><?= $value['fullname']?></td>
                                    <td><?= $value['email']?></td>
                                    <td><?= $value['status']?></td>
                                    <td><?= $value['role']?></td>
                                    <td><?= $value['created_at']?></td>
                                    <td>
                                    <?php
                                        if ($value['role'] == "admin") {
                                            if ($totalAdmin > 1) { 
                                        ?>
                                                <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $value['id'] ?>"><i class="bi bi-pencil-square"></i> Edit</a>
                                                <a href="#" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $value['id'] ?>"><i class="bi bi-trash"></i> Hapus</a>
                                        <?php
                                            } else { 
                                        ?>
                                                <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $value['id'] ?>"><i class="bi bi-pencil-square"></i> Edit</a>
                                        <?php
                                            }
                                        } else {
                                        ?>
                                            <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $value['id'] ?>"><i class="bi bi-pencil-square"></i> Edit</a>
                                            <a href="#" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $value['id'] ?>"><i class="bi bi-trash"></i> Hapus</a>
                                        <?php
                                        }
                                        ?>

                                        

                                        <div class="modal fade" id="editModal<?= $value['id']?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                                            <form action="<?= base_url('admin/update_user')?>" method="POST">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="editModalLabel">Update User</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                        <input name="id" value="<?= $value['id']?>" hidden />
                                                            <div class="form-group">
                                                                <label for="nama">Nama Lengkap</label>
                                                                <input type="text" class="form-control" value="<?= $value['fullname']?>" name="nama" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="email">Email</label>
                                                                <input type="email" class="form-control" value="<?= $value['email']?>" name="email" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="nohp">No HP</label>
                                                                <input type="text" class="form-control" value="<?= $value['nohp']?>" name="nohp" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="alamat">Alamat Lengkap</label>
                                                                <textarea name="alamat" class="form-control" cols="10" id=""><?= $value['alamat']?></textarea>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="role">Role</label>
                                                                <select class="form-control col-3" name="role" >
                                                                    <option value="admin">Admin</option>
                                                                    <option value="user">User</option>
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="status">Status</label>
                                                                <select class="form-control col-3" name="status" >
                                                                    <option value="active">Active</option>
                                                                    <option value="inactive">Inactive</option>
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="alamat">Tanggal Daftar</label>
                                                                <input type="text" class="form-control" value="<?= $value['created_at']?>" name="" disabled>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <!-- Modal Delete -->
                                        <div class="modal fade" id="deleteModal<?= $value['id']?>" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                <input name="id" value="<?= $value['id']?>"  hidden />
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="deleteModalLabel">Hapus Data</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Apakah Anda yakin ingin menghapus <span class="fw-bold"></span>?
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <a href="<?= base_url('admin/hapus_user/'.$value['id']); ?>" class="btn btn-danger">Hapus</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php $no++;}?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>