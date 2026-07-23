// carousel part of the header page

const announcements = document.querySelectorAll(".announcement");

let current = 0;

function showAnnouncement(index) {

    announcements.forEach(item => {

        item.classList.remove("active");

        item.style.left = "100%";

    });

    announcements[index].classList.add("active");

    announcements[index].style.left = "0";

}

document.getElementById("nextAnnouncement").onclick = () => {

    current++;

    if (current >= announcements.length) {

        current = 0;

    }

    showAnnouncement(current);

}

document.getElementById("prevAnnouncement").onclick = () => {

    current--;

    if (current < 0) {

        current = announcements.length - 1;

    }

    showAnnouncement(current);

}

setInterval(() => {

    current++;

    if (current >= announcements.length) {

        current = 0;

    }

    showAnnouncement(current);

}, 4000);



// droupdown menu in sign in button

const userBtn = document.getElementById("userBtn");
const dropdownMenu = document.getElementById("dropdownMenu");

if (userBtn && dropdownMenu) {

    userBtn.addEventListener("click", function (e) {

        e.stopPropagation();

        dropdownMenu.classList.toggle("show");

    });

    document.addEventListener("click", function () {

        dropdownMenu.classList.remove("show");

    });

}
