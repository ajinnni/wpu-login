<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <!-- ALERT ERROR (SAMA KAYA MENU) -->
    <?php if (validation_errors()) : ?>
        <div class="alert alert-danger" role="alert">
            <?= validation_errors(); ?>
        </div>
    <?php endif; ?>

    <?= $this->session->flashdata('message'); ?>

    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#newSubMenuModal">
        Add New Submenu
    </button>

    <div class="card shadow mb-4">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Menu</th>
                        <th>URL</th>
                        <th>Icon</th>
                        <th>Active</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($subMenu as $sm) : ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= $sm['title']; ?></td>
                            <td><?= $sm['menu']; ?></td>
                            <td><?= $sm['url']; ?></td>
                            <td><i class="<?= $sm['icon']; ?>"></i></td>
                            <td><?= $sm['is_active'] ? 'Yes' : 'No'; ?></td>
                            <td>
                                <a href="#" class="badge badge-success"
                                   data-toggle="modal"
                                   data-target="#editSubMenuModal<?= $sm['id']; ?>">Edit</a>
                                <a href="<?= base_url('menu/deletesubmenu/'.$sm['id']); ?>"
                                   class="badge badge-danger"
                                   onclick="return confirm('Yakin hapus?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL ADD -->
<div class="modal fade" id="newSubMenuModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('menu/submenu'); ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Submenu</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <input type="text" name="title" class="form-control mb-2" placeholder="Title">
                    <select name="menu_id" class="form-control mb-2">
                        <option value="">Select Menu</option>
                        <?php foreach ($menu as $m) : ?>
                            <option value="<?= $m['id']; ?>"><?= $m['menu']; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="text" name="url" class="form-control mb-2" placeholder="URL">
                    <input type="text" name="icon" class="form-control mb-2" placeholder="Icon">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" value="1" checked>
                        Active?
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="submit">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

                <!-- MODAL EDIT SUBMENU -->
<?php foreach ($subMenu as $sm) : ?>
<div class="modal fade" id="editSubMenuModal<?= $sm['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('menu/editsubmenu'); ?>" method="post">
                <input type="hidden" name="id" value="<?= $sm['id']; ?>">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Submenu</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <input type="text" name="title" class="form-control mb-2" placeholder="Title"
                           value="<?= set_value('title', $sm['title']); ?>">

                    <select name="menu_id" class="form-control mb-2">
                        <option value="">Select Menu</option>
                        <?php foreach ($menu as $m) : ?>
                            <option value="<?= $m['id']; ?>" <?= ($m['id'] == $sm['menu_id']) ? 'selected' : ''; ?>>
                                <?= $m['menu']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <input type="text" name="url" class="form-control mb-2" placeholder="URL"
                           value="<?= set_value('url', $sm['url']); ?>">

                    <input type="text" name="icon" class="form-control mb-2" placeholder="Icon"
                           value="<?= set_value('icon', $sm['icon']); ?>">

                    <div class="form-check">
                        <input type="checkbox" name="is_active" value="1" 
                               <?= ($sm['is_active'] == 1) ? 'checked' : ''; ?>>
                        Active?
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="submit">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- AUTO OPEN MODAL JIKA ERROR -->
<?php if (isset($modal_open) && $modal_open) : ?>
<script>
$(document).ready(function () {
    $('#newSubMenuModal').modal('show');
});
</script>
<?php endif; ?>
