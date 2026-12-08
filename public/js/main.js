
// =========================================
// 1. GLOBAL INITIALIZATION
// =========================================

document.addEventListener("DOMContentLoaded", function () {

    console.log("HRD System initialized");

    initializeTooltips();

});


// =========================================
// 2. TOOLTIP INITIALIZATION
// =========================================

function initializeTooltips() {

    const elements = document.querySelectorAll("[data-tooltip]");

    elements.forEach(element => {

        element.setAttribute(
            "title",
            element.dataset.tooltip
        );

    });

}


// =========================================
// 3. MODAL FUNCTIONS
// =========================================

function openModal(modalId) {

    const modal = document.getElementById(modalId);

    if (!modal) return;

    modal.classList.remove("hidden");

}


function closeModal(modalId) {

    const modal = document.getElementById(modalId);

    if (!modal) return;

    modal.classList.add("hidden");

}


// =========================================
// 4. TOAST NOTIFICATION
// =========================================

function showToast(message, type = "success") {

    const toast = document.getElementById("toast");

    if (!toast) return;

    toast.textContent = message;

    toast.classList.remove("hidden");

    toast.dataset.type = type;

    // Warna sesuai tipe, lalu sembunyikan otomatis setelah 3 detik
    toast.classList.toggle("bg-green-600", type === "success");
    toast.classList.toggle("bg-red-600", type === "error");

    setTimeout(() => toast.classList.add("hidden"), 3000);

}


// =========================================
// 5. CONFIRMATION DIALOG
// =========================================

function confirmAction(message) {

    return window.confirm(message);

}
