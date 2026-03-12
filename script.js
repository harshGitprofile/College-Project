const bar = document.getElementById("bar");
const nav = document.getElementById("navbar");
const close = document.getElementById("close");

if(bar)
{
    bar.addEventListener("click", ()  => {
        nav.classList.add('active');
    })
}

if(close)
{
    close.addEventListener("click", ()  => {
        nav.classList.remove('active');
    })
}
function setupImageSwap() {
    var singleProContainers = document.querySelectorAll(".single-pro-image");

    singleProContainers.forEach(function(container) {
        var mainImg = container.querySelector(".MainImg");
        var smallImgs = container.querySelectorAll(".small-img");

        if (mainImg && smallImgs.length > 0) {
            let currentIndex = 0;
           
            smallImgs.forEach(function(img, index) {
                img.onclick = function() {
                    mainImg.src = this.src;
                    currentIndex = index; 
                };
            });

            setInterval(function() {
                currentIndex = (currentIndex + 1) % smallImgs.length;
                mainImg.src = smallImgs[currentIndex].src;
            }, 3000);
        }
    });
}

// Call it after page loads
window.onload = setupImageSwap;

// for continue reading



document.addEventListener("DOMContentLoaded", function() {
    const readMoreLinks = document.querySelectorAll(".read-more");
    const showLessLinks = document.querySelectorAll(".show-less");

    readMoreLinks.forEach(link => {
        link.addEventListener("click", function(event) {
            event.preventDefault();
            const extraContent = this.nextElementSibling;
            extraContent.classList.remove("invisible");
            extraContent.classList.add("visible");
            this.style.display = "none"; // hide Continue Reading
        });
    });

    showLessLinks.forEach(link => {
        link.addEventListener("click", function(event) {
            event.preventDefault();
            const extraContent = this.parentElement;
            const readMoreLink = extraContent.previousElementSibling;
            extraContent.classList.remove("visible");
            extraContent.classList.add("invisible");
            readMoreLink.style.display = "inline"; // show Continue Reading again
        });
    });
});



    