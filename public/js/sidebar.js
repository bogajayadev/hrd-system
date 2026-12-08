
function toggleDropdown(menuId) {
    const menu = document.getElementById(menuId);
    const icon = document.getElementById(`${menuId}-icon`);

    if (!menu || !icon) {
        console.error(`Element tidak ditemukan: ${menuId}`);
        return;
    }

    menu.classList.toggle("hidden");
    icon.classList.toggle("rotate-180");
}

// Buka/tutup sidebar di layar kecil (mobile)
function toggleSidebar() {
    document.getElementById("sidebar")?.classList.toggle("-translate-x-full");
    document.getElementById("sidebar-overlay")?.classList.toggle("hidden");
}
