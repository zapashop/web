import { showLoading } from "./utils.js"

export function initializeCartFunctionality() {
  // Enhanced cart functionality with improved UX
  document.querySelectorAll(".form-add-cart").forEach((form) => {
    form.addEventListener("submit", function (e) {
      e.preventDefault()

      const button = this.querySelector(".btn-add-cart")
      const originalText = button.textContent

      // Show loading state
      const hideLoading = showLoading(button, "Agregando...")

      const formData = new FormData(this)

      fetch("carrito/agregar_carrito.php", {
        method: "POST",
        body: formData,
        headers: { "X-Requested-With": "XMLHttpRequest" },
      })
        .then((res) => res.json())
        .then((data) => {
          if (data.success) {
            // Update cart counter
            const cartCount = document.querySelector(".cart-count")
            if (cartCount) {
              cartCount.textContent = data.total_items
            }

            // Show success message
            showNotification("✅ " + data.message, "success")

            // Reset form
            this.querySelector("select").selectedIndex = 0
          } else {
            showNotification("⚠️ " + data.message, "error")
          }
        })
        .catch((err) => {
          console.error("Error:", err)
          showNotification("❌ Error al agregar el producto", "error")
        })
        .finally(() => {
          hideLoading()
        })
    })
  })
}

// Simple notification system
function showNotification(message, type) {
  const notification = document.createElement("div")
  notification.className = `alert alert-${type === "success" ? "success" : "error"}`
  notification.style.cssText = `
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 10000;
    max-width: 400px;
    animation: slideIn 0.3s ease-out;
  `
  notification.textContent = message

  document.body.appendChild(notification)

  setTimeout(() => {
    notification.style.animation = "slideOut 0.3s ease-in"
    setTimeout(() => notification.remove(), 300)
  }, 3000)
}

// Add CSS for notifications
const style = document.createElement("style")
style.textContent = `
  @keyframes slideIn {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
  }
  @keyframes slideOut {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(100%); opacity: 0; }
  }
`
document.head.appendChild(style)
