import { onDOMReady, debounce, AnimationUtils, FormUtils, setupViewToggle } from "./utils.js"

onDOMReady(() => {
  setupViewToggle(".view-btn", "#productsGrid")

  window.clearFilters = () => {
    FormUtils.clearForm("#filtersForm")
    document.getElementById("filtersForm").submit()
  }

  const filterInputs = document.querySelectorAll(".filters-form input, .filters-form select")
  const debouncedSubmit = debounce(() => {
    document.getElementById("filtersForm").submit()
  }, 300)

  filterInputs.forEach((input) => {
    input.addEventListener("change", debouncedSubmit)
  })

  FormUtils.addDebouncedSearch("#nombre", () => {
    document.getElementById("filtersForm").submit()
  })

  AnimationUtils.animateCards(".product-card", 100)

  // Quick view functionality (unchanged)
  document.querySelectorAll(".btn-quick-view").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.preventDefault()
      console.log("Vista rápida del producto")
    })
  })
})
