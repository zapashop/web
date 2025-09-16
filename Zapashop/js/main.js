import { onDOMReady, debounce, AnimationUtils } from "./utils.js"

onDOMReady(() => {
  const searchInput = document.querySelector(".search-bar input")
  if (searchInput) {
    const debouncedSearch = debounce(function () {
      console.log("Buscando:", this.value)
    }, 300)
    searchInput.addEventListener("input", debouncedSearch)
  }

  const observer = AnimationUtils.createScrollObserver()

  document.querySelectorAll(".product-card, .feature-card").forEach((el) => {
    el.style.opacity = "0"
    el.style.transform = "translateY(20px)"
    el.style.transition = "opacity 0.6s ease, transform 0.6s ease"
    observer.observe(el)
  })

  AnimationUtils.addHoverEffects(".product-card")

  const statNumbers = document.querySelectorAll(".stat-number")
  const statsObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const target = Number.parseInt(entry.target.textContent)
        AnimationUtils.animateCounter(entry.target, target)
        statsObserver.unobserve(entry.target)
      }
    })
  })

  statNumbers.forEach((stat) => {
    statsObserver.observe(stat)
  })
})
