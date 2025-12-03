// Sample services data
let services = [
  {
    id: 1,
    name: "Corte de Cabelo",
    description: "Corte moderno e personalizado de acordo com seu estilo e formato de rosto",
    price: 50.0,
    duration: 45,
    icon: "scissors",
  },
  {
    id: 2,
    name: "Barba",
    description: "Aparo e modelagem de barba com produtos premium para um visual impecável",
    price: 35.0,
    duration: 30,
    icon: "beard",
  },
  {
    id: 3,
    name: "Corte + Barba",
    description: "Pacote completo com corte de cabelo e barba para um visual renovado",
    price: 75.0,
    duration: 60,
    icon: "combo",
  },
  {
    id: 4,
    name: "Pigmentação",
    description: "Pigmentação capilar e de barba para disfarçar fios brancos naturalmente",
    price: 80.0,
    duration: 90,
    icon: "color",
  },
]

let currentEditId = null
let currentDeleteId = null

// Initialize
document.addEventListener("DOMContentLoaded", () => {
  renderServices()
  updateStats()
  setupEventListeners()
})

// Get icon SVG
function getServiceIconSVG(iconType) {
  const icons = {
    scissors:
      '<path d="M6 2l-2 2-2 2 2 2 2 2"/><path d="M18 2l2 2 2 2-2 2-2 2"/><line x1="10" y1="10" x2="14" y2="14"/>',
    beard:
      '<path d="M12 3c-3.5 0-6 2.5-6 6v3c0 1.5.5 3 1.5 4.5S9.5 20 12 20s4-1.5 5.5-3.5S19 12.5 19 11V9c0-3.5-2.5-6-6-6z"/>',
    combo: '<circle cx="12" cy="8" r="5"/><path d="M3 21v-2a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v2"/>',
    color: '<path d="M12 2l4 4-4 4-4-4 4-4z"/><path d="M12 10v12"/>',
  }
  return `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">${icons[iconType] || icons.scissors}</svg>`
}

// Render services
function renderServices() {
  const servicesGrid = document.getElementById("servicesGrid")

  servicesGrid.innerHTML = services
    .map(
      (service) => `
    <div class="service-card">
      <div class="service-card-header">
        <div class="service-icon">
          ${getServiceIconSVG(service.icon)}
        </div>
        <div class="service-actions">
          <button class="action-btn edit" onclick="openEditServiceModal(${service.id})" aria-label="Editar">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
              <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
          </button>
          <button class="action-btn delete" onclick="openDeleteServiceModal(${service.id})" aria-label="Excluir">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <polyline points="3 6 5 6 21 6"/>
              <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
            </svg>
          </button>
        </div>
      </div>
      <div class="service-name">${service.name}</div>
      <div class="service-description">${service.description}</div>
      <div class="service-footer">
        <div class="service-price">R$ ${service.price.toFixed(2)}</div>
        <div class="service-duration">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <circle cx="12" cy="12" r="10"/>
            <polyline points="12 6 12 12 16 14"/>
          </svg>
          ${service.duration} min
        </div>
      </div>
    </div>
  `,
    )
    .join("")
}

// Update stats
function updateStats() {
  document.getElementById("totalServices").textContent = services.length
}

// Setup event listeners
function setupEventListeners() {
  // Mobile menu toggle
  const menuToggle = document.getElementById("menuToggle")
  const sidebar = document.getElementById("sidebar")

  menuToggle.addEventListener("click", () => {
    sidebar.classList.toggle("active")
  })

  document.addEventListener("click", (e) => {
    if (window.innerWidth <= 768) {
      if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
        sidebar.classList.remove("active")
      }
    }
  })

  // Add service
  document.getElementById("addServiceBtn").addEventListener("click", () => {
    openNewServiceModal()
  })

  // Service modal
  document.getElementById("closeServiceModal").addEventListener("click", closeServiceModal)
  document.getElementById("cancelServiceBtn").addEventListener("click", closeServiceModal)
  document.getElementById("serviceForm").addEventListener("submit", handleServiceSubmit)

  // Delete modal
  document.getElementById("closeDeleteServiceModal").addEventListener("click", closeDeleteServiceModal)
  document.getElementById("cancelDeleteServiceBtn").addEventListener("click", closeDeleteServiceModal)
  document.getElementById("confirmDeleteServiceBtn").addEventListener("click", handleDeleteService)

  // Close modal when clicking outside
  document.getElementById("serviceModal").addEventListener("click", function (e) {
    if (e.target === this) closeServiceModal()
  })
  document.getElementById("deleteServiceModal").addEventListener("click", function (e) {
    if (e.target === this) closeDeleteServiceModal()
  })
}

// Open new service modal
function openNewServiceModal() {
  currentEditId = null
  document.getElementById("serviceModalTitle").textContent = "Novo Serviço"
  document.getElementById("serviceForm").reset()
  document.getElementById("serviceModal").classList.add("active")
}

// Open edit service modal
function openEditServiceModal(id) {
  const service = services.find((s) => s.id === id)
  if (!service) return

  currentEditId = id
  document.getElementById("serviceModalTitle").textContent = "Editar Serviço"
  document.getElementById("serviceId").value = id
  document.getElementById("serviceName").value = service.name
  document.getElementById("serviceDescription").value = service.description
  document.getElementById("servicePrice").value = service.price
  document.getElementById("serviceDuration").value = service.duration

  document.getElementById("serviceModal").classList.add("active")
}

// Close service modal
function closeServiceModal() {
  document.getElementById("serviceModal").classList.remove("active")
  currentEditId = null
}

// Handle service submit
function handleServiceSubmit(e) {
  e.preventDefault()

  const serviceData = {
    name: document.getElementById("serviceName").value,
    description: document.getElementById("serviceDescription").value,
    price: Number.parseFloat(document.getElementById("servicePrice").value),
    duration: Number.parseInt(document.getElementById("serviceDuration").value),
    icon: "scissors", // Default icon
  }

  if (currentEditId) {
    // Edit existing
    const index = services.findIndex((s) => s.id === currentEditId)
    services[index] = { ...services[index], ...serviceData }
  } else {
    // Create new
    const newId = Math.max(...services.map((s) => s.id), 0) + 1
    services.push({ id: newId, ...serviceData })
  }

  renderServices()
  updateStats()
  closeServiceModal()
}

// Open delete service modal
function openDeleteServiceModal(id) {
  const service = services.find((s) => s.id === id)
  if (!service) return

  currentDeleteId = id
  document.getElementById("deleteServiceName").textContent = service.name
  document.getElementById("deleteServiceModal").classList.add("active")
}

// Close delete service modal
function closeDeleteServiceModal() {
  document.getElementById("deleteServiceModal").classList.remove("active")
  currentDeleteId = null
}

// Handle delete service
function handleDeleteService() {
  if (currentDeleteId === null) return

  services = services.filter((s) => s.id !== currentDeleteId)

  renderServices()
  updateStats()
  closeDeleteServiceModal()
}
