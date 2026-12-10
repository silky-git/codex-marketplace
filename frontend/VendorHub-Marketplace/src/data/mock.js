export const topItems = {
  labels: ['Jan 26','Feb 26'],
  data: [
    {name:'Big choclate bar',color:'#2b72f1',data:[12,21]},
    {name:'Rode Water',color:'#8c3014',data:[0,13]},
    {name:'iphonee',color:'#c18544',data:[0,12]},
    {name:'Test Automated PO 2',color:'#791be1',data:[7,0]},
    {name:'purplee',color:'#e2a41e',data:[0,7]},
    {name:'v7.. lemon mint',color:'#0db889',data:[1,4]},
    {name:'MANGO_AR',color:'#5870ea',data:[0,3]},
    {name:'Ahmed Tea',color:'#c38bba',data:[1,1]},
    {name:'white tissues',color:'#22eec6',data:[0,2]},
    {name:'Snickers bar mini',color:'#d5826f',data:[0,2]},
  ]
}

export const inventorySeries = [
  {name:'Barcode Scan',color:'#134F88',data:[367,367,367,367,367,365,360,340,302,260,200,150,100,53]},
  {name:'Dark Black Tea',color:'#11E3AB',data:[153672,153672,153670,153660,153590,153520,153460,153460,153457,153457,153457,153457,153456,153455]},
  {name:'Puck Cream Cheese',color:'#49B8BF',data:[37532,37532,37530,37520,37480,37440,37400,37350,37296,37294,37294,37294,37293,37294]},
  {name:'TEST_PARTIAL_PROD',color:'#CF1020',data:[0,0,0,-9,-16,-45,-60,-65,-77,-100,-150,-207,-229,-233]},
]

export const categoryColors = ['#991629','#106753','#228492','#D33D5F','#0EC759']
export const categoryData = [51.9,16.46,16.46,8.86,6.33]

export const transactions = [
  {doc:154236,item:'Big choclate bar',cat:'Essential foods',wh:'Main Warehouse',qty:1,itemTotal:100,docTotal:1500,paid:1500,date:'2026-01-19'},
  {doc:154261,item:'Big choclate bar',cat:'Essential foods',wh:'Main Warehouse',qty:1,itemTotal:100,docTotal:1500,paid:1500,date:'2026-01-21'},
  {doc:154269,item:'Big choclate bar',cat:'Essential foods',wh:'Main Warehouse',qty:1,itemTotal:100,docTotal:100,paid:100,date:'2026-01-22'},
  {doc:154270,item:'Big choclate bar',cat:'Essential foods',wh:'Main Warehouse',qty:2,itemTotal:200,docTotal:200,paid:200,date:'2026-01-22'},
  {doc:154272,item:'Big choclate bar',cat:'Essential foods',wh:'Main Warehouse',qty:1,itemTotal:100,docTotal:450.21,paid:450.21,date:'2026-01-22'},
  {doc:154273,item:'v7. lemon mint',cat:'Soft drinks',wh:'Main Warehouse',qty:1,itemTotal:15,docTotal:362.25,paid:362.25,date:'2026-01-22'},
  {doc:154274,item:'Ahmed Tea',cat:'tea',wh:'Main Warehouse',qty:1,itemTotal:100,docTotal:362.25,paid:362.25,date:'2026-01-22'},
  {doc:154275,item:'Big choclate bar',cat:'Essential foods',wh:'Main Warehouse',qty:1,itemTotal:100,docTotal:100.21,paid:100.21,date:'2026-01-22'},
  {doc:154286,item:'Big choclate bar',cat:'Essential foods',wh:'Main Warehouse',qty:1,itemTotal:100,docTotal:100,paid:100,date:'2026-01-26'},
  {doc:154287,item:'Big choclate bar',cat:'Essential foods',wh:'Main Warehouse',qty:2,itemTotal:200,docTotal:200,paid:800,date:'2026-01-26'},
  {doc:154301,item:'Big choclate bar',cat:'Essential foods',wh:'Main Warehouse',qty:1,itemTotal:100,docTotal:100,paid:100,date:'2026-02-02'},
  {doc:154303,item:'Big choclate bar',cat:'Essential foods',wh:'Main Warehouse',qty:2,itemTotal:200,docTotal:200,paid:200,date:'2026-02-02'},
  {doc:154318,item:'purplee',cat:'Essential foods',wh:'Main Warehouse',qty:1,itemTotal:12345,docTotal:14196.75,paid:14196.75,date:'2026-02-05'},
  {doc:154319,item:'Rode Water',cat:'منتجات غذائيه',wh:'Main Warehouse',qty:10,itemTotal:10,docTotal:70993.75,paid:70993.75,date:'2026-02-05'},
  {doc:154345,item:'iphonee',cat:'other',wh:'Main Warehouse',qty:10,itemTotal:1000,docTotal:11206.88,paid:11206.88,date:'2026-02-11'},
  {doc:154351,item:'Big choclate bar',cat:'Essential foods',wh:'Main Warehouse',qty:1,itemTotal:100,docTotal:100,paid:100,date:'2026-02-15'},
]

// Shared demo data for list pages (replace with API)
export const products = [
  {
    sku: 'SKU-10021', name: 'Big Chocolate Bar', category: 'Snacks',
    price: 10, purchasePrice: 6, stock: 302, reservedStock: 12,
    openingStock: 400, unit: 'Pieces', status: 'active',
    barcode: '6281234567890', income: 3020, expense: 1812,
    description: 'Premium Belgian chocolate bar, 100g. Best seller in the snacks category.',
    image: null,
    warehouseStock: [
      { warehouse: 'Main Warehouse', openingStock: 350, stock: 260, reorderLevel: 50 },
      { warehouse: 'North Hub', openingStock: 50, stock: 42, reorderLevel: 10 },
    ],
    salesHistory: [
      { doc: 'SO-004812', date: '2026-02-12', qty: 2, total: 20, type: 'Sale' },
      { doc: 'SO-004801', date: '2026-02-05', qty: 5, total: 50, type: 'Sale' },
      { doc: 'PO-003100', date: '2026-01-20', qty: 100, total: 600, type: 'Purchase' },
      { doc: 'SO-004790', date: '2026-01-15', qty: 3, total: 30, type: 'Sale' },
    ],
    monthlySales: [0,0,0,2,5,3,0,0,0,0,0,0],
  },
  {
    sku: 'SKU-10044', name: 'Rode Water 500ml', category: 'Beverages',
    price: 2, purchasePrice: 1.2, stock: 153457, reservedStock: 500,
    openingStock: 160000, unit: 'Pieces', status: 'active',
    barcode: '6289001234567', income: 306914, expense: 184148.4,
    description: 'Pure mineral water, 500ml bottle. Source: Al-Qassim springs.',
    image: null,
    warehouseStock: [
      { warehouse: 'Main Warehouse', openingStock: 100000, stock: 97000, reorderLevel: 5000 },
      { warehouse: 'North Hub', openingStock: 35000, stock: 32000, reorderLevel: 2000 },
      { warehouse: 'Jeddah DC', openingStock: 25000, stock: 24457, reorderLevel: 1500 },
    ],
    salesHistory: [
      { doc: 'SO-004813', date: '2026-02-13', qty: 500, total: 1000, type: 'Sale' },
      { doc: 'SO-004799', date: '2026-02-01', qty: 1000, total: 2000, type: 'Sale' },
      { doc: 'PO-003101', date: '2026-01-18', qty: 10000, total: 12000, type: 'Purchase' },
    ],
    monthlySales: [0,0,0,500,1000,800,0,0,0,0,0,0],
  },
  {
    sku: 'SKU-10991', name: 'Ahmed Tea', category: 'Tea',
    price: 18, purchasePrice: 12, stock: 120, reservedStock: 5,
    openingStock: 200, unit: 'Boxes', status: 'active',
    barcode: '6290123456789', income: 2160, expense: 1440,
    description: 'Premium black tea, 100 tea bags per box. Rich aroma and full-bodied flavor.',
    image: null,
    warehouseStock: [
      { warehouse: 'Main Warehouse', openingStock: 200, stock: 120, reorderLevel: 30 },
    ],
    salesHistory: [
      { doc: 'SO-004814', date: '2026-02-15', qty: 10, total: 180, type: 'Sale' },
      { doc: 'PO-003102', date: '2026-01-25', qty: 100, total: 1200, type: 'Purchase' },
      { doc: 'SO-004780', date: '2026-01-10', qty: 70, total: 1260, type: 'Sale' },
    ],
    monthlySales: [0,0,0,70,10,0,0,0,0,0,0,0],
  },
  {
    sku: 'SKU-20411', name: 'Barcode Scan', category: 'Services',
    price: 0, purchasePrice: 0, stock: 53, reservedStock: 0,
    openingStock: 53, unit: 'Pieces', status: 'inactive',
    barcode: '0000000000000', income: 0, expense: 0,
    description: 'Internal barcode scanning service item. Not for sale.',
    image: null,
    warehouseStock: [
      { warehouse: 'Main Warehouse', openingStock: 53, stock: 53, reorderLevel: 0 },
    ],
    salesHistory: [],
    monthlySales: [0,0,0,0,0,0,0,0,0,0,0,0],
  },
  {
    sku: 'SKU-30117', name: 'Steel Rollers', category: 'Industrial',
    price: 4000, purchasePrice: 3500, stock: 4373, reservedStock: 30,
    openingStock: 4403, unit: 'Pieces', status: 'active',
    barcode: '845319657843', income: 0, expense: 0,
    description: 'High-grade industrial steel rollers for conveyor systems. Dimensions: 200mm × 50mm.',
    image: null,
    warehouseStock: [
      { warehouse: 'Main Warehouse', openingStock: 4403, stock: 4373, reorderLevel: 44 },
    ],
    salesHistory: [
      { doc: 'PO-003110', date: '2026-01-05', qty: 4403, total: 15410500, type: 'Purchase' },
    ],
    monthlySales: [0,0,0,0,0,0,0,0,0,0,0,0],
  },
  {
    sku: 'SKU-40228', name: 'Puck Cream Cheese', category: 'Dairy',
    price: 15, purchasePrice: 9, stock: 37294, reservedStock: 200,
    openingStock: 37532, unit: 'Pieces', status: 'active',
    barcode: '6291003040158', income: 559410, expense: 335646,
    description: 'Soft cream cheese spread, 500g can. Made from fresh pasteurized milk.',
    image: null,
    warehouseStock: [
      { warehouse: 'Main Warehouse', openingStock: 25000, stock: 24800, reorderLevel: 1000 },
      { warehouse: 'Jeddah DC', openingStock: 12532, stock: 12494, reorderLevel: 500 },
    ],
    salesHistory: [
      { doc: 'SO-004820', date: '2026-02-16', qty: 100, total: 1500, type: 'Sale' },
      { doc: 'SO-004810', date: '2026-02-08', qty: 200, total: 3000, type: 'Sale' },
      { doc: 'PO-003108', date: '2026-01-22', qty: 1000, total: 9000, type: 'Purchase' },
    ],
    monthlySales: [0,0,0,200,100,0,0,0,0,0,0,0],
  },
]

export const warehouses = [
  {
    code: 'WH-001', name: 'Main Warehouse', city: 'Riyadh', bins: 124, capacityPct: 68, status: 'active',
    email: 'main@silkysys.com', phone: '+966 11 000 1111',
    address: '7176, Shqyiqa, Riyadh 12251, Saudi Arabia',
    province: 'Riyadh', postalCode: '12251', country: 'Saudi Arabia',
    latitude: 24.7136, longitude: 46.6753, coverageRange: '50km',
    isDefault: true, isSpoilage: false,
    description: 'Primary distribution center for the Riyadh region.',
    users: ['Ahmed Lotfy', 'Zahra'],
    parentWarehouse: null,
    stock: 44354, income: 0, expense: 0, totalItems: 5,
    stockItems: [
      { name: 'Steel Decoration Material', category: 'N/A', stock: 1995, salePrice: 300, purchasePrice: 270 },
      { name: 'Spear Items', category: 'N/A', stock: 29993, salePrice: 30, purchasePrice: 29 },
      { name: 'Steel Rollers', category: 'N/A', stock: 4373, salePrice: 4000, purchasePrice: 3500 },
      { name: 'Steel Manufacturing Items', category: 'N/A', stock: 2999, salePrice: 200, purchasePrice: 180 },
      { name: 'Machine Parts', category: 'N/A', stock: 4994, salePrice: 400, purchasePrice: 350 },
    ],
    histories: [
      { date: '29 Oct 2025', warehouse: 'Steel Decoration Material', actionType: 'Created Item', stock: 1996 },
      { date: '29 Oct 2025', warehouse: 'Spear Items', actionType: 'Created Item', stock: 29998 },
      { date: '30 Oct 2025', warehouse: 'Steel Rollers', actionType: 'Stock In', stock: 4403 },
      { date: '01 Nov 2025', warehouse: 'Steel Manufacturing Items', actionType: 'Created Item', stock: 3000 },
      { date: '05 Nov 2025', warehouse: 'Machine Parts', actionType: 'Stock In', stock: 5000 },
    ],
    monthlySales: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
  },
  {
    code: 'WH-002', name: 'North Hub', city: 'Riyadh', bins: 56, capacityPct: 41, status: 'active',
    email: 'northhub@silkysys.com', phone: '+966 11 000 2222',
    address: '2200 King Fahd Road, Riyadh 11451, Saudi Arabia',
    province: 'Riyadh', postalCode: '11451', country: 'Saudi Arabia',
    latitude: 24.7741, longitude: 46.7382, coverageRange: '30km',
    isDefault: false, isSpoilage: false,
    description: 'Secondary hub serving northern Riyadh districts.',
    users: ['Mohammed'],
    parentWarehouse: 'WH-001',
    stock: 32042, income: 0, expense: 0, totalItems: 3,
    stockItems: [
      { name: 'Big Chocolate Bar', category: 'Snacks', stock: 42, salePrice: 10, purchasePrice: 6 },
      { name: 'Rode Water 500ml', category: 'Beverages', stock: 32000, salePrice: 2, purchasePrice: 1.2 },
      { name: 'Ahmed Tea', category: 'Tea', stock: 0, salePrice: 18, purchasePrice: 12 },
    ],
    histories: [
      { date: '15 Jan 2026', warehouse: 'Big Chocolate Bar', actionType: 'Stock In', stock: 50 },
      { date: '20 Jan 2026', warehouse: 'Rode Water 500ml', actionType: 'Stock In', stock: 35000 },
      { date: '22 Jan 2026', warehouse: 'Rode Water 500ml', actionType: 'Stock Out', stock: 3000 },
    ],
    monthlySales: [0, 0, 0, 0, 3000, 0, 0, 0, 0, 0, 0, 0],
  },
  {
    code: 'WH-003', name: 'Jeddah DC', city: 'Jeddah', bins: 88, capacityPct: 74, status: 'active',
    email: 'jeddah@silkysys.com', phone: '+966 12 000 3333',
    address: '5500 Palestine St, Jeddah 23314, Saudi Arabia',
    province: 'Makkah', postalCode: '23314', country: 'Saudi Arabia',
    latitude: 21.3891, longitude: 39.8579, coverageRange: '80km',
    isDefault: false, isSpoilage: false,
    description: 'Regional distribution center for Jeddah and western province.',
    users: ['Sara', 'Khaled'],
    parentWarehouse: 'WH-001',
    stock: 36951, income: 0, expense: 0, totalItems: 2,
    stockItems: [
      { name: 'Rode Water 500ml', category: 'Beverages', stock: 24457, salePrice: 2, purchasePrice: 1.2 },
      { name: 'Puck Cream Cheese', category: 'Dairy', stock: 12494, salePrice: 15, purchasePrice: 9 },
    ],
    histories: [
      { date: '18 Jan 2026', warehouse: 'Rode Water 500ml', actionType: 'Stock In', stock: 25000 },
      { date: '25 Jan 2026', warehouse: 'Puck Cream Cheese', actionType: 'Stock In', stock: 12532 },
      { date: '10 Feb 2026', warehouse: 'Puck Cream Cheese', actionType: 'Stock Out', stock: 38 },
    ],
    monthlySales: [0, 0, 0, 0, 38, 0, 0, 0, 0, 0, 0, 0],
  },
]

export const quotations = [
  {
    no: 'EST-00003', customer: 'N/A', date: '2026-01-29', expiryDate: '2026-03-09',
    amount: 400000, discount: 0, discountType: '%', vat: 0, status: 'draft',
    invoiceStatus: 'Not Invoiced', sentStatus: '',
    createdBy: 'Merchant Demo', createdAt: '29 Jan 2026',
    notes: '', footer: '', category: 'Deposit',
    currency: 'Saudi Riyal',
    items: [
      { id: 1, name: 'Steel Rollers', description: '', qty: 100, price: 4000, vatRate: 0 }
    ],
    company: { name: 'XLK Steel', address: 'Riyadh, 29 road, ko #094', country: 'Saudi Arabia', vat: '1003040034343', logo: null }
  },
  {
    no: 'EST-00018', customer: 'N/A', date: '2026-02-01', expiryDate: '2026-03-09',
    amount: 3120, discount: 0, discountType: '%', vat: 0, status: 'draft',
    invoiceStatus: 'Not Invoiced', sentStatus: '',
    createdBy: 'Merchant Demo', createdAt: '01 Feb 2026',
    notes: '', footer: '', category: 'Deposit',
    currency: 'Saudi Riyal',
    items: [
      { id: 1, name: 'Machine Parts', description: '', qty: 3, price: 400, vatRate: 0 },
      { id: 2, name: 'Spear Items', description: '', qty: 24, price: 30, vatRate: 0 }
    ],
    company: { name: 'XLK Steel', address: 'Riyadh, 29 road, ko #094', country: 'Saudi Arabia', vat: '1003040034343', logo: null }
  },
  {
    no: 'Q-000128', customer: 'Jarir Bookstore', date: '2026-02-12', expiryDate: '2026-03-12',
    amount: 14250.5, discount: 5, discountType: '%', vat: 15, status: 'approved',
    invoiceStatus: 'Invoiced', sentStatus: 'Sent',
    createdBy: 'Merchant Demo', createdAt: '12 Feb 2026',
    notes: 'Thank you for your business.', footer: '', category: 'Deposit',
    currency: 'Saudi Riyal',
    items: [
      { id: 1, name: 'Big Chocolate Bar', description: 'Premium Belgian, 100g', qty: 100, price: 10, vatRate: 15 },
      { id: 2, name: 'Ahmed Tea', description: '100 bags per box', qty: 50, price: 18, vatRate: 15 }
    ],
    company: { name: 'XLK Steel', address: 'Riyadh, 29 road, ko #094', country: 'Saudi Arabia', vat: '1003040034343', logo: null }
  },
  {
    no: 'Q-000129', customer: 'Basamh Trading', date: '2026-02-13', expiryDate: '2026-03-13',
    amount: 7850, discount: 0, discountType: '%', vat: 0, status: 'sent',
    invoiceStatus: 'Not Invoiced', sentStatus: 'Sent',
    createdBy: 'Merchant Demo', createdAt: '13 Feb 2026',
    notes: '', footer: '', category: 'Deposit',
    currency: 'Saudi Riyal',
    items: [
      { id: 1, name: 'Rode Water 500ml', description: '', qty: 3000, price: 2, vatRate: 0 },
      { id: 2, name: 'Puck Cream Cheese', description: '', qty: 55, price: 15, vatRate: 0 }
    ],
    company: { name: 'XLK Steel', address: 'Riyadh, 29 road, ko #094', country: 'Saudi Arabia', vat: '1003040034343', logo: null }
  },
]

export const salesOrders = [
  {
    no: 'SO-00001', customer: 'TM', date: '2026-02-15', shipmentDate: '2026-02-15',
    amount: 20450, discount: 0, discountType: '%', vat: 0, status: 'invoiced',
    reference: '', notes: '', footer: '', category: 'Deposit', currency: 'Saudi Riyal',
    invoiceStatus: 'Invoiced', confirmStatus: 'Not confirmed', sentAt: '15 Feb 2026',
    createdBy: 'Jameteg Jerde', createdAt: '15 Feb 2026',
    company: { name: 'XLK Steel', address: 'Riyadh, 29 road, ko #094', country: 'Saudi Arabia', vat: '1003040034343' },
    billingAddress: '127 Teresa Crest\nRiyadh, 7450, Riyadh, countries.Saudi Arabia\n0550527811',
    items: [
      { id: 1, name: 'Steel Decoration Material', description: '', qty: 1, price: 300, vatRate: 0, warehouse: 'Main Warehouse' },
      { id: 2, name: 'Spear Items', description: 'Some description', qty: 5, price: 30, vatRate: 0, warehouse: 'Main Warehouse' },
      { id: 3, name: 'Steel Rollers', description: '', qty: 5, price: 4000, vatRate: 0, warehouse: 'Main Warehouse' },
    ],
  },
  {
    no: 'SO-00033', customer: 'Merchant', date: '2026-02-01', shipmentDate: '2026-02-05',
    amount: 400, discount: 0, discountType: '%', vat: 0, status: 'invoiced',
    reference: '', notes: '', footer: '', category: 'Deposit', currency: 'Saudi Riyal',
    invoiceStatus: 'Invoiced', confirmStatus: 'Confirmed', sentAt: '01 Feb 2026',
    createdBy: 'Merchant Demo', createdAt: '01 Feb 2026',
    company: { name: 'XLK Steel', address: 'Riyadh, 29 road, ko #094', country: 'Saudi Arabia', vat: '1003040034343' },
    billingAddress: 'Riyadh, Saudi Arabia',
    items: [
      { id: 1, name: 'Machine Parts', description: '', qty: 1, price: 400, vatRate: 0, warehouse: 'Main Warehouse' },
    ],
  },
  {
    no: 'SO-00032', customer: 'Merchant', date: '2026-02-01', shipmentDate: '2026-02-03',
    amount: 2000, discount: 0, discountType: '%', vat: 0, status: 'invoiced',
    reference: '', notes: '', footer: '', category: 'Deposit', currency: 'Saudi Riyal',
    invoiceStatus: 'Invoiced', confirmStatus: 'Confirmed', sentAt: '01 Feb 2026',
    createdBy: 'Merchant Demo', createdAt: '01 Feb 2026',
    company: { name: 'XLK Steel', address: 'Riyadh, 29 road, ko #094', country: 'Saudi Arabia', vat: '1003040034343' },
    billingAddress: 'Riyadh, Saudi Arabia',
    items: [
      { id: 1, name: 'Steel Rollers', description: '', qty: 5, price: 400, vatRate: 0, warehouse: 'North Hub' },
    ],
  },
  {
    no: 'SO-00014', customer: 'Merchant', date: '2026-01-29', shipmentDate: '2026-02-01',
    amount: 200, discount: 0, discountType: '%', vat: 0, status: 'invoiced',
    reference: '', notes: '', footer: '', category: 'Deposit', currency: 'Saudi Riyal',
    invoiceStatus: 'Invoiced', confirmStatus: 'Confirmed', sentAt: '29 Jan 2026',
    createdBy: 'Merchant Demo', createdAt: '29 Jan 2026',
    company: { name: 'XLK Steel', address: 'Riyadh, 29 road, ko #094', country: 'Saudi Arabia', vat: '1003040034343' },
    billingAddress: 'Riyadh, Saudi Arabia',
    items: [
      { id: 1, name: 'Spear Items', description: '', qty: 2, price: 100, vatRate: 0, warehouse: 'Main Warehouse' },
    ],
  },
  {
    no: 'SO-00004', customer: 'Merchant', date: '2026-01-29', shipmentDate: '2026-01-31',
    amount: 20000, discount: 0, discountType: '%', vat: 0, status: 'invoiced',
    reference: '', notes: '', footer: '', category: 'Deposit', currency: 'Saudi Riyal',
    invoiceStatus: 'Invoiced', confirmStatus: 'Confirmed', sentAt: '29 Jan 2026',
    createdBy: 'Merchant Demo', createdAt: '29 Jan 2026',
    company: { name: 'XLK Steel', address: 'Riyadh, 29 road, ko #094', country: 'Saudi Arabia', vat: '1003040034343' },
    billingAddress: 'Riyadh, Saudi Arabia',
    items: [
      { id: 1, name: 'Steel Rollers', description: '', qty: 5, price: 4000, vatRate: 0, warehouse: 'Main Warehouse' },
    ],
  },
  {
    no: 'SO-00087', customer: 'Indeal', date: '2026-01-29', shipmentDate: '2026-02-10',
    amount: 20000, discount: 0, discountType: '%', vat: 0, status: 'invoiced',
    reference: 'REF-2026-001', notes: '', footer: '', category: 'Deposit', currency: 'Saudi Riyal',
    invoiceStatus: 'Invoiced', confirmStatus: 'Confirmed', sentAt: '29 Jan 2026',
    createdBy: 'Merchant Demo', createdAt: '29 Jan 2026',
    company: { name: 'XLK Steel', address: 'Riyadh, 29 road, ko #094', country: 'Saudi Arabia', vat: '1003040034343' },
    billingAddress: 'Jeddah, Saudi Arabia',
    items: [
      { id: 1, name: 'Machine Parts', description: '', qty: 50, price: 400, vatRate: 0, warehouse: 'Jeddah DC' },
    ],
  },
  {
    no: 'SO-00067', customer: 'Indeal', date: '2025-12-31', shipmentDate: '2026-01-05',
    amount: 1200, discount: 0, discountType: '%', vat: 0, status: 'invoiced',
    reference: '', notes: '', footer: '', category: 'Deposit', currency: 'Saudi Riyal',
    invoiceStatus: 'Invoiced', confirmStatus: 'Confirmed', sentAt: '31 Dec 2025',
    createdBy: 'Merchant Demo', createdAt: '31 Dec 2025',
    company: { name: 'XLK Steel', address: 'Riyadh, 29 road, ko #094', country: 'Saudi Arabia', vat: '1003040034343' },
    billingAddress: 'Jeddah, Saudi Arabia',
    items: [
      { id: 1, name: 'Ahmed Tea', description: '', qty: 60, price: 20, vatRate: 0, warehouse: 'Jeddah DC' },
    ],
  },
  {
    no: 'SO-00061', customer: 'Indeal', date: '2025-12-31', shipmentDate: '2026-01-03',
    amount: 20000, discount: 0, discountType: '%', vat: 0, status: 'invoiced',
    reference: '', notes: '', footer: '', category: 'Deposit', currency: 'Saudi Riyal',
    invoiceStatus: 'Invoiced', confirmStatus: 'Confirmed', sentAt: '31 Dec 2025',
    createdBy: 'Merchant Demo', createdAt: '31 Dec 2025',
    company: { name: 'XLK Steel', address: 'Riyadh, 29 road, ko #094', country: 'Saudi Arabia', vat: '1003040034343' },
    billingAddress: 'Jeddah, Saudi Arabia',
    items: [
      { id: 1, name: 'Steel Rollers', description: '', qty: 5, price: 4000, vatRate: 0, warehouse: 'Jeddah DC' },
    ],
  },
  {
    no: 'SO-00057', customer: 'Indeal', date: '2025-12-30', shipmentDate: '2026-01-02',
    amount: 30, discount: 0, discountType: '%', vat: 0, status: 'invoiced',
    reference: '', notes: '', footer: '', category: 'Deposit', currency: 'Saudi Riyal',
    invoiceStatus: 'Invoiced', confirmStatus: 'Confirmed', sentAt: '30 Dec 2025',
    createdBy: 'Merchant Demo', createdAt: '30 Dec 2025',
    company: { name: 'XLK Steel', address: 'Riyadh, 29 road, ko #094', country: 'Saudi Arabia', vat: '1003040034343' },
    billingAddress: 'Jeddah, Saudi Arabia',
    items: [
      { id: 1, name: 'Rode Water 500ml', description: '', qty: 15, price: 2, vatRate: 0, warehouse: 'Jeddah DC' },
    ],
  },
]

export const invoices = [
  { no: 'INV-009221', customer: 'Jarir Bookstore', date: '2026-02-12', due: '2026-03-12', amount: 14250.5, status: 'pending' },
  { no: 'INV-009222', customer: 'Basamh Trading', date: '2026-02-13', due: '2026-02-28', amount: 7850, status: 'overdue' },
  { no: 'INV-009223', customer: 'Riyadh Holding', date: '2026-02-15', due: '2026-03-15', amount: 24999.99, status: 'paid' },
]

export const creditNotes = [
  { no: 'CN-00091', customer: 'Basamh Trading', date: '2026-02-16', amount: 450.21, status: 'approved' },
  { no: 'CN-00092', customer: 'Jarir Bookstore', date: '2026-02-18', amount: 100, status: 'pending' },
]

export const customers = [
  { code: 'C-1001', name: 'Jarir Bookstore', segment: 'Retail', phone: '+966 11 000 0000', status: 'active' },
  { code: 'C-1002', name: 'Basamh Trading', segment: 'FMCG', phone: '+966 12 000 0000', status: 'active' },
  { code: 'C-1003', name: 'Riyadh Holding', segment: 'Enterprise', phone: '+966 11 111 1111', status: 'active' },
]

export const purchaseOrders = [
  { no: 'PO-003112', vendor: 'Al Rajhi Supplies', date: '2026-02-10', eta: '2026-02-20', amount: 593.7, status: 'open' },
  { no: 'PO-003113', vendor: 'Nextera Logistics', date: '2026-02-12', eta: '2026-02-22', amount: 1280, status: 'approved' },
  { no: 'PO-003114', vendor: 'Future Factories Partner', date: '2026-02-14', eta: '2026-02-27', amount: 3220.5, status: 'pending' },
]

export const fulfillment = [
  { id: 16, name: 'hhhhh', status: 'fulfilled', created_at: '2024-02-25T14:08:40.000000Z', permissions: { can_be_picked: false, can_be_ready_to_pick: false, can_be_packed: false, can_be_ready_to_pack: false, can_be_shipped: false, can_be_ready_to_ship: false }, document: { id: 30906, document_number: 'SO-00019', type: 'sales-order' }, warehouse: { id: 1, name: 'Main Warehouse' } },
  { id: 1, name: 'SO-00002', status: 'ready_shipping', created_at: '2023-03-30T08:49:09.000000Z', permissions: { can_be_picked: false, can_be_ready_to_pick: false, can_be_packed: false, can_be_ready_to_pack: false, can_be_shipped: false, can_be_ready_to_ship: false }, document: { id: 2728, document_number: 'SO-00002', type: 'sales-order' }, warehouse: { id: 1, name: 'Main Warehouse' } },
  { id: 6, name: 'SO-00007', status: 'picking', created_at: '2023-05-16T05:21:31.000000Z', permissions: { can_be_picked: false, can_be_ready_to_pick: false, can_be_packed: false, can_be_ready_to_pack: false, can_be_shipped: false, can_be_ready_to_ship: false }, document: { id: 4318, document_number: 'SO-00007', type: 'sales-order' }, warehouse: { id: 1, name: 'Main Warehouse' } },
  { id: 12, name: 'SO-00013', status: 'ready_picking', created_at: '2023-05-16T05:28:42.000000Z', permissions: { can_be_picked: false, can_be_ready_to_pick: false, can_be_packed: false, can_be_ready_to_pack: false, can_be_shipped: false, can_be_ready_to_ship: false }, document: { id: 4325, document_number: 'SO-00013', type: 'sales-order' }, warehouse: { id: 1, name: 'Main Warehouse' } },
  { id: 20, name: 'TO-00006', status: 'fulfilled', created_at: '2024-08-20T13:44:44.000000Z', permissions: { can_be_picked: false, can_be_ready_to_pick: false, can_be_packed: false, can_be_ready_to_pack: false, can_be_shipped: false, can_be_ready_to_ship: false }, document: null, warehouse: { id: 1, name: 'Main Warehouse' } },
]

export const fulfillmentDetails = [
  {
    id: 16, name: 'hhhhh', status: 'fulfilled', created_at: '2024-02-25T14:08:40.000000Z', prepare_date: '2024-02-25 17:08:40',
    delivery_type: null, carrier: null, tracking_number: null,
    permissions: { can_be_picked: false, can_be_ready_to_pick: false, can_be_packed: false, can_be_ready_to_pack: false, can_be_shipped: false, can_be_ready_to_ship: false },
    document: { id: 30906, document_number: 'SO-00019', type: 'sales-order', status: 'confirmed', amount: 8, currency_code: 'SAR', contact_name: 'Del Don' },
    warehouse: { id: 1, name: 'Main Warehouse' },
    timelines: [],
    items: [
      { id: 37, quantity: 1, picked_quantity: 1, status: 'picked', location_name: 'Main Warehouse', name: 'APPLE', barcode: null, description: '', image: null, quantity_that_can_be_packed: 0, pack_unit_items: [{ id: 23, quantity: 1, item_id: 1, item_name: 'APPLE' }] }
    ],
    pack_units: [
      { id: 16, uom: 'bag', height: 0, width: 0, length: 0, weight: 0, is_fragile: 0, is_packed: 1, name: 'hhhhhh', quantity: 1, items: [{ id: 23, quantity: 1, item_id: 1, item_name: 'APPLE' }] }
    ],
    comments: []
  },
  {
    id: 6, name: 'SO-00007', status: 'picking', created_at: '2023-05-16T05:21:31.000000Z', prepare_date: null,
    delivery_type: null, carrier: null, tracking_number: null,
    permissions: { can_be_picked: false, can_be_ready_to_pick: false, can_be_packed: false, can_be_ready_to_pack: false, can_be_shipped: false, can_be_ready_to_ship: false },
    document: { id: 4318, document_number: 'SO-00007', type: 'sales-order', status: 'confirmed', amount: 150, currency_code: 'SAR', contact_name: 'Test Customer' },
    warehouse: { id: 1, name: 'Main Warehouse' },
    timelines: [],
    items: [
      { id: 10, quantity: 5, picked_quantity: 0, status: 'pending', location_name: 'Main Warehouse', name: 'Rode Water', barcode: null, description: 'Bottled water', image: null, quantity_that_can_be_packed: 0, pack_unit_items: [] }
    ],
    pack_units: [],
    comments: []
  }
]

export const tickets = [
  { id: 'TCK-9081', subject: 'Invoice mismatch in totals', requester: 'Basamh Trading', priority: 'high', status: 'open', updated: '2026-02-16' },
  { id: 'TCK-9082', subject: 'Warehouse bin transfer issue', requester: 'Main Warehouse', priority: 'medium', status: 'pending', updated: '2026-02-17' },
  { id: 'TCK-9083', subject: 'ZATCA certificate renewal', requester: 'Finance', priority: 'high', status: 'open', updated: '2026-02-18' },
]
