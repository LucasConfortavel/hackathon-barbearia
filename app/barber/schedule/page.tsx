"use client"

import { BarberLayout } from "@/components/barber-layout"
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import { Button } from "@/components/ui/button"
import { Calendar, User, Clock, Check, X } from "lucide-react"
import { useEffect, useState } from "react"
import { useToast } from "@/hooks/use-toast"

export default function SchedulePage() {
  const { toast } = useToast()
  const [appointments, setAppointments] = useState([])
  const [selectedDate, setSelectedDate] = useState(new Date().toISOString().split("T")[0])
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    fetchAppointments()
  }, [selectedDate])

  const fetchAppointments = async () => {
    setLoading(true)
    try {
      const response = await fetch(`http://localhost:8000/api/appointments.php?action=list&date=${selectedDate}`, {
        credentials: "include",
      })

      if (response.ok) {
        const data = await response.json()
        if (data.success) {
          setAppointments(data.appointments)
        }
      }
    } catch (error) {
      console.error("Error fetching appointments:", error)
    } finally {
      setLoading(false)
    }
  }

  const handleComplete = async (id: number) => {
    try {
      const response = await fetch(`http://localhost:8000/api/appointments.php?action=complete&id=${id}`, {
        method: "POST",
        credentials: "include",
      })

      const data = await response.json()

      if (data.success) {
        toast({ title: "Sucesso", description: "Atendimento marcado como concluído" })
        fetchAppointments()
      } else {
        toast({ title: "Erro", description: data.message, variant: "destructive" })
      }
    } catch (error) {
      toast({ title: "Erro", description: "Erro ao completar atendimento", variant: "destructive" })
    }
  }

  const handleCancel = async (id: number) => {
    try {
      const response = await fetch("http://localhost:8000/api/appointments.php?action=cancel", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "include",
        body: JSON.stringify({ id, reason: "Cancelado pelo barbeiro" }),
      })

      const data = await response.json()

      if (data.success) {
        toast({ title: "Cancelado", description: "Agendamento cancelado" })
        fetchAppointments()
      } else {
        toast({ title: "Erro", description: data.message, variant: "destructive" })
      }
    } catch (error) {
      toast({ title: "Erro", description: "Erro ao cancelar", variant: "destructive" })
    }
  }

  return (
    <BarberLayout>
      <div className="space-y-6 animate-fade-in">
        <div>
          <h1 className="text-3xl font-bold mb-2">Minha Agenda</h1>
          <p className="text-muted-foreground">Gerencie seus atendimentos</p>
        </div>

        <Card className="glass-effect">
          <CardHeader>
            <div className="flex items-center justify-between">
              <CardTitle>Selecione a Data</CardTitle>
              <input
                type="date"
                value={selectedDate}
                onChange={(e) => setSelectedDate(e.target.value)}
                className="px-4 py-2 rounded-md border border-input bg-background"
              />
            </div>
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
                    className="flex flex-col md:flex-row md:items-center md:justify-between gap-4 p-4 rounded-lg bg-muted/30"
                  >
                    <div className="flex items-center gap-4">
                      <div className="w-14 h-14 rounded-full gradient-gold flex items-center justify-center flex-shrink-0">
                        <User className="w-7 h-7 text-primary-foreground" />
                      </div>
                      <div>
                        <h3 className="font-semibold text-lg">{appointment.client_name}</h3>
                        <p className="text-sm text-muted-foreground">{appointment.service_name}</p>
                        <div className="flex items-center gap-4 mt-1 text-sm text-muted-foreground">
                          <div className="flex items-center gap-1">
                            <Clock className="w-4 h-4" />
                            <span>{appointment.appointment_time.slice(0, 5)}</span>
                          </div>
                          <span>•</span>
                          <span>{appointment.duration} min</span>
                          <span>•</span>
                          <span className="font-semibold text-primary">
                            R$ {Number.parseFloat(appointment.price).toFixed(2)}
                          </span>
                        </div>
                      </div>
                    </div>
                    <div className="flex gap-2">
                      {appointment.status === "confirmed" && (
                        <>
                          <Button
                            size="sm"
                            onClick={() => handleComplete(appointment.id)}
                            className="gradient-gold text-primary-foreground"
                          >
                            <Check className="mr-2 w-4 h-4" />
                            Concluir
                          </Button>
                          <Button size="sm" variant="destructive" onClick={() => handleCancel(appointment.id)}>
                            <X className="mr-2 w-4 h-4" />
                            Cancelar
                          </Button>
                        </>
                      )}
                      {appointment.status === "completed" && (
                        <span className="px-4 py-2 rounded bg-success/20 text-success text-sm">Concluído</span>
                      )}
                      {appointment.status === "cancelled" && (
                        <span className="px-4 py-2 rounded bg-destructive/20 text-destructive text-sm">Cancelado</span>
                      )}
                    </div>
                  </div>
                ))}
              </div>
            ) : (
              <div className="text-center py-8">
                <Calendar className="w-12 h-12 mx-auto text-muted-foreground mb-4" />
                <p className="text-muted-foreground">Nenhum agendamento nesta data</p>
              </div>
            )}
          </CardContent>
        </Card>
      </div>
    </BarberLayout>
  )
}
