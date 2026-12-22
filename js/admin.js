const itemsBox = document.getElementById("admin-content");
const ordersBox = document.getElementById("orders-content");

function showPage(page) {
  document.getElementById("nav-items").classList.remove("active");
  document.getElementById("nav-orders").classList.remove("active");

  if (page === "items") {
    loadItemsComponent(itemsBox);
    itemsBox.style.display = "block";
    ordersBox.style.display = "none";
    document.getElementById("nav-items").classList.add("active");
    document.getElementById("page-title").innerText = "Items";
  } else {
    itemsBox.style.display = "none";
    ordersBox.style.display = "block";
    document.getElementById("nav-orders").classList.add("active");
    document.getElementById("page-title").innerText = "Orders";
  }

  window.location.hash = page;
}

if (window.location.hash === "#orders") {
  showPage("orders");
} else {
  showPage("items");
}
