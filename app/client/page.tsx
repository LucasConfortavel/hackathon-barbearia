"use client"

import { ClientLayout } from "@/components/client-layout"
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card"
import { Button } from "@/components/ui/button"
import { Calendar, Clock, TrendingUp, ChevronRight } from "lucide-react"
import { useRouter } from "next/navigation"
import { useEffect, useState } from "react"

export default function ClientDashboard() {
  const router = useRouter()
  const [appointments, setAppointments] = useState([])
  const [stats, setStats] = useState({
    total: 0,
    upcoming: 0,
    completed: 0,
  })
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    fetchData()
  }, [])

  const fetchData = async () => {
    try {
      const response = await fetch("http://localhost:8000/api/appointments.php?action=list", {
        credentials: "include",
      })

      if (response.ok) {
        const data = await response.json()
        if (data.success) {
          setAppointments(data.appointments.slice(0, 3))

          const total = data.appointments.length
          const upcoming = data.appointments.filter(
            (apt: any) => apt.status === "confirmed" || apt.status === "pending",
          ).length
          const completed = data.appointments.filter((apt: any) => apt.status === "completed").length

          setStats({ total, upcoming, completed })
        }
      }
    } catch (error) {
      console.error("Error fetching data:", error)
    } finally {
      setLoading(false)
    }
  }

  return (
    <ClientLayout>
      <div className="space-y-8 animate-fade-in">
        {/* Header */}
        <div>
          <h1 className="text-3xl font-bold mb-2">Dashboard</h1>
          <p className="text-muted-foreground">Bem-vindo de volta! Aqui está um resumo da sua conta.</p>
        </div>

        {/* Stats */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
          <Card className="glass-effect">
            <CardContent className="pt-6">
              <div className="flex items-center justify-between">
                <div>
                  <p className="text-sm text-muted-foreground">Total de Agendamentos</p>
                  <h3 className="text-3xl font-bold mt-2">{stats.total}</h3>
                </div>
                <div className="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center">
                  <Calendar className="w-6 h-6 text-primary" />
                </div>
              </div>
            </CardContent>
          </Card>

          <Card className="glass-effect">
            <CardContent className="pt-6">
              <div className="flex items-center justify-between">
                <div>
                  <p className="text-sm text-muted-foreground">Próximos</p>
                  <h3 className="text-3xl font-bold mt-2">{stats.upcoming}</h3>
                </div>
                <div className="w-12 h-12 rounded-full bg-info/10 flex items-center justify-center">
                  <Clock className="w-6 h-6 text-info" />
                </div>
              </div>
            </CardContent>
          </Card>

          <Card className="glass-effect">
            <CardContent className="pt-6">
              <div className="flex items-center justify-between">
                <div>
                  <p className="text-sm text-muted-foreground">Concluídos</p>
                  <h3 className="text-3xl font-bold mt-2">{stats.completed}</h3>
                </div>
                <div className="w-12 h-12 rounded-full bg-success/10 flex items-center justify-center">
                  <TrendingUp className="w-6 h-6 text-success" />
                </div>
              </div>
            </CardContent>
          </Card>
        </div>

        {/* Quick Actions */}
        <Card className="glass-effect">
          <CardHeader>
            <CardTitle>Ações Rápidas</CardTitle>
            <CardDescription>O que você gostaria de fazer hoje?</CardDescription>
          </CardHeader>
          <CardContent>
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              <Button
                size="lg"
                className="gradient-gold text-primary-foreground justify-between h-auto py-4"
                onClick={() => router.push("/client/appointments/new")}
              >
                <div className="flex items-center gap-3">
                  <Calendar className="w-5 h-5" />
                  <div className="text-left">
                    <div className="font-semibold">Novo Agendamento</div>
                    <div className="text-xs opacity-80">Agende seu próximo corte</div>
                  </div>
                </div>
                <ChevronRight className="w-5 h-5" />
              </Button>

              <Button
                size="lg"
                variant="outline"
                className="justify-between h-auto py-4 bg-transparent"
                onClick={() => router.push("/client/appointments")}
              >
                <div className="flex items-center gap-3">
                  <Clock className="w-5 h-5" />
                  <div className="text-left">
                    <div className="font-semibold">Ver Agendamentos</div>
                    <div className="text-xs text-muted-foreground">Histórico completo</div>
                  </div>
                </div>
                <ChevronRight className="w-5 h-5" />
              </Button>
            </div>
          </CardContent>
        </Card>

        {/* Recent Appointments */}
        <Card className="glass-effect">
          <CardHeader className="flex flex-row items-center justify-between">
            <div>
              <CardTitle>Agendamentos Recentes</CardTitle>
              <CardDescription>Seus últimos agendamentos</CardDescription>
            </div>
            <Button variant="ghost" size="sm" onClick={() => router.push("/client/appointments")}>
              Ver todos
              <ChevronRight className="ml-2 w-4 h-4" />
            </Button>
          </CardHeader>
          <CardContent>
            {loading ? (
              <div className="text-center py-8">
                <div className="animate-spin w-8 h-8 border-2 border-primary border-t-transparent rounded-full mx-auto" />
              </div>
            ) : appointments.length > 0 ? (
              <div className="space-y-4">
                {appointments.map((appointment: any) => (
                  <div
                    key={appointment.id}
                    className="flex items-center justify-between p-4 rounded-lg bg-muted/30 hover:bg-muted/50 transition-colors"
                  >
                    <div className="flex items-center gap-4">
                      <div className="w-12 h-12 rounded-full gradient-gold flex items-center justify-center">
                        <Calendar className="w-6 h-6 text-primary-foreground" />
                      </div>
                      <div>
                        <p className="font-semibold">{appointment.service_name}</p>
                        <p className="text-sm text-muted-foreground">
                          {appointment.barber_name} •{" "}
                          {new Date(appointment.appointment_date).toLocaleDateString("pt-BR")} às{" "}
                          {appointment.appointment_time.slice(0, 5)}
                        </p>
                      </div>
                    </div>
                    <div className="flex items-center gap-3">
                      <span
                        className={`text-xs px-3 py-1 rounded-full ${
                          appointment.status === "confirmed"
                            ? "bg-success/20 text-success"
                            : appointment.status === "completed"
                              ? "bg-info/20 text-info"
                              : appointment.status === "cancelled"
                                ? "bg-destructive/20 text-destructive"
                                : "bg-warning/20 text-warning"
                        }`}
                      >
                        {appointment.status === "confirmed"
                          ? "Confirmado"
                          : appointment.status === "completed"
                            ? "Concluído"
                            : appointment.status === "cancelled"
                              ? "Cancelado"
                              : "Pendente"}
                      </span>
                    </div>
                  </div>
                ))}
              </div>
            ) : (
              <div className="text-center py-8">
                <Calendar className="w-12 h-12 mx-auto text-muted-foreground mb-4" />
                <p className="text-muted-foreground">Você ainda não tem agendamentos</p>
                <Button
                  className="mt-4 gradient-gold text-primary-foreground"
                  onClick={() => router.push("/client/appointments/new")}
                >
                  Fazer primeiro agendamento
                </Button>
              </div>
            )}
          </CardContent>
        </Card>
      </div>
    </ClientLayout>
  )
}
