export const ticketsMock = [
  {
    id: 79,
    subject: 'TEST Service',
    requester: { name: 'Abdul Azeez Al Fariz', type: 'Tenant', avatar: null, country: 'SA' },
    agent: null,
    priority: 'Low',
    status: 'Open',
    type: null,
    channelName: null,
    service: 'POS System',
    tags: ['POS system'],
    description: 'Testing the new POS service integration.',
    requestedOn: '2026-03-08T11:54:00',
    deadline: '2026-03-08',
    replies: [
      { id: 1, author: 'Admin', role: 'Team Lead', avatar: null, isMe: true, date: '2026-03-08T11:54:00', body: 'TEST Service' }
    ]
  },
  {
    id: 78,
    subject: 'Sdfsdfsdf',
    requester: { name: 'Abdul Azeez Al Fariz', type: 'Tenant', avatar: null, country: 'SA' },
    agent: null,
    priority: 'Low',
    status: 'Open',
    type: null,
    channelName: null,
    service: null,
    tags: [],
    description: 'Test ticket sdfsdfsdf.',
    requestedOn: '2026-03-08T11:53:00',
    deadline: '2026-03-08',
    replies: []
  },
  {
    id: 77,
    subject: 'Dd',
    requester: { name: 'Ahmed', type: 'Tenant', avatar: null, country: 'SA' },
    agent: null,
    priority: 'Low',
    status: 'Closed',
    type: 'Online Support',
    channelName: 'Phoned',
    service: null,
    tags: [],
    description: 'Test closed ticket.',
    requestedOn: '2026-02-23T14:10:00',
    deadline: '2026-02-24',
    replies: []
  },
  {
    id: 76,
    subject: 'Sss',
    requester: { name: 'Ahmed', type: 'Tenant', avatar: null, country: 'SA' },
    agent: null,
    priority: 'Low',
    status: 'Open',
    type: null,
    channelName: null,
    service: null,
    tags: [],
    description: 'SSS ticket issue.',
    requestedOn: '2026-02-23T14:08:00',
    deadline: '2026-02-24',
    replies: []
  },
  {
    id: 75,
    subject: 'Sss',
    requester: { name: 'Ahmed', type: 'Tenant', avatar: null, country: 'SA' },
    agent: null,
    priority: 'Low',
    status: 'Open',
    type: null,
    channelName: null,
    service: null,
    tags: [],
    description: 'Duplicate SSS ticket.',
    requestedOn: '2026-02-23T14:00:00',
    deadline: '2026-02-24',
    replies: []
  },
  {
    id: 74,
    subject: 'Sdsd',
    requester: { name: 'Mohammed Mubarkoot', type: 'Technical Lead', avatar: 'MM', country: 'SA' },
    agent: 'Ahmed Lotfy',
    priority: 'Low',
    status: 'Open',
    type: 'Online Support',
    channelName: null,
    service: 'Inventory',
    tags: ['inventory', 'issue'],
    description: 'Technical issue with inventory sync.',
    requestedOn: '2025-10-06T11:36:00',
    deadline: '2025-10-07',
    replies: []
  },
  {
    id: 71,
    subject: 'New',
    requester: { name: 'Admin', type: 'Team Lead', avatar: null, isAdmin: true, country: 'SA' },
    agent: 'Zahra',
    priority: 'Low',
    status: 'Open',
    type: null,
    channelName: null,
    service: null,
    tags: [],
    description: 'New system onboarding ticket.',
    requestedOn: '2025-07-15T12:29:00',
    deadline: '2025-07-16',
    replies: []
  },
  {
    id: 65,
    subject: 'Receipt printing issue',
    requester: { name: 'Ahmed Alsaddat', type: 'Tenant', avatar: null, country: 'SA' },
    agent: 'Zahra',
    priority: 'Low',
    status: 'Resolved',
    type: 'Online Support',
    channelName: 'Phoned',
    service: 'POS System',
    tags: ['receipt', 'pos', 'printing'],
    description: 'The receipt is not printing after every sale. The issue started after the latest POS update.',
    requestedOn: '2025-06-10T09:00:00',
    deadline: '2025-06-11',
    replies: [
      { id: 1, author: 'Zahra', role: 'Support Agent', avatar: 'Z', isMe: false, date: '2025-06-10T10:30:00', body: 'Hi Ahmed, thank you for reaching out. Could you please share the printer model and the POS version you are using?' },
      { id: 2, author: 'Ahmed Alsaddat', role: 'Tenant', avatar: null, isMe: false, date: '2025-06-10T11:00:00', body: 'Sure! It is an Epson TM-T88VI and POS version 3.2.1.' },
      { id: 3, author: 'Zahra', role: 'Support Agent', avatar: 'Z', isMe: false, date: '2025-06-10T12:00:00', body: 'Thanks! We have identified the issue and a patch has been deployed. Please restart your POS and it should work.' }
    ]
  },
  {
    id: 60,
    subject: 'ZATCA invoice rejection',
    requester: { name: 'Finance Team', type: 'Employee', avatar: null, country: 'SA' },
    agent: 'Ahmed Lotfy',
    priority: 'High',
    status: 'Resolved',
    type: 'Online Support',
    channelName: null,
    service: 'Accounting',
    tags: ['zatca', 'invoice', 'finance'],
    description: 'ZATCA is rejecting invoices with error code 422. This is causing delays in billing.',
    requestedOn: '2025-05-20T08:00:00',
    deadline: '2025-05-21',
    replies: []
  },
  {
    id: 44,
    subject: 'Warehouse sync issue',
    requester: { name: 'm.samir@silkysys.com', type: 'Employee', avatar: null, country: 'EG' },
    agent: null,
    priority: 'Medium',
    status: 'Open',
    type: null,
    channelName: null,
    service: 'Warehouse',
    tags: ['warehouse', 'sync'],
    description: 'Warehouse items are not syncing to the main dashboard after transfers.',
    requestedOn: '2023-10-24T13:38:00',
    deadline: '2023-10-25',
    replies: []
  }
]

export const agents = ['Zahra', 'Ahmed Lotfy', 'Mohammed', 'Sara', 'Khaled']
export const services = ['POS System', 'Inventory', 'Accounting', 'Warehouse', 'Logistics', 'HR']
export const ticketTypes = ['Online Support', 'On-Site Visit', 'Phone Call', 'Email']
export const channelNames = ['Phoned', 'Email', 'Chat', 'Walk-In']
export const priorities = ['Low', 'Medium', 'High', 'Critical']
export const statuses = ['Open', 'Pending', 'Resolved', 'Closed']
export const requesterTypes = ['Tenant', 'Employee', 'Lead']
