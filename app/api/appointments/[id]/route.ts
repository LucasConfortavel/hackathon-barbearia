import { type NextRequest, NextResponse } from "next/server"
import { cookies } from "next/headers"

// Mock appointments - shared reference
const appointments = new Map()

export async function PUT(request: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  const cookieStore = await cookies()
  const token = cookieStore.get("auth_token")?.value

  if (!token) {
    return NextResponse.json({ success: false, message: "Não autenticado" }, { status: 401 })
  }

  const { id } = await params
  const appointmentId = Number.parseInt(id)
  const body = await request.json()

  if (!appointments.has(appointmentId)) {
    return NextResponse.json({ success: false, message: "Agendamento não encontrado" }, { status: 404 })
  }

  const appointment = appointments.get(appointmentId)
  const updatedAppointment = { ...appointment, ...body }
  appointments.set(appointmentId, updatedAppointment)

  return NextResponse.json({ success: true, appointment: updatedAppointment })
}

export async function DELETE(request: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  const cookieStore = await cookies()
  const token = cookieStore.get("auth_token")?.value

  if (!token) {
    return NextResponse.json({ success: false, message: "Não autenticado" }, { status: 401 })
  }

  const { id } = await params
  const appointmentId = Number.parseInt(id)

  if (!appointments.has(appointmentId)) {
    return NextResponse.json({ success: false, message: "Agendamento não encontrado" }, { status: 404 })
  }

  appointments.delete(appointmentId)

  return NextResponse.json({ success: true })
}
