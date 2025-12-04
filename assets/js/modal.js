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