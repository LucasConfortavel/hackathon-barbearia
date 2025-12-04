// const currentDate = new Date()
// let selectedDate = null
// let currentEditId = null
// let currentDeleteId = null

// Initialize
// document.addEventListener("DOMContentLoaded", () => {
//   renderCalendar()
// })

// Render calendar
// function renderCalendar() {
//   const calendarGrid = document.getElementById("calendarGrid")
//   const currentMonth = document.getElementById("currentMonth")

//   const year = currentDate.getFullYear()
//   const month = currentDate.getMonth()

//   currentMonth.textContent = new Intl.DateTimeFormat("pt-BR", {
//     month: "long",
//     year: "numeric",
//   }).format(currentDate)

//   const firstDay = new Date(year, month, 1).getDay()
//   const daysInMonth = new Date(year, month + 1, 0).getDate()
//   const daysInPrevMonth = new Date(year, month, 0).getDate()

//   let html = '<div class="calendar-weekdays">'
//   const weekdays = ["Dom", "Seg", "Ter", "Qua", "Qui", "Sex", "Sáb"]
//   weekdays.forEach((day) => {
//     html += `<div class="calendar-weekday">${day}</div>`
//   })
//   html += '</div><div class="calendar-days">'

//   // Dias do mês anterior
//   for (let i = firstDay - 1; i >= 0; i--) {
//     const day = daysInPrevMonth - i
//     html += `<div class="calendar-day other-month">${day}</div>`
//   }

//   // Dias do mês atual
//   const today = new Date()
//   for (let day = 1; day <= daysInMonth; day++) {
//     const date = new Date(year, month, day)
//     const dateStr = date.toISOString().split("T")[0]

//     const isToday =
//       day === today.getDate() &&
//       month === today.getMonth() &&
//       year === today.getFullYear()

//     let classes = "calendar-day"
//     if (isToday) classes += " today"

//     html += `<div class="${classes}" data-date="${dateStr}">${day}</div>`
//   }

//   // Dias do próximo mês
//   const totalCells = firstDay + daysInMonth
//   const remainingCells = totalCells % 7 === 0 ? 0 : 7 - (totalCells % 7)
//   for (let i = 1; i <= remainingCells; i++) {
//     html += `<div class="calendar-day other-month">${i}</div>`
//   }

//   html += "</div>"
//   calendarGrid.innerHTML = html
// }


// Select date
function selectDate(dateStr) {
  selectedDate = dateStr
  renderCalendar()
  renderAppointments()
}


