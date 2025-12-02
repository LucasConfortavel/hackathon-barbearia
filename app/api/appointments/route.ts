import { type NextRequest, NextResponse } from "next/server"
import { cookies } from "next/headers"

// Mock appointments data
const appointments = new Map([
  [
    1,
    {
      id: 1,
      client_id: 3,
      client_name: "Carlos Santos",
      barber_id: 1,
      barber_name: "João Silva",
      service_id: 2,
      service_name: "Corte + Barba",
      date: "2024-01-20",
      time: "14:00",
      status: "confirmed",
      price: 70.0,
      created_at: "2024-01-15T10:30:00Z",
    },
  ],
  [
    2,
    {
      id: 2,
      client_id: 3,
      client_name: "Carlos Santos",
      barber_id: 2,
      barber_name: "Pedro Costa",
      service_id: 1,
      service_name: "Corte Tradicional",
      date: "2024-01-10",
      time: "10:00",
      status: "completed",
      price: 45.0,
      created_at: "2024-01-08T15:20:00Z",
    },
  ],
])

let nextId = 3

export async function GET(request: NextRequest) {
  const cookieStore = await cookies()
  const token = cookieStore.get("auth_token")?.value

  if (!token) {
    return NextResponse.json({ success: false, message: "Não autenticado" }, { status: 401 })
  }

  const appointmentsList = Array.from(appointments.values())
  return NextResponse.json({ success: true, appointments: appointmentsList })
}

export async function POST(request: NextRequest) {
  const cookieStore = await cookies()
  const token = cookieStore.get("auth_token")?.value

  if (!token) {
    return NextResponse.json({ success: false, message: "Não autenticado" }, { status: 401 })
  }

  const body = await request.json()

  const newAppointment = {
    id: nextId++,
    ...body,
    status: "pending",
    created_at: new Date().toISOString(),
  }

  appointments.set(newAppointment.id, newAppointment)

  return NextResponse.json({ success: true, appointment: newAppointment })
}
