// Sample appointments data
let appointments = [
  {
    id: 1,
    clientId: 1,
    clientName: "João Silva",
    service: "Corte + Barba",
    date: "2024-12-03",
    time: "14:00",
    duration: 60,
    notes: "Cliente preferencial",
  },
  {
    id: 2,
    clientId: 2,
    clientName: "Maria Santos",
    service: "Corte de Cabelo",
    date: "2024-12-03",
    time: "15:30",
    duration: 45,
    notes: "",
  },
  {
    id: 3,
    clientId: 3,
    clientName: "Pedro Oliveira",
    service: "Barba",
    date: "2024-12-04",
    time: "10:00",
    duration: 30,
    notes: "",
  },
  {
    id: 4,
    clientId: 5,
    clientName: "Carlos Mendes",
    service: "Corte + Barba",
    date: "2024-12-04",
    time: "16:00",
    duration: 60,
    notes: "",
  },
  {
    id: 5,
    clientId: 6,
    clientName: "Juliana Alves",
    service: "Pigmentação",
    date: "2024-12-05",
    time: "11:00",
    duration: 90,
    notes: "Primeira vez",
  },
]

// Sample clients data (from clients page)
const clients = [
  { id: 1, name: "João Silva" },
  { id: 2, name: "Maria Santos" },
  { id: 3, name: "Pedro Oliveira" },
  { id: 4, name: "Ana Costa" },
  { id: 5, name: "Carlos Mendes" },
  { id: 6, name: "Juliana Alves" },
]

const currentDate = new Date()
let selectedDate = null
let currentEditId = null
let currentDeleteId = null

// Initialize
document.addEventListener("DOMContentLoaded", () => {
  renderCalendar()
  renderAppointments()
  updateStats()
  setupEventListeners()
  populateClientSelect()
})

// Render calendar
function renderCalendar() {
  const calendarGrid = document.getElementById("calendarGrid")
  const currentMonth = document.getElementById("currentMonth")

  const year = currentDate.getFullYear()
  const month = currentDate.getMonth()

  currentMonth.textContent = new Intl.DateTimeFormat("pt-BR", {
    month: "long",
    year: "numeric",
  }).format(currentDate)

  const firstDay = new Date(year, month, 1).getDay()
  const daysInMonth = new Date(year, month + 1, 0).getDate()
  const daysInPrevMonth = new Date(year, month, 0).getDate()

  let html = '<div class="calendar-weekdays">'
  const weekdays = ["Dom", "Seg", "Ter", "Qua", "Qui", "Sex", "Sáb"]
  weekdays.forEach((day) => {
    html += `<div class="calendar-weekday">${day}</div>`
  })
  html += '</div><div class="calendar-days">'

  // Previous month days
  for (let i = firstDay - 1; i >= 0; i--) {
    const day = daysInPrevMonth - i
    html += `<div class="calendar-day other-month">${day}</div>`
  }

  // Current month days
  const today = new Date()
  for (let day = 1; day <= daysInMonth; day++) {
    const date = new Date(year, month, day)
    const dateStr = date.toISOString().split("T")[0]
    const hasAppointments = appointments.some((apt) => apt.date === dateStr)

    const isToday = day === today.getDate() && month === today.getMonth() && year === today.getFullYear()
    const isSelected = selectedDate === dateStr

    let classes = "calendar-day"
    if (isToday) classes += " today"
    if (isSelected) classes += " selected"
    if (hasAppointments) classes += " has-appointments"

    html += `<div class="${classes}" onclick="selectDate('${dateStr}')">${day}</div>`
  }

  // Next month days
  const totalCells = firstDay + daysInMonth
  const remainingCells = totalCells % 7 === 0 ? 0 : 7 - (totalCells % 7)
  for (let i = 1; i <= remainingCells; i++) {
    html += `<div class="calendar-day other-month">${i}</div>`
  }

  html += "</div>"
  calendarGrid.innerHTML = html
}

// Select date
function selectDate(dateStr) {
  selectedDate = dateStr
  renderCalendar()
  renderAppointments()
}

// Render appointments
function renderAppointments() {
  const appointmentsList = document.getElementById("appointmentsList")

  let filteredAppointments = appointments
  if (selectedDate) {
    filteredAppointments = appointments.filter((apt) => apt.date === selectedDate)
  }

  // Sort by date and time
  filteredAppointments.sort((a, b) => {
    const dateCompare = a.date.localeCompare(b.date)
    if (dateCompare !== 0) return dateCompare
    return a.time.localeCompare(b.time)
  })

  if (filteredAppointments.length === 0) {
    appointmentsList.innerHTML = `
      <div style="text-align: center; padding: 40px 20px; color: #737373;">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" style="margin: 0 auto 16px; opacity: 0.5;">
          <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
          <line x1="16" y1="2" x2="16" y2="6"/>
          <line x1="8" y1="2" x2="8" y2="6"/>
          <line x1="3" y1="10" x2="21" y2="10"/>
        </svg>
        <p>Nenhum agendamento ${selectedDate ? "nesta data" : "disponível"}</p>
      </div>
    `
    return
  }

  appointmentsList.innerHTML = filteredAppointments
    .map(
      (apt) => `
    <div class="appointment-item">
      <div class="appointment-time">
        <div class="appointment-hour">${apt.time.split(":")[0]}:${apt.time.split(":")[1]}</div>
      </div>
      <div class="appointment-details">
        <div class="appointment-client">${apt.clientName}</div>
        <div class="appointment-service">${apt.service}</div>
        <div class="appointment-meta">
          <div class="appointment-duration">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <circle cx="12" cy="12" r="10"/>
              <polyline points="12 6 12 12 16 14"/>
            </svg>
            ${apt.duration} min
          </div>
          <div class="appointment-date">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
              <line x1="16" y1="2" x2="16" y2="6"/>
              <line x1="8" y1="2" x2="8" y2="6"/>
              <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            ${formatDate(apt.date)}
          </div>
        </div>
      </div>
      <div class="appointment-actions">
        <button class="action-btn edit" onclick="openEditAppointmentModal(${apt.id})" aria-label="Editar">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
          </svg>
        </button>
        <button class="action-btn delete" onclick="openDeleteAppointmentModal(${apt.id})" aria-label="Cancelar">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <polyline points="3 6 5 6 21 6"/>
            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
          </svg>
        </button>
      </div>
    </div>
  `,
    )
    .join("")
}

// Format date
function formatDate(dateStr) {
  const date = new Date(dateStr + "T00:00:00")
  return new Intl.DateTimeFormat("pt-BR", { day: "2-digit", month: "short" }).format(date)
}

// Update stats
function updateStats() {
  const total = appointments.length
  const today = new Date().toISOString().split("T")[0]
  const todayCount = appointments.filter((apt) => apt.date === today).length

  const nextWeek = new Date()
  nextWeek.setDate(nextWeek.getDate() + 7)
  const nextWeekStr = nextWeek.toISOString().split("T")[0]
  const nextWeekCount = appointments.filter((apt) => apt.date > today && apt.date <= nextWeekStr).length

  document.getElementById("totalAppointments").textContent = total
  document.getElementById("todayAppointments").textContent = todayCount
  document.getElementById("nextWeekAppointments").textContent = nextWeekCount
}

// Populate client select
function populateClientSelect() {
  const select = document.getElementById("appointmentClient")
  select.innerHTML =
    '<option value="">Selecione um cliente</option>' +
    clients.map((client) => `<option value="${client.id}">${client.name}</option>`).join("")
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

  // Calendar navigation
  document.getElementById("prevMonth").addEventListener("click", () => {
    currentDate.setMonth(currentDate.getMonth() - 1)
    renderCalendar()
  })

  document.getElementById("nextMonth").addEventListener("click", () => {
    currentDate.setMonth(currentDate.getMonth() + 1)
    renderCalendar()
  })

  // New appointment
  document.getElementById("newAppointmentBtn").addEventListener("click", () => {
    openNewAppointmentModal()
  })

  // Appointment modal
  document.getElementById("closeAppointmentModal").addEventListener("click", closeAppointmentModal)
  document.getElementById("cancelAppointmentBtn").addEventListener("click", closeAppointmentModal)
  document.getElementById("appointmentForm").addEventListener("submit", handleAppointmentSubmit)

  // Delete modal
  document.getElementById("closeDeleteAppointmentModal").addEventListener("click", closeDeleteAppointmentModal)
  document.getElementById("cancelDeleteAppointmentBtn").addEventListener("click", closeDeleteAppointmentModal)
  document.getElementById("confirmDeleteAppointmentBtn").addEventListener("click", handleDeleteAppointment)

  // Close modal when clicking outside
  document.getElementById("appointmentModal").addEventListener("click", function (e) {
    if (e.target === this) closeAppointmentModal()
  })
  document.getElementById("deleteAppointmentModal").addEventListener("click", function (e) {
    if (e.target === this) closeDeleteAppointmentModal()
  })
}

// Open new appointment modal
function openNewAppointmentModal() {
  currentEditId = null
  document.getElementById("appointmentModalTitle").textContent = "Novo Agendamento"
  document.getElementById("appointmentForm").reset()
  if (selectedDate) {
    document.getElementById("appointmentDate").value = selectedDate
  }
  document.getElementById("appointmentModal").classList.add("active")
}

// Open edit appointment modal
function openEditAppointmentModal(id) {
  const appointment = appointments.find((apt) => apt.id === id)
  if (!appointment) return

  currentEditId = id
  document.getElementById("appointmentModalTitle").textContent = "Editar Agendamento"
  document.getElementById("appointmentId").value = id
  document.getElementById("appointmentClient").value = appointment.clientId
  document.getElementById("appointmentService").value = appointment.service
  document.getElementById("appointmentDate").value = appointment.date
  document.getElementById("appointmentTime").value = appointment.time
  document.getElementById("appointmentNotes").value = appointment.notes

  document.getElementById("appointmentModal").classList.add("active")
}

// Close appointment modal
function closeAppointmentModal() {
  document.getElementById("appointmentModal").classList.remove("active")
  currentEditId = null
}

// Handle appointment submit
function handleAppointmentSubmit(e) {
  e.preventDefault()

  const clientId = Number.parseInt(document.getElementById("appointmentClient").value)
  const client = clients.find((c) => c.id === clientId)

  const appointmentData = {
    clientId,
    clientName: client.name,
    service: document.getElementById("appointmentService").value,
    date: document.getElementById("appointmentDate").value,
    time: document.getElementById("appointmentTime").value,
    duration: 60, // Default duration
    notes: document.getElementById("appointmentNotes").value,
  }

  if (currentEditId) {
    // Edit existing
    const index = appointments.findIndex((apt) => apt.id === currentEditId)
    appointments[index] = { ...appointments[index], ...appointmentData }
  } else {
    // Create new
    const newId = Math.max(...appointments.map((apt) => apt.id), 0) + 1
    appointments.push({ id: newId, ...appointmentData })
  }

  renderCalendar()
  renderAppointments()
  updateStats()
  closeAppointmentModal()
}

// Open delete appointment modal
function openDeleteAppointmentModal(id) {
  const appointment = appointments.find((apt) => apt.id === id)
  if (!appointment) return

  currentDeleteId = id
  document.getElementById("deleteAppointmentInfo").textContent = `${appointment.clientName} - ${appointment.service}`
  document.getElementById("deleteAppointmentModal").classList.add("active")
}

// Close delete appointment modal
function closeDeleteAppointmentModal() {
  document.getElementById("deleteAppointmentModal").classList.remove("active")
  currentDeleteId = null
}

// Handle delete appointment
function handleDeleteAppointment() {
  if (currentDeleteId === null) return

  appointments = appointments.filter((apt) => apt.id !== currentDeleteId)

  renderCalendar()
  renderAppointments()
  updateStats()
  closeDeleteAppointmentModal()
}
