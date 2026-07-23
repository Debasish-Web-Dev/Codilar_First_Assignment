// Select Element

const menMenu = document.getElementById("menMenu");
console.log(menMenu);

const megaMenu = document.getElementById("megaMenu");

let loaded = false;

//Show Menu

menMenu.addEventListener("mouseenter", () => {

    megaMenu.style.display = "grid";

    if (loaded) {

        return;

    }

    loadMenu();

});

//Hide Menu

document.addEventListener("mousemove", (e) => {

    if (

        !megaMenu.contains(e.target)

        &&

        !menMenu.contains(e.target)

    ) {

        megaMenu.style.display = "none";

    }

});

//Fetch API

function loadMenu() {

    fetch("https://dummyjson.com/products/categories")

        .then(response => response.json())

        .then(data => {

            createColumns(data);

            loaded = true;

        });

}


// Convert API Data into Columns


function createColumns(categories) {

    megaMenu.innerHTML = "";

    const menu = {

        "Topwear": [],

        "Accessories": [],

        "Beauty": [],

        "Electronics": []

    };

    categories.forEach(category => {

        const name = category.slug || category.name || category;

        if (

            name.includes("shirt")

            ||

            name.includes("tops")

            ||

            name.includes("mens")

        ) {

            menu.Topwear.push(name);

        }

        else if (

            name.includes("shoe")

            ||

            name.includes("watch")

            ||

            name.includes("bag")

        ) {

            menu.Accessories.push(name);

        }

        else if (

            name.includes("beauty")

            ||

            name.includes("skin")

        ) {

            menu.Beauty.push(name);

        }

        else {

            menu.Electronics.push(name);

        }

    });

    Object.keys(menu).forEach(title => {

        let html = `

<div class="column">

<h3>${title}</h3>

`;

        menu[title].forEach(item => {

            html += `

<p>${item}</p>

`;

        });

        html += `

</div>

`;

        megaMenu.innerHTML += html;

    });

}