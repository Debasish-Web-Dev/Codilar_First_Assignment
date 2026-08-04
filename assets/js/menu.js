// Select Element
const navItems = document.querySelectorAll(".nav_links ul li");
const megaMenu = document.getElementById("megaMenu");
// let loaded = false;
let allCategories = [];
loadCategories();
async function loadCategories() {
    try {
        const response = await fetch("api/categories.php");
        const result = await response.json();
        if (result.status === "success") {
            allCategories = result.data;
        }
    }
    catch (error) {
        console.log(error);
    }
}
// Hover Event

navItems.forEach(item => {
    item.addEventListener("mouseenter", () => {
        const menuType = item.dataset.menu;
        showMegaMenu(menuType);
    });
});

// Show Mega Menu

// function showMegaMenu(menuType) {
async function showMegaMenu(menuType) {
    const category = allCategories.find(item => item.slug === menuType);
    if (!category) {
        megaMenu.style.display = "none";
        return;
    }
    let html = "";
    category.subcategories.forEach(subcategory => {
        html += `
            <li>
                <a href="plp.php?subcategory=${subcategory.slug}">
                    ${subcategory.name}
                </a>
            </li>
        `;
    });
    megaMenu.innerHTML = `
        <div class="mega_left">
            <h3>
                ${category.name}
            </h3>
            <ul>
                ${html}
            </ul>
        </div>
        <div class="mega_right">
            <img src="${category.image}" alt="${category.name}">
        </div>
    `;
    megaMenu.style.display = "grid";
}

// Format Catagory
function formatCategory(category) {
    return category
        .replace(/-/g, " ")
        .replace(/\b\w/g, char => char.toUpperCase());
}

// Hide Mega Menu
document.addEventListener("mousemove", (e) => {
    // document.addEventListener("click", (e)=>{
    //     megaMenu.style.display = "none";
    // })

    if (!e.target.closest(".nav_links") && !e.target.closest(".nav_container") && !e.target.closest("#megaMenu")) {
        megaMenu.style.display = "none";
    }
});


