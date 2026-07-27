const productGrid = document.getElementById("productGrid");

const params = new URLSearchParams(window.location.search);

const category = params.get("category");

console.log(category);

loadProducts();

async function loadProducts() {

    const response = await fetch(

        `https://dummyjson.com/products/category/${category}`

    );

    const data = await response.json();

    displayProducts(data.products);

}


function displayProducts(products) {

    let html = "";

    products.forEach(product => {

        html += `

            <a href="product_info.php?id=${product.id}" class="product_link">

                <div class="product_card">

                    <img src="${product.thumbnail}" alt="${product.title}">

                    <h3>${product.title}</h3>

                    <p class="brand">${product.brand}</p>

                    <p class="price">£${product.price}</p>

                    <button>View Product</button>

                </div>

            </a>

        `;

    });

    productGrid.innerHTML = html;

}

// async function loadProducts() {

//     const response = await fetch(

//         `https://dummyjson.com/products/category/${category}`

//     );

//     const data = await response.json();

//     console.log(data);
//     console.log(data.products);

// }
