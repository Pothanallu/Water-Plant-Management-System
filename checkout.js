document.addEventListener("DOMContentLoaded", function () {
  const paymentOptions = document.querySelectorAll(
    'input[name="payment_option"]'
  );
  const codMessage = document.getElementById("codMessage");
  const qrCodeContainer = document.getElementById("qrCodeContainer");
  const doneButton = document.getElementById("doneButton");
  const checkmark = document.getElementById("checkmark");
  const proceedButton = document.getElementById("proceedButton");

  // Handle payment selection
  function handlePaymentSelection() {
    const selectedPayment = document.querySelector(
      'input[name="payment_option"]:checked'
    );

    if (!selectedPayment) return; // Prevent errors if no selection

    if (selectedPayment.value === "cash_on_delivery") {
      codMessage.style.display = "block";
      qrCodeContainer.style.display = "none";
    } else {
      codMessage.style.display = "none";
      qrCodeContainer.style.display = "block";
    }

    doneButton.disabled = false; // Ensure "Done" is always enabled
    checkmark.style.display = "none"; // Hide tick initially
    proceedButton.style.display = "none"; // Hide proceed initially
  }

  // Handle "Done" button click
  function handleDoneClick() {
    doneButton.style.display = "none"; // Hide "Done" button

    setTimeout(() => {
      checkmark.style.display = "block"; // Show tick mark
      proceedButton.style.display = "block"; // Show Proceed button
      proceedButton.scrollIntoView({ behavior: "smooth", block: "center" });
    }, 5000); // Show both after 5 seconds
  }

  // Attach event listeners
  paymentOptions.forEach((option) =>
    option.addEventListener("change", handlePaymentSelection)
  );
  doneButton.addEventListener("click", handleDoneClick);
});
