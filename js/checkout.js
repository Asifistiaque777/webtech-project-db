function showSummary() {
  const cart = getCart();
  let html = "";
  let subtotal = 0;

  for (const c of cart) {
    const item = findItem(c.id);
    subtotal += item.price * c.qty;
    html += '<div class="cart-row">' +
              '<span>' + item.name + ' x ' + c.qty + '</span>' +
              '<span>৳' + (item.price * c.qty) + '</span>' +
            '</div>';
  }

  document.getElementById("summary").innerHTML = html;
  document.getElementById("summary-totals").innerHTML =
    '<div><span>Subtotal</span><span>৳' + subtotal + '</span></div>' +
    '<div><span>Delivery charge</span><span>৳' + DELIVERY_CHARGE + '</span></div>' +
    '<div class="grand"><span>Total</span><span>৳' + (subtotal + DELIVERY_CHARGE) + '</span></div>';
}

function showError(message) {
  document.getElementById("error").innerText = message;
}

function placeOrder() {

  const name = document.getElementById("name").value.trim();
  const phone = document.getElementById("phone").value.trim();
  const address = document.getElementById("address").value.trim();
  const note = document.getElementById("note").value.trim();
  const payment = document.querySelector('input[name="payment"]:checked').value;

  if (name === "") {
    showError("Please enter your name.");
    return;
  }
  if (!/^01[0-9]{9}$/.test(phone)) {
    showError("Please enter a valid 11 digit phone number (01XXXXXXXXX).");
    return;
  }
  if (address === "") {
    showError("Please enter your delivery address.");
    return;
  }

  const outOfStock = getOutOfStockNames();
  if (outOfStock.length > 0) {
    showError("Out of stock: " + outOfStock.join(", ") + ". Please go back and remove them.");
    return;
  }

  const cart = getCart();
  let itemsText = "";
  let subtotal = 0;

  for (const c of cart) {
    const item = findItem(c.id);
    subtotal += item.price * c.qty;
    itemsText += c.qty + " x " + item.name + "\n";
  }

  document.getElementById("items").value = itemsText;
  document.getElementById("total").value = subtotal + DELIVERY_CHARGE;
  document.getElementById("checkout-form").submit();
}

if (placedOrder !== "") {
  saveCart([]);

  document.getElementById("checkout-layout").style.display = "none";
  document.getElementById("success-box").style.display = "block";
  document.getElementById("order-id").innerText = placedOrder;
} else if (getCart().length === 0) {
  document.getElementById("checkout-layout").style.display = "none";
  document.getElementById("empty-box").style.display = "block";
} else {
  showSummary();
}

document.getElementById("checkout-form").addEventListener("submit", function (event) {
  event.preventDefault();
  placeOrder();
});
