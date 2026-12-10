import { reactive, computed } from 'vue'
import { ticketsMock } from '../data/ticketsMock.js'

const state = reactive({
  tickets: [...ticketsMock],
  nextId: 80
})

export const useTickets = () => {
  const tickets = computed(() => state.tickets)

  const stats = computed(() => ({
    total: state.tickets.length,
    closed: state.tickets.filter(t => t.status === 'Closed').length,
    open: state.tickets.filter(t => t.status === 'Open').length,
    pending: state.tickets.filter(t => t.status === 'Pending').length,
    resolved: state.tickets.filter(t => t.status === 'Resolved').length,
  }))

  const getById = (id) => state.tickets.find(t => t.id === Number(id))

  const createTicket = (data) => {
    const ticket = {
      ...data,
      id: state.nextId++,
      requestedOn: new Date().toISOString(),
      replies: [],
    }
    state.tickets.unshift(ticket)
    return ticket
  }

  const updateTicket = (id, data) => {
    const idx = state.tickets.findIndex(t => t.id === Number(id))
    if (idx !== -1) {
      state.tickets[idx] = { ...state.tickets[idx], ...data }
    }
  }

  const deleteTicket = (id) => {
    const idx = state.tickets.findIndex(t => t.id === Number(id))
    if (idx !== -1) state.tickets.splice(idx, 1)
  }

  const addReply = (id, reply) => {
    const ticket = state.tickets.find(t => t.id === Number(id))
    if (ticket) {
      ticket.replies.push({
        id: Date.now(),
        author: 'Admin',
        role: 'Team Lead',
        avatar: null,
        isMe: true,
        date: new Date().toISOString(),
        ...reply
      })
    }
  }

  return { tickets, stats, getById, createTicket, updateTicket, deleteTicket, addReply }
}
