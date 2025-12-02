// Theme Toggle
const themeToggle = document.getElementById("themeToggle")
const html = document.documentElement

// Carregar tema salvo
const savedTheme = localStorage.getItem("theme") || "dark"
html.setAttribute("data-theme", savedTheme)
updateThemeIcon(savedTheme)

if (themeToggle) {
  themeToggle.addEventListener("click", () => {
    const currentTheme = html.getAttribute("data-theme")
    const newTheme = currentTheme === "dark" ? "light" : "dark"

    html.setAttribute("data-theme", newTheme)
    localStorage.setItem("theme", newTheme)
    updateThemeIcon(newTheme)
  })
}

function updateThemeIcon(theme) {
  if (themeToggle) {
    const icon = themeToggle.querySelector("i")
    if (theme === "dark") {
      icon.classList.remove("fa-moon")
      icon.classList.add("fa-sun")
    } else {
      icon.classList.remove("fa-sun")
      icon.classList.add("fa-moon")
    }
  }
}

// Sidebar Toggle para Mobile
const sidebarToggle = document.getElementById("sidebarToggle")
const sidebar = document.querySelector(".sidebar")

if (sidebarToggle && sidebar) {
  sidebarToggle.addEventListener("click", () => {
    sidebar.classList.toggle("open")
  })

  // Fechar sidebar ao clicar fora (mobile)
  document.addEventListener("click", (e) => {
    if (
      window.innerWidth <= 968 &&
      !sidebar.contains(e.target) &&
      !sidebarToggle.contains(e.target) &&
      sidebar.classList.contains("open")
    ) {
      sidebar.classList.remove("open")
    }
  })
}

// Função para abrir modal
function openModal(modalId) {
  const modal = document.getElementById(modalId)
  if (modal) {
    modal.classList.add("active")
    document.body.style.overflow = "hidden"
  }
}

// Função para fechar modal
function closeModal(modalId) {
  const modal = document.getElementById(modalId)
  if (modal) {
    modal.classList.remove("active")
    document.body.style.overflow = ""
  }
}

// Fechar modal ao clicar fora
document.addEventListener("click", (e) => {
  if (e.target.classList.contains("modal-overlay")) {
    closeModal(e.target.id)
  }
})

// Funções de utilidade
function formatCurrency(value) {
  return new Intl.NumberFormat("pt-BR", {
    style: "currency",
    currency: "BRL",
  }).format(value)
}

function formatDate(date) {
  return new Intl.DateTimeFormat("pt-BR").format(new Date(date))
}

function formatTime(time) {
  return time.substring(0, 5)
}

// Confirmação antes de excluir
function confirmDelete(message = "Tem certeza que deseja excluir?") {
  return confirm(message)
}

// Mostrar mensagem de sucesso/erro
function showMessage(message, type = "success") {
  const alert = document.createElement("div")
  alert.className = `alert alert-${type} fade-in`
  alert.style.position = "fixed"
  alert.style.top = "20px"
  alert.style.right = "20px"
  alert.style.zIndex = "9999"
  alert.style.minWidth = "300px"

  const icon = type === "success" ? "check-circle" : "exclamation-circle"
  alert.innerHTML = `
        <i class="fas fa-${icon}"></i>
        <span>${message}</span>
    `

  document.body.appendChild(alert)

  setTimeout(() => {
    alert.style.opacity = "0"
    setTimeout(() => alert.remove(), 300)
  }, 3000)
}

// Prevenir envio duplo de formulários
document.querySelectorAll("form").forEach((form) => {
  form.addEventListener("submit", function (e) {
    const submitBtn = this.querySelector('button[type="submit"]')
    if (submitBtn && !submitBtn.disabled) {
      submitBtn.disabled = true
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processando...'

      // Reabilitar após 5 segundos (caso algo dê errado)
      setTimeout(() => {
        submitBtn.disabled = false
        submitBtn.innerHTML = submitBtn.getAttribute("data-original-text") || "Enviar"
      }, 5000)
    }
  })
})

// Animação de carregamento
function showLoading() {
  const overlay = document.createElement("div")
  overlay.id = "loadingOverlay"
  overlay.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    `
  overlay.innerHTML = '<i class="fas fa-spinner fa-spin" style="font-size: 3rem; color: var(--color-primary);"></i>'
  document.body.appendChild(overlay)
}

function hideLoading() {
  const overlay = document.getElementById("loadingOverlay")
  if (overlay) {
    overlay.remove()
  }
}

console.log("%c Premium Barber System ", "background: #D4AF37; color: #0A0A0A; font-size: 16px; padding: 10px;")
console.log("Sistema de Gestão para Barbearias - Desenvolvido com ❤️")
