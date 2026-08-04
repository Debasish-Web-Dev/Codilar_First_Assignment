const params = new URLSearchParams(window.location.search);
const productId = params.get("id");
const mainImage =
    document.getElementById("mainImage");
const thumbnailContainer =
    document.getElementById("thumbnailContainer");
const productInfo =
    document.getElementById("productInfo");
loadProduct();
async function loadProduct() {
    const response = await fetch(
        `api/product.php?id=${productId}`
    );
    const result = await response.json();
    if (result.status === "success") {
        displayProduct(result.data);
    }
}
function displayProduct(product) {
    mainImage.src =
        `uploads/products/${product.thumbnail}`;
    let thumbnails = "";
    product.images.forEach((image, index) => {
        thumbnails += `
            <img
                src="uploads/products/${image}"
                class="thumb ${index === 0 ? "active" : ""}"
                onclick="changeImage(this,'${image}')">
        `;
    });
    thumbnailContainer.innerHTML =
        thumbnails;
    productInfo.innerHTML = `
        <div class="product_header">
            <h1 class="product_title">
                ${product.title}
            </h1>
            <div class="rating">
                ★★★★★
                <span>
                    5.0 (1)
                </span>
            </div>
        </div>
        <div class="price_section">
            <span class="old_price">
                ₹9,479.00
            </span>
            <span class="new_price">
                ₹${product.price}
            </span>
            <span class="discount">
                60% OFF
            </span>
        </div>
        <p class="tax">
            Incl. of all taxes
        </p>
        <p class="final_sale">
            <strong>
                Final Sale :
            </strong>
            No return, Only exchange.
        </p>
        <div class="offer_section">
            <h3>
                BEST OFFER
            </h3>
            <div class="offer_card">
                <div>
                    <h4>
                        SAVE10
                    </h4>
                    <p>
                        Extra 10% OFF
                    </p>
                    <small>
                        On orders above ₹2999
                    </small>
                </div>
                <span>
                    ➜
                </span>
            </div>
            <div class="offer_card">
                <div>
                    <h4>
                        RedTab Rewards
                    </h4>
                    <p>
                        Earn 250 Reward Points
                    </p>
                </div>
                <span>
                    ➜
                </span>
            </div>
            <div class="view_coupon">
                View All Coupons
                <span>
                    ➜
                </span>
            </div>
        </div>

        <div class="color_section">
            <h3>
                Color
            </h3>
            <p class="selected_color">
                Blue
            </p>
            <div class="color_list">
                <div
                    class="color active"
                    style="background:#2c5aa0;"
                    data-color="Blue">
                </div>
                <div
                    class="color"
                    style="background:#000;"
                    data-color="Black">
                </div>
                <div
                    class="color"
                    style="background:#8a8a8a;"
                    data-color="Grey">
                </div>
            </div>
        </div>
        <div class="size_section">
            <div class="size_header">
                <h3>
                    Select Size
                </h3>
                <a href="#">
                    Find My Size
                </a>
            </div>
            <div class="size_list">
                <button class="size active">
                    28
                </button>
                <button class="size">
                    30
                </button>
                <button class="size">
                    32
                </button>
                <button class="size">
                    34
                </button>
                <button class="size">
                    36
                </button>
                <button class="size">
                    38
                </button>
                <button class="size">
                    40
                </button>
            </div>
        </div>
        <div class="delivery_section">
            <h3>
                Check Delivery
            </h3>
            <div class="pincode_box">
                <input
                    type="text"
                    placeholder="Enter Pincode">
                <button>
                    CHECK
                </button>
            </div>
            <p class="delivery_text">
                Enter your pincode to check delivery availability.
            </p>
        </div>
        <div class="action_buttons">
            <button class="buy_now">
                BUY NOW
            </button>
            <button class="add_cart">
                ADD TO BAG
            </button>
            <button class="wishlist">
                ♡ Add To Wishlist
            </button>
        </div>
    `;
}
function changeImage(element, image) {
    mainImage.src =
        `uploads/products/${image}`;
    document
        .querySelectorAll(".thumb")
        .forEach(img => {
            img.classList.remove("active");
        });
    element.classList.add("active");
}
document.addEventListener("click", function (e) {
    if (e.target.classList.contains("color")) {
        document
            .querySelectorAll(".color")
            .forEach(item => {
                item.classList.remove("active");
            });
        e.target.classList.add("active");
        document.querySelector(".selected_color").innerText =
            e.target.dataset.color;
    }
    if (e.target.classList.contains("size")) {
        document
            .querySelectorAll(".size")
            .forEach(item => {
                item.classList.remove("active");
            });
        e.target.classList.add("active");
    }
});