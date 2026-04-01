<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?>: <?= $role['role']; ?></h1>

    <?= $this->session->flashdata('message'); ?>

    <table class="table table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Menu</th>
                <th>Access</th>
            </tr>
        </thead>
        <tbody>
            <?php $i=1; foreach($menu as $m): ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= $m['menu']; ?></td>
                    <td>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   <?= check_access($role['id'], $m['id']); ?>
                                   data-role="<?= $role['id']; ?>"
                                   data-menu="<?= $m['id']; ?>">
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
$('.form-check-input').on('click', function() {
    const menuId = $(this).data('menu');
    const roleId = $(this).data('role');

    $.ajax({
        url: "<?= base_url('menu/changeAccess'); ?>",
        type: 'post',
        data: {
            menuId: menuId,
            roleId: roleId
        },
        success: function() {
            document.location.href = "<?= base_url('menu/role-access/'); ?>" + roleId;
        }
    });
});
</script>
