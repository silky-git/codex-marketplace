<template>
  <div class="ss-shell" :class="{ 'ss-compact': compact, 'ss-mobile-open': mobile }" :dir="$dir()" :lang="$i18n.locale">
    <a class="ss-skip" href="#marketplace-content">{{ $t('workspace.skip') }}</a>
    <HeaderBar @toggle-menu="toggleMenu" />
    <button v-if="mobile" class="ss-scrim" :aria-label="$t('workspace.close')" @click="closeMobile" />
    <div class="ss-frame">
      <aside id="marketplace-navigation" ref="rail" class="ss-rail" :aria-label="$t('workspace.nav')" @keydown.esc="closeMobile">
        <div class="ss-organization"><img src="/silky/mark.png" width="32" height="32" alt=""><div><strong>{{ organization }}</strong><small>{{ vendor ? $t('workspace.vendorHub') : $t('workspace.market') }}</small></div>
          <button class="ss-collapse" :aria-label="$t('workspace.collapse')" @click="toggleMenu">‹</button>
        </div>
        <nav>
          <div v-for="group in groups" :key="group.id" class="ss-group">
            <button class="ss-group-button" :aria-expanded="isOpen(group.id) + ''" :aria-controls="'ss-links-' + group.id" :title="label(group.id)" @click="toggleGroup(group.id)">
              <i :class="group.icon" aria-hidden="true" /><span>{{ label(group.id) }}</span><b aria-hidden="true">{{ isOpen(group.id) ? '⌃' : '⌄' }}</b>
            </button>
            <div v-show="isOpen(group.id)" :id="'ss-links-' + group.id" class="ss-children">
              <nuxt-link v-for="item in group.items" :key="item[1]" :to="localePath(item[1])" :class="{ 'ss-current': active(item[1]) }" :aria-current="active(item[1]) ? 'page' : null">
                {{ label(item[0]) }}
              </nuxt-link>
              <template v-if="group.id === 'catalog'">
                <nuxt-link v-for="cat in categories" :key="'cat-' + cat.id" :to="{path:localePath('/pages/shop'), query:{category_id:cat.id}}" class="ss-category">
                  {{ cat.name }}
                </nuxt-link>
              </template>
            </div>
          </div>
        </nav>
        <div class="ss-rail-foot"><button class="ss-language" @click="switchLanguage"><i class="icon-globe" />{{ $i18n.locale === 'ar' ? 'English' : 'العربية' }}</button><button v-if="signedIn" @click="logout"><i class="icon-long-arrow-left" /> {{ label('signOut') }}</button>
          <nuxt-link v-else :to="localePath('/pages/login')"><i class="icon-user" /> {{ label('signIn') }}</nuxt-link>
        </div>
      </aside>
      <div class="ss-body"><div class="ss-crumb"><nuxt-link :to="localePath('/')">{{ label('market') }}</nuxt-link><span aria-hidden="true">/</span><span>{{ currentLabel }}</span></div>
        <main id="marketplace-content" tabindex="-1" class="ss-content"><slot /></main>
        <footer class="ss-footer"><span>Silky Systems</span><nuxt-link :to="localePath('/pages/contact')">{{ $t('Contact') }}</nuxt-link></footer>
      </div>
    </div>
  </div>
</template>

<script>
import HeaderBar from '~/components/silky/HeaderBar.vue';

const browse = [
  ['overview', '/'], ['products', '/pages/shop'], ['categories', '/pages/categories'],
  ['suppliers', '/pages/vendors'], ['materials', '/pages/raw-materials'],
  ['services', '/pages/added-services'], ['local', '/pages/made-in-saudi']
];
const group = (id, icon, items) => ({ id, icon, items });
const vendorGroups = [
  group('sell', 'icon-shopping-cart', [['vendorHub','/vendor-hub'],['sales','/vendor-hub/sales-orders'],['quotations','/vendor-hub/quotations'],['invoices','/vendor-hub/invoices'],['credit','/vendor-hub/credit-notes'],['customers','/vendor-hub/customers']]),
  group('operate','icon-truck',[['inventory','/vendor-hub/products'],['warehouses','/vendor-hub/warehouses'],['fulfillment','/vendor-hub/fulfillment'],['purchase','/vendor-hub/purchase-orders'],['bills','/vendor-hub/bills'],['debit','/vendor-hub/debit-notes'],['suppliers','/vendor-hub/vendors']]),
  group('govern','icon-cog',[['settings','/vendor-hub/settings'],['general','/vendor-hub/settings/general'],['tax','/vendor-hub/settings/zatca']]),
  group('intelligence','icon-star-o',[['nexus','/pages/nexus'],['networkOrders','/pages/network-orders'],['suggestions','/vendor-hub/ai-suggestions']])
];

export default {
  components: { HeaderBar },
  props: { vendor: Boolean },
  data: () => ({ compact: false, mobile: false, opened: {} }),
  computed: {
    signedIn() { return Boolean(this.$store.state.login.token); },
    vendorUser() { return this.signedIn && localStorage.getItem('companyType') === 'vendor'; },
    organization() {
      const profile = this.$store.getters['home/getProfile'];
      return (this.signedIn && profile && profile.company && profile.company.name) || 'Silky Systems';
    },
    groups() {
      const catalog = group('catalog','icon-list',browse);
      if (this.vendor) return [...vendorGroups, catalog,
        group('account','icon-user',[['messages','/vendor-messages'],['profile','/pages/profile']])];
      const routes = [['saved','/shop/wishlist'],['cart','/pages/cart']];
      if (this.signedIn) routes.push(['rfqs','/pages/rfq'],['orders','/pages/orders'],['messages','/messages'],['addresses','/pages/addresses']);
      if (this.vendorUser) routes.unshift(['vendorHub','/vendor-hub']);
      const groups = [catalog, group('purchasing','icon-shopping-cart',routes)];
      if (this.signedIn) groups.push(group('intelligence','icon-star-o',[['nexus','/pages/nexus'],['networkOrders','/pages/network-orders']]));
      groups.push(group('account','icon-user',this.signedIn ? [['profile','/pages/profile'],['support','/pages/contact']] : [['signIn','/pages/login'],['register','/pages/signup'],['support','/pages/contact']]));
      return groups;
    },
    categories() { return this.$store.getters['categories/categories'] || []; },
    currentLabel() {
      const all = this.groups.flatMap(g => g.items).filter(item => this.active(item[1]));
      return all.length ? this.label(all.sort((a,b) => b[1].length-a[1].length)[0][0]) : this.label(this.vendor ? 'vendorHub' : 'market');
    }
  },
  watch: { '$route.fullPath'() { this.mobile = false; this.reveal(); } },
  mounted() {
    try { this.compact = localStorage.getItem('silky-menu-compact') === '1'; } catch (_) {}
    this.reveal();
    if (!this.categories.length) this.$store.dispatch('categories/fetchCategories');
    document.addEventListener('keydown', this.keyHandler);
  },
  beforeDestroy() { document.removeEventListener('keydown', this.keyHandler); },
  methods: {
    label(key) { return this.$t('workspace.' + key); },
    active(path) {
      const current = this.$route.path.replace(/^\/(ar|en)(?=\/|$)/,'').replace(/\/$/,'') || '/';
      return current === path || (path !== '/' && path !== '/vendor-hub' && current.startsWith(path + '/'));
    },
    reveal() {
      const current = this.groups.find(g => g.items.some(i => this.active(i[1])));
      if (current) this.$set(this.opened,current.id,true);
    },
    isOpen(id) { return (!this.compact || this.mobile) && Boolean(this.opened[id]); },
    toggleGroup(id) {
      if (this.compact && !this.mobile) { this.compact = false; localStorage.setItem('silky-menu-compact','0'); this.$set(this.opened,id,true); }
      else this.$set(this.opened,id,!this.opened[id]);
    },
    toggleMenu() {
      if (window.matchMedia('(max-width: 840px)').matches) {
        this.mobile = !this.mobile;
        if (this.mobile) this.$nextTick(() => this.$refs.rail.querySelector('button').focus());
      } else { this.compact = !this.compact; localStorage.setItem('silky-menu-compact',this.compact ? '1' : '0'); }
    },
    closeMobile() { if (this.mobile) { this.mobile = false; this.$nextTick(() => document.querySelector('.ss-menu-toggle')?.focus()); } },
    keyHandler(e) { if (e.key === 'Escape') this.closeMobile(); },
    switchLanguage() {
      const next = this.$i18n.locale === 'ar' ? 'en' : 'ar';
      localStorage.setItem('lang', next === 'ar' ? 'ar-SA' : 'en-GB');
      window.location.assign(this.switchLocalePath(next) || this.$route.fullPath);
    },
    async logout() {
      await this.$store.dispatch('login/logout');
      window.location.assign(this.localePath('/'));
    }
  }
};
</script>
