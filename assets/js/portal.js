// Sidebar collapse
const sidebar = document.getElementById("portalSidebar");
const sidebarToggle = document.getElementById("sidebarToggle");
const sidebarToggleIcon = document.getElementById("sidebarToggleIcon");

if (sidebar && sidebarToggle && sidebarToggleIcon) {
    sidebarToggle.addEventListener("click", () => {
        sidebar.classList.toggle("collapsed");
        sidebarToggleIcon.textContent = sidebar.classList.contains("collapsed") ? "»" : "«";
    });
}

// User dropdown
const userMenu = document.getElementById("userMenu");
const userDropdown = document.getElementById("userDropdown");

if (userMenu && userDropdown) {
    userMenu.addEventListener("click", (e) => {
        e.stopPropagation();
        userDropdown.classList.toggle("open");
    });

    document.addEventListener("click", () => {
        userDropdown.classList.remove("open");
    });
}

// Header time (HH:MM AM/PM)
function updateHeaderTime() {
    const el = document.getElementById("headerTime");
    if (!el) return;
    const now = new Date();
    const timeString = now.toLocaleTimeString("en-US", {
        hour: "2-digit",
        minute: "2-digit",
        hour12: true
    });
    el.textContent = timeString;
}

updateHeaderTime();
setInterval(updateHeaderTime, 60 * 1000);

// Modal Logic
document.addEventListener("DOMContentLoaded", () => {
    const openBtn = document.querySelector(".btn.btn-primary");
    const modal = document.getElementById("addFacultyModal");
    const overlay = document.getElementById("modalOverlay");
    const closeBtn = document.getElementById("closeModalBtn");
    const cancelBtn = document.getElementById("cancelModalBtn");

    if (openBtn) {
        openBtn.addEventListener("click", () => {
            modal.classList.remove("hidden");
            overlay.classList.remove("hidden");
        });
    }

    function closeModal() {
        modal.classList.add("hidden");
        overlay.classList.add("hidden");
    }

    if (overlay) overlay.addEventListener("click", closeModal);
    if (closeBtn) closeBtn.addEventListener("click", closeModal);
    if (cancelBtn) cancelBtn.addEventListener("click", closeModal);
});

// Edit Modal Logic
document.addEventListener("DOMContentLoaded", () => {
    const editBtns = document.querySelectorAll(".edit-btn");
    const editModal = document.getElementById("editFacultyModal");
    const overlay = document.getElementById("modalOverlay");

    const editCloseBtn = document.getElementById("editCloseBtn");
    const editCancelBtn = document.getElementById("editCancelBtn");

    // When clicking EDIT button
    editBtns.forEach(btn => {
        btn.addEventListener("click", () => {
            editModal.classList.remove("hidden");
            overlay.classList.remove("hidden");
        });
    });

    function closeEditModal() {
        editModal.classList.add("hidden");
        overlay.classList.add("hidden");
    }

    editCloseBtn.addEventListener("click", closeEditModal);
    editCancelBtn.addEventListener("click", closeEditModal);

    // Allow overlay click to close only if Add faculty modal is closed
    overlay.addEventListener("click", () => {
        // If add modal is closed but edit modal is open → close edit
        if (!editModal.classList.contains("hidden")) {
            closeEditModal();
        }
    });
});

// Delete Modal Logic
document.addEventListener("DOMContentLoaded", () => {
    const deleteBtns = document.querySelectorAll(".delete-btn");
    const deleteModal = document.getElementById("deleteFacultyModal");
    const overlay = document.getElementById("modalOverlay");

    const deleteCloseBtn = document.getElementById("deleteCloseBtn");
    const deleteCancelBtn = document.getElementById("deleteCancelBtn");

    // Clicking DELETE button
    deleteBtns.forEach(btn => {
        btn.addEventListener("click", () => {
            deleteModal.classList.remove("hidden");
            overlay.classList.remove("hidden");
        });
    });

    function closeDeleteModal() {
        deleteModal.classList.add("hidden");
        overlay.classList.add("hidden");
    }

    deleteCloseBtn.addEventListener("click", closeDeleteModal);
    deleteCancelBtn.addEventListener("click", closeDeleteModal);

    // Overlay closes delete modal if it's open
    overlay.addEventListener("click", () => {
        if (!deleteModal.classList.contains("hidden")) {
            closeDeleteModal();
        }
    });
});

