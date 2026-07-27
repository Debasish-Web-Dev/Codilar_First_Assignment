// Select Element

const navItems = document.querySelectorAll(".nav_links ul li");

const megaMenu = document.getElementById("megaMenu");

// let loaded = false;
let allCategories = [];


// 


async function loadCategories() {

    try {

        const response = await fetch(
            "https://dummyjson.com/products/category-list"
        );

        allCategories = await response.json();

        console.log(allCategories);

        console.log(getCategories("men"));

        console.log(getCategories("women"));
    } catch (error) {

        console.log(error);


    }

}

loadCategories();


function getCategories(menuType) {

    switch (menuType) {

        case "men":

            return allCategories.filter(category =>
                category.startsWith("mens-")
            );

        case "women":

            return allCategories.filter(category =>
                category.startsWith("womens-")
            );

        case "kids":

            return [
                "tops"
            ];

        default:

            return [];

    }

}

// Create a Featured Product Function

async function getFeaturedProduct(menuType) {

    let category = "";

    if (menuType === "men") {

        category = "mens-shirts";

    } else if (menuType === "women") {

        category = "womens-dresses";

    } else {

        category = "tops";

    }

    const response = await fetch(

        `https://dummyjson.com/products/category/${category}`

    );

    const data = await response.json();

    return data.products[0];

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

    const categories = getCategories(menuType);

    const featuredProduct = await getFeaturedProduct(menuType);

    let html = "";

    categories.forEach(category => {

        html += `
            <li>
                <a href="plp.php?category=${category}">
                    ${formatCategory(category)}
                </a>
            </li>
        `;

    });

    megaMenu.innerHTML = `

        <div class="mega_left">

            <h3>Shop By Category</h3>

            <ul>

                ${html}

            </ul>

        </div>

        <div class="mega_right">

    <img src="${featuredProduct.thumbnail}">

    <h3>${featuredProduct.title}</h3>

    <p>

        £${featuredProduct.price}

    </p>

    <span>

        ${featuredProduct.discountPercentage}% OFF

    </span>

    <br><br>

    <a href="product.php?id=${featuredProduct.id}">

        Shop Now →

    </a>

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


// function getCategories(menuType) {

//     switch (menuType) {

//         case "men":

//             return allCategories.filter(category =>
//                 category.slug.startsWith("mens-")
//             );

//         case "women":

//             return allCategories.filter(category =>
//                 category.slug.startsWith("womens-")
//             );

//         case "kids":

//             return [
//                 {
//                     slug: "tops",
//                     name: "Kids Tops"
//                 }
//             ];

//         default:

//             return [];

//     }

// }




// Add hover event to every navbar item

// navItems.forEach(item => {

//     item.addEventListener("mouseenter", () => {

//         megaMenu.style.display = "grid";

//         if (!loaded) {

//             loadMenu();

//         }

//     });

// });

//Hide Menu

// document.addEventListener("mousemove", (e) => {

//     if (!megaMenu.contains(e.target) && !e.target.closest(".nav_links")) {
//         megaMenu.style.display = "none";
//     }

// });

//Fetch API

// function loadMenu() {

//     fetch("https://dummyjson.com/products/categories")

//         .then(response => response.json())

//         .then(data => {

//             createColumns(data);

//             loaded = true;

//         });

// }


// Convert API Data into Columns


// function createColumns(categories) {
//     megaMenu.innerHTML = "";
//     const menu = {
//         "Topwear": [],
//         "Accessories": [],
//         "Beauty": [],
//         "Electronics": []
//     };

//     categories.forEach(category => {

//         const name = category.slug || category.name || category;

//         if (name.includes("shirt") || name.includes("tops") || name.includes("mens")) {
//             menu.Topwear.push(name);
//         }
//         else if (name.includes("shoe") || name.includes("watch") || name.includes("bag")) {
//             menu.Accessories.push(name);
//         }
//         else if (name.includes("beauty") || name.includes("skin")) {
//             menu.Beauty.push(name);
//         }
//         else {
//             menu.Electronics.push(name);
//         }

//     });

//     Object.keys(menu).forEach(title => {
//         let html = `<div class="column"><h3>${title}</h3>`;
//         menu[title].forEach(item => {
//             html += `<p>${item}</p>`;});
//             html += `</div>`;
//         megaMenu.innerHTML += html;
//     });
// }