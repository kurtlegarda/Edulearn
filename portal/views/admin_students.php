<div class="content-section">

    <?php if (isset($_GET['added'])): ?>
        <div class="alert-success">Student added successfully.</div>
    <?php elseif (isset($_GET['updated'])): ?>
        <div class="alert-success">Student updated successfully.</div>
    <?php elseif (isset($_GET['deleted'])): ?>
        <div class="alert-success">Student deleted successfully.</div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header-row">
            <div>
                <h2>Manage Students</h2>
            </div>
            <button class="btn-primary" id="openAddModalBtn">Add Student</button>
        </div>

        <div class="card-body">

            <div class="table-tools">
                <input type="text" id="studentSearch" placeholder="Search student..." class="search-input">
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="studentTable">
                <?php if (!empty($students)): ?>
                    <?php foreach ($students as $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['full_name']); ?></td>
                            <td><?= htmlspecialchars($s['email']); ?></td>

                            <td>
                                <button
                                    class="action-edit"
                                    data-id="<?= $s['user_id']; ?>"
                                    data-name="<?= htmlspecialchars($s['full_name'], ENT_QUOTES); ?>"
                                    data-email="<?= htmlspecialchars($s['email'], ENT_QUOTES); ?>"
                                >
                                    Edit
                                </button>

                                <a href="admin_students.php?delete=<?= $s['user_id']; ?>"
                                   class="action-delete"
                                   onclick="return confirm('Delete this student?');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center; padding:12px;">
                            No students yet.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>

<div id="modalOverlay" class="modal-overlay hidden"></div>

<div id="addStudentModal" class="modal hidden">
    <form method="POST" action="admin_students.php">
        <div class="modal-header">
            <h2>Add Student</h2>
            <button type="button" class="modal-close" id="closeAddModalBtn">×</button>
        </div>

        <div class="modal-body">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-input" name="full_name" required>

            <label class="form-label">Email</label>
            <input type="email" class="form-input" name="email" required>

            <label class="form-label">Password</label>
            <input type="password" class="form-input" name="password" required>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-secondary" id="cancelAddModalBtn">Cancel</button>
            <button type="submit" class="btn-primary" name="add_student">Save Student</button>
        </div>
    </form>
</div>

<div id="editStudentModal" class="modal hidden">
    <form method="POST" action="admin_students.php">
        <div class="modal-header">
            <h2>Edit Student</h2>
            <button type="button" class="modal-close" id="editCloseBtn">×</button>
        </div>

        <div class="modal-body">

            <input type="hidden" name="student_id" id="editStudentId">

            <label class="form-label">Full Name</label>
            <input type="text" class="form-input" name="full_name" id="editName" required>

            <label class="form-label">Email</label>
            <input type="email" class="form-input" name="email" id="editEmail" required>

            <label class="form-label">New Password (optional)</label>
            <input type="password" class="form-input" name="password" placeholder="Leave blank to keep current">

        </div>

        <div class="modal-footer">
            <button type="button" class="btn-secondary" id="editCancelBtn">Cancel</button>
            <button type="submit" class="btn-primary" name="update_student">Update Student</button>
        </div>
    </form>
</div>

<script>
document.getElementById('studentSearch').addEventListener('keyup', function () {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#studentTable tr');

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
    });
});

const overlay = document.getElementById('modalOverlay');
const addModal = document.getElementById('addStudentModal');

document.getElementById('openAddModalBtn').onclick = () => {
    addModal.classList.remove('hidden');
    overlay.classList.remove('hidden');
};

document.getElementById('closeAddModalBtn').onclick =
document.getElementById('cancelAddModalBtn').onclick = () => {
    addModal.classList.add('hidden');
    overlay.classList.add('hidden');
};

const editModal = document.getElementById('editStudentModal');

document.querySelectorAll('.action-edit').forEach(btn => {
    btn.addEventListener('click', function () {
        document.getElementById('editStudentId').value = this.dataset.id;
        document.getElementById('editName').value = this.dataset.name;
        document.getElementById('editEmail').value = this.dataset.email;

        editModal.classList.remove('hidden');
        overlay.classList.remove('hidden');
    });
});

document.getElementById('editCloseBtn').onclick =
document.getElementById('editCancelBtn').onclick = () => {
    editModal.classList.add('hidden');
    overlay.classList.add('hidden');
};
</script>
