import { onDOMReady, AnimationUtils } from "./utils.js"

onDOMReady(() => {
  const productos = document.querySelectorAll(".producto")
  const productosOcultos = document.querySelectorAll(".producto-oculto")
  const boton = document.getElementById("cargarMas")

  if (productos.length > 0 && productosOcultos.length > 0 && boton) {
    boton.addEventListener("click", (e) => {
      e.preventDefault()

      productosOcultos.forEach((producto, index) => {
        setTimeout(() => {
          producto.style.display = "block"
          AnimationUtils.fadeInElement(producto, 50)
        }, index * 100)
      })

      // Hide button after animation completes
      setTimeout(
        () => {
          boton.style.display = "none"
        },
        productosOcultos.length * 100 + 500,
      )
    })
  } else if (boton && productosOcultos.length === 0) {
    boton.style.display = "none"
  }
})
