import { NextResponse } from "next/server"

// Mock barbers data
const barbers = [
  {
    id: 1,
    name: "João Silva",
    email: "joao@barber.com",
    phone: "(11) 98888-8888",
    specialty: "Cortes clássicos e modernos",
    avatar: "/barber-jo-o-silva.jpg",
    rating: 4.8,
    total_reviews: 127,
    total_appointments: 450,
  },
  {
    id: 2,
    name: "Pedro Costa",
    email: "pedro@barber.com",
    phone: "(11) 97777-7777",
    specialty: "Barbas e degradês",
    avatar: "/barber-pedro-costa.jpg",
    rating: 4.9,
    total_reviews: 95,
    total_appointments: 320,
  },
  {
    id: 3,
    name: "Lucas Oliveira",
    email: "lucas@barber.com",
    phone: "(11) 96666-6666",
    specialty: "Cortes estilizados",
    avatar: "/barber-lucas-oliveira.jpg",
    rating: 4.7,
    total_reviews: 78,
    total_appointments: 280,
  },
]

export async function GET() {
  return NextResponse.json({ success: true, barbers })
}
