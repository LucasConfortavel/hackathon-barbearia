"use client"

import type React from "react"

import { ClientLayout } from "@/components/client-layout"
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card"
import { Button } from "@/components/ui/button"
import { Label } from "@/components/ui/label"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select"
import { Textarea } from "@/components/ui/textarea"
import { Calendar, Clock, User, ArrowLeft } from "lucide-react"
import { useRouter } from "next/navigation"
import { useEffect, useState } from "react"
import { useToast } from "@/hooks/use-toast"

export default function NewAppointmentPage() {
  const router = useRouter()
  const { toast } = useToast()
  const [services, setServices] = useState([])
  const [barbers, setBarbers] = useState([])
  const [formData, setFormData] = useState({
    service_id: "",
    barber_id: "",
    appointment_date: "",
    appointment_time: "",
    notes: "",
  })
  const [loading, setLoading] = useState(false)

  useEffect(() => {
    fetchData()
  }, [])

  const fetchData = async () => {
    try {
      const [servicesRes, barbersRes] = await Promise.all([
        fetch("http://localhost:8000/api/services.php?action=list&active=true", { credentials: "include" }),
        fetch("http://localhost:8000/api/barbers.php?action=list&available=true", { credentials: "include" }),
      ])

      const [servicesData, barbersData] = await Promise.all([servicesRes.json(), barbersRes.json()])

      if (servicesData.success) setServices(servicesData.services)
      if (barbersData.success) setBarbers(barbersData.barbers)
    } catch (error) {
      console.error("Error fetching data:", error)
    }
  }

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    setLoading(true)

    try {
      const response = await fetch("http://localhost:8000/api/appointments.php?action=create", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "include",
        body: JSON.stringify(formData),
      })

      const data = await response.json()

      if (data.success) {
        toast({ title: "Agendamento criado", description: "Seu agendamento foi confirmado com sucesso!" })
        router.push("/client/appointments")
      } else {
        toast({ title: "Erro", description: data.message, variant: "destructive" })
      }
    } catch (error) {
      toast({ title: "Erro", description: "Erro ao criar agendamento", variant: "destructive" })
    } finally {
      setLoading(false)
    }
  }

  const selectedService = services.find((s: any) => s.id === Number.parseInt(formData.service_id))
  const selectedBarber = barbers.find((b: any) => b.id === Number.parseInt(formData.barber_id))

  const generateTimeSlots = () => {
    const slots = []
    for (let hour = 9; hour <= 18; hour++) {
      for (let minute = 0; minute < 60; minute += 30) {
        slots.push(`${hour.toString().padStart(2, "0")}:${minute.toString().padStart(2, "0")}`)
      }
    }
    return slots
  }

  return (
    <ClientLayout>
      <div className="max-w-3xl mx-auto space-y-6 animate-fade-in">
        <Button variant="ghost" onClick={() => router.back()}>
          <ArrowLeft className="mr-2 w-4 h-4" />
          Voltar
        </Button>

        <div>
          <h1 className="text-3xl font-bold mb-2">Novo Agendamento</h1>
          <p className="text-muted-foreground">Preencha os dados para agendar seu serviço</p>
        </div>

        <form onSubmit={handleSubmit} className="space-y-6">
          <Card className="glass-effect">
            <CardHeader>
              <CardTitle>Informações do Agendamento</CardTitle>
              <CardDescription>Escolha o serviço, barbeiro e horário desejado</CardDescription>
            </CardHeader>
            <CardContent className="space-y-4">
              <div className="space-y-2">
                <Label>Serviço</Label>
                <Select
                  value={formData.service_id}
                  onValueChange={(value) => setFormData({ ...formData, service_id: value })}
                >
                  <SelectTrigger>
                    <SelectValue placeholder="Selecione um serviço" />
                  </SelectTrigger>
                  <SelectContent>
                    {services.map((service: any) => (
                      <SelectItem key={service.id} value={service.id.toString()}>
                        {service.name} - R$ {Number.parseFloat(service.price).toFixed(2)} ({service.duration} min)
                      </SelectItem>
                    ))}
                  </SelectContent>
                </Select>
              </div>

              <div className="space-y-2">
                <Label>Barbeiro</Label>
                <Select
                  value={formData.barber_id}
                  onValueChange={(value) => setFormData({ ...formData, barber_id: value })}
                >
                  <SelectTrigger>
                    <SelectValue placeholder="Selecione um barbeiro" />
                  </SelectTrigger>
                  <SelectContent>
                    {barbers.map((barber: any) => (
                      <SelectItem key={barber.id} value={barber.id.toString()}>
                        {barber.name} - ⭐ {Number.parseFloat(barber.average_rating).toFixed(1)} ({barber.total_ratings}{" "}
                        avaliações)
                      </SelectItem>
                    ))}
                  </SelectContent>
                </Select>
              </div>

              <div className="grid md:grid-cols-2 gap-4">
                <div className="space-y-2">
                  <Label>Data</Label>
                  <input
                    type="date"
                    value={formData.appointment_date}
                    onChange={(e) => setFormData({ ...formData, appointment_date: e.target.value })}
                    min={new Date().toISOString().split("T")[0]}
                    className="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                    required
                  />
                </div>

                <div className="space-y-2">
                  <Label>Horário</Label>
                  <Select
                    value={formData.appointment_time}
                    onValueChange={(value) => setFormData({ ...formData, appointment_time: value })}
                  >
                    <SelectTrigger>
                      <SelectValue placeholder="Selecione um horário" />
                    </SelectTrigger>
                    <SelectContent>
                      {generateTimeSlots().map((time) => (
                        <SelectItem key={time} value={time}>
                          {time}
                        </SelectItem>
                      ))}
                    </SelectContent>
                  </Select>
                </div>
              </div>

              <div className="space-y-2">
                <Label>Observações (opcional)</Label>
                <Textarea
                  value={formData.notes}
                  onChange={(e) => setFormData({ ...formData, notes: e.target.value })}
                  placeholder="Alguma observação especial?"
                  rows={3}
                />
              </div>
            </CardContent>
          </Card>

          {(selectedService || selectedBarber) && (
            <Card className="glass-effect border-primary/50">
              <CardHeader>
                <CardTitle>Resumo do Agendamento</CardTitle>
              </CardHeader>
              <CardContent className="space-y-3">
                {selectedService && (
                  <div className="flex items-center justify-between">
                    <div className="flex items-center gap-2">
                      <Calendar className="w-4 h-4 text-muted-foreground" />
                      <span className="text-sm">Serviço:</span>
                    </div>
                    <span className="font-semibold">{selectedService.name}</span>
                  </div>
                )}
                {selectedBarber && (
                  <div className="flex items-center justify-between">
                    <div className="flex items-center gap-2">
                      <User className="w-4 h-4 text-muted-foreground" />
                      <span className="text-sm">Barbeiro:</span>
                    </div>
                    <span className="font-semibold">{selectedBarber.name}</span>
                  </div>
                )}
                {formData.appointment_date && (
                  <div className="flex items-center justify-between">
                    <div className="flex items-center gap-2">
                      <Calendar className="w-4 h-4 text-muted-foreground" />
                      <span className="text-sm">Data:</span>
                    </div>
                    <span className="font-semibold">
                      {new Date(formData.appointment_date).toLocaleDateString("pt-BR")}
                    </span>
                  </div>
                )}
                {formData.appointment_time && (
                  <div className="flex items-center justify-between">
                    <div className="flex items-center gap-2">
                      <Clock className="w-4 h-4 text-muted-foreground" />
                      <span className="text-sm">Horário:</span>
                    </div>
                    <span className="font-semibold">{formData.appointment_time}</span>
                  </div>
                )}
                {selectedService && (
                  <div className="flex items-center justify-between pt-3 border-t border-border">
                    <span className="font-semibold">Total:</span>
                    <span className="text-2xl font-bold text-primary">
                      R$ {Number.parseFloat(selectedService.price).toFixed(2)}
                    </span>
                  </div>
                )}
              </CardContent>
            </Card>
          )}

          <div className="flex gap-4">
            <Button type="button" variant="outline" onClick={() => router.back()} className="flex-1">
              Cancelar
            </Button>
            <Button
              type="submit"
              disabled={
                loading ||
                !formData.service_id ||
                !formData.barber_id ||
                !formData.appointment_date ||
                !formData.appointment_time
              }
              className="flex-1 gradient-gold text-primary-foreground"
            >
              {loading ? "Agendando..." : "Confirmar Agendamento"}
            </Button>
          </div>
        </form>
      </div>
    </ClientLayout>
  )
}
