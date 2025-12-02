"use client"

import { Button } from "@/components/ui/button"
import { Card } from "@/components/ui/card"
import { useRouter } from "next/navigation"
import { Scissors, Calendar, Star, Users, ChevronRight, Clock, Shield, Sparkles } from "lucide-react"

export default function Home() {
  const router = useRouter()

  return (
    <div className="min-h-screen bg-background">
      {/* Hero Section */}
      <header className="border-b border-border">
        <nav className="container mx-auto px-4 py-6 flex items-center justify-between">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 rounded-lg gradient-gold flex items-center justify-center">
              <Scissors className="w-5 h-5 text-primary-foreground" />
            </div>
            <span className="text-xl font-bold">Elite Barber Shop</span>
          </div>
          <div className="flex gap-3">
            <Button variant="ghost" onClick={() => router.push("/login")}>
              Entrar
            </Button>
            <Button onClick={() => router.push("/register")} className="gradient-gold text-primary-foreground">
              Cadastrar
            </Button>
          </div>
        </nav>
      </header>

      {/* Hero */}
      <section className="container mx-auto px-4 py-20 text-center">
        <div className="animate-fade-in max-w-4xl mx-auto">
          <div className="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary/10 text-primary text-sm mb-6">
            <Sparkles className="w-4 h-4" />
            Sistema Profissional de Gestão
          </div>
          <h1 className="text-5xl md:text-7xl font-bold mb-6 text-balance">Elite Barber Shop</h1>
          <p className="text-xl text-muted-foreground mb-8 text-balance max-w-2xl mx-auto leading-relaxed">
            O sistema completo de agendamento e gerenciamento para barbearias modernas. Simplifique sua rotina e ofereça
            a melhor experiência aos seus clientes.
          </p>
          <div className="flex flex-wrap gap-4 justify-center">
            <Button
              size="lg"
              onClick={() => router.push("/register")}
              className="gradient-gold text-primary-foreground text-lg px-8"
            >
              Começar Agora
              <ChevronRight className="ml-2 w-5 h-5" />
            </Button>
            <Button size="lg" variant="outline" onClick={() => router.push("/login")}>
              Fazer Login
            </Button>
          </div>
        </div>
      </section>

      {/* Stats */}
      <section className="border-y border-border">
        <div className="container mx-auto px-4 py-12">
          <div className="grid grid-cols-2 md:grid-cols-4 gap-8">
            {[
              { value: "1000+", label: "Agendamentos" },
              { value: "150+", label: "Clientes Ativos" },
              { value: "10+", label: "Barbeiros" },
              { value: "4.9", label: "Avaliação Média" },
            ].map((stat, i) => (
              <div key={i} className="text-center animate-slide-up" style={{ animationDelay: `${i * 100}ms` }}>
                <div className="text-4xl font-bold text-primary mb-2">{stat.value}</div>
                <div className="text-sm text-muted-foreground">{stat.label}</div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Features */}
      <section className="container mx-auto px-4 py-20">
        <div className="text-center mb-16">
          <h2 className="text-4xl font-bold mb-4">Recursos Poderosos</h2>
          <p className="text-muted-foreground text-lg max-w-2xl mx-auto">
            Tudo que você precisa para gerenciar sua barbearia com eficiência
          </p>
        </div>

        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          {[
            {
              icon: Calendar,
              title: "Agendamento Online",
              description: "Sistema inteligente de agendamentos com verificação de disponibilidade em tempo real",
            },
            {
              icon: Users,
              title: "Gestão de Clientes",
              description: "Perfis completos dos clientes com histórico de agendamentos e preferências",
            },
            {
              icon: Star,
              title: "Sistema de Avaliações",
              description: "Colete feedback dos clientes e melhore continuamente seus serviços",
            },
            {
              icon: Clock,
              title: "Calendário Profissional",
              description: "Visualize e gerencie horários com interface intuitiva estilo Google Calendar",
            },
            {
              icon: Shield,
              title: "Segurança Total",
              description: "Criptografia de ponta e proteção de dados seguindo melhores práticas",
            },
            {
              icon: Sparkles,
              title: "Dashboard Avançado",
              description: "Métricas e relatórios completos para tomada de decisões estratégicas",
            },
          ].map((feature, i) => (
            <Card
              key={i}
              className="p-6 glass-effect hover:border-primary/50 transition-all duration-300 animate-slide-up"
              style={{ animationDelay: `${i * 100}ms` }}
            >
              <div className="w-12 h-12 rounded-lg gradient-gold flex items-center justify-center mb-4">
                <feature.icon className="w-6 h-6 text-primary-foreground" />
              </div>
              <h3 className="text-xl font-semibold mb-2">{feature.title}</h3>
              <p className="text-muted-foreground leading-relaxed">{feature.description}</p>
            </Card>
          ))}
        </div>
      </section>

      {/* CTA */}
      <section className="border-t border-border">
        <div className="container mx-auto px-4 py-20 text-center">
          <h2 className="text-4xl font-bold mb-4">Pronto para começar?</h2>
          <p className="text-muted-foreground text-lg mb-8 max-w-2xl mx-auto">
            Junte-se a centenas de barbearias que já transformaram seu negócio
          </p>
          <Button
            size="lg"
            onClick={() => router.push("/register")}
            className="gradient-gold text-primary-foreground text-lg px-8"
          >
            Criar Conta Gratuita
            <ChevronRight className="ml-2 w-5 h-5" />
          </Button>
        </div>
      </section>

      {/* Footer */}
      <footer className="border-t border-border">
        <div className="container mx-auto px-4 py-8">
          <div className="flex flex-col md:flex-row items-center justify-between gap-4">
            <div className="flex items-center gap-3">
              <div className="w-8 h-8 rounded-lg gradient-gold flex items-center justify-center">
                <Scissors className="w-4 h-4 text-primary-foreground" />
              </div>
              <span className="font-semibold">Elite Barber Shop</span>
            </div>
            <div className="text-sm text-muted-foreground">© 2025 Elite Barber Shop. Todos os direitos reservados.</div>
          </div>
        </div>
      </footer>
    </div>
  )
}
