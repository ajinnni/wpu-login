<!-- application/views/admin/role.php -->

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <div class="row">
        <div class="col-lg-6">

            <?= $this->session->flashdata('message'); ?>

            <a href="" class="btn btn-primary mb-3" data-toggle="modal" data-target="#newRoleModal">
                <i class="fas fa-plus"></i> Add New Role
            </a>

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Role</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
    <?php if (!empty($role)) : ?>
        <?php $i = 1; ?>
        <?php foreach ($role as $r) : ?>
        <tr>
            <th scope="row"><?= $i; ?></th>
            <td><?= $r['nama']; ?></td> <!-- UBAH DI SINI -->
            <td>
                <a href="<?= base_url('admin/roleaccess/') . $r['id']; ?>" class="badge badge-warning">
                    <i class="fas fa-key"></i> Access
                </a>
                <a href="" class="badge badge-success" data-toggle="modal" 
                   data-target="#editRoleModal<?= $r['id']; ?>">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="<?= base_url('admin/deleterole/') . $r['id']; ?>" 
                   class="badge badge-danger" 
                   onclick="return confirm('Delete this role?');">
                    <i class="fas fa-trash"></i> Delete
                </a>
            </td>
        </tr>
        <?php $i++; ?>
        <?php endforeach; ?>
    <?php else : ?>
        <tr>
            <td colspan="3" class="text-center">No roles available</td>
        </tr>
    <?php endif; ?>
</tbody>
            </table>

        </div>
    </div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

<!-- Modal Add New Role -->
<div class="modal fade" id="newRoleModal" tabindex="-1" role="dialog" aria-labelledby="newRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="newRoleModalLabel">Add New Role</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('admin/addrole'); ?>" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <input type="text" class="form-control" id="role" name="nama" 
                               placeholder="Role name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Role -->
<?php if (!empty($role)) : ?>
    <?php foreach ($role as $r) : ?>
    <div class="modal fade" id="editRoleModal<?= $r['id']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Role</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?= base_url('admin/editrole'); ?>" method="post">
                    <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $r['id']; ?>">
                        <div class="form-group">
                            <input type="text" class="form-control" id="nama" name="nama" 
                                   value="<?= isset($r['nama']) ? $r['nama'] : ''; ?>" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>