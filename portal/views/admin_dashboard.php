<div class="content-section">

    <div class="cards-grid">

        <div class="card">
            <h2 class="card-label">Total Students</h2>
            <div class="card-value"><?= $totalStudents ?></div>
            <p class="card-label">Registered in the system</p>
        </div>

        <div class="card">
            <h2 class="card-label">Total Faculty</h2>
            <div class="card-value"><?= $totalFaculty ?></div>
            <p class="card-label">Active faculty members</p>
        </div>

        <div class="card">
            <h2 class="card-label">Active Exams</h2>
            <div class="card-value"><?= $activeExams ?></div>
            <p class="card-label">Currently open or ongoing</p>
        </div>

        <div class="card">
            <h2 class="card-label">Subjects With No Faculty</h2>
            <div class="card-value"><?= $subjectsNoFaculty ?></div>
            <p class="card-label">Unassigned to instructors</p>
        </div>

        <div class="card">
            <h2 class="card-label">Subjects With No Students</h2>
            <div class="card-value"><?= $subjectsNoStudents ?></div>
            <p class="card-label">No enrolled students</p>
        </div>

    </div>

</div>
