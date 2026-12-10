import { createRouter, createWebHistory } from 'vue-router'
import Dashboard from '../pages/Dashboard.vue'
import Products from '../pages/Products.vue'
import NewProduct from '../pages/NewProduct.vue'
import ProductDetail from '../pages/ProductDetail.vue'
import Warehouses from '../pages/Warehouses.vue'
import WarehouseDetail from '../pages/WarehouseDetail.vue'
import NewWarehouse from '../pages/NewWarehouse.vue'
import Quotations from '../pages/Quotations.vue'
import QuotationDetail from '../pages/QuotationDetail.vue'
import NewQuotation from '../pages/NewQuotation.vue'
import SalesOrders from '../pages/SalesOrders.vue'
import SalesOrderDetail from '../pages/SalesOrderDetail.vue'
import NewSalesOrder from '../pages/NewSalesOrder.vue'
import Invoices from '../pages/Invoices.vue'
import CreditNotes from '../pages/CreditNotes.vue'
import Customers from '../pages/Customers.vue'
import PurchaseOrders from '../pages/PurchaseOrders.vue'
import Fulfillment from '../pages/Fulfillment.vue'
import FulfillmentDetail from '../pages/FulfillmentDetail.vue'
import Tickets from '../pages/Tickets.vue'
import TicketCreate from '../pages/TicketCreate.vue'
import TicketView from '../pages/TicketView.vue'
import SettingsLayout from '../pages/SettingsLayout.vue'
import SettingsGeneral from '../pages/SettingsGeneral.vue'
import SettingsZatca from '../pages/SettingsZatca.vue'

export const routes = [
  { path: '/', redirect: '/dashboard' },
  { path: '/dashboard', component: Dashboard, meta: { titleKey: 'dashboard' } },

  { path: '/products', component: Products, meta: { titleKey: 'products' } },
  { path: '/products/new', component: NewProduct, meta: { titleKey: 'newProduct' } },
  { path: '/products/:sku', component: ProductDetail, meta: { titleKey: 'products' } },
  { path: '/products/:sku/edit', component: NewProduct, meta: { titleKey: 'newProduct' } },
  { path: '/warehouses', component: Warehouses, meta: { titleKey: 'warehouses' } },
  { path: '/warehouses/new', component: NewWarehouse, meta: { titleKey: 'warehouses' } },
  { path: '/warehouses/:code', component: WarehouseDetail, meta: { titleKey: 'warehouses' } },
  { path: '/warehouses/:code/edit', component: NewWarehouse, meta: { titleKey: 'warehouses' } },

  { path: '/quotations', component: Quotations, meta: { titleKey: 'quotations' } },
  { path: '/quotations/new', component: NewQuotation, meta: { titleKey: 'quotations' } },
  { path: '/quotations/:no', component: QuotationDetail, meta: { titleKey: 'quotations' } },
  { path: '/quotations/:no/edit', component: NewQuotation, meta: { titleKey: 'quotations' } },
  { path: '/sales-orders', component: SalesOrders, meta: { titleKey: 'salesOrders' } },
  { path: '/sales-orders/new', component: NewSalesOrder, meta: { titleKey: 'salesOrders' } },
  { path: '/sales-orders/:no', component: SalesOrderDetail, meta: { titleKey: 'salesOrders' } },
  { path: '/sales-orders/:no/edit', component: NewSalesOrder, meta: { titleKey: 'salesOrders' } },
  { path: '/invoices', component: Invoices, meta: { titleKey: 'invoices' } },
  { path: '/credit-notes', component: CreditNotes, meta: { titleKey: 'creditNotes' } },

  { path: '/customers', component: Customers, meta: { titleKey: 'customers' } },
  { path: '/purchase-orders', component: PurchaseOrders, meta: { titleKey: 'purchaseOrders' } },
  { path: '/fulfillment', component: Fulfillment, meta: { titleKey: 'fulfillment' } },
  { path: '/fulfillment/:id', component: FulfillmentDetail, meta: { titleKey: 'fulfillment' } },

  { path: '/tickets', component: Tickets, meta: { titleKey: 'tickets' } },
  { path: '/tickets/create', component: TicketCreate, meta: { titleKey: 'tickets' } },
  { path: '/tickets/form', component: TicketCreate, meta: { titleKey: 'tickets' } },
  { path: '/tickets/:id', component: TicketView, meta: { titleKey: 'tickets' } },
  { path: '/tickets/:id/edit', component: TicketCreate, meta: { titleKey: 'tickets' } },

  {
    path: '/settings',
    component: SettingsLayout,
    meta: { titleKey: 'settings' },
    children: [
      { path: '', redirect: '/settings/general' },
      { path: 'general', component: SettingsGeneral, meta: { titleKey: 'generalSettings' } },
      { path: 'zatca', component: SettingsZatca, meta: { titleKey: 'zatca' } },
    ],
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(){ return { top: 0 } }
})

export default router
