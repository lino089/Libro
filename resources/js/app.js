const profileBtn = document.getElementById("profile-btn");
const profileMenu = document.getElementById("profile-menu");
const container = document.getElementById("profile-dropdown-container");

if (profileBtn && profileMenu && container) {
    function toggleMenu() {
        const isHidden = profileMenu.classList.contains("hidden");

        profileMenu.classList.toggle("hidden");
        profileBtn.setAttribute("aria-expanded", isHidden);
    }

    profileBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        toggleMenu();
    });

    document.addEventListener("click", (e) => {
        if (
            !container.contains(e.target) &&
            !profileMenu.classList.contains("hidden")
        ) {
            toggleMenu();
        }
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && !profileMenu.classList.contains("hidden")) {
            toggleMenu();
        }
    });
}

