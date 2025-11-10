// Wait for the DOM to load
document.addEventListener("DOMContentLoaded", function () {
  /*** ✅ SLIDESHOW FUNCTIONALITY ***/
  let slideIndex = 0;

  function showSlides() {
    let slides = document.querySelectorAll(".mySlides");
    let dots = document.querySelectorAll(".dot");

    if (slides.length === 0) return;

    slides.forEach((slide) => (slide.style.display = "none")); // Hide all slides
    dots.forEach((dot) => dot.classList.remove("active")); // Remove active class

    slideIndex = (slideIndex + 1) % slides.length; // Loop back when reaching the end
    slides[slideIndex].style.display = "block"; // Show current slide
    dots[slideIndex].classList.add("active"); // Activate current dot

    setTimeout(showSlides, 3000); // Change image every 3 seconds
  }

  showSlides(); // Start slideshow on page load

  /*** ✅ REDIRECT TO SIGNUP PAGE AFTER 5 SECONDS (Only Once Per Session) ***/
  if (!sessionStorage.getItem("hasRedirected")) {
    setTimeout(() => {
      sessionStorage.setItem("hasRedirected", "true");
      window.location.href = "login.html";
    }, 5000);
  }

  /*** ✅ CARD SLIDER FUNCTIONALITY ***/
  const cardWrapper = document.getElementById("cardWrapper");
  const leftArrow = document.getElementById("leftArrow");
  const rightArrow = document.getElementById("rightArrow");

  if (cardWrapper) {
    const cards = Array.from(document.querySelectorAll(".card"));
    if (cards.length > 0) {
      const cardWidth = cards[0].clientWidth + 20; // Adjust for margin
      let currentIndex = 0;

      function setPositionByIndex() {
        cardWrapper.style.transform = `translateX(${
          -currentIndex * cardWidth
        }px)`;
        cardWrapper.style.transition = "transform 0.3s ease-out";
      }

      rightArrow?.addEventListener("click", () => {
        if (currentIndex < cards.length - 1) {
          currentIndex++;
          setPositionByIndex();
        }
      });

      leftArrow?.addEventListener("click", () => {
        if (currentIndex > 0) {
          currentIndex--;
          setPositionByIndex();
        }
      });
    }
  }

  /*** ✅ FAQ TOGGLE FUNCTIONALITY ***/
  document.addEventListener("click", function (event) {
    let faqItem = event.target.closest(".faq");
    if (faqItem) {
      faqItem.classList.toggle("active");
    }
  });

  /*** ✅ SCROLL TO TOP FUNCTIONALITY ***/
  const scrollToTopBtn = document.getElementById("scrollToTopBtn");

  window.addEventListener("scroll", () => {
    if (scrollToTopBtn) {
      scrollToTopBtn.style.display = window.scrollY > 100 ? "block" : "none";
    }
  });

  scrollToTopBtn?.addEventListener("click", (event) => {
    event.preventDefault();
    window.scrollTo({ top: 0, behavior: "smooth" });
  });

  /*** ✅ CART FUNCTIONALITY ***/
  let cartData = {}; // Store cart items globally

  // Function to update the cart UI and cart icon with total items count
  function updateCartUI() {
    fetch("cart.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "get_cart=1", // Request cart data
    })
      .then((response) => response.json())
      .then((cart) => {
        console.log("Updated Cart:", cart);
        cartData = cart; // Store cart data

        // Update the cart icon with the total number of items
        let cartIcon = document.querySelector(".cart-icon");
        let totalItems = Object.values(cart).reduce((sum, qty) => sum + qty, 0);
        cartIcon.innerHTML = `<i class="fas fa-shopping-cart"></i> Cart (${totalItems})`;
      })
      .catch((error) => console.error("Error fetching cart:", error));
  }

  document.addEventListener("click", function (event) {
    let target = event.target;

    if (target.classList.contains("add-to-cart")) {
      let productDiv =
        target.closest(".product") || target.closest(".product1");
      let productId = productDiv ? productDiv.getAttribute("data-id") : null;

      if (!productId) return;

      // Check if the product is already in the cart
      if (cartData[productId]) {
        alert("This product is already in your cart!");
        return;
      }

      // Add the product to the cart using an AJAX request
      fetch("cart.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `add_to_cart=1&product_id=${productId}`, // Send product ID to add to cart
      })
        .then((response) => response.json())
        .then((data) => {
          // After adding to cart, update the cart UI
          updateCartUI();
          alert("Product added to cart successfully!");
        })
        .catch((error) => console.error("Error adding item:", error));
    }
  });

  // Initialize cart UI
  updateCartUI();
});
