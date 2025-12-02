"use client"

import { Badge } from "@/components/ui/badge"

import type React from "react"

import { useEffect, useState } from "react"
import AdminLayout from "@/components/admin-layout"
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Textarea } from "@/components/ui/textarea"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select"
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog"
import { Bell, Send, Users, User, Scissors } from "lucide-react"
import { useToast } from "@/hooks/use-toast"

export default function AdminNotificationsPage() {
  const [recipientType, setRecipientType] = useState("all")
  const [specificRecipient, setSpecificRecipient] = useState("")
  const [clients, setClients] = useState<any[]>([])
  const [barbers, setBarbers] = useState<any[]>([])
  const [isDialogOpen, setIsDialogOpen] = useState(false)
  const { toast } = useToast()

  const [formData, setFormData] = useState({
    title: "",
    message: "",
  })

  useEffect(() => {
    fetchUsers()
  }, [])

  const fetchUsers = async () => {
    try {
      const [clientsRes, barbersRes] = await Promise.all([
        fetch("/api/admin/clients", {
          headers: { Authorization: `Bearer ${localStorage.getItem("token")}` },
        }),
        fetch("/api/admin/barbers", {
          headers: { Authorization: `Bearer ${localStorage.getItem("token")}` },
        }),
      ])

      const clientsData = await clientsRes.json()
      const barbersData = await barbersRes.json()

      setClients(clientsData)
      setBarbers(barbersData)
    } catch (error) {
      console.error("Error fetching users:", error)
    }
  }

  const handleSendNotification = async (e: React.FormEvent) => {
    e.preventDefault()

    try {
      const response = await fetch("/api/admin/notifications/send", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Authorization: `Bearer ${localStorage.getItem("token")}`,
        },
        body: JSON.stringify({
          ...formData,
          recipientType,
          specificRecipient: recipientType === "specific" ? specificRecipient : null,
        }),
      })

      if (response.ok) {
        toast({
          title: "Notificação enviada!",
          description: "A notificação foi enviada com sucesso.",
        })
        setIsDialogOpen(false)
        setFormData({ title: "", message: "" })
        setRecipientType("all")
        setSpecificRecipient("")
      }
    } catch (error) {
      console.error("Error sending notification:", error)
      toast({
        title: "Erro",
        description: "Erro ao enviar notificação.",
        variant: "destructive",
      })
    }
  }

  const recipientOptions = [
    { value: "all", label: "Todos os Usuários", icon: Users },
    { value: "clients", label: "Todos os Clientes", icon: User },
    { value: "barbers", label: "Todos os Barbeiros", icon: Scissors },
    { value: "specific", label: "Usuário Específico", icon: User },
  ]

  return (
    <AdminLayout>
      <div className="space-y-6">
        <div className="flex items-center justify-between">
          <div className="flex items-center gap-3">
            <Bell className="h-8 w-8 text-primary" />
            <div>
              <h1 className="text-3xl font-bold text-foreground">Central de Notificações</h1>
              <p className="text-muted-foreground mt-1">Envie notificações para usuários do sistema</p>
            </div>
          </div>
          <Dialog open={isDialogOpen} onOpenChange={setIsDialogOpen}>
            <DialogTrigger asChild>
              <Button className="gap-2">
                <Send className="h-4 w-4" />
                Nova Notificação
              </Button>
            </DialogTrigger>
            <DialogContent className="max-w-2xl">
              <DialogHeader>
                <DialogTitle>Enviar Notificação</DialogTitle>
                <DialogDescription>Crie e envie uma notificação para os usuários</DialogDescription>
              </DialogHeader>
              <form onSubmit={handleSendNotification} className="space-y-4">
                <div className="space-y-2">
                  <Label htmlFor="recipientType">Destinatários</Label>
                  <Select value={recipientType} onValueChange={setRecipientType}>
                    <SelectTrigger>
                      <SelectValue placeholder="Selecione os destinatários" />
                    </SelectTrigger>
                    <SelectContent>
                      {recipientOptions.map((option) => (
                        <SelectItem key={option.value} value={option.value}>
                          <div className="flex items-center gap-2">
                            <option.icon className="h-4 w-4" />
                            {option.label}
                          </div>
                        </SelectItem>
                      ))}
                    </SelectContent>
                  </Select>
                </div>

                {recipientType === "specific" && (
                  <div className="space-y-2">
                    <Label htmlFor="specificRecipient">Selecionar Usuário</Label>
                    <Select value={specificRecipient} onValueChange={setSpecificRecipient}>
                      <SelectTrigger>
                        <SelectValue placeholder="Escolha um usuário" />
                      </SelectTrigger>
                      <SelectContent>
                        <div className="px-2 py-1 text-xs font-semibold text-muted-foreground">Clientes</div>
                        {clients.map((client) => (
                          <SelectItem key={`client-${client.id}`} value={`client-${client.id}`}>
                            {client.name} ({client.email})
                          </SelectItem>
                        ))}
                        <div className="px-2 py-1 text-xs font-semibold text-muted-foreground mt-2">Barbeiros</div>
                        {barbers.map((barber) => (
                          <SelectItem key={`barber-${barber.id}`} value={`barber-${barber.id}`}>
                            {barber.name} ({barber.email})
                          </SelectItem>
                        ))}
                      </SelectContent>
                    </Select>
                  </div>
                )}

                <div className="space-y-2">
                  <Label htmlFor="title">Título</Label>
                  <Input
                    id="title"
                    value={formData.title}
                    onChange={(e) => setFormData({ ...formData, title: e.target.value })}
                    placeholder="Ex: Nova promoção disponível"
                    required
                  />
                </div>

                <div className="space-y-2">
                  <Label htmlFor="message">Mensagem</Label>
                  <Textarea
                    id="message"
                    value={formData.message}
                    onChange={(e) => setFormData({ ...formData, message: e.target.value })}
                    placeholder="Digite a mensagem da notificação..."
                    rows={5}
                    required
                  />
                </div>

                <div className="flex gap-2 justify-end">
                  <Button type="button" variant="outline" onClick={() => setIsDialogOpen(false)}>
                    Cancelar
                  </Button>
                  <Button type="submit" className="gap-2">
                    <Send className="h-4 w-4" />
                    Enviar Notificação
                  </Button>
                </div>
              </form>
            </DialogContent>
          </Dialog>
        </div>

        {/* Quick Actions */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
          {recipientOptions.slice(0, 3).map((option) => (
            <Card
              key={option.value}
              className="border-border cursor-pointer hover:border-primary transition-colors"
              onClick={() => {
                setRecipientType(option.value)
                setIsDialogOpen(true)
              }}
            >
              <CardContent className="pt-6">
                <div className="flex items-center gap-4">
                  <div className="h-12 w-12 rounded-lg bg-primary/10 flex items-center justify-center">
                    <option.icon className="h-6 w-6 text-primary" />
                  </div>
                  <div>
                    <h3 className="font-semibold text-foreground">{option.label}</h3>
                    <p className="text-sm text-muted-foreground">Enviar notificação</p>
                  </div>
                </div>
              </CardContent>
            </Card>
          ))}
        </div>

        {/* Examples */}
        <Card className="border-border">
          <CardHeader>
            <CardTitle className="text-foreground">Exemplos de Notificações</CardTitle>
          </CardHeader>
          <CardContent>
            <div className="space-y-4">
              {[
                {
                  title: "Promoção Especial",
                  message: "Aproveite 20% de desconto em todos os serviços neste fim de semana!",
                  type: "Todos os Clientes",
                },
                {
                  title: "Lembrete de Agenda",
                  message: "Não esqueça: você tem 3 agendamentos confirmados para amanhã.",
                  type: "Barbeiros",
                },
                {
                  title: "Novo Serviço Disponível",
                  message: "Confira nosso novo serviço de tratamento capilar premium!",
                  type: "Todos os Usuários",
                },
              ].map((example, index) => (
                <div key={index} className="p-4 rounded-lg border border-border bg-card/50">
                  <div className="flex items-start justify-between">
                    <div>
                      <h4 className="font-semibold text-foreground">{example.title}</h4>
                      <p className="text-sm text-muted-foreground mt-1">{example.message}</p>
                    </div>
                    <Badge variant="outline">{example.type}</Badge>
                  </div>
                </div>
              ))}
            </div>
          </CardContent>
        </Card>
      </div>
    </AdminLayout>
  )
}
