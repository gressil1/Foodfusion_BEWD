const menubtn = document.querySelector('.humburger')
const menuicon = document.querySelector('.humburger i')
const dropmenu = document.querySelector('.navbar_nav')

menubtn.onclick = function(){
    dropmenu.classList.toggle('open')
    const isOpen = dropmenu.classList.contains('open')

    menuicon.classList = isOpen
    ?'fa-solid fa-xmark'
    :'fa-solid fa-bars'
}

let lastScrollTop = 0;
const navbar = document.getElementById("navbar");

window.addEventListener("scroll", function () {
    const currentScroll = window.pageYOffset || document.documentElement.scrollTop;

    if (currentScroll > lastScrollTop) {
        // Scrolling down
        navbar.style.top = "-100px"; // Hide navbar
    } else {
        // Scrolling up
        navbar.style.top = "0"; // Show navbar
    }
    lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;

    // Close the dropdown on scroll
    profileList.classList.remove('open');
});

// Dropdown functionality
const profileImg = document.querySelector('.profile img');
const profileList = document.querySelector('.profile_list');

// Toggle dropdown on image click
profileImg.onclick = function (event) {
    event.stopPropagation(); // Prevent bubbling
    profileList.classList.toggle('open');
};

// Close dropdown on outside click
document.addEventListener('click', function (event) {
    if (!profileImg.contains(event.target) && !profileList.contains(event.target)) {
        profileList.classList.remove('open');
    }
});


document.querySelectorAll(".toggle-comment").forEach((btn) => {
        btn.addEventListener("click", () => {
            const commentBox = btn.nextElementSibling;
            commentBox.style.display = commentBox.style.display === "none" ? "block" : "none";
        });
    });

    document.querySelectorAll(".comment-box").forEach(box => {
        const stars = box.querySelectorAll(".star");
        const ratingInput = box.querySelector(".rating-value");

        stars.forEach(star => {
            star.addEventListener("click", () => {
                const value = parseInt(star.dataset.value);
                ratingInput.value = value;
                stars.forEach(s => {
                    s.innerHTML = (parseInt(s.dataset.value) <= value) ? "★" : "☆";
                });
            });
        });
    });

    document.querySelectorAll(".show-more-btn").forEach(btn => {
        btn.addEventListener("click", () => {
            const more = btn.previousElementSibling;
            if (more.style.display === "none" || more.style.display === "") {
                more.style.display = "block";
                btn.textContent = "Hide Comments";
            } else {
                more.style.display = "none";
                btn.textContent = "Show More Comments";
            }
        });
    });




window.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        const overlay = document.getElementById('joinPopup');
        if (overlay) {
            overlay.classList.add('show');
        }
    }, 3000); // show after 3 seconds
});

function closeJoinPopup() {
    const overlay = document.getElementById('joinPopup');
    if (!overlay) return;

    // Start fade out
    overlay.classList.remove('show');

    // Optionally, hide the overlay after the transition (400ms)
    setTimeout(() => {
        overlay.style.display = 'none';
    }, 400);
}



document.querySelectorAll('.view-card-btn').forEach(button => {
    button.addEventListener('click', function (e) {
    e.preventDefault();
    
    const name = this.dataset.name;
    const photo = this.dataset.photo;
    const desc = this.dataset.desc;
    const method = this.dataset.method;

    document.getElementById('cardModalTitle').textContent = name;
    document.getElementById('cardPhoto').src = photo;
    document.getElementById('cardDescription').textContent = desc;

    // Format quick method as a clean list
    const methodList = method.split('/').filter(step => step.trim() !== '');
    document.getElementById('cardMethod').innerHTML = methodList.map(step => `
        <li class="list-group-item bg-light mb-1 rounded border-0">${step.trim()}</li>
    `).join('');

    const modal = new bootstrap.Modal(document.getElementById('culinaryCardModal'));
    modal.show();
    });
});