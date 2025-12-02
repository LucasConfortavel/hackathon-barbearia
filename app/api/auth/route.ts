import { type NextRequest, NextResponse } from "next/server"
import { cookies } from "next/headers"

// Mock database - In production, this would be a real database
const users = new Map([
  [
    "admin@barber.com",
    {
      id: 1,
      name: "Administrador",
      email: "admin@barber.com",
      password: "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi", // password
      role: "admin",
      phone: "(11) 99999-9999",
      avatar: "/admin-avatar.png",
    },
  ],
  [
    "barbeiro@barber.com",
    {
      id: 2,
      name: "João Silva",
      email: "barbeiro@barber.com",
      password: "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi", // password
      role: "barber",
      phone: "(11) 98888-8888",
      avatar: "/barber-avatar.jpg",
      specialty: "Cortes clássicos e modernos",
    },
  ],
  [
    "cliente@barber.com",
    {
      id: 3,
      name: "Carlos Santos",
      email: "cliente@barber.com",
      password: "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi", // password
      role: "client",
      phone: "(11) 97777-7777",
      avatar: "/professional-client-avatar.png",
    },
  ],
])

// Simple session storage - In production, use proper session management
const sessions = new Map<string, any>()

function generateToken(): string {
  return Math.random().toString(36).substring(2) + Date.now().toString(36)
}

export async function GET(request: NextRequest) {
  const cookieStore = await cookies()
  const token = cookieStore.get("auth_token")?.value

  if (!token || !sessions.has(token)) {
    return NextResponse.json({ success: false, message: "Não autenticado" }, { status: 401 })
  }

  const user = sessions.get(token)
  return NextResponse.json({ success: true, user })
}

export async function POST(request: NextRequest) {
  const body = await request.json()
  const { action, email, password, name, phone } = body

  if (action === "login") {
    const user = users.get(email)

    if (!user || password !== "password") {
      // Simplified password check for demo
      return NextResponse.json(
        {
          success: false,
          message: "Email ou senha inválidos",
        },
        { status: 401 },
      )
    }

    const token = generateToken()
    const userData = { ...user }
    delete userData.password
    sessions.set(token, userData)

    const response = NextResponse.json({ success: true, user: userData })
    response.cookies.set("auth_token", token, {
      httpOnly: true,
      secure: process.env.NODE_ENV === "production",
      sameSite: "lax",
      maxAge: 60 * 60 * 24 * 7, // 7 days
    })

    return response
  }

  if (action === "register") {
    if (users.has(email)) {
      return NextResponse.json(
        {
          success: false,
          message: "Email já cadastrado",
        },
        { status: 400 },
      )
    }

    const newUser = {
      id: users.size + 1,
      name,
      email,
      password: "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi",
      role: "client" as const,
      phone,
      avatar: "/diverse-user-avatars.png",
    }

    users.set(email, newUser)

    const token = generateToken()
    const userData = { ...newUser }
    delete userData.password
    sessions.set(token, userData)

    const response = NextResponse.json({ success: true, user: userData })
    response.cookies.set("auth_token", token, {
      httpOnly: true,
      secure: process.env.NODE_ENV === "production",
      sameSite: "lax",
      maxAge: 60 * 60 * 24 * 7,
    })

    return response
  }

  if (action === "logout") {
    const cookieStore = await cookies()
    const token = cookieStore.get("auth_token")?.value

    if (token) {
      sessions.delete(token)
    }

    const response = NextResponse.json({ success: true })
    response.cookies.delete("auth_token")

    return response
  }

  return NextResponse.json({ success: false, message: "Ação inválida" }, { status: 400 })
}

export async function PUT(request: NextRequest) {
  const cookieStore = await cookies()
  const token = cookieStore.get("auth_token")?.value

  if (!token || !sessions.has(token)) {
    return NextResponse.json({ success: false, message: "Não autenticado" }, { status: 401 })
  }

  const body = await request.json()
  const currentUser = sessions.get(token)

  const updatedUser = {
    ...currentUser,
    ...body,
    id: currentUser.id,
    email: currentUser.email,
    role: currentUser.role,
  }

  sessions.set(token, updatedUser)

  if (users.has(currentUser.email)) {
    const user = users.get(currentUser.email)!
    users.set(currentUser.email, { ...user, ...body })
  }

  return NextResponse.json({ success: true, user: updatedUser })
}
