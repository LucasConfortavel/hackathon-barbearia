"use client"

import { ClientLayout } from "@/components/client-layout"
import { Card, CardContent } from "@/components/ui/card"
import { Button } from "@/components/ui/button"
import { Calendar, Clock, User, X, Star, Plus } from "lucide-react"
import { useRouter } from "next/navigation"
import { useEffect, useState } from "react"
import { useToast } from "@/hooks/use-toast"
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from "@/components/ui/dialog"
import { Textarea } from "@/components/ui/textarea"
import { Label } from "@/components/ui/label"

export default function AppointmentsPage() {
  const router = useRouter()
  const { toast } = useToast()
  const [appointments, setAppointments] = useState([])
  const [loading, setLoading] = useState(true)
  const [cancelDialog, setCancelDialog] = useState<any>(null)
  const [reviewDialog, setReviewDialog] = useState<any>(null)
  const [cancelReason, setCancelReason] = useState("")
  const [rating, setRating] = useState(5)
  const [reviewComment, setReviewComment] = useState("")

  useEffect(() => {
    fetchAppointments()
  }, [])

  const fetchAppointments = async () => {
    try {
      const response = await fetch("http://localhost:8000/api/appointments.php?action=list", {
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

  const handleCancel = async () => {
    try {
      const response = await fetch("http://localhost:8000/api/appointments.php?action=cancel", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "include",
        body: JSON.stringify({ id: cancelDialog.id, reason: cancelReason }),
      })

      const data = await response.json()

      if (data.success) {
        toast({ title: "Agendamento cancelado", description: "Seu agendamento foi cancelado com sucesso." })
        fetchAppointments()
        setCancelDialog(null)
        setCancelReason("")
      } else {
        toast({ title: "Erro", description: data.message, variant: "destructive" })
      }
    } catch (error) {
      toast({ title: "Erro", description: "Erro ao cancelar agendamento", variant: "destructive" })
    }
  }

  const handleReview = async () => {
    try {
      const response = await fetch("http://localhost:8000/api/reviews.php?action=create", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "include",
        body: JSON.stringify({
          appointment_id: reviewDialog.id,
          barber_id: reviewDialog.barber_id,
          rating,
          comment: reviewComment,
        }),
      })

      const data = await response.json()

      if (data.success) {
        toast({ title: "Avaliação enviada", description: "Obrigado pelo seu feedback!" })
        setReviewDialog(null)
        setRating(5)
        setReviewComment("")
      } else {
        toast({ title: "Erro", description: data.message, variant: "destructive" })
      }
    } catch (error) {
      toast({ title: "Erro", description: "Erro ao enviar avaliação", variant: "destructive" })
    }
  }

  const getStatusColor = (status: string) => {
    switch (status) {
      case "confirmed":
        return "bg-success/20 text-success"
      case "completed":
        return "bg-info/20 text-info"
      case "cancelled":
        return "bg-destructive/20 text-destructive"
      default:
        return "bg-warning/20 text-warning"
    }
  }

  const getStatusText = (status: string) => {
    switch (status) {
      case "confirmed":
        return "Confirmado"
      case "completed":
        return "Concluído"
      case "cancelled":
        return "Cancelado"
      default:
        return "Pendente"
    }
  }

  return (
    <ClientLayout>
      <div className="space-y-8 animate-fade-in">
        <div className="flex items-center justify-between">
          <div>
            <h1 className="text-3xl font-bold mb-2">Meus Agendamentos</h1>
            <p className="text-muted-foreground">Gerencie todos os seus agendamentos</p>
          </div>
          <Button
            className="gradient-gold text-primary-foreground"
            onClick={() => router.push("/client/appointments/new")}
          >
            <Plus className="mr-2 w-5 h-5" />
            Novo Agendamento
          </Button>
        </div>

        {loading ? (
          <div className="text-center py-12">
            <div className="animate-spin w-8 h-8 border-2 border-primary border-t-transparent rounded-full mx-auto" />
          </div>
        ) : appointments.length > 0 ? (
          <div className="grid gap-4">
            {appointments.map((appointment: any) => (
              <Card key={appointment.id} className="glass-effect">
                <CardContent className="p-6">
                  <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div className="flex items-start gap-4">
                      <div className="w-16 h-16 rounded-full gradient-gold flex items-center justify-center flex-shrink-0">
                        <Calendar className="w-8 h-8 text-primary-foreground" />
                      </div>
                      <div className="flex-1">
                        <h3 className="text-xl font-semibold mb-1">{appointment.service_name}</h3>
                        <div className="flex flex-col gap-1 text-sm text-muted-foreground">
                          <div className="flex items-center gap-2">
                            <User className="w-4 h-4" />
                            <span>{appointment.barber_name}</span>
                          </div>
                          <div className="flex items-center gap-2">
                            <Calendar className="w-4 h-4" />
                            <span>
                              {new Date(appointment.appointment_date).toLocaleDateString("pt-BR", {
                                weekday: "long",
                                year: "numeric",
                                month: "long",
                                day: "numeric",
                              })}
                            </span>
                          </div>
                          <div className="flex items-center gap-2">
                            <Clock className="w-4 h-4" />
                            <span>
                              {appointment.appointment_time.slice(0, 5)} • {appointment.duration} minutos
                            </span>
                          </div>
                        </div>
                        <div className="mt-2">
                          <span className={`text-xs px-3 py-1 rounded-full ${getStatusColor(appointment.status)}`}>
                            {getStatusText(appointment.status)}
                          </span>
                        </div>
                      </div>
                    </div>
                    <div className="flex flex-col gap-2">
                      <div className="text-right mb-2">
                        <p className="text-2xl font-bold text-primary">
                          R$ {Number.parseFloat(appointment.price).toFixed(2)}
                        </p>
                      </div>
                      {appointment.status === "confirmed" && (
                        <Button variant="destructive" size="sm" onClick={() => setCancelDialog(appointment)}>
                          <X className="mr-2 w-4 h-4" />
                          Cancelar
                        </Button>
                      )}
                      {appointment.status === "completed" && (
                        <Button variant="outline" size="sm" onClick={() => setReviewDialog(appointment)}>
                          <Star className="mr-2 w-4 h-4" />
                          Avaliar
                        </Button>
                      )}
                    </div>
                  </div>
                </CardContent>
              </Card>
            ))}
          </div>
        ) : (
          <Card className="glass-effect">
            <CardContent className="py-12 text-center">
              <Calendar className="w-16 h-16 mx-auto text-muted-foreground mb-4" />
              <h3 className="text-xl font-semibold mb-2">Nenhum agendamento encontrado</h3>
              <p className="text-muted-foreground mb-6">Comece agendando seu primeiro serviço</p>
              <Button
                className="gradient-gold text-primary-foreground"
                onClick={() => router.push("/client/appointments/new")}
              >
                <Plus className="mr-2 w-5 h-5" />
                Novo Agendamento
              </Button>
            </CardContent>
          </Card>
        )}

        {/* Cancel Dialog */}
        <Dialog open={!!cancelDialog} onOpenChange={() => setCancelDialog(null)}>
          <DialogContent>
            <DialogHeader>
              <DialogTitle>Cancelar Agendamento</DialogTitle>
              <DialogDescription>Por favor, informe o motivo do cancelamento</DialogDescription>
            </DialogHeader>
            <div className="space-y-4">
              <div>
                <Label>Motivo</Label>
                <Textarea
                  value={cancelReason}
                  onChange={(e) => setCancelReason(e.target.value)}
                  placeholder="Descreva o motivo do cancelamento..."
                  rows={4}
                />
              </div>
              <div className="flex gap-2">
                <Button variant="outline" onClick={() => setCancelDialog(null)} className="flex-1">
                  Voltar
                </Button>
                <Button variant="destructive" onClick={handleCancel} className="flex-1">
                  Confirmar Cancelamento
                </Button>
              </div>
            </div>
          </DialogContent>
        </Dialog>

        {/* Review Dialog */}
        <Dialog open={!!reviewDialog} onOpenChange={() => setReviewDialog(null)}>
          <DialogContent>
            <DialogHeader>
              <DialogTitle>Avaliar Atendimento</DialogTitle>
              <DialogDescription>Como foi sua experiência?</DialogDescription>
            </DialogHeader>
            <div className="space-y-4">
              <div>
                <Label>Avaliação</Label>
                <div className="flex gap-2 mt-2">
                  {[1, 2, 3, 4, 5].map((star) => (
                    <button key={star} onClick={() => setRating(star)} className="transition-transform hover:scale-110">
                      <Star className={`w-8 h-8 ${star <= rating ? "fill-primary text-primary" : "text-muted"}`} />
                    </button>
                  ))}
                </div>
              </div>
              <div>
                <Label>Comentário (opcional)</Label>
                <Textarea
                  value={reviewComment}
                  onChange={(e) => setReviewComment(e.target.value)}
                  placeholder="Compartilhe sua experiência..."
                  rows={4}
                />
              </div>
              <div className="flex gap-2">
                <Button variant="outline" onClick={() => setReviewDialog(null)} className="flex-1">
                  Cancelar
                </Button>
                <Button onClick={handleReview} className="flex-1 gradient-gold text-primary-foreground">
                  Enviar Avaliação
                </Button>
              </div>
            </div>
          </DialogContent>
        </Dialog>
      </div>
    </ClientLayout>
  )
}
