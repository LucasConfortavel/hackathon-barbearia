"use client"

import { BarberLayout } from "@/components/barber-layout"
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from "@/components/ui/card"
import { Star, User } from "lucide-react"
import { useEffect, useState } from "react"
import { useAuth } from "@/contexts/auth-context"

export default function ReviewsPage() {
  const { user } = useAuth()
  const [reviews, setReviews] = useState([])
  const [stats, setStats] = useState({ average: 0, total: 0 })
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    fetchReviews()
  }, [])

  const fetchReviews = async () => {
    try {
      // Get barber ID first
      const barberRes = await fetch("http://localhost:8000/api/barbers.php?action=list", {
        credentials: "include",
      })
      const barberData = await barberRes.json()
      const currentBarber = barberData.barbers?.find((b: any) => b.user_id === user?.id)

      if (currentBarber) {
        const response = await fetch(
          `http://localhost:8000/api/reviews.php?action=list&barber_id=${currentBarber.id}`,
          {
            credentials: "include",
          },
        )

        if (response.ok) {
          const data = await response.json()
          if (data.success) {
            setReviews(data.reviews)

            const total = data.reviews.length
            const sum = data.reviews.reduce((acc: number, r: any) => acc + Number.parseInt(r.rating), 0)
            const average = total > 0 ? sum / total : 0

            setStats({ average, total })
          }
        }
      }
    } catch (error) {
      console.error("Error fetching reviews:", error)
    } finally {
      setLoading(false)
    }
  }

  const renderStars = (rating: number) => {
    return Array.from({ length: 5 }).map((_, i) => (
      <Star key={i} className={`w-4 h-4 ${i < rating ? "fill-primary text-primary" : "text-muted"}`} />
    ))
  }

  return (
    <BarberLayout>
      <div className="space-y-6 animate-fade-in">
        <div>
          <h1 className="text-3xl font-bold mb-2">Minhas Avaliações</h1>
          <p className="text-muted-foreground">Veja o feedback dos seus clientes</p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
          <Card className="glass-effect">
            <CardContent className="pt-6">
              <div className="text-center">
                <p className="text-sm text-muted-foreground mb-2">Avaliação Média</p>
                <h3 className="text-5xl font-bold text-primary mb-2">{stats.average.toFixed(1)}</h3>
                <div className="flex justify-center gap-1">{renderStars(Math.round(stats.average))}</div>
              </div>
            </CardContent>
          </Card>

          <Card className="glass-effect">
            <CardContent className="pt-6">
              <div className="text-center">
                <p className="text-sm text-muted-foreground mb-2">Total de Avaliações</p>
                <h3 className="text-5xl font-bold text-primary">{stats.total}</h3>
              </div>
            </CardContent>
          </Card>
        </div>

        <Card className="glass-effect">
          <CardHeader>
            <CardTitle>Todas as Avaliações</CardTitle>
            <CardDescription>Comentários dos seus clientes</CardDescription>
          </CardHeader>
          <CardContent>
            {loading ? (
              <div className="text-center py-8">
                <div className="animate-spin w-8 h-8 border-2 border-primary border-t-transparent rounded-full mx-auto" />
              </div>
            ) : reviews.length > 0 ? (
              <div className="space-y-4">
                {reviews.map((review: any) => (
                  <div key={review.id} className="p-4 rounded-lg bg-muted/30">
                    <div className="flex items-start gap-4">
                      <div className="w-12 h-12 rounded-full gradient-gold flex items-center justify-center flex-shrink-0">
                        <User className="w-6 h-6 text-primary-foreground" />
                      </div>
                      <div className="flex-1">
                        <div className="flex items-center justify-between mb-2">
                          <h3 className="font-semibold">{review.client_name}</h3>
                          <div className="flex gap-1">{renderStars(Number.parseInt(review.rating))}</div>
                        </div>
                        {review.comment && <p className="text-sm text-muted-foreground">{review.comment}</p>}
                        <p className="text-xs text-muted-foreground mt-2">
                          {new Date(review.created_at).toLocaleDateString("pt-BR")}
                        </p>
                      </div>
                    </div>
                  </div>
                ))}
              </div>
            ) : (
              <div className="text-center py-8">
                <Star className="w-12 h-12 mx-auto text-muted-foreground mb-4" />
                <p className="text-muted-foreground">Nenhuma avaliação ainda</p>
              </div>
            )}
          </CardContent>
        </Card>
      </div>
    </BarberLayout>
  )
}
