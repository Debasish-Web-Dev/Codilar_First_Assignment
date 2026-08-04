
const searchInput = document.getElementById("searchInput");

// Filter & Sort Elements

const openFilter = document.getElementById("openFilter");
const closeFilter = document.getElementById("closeFilter");
const filterSidebar = document.getElementById("filterSidebar");
const overlay_filter = document.getElementById("overlay_filter");
const openSort = document.getElementById("openSort");
const sortPopup = document.getElementById("sortPopup");
const applyFilter = document.getElementById("applyFilter");
const productGrid = document.getElementById("productGrid");
const params = new URLSearchParams(window.location.search);
const subcategory = params.get("subcategory");

// Filter Object

const filters = {
    search: "",
    sort: "featured",
    price: "",
    brand: "",
    discount: ""
};
loadProducts();
searchInput.addEventListener("keyup", () => {
    filters.search = searchInput.value;
    loadProducts();
});

// Open Filter

openFilter.addEventListener("click", () => {
    filterSidebar.classList.add("active");
    overlay_filter.style.display = "block";
});


// Close Filter

closeFilter.addEventListener("click", closeSidebar);
overlay_filter.addEventListener("click", closeSidebar);
function closeSidebar() {
    filterSidebar.classList.remove("active");
    overlay_filter.style.display = "none";
}

// Sort Popup

// openSort.addEventListener("click", () => {
//     sortPopup.classList.toggle("active");
//     overlay_filter.style.display = "block";
// });
openSort.addEventListener("click", (e) => {
    e.stopPropagation();
    sortPopup.classList.toggle("active");
});
document.addEventListener("click", (e) => {
    if (
        !sortPopup.contains(e.target)
        &&
        !openSort.contains(e.target)
    ) {
        sortPopup.classList.remove("active");
    }
});
overlay_filter.addEventListener("click", () => {
    sortPopup.classList.remove("active");
});
document.querySelectorAll("input[name='sort']")
    .forEach(item => {
        item.addEventListener("change", function () {
            filters.sort = this.value;
            sortPopup.classList.remove("active");
            overlay_filter.style.display = "none";
            loadProducts();
        });
    });


// Filter Accordion

const filterHeadings = document.querySelectorAll(".filter_heading");
filterHeadings.forEach(button => {
    button.addEventListener("click", () => {
        button.classList.toggle("active");
        button.nextElementSibling.classList.toggle("active");
    });
});

async function loadProducts() {
    try {
        const search = searchInput.value;
        // const response = await fetch(
        //     `api/products.php?
        //     subcategory=${subcategory}
        //     &search=${encodeURIComponent(filters.search)}
        //     &sort=${filters.sort}
        //     &brand=${filters.brand}
        //     &price=${filters.price}
        //     &discount=${filters.discount}
        // `);
        const response = await fetch(
            `api/products.php?subcategory=${subcategory}&search=${encodeURIComponent(filters.search)}`
        );
        const result = await response.json();
        if (result.status === "success") {
            displayProducts(result.data);
        }
    }
    catch (error) {
        console.log(error);
    }
}


// applyFilter.addEventListener("click", () => {
//     // Price
//     const price = document.querySelector(
//         "input[name='price']:checked"
//     );
//     filters.price = price ? price.value : "";
//     // Brand
//     const brand = document.querySelector(
//         ".brandFilter:checked"
//     );
//     filters.brand = brand ? brand.value : "";
//     // Discount
//     const discount = document.querySelector(
//         "input[name='discount']:checked"
//     );
//     filters.discount = discount ? discount.value : "";
//     loadProducts();
//     closeSidebar();
// });

function displayProducts(products) {
    document.getElementById("productCount").innerHTML =
        `Showing ${products.length} Products`;
    let html = "";
    products.forEach(product => {
        html += `
            <a href="pdp.php?id=${product.id}" class="product_link">
                <div class="product_card">
                    <div class="product_image">
                        <img src="uploads/products/${product.thumbnail}">
                        <button class="wishlist">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                    </div>
                    <div class="product_info">
                        <div class="color_circle"></div>
                        <p class="sold">
                            <span>1187</span> Units Sold
                        </p>
                        <h3>
                            Men's 511 Blue Slim Fit Mid Rise Jeans
                            ${product.title}
                        </h3>
                        <div class="price">
                            <span class="new_price">₹${product.price}</span>
                            <span class="old_price">₹9,479</span>
                            <span class="discount">60% OFF</span>
                        </div>
                    </div>
                </div>
            </a>
        `;
    });
    productGrid.innerHTML = html;
}