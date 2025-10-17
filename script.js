document.addEventListener("DOMContentLoaded", function () {
    const wishlistLinks = document.querySelectorAll(".wishlist-link");
    wishlistLinks.forEach(link => {
        link.addEventListener("click", () => {
            alert("Book added to your wishlist!");
        });
    });
});
