"use client"

import { BarberLayout } from "@/components/barber-layout"
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card"
import { Calendar, TrendingUp, DollarSign, User } from "lucide-react"
import { useEffect, useState } from "react"
import { useAuth } from "@/contexts/auth-context"

export default function BarberDashboard() {
  const { user } = useAuth()
  const [stats, setStats] = useState<any>(null)
  const [todayAppointments, setTodayAppointments] = useState([])
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    fetchData()
  }, [])

  const fetchData = async () => {
    try {
      const today = new Date().toISOString().split("T")[0]
      const response = await fetch(`http://localhost:8000/api/appointments.php?action=list&date=${today}`, {
        credentials: "include",
      })

      if (response.ok) {
        const data = await response.json()
        if (data.success) {
          setTodayAppointments(data.appointments)

          const total = data.appointments.length
          const completed = data.appointments.filter((apt: any) => apt.status === "completed").length
          const revenue = data.appointments
            .filter((apt: any) => apt.status === "completed")
            .reduce((sum: number, apt: any) => sum + Number.parseFloat(apt.price), 0)

          setStats({ total, completed, revenue })
        }
      }
    } catch (error) {
      console.error("Error fetching data:", error)
    } finally {
      setLoading(false)
    }
  }

  return (
    <BarberLayout>
      <div className="space-y-8 animate-fade-in">
        <div>
          <h1 className="text-3xl font-bold mb-2">Dashboard</h1>
          <p className="text-muted-foreground">Olá, {user?.name}! Aqui está um resumo do seu dia.</p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
          <Card className="glass-effect">
            <CardContent className="pt-6">
              <div className="flex items-center justify-between">
                <div>
                  <p className="text-sm text-muted-foreground">Agendamentos Hoje</p>
                  <h3 className="text-3xl font-bold mt-2">{stats?.total || 0}</h3>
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
                  <p className="text-sm text-muted-foreground">Concluídos</p>
                  <h3 className="text-3xl font-bold mt-2">{stats?.completed || 0}</h3>
                </div>
                <div className="w-12 h-12 rounded-full bg-success/10 flex items-center justify-center">
                  <TrendingUp className="w-6 h-6 text-success" />
                </div>
              </div>
            </CardContent>
          </Card>

          <Card className="glass-effect">
            <CardContent className="pt-6">
              <div className="flex items-center justify-between">
                <div>
                  <p className="text-sm text-muted-foreground">Faturamento Hoje</p>
                  <h3 className="text-3xl font-bold mt-2">R$ {stats?.revenue?.toFixed(2) || "0.00"}</h3>
                </div>
                <div className="w-12 h-12 rounded-full bg-info/10 flex items-center justify-center">
                  <DollarSign className="w-6 h-6 text-info" />
                </div>
              </div>
            </CardContent>
          </Card>
        </div>

        <Card className="glass-effect">
          <CardHeader>
            <CardTitle>Agendamentos de Hoje</CardTitle>
            <CardDescription>Seus atendimentos programados</CardDescription>
          </CardHeader>
          <CardContent>
            {loading ? (
              <div className="text-center py-8">
                <div className="animate-spin w-8 h-8 border-2 border-primary border-t-transparent rounded-full mx-auto" />
              </div>
            ) : todayAppointments.length > 0 ? (
              <div className="space-y-4">
                {todayAppointments.map((appointment: any) => (
                  <div key={appointment.id} className="flex items-center justify-between p-4 rounded-lg bg-muted/30">
                    <div className="flex items-center gap-4">
                      <div className="w-12 h-12 rounded-full gradient-gold flex items-center justify-center">
                        <User className="w-6 h-6 text-primary-foreground" />
                      </div>
                      <div>
                        <p className="font-semibold">{appointment.client_name}</p>
                        <p className="text-sm text-muted-foreground">
                          {appointment.service_name} • {appointment.appointment_time.slice(0, 5)}
                        </p>
                      </div>
                    </div>
                    <div className="flex items-center gap-3">
                      <span
                        className={`text-xs px-3 py-1 rounded-full ${
                          appointment.status === "completed"
                            ? "bg-success/20 text-success"
                            : appointment.status === "confirmed"
                              ? "bg-info/20 text-info"
                              : "bg-warning/20 text-warning"
                        }`}
                      >
                        {appointment.status === "completed"
                          ? "Concluído"
                          : appointment.status === "confirmed"
                            ? "Confirmado"
                            : "Pendente"}
                      </span>
                      <span className="font-bold text-primary">
                        R$ {Number.parseFloat(appointment.price).toFixed(2)}
                      </span>
                    </div>
                  </div>
                ))}
              </div>
            ) : (
              <div className="text-center py-8">
                <Calendar className="w-12 h-12 mx-auto text-muted-foreground mb-4" />
                <p className="text-muted-foreground">Nenhum agendamento para hoje</p>
              </div>
            )}
          </CardContent>
        </Card>
      </div>
    </BarberLayout>
  )
}
