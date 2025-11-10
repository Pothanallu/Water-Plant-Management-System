document.addEventListener("DOMContentLoaded", function () {
  // Function to send requests to cartu.php for adding, removing, and updating items
  function sendRequest(bodyData) {
    fetch("cartu.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: bodyData,
    })
      .then(() => {
        location.reload(); // ✅ Reload the page after updating the cart
      })
      .catch((error) => console.error("Error processing request:", error));
  }

  // Toggle visibility of the "Clear Cart" button based on cart items
  function toggleClearCartButton() {
    const clearCartBtn = document.getElementById("clear-cart-btn");
    const cartItemsContainer = document.querySelector(".cart-items");

    if (cartItemsContainer && cartItemsContainer.children.length > 0) {
      clearCartBtn.style.display = "block"; // Show button if items exist
    } else {
      clearCartBtn.style.display = "none"; // Hide button if cart is empty
    }
  }

  // Increase/Decrease Quantity in the cart
  document.querySelectorAll(".increase, .decrease").forEach((button) => {
    button.addEventListener("click", function () {
      let cartItem = this.closest(".cart-item");
      let productId = cartItem.getAttribute("data-id");
      let quantitySpan = cartItem.querySelector(".quantity");
      let currentQuantity = parseInt(quantitySpan.textContent);

      let newQuantity = this.classList.contains("increase")
        ? currentQuantity + 1
        : Math.max(1, currentQuantity - 1);

      sendRequest(
        `update_quantity=1&product_id=${productId}&quantity=${newQuantity}`
      );
    });
  });

  // Delete Product from Cart
  document.querySelectorAll(".delete-btn").forEach((button) => {
    button.addEventListener("click", function () {
      let productId = this.getAttribute("data-id");

      if (confirm("Are you sure you want to remove this item?")) {
        sendRequest(`remove_from_cart=1&product_id=${productId}`);
      }
    });
  });

  // Delete All Products from Cart (Clear Cart)
  document
    .getElementById("clear-cart-btn")
    .addEventListener("click", function () {
      if (
        confirm("Are you sure you want to delete all products from your cart?")
      ) {
        fetch("cartc.php", { method: "POST" })
          .then((response) => response.json())
          .then((data) => {
            if (data.success) {
              window.location.reload(); // Refresh page after clearing cart
            }
          });
      }
    });

  // Checkout Button Click Event
  const checkoutBtn = document.querySelector(".checkout-btn");

  if (checkoutBtn) {
    checkoutBtn.addEventListener("click", function () {
      console.log("Checkout button clicked!");

      if (document.querySelectorAll(".cart-item").length === 0) {
        alert("Your cart is empty. Please add items before proceeding.");
        return;
      }

      // Redirect to checkout page
      window.location.href = "checkout.php";
    });
  } else {
    console.error("Checkout button not found!");
  }

  // Check and toggle "Delete All Products" button visibility
  toggleClearCartButton();
});
