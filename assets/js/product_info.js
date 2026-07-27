const productDetails = document.getElementById("productDetails");

const params = new URLSearchParams(window.location.search);

const id = params.get("id");

loadProduct();

async function loadProduct() {

    const response = await fetch(

        `https://dummyjson.com/products/${id}`

    );

    const product = await response.json();

    productDetails.innerHTML = `

<div class="left">

    <img src="${product.thumbnail}" alt="${product.title}">

</div>

<div class="right">

    <h1>${product.title}</h1>

    <h2>£${product.price}</h2>

    <p>${product.description}</p>

    <button>Add To Cart</button>

</div>

`;

}