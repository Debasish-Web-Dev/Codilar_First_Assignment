// Header Announcement Carousel

// ===============================
// Header Announcement Slider
// ===============================
const announcements = document.querySelectorAll(".announcement");
let current = 0;
function showAnnouncement(nextIndex, direction = "next") {
    if (nextIndex === current) return;
    const currentItem = announcements[current];
    const nextItem = announcements[nextIndex];
    // Next announcement starts from right or left
    nextItem.style.transition = "none";
    nextItem.style.left = direction === "next" ? "100%" : "-100%";
    nextItem.classList.add("active");
    // Force browser repaint
    nextItem.offsetHeight;
    currentItem.style.transition = "left .5s ease";
    nextItem.style.transition = "left .5s ease";
    // Current leaves
    currentItem.style.left = direction === "next" ? "-100%" : "100%";
    // New enters
    nextItem.style.left = "0";
    setTimeout(() => {
        currentItem.classList.remove("active");
        current = nextIndex;
    }, 500);
}
// Next
document.getElementById("nextAnnouncement").onclick = () => {
    let next = current + 1;
    if (next >= announcements.length) {
        next = 0;
    }
    showAnnouncement(next, "next");
};
// Previous
document.getElementById("prevAnnouncement").onclick = () => {
    let prev = current - 1;
    if (prev < 0) {
        prev = announcements.length - 1;
    }
    showAnnouncement(prev, "prev");
};
// Auto Slide
setInterval(() => {
    let next = current + 1;
    if (next >= announcements.length) {
        next = 0;
    }
    showAnnouncement(next, "next");
}, 4000);

// droupdown menu in sign in button
const userBtn = document.getElementById("userBtn");
const dropdownMenu = document.getElementById("dropdownMenu");
if (userBtn && dropdownMenu) {
    userBtn.addEventListener("click", function (e) {
        e.stopPropagation(); //  stops the event from traveling up the DOM tree to parent elements
        dropdownMenu.classList.toggle("show");
    });
    document.addEventListener("click", function () {
        dropdownMenu.classList.remove("show");
    });
}
