const currentDate = new Date()
let selectedDate = null
let currentEditId = null
let currentDeleteId = null

// Initialize
document.addEventListener("DOMContentLoaded", () => {
  renderCalendar()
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

  // Dias do mês anterior
  for (let i = firstDay - 1; i >= 0; i--) {
    const day = daysInPrevMonth - i
    html += `<div class="calendar-day other-month">${day}</div>`
  }

  // Dias do mês atual
  const today = new Date()
  for (let day = 1; day <= daysInMonth; day++) {
    const date = new Date(year, month, day)
    const dateStr = date.toISOString().split("T")[0]

    const isToday =
      day === today.getDate() &&
      month === today.getMonth() &&
      year === today.getFullYear()

    let classes = "calendar-day"
    if (isToday) classes += " today"

    html += `<div class="${classes}" data-date="${dateStr}">${day}</div>`
  }

  // Dias do próximo mês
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
