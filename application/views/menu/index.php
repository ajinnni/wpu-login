<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <?= $this->session->flashdata('message'); ?>

    <!-- Button Add -->
    <a href="#" class="btn btn-primary mb-3" data-toggle="modal" data-target="#newMenuModal">
        Add New Menu
    </a>

    <div class="row">
        <div class="col-lg-6">
            <?php if (form_error('menu')): ?>
            <div class="alert alert-danger" role="alert">
                <?= form_error('menu'); ?>
            </div>

       

        <?php endif; ?>
            <div class="card shadow mb-4">
                <div class="card-body">
                    <?php if ($this->session->flashdata('message')): ?>
                <div class="alert alert-success" role="alert">
                    <?= $this->session->flashdata('message'); ?>
                </div>
            <?php endif; ?>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Menu</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php $i = 1; foreach ($menu as $m): ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= $m['menu']; ?></td>
                                <td>
                                    <a href="#"
                                       class="badge badge-success"
                                       data-toggle="modal"
                                       data-target="#editMenuModal<?= $m['id']; ?>">
                                       Edit
                                    </a>

                                    <a href="<?= base_url('menu/delete/'.$m['id']); ?>"
                                       class="badge badge-danger"
                                       onclick="return confirm('Yakin hapus?')">
                                       Delete
                                    </a>
                                </td>
                            </tr>

                            <!-- EDIT MODAL -->
                            <div class="modal fade" id="editMenuModal<?= $m['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">

                                        <form action="<?= base_url('menu/edit'); ?>" method="post">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Menu</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>

                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?= $m['id']; ?>">

                                                <div class="form-group">
                                                    <input type="text"
                                                           name="menu"
                                                           class="form-control"
                                                           placeholder="Menu Name"
                                                           value="<?= set_value('menu', $m['menu']); ?>"
                                                           >
                                                    <?= form_error('menu', '<small class="text-danger">', '</small>'); ?>
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                    Close
                                                </button>
                                                <button type="submit" class="btn btn-primary">
                                                    Update
                                                </button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                            <!-- END EDIT MODAL -->

                        <?php endforeach; ?>

                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>

</div>

<!-- MODAL ADD MENU -->
<div class="modal fade" id="newMenuModal" tabindex="-1" aria-labelledby="newMenuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('menu'); ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="newMenuModalLabel">Add New Menu</h5>
                    
                </div>

                <div class="modal-body">
                    <input type="text" name="menu" class="form-control" placeholder="Menu Name" value="<?= set_value('menu'); ?>">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script untuk buka modal otomatis jika validasi gagal -->
<?php if (isset($modal_open) && $modal_open): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var myModal = new bootstrap.Modal(document.getElementById('newMenuModal'));
    myModal.show();
});
</script>
<?php endif; ?>



