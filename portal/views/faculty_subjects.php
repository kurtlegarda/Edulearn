<div class="content-section">

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Subject Name</th>
                    <th>Exams</th>
                    <th style="text-align:center;">Action</th>
                </tr>
            </thead>
            <tbody>

            <?php if (empty($subjects)): ?>
                <tr>
                    <td colspan="4" style="text-align:center; padding:12px;">
                        No subjects assigned to you yet.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($subjects as $s): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($s['subject_code']); ?></td>
                        <td><?php echo htmlspecialchars($s['subject_name']); ?></td>
                        <td>
                            <?php echo (int)$s['exam_count'] . ' exam' . ((int)$s['exam_count'] === 1 ? '' : 's'); ?>
                        </td>
                        <td style="text-align:center;">
                            <a class="btn-primary;"
                               href="faculty_exams.php?subject_id=<?php echo (int)$s['subject_id']; ?>">
                                Manage Exams
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>
