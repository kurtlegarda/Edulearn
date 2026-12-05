<div class="content-section">

    <div class="card">
        <div class="card-header">
            <h2>Manage Faculty</h2>
            <button class="btn-primary" onclick="openAddModal()">Add Faculty</button>
        </div>

        <div class="card-body">

            <div class="table-tools">
                <input type="text" id="facultySearch" placeholder="Search faculty." class="search-input">
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>Faculty Name</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="facultyTable">
                    <?php if (!empty($facultyList)): ?>
                        <?php foreach ($facultyList as $f): ?>
                            <tr>
                                <td><?= htmlspecialchars($f['full_name']); ?></td>
                                <td><?= htmlspecialchars($f['email']); ?></td>
                                <td>
                                    <button class="action-edit"
                                        onclick="openEditModal(
                                            <?= $f['user_id']; ?>,
                                            '<?= htmlspecialchars($f['full_name'], ENT_QUOTES); ?>',
                                            '<?= htmlspecialchars($f['email'], ENT_QUOTES); ?>'
                                        )">
                                        Edit
                                    </button>

                                    <a href="admin_faculty.php?delete=<?= $f['user_id']; ?>"
                                       class="action-delete"
                                       onclick="return confirm('Delete this faculty?');">
                                       Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align:center;">No faculty found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>

<div id="addModal" class="modal hidden">
    <form method="POST">
        <div class="modal-header">
            <h2>Add Faculty</h2>
            <button type="button" class="modal-close" onclick="closeAddModal()">×</button>
        </div>

        <div class="modal-body">
            <label>Full Name</label>
            <input type="text" name="full_name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-secondary" onclick="closeAddModal()">Cancel</button>
            <button type="submit" name="add_faculty" class="btn-primary">Save</button>
        </div>
    </form>
</div>

<div id="editModal" class="modal hidden">
    <form method="POST">
        <div class="modal-header">
            <h2>Edit Faculty</h2>
            <button type="button" class="modal-close" onclick="closeEditModal()">×</button>
        </div>

        <input type="hidden" name="faculty_id" id="edit_id">

        <div class="modal-body">
            <label>Full Name</label>
            <input type="text" name="full_name" id="edit_full" required>

            <label>Email</label>
            <input type="email" name="email" id="edit_email" required>

            <label>New Password (optional)</label>
            <input type="password" name="password" placeholder="Leave blank to keep current">
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-secondary" onclick="closeEditModal()">Cancel</button>
            <button type="submit" name="save_edit" class="btn-primary">Update</button>
        </div>
    </form>
</div>

<script>
function openAddModal() {
    document.getElementById('addModal').classList.remove('hidden');
}
function closeAddModal() {
    document.getElementById('addModal').classList.add('hidden');
}

function openEditModal(id, full_name, email) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_full').value = full_name;
    document.getElementById('edit_email').value = email;
    document.getElementById('editModal').classList.remove('hidden');
}
function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

document.getElementById('facultySearch').addEventListener('keyup', function () {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#facultyTable tr');

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
    });
});
</script>
