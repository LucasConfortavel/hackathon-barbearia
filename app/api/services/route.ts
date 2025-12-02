import { NextResponse } from "next/server"

// Mock services data
const services = [
  {
    id: 1,
    name: "Corte Tradicional",
    description: "Corte clássico com tesoura e máquina",
    price: 45.0,
    duration: 30,
    image: "/classic-haircut.png",
  },
  {
    id: 2,
    name: "Corte + Barba",
    description: "Corte completo com design de barba",
    price: 70.0,
    duration: 50,
    image: "/haircut-and-beard.jpg",
  },
  {
    id: 3,
    name: "Barba",
    description: "Design e finalização de barba",
    price: 35.0,
    duration: 25,
    image: "/beard-grooming.jpg",
  },
  {
    id: 4,
    name: "Corte Premium",
    description: "Corte estilizado com produtos premium",
    price: 85.0,
    duration: 45,
    image: "/premium-haircut.jpg",
  },
  {
    id: 5,
    name: "Pigmentação",
    description: "Pigmentação de barba e cabelo",
    price: 120.0,
    duration: 60,
    image: "/hair-pigmentation.jpg",
  },
]

export async function GET() {
  return NextResponse.json({ success: true, services })
}
