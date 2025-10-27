// Function to handle product edit
function editProduct(productId, productType) {
  window.location.href =
    "edit_product.php?id=" + productId + "&type=" + productType;
}

// Function to handle product deletion
function deleteProduct(productId, productType) {
  var confirmation = confirm("Are you sure you want to delete this product?");
  if (confirmation) {
    window.location.href =
      "delete_product.php?id=" + productId + "&type=" + productType;
  }
}

// Function to handle adding a new product
function addProduct() {
  window.location.href = "add_product.php";
}

// Function to zoom in image on mouse over
function zoomIn(imgContainer) {
  imgContainer.querySelector("img").style.transform = "scale(1.2)";
  imgContainer.querySelector("img").style.transition = "transform 0.5s ease";
}

// Function to zoom out image on mouse out
function zoomOut(imgContainer) {
  imgContainer.querySelector("img").style.transform = "scale(1)";
}
