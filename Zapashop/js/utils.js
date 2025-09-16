/**
 * ZapaShop Utilities - Shared JavaScript functions
 * Consolidates common patterns across all pages
 */

// DOM Ready utility
export function onDOMReady(callback) {
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", callback)
  } else {
    callback()
  }
}

// Debounce utility for search inputs and form submissions
export function debounce(func, delay) {
  let timeoutId
  return function (...args) {
    clearTimeout(timeoutId)
    timeoutId = setTimeout(() => func.apply(this, args), delay)
  }
}

// Animation utilities
export const AnimationUtils = {
  // Fade in element with optional delay
  fadeInElement(element, delay = 0) {
    element.style.opacity = "0"
    element.style.transform = "translateY(20px)"
    element.style.transition = "opacity 0.6s ease, transform 0.6s ease"

    setTimeout(() => {
      element.style.opacity = "1"
      element.style.transform = "translateY(0)"
    }, delay)
  },

  // Animate multiple cards with stagger effect
  animateCards(selector, staggerDelay = 100) {
    const cards = document.querySelectorAll(selector)
    cards.forEach((card, index) => {
      this.fadeInElement(card, index * staggerDelay)
    })
  },

  // Create intersection observer for scroll animations
  createScrollObserver(options = {}) {
    const defaultOptions = {
      threshold: 0.1,
      rootMargin: "0px 0px -50px 0px",
      ...options,
    }

    return new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = "1"
          entry.target.style.transform = "translateY(0)"
        }
      })
    }, defaultOptions)
  },

  // Add hover effects to elements
  addHoverEffects(
    selector,
    enterTransform = "translateY(-8px) scale(1.02)",
    leaveTransform = "translateY(0) scale(1)",
  ) {
    document.querySelectorAll(selector).forEach((element) => {
      element.addEventListener("mouseenter", function () {
        this.style.transform = enterTransform
      })

      element.addEventListener("mouseleave", function () {
        this.style.transform = leaveTransform
      })
    })
  },

  // Animate counter numbers
  animateCounter(element, target, duration = 2000) {
    let current = 0
    const increment = target / (duration / 20)
    const timer = setInterval(() => {
      current += increment
      if (current >= target) {
        current = target
        clearInterval(timer)
      }
      element.textContent = Math.floor(current) + "+"
    }, 20)
  },
}

// Form utilities
export const FormUtils = {
  // Clear all form inputs
  clearForm(formSelector) {
    const form = document.querySelector(formSelector)
    if (!form) return

    const inputs = form.querySelectorAll("input, select")
    inputs.forEach((input) => {
      if (input.type === "text" || input.type === "number") {
        input.value = ""
      } else if (input.type === "select-one") {
        input.selectedIndex = 0
      }
    })
  },

  // Add debounced search functionality
  addDebouncedSearch(inputSelector, callback, delay = 500) {
    const input = document.querySelector(inputSelector)
    if (!input) return

    const debouncedCallback = debounce(callback, delay)
    input.addEventListener("input", debouncedCallback)
  },
}

// View switching utility
export function setupViewToggle(buttonSelector, containerSelector, activeClass = "active") {
  const buttons = document.querySelectorAll(buttonSelector)
  const container = document.querySelector(containerSelector)

  if (!buttons.length || !container) return

  buttons.forEach((btn) => {
    btn.addEventListener("click", function () {
      buttons.forEach((b) => b.classList.remove(activeClass))
      this.classList.add(activeClass)

      const view = this.dataset.view
      if (view === "list") {
        container.classList.add("list-view")
      } else {
        container.classList.remove("list-view")
      }
    })
  })
}

// Loading state utility
export function showLoading(element, text = "Cargando...") {
  const originalContent = element.innerHTML
  element.innerHTML = `<span class="loading-spinner"></span> ${text}`
  element.disabled = true

  return () => {
    element.innerHTML = originalContent
    element.disabled = false
  }
}
