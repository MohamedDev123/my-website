<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>سلة المشتريات</title>
  <style>
    body { font-family: Arial; direction: rtl; padding: 20px; }
    .cart-item { display: flex; align-items: center; margin-bottom: 20px; border: 1px solid #ccc; padding: 10px; }
    .cart-item img { width: 100px; margin-left: 20px; }
    .item-details { flex: 1; }
    .quantity button { padding: 5px 10px; margin: 0 5px; }
    .item-actions { text-align: center; }
  </style>
</head>
<body>

  <h1>🛒 سلة المشتريات</h1>
  <div class="cart-items"></div>
  <h2>💰 الإجمالي الكلي: <span id="total-price">0</span> $</h2>
  <button onclick="goToCheckout()">إتمام الطلب ✅</button>
  <button onclick="clearCart()" style="background-color:red; margin-top:10px;">🗑️ تفريغ السلة</button>




  <script>
    let products = JSON.parse(localStorage.getItem("cart")) || [];

    const cartItemsContainer = document.querySelector(".cart-items");
    const totalPriceElement = document.getElementById("total-price");

    function updateCart() {
      cartItemsContainer.innerphp = "";
      let total = 0;

      products.forEach((product) => {
        const itemDiv = document.createElement("div");
        itemDiv.classList.add("cart-item");

        itemDiv.innerHTML = `
          <img src="${product.image}" alt="${product.name}">
          <div class="item-details">
            <h4>${product.name}</h4>
            <p>${product.price} $ × ${product.quantity}</p>
          </div>
          <div class="item-actions">
            <button onclick="removeItem(${product.id})">🗑️</button>
            <div class="quantity">
              <button onclick="changeQuantity(${product.id}, -1)">-</button>
              <span>${product.quantity}</span>
              <button onclick="changeQuantity(${product.id}, 1)">+</button>
            </div>
          </div>
        `;

        cartItemsContainer.appendChild(itemDiv);
        total += product.price * product.quantity;
      });

      totalPriceElement.textContent = total.toFixed(2);
      localStorage.setItem("cart", JSON.stringify(products));
    }

    function removeItem(productId) {
      const index = products.findIndex(p => p.id === productId);
      if (index !== -1) {
        products.splice(index, 1);
        updateCart();
      }
    }

    function changeQuantity(productId, amount) {
      const product = products.find(p => p.id === productId);
      if (product) {
        product.quantity += amount;
        if (product.quantity < 1) product.quantity = 1;
        updateCart();
      }
    }

    function goToCheckout() {
  if (products.length === 0) {
    alert("السلة فاضية! أضف منتجات أولاً 🛒");
  } else {
    window.location.href = "checkout.html";
  }
}
function clearCart() {
  if (confirm("هل أنت متأكد أنك تريد تفريغ السلة؟")) {
    localStorage.removeItem("cart"); // حذف كل المنتجات من التخزين
    products = []; // تفريغ المصفوفة
    updateCart();  // تحديث العرض
  }
}



    updateCart();
  </script>

</body>
</html>
