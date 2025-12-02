"use client"

import { ClientLayout } from "@/components/client-layout"
import { Card, CardContent } from "@/components/ui/card"
import { Button } from "@/components/ui/button"
import { Bell, CheckCheck } from "lucide-react"
import { useEffect, useState } from "react"
import { useToast } from "@/hooks/use-toast"

export default function NotificationsPage() {
  const { toast } = useToast()
  const [notifications, setNotifications] = useState([])
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    fetchNotifications()
  }, [])

  const fetchNotifications = async () => {
    try {
      const response = await fetch("http://localhost:8000/api/notifications.php?action=list", {
        credentials: "include",
      })

      if (response.ok) {
        const data = await response.json()
        if (data.success) {
          setNotifications(data.notifications)
        }
      }
    } catch (error) {
      console.error("Error fetching notifications:", error)
    } finally {
      setLoading(false)
    }
  }

  const markAsRead = async (id: number) => {
    try {
      const response = await fetch(`http://localhost:8000/api/notifications.php?action=mark-read&id=${id}`, {
        method: "POST",
        credentials: "include",
      })

      if (response.ok) {
        fetchNotifications()
      }
    } catch (error) {
      console.error("Error marking notification:", error)
    }
  }

  const markAllAsRead = async () => {
    try {
      const response = await fetch("http://localhost:8000/api/notifications.php?action=mark-all-read", {
        method: "POST",
        credentials: "include",
      })

      const data = await response.json()

      if (data.success) {
        toast({ title: "Sucesso", description: "Todas as notificações foram marcadas como lidas" })
        fetchNotifications()
      }
    } catch (error) {
      console.error("Error marking all notifications:", error)
    }
  }

  const getNotificationIcon = (type: string) => {
    return <Bell className="w-5 h-5" />
  }

  return (
    <ClientLayout>
      <div className="space-y-6 animate-fade-in">
        <div className="flex items-center justify-between">
          <div>
            <h1 className="text-3xl font-bold mb-2">Notificações</h1>
            <p className="text-muted-foreground">Fique por dentro de tudo</p>
          </div>
          {notifications.some((n: any) => !n.is_read) && (
            <Button variant="outline" onClick={markAllAsRead}>
              <CheckCheck className="mr-2 w-4 h-4" />
              Marcar todas como lidas
            </Button>
          )}
        </div>

        {loading ? (
          <div className="text-center py-12">
            <div className="animate-spin w-8 h-8 border-2 border-primary border-t-transparent rounded-full mx-auto" />
          </div>
        ) : notifications.length > 0 ? (
          <div className="space-y-3">
            {notifications.map((notification: any) => (
              <Card
                key={notification.id}
                className={`glass-effect cursor-pointer transition-all hover:border-primary/50 ${
                  !notification.is_read ? "border-primary/30 bg-primary/5" : ""
                }`}
                onClick={() => !notification.is_read && markAsRead(notification.id)}
              >
                <CardContent className="p-4">
                  <div className="flex items-start gap-4">
                    <div
                      className={`w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 ${
                        !notification.is_read
                          ? "gradient-gold text-primary-foreground"
                          : "bg-muted text-muted-foreground"
                      }`}
                    >
                      {getNotificationIcon(notification.type)}
                    </div>
                    <div className="flex-1 min-w-0">
                      <div className="flex items-start justify-between gap-2">
                        <h3 className="font-semibold">{notification.title}</h3>
                        {!notification.is_read && (
                          <div className="w-2 h-2 rounded-full bg-primary flex-shrink-0 mt-2" />
                        )}
                      </div>
                      <p className="text-sm text-muted-foreground mt-1">{notification.message}</p>
                      <p className="text-xs text-muted-foreground mt-2">
                        {new Date(notification.created_at).toLocaleString("pt-BR")}
                      </p>
                    </div>
                  </div>
                </CardContent>
              </Card>
            ))}
          </div>
        ) : (
          <Card className="glass-effect">
            <CardContent className="py-12 text-center">
              <Bell className="w-16 h-16 mx-auto text-muted-foreground mb-4" />
              <h3 className="text-xl font-semibold mb-2">Nenhuma notificação</h3>
              <p className="text-muted-foreground">Você está em dia com tudo!</p>
            </CardContent>
          </Card>
        )}
      </div>
    </ClientLayout>
  )
}
