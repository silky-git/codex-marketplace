import Repository from '~/repositories/repository';

export const actions = {
  async orders(context,page) {
    const response = await Repository.get('api/marketplace/nexus/orders',{params:{page}});
    return response.data;
  },
  async launch() {
    const response = await Repository.post('api/marketplace/nexus/launch');
    const ticket = response.data.data;
    const url = new URL(ticket.form_action);
    if (url.protocol !== 'https:' || url.pathname !== '/session/launch' || url.search || url.hash || url.username || url.password || !/^[A-Za-z0-9_-]{43}$/.test(ticket.ticket)) {
      throw new Error('Invalid Nexus ticket');
    }
    return ticket;
  }
};
