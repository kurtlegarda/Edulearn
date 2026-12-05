<div class="content-section">

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Exam Title</th>
                    <th>Subject</th>
                    <th>Status</th>
                    <th>Students Taken</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($exams)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding:12px;">
                            No exams found for this faculty.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($exams as $e): ?>
                        <tr>
                            <td><?= htmlspecialchars($e['exam_title']); ?></td>
                            <td><?= htmlspecialchars($e['subject_name']); ?></td>
                            <td><?= htmlspecialchars(ucfirst($e['status'])); ?></td>
                            <td><?= (int)$e['students_taken']; ?></td>
                            <td>
                                <?php if ((int)$e['students_taken'] > 0): ?>
                                    <a href="faculty_results_students.php?exam_id=<?= (int)$e['exam_id']; ?>"
                                       class="btn-secondary">
                                        View Students
                                    </a>
                                <?php else: ?>
                                    <span class="muted">No attempts</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
