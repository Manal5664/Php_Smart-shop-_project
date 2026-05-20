document.addEventListener("DOMContentLoaded", function () {
  // Quantity Selector
  const qtyDecrementBtn = document.querySelectorAll(".qty-decrement");
  const qtyIncrementBtn = document.querySelectorAll(".qty-increment");

  qtyDecrementBtn.forEach(btn => {
    btn.addEventListener("click", function () {
      const input = this.closest(".quantity-control").querySelector(".quantity-input");
      let val = parseInt(input.value);
      if (val > 1) {
        input.value = val - 1;
        triggerQuantityChange(input);
      }
    });
  });

  qtyIncrementBtn.forEach(btn => {
    btn.addEventListener("click", function () {
      const input = this.closest(".quantity-control").querySelector(".quantity-input");
      let val = parseInt(input.value);
      let max = parseInt(input.getAttribute("max")) || 100;
      if (val < max) {
        input.value = val + 1;
        triggerQuantityChange(input);
      }
    });
  });

  // AJAX Cart Actions
  const addToCartBtn = document.querySelectorAll(".add-to-cart-btn");
  addToCartBtn.forEach(btn => {
    btn.addEventListener("click", function () {
      const productId = this.getAttribute("data-product-id");
      const qtyInput = document.querySelector(".quantity-input");
      const qty = qtyInput ? qtyInput.value : 1;

      addToCart(productId, qty);
    });
  });

  const removeFromCartBtn = document.querySelectorAll(".remove-item-btn");
  removeFromCartBtn.forEach(btn => {
    btn.addEventListener("click", function (e) {
      e.preventDefault();
      const productId = this.getAttribute("data-product-id");
      if (confirm("Are you sure you want to remove this item from your cart?")) {
        removeFromCart(productId);
      }
    });
  });

  function addToCart(productId, qty) {
    const formData = new FormData();
    formData.append("action", "add");
    formData.append("product_id", productId);
    formData.append("product_qty", qty);

    fetch("handle-cart.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.json())
      .then(data => {
        if (data.status === 200) {
          alert(data.message);
          // Refresh cart badges or redirect to cart
          location.reload();
        } else if (data.status === 401) {
          alert(data.message);
          window.location.href = "login.php";
        } else {
          alert(data.message);
        }
      })
      .catch(err => {
        console.error("Error adding to cart:", err);
      });
  }

  function removeFromCart(productId) {
    const formData = new FormData();
    formData.append("action", "delete");
    formData.append("product_id", productId);

    fetch("handle-cart.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.json())
      .then(data => {
        if (data.status === 200) {
          location.reload();
        } else {
          alert(data.message);
        }
      })
      .catch(err => {
        console.error("Error deleting from cart:", err);
      });
  }

  function triggerQuantityChange(input) {
    // Only automatically update in cart page (cart.php)
    if (window.location.pathname.includes("cart.php") || document.getElementById("cartPageIndicator")) {
      const productId = input.getAttribute("data-product-id");
      const qty = input.value;

      const formData = new FormData();
      formData.append("action", "update");
      formData.append("product_id", productId);
      formData.append("product_qty", qty);

      fetch("handle-cart.php", {
        method: "POST",
        body: formData
      })
        .then(res => res.json())
        .then(data => {
          if (data.status === 200) {
            // Reload page to re-calculate subtotals and totals
            location.reload();
          } else {
            alert(data.message);
            // Revert back value
            location.reload();
          }
        })
        .catch(err => {
          console.error("Error updating quantity:", err);
        });
    }
  }
});
